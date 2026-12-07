<?php

declare(strict_types=1);

namespace Tests\Feature\Filament;

use App\Infrastructure\Filament\Resources\OrderResource\Pages\CreateOrder;
use App\Infrastructure\Persistence\Eloquent\Model\CustomerModel;
use App\Infrastructure\Persistence\Eloquent\Model\OrderModel;
use App\Infrastructure\Persistence\Eloquent\Model\ProductModel;
use App\Infrastructure\Persistence\Eloquent\Model\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class CreateOrderWithMultipleLinesTest extends TestCase
{
    use RefreshDatabase;

    public function test_creating_an_order_with_multiple_lines_via_the_repeater(): void
    {
        $this->seed(RolesAndPermissionsSeeder::class);

        $admin = User::create([
            'name' => 'Admin',
            'username' => 'admin.order.repeater',
            'email' => 'admin.order.repeater@example.com',
            'password' => 'password',
        ]);
        $admin->assignRole('Administrador');
        $this->actingAs($admin);

        $customer = CustomerModel::create([
            'name' => 'Cliente de prueba',
            'email' => 'cliente.repeater@example.com',
        ]);
        $productOne = ProductModel::create([
            'sku' => 'ABC-1111',
            'name' => 'Producto uno',
            'price_amount_minor_units' => 1000,
            'price_currency' => 'EUR',
            'stock_quantity' => 10,
        ]);
        $productTwo = ProductModel::create([
            'sku' => 'ABC-2222',
            'name' => 'Producto dos',
            'price_amount_minor_units' => 2000,
            'price_currency' => 'EUR',
            'stock_quantity' => 10,
        ]);

        Livewire::test(CreateOrder::class)
            ->fillForm([
                'customer_id' => $customer->id,
                'lines' => [
                    ['product_id' => $productOne->id, 'quantity' => 2],
                    ['product_id' => $productTwo->id, 'quantity' => 3],
                ],
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $order = OrderModel::where('customer_id', $customer->id)->firstOrFail();

        $this->assertSame(2, $order->lines()->count());
        $this->assertSame(1000 * 2 + 2000 * 3, $order->total_amount_minor_units);
    }
}
