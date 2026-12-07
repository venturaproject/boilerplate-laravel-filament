<?php

declare(strict_types=1);

namespace App\Application\Order\Command\Handler;

use App\Application\Order\Command\CancelOrderCommand;
use App\Application\Order\DTO\OrderResponse;
use App\Application\Shared\Bus\EventBusInterface;
use App\Domain\Order\Exception\OrderNotFoundException;
use App\Domain\Order\Repository\OrderRepositoryInterface;

final class CancelOrderHandler
{
    public function __construct(
        private readonly OrderRepositoryInterface $orders,
        private readonly EventBusInterface $eventBus,
    ) {}

    public function handle(CancelOrderCommand $command): OrderResponse
    {
        $order = $this->orders->findById($command->orderId) ?? throw new OrderNotFoundException($command->orderId);

        $order->cancel();
        $this->orders->save($order);
        $this->eventBus->publishMany($order->releaseEvents());

        return OrderResponse::from($order);
    }
}
