<?php

declare(strict_types=1);

namespace App\Modules\Catalog\Application\Contracts;

use App\Modules\Catalog\Application\DTO\ProductCard;
use App\Modules\Catalog\Application\DTO\ProductListing;

interface CatalogQueries
{
    /** @return list<array{id:int,name:string,slug:string,description:string}> */
    public function categories(): array;

    /** @return list<ProductCard> */
    public function featured(int $limit = 8): array;

    public function products(
        ?string $category = null,
        ?string $search = null,
        string $sort = 'popular',
        int $page = 1,
        int $perPage = 12,
    ): ProductListing;

    public function product(string $slug): ?ProductCard;

    public function productForPreview(int $id): ?ProductCard;

    /** @return array{categories: array<int, string>, brands: array<int, string>, characteristics: array<int, array{name: string, unit: ?string}>} */
    public function productPreviewOptions(): array;
}
