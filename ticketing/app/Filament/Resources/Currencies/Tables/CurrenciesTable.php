<?php

namespace App\Filament\Resources\Currencies\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class CurrenciesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->label('Currency Name')->sortable()->searchable(),
                TextColumn::make('code')->label('Currency Code')->sortable()->searchable(),
                TextColumn::make('symbol')->label('Currency Symbol')->sortable()->searchable(),
                TextColumn::make('country')->label('Currency Country')->sortable()->searchable(),
                TextColumn::make('exchange_rate')->label('Currency Rate')->sortable()->searchable()
                    ->formatStateUsing(fn ($state, $record) => $record->symbol.' '.number_format($state, $record->decimal_places)),
                TextColumn::make('is_active')
                    ->label('Status')
                    ->formatStateUsing(fn ($record) => $record->is_active ? 'Aktif' : 'Tidak Aktif')
                    ->badge()
                    ->color(fn ($record) => $record->is_active ? 'success' : 'danger'),

            ])
            ->filters([
                //
            ])
            ->recordActions([
                ViewAction::make(),
                DeleteAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
