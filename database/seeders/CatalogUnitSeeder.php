<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CatalogUnitSeeder extends Seeder
{
    public function run(): void
    {
        $units = [
            'шт.', 'кг', 'г', 'л', 'мл', 'м', 'пог. м', 'м²', 'м³', 'лист', 'упаковка',
            'упаковка 100 шт.', 'упаковка 50 шт.', 'упаковка 10 шт.', 'упаковка 1 кг',
            'мешок 20 кг', 'мешок 25 кг', 'мешок 30 кг', 'мешок 50 кг', 'пакет 2 кг',
            'рулон', 'рулон 30 м²', 'рулон 70 м²', 'ведро', 'ведро 9 л', 'ведро 10 л',
            'банка', 'банка 2 л', 'банка 2.7 л', 'канистра 5 л', 'канистра 10 л',
            'баллон 750 мл', 'картридж 280 мл',
        ];

        foreach ($units as $index => $name) {
            DB::table('catalog_units')->updateOrInsert(['name' => $name], [
                'position' => $index + 1,
                'updated_at' => now(),
                'created_at' => now(),
            ]);
        }
    }
}
