<?php

namespace App\Filament\Resources\Amenities\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class AmenityForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')->required()->live(onBlur: true)
                ->afterStateUpdated(fn ($state, $set) => $set('slug', Str::slug($state))),
            TextInput::make('slug')->required()->unique(ignoreRecord: true)
                ->helperText('Used in the page address, for example /amenities/gym. Keep the old one for existing amenities.'),
            TextInput::make('tagline')->helperText('One short line, shown under the title.')->columnSpanFull(),
            Textarea::make('about')->label('Description')->rows(7)->columnSpanFull(),
            TextInput::make('hours')->label('Opening hours')->placeholder('Daily, 6 am to 10 pm'),
            TagsInput::make('features')->label('Highlights')->helperText('Type a highlight and press Enter, for example Heated water, Towels provided.')->columnSpanFull(),
            FileUpload::make('cover')->label('Home page card image')->image()->disk('public')->directory('amenities')
                ->helperText('Portrait works best, about 1000 × 1250 pixels.'),
            FileUpload::make('photos')->label('Photos for the page')->image()->multiple()->reorderable()
                ->disk('public')->directory('amenities')->columnSpanFull(),
            TextInput::make('sort_order')->label('Order')->numeric()->default(0)->helperText('Lower numbers show first.'),
            Toggle::make('active')->label('Show on website')->default(true),
        ]);
    }
}