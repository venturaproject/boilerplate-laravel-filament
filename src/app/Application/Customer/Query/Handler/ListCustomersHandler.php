<?php

declare(strict_types=1);

namespace App\Application\Customer\Query\Handler;

use App\Application\Customer\DTO\CustomerResponse;
use App\Application\Customer\Query\ListCustomersQuery;
use App\Domain\Customer\Repository\CustomerRepositoryInterface;

final class ListCustomersHandler
{
    public function __construct(
        private readonly CustomerRepositoryInterface $customers,
    ) {}

    /**
     * @return array{data: list<CustomerResponse>, meta: array{total: int, withAddress: int, withoutAddress: int}}
     */
    public function handle(ListCustomersQuery $query): array
    {
        $result = $this->customers->findPaginated($query->page, $query->limit, $query->search, $query->hasAddress);

        return [
            'data' => array_map(CustomerResponse::from(...), $result['data']),
            'meta' => [
                'total' => $result['total'],
                'withAddress' => $this->customers->countWithAddress(),
                'withoutAddress' => $this->customers->countWithoutAddress(),
            ],
        ];
    }
}
