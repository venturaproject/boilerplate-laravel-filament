<?php

declare(strict_types=1);

namespace App\Infrastructure\Filament\Widgets;

use App\Application\Order\Query\ListOrdersQuery;
use App\Application\Shared\Bus\QueryBusInterface;
use Filament\Widgets\ChartWidget;

class OrdersByStatusChartWidget extends ChartWidget
{
    protected ?string $heading = 'Pedidos por estado';

    protected function getType(): string
    {
        return 'bar';
    }

    protected function getData(): array
    {
        /** @var array{meta: array{draft: int, placed: int, cancelled: int}} $orders */
        $orders = app(QueryBusInterface::class)->ask(new ListOrdersQuery(limit: 1));

        return [
            'datasets' => [
                [
                    'label' => 'Pedidos',
                    'data' => [
                        $orders['meta']['draft'],
                        $orders['meta']['placed'],
                        $orders['meta']['cancelled'],
                    ],
                    'backgroundColor' => ['#9ca3af', '#22c55e', '#ef4444'],
                ],
            ],
            'labels' => ['Borrador', 'Confirmado', 'Cancelado'],
        ];
    }
}
