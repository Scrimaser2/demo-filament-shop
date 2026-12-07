<?php

declare(strict_types=1);

namespace App\Modules\Orders\Infrastructure\Persistence\Eloquent;

use App\Modules\Orders\Domain\Enums\OrderStatus;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property int|null $user_id
 * @property string $number
 * @property string $idempotency_key
 * @property string $customer_name
 * @property string $email
 * @property string $phone
 * @property string $address
 * @property int $total_minor
 * @property OrderStatus $status
 * @property-read Collection<int, OrderLineModel> $lines
 */
final class OrderModel extends Model
{
    protected $table = 'orders';

    protected $fillable = ['user_id', 'number', 'idempotency_key', 'customer_name', 'email', 'phone', 'address', 'currency', 'total_minor', 'status'];

    protected function casts(): array
    {
        return ['status' => OrderStatus::class];
    }

    /** @return BelongsTo<User, $this> */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** @return HasMany<OrderLineModel, $this> */
    public function lines(): HasMany
    {
        return $this->hasMany(OrderLineModel::class, 'order_id');
    }
}
