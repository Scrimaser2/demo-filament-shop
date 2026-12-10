<?php

declare(strict_types=1);

namespace App\Modules\Catalog\Infrastructure\Persistence\Eloquent;

use App\Modules\Catalog\Application\Contracts\CatalogQueries;
use App\Modules\Catalog\Application\DTO\ProductCard;
use App\Modules\Catalog\Application\DTO\ProductListing;
use Illuminate\Database\Eloquent\Builder;

final class EloquentCatalogQueries implements CatalogQueries
{
    public function categories(): array
    {
        return array_values(CategoryModel::query()->where('published', true)->orderBy('position')->get()
            ->map(fn (CategoryModel $category): array => [
                'id' => $category->id,
                'name' => $category->name,
                'slug' => $category->slug,
                'description' => $category->description,
            ])->all());
    }

    public function featured(int $limit = 8): array
    {
        return array_values($this->baseQuery()->where('featured', true)->limit(min($limit, 24))->get()
            ->map(fn (ProductModel $product): ProductCard => $this->card($product))->all());
    }

    public function products(
        ?string $category = null,
        ?string $search = null,
        string $sort = 'popular',
        int $page = 1,
        int $perPage = 12,
    ): ProductListing {
        $query = $this->baseQuery();

        if ($category !== null) {
            $query->whereHas('category', fn (Builder $builder) => $builder->where('slug', $category));
        }

        if ($search !== null && trim($search) !== '') {
            $term = '%'.str_replace(['%', '_'], ['\\%', '\\_'], trim($search)).'%';
            $query->where(fn (Builder $builder) => $builder->where('name', 'like', $term)->orWhere('sku', 'like', $term));
        }

        match ($sort) {
            'price_asc' => $query->orderBy('price_minor')->orderBy('name'),
            'price_desc' => $query->orderByDesc('price_minor')->orderBy('name'),
            default => $query->orderByDesc('featured')->orderBy('name'),
        };

        $paginator = $query->paginate($perPage, ['*'], 'page', $page);

        return new ProductListing(
            array_values($paginator->getCollection()
                ->map(fn (ProductModel $product): ProductCard => $this->card($product))->all()),
            $paginator->total(),
            $paginator->currentPage(),
            max(1, $paginator->lastPage()),
            $paginator->perPage(),
        );
    }

    public function product(string $slug): ?ProductCard
    {
        $product = $this->baseQuery()->where('slug', $slug)->first();

        return $product ? $this->card($product) : null;
    }

    public function productForPreview(int $id): ?ProductCard
    {
        $product = ProductModel::query()
            ->with(['category', 'brand', 'characteristicValues.characteristic'])
            ->find($id);

        return $product ? $this->card($product) : null;
    }

    public function productPreviewOptions(): array
    {
        return [
            'categories' => CategoryModel::query()->orderBy('name')->pluck('name', 'id')->all(),
            'brands' => BrandModel::query()->orderBy('name')->pluck('name', 'id')->all(),
            'characteristics' => CharacteristicModel::query()
                ->orderBy('name')
                ->get(['id', 'name', 'unit'])
                ->mapWithKeys(fn (CharacteristicModel $characteristic): array => [
                    $characteristic->id => ['name' => $characteristic->name, 'unit' => $characteristic->unit],
                ])
                ->all(),
        ];
    }

    /** @return Builder<ProductModel> */
    private function baseQuery(): Builder
    {
        return ProductModel::query()
            ->with(['category', 'brand', 'characteristicValues.characteristic'])
            ->where('published', true);
    }

    private function card(ProductModel $product): ProductCard
    {
        $images = array_values(array_unique(array_filter($product->images ?? [], fn (mixed $image): bool => is_string($image) && $image !== '')));

        if (filled($product->image) && ! in_array($product->image, $images, true)) {
            array_unshift($images, $product->image);
        }

        return new ProductCard(
            $product->id, $product->name, $product->slug, $product->sku, $product->description,
            $product->category->name, $product->price_minor, $product->old_price_minor,
            $product->unit, $product->stock, $product->image, $product->featured,
            $product->brand?->name,
            $product->characteristicValues
                ->map(fn (ProductCharacteristicModel $value): array => [
                    'name' => $value->characteristic->name,
                    'value' => $value->value,
                    'unit' => $value->characteristic->unit,
                ])
                ->values()
                ->all(),
            $product->meta_title,
            $product->meta_description,
            $images,
        );
    }
}
