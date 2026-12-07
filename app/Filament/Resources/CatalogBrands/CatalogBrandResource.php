<?php

namespace App\Filament\Resources\CatalogBrands;

use App\Filament\Resources\CatalogBrands\Pages\CreateCatalogBrand;
use App\Filament\Resources\CatalogBrands\Pages\EditCatalogBrand;
use App\Filament\Resources\CatalogBrands\Pages\ListCatalogBrands;
use App\Filament\Resources\CatalogBrands\Schemas\CatalogBrandForm;
use App\Filament\Resources\CatalogBrands\Tables\CatalogBrandsTable;
use App\Modules\Catalog\Infrastructure\Persistence\Eloquent\BrandModel;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class CatalogBrandResource extends Resource
{
    protected static ?string $model = BrandModel::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedTag;

    protected static ?string $recordTitleAttribute = 'name';

    protected static ?string $navigationLabel = 'Бренды';

    protected static string|UnitEnum|null $navigationGroup = 'Справочники';

    protected static ?string $modelLabel = 'бренд';

    protected static ?string $pluralModelLabel = 'бренды';

    public static function form(Schema $schema): Schema
    {
        return CatalogBrandForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CatalogBrandsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListCatalogBrands::route('/'),
            'create' => CreateCatalogBrand::route('/create'),
            'edit' => EditCatalogBrand::route('/{record}/edit'),
        ];
    }
}
