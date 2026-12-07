<?php

declare(strict_types=1);

namespace App\Domain\Customer\ValueObject;

use InvalidArgumentException;

final readonly class Address
{
    public function __construct(
        public string $street,
        public string $city,
        public string $postalCode,
        public string $country,
    ) {
        foreach (['street' => $street, 'city' => $city, 'postalCode' => $postalCode, 'country' => $country] as $field => $value) {
            if (mb_trim($value) === '') {
                throw new InvalidArgumentException("Address {$field} cannot be blank");
            }
        }
    }

    public function equals(self $other): bool
    {
        return $this->street === $other->street
            && $this->city === $other->city
            && $this->postalCode === $other->postalCode
            && $this->country === $other->country;
    }
}
