<?php

declare(strict_types=1);

namespace App\Infrastructure\Providers;

use Filament\Support\Assets\Css;
use Filament\Support\Facades\FilamentAsset;
use Illuminate\Support\ServiceProvider;

class FilamentCustomizationServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        // Registrar CSS personalizado (se carga en TODAS las páginas: login + panel)
        // Se añade ?v=<mtime> para evitar que el navegador sirva una versión
        // cacheada tras editar estos ficheros.
        FilamentAsset::register([
            Css::make('custom-stylesheet', $this->versionedAssetUrl('css/custom.css')),
            Css::make('admin-custom-styles', $this->versionedAssetUrl('css/filament/admin/custom-styles.css')),
        ]);
    }

    private function versionedAssetUrl(string $relativePath): string
    {
        $absolutePath = public_path($relativePath);
        $version = is_file($absolutePath) ? filemtime($absolutePath) : time();

        return asset($relativePath) . '?v=' . $version;
    }
}
