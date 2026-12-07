<?php

declare(strict_types=1);

namespace Tests\Feature\Filament;

use App\Infrastructure\Persistence\Eloquent\Model\CustomerModel;
use App\Infrastructure\Persistence\Eloquent\Model\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ResourcePermissionsTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_without_permissions_cannot_access_customers(): void
    {
        $this->seed(RolesAndPermissionsSeeder::class);

        $user = User::create([
            'name' => 'Sin Permisos',
            'username' => 'sin.permisos',
            'email' => 'sin.permisos@example.com',
            'password' => 'password',
        ]);

        $this->actingAs($user);

        $this->get('/admin/customers')->assertForbidden();
        $this->get('/admin/customers/create')->assertForbidden();
    }

    public function test_user_with_only_view_permission_cannot_create_customers(): void
    {
        $this->seed(RolesAndPermissionsSeeder::class);

        $user = User::create([
            'name' => 'Solo Lectura',
            'username' => 'solo.lectura',
            'email' => 'solo.lectura@example.com',
            'password' => 'password',
        ]);
        $user->givePermissionTo('customers:view');

        $this->actingAs($user);

        $this->get('/admin/customers')->assertOk();
        $this->get('/admin/customers/create')->assertForbidden();
    }

    public function test_administrador_role_retains_full_access_via_seeded_permissions(): void
    {
        $this->seed(RolesAndPermissionsSeeder::class);

        $admin = User::create([
            'name' => 'Admin',
            'username' => 'admin.perm',
            'email' => 'admin.perm@example.com',
            'password' => 'password',
        ]);
        $admin->assignRole('Administrador');

        $customer = CustomerModel::create([
            'name' => 'Cliente de prueba',
            'email' => 'cliente.perm@example.com',
        ]);

        $this->actingAs($admin);

        $this->get('/admin/customers')->assertOk();
        $this->get('/admin/customers/create')->assertOk();
        $this->get("/admin/customers/{$customer->id}/edit")->assertOk();
    }
}
