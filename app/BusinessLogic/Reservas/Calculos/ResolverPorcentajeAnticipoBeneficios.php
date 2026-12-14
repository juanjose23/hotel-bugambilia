<?php

declare(strict_types=1);

namespace App\BusinessLogic\Reservas\Calculos;

use App\Enums\Promociones\TipoBeneficioCliente;
use App\Repository\Models\Promociones\PromocionBeneficio;

/**
 * Resuelve el porcentaje de anticipo que debe pagar un cliente considerando
 * sus beneficios vigentes. Si el cliente tiene un beneficio de anticipo
 * reducido válido (porcentaje entre 0 y 100), ese valor sustituye al de la
 * póliza; en caso contrario se conserva el porcentaje base de la póliza.
 */
final class ResolverPorcentajeAnticipoBeneficios
{
    /**
     * @param  iterable<mixed>  $beneficios
     */
    public function ejecutar(iterable $beneficios, float $porcentajeBase): float
    {
        foreach ($beneficios as $beneficio) {
            if (! $beneficio instanceof PromocionBeneficio) {
                continue;
            }

            if ($beneficio->tipo !== TipoBeneficioCliente::AnticipoReducido) {
                continue;
            }

            if (! $beneficio->es_porcentaje) {
                continue;
            }

            $valor = (float) $beneficio->valor;

            if ($valor <= 0.0 || $valor > 100.0) {
                continue;
            }

            return $valor;
        }

        return $porcentajeBase;
    }
}
