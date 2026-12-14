<?php

declare(strict_types=1);

namespace App\BusinessLogic\Reservas\Calculos;

use App\Enums\Promociones\TipoBeneficioCliente;
use App\Repository\Models\Promociones\PromocionBeneficio;

/**
 * Resuelve el porcentaje de anticipo que debe pagar un cliente considerando
 * sus beneficios vigentes. Aplica el menor porcentaje entre la configuración
 * base y los beneficios de anticipo reducido válidos.
 */
final class ResolverPorcentajeAnticipoBeneficios
{
    /**
     * @param  iterable<mixed>  $beneficios
     */
    public function ejecutar(iterable $beneficios, float $porcentajeBase): float
    {
        $porcentaje = $porcentajeBase;

        foreach ($beneficios as $beneficio) {
            if (! $beneficio instanceof PromocionBeneficio) {
                continue;
            }

            if ($beneficio->tipo !== TipoBeneficioCliente::AnticipoReducido) {
                continue;
            }

            if (! $beneficio->es_porcentaje || ! is_numeric($beneficio->valor)) {
                continue;
            }

            $valor = (float) $beneficio->valor;

            if ($valor < 0.0 || $valor > 100.0) {
                continue;
            }

            $porcentaje = min($porcentaje, $valor);
        }

        return round($porcentaje, 2);
    }
}
