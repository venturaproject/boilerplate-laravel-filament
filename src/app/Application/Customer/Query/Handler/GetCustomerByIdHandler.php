<?php

declare(strict_types=1);

namespace App\Application\Customer\Query\Handler;

use App\Application\Customer\DTO\CustomerResponse;
use App\Application\Customer\Query\GetCustomerByIdQuery;
use App\Domain\Customer\Exception\CustomerNotFoundException;
use App\Domain\Customer\Repository\CustomerRepositoryInterface;

final class GetCustomerByIdHandler
{
    public function __construct(
        private readonly CustomerRepositoryInterface $customers,
    ) {}

    public function handle(GetCustomerByIdQuery $query): CustomerResponse
    {
        $customer = $this->customers->findById($query->id) ?? throw new CustomerNotFoundException($query->id);

        return CustomerResponse::from($customer);
    }
}
