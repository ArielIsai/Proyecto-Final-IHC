<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;
use App\Models\CatAplicativo;
use Filament\Widgets\Concerns\InteractsWithPageFilters;

class TasaExitoChart extends ChartWidget
{
    use InteractsWithPageFilters;

    protected ?string $heading = 'Eficacia: % de Éxito sin Ayuda por Aplicativo';
    protected static ?int $sort = 4;

    protected function getData(): array
    {
        $pruebaId = $this->filters['prueba_id'] ?? null;

        $aplicativos = CatAplicativo::orderBy('id')->get();
        if ($aplicativos->isEmpty()) {
            return [
                'datasets' => [['label' => 'Tasa de Éxito (%)', 'data' => [0], 'backgroundColor' => ['#2563eb']]],
                'labels' => ['Sin aplicativos'],
            ];
        }

        $palette = ['#2563eb', '#059669', '#7c3aed', '#0284c7', '#d97706'];
        $labels = [];
        $exitos = [];
        $colors = [];

        foreach ($aplicativos as $index => $app) {
            $queryTotal = DB::table('observaciones')
                ->join('sesiones', 'observaciones.sesion_id', '=', 'sesiones.id')
                ->where('sesiones.aplicativo_id', $app->id);

            if ($pruebaId) {
                $queryTotal->where('sesiones.prueba_id', $pruebaId);
            }

            $total = $queryTotal->count();

            $queryCompletas = DB::table('observaciones')
                ->join('sesiones', 'observaciones.sesion_id', '=', 'sesiones.id')
                ->where('sesiones.aplicativo_id', $app->id)
                ->where('exito', 'Sí, sin ayuda');

            if ($pruebaId) {
                $queryCompletas->where('sesiones.prueba_id', $pruebaId);
            }

            $completas = $queryCompletas->count();

            $labels[] = $app->nombre;
            $exitos[] = $total > 0 ? round(($completas / $total) * 100, 2) : 0;
            $colors[] = $palette[$index % count($palette)];
        }

        return [
            'datasets' => [
                [
                    'label' => 'Tasa de Éxito (%)',
                    'data' => $exitos,
                    'backgroundColor' => $colors,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'polarArea';
    }

    protected function getOptions(): array
    {
        return [
            'scales' => [
                'r' => [
                    'beginAtZero' => true,
                    'suggestedMax' => 100,
                ],
            ],
        ];
    }
}