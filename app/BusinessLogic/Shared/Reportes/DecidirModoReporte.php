<?php

declare(strict_types=1);

namespace App\BusinessLogic\Shared\Reportes;

use Carbon\Carbon;
use Carbon\CarbonInterface;

/** Política pura de despacho de reportes. */
final readonly class DecidirModoReporte
{
    /** Días de rango máximo para generar el reporte en tiempo real. */
    public const int UMBRAL_DIAS = 31;

    /**
     * Determina si el reporte debe ir a la cola de segundo plano.
     *
     * @param  array<string, mixed>  $params  Parámetros del reporte (fecha_inicio, fecha_fin, etc.)
     */
    public function debeIrABackground(array $params, int $umbralDias = self::UMBRAL_DIAS, bool $esListado = false, bool $forzarPorTipo = false): bool
    {
        if (filter_var($params['segundo_plano'] ?? false, FILTER_VALIDATE_BOOLEAN) || $forzarPorTipo) {
            return true;
        }
        $dias = $this->diasDeRango($params);

        return $dias === null ? $esListado : $dias > $umbralDias;
    }

    /**
     * Retorna los días del rango o null si no hay fechas definidas.
     *
     * @param  array<string, mixed>  $params
     */
    public function diasDeRango(array $params): ?int
    {
        $inicio = $this->resolverFecha($params, ['fecha_inicio', 'fecha_desde']);
        $fin = $this->resolverFecha($params, ['fecha_fin', 'fecha_hasta']);

        if ($inicio === null || $fin === null) {
            return null;
        }

        return (int) $inicio->diffInDays($fin, absolute: true);
    }

    /**
     * Busca el primer valor de fecha válido en la lista de claves dada.
     *
     * @param  array<string, mixed>  $params
     * @param  list<string>  $claves
     */
    private function resolverFecha(array $params, array $claves): ?CarbonInterface
    {
        foreach ($claves as $clave) {
            $valor = $params[$clave] ?? null;
            if (is_string($valor) && $valor !== '') {
                return Carbon::parse($valor);
            }
        }

        return null;
    }
}
