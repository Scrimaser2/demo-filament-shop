<?php

namespace App\Filament\Resources\CatalogCharacteristics\Tables;

use App\Modules\Catalog\Infrastructure\Persistence\Eloquent\CharacteristicModel;
use Filament\Actions\ActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class CatalogCharacteristicsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->label('Характеристика')->searchable()->sortable(),
                TextColumn::make('unit')->label('Единица значения')->placeholder('—'),
                TextColumn::make('product_values_count')->label('Товаров используют')->counts('productValues')->sortable(),
                TextColumn::make('position')->label('Позиция')->sortable(),
            ])
            ->recordActions([
                ActionGroup::make([
                    ViewAction::make()->label('Открыть'),
                    EditAction::make(),
                    DeleteAction::make()
                        ->disabled(fn (CharacteristicModel $record): bool => $record->productValues()->exists())
                        ->tooltip('Сначала удалите характеристику у товаров.'),
                ]),
            ]);
    }
}
