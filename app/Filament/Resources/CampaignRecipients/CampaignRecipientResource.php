<?php

namespace App\Filament\Resources\CampaignRecipients;

use App\Filament\Resources\CampaignRecipients\Pages\ListCampaignRecipients;
use App\Models\CampaignRecipient;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use UnitEnum;

// A read-only log of every email: who got it, who opened it, who clicked, and what failed.
class CampaignRecipientResource extends Resource
{
    protected static ?string $model = CampaignRecipient::class;

    protected static string|UnitEnum|null $navigationGroup = 'Marketing';
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedEnvelopeOpen;
    protected static ?int $navigationSort = 4;
    protected static ?string $modelLabel = 'delivery';
    protected static ?string $pluralModelLabel = 'Delivery log';

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('campaign.name')->label('Campaign')->searchable(),
                TextColumn::make('contact.name')->label('Name')->searchable()->default('(no name)'),
                TextColumn::make('contact.email')->label('Email')->searchable()->copyable(),
                TextColumn::make('status')->badge()->formatStateUsing(fn ($state) => ucfirst($state))
                    ->color(fn (string $state): string => match ($state) { 'sent' => 'success', 'failed' => 'danger', 'pending' => 'warning', default => 'gray' }),
                TextColumn::make('sent_at')->label('Sent')->dateTime('j M, H:i')->sortable(),
                IconColumn::make('opened_at')->label('Opened')->boolean()->state(fn ($record) => $record->opened_at !== null),
                TextColumn::make('open_count')->label('Opens'),
                IconColumn::make('clicked_at')->label('Clicked')->boolean()->state(fn ($record) => $record->clicked_at !== null),
                TextColumn::make('click_count')->label('Clicks'),
                TextColumn::make('error')->limit(50)->tooltip(fn ($record) => $record->error)->toggleable(),
            ])
            ->defaultSort('id', 'desc')
            ->filters([
                SelectFilter::make('campaign_id')->label('Campaign')->relationship('campaign', 'name'),
                SelectFilter::make('status')->options(['pending' => 'Pending', 'sent' => 'Sent', 'failed' => 'Failed', 'skipped' => 'Skipped']),
                TernaryFilter::make('opened')->label('Opened')
                    ->queries(true: fn ($q) => $q->whereNotNull('opened_at'), false: fn ($q) => $q->whereNull('opened_at'), blank: fn ($q) => $q),
                TernaryFilter::make('clicked')->label('Clicked')
                    ->queries(true: fn ($q) => $q->whereNotNull('clicked_at'), false: fn ($q) => $q->whereNull('clicked_at'), blank: fn ($q) => $q),
            ])
            ->recordUrl(null);
    }

    public static function getPages(): array
    {
        return ['index' => ListCampaignRecipients::route('/')];
    }

    public static function canCreate(): bool
    {
        return false;
    }
}