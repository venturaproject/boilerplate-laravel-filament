<?php

declare(strict_types=1);

namespace App\Infrastructure\Support\Formatter;

use Illuminate\Support\Number;

class CantidadFormatter
{
    /**
     * Formatea cantidades grandes con sufijo (k, m) y formato ES.
     */
    public static function format(int|float $value, bool $withSymbol = false): string
    {
        $formatted = match (true) {
            $value < 1_000 => Number::format($value, 0, locale: 'es') ?: number_format($value, 0, ',', '.'),
            $value < 1_000_000 => (Number::format($value / 1_000, 2, locale: 'es') ?: number_format($value / 1_000, 2, ',', '.')) . 'K',
            default => (Number::format($value / 1_000_000, 2, locale: 'es') ?: number_format($value / 1_000_000, 2, ',', '.')) . 'M',
        };

        return $withSymbol ? $formatted . ' €' : $formatted;
    }
}
