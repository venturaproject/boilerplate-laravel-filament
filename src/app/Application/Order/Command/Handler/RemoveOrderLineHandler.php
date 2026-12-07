<?php

declare(strict_types=1);

namespace App\Application\Order\Command\Handler;

use App\Application\Order\Command\RemoveOrderLineCommand;
use App\Application\Order\DTO\OrderResponse;
use App\Domain\Order\Exception\OrderNotFoundException;
use App\Domain\Order\Repository\OrderRepositoryInterface;

final class RemoveOrderLineHandler
{
    public function __construct(
        private readonly OrderRepositoryInterface $orders,
    ) {}

    public function handle(RemoveOrderLineCommand $command): OrderResponse
    {
        $order = $this->orders->findById($command->orderId) ?? throw new OrderNotFoundException($command->orderId);

        $order->removeLine($command->lineId);
        $this->orders->save($order);

        return OrderResponse::from($order);
    }
}
