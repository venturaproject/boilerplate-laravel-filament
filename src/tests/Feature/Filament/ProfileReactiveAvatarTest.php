<?php

declare(strict_types=1);

namespace Tests\Feature\Filament;

use App\Infrastructure\Filament\Pages\Auth\EditProfile;
use App\Infrastructure\Persistence\Eloquent\Model\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class ProfileReactiveAvatarTest extends TestCase
{
    use RefreshDatabase;

    public function test_saving_profile_dispatches_sidebar_and_topbar_refresh(): void
    {
        $user = User::create([
            'name' => 'Admin User',
            'username' => 'a',
            'email' => 'admin@admin.com',
            'password' => 'password',
        ]);
        $this->actingAs($user);

        /** @var \Livewire\Features\SupportTesting\Testable<EditProfile> $testable */
        $testable = Livewire::test(EditProfile::class)
            ->set('data.name', 'Admin User Updated')
            ->call('save');

        $testable->assertDispatched('refresh-sidebar');
        $testable->assertDispatched('refresh-topbar');
    }
}
