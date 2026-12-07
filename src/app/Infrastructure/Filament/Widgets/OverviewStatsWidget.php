<?php

declare(strict_types=1);

namespace App\Infrastructure\Filament\Widgets;

use App\Application\Customer\Query\ListCustomersQuery;
use App\Application\Order\Query\ListOrdersQuery;
use App\Application\Product\Query\ListProductsQuery;
use App\Application\Shared\Bus\QueryBusInterface;
use App\Infrastructure\Filament\Resources\CustomerResource;
use App\Infrastructure\Filament\Resources\OrderResource;
use App\Infrastructure\Filament\Resources\ProductResource;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class OverviewStatsWidget extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        // Los sparklines usan datos de ejemplo: no llevamos series históricas
        // de estos contadores, es solo un acabado visual.
        $queryBus = app(QueryBusInterface::class);

        /** @var array{data: array<int, mixed>, meta: array{total: int, lowStock: int, outOfStock: int}} $products */
        $products = $queryBus->ask(new ListProductsQuery(limit: 1));

        /** @var array{data: array<int, mixed>, meta: array{total: int, withAddress: int, withoutAddress: int}} $customers */
        $customers = $queryBus->ask(new ListCustomersQuery(limit: 1));

        /** @var array{data: array<int, mixed>, meta: array{total: int, draft: int, placed: int, cancelled: int}} $orders */
        $orders = $queryBus->ask(new ListOrdersQuery(limit: 1));

        return [
            Stat::make('Productos', (string) $products['meta']['total'])
                ->icon('heroicon-o-cube')
                ->color('primary')
                ->chart([4, 6, 5, 8, 7, 9, 8])
                ->extraAttributes(['data-tooltip' => 'Número total de productos registrados en el catálogo.'])
                ->url(ProductResource::getUrl()),

            Stat::make('Stock bajo', (string) $products['meta']['lowStock'])
                ->description($products['meta']['outOfStock'] . ' agotados')
                ->icon('heroicon-o-exclamation-triangle')
                ->color($products['meta']['lowStock'] > 0 ? 'warning' : 'success')
                ->chart([2, 3, 2, 4, 3, 5, 4])
                ->extraAttributes(['data-tooltip' => 'Productos con 5 unidades o menos en stock, incluyendo los agotados.'])
                ->url(ProductResource::getUrl()),

            Stat::make('Clientes', (string) $customers['meta']['total'])
                ->icon('heroicon-o-users')
                ->color('info')
                ->chart([3, 4, 4, 5, 6, 6, 7])
                ->extraAttributes(['data-tooltip' => 'Número total de clientes registrados.'])
                ->url(CustomerResource::getUrl()),

            Stat::make('Pedidos', (string) $orders['meta']['total'])
                ->icon('heroicon-o-shopping-cart')
                ->color('success')
                ->chart([5, 4, 6, 5, 7, 8, 9])
                ->extraAttributes(['data-tooltip' => 'Número total de pedidos registrados, en cualquier estado.'])
                ->url(OrderResource::getUrl()),
        ];
    }
}
