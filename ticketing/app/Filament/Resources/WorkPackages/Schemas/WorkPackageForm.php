<?php

namespace App\Filament\Resources\WorkPackages\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class WorkPackageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('work_package_code')
                    ->label('Work Package Code')
                    ->required()
                    ->maxLength(255),
                TextInput::make('work_package_name')
                    ->label('Work Package Name')
                    ->required()
                    ->maxLength(255),
                Textarea::make('work_package_description')
                    ->label('Work Package Description')
                    ->required()
                    ->maxLength(65535),
                DatePicker::make('work_package_baseline_start_date')
                    ->label('Baseline Start Date')
                    ->required()
                    ->date(),
                DatePicker::make('work_package_baseline_end_date')
                    ->label('Baseline End Date')
                    ->required()
                    ->date(),
                DatePicker::make('work_package_actual_start_date')
                    ->label('Actual Start Date')
                    ->date(),
                DatePicker::make('work_package_actual_end_date')
                    ->label('Actual End Date')
                    ->date(),
            ]);
    }
}
