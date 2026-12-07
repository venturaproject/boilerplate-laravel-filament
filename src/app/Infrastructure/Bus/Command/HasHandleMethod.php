<?php

declare(strict_types=1);

namespace App\Infrastructure\Bus\Command;

/**
 * Contrato genérico para los handlers de comandos.
 * No es necesario que los implementen explícitamente si solo usas para PHPStan.
 */
interface HasHandleMethod
{
    public function handle(object $command): mixed;
}
