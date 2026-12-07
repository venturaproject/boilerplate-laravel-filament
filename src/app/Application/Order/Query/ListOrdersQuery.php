<?php

declare(strict_types=1);

namespace App\Application\Order\Query;

use App\Domain\Order\ValueObject\OrderStatus;

final readonly class ListOrdersQuery
{
    public function __construct(
        public int $page = 1,
        public int $limit = 15,
        public ?int $customerId = null,
        public ?OrderStatus $status = null,
    ) {}
}
