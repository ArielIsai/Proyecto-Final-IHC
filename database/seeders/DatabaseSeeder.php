<?php

namespace Database\Seeders;

use App\Models\CatAplicativo;
use App\Models\CatEstadoHallazgo;
use App\Models\CatEstadoPrueba;
use App\Models\CatMetodo;
use App\Models\CatPrioridad;
use App\Models\CatSeveridad;
use App\Models\Hallazgo;
use App\Models\Observacion;
use App\Models\Participante;
use App\Models\PruebaUsabilidad;
use App\Models\Sesion;
use App\Models\SprintBacklogHistory;
use App\Models\Tarea;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database with realistic HCI data (Nov - Dec 2026).
     */
    public function run(): void
    {
        // 1. Usuarios iniciales (idempotente)
        $admin = User::firstOrCreate(
            ['email' => 'admin@hcilab.edu.ec'],
            [
                'name' => 'Administrador HCI',
                'password' => Hash::make('admin123'),
                'email_verified_at' => now(),
            ]
        );

        User::firstOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Investigador UX',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );

        // 2. Catálogos Base
        $metodos = ['Pensamiento en voz alta (Think-Aloud)', 'Prueba de usabilidad moderada', 'Evaluación heurística', 'Prueba comparativa A/B'];
        foreach ($metodos as $nombre) {
            CatMetodo::firstOrCreate(['nombre' => $nombre]);
        }

        $estadosPrueba = ['Planificada', 'En curso', 'Completada', 'Cancelada'];
        foreach ($estadosPrueba as $nombre) {
            CatEstadoPrueba::firstOrCreate(['nombre' => $nombre]);
        }

        $jep = CatAplicativo::firstOrCreate(
            ['nombre' => 'Cooperativa JEP'],
            ['url' => 'https://www.coopjep.fin.ec']
        );
        $maquita = CatAplicativo::firstOrCreate(
            ['nombre' => 'Cooperativa Maquita'],
            ['url' => 'https://www.cooperativamaquita.fin.ec']
        );

        $severidades = ['Baja', 'Media', 'Alta', 'Crítica'];
        foreach ($severidades as $nombre) {
            CatSeveridad::firstOrCreate(['nombre' => $nombre]);
        }

        $prioridades = ['Baja', 'Media', 'Alta'];
        foreach ($prioridades as $nombre) {
            CatPrioridad::firstOrCreate(['nombre' => $nombre]);
        }

        $estadosHallazgo = ['Identificado', 'En análisis', 'Planificado en Sprint', 'Solucionado'];
        foreach ($estadosHallazgo as $nombre) {
            CatEstadoHallazgo::firstOrCreate(['nombre' => $nombre]);
        }

        // 3. Plan de Prueba de Usabilidad (Noviembre - Diciembre 2026)
        $metodo = CatMetodo::where('nombre', 'Prueba comparativa A/B')->first() ?? CatMetodo::first();
        $estadoCompletada = CatEstadoPrueba::where('nombre', 'Completada')->first() ?? CatEstadoPrueba::first();
        $estadoEnCurso = CatEstadoPrueba::where('nombre', 'En curso')->first() ?? $estadoCompletada;

        $prueba = PruebaUsabilidad::firstOrCreate(
            ['nombre' => 'Evaluación Comparativa UX: Cooperativa JEP vs Maquita'],
            [
                'user_id' => $admin->id,
                'metodo_id' => $metodo->id,
                'estado_id' => $estadoCompletada->id,
                'producto' => 'Portales Web Cooperativas JEP & Maquita',
                'modulo' => 'Simulador de Crédito, Tarifario y Ubicación de Agencias',
                'objetivo' => 'Evaluar eficacia, eficiencia y satisfacción aplicando las 10 heurísticas de Jakob Nielsen en tareas financieras críticas.',
                'perfil_usuarios' => 'Socios y potenciales clientes entre 20 y 55 años con experiencia digital básica-intermedia.',
                'fecha' => '2026-11-28',
                'lugar' => 'Laboratorio IHC - Universidad Técnica de Ambato',
                'duracion' => '25-35 min por participante',
            ]
        );

        PruebaUsabilidad::firstOrCreate(
            ['nombre' => 'Auditoría Heurística Portal Transaccional (Dic 2026)'],
            [
                'user_id' => $admin->id,
                'metodo_id' => CatMetodo::where('nombre', 'Evaluación heurística')->value('id') ?? $metodo->id,
                'estado_id' => $estadoEnCurso->id,
                'producto' => 'Banca Web Cooperativa JEP',
                'modulo' => 'Accesibilidad WCAG 2.1 AA y Prevención de Errores',
                'objetivo' => 'Identificar fricciones de contraste, visibilidad del estado del sistema y claridad de mensajes de error.',
                'perfil_usuarios' => 'Usuarios frecuentes de banca electrónica.',
                'fecha' => '2026-12-01',
                'lugar' => 'Campus Huachi / Remoto',
                'duracion' => '20 min',
            ]
        );

        // 4. Tareas del Plan
        $tareasData = [
            [
                'codigo' => 'T1',
                'nombre' => 'Simulador de Crédito de Consumo',
                'escenario' => 'Calcular la cuota mensual de un crédito de consumo por $5,000 a 24 meses plazo.',
                'resultado_esperado' => 'El usuario ubica el simulador en < 30s y obtiene la tabla de amortización.',
                'metrica_principal' => 'Tiempo (seg) y Tasa de éxito',
                'criterio_exito' => 'Completar sin ayuda en <= 60 segundos',
                'guion_texto' => 'Imagine que necesita financiar $5,000 a 2 años. Encuentre el simulador e indique cuál sería su cuota mensual.',
                'pregunta_seguimiento' => '¿Qué tan clara le resultó la información de tasas y cuotas?',
            ],
            [
                'codigo' => 'T2',
                'nombre' => 'Consulta de Agencias y Horarios',
                'escenario' => 'Encontrar la agencia más cercana en Ambato y verificar su horario de atención sabatino.',
                'resultado_esperado' => 'El usuario filtra por provincia/ciudad y visualiza dirección y horario.',
                'metrica_principal' => 'Clics erróneos y Tiempo',
                'criterio_exito' => '<= 2 errores de navegación',
                'guion_texto' => 'Necesita acercarse el sábado a realizar un trámite presencial en Ambato. Busque qué agencia atiende.',
                'pregunta_seguimiento' => '¿Encontró fácilmente los filtros geográficos?',
            ],
            [
                'codigo' => 'T3',
                'nombre' => 'Requisitos de Apertura de Cuenta',
                'escenario' => 'Localizar los requisitos documentales y monto mínimo para abrir una cuenta de ahorros.',
                'resultado_esperado' => 'El participante enumera al menos 3 requisitos oficiales.',
                'metrica_principal' => 'Eficacia (0-3) y Satisfacción',
                'criterio_exito' => 'Satisfacción >= 4.0 / 5.0',
                'guion_texto' => 'Desea abrir una cuenta de ahorros por primera vez. Encuentre qué documentos debe llevar.',
                'pregunta_seguimiento' => '¿La estructura de menús coincidía con lo que esperaba?',
            ],
        ];

        $tareas = [];
        foreach ($tareasData as $t) {
            $tareas[$t['codigo']] = Tarea::firstOrCreate(
                ['prueba_id' => $prueba->id, 'codigo' => $t['codigo']],
                $t
            );
        }

        // 5. Participantes
        $participantesData = [
            ['codigo' => 'P1', 'perfil' => 'Estudiante universitario', 'experiencia' => 'Alta en web', 'edad' => 22],
            ['codigo' => 'P2', 'perfil' => 'Comerciante independiente', 'experiencia' => 'Media', 'edad' => 38],
            ['codigo' => 'P3', 'perfil' => 'Docente', 'experiencia' => 'Media-Alta', 'edad' => 45],
            ['codigo' => 'P4', 'perfil' => 'Adulto socio', 'experiencia' => 'Baja', 'edad' => 54],
        ];

        $participantes = [];
        foreach ($participantesData as $p) {
            $participantes[$p['codigo']] = Participante::firstOrCreate(
                ['prueba_id' => $prueba->id, 'codigo' => $p['codigo']],
                $p
            );
        }

        // 6. Sesiones y Observaciones (Noviembre - 1 Diciembre 2026)
        $sevBaja = CatSeveridad::where('nombre', 'Baja')->first();
        $sevMedia = CatSeveridad::where('nombre', 'Media')->first();
        $sevAlta = CatSeveridad::where('nombre', 'Alta')->first();
        $sevCritica = CatSeveridad::where('nombre', 'Crítica')->first();

        $sesionesMuestra = [
            // P1..P4 en JEP
            ['P1', 'T1', $jep->id, '2026-11-26 09:15:00', 'Sí, sin ayuda', 3, 4, 4.6, 38, 1, $sevBaja->id, 'Navegación fluida en el menú principal.', 'Etiqueta de tasa nominal poco visible.', 'Resaltar resumen de cuota e interés en tarjeta lateral.'],
            ['P1', 'T2', $jep->id, '2026-11-26 09:25:00', 'Sí, con poca ayuda', 2, 3, 3.8, 64, 3, $sevMedia->id, 'Buscó en el footer antes que en la cabecera.', 'Mapa sin filtro rápido por cantón.', 'Añadir buscador predictivo por ciudad.'],
            ['P2', 'T1', $jep->id, '2026-11-27 10:00:00', 'Sí, sin ayuda', 3, 3, 4.2, 52, 2, $sevMedia->id, 'Duda inicial sobre tipo de crédito.', 'Selector desplegable extenso.', 'Agrupar tipos de crédito con iconos descriptivos.'],
            ['P2', 'T3', $jep->id, '2026-11-27 10:15:00', 'Sí, sin ayuda', 3, 4, 4.5, 41, 0, $sevBaja->id, 'Encontró la sección Productos > Ahorros sin problema.', null, null],
            ['P3', 'T2', $jep->id, '2026-11-28 11:00:00', 'Sí, con poca ayuda', 2, 3, 3.5, 78, 4, $sevAlta->id, 'Retrocedió dos veces en la vista de agencias.', 'Falta indicador de horarios sabatinos visibles.', 'Mostrar badge de "Atiende sábados" en cada tarjeta.'],
            ['P4', 'T1', $jep->id, '2026-12-01 09:30:00', 'No completó', 0, 1, 2.2, 115, 6, $sevCritica->id, 'Se confundió al ingresar el monto con comas/puntos.', 'Sin validación ni máscara monetaria clara.', 'Agregar formato numérico automático y ejemplo visible ($5,000).'],

            // P1..P4 en Maquita
            ['P1', 'T1', $maquita->id, '2026-11-26 14:15:00', 'Sí, sin ayuda', 3, 4, 4.8, 31, 0, $sevBaja->id, 'Simulador muy directo desde el home.', null, null],
            ['P1', 'T2', $maquita->id, '2026-11-26 14:25:00', 'Sí, sin ayuda', 3, 4, 4.4, 39, 1, $sevBaja->id, 'Ubicó la agencia rápidamente.', null, null],
            ['P2', 'T1', $maquita->id, '2026-11-27 15:00:00', 'Sí, sin ayuda', 3, 3, 4.3, 47, 1, $sevBaja->id, 'Clara lectura de cuotas.', null, null],
            ['P3', 'T2', $maquita->id, '2026-11-28 15:30:00', 'Sí, con mucha ayuda', 1, 2, 3.0, 92, 4, $sevAlta->id, 'El enlace de horarios estaba dentro de un PDF descargable.', 'Información crítica oculta en PDF externo.', 'Mostrar horarios en tabla HTML responsiva con buscador.'],
            ['P4', 'T3', $maquita->id, '2026-12-01 10:15:00', 'Sí, con poca ayuda', 2, 2, 3.4, 83, 3, $sevMedia->id, 'Contraste bajo en texto secundario sobre fondo gris.', 'Contraste insuficiente (< 4.5:1) en requisitos.', 'Oscurecer tipografía a #334155 y aumentar tamaño a 16px.'],
        ];

        foreach ($sesionesMuestra as [$pCod, $tCod, $appId, $fecha, $exito, $efic, $eficien, $sat, $seg, $err, $sevId, $com, $prob, $mej]) {
            $sesion = Sesion::firstOrCreate(
                [
                    'participante_id' => $participantes[$pCod]->id,
                    'tarea_id' => $tareas[$tCod]->id,
                    'aplicativo_id' => $appId,
                ],
                [
                    'prueba_id' => $prueba->id,
                    'fecha_sesion' => $fecha,
                    'moderador' => $admin->name,
                ]
            );

            Observacion::firstOrCreate(
                ['sesion_id' => $sesion->id],
                [
                    'severidad_id' => $sevId,
                    'exito' => $exito,
                    'eficacia' => $efic,
                    'eficiencia' => $eficien,
                    'satisfaccion' => $sat,
                    'tiempo_seg' => $seg,
                    'errores' => $err,
                    'comentarios' => $com,
                    'problema_detectado' => $prob,
                    'mejora_propuesta' => $mej,
                ]
            );
        }

        // 7. Hallazgos Consolidados
        $prioAlta = CatPrioridad::where('nombre', 'Alta')->first();
        $prioMedia = CatPrioridad::where('nombre', 'Media')->first();
        $estIdentificado = CatEstadoHallazgo::where('nombre', 'Identificado')->first();
        $estPlanificado = CatEstadoHallazgo::where('nombre', 'Planificado en Sprint')->first();

        $hallazgosData = [
            [
                'problema' => 'Falta máscara de entrada y feedback inmediato en el campo Monto del simulador de crédito',
                'severidad_id' => $sevCritica->id,
                'prioridad_id' => $prioAlta->id,
                'estado_id' => $estPlanificado->id,
                'evidencia' => 'P4 abandonó la tarea T1 tras 6 errores al intentar escribir decimales.',
                'frecuencia' => '2/4 usuarios',
                'recomendacion' => 'Aplicar Heurística #5 (Prevención de errores): formateo automático y validación en tiempo real.',
            ],
            [
                'problema' => 'Horarios de atención sabatina ocultos en documentos PDF descargables',
                'severidad_id' => $sevAlta->id,
                'prioridad_id' => $prioAlta->id,
                'estado_id' => $estIdentificado->id,
                'evidencia' => 'P3 requirió ayuda directa y tardó 92 segundos en T2.',
                'frecuencia' => '3/4 usuarios',
                'recomendacion' => 'Aplicar Heurística #6 (Reconocimiento antes que recuerdo): listar agencias y badges de horario directamente en pantalla.',
            ],
            [
                'problema' => 'Bajo contraste en listados de requisitos de apertura de cuenta',
                'severidad_id' => $sevMedia->id,
                'prioridad_id' => $prioMedia->id,
                'estado_id' => $estIdentificado->id,
                'evidencia' => 'P4 manifestó dificultad visual al leer notas secundarias.',
                'frecuencia' => '1/4 usuarios',
                'recomendacion' => 'Garantizar relación de contraste WCAG AA (>= 4.5:1) y tipografía >= 15px.',
            ],
        ];

        foreach ($hallazgosData as $h) {
            Hallazgo::firstOrCreate(
                ['prueba_id' => $prueba->id, 'problema' => $h['problema']],
                $h
            );
        }

        // 8. Ejemplo en Historial de Sprint Backlog (01/12/2026)
        SprintBacklogHistory::firstOrCreate(
            ['aplicativo_id' => $jep->id, 'version_name' => 'Backlog Inicial 01/12/2026'],
            [
                'content' => "## Sprint Backlog UX - Cooperativa JEP\n\n### US-01: Validación preventiva en Simulador de Crédito\n- **Prioridad:** Crítica | **Story Points:** 5\n- **Criterio de aceptación:** Formateo automático de moneda y mensaje de ayuda claro ante valores fuera de rango.\n\n### US-02: Buscador rápido de agencias con horarios visibles\n- **Prioridad:** Alta | **Story Points:** 3\n- **Criterio de aceptación:** Filtrado por ciudad sin necesidad de abrir PDF externos.",
                'json_data' => [
                    [
                        'type' => 'User Story',
                        'title' => 'Validación preventiva en Simulador de Crédito',
                        'description' => 'Evitar errores de formato decimal e indicar rango permitido en tiempo real.',
                        'priority' => 'Critical',
                        'story_points' => 5,
                        'epic' => 'Prevención de Errores (Nielsen #5)',
                    ],
                    [
                        'type' => 'User Story',
                        'title' => 'Tarjetas de agencias con filtro y horario visible',
                        'description' => 'Mostrar horarios de fin de semana directamente en la interfaz web.',
                        'priority' => 'High',
                        'story_points' => 3,
                        'epic' => 'Reconocimiento y Visibilidad (Nielsen #6)',
                    ],
                ],
                'synthesis' => 'Priorizar US-01 reduce el abandono crítico en tareas financieras clave (de 6 errores a 0).',
            ]
        );
    }
}
