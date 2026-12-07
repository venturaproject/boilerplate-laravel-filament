<?php

declare(strict_types=1);

namespace App\Infrastructure\Services\Contracts;

interface EmailNotificadorInterface
{
    /**
     * Envía un correo.
     *
     * @param  string|array<int, string>  $destinatario
     * @param  array<string>|null  $adjuntos
     */
    public function enviar(
        string|array $destinatario,
        string $nombre,
        string $asunto,
        string $html,
        ?array $adjuntos = null,
        ?string $cco = null,
    ): bool;
}
