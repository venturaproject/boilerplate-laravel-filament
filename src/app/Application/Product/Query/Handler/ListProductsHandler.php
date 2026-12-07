<?php

declare(strict_types=1);

namespace App\Application\Product\Query\Handler;

use App\Application\Product\DTO\ProductResponse;
use App\Application\Product\Query\ListProductsQuery;
use App\Domain\Product\Repository\ProductRepositoryInterface;

final class ListProductsHandler
{
    private const LOW_STOCK_THRESHOLD = 5;

    public function __construct(
        private readonly ProductRepositoryInterface $products,
    ) {}

    /**
     * @return array{data: list<ProductResponse>, meta: array{total: int, lowStock: int, outOfStock: int}}
     */
    public function handle(ListProductsQuery $query): array
    {
        $result = $this->products->findPaginated($query->page, $query->limit, $query->search);

        return [
            'data' => array_map(ProductResponse::from(...), $result['data']),
            'meta' => [
                'total' => $result['total'],
                'lowStock' => $this->products->countLowStock(self::LOW_STOCK_THRESHOLD),
                'outOfStock' => $this->products->countLowStock(0),
            ],
        ];
    }
}
