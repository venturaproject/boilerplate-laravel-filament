<?php

declare(strict_types=1);

namespace App\Infrastructure\Filament\Resources\ProductResource\Pages;

use App\Application\Product\Command\DeleteProductCommand;
use App\Application\Product\Command\UpdateProductCommand;
use App\Application\Shared\Bus\CommandBusInterface;
use App\Infrastructure\Filament\Resources\ProductResource;
use App\Infrastructure\Persistence\Eloquent\Model\ProductModel;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Database\Eloquent\Model;

class EditProduct extends EditRecord
{
    protected static string $resource = ProductResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make()
                ->using(function (ProductModel $record): bool {
                    app(CommandBusInterface::class)->dispatch(new DeleteProductCommand($record->id));

                    return true;
                }),
        ];
    }

    /**
     * @param  array{name: string, description: string|null, price_amount: string|int|float, price_currency: string, image_filename: string|null}  $data
     */
    protected function handleRecordUpdate(Model $record, array $data): Model
    {
        $bus = app(CommandBusInterface::class);

        /** @var int $id */
        $id = $record->getKey();

        $bus->dispatch(new UpdateProductCommand(
            id: $id,
            name: $data['name'],
            description: $data['description'] ?? null,
            priceAmountMinorUnits: (int) round(((float) $data['price_amount']) * 100),
            priceCurrency: $data['price_currency'],
            imageFilename: $data['image_filename'] ?? null,
            updateImage: true,
        ));

        return $record->refresh();
    }

    public function getMaxContentWidth(): ?string
    {
        return 'full';
    }
}
