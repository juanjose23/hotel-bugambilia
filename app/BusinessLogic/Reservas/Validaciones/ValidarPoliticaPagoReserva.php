<?php

declare(strict_types=1);

namespace App\BusinessLogic\Reservas\Validaciones;

use App\Enums\Reservas\TipoPagoReserva;
use App\Repository\Models\Reservas\Reserva;
use DomainException;

final class ValidarPoliticaPagoReserva
{
    /**
     * Valida si el monto acumulado pagado o a ingresar satisface la política de pago exigida por la reserva.
     */
    public function validarMontoParaConfirmacion(Reserva $reserva, float $montoAAbonar = 0.0): void
    {
        $tipoPago = $reserva->tipo_pago ?? TipoPagoReserva::SIN_PAGO;
        $totalReserva = (float) $reserva->total;
        $pagadoActual = (float) $reserva->total_pagado + $montoAAbonar;
        $montoMinimoRequerido = $this->montoRequerido($reserva, $tipoPago, $totalReserva);

        if ($pagadoActual < $montoMinimoRequerido) {
            $falta = $montoMinimoRequerido - $pagadoActual;
            throw new DomainException(
                "La política de pago '{$tipoPago->getLabel()}' requiere un abono/pago acumulado mínimo de "
                .number_format($montoMinimoRequerido, 2).' para procesar la confirmación. Faltan '
                .number_format($falta, 2).'.'
            );
        }
    }

    /**
     * Calcula dinámicamente el saldo pendiente requerido por la política de pago o el saldo restante para liquidación.
     */
    public function obtenerMontoFaltantePolitica(Reserva $reserva): float
    {
        $tipoPago = $reserva->tipo_pago ?? TipoPagoReserva::SIN_PAGO;
        $montoMinimoRequerido = $this->montoRequerido($reserva, $tipoPago, (float) $reserva->total);
        $pagadoActual = (float) $reserva->total_pagado;
        $faltantePolitica = max(0.0, $montoMinimoRequerido - $pagadoActual);

        // Si la política de anticipo ya fue satisfecha pero aún existe saldo pendiente para liquidar la reserva
        if ($faltantePolitica <= 0.0 && (float) $reserva->saldo > 0.0) {
            return (float) $reserva->saldo;
        }

        return $faltantePolitica;
    }

    /**
     * Monto mínimo exigido por la política de pago de la reserva, considerando
     * el porcentaje de anticipo por beneficios del cliente cuando aplica.
     */
    public function obtenerMontoMinimoRequerido(Reserva $reserva): float
    {
        $tipoPago = $reserva->tipo_pago ?? TipoPagoReserva::SIN_PAGO;

        return $this->montoRequerido($reserva, $tipoPago, (float) $reserva->total);
    }

    /**
     * Monto mínimo exigido por la política de pago. Para un abono, si la reserva
     * guarda un porcentaje de anticipo (beneficio del cliente), se usa ese valor.
     */
    private function montoRequerido(Reserva $reserva, TipoPagoReserva $tipoPago, float $totalReserva): float
    {
        if ($tipoPago === TipoPagoReserva::ABONO_50 && $reserva->porcentaje_anticipo !== null) {
            $porcentaje = (float) $reserva->porcentaje_anticipo;

            if ($porcentaje >= 0.0 && $porcentaje <= 100.0) {
                return round($totalReserva * $porcentaje / 100, 2);
            }
        }

        return $tipoPago->monto($totalReserva);
    }
}
