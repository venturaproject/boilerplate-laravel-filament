<?php

declare(strict_types=1);

namespace App\Domain\User\Entity;

/** User data crossing application boundaries, independent of authentication adapters. */
final readonly class User
{
    public function __construct(
        public int $id,
        public string $name,
        public string $username,
        public string $email,
        public string $password,
        public ?string $avatar_url = null,
    ) {}
}
