<?php

declare(strict_types=1);

namespace App\Application\Customer\Command\Handler;

use App\Application\Customer\Command\RegisterCustomerCommand;
use App\Application\Customer\DTO\CustomerResponse;
use App\Application\Shared\Bus\EventBusInterface;
use App\Domain\Customer\Entity\Customer;
use App\Domain\Customer\Exception\EmailAlreadyRegisteredException;
use App\Domain\Customer\Repository\CustomerRepositoryInterface;
use App\Domain\Customer\ValueObject\Address;
use App\Domain\Shared\ValueObject\Email;

final class RegisterCustomerHandler
{
    public function __construct(
        private readonly CustomerRepositoryInterface $customers,
        private readonly EventBusInterface $eventBus,
    ) {}

    public function handle(RegisterCustomerCommand $command): CustomerResponse
    {
        $email = new Email($command->email);

        if ($this->customers->findByEmail($email) !== null) {
            throw new EmailAlreadyRegisteredException($email);
        }

        $address = $command->addressStreet !== null
            ? new Address(
                $command->addressStreet,
                (string) $command->addressCity,
                (string) $command->addressPostalCode,
                (string) $command->addressCountry,
            )
            : null;

        $customer = Customer::register($command->name, $email, $address);
        $this->customers->save($customer);
        $customer->recordRegistered();
        $this->eventBus->publishMany($customer->releaseEvents());

        return CustomerResponse::from($customer);
    }
}
