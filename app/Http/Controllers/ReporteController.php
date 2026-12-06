<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\Reportes\FormatoReporte;
use App\Http\Controllers\Concerns\RespondeEstadoReporte;
use App\Interactors\Reportes\SolicitarGeneracionReporte;
use Barryvdh\DomPDF\PDF;
use Closure;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

abstract class ReporteController extends Controller
{
    use RespondeEstadoReporte;

    protected function streamPdf(PDF $pdf, string $filename): Response
    {
        return $pdf->stream($filename);
    }

    /**
     * Genera y transmite el reporte en tiempo real (stream directo).
     *
     * @param  array<string, mixed>  $params
     * @param  Closure(): (Response|StreamedResponse)  $generadorInline  Closure que produce el PDF inline.
     */
    protected function manejarReporte(
        Request $request,
        string $codigoReporte,
        array $params,
        Closure $generadorInline,
        FormatoReporte $formato = FormatoReporte::Pdf,
    ): Response|StreamedResponse|JsonResponse {
        $solicitud = app(SolicitarGeneracionReporte::class)->ejecutar($codigoReporte, $params + $request->only(['segundo_plano']), $formato);
        if ($solicitud->token !== null) {
            return $this->responderEstadoReporte($request, $solicitud->token, $solicitud->codigo);
        }

        return $generadorInline();
    }

    protected function fechaRequest(Request $request, string $campo, string $porDefecto): string
    {
        $valor = $request->input($campo);

        return is_string($valor) && $valor !== '' ? $valor : $porDefecto;
    }

    protected function textoRequest(Request $request, string $campo): ?string
    {
        $valor = $request->input($campo);

        return is_string($valor) && $valor !== '' ? $valor : null;
    }
}
