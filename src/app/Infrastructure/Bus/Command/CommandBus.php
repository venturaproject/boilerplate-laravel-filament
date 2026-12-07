<?php

declare(strict_types=1);

namespace App\Infrastructure\Bus\Command;

use App\Application\Shared\Bus\CommandBusInterface;
use App\Application\Shared\Bus\TransactionalCommand;
use App\Application\Shared\TransactionManager;
use RuntimeException;

class CommandBus implements CommandBusInterface
{
    /**
     * @var array<class-string, HasHandleMethod>
     */
    private array $handlers;

    /**
     * @param  array<class-string, HasHandleMethod>  $handlers
     */
    public function __construct(array $handlers = [], private readonly ?TransactionManager $transactions = null)
    {
        $this->handlers = $handlers;
    }

    public function dispatch(object $command): mixed
    {
        $handler = $this->handlers[get_class($command)] ?? null;

        if (! $handler) {
            throw new RuntimeException('No handler found for command: ' . get_class($command));
        }

        if ($command instanceof TransactionalCommand) {
            if ($this->transactions === null) {
                throw new RuntimeException('Transactional commands require a transaction manager.');
            }

            return $this->transactions->run(fn() => $handler->handle($command));
        }

        return $handler->handle($command);
    }
}
