<?php

declare(strict_types=1);

namespace App\Filament\Resources\OrderModels\Pages;

use App\Filament\Resources\OrderModels\OrderModelResource;
use App\Models\User;
use App\Modules\Catalog\Infrastructure\Persistence\Eloquent\ProductModel;
use App\Modules\Orders\Domain\Enums\OrderStatus;
use App\Modules\Orders\Infrastructure\Persistence\Eloquent\OrderModel;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

final class CreateOrderModel extends CreateRecord
{
    protected static string $resource = OrderModelResource::class;

    protected static ?string $title = 'Добавить заказ';

    /** @param array<string, mixed> $data */
    protected function handleRecordCreation(array $data): Model
    {
        $items = $data['items'] ?? [];
        unset($data['items']);

        $status = OrderStatus::tryFrom((string) ($data['status'] ?? OrderStatus::New->value));

        if ($status === null) {
            throw ValidationException::withMessages(['data.status' => 'Выберите корректный статус заказа.']);
        }

        $userId = $data['user_id'] ?? null;

        if ($userId !== null && ! User::query()->where('is_admin', false)->whereKey($userId)->exists()) {
            throw ValidationException::withMessages(['data.user_id' => 'Выберите покупателя из списка.']);
        }

        return DB::transaction(function () use ($data, $items, $status): OrderModel {
            $productIds = collect($items)->pluck('product_id')->filter()->map(fn ($id): int => (int) $id)->unique();
            $products = ProductModel::query()->whereIn('id', $productIds)->lockForUpdate()->get()->keyBy('id');
            $requestedQuantities = collect($items)
                ->groupBy(fn (array $item): int => (int) ($item['product_id'] ?? 0))
                ->map(fn ($productItems): int => $productItems->sum(fn (array $item): int => (int) ($item['quantity'] ?? 0)));
            $total = 0;
            $lines = [];

            foreach ($items as $index => $item) {
                $product = $products->get((int) ($item['product_id'] ?? 0));
                $quantity = (int) ($item['quantity'] ?? 0);

                if ($product === null || ! $product->published) {
                    throw ValidationException::withMessages([
                        "data.items.{$index}.product_id" => 'Выберите опубликованный товар.',
                    ]);
                }

                if ($quantity < 1 || ($status !== OrderStatus::Cancelled && $product->stock < $requestedQuantities->get($product->id, 0))) {
                    throw ValidationException::withMessages([
                        "data.items.{$index}.quantity" => "Недостаточный остаток товара «{$product->name}». Доступно: {$product->stock}.",
                    ]);
                }

                $lineTotal = $product->price_minor * $quantity;
                $total += $lineTotal;
                $lines[] = [
                    'product' => $product,
                    'quantity' => $quantity,
                    'total_minor' => $lineTotal,
                ];
            }

            do {
                $number = 'M'.Str::upper(Str::random(12));
            } while (OrderModel::query()->where('number', $number)->exists());

            $order = OrderModel::query()->create([
                'user_id' => $data['user_id'] ?? null,
                'number' => $number,
                'idempotency_key' => hash('sha256', 'manual-admin-order:'.Str::uuid()),
                'customer_name' => $data['customer_name'],
                'email' => $data['email'],
                'phone' => $data['phone'],
                'address' => $data['address'],
                'currency' => 'RUB',
                'total_minor' => $total,
                'status' => $status->value,
            ]);

            foreach ($lines as $line) {
                /** @var ProductModel $product */
                $product = $line['product'];
                $quantity = $line['quantity'];

                $order->lines()->create([
                    'product_id' => $product->id,
                    'name' => $product->name,
                    'sku' => $product->sku,
                    'unit' => $product->unit,
                    'price_minor' => $product->price_minor,
                    'quantity' => $quantity,
                    'total_minor' => $line['total_minor'],
                ]);

                if ($status !== OrderStatus::Cancelled) {
                    $product->decrement('stock', $quantity);
                }
            }

            return $order;
        }, attempts: 3);
    }

    protected function getCreatedNotification(): ?Notification
    {
        return Notification::make()->success()->title('Заказ создан');
    }
}
