<?php

declare(strict_types=1);

namespace Tests\Feature\Filament;

use App\Infrastructure\Persistence\Eloquent\Model\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GlobalSearchModalTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_pages_render_the_global_search_modal_markup(): void
    {
        $this->seed(RolesAndPermissionsSeeder::class);

        $user = User::create([
            'name' => 'Admin',
            'username' => 'admin.search',
            'email' => 'admin.search@example.com',
            'password' => 'password',
        ]);
        $user->assignRole('Administrador');

        $this->actingAs($user);

        $response = $this->withHeader(
            'User-Agent',
            'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36',
        )->get('/admin');

        $response->assertOk();
        $response->assertSee('fi-global-search-panel', false);
        $response->assertSee('fi-global-search-backdrop', false);
        $response->assertSee('fi-global-search-close-btn', false);
        $response->assertSee('fi-global-search-shortcuts-ctn', false);
        $response->assertSee('Clientes');
        $response->assertSee('Productos');
        $response->assertSee('Pedidos');
        $response->assertSee('fi-input-wrp-suffix', false);
    }
}
