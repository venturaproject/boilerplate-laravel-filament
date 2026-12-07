<?php

declare(strict_types=1);

namespace App\Domain\Order\Repository;

use App\Domain\Order\Entity\Order;
use App\Domain\Order\ValueObject\OrderStatus;

interface OrderRepositoryInterface
{
    public function findById(int $id): ?Order;

    /**
     * @param  list<int>  $ids
     * @return list<Order>
     */
    public function findByIds(array $ids): array;

    /**
     * @return array{data: list<Order>, total: int}
     */
    public function findPaginated(int $page, int $limit, ?int $customerId = null, ?OrderStatus $status = null): array;

    public function countAll(): int;

    public function countByStatus(OrderStatus $status): int;

    /**
     * @return list<Order>
     */
    public function findForExport(): array;

    public function save(Order $order): Order;
}
