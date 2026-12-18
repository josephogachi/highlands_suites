<?php

namespace App\Filament\Resources\Contacts;

use App\Filament\Resources\Contacts\Pages\CreateContact;
use App\Filament\Resources\Contacts\Pages\EditContact;
use App\Filament\Resources\Contacts\Pages\ListContacts;
use App\Models\Contact;
use BackedEnum;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Support\Collection;
use UnitEnum;

class ContactResource extends Resource
{
    protected static ?string $model = Contact::class;

    protected static string|UnitEnum|null $navigationGroup = 'Marketing';
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUsers;
    protected static ?int $navigationSort = 2;
    protected static ?string $recordTitleAttribute = 'email';

    private static function groups(): array
    {
        return Contact::whereNotNull('group')->distinct()->orderBy('group')->pluck('group', 'group')->all();
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')->helperText('Used to greet the person, for example Hello {first_name}.'),
            TextInput::make('email')->email()->required()->unique(ignoreRecord: true),
            TextInput::make('phone'),
            TextInput::make('company'),
            TextInput::make('group')->label('Group')->datalist(fn () => array_values(self::groups()))->helperText('For example Corporate clients, Past guests, Travel agents.'),
            Select::make('status')->options(['subscribed' => 'Subscribed', 'unsubscribed' => 'Unsubscribed', 'bounced' => 'Bounced (email does not work)'])->default('subscribed')->required(),
            TextInput::make('source')->helperText('Where this contact came from, for your own records.'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->searchable()->weight('bold')->default('(no name)'),
                TextColumn::make('email')->searchable()->copyable(),
                TextColumn::make('company')->searchable()->toggleable(),
                TextColumn::make('group')->badge()->sortable(),
                TextColumn::make('status')->badge()->formatStateUsing(fn ($state) => ucfirst($state))
                    ->color(fn (string $state): string => match ($state) { 'subscribed' => 'success', 'unsubscribed' => 'gray', default => 'danger' }),
                TextColumn::make('created_at')->label('Added')->date('j M Y')->sortable()->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                SelectFilter::make('group')->options(fn () => self::groups()),
                SelectFilter::make('status')->options(['subscribed' => 'Subscribed', 'unsubscribed' => 'Unsubscribed', 'bounced' => 'Bounced']),
            ])
            ->recordActions([EditAction::make()])
            ->toolbarActions([BulkActionGroup::make([
                BulkAction::make('unsubscribe')->label('Mark as unsubscribed')->requiresConfirmation()
                    ->action(fn (Collection $records) => $records->each->update(['status' => 'unsubscribed', 'unsubscribed_at' => now()])),
                BulkAction::make('bounced')->label('Mark as bounced')->requiresConfirmation()
                    ->action(fn (Collection $records) => $records->each->update(['status' => 'bounced'])),
                DeleteBulkAction::make(),
            ])]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListContacts::route('/'),
            'create' => CreateContact::route('/create'),
            'edit' => EditContact::route('/{record}/edit'),
        ];
    }
}