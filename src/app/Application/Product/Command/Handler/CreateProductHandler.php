<?php

declare(strict_types=1);

namespace App\Application\Product\Command\Handler;

use App\Application\Product\Command\CreateProductCommand;
use App\Application\Product\DTO\ProductResponse;
use App\Application\Shared\Bus\EventBusInterface;
use App\Domain\Product\Entity\Product;
use App\Domain\Product\Exception\DuplicateSkuException;
use App\Domain\Product\Repository\ProductRepositoryInterface;
use App\Domain\Product\ValueObject\Sku;
use App\Domain\Shared\ValueObject\Currency;
use App\Domain\Shared\ValueObject\Money;

final class CreateProductHandler
{
    public function __construct(
        private readonly ProductRepositoryInterface $products,
        private readonly EventBusInterface $eventBus,
    ) {}

    public function handle(CreateProductCommand $command): ProductResponse
    {
        $sku = new Sku($command->sku);

        if ($this->products->findBySku($sku) !== null) {
            throw new DuplicateSkuException($sku);
        }

        $product = Product::create(
            $sku,
            $command->name,
            $command->description,
            Money::fromMinorUnits($command->priceAmountMinorUnits, Currency::from($command->priceCurrency)),
            $command->initialStock,
        );

        if ($command->imageFilename !== null) {
            $product->attachImage($command->imageFilename);
        }

        $this->products->save($product);
        $product->recordCreated();
        $this->eventBus->publishMany($product->releaseEvents());

        return ProductResponse::from($product);
    }
}
