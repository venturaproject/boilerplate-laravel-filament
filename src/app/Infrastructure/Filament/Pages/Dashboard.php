<?php

declare(strict_types=1);

namespace App\Infrastructure\Filament\Pages;

use App\Infrastructure\Filament\Widgets\CustomerAddressCoverageChartWidget;
use App\Infrastructure\Filament\Widgets\LowStockProductsWidget;
use App\Infrastructure\Filament\Widgets\OrdersByStatusChartWidget;
use App\Infrastructure\Filament\Widgets\OverviewStatsWidget;
use App\Infrastructure\Filament\Widgets\RecentOrdersWidget;
use App\Infrastructure\Filament\Widgets\StockHealthChartWidget;
use Filament\Pages\Dashboard as BaseDashboard;
use Filament\Pages\Dashboard\Concerns\HasFiltersForm;

class Dashboard extends BaseDashboard
{
    use HasFiltersForm;

    protected static ?string $title = 'Dashboard';

    protected function getHeaderWidgets(): array
    {
        return [
            OverviewStatsWidget::class,
        ];
    }

    public function getWidgets(): array
    {
        return [
            OrdersByStatusChartWidget::class,
            StockHealthChartWidget::class,
            CustomerAddressCoverageChartWidget::class,
            LowStockProductsWidget::class,
            RecentOrdersWidget::class,
        ];
    }

    public function getColumns(): int|array
    {
        return 3;
    }
}
