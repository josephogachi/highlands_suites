<?php

namespace App\Filament\Resources\Reviews\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ReviewsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->searchable(),
                TextColumn::make('stay_date')
                    ->searchable(),
                TextColumn::make('room_no')
                    ->searchable(),
                TextColumn::make('phone')
                    ->searchable(),
                TextColumn::make('room_rating')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('food_rating')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('service_rating')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('wifi_rating')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('location_rating')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('value_rating')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('checkout_rating')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('staff_rating')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('overall_rating')
                    ->numeric()
                    ->sortable(),
                IconColumn::make('contact_me')
                    ->boolean(),
                IconColumn::make('handled')
                    ->boolean(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
