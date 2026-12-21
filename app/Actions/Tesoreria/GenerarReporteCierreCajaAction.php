<?php

declare(strict_types=1);

namespace App\Actions\Tesoreria;

use App\Repository\Models\Tesoreria\ArqueoCaja;
use Barryvdh\DomPDF\Facade\Pdf;
use Barryvdh\DomPDF\PDF as PdfDocumento;
use DomainException;

final class GenerarReporteCierreCajaAction
{
    public function ejecutar(ArqueoCaja $arqueo): PdfDocumento
    {
        $arqueo->load(['sesion', 'sesion.usuario', 'sesion.caja', 'moneda', 'usuario', 'aprobadoPor']);

        $sesion = $arqueo->sesion;
        if (! $sesion) {
            throw new DomainException('La sesión de caja no existe.');
        }
        $caja = $sesion->caja;
        if (! $caja) {
            throw new DomainException('La caja no existe.');
        }

        $pdf = Pdf::loadView('reports.tesoreria.reporte-cierre-caja', [
            'arqueo' => $arqueo,
            'sesion' => $sesion,
            'caja' => $caja,
        ])->setPaper('letter', 'portrait');

        return $pdf;
    }
}
