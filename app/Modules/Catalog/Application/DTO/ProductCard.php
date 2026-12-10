<?php

declare(strict_types=1);

namespace App\Modules\Catalog\Application\DTO;

final readonly class ProductCard
{
    /**
     * @param  list<array{name: string, value: string, unit: ?string}>  $characteristics
     * @param  list<string>  $images
     */
    public function __construct(
        public int $id,
        public string $name,
        public string $slug,
        public string $sku,
        public string $description,
        public string $category,
        public int $price,
        public ?int $oldPrice,
        public string $unit,
        public int $stock,
        public ?string $image,
        public bool $featured,
        public ?string $brand = null,
        public array $characteristics = [],
        public ?string $metaTitle = null,
        public ?string $metaDescription = null,
        public array $images = [],
    ) {}
}
