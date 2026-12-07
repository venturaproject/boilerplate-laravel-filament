<?php

declare(strict_types=1);

namespace App\Application\Order\Query\Handler;

use App\Application\Order\DTO\OrderResponse;
use App\Application\Order\Query\ListOrdersQuery;
use App\Domain\Order\Repository\OrderRepositoryInterface;
use App\Domain\Order\ValueObject\OrderStatus;

final class ListOrdersHandler
{
    public function __construct(
        private readonly OrderRepositoryInterface $orders,
    ) {}

    /**
     * @return array{data: list<OrderResponse>, meta: array{total: int, draft: int, placed: int, cancelled: int}}
     */
    public function handle(ListOrdersQuery $query): array
    {
        $result = $this->orders->findPaginated($query->page, $query->limit, $query->customerId, $query->status);

        return [
            'data' => array_map(OrderResponse::from(...), $result['data']),
            'meta' => [
                'total' => $result['total'],
                'draft' => $this->orders->countByStatus(OrderStatus::Draft),
                'placed' => $this->orders->countByStatus(OrderStatus::Placed),
                'cancelled' => $this->orders->countByStatus(OrderStatus::Cancelled),
            ],
        ];
    }
}
