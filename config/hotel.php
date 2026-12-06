<?php

return [
    'name'        => 'Highlands Suites',
    'tagline'     => 'Furnished and serviced apartments',
    'phone'       => '+254 000 000 000',
    'email'       => 'stay@highlandssuites.com',
    'booking_url' => env('BOOKING_COM_URL', 'https://www.booking.com/'),
    // Replace room names, sizes and prices with the real ones.
    'rooms' => [
        ['name' => 'Studio',        'size' => '28 m²', 'price' => 0, 'note' => 'One bed, kitchenette, work desk'],
        ['name' => 'One Bedroom',   'size' => '45 m²', 'price' => 0, 'note' => 'Separate lounge, full kitchen'],
        ['name' => 'Two Bedroom',   'size' => '70 m²', 'price' => 0, 'note' => 'Sleeps four, two bathrooms'],
        ['name' => 'Sky Penthouse', 'size' => '95 m²', 'price' => 0, 'note' => 'Top floor, private terrace'],
    ],
    'amenities' => [
        ['Sky lounger', 'Loungers above the city, open until late.'],
        ['Rooftop pool', 'Heated, with a shaded deck.'],
        ['Restaurant', 'Breakfast to dinner, or delivered to your door.'],
        ['Gym', 'Open around the clock for guests.'],
        ['Conference room', 'Seats twenty with a screen and fast wifi.'],
        ['Laundry and airport pickup', 'Arranged at reception, charged to your room.'],
    ],
];