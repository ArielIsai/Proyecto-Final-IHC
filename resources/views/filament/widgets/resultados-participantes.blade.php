<x-filament-widgets::widget>
    <x-filament::section>
        <x-slot name="heading">
            Matriz de Resultados por Participante
            @if(!empty($nombrePrueba))
                <span class="ml-2 inline-flex items-center rounded-md bg-indigo-50 px-2.5 py-0.5 text-xs font-medium text-indigo-700 dark:bg-indigo-950/60 dark:text-indigo-300">
                    {{ $nombrePrueba }}
                </span>
            @endif
        </x-slot>

        @if(!$hayProyecto)
            <div class="py-6 text-center text-sm text-slate-500 dark:text-slate-400">
                No existen planes de prueba registrados aún. Crea un plan de prueba para visualizar la matriz de resultados.
            </div>
        @elseif($participantes->isEmpty() || $tareas->isEmpty())
            <div class="py-6 text-center text-sm text-slate-500 dark:text-slate-400">
                Este plan de prueba aún no tiene participantes o tareas registradas para comparar.
            </div>
        @else
            {{-- Heurística #6 (Reconocimiento antes que recuerdo) + Accesibilidad WCAG (Color + Texto/Símbolo) --}}
            <div class="mb-4 flex flex-wrap items-center gap-3 text-xs text-slate-600 dark:text-slate-300">
                <span class="font-semibold">Leyenda:</span>
                <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-2.5 py-1 font-medium text-emerald-800 dark:bg-emerald-950/50 dark:text-emerald-300">
                    ● Sin ayuda
                </span>
                <span class="inline-flex items-center gap-1.5 rounded-full bg-amber-50 px-2.5 py-1 font-medium text-amber-800 dark:bg-amber-950/50 dark:text-amber-300">
                    ◐ Con ayuda
                </span>
                <span class="inline-flex items-center gap-1.5 rounded-full bg-rose-50 px-2.5 py-1 font-medium text-rose-800 dark:bg-rose-950/50 dark:text-rose-300">
                    ✕ No completó
                </span>
                <span class="inline-flex items-center gap-1.5 rounded-full bg-slate-100 px-2.5 py-1 font-medium text-slate-700 dark:bg-slate-800 dark:text-slate-300">
                    — Sin evaluar
                </span>
            </div>

            <div class="overflow-x-auto rounded-lg border border-slate-200 dark:border-slate-800">
                <table class="w-full border-collapse text-left text-sm">
                    <thead>
                        <tr class="border-b border-slate-200 bg-slate-50 dark:border-slate-800 dark:bg-slate-900/60">
                            <th class="px-4 py-3 text-xs font-bold uppercase tracking-wider text-slate-600 dark:text-slate-300">Participante</th>
                            @foreach($tareas as $tarea)
                                <th class="px-4 py-3 text-center text-xs font-bold uppercase tracking-wider text-slate-600 dark:text-slate-300" title="{{ $tarea->nombre ?: $tarea->escenario }}">
                                    {{ $tarea->codigo }}
                                </th>
                            @endforeach
                            <th class="px-4 py-3 text-center text-xs font-bold uppercase tracking-wider text-slate-600 dark:text-slate-300">Tasa de Éxito</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 dark:divide-slate-800">
                        @foreach($participantes as $participante)
                            <tr class="transition-colors hover:bg-slate-50/80 dark:hover:bg-slate-800/40">
                                <td class="px-4 py-3 font-semibold text-slate-900 dark:text-slate-100">
                                    {{ $participante->codigo }}
                                    <span class="block text-xs font-normal text-slate-500 dark:text-slate-400">{{ $participante->perfil }}</span>
                                </td>

                                @foreach($tareas as $tarea)
                                    @php
                                        $resultado = $resultados[$participante->id][$tarea->id] ?? null;
                                        if ($resultado === 'Sí, sin ayuda') {
                                            $badgeClass = 'bg-emerald-100 text-emerald-800 dark:bg-emerald-950/60 dark:text-emerald-300';
                                            $simbolo = '✓ Logrado';
                                        } elseif (in_array($resultado, ['Sí, con poca ayuda', 'Sí, con mucha ayuda'], true)) {
                                            $badgeClass = 'bg-amber-100 text-amber-800 dark:bg-amber-950/60 dark:text-amber-300';
                                            $simbolo = '◐ Ayuda';
                                        } elseif ($resultado === 'No completó') {
                                            $badgeClass = 'bg-rose-100 text-rose-800 dark:bg-rose-950/60 dark:text-rose-300';
                                            $simbolo = '✕ Falló';
                                        } else {
                                            $badgeClass = 'bg-slate-100 text-slate-500 dark:bg-slate-800 dark:text-slate-400';
                                            $simbolo = '—';
                                        }
                                    @endphp
                                    <td class="px-4 py-3 text-center" title="{{ $resultado ?? 'No evaluado' }}">
                                        <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $badgeClass }}">
                                            {{ $simbolo }}
                                        </span>
                                    </td>
                                @endforeach

                                <td class="px-4 py-3">
                                    @php
                                        $porcentaje = $porcentajeExito[$participante->id] ?? 0;
                                        $textColor = $porcentaje >= 75 ? 'text-emerald-600 dark:text-emerald-400' : ($porcentaje >= 50 ? 'text-amber-600 dark:text-amber-400' : 'text-rose-600 dark:text-rose-400');
                                        $barColor = $porcentaje >= 75 ? '#059669' : ($porcentaje >= 50 ? '#d97706' : '#e11d48');
                                    @endphp
                                    <div class="flex items-center justify-center gap-2">
                                        <div class="h-2 w-20 overflow-hidden rounded-full bg-slate-200 dark:bg-slate-700" aria-hidden="true">
                                            <div class="h-full rounded-full" style="width: {{ $porcentaje }}%; background-color: {{ $barColor }};"></div>
                                        </div>
                                        <span class="tabular-nums text-xs font-bold {{ $textColor }}">{{ $porcentaje }}%</span>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </x-filament::section>
</x-filament-widgets::widget>
