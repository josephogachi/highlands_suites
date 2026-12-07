<?php

namespace App\Http\Controllers;

use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function form()
    {
        return view('feedback', ['hotel' => config('hotel')]);
    }

    public function store(Request $request)
    {
        $rules = [
            'name' => 'nullable|string|max:120', 'stay_date' => 'nullable|string|max:60', 'room_no' => 'nullable|string|max:20',
            'phone' => 'nullable|string|max:40', 'liked' => 'nullable|string|max:2000', 'improve' => 'nullable|string|max:2000',
            'overall_rating' => 'required|integer|between:1,4',
        ];
        foreach (['room', 'food', 'service', 'wifi', 'location', 'value'] as $k) $rules[$k.'_rating'] = 'nullable|integer|between:1,5';
        foreach (['checkout', 'staff'] as $k) $rules[$k.'_rating'] = 'nullable|integer|between:1,4';

        $data = $request->validate($rules, ['overall_rating.required' => 'Please rate your overall stay.']);

        // Bots fill the hidden field; they get the same thank-you and nothing is saved.
        if (! $request->filled('website')) {
            Review::create($data + ['contact_me' => $request->boolean('contact_me')]);
        }

        return back()->with('sent', true);
    }

    // Staff page: shows the QR code guests scan to open the feedback form.
    public function qr()
    {
        abort_unless(auth()->user()->is_admin, 403);

        return view('feedback-qr', ['hotel' => config('hotel'), 'url' => route('feedback')]);
    }
}