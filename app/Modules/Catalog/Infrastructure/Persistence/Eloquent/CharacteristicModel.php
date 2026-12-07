<?php

declare(strict_types=1);

namespace App\Modules\Catalog\Infrastructure\Persistence\Eloquent;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

final class CharacteristicModel extends Model
{
    protected $table = 'catalog_characteristics';

    protected $fillable = ['name', 'unit', 'position'];

    protected function casts(): array
    {
        return ['position' => 'integer'];
    }

    /** @return HasMany<ProductCharacteristicModel, $this> */
    public function productValues(): HasMany
    {
        return $this->hasMany(ProductCharacteristicModel::class, 'characteristic_id');
    }
}
