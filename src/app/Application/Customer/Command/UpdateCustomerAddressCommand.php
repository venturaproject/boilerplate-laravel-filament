<?php

declare(strict_types=1);

namespace App\Application\Customer\Command;

final readonly class UpdateCustomerAddressCommand implements \App\Application\Shared\Bus\TransactionalCommand
{
    public function __construct(
        public int $customerId,
        public string $addressStreet,
        public string $addressCity,
        public string $addressPostalCode,
        public string $addressCountry,
    ) {}
}
