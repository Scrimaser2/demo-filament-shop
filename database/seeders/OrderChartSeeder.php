<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Modules\Catalog\Infrastructure\Persistence\Eloquent\ProductModel;
use App\Modules\Orders\Domain\Enums\OrderStatus;
use App\Modules\Orders\Infrastructure\Persistence\Eloquent\OrderModel;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

final class OrderChartSeeder extends Seeder
{
    public function run(): void
    {
        if (app()->environment('production')) {
            return;
        }

        $products = ProductModel::query()->where('published', true)->orderBy('id')->get();

        if ($products->isEmpty()) {
            $this->command?->warn('Нет опубликованных товаров. Сначала запустите CatalogSeeder.');

            return;
        }

        $customers = User::query()
            ->whereIn('email', collect(range(1, 20))->map(fn (int $number) => 'customer'.$number.'@example.test'))
            ->get()
            ->keyBy('email');

        if ($customers->isEmpty()) {
            $this->command?->warn('Нет демонстрационных покупателей. Сначала запустите BuyerSeeder.');

            return;
        }

        DB::transaction(function () use ($products, $customers): void {
            for ($daysAgo = 29; $daysAgo >= 0; $daysAgo--) {
                $date = today()->subDays($daysAgo);
                $dailyOrderCount = (($date->dayOfYear * 7 + $date->dayOfWeek) % 9 === 0)
                    ? 0
                    : (($date->dayOfYear + $date->dayOfWeek) % 4) + 1;

                for ($sequence = 1; $sequence <= $dailyOrderCount; $sequence++) {
                    $idempotencyKey = hash('sha256', 'demo-chart-order-'.$date->toDateString().'-'.$sequence);
                    $product = $products[($daysAgo + $sequence) % $products->count()];
                    $quantity = (($daysAgo + $sequence) % 3) + 1;
                    $createdAt = $date->copy()->setTime(9 + (($daysAgo + $sequence * 3) % 10), ($sequence * 13) % 60);
                    $customerNumber = (($daysAgo + $sequence) % 20) + 1;
                    $customerEmail = 'customer'.$customerNumber.'@example.test';
                    $customer = $customers->get($customerEmail);

                    if ($customer === null) {
                        continue;
                    }

                    $order = OrderModel::query()->firstOrCreate(
                        ['idempotency_key' => $idempotencyKey],
                        [
                            'number' => 'D'.strtoupper(substr($idempotencyKey, 0, 12)),
                            'customer_name' => $customer->name,
                            'email' => $customer->email,
                            'user_id' => $customer->id,
                            'phone' => sprintf('+7 900 000-%02d-%02d', $daysAgo % 100, $sequence % 100),
                            'address' => 'Москва, демонстрационный адрес, дом '.(($daysAgo + $sequence) % 90 + 1),
                            'currency' => 'RUB',
                            'total_minor' => $product->price_minor * $quantity,
                            'status' => [OrderStatus::New, OrderStatus::Processing, OrderStatus::Completed][($daysAgo + $sequence) % 3]->value,
                        ],
                    );

                    if (! $order->wasRecentlyCreated) {
                        $order->forceFill([
                            'user_id' => $customer->id,
                            'customer_name' => $customer->name,
                            'email' => $customer->email,
                        ]);

                        if ($order->isDirty(['user_id', 'customer_name', 'email'])) {
                            $order->saveQuietly();
                        }

                        continue;
                    }

                    $order->forceFill(['created_at' => $createdAt, 'updated_at' => $createdAt])->saveQuietly();
                    $order->lines()->create([
                        'product_id' => $product->id,
                        'name' => $product->name,
                        'sku' => $product->sku,
                        'unit' => $product->unit,
                        'price_minor' => $product->price_minor,
                        'quantity' => $quantity,
                        'total_minor' => $product->price_minor * $quantity,
                    ]);
                }
            }
        });
    }
}
