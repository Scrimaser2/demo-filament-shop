<?php

namespace App\Filament\Resources\CatalogUnits\Tables;

use App\Modules\Catalog\Infrastructure\Persistence\Eloquent\CatalogUnitModel;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Facades\DB;

class CatalogUnitsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->label('Единица измерения')->searchable()->sortable(),
                TextColumn::make('position')->label('Позиция')->sortable(),
                TextColumn::make('products_count')
                    ->label('Товаров используют')
                    ->state(fn (CatalogUnitModel $record): int => DB::table('catalog_products')->where('unit', $record->name)->count()),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make()
                    ->disabled(fn (CatalogUnitModel $record): bool => DB::table('catalog_products')->where('unit', $record->name)->exists())
                    ->tooltip('Единицу можно удалить, когда она не назначена товарам.'),
            ]);
    }
}
