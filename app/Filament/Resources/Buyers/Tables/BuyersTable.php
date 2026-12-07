<?php

namespace App\Filament\Resources\Buyers\Tables;

use Filament\Actions\ActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class BuyersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->label('Покупатель')->searchable()->sortable(),
                TextColumn::make('email')->label('Электронная почта')->searchable(),
                TextColumn::make('orders_count')->label('Заказов')->sortable(),
                TextColumn::make('created_at')->label('Зарегистрирован')->dateTime('d.m.Y H:i')->sortable(),
            ])
            ->recordActions([
                ActionGroup::make([
                    ViewAction::make()->label('Открыть'),
                    EditAction::make(),
                    DeleteAction::make()
                        ->modalDescription('Аккаунт покупателя будет удалён. Его заказы сохранятся.'),
                ]),
            ]);
    }
}
