<?php

namespace App\Filament\Widgets;

use Filament\Widgets\TableWidget as BaseWidget;
use Filament\Tables;
use Filament\Tables\Table;
use App\Models\PruebaUsabilidad;
use Filament\Actions\Action;
use Filament\Forms\Components\MarkdownEditor;
use App\Ai\Agents\SprintPlanner;
use Barryvdh\DomPDF\Facade\Pdf;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Support\Str;

class AIBacklogQuickAccess extends BaseWidget
{
    protected static ?string $heading = 'Generación de Backlog con IA (Acceso Rápido)';
    
    protected static ?int $sort = 5; 

    protected int | string | array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                PruebaUsabilidad::query()->with('estado')->latest()->limit(5)
            )
            ->columns([
                TextColumn::make('producto')
                    ->label('Producto')
                    ->searchable()
                    ->weight('semibold'),
                TextColumn::make('nombre')
                    ->label('Nombre de la Prueba')
                    ->description(fn (PruebaUsabilidad $record): string => $record->modulo ?? ''),
                TextColumn::make('fecha')
                    ->label('Fecha')
                    ->date('d/m/Y'),
                TextColumn::make('estado.nombre')
                    ->label('Estado')
                    ->badge()
                    ->color(fn (?string $state): string => match ($state) {
                        'Planificada' => 'info',
                        'En curso' => 'warning',
                        'Completada' => 'success',
                        'Cancelada' => 'danger',
                        default => 'gray',
                    }),
            ])
            ->recordActions([
                Action::make('generateSprintBacklog')
                    ->label('Generar Backlog')
                    ->icon('heroicon-o-sparkles')
                    ->color('primary')
                    ->modalHeading('Borrador de Sprint Backlog Asistido por IA')
                    ->modalDescription('Analizando Plan, Tareas y Hallazgos registrados...')
                    ->modalSubmitAction(false)
                    ->modalCancelAction(false)
                    ->form([
                        MarkdownEditor::make('backlog_content')
                            ->label('Propuesta de Backlog')
                            ->required()
                            ->columnSpanFull(),
                    ])
                    ->fillForm(fn ($record, SprintPlanner $agent) => [
                        'backlog_content' => $agent->generateDraft($record),
                    ])
                    ->extraModalFooterActions([
                        Action::make('exportMd')
                            ->label('Descargar .MD')
                            ->color('gray')
                            ->icon('heroicon-o-document-arrow-down')
                            ->action(function (array $data, $record) {
                                return response()->streamDownload(function () use ($data) {
                                    echo $data['backlog_content'] ?? '';
                                }, "Sprint-Backlog-{$record->id}.md");
                            }),
                        Action::make('exportPdf')
                            ->label('Descargar .PDF')
                            ->color('info')
                            ->icon('heroicon-o-document-text')
                            ->action(function (array $data, $record) {
                                $htmlContent = Str::markdown(mb_convert_encoding((string) ($data['backlog_content'] ?? ''), 'UTF-8', 'UTF-8'));
                                $pdf = Pdf::loadView('pdf.sprint-backlog', [
                                    'content' => $htmlContent,
                                    'aplicativo' => $record->producto,
                                ]);

                                return response()->streamDownload(function () use ($pdf) {
                                    echo $pdf->output();
                                }, "Sprint-Backlog-{$record->id}.pdf", [
                                    'Content-Type' => 'application/pdf',
                                ]);
                            }),
                    ]),
            ]);
    }
}
