<?php

declare(strict_types=1);

namespace App\Infrastructure\Filament\Resources\ProductResource\Pages;

use App\Application\Product\Command\CreateProductCommand;
use App\Application\Product\DTO\ProductResponse;
use App\Application\Shared\Bus\CommandBusInterface;
use App\Infrastructure\Filament\Resources\ProductResource;
use App\Infrastructure\Persistence\Eloquent\Model\ProductModel;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;

class CreateProduct extends CreateRecord
{
    protected static string $resource = ProductResource::class;

    /**
     * @param  array{sku: string, name: string, description: string|null, price_amount: string|int|float, price_currency: string, stock_quantity: int|string|null, image_filename: string|null}  $data
     */
    protected function handleRecordCreation(array $data): Model
    {
        $bus = app(CommandBusInterface::class);

        /** @var ProductResponse $response */
        $response = $bus->dispatch(new CreateProductCommand(
            sku: $data['sku'],
            name: $data['name'],
            description: $data['description'] ?? null,
            priceAmountMinorUnits: (int) round(((float) $data['price_amount']) * 100),
            priceCurrency: $data['price_currency'],
            initialStock: (int) ($data['stock_quantity'] ?? 0),
            imageFilename: $data['image_filename'] ?? null,
        ));

        return ProductModel::findOrFail($response->id);
    }

    public function getMaxContentWidth(): string
    {
        return 'full';
    }
}
