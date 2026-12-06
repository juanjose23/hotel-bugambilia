<?php

declare(strict_types=1);

namespace App\Interactors\Reportes;

use App\BusinessLogic\Reportes\ValidarRangoFinanciero;
use App\BusinessLogic\Shared\Reportes\Data\SolicitudReporteData;
use App\BusinessLogic\Shared\Reportes\DecidirModoReporte;
use App\BusinessLogic\Shared\Reportes\ReporteDispatcher;
use App\Enums\Reportes\FormatoReporte;
use App\Jobs\GenerarReporteJob;
use App\Repository\Models\User;
use App\Repository\Persistencia\Reportes\ArchivoReportePersistencia;
use DomainException;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

final readonly class SolicitarGeneracionReporte
{
    public function __construct(
        private DecidirModoReporte $decidir,
        private ValidarRangoFinanciero $fechas,
        private AutorizarGeneracionReporte $autorizar,
        private ArchivoReportePersistencia $archivos,
    ) {}

    /** @param array<string, mixed> $params */
    public function ejecutar(string $codigo, array $params, FormatoReporte $formato = FormatoReporte::Pdf): SolicitudReporteData
    {
        $codigo = ReporteDispatcher::normalizarCodigo($codigo);
        if (! ReporteDispatcher::soportaFormato($codigo, $formato)) {
            throw ValidationException::withMessages(['reporte' => 'Este reporte no dispone del formato solicitado.']);
        }
        $usuario = auth()->user();
        if (! $usuario instanceof User) {
            throw new AuthorizationException('Inicia sesión para generar el reporte.');
        }
        $this->autorizar->ejecutar($codigo, $usuario);
        foreach (['fecha_inicio', 'fecha_fin', 'fecha_desde', 'fecha_hasta'] as $campo) {
            if (isset($params[$campo]) && $params[$campo] !== '') {
                try {
                    if (! is_string($params[$campo])) {
                        throw new DomainException('Indica una fecha válida.');
                    }
                    $params[$campo] = $this->fechas->normalizar($params[$campo]);
                } catch (DomainException $e) {
                    throw ValidationException::withMessages([$campo => $e->getMessage()]);
                }
            }
        }
        $inicio = $params['fecha_inicio'] ?? $params['fecha_desde'] ?? null;
        $fin = $params['fecha_fin'] ?? $params['fecha_hasta'] ?? null;
        if (is_string($inicio) && is_string($fin)) {
            try {
                $this->fechas->ejecutar($inicio, $fin);
            } catch (DomainException $e) {
                throw ValidationException::withMessages(['fecha_fin' => $e->getMessage()]);
            }
        }
        $umbral = config('reportes.umbral_dias_background', 31);
        $sinFiltroTemporal = config('reportes.sin_filtro_temporal', []);
        $individuales = config('reportes.documentos_individuales', []);
        $masivo = ! is_array($individuales) || ! in_array($codigo, $individuales, true);
        $forzar = is_array($sinFiltroTemporal) && in_array($codigo, $sinFiltroTemporal, true);
        if (! $this->decidir->debeIrABackground($params, is_int($umbral) ? max(1, $umbral) : 31, $masivo, $forzar)) {
            return new SolicitudReporteData($codigo, $params, $formato, null);
        }
        $conexion = config('reportes.conexion_cola');
        if (! is_string($conexion) || $conexion === '') {
            $predeterminada = config('queue.default', 'database');
            $conexion = is_string($predeterminada) && ! in_array($predeterminada, ['sync', 'null', 'deferred', 'background'], true) ? $predeterminada : 'database';
        }
        $driver = config('queue.connections.'.$conexion.'.driver');
        if (! in_array($driver, ['database', 'redis', 'sqs', 'beanstalkd'], true)) {
            throw new DomainException('El servicio de reportes necesita una cola asíncrona disponible.');
        }
        $reserva = config('queue.connections.'.$conexion.'.retry_after', 660);
        if ($driver !== 'sqs' && (! is_int($reserva) || $reserva <= 600)) {
            throw new DomainException('La configuración de la cola no permite completar reportes largos de forma segura.');
        }
        $token = (string) Str::uuid();
        $ttl = config('reportes.espera_ttl_minutos', 1440);
        $expira = now()->addMinutes(is_int($ttl) ? max(1, $ttl) : 1440)->getTimestamp();
        $this->archivos->guardarMetadatos($token, [
            'filename' => $codigo.'.'.$formato->extension(), 'codigo' => $codigo, 'titulo' => $codigo,
            'user_id' => $usuario->id, 'formato' => $formato->value, 'estado' => 'pendiente',
            'expires_at' => $expira, 'created_at' => now()->getTimestamp(),
        ], $expira);
        $cola = config('reportes.cola', 'default');
        try {
            GenerarReporteJob::dispatch($codigo, $params, $usuario->id, $formato->value, $token)
                ->onConnection($conexion)->onQueue(is_string($cola) ? $cola : 'default')->afterCommit();
        } catch (\Throwable $e) {
            $this->archivos->eliminar($token);
            throw $e;
        }

        return new SolicitudReporteData($codigo, $params, $formato, $token);
    }
}
