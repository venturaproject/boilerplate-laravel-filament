<?php

declare(strict_types=1);

namespace App\Infrastructure\ApiPlatform;

use ApiPlatform\OpenApi\Factory\OpenApiFactoryInterface;
use ApiPlatform\OpenApi\OpenApi;

/** Swagger UI bundled with API Platform 5 does not yet render OpenAPI 3.2. */
final readonly class OpenApi31Factory implements OpenApiFactoryInterface
{
    public function __construct(private OpenApiFactoryInterface $decorated) {}

    public function __invoke(array $context = []): OpenApi
    {
        return ($this->decorated)($context)->withOpenapi('3.1.1');
    }
}
