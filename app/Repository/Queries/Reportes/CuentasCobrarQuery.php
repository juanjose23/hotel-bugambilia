<?php

declare(strict_types=1);

namespace App\Repository\Queries\Reportes;

use App\BusinessLogic\Reportes\ValidarRangoFinanciero;
use App\Enums\Cuentas\EstadoCuenta;
use App\Enums\Reservas\EstadoReserva;
use App\Repository\Models\Cuentas\Cuenta;
use App\Repository\Models\Reservas\Reserva;
use Illuminate\Database\Eloquent\Collection;

final readonly class CuentasCobrarQuery
{
    public function __construct(private ValidarRangoFinanciero $validar) {}

    /**
     * @return Collection<int, Reserva>
     */
    public function reservasConSaldo(string $fechaInicio, string $fechaFin): Collection
    {
        $this->validar->ejecutar($fechaInicio, $fechaFin);

        return Reserva::with(['cliente.persona', 'habitacion', 'moneda'])
            ->where('saldo', '>', 0)
            ->whereNotIn('estado', [EstadoReserva::CANCELADA->value, EstadoReserva::NO_SHOW->value])
            // No resucitar desde la reserva el saldo espejo de una cuenta existente.
            ->whereDoesntHave('cuentas', fn ($query) => $query->withTrashed())
            ->whereDate('created_at', '>=', $fechaInicio)
            ->whereDate('created_at', '<=', $fechaFin)
            ->orderBy('saldo', 'desc')
            ->get();
    }

    /**
     * @return Collection<int, Cuenta>
     */
    public function cuentasPendientes(string $fechaInicio, string $fechaFin): Collection
    {
        $this->validar->ejecutar($fechaInicio, $fechaFin);

        return Cuenta::with(['cliente.persona', 'moneda'])
            ->where('saldo', '>', 0)
            ->whereNotIn('estado', [EstadoCuenta::ANULADA->value, EstadoCuenta::CERRADA->value])
            ->whereDate('created_at', '>=', $fechaInicio)
            ->whereDate('created_at', '<=', $fechaFin)
            ->orderBy('saldo', 'desc')
            ->get();
    }

    /** @return list<array{moneda_id: int|null, codigo: string, simbolo: string, total: float, registros: int}> */
    public function totalesPorMoneda(string $fechaInicio, string $fechaFin): array
    {
        $totales = [];
        foreach ([$this->reservasConSaldo($fechaInicio, $fechaFin), $this->cuentasPendientes($fechaInicio, $fechaFin)] as $documentos) {
            foreach ($documentos as $documento) {
                $key = (string) $documento->moneda_id;
                $totales[$key] ??= [
                    'moneda_id' => $documento->moneda_id === null ? null : (int) $documento->moneda_id,
                    'codigo' => $documento->moneda->codigo ?? ($key === '' ? 'SIN_MONEDA' : 'MONEDA-'.$key),
                    'simbolo' => $documento->moneda->simbolo ?? '', 'total' => 0.0, 'registros' => 0,
                ];
                $totales[$key]['total'] = round($totales[$key]['total'] + (float) $documento->saldo, 2);
                $totales[$key]['registros']++;
            }
        }

        return array_values($totales);
    }
}
