<?php

declare(strict_types=1);

namespace App\Http\Controllers\Concerns;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

trait RespondeEstadoReporte
{
    protected function responderEstadoReporte(Request $request, string $token, string $codigo, string $estado = 'pendiente'): Response|JsonResponse
    {
        $url = route('admin.reportes.visor', ['token' => $token]);
        $mensaje = match ($estado) {
            'listo' => 'El archivo está listo para descargar.',
            'fallido' => 'No se pudo generar el archivo. Vuelve a solicitar el reporte.',
            default => 'Tu reporte se está preparando. Esta página se actualizará y recibirás una notificación cuando esté listo.',
        };
        $status = match ($estado) {
            'listo' => 200, 'fallido' => 422, default => 202
        };
        $headers = ['Cache-Control' => 'private, no-cache, no-store', 'Location' => $url, 'Retry-After' => '3'];
        if ($request->expectsJson()) {
            return response()->json(['estado' => $estado, 'token' => $token, 'codigo' => $codigo, 'mensaje' => $mensaje,
                'url' => $url, 'url_descarga' => $estado === 'listo' ? $url.'?descargar=1' : null], $status, $headers);
        }

        return response()->view('reports.layout.segundo-plano', [
            'codigo' => $codigo, 'estado' => $estado, 'mensaje' => $mensaje, 'urlEstado' => $url,
            'urlDescarga' => $estado === 'listo' ? $url.'?descargar=1' : null,
        ], $status, $headers);
    }
}
