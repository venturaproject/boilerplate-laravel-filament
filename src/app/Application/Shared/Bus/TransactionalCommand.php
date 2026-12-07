<?php

declare(strict_types=1);

namespace App\Application\Shared\Bus;

/** Commands whose writes form a single unit of work. */
interface TransactionalCommand {}
