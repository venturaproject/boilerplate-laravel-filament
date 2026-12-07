<?php

declare(strict_types=1);

namespace App\Infrastructure\Console\Commands\Shared;

use App\Infrastructure\Notifications\NotificacionDesdeConsola;
use App\Infrastructure\Persistence\Eloquent\Model\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Notification as LaravelNotification;

class NotificarUsuariosConsole extends Command
{
    protected $signature = 'notificar:usuarios
                            {titulo : Título de la notificación}
                            {mensaje : Cuerpo del mensaje}
                            {--grupo= : Nombre del grupo de usuario (Administrador, Almacen, Compras, Validador, Usuario)}
                            {--todos : Enviar a todos los usuarios}';

    protected $description = 'Envía una notificación a usuarios por grupo o a todos los usuarios';

    public function handle(): int
    {
        $titulo = $this->argument('titulo');
        $mensaje = $this->argument('mensaje');
        $grupo = $this->option('grupo');
        $todos = $this->option('todos');

        if ($todos) {
            $usuarios = User::all();
        } elseif ($grupo) {
            $usuarios = User::role($grupo)->get();
        } else {
            $this->error('Debe especificar --grupo=nombre o usar --todos');

            return self::FAILURE;
        }

        if ($usuarios->isEmpty()) {
            $this->warn('No se encontraron usuarios para notificar.');

            return self::SUCCESS;
        }

        LaravelNotification::send($usuarios, new NotificacionDesdeConsola($titulo, $mensaje));

        $this->info("✅ Notificación enviada a {$usuarios->count()} usuario(s).");

        return self::SUCCESS;
    }
}
