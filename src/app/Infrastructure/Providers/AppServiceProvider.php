<?php

declare(strict_types=1);

namespace App\Infrastructure\Providers;

use ApiPlatform\OpenApi\Factory\OpenApiFactory;
use ApiPlatform\OpenApi\Factory\OpenApiFactoryInterface;
use App\Application\Shared\Bus\EventBusInterface;
use App\Application\User\Service\AccessTokenIssuerInterface;
use App\Application\User\Service\UserCredentialsNotifierInterface;
use App\Infrastructure\ApiPlatform\OpenApi31Factory;
use App\Infrastructure\ApiResource\Exceptions\Handler\Handler;
use App\Infrastructure\Bus\Event\EventBus;
use App\Infrastructure\Security\JwtAccessTokenIssuer;
use App\Infrastructure\Services\Contracts\EmailNotificadorInterface;
use App\Infrastructure\Services\CorreoPHPMailerService;
use App\Infrastructure\Services\EmailService;
use App\Infrastructure\Services\UserCredentialsEmailNotifier;
use Illuminate\Contracts\Debug\ExceptionHandler;
use Illuminate\Contracts\Events\Dispatcher;
use Illuminate\Contracts\Mail\Mailer;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\ServiceProvider;
use InvalidArgumentException;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Exception Handlers
        $this->app->singleton(ExceptionHandler::class, Handler::class);

        // EventBus
        $this->app->singleton(EventBusInterface::class, fn(\Illuminate\Contracts\Foundation\Application $app) => new EventBus(
            $app->make(Dispatcher::class),
        ));

        // Servicio CorreoPHPMailer (manual, si se usa directamente)
        $this->app->bind(CorreoPHPMailerService::class);

        // EmailService (Mailer de Laravel)
        $this->app->bind(EmailService::class, fn(\Illuminate\Contracts\Foundation\Application $app) => new EmailService(
            $app->make(Mailer::class),
        ));

        // Servicio dinámico según entorno (contrato común)
        $this->app->bind(EmailNotificadorInterface::class, fn(\Illuminate\Contracts\Foundation\Application $app) => match (config('services.email_driver')) {
            'phpmailer' => $app->make(CorreoPHPMailerService::class),
            'default' => $app->make(EmailService::class),
            default => throw new InvalidArgumentException('EMAIL_DRIVER inválido'),
        });
        $this->app->bind(AccessTokenIssuerInterface::class, JwtAccessTokenIssuer::class);
        $this->app->bind(UserCredentialsNotifierInterface::class, UserCredentialsEmailNotifier::class);
    }

    public function boot(): void
    {
        // API Platform 5 emits OpenAPI 3.2 while its Swagger UI currently supports up to 3.1.
        $this->app->bind(
            OpenApiFactoryInterface::class,
            fn(\Illuminate\Contracts\Foundation\Application $app): OpenApi31Factory => new OpenApi31Factory($app->make(OpenApiFactory::class)),
        );

        // El disco "local" no expone URLs públicas; los ficheros privados
        // (p. ej. avatares) se sirven a través de una ruta autenticada.
        Storage::disk('local')->buildTemporaryUrlsUsing(
            fn(string $path): string => route('admin.avatars.show', ['filename' => basename($path)]),
        );
    }
}
