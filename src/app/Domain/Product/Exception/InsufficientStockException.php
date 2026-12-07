<?php

declare(strict_types=1);

namespace App\Domain\Product\Exception;

use App\Domain\Shared\Exception\BusinessRuleException;

final class InsufficientStockException extends BusinessRuleException
{
    public function __construct(int $requested, int $available)
    {
        parent::__construct("Cannot reserve {$requested} unit(s): only {$available} in stock");
    }
}
