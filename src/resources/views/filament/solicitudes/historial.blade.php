<table class="min-w-full divide-y divide-gray-200 text-sm">
    <thead>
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
        @foreach ($historial as $registro)
            <tr>
                <td class="px-3 py-2">{{ $registro->created_at->format('d/m/Y H:i') }}</td>
                <td class="px-3 py-2">
                    <span class="inline-flex items-center rounded-full px-2 py-1 text-xs font-medium
                        @class([
                            'bg-gray-300 text-gray-800' => $registro->estado->nombre === 'Sin Enviar',
                            'bg-yellow-300 text-yellow-900' => $registro->estado->nombre === 'Pendiente Aprobación',
                            'bg-green-300 text-green-900' => $registro->estado->nombre === 'Aprobada',
                            'bg-red-300 text-red-900' => $registro->estado->nombre === 'Rechazada',
                            'bg-gray-100 text-gray-800' => !in_array($registro->estado->nombre, ['Sin Enviar', 'Pendiente Aprobación', 'Aprobada', 'Rechazada']),
                        ])
                    ">
                        {{ $registro->estado->nombre }}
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
