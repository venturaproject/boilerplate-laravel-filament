<div class="px-6 pt-6">
    <x-filament::breadcrumbs :breadcrumbs="[
        url('/admin') => 'Inicio',
        '' => 'Clima',
    ]" />

    <x-filament::page>
        <div class="max-w-2xl ml-0 flex flex-col gap-y-8 py-8">
            <!-- Formulario + resultados dentro de ancho limitado -->
            <div class="flex flex-col gap-y-8">
                <!-- Input + botón -->
                <div class="flex items-center gap-4">
                    <input
                        type="text"
                        wire:model="ciudad"
                        placeholder="Ingresa una ciudad"
                        class="fi-input flex-1 border border-gray-300 dark:border-gray-600 rounded-md 
                               px-5 py-3 text-base
                               focus:ring focus:ring-primary-500 focus:border-primary-500
                               bg-white dark:bg-gray-900 
                               text-gray-800 dark:text-gray-100
                               placeholder-gray-400 dark:placeholder-gray-500 transition"
                    />

                    <x-filament::button type="submit" color="primary" wire:click="buscarClima" class="text-base px-5 py-3">
                        <x-filament::icon name="heroicon-o-magnifying-glass" class="w-5 h-5 mr-2" />
                        Buscar
                    </x-filament::button>
                </div>

                <!-- Mostrar clima -->
                @if ($clima)
                    <div class="p-6 bg-white dark:bg-gray-800 rounded-lg shadow">
                        <h2 class="text-lg font-bold text-gray-900 dark:text-gray-100">{{ $clima['nombre'] }}</h2>

                        <div class="flex items-center space-x-4 mt-4">
                            <img src="{{ $clima['icono'] }}" alt="Icono del clima" class="w-16 h-16" />

                            <div>
                                <p class="text-xl font-semibold text-gray-800 dark:text-gray-200">{{ $clima['temperatura'] }}°C</p>
                                <p class="text-gray-600 dark:text-gray-400">{{ ucfirst($clima['descripcion']) }}</p>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Mostrar errores -->
                @if ($error)
                    <p class="text-red-500 dark:text-red-400">{{ $error }}</p>
                @endif
            </div>
        </div>
    </x-filament::page>
</div>
