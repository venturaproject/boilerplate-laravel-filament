<?php

declare(strict_types=1);

namespace Tests\Feature\Filament;

use App\Infrastructure\Persistence\Eloquent\Model\CustomerModel;
use App\Infrastructure\Persistence\Eloquent\Model\OrderLineModel;
use App\Infrastructure\Persistence\Eloquent\Model\OrderModel;
use App\Infrastructure\Persistence\Eloquent\Model\ProductModel;
use App\Infrastructure\Persistence\Eloquent\Model\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CustomerProductOrderResourcesSmokeTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolesAndPermissionsSeeder::class);

        $this->admin = User::create([
            'name' => 'Admin Smoke',
            'username' => 'admin.smoke',
            'email' => 'admin.smoke@example.com',
            'password' => 'password',
        ]);
        $this->admin->assignRole('Administrador');
    }

    public function test_customer_pages_load(): void
    {
        $customer = CustomerModel::create([
            'name' => 'Cliente de prueba',
            'email' => 'cliente@example.com',
        ]);

        $this->actingAs($this->admin);

        $this->get('/admin/customers')->assertOk();
        $this->get('/admin/customers/create')->assertOk();
        $this->get("/admin/customers/{$customer->id}")->assertOk();
        $this->get("/admin/customers/{$customer->id}/edit")->assertOk();
    }

    public function test_product_pages_load(): void
    {
        $product = ProductModel::create([
            'sku' => 'ABC-1234',
            'name' => 'Producto de prueba',
            'price_amount_minor_units' => 1999,
            'price_currency' => 'EUR',
            'stock_quantity' => 10,
        ]);

        $this->actingAs($this->admin);

        $this->get('/admin/products')->assertOk();
        $this->get('/admin/products/create')->assertOk();
        $this->get("/admin/products/{$product->id}")->assertOk();
        $this->get("/admin/products/{$product->id}/edit")->assertOk();
    }

    public function test_order_pages_load(): void
    {
        $customer = CustomerModel::create([
            'name' => 'Cliente de prueba',
            'email' => 'cliente2@example.com',
        ]);
        $product = ProductModel::create([
            'sku' => 'ABC-5678',
            'name' => 'Producto de prueba 2',
            'price_amount_minor_units' => 999,
            'price_currency' => 'EUR',
            'stock_quantity' => 10,
        ]);
        $order = OrderModel::create([
            'customer_id' => $customer->id,
            'status' => 'draft',
        ]);
        OrderLineModel::create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'product_sku' => $product->sku,
            'product_name' => $product->name,
            'unit_price_amount_minor_units' => $product->price_amount_minor_units,
            'unit_price_currency' => $product->price_currency,
            'quantity' => 1,
        ]);

        $this->actingAs($this->admin);

        $this->get('/admin/orders')->assertOk();
        $this->get('/admin/orders/create')->assertOk();
        $this->get("/admin/orders/{$order->id}")->assertOk();
    }
}
