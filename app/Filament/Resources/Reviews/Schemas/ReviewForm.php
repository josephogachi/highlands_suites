<?php

namespace App\Filament\Resources\Reviews\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class ReviewForm
{
    public static function configure(Schema $schema): Schema
    {
        $five = [5 => 'Excellent', 4 => 'Good', 3 => 'Fair', 2 => 'Poor', 1 => 'Very poor'];
        $four = [4 => 'Excellent', 3 => 'Good', 2 => 'Fair', 1 => 'Poor'];
        $pick = fn (string $k, string $label, array $opts) => Select::make($k.'_rating')->label($label)->options($opts);

        return $schema->components([
            TextInput::make('name'), TextInput::make('stay_date'), TextInput::make('room_no')->label('Room'), TextInput::make('phone'),
            $pick('room', 'Room comfort and cleanliness', $five), $pick('food', 'Food and dining', $five),
            $pick('service', 'Customer service', $five), $pick('wifi', 'Wifi and connectivity', $five),
            $pick('location', 'Location and accessibility', $five), $pick('value', 'Value for money', $five),
            $pick('checkout', 'Check-out process', $four), $pick('staff', 'Staff', $four), $pick('overall', 'Overall stay', $four),
            Textarea::make('liked')->label('Liked most')->columnSpanFull(),
            Textarea::make('improve')->label('Can do better')->columnSpanFull(),
            Toggle::make('contact_me')->label('Guest wants to be contacted'),
            Toggle::make('featured')->label('Show on the website')->helperText('Shows the "liked most" comment on the home page. Only feature comments the guest was happy to share.'),
            Toggle::make('handled')->label('Handled'),
        ]);
    }
}