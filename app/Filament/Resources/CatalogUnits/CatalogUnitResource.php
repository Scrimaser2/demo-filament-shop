<?php

namespace App\Filament\Resources\CatalogUnits;

use App\Filament\Resources\CatalogUnits\Pages\CreateCatalogUnit;
use App\Filament\Resources\CatalogUnits\Pages\EditCatalogUnit;
use App\Filament\Resources\CatalogUnits\Pages\ListCatalogUnits;
use App\Filament\Resources\CatalogUnits\Schemas\CatalogUnitForm;
use App\Filament\Resources\CatalogUnits\Tables\CatalogUnitsTable;
use App\Modules\Catalog\Infrastructure\Persistence\Eloquent\CatalogUnitModel;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class CatalogUnitResource extends Resource
{
    protected static ?string $model = CatalogUnitModel::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedScale;

    protected static ?string $recordTitleAttribute = 'name';

    protected static ?string $navigationLabel = 'Единицы измерения';

    protected static string|UnitEnum|null $navigationGroup = 'Справочники';

    protected static ?string $modelLabel = 'единица измерения';

    protected static ?string $pluralModelLabel = 'единицы измерения';

    public static function form(Schema $schema): Schema
    {
        return CatalogUnitForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CatalogUnitsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListCatalogUnits::route('/'),
            'create' => CreateCatalogUnit::route('/create'),
            'edit' => EditCatalogUnit::route('/{record}/edit'),
        ];
    }
}
