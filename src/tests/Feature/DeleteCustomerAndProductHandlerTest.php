<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Application\Customer\Command\DeleteCustomerCommand;
use App\Application\Product\Command\DeleteProductCommand;
use App\Application\Shared\Bus\CommandBusInterface;
use App\Domain\Customer\Exception\CustomerNotFoundException;
use App\Domain\Product\Exception\ProductNotFoundException;
use App\Infrastructure\Persistence\Eloquent\Model\CustomerModel;
use App\Infrastructure\Persistence\Eloquent\Model\ProductModel;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DeleteCustomerAndProductHandlerTest extends TestCase
{
    use RefreshDatabase;

    public function test_deleting_a_customer_removes_it_from_the_database(): void
    {
        $customer = CustomerModel::create([
            'name' => 'Cliente a borrar',
            'email' => 'borrar@example.com',
        ]);

        app(CommandBusInterface::class)->dispatch(new DeleteCustomerCommand($customer->id));

        $this->assertDatabaseMissing('customers', ['id' => $customer->id]);
    }

    public function test_deleting_a_missing_customer_throws(): void
    {
        $this->expectException(CustomerNotFoundException::class);

        app(CommandBusInterface::class)->dispatch(new DeleteCustomerCommand(999999));
    }

    public function test_deleting_a_product_removes_it_from_the_database(): void
    {
        $product = ProductModel::create([
            'sku' => 'DEL-0001',
            'name' => 'Producto a borrar',
            'price_amount_minor_units' => 1000,
            'price_currency' => 'EUR',
            'stock_quantity' => 5,
        ]);

        app(CommandBusInterface::class)->dispatch(new DeleteProductCommand($product->id));

        $this->assertDatabaseMissing('products', ['id' => $product->id]);
    }

    public function test_deleting_a_missing_product_throws(): void
    {
        $this->expectException(ProductNotFoundException::class);

        app(CommandBusInterface::class)->dispatch(new DeleteProductCommand(999999));
    }
}
