<?php

namespace App\Filament\Resources\Currencies;

use App\Filament\Resources\Currencies\Pages\CreateCurrencies;
use App\Filament\Resources\Currencies\Pages\EditCurrencies;
use App\Filament\Resources\Currencies\Pages\ListCurrencies;
use App\Filament\Resources\Currencies\Pages\ViewCurrencies;
use App\Filament\Resources\Currencies\Schemas\CurrenciesForm;
use App\Filament\Resources\Currencies\Schemas\CurrenciesInfolist;
use App\Filament\Resources\Currencies\Tables\CurrenciesTable;
use App\Models\Currency;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class CurrenciesResource extends Resource
{
    protected static ?string $model = Currency::class;

    protected static ?string $navigationLabel = 'Currency Management';

    protected static ?int $navigationSort = 4;

    protected static string|UnitEnum|null $navigationGroup = 'Settings';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::CurrencyDollar;

    public static function form(Schema $schema): Schema
    {
        return CurrenciesForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return CurrenciesInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CurrenciesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListCurrencies::route('/'),
            'create' => CreateCurrencies::route('/create'),
            'view' => ViewCurrencies::route('/{record}'),
            'edit' => EditCurrencies::route('/{record}/edit'),
        ];
    }
}
