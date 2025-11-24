<?php

namespace App\Filament\Resources\WorkPackages;

use App\Filament\Resources\WorkPackages\Pages\CreateWorkPackage;
use App\Filament\Resources\WorkPackages\Pages\EditWorkPackage;
use App\Filament\Resources\WorkPackages\Pages\ListWorkPackages;
use App\Filament\Resources\WorkPackages\Pages\ViewWorkPackage;
use App\Filament\Resources\WorkPackages\Schemas\WorkPackageForm;
use App\Filament\Resources\WorkPackages\Schemas\WorkPackageInfolist;
use App\Filament\Resources\WorkPackages\Tables\WorkPackagesTable;
use App\Models\WorkPackageModel;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class WorkPackageResource extends Resource
{
    protected static ?string $model = WorkPackageModel::class;

    protected static ?string $navigationLabel = 'Work Package';

    protected static ?string $modelLabel = 'Daftar Pekerjaan';

    protected static ?int $navigationSort = 2;

    protected static string|UnitEnum|null $navigationGroup = 'Master Data';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::RectangleStack;

    public static function form(Schema $schema): Schema
    {
        return WorkPackageForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return WorkPackageInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return WorkPackagesTable::configure($table);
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
            'index' => ListWorkPackages::route('/'),
            'create' => CreateWorkPackage::route('/create'),
            'view' => ViewWorkPackage::route('/{record}'),
            'edit' => EditWorkPackage::route('/{record}/edit'),
        ];
    }
}
