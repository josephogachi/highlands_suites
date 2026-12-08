<?php

namespace App\Filament\Resources\Rooms\Schemas;

use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class RoomForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')->required()->live(onBlur: true)
                ->afterStateUpdated(fn ($state, $set) => $set('slug', Str::slug($state))),
            TextInput::make('slug')->required()->unique(ignoreRecord: true)->helperText('Used in the page address, for example /rooms/studio-apartment.'),
            TextInput::make('size')->placeholder('28 m²'),
            TextInput::make('sleeps')->numeric()->default(2),
            TextInput::make('bed')->placeholder('One queen bed'),
            TextInput::make('price')->numeric()->prefix('KES')->default(0)->helperText('Per night. Leave 0 to show "Rate on request".'),
            TextInput::make('units')->numeric()->default(1)->minValue(1)->helperText('How many apartments of this type you have.'),
            TextInput::make('note')->label('Short line')->columnSpanFull(),
            Textarea::make('about')->rows(4)->columnSpanFull(),
            CheckboxList::make('features')->label('Amenities')->options(config('hotel.amenity_options'))->columns(3)->columnSpanFull(),
            FileUpload::make('thumbnail')->label('Card image')->image()->disk('public')->directory('rooms'),
            FileUpload::make('video')->label('Card video (MP4)')->disk('public')->directory('rooms')
                ->acceptedFileTypes(['video/mp4'])->maxSize(30720),
            FileUpload::make('photos')->label('Room page photos')->image()->multiple()->reorderable()
                ->disk('public')->directory('rooms')->columnSpanFull(),
            TextInput::make('sort_order')->label('Order')->numeric()->default(0)->helperText('Lower numbers show first.'),
            Toggle::make('active')->label('Show on website')->default(true),
        ]);
    }
}