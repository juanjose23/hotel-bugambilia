<?php

declare(strict_types=1);

namespace App\Repository\Queries\Inventario\Lotes;

use App\Repository\Models\Inventario\Lote;

final class ObtenerEtiquetaLote
{
    /** @return array{producto: string, presentacion: string, codigo: string, fecha: string, tipo_fecha: string, vencimiento: string, unidad: string, ubicacion: string} */
    public function ejecutar(Lote $lote): array
    {
        $lote->loadMissing(['producto.unidadMedida', 'variante.unidadMedida', 'ubicacion']);
        $preparado = str_starts_with($lote->codigo_lote, 'TMP-') || str_starts_with($lote->codigo_lote, 'PRD-');

        return [
            'producto' => $lote->producto->nombre ?? 'Producto',
            'presentacion' => $lote->variante->nombre_variante ?? '',
            'codigo' => $lote->codigo_lote,
            'fecha' => $lote->fecha_recepcion->format('d/m/Y'),
            'tipo_fecha' => $preparado ? 'Elaborado' : 'Recibido',
            'vencimiento' => $lote->fecha_vencimiento?->format('d/m/Y') ?? 'Sin registrar',
            'unidad' => $lote->variante->unidadMedida->nombre ?? $lote->producto->unidadMedida->nombre ?? '',
            'ubicacion' => $lote->ubicacion->nombre ?? '',
        ];
    }
}
