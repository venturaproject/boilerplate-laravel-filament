<?php

declare(strict_types=1);

namespace Tests\Feature\Filament;

use App\Infrastructure\Filament\Pages\Auth\EditProfile;
use App\Infrastructure\Persistence\Eloquent\Model\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;
use Tests\TestCase;

class ProfilePasswordChangeCheckTest extends TestCase
{
    use RefreshDatabase;
    public function test_profile_updates_name_without_changing_managed_credentials(): void
    {
        $user = User::create(['name' => 'Admin User','username' => 'a','email' => 'admin@admin.com','password' => 'password']);
        $this->actingAs($user);

        Livewire::test(EditProfile::class)
            ->set('data.name', 'Nombre actualizado')
            ->set('data.email', 'changed@example.com')
            ->set('data.password', 'newSecurePassword123')
            ->set('data.passwordConfirmation', 'newSecurePassword123')
            ->set('data.currentPassword', 'password')
            ->call('save')
            ->assertHasNoFormErrors();

        $user->refresh();

        $this->assertSame('Nombre actualizado', $user->name);
        $this->assertSame('admin@admin.com', $user->email);
        $this->assertTrue(Hash::check('password', $user->password));
    }
}
