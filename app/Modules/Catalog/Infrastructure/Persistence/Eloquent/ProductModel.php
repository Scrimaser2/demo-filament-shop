<?php

declare(strict_types=1);

namespace App\Modules\Catalog\Infrastructure\Persistence\Eloquent;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property string $name
 * @property string $slug
 * @property string $sku
 * @property string $description
 * @property int $category_id
 * @property int $price_minor
 * @property int|null $old_price_minor
 * @property string $currency
 * @property string $unit
 * @property int $stock
 * @property string|null $image
 * @property bool $published
 * @property bool $featured
 * @property-read CategoryModel $category
 */
final class ProductModel extends Model
{
    protected $table = 'catalog_products';

    protected $fillable = [
        'name', 'slug', 'sku', 'description', 'category_id', 'price_minor', 'old_price_minor',
        'currency', 'unit', 'stock', 'image', 'published', 'featured',
    ];

    protected function casts(): array
    {
        return ['published' => 'boolean', 'featured' => 'boolean', 'stock' => 'integer'];
    }

    /** @return BelongsTo<CategoryModel, $this> */
    public function category(): BelongsTo
    {
        return $this->belongsTo(CategoryModel::class, 'category_id');
    }
}
