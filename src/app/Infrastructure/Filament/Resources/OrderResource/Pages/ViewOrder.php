<?php

declare(strict_types=1);

namespace App\Infrastructure\Filament\Resources\OrderResource\Pages;

use App\Application\Order\Command\AddOrderLineCommand;
use App\Application\Order\Command\CancelOrderCommand;
use App\Application\Order\Command\PlaceOrderCommand;
use App\Application\Shared\Bus\CommandBusInterface;
use App\Domain\Order\ValueObject\OrderStatus;
use App\Infrastructure\Filament\Resources\OrderResource;
use App\Infrastructure\Persistence\Eloquent\Model\OrderModel;
use App\Infrastructure\Persistence\Eloquent\Model\ProductModel;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Infolists\Components\TextEntry;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ViewRecord;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ViewOrder extends ViewRecord
{
    protected static string $resource = OrderResource::class;

    public function getTitle(): string
    {
        /** @var OrderModel $record */
        $record = $this->getRecord();

        return "Pedido #{$record->id}";
    }

    protected function getHeaderActions(): array
    {
        /** @var OrderModel $record */
        $record = $this->getRecord();

        return [
            Action::make('add_line')
                ->label('Añadir línea')
                ->icon('heroicon-o-plus')
                ->visible(fn(): bool => $record->status === OrderStatus::Draft->value)
                ->schema([
                    Select::make('product_id')
                        ->label('Producto')
                        ->options(fn() => ProductModel::query()->orderBy('name')->pluck('name', 'id'))
                        ->searchable()
                        ->required(),
                    TextInput::make('quantity')->label('Cantidad')->numeric()->integer()->minValue(1)->default(1)->required(),
                ])
                ->action(function (array $data) use ($record): void {
                    /** @var array{product_id: int|string, quantity: int|string} $data */
                    app(CommandBusInterface::class)->dispatch(new AddOrderLineCommand(
                        orderId: $record->id,
                        customerId: null,
                        productId: (int) $data['product_id'],
                        quantity: (int) $data['quantity'],
                    ));
                    $record->refresh();
                }),
            Action::make('place')
                ->label('Confirmar pedido')
                ->icon('heroicon-o-check-circle')
                ->color('success')
                ->requiresConfirmation()
                ->visible(fn(): bool => $record->status === OrderStatus::Draft->value)
                ->action(function () use ($record): void {
                    app(CommandBusInterface::class)->dispatch(new PlaceOrderCommand($record->id));
                    $record->refresh();
                    Notification::make()->title('Pedido confirmado')->success()->send();
                }),
            Action::make('cancel')
                ->label('Cancelar')
                ->icon('heroicon-o-x-circle')
                ->color('danger')
                ->requiresConfirmation()
                ->visible(fn(): bool => $record->status !== OrderStatus::Cancelled->value)
                ->action(function () use ($record): void {
                    app(CommandBusInterface::class)->dispatch(new CancelOrderCommand($record->id));
                    $record->refresh();
                    Notification::make()->title('Pedido cancelado')->success()->send();
                }),
        ];
    }

    public function infolist(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                Section::make('Pedido')
                    ->columns(2)
                    ->schema([
                        TextEntry::make('customer.name')->label('Cliente'),
                        TextEntry::make('status')
                            ->label('Estado')
                            ->badge()
                            ->formatStateUsing(fn(string $state): string => match ($state) {
                                OrderStatus::Draft->value => 'Borrador',
                                OrderStatus::Placed->value => 'Confirmado',
                                OrderStatus::Cancelled->value => 'Cancelado',
                                default => $state,
                            })
                            ->color(fn(string $state): string => match ($state) {
                                OrderStatus::Placed->value => 'success',
                                OrderStatus::Cancelled->value => 'danger',
                                default => 'gray',
                            }),
                        TextEntry::make('total_amount_minor_units')
                            ->label('Total')
                            ->formatStateUsing(fn(OrderModel $record): string => $record->total_amount_minor_units !== null
                                ? number_format($record->total_amount_minor_units / 100, 2) . ' ' . $record->total_currency
                                : '—'),
                        TextEntry::make('created_at')->label('Fecha')->dateTime(),
                    ]),
                Section::make('Dirección de envío')
                    ->columns(2)
                    ->schema([
                        TextEntry::make('shipping_address_street')->label('Calle')->placeholder('—'),
                        TextEntry::make('shipping_address_city')->label('Ciudad')->placeholder('—'),
                        TextEntry::make('shipping_address_postal_code')->label('Código postal')->placeholder('—'),
                        TextEntry::make('shipping_address_country')->label('País')->placeholder('—'),
                    ]),
            ]);
    }

    public function getMaxContentWidth(): string
    {
        return 'full';
    }
}
