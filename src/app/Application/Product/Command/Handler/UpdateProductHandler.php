<?php

declare(strict_types=1);

namespace App\Application\Product\Command\Handler;

use App\Application\Product\Command\UpdateProductCommand;
use App\Application\Product\DTO\ProductResponse;
use App\Application\Shared\Bus\EventBusInterface;
use App\Domain\Product\Exception\ProductNotFoundException;
use App\Domain\Product\Repository\ProductRepositoryInterface;
use App\Domain\Shared\ValueObject\Currency;
use App\Domain\Shared\ValueObject\Money;

final class UpdateProductHandler
{
    public function __construct(
        private readonly ProductRepositoryInterface $products,
        private readonly EventBusInterface $eventBus,
    ) {}

    public function handle(UpdateProductCommand $command): ProductResponse
    {
        $product = $this->products->findById($command->id) ?? throw new ProductNotFoundException($command->id);

        $product->updateDetails($command->name, $command->description);

        if ($command->priceAmountMinorUnits !== null && $command->priceCurrency !== null) {
            $product->changePrice(Money::fromMinorUnits($command->priceAmountMinorUnits, Currency::from($command->priceCurrency)));
        }

        if ($command->updateImage) {
            if ($command->imageFilename !== null) {
                $product->attachImage($command->imageFilename);
            } else {
                $product->removeImage();
            }
        }

        $this->products->save($product);
        $this->eventBus->publishMany($product->releaseEvents());

        return ProductResponse::from($product);
    }
}
