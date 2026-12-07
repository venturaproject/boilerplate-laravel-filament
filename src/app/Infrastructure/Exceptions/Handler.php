<?php

declare(strict_types=1);

namespace App\Infrastructure\Exceptions;

use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Foundation\Exceptions\Handler as BaseHandler;
use Illuminate\Http\Request;

class Handler extends BaseHandler
{
    /**
     * Register the exception handling callbacks for the application.
     */
    public function register(): void
    {
        $this->renderable(function (AuthorizationException $e, Request $request) {
            // Redirigir solo si la ruta es admin (Filament)
            if ($request->is('admin/*')) {
                return redirect()->route('filament.admin.pages.dashboard');
            }

            // Comportamiento por defecto si no es admin
            return null; // continuará con el render normal
        });
    }
}
