<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Infrastructure\Persistence\Eloquent\Model\CustomerModel;
use App\Infrastructure\Persistence\Eloquent\Model\OrderLineModel;
use App\Infrastructure\Persistence\Eloquent\Model\OrderModel;
use App\Infrastructure\Persistence\Eloquent\Model\ProductModel;
use Illuminate\Database\Seeder;
use RuntimeException;

class CustomerProductOrderSeeder extends Seeder
{
    public function run(): void
    {
        $customers = collect([
            ['name' => 'Ana García', 'email' => 'ana.garcia@example.com', 'address_street' => 'Calle Mayor 1', 'address_city' => 'Madrid', 'address_postal_code' => '28001', 'address_country' => 'España'],
            ['name' => 'Luis Fernández', 'email' => 'luis.fernandez@example.com', 'address_street' => 'Gran Vía 25', 'address_city' => 'Barcelona', 'address_postal_code' => '08001', 'address_country' => 'España'],
            ['name' => 'María López', 'email' => 'maria.lopez@example.com', 'address_street' => null, 'address_city' => null, 'address_postal_code' => null, 'address_country' => null],
            ['name' => 'Carlos Ruiz', 'email' => 'carlos.ruiz@example.com', 'address_street' => 'Av. Constitución 10', 'address_city' => 'Sevilla', 'address_postal_code' => '41001', 'address_country' => 'España'],
            ['name' => 'Elena Sánchez', 'email' => 'elena.sanchez@example.com', 'address_street' => null, 'address_city' => null, 'address_postal_code' => null, 'address_country' => null],
        ])->map(fn(array $data) => CustomerModel::updateOrCreate(['email' => $data['email']], $data));

        $products = collect([
            ['sku' => 'ABC-1001', 'name' => 'Teclado mecánico', 'description' => 'Teclado mecánico retroiluminado', 'price_amount_minor_units' => 6999, 'price_currency' => 'EUR', 'stock_quantity' => 40],
            ['sku' => 'ABC-1002', 'name' => 'Ratón inalámbrico', 'description' => 'Ratón ergonómico inalámbrico', 'price_amount_minor_units' => 2499, 'price_currency' => 'EUR', 'stock_quantity' => 60],
            ['sku' => 'ABC-1003', 'name' => 'Monitor 27"', 'description' => 'Monitor IPS 27 pulgadas', 'price_amount_minor_units' => 21999, 'price_currency' => 'EUR', 'stock_quantity' => 15],
            ['sku' => 'ABC-1004', 'name' => 'Webcam HD', 'description' => 'Webcam 1080p con micrófono', 'price_amount_minor_units' => 3999, 'price_currency' => 'EUR', 'stock_quantity' => 4],
            ['sku' => 'ABC-1005', 'name' => 'Auriculares Bluetooth', 'description' => 'Auriculares con cancelación de ruido', 'price_amount_minor_units' => 8999, 'price_currency' => 'EUR', 'stock_quantity' => 0],
            ['sku' => 'ABC-1006', 'name' => 'Hub USB-C', 'description' => '7 en 1 con HDMI y lector de tarjetas', 'price_amount_minor_units' => 3499, 'price_currency' => 'EUR', 'stock_quantity' => 25],
            ['sku' => 'ABC-1007', 'name' => 'Silla de escritorio', 'description' => 'Silla ergonómica ajustable', 'price_amount_minor_units' => 15999, 'price_currency' => 'EUR', 'stock_quantity' => 8],
            ['sku' => 'ABC-1008', 'name' => 'Lámpara de escritorio LED', 'description' => 'Regulable, con puerto USB', 'price_amount_minor_units' => 2999, 'price_currency' => 'EUR', 'stock_quantity' => 30],
            ['sku' => 'ABC-1009', 'name' => 'Soporte para portátil', 'description' => 'Soporte de aluminio ajustable', 'price_amount_minor_units' => 1999, 'price_currency' => 'EUR', 'stock_quantity' => 3],
            ['sku' => 'ABC-1010', 'name' => 'Disco SSD 1TB', 'description' => 'SSD NVMe de alto rendimiento', 'price_amount_minor_units' => 8499, 'price_currency' => 'EUR', 'stock_quantity' => 50],
        ])->map(fn(array $data) => ProductModel::updateOrCreate(['sku' => $data['sku']], $data));

        $customer = fn(int $i): CustomerModel => $customers[$i] ?? throw new RuntimeException("Missing seeded customer at index {$i}");
        $product = fn(int $i): ProductModel => $products[$i] ?? throw new RuntimeException("Missing seeded product at index {$i}");

        $this->seedOrder($customer(0), [[$product(0), 1], [$product(1), 2]], 'placed');
        $this->seedOrder($customer(1), [[$product(2), 1]], 'draft');
        $this->seedOrder($customer(2), [[$product(5), 3], [$product(8), 1]], 'cancelled');
        $this->seedOrder($customer(3), [[$product(9), 2]], 'placed');
    }

    /**
     * @param  list<array{0: ProductModel, 1: int}>  $items
     */
    private function seedOrder(CustomerModel $customer, array $items, string $status): void
    {
        $total = 0;
        $currency = 'EUR';

        foreach ($items as [$product, $quantity]) {
            $total += $product->price_amount_minor_units * $quantity;
        }

        $order = OrderModel::create([
            'customer_id' => $customer->id,
            'status' => $status,
            'shipping_address_street' => $customer->address_street,
            'shipping_address_city' => $customer->address_city,
            'shipping_address_postal_code' => $customer->address_postal_code,
            'shipping_address_country' => $customer->address_country,
            'total_amount_minor_units' => $total,
            'total_currency' => $currency,
        ]);

        foreach ($items as [$product, $quantity]) {
            OrderLineModel::create([
                'order_id' => $order->id,
                'product_id' => $product->id,
                'product_sku' => $product->sku,
                'product_name' => $product->name,
                'unit_price_amount_minor_units' => $product->price_amount_minor_units,
                'unit_price_currency' => $product->price_currency,
                'quantity' => $quantity,
            ]);
        }
    }
}
