<?php

declare(strict_types=1);

namespace App\Filament\Widgets;

use App\Modules\Catalog\Infrastructure\Persistence\Eloquent\ProductModel;
use App\Modules\Orders\Domain\Enums\OrderStatus;
use App\Modules\Orders\Infrastructure\Persistence\Eloquent\OrderModel;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

final class StoreOverview extends StatsOverviewWidget
{
    protected ?string $heading = 'Показатели магазина';

    protected function getStats(): array
    {
        $todayOrders = OrderModel::query()->whereDate('created_at', today())->count();
        $monthRevenueMinor = OrderModel::query()
            ->where('created_at', '>=', now()->subDays(30)->startOfDay())
            ->where('status', '!=', OrderStatus::Cancelled->value)
            ->sum('total_minor');

        return [
            Stat::make('Заказы сегодня', number_format($todayOrders, 0, ',', ' '))
                ->description('Оформлено за текущий день')
                ->descriptionIcon('heroicon-m-shopping-bag')
                ->color('primary')
                ->url(route('filament.admin.resources.order-models.index', [
                    'filters' => ['today' => ['isActive' => true]],
                ])),
            Stat::make('Выручка за 30 дней', number_format($monthRevenueMinor / 100, 0, ',', ' ').' ₽')
                ->description('Без учёта отменённых заказов')
                ->descriptionIcon('heroicon-m-banknotes')
                ->color('success'),
            Stat::make('Товары на витрине', number_format(ProductModel::query()->where('published', true)->count(), 0, ',', ' '))
                ->description('Опубликованный ассортимент')
                ->descriptionIcon('heroicon-m-cube')
                ->color('info')
                ->url(route('filament.admin.resources.catalog-products.index', [
                    'filters' => ['showcase' => ['isActive' => true]],
                ])),
            Stat::make('Низкий остаток', number_format(ProductModel::query()->where('published', true)->whereBetween('stock', [1, 5])->count(), 0, ',', ' '))
                ->description('Товаров осталось не больше 5')
                ->descriptionIcon('heroicon-m-exclamation-triangle')
                ->color('warning')
                ->url(route('filament.admin.resources.catalog-products.index', [
                    'filters' => ['low_stock' => ['isActive' => true]],
                ])),
        ];
    }
}
