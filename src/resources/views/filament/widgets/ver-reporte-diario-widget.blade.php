

@php
    $user = filament()->auth()->user();
@endphp

<x-filament-widgets::widget class="fi-account-widget">
    <x-filament::section>
        {{-- Columna izquierda (avatar) --}}


        {{-- Columna central (texto) --}}
        <div class="fi-account-widget-main">
            <h2 class="fi-account-widget-heading">
                  Procesos RPA
            </h2>

            <p class="fi-account-widget-user-name">
                Accede la configuracion
            </p>
        </div>

        {{-- Columna derecha (botón) --}}
        <div class="fi-account-widget-logout-form">
            <x-filament::button
                color="gray"
                icon="heroicon-o-plus"
                tag="a"
                href="{{ route('filament.admin.resources.rpa-processes.index') }}"
                labeled-from="sm"
            >
                Ver procesos
            </x-filament::button>
        </div>
    </x-filament::section>
</x-filament-widgets::widget>

