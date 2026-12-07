<?php

declare(strict_types=1);

namespace App\Domain\Product\Exception;

use App\Domain\Shared\Exception\EntityNotFoundException;

final class ProductNotFoundException extends EntityNotFoundException
{
    public function __construct(int|string|null $id = null)
    {
        parent::__construct('Product', $id);
    }
}
