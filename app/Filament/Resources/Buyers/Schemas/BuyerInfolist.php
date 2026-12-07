<?php

namespace App\Filament\Resources\Buyers\Schemas;

use App\Filament\Resources\OrderModels\OrderModelResource;
use App\Models\User;
use App\Modules\Orders\Domain\Enums\OrderStatus;
use App\Modules\Orders\Infrastructure\Persistence\Eloquent\OrderModel;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class BuyerInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Покупатель')->columns(2)->schema([
                TextEntry::make('name')->label('Имя'),
                TextEntry::make('email')->label('Электронная почта'),
                TextEntry::make('created_at')->label('Зарегистрирован')->dateTime('d.m.Y H:i'),
                TextEntry::make('orders_count')
                    ->label('Заказов')
                    ->state(fn (User $record): int => $record->orders()->count()),
            ]),
            Section::make('Заказы покупателя')
                ->compact()
                ->description('Список заказов, оформленных из аккаунта покупателя.')
                ->extraAttributes([
                    'style' => 'position: sticky; top: 1rem; align-self: start; max-height: calc(100vh - 2rem); overflow-y: auto; z-index: 10;',
                ])
                ->schema([
                    RepeatableEntry::make('orders')
                        ->hiddenLabel()
                        ->columns(1)
                        ->contained(false)
                        ->schema([
                            TextEntry::make('number')
                                ->label('Номер заказа')
                                ->inlineLabel()
                                ->url(fn (OrderModel $record): string => OrderModelResource::getUrl('view', ['record' => $record]))
                                ->color('primary')
                                ->weight(\Filament\Support\Enums\FontWeight::Medium),
                            TextEntry::make('created_at')
                                ->label('Дата')
                                ->inlineLabel()
                                ->dateTime('d.m.Y H:i'),
                            TextEntry::make('status')
                                ->label('Статус')
                                ->inlineLabel()
                                ->formatStateUsing(fn (OrderStatus $state): string => $state->label())
                                ->badge()
                                ->color(fn (OrderStatus $state): string => match ($state) {
                                    OrderStatus::New => 'warning',
                                    OrderStatus::Processing => 'info',
                                    OrderStatus::Completed => 'success',
                                    OrderStatus::Cancelled => 'danger',
                                }),
                            TextEntry::make('total_minor')
                                ->label('Сумма')
                                ->inlineLabel()
                                ->extraAttributes([
                                    'style' => 'border-bottom: 1px solid rgb(63 63 70); padding-bottom: .75rem; margin-bottom: .75rem;',
                                ])
                                ->alignEnd()
                                ->formatStateUsing(fn (int $state): string => number_format($state / 100, 2, ',', ' ').' ₽'),
                        ])
                        ->state(fn (User $record) => $record->orders()->latest()->get()),
                ]),
        ]);
    }
}
