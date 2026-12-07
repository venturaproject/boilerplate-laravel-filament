<?php

declare(strict_types=1);

namespace Tests\Unit\Infrastructure\Filament\Support;

use App\Infrastructure\Filament\Support\PermissionLabeler;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class PermissionLabelerTest extends TestCase
{
    /**
     * @return array<string, array{0: string, 1: string}>
     */
    public static function permissionProvider(): array
    {
        return [
            'view customers' => ['customers:view', 'Ver clientes'],
            'create orders' => ['orders:create', 'Crear pedidos'],
            'update products' => ['products:update', 'Editar productos'],
            'delete roles' => ['roles:delete', 'Eliminar roles'],
            'view users' => ['users:view', 'Ver usuarios'],
        ];
    }

    #[DataProvider('permissionProvider')]
    public function test_it_formats_known_permissions(string $permission, string $expected): void
    {
        $this->assertSame($expected, PermissionLabeler::format($permission));
    }

    public function test_it_falls_back_to_the_raw_name_when_it_has_no_action(): void
    {
        $this->assertSame('legacy-permission', PermissionLabeler::format('legacy-permission'));
    }

    public function test_it_capitalizes_unmapped_actions(): void
    {
        $this->assertSame('Export clientes', PermissionLabeler::format('customers:export'));
    }
}
