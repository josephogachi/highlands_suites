<?php

return [
    'name'        => 'Highlands Suites',
    'tagline'     => 'Furnished and serviced apartments',
    'phone'       => '+254 743 552469',
    'whatsapp'    => '254743552469', // Digits only, with country code. Leave empty to hide the WhatsApp button.
    'email'       => 'info@highlandssuites.com', // Receives website enquiries. Replace with your real address.
    'address'     => 'Highlands Suites, PQ3R+X55, Chania Ave, Nairobi', // Drives the contact map and directions.
    'emails'      => [ // Shown on the contact page. Replace with your real addresses.
        'Reservations'     => 'reservations@highlandssuites.com',
        'Manager'          => 'manager@highlandssuites.com',
        'General enquiries' => 'info@highlandssuites.com',
    ],
    'currency'    => 'kes', // Stripe currency code. Must be one your Stripe account can charge.
    'mpesa_callback_base' => env('MPESA_CALLBACK_BASE'), // Public https address Safaricom can reach. Only needed when testing locally.
    'paypal_kes_per_usd' => env('PAYPAL_KES_PER_USD'), // PayPal cannot charge KES. Set today's rate in .env, for example 129.
    // Used on the privacy and terms pages. Fill these in with your real details. Empty values are left out of the page.
    'legal' => [
        'name'         => 'Highlands Suites', // Your registered business name.
        'updated'      => '7 December 2026',
        'check_in'     => '',  // for example '2:00 pm'
        'check_out'    => '',  // for example '10:00 am'
        'cancellation' => '',  // Your cancellation and refund terms, in one or two sentences.
        'retention'    => '',  // How long you keep guest records. Leave empty for the general wording.
    ],
    'booking_url' => env('BOOKING_COM_URL', 'https://www.booking.com/'),
    // Seed data only, used once by `php artisan db:seed`. After that rooms are managed in the admin.
    // Sizes, beds and features are placeholders.
    'rooms' => [
        ['slug' => 'studio', 'name' => 'Studio Apartment', 'size' => '28 m²', 'sleeps' => 2, 'bed' => 'One queen bed', 'price' => 0, 'units' => 1,
         'note' => 'One room, kitchenette, work desk',
         'about' => 'A compact apartment for solo travellers and couples, with everything needed for a long stay.',
         'features' => ['Kitchenette', 'Work desk', 'Fast wifi', 'Daily housekeeping']],
        ['slug' => 'one-bedroom-standard', 'name' => 'One Bedroom Standard', 'size' => '45 m²', 'sleeps' => 3, 'bed' => 'One king bed and a sofa bed', 'price' => 0, 'units' => 1,
         'note' => 'Separate lounge, full kitchen',
         'about' => 'A separate lounge and a full kitchen, so you can cook and work without sharing the bedroom.',
         'features' => ['Full kitchen', 'Separate lounge', 'Fast wifi', 'Daily housekeeping']],
        ['slug' => 'one-bedroom-executive', 'name' => 'One Bedroom Executive', 'size' => '55 m²', 'sleeps' => 3, 'bed' => 'One king bed and a sofa bed', 'price' => 0, 'units' => 1,
         'note' => 'Larger lounge, premium finish',
         'about' => 'The one bedroom with more space, a dedicated work area and a higher finish.',
         'features' => ['Full kitchen', 'Work area', 'Premium furnishing', 'Daily housekeeping']],
        ['slug' => 'two-bedroom-standard', 'name' => 'Two Bedroom Standard', 'size' => '70 m²', 'sleeps' => 4, 'bed' => 'One king bed and two single beds', 'price' => 0, 'units' => 1,
         'note' => 'Sleeps four, two bathrooms',
         'about' => 'Room for a family or colleagues travelling together, with two bathrooms and a shared living area.',
         'features' => ['Two bathrooms', 'Full kitchen', 'Living area', 'Daily housekeeping']],
        ['slug' => 'two-bedroom-executive', 'name' => 'Two Bedroom Executive', 'size' => '85 m²', 'sleeps' => 4, 'bed' => 'Two king beds', 'price' => 0, 'units' => 1,
         'note' => 'Two king beds, premium finish',
         'about' => 'The largest apartment, with two king bedrooms, a generous living area and a premium finish.',
         'features' => ['Two king bedrooms', 'Full kitchen', 'Premium furnishing', 'Daily housekeeping']],
    ],
    // Photos go in public/images/amenities/.
    'amenities' => [
        ['name' => 'Rooftop swimming pool', 'image' => 'pool.jpg'],
        ['name' => 'Gym',                   'image' => 'gym.jpg'],
        ['name' => 'Restaurant',            'image' => 'restaurant.jpg'],
        ['name' => 'Conference room',       'image' => 'conference.jpg'],
    ],
];