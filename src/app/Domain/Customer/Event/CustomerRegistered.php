<?php

declare(strict_types=1);

namespace App\Domain\Customer\Event;

use App\Domain\Shared\DomainEvent;
use App\Domain\Shared\ValueObject\Email;

final class CustomerRegistered extends DomainEvent
{
    public function __construct(
        public readonly int $customerId,
        public readonly Email $email,
        public readonly string $name,
    ) {
        parent::__construct();
    }
}
