<?php

namespace App\Filament\Resources\GalleryImages\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class GalleryImageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            FileUpload::make('image')->required()->image()->disk('public')->directory('gallery')->columnSpanFull(),
            TextInput::make('caption')->placeholder('Rooftop pool at sunset'),
            TextInput::make('sort_order')->label('Order')->numeric()->default(0)->helperText('Lower numbers show first.'),
            Toggle::make('active')->label('Show on website')->default(true),
        ]);
    }
}