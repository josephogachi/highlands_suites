<?php

return [
    'name'        => 'Highlands Suites',
    'tagline'     => 'Furnished and serviced apartments',
    'phone'       => '+254 000 000 000',
    'email'       => 'stay@highlandssuites.com',
    'booking_url' => env('BOOKING_COM_URL', 'https://www.booking.com/'),
    // Replace room names, sizes, features and prices with the real ones.
    // Photos: drop files named by the "photos" list into public/images/rooms/.
    'rooms' => [
        ['slug' => 'studio', 'name' => 'Studio', 'size' => '28 m²', 'sleeps' => 2, 'bed' => 'One queen bed', 'price' => 0,
         'note' => 'One bed, kitchenette, work desk',
         'about' => 'A compact apartment for solo travellers and couples, with everything you need for a long stay.',
         'features' => ['Kitchenette', 'Work desk', 'Fast wifi', 'Daily housekeeping'],
         'photos' => ['studio-1.jpg', 'studio-2.jpg', 'studio-3.jpg']],
        ['slug' => 'one-bedroom', 'name' => 'One Bedroom', 'size' => '45 m²', 'sleeps' => 3, 'bed' => 'One king bed and a sofa bed', 'price' => 0,
         'note' => 'Separate lounge, full kitchen',
         'about' => 'A separate lounge and a full kitchen, so you can cook, work and host without sharing a room with the bed.',
         'features' => ['Full kitchen', 'Separate lounge', 'Fast wifi', 'Daily housekeeping'],
         'photos' => ['one-bedroom-1.jpg', 'one-bedroom-2.jpg', 'one-bedroom-3.jpg']],
        ['slug' => 'two-bedroom', 'name' => 'Two Bedroom', 'size' => '70 m²', 'sleeps' => 4, 'bed' => 'One king bed and two single beds', 'price' => 0,
         'note' => 'Sleeps four, two bathrooms',
         'about' => 'Room for a family or colleagues travelling together, with two bathrooms and a shared living area.',
         'features' => ['Two bathrooms', 'Full kitchen', 'Living area', 'Daily housekeeping'],
         'photos' => ['two-bedroom-1.jpg', 'two-bedroom-2.jpg', 'two-bedroom-3.jpg']],
        ['slug' => 'sky-penthouse', 'name' => 'Sky Penthouse', 'size' => '95 m²', 'sleeps' => 4, 'bed' => 'One king bed and a sofa bed', 'price' => 0,
         'note' => 'Top floor, private terrace',
         'about' => 'The top-floor apartment, with a private terrace and the widest view in the building.',
         'features' => ['Private terrace', 'Full kitchen', 'City view', 'Daily housekeeping'],
         'photos' => ['sky-penthouse-1.jpg', 'sky-penthouse-2.jpg', 'sky-penthouse-3.jpg']],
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