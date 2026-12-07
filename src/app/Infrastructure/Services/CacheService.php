<?php

declare(strict_types=1);

namespace App\Infrastructure\Services;

use Closure;
use Illuminate\Support\Facades\Cache;

class CacheService
{
    /**
     * Almacena un valor en caché.
     */
    public function put(string $key, mixed $value, int $ttl = 3600): void
    {
        Cache::put($key, $value, $ttl);
    }

    /**
     * Obtiene un valor desde la caché.
     */
    public function get(string $key, mixed $default = null): mixed
    {
        return Cache::get($key, $default);
    }

    /**
     * Elimina una clave de caché.
     */
    public function forget(string $key): void
    {
        Cache::forget($key);
    }

    /**
     * Obtiene un valor de la caché o lo recuerda si no existe.
     *
     * @template TCacheValue
     * @param string $key
     * @param int $ttl
     * @param Closure(): TCacheValue $callback
     * @return TCacheValue
     */
    public function remember(string $key, int $ttl, Closure $callback): mixed
    {
        return Cache::remember($key, $ttl, $callback);
    }
}
