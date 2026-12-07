<?php

declare(strict_types=1);

namespace App\Application\User\UseCase;

use App\Application\Shared\Bus\EventBusInterface;
use App\Domain\User\Entity\User;
use App\Domain\User\Event\UsuarioPasswordGenerada;
use App\Domain\User\Repository\UserRepositoryInterface;

class AplicarCambiosUsuario
{
    public function __construct(
        private readonly EventBusInterface $dispatcher,
        private readonly UserRepositoryInterface $users,
    ) {}

    /**
     * @param array{
     *     roles?: string,
     *     passwordPlano?: string
     * } $data
     */
    public function __invoke(User $user, array $data, bool $forzarEventoPassword = false): void
    {

        if (! empty($data['roles']) && is_string($data['roles'])) {
            $this->users->syncRoles($user->id, [$data['roles']]);
        }

        if (! empty($data['passwordPlano'])) {

            if ($forzarEventoPassword) {
                $this->dispatcher->dispatch(new UsuarioPasswordGenerada($user, $data['passwordPlano']));
            }
        }
    }
}
