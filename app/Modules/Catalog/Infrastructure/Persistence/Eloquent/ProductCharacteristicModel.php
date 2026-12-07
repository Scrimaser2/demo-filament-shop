<?php

declare(strict_types=1);

namespace App\Modules\Catalog\Infrastructure\Persistence\Eloquent;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

final class ProductCharacteristicModel extends Model
{
    protected $table = 'catalog_product_characteristics';

    protected $fillable = ['characteristic_id', 'value'];

    /** @return BelongsTo<ProductModel, $this> */
    public function product(): BelongsTo
    {
        return $this->belongsTo(ProductModel::class, 'product_id');
    }

    /** @return BelongsTo<CharacteristicModel, $this> */
    public function characteristic(): BelongsTo
    {
        return $this->belongsTo(CharacteristicModel::class, 'characteristic_id');
    }
}
