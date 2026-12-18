<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\Bookings\BookingResource;
use App\Models\Booking;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class LatestBookings extends TableWidget
{
    protected static ?int $sort = 3;

    public static function canView(): bool
    {
        return auth()->user()?->hasSection('bookings') ?? false;
    }
    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->heading('Latest bookings')
            ->query(Booking::query()->with('room')->latest()->limit(8))
            ->columns([
                TextColumn::make('reference')->weight('bold'),
                TextColumn::make('room.name')->label('Apartment'),
                TextColumn::make('name')->label('Guest'),
                TextColumn::make('checkin')->label('Check-in')->date('j M Y'),
                TextColumn::make('checkout')->label('Check-out')->date('j M Y'),
                TextColumn::make('total')->formatStateUsing(fn ($state) => 'KES '.number_format($state)),
                TextColumn::make('status')->badge()->color(fn (string $state): string => match ($state) {
                    'confirmed' => 'success', 'cancelled' => 'danger', default => 'warning',
                }),
                TextColumn::make('payment_status')->label('Payment')->badge()->color(fn (string $state): string => match ($state) {
                    'paid' => 'success', 'refunded' => 'gray', default => 'warning',
                }),
            ])
            ->paginated(false)
            ->recordUrl(fn (Booking $record) => BookingResource::getUrl('edit', ['record' => $record]));
    }
}