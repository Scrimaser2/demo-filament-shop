<?php

namespace App\Filament\Resources\CatalogCategories;

use App\Filament\Resources\CatalogCategories\Pages\CreateCatalogCategory;
use App\Filament\Resources\CatalogCategories\Pages\EditCatalogCategory;
use App\Filament\Resources\CatalogCategories\Pages\ListCatalogCategories;
use App\Filament\Resources\CatalogCategories\Schemas\CatalogCategoryForm;
use App\Filament\Resources\CatalogCategories\Tables\CatalogCategoriesTable;
use App\Modules\Catalog\Infrastructure\Persistence\Eloquent\CategoryModel;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class CatalogCategoryResource extends Resource
{
    protected static ?string $model = CategoryModel::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'name';

    protected static ?string $navigationLabel = 'Категории';

    protected static ?string $modelLabel = 'категория';

    protected static ?string $pluralModelLabel = 'категории';

    public static function form(Schema $schema): Schema
    {
        return CatalogCategoryForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CatalogCategoriesTable::configure($table);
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
            'index' => ListCatalogCategories::route('/'),
            'create' => CreateCatalogCategory::route('/create'),
            'edit' => EditCatalogCategory::route('/{record}/edit'),
        ];
    }
}
