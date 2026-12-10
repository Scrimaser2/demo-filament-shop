<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CatalogProductImagesSeeder extends Seeder
{
    public function run(): void
    {
        foreach (range(1, 48) as $number) {
            DB::table('catalog_products')
                ->where('sku', sprintf('DEMO-%03d', $number))
                ->update([
                    'image' => sprintf('/images/products/DEMO-%03d.jpg', $number),
                    'images' => json_encode([sprintf('/images/products/DEMO-%03d.jpg', $number)], JSON_THROW_ON_ERROR),
                ]);
        }
    }
}
