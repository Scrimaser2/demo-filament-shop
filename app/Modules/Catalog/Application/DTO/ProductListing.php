<?php

declare(strict_types=1);

namespace App\Modules\Catalog\Application\DTO;

final readonly class ProductListing
{
    /** @param list<ProductCard> $items */
    public function __construct(
        public array $items,
        public int $total,
        public int $currentPage,
        public int $lastPage,
        public int $perPage,
    ) {}
}
