<?php

namespace App\Filament\Resources\WorkPackages\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class WorkPackagesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('work_package_code')->label('Code')->sortable()->searchable(),
                TextColumn::make('work_package_name')->label('Name')->sortable()->searchable(),
                TextColumn::make('work_package_baseline_start_date')->label('Baseline Start Date')->date()->sortable(),
                TextColumn::make('work_package_baseline_end_date')->label('Baseline End Date')->date()->sortable(),
                TextColumn::make('work_package_actual_start_date')->label('Actual Start Date')->date()->sortable(),
                TextColumn::make('work_package_actual_end_date')->label('Actual End Date')->date()->sortable(),
                TextColumn::make('work_package_description')->label('Description')->limit(50)->wrap(),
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
