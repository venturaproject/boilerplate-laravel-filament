<?php

declare(strict_types=1);

namespace App\Application\User\Service;

use App\Domain\User\Entity\User;

interface UserCredentialsNotifierInterface
{
    public function notify(User $user, string $password): void;
}
