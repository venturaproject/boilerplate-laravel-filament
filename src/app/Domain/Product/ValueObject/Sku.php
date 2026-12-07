<?php

declare(strict_types=1);

namespace App\Domain\Product\ValueObject;

use InvalidArgumentException;

final readonly class Sku
{
    private string $value;

    public function __construct(string $value)
    {
        $normalized = mb_strtoupper(mb_trim($value));

        if (preg_match('/^[A-Z0-9]{3}-[A-Z0-9]{4,}$/', $normalized) !== 1) {
            throw new InvalidArgumentException("Invalid SKU: \"{$value}\" (expected format XXX-XXXX)");
        }

        $this->value = $normalized;
    }

    public function value(): string
    {
        return $this->value;
    }

    public function equals(self $other): bool
    {
        return $this->value === $other->value;
    }

    public function __toString(): string
    {
        return $this->value;
    }
}
