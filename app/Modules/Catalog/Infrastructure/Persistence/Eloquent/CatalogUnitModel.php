<?php

declare(strict_types=1);

namespace App\Modules\Catalog\Infrastructure\Persistence\Eloquent;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

final class CatalogUnitModel extends Model
{
    protected $table = 'catalog_units';

    protected $fillable = ['name', 'position'];

    protected function casts(): array
    {
        return ['position' => 'integer'];
    }

    protected static function booted(): void
    {
        static::updated(static function (self $unit): void {
            if (! $unit->wasChanged('name')) {
                return;
            }

            DB::table('catalog_products')
                ->where('unit', $unit->getOriginal('name'))
                ->update(['unit' => $unit->name, 'updated_at' => now()]);
        });
    }
}
