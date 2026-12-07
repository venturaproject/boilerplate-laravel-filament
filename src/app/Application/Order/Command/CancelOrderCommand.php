<?php

declare(strict_types=1);

namespace App\Application\Order\Command;

final readonly class CancelOrderCommand implements \App\Application\Shared\Bus\TransactionalCommand
{
    public function __construct(
        public int $orderId,
    ) {}
}
