<?php

declare(strict_types=1);

namespace App\Modules\Orders\Infrastructure\Persistence\Eloquent;

use App\Modules\Cart\Domain\Entities\Cart;
use App\Modules\Catalog\Infrastructure\Persistence\Eloquent\ProductModel;
use App\Modules\Orders\Application\Contracts\OrderPlacement;
use App\Modules\Orders\Application\DTO\CheckoutDetails;
use App\Modules\Orders\Domain\Entities\Order;
use App\Modules\Orders\Domain\Entities\OrderLine;
use DomainException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

final class EloquentOrderPlacement implements OrderPlacement
{
    public function place(CheckoutDetails $details, Cart $cart): Order
    {
        return DB::transaction(function () use ($details, $cart): Order {
            $existing = OrderModel::query()->with('lines')->where('idempotency_key', $details->idempotencyKey)->first();
            if ($existing !== null) {
                return $this->toDomain($existing);
            }

            $productIds = array_map(fn ($item): int => $item->productId, $cart->items);
            $products = ProductModel::query()->whereIn('id', $productIds)->orderBy('id')->lockForUpdate()->get()->keyBy('id');
            $existing = OrderModel::query()->with('lines')->where('idempotency_key', $details->idempotencyKey)->first();
            if ($existing !== null) {
                return $this->toDomain($existing);
            }

            $lines = [];
            $total = 0;

            foreach ($cart->items as $item) {
                $product = $products->get($item->productId);
                if ($product === null || ! $product->published || $product->stock < $item->quantity) {
                    throw new DomainException('One or more products are no longer available in the requested quantity.');
                }

                $line = new OrderLine($product->id, $product->name, $product->sku, $product->unit, $product->price_minor, $item->quantity);
                $lines[] = $line;
                $total += $line->totalMinor();
                $product->decrement('stock', $item->quantity);
            }

            $number = 'K'.now()->format('ymd').Str::upper(Str::random(8));
            $order = new Order(null, $number, $details->idempotencyKey, $details->customerName, $details->email,
                $details->phone, $details->address, $lines, $total);
            $model = OrderModel::query()->create([
                'user_id' => $details->userId,
                'number' => $order->number,
                'idempotency_key' => $order->idempotencyKey,
                'customer_name' => $order->customerName,
                'email' => $order->email,
                'phone' => $order->phone,
                'address' => $order->address,
                'currency' => 'RUB',
                'total_minor' => $order->totalMinor,
                'status' => $order->status,
            ]);

            foreach ($lines as $line) {
                $model->lines()->create([
                    'product_id' => $line->productId,
                    'name' => $line->name,
                    'sku' => $line->sku,
                    'unit' => $line->unit,
                    'price_minor' => $line->priceMinor,
                    'quantity' => $line->quantity,
                    'total_minor' => $line->totalMinor(),
                ]);
            }

            return $this->toDomain($model->load('lines'));
        }, attempts: 3);
    }

    public function findByNumber(string $number): ?Order
    {
        $model = OrderModel::query()->with('lines')->where('number', $number)->first();

        return $model === null ? null : $this->toDomain($model);
    }

    public function findByIdempotencyKey(string $key): ?Order
    {
        $model = OrderModel::query()->with('lines')->where('idempotency_key', $key)->first();

        return $model === null ? null : $this->toDomain($model);
    }

    private function toDomain(OrderModel $model): Order
    {
        $lines = $model->lines->map(fn (OrderLineModel $line): OrderLine => new OrderLine(
            $line->product_id, $line->name, $line->sku, $line->unit, $line->price_minor, $line->quantity,
        ))->values()->all();

        return new Order($model->id, $model->number, $model->idempotency_key, $model->customer_name,
            $model->email, $model->phone, $model->address, $lines, $model->total_minor, $model->status);
    }
}
