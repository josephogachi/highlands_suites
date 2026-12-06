<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home()
    {
        return view('home', ['hotel' => config('hotel')]);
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