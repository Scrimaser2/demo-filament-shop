<?php

declare(strict_types=1);

namespace App\Modules\Catalog\Domain\Entities;

use App\Modules\Catalog\Domain\ValueObjects\Money;
use DomainException;

final readonly class Product
{
    /** @param list<string> $images */
    public function __construct(
        public ?int $id,
        public string $name,
        public string $slug,
        public string $sku,
        public string $description,
        public int $categoryId,
        public Money $price,
        public ?Money $oldPrice,
        public string $unit,
        public int $stock,
        public ?string $image,
        public bool $published,
        public bool $featured = false,
        public array $images = [],
    ) {
        if (trim($name) === '' || trim($slug) === '' || trim($sku) === '') {
            throw new DomainException('Product name, slug and SKU are required.');
        }

        if ($stock < 0) {
            throw new DomainException('Product stock cannot be negative.');
        }

        if ($oldPrice !== null && ! $oldPrice->isGreaterThan($price)) {
            throw new DomainException('Old price must exceed the current price.');
        }
    }

    public function isPurchasable(): bool
    {
        return $this->published && $this->stock > 0;
    }
}
