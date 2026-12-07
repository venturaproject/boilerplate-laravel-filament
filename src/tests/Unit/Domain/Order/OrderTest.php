<?php

declare(strict_types=1);

namespace Tests\Unit\Domain\Order;

use App\Domain\Order\Entity\Order;
use App\Domain\Order\Exception\EmptyOrderException;
use App\Domain\Order\Exception\OrderNotModifiableException;
use App\Domain\Product\ValueObject\Sku;
use App\Domain\Shared\ValueObject\Currency;
use App\Domain\Shared\ValueObject\Money;
use Tests\TestCase;

class OrderTest extends TestCase
{
    public function test_cannot_place_an_empty_order(): void
    {
        $order = Order::startDraft(1, null);
        $order->setId(1);

        $this->expectException(EmptyOrderException::class);

        $order->place();
    }

    public function test_cannot_place_an_order_twice(): void
    {
        $order = Order::startDraft(1, null);
        $order->setId(1);
        $order->addLine(1, new Sku('ABC-1234'), 'Test product', Money::fromMinorUnits(1000, Currency::EUR), 2);

        $order->place();

        $this->expectException(OrderNotModifiableException::class);

        $order->place();
    }

    public function test_cannot_add_a_line_to_a_placed_order(): void
    {
        $order = Order::startDraft(1, null);
        $order->setId(1);
        $order->addLine(1, new Sku('ABC-1234'), 'Test product', Money::fromMinorUnits(1000, Currency::EUR), 1);
        $order->place();

        $this->expectException(OrderNotModifiableException::class);

        $order->addLine(2, new Sku('ABC-5678'), 'Another product', Money::fromMinorUnits(500, Currency::EUR), 1);
    }

    public function test_total_is_the_sum_of_line_totals(): void
    {
        $order = Order::startDraft(1, null);
        $order->setId(1);
        $order->addLine(1, new Sku('ABC-1234'), 'Test product', Money::fromMinorUnits(1000, Currency::EUR), 2);
        $order->addLine(2, new Sku('ABC-5678'), 'Another product', Money::fromMinorUnits(500, Currency::EUR), 1);

        $this->assertSame(2500, $order->getTotal()?->amountMinorUnits());
    }
}
