<?php

namespace App\Providers;

use Filament\Support\Facades\FilamentView;
use Filament\View\PanelsRenderHook;
use Illuminate\Support\HtmlString;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Inyectar tema HCI (Nielsen + Gestalt + WCAG AA) en todo el panel Filament
        FilamentView::registerRenderHook(
            PanelsRenderHook::HEAD_END,
            fn (): HtmlString => new HtmlString('
                <link rel="stylesheet" href="' . asset('css/hci-theme.css') . '?v=' . filemtime(public_path('css/hci-theme.css')) . '">
            '),
        );

        // Reconocimiento antes que recuerdo (Nielsen #6): ayuda rápida en Login
        FilamentView::registerRenderHook(
            PanelsRenderHook::AUTH_LOGIN_FORM_AFTER,
            fn (): HtmlString => new HtmlString('
                <div style="margin-top:1.25rem;padding:0.875rem 1rem;border-radius:0.75rem;border:1px solid rgba(79,70,229,0.22);background:rgba(79,70,229,0.06);font-size:0.8125rem;line-height:1.45;">
                    <div style="font-weight:700;color:#4f46e5;margin-bottom:0.25rem;">Acceso de demostración · Laboratorio IHC</div>
                    <div><strong>Correo:</strong> <code>admin@hcilab.edu.ec</code> &nbsp;|&nbsp; <strong>Clave:</strong> <code>admin123</code></div>
                </div>
            '),
        );

        // Widget de accesibilidad web UserWay posicionado sin interferir con el contenido
        FilamentView::registerRenderHook(
            PanelsRenderHook::BODY_END,
            fn (): HtmlString => new HtmlString('
                <script>
                  (function(){
                    var s = document.createElement("script");
                    s.setAttribute("data-account", "xJl5DgXWGL");
                    s.setAttribute("src", "https://cdn.userway.org/widget.js");
                    s.setAttribute("data-position", "2");
                    document.body.appendChild(s);
                  })();
                </script>
            '),
        );
    }
}
