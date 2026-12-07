<?php

declare(strict_types=1);

namespace App\Domain\Order\Exception;

use App\Domain\Shared\Exception\EntityNotFoundException;

final class OrderNotFoundException extends EntityNotFoundException
{
    public function __construct(int|string|null $id = null)
    {
        parent::__construct('Order', $id);
    }
}
