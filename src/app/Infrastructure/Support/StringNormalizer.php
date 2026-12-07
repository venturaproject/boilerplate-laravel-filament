<?php

declare(strict_types=1);

namespace App\Infrastructure\Support;

class StringNormalizer
{
    public static function normalizar(string $texto): string
    {
        $texto = mb_trim($texto);
        $texto = mb_strtoupper($texto);
        $texto = strtr($texto, [
            'Á' => 'A', 'É' => 'E', 'Í' => 'I', 'Ó' => 'O', 'Ú' => 'U',
            'À' => 'A', 'È' => 'E', 'Ì' => 'I', 'Ò' => 'O', 'Ù' => 'U',
            'Ü' => 'U', 'Ñ' => 'N',
        ]);

        return preg_replace('/\s+/', ' ', $texto) ?? $texto; // elimina espacios repetidos
    }
}
