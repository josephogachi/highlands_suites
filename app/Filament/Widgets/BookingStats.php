<?php

namespace App\Filament\Widgets;

use App\Models\Booking;
use App\Models\Enquiry;
use App\Models\Review;
use App\Models\Room;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class BookingStats extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    public static function canView(): bool
    {
        return auth()->user()?->hasSection('reports') ?? false;
    }

    protected function getStats(): array
    {
        $today = today()->toDateString();

        $arrivals   = Booking::where('status', '!=', 'cancelled')->where('checkin', $today)->count();
        $departures = Booking::where('status', '!=', 'cancelled')->where('checkout', $today)->count();
        $inHouse    = Booking::where('status', 'confirmed')->where('checkin', '<=', $today)->where('checkout', '>', $today)->count();
        $units      = (int) Room::where('active', true)->sum('units');
        $pending    = Booking::where('status', 'pending')->count();
        $revenue    = Booking::where('payment_status', 'paid')->where('status', '!=', 'cancelled')->where('created_at', '>=', now()->startOfMonth())->sum('total');
        $attention  = Enquiry::where('handled', false)->count() + Review::where('handled', false)->count();

        return [
            Stat::make('Arrivals today', $arrivals)->description('Guests checking in')->color('success'),
            Stat::make('Departures today', $departures)->description('Guests checking out'),
            Stat::make('Occupancy tonight', $units ? round($inHouse / $units * 100).'%' : '0%')->description("$inHouse of $units apartments"),
            Stat::make('Waiting for payment', $pending)->description('Holding an apartment')->color($pending ? 'warning' : 'gray'),
            Stat::make('Paid this month', 'KES '.number_format($revenue))->description('Confirmed bookings')->color('success'),
            Stat::make('Needs a reply', $attention)->description('Enquiries and feedback')->color($attention ? 'warning' : 'gray'),
        ];
    }
}