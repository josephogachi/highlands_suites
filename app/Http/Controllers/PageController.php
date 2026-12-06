<?php

namespace App\Http\Controllers;

use App\Models\{Client, Destination, Enquiry, GalleryImage, Promotion, Room};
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
        if (! $request->filled('website')) {
            Enquiry::create($data);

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

    public function sitemap()
    {
        $urls = Room::where('active', true)->pluck('slug')
            ->map(fn ($s) => route('room', $s))->prepend(route('contact'))->prepend(route('gallery'))->prepend(route('home'));

        return response()->view('sitemap', ['urls' => $urls])->header('Content-Type', 'application/xml');
    }

    // Hands the dates to Booking.com. A native booking flow comes in a later step.
    public function book(Request $request)
    {
        $data = $request->validate([
            'checkin'  => 'required|date|after_or_equal:today',
            'checkout' => 'required|date|after:checkin',
            'guests'   => 'required|integer|min:1|max:6',
        ]);

        return redirect()->away(config('hotel.booking_url') . '?' . http_build_query([
            'checkin' => $data['checkin'], 'checkout' => $data['checkout'], 'group_adults' => $data['guests'],
        ]));
    }
}