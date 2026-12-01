<?php

namespace App\Providers\Filament;

use App\Filament\Pages\Dashboard;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Navigation\NavigationGroup;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\HtmlString;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login()
            ->brandName('UXLab 360 · Análisis HCI')
            ->brandLogo(fn () => new HtmlString('
                <div style="display:flex;align-items:center;gap:10px;">
                    <span style="display:inline-flex;align-items:center;justify-content:center;width:32px;height:32px;border-radius:8px;background:linear-gradient(135deg,#4f46e5,#0284c7);color:#fff;font-weight:800;font-size:14px;letter-spacing:-0.5px;">UX</span>
                    <span style="display:flex;flex-direction:column;line-height:1.1;">
                        <span style="font-weight:700;font-size:15px;">UXLab 360</span>
                        <span style="font-size:11px;opacity:0.72;font-weight:500;">Evaluación HCI &amp; Nielsen</span>
                    </span>
                </div>
            '))
            ->font('Plus Jakarta Sans')
            ->colors([
                // Semántica estricta de color HCI:
                // Primario = Índigo (acción principal y foco)
                // Info = Azul Cielo (inspección, vista previa, estado informativo)
                // Success = Esmeralda (éxito, guardar, tarea completada)
                // Warning = Ámbar (advertencia, ayuda requerida, severidad media)
                // Danger = Carmesí (error, eliminar, severidad alta/crítica)
                'primary' => Color::Indigo,
                'info' => Color::Sky,
                'success' => Color::Emerald,
                'warning' => Color::Amber,
                'danger' => Color::Rose,
                'gray' => Color::Slate,
            ])
            ->sidebarCollapsibleOnDesktop()
            ->breadcrumbs(true)
            ->globalSearchKeyBindings(['command+k', 'ctrl+k'])
            ->navigationGroups([
                NavigationGroup::make('Evaluación UX'),
                NavigationGroup::make('Inteligencia Artificial'),
                NavigationGroup::make('Catálogos'),
            ])
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament\Widgets')
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                PreventRequestForgery::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}
