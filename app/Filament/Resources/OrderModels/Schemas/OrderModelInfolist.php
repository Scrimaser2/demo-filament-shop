<?php

namespace App\Filament\Resources\OrderModels\Schemas;

use App\Modules\Orders\Domain\Enums\OrderStatus;
use App\Modules\Orders\Infrastructure\Persistence\Eloquent\OrderModel as OrderRecord;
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
                    TextEntry::make('user.name')->label('Покупатель')->placeholder('Гость'),
                    TextEntry::make('status')->label('Статус')->badge()
                        ->formatStateUsing(fn (OrderStatus $state): string => $state->label()),
                    TextEntry::make('customer_name')->label('Клиент'),
                    TextEntry::make('email')->label('Почта'),
                    TextEntry::make('phone')->label('Телефон'),
                    TextEntry::make('address')->label('Адрес')->columnSpanFull(),
                    TextEntry::make('total_minor')->label('Сумма')->formatStateUsing(fn (int $state): string => number_format($state / 100, 2, ',', ' ').' ₽'),
                    TextEntry::make('created_at')->label('Дата')->dateTime('d.m.Y H:i'),
                ]),
                Section::make('Состав заказа')->schema([
                    TextEntry::make('lines')->label('Товары')->listWithLineBreaks()->state(
                        fn (OrderRecord $record): array => $record->lines->map(fn ($line): string => $line->name.' × '.$line->quantity.' — '.number_format($line->total_minor / 100, 2, ',', ' ').' ₽')->all(),
                    ),
                ]),
            ]);
    }
}
