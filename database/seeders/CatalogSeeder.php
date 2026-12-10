<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CatalogSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(CatalogBrandSeeder::class);
        $this->call(CatalogCharacteristicSeeder::class);

        $categories = [
            ['Стройматериалы', 'building-materials', 'Материалы для надежной основы и возведения стен.'],
            ['Сухие смеси', 'dry-mixes', 'Штукатурки, клеи и смеси для отделки.'],
            ['Краски и покрытия', 'paints', 'Краски и защитные составы для любых поверхностей.'],
            ['Инструменты', 'tools', 'Инструменты для ремонта и строительства.'],
            ['Крепеж', 'fasteners', 'Крепежные изделия для надежного монтажа.'],
            ['Теплоизоляция', 'insulation', 'Материалы для тепло- и звукоизоляции.'],
        ];
        $products = [
            ['Цемент М500', 'мешок 50 кг', 58900], ['Газобетонный блок D500', 'шт.', 61500],
            ['Кирпич керамический', 'шт.', 2450], ['Песок карьерный', 'мешок 25 кг', 18900],
            ['Щебень гранитный', 'мешок 25 кг', 26900], ['Арматура А500С 12 мм', 'пог. м', 12900],
            ['Штукатурка гипсовая', 'мешок 30 кг', 64900], ['Штукатурка цементная', 'мешок 25 кг', 42900],
            ['Клей для плитки усиленный', 'мешок 25 кг', 55900], ['Шпатлевка финишная', 'мешок 20 кг', 49900],
            ['Наливной пол', 'мешок 20 кг', 62900], ['Затирка для швов', 'пакет 2 кг', 25900],
            ['Краска интерьерная белая', 'ведро 9 л', 189000], ['Краска фасадная', 'ведро 10 л', 249000],
            ['Эмаль универсальная', 'банка 2.7 л', 89900], ['Грунтовка глубокого проникновения', 'канистра 10 л', 79900],
            ['Лак акриловый', 'банка 2 л', 72900], ['Антисептик для дерева', 'канистра 5 л', 84900],
            ['Шуруповерт аккумуляторный', 'шт.', 549000], ['Перфоратор SDS-plus', 'шт.', 829000],
            ['Уровень строительный 60 см', 'шт.', 129000], ['Рулетка 5 м', 'шт.', 34900],
            ['Шпатель фасадный 350 мм', 'шт.', 45900], ['Кисть плоская 100 мм', 'шт.', 24900],
            ['Саморезы универсальные 4×50', 'упаковка 100 шт.', 19900], ['Дюбель распорный 8×60', 'упаковка 50 шт.', 17900],
            ['Анкер клиновой 10×100', 'упаковка 10 шт.', 28900], ['Гвозди строительные 70 мм', 'упаковка 1 кг', 21900],
            ['Шайба плоская М8', 'упаковка 50 шт.', 12900], ['Шуруп по дереву 5×70', 'упаковка 50 шт.', 23900],
            ['Минеральная вата 50 мм', 'упаковка', 129000], ['Минеральная вата 100 мм', 'упаковка', 219000],
            ['Экструдированный пенополистирол 50 мм', 'упаковка', 189000], ['Пенопласт ПСБ-С 25', 'лист', 25900],
            ['Пароизоляционная мембрана', 'рулон 70 м²', 329000], ['Гидроизоляционная мембрана', 'рулон 30 м²', 289000],
            ['Утеплитель для труб 22 мм', 'пог. м', 5900], ['Плита акустическая', 'упаковка', 159000],
            ['Профиль направляющий 27×28', 'пог. м', 8900], ['Профиль потолочный 60×27', 'пог. м', 10900],
            ['Гипсокартон влагостойкий', 'лист', 64900], ['Фанера ФК 12 мм', 'лист', 129000],
            ['OSB-3 9 мм', 'лист', 89900], ['Доска обрезная 25×100', 'пог. м', 34900],
            ['Уголок малярный', 'шт.', 12900], ['Лента серпянка 50 мм', 'рулон', 9900],
            ['Пена монтажная профессиональная', 'баллон 750 мл', 35900], ['Герметик силиконовый', 'картридж 280 мл', 29900],
        ];

        $categoryIds = [];

        foreach ($categories as $position => [$name, $seedKey, $description]) {
            DB::table('catalog_categories')->updateOrInsert(['name' => $name], [
                'slug' => Str::slug($name), 'description' => $description, 'position' => $position + 1,
                'parent_id' => null, 'published' => true, 'updated_at' => now(), 'created_at' => now(),
            ]);
            $categoryIds[$seedKey] = DB::table('catalog_categories')->where('name', $name)->value('id');
        }

        $brandNamesByProduct = [
            'Цемрос', 'Bonolit', 'Braer', 'Карьерные материалы', 'ЛСР', 'Северсталь',
            'Knauf', 'Основит', 'Ceresit', 'Knauf', 'Weber', 'Ceresit',
            'Dulux', 'Tikkurila', 'Hammerite', 'Ceresit', 'Tikkurila', 'Neomid',
            'Makita', 'Bosch', 'Matrix', 'Gross', 'Stayer', 'Matrix',
            'Tech-KREP', 'Зубр', 'Tech-KREP', 'Зубр', 'Tech-KREP', 'Tech-KREP',
            'Rockwool', 'Rockwool', 'Пеноплэкс', 'Пеноплэкс', 'Изоспан', 'Технониколь',
            'Теплоформ', 'Шуманет', 'Knauf', 'Knauf', 'Gyproc', 'Свеза',
            'Kronospan', 'Леспром', 'Stayer', 'Knauf', 'Kudo', 'Soudal',
        ];
        $brandIds = DB::table('catalog_brands')->pluck('id', 'name');

        foreach ($products as $index => [$name, $unit, $price]) {
            $slug = Str::slug($name);
            $categorySlug = match (true) {
                $index < 6 => 'building-materials',
                $index < 12 => 'dry-mixes',
                $index < 18 => 'paints',
                $index < 24 => 'tools',
                $index < 30 => 'fasteners',
                $index < 38 => 'insulation',
                default => 'building-materials',
            };
            $categoryId = $categoryIds[$categorySlug];
            $sku = sprintf('DEMO-%03d', $index + 1);
            DB::table('catalog_products')->updateOrInsert(['sku' => sprintf('DEMO-%03d', $index + 1)], [
                'name' => $name, 'slug' => $slug, 'description' => $name.' для профессионального и домашнего ремонта. Надежное качество и удобная доставка.',
                'category_id' => $categoryId, 'brand_id' => $brandIds->get($brandNamesByProduct[$index]),
                'price_minor' => $price, 'old_price_minor' => $index % 5 === 0 ? $price + 15000 : null,
                'currency' => 'RUB', 'unit' => $unit, 'stock' => 5 + (($index * 7) % 46),
                'image' => sprintf('/images/products/DEMO-%03d.jpg', $index + 1),
                'images' => json_encode([sprintf('/images/products/DEMO-%03d.jpg', $index + 1)], JSON_THROW_ON_ERROR),
                'published' => true, 'featured' => $index % 6 === 0,
                'updated_at' => now(), 'created_at' => now(),
            ]);
        }

        $this->call(CatalogProductCharacteristicsSeeder::class);
    }
}
