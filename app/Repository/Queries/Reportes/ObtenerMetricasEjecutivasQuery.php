<?php

declare(strict_types=1);

namespace App\Repository\Queries\Reportes;

use App\BusinessLogic\Reportes\ValidarRangoFinanciero;

/** @phpstan-import-type ResumenFinanciero from ResumenEjecutivoQuery */
final readonly class ObtenerMetricasEjecutivasQuery
{
    public function __construct(private ResumenEjecutivoQuery $resumen, private ValidarRangoFinanciero $rango) {}

    /** @return ResumenFinanciero */
    public function ejecutar(string $fechaInicio, string $fechaFin): array
    {
        return $this->resumen->paraRango($this->rango->normalizar($fechaInicio), $this->rango->normalizar($fechaFin));
    }
}
