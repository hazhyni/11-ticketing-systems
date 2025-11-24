<?php

namespace App\Filament\Resources\Tickets\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;

class TicketsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('ticket_code')->label('Ticket Code')->sortable()->searchable(),
                TextColumn::make('ticket_title')->label('Title')->sortable()->searchable(),
                TextColumn::make('ticket_due')->label('Due Date')->sortable()->searchable(),
                TextColumn::make('has_safety_impact')->label('Safety Impact')->sortable()->formatStateUsing(fn ($state) => $state == 1 ? 'Yes' : 'No')->searchable(),
                TextColumn::make('cost_estimate')->label('Cost Estimate')->money('idr', true)->sortable(),
                TextColumn::make('started_date')->label('Started Date')->sortable(),
                TextColumn::make('resolved_date')->label('Resolved Date')->sortable(),
                TextColumn::make('closed_date')->label('Closed Date')->sortable(),
            ])
            ->filters([
                TrashedFilter::make(),
            ])
            ->recordActions([
                ViewAction::make(),
                DeleteAction::make(),
                EditAction::make(),
                ForceDeleteAction::make(),
                RestoreAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    ForceDeleteBulkAction::make(),
                    RestoreBulkAction::make(),
                ]),
            ]);
    }
}
