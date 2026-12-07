<?php

declare(strict_types=1);

namespace App\Filament\Widgets;

use App\Modules\Orders\Infrastructure\Persistence\Eloquent\OrderModel;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Filament\Forms\Components\DatePicker;
use Filament\Schemas\Schema;
use Filament\Widgets\ChartWidget;
use Filament\Widgets\ChartWidget\Concerns\HasFiltersForm;

final class OrdersLastWeekChart extends ChartWidget
{
    use HasFiltersForm;

    protected ?string $heading = 'Заказы за выбранный период';

    protected ?string $maxHeight = '400px';

    protected int | string | array $columnSpan = 2;

    public function filtersForm(Schema $schema): Schema
    {
        return $schema->components([
            DatePicker::make('startDate')
                ->label('Начало периода')
                ->default(today()->subDays(6)->toDateString())
                ->maxDate(today())
                ->required()
                ->native(false),
            DatePicker::make('endDate')
                ->label('Конец периода')
                ->default(today()->toDateString())
                ->maxDate(today())
                ->required()
                ->native(false),
        ])->columns(2);
    }

    protected function getType(): string
    {
        return 'bar';
    }

    protected function getData(): array
    {
        $start = Carbon::parse($this->filters['startDate'] ?? today()->subDays(6))->startOfDay();
        $end = Carbon::parse($this->filters['endDate'] ?? today())->endOfDay();

        if ($start->greaterThan($end)) {
            [$start, $end] = [$end->copy()->startOfDay(), $start->copy()->endOfDay()];
        }

        $ordersByDate = OrderModel::query()
            ->whereBetween('created_at', [$start, $end])
            ->selectRaw('DATE(created_at) AS order_date, COUNT(*) AS aggregate')
            ->groupByRaw('DATE(created_at)')
            ->pluck('aggregate', 'order_date');

        $labels = [];
        $values = [];

        foreach (CarbonPeriod::create($start->copy()->startOfDay(), '1 day', $end->copy()->startOfDay()) as $date) {
            $labels[] = $date->format('d.m');
            $values[] = $ordersByDate->get($date->format('Y-m-d'), 0);
        }

        return [
            'datasets' => [[
                'label' => 'Заказы',
                'data' => $values,
                'backgroundColor' => '#F6B51D',
                'borderRadius' => 6,
            ]],
            'labels' => $labels,
        ];
    }
}
