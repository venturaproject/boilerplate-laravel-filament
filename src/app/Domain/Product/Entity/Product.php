<?php

declare(strict_types=1);

namespace App\Domain\Product\Entity;

use App\Domain\Product\Event\ProductCreated;
use App\Domain\Product\Event\ProductPriceChanged;
use App\Domain\Product\Event\StockAdjusted;
use App\Domain\Product\Exception\InsufficientStockException;
use App\Domain\Product\ValueObject\Sku;
use App\Domain\Shared\RecordsDomainEvents;
use App\Domain\Shared\ValueObject\Money;
use DateTimeImmutable;
use InvalidArgumentException;
use LogicException;

final class Product
{
    use RecordsDomainEvents;

    private function __construct(
        private ?int $id,
        private Sku $sku,
        private string $name,
        private ?string $description,
        private Money $price,
        private int $stockQuantity,
        private ?string $imageFilename,
        private readonly DateTimeImmutable $createdAt,
    ) {}

    public static function create(Sku $sku, string $name, ?string $description, Money $price, int $initialStock): self
    {
        if ($initialStock < 0) {
            throw new InvalidArgumentException('Initial stock cannot be negative');
        }

        return new self(null, $sku, $name, $description, $price, $initialStock, null, new DateTimeImmutable());
    }

    public static function reconstruct(
        int $id,
        Sku $sku,
        string $name,
        ?string $description,
        Money $price,
        int $stockQuantity,
        ?string $imageFilename,
        DateTimeImmutable $createdAt,
    ): self {
        return new self($id, $sku, $name, $description, $price, $stockQuantity, $imageFilename, $createdAt);
    }

    /**
     * Solo debe llamarse una vez, después de que el repositorio le haya
     * asignado un id (tras el primer save()).
     */
    public function recordCreated(): void
    {
        $this->raise(new ProductCreated($this->requireId(), $this->sku->value()));
    }

    public function reserveStock(int $quantity, string $reason = 'order_placed'): void
    {
        if ($quantity <= 0) {
            throw new InvalidArgumentException('Reserved quantity must be positive');
        }

        if ($quantity > $this->stockQuantity) {
            throw new InsufficientStockException($quantity, $this->stockQuantity);
        }

        $this->stockQuantity -= $quantity;
        $this->raise(new StockAdjusted($this->requireId(), -$quantity, $this->stockQuantity, $reason));
    }

    public function restock(int $quantity, string $reason = 'restock'): void
    {
        if ($quantity <= 0) {
            throw new InvalidArgumentException('Restocked quantity must be positive');
        }

        $this->stockQuantity += $quantity;
        $this->raise(new StockAdjusted($this->requireId(), $quantity, $this->stockQuantity, $reason));
    }

    public function changePrice(Money $newPrice): void
    {
        $previous = $this->price;

        if ($newPrice->equals($previous)) {
            return;
        }

        $this->price = $newPrice;
        $this->raise(new ProductPriceChanged(
            $this->requireId(),
            $previous->amountMinorUnits(),
            $newPrice->amountMinorUnits(),
            $newPrice->currency()->value,
        ));
    }

    public function updateDetails(?string $name, ?string $description): void
    {
        if ($name !== null) {
            $this->name = $name;
        }

        if ($description !== null) {
            $this->description = $description;
        }
    }

    public function attachImage(string $filename): void
    {
        $this->imageFilename = $filename;
    }

    public function removeImage(): void
    {
        $this->imageFilename = null;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function getSku(): Sku
    {
        return $this->sku;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function getPrice(): Money
    {
        return $this->price;
    }

    public function getStockQuantity(): int
    {
        return $this->stockQuantity;
    }

    public function getImageFilename(): ?string
    {
        return $this->imageFilename;
    }

    public function getCreatedAt(): DateTimeImmutable
    {
        return $this->createdAt;
    }

    private function requireId(): int
    {
        if ($this->id === null) {
            throw new LogicException('Product must be persisted before this operation');
        }

        return $this->id;
    }
}
