<?php

declare(strict_types=1);

namespace App\Infrastructure\Filament\Auth\MultiFactor;

use Filament\Actions\Action;
use Filament\Auth\MultiFactor\App\Actions\DisableAppAuthenticationAction;
use Filament\Auth\MultiFactor\App\Actions\RegenerateAppAuthenticationRecoveryCodesAction;
use Filament\Auth\MultiFactor\App\Actions\SetUpAppAuthenticationAction;
use Filament\Auth\MultiFactor\App\AppAuthentication;
use Filament\Auth\MultiFactor\App\Contracts\HasAppAuthentication;
use Filament\Facades\Filament;
use Illuminate\Contracts\Auth\Authenticatable;

class MobileAppAuthentication extends AppAuthentication
{
    public static function make(): static
    {
        /** @var static $instance */
        $instance = app(static::class);

        return $instance;
    }

    /**
     * @return array<Action>
     */
    public function getActions(): array
    {
        $user = Filament::auth()->user();

        if (! $user instanceof Authenticatable) {
            return [];
        }

        $provider = $this;

        $setupAction = SetUpAppAuthenticationAction::make($this)
            ->extraModalFooterActions(fn(Action $action): array => [
                Action::make('addToAuthenticatorApp')
                    ->label(__('auth.mfa.add_to_authenticator'))
                    ->icon('heroicon-o-device-phone-mobile')
                    ->color('gray')
                    ->url(function () use ($action, $provider): string {
                        $arguments = $action->getArguments();
                        $encrypted = $arguments['encrypted'] ?? null;

                        if (empty($encrypted) || ! is_string($encrypted)) {
                            return '#';
                        }

                        $decrypted = decrypt($encrypted);
                        assert(is_array($decrypted) && is_string($decrypted['secret']));
                        $secret = $decrypted['secret'];

                        /** @var HasAppAuthentication $authUser */
                        $authUser = Filament::auth()->user();

                        return $provider->google2FA->getQRCodeUrl(
                            $provider->getBrandName(),
                            $authUser->getAppAuthenticationHolderName(),
                            $secret,
                        );
                    }),
            ]);

        return [
            $setupAction->hidden(fn(): bool => $this->isEnabled($user)),
            RegenerateAppAuthenticationRecoveryCodesAction::make($this)
                ->visible(fn(): bool => $this->isEnabled($user) && $this->isRecoverable() && $this->canRegenerateRecoveryCodes()),
            DisableAppAuthenticationAction::make($this)
                ->visible(fn(): bool => $this->isEnabled($user)),
        ];
    }
}
