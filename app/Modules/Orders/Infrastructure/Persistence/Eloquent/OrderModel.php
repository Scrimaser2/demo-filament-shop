<?php

declare(strict_types=1);

namespace App\Modules\Orders\Infrastructure\Persistence\Eloquent;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property string $number
 * @property string $idempotency_key
 * @property string $customer_name
 * @property string $email
 * @property string $phone
 * @property string $address
 * @property int $total_minor
 * @property string $status
 * @property-read Collection<int, OrderLineModel> $lines
 */
final class OrderModel extends Model
{
    protected $table = 'orders';

    protected $fillable = ['number', 'idempotency_key', 'customer_name', 'email', 'phone', 'address', 'currency', 'total_minor', 'status'];

    /** @return HasMany<OrderLineModel, $this> */
    public function lines(): HasMany
    {
        return $this->hasMany(OrderLineModel::class, 'order_id');
    }
}
