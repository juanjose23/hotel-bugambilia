<?php

declare(strict_types=1);

namespace App\Repository\Queries\Reportes;

use App\BusinessLogic\Reportes\ValidarRangoFinanciero;
use App\Enums\Cuentas\EstadoPago;
use App\Enums\Cuentas\EstadoVenta;
use App\Enums\Reservas\EstadoReserva;
use App\Repository\Models\Cuentas\PagoCuenta;
use App\Repository\Models\Cuentas\Venta;
use App\Repository\Models\Monedas\Moneda;
use App\Repository\Models\Reservas\Reserva;

/**
 * @phpstan-type ResumenMoneda array{moneda_id: int|null, codigo: string, simbolo: string, totalIngresosReservas: float, totalRecaudado: float, totalCuentasPorCobrar: float, totalFacturadoFiscal: float, totalVentas: float, cantidadReservas: int}
 * @phpstan-type ResumenFinanciero array{totalIngresosReservas: float, totalRecaudado: float, totalCuentasPorCobrar: float, totalFacturadoFiscal: float, cantidadReservas: int, monedaBaseCodigo: string, resumenPorMoneda: list<ResumenMoneda>}
 */
final readonly class ResumenEjecutivoQuery
{
    public function __construct(private CuentasCobrarQuery $cuentas, private ValidarRangoFinanciero $validar) {}

    /** @return ResumenFinanciero */
    public function paraRango(string $fechaInicio, string $fechaFin): array
    {
        $this->validar->ejecutar($fechaInicio, $fechaFin);
        $monedas = Moneda::withTrashed()->get()->keyBy('id');
        /** @var array<string, ResumenMoneda> $resumen */
        $resumen = [];
        /** @return ResumenMoneda */
        $fila = static function (?int $id) use ($monedas): array {
            $moneda = $id === null ? null : $monedas->get($id);

            return ['moneda_id' => $id, 'codigo' => $moneda->codigo ?? ($id === null ? 'SIN_MONEDA' : 'MONEDA-'.$id), 'simbolo' => $moneda->simbolo ?? '',
                'totalIngresosReservas' => 0.0, 'totalRecaudado' => 0.0, 'totalCuentasPorCobrar' => 0.0, 'totalFacturadoFiscal' => 0.0, 'totalVentas' => 0.0, 'cantidadReservas' => 0];
        };
        $reservas = Reserva::query()->whereDate('created_at', '>=', $fechaInicio)->whereDate('created_at', '<=', $fechaFin)
            ->whereNotIn('estado', [EstadoReserva::CANCELADA->value, EstadoReserva::NO_SHOW->value])->get();
        foreach ($reservas as $reserva) {
            $id = $reserva->moneda_id === null ? null : (int) $reserva->moneda_id;
            $key = (string) $id;
            $resumen[$key] ??= $fila($id);
            $resumen[$key]['totalIngresosReservas'] = round($resumen[$key]['totalIngresosReservas'] + (float) $reserva->total, 2);
            $resumen[$key]['cantidadReservas']++;
        }
        $pagos = PagoCuenta::query()->with('cuenta')->where('estado', EstadoPago::APLICADO->value)
            ->whereDate('created_at', '>=', $fechaInicio)->whereDate('created_at', '<=', $fechaFin)->get();
        foreach ($pagos as $pago) {
            $id = $pago->moneda_id ?? $pago->cuenta->moneda_id ?? null;
            $id = $id === null ? null : (int) $id;
            $key = (string) $id;
            $resumen[$key] ??= $fila($id);
            $resumen[$key]['totalRecaudado'] = round($resumen[$key]['totalRecaudado'] + (float) $pago->monto, 2);
        }
        foreach ($this->cuentas->totalesPorMoneda($fechaInicio, $fechaFin) as $total) {
            $key = (string) $total['moneda_id'];
            $resumen[$key] ??= $fila($total['moneda_id']);
            $resumen[$key]['totalCuentasPorCobrar'] = $total['total'];
        }
        $ventas = Venta::query()->where('estado', EstadoVenta::Emitida->value)
            ->whereDate('created_at', '>=', $fechaInicio)->whereDate('created_at', '<=', $fechaFin)->get();
        foreach ($ventas as $venta) {
            $id = (int) $venta->moneda_id;
            $key = (string) $id;
            $resumen[$key] ??= $fila($id);
            $resumen[$key]['totalVentas'] = round($resumen[$key]['totalVentas'] + (float) $venta->total, 2);
        }
        $base = $monedas->firstWhere('es_predeterminada', true);
        $baseResumen = $resumen[(string) $base?->id] ?? $fila($base?->id);

        // Los escalares de compatibilidad corresponden sólo a la moneda predeterminada.
        return ['totalIngresosReservas' => $baseResumen['totalIngresosReservas'], 'totalRecaudado' => $baseResumen['totalRecaudado'],
            'totalCuentasPorCobrar' => $baseResumen['totalCuentasPorCobrar'], 'totalFacturadoFiscal' => $baseResumen['totalFacturadoFiscal'],
            'cantidadReservas' => $reservas->count(), 'monedaBaseCodigo' => $base->codigo ?? 'SIN_MONEDA', 'resumenPorMoneda' => array_values($resumen)];
    }
}
