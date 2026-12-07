<?php

declare(strict_types=1);

namespace App\Application\Product\Command;

final readonly class CreateProductCommand implements \App\Application\Shared\Bus\TransactionalCommand
{
    public function __construct(
        public string $sku,
        public string $name,
        public ?string $description,
        public int $priceAmountMinorUnits,
        public string $priceCurrency,
        public int $initialStock,
        public ?string $imageFilename = null,
    ) {}
}
