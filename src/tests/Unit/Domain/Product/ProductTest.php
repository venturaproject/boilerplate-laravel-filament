<?php

declare(strict_types=1);

namespace Tests\Unit\Domain\Product;

use App\Domain\Product\Entity\Product;
use App\Domain\Product\Exception\InsufficientStockException;
use App\Domain\Product\ValueObject\Sku;
use App\Domain\Shared\ValueObject\Currency;
use App\Domain\Shared\ValueObject\Money;
use Tests\TestCase;

class ProductTest extends TestCase
{
    public function test_cannot_reserve_more_stock_than_available(): void
    {
        $product = Product::create(
            new Sku('ABC-1234'),
            'Test product',
            null,
            Money::fromMinorUnits(1000, Currency::EUR),
            5,
        );
        $product->setId(1);

        $this->expectException(InsufficientStockException::class);

        $product->reserveStock(10);
    }

    public function test_can_reserve_stock_within_available_quantity(): void
    {
        $product = Product::create(
            new Sku('ABC-1234'),
            'Test product',
            null,
            Money::fromMinorUnits(1000, Currency::EUR),
            5,
        );
        $product->setId(1);

        $product->reserveStock(3);

        $this->assertSame(2, $product->getStockQuantity());
    }

    public function test_restock_increases_quantity(): void
    {
        $product = Product::create(
            new Sku('ABC-1234'),
            'Test product',
            null,
            Money::fromMinorUnits(1000, Currency::EUR),
            5,
        );
        $product->setId(1);

        $product->restock(10);

        $this->assertSame(15, $product->getStockQuantity());
    }
}
