<?php

declare(strict_types=1);

namespace App\Application\Customer\Command\Handler;

use App\Application\Customer\Command\DeleteCustomerCommand;
use App\Domain\Customer\Exception\CustomerNotFoundException;
use App\Domain\Customer\Repository\CustomerRepositoryInterface;

final class DeleteCustomerHandler
{
    public function __construct(
        private readonly CustomerRepositoryInterface $customers,
    ) {}

    public function handle(DeleteCustomerCommand $command): void
    {
        $customer = $this->customers->findById($command->customerId)
            ?? throw new CustomerNotFoundException($command->customerId);

        $this->customers->delete($customer);
    }
}
