<?php

namespace App\Filament\Resources\OrderModels\Tables;

use App\Modules\Orders\Domain\Enums\OrderStatus;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class OrderModelsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('number')->label('Номер')->searchable()->sortable()->copyable(),
                TextColumn::make('user.name')->label('Покупатель')->placeholder('Гость')->searchable()->sortable(),
                TextColumn::make('customer_name')->label('Клиент')->searchable()->sortable(),
                TextColumn::make('phone')->label('Телефон')->sortable(),
                TextColumn::make('total_minor')->label('Сумма')->sortable()
                    ->formatStateUsing(fn (int $state): string => number_format($state / 100, 2, ',', ' ').' ₽'),
                TextColumn::make('status')->label('Статус')->badge()->sortable()
                    ->formatStateUsing(fn (OrderStatus $state): string => $state->label())
                    ->color(fn (OrderStatus $state): string => match ($state) {
                        OrderStatus::New => 'warning',
                        OrderStatus::Processing => 'info',
                        OrderStatus::Completed => 'success',
                        OrderStatus::Cancelled => 'danger',
                    }),
                TextColumn::make('created_at')->label('Создан')->dateTime('d.m.Y H:i')->sortable(),
            ])
            ->filters([
                Filter::make('today')
                    ->label('За сегодня')
                    ->query(fn (Builder $query): Builder => $query->whereDate('created_at', today())),
                SelectFilter::make('status')->label('Статус')->options(OrderStatus::options()),
            ])
            ->recordActions([
                ViewAction::make()->label('Открыть'),
            ]);
    }
}
