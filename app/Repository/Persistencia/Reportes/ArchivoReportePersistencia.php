<?php

declare(strict_types=1);

namespace App\Repository\Persistencia\Reportes;

use App\Enums\Reportes\FormatoReporte;
use App\Repository\Queries\Reportes\ArchivoReporteQuery;

final readonly class ArchivoReportePersistencia
{
    public function __construct(private ArchivoReporteQuery $archivos) {}

    /** @param array<string, mixed> $metadatos */
    public function guardarMetadatos(string $token, array $metadatos, int $expira): void
    {
        cache()->put('reporte_meta_'.$token, $metadatos, max(1, $expira - now()->getTimestamp()));
    }

    public function eliminar(string $token): void
    {
        foreach (FormatoReporte::cases() as $formato) {
            $ruta = $this->archivos->ruta($token, $formato);
            if (is_file($ruta)) {
                unlink($ruta);
            }
        }
        cache()->forget('reporte_meta_'.$token);
    }
}
