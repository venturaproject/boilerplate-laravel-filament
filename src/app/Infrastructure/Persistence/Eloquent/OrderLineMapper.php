<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Eloquent;

use App\Domain\Order\Entity\OrderLine;
use App\Domain\Product\ValueObject\Sku;
use App\Domain\Shared\ValueObject\Currency;
use App\Domain\Shared\ValueObject\Money;
use App\Infrastructure\Persistence\Eloquent\Model\OrderLineModel;

final class OrderLineMapper
{
    public static function toDomain(OrderLineModel $line): OrderLine
    {
        return OrderLine::reconstruct(
            id: $line->id,
            productId: $line->product_id,
            productSku: new Sku($line->product_sku),
            productName: $line->product_name,
            unitPrice: Money::fromMinorUnits($line->unit_price_amount_minor_units, Currency::from($line->unit_price_currency)),
            quantity: $line->quantity,
        );
    }
}
