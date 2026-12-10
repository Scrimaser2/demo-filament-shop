<?php

declare(strict_types=1);

namespace App\Modules\Catalog\Infrastructure\Persistence\Eloquent;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

/**
 * @property int $id
 * @property string $name
 * @property string $slug
 * @property string $sku
 * @property string $description
 * @property int $category_id
 * @property int|null $brand_id
 * @property int $price_minor
 * @property int|null $old_price_minor
 * @property string $currency
 * @property string $unit
 * @property int $stock
 * @property string|null $image
 * @property array<int, string>|null $images
 * @property bool $published
 * @property bool $featured
 * @property-read CategoryModel $category
 * @property-read BrandModel|null $brand
 */
final class ProductModel extends Model
{
    protected $table = 'catalog_products';

    protected $fillable = [
        'name', 'slug', 'sku', 'description', 'category_id', 'brand_id', 'price_minor', 'old_price_minor',
        'currency', 'unit', 'stock', 'image', 'published', 'featured',
        'images',
        'meta_title', 'meta_description',
    ];

    protected static function booted(): void
    {
        self::saving(function (self $product): void {
            if (! filled($product->name)) {
                return;
            }

            $baseSlug = Str::slug(filled($product->slug) ? $product->slug : $product->name);
            $slug = $baseSlug;
            $suffix = 2;

            while (true) {
                $query = static::query()->where('slug', $slug);

                if ($product->exists) {
                    $query->where($product->getKeyName(), '!=', $product->getKey());
                }

                if (! $query->exists()) {
                    break;
                }

                $slug = $baseSlug.'-'.$suffix++;
            }

            $product->slug = $slug;
        });
    }

    protected function casts(): array
    {
        return ['published' => 'boolean', 'featured' => 'boolean', 'stock' => 'integer', 'images' => 'array'];
    }

    /** @return BelongsTo<CategoryModel, $this> */
    public function category(): BelongsTo
    {
        return $this->belongsTo(CategoryModel::class, 'category_id');
    }

    /** @return BelongsTo<BrandModel, $this> */
    public function brand(): BelongsTo
    {
        return $this->belongsTo(BrandModel::class, 'brand_id');
    }

    /** @return HasMany<ProductCharacteristicModel, $this> */
    public function characteristicValues(): HasMany
    {
        return $this->hasMany(ProductCharacteristicModel::class, 'product_id');
    }
}
