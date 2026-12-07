<div class="w-full grid grid-cols-1 md:grid-cols-3 gap-x-10 gap-y-4">
  <h3 class="md:col-span-3 text-base font-semibold text-gray-900">Detalles del registro</h3>

  <div>
    <div class="text-sm text-gray-500">Fecha</div>
    <div class="text-sm text-gray-900">{{ \Illuminate\Support\Carbon::parse($record->fecha)->translatedFormat('M d, Y') }}</div>
  </div>

  <div>
    <div class="text-sm text-gray-500">Tipo de día</div>
    <div class="text-sm">
      {{ $record->tipo_dia }}
    </div>
  </div>

  <div>
    <div class="text-sm text-gray-500">Horas laborables</div>
    <div class="text-sm text-gray-900">{{ number_format((float) $record->horas_laborables, 2, ',', '') }} h</div>
  </div>

  <div>
    <div class="text-sm text-gray-500">Horas trabajadas</div>
    <div class="text-sm text-gray-900">{{ number_format((float) $record->horas_trabajadas, 2, ',', '') }} h</div>
  </div>

  <div>
    <div class="text-sm text-gray-500">Horas extras</div>
    <div class="text-sm text-gray-900">{{ number_format((float) $record->horas_extras, 2, ',', '') }} h</div>
  </div>

  <div>
    <div class="text-sm text-gray-500">Descanso</div>
    <div class="text-sm text-gray-900">{{ number_format((float) $record->tiempo_descanso, 2, ',', '') }} h</div>
  </div>

  <div>
    <div class="text-sm text-gray-500">Horas reales</div>
    <div class="text-sm text-gray-900">{{ number_format((float) $record->horas_reales, 2, ',', '') }} h</div>
  </div>

  <div>
    <div class="text-sm text-gray-500">Vacaciones</div>
    <div class="text-sm">
      @php $vac = ($record->vacaciones ?? '') !== 'No'; @endphp
      <span class="inline-flex items-center rounded-md px-2 py-1 text-xs font-medium ring-1 ring-inset {{ $vac ? 'text-green-700 bg-green-50 ring-green-600/20' : 'text-gray-700 bg-gray-50 ring-gray-600/20' }}">
        {{ $vac ? 'Sí' : 'No' }}
      </span>
    </div>
  </div>

  <div>
    <div class="text-sm text-gray-500">Matrícula</div>
    @php $mat = trim((string) ($record->matricula ?? '')); @endphp
    <div class="text-sm text-gray-900">{{ $mat === '' || $mat === '0' ? 'Sin vehículo' : $mat }}</div>
  </div>

  <div>
    <div class="text-sm text-gray-500">Resultado</div>
    <div class="text-sm">
      {{ $record->resultado }}
    </div>
  </div>

  <div>
    <div class="text-sm text-gray-500">Ubicación</div>
    <div class="text-sm text-gray-900">{{ $record->loc }}</div>
  </div>

  <div>
    <div class="text-sm text-gray-500">Centro de coste</div>
    <div class="text-sm text-gray-900">{{ $record->costcenter }}</div>
  </div>

  <div>
    <div class="text-sm text-gray-500">Departamento ID</div>
    <div class="text-sm text-gray-900">{{ $record->repto_id }}</div>
  </div>

  <div class="md:col-span-3">
    <div class="text-sm text-gray-500">Creado</div>
    <div class="text-sm text-gray-900">{{ optional($record->created_at)->format('d/m/Y H:i') }}</div>
  </div>
</div>
