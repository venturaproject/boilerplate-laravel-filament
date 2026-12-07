<?php

declare(strict_types=1);

namespace App\Infrastructure\ApiResource\Exceptions\Handler;

use Illuminate\Auth\AuthenticationException;
use Illuminate\Foundation\Exceptions\Handler as BaseHandler;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

class Handler extends BaseHandler
{
    protected function unauthenticated($request, AuthenticationException $exception): Response
    {
        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Unauthenticated.',
            ], Response::HTTP_UNAUTHORIZED);
        }

        return redirect()->guest(route('filament.admin.auth.login'));
    }

    public function render($request, Throwable $e): Response
    {
        return parent::render($request, $e);
    }
}
