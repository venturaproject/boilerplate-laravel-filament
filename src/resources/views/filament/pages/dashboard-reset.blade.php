<div class="flex justify-end mb-2">
    <x-filament::button
        icon="heroicon-o-arrow-path"
        color="gray"
        tooltip="Restablecer filtros"
        wire:click="$set('data', [])"
    >
    </x-filament::button>
</div>
