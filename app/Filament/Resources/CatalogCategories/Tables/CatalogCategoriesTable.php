<?php

namespace App\Filament\Resources\CatalogCategories\Tables;

use App\Modules\Catalog\Infrastructure\Persistence\Eloquent\CategoryModel;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class CatalogCategoriesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->label('Категория')->searchable()->sortable(),
                TextColumn::make('slug')->label('URL'),
                TextColumn::make('position')->label('Позиция')->sortable(),
                TextColumn::make('products_count')->label('Товаров')->counts('products'),
                IconColumn::make('published')->label('Витрина')->boolean(),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                ActionGroup::make([
                    ViewAction::make()->label('Открыть'),
                    EditAction::make(),
                    DeleteAction::make()
                        ->disabled(fn (CategoryModel $record): bool => $record->products()->exists())
                        ->tooltip('Сначала перенесите товары в другую категорию.'),
                ]),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
