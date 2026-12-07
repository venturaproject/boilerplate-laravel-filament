<x-filament::section :heading="$heading ?? 'Calendario'">
    <style>
        .fi-cal{display:grid;gap:12px}
        .fi-cal-head{display:grid;grid-template-columns:repeat(7,minmax(0,1fr));text-align:center;font:600 0.875rem/1.25rem ui-sans-serif,system-ui; color:#374151}
        .fi-cal-head>div{padding:.5rem 0}
        .fi-cal-week{display:grid;grid-template-columns:repeat(7,minmax(0,1fr));gap:12px}
        .fi-cal-cell{min-height:220px;border:1px solid #e5e7eb;border-radius:.5rem;padding:.75rem;display:flex;flex-direction:column;justify-content:space-between;background:#fff}
        .fi-cal-cell.weekend{background:#f9fafb}
        .fi-cal-day{display:flex;align-items:baseline;justify-content:space-between}
        .fi-cal-day .d{font-weight:600;font-size:1rem}
        .fi-cal-day .m{font-size:.75rem;color:#6b7280}
        .fi-cal-items{margin-top:.5rem;overflow-y:auto;font-size:.75rem;text-align:left;flex:1;padding-right:4px}
        .fi-cal-item{background:#edfbfc;border:1px solid #659fa6;border-radius:.375rem;padding:.25rem .5rem}
        .muted{color:#d1d5db}
    </style>

    <div class="fi-cal">
        {{-- Cabecera --}}
        <div class="fi-cal-head">
            @foreach (['Lun','Mar','Mié','Jue','Vie','Sáb','Dom'] as $d)
                <div>{{ $d }}</div>
            @endforeach
        </div>

        {{-- Semanas --}}
        @foreach ($semanas as $semana)
            <div class="fi-cal-week">
                @foreach ($semana as $dia)
                    @php
                        $fechaClave = $dia->format('Y-m-d');
                        $items = $eventos[$fechaClave] ?? [];
                    @endphp

                    <div class="fi-cal-cell {{ $dia->isWeekend() ? 'weekend' : '' }}">
                        <div class="fi-cal-day">
                            <span class="d">{{ $dia->format('d') }}</span>
                            <span class="m">{{ $dia->translatedFormat('F') }}</span>
                        </div>

                        <div class="fi-cal-items">
                            @forelse ($items as $evento)
                                <div class="fi-cal-item">
                                    <div><strong>Tipo:</strong> {{ $evento['tipo'] }}</div>
                                    <div><strong>Horas laborables:</strong> {{ number_format($evento['horas'], 2, ',', '') }} h</div>
                                    <div><strong>Horas trabajadas:</strong> {{ number_format($evento['horas_trabajadas'], 2, ',', '') }} h</div>
                                    <div><strong>Horas extras:</strong> {{ number_format($evento['horas_extras'], 2, ',', '') }} h</div>
                                    <div><strong>Tiempo descanso:</strong> {{ number_format($evento['tiempo_descanso'], 2, ',', '') }} h</div>
                                    <div><strong>Horas reales:</strong> {{ number_format($evento['horas_reales'], 2, ',', '') }} h</div>
                                    <div><strong>Vacaciones:</strong> {{ $evento['vacaciones'] }}</div>
                                    <div><strong>Resultado:</strong> {{ $evento['resultado'] }}</div>
                                    <div><strong>Matrícula:</strong>
                                        {{ empty($evento['matricula']) || $evento['matricula'] == 0 ? __('ui.no_matricula_short') : $evento['matricula'] }}
                                    </div>
                                </div>
                            @empty
                                <div class="muted">—</div>
                            @endforelse
                        </div>
                    </div>
                @endforeach
            </div>
        @endforeach
    </div>
</x-filament::section>
