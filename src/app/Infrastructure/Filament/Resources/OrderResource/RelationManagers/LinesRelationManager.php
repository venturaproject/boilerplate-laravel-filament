<?php

declare(strict_types=1);

namespace App\Infrastructure\Filament\Resources\OrderResource\RelationManagers;

use App\Application\Order\Command\RemoveOrderLineCommand;
use App\Application\Order\Command\UpdateOrderLineQuantityCommand;
use App\Application\Shared\Bus\CommandBusInterface;
use App\Domain\Order\ValueObject\OrderStatus;
use App\Infrastructure\Persistence\Eloquent\Model\OrderLineModel;
use App\Infrastructure\Persistence\Eloquent\Model\OrderModel;
use Filament\Actions\Action;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class LinesRelationManager extends RelationManager
{
    protected static string $relationship = 'lines';

    protected static ?string $title = 'Líneas del pedido';

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('product_sku')->label('SKU'),
                TextColumn::make('product_name')->label('Producto'),
                TextColumn::make('unit_price_amount_minor_units')
                    ->label('Precio unitario')
                    ->formatStateUsing(fn(OrderLineModel $record): string => number_format($record->unit_price_amount_minor_units / 100, 2) . ' ' . $record->unit_price_currency),
                TextColumn::make('quantity')->label('Cantidad'),
                TextColumn::make('line_total_amount_minor_units')
                    ->label('Subtotal')
                    ->formatStateUsing(fn(OrderLineModel $record): string => number_format($record->line_total_amount_minor_units / 100, 2) . ' ' . $record->unit_price_currency),
            ])
            ->headerActions([])
            ->recordActions([
                Action::make('edit_quantity')
                    ->label('Editar cantidad')
                    ->icon('heroicon-o-pencil')
                    ->visible(fn(): bool => $this->getOwnerRecord()->status === OrderStatus::Draft->value)
                    ->schema([
                        TextInput::make('quantity')->label('Cantidad')->numeric()->integer()->minValue(1)->required(),
                    ])
                    ->fillForm(fn(OrderLineModel $record): array => ['quantity' => $record->quantity])
                    ->action(function (OrderLineModel $record, array $data): void {
                        /** @var array{quantity: int|string} $data */
                        app(CommandBusInterface::class)->dispatch(new UpdateOrderLineQuantityCommand(
                            orderId: $record->order_id,
                            lineId: $record->id,
                            quantity: (int) $data['quantity'],
                        ));
                    }),
                Action::make('remove_line')
                    ->label('Quitar')
                    ->icon('heroicon-o-trash')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->visible(fn(): bool => $this->getOwnerRecord()->status === OrderStatus::Draft->value)
                    ->action(function (OrderLineModel $record): void {
                        app(CommandBusInterface::class)->dispatch(new RemoveOrderLineCommand(
                            orderId: $record->order_id,
                            lineId: $record->id,
                        ));
                    }),
            ]);
    }

    /**
     * @return OrderModel
     */
    public function getOwnerRecord(): OrderModel
    {
        /** @var OrderModel */
        return parent::getOwnerRecord();
    }
}
