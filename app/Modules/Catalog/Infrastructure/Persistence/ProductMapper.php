<?php

declare(strict_types=1);

namespace App\Modules\Catalog\Infrastructure\Persistence;

use App\Modules\Catalog\Domain\Entities\Product;
use App\Modules\Catalog\Domain\ValueObjects\Money;
use App\Modules\Catalog\Infrastructure\Persistence\Eloquent\ProductModel;

final class ProductMapper
{
    public function toDomain(ProductModel $model): Product
    {
        return new Product(
            $model->id,
            $model->name,
            $model->slug,
            $model->sku,
            $model->description,
            $model->category_id,
            Money::positive($model->price_minor, $model->currency),
            $model->old_price_minor === null ? null : new Money($model->old_price_minor, $model->currency),
            $model->unit,
            $model->stock,
            $model->image,
            $model->published,
            $model->featured,
            $model->images ?? [],
        );
    }

    /** @return array<string, int|string|bool|list<string>|null> */
    public function toPersistence(Product $product): array
    {
        return [
            'name' => $product->name,
            'slug' => $product->slug,
            'sku' => $product->sku,
            'description' => $product->description,
            'category_id' => $product->categoryId,
            'price_minor' => $product->price->minor,
            'old_price_minor' => $product->oldPrice?->minor,
            'currency' => $product->price->currency,
            'unit' => $product->unit,
            'stock' => $product->stock,
            'image' => $product->image,
            'images' => $product->images,
            'published' => $product->published,
            'featured' => $product->featured,
        ];
    }
}
