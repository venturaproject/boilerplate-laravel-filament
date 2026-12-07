<?php

declare(strict_types=1);

namespace App\Application\User\Dto;

final class PasswordGeneradaDto
{
    public function __construct(
        public readonly string $plana,
        public readonly string $hash,
    ) {}
}
