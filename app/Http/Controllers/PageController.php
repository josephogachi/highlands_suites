<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home()
    {
        return view('home', ['hotel' => config('hotel')]);
    }

    public function room(string $slug)
    {
        $room = collect(config('hotel.rooms'))->firstWhere('slug', $slug);
        abort_unless($room, 404);

        return view('rooms.show', ['hotel' => config('hotel'), 'room' => $room]);
    }

    public function sitemap()
    {
        $urls = collect([route('home')])
            ->merge(collect(config('hotel.rooms'))->map(fn ($r) => route('room', $r['slug'])));

        return response()->view('sitemap', ['urls' => $urls])->header('Content-Type', 'application/xml');
    }

    // Step 1: hands the dates to Booking.com. Step 3 replaces this with our own flow.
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