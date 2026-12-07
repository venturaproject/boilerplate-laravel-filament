<?php

declare(strict_types=1);

namespace App\Infrastructure\Bus\Query;

use App\Application\Shared\Bus\QueryBusInterface;
use RuntimeException;

interface QueryHandlerInterface
{
    public function handle(object $query): mixed;
}

class QueryBus implements QueryBusInterface
{
    /**
     * Almacena los handlers registrados para las consultas.
     *
     * @var array<class-string, QueryHandlerInterface>
     */
    private array $handlers;

    /**
     * Crea una instancia de QueryBus.
     *
     * @param  array<class-string, QueryHandlerInterface>  $handlers  Los handlers que manejen las consultas.
     */
    public function __construct(array $handlers = [])
    {
        $this->handlers = $handlers;
    }

    /**
     * Realiza la consulta y devuelve el resultado.
     *
     * @param  object  $query  La consulta que se desea ejecutar.
     * @return mixed El resultado de la consulta.
     */
    public function ask(object $query): mixed
    {
        $handler = $this->handlers[get_class($query)] ?? null;

        if (! $handler) {
            throw new RuntimeException('No handler found for query: ' . get_class($query));
        }

        return $handler->handle($query);
    }
}
