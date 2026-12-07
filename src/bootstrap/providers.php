<?php

declare(strict_types=1);

return [
    App\Infrastructure\Providers\AppServiceProvider::class,
    App\Infrastructure\Providers\ArtisanServiceProvider::class,
    App\Infrastructure\Providers\CommandServiceProvider::class,
    App\Infrastructure\Providers\EventServiceProvider::class,
    App\Infrastructure\Providers\FilamentCustomizationServiceProvider::class,
    App\Infrastructure\Filament\Providers\AdminPanelProvider::class,
    App\Infrastructure\Providers\ObserverServiceProvider::class,
    App\Infrastructure\Providers\QueryServiceProvider::class,
    App\Infrastructure\Providers\RepositoryServiceProvider::class,
    App\Infrastructure\Providers\ScheduleServiceProvider::class,
    App\Infrastructure\Providers\LivewireServiceProvider::class,
];
