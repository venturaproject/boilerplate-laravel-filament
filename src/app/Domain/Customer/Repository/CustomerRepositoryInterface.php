<?php

declare(strict_types=1);

namespace App\Domain\Customer\Repository;

use App\Domain\Customer\Entity\Customer;
use App\Domain\Shared\ValueObject\Email;

interface CustomerRepositoryInterface
{
    public function findById(int $id): ?Customer;

    public function findByEmail(Email $email): ?Customer;

    /**
     * @param  list<int>  $ids
     * @return list<Customer>
     */
    public function findByIds(array $ids): array;

    /**
     * @return array{data: list<Customer>, total: int}
     */
    public function findPaginated(int $page, int $limit, ?string $search = null, ?bool $hasAddress = null): array;

    public function countAll(): int;

    public function countWithAddress(): int;

    public function countWithoutAddress(): int;

    /**
     * @return list<Customer>
     */
    public function findForExport(): array;

    public function save(Customer $customer): Customer;

    public function delete(Customer $customer): void;
}
