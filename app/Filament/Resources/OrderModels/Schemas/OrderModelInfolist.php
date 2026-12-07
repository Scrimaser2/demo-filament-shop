<?php

namespace App\Filament\Resources\OrderModels\Schemas;

use App\Filament\Resources\CatalogProducts\CatalogProductResource;
use App\Modules\Orders\Domain\Enums\OrderStatus;
use App\Modules\Orders\Infrastructure\Persistence\Eloquent\OrderLineModel;
use App\Modules\Orders\Infrastructure\Persistence\Eloquent\OrderModel as OrderRecord;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class OrderModelInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Заказ')->columns(2)->schema([
                    TextEntry::make('number')->label('Номер'),
                    TextEntry::make('user.name')->label('Аккаунт покупателя')->placeholder('Гость'),
                    TextEntry::make('status')->label('Статус')->badge()
                        ->formatStateUsing(fn (OrderStatus $state): string => $state->label()),
                    TextEntry::make('customer_name')->label('Имя в заказе'),
                    TextEntry::make('email')->label('Почта'),
                    TextEntry::make('phone')->label('Телефон'),
                    TextEntry::make('address')->label('Адрес')->columnSpanFull(),
                    TextEntry::make('total_minor')->label('Сумма')->formatStateUsing(fn (int $state): string => number_format($state / 100, 2, ',', ' ').' ₽'),
                    TextEntry::make('created_at')->label('Дата')->dateTime('d.m.Y H:i'),
                ]),
                Section::make('Состав заказа')->schema([
                    RepeatableEntry::make('lines')
                        ->label('Товары')
                        ->contained(false)
                        ->state(fn (OrderRecord $record) => $record->lines()->with('product')->get())
                        ->schema([
                            TextEntry::make('name')
                                ->hiddenLabel()
                                ->url(fn (OrderLineModel $record): ?string => $record->product
                                    ? CatalogProductResource::getUrl('edit', ['record' => $record->product])
                                    : null)
                                ->color('primary')
                                ->weight(\Filament\Support\Enums\FontWeight::Medium)
                                ->formatStateUsing(fn (string $state, OrderLineModel $record): string => $state
                                    .' × '.$record->quantity
                                    .' — '.number_format($record->total_minor / 100, 2, ',', ' ').' ₽'),
                        ]),
                ]),
            ]);
    }
}
