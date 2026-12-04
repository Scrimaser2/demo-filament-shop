<?php

declare(strict_types=1);

namespace App\Modules\Catalog\Domain\Contracts;

use App\Modules\Catalog\Domain\Entities\Product;

interface ProductRepository
{
    public function save(Product $product): Product;

    public function findById(int $id): ?Product;
}
