<?php

declare(strict_types=1);

namespace App\Application\Product\Query\Handler;

use App\Application\Product\DTO\ProductResponse;
use App\Application\Product\Query\GetProductByIdQuery;
use App\Domain\Product\Exception\ProductNotFoundException;
use App\Domain\Product\Repository\ProductRepositoryInterface;

final class GetProductByIdHandler
{
    public function __construct(
        private readonly ProductRepositoryInterface $products,
    ) {}

    public function handle(GetProductByIdQuery $query): ProductResponse
    {
        $product = $this->products->findById($query->id) ?? throw new ProductNotFoundException($query->id);

        return ProductResponse::from($product);
    }
}
