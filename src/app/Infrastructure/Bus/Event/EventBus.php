<?php

declare(strict_types=1);

namespace App\Infrastructure\Bus\Event;

use App\Application\Shared\Bus\EventBusInterface;
use App\Domain\Shared\DomainEvent;
use Illuminate\Contracts\Events\Dispatcher;
use Illuminate\Support\Facades\DB;

class EventBus implements EventBusInterface
{
    public function __construct(
        private readonly Dispatcher $dispatcher,
    ) {}

    public function dispatch(object $event): void
    {
        if (DB::transactionLevel() > 0) {
            DB::afterCommit(fn() => $this->dispatcher->dispatch($event));
        } else {
            $this->dispatcher->dispatch($event);
        }
    }

    public function publish(DomainEvent $event): void
    {
        $this->dispatch($event);
    }

    /**
     * @param  list<DomainEvent>  $events
     */
    public function publishMany(array $events): void
    {
        foreach ($events as $event) {
            $this->publish($event);
        }
    }
}
