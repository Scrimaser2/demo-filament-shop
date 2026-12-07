<?php

declare(strict_types=1);

namespace App\Filament\Resources\OrderModels\Schemas;

use App\Models\User;
use App\Modules\Catalog\Infrastructure\Persistence\Eloquent\ProductModel;
use App\Modules\Orders\Domain\Enums\OrderStatus;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;

final class OrderModelForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Данные заказа')->columnSpanFull()->columns(2)->schema([
                Select::make('user_id')
                    ->label('Аккаунт покупателя')
                    ->options(fn (): array => User::query()
                        ->where('is_admin', false)
                        ->orderBy('name')
                        ->get()
                        ->mapWithKeys(fn (User $user): array => [$user->id => $user->name.' — '.$user->email])
                        ->all())
                    ->searchable()
                    ->live()
                    ->afterStateUpdated(function (Set $set, ?int $state): void {
                        if ($state === null) {
                            return;
                        }

                        $buyer = User::query()->where('is_admin', false)->find($state);

                        if ($buyer !== null) {
                            $set('customer_name', $buyer->name);
                            $set('email', $buyer->email);
                        }
                    }),
                Select::make('status')
                    ->label('Статус')
                    ->options(OrderStatus::options())
                    ->default(OrderStatus::New->value)
                    ->required(),
                TextInput::make('customer_name')->label('Имя в заказе')->required()->maxLength(160),
                TextInput::make('email')->label('Электронная почта')->email()->required()->maxLength(190),
                TextInput::make('phone')->label('Телефон')->tel()->required()->maxLength(40),
                Textarea::make('address')->label('Адрес')->required()->maxLength(500)->rows(2)->columnSpanFull(),
            ]),
            Section::make('Товары')->columnSpanFull()->schema([
                Repeater::make('items')
                    ->label('Позиции заказа')
                    ->defaultItems(1)
                    ->minItems(1)
                    ->addActionLabel('Добавить товар')
                    ->columns(2)
                    ->schema([
                        Select::make('product_id')
                            ->label('Товар')
                            ->options(fn (): array => ProductModel::query()
                                ->where('published', true)
                                ->orderBy('name')
                                ->get()
                                ->mapWithKeys(fn (ProductModel $product): array => [
                                    $product->id => $product->name.' · '.$product->sku.' · '.number_format($product->price_minor / 100, 2, ',', ' ').' ₽ · остаток '.$product->stock,
                                ])
                                ->all())
                            ->searchable()
                            ->required(),
                        TextInput::make('quantity')
                            ->label('Количество')
                            ->numeric()
                            ->integer()
                            ->minValue(1)
                            ->default(1)
                            ->required(),
                    ]),
            ]),
        ]);
    }
}
