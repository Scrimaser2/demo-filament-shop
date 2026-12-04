<?php

namespace App\Filament\Resources\OrderModels\Tables;

use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class OrderModelsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('number')->label('Номер')->searchable()->copyable(),
                TextColumn::make('customer_name')->label('Клиент')->searchable(),
                TextColumn::make('phone')->label('Телефон'),
                TextColumn::make('total_minor')->label('Сумма')->sortable()
                    ->formatStateUsing(fn (int $state): string => number_format($state / 100, 2, ',', ' ').' ₽'),
                TextColumn::make('status')->label('Статус')->badge(),
                TextColumn::make('created_at')->label('Создан')->dateTime('d.m.Y H:i')->sortable(),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                ViewAction::make()->label('Открыть'),
            ]);
    }
}
