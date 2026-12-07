<?php

declare(strict_types=1);

namespace App\Infrastructure\Services;

use Illuminate\Log\Logger;
use Illuminate\Support\Facades\DB;
use Throwable;

class MssqlQueryService
{
    private Logger $logger;

    public function __construct(Logger $logger)
    {
        $this->logger = $logger;
    }

    /**
     * Ejecuta una consulta SQL en la base de datos MSSQL y devuelve los resultados.
     *
     * @param  array<string, mixed>  $bindings
     * @return array<int, array<string, mixed>>
     */
    public function executeQuery(string $query, array $bindings = []): array
    {
        try {
            $results = DB::connection('sqlsrv')->select($query, $bindings);

            $json = json_encode($results);
            if (! is_string($json)) {
                $this->logger->error('No se pudo codificar los resultados a JSON.');

                return [];
            }

            /** @var array<int, array<string, mixed>> */
            return json_decode($json, true, 512, JSON_THROW_ON_ERROR);
        } catch (Throwable $e) {
            $this->logger->error('Error en la consulta SQL: ' . $e->getMessage());

            return [];
        }
    }
}
