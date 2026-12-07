<?php

declare(strict_types=1);

namespace App\Domain\Customer\Entity;

use App\Domain\Customer\Event\CustomerAddressChanged;
use App\Domain\Customer\Event\CustomerRegistered;
use App\Domain\Customer\ValueObject\Address;
use App\Domain\Shared\RecordsDomainEvents;
use App\Domain\Shared\ValueObject\Email;
use DateTimeImmutable;
use LogicException;

final class Customer
{
    use RecordsDomainEvents;

    private function __construct(
        private ?int $id,
        private string $name,
        private Email $email,
        private ?Address $address,
        private readonly DateTimeImmutable $createdAt,
    ) {}

    public static function register(string $name, Email $email, ?Address $address = null): self
    {
        return new self(null, $name, $email, $address, new DateTimeImmutable());
    }

    public static function reconstruct(
        int $id,
        string $name,
        Email $email,
        ?Address $address,
        DateTimeImmutable $createdAt,
    ): self {
        return new self($id, $name, $email, $address, $createdAt);
    }

    public function changeAddress(Address $newAddress): void
    {
        $this->address = $newAddress;
        $this->raise(new CustomerAddressChanged($this->requireId()));
    }

    /**
     * Solo debe llamarse una vez, después de que el repositorio le haya
     * asignado un id (tras el primer save()).
     */
    public function recordRegistered(): void
    {
        $this->raise(new CustomerRegistered($this->requireId(), $this->email, $this->name));
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getEmail(): Email
    {
        return $this->email;
    }

    public function getAddress(): ?Address
    {
        return $this->address;
    }

    public function getCreatedAt(): DateTimeImmutable
    {
        return $this->createdAt;
    }

    private function requireId(): int
    {
        if ($this->id === null) {
            throw new LogicException('Customer must be persisted before this operation');
        }

        return $this->id;
    }
}
