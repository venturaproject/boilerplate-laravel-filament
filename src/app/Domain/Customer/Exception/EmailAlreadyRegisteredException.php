<?php

declare(strict_types=1);

namespace App\Domain\Customer\Exception;

use App\Domain\Shared\Exception\BusinessRuleException;
use App\Domain\Shared\ValueObject\Email;

final class EmailAlreadyRegisteredException extends BusinessRuleException
{
    public function __construct(Email $email)
    {
        parent::__construct("A customer with email \"{$email->value}\" is already registered");
    }
}
