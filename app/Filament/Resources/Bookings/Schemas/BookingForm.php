<?php

namespace App\Filament\Resources\Bookings\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class BookingForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('reference')->disabled()->dehydrated(false),
            Select::make('room_id')->label('Apartment')->relationship('room', 'name')->required(),
            DatePicker::make('checkin')->required(),
            DatePicker::make('checkout')->required()->after('checkin'),
            TextInput::make('guests')->numeric()->required(),
            TextInput::make('name')->required(),
            TextInput::make('email')->email()->required(),
            TextInput::make('phone')->required(),
            TextInput::make('total')->numeric()->prefix('KES'),
            Select::make('status')->options(['pending' => 'Pending', 'confirmed' => 'Confirmed', 'cancelled' => 'Cancelled'])->required()->default('pending'),
            Select::make('payment_status')->options(['unpaid' => 'Unpaid', 'paid' => 'Paid', 'refunded' => 'Refunded'])->required()->default('unpaid'),
            TextInput::make('payment_method')->placeholder('M-Pesa, PayPal, Stripe, cash'),
            Textarea::make('notes')->columnSpanFull(),
        ]);
    }
}