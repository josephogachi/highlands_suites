<?php

namespace App\Http\Controllers;

use App\Models\{Amenity, Client, Destination, Enquiry, GalleryImage, Promotion, Review, Room};
use App\Support\AdminAlert;
use Illuminate\Support\Facades\Mail;
use Illuminate\Http\Request;

class PageController extends Controller
{
    private function live(string $model)
    {
        return $model::where('active', true)->orderBy('sort_order')->get();
    }

    public function home()
    {
        return view('home', [
            'hotel'        => config('hotel'),
            'rooms'        => $this->live(Room::class),
            'amenities'    => $this->live(Amenity::class),
            'promotions'   => $this->live(Promotion::class),
            'clients'      => $this->live(Client::class),
            'destinations' => $this->live(Destination::class),
            'reviews'      => Review::where('featured', true)->whereNotNull('liked')->latest()->limit(6)->get(),
        ]);
    }

    public function gallery()
    {
        return view('gallery', ['hotel' => config('hotel'), 'images' => $this->live(GalleryImage::class)]);
    }

    public function contact()
    {
        return view('contact', [
            'hotel' => config('hotel'),
            'rooms' => Room::where('active', true)->orderBy('sort_order')->pluck('name'),
        ]);
    }

    public function sendContact(Request $request)
    {
        $data = $request->validate([
            'name'    => 'required|string|max:120',
            'email'   => 'required|email|max:160',
            'phone'   => 'nullable|string|max:40',
            'room'    => 'nullable|string|max:120',
            'arrive'  => 'nullable|date|after_or_equal:today',
            'leave'   => 'nullable|date|after:arrive',
            'message' => 'required|string|max:3000',
        ]);

        // Bots fill the hidden field; they get the same thank-you and nothing is saved.
        if (! $request->filled('hs_extra')) {
            // An availability question carries the apartment and dates at the top of the message.
            $details = collect([
                $data['room'] ? 'Apartment: '.$data['room'] : null,
                ($data['arrive'] ?? null) ? 'Arrive: '.$data['arrive'] : null,
                ($data['leave'] ?? null) ? 'Leave: '.$data['leave'] : null,
            ])->filter()->implode("\n");
            $message = ($details ? $details."\n\n" : '').$data['message'];

            $enquiry = Enquiry::create(['name' => $data['name'], 'email' => $data['email'], 'phone' => $data['phone'] ?? null, 'message' => $message]);
            AdminAlert::send('New enquiry from '.$data['name'], \Illuminate\Support\Str::limit($message, 90), url("/admin/enquiries/{$enquiry->id}/edit"));

            $reservations = config('hotel.emails.Reservations');
            $phone = $data['phone'] ?? '';

            // To the reservations team. Replying goes straight to the guest.
            try {
                Mail::raw("New website enquiry\n\nName: {$data['name']}\nEmail: {$data['email']}\nPhone: {$phone}\n\n{$message}", fn ($m) => $m
                    ->to($reservations)->replyTo($data['email'], $data['name'])->subject('Website enquiry from '.$data['name']));
            } catch (\Throwable $e) {
                report($e);
            }

            // A short acknowledgement to the guest. Replies go to reservations.
            try {
                Mail::raw("Hello {$data['name']},\n\nThank you for contacting ".config('hotel.name').". We have received your message and will reply as soon as we can.\n\nYour message:\n{$message}\n\n"
                    .config('hotel.name')."\n".config('hotel.phone')."\n".config('hotel.address'), fn ($m) => $m
                    ->to($data['email'])->replyTo($reservations)->subject('We received your enquiry'));
            } catch (\Throwable $e) {
                report($e);
            }
        }

        return back()->with('sent', true);
    }

    public function amenity(string $slug)
    {
        $amenity = Amenity::where('slug', $slug)->where('active', true)->firstOrFail();

        return view('amenities.show', [
            'hotel'     => config('hotel'),
            'amenity'   => $amenity,
            'amenities' => $this->live(Amenity::class),
            'packages'  => $amenity->packages()->where('active', true)->get(),
        ]);
    }

    public function room(string $slug)
    {
        $room = Room::where('slug', $slug)->where('active', true)->firstOrFail();

        return view('rooms.show', ['hotel' => config('hotel'), 'room' => $room]);
    }

    public function privacy()
    {
        return view('legal.privacy', ['hotel' => config('hotel')]);
    }

    public function terms()
    {
        return view('legal.terms', ['hotel' => config('hotel')]);
    }

    public function robots()
    {
        $lines = ['User-agent: *', 'Disallow: /admin', 'Disallow: /booking/', 'Disallow: /webhooks/', 'Sitemap: '.url('/sitemap.xml')];

        return response(implode("\n", $lines)."\n")->header('Content-Type', 'text/plain');
    }

    public function sitemap()
    {
        $urls = Room::where('active', true)->pluck('slug')
            ->map(fn ($s) => route('room', $s))->prepend(route('terms'))->prepend(route('privacy'))->prepend(route('contact'))->prepend(route('gallery'))->prepend(route('home'));

        $urls = $urls->merge(Amenity::where('active', true)->pluck('slug')->map(fn ($s) => route('amenity', $s)));

        return response()->view('sitemap', ['urls' => $urls])->header('Content-Type', 'application/xml');
    }
}