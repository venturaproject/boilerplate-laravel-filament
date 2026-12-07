<?php

declare(strict_types=1);

namespace App\Application\Order\DTO;

use App\Domain\Order\Entity\Order;
use LogicException;

final readonly class OrderResponse
{
    /**
     * @param  list<OrderLineResponse>  $lines
     */
    public function __construct(
        public int $id,
        public int $customerId,
        public string $status,
        public ?int $totalAmountMinorUnits,
        public ?string $totalCurrency,
        public array $lines,
        public string $createdAt,
    ) {}

    public static function from(Order $order): self
    {
        $total = $order->getTotal();

        return new self(
            id: $order->getId() ?? throw new LogicException('Order must be persisted before mapping to a response'),
            customerId: $order->getCustomerId(),
            status: $order->getStatus()->value,
            totalAmountMinorUnits: $total?->amountMinorUnits(),
            totalCurrency: $total?->currency()->value,
            lines: array_map(OrderLineResponse::from(...), $order->getLines()),
            createdAt: $order->getCreatedAt()->format(DATE_ATOM),
        );
    }
}
