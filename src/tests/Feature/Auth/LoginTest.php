<?php

declare(strict_types=1);

namespace Tests\Feature\Auth;

use App\Infrastructure\Persistence\Eloquent\Model\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Tests\TestCase;

class LoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_puede_autenticarse_un_usuario_existente(): void
    {
        // Creamos el usuario dentro del test para no depender del estado de la BD
        $user = User::create([
            'name' => 'Usuario de prueba',
            'username' => 'usuario.prueba',
            'email' => 'usuario.prueba@example.com',
            'password' => 'password',
        ]);

        // Simulamos login
        $this->actingAs($user);

        // Comprobamos que está autenticado correctamente
        $this->assertTrue(Auth::check(), 'El usuario debería estar autenticado');
        $this->assertSame($user->id, Auth::id(), 'El ID del usuario autenticado debería coincidir');
    }
}
