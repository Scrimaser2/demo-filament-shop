<?php

namespace App\Filament\Resources\OrderModels\Schemas;

use App\Filament\Resources\CatalogProducts\CatalogProductResource;
use App\Modules\Orders\Domain\Enums\OrderStatus;
use App\Modules\Orders\Infrastructure\Persistence\Eloquent\OrderLineModel;
use App\Modules\Orders\Infrastructure\Persistence\Eloquent\OrderModel as OrderRecord;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\RepeatableEntry\TableColumn;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;

class OrderModelInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Grid::make(['default' => 1, 'xl' => 4])
                    ->schema([
                        Tabs::make('Разделы заказа')
                            ->tabs([
                                Tab::make('Заказ')->schema([
                                    Section::make('Покупатель')->columns(2)->schema([
                                        TextEntry::make('user.name')->label('Аккаунт покупателя')->placeholder('Гость'),
                                        TextEntry::make('customer_name')->label('Имя в заказе'),
                                        TextEntry::make('email')->label('Почта'),
                                        TextEntry::make('phone')->label('Телефон'),
                                        TextEntry::make('address')->label('Адрес')->columnSpanFull(),
                                    ]),
                                ]),
                                Tab::make('Состав заказа')->schema([
                                    RepeatableEntry::make('lines')
                                        ->hiddenLabel()
                                        ->contained(false)
                                        ->extraAttributes(['class' => 'order-lines-table'])
                                        ->table([
                                            TableColumn::make('Товар'),
                                            TableColumn::make('Артикул'),
                                            TableColumn::make('Количество'),
                                            TableColumn::make('Цена за шт.'),
                                            TableColumn::make('Сумма'),
                                        ])
                                        ->state(fn (OrderRecord $record) => $record->lines()->with('product')->get())
                                        ->schema([
                                            TextEntry::make('name')
                                                ->hiddenLabel()
                                                ->url(fn (OrderLineModel $record): ?string => $record->product
                                                    ? CatalogProductResource::getUrl('edit', ['record' => $record->product])
                                                    : null)
                                                ->color('primary')
                                                ->weight(\Filament\Support\Enums\FontWeight::Medium),
                                            TextEntry::make('sku')->hiddenLabel(),
                                            TextEntry::make('quantity')
                                                ->hiddenLabel()
                                                ->formatStateUsing(fn (int $state, OrderLineModel $record): string => $state.' '.$record->unit),
                                            TextEntry::make('price_minor')
                                                ->hiddenLabel()
                                                ->formatStateUsing(fn (int $state): string => number_format($state / 100, 2, ',', ' ').' ₽'),
                                            TextEntry::make('total_minor')
                                                ->hiddenLabel()
                                                ->formatStateUsing(fn (int $state): string => number_format($state / 100, 2, ',', ' ').' ₽'),
                                        ]),
                                ]),
                            ])
                            ->persistTabInQueryString('order-tab')
                            ->columnSpan(['xl' => 3]),
                        Grid::make(1)
                            ->schema([
                                Section::make('Сводка заказа')->schema([
                                    TextEntry::make('number')->label('Номер'),
                                    TextEntry::make('status')->label('Статус')->badge()
                                        ->formatStateUsing(fn (OrderStatus $state): string => $state->label()),
                                    TextEntry::make('total_minor')->label('Сумма')->formatStateUsing(fn (int $state): string => number_format($state / 100, 2, ',', ' ').' ₽'),
                                    TextEntry::make('created_at')->label('Дата')->dateTime('d.m.Y H:i'),
                                ]),
                            ])
                            ->columnSpan(['xl' => 1]),
                    ])
                    ->columnSpanFull(),
            ]);
    }
}
