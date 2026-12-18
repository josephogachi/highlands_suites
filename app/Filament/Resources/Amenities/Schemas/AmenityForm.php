<?php

namespace App\Filament\Resources\Amenities\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\KeyValue;
use Filament\Forms\Components\Repeater;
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
                ->helperText('Used in the page address, for example /amenities/gym. Keep the existing one for existing amenities.'),
            TextInput::make('tagline')->helperText('One short line, shown under the title.')->columnSpanFull(),
            Textarea::make('about')->label('Description')->rows(7)->columnSpanFull(),
            TextInput::make('hours')->label('Opening hours')->placeholder('Daily, 6 am to 10 pm'),
            TextInput::make('max_group')->label('Maximum group size')->numeric()->helperText('Bookings above this are asked to request a custom quote.'),
            TagsInput::make('features')->label('Highlights')->helperText('Type a highlight and press Enter.')->columnSpanFull(),
            KeyValue::make('info')->label('Good to know (details)')->keyLabel('Item')->valueLabel('Detail')
                ->helperText('For example: Meals, Charged separately.')->columnSpanFull(),
            TagsInput::make('rules')->label('House rules')->helperText('Type a rule and press Enter.')->columnSpanFull(),
            FileUpload::make('cover')->label('Home page card image')->image()->disk('public')->directory('amenities')
                ->helperText('Portrait works best, about 1000 × 1250 pixels.'),
            FileUpload::make('video')->label('Video (MP4)')->disk('public')->directory('amenities')
                ->acceptedFileTypes(['video/mp4'])->maxSize(102400)
                ->helperText('Plays silently at the top of the page. 1920 × 1080, 10 to 20 seconds, under 8 MB is ideal.'),
            FileUpload::make('menu_file')->label('Menu (PDF)')->disk('public')->directory('amenities/menus')
                ->acceptedFileTypes(['application/pdf'])->maxSize(20480)
                ->helperText('Guests can view it or download it. Keep it under about 5 MB so it opens quickly on phones.'),
            Repeater::make('order_links')->label('Order online links')->columnSpanFull()->collapsible()->addActionLabel('Add a link')
                ->itemLabel(fn (array $state): ?string => $state['name'] ?? null)
                ->schema([
                    TextInput::make('name')->required()->placeholder('Bolt Food'),
                    TextInput::make('url')->label('Link to our page')->url()->helperText('A button shows only when this is filled in.'),
                    FileUpload::make('logo')->image()->disk('public')->directory('amenities/logos'),
                ])->columns(3),
            FileUpload::make('photos')->label('Photos for the page')->image()->multiple()->reorderable()
                ->disk('public')->directory('amenities')->columnSpanFull(),
            TextInput::make('sort_order')->label('Order')->numeric()->default(0)->helperText('Lower numbers show first.'),
            Toggle::make('active')->label('Show on website')->default(true),
        ]);
    }
}