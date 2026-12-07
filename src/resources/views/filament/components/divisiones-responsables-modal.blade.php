<table class="w-full text-sm text-left border border-gray-300">
    <thead class="bg-gray-100 text-xs uppercase">
        <tr>
            <th class="px-4 py-2 border-b border-gray-300">División</th>
            <th class="px-4 py-2 border-b border-gray-300">Responsable</th>
            <th class="px-4 py-2 border-b border-gray-300">Limite Aprobación</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($divisiones as $division)
            <tr class="hover:bg-gray-50">
                <td class="px-4 py-2 border-b border-gray-200">{{ $division->id }}</td>
                <td class="px-4 py-2 border-b border-gray-200">{{ $division->nombre }}</td>
                <td class="px-4 py-2 border-b border-gray-200"> {{ $division->limite_aprobacion }} </td>
            </tr>
        @endforeach
    </tbody>
</table>