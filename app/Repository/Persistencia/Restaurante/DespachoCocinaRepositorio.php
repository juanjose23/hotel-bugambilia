<?php

declare(strict_types=1);

namespace App\Repository\Persistencia\Restaurante;

use App\Repository\Models\Compras\Solicitud;
use App\Repository\Models\Restaurante\DespachoCocina;
use App\Repository\Models\Shared\Stock;
use App\Repository\Models\User;
use Illuminate\Support\Facades\DB;

final class DespachoCocinaRepositorio
{
    public function enviar(Stock $origen, int $solicitudId, int $origenId, int $destinoId, float $cantidad, ?int $usuarioId): void
    {
        $transito = Stock::query()->where('stockable_type', Solicitud::class)->where('stockable_id', $solicitudId)
            ->where('producto_variante_id', $origen->producto_variante_id)->where('lote_id', $origen->lote_id)
            ->when($origen->producto_variante_id === null, fn ($query) => $query->where('producto_id', $origen->producto_id))
            ->lockForUpdate()->first();
        if ($transito === null) {
            $transito = new Stock([
                'stockable_type' => Solicitud::class, 'stockable_id' => $solicitudId,
                'producto_id' => $origen->producto_id ?? $origen->variante?->producto_id,
                'producto_variante_id' => $origen->producto_variante_id, 'lote_id' => $origen->lote_id,
                'cantidad_actual' => 0, 'cantidad_ideal' => 0,
            ]);
        }
        $transito->cantidad_actual = round((float) $transito->cantidad_actual + $cantidad, 4);
        $transito->save();
        DespachoCocina::query()->create([
            'solicitud_id' => $solicitudId, 'stock_transito_id' => $transito->id,
            'ubicacion_origen_id' => $origenId, 'ubicacion_destino_id' => $destinoId,
            'cantidad_despachada' => $cantidad, 'cantidad_recibida' => 0, 'despachado_por' => $usuarioId,
        ]);
    }

    public function bloquear(int $id): DespachoCocina
    {
        return DespachoCocina::query()->lockForUpdate()->findOrFail($id);
    }

    public function stockBloqueado(DespachoCocina $despacho): Stock
    {
        return Stock::query()->with(['lote', 'variante'])->lockForUpdate()->findOrFail($despacho->stock_transito_id);
    }

    public function usuarioPuedeRecibir(int $id): bool
    {
        $usuario = User::query()->find($id);

        return $usuario !== null && ($usuario->can('Page:CocinaPedidos') || $usuario->can('Inventario:ResolverAbastecimientoCocina'));
    }

    public function registrar(DespachoCocina $despacho, float $cantidad, int $usuarioId, ?string $observaciones): void
    {
        $despacho->cantidad_recibida = round((float) $despacho->cantidad_recibida + $cantidad, 4);
        $despacho->save();
        DB::table('restaurante_recepciones_cocina')->insert([
            'despacho_id' => $despacho->id, 'cantidad' => $cantidad,
            'pendiente' => round((float) $despacho->cantidad_despachada - (float) $despacho->cantidad_recibida, 4),
            'recibido_por' => $usuarioId, 'observaciones' => $observaciones,
            'created_at' => now(), 'updated_at' => now(),
        ]);
    }
}
