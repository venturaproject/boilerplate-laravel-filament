<?php

declare(strict_types=1);

namespace App\Domain\Customer\Exception;

use App\Domain\Shared\Exception\EntityNotFoundException;

final class CustomerNotFoundException extends EntityNotFoundException
{
    public function __construct(int|string|null $id = null)
    {
        parent::__construct('Customer', $id);
    }
}
