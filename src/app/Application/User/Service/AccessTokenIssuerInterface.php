<?php

declare(strict_types=1);

namespace App\Application\User\Service;

interface AccessTokenIssuerInterface
{
    public function issueForUserId(int $userId): string;
}
