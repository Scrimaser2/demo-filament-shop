<?php

declare(strict_types=1);

namespace App\Modules\Catalog\Infrastructure\Persistence\Eloquent;

use App\Modules\Catalog\Domain\Contracts\ProductRepository;
use App\Modules\Catalog\Domain\Entities\Product;
use App\Modules\Catalog\Infrastructure\Persistence\ProductMapper;

final readonly class EloquentProductRepository implements ProductRepository
{
    public function __construct(private ProductMapper $mapper) {}

    public function save(Product $product): Product
    {
        $model = $product->id === null ? new ProductModel : ProductModel::query()->findOrFail($product->id);
        $model->fill($this->mapper->toPersistence($product));
        $model->save();

        return $this->mapper->toDomain($model);
    }

    public function findById(int $id): ?Product
    {
        $model = ProductModel::query()->find($id);

        return $model === null ? null : $this->mapper->toDomain($model);
    }
}
