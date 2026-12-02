# UXLab 360 — Plataforma de Evaluación de Usabilidad (HCI / IHC)

Sistema web desarrollado con **Laravel 13**, **Filament v4**, **SQLite** y **Asistente de Sprint Backlog con IA**, diseñado bajo principios de **Interacción Humano-Computador (IHC)**, las **10 Heurísticas de Usabilidad de Jakob Nielsen**, **Psicología del Color** y accesibilidad **WCAG 2.1 AA**.

---

## Características Principales

- **Gestión de Catálogos:** Aplicativos bajo prueba, métodos de evaluación, estados, niveles de severidad y prioridades de atención.
- **Planificación y Ejecución UX:** Registro de planes de prueba, tareas con criterios de éxito, participantes, sesiones de evaluación y observaciones métricas (eficacia `0–3`, eficiencia `1–4`, escala Likert `1.0–5.0`, tiempo en segundos y conteo de errores).
- **Análisis en Tiempo Real (Dashboard):**
  - Tarjetas KPI generales y comparativa directa entre aplicativos (`DashboardStatsOverview`, `StatsHCI`).
  - Gráficos interactivos de rendimiento, errores por tarea, tasa de éxito (`%`) y severidad de hallazgos (`EstadisticasPorAplicativo`, `ComparativaTareasChart`, `TasaExitoChart`, `HallazgosPorSeveridadChart`).
  - Matriz visual de resultados por participante con badges accesibles y barra de progreso (`ResultadosParticipantesWidget`).
- **Asistente de Sprint Backlog con IA:** Consolida planes, tareas y hallazgos mediante `App\Ai\Agents\SprintPlanner` (Google Gemini) para generar Historias de Usuario, Tareas Técnicas, Story Points y Síntesis Estratégica con guardado en historial, vista previa/exportación **PDF** (`barryvdh/laravel-dompdf`), exportación **Markdown (`.md`)** y sincronización opcional con **Monday.com**.
- **Guía Interactiva del Sistema:** Incluye documentación HTML autónoma con caso práctico real paso a paso en `guia-sistema-uxlab360.html` (y `/guia-sistema.html` en el servidor).

---

## Principios HCI / Nielsen Aplicados en la Interfaz

1. **Semántica estricta de color:**
   - **Índigo (`primary`):** Acción principal, foco y navegación activa.
   - **Esmeralda (`success`):** Guardado persistente y tareas logradas sin ayuda.
   - **Azul Cielo (`info`):** Inspección, vista previa y exportación PDF.
   - **Ámbar (`warning`):** Tareas completadas con ayuda, estados en curso y severidad media.
   - **Carmesí (`danger`):** Acciones destructivas (`Borrar`), fallos y severidad alta/crítica.
   - **Pizarra (`gray`):** Acciones neutras (`Cancelar`) y descarga `.md`.
2. **Visibilidad del estado y reconocimiento antes que recuerdo:** Stepper visual de 3 pasos en el Asistente IA, leyenda accesible en la matriz de participantes, tarjetas de credenciales demo en login y breadcrumbs activos.
3. **Prevención de errores:** Validaciones numéricas (`minValue`/`maxValue`), guías de escala por campo y protección contra duplicación de sesiones (`participante_id + tarea_id + aplicativo_id`).
4. **Accesibilidad y Ley de Fitts:** Botones cómodos (`min-height: 2.375rem`), indicadores de foco `:focus-visible`, soporte completo de modo claro/oscuro (`public/css/hci-theme.css`) y widget de accesibilidad **UserWay**.

---

## Requisitos del Entorno

- **PHP ≥ 8.3** (probado en **PHP 8.5.10**) con extensiones: `pdo_sqlite`, `sqlite3`, `mbstring`, `intl`, `openssl`, `fileinfo`, `curl`.
- **Composer**
- **Node.js & npm** (para compilar assets frontend con Vite)

> **Nota para usuarios de XAMPP en Windows:** XAMPP suele incluir PHP 8.2 con `;extension=intl` comentada en `php.ini`. Filament v4 requiere PHP ≥ 8.3 y `ext-intl` habilitada para sus tablas paginadas. Este repositorio incluye `iniciar-servidor.bat` preconfigurado para arrancar con `C:\php\php.exe` y todas las extensiones necesarias.

---

## Instalación y Puesta en Marcha

1. **Clonar e instalar dependencias:**
   ```bash
   git clone https://github.com/ArielIsai/Proyecto-Final-IHC.git
   cd Proyecto-Final-IHC
   composer install
   npm install
   npm run build
   ```

