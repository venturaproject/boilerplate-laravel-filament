<?php

declare(strict_types=1);

namespace App\Domain\Order\Event;

use App\Domain\Shared\DomainEvent;

final class OrderLineAdded extends DomainEvent
{
    public function __construct(
        public readonly int $orderId,
        public readonly int $productId,
        public readonly int $quantity,
    ) {
        parent::__construct();
    }
}
