<?php

declare(strict_types=1);

namespace App\Application\Product\Command\Handler;

use App\Application\Product\Command\AdjustStockCommand;
use App\Application\Product\DTO\ProductResponse;
use App\Application\Shared\Bus\EventBusInterface;
use App\Domain\Product\Exception\ProductNotFoundException;
use App\Domain\Product\Repository\ProductRepositoryInterface;
use InvalidArgumentException;

final class AdjustStockHandler
{
    public function __construct(
        private readonly ProductRepositoryInterface $products,
        private readonly EventBusInterface $eventBus,
    ) {}

    public function handle(AdjustStockCommand $command): ProductResponse
    {
        if ($command->delta === 0) {
            throw new InvalidArgumentException('Stock adjustment delta cannot be zero');
        }

        $product = $this->products->findById($command->id) ?? throw new ProductNotFoundException($command->id);

        if ($command->delta > 0) {
            $product->restock($command->delta, $command->reason);
        } else {
            $product->reserveStock(-$command->delta, $command->reason);
        }

        $this->products->save($product);
        $this->eventBus->publishMany($product->releaseEvents());

        return ProductResponse::from($product);
    }
}
