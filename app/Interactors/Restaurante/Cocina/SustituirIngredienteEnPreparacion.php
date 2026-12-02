<?php

declare(strict_types=1);

namespace App\Interactors\Restaurante\Cocina;

use App\BusinessLogic\Restaurante\Cocina\CalcularCantidadIngredienteReceta;
use App\Enums\Restaurante\EstadoItemPedido;
use App\Repository\Models\Restaurante\PedidoItem;
use App\Repository\Queries\Restaurante\Pedidos\ObtenerIngredientesPedidoQuery;
use App\Repository\Queries\Restaurante\Pedidos\ObtenerItemPedidoQuery;
use DomainException;
use Illuminate\Support\Facades\DB;

final readonly class SustituirIngredienteEnPreparacion
{
    public function __construct(private ObtenerItemPedidoQuery $items, private ObtenerIngredientesPedidoQuery $ingredientes, private CalcularCantidadIngredienteReceta $cantidades, private AutorizarSustitucionIngrediente $autorizar) {}

    /** @return array<int, string> */
    public function opciones(PedidoItem $item): array
    {
        $consumo = $this->ingredientes->ejecutar($item);
        if ($consumo === null) {
            return [];
        }

        return $consumo['ingredientes']->mapWithKeys(static fn ($ingrediente): array => [(int) $ingrediente->producto_variante_id => ($ingrediente->variante->producto->nombre ?? 'Ingrediente').' · '.($ingrediente->variante->nombre_variante ?? '')])->all();
    }

    public function ejecutar(int $itemId, int $originalId, int $sustitutaId, float $cantidadUsada, int $usuarioId, string $motivo): void
    {
        DB::transaction(function () use ($itemId, $originalId, $sustitutaId, $cantidadUsada, $usuarioId, $motivo): void {
            $item = $this->items->bloquear($itemId) ?? throw new DomainException('Partida no encontrada.');
            $consumo = $this->ingredientes->ejecutar($item);
            $ingrediente = $consumo !== null ? $consumo['ingredientes']->firstWhere('producto_variante_id', $originalId) : null;
            if ($item->estado !== EstadoItemPedido::EN_PREPARACION || $ingrediente === null || trim($motivo) === '' || ! is_finite($cantidadUsada) || $cantidadUsada <= 0) {
                throw new DomainException('Seleccione un ingrediente de la receta, la cantidad del sustituto y el motivo autorizado.');
            }
            $requerida = $this->cantidades->ejecutar($ingrediente, $item);
            $this->autorizar->ejecutar($item, $originalId, $sustitutaId, $requerida, $cantidadUsada, $usuarioId, $motivo);
        });
    }
}
