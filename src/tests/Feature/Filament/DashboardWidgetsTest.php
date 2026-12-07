<?php

declare(strict_types=1);

namespace Tests\Feature\Filament;

use App\Infrastructure\Filament\Widgets\CustomerAddressCoverageChartWidget;
use App\Infrastructure\Filament\Widgets\LowStockProductsWidget;
use App\Infrastructure\Filament\Widgets\OrdersByStatusChartWidget;
use App\Infrastructure\Filament\Widgets\OverviewStatsWidget;
use App\Infrastructure\Filament\Widgets\RecentOrdersWidget;
use App\Infrastructure\Filament\Widgets\StockHealthChartWidget;
use App\Infrastructure\Persistence\Eloquent\Model\CustomerModel;
use App\Infrastructure\Persistence\Eloquent\Model\OrderModel;
use App\Infrastructure\Persistence\Eloquent\Model\ProductModel;
use App\Infrastructure\Persistence\Eloquent\Model\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class DashboardWidgetsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolesAndPermissionsSeeder::class);

        $admin = User::create([
            'name' => 'Admin',
            'username' => 'admin.dashboard',
            'email' => 'admin.dashboard@example.com',
            'password' => 'password',
        ]);
        $admin->assignRole('Administrador');

        $customer = CustomerModel::create([
            'name' => 'Cliente de prueba',
            'email' => 'cliente.dashboard@example.com',
        ]);

        ProductModel::create([
            'sku' => 'ABC-1111',
            'name' => 'Producto con poco stock',
            'price_amount_minor_units' => 1999,
            'price_currency' => 'EUR',
            'stock_quantity' => 2,
        ]);

        OrderModel::create([
            'customer_id' => $customer->id,
            'status' => 'placed',
            'total_amount_minor_units' => 1999,
            'total_currency' => 'EUR',
        ]);

        $this->actingAs($admin);
    }

    public function test_dashboard_page_loads(): void
    {
        $this->get('/admin')->assertOk();
    }

    public function test_overview_stats_widget_renders(): void
    {
        Livewire::test(OverviewStatsWidget::class)
            ->assertOk()
            ->assertSee('Productos')
            ->assertSee('Stock bajo')
            ->assertSee('Clientes')
            ->assertSee('Pedidos')
            ->assertSee('fi-wi-stats-overview-stat-tooltip-btn', false)
            ->assertSee('Número total de productos registrados en el catálogo.', false);
    }

    public function test_orders_by_status_chart_widget_renders(): void
    {
        Livewire::test(OrdersByStatusChartWidget::class)
            ->assertOk()
            ->assertSee('Pedidos por estado');
    }

    public function test_stock_health_chart_widget_renders(): void
    {
        Livewire::test(StockHealthChartWidget::class)
            ->assertOk()
            ->assertSee('Salud del stock');
    }

    public function test_customer_address_coverage_chart_widget_renders(): void
    {
        Livewire::test(CustomerAddressCoverageChartWidget::class)
            ->assertOk()
            ->assertSee('Cobertura de direcciones');
    }

    public function test_low_stock_products_widget_renders(): void
    {
        Livewire::test(LowStockProductsWidget::class)
            ->assertOk()
            ->assertSee('Productos con stock bajo')
            ->assertSee('ABC-1111');
    }

    public function test_recent_orders_widget_renders(): void
    {
        Livewire::test(RecentOrdersWidget::class)
            ->assertOk()
            ->assertSee('Pedidos recientes')
            ->assertSee('Confirmado');
    }
}
