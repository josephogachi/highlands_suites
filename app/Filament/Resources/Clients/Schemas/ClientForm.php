<?php

namespace App\Filament\Resources\Clients\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class ClientForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')->required(),
            FileUpload::make('logo')->image()->disk('public')->directory('clients')->helperText('A transparent PNG or SVG works best.'),
            TextInput::make('sort_order')->label('Order')->numeric()->default(0)->helperText('Lower numbers show first.'),
            Toggle::make('active')->label('Show on website')->default(true),
        ]);
    }
}