<?php

declare(strict_types=1);

namespace App\Application\Product\Query;

final readonly class ListProductsQuery
{
    public function __construct(
        public int $page = 1,
        public int $limit = 15,
        public ?string $search = null,
    ) {}
}
