<?php

declare(strict_types=1);

namespace App\Application\Customer\Query;

final readonly class ListCustomersQuery
{
    public function __construct(
        public int $page = 1,
        public int $limit = 15,
        public ?string $search = null,
        public ?bool $hasAddress = null,
    ) {}
}
