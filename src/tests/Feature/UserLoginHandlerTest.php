<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Application\Shared\Bus\CommandBusInterface;
use App\Application\User\Command\UserLoginCommand;
use App\Domain\User\ValueObject\LoginResult;
use App\Infrastructure\Persistence\Eloquent\Model\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserLoginHandlerTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_logs_in_with_valid_credentials_looked_up_through_the_repository(): void
    {
        User::create([
            'name' => 'Login User',
            'username' => 'login.user',
            'email' => 'login.user@example.com',
            'password' => 'secret-password',
        ]);

        /** @var LoginResult $result */
        $result = app(CommandBusInterface::class)->dispatch(
            new UserLoginCommand('login.user@example.com', 'secret-password'),
        );

        $this->assertInstanceOf(LoginResult::class, $result);
        $this->assertTrue($result->isSuccess());

        $data = $result->getData();
        $this->assertNotNull($data);
        $this->assertNotEmpty($data['token']);
        $this->assertSame('login.user@example.com', $data['user']['email']);
    }

    public function test_it_accepts_username_as_the_login_identifier(): void
    {
        User::create([
            'name' => 'Login User',
            'username' => 'login.user2',
            'email' => 'login.user2@example.com',
            'password' => 'secret-password',
        ]);

        /** @var LoginResult $result */
        $result = app(CommandBusInterface::class)->dispatch(
            new UserLoginCommand('login.user2', 'secret-password'),
        );

        $this->assertTrue($result->isSuccess());
    }

    public function test_it_fails_with_an_incorrect_password(): void
    {
        User::create([
            'name' => 'Login User',
            'username' => 'login.user3',
            'email' => 'login.user3@example.com',
            'password' => 'secret-password',
        ]);

        /** @var LoginResult $result */
        $result = app(CommandBusInterface::class)->dispatch(
            new UserLoginCommand('login.user3@example.com', 'wrong-password'),
        );

        $this->assertFalse($result->isSuccess());
    }

    public function test_it_fails_when_the_login_does_not_exist(): void
    {
        /** @var LoginResult $result */
        $result = app(CommandBusInterface::class)->dispatch(
            new UserLoginCommand('nobody@example.com', 'whatever'),
        );

        $this->assertFalse($result->isSuccess());
    }
}
