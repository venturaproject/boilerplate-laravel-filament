<?php

declare(strict_types=1);

namespace App\Application\Product\Command\Handler;

use App\Application\Product\Command\DeleteProductCommand;
use App\Domain\Product\Exception\ProductNotFoundException;
use App\Domain\Product\Repository\ProductRepositoryInterface;

final class DeleteProductHandler
{
    public function __construct(
        private readonly ProductRepositoryInterface $products,
    ) {}

    public function handle(DeleteProductCommand $command): void
    {
        $product = $this->products->findById($command->productId)
            ?? throw new ProductNotFoundException($command->productId);

        $this->products->delete($product);
    }
}
