<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Infrastructure\Persistence\Eloquent\Model\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ShowAvatarControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_cannot_view_avatars(): void
    {
        $this->get('/admin/avatars/whatever.png')->assertRedirect('/admin/login');
    }

    public function test_authenticated_users_can_view_an_existing_avatar(): void
    {
        Storage::fake('local');
        Storage::disk('local')->put('avatars/test.png', 'fake-image-content');

        $user = User::create([
            'name' => 'Admin',
            'username' => 'admin.avatar',
            'email' => 'admin.avatar@example.com',
            'password' => 'password',
        ]);

        $response = $this->actingAs($user)
            ->get('/admin/avatars/test.png')
            ->assertOk()
            ->assertHeader('ETag');

        $cacheControl = $response->headers->get('Cache-Control');
        $this->assertNotNull($cacheControl);
        $this->assertStringContainsString('private', $cacheControl);
        $this->assertStringContainsString('max-age=86400', $cacheControl);
    }

    public function test_it_returns_304_when_the_browser_already_has_the_avatar_cached(): void
    {
        Storage::fake('local');
        Storage::disk('local')->put('avatars/test.png', 'fake-image-content');

        $user = User::create([
            'name' => 'Admin',
            'username' => 'admin.avatar4',
            'email' => 'admin.avatar4@example.com',
            'password' => 'password',
        ]);

        $this->actingAs($user);

        $etag = $this->get('/admin/avatars/test.png')->headers->get('ETag');
        $this->assertNotNull($etag);

        $this->withHeader('If-None-Match', $etag)
            ->get('/admin/avatars/test.png')
            ->assertStatus(304);
    }

    public function test_it_returns_404_for_a_missing_avatar(): void
    {
        Storage::fake('local');

        $user = User::create([
            'name' => 'Admin',
            'username' => 'admin.avatar2',
            'email' => 'admin.avatar2@example.com',
            'password' => 'password',
        ]);

        $this->actingAs($user)
            ->get('/admin/avatars/missing.png')
            ->assertNotFound();
    }

    public function test_it_ignores_directory_traversal_in_the_filename(): void
    {
        Storage::fake('local');
        Storage::disk('local')->put('secret.txt', 'top-secret');

        $user = User::create([
            'name' => 'Admin',
            'username' => 'admin.avatar3',
            'email' => 'admin.avatar3@example.com',
            'password' => 'password',
        ]);

        $this->actingAs($user)
            ->get('/admin/avatars/' . urlencode('../secret.txt'))
            ->assertNotFound();
    }
}
