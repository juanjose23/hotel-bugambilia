<?php

declare(strict_types=1);

namespace App\BusinessLogic\Tesoreria;

use App\Repository\Models\Tesoreria\LimiteCaja;
use DomainException;

/**
 * Valida los límites configurables de caja antes de permitir una operación.
 *
 * Todos los límites son configurables por la administración a través de
 * tes_limites_caja. No hay importes arbitrarios hardcodeados.
 */
final readonly class ValidarLimitesCaja
{
    public function validarFondoInicial(
        LimiteCaja $limite,
        float $importe,
        string $monedaCodigo,
    ): void {
        $this->validarRango(
            $importe,
            (float) $limite->fondo_inicial_minimo,
            (float) $limite->fondo_inicial_maximo,
            "Fondo inicial de {$monedaCodigo}",
        );
    }

    public function validarRetiro(
        LimiteCaja $limite,
        float $importe,
        string $monedaCodigo,
    ): void {
        $this->validarImportePositivo($importe, 'retiro');
        $this->validarMaximo(
            $importe,
            (float) $limite->importe_maximo_retiro,
            "Retiro de {$monedaCodigo}",
        );
    }

    public function validarEgreso(
        LimiteCaja $limite,
        float $importe,
        string $monedaCodigo,
    ): void {
        $this->validarImportePositivo($importe, 'egreso');
        $this->validarMaximo(
            $importe,
            (float) $limite->importe_maximo_egreso,
            "Egreso de {$monedaCodigo}",
        );
    }

    public function validarDevolucion(
        LimiteCaja $limite,
        float $importe,
        string $monedaCodigo,
    ): void {
        $this->validarImportePositivo($importe, 'devolución');
        $this->validarMaximo(
            $importe,
            (float) $limite->importe_maximo_devolucion,
            "Devolución de {$monedaCodigo}",
        );
    }

    public function validarCajero(
        LimiteCaja $limite,
        float $importe,
        string $monedaCodigo,
    ): void {
        $this->validarImportePositivo($importe, 'operación por cajero');
        $this->validarMaximo(
            $importe,
            (float) $limite->importe_maximo_por_cajero,
            "Importe por cajero en {$monedaCodigo}",
        );
    }

    public function validarDiferenciaArqueo(
        LimiteCaja $limite,
        float $diferenciaAbsoluta,
        string $monedaCodigo,
    ): void {
        $maximo = (float) $limite->diferencia_maxima_arqueo;
        if ($diferenciaAbsoluta > $maximo && $maximo > 0.0) {
            throw new DomainException(
                "La diferencia de arqueo en {$monedaCodigo} ({$diferenciaAbsoluta}) "
                ."supera el máximo permitido ({$maximo}). Requiere autorización administrativa."
            );
        }
    }

    public function validarEfectivoMaximoCaja(
        LimiteCaja $limite,
        float $efectivoTotal,
        string $monedaCodigo,
    ): void {
        $maximo = (float) $limite->efectivo_maximo_permitido;
        if ($efectivoTotal > $maximo && $maximo > 0.0) {
            throw new DomainException(
                "El efectivo total en caja ({$monedaCodigo} {$efectivoTotal}) "
                ."supera el máximo permitido ({$maximo}). Se recomienda un retiro de efectivo."
            );
        }
    }

    private function validarRango(
        float $importe,
        float $minimo,
        float $maximo,
        string $concepto,
    ): void {
        if ($importe < $minimo) {
            throw new DomainException(
                "{$concepto} ({$importe}) es inferior al mínimo permitido ({$minimo})."
            );
        }
        if ($importe > $maximo && $maximo > 0.0) {
            throw new DomainException(
                "{$concepto} ({$importe}) supera el máximo permitido ({$maximo})."
            );
        }
    }

    private function validarImportePositivo(float $importe, string $concepto): void
    {
        if ($importe <= 0) {
            throw new DomainException("El importe de {$concepto} debe ser mayor a cero.");
        }
    }

    private function validarMaximo(float $importe, float $maximo, string $concepto): void
    {
        if ($importe > $maximo && $maximo > 0.0) {
            throw new DomainException(
                "{$concepto} ({$importe}) supera el máximo permitido ({$maximo})."
            );
        }
    }
}
