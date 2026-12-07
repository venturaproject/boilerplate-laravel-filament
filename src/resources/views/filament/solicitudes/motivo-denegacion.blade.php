<div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-sm text-gray-700">
    @if ($historial)
        <div class="space-y-1">
            <div class="font-semibold">Motivo registrado:</div>
            <div>{{ $historial->motivo ?? '-' }}</div>
        </div>

        <div class="space-y-1">
            <div class="font-semibold">Comentario adicional:</div>
            <div>{{ $historial->nota ?? '-' }}</div>
        </div>

        <div class="space-y-1">
            <div class="font-semibold">Usuario que denegó:</div>
            <div>{{ $historial->usuario?->name ?? '-' }}</div>
        </div>

        <div class="space-y-1">
            <div class="font-semibold">Fecha de denegación:</div>
            <div>{{ $historial->created_at ? $historial->created_at->format('d/m/Y H:i') : '-' }}</div>
        </div>
    @else
        <div class="col-span-2 text-center text-gray-500">
            No se encontró información de la denegación.
        </div>
    @endif
</div>
