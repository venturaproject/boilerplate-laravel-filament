<x-filament::section>
    <div class="overflow-x-auto rounded-xl border border-gray-200 shadow-sm">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-3 py-2 text-left font-semibold text-gray-600">Fecha</th>
                    <th class="px-3 py-2 text-left font-semibold text-gray-600">Estado</th>
                    <th class="px-3 py-2 text-left font-semibold text-gray-600">Usuario</th>
                    <th class="px-3 py-2 text-left font-semibold text-gray-600">Motivo</th>
                    <th class="px-3 py-2 text-left font-semibold text-gray-600">Comentario</th>
                    <th class="px-3 py-2 text-left font-semibold text-gray-600">Nota</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @foreach (
                    $getRecord()
                        ->estadosHistory()
                        ->with('estado', 'usuario')
                        ->orderByDesc('created_at')
                        ->get()
                    as $registro
                )
                    @php
                        $estado = $registro->estado->nombre;
                        $color = match($estado) {
                            'Sin Enviar' => 'bg-gray-500 text-white',
                            'Pendiente de Aprobación' => 'bg-yellow-600 text-white',
                            'Aprobada' => 'bg-green-600 text-white',
                            'Rechazada' => 'bg-red-600 text-white',
                            default => 'bg-gray-700 text-white',
                        };
                    @endphp
                    <tr>
                        <td class="px-3 py-2">{{ $registro->created_at->format('d/m/Y H:i') }}</td>
                        <td class="px-3 py-2">
                            <span class="inline-flex items-center rounded-full px-2 py-1 text-xs font-medium {{ $color }}">
                                {{ $estado }}
                            </span>
                        </td>
                        <td class="px-3 py-2">{{ $registro->usuario?->name ?? '-' }}</td>
                        <td class="px-3 py-2">{{ $registro->motivo ?? '-' }}</td>
                        <td class="px-3 py-2">{{ $registro->comentario ?? '-' }}</td>
                        <td class="px-3 py-2">{{ $registro->nota ?? '-' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-filament::section>
