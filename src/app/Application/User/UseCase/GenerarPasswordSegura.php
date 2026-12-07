<?php

declare(strict_types=1);

namespace App\Application\User\UseCase;

use App\Application\User\Dto\PasswordGeneradaDto;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

final class GenerarPasswordSegura
{
    private int $longitud;

    public function __construct()
    {
        /** @var int $length */
        $length = config('gestion.usuario.password_length', 14);
        $this->longitud = $length;
    }

    public function __invoke(): PasswordGeneradaDto
    {
        $plana = Str::password($this->longitud);
        $hash = Hash::make($plana);

        return new PasswordGeneradaDto($plana, $hash);
    }
}
