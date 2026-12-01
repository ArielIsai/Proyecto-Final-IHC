<?php

namespace Tests\Feature;

use App\Filament\Pages\AsistenteSprintBacklog;
use App\Filament\Widgets\AIBacklogQuickAccess;
use App\Filament\Widgets\ComparativaTareasChart;
use App\Filament\Widgets\DashboardStatsOverview;
use App\Filament\Widgets\EstadisticasPorAplicativo;
use App\Filament\Widgets\HallazgosPorSeveridadChart;
use App\Filament\Widgets\ResultadosParticipantesWidget;
use App\Filament\Widgets\StatsHCI;
use App\Filament\Widgets\TasaExitoChart;
use App\Models\CatAplicativo;
use App\Models\CatMetodo;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class FilamentHciTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeder_populates_hci_data_and_catalogs_without_timestamps_error(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->assertDatabaseHas('users', ['email' => 'admin@hcilab.edu.ec']);
        $this->assertDatabaseHas('cat_aplicativos', ['nombre' => 'Cooperativa JEP']);
        $this->assertDatabaseHas('cat_aplicativos', ['nombre' => 'Cooperativa Maquita']);

        $metodo = CatMetodo::create(['nombre' => 'Método Test HCI']);
        $this->assertDatabaseHas('cat_metodos', ['id' => $metodo->id, 'nombre' => 'Método Test HCI']);

        $app = CatAplicativo::create(['nombre' => 'App Test', 'url' => 'https://example.test']);
        $this->assertDatabaseHas('cat_aplicativos', ['id' => $app->id, 'url' => 'https://example.test']);
    }

    public function test_authenticated_user_can_render_filament_dashboard_and_resources(): void
    {
        $this->seed(DatabaseSeeder::class);
        $user = User::where('email', 'admin@hcilab.edu.ec')->firstOrFail();

        $this->actingAs($user)
            ->get('/admin')
            ->assertOk()
            ->assertSee('UXLab 360');

        $this->actingAs($user)
            ->get('/admin/asistente-sprint-backlog')
            ->assertOk()
            ->assertSee('Generar Backlog Global con IA');

        foreach ([
            '/admin/prueba-usabilidads',
            '/admin/tareas',
            '/admin/participantes',
            '/admin/sesions',
            '/admin/observacions',
            '/admin/hallazgos',
        ] as $ruta) {
            $this->actingAs($user)->get($ruta)->assertOk();
        }

        // Verificar renderizado Livewire de widgets clave y página de Asistente IA
        $this->actingAs($user);

        Livewire::test(ResultadosParticipantesWidget::class)
            ->assertOk()
            ->assertSee('Matriz de Resultados por Participante')
            ->assertSee('P1');

        Livewire::test(DashboardStatsOverview::class)->assertOk();
        Livewire::test(StatsHCI::class)->assertOk();
        Livewire::test(EstadisticasPorAplicativo::class)->assertOk();
        Livewire::test(ComparativaTareasChart::class)->assertOk();
        Livewire::test(TasaExitoChart::class)->assertOk();
        Livewire::test(HallazgosPorSeveridadChart::class)->assertOk();
        Livewire::test(AIBacklogQuickAccess::class)->assertOk();
        Livewire::test(AsistenteSprintBacklog::class)->assertOk();
    }
}
