<?php

declare(strict_types=1);

namespace App\Infrastructure\Notifications;

use Filament\Notifications\Notification as FilamentNotification;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

final class NotificacionDesdeConsola extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        private readonly string $titulo,
        private readonly string $mensaje,
    ) {}

    /** @return list<string> */
    public function via(Authenticatable $notifiable): array
    {
        return ['database'];
    }

    /** @return array<string, mixed> */
    public function toDatabase(Authenticatable $notifiable): array
    {
        return FilamentNotification::make()
            ->title($this->titulo)
            ->body($this->mensaje)
            ->icon('heroicon-o-bell-alert')
            ->getDatabaseMessage();
    }
}
