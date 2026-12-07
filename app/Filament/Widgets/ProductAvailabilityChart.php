<?php

declare(strict_types=1);

namespace App\Filament\Widgets;

use App\Modules\Catalog\Infrastructure\Persistence\Eloquent\ProductModel;
use Filament\Widgets\ChartWidget;

final class ProductAvailabilityChart extends ChartWidget
{
    protected ?string $heading = 'Наличие товаров';

    protected int | string | array $columnSpan = 1;

    protected function getType(): string
    {
        return 'doughnut';
    }

    protected function getData(): array
    {
        $products = ProductModel::query()->where('published', true);

        return [
            'datasets' => [[
                'label' => 'Товары',
                'data' => [
                    (clone $products)->where('stock', '>', 5)->count(),
                    (clone $products)->whereBetween('stock', [1, 5])->count(),
                    (clone $products)->where('stock', 0)->count(),
                ],
                'backgroundColor' => ['#16A34A', '#F6B51D', '#DC2626'],
            ]],
            'labels' => ['В наличии', 'Мало', 'Нет в наличии'],
        ];
    }
}
