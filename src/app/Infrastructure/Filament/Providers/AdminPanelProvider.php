<?php

declare(strict_types=1);

namespace App\Infrastructure\Filament\Providers;

use App\Infrastructure\Filament\Auth\MultiFactor\MobileAppAuthentication;
use App\Infrastructure\Filament\Pages\Auth\EditProfile;
use App\Infrastructure\Filament\Pages\Auth\Login;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\View\PanelsRenderHook;
use Illuminate\Contracts\View\View;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->brandLogo('/logo-app-light.svg')
            ->darkModeBrandLogo('/logo-app-dark.svg')
            ->brandLogoHeight('2rem')
            ->brandName('Control Jornada')
            ->id('admin')
            ->path('admin')
            ->login(Login::class)
            ->profile(EditProfile::class, isSimple: false)
            // MFA deshabilitado temporalmente
            // ->multiFactorAuthentication(
            //     providers: [MobileAppAuthentication::make()],
            //     isRequired: true,
            // )
            ->colors([
                'primary' => Color::generateV3Palette('#1b3c43'),
                'danger' => Color::Rose,
                'gray' => Color::Gray,
                'info' => Color::Blue,
                'history' => Color::Sky,
                'success' => Color::Emerald,
                'warning' => Color::Orange,
                'secondary' => Color::Zinc,
                'tertiary' => Color::generateV3Palette('#659fa6'),
                'accent' => Color::Lime,
                'light' => Color::Slate,
                'indigo' => Color::Indigo,
                'purple' => Color::Purple,

            ])
            //    ->font('Inter')
            ->favicon(asset('favicon.ico') . '?v=' . filemtime(public_path('favicon.ico')))
            ->globalSearchKeyBindings(['command+k', 'ctrl+k'])
            ->globalSearchFieldKeyBindingSuffix()
            ->unsavedChangesAlerts()
            ->databaseNotifications()
            ->spa()
            ->discoverResources(in: app_path('Infrastructure/Filament/Resources'), for: 'App\\Infrastructure\\Filament\\Resources')
            ->discoverPages(in: app_path('Infrastructure/Filament/Pages'), for: 'App\\Infrastructure\\Filament\\Pages')
            ->pages([])
            //   ->discoverWidgets(in: app_path('Infrastructure/Filament/Widgets'), for: 'App\\Infrastructure\\Filament\\Widgets')

            ->widgets([

            ])
            ->plugins([])
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                VerifyCsrfToken::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ])

            ->databaseNotifications()
            ->sidebarCollapsibleOnDesktop()
            ->renderHook(
                PanelsRenderHook::SIDEBAR_FOOTER,
                fn(): View => view('filament.partials.sidebar-user-menu'),
            );

    }
}
