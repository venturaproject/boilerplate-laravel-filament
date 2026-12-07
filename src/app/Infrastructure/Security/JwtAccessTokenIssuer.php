<?php

declare(strict_types=1);

namespace App\Infrastructure\Security;

use App\Application\User\Service\AccessTokenIssuerInterface;
use App\Infrastructure\Persistence\Eloquent\Model\User;
use Tymon\JWTAuth\JWTAuth;

final class JwtAccessTokenIssuer implements AccessTokenIssuerInterface
{
    public function __construct(private readonly JWTAuth $jwtAuth) {}

    public function issueForUserId(int $userId): string
    {
        return $this->jwtAuth->fromUser(User::findOrFail($userId));
    }
}
