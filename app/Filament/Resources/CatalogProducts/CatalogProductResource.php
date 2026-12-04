<?php

namespace App\Filament\Resources\CatalogProducts;

use App\Filament\Resources\CatalogProducts\Pages\CreateCatalogProduct;
use App\Filament\Resources\CatalogProducts\Pages\EditCatalogProduct;
use App\Filament\Resources\CatalogProducts\Pages\ListCatalogProducts;
use App\Filament\Resources\CatalogProducts\Schemas\CatalogProductForm;
use App\Filament\Resources\CatalogProducts\Tables\CatalogProductsTable;
use App\Modules\Catalog\Infrastructure\Persistence\Eloquent\ProductModel;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class CatalogProductResource extends Resource
{
    protected static ?string $model = ProductModel::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'name';

    protected static ?string $navigationLabel = 'Товары';

    protected static ?string $modelLabel = 'товар';

    protected static ?string $pluralModelLabel = 'товары';

    public static function form(Schema $schema): Schema
    {
        return CatalogProductForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CatalogProductsTable::configure($table);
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
            'index' => ListCatalogProducts::route('/'),
            'create' => CreateCatalogProduct::route('/create'),
            'edit' => EditCatalogProduct::route('/{record}/edit'),
        ];
    }
}
