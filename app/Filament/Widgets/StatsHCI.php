<?php

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use App\Models\CatAplicativo;
use Illuminate\Support\Facades\DB;
use Filament\Widgets\Concerns\InteractsWithPageFilters;

class StatsHCI extends BaseWidget
{
    use InteractsWithPageFilters;

    protected static ?int $sort = 2;

    protected function getStats(): array
    {
        $pruebaId = $this->filters['prueba_id'] ?? null;
        $aplicativos = CatAplicativo::orderBy('id')->take(2)->get();

        if ($aplicativos->isEmpty()) {
            return [
                Stat::make('Comparativa por Aplicativo', 'Sin datos')
                    ->description('Registre aplicativos y sesiones para comparar')
                    ->color('gray'),
            ];
        }

        $stats = [];
        $erroresApps = [];

        foreach ($aplicativos as $index => $app) {
            $query = DB::table('observaciones')
                ->join('sesiones', 'observaciones.sesion_id', '=', 'sesiones.id')
                ->where('sesiones.aplicativo_id', $app->id);

            if ($pruebaId) {
                $query->where('sesiones.prueba_id', $pruebaId);
            }

            $errores = (int) $query->sum('errores');
            $erroresApps[] = $errores;

            $stats[] = Stat::make("Errores en {$app->nombre}", $errores)
                ->description('Clics erróneos y retrocesos registrados')
                ->descriptionIcon($index === 0 ? 'heroicon-m-exclamation-circle' : 'heroicon-m-shield-check')
                ->color($errores > 5 ? 'danger' : ($errores > 0 ? 'warning' : 'success'));
        }

        if (count($erroresApps) === 2) {
            $stats[] = Stat::make('Brecha de Eficiencia', abs($erroresApps[0] - $erroresApps[1]) . ' errores')
                ->description('Diferencia comparativa entre aplicativos')
                ->descriptionIcon('heroicon-m-scale')
                ->color('info');
        }

        return $stats;
    }
}