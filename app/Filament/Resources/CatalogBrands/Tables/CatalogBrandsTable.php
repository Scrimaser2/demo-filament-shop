<?php

namespace App\Filament\Resources\CatalogBrands\Tables;

use App\Modules\Catalog\Infrastructure\Persistence\Eloquent\BrandModel;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class CatalogBrandsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->label('Бренд')->searchable()->sortable(),
                TextColumn::make('slug')->label('Слаг')->searchable(),
                TextColumn::make('products_count')->label('Товаров')->counts('products')->sortable(),
                TextColumn::make('position')->label('Позиция')->sortable(),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make()
                    ->disabled(fn (BrandModel $record): bool => $record->products()->exists())
                    ->tooltip('Сначала назначьте товарам другой бренд.'),
            ]);
    }
}
