<?php

namespace App\Filament\Resources\CatalogCharacteristics;

use App\Filament\Resources\CatalogCharacteristics\Pages\CreateCatalogCharacteristic;
use App\Filament\Resources\CatalogCharacteristics\Pages\EditCatalogCharacteristic;
use App\Filament\Resources\CatalogCharacteristics\Pages\ListCatalogCharacteristics;
use App\Filament\Resources\CatalogCharacteristics\Schemas\CatalogCharacteristicForm;
use App\Filament\Resources\CatalogCharacteristics\Tables\CatalogCharacteristicsTable;
use App\Modules\Catalog\Infrastructure\Persistence\Eloquent\CharacteristicModel;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class CatalogCharacteristicResource extends Resource
{
    protected static ?string $model = CharacteristicModel::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedAdjustmentsHorizontal;

    protected static ?string $recordTitleAttribute = 'name';

    protected static ?string $navigationLabel = 'Характеристики';

    protected static string|UnitEnum|null $navigationGroup = 'Справочники';

    protected static ?string $modelLabel = 'характеристика';

    protected static ?string $pluralModelLabel = 'характеристики';

    public static function form(Schema $schema): Schema
    {
        return CatalogCharacteristicForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CatalogCharacteristicsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListCatalogCharacteristics::route('/'),
            'create' => CreateCatalogCharacteristic::route('/create'),
            'edit' => EditCatalogCharacteristic::route('/{record}/edit'),
        ];
    }
}
