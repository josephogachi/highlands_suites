<?php

namespace Database\Seeders;

use App\Models\{Channel, Client, Destination, PaymentSetting, Promotion, Room};
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    // Placeholder content. Replace everything in the admin once it is installed.
    public function run(): void
    {
        foreach (config('hotel.rooms') as $i => $r) {
            Room::updateOrCreate(['slug' => $r['slug']], \Illuminate\Support\Arr::except($r, ['photos']) + ['sort_order' => $i]);
        }

        foreach ([
            ['Seven nights, pay for six', 'Stay a week and the last night is on us.'],
            ['Monthly rates', 'Lower nightly rates for stays of 28 nights or more.'],
            ['Weekend away', 'Late checkout and breakfast on Sundays.'],
        ] as $i => [$title, $tag]) {
            Promotion::firstOrCreate(['title' => $title], ['tagline' => $tag, 'url' => '#search', 'sort_order' => $i]);
        }

        PaymentSetting::firstOrCreate(['id' => 1]);

        foreach ([
            ['Booking.com', config('hotel.booking_url')], ['Trip.com', 'https://www.trip.com/'], ['Agoda', 'https://www.agoda.com/'],
        ] as $i => [$name, $url]) {
            Channel::firstOrCreate(['name' => $name], ['url' => $url, 'sort_order' => $i]);
        }

        foreach (range(1, 8) as $n) {
            Client::firstOrCreate(['name' => "Corporate client $n"], ['sort_order' => $n]);
        }

        foreach (range(1, 5) as $n) {
            Destination::firstOrCreate(['name' => "Nearby place $n"], ['distance' => ($n * 5) . ' min drive', 'sort_order' => $n]);
        }
    }
}