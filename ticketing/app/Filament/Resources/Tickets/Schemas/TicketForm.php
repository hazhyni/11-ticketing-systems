<?php

namespace App\Filament\Resources\Tickets\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\ToggleButtons;
use Filament\Schemas\Schema;

class TicketForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('ticket_code')
                    ->label('Ticket Code')
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->maxLength(255),
                TextInput::make('ticket_title')
                    ->label('Title')
                    ->required()
                    ->maxLength(255),

                DatePicker::make('ticket_due')
                    ->label('Due Date')
                    ->required()
                    ->date(),

                TextInput::make('cost_estimate')
                    ->label('Cost Estimate')
                    ->required()
                    ->numeric(),
                DatePicker::make('started_date')
                    ->label('Started Date')
                    ->required()
                    ->date(),
                DatePicker::make('resolved_date')
                    ->label('Resolved Date')
                    ->date(),
                ToggleButtons::make('has_safety_impact')
                    ->label('Has Safety Impact')
                    ->boolean(),
                DatePicker::make('closed_date')
                    ->label('Closed Date')
                    ->date(),

                Textarea::make('ticket_description')
                    ->label('Description')
                    ->required()
                    ->maxLength(65535),
            ]);
    }
}
