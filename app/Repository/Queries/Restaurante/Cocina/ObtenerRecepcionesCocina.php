<?php

declare(strict_types=1);

namespace App\Repository\Queries\Restaurante\Cocina;

use App\Repository\Models\Restaurante\DespachoCocina;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

final class ObtenerRecepcionesCocina
{
    public function historial(int $id): string
    {
        $filas = DB::table('restaurante_recepciones_cocina as r')
            ->join('users as u', 'u.id', '=', 'r.recibido_por')->where('r.despacho_id', $id)
            ->orderBy('r.id')->get(['r.cantidad', 'r.pendiente', 'r.observaciones', 'r.created_at', 'u.name']);

        return $filas->map(static fn (object $fila): string => $fila->created_at.' · '.$fila->name.' · Recibido '.$fila->cantidad.' · Pendiente '.$fila->pendiente.' · '.($fila->observaciones ?? 'Sin diferencias'))->implode("\n");
    }

    /** @return Builder<DespachoCocina> */
    public function listar(): Builder
    {
        return DespachoCocina::query()->with(['stock.lote', 'stock.variante.producto', 'stock.variante.unidadMedida', 'solicitud', 'destino']);
    }
}
