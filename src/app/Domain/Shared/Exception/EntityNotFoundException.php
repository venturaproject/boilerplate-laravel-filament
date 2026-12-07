<?php

declare(strict_types=1);

namespace App\Domain\Shared\Exception;

use RuntimeException;

class EntityNotFoundException extends RuntimeException
{
    public function __construct(string $entityName, int|string|null $id = null)
    {
        $message = $id !== null
            ? "{$entityName} with id \"{$id}\" was not found"
            : "{$entityName} was not found";

        parent::__construct($message);
    }
}
