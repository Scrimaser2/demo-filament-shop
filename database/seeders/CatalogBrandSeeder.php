<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CatalogBrandSeeder extends Seeder
{
    public function run(): void
    {
        $brands = [
            'Цемрос', 'Bonolit', 'Braer', 'Карьерные материалы', 'ЛСР', 'Северсталь', 'Knauf', 'Основит',
            'Ceresit', 'Weber', 'Dulux', 'Tikkurila', 'Hammerite', 'Neomid', 'Makita', 'Bosch', 'Matrix',
            'Gross', 'Stayer', 'Tech-KREP', 'Зубр', 'Rockwool', 'Пеноплэкс', 'Изоспан', 'Технониколь',
            'Теплоформ', 'Шуманет', 'Gyproc', 'Свеза', 'Kronospan', 'Леспром', 'Kudo', 'Soudal',
        ];

        foreach ($brands as $position => $name) {
            DB::table('catalog_brands')->updateOrInsert(['name' => $name], [
                'slug' => Str::slug($name),
                'position' => $position + 1,
                'updated_at' => now(),
                'created_at' => now(),
            ]);
        }
    }
}
