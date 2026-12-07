<?php

declare(strict_types=1);

namespace App\Domain\User\ValueObject;

/**
 * @phpstan-type LoginData array{token: string, refresh_token: string, user: array{id: int, name: string, email: string}}
 */
final class LoginResult
{
    private bool $success;
    /** @var LoginData|null */
    private ?array $data;
    private ?string $errorMessage;

    /** @param LoginData|null $data */
    private function __construct(bool $success, ?array $data = null, ?string $errorMessage = null)
    {
        $this->success = $success;
        $this->data = $data;
        $this->errorMessage = $errorMessage;
    }

    /**
     * @param LoginData $data
     */
    public static function success(array $data): self
    {
        return new self(true, $data);
    }

    public static function failure(string $errorMessage): self
    {
        return new self(false, null, $errorMessage);
    }

    public function isSuccess(): bool
    {
        return $this->success;
    }

    /**
     * @return LoginData|null
     */
    public function getData(): ?array
    {
        return $this->data;
    }

    public function getErrorMessage(): ?string
    {
        return $this->errorMessage;
    }
}
