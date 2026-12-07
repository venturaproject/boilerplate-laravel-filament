<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Eloquent;

use App\Domain\Customer\ValueObject\Address;
use App\Domain\Order\Entity\Order;
use App\Domain\Order\Entity\OrderLine;
use App\Domain\Order\Repository\OrderRepositoryInterface;
use App\Domain\Order\ValueObject\OrderStatus;
use App\Infrastructure\Persistence\Eloquent\Model\OrderLineModel;
use App\Infrastructure\Persistence\Eloquent\Model\OrderModel;
use DateTimeImmutable;

class EloquentOrderRepository implements OrderRepositoryInterface
{
    public function findById(int $id): ?Order
    {
        $model = OrderModel::with('lines')
            ->when(\Illuminate\Support\Facades\DB::transactionLevel() > 0, fn($query) => $query->lockForUpdate())
            ->find($id);

        return $model === null ? null : $this->toDomain($model);
    }

    /**
     * @param  list<int>  $ids
     * @return list<Order>
     */
    public function findByIds(array $ids): array
    {
        return array_values(OrderModel::with('lines')->whereIn('id', $ids)->get()->map($this->toDomain(...))->all());
    }

    /**
     * @return array{data: list<Order>, total: int}
     */
    public function findPaginated(int $page, int $limit, ?int $customerId = null, ?OrderStatus $status = null): array
    {
        $query = OrderModel::query();

        if ($customerId !== null) {
            $query->where('customer_id', $customerId);
        }

        if ($status !== null) {
            $query->where('status', $status->value);
        }

        $total = $query->count();
        $models = $query
            ->with('lines')
            ->orderByDesc('created_at')
            ->forPage($page, $limit)
            ->get();

        return [
            'data' => array_values($models->map($this->toDomain(...))->all()),
            'total' => $total,
        ];
    }

    public function countAll(): int
    {
        return OrderModel::count();
    }

    public function countByStatus(OrderStatus $status): int
    {
        return OrderModel::where('status', $status->value)->count();
    }

    /**
     * @return list<Order>
     */
    public function findForExport(): array
    {
        return array_values(OrderModel::with('lines')->orderByDesc('created_at')->get()->map($this->toDomain(...))->all());
    }

    public function save(Order $order): Order
    {
        $model = $order->getId() !== null ? OrderModel::find($order->getId()) : null;
        $model ??= new OrderModel();

        $address = $order->getShippingAddress();
        $total = $order->getTotal();

        $model->fill([
            'customer_id' => $order->getCustomerId(),
            'status' => $order->getStatus()->value,
            'shipping_address_street' => $address?->street,
            'shipping_address_city' => $address?->city,
            'shipping_address_postal_code' => $address?->postalCode,
            'shipping_address_country' => $address?->country,
            'total_amount_minor_units' => $total?->amountMinorUnits(),
            'total_currency' => $total?->currency()->value,
        ]);
        $model->save();

        if ($order->getId() === null) {
            $order->setId($model->id);
        }

        $this->syncLines($order);

        return $order;
    }

    private function syncLines(Order $order): void
    {
        $orderId = $order->getId();

        $currentIds = array_values(array_filter(
            array_map(static fn(OrderLine $line): ?int => $line->getId(), $order->getLines()),
        ));

        OrderLineModel::where('order_id', $orderId)->whereNotIn('id', $currentIds !== [] ? $currentIds : [0])->delete();

        foreach ($order->getLines() as $line) {
            $lineModel = $line->getId() !== null ? OrderLineModel::find($line->getId()) : null;
            $lineModel ??= new OrderLineModel();

            $lineModel->fill([
                'order_id' => $orderId,
                'product_id' => $line->getProductId(),
                'product_sku' => $line->getProductSku()->value(),
                'product_name' => $line->getProductName(),
                'unit_price_amount_minor_units' => $line->getUnitPrice()->amountMinorUnits(),
                'unit_price_currency' => $line->getUnitPrice()->currency()->value,
                'quantity' => $line->getQuantity(),
            ]);
            $lineModel->save();

            if ($line->getId() === null) {
                $line->setId($lineModel->id);
            }
        }
    }

    private function toDomain(OrderModel $model): Order
    {
        $address = $model->shipping_address_street !== null
            ? new Address(
                (string) $model->shipping_address_street,
                (string) $model->shipping_address_city,
                (string) $model->shipping_address_postal_code,
                (string) $model->shipping_address_country,
            )
            : null;

        $lines = array_values($model->lines->map(OrderLineMapper::toDomain(...))->all());

        return Order::reconstruct(
            id: $model->id,
            customerId: $model->customer_id,
            status: OrderStatus::from($model->status),
            shippingAddress: $address,
            lines: $lines,
            createdAt: new DateTimeImmutable($model->created_at->toDateTimeString()),
        );
    }
}
