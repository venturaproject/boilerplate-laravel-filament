<?php

declare(strict_types=1);

namespace App\Infrastructure\Filament\Widgets;

use App\Application\Customer\Query\ListCustomersQuery;
use App\Application\Shared\Bus\QueryBusInterface;
use Filament\Widgets\ChartWidget;

class CustomerAddressCoverageChartWidget extends ChartWidget
{
    protected ?string $heading = 'Cobertura de direcciones';

    protected function getType(): string
    {
        return 'doughnut';
    }

    protected function getData(): array
    {
        /** @var array{meta: array{withAddress: int, withoutAddress: int}} $customers */
        $customers = app(QueryBusInterface::class)->ask(new ListCustomersQuery(limit: 1));

        return [
            'datasets' => [
                [
                    'data' => [
                        $customers['meta']['withAddress'],
                        $customers['meta']['withoutAddress'],
                    ],
                    'backgroundColor' => ['#3b82f6', '#d1d5db'],
                ],
            ],
            'labels' => ['Con dirección', 'Sin dirección'],
        ];
    }
}
