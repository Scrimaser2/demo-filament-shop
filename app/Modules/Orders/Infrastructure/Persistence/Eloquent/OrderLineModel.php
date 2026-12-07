<?php

declare(strict_types=1);

namespace App\Modules\Orders\Infrastructure\Persistence\Eloquent;

use App\Modules\Catalog\Infrastructure\Persistence\Eloquent\ProductModel;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int|null $product_id
 * @property string $name
 * @property string $sku
 * @property string $unit
 * @property int $price_minor
 * @property int $quantity
 */
final class OrderLineModel extends Model
{
    protected $table = 'order_lines';

    public $timestamps = false;

    protected $fillable = ['product_id', 'name', 'sku', 'unit', 'price_minor', 'quantity', 'total_minor'];

    /** @return BelongsTo<OrderModel, $this> */
    public function order(): BelongsTo
    {
        return $this->belongsTo(OrderModel::class, 'order_id');
    }

    /** @return BelongsTo<ProductModel, $this> */
    public function product(): BelongsTo
    {
        return $this->belongsTo(ProductModel::class, 'product_id');
    }
}
