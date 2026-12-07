<?php

declare(strict_types=1);

namespace App\Infrastructure\Filament\Support;

final class PermissionLabeler
{
    /** @var array<string, string> */
    private const ENTITIES = [
        'customers' => 'clientes',
        'orders' => 'pedidos',
        'products' => 'productos',
        'roles' => 'roles',
        'users' => 'usuarios',
    ];

    /** @var array<string, string> */
    private const ACTIONS = [
        'view' => 'Ver',
        'create' => 'Crear',
        'update' => 'Editar',
        'delete' => 'Eliminar',
    ];

    public static function format(string $permission): string
    {
        [$entity, $action] = array_pad(explode(':', $permission, 2), 2, null);

        if ($entity === null || $action === null) {
            return $permission;
        }

        $entityLabel = self::ENTITIES[$entity] ?? $entity;
        $actionLabel = self::ACTIONS[$action] ?? ucfirst($action);

        return "{$actionLabel} {$entityLabel}";
    }
}
