<?php

declare(strict_types=1);

namespace App\Domain\Product\Repository;

use App\Domain\Product\Entity\Product;
use App\Domain\Product\ValueObject\Sku;

interface ProductRepositoryInterface
{
    public function findById(int $id): ?Product;

    public function findBySku(Sku $sku): ?Product;

    /**
     * @param  list<int>  $ids
     * @return list<Product>
     */
    public function findByIds(array $ids): array;

    /**
     * @return array{data: list<Product>, total: int}
     */
    public function findPaginated(int $page, int $limit, ?string $search = null): array;

    public function countAll(): int;

    public function countLowStock(int $threshold): int;

    /**
     * @return list<Product>
     */
    public function findForExport(): array;

    public function save(Product $product): Product;

    public function delete(Product $product): void;
}
