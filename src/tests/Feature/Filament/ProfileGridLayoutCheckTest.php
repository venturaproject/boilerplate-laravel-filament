<?php

declare(strict_types=1);

namespace Tests\Feature\Filament;

use App\Infrastructure\Persistence\Eloquent\Model\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class ProfileGridLayoutCheckTest extends TestCase
{
    use RefreshDatabase;

    public function test_profile_page_renders_tabs_and_permissions(): void
    {
        Permission::create(['name' => 'customers:view', 'guard_name' => 'web']);
        $role = Role::create(['name' => 'Administrador', 'guard_name' => 'web']);
        $role->givePermissionTo('customers:view');

        $user = User::create(['name' => 'Admin User', 'username' => 'a', 'email' => 'admin@admin.com', 'password' => 'password']);
        $user->assignRole($role);
        $this->actingAs($user);

        $response = $this->get('/admin/profile');
        $response->assertOk();
        $html = (string) $response->getContent();

        $this->assertStringContainsString('Permisos', $html);
        $this->assertStringContainsString('Administrador', $html);
        $this->assertStringContainsString('Ver clientes', $html);
        $this->assertStringNotContainsString('customers:view', $html);
    }
}
