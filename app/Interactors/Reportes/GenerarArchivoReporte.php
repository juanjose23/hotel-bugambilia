<?php

declare(strict_types=1);

namespace App\Interactors\Reportes;

use App\Actions\Reportes\GuardarArchivoReporteAction;
use App\BusinessLogic\Shared\Reportes\ReporteDispatcher;
use App\Enums\Reportes\FormatoReporte;
use App\Events\Shared\ReporteGenerado;
use App\Events\Shared\ReporteIniciado;
use App\Notifications\Reportes\Shared\NotificadorReportes;
use App\Repository\Persistencia\Reportes\ArchivoReportePersistencia;
use App\Repository\Queries\Reportes\ArchivoReporteQuery;
use App\Repository\Queries\Usuarios\BuscarUsuarioCuentaQuery;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

final readonly class GenerarArchivoReporte
{
    public function __construct(
        private ReporteDispatcher $generador,
        private AutorizarGeneracionReporte $autorizar,
        private BuscarUsuarioCuentaQuery $usuarios,
        private ArchivoReporteQuery $consulta,
        private ArchivoReportePersistencia $archivos,
        private GuardarArchivoReporteAction $guardar,
        private RegistrarAuditoriaReporte $auditoria,
        private NotificadorReportes $notificador,
    ) {}

    /** @param array<string, mixed> $params */
    public function ejecutar(string $codigo, array $params, int $usuarioId, FormatoReporte $formato = FormatoReporte::Pdf, ?string $token = null, bool $notificar = false): string
    {
        $codigo = ReporteDispatcher::normalizarCodigo($codigo);
        $usuario = $this->usuarios->porId($usuarioId);
        if ($usuario === null) {
            throw new AuthorizationException('El solicitante del reporte ya no está disponible.');
        }
        $this->autorizar->ejecutar($codigo, $usuario);
        $token ??= (string) Str::uuid();
        $meta = $this->consulta->metadatos($token);
        if ($meta !== null && ($meta['user_id'] !== $usuarioId || $meta['codigo'] !== $codigo || $meta['formato'] !== $formato->value)) {
            throw new AuthorizationException('La solicitud no pertenece a este reporte o usuario.');
        }
        if ($meta !== null && $meta['estado'] === 'listo' && is_file($this->consulta->ruta($token, $formato))) {
            return $token;
        }
        $espera = config('reportes.espera_ttl_minutos', 1440);
        $expira = now()->addMinutes(is_int($espera) ? max(1, $espera) : 1440)->getTimestamp();
        $meta = ['filename' => $codigo.'.'.$formato->extension(), 'codigo' => $codigo, 'titulo' => $codigo,
            'user_id' => $usuarioId, 'formato' => $formato->value, 'estado' => 'procesando',
            'expires_at' => $expira, 'created_at' => $meta['created_at'] ?? now()->getTimestamp()];
        $this->archivos->guardarMetadatos($token, $meta, $expira);
        if ($notificar) {
            ReporteIniciado::dispatch($usuarioId, $codigo);
        }
        $anterior = Auth::user();
        Auth::setUser($usuario);
        try {
            $resultado = $formato === FormatoReporte::Pdf ? $this->generador->generar($codigo, $params) : $this->generador->generarExcel($codigo, $params);
            $ruta = $this->guardar->ejecutar($resultado, $token, $formato);
            $this->auditoria->ejecutar($codigo, $params + ['formato' => $formato->value], 'temp-reportes/'.basename($ruta), $usuarioId);
        } finally {
            if ($anterior === null) {
                Auth::forgetGuards();
            } else {
                Auth::setUser($anterior);
            }
        }
        $ttl = config('reportes.token_ttl_minutos', 30);
        $expira = now()->addMinutes(is_int($ttl) ? max(1, $ttl) : 30)->getTimestamp();
        $this->archivos->guardarMetadatos($token, array_replace($meta, ['estado' => 'listo', 'expires_at' => $expira]), $expira);
        if ($notificar) {
            ReporteGenerado::dispatch($usuarioId, $codigo, route('admin.reportes.visor', ['token' => $token, 'descargar' => $formato === FormatoReporte::Excel ? 1 : 0]));
        }

        return $token;
    }

    public function fallar(?string $token, int $usuarioId, string $codigo): void
    {
        $meta = $token === null ? null : $this->consulta->metadatos($token);
        if ($token !== null && $meta !== null && $meta['user_id'] === $usuarioId && $meta['estado'] !== 'listo') {
            $expira = now()->addMinutes(30)->getTimestamp();
            $this->archivos->guardarMetadatos($token, array_replace($meta, [
                'estado' => 'fallido', 'error' => 'No se pudo generar el archivo. Vuelve a solicitar el reporte.', 'expires_at' => $expira,
            ]), $expira);
        }
        $usuario = $this->usuarios->porId($usuarioId);
        if ($usuario !== null) {
            $this->notificador->reporteFallido($usuario, $codigo, 'Vuelve a solicitarlo; si el problema continúa, comunícalo al administrador.');
        }
    }
}
