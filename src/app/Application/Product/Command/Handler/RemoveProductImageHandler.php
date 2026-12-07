<?php

declare(strict_types=1);

namespace App\Application\Product\Command\Handler;

use App\Application\Product\Command\RemoveProductImageCommand;
use App\Application\Product\DTO\ProductResponse;
use App\Domain\Product\Exception\ProductNotFoundException;
use App\Domain\Product\Repository\ProductRepositoryInterface;

final class RemoveProductImageHandler
{
    public function __construct(
        private readonly ProductRepositoryInterface $products,
    ) {}

    public function handle(RemoveProductImageCommand $command): ProductResponse
    {
        $product = $this->products->findById($command->id) ?? throw new ProductNotFoundException($command->id);

        $product->removeImage();
        $this->products->save($product);

        return ProductResponse::from($product);
    }
}
