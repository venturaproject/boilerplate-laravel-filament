<?php

declare(strict_types=1);

namespace App\Infrastructure\Services;

use App\Application\User\Service\UserCredentialsNotifierInterface;
use App\Domain\User\Entity\User;
use App\Infrastructure\Services\Contracts\EmailNotificadorInterface;
use Illuminate\Contracts\Translation\Translator;
use Illuminate\Contracts\View\Factory as ViewFactory;

final class UserCredentialsEmailNotifier implements UserCredentialsNotifierInterface
{
    public function __construct(
        private readonly EmailNotificadorInterface $emailNotifier,
        private readonly ViewFactory $view,
        private readonly Translator $translator,
    ) {}

    public function notify(User $user, string $password): void
    {
        $this->emailNotifier->enviar(
            destinatario: $user->email,
            nombre: $user->name,
            asunto: $this->translator->get('emails.credenciales_usuario_subject'),
            html: $this->view->make('emails.usuario_credenciales', [
                'usuario' => $user,
                'password' => $password,
            ])->render(),
        );
    }
}
