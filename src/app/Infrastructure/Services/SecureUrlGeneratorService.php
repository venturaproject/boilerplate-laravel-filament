<?php

declare(strict_types=1);

namespace App\Infrastructure\Services;

use DateTimeInterface;
use Illuminate\Contracts\Routing\UrlGenerator;

class SecureUrlGeneratorService
{
    public function __construct(
        private UrlGenerator $urlGenerator,
    ) {}

    /**
     * Genera una URL firmada (o temporalmente firmada si se indica una expiración).
     *
     * @param  string  $routeName  Nombre de la ruta (ej: 'solicitudes.aprobar')
     * @param  array<string, mixed>  $parameters  Parámetros de la ruta
     * @param  DateTimeInterface|null  $expiration  Expiración opcional
     */
    public function generate(string $routeName, array $parameters = [], ?DateTimeInterface $expiration = null): string
    {
        return $expiration
            ? $this->urlGenerator->temporarySignedRoute($routeName, $expiration, $parameters)
            : $this->urlGenerator->signedRoute($routeName, $parameters);
    }
}
