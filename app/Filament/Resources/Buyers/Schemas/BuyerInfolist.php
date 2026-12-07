<?php

namespace App\Filament\Resources\Buyers\Schemas;

use App\Models\User;
use App\Modules\Orders\Domain\Enums\OrderStatus;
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
            Section::make('Заказы')->schema([
                TextEntry::make('orders')
                    ->label('Заказы покупателя')
                    ->listWithLineBreaks()
                    ->state(fn (User $record): array => $record->orders()
                        ->latest()
                        ->get()
                        ->map(fn ($order): string => $order->number.' · '.$order->status->label().' · '.number_format($order->total_minor / 100, 2, ',', ' ').' ₽')
                        ->all()),
            ]),
        ]);
    }
}
