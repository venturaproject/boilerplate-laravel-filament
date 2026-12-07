<?php

declare(strict_types=1);

namespace App\Infrastructure\Filament\Widgets;

use App\Application\Product\Query\ListProductsQuery;
use App\Application\Shared\Bus\QueryBusInterface;
use Filament\Widgets\ChartWidget;

class StockHealthChartWidget extends ChartWidget
{
    protected ?string $heading = 'Salud del stock';

    protected function getType(): string
    {
        return 'doughnut';
    }

    protected function getData(): array
    {
        /** @var array{meta: array{total: int, lowStock: int, outOfStock: int}} $products */
        $products = app(QueryBusInterface::class)->ask(new ListProductsQuery(limit: 1));

        $outOfStock = $products['meta']['outOfStock'];
        $lowStock = $products['meta']['lowStock'] - $outOfStock;
        $healthy = $products['meta']['total'] - $products['meta']['lowStock'];

        return [
            'datasets' => [
                [
                    'data' => [$healthy, $lowStock, $outOfStock],
                    'backgroundColor' => ['#22c55e', '#f59e0b', '#ef4444'],
                ],
            ],
            'labels' => ['Saludable', 'Stock bajo', 'Agotado'],
        ];
    }
}
