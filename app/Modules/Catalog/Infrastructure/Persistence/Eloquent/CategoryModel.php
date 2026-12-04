<?php

declare(strict_types=1);

namespace App\Modules\Catalog\Infrastructure\Persistence\Eloquent;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

final class CategoryModel extends Model
{
    protected $table = 'catalog_categories';

    protected $fillable = ['name', 'slug', 'description', 'position', 'parent_id', 'published'];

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
