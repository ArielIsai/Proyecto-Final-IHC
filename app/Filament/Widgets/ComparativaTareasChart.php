<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;
use App\Models\CatAplicativo;
use App\Models\Tarea;
use Filament\Widgets\Concerns\InteractsWithPageFilters;

class ComparativaTareasChart extends ChartWidget
{
    use InteractsWithPageFilters;

    protected ?string $heading = 'Eficiencia: Errores por Tarea y Aplicativo';
    protected static ?int $sort = 3;

    protected function getData(): array
    {
        $pruebaId = $this->filters['prueba_id'] ?? null;

        $tareasQuery = Tarea::orderBy('id');
        if ($pruebaId) {
            $tareasQuery->where('prueba_id', $pruebaId);
        }
        $tareas = $tareasQuery->get();
        $labels = $tareas->pluck('codigo')->toArray();
        $tareaIds = $tareas->pluck('id')->toArray();

        $aplicativos = CatAplicativo::orderBy('id')->get();
        $palette = [
            ['bg' => '#2563eb', 'border' => '#1d4ed8'],
            ['bg' => '#059669', 'border' => '#047857'],
            ['bg' => '#7c3aed', 'border' => '#6d28d9'],
            ['bg' => '#0284c7', 'border' => '#0369a1'],
        ];

        $datasets = [];
        foreach ($aplicativos as $idx => $app) {
            $query = DB::table('observaciones')
                ->join('sesiones', 'observaciones.sesion_id', '=', 'sesiones.id')
                ->where('sesiones.aplicativo_id', $app->id)
                ->groupBy('sesiones.tarea_id')
                ->select('sesiones.tarea_id', DB::raw('SUM(observaciones.errores) as total_errores'));

            if ($pruebaId) {
                $query->where('sesiones.prueba_id', $pruebaId);
            }

            $raw = $query->pluck('total_errores', 'tarea_id')->toArray();
            $data = [];
            foreach ($tareaIds as $id) {
                $data[] = (int) ($raw[$id] ?? 0);
            }

            $c = $palette[$idx % count($palette)];
            $datasets[] = [
                'label' => $app->nombre,
                'data' => $data,
                'backgroundColor' => $c['bg'],
                'borderColor' => $c['border'],
            ];
        }

        return [
            'datasets' => $datasets,
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }

    protected function getOptions(): array
    {
        return [
            'plugins' => [
                'legend' => [
                    'display' => true,
                ],
            ],
            'scales' => [
                'y' => [
                    'beginAtZero' => true,
                    'title' => [
                        'display' => true,
                        'text' => 'Cantidad de Errores',
                    ],
                ],
                'x' => [
                    'title' => [
                        'display' => true,
                        'text' => 'Tareas del Plan',
                    ],
                ],
            ],
        ];
    }
}