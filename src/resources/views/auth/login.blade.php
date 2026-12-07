<x-filament-panels::page.simple>
    @if (filament()->hasRegistration())
        <x-slot name="subheading">
            {{ __('filament-panels::pages/auth/login.actions.register.before') }}

            {{ $this->registerAction }}
        </x-slot>
    @endif

    {{ \Filament\Support\Facades\FilamentView::renderHook(\Filament\View\PanelsRenderHook::AUTH_LOGIN_FORM_BEFORE, scopes: $this->getRenderHookScopes()) }}

    @if (blank($userUndertakingMultiFactorAuthentication))
        <p style="text-align:center;font-size:var(--text-sm);color:var(--gray-500);margin-bottom:1.5rem;">
            {{ __('auth.login_intro', ['brand' => config('gestion.brand.name', 'Control Jornada')]) }}
        </p>
    @endif

    {{ $this->content }}

    {{ \Filament\Support\Facades\FilamentView::renderHook(\Filament\View\PanelsRenderHook::AUTH_LOGIN_FORM_AFTER, scopes: $this->getRenderHookScopes()) }}
</x-filament-panels::page.simple>