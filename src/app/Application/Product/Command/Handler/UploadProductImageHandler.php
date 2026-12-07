<?php

declare(strict_types=1);

namespace App\Application\Product\Command\Handler;

use App\Application\Product\Command\UploadProductImageCommand;
use App\Application\Product\DTO\ProductResponse;
use App\Domain\Product\Exception\ProductNotFoundException;
use App\Domain\Product\Repository\ProductRepositoryInterface;

final class UploadProductImageHandler
{
    public function __construct(
        private readonly ProductRepositoryInterface $products,
    ) {}

    public function handle(UploadProductImageCommand $command): ProductResponse
    {
        $product = $this->products->findById($command->id) ?? throw new ProductNotFoundException($command->id);

        $product->attachImage($command->filename);
        $this->products->save($product);

        return ProductResponse::from($product);
    }
}
