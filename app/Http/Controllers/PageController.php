<?php

namespace App\Http\Controllers;

use App\Models\{Client, Destination, GalleryImage, Promotion, Room};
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

    public function room(string $slug)
    {
        $room = Room::where('slug', $slug)->where('active', true)->firstOrFail();

        return view('rooms.show', ['hotel' => config('hotel'), 'room' => $room]);
    }

    public function sitemap()
    {
        $urls = Room::where('active', true)->pluck('slug')
            ->map(fn ($s) => route('room', $s))->prepend(route('gallery'))->prepend(route('home'));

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