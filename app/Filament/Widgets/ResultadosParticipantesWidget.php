<?php

namespace App\Filament\Widgets;

use App\Models\Observacion;
use App\Models\Participante;
use App\Models\PruebaUsabilidad;
use App\Models\Tarea;
use Filament\Widgets\Concerns\InteractsWithPageFilters;
use Filament\Widgets\Widget;

class ResultadosParticipantesWidget extends Widget
{
    use InteractsWithPageFilters;

    protected string $view = 'filament.widgets.resultados-participantes';
    protected static ?int $sort = 5;
    protected int | string | array $columnSpan = 'full';

    protected function getViewData(): array
    {
        $pruebaId = $this->filters['prueba_id'] ?? null;
        $pruebaActual = $pruebaId
            ? PruebaUsabilidad::find($pruebaId)
            : PruebaUsabilidad::orderBy('id')->first();

        if (!$pruebaActual) {
            return [
                'tareas' => collect(),
                'participantes' => collect(),
                'resultados' => [],
                'porcentajeExito' => [],
                'hayProyecto' => false,
                'nombrePrueba' => null,
            ];
        }

        $tareas = Tarea::where('prueba_id', $pruebaActual->id)->orderBy('id')->get();
        $participantes = Participante::where('prueba_id', $pruebaActual->id)->orderBy('id')->get();

        $observaciones = Observacion::whereHas('sesion', function ($query) use ($pruebaActual) {
            $query->where('prueba_id', $pruebaActual->id);
        })->with('sesion')->get();

        $resultados = [];
        $exitosPorParticipante = [];

        foreach ($observaciones as $obs) {
            if (!$obs->sesion) {
                continue;
            }
            $pId = $obs->sesion->participante_id;
            $tId = $obs->sesion->tarea_id;

            $resultados[$pId][$tId] = $obs->exito;

            if (!isset($exitosPorParticipante[$pId])) {
                $exitosPorParticipante[$pId] = ['completadas' => 0, 'total' => 0];
            }

            $exitosPorParticipante[$pId]['total']++;
            if ($obs->exito !== 'No completó') {
                $exitosPorParticipante[$pId]['completadas']++;
            }
        }

        $porcentajeExito = [];
        foreach ($exitosPorParticipante as $pId => $datos) {
            $porcentajeExito[$pId] = $datos['total'] > 0
                ? round(($datos['completadas'] / $datos['total']) * 100)
                : 0;
        }

        return [
            'tareas' => $tareas,
            'participantes' => $participantes,
            'resultados' => $resultados,
            'porcentajeExito' => $porcentajeExito,
            'hayProyecto' => true,
            'nombrePrueba' => $pruebaActual->nombre,
        ];
    }
}
