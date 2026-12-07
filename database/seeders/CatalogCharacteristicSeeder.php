<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CatalogCharacteristicSeeder extends Seeder
{
    public function run(): void
    {
        $characteristics = [
            ['Марка', null],
            ['Вес упаковки', 'кг'],
            ['Размер', null],
            ['Материал', null],
            ['Фракция', 'мм'],
            ['Диаметр', 'мм'],
            ['Основа', null],
            ['Класс клея', null],
            ['Цвет', null],
            ['Назначение', null],
            ['Объём', 'л'],
            ['Напряжение', 'В'],
            ['Мощность', 'Вт'],
            ['Длина', 'м'],
            ['Ширина', 'мм'],
            ['Количество в упаковке', 'шт.'],
            ['Толщина', 'мм'],
            ['Площадь', 'м²'],
            ['Тип соединения', null],
            ['Тип покрытия', null],
        ];

        foreach ($characteristics as $position => [$name, $unit]) {
            DB::table('catalog_characteristics')->updateOrInsert(['name' => $name], [
                'unit' => $unit,
                'position' => $position + 1,
                'updated_at' => now(),
                'created_at' => now(),
            ]);
        }
    }
}
