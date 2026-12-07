<?php

declare(strict_types=1);

namespace App\Application\Customer\Command;

final readonly class DeleteCustomerCommand implements \App\Application\Shared\Bus\TransactionalCommand
{
    public function __construct(
        public int $customerId,
    ) {}
}