2. **Configurar variables de entorno:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Asegúrate de tener configurado SQLite en `.env`:
   ```env
   DB_CONNECTION=sqlite
   SESSION_DRIVER=database
   APP_LOCALE=es
   ```
   *(Opcional para módulos externos)*:
   ```env
   GEMINI_API_KEY=tu_clave_gemini
   MONDAY_API_TOKEN=tu_token_monday
   MONDAY_BOARD_ID=tu_board_id
   ```

3. **Ejecutar migraciones y datos de prueba (Noviembre – Diciembre 2026):**
   ```bash
   php artisan migrate:fresh --seed
   ```

4. **Iniciar el servidor local:**
   - **Opción rápida (Windows):** Haz doble clic en `iniciar-servidor.bat`.
   - **Desde terminal (preservando extensiones PHP desde `public/`):**
     ```powershell
     cd public
     C:\php\php.exe -d extension_dir="C:\php\ext" -d extension=php_pdo_sqlite.dll -d extension=php_sqlite3.dll -d extension=php_mbstring.dll -d extension=php_intl.dll -S 127.0.0.1:8000 "..\vendor\laravel\framework\src\Illuminate\Foundation\resources\server.php"
     ```

5. **Abrir en el navegador:**
   - **Panel Principal:** `http://127.0.0.1:8000` (redirige a `/admin/login`)
   - **Guía HTML interactiva:** `http://127.0.0.1:8000/guia-sistema.html`

---

## Credenciales de Demostración

| Rol / Perfil | Correo | Contraseña |
|---|---|---|
| **Administrador HCI** | `admin@hcilab.edu.ec` | `admin123` |
| **Investigador UX** | `test@example.com` | `password` |

---

## Flujo de Uso Recomendado

1. **Catálogos → Aplicativos:** Registra las aplicaciones o sitios web a evaluar.
2. **Evaluación UX → Planes de Prueba:** Crea el plan con objetivo, método y fecha.
3. **Tareas del Plan & Participantes:** Define los escenarios (`T1`, `T2`...) y sujetos (`P1`, `P2`...).
4. **Sesiones de Prueba & Observaciones:** Vincula cada sesión y registra tiempos, errores, eficacia, eficiencia y satisfacción.
5. **Hallazgos de Usabilidad:** Documenta problemas, severidad, frecuencia y recomendaciones de mejora.
6. **Escritorio & Asistente de Backlog IA:** Visualiza comparativas en el Dashboard y genera/exporta el Sprint Backlog en PDF o Markdown.

---

## Pruebas Automatizadas

Ejecutar la suite PHPUnit (6 pruebas Feature/Unit, 35 aserciones):

```powershell
C:\php\php.exe -d extension_dir="C:\php\ext" -d extension=php_pdo_sqlite.dll -d extension=php_sqlite3.dll -d extension=php_mbstring.dll -d extension=php_fileinfo.dll -d extension=php_openssl.dll -d extension=php_intl.dll vendor/phpunit/phpunit/phpunit
```

Cobertura incluida en `tests/Feature/`:
- `ExampleTest.php`: Redirección raíz hacia `/admin/login` y disponibilidad HTTP `200`.
- `DashboardTest.php`: Protección de rutas autenticadas y renderizado base.
- `FilamentHciTest.php`: Idempotencia del `DatabaseSeeder`, modelos de catálogo sin `timestamps`, acceso a todos los CRUDs de Filament y renderizado Livewire de los 8 widgets y la página de Asistente IA.

---

## Estructura Principal del Proyecto

```text
├── app/
│   ├── Ai/Agents/SprintPlanner.php       # Integración IA para Sprint Backlogs
│   ├── Filament/
│   │   ├── Pages/                        # Dashboard y AsistenteSprintBacklog
│   │   ├── Resources/                    # CRUDs de Evaluación UX y Catálogos
│   │   └── Widgets/                      # KPIs, Gráficos y Matriz de Participantes
│   ├── Http/Controllers/                 # Exportación Markdown y DomPDF
│   ├── Models/                           # Modelos Eloquent y FilamentUser
│   ├── Policies/                         # Políticas de autorización
│   ├── Providers/                        # AdminPanelProvider y hooks de tema HCI
│   └── Services/MondayService.php        # Sincronización GraphQL con Monday.com
├── database/
│   ├── migrations/                       # Migraciones actualizadas (Nov - Dic 2026)
│   └── seeders/DatabaseSeeder.php        # Datos semilla idempotentes
├── public/css/hci-theme.css              # Sistema de diseño HCI / Nielsen / WCAG
├── resources/views/                      # Vistas Blade personalizadas y PDF
├── guia-sistema-uxlab360.html            # Guía interactiva con caso real YouTube
└── iniciar-servidor.bat                  # Lanzador local para Windows
```
