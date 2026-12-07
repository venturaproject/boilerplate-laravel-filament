<?php

declare(strict_types=1);

namespace App\Domain\Order\Entity;

use App\Domain\Product\ValueObject\Sku;
use App\Domain\Shared\ValueObject\Money;
use InvalidArgumentException;

/**
 * Entidad hija de Order — no un Value Object, tiene identidad propia (fila en BD).
 * Toma una "foto" del SKU/nombre/precio del producto en el momento de añadirla,
 * para que cambios posteriores en el catálogo nunca reescriban un pedido histórico.
 */
final class OrderLine
{
    private function __construct(
        private ?int $id,
        private readonly int $productId,
        private readonly Sku $productSku,
        private readonly string $productName,
        private readonly Money $unitPrice,
        private int $quantity,
    ) {}

    public static function create(int $productId, Sku $productSku, string $productName, Money $unitPrice, int $quantity): self
    {
        if ($quantity <= 0) {
            throw new InvalidArgumentException('Order line quantity must be positive');
        }

        return new self(null, $productId, $productSku, $productName, $unitPrice, $quantity);
    }

    public static function reconstruct(
        ?int $id,
        int $productId,
        Sku $productSku,
        string $productName,
        Money $unitPrice,
        int $quantity,
    ): self {
        return new self($id, $productId, $productSku, $productName, $unitPrice, $quantity);
    }

    public function changeQuantity(int $quantity): void
    {
        if ($quantity <= 0) {
            throw new InvalidArgumentException('Order line quantity must be positive');
        }

        $this->quantity = $quantity;
    }

    public function getLineTotal(): Money
    {
        return $this->unitPrice->multiply($this->quantity);
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function getProductId(): int
    {
        return $this->productId;
    }

    public function getProductSku(): Sku
    {
        return $this->productSku;
    }

    public function getProductName(): string
    {
        return $this->productName;
    }

    public function getUnitPrice(): Money
    {
        return $this->unitPrice;
    }

    public function getQuantity(): int
    {
        return $this->quantity;
    }
}
