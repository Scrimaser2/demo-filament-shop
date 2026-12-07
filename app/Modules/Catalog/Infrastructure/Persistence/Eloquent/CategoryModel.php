<?php

declare(strict_types=1);

namespace App\Modules\Catalog\Infrastructure\Persistence\Eloquent;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

final class CategoryModel extends Model
{
    protected $table = 'catalog_categories';

    protected $fillable = ['name', 'slug', 'description', 'position', 'parent_id', 'published'];

    protected static function booted(): void
    {
        static::saving(function (self $category): void {
            if (! filled($category->name)) {
                return;
            }

            $baseSlug = Str::slug($category->name);
            $slug = $baseSlug;
            $suffix = 2;

            while (true) {
                $query = static::query()->where('slug', $slug);

                if ($category->exists) {
                    $query->where($category->getKeyName(), '!=', $category->getKey());
                }

                if (! $query->exists()) {
                    break;
                }

                $slug = $baseSlug.'-'.$suffix++;
            }

            $category->slug = $slug;
        });
    }

    /** @return HasMany<ProductModel, $this> */
    public function products(): HasMany
    {
        return $this->hasMany(ProductModel::class, 'category_id');
    }

    /** @return BelongsTo<CategoryModel, $this> */
    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }
}
