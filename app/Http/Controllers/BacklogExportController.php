<?php

namespace App\Http\Controllers;

use App\Models\PruebaUsabilidad;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Auth\Access\Attributes\Authorize;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Str;

class BacklogExportController extends Controller
{
    /**
     * Exporta el contenido del backlog a un archivo Markdown.
     * Usa el atributo #[Authorize] de Laravel 13 para verificar permisos sobre el modelo.
     */
    #[Authorize('view', 'prueba')]
    public function exportMarkdown(Request $request, PruebaUsabilidad $prueba): Response
    {
        $content = (string) $request->input('content', '');
        $date = now()->format('Y-m-d');
        $filename = "Sprint-Backlog-" . Str::slug($prueba->producto) . "-{$date}.md";

        return response()->streamDownload(function () use ($content) {
            echo $content;
        }, $filename, [
            'Content-Type' => 'text/markdown; charset=UTF-8',
        ]);
    }

    /**
     * Exporta el contenido a PDF usando DomPDF.
     */
    #[Authorize('view', 'prueba')]
    public function exportPdf(Request $request, PruebaUsabilidad $prueba): Response
    {
        $content = (string) $request->input('content', '');
        $date = now()->format('Y-m-d');
        $filename = "Sprint-Backlog-" . Str::slug($prueba->producto) . "-{$date}.pdf";

        $htmlContent = Str::markdown(mb_convert_encoding($content, 'UTF-8', 'UTF-8'));

        $pdf = Pdf::loadView('pdf.sprint-backlog', [
            'content' => $htmlContent,
            'aplicativo' => $prueba->producto,
        ]);

        return response()->streamDownload(function () use ($pdf) {
            echo $pdf->output();
        }, $filename, [
            'Content-Type' => 'application/pdf',
        ]);
    }
}
