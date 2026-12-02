<?php

declare(strict_types=1);

namespace App\Interactors\Restaurante\Cocina;

use App\Enums\Inventario\EstadoLote;
use App\Repository\Persistencia\Restaurante\DespachoCocinaRepositorio;
use App\Repository\Persistencia\Restaurante\ExistenciasCocinaRepositorio;
use DomainException;
use Illuminate\Support\Facades\DB;

final readonly class RecibirDespachoCocina
{
    public function __construct(private DespachoCocinaRepositorio $despachos, private ExistenciasCocinaRepositorio $existencias) {}

    public function ejecutar(int $id, float $cantidad, float $pendienteEsperado, int $usuarioId, ?string $observaciones = null): void
    {
        DB::transaction(function () use ($id, $cantidad, $pendienteEsperado, $usuarioId, $observaciones): void {
            $despacho = $this->despachos->bloquear($id);
            $pendiente = round((float) $despacho->cantidad_despachada - (float) $despacho->cantidad_recibida, 4);
            if (! is_finite($cantidad) || $cantidad <= 0 || $cantidad > $pendiente + 0.00001 || abs($pendiente - $pendienteEsperado) > 0.00001 || ! $this->despachos->usuarioPuedeRecibir($usuarioId)) {
                throw new DomainException('La recepción cambió o la cantidad es inválida. Actualice el despacho antes de continuar.');
            }
            if ($cantidad < $pendiente - 0.00001 && trim($observaciones ?? '') === '') {
                throw new DomainException('Explique la diferencia. El saldo quedará en tránsito hasta completar la recepción.');
            }
            $this->existencias->bloquearUbicaciones([(int) $despacho->ubicacion_destino_id]);
            $stock = $this->despachos->stockBloqueado($despacho);
            $lote = $this->existencias->loteBloqueado($stock->lote_id);
            if ($stock->lote_id !== null && ($lote === null || $lote->estado !== EstadoLote::Disponible || ($lote->fecha_vencimiento !== null && $lote->fecha_vencimiento->isBefore(today())))) {
                throw new DomainException('El lote está vencido o bloqueado. Registre la incidencia con inventario antes de recibir.');
            }
            if ((float) $stock->cantidad_actual + 0.00001 < $cantidad) {
                throw new DomainException('El saldo en tránsito requiere conciliación.');
            }
            $stock->cantidad_actual = round((float) $stock->cantidad_actual - $cantidad, 4);
            $this->existencias->guardar($stock);
            $this->existencias->recibir($stock, (int) $despacho->ubicacion_destino_id, $cantidad);
            $this->existencias->movimiento([
                'tipo' => 'TRASLADO', 'producto_id' => $stock->producto_id ?? $stock->variante?->producto_id,
                'lote_id' => $stock->lote_id, 'cantidad' => $cantidad,
                'costo_unitario' => $lote?->costo_unitario, 'costo_total' => round($cantidad * (float) ($lote->costo_unitario ?? 0), 6),
                'ubicacion_destino_id' => $despacho->ubicacion_destino_id,
                'documento_tipo' => 'recepcion_cocina', 'documento_id' => $despacho->id,
                'creado_por_id' => $usuarioId, 'notas' => $observaciones,
                'referencia' => 'Recepción de despacho #'.$despacho->id,
            ]);
            $this->despachos->registrar($despacho, $cantidad, $usuarioId, $observaciones);
        }, attempts: 3);
    }
}
