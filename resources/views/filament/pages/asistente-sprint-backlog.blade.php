<x-filament-panels::page>
    @php
        $hasApp = !empty($this->data['aplicativo_id']);
        $hasDraft = !empty($backlogContent);
    @endphp

    {{-- Heurística #1 (Visibilidad del estado) & #6 (Reconocimiento antes que recuerdo) --}}
    <div class="hci-stepper" aria-label="Progreso del asistente de Sprint Backlog">
        <div class="hci-step {{ $hasApp ? 'hci-step--done' : 'hci-step--active' }}">
            <span class="hci-step-num">{{ $hasApp ? '✓' : '1' }}</span>
            <div>
                <div class="text-xs font-semibold uppercase tracking-wider opacity-70">Paso 1</div>
                <div class="text-sm font-bold">Elegir aplicativo o historial</div>
            </div>
        </div>
        <div class="hci-step {{ $hasDraft ? 'hci-step--done' : ($hasApp ? 'hci-step--active' : '') }}">
            <span class="hci-step-num">{{ $hasDraft ? '✓' : '2' }}</span>
            <div>
                <div class="text-xs font-semibold uppercase tracking-wider opacity-70">Paso 2</div>
                <div class="text-sm font-bold">Generar y editar con IA</div>
            </div>
        </div>
        <div class="hci-step {{ $hasDraft ? 'hci-step--active' : '' }}">
            <span class="hci-step-num">3</span>
            <div>
                <div class="text-xs font-semibold uppercase tracking-wider opacity-70">Paso 3</div>
                <div class="text-sm font-bold">Guardar, exportar o sincronizar</div>
            </div>
        </div>
    </div>

    <x-filament::section
        heading="Configuración del Sprint Backlog"
        description="Selecciona el aplicativo analizado para consolidar hallazgos de usabilidad, o recupera una versión previa guardada."
    >
        @if($feedbackMessage)
            {{-- Heurística #9: Ayuda a reconocer, diagnosticar y recuperarse de errores --}}
            <div role="status" class="mb-5 flex items-start gap-3 rounded-xl border-l-4 px-4 py-3 text-sm
                @if($feedbackType === 'success') border-emerald-600 bg-emerald-50 text-emerald-900 dark:bg-emerald-950/40 dark:text-emerald-200
                @elseif($feedbackType === 'warning') border-amber-500 bg-amber-50 text-amber-900 dark:bg-amber-950/40 dark:text-amber-200
                @elseif($feedbackType === 'danger') border-rose-600 bg-rose-50 text-rose-900 dark:bg-rose-950/40 dark:text-rose-200
                @else border-sky-600 bg-sky-50 text-sky-900 dark:bg-sky-950/40 dark:text-sky-200 @endif">
                <span class="font-semibold">{{ $feedbackMessage }}</span>
            </div>
        @endif

        <form wire:submit="generate">
            <div class="mb-6">
                {{ $this->form }}
            </div>

            <div class="flex flex-wrap items-center justify-between gap-3 pt-2">
                <p class="text-xs text-slate-500 dark:text-slate-400">
                    El borrador generado es editable antes de guardarse o publicarse (control humano en el bucle).
                </p>

                {{-- Color primario Índigo para la acción principal (Psicología del Color HCI) --}}
                <x-filament::button
                    type="submit"
                    color="primary"
                    icon="heroicon-m-sparkles"
                    wire:loading.attr="disabled"
                    wire:target="generate"
                >
                    <span wire:loading.remove wire:target="generate">Generar Backlog Global con IA</span>
                    <span wire:loading wire:target="generate">Analizando hallazgos con IA...</span>
                </x-filament::button>
            </div>
        </form>
    </x-filament::section>

    @if($backlogContent)
        <x-filament::section
            class="mt-6"
            heading="Borrador del Sprint Backlog"
            description="Revisa, edita o exporta el resultado. Cada color identifica el tipo de acción."
        >
            {{-- Agrupación por Ley de Proximidad y Semántica de Color HCI --}}
            <div class="mb-5 flex flex-wrap items-center justify-between gap-3 rounded-xl border border-slate-200 bg-slate-50 p-3 dark:border-slate-800 dark:bg-slate-900/60">
                <div class="flex flex-wrap gap-2">
                    {{-- Verde (Success): Guardar / Confirmar persistencia --}}
                    <x-filament::button
                        color="success"
                        icon="heroicon-m-cloud-arrow-up"
                        wire:click="saveHistory"
                        size="sm"
                    >
                        Guardar en Historial
                    </x-filament::button>

                    {{-- Azul Cielo (Info): Inspección sin efectos secundarios --}}
                    <x-filament::button
                        color="info"
                        icon="{{ $showPreview ? 'heroicon-m-pencil-square' : 'heroicon-m-eye' }}"
                        wire:click="togglePreview"
                        size="sm"
                    >
                        {{ $showPreview ? 'Volver al Editor' : 'Vista Previa PDF' }}
                    </x-filament::button>

                    {{-- Primario (Indigo): Sincronización externa --}}
                    <x-filament::button
                        color="primary"
                        outlined
                        icon="heroicon-m-rocket-launch"
                        wire:click="publishToMonday"
                        size="sm"
                    >
                        Publicar en Monday.com
                    </x-filament::button>
                </div>

                <div class="flex flex-wrap gap-2">
                    {{-- Neutro (Gray): Descargas seguras (nunca rojo destructivo) --}}
                    <x-filament::button
                        color="gray"
                        outlined
                        icon="heroicon-m-document-arrow-down"
                        wire:click="exportMd"
                        size="sm"
                    >
                        Descargar .MD
                    </x-filament::button>

                    <x-filament::button
                        color="info"
                        outlined
                        icon="heroicon-m-document-text"
                        wire:click="exportPdf"
                        size="sm"
                    >
                        Descargar .PDF
                    </x-filament::button>
                </div>
            </div>

            @if($showPreview)
                <div class="mt-4 overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm dark:border-slate-700" style="height: 800px;">
                    <iframe
                        title="Vista previa del Sprint Backlog en PDF"
                        src="data:application/pdf;base64,{{ base64_encode(Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.sprint-backlog', [
                            'content' => Illuminate\Support\Str::markdown($this->getCurrentBacklogContent()),
                            'aplicativo' => App\Models\CatAplicativo::find($this->data['aplicativo_id'])?->nombre
                        ])->output()) }}"
                        width="100%"
                        height="100%"
                        style="border: none;"
                    ></iframe>
                </div>
            @else
                {{ $this->backlogForm }}
            @endif
        </x-filament::section>
    @endif
</x-filament-panels::page>
