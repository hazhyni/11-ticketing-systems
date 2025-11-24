<?php

namespace App\Filament\Resources\Projects\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ProjectsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                // TextColumn::make('project_code')->label('Project Code')->sortable()->searchable(),
                TextColumn::make('project_name')->label('Project Name')->sortable()->searchable(),
                // TextColumn::make('project_description')->label('Description'),
                TextColumn::make('project_status')->label('Status')->sortable()->searchable(),
                // TextColumn::make('project_type')->label('Type')->sortable()->searchable(),
                TextColumn::make('project_start_date')->label('Start Date')->date()->sortable(),
                TextColumn::make('project_end_date')->label('End Date')->date()->sortable(),
                TextColumn::make('vendors.vendor_name')->label('Vendor Name')->sortable()->searchable(),
                TextColumn::make('project_budget')->label('Budget')->sortable(),
                TextColumn::make('currency.name')->label('Currency')->sortable()->searchable(),
                TextColumn::make('project_manager')->label('Project Manager')->sortable()->searchable(),
                // TextColumn::make('created_at')->label('Created At')->dateTime()->sortable(),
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
