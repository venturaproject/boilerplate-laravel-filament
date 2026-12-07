<?php

declare(strict_types=1);

namespace App\Application\Customer\Command\Handler;

use App\Application\Customer\Command\UpdateCustomerAddressCommand;
use App\Application\Customer\DTO\CustomerResponse;
use App\Application\Shared\Bus\EventBusInterface;
use App\Domain\Customer\Exception\CustomerNotFoundException;
use App\Domain\Customer\Repository\CustomerRepositoryInterface;
use App\Domain\Customer\ValueObject\Address;

final class UpdateCustomerAddressHandler
{
    public function __construct(
        private readonly CustomerRepositoryInterface $customers,
        private readonly EventBusInterface $eventBus,
    ) {}

    public function handle(UpdateCustomerAddressCommand $command): CustomerResponse
    {
        $customer = $this->customers->findById($command->customerId) ?? throw new CustomerNotFoundException($command->customerId);

        $customer->changeAddress(new Address(
            $command->addressStreet,
            $command->addressCity,
            $command->addressPostalCode,
            $command->addressCountry,
        ));

        $this->customers->save($customer);
        $this->eventBus->publishMany($customer->releaseEvents());

        return CustomerResponse::from($customer);
    }
}
