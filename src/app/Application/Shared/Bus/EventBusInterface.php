<?php

declare(strict_types=1);

namespace App\Application\Shared\Bus;

use App\Domain\Shared\DomainEvent;

interface EventBusInterface
{
    public function dispatch(object $event): void;

    public function publish(DomainEvent $event): void;

    /** @param list<DomainEvent> $events */
    public function publishMany(array $events): void;
}
