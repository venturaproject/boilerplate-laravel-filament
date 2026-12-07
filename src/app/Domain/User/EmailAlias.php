<?php

declare(strict_types=1);

namespace App\Domain\User;

final class EmailAlias
{
    private function __construct(
        private readonly string $value,
    ) {}

    public static function from(?string $email): ?self
    {
        if ($email === null) {
            return null;
        }

        $normalized = mb_trim(mb_strtolower($email));
        if ($normalized === '' || ! str_contains($normalized, '@')) {
            return null;
        }

        $localPart = explode('@', $normalized, 2)[0] ?? '';
        $asciiLocal = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $localPart) ?: $localPart;
        $alias = preg_replace('/[^a-z0-9._-]/', '', $asciiLocal) ?? '';

        if ($alias === '') {
            return null;
        }

        return new self($alias);
    }

    public function value(): string
    {
        return $this->value;
    }
}
