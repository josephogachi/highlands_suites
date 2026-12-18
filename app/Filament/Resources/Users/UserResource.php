<?php

namespace App\Filament\Resources\Users;

use App\Filament\Resources\Users\Pages\CreateUser;
use App\Filament\Resources\Users\Pages\EditUser;
use App\Filament\Resources\Users\Pages\ListUsers;
use App\Models\User;
use BackedEnum;
use Filament\Actions\EditAction;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;
use UnitEnum;

// Staff accounts for the dashboard. Only admins can open this screen.
class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static string|UnitEnum|null $navigationGroup = 'Settings';
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUserGroup;
    protected static ?int $navigationSort = 2;
    protected static ?string $modelLabel = 'staff member';
    protected static ?string $pluralModelLabel = 'Staff';
    protected static ?string $navigationLabel = 'Staff';
    protected static ?string $recordTitleAttribute = 'name';

    public static function canViewAny(): bool
    {
        return (bool) auth()->user()?->is_admin;
    }

    public static function canCreate(): bool
    {
        return static::canViewAny();
    }

    public static function canEdit($record): bool
    {
        return static::canViewAny();
    }

    public static function canDelete($record): bool
    {
        return static::canViewAny() && ! $record->is_admin && $record->id !== auth()->id();
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')->required(),
            TextInput::make('email')->email()->required()->unique(ignoreRecord: true),
            TextInput::make('password')->password()->revealable()->autocomplete(false)
                ->required(fn (string $operation) => $operation === 'create')
                ->dehydrated(fn ($state) => filled($state))
                ->helperText('Give them this to sign in. They can change it later from their profile. When editing, leave empty to keep the current password.'),
            Toggle::make('is_staff')->label('Can sign in to the dashboard')->default(true)
                ->helperText('Switch off to stop someone signing in without deleting them.'),
            CheckboxList::make('permissions')->label('What they can use')->options(config('staff.sections'))->columns(2)->bulkToggleable()->columnSpanFull()
                ->helperText('Reception usually needs Bookings, Facility requests and Enquiries. Staff can add and change things in their sections, but only admins can delete.'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn ($query) => $query->where(fn ($w) => $w->where('is_admin', true)->orWhere('is_staff', true)))
            ->columns([
                TextColumn::make('name')->searchable()->weight('bold')->description(fn ($record) => $record->email),
                TextColumn::make('is_admin')->label('Role')->formatStateUsing(fn ($state) => $state ? 'Admin' : 'Staff')->badge()
                    ->color(fn ($state) => $state ? 'success' : 'gray'),
                TextColumn::make('permissions')->badge()->separator(',')
                    ->formatStateUsing(fn ($state) => explode(' (', (string) config('staff.sections.'.$state, $state))[0]),
                ToggleColumn::make('is_staff')->label('Can sign in')->disabled(fn ($record) => $record->is_admin),
                TextColumn::make('created_at')->label('Added')->date('j M Y')->toggleable(isToggledHiddenByDefault: true),
            ])
            ->recordActions([EditAction::make()->hidden(fn ($record) => $record->is_admin)]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListUsers::route('/'),
            'create' => CreateUser::route('/create'),
            'edit' => EditUser::route('/{record}/edit'),
        ];
    }
}