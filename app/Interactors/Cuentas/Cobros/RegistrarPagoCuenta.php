<?php

declare(strict_types=1);

namespace App\Interactors\Cuentas\Cobros;

use App\BusinessLogic\Cuentas\Calculos\CalcularVuelto;
use App\Enums\Cuentas\EstadoPago;
use App\Enums\Cuentas\MetodoPago;
use App\Enums\Reservas\TipoPagoReserva;
use App\Events\Cuentas\PagoCuentaRegistrado;
use App\Interactors\Cuentas\Gestion\RecalcularCuenta;
use App\Interactors\Tesoreria\GestionarCaja;
use App\Repository\Models\Cuentas\Cuenta;
use App\Repository\Models\Cuentas\PagoCuenta;
use App\Repository\Persistencia\Cuentas\CuentaRepositorioInterface;
use App\Repository\Persistencia\Reservas\ReservaRepositorioInterface;
use App\Support\Barcode\Support\MonedaHelper;
use DomainException;
use Illuminate\Support\Facades\DB;

/**
 * Registra un pago/abono a favor de una Cuenta y actualiza el saldo.
 */
final readonly class RegistrarPagoCuenta
{
    public function __construct(
        private CuentaRepositorioInterface $cuentas,
        private RecalcularCuenta $recalcularCuenta,
        private ReservaRepositorioInterface $reservas,
        private CalcularVuelto $calcularVuelto,
        private GestionarCaja $caja,
    ) {}

    public function ejecutar(
        Cuenta $cuenta,
        MetodoPago $metodoPago,
        float $monto,
        float $propina = 0.0,
        EstadoPago $estado = EstadoPago::APLICADO,
        ?string $referenciaTransaccion = null,
        ?string $observaciones = null,
        ?int $monedaId = null,
        ?int $usuarioId = null,
        bool $capturaStripeVerificada = false,
    ): PagoCuenta {
        if ($monto <= 0 || ! is_finite($monto) || ! is_finite($propina)) {
            throw new DomainException('El monto del pago debe ser mayor a cero.');
        }

        return DB::transaction(function () use (
            $cuenta, $metodoPago, $monto, $propina, $estado,
            $referenciaTransaccion, $observaciones, $monedaId, $usuarioId, $capturaStripeVerificada
        ): PagoCuenta {
            $cuentaBloqueada = $this->cuentas->bloquear((int) $cuenta->id);

            if (! $cuentaBloqueada->estado->permitePagos()) {
                throw new DomainException(
                    "La cuenta {$cuentaBloqueada->numero_cuenta} está en estado '{$cuentaBloqueada->estado->getLabel()}' y no acepta pagos.",
                );
            }

            $cuentaBloqueada = $this->recalcularCuenta->ejecutar($cuentaBloqueada, $usuarioId);

            $esCapturaEnLinea = $capturaStripeVerificada && $metodoPago === MetodoPago::TARJETA_CREDITO;
            if (config('tesoreria.habilitado') && $estado === EstadoPago::APLICADO && ! $esCapturaEnLinea) {
                if ($usuarioId === null) {
                    throw new DomainException('El cobro requiere un cajero identificado.');
                }
                $this->caja->asegurarTurnoAbierto($usuarioId);
            }

            if (config('tesoreria.habilitado') && $metodoPago === MetodoPago::EFECTIVO && $estado === EstadoPago::APLICADO) {
                if ((float) $cuentaBloqueada->saldo <= 0) {
                    throw new DomainException('El cobro en efectivo requiere saldo pendiente.');
                }
                if (($monedaId ?? $cuentaBloqueada->moneda_id) !== $cuentaBloqueada->moneda_id) {
                    throw new DomainException('Cobra en la moneda de la cuenta; el cambio entre divisas requiere un desglose especÃ­fico.');
                }
                if ($propina > 0) {
                    throw new DomainException('Agrega la propina como cargo de la cuenta antes de cobrar en caja.');
                }
            }

            $calculoVuelto = $this->calcularVuelto->calcular($monto, (float) $cuentaBloqueada->saldo);
            $montoAplicado = $calculoVuelto->montoAplicado;
            $vuelto = $calculoVuelto->vuelto;

            if ($vuelto > 0 && (empty($observaciones) || ! str_contains($observaciones, 'Vuelto'))) {
                $vueltoTexto = 'Vuelto: '.MonedaHelper::formatear($vuelto, $cuentaBloqueada->moneda);
                $observaciones = ! empty($observaciones) ? "{$observaciones} | {$vueltoTexto}" : $vueltoTexto;
            }

            $pago = $this->cuentas->crearPago($cuentaBloqueada, [
                'forma_pago' => $metodoPago,
                'moneda_id' => $monedaId ?? $cuentaBloqueada->moneda_id,
                'estado' => $estado,
                'monto' => $montoAplicado,
                'propina' => round($propina, 2),
                'referencia_transaccion' => $referenciaTransaccion,
                'observaciones' => $observaciones,
                'usuario_id' => $usuarioId,
            ]);

            if (config('tesoreria.habilitado') && $metodoPago === MetodoPago::EFECTIVO && $estado === EstadoPago::APLICADO && $usuarioId !== null) {
                $monedaEfectivo = $monedaId ?? $cuentaBloqueada->moneda_id;
                if ($monedaEfectivo === null) {
                    throw new DomainException('La cuenta necesita una moneda para cobrar en caja.');
                }
                $this->caja->registrarEfectivo($usuarioId, $pago, $monedaEfectivo, $monto, $vuelto);
            }

            $cuentaActualizada = $this->recalcularCuenta->ejecutar($cuentaBloqueada, $usuarioId);

            if ($cuentaActualizada->reserva_id !== null) {
                $reserva = $this->reservas->obtenerPorId((int) $cuentaActualizada->reserva_id);
                if ($reserva !== null) {
                    $this->reservas->actualizar($reserva, [
                        'total' => $cuentaActualizada->total,
                        'total_pagado' => $cuentaActualizada->total_pagado,
                        'saldo' => $cuentaActualizada->saldo,
                        'tipo_pago' => (float) $cuentaActualizada->saldo <= 0
                            ? TipoPagoReserva::PAGO_COMPLETO
                            : ($reserva->tipo_pago ?? TipoPagoReserva::SIN_PAGO),
                    ]);
                }
            }

            PagoCuentaRegistrado::dispatch($pago);

            return $pago;
        });
    }
}
