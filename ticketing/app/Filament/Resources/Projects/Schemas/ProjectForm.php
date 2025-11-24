<?php

namespace App\Filament\Resources\Projects\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ProjectForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Grid::make(2)
                    ->schema([
                        Section::make('Management Info')
                            ->schema([

                                Select::make('vendors')
                                    ->label('Vendor')
                                    ->relationship('vendors', 'vendor_name') // 'vendors' = nama relasi, 'vendor_name' = kolom di vendor_models
                                    ->multiple()
                                    ->searchable()
                                    ->required()->preload(),
                                TextInput::make('project_manager')->label('Project Manager')->required(),
                            ]),
                        Section::make('Project Details')
                            ->schema([
                                TextInput::make('project_code')->label('Project Code')->required()->unique(),
                                TextInput::make('project_name')->label('Project Name')->required(),
                                Select::make('project_status')
                                    ->options([
                                        'Planning' => 'On Progress',
                                        'Execution' => 'Execution',
                                        'Closed' => 'Closed',
                                    ]),
                                TextInput::make('project_type')->label('Project Type'),
                                DateTimePicker::make('project_start_date')->label('Start Date')->date(),
                                DateTimePicker::make('project_end_date')->label('End Date')->date(),
                                TextInput::make('project_budget')->label('Budget')->numeric(),
                                Select::make('currency_id')
                                    ->label('Currency')
                                    ->relationship('currency', 'name') // 'vendors' = nama relasi, 'vendor_name' = kolom di vendor_models
                                    ->searchable()
                                    ->required(),
                                Textarea::make('project_description')->label('Description'),
                            ]),

                    ])->columnSpan('full'),
            ]);
    }
}
