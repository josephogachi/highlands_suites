<?php

namespace App\Http\Controllers;

use App\Models\{Client, Destination, Enquiry, GalleryImage, Promotion, Review, Room};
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
        return view('contact', ['hotel' => config('hotel')]);
    }

    public function sendContact(Request $request)
    {
        $data = $request->validate([
            'name'    => 'required|string|max:120',
            'email'   => 'required|email|max:160',
            'phone'   => 'nullable|string|max:40',
            'message' => 'required|string|max:3000',
        ]);

        // Bots fill the hidden field; they get the same thank-you and nothing is saved.
        if (! $request->filled('hs_extra')) {
            $enquiry = Enquiry::create($data);
            AdminAlert::send('New enquiry from '.$data['name'], \Illuminate\Support\Str::limit($data['message'], 90), url("/admin/enquiries/{$enquiry->id}/edit"));

            try {
                Mail::raw("From: {$data['name']} <{$data['email']}> {$data['phone']}\n\n{$data['message']}", fn ($m) => $m
                    ->to(config('hotel.email'))->replyTo($data['email'])->subject('Website enquiry from '.$data['name']));
            } catch (\Throwable $e) {
                report($e);
            }
        }

        return back()->with('sent', true);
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

        return response()->view('sitemap', ['urls' => $urls])->header('Content-Type', 'application/xml');
    }
}