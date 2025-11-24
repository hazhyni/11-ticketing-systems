<?php

namespace App\Filament\Resources\Currencies\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class CurrenciesForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Grid::make(1)
                    ->columns([
                        'sm' => 1,
                        'xl' => 1,
                        '2xl' => 1,
                    ])
                    ->schema([
                        Toggle::make('is_active')
                            ->label('Aktifkan Currency?')
                            ->onColor('success')
                            ->offColor('danger')
                            ->onIcon(Heroicon::CheckCircle)
                            ->offIcon(Heroicon::XCircle)
                            ->inline(false),
                        TextInput::make('name')->label('Currency Name')->required(),
                        TextInput::make('code')->label('Currency Code')->required()->unique(),
                        TextInput::make('symbol')->label('Currency Symbol'),
                        TextInput::make('decimal_places')
                            ->label('Decimal Places')
                            ->numeric()
                            ->minValue(0)
                            ->maxValue(8)
                            ->default(2),
                        TextInput::make('country')->label('Country'),
                        TextInput::make('exchange_rate')->label('Exchange Rate')->numeric()->default(1.000000),

                    ]),
            ]);
    }
}
