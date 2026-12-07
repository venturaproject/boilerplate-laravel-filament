<?php

declare(strict_types=1);

namespace App\Application\Product\Command;

final readonly class UpdateProductCommand implements \App\Application\Shared\Bus\TransactionalCommand
{
    public function __construct(
        public int $id,
        public ?string $name = null,
        public ?string $description = null,
        public ?int $priceAmountMinorUnits = null,
        public ?string $priceCurrency = null,
        public ?string $imageFilename = null,
        public bool $updateImage = false,
    ) {}
}
