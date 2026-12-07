<?php

declare(strict_types=1);

namespace App\Domain\Order\Exception;

use App\Domain\Shared\Exception\EntityNotFoundException;

final class OrderLineNotFoundException extends EntityNotFoundException
{
    public function __construct(int|string|null $id = null)
    {
        parent::__construct('OrderLine', $id);
    }
}
