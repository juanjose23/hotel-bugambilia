<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\Reportes\FormatoReporte;
use App\Http\Controllers\Concerns\RespondeEstadoReporte;
use App\Interactors\Reportes\AutorizarGeneracionReporte;
use App\Repository\Models\User;
use App\Repository\Persistencia\Reportes\ArchivoReportePersistencia;
use App\Repository\Queries\Reportes\ArchivoReporteQuery;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Symfony\Component\HttpFoundation\HeaderUtils;
use Symfony\Component\HttpFoundation\StreamedResponse;

final class ReporteVisorController extends Controller
{
    use RespondeEstadoReporte;

    public function __construct(private readonly ArchivoReporteQuery $consulta, private readonly ArchivoReportePersistencia $archivos, private readonly AutorizarGeneracionReporte $autorizar) {}

    public function ver(Request $request, string $token): Response|JsonResponse|StreamedResponse
    {
        if (! preg_match('/^[a-zA-Z0-9_-]{10,64}$/', $token)) {
            abort(400, 'Identificador de reporte no válido.');
        }
        $usuario = auth()->user();
        abort_unless($usuario instanceof User, 403);
        $meta = $this->consulta->metadatos($token);
        if ($meta === null) {
            $this->archivos->eliminar($token);

            // Sin metadatos no hay acceso al archivo, aunque todavía exista físicamente.
            return response()->view('errors.410', ['mensaje' => 'El enlace ya no está disponible. Solicita un nuevo reporte.'], 410);
        }
        $rol = config('filament-shield.super_admin.name', 'super_admin');
        abort_unless($meta['user_id'] === $usuario->id || $usuario->is_admin === true || $usuario->hasRole(is_string($rol) ? $rol : 'super_admin'), 403);
        $this->autorizar->ejecutar($meta['codigo'], $usuario);
        $formato = FormatoReporte::tryFrom($meta['formato']);
        abort_if($formato === null, 410);
        $ruta = $this->consulta->ruta($token, $formato);
        $ttl = config('reportes.token_ttl_minutos', 30);
        $mtime = is_file($ruta) ? filemtime($ruta) : false;
        if (($meta['expires_at'] !== null && now()->timestamp > $meta['expires_at']) || ($meta['estado'] === 'listo' && $mtime !== false && time() - $mtime > (is_int($ttl) ? $ttl : 30) * 60)) {
            $this->archivos->eliminar($token);

            return response()->view('errors.410', ['mensaje' => 'El enlace ha expirado. Solicita un nuevo reporte.'], 410);
        }
        if ($meta['estado'] !== 'listo' || ($request->expectsJson() && ! $request->boolean('descargar')) || ($formato === FormatoReporte::Excel && ! $request->boolean('descargar'))) {
            return $this->responderEstadoReporte($request, $token, $meta['codigo'], $meta['estado']);
        }
        if (! is_file($ruta)) {
            $this->archivos->eliminar($token);

            return response()->view('errors.410', ['mensaje' => 'El archivo ya no está disponible. Solicita un nuevo reporte.'], 410);
        }

        return response()->stream(function () use ($ruta): void {
            if (readfile($ruta) === false) {
                throw new \RuntimeException('No se pudo leer el archivo del reporte.');
            }
        }, 200, [
            'Content-Type' => $formato->mime(),
            'Content-Disposition' => HeaderUtils::makeDisposition($formato === FormatoReporte::Excel || $request->boolean('descargar') ? 'attachment' : 'inline', basename($meta['filename']), 'reporte.'.$formato->extension()),
            'Cache-Control' => 'private, no-store, max-age=0',
            'X-Content-Type-Options' => 'nosniff',
            'Content-Security-Policy' => "default-src 'none'; style-src 'unsafe-inline'",
        ]);
    }
}
