<?php

declare(strict_types=1);

namespace App\Application\Order\Command\Handler;

use App\Application\Order\Command\UpdateOrderLineQuantityCommand;
use App\Application\Order\DTO\OrderResponse;
use App\Domain\Order\Exception\OrderNotFoundException;
use App\Domain\Order\Repository\OrderRepositoryInterface;

final class UpdateOrderLineQuantityHandler
{
    public function __construct(
        private readonly OrderRepositoryInterface $orders,
    ) {}

    public function handle(UpdateOrderLineQuantityCommand $command): OrderResponse
    {
        $order = $this->orders->findById($command->orderId) ?? throw new OrderNotFoundException($command->orderId);

        $order->changeLineQuantity($command->lineId, $command->quantity);
        $this->orders->save($order);

        return OrderResponse::from($order);
    }
}
