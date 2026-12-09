<?php

namespace App\Filament\Resources\Promotions\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class PromotionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('title')->required(),
            TextInput::make('tagline'),
            TextInput::make('url')->label('Link')->helperText('Where the card goes. Use #search to scroll to the booking form.'),
            FileUpload::make('image')->image()->disk('public')->directory('promotions'),
            TextInput::make('sort_order')->label('Order')->numeric()->default(0)->helperText('Lower numbers show first.'),
            Toggle::make('popup')->label('Also show as a pop-up on the home page')->helperText('Shown once to each visitor, after they scroll down or stay about 25 seconds. Only the first pop-up offer in the list is used.'),
            Toggle::make('active')->label('Show on website')->default(true),
        ]);
    }
}