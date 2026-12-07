<?php

declare(strict_types=1);

namespace App\Modules\Catalog\Infrastructure\Persistence\Eloquent;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

final class BrandModel extends Model
{
    protected $table = 'catalog_brands';

    protected $fillable = ['name', 'slug', 'position'];

    protected static function booted(): void
    {
        static::saving(function (self $brand): void {
            if (! filled($brand->name)) {
                return;
            }

            $baseSlug = Str::slug($brand->name);
            $slug = $baseSlug;
            $suffix = 2;

            while (static::query()->where('slug', $slug)->when($brand->exists, fn ($query) => $query->whereKeyNot($brand->getKey()))->exists()) {
                $slug = $baseSlug.'-'.$suffix++;
            }

            $brand->slug = $slug;
        });
    }

    protected function casts(): array
    {
        return ['position' => 'integer'];
    }

    /** @return HasMany<ProductModel, $this> */
    public function products(): HasMany
    {
        return $this->hasMany(ProductModel::class, 'brand_id');
    }
}
