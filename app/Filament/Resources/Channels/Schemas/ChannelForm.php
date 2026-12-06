<?php

namespace App\Filament\Resources\Channels\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class ChannelForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')->required()->placeholder('Booking.com'),
            TextInput::make('url')->label('Link to our listing')->url(),
            FileUpload::make('logo')->image()->disk('public')->directory('channels')->helperText('Upload the logo from the site\'s brand or partner page. A PNG with a transparent background works best.'),
            TextInput::make('sort_order')->label('Order')->numeric()->default(0),
            Toggle::make('active')->label('Show in footer')->default(true),
        ]);
    }
}