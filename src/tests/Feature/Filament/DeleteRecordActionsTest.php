<?php

declare(strict_types=1);

namespace Tests\Feature\Filament;

use App\Infrastructure\Filament\Resources\CustomerResource\Pages\ListCustomers;
use App\Infrastructure\Filament\Resources\ProductResource\Pages\ListProducts;
use App\Infrastructure\Persistence\Eloquent\Model\CustomerModel;
use App\Infrastructure\Persistence\Eloquent\Model\ProductModel;
use App\Infrastructure\Persistence\Eloquent\Model\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class DeleteRecordActionsTest extends TestCase
{
    use RefreshDatabase;

    public function test_deleting_a_customer_from_the_table_action_dispatches_the_command(): void
    {
        $this->seed(RolesAndPermissionsSeeder::class);

        $admin = User::create([
            'name' => 'Admin',
            'username' => 'admin.delete.customer',
            'email' => 'admin.delete.customer@example.com',
            'password' => 'password',
        ]);
        $admin->assignRole('Administrador');
        $this->actingAs($admin);

        $customer = CustomerModel::create([
            'name' => 'Cliente a borrar',
            'email' => 'borrar.tabla@example.com',
        ]);

        Livewire::test(ListCustomers::class)
            ->callTableAction('delete', $customer);

        $this->assertDatabaseMissing('customers', ['id' => $customer->id]);
    }

    public function test_deleting_a_product_from_the_table_action_dispatches_the_command(): void
    {
        $this->seed(RolesAndPermissionsSeeder::class);

        $admin = User::create([
            'name' => 'Admin',
            'username' => 'admin.delete.product',
            'email' => 'admin.delete.product@example.com',
            'password' => 'password',
        ]);
        $admin->assignRole('Administrador');
        $this->actingAs($admin);

        $product = ProductModel::create([
            'sku' => 'DEL-0002',
            'name' => 'Producto a borrar',
            'price_amount_minor_units' => 1500,
            'price_currency' => 'EUR',
            'stock_quantity' => 3,
        ]);

        Livewire::test(ListProducts::class)
            ->callTableAction('delete', $product);

        $this->assertDatabaseMissing('products', ['id' => $product->id]);
    }
}
