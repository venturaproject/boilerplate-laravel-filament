<?php

declare(strict_types=1);

namespace App\Domain\Order\Exception;

use App\Domain\Order\ValueObject\OrderStatus;
use App\Domain\Shared\Exception\BusinessRuleException;

final class OrderNotModifiableException extends BusinessRuleException
{
    public function __construct(OrderStatus $status)
    {
        parent::__construct("Order cannot be modified while in \"{$status->value}\" status");
    }
}
