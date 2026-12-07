<?php

declare(strict_types=1);

namespace App\Application\Order\Query\Handler;

use App\Application\Order\DTO\OrderResponse;
use App\Application\Order\Query\GetOrderByIdQuery;
use App\Domain\Order\Exception\OrderNotFoundException;
use App\Domain\Order\Repository\OrderRepositoryInterface;

final class GetOrderByIdHandler
{
    public function __construct(
        private readonly OrderRepositoryInterface $orders,
    ) {}

    public function handle(GetOrderByIdQuery $query): OrderResponse
    {
        $order = $this->orders->findById($query->id) ?? throw new OrderNotFoundException($query->id);

        return OrderResponse::from($order);
    }
}
