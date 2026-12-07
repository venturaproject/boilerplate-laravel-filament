<?php

declare(strict_types=1);

namespace App\Application\Order\Command\Handler;

use App\Application\Order\Command\AddOrderLineCommand;
use App\Application\Order\DTO\OrderResponse;
use App\Application\Shared\Bus\EventBusInterface;
use App\Domain\Customer\Exception\CustomerNotFoundException;
use App\Domain\Customer\Repository\CustomerRepositoryInterface;
use App\Domain\Order\Entity\Order;
use App\Domain\Order\Exception\OrderNotFoundException;
use App\Domain\Order\Repository\OrderRepositoryInterface;
use App\Domain\Product\Exception\ProductNotFoundException;
use App\Domain\Product\Repository\ProductRepositoryInterface;
use InvalidArgumentException;

final class AddOrderLineHandler
{
    public function __construct(
        private readonly OrderRepositoryInterface $orders,
        private readonly CustomerRepositoryInterface $customers,
        private readonly ProductRepositoryInterface $products,
        private readonly EventBusInterface $eventBus,
    ) {}

    public function handle(AddOrderLineCommand $command): OrderResponse
    {
        if ($command->orderId !== null) {
            $order = $this->orders->findById($command->orderId) ?? throw new OrderNotFoundException($command->orderId);
        } else {
            if ($command->customerId === null) {
                throw new InvalidArgumentException('customerId is required to start a new order');
            }

            $customer = $this->customers->findById($command->customerId) ?? throw new CustomerNotFoundException($command->customerId);
            $order = Order::startDraft($customer->getId() ?? throw new InvalidArgumentException('Customer must be persisted'), $customer->getAddress());

            // addLine() needs the order's id to raise its domain event, so a
            // brand-new order must be persisted once (with zero lines) before
            // the first line can be added.
            $this->orders->save($order);
        }

        $product = $this->products->findById($command->productId) ?? throw new ProductNotFoundException($command->productId);
        $order->addLine($product->getId() ?? throw new InvalidArgumentException('Product must be persisted'), $product->getSku(), $product->getName(), $product->getPrice(), $command->quantity);

        $this->orders->save($order);
        $this->eventBus->publishMany($order->releaseEvents());

        return OrderResponse::from($order);
    }
}
