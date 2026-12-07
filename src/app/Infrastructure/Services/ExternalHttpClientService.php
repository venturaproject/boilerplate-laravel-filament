<?php

declare(strict_types=1);

namespace App\Infrastructure\Services;

use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class ExternalHttpClientService
{
    /**
     * Realiza una petición HTTP a un servicio externo.
     *
     * @param  string  $method  GET, POST, PUT, DELETE...
     * @param  array<string, mixed>  $options  headers, query, json, form_params...
     */
    public function request(string $method, string $url, array $options = []): Response
    {
        $headers = [];

        try {
            /** @var array<string, mixed> $headers */
            $headers = $options['headers'] ?? [];
            unset($options['headers']);

            $pending = Http::withHeaders($headers);

            return $pending->send($method, $url, $options);
        } catch (Throwable $e) {
            Log::error('ExternalHttpClientService error', [
                'method' => $method,
                'url' => $url,
                'headers' => $headers,
                'options' => $options,
                'error' => $e->getMessage(),
            ]);

            throw $e;
        }
    }
}
