<?php

declare(strict_types=1);

namespace App\Infrastructure\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class LogUserActionMiddleware
{
    /**
     * @param  Closure(Request): Response  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if (auth()->check()) {
            $livewireComponent = null;

            if ($request->hasHeader('X-Livewire')) {
                $livewireComponent = $request->header('X-Livewire-Component');
            }

            Log::channel('audit')->info('[User Action]', [
                'user_id' => auth()->id(),
                'username' => auth()->user()?->username,
                'method' => $request->method(),
                'path' => $request->path(),
                'params' => $request->all(),
                'ip' => $request->ip(),
                'component' => $livewireComponent,
            ]);
        }

        return $response;
    }
}
