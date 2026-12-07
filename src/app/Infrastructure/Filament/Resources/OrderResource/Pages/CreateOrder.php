<?php

declare(strict_types=1);

namespace App\Infrastructure\Filament\Resources\OrderResource\Pages;

use App\Application\Order\Command\AddOrderLineCommand;
use App\Application\Order\DTO\OrderResponse;
use App\Application\Shared\Bus\CommandBusInterface;
use App\Infrastructure\Filament\Resources\OrderResource;
use App\Infrastructure\Persistence\Eloquent\Model\CustomerModel;
use App\Infrastructure\Persistence\Eloquent\Model\OrderModel;
use App\Infrastructure\Persistence\Eloquent\Model\ProductModel;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Pages\CreateRecord;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Model;
use LogicException;

class CreateOrder extends CreateRecord
{
    protected static string $resource = OrderResource::class;

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Datos del pedido')
                ->columns(2)
                ->schema([
                    Select::make('customer_id')
                        ->label('Cliente')
                        ->options(fn() => CustomerModel::query()->orderBy('name')->pluck('name', 'id'))
                        ->searchable()
                        ->required(),
                    Repeater::make('lines')
                        ->columnSpanFull()
                        ->label('Líneas del pedido')
                        ->schema([
                            Select::make('product_id')
                                ->label('Producto')
                                ->options(fn() => ProductModel::query()->orderBy('name')->pluck('name', 'id'))
                                ->searchable()
                                ->required()
                                ->columnSpan(2),
                            TextInput::make('quantity')
                                ->label('Cantidad')
                                ->numeric()
                                ->integer()
                                ->minValue(1)
                                ->default(1)
                                ->required(),
                        ])
                        ->columns(3)
                        ->minItems(1)
                        ->defaultItems(1)
                        ->addActionLabel('Añadir producto')
                        ->reorderable(false)
                        ->required(),
                ]),
        ]);
    }

    /**
     * @param  array{customer_id: int|string, lines: list<array{product_id: int|string, quantity: int|string}>}  $data
     */
    protected function handleRecordCreation(array $data): Model
    {
        $bus = app(CommandBusInterface::class);

        $lines = $data['lines'];
        $firstLine = array_shift($lines);

        if ($firstLine === null) {
            throw new LogicException('Order must have at least one line.');
        }

        /** @var OrderResponse $response */
        $response = $bus->dispatch(new AddOrderLineCommand(
            orderId: null,
            customerId: (int) $data['customer_id'],
            productId: (int) $firstLine['product_id'],
            quantity: (int) $firstLine['quantity'],
        ));

        foreach ($lines as $line) {
            $bus->dispatch(new AddOrderLineCommand(
                orderId: $response->id,
                customerId: null,
                productId: (int) $line['product_id'],
                quantity: (int) $line['quantity'],
            ));
        }

        return OrderModel::findOrFail($response->id);
    }

    protected function getRedirectUrl(): string
    {
        return OrderResource::getUrl('view', ['record' => $this->getRecord()]);
    }

    public function getMaxContentWidth(): string
    {
        return 'full';
    }
}
