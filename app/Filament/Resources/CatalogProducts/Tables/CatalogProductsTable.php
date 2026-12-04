<?php

namespace App\Filament\Resources\CatalogProducts\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class CatalogProductsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->label('Товар')->searchable()->sortable()->limit(42),
                TextColumn::make('sku')->label('Артикул')->searchable(),
                TextColumn::make('category.name')->label('Категория')->sortable(),
                TextColumn::make('price_minor')->label('Цена')->numeric()->sortable()
                    ->formatStateUsing(fn (int $state): string => number_format($state / 100, 2, ',', ' ').' ₽'),
                TextColumn::make('stock')->label('Остаток')->sortable(),
                IconColumn::make('published')->label('Витрина')->boolean(),
                IconColumn::make('featured')->label('Рекомендуем')->boolean(),
            ])
            ->filters([
                SelectFilter::make('category')->label('Категория')->relationship('category', 'name'),
                SelectFilter::make('published')->label('Статус')->options([true => 'Опубликован', false => 'Черновик']),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
