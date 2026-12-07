<?php

declare(strict_types=1);

namespace App\Domain\Order\Entity;

use App\Domain\Customer\ValueObject\Address;
use App\Domain\Order\Event\OrderCancelled;
use App\Domain\Order\Event\OrderLineAdded;
use App\Domain\Order\Event\OrderPlaced;
use App\Domain\Order\Exception\EmptyOrderException;
use App\Domain\Order\Exception\OrderLineNotFoundException;
use App\Domain\Order\Exception\OrderNotModifiableException;
use App\Domain\Order\ValueObject\OrderStatus;
use App\Domain\Product\ValueObject\Sku;
use App\Domain\Shared\RecordsDomainEvents;
use App\Domain\Shared\ValueObject\Money;
use DateTimeImmutable;
use LogicException;

final class Order
{
    use RecordsDomainEvents;

    /**
     * @param  list<OrderLine>  $lines
     */
    private function __construct(
        private ?int $id,
        private readonly int $customerId,
        private OrderStatus $status,
        private ?Address $shippingAddress,
        private array $lines,
        private readonly DateTimeImmutable $createdAt,
    ) {}

    public static function startDraft(int $customerId, ?Address $shippingAddress): self
    {
        return new self(null, $customerId, OrderStatus::Draft, $shippingAddress, [], new DateTimeImmutable());
    }

    /**
     * @param  list<OrderLine>  $lines
     */
    public static function reconstruct(
        int $id,
        int $customerId,
        OrderStatus $status,
        ?Address $shippingAddress,
        array $lines,
        DateTimeImmutable $createdAt,
    ): self {
        return new self($id, $customerId, $status, $shippingAddress, $lines, $createdAt);
    }

    public function addLine(int $productId, Sku $productSku, string $productName, Money $unitPrice, int $quantity): void
    {
        $this->assertModifiable();

        $this->lines[] = OrderLine::create($productId, $productSku, $productName, $unitPrice, $quantity);
        $this->raise(new OrderLineAdded($this->requireId(), $productId, $quantity));
    }

    public function changeLineQuantity(int $lineId, int $quantity): void
    {
        $this->assertModifiable();

        $this->findLine($lineId)->changeQuantity($quantity);
    }

    public function removeLine(int $lineId): void
    {
        $this->assertModifiable();

        $this->findLine($lineId);
        $this->lines = array_values(array_filter($this->lines, fn(OrderLine $line): bool => $line->getId() !== $lineId));
    }

    /**
     * Único paso Draft → Placed. Si ya no está en Draft (porque ya se colocó o
     * se canceló), esta guarda lanza y evita colocar el mismo pedido dos veces.
     */
    public function place(): void
    {
        if ($this->status !== OrderStatus::Draft) {
            throw new OrderNotModifiableException($this->status);
        }

        if ($this->lines === []) {
            throw new EmptyOrderException();
        }

        $this->status = OrderStatus::Placed;
        $total = $this->getTotal();
        $this->raise(new OrderPlaced($this->requireId(), $this->customerId, $total?->amountMinorUnits() ?? 0, $total?->currency()->value ?? ''));
    }

    public function cancel(): void
    {
        if ($this->status === OrderStatus::Cancelled) {
            throw new OrderNotModifiableException($this->status);
        }

        $this->status = OrderStatus::Cancelled;
        $this->raise(new OrderCancelled($this->requireId()));
    }

    public function getTotal(): ?Money
    {
        $total = null;

        foreach ($this->lines as $line) {
            $total = $total === null ? $line->getLineTotal() : $total->add($line->getLineTotal());
        }

        return $total;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function getCustomerId(): int
    {
        return $this->customerId;
    }

    public function getStatus(): OrderStatus
    {
        return $this->status;
    }

    public function getShippingAddress(): ?Address
    {
        return $this->shippingAddress;
    }

    /**
     * @return list<OrderLine>
     */
    public function getLines(): array
    {
        return $this->lines;
    }

    public function getCreatedAt(): DateTimeImmutable
    {
        return $this->createdAt;
    }

    private function assertModifiable(): void
    {
        if ($this->status !== OrderStatus::Draft) {
            throw new OrderNotModifiableException($this->status);
        }
    }

    private function findLine(int $lineId): OrderLine
    {
        foreach ($this->lines as $line) {
            if ($line->getId() === $lineId) {
                return $line;
            }
        }

        throw new OrderLineNotFoundException($lineId);
    }

    private function requireId(): int
    {
        if ($this->id === null) {
            throw new LogicException('Order must be persisted before this operation');
        }

        return $this->id;
    }
}
