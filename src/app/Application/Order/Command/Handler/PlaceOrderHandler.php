<?php

declare(strict_types=1);

namespace App\Application\Order\Command\Handler;

use App\Application\Order\Command\PlaceOrderCommand;
use App\Application\Order\DTO\OrderResponse;
use App\Application\Shared\Bus\EventBusInterface;
use App\Domain\Order\Exception\OrderNotFoundException;
use App\Domain\Order\Repository\OrderRepositoryInterface;
use App\Domain\Product\Exception\ProductNotFoundException;
use App\Domain\Product\Repository\ProductRepositoryInterface;

/**
 * Coordina dos agregados para un mismo comando: reserva stock en cada Product
 * de la orden (cada Product protege su propia invariante de stock) antes de
 * pasar la propia Order a Placed. Ningún agregado accede al interior del otro
 * — esta coordinación vive aquí, no dentro de Order::place() ni de
 * Product::reserveStock().
 */
final class PlaceOrderHandler
{
    public function __construct(
        private readonly OrderRepositoryInterface $orders,
        private readonly ProductRepositoryInterface $products,
        private readonly EventBusInterface $eventBus,
    ) {}

    public function handle(PlaceOrderCommand $command): OrderResponse
    {
        $order = $this->orders->findById($command->orderId) ?? throw new OrderNotFoundException($command->orderId);

        // Validate the transition before producing any stock effects.
        $order->place();

        foreach ($order->getLines() as $line) {
            $product = $this->products->findById($line->getProductId()) ?? throw new ProductNotFoundException($line->getProductId());
            $product->reserveStock($line->getQuantity(), 'order_placed');
            $this->products->save($product);
            $this->eventBus->publishMany($product->releaseEvents());
        }

        $this->orders->save($order);
        $this->eventBus->publishMany($order->releaseEvents());

        return OrderResponse::from($order);
    }
}
