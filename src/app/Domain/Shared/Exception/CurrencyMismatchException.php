<?php

declare(strict_types=1);

namespace App\Domain\Shared\Exception;

use App\Domain\Shared\ValueObject\Currency;
use RuntimeException;

class CurrencyMismatchException extends RuntimeException
{
    public function __construct(Currency $expected, Currency $actual)
    {
        parent::__construct("Currency mismatch: expected \"{$expected->value}\", got \"{$actual->value}\"");
    }
}
