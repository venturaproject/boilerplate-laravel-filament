<?php

declare(strict_types=1);

namespace App\Infrastructure\Filament\Widgets;

use App\Domain\Order\ValueObject\OrderStatus;
use App\Infrastructure\Persistence\Eloquent\Model\OrderModel;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class RecentOrdersWidget extends TableWidget
{
    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->heading('Pedidos recientes')
            ->query(OrderModel::query()->latest()->limit(5))
            ->columns([
                TextColumn::make('id')->label('ID'),
                TextColumn::make('customer.name')->label('Cliente'),
                TextColumn::make('status')
                    ->label('Estado')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        OrderStatus::Placed->value => 'success',
                        OrderStatus::Cancelled->value => 'danger',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn(string $state): string => match ($state) {
                        OrderStatus::Draft->value => 'Borrador',
                        OrderStatus::Placed->value => 'Confirmado',
                        OrderStatus::Cancelled->value => 'Cancelado',
                        default => $state,
                    }),
                TextColumn::make('total_amount_minor_units')
                    ->label('Total')
                    ->formatStateUsing(fn(OrderModel $record): string => $record->total_amount_minor_units !== null
                        ? number_format($record->total_amount_minor_units / 100, 2) . ' ' . $record->total_currency
                        : '—'),
            ])
            ->paginated(false);
    }
}
