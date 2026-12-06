<?php

declare(strict_types=1);

namespace App\BusinessLogic\Restaurante\Reportes;

use App\Enums\Restaurante\EstadoPedido;
use Illuminate\Support\Collection;
use stdClass;

final class CalcularReportesRestaurante
{
    /**
     * @param  Collection<int, stdClass>  $pedidos
     * @param  Collection<int, stdClass>  $pedidoItems
     * @return array{
     *     resumen: array{
     *         total_pedidos: int,
     *         total_facturado: float,
     *         total_ventas: float,
     *         pedidos_pagados: int,
     *         pedidos_pendientes: int
     *     },
     *     topPlatos: array<int, array{plato: string, cantidad: float, total: float}>,
     *     porCategoria: array<int, array{categoria: string, cantidad: float, total: float}>,
     *     totalPedidos: int
     * }
     */
    public function calcular(Collection $pedidos, Collection $pedidoItems): array
    {
        $totalPedidos = $pedidos->count();
        $vigentes = $pedidos->filter(fn ($p): bool => ($p->estado instanceof EstadoPedido ? $p->estado->value : $p->estado) !== EstadoPedido::CANCELADO->value);
        $sumTotal = $vigentes->sum('subtotal');
        $totalFacturado = is_numeric($sumTotal) ? (float) $sumTotal : 0.0;
        $totalVentas = $vigentes->filter(static fn ($pedido): bool => in_array(
            $pedido->estado instanceof EstadoPedido ? $pedido->estado->value : (int) $pedido->estado,
            [EstadoPedido::PAGADO->value, EstadoPedido::CARGADO_A_HABITACION->value],
            true,
        ))->sum('subtotal');

        $pedidosPagados = $pedidos->filter(fn ($p) => ($p->estado instanceof EstadoPedido ? $p->estado->value : $p->estado) === EstadoPedido::PAGADO->value)->count();
        $pedidosPendientes = $pedidos->filter(function ($p) {
            $estadoVal = $p->estado instanceof EstadoPedido ? $p->estado->value : $p->estado;

            return in_array($estadoVal, [EstadoPedido::ABIERTO->value, EstadoPedido::EN_PREPARACION->value], true);
        })->count();

        $resumen = [
            'total_pedidos' => $totalPedidos,
            'total_facturado' => round($totalFacturado, 2),
            'total_ventas' => is_numeric($totalVentas) ? round((float) $totalVentas, 2) : 0.0,
            'pedidos_pagados' => $pedidosPagados,
            'pedidos_pendientes' => $pedidosPendientes,
        ];

        /** @var array<int, array{plato: string, cantidad: float, total: float}> $topPlatos */
        $topPlatos = $pedidoItems
            ->groupBy(fn (stdClass $item): string => isset($item->plato_id) ? 'plato:'.$item->plato_id : (isset($item->producto_variante_id) ? 'variante:'.$item->producto_variante_id : 'producto:'.($item->producto_id ?? 'sin-identificar')))
            ->map(function (Collection $grupo): array {
                $first = $grupo->first();
                $nombre = is_object($first) && isset($first->plato_nombre) ? (string) $first->plato_nombre : (is_object($first) && isset($first->producto_nombre) ? (string) $first->producto_nombre : 'Articulo sin identificar');
                if (is_object($first) && isset($first->variante_nombre) && $first->variante_nombre !== '') {
                    $nombre .= ' / '.$first->variante_nombre;
                }

                $cantSum = $grupo->sum('cantidad');
                $totSum = $grupo->sum('subtotal');

                return [
                    'plato' => $nombre,
                    'cantidad' => is_numeric($cantSum) ? (float) $cantSum : 0.0,
                    'total' => is_numeric($totSum) ? round((float) $totSum, 2) : 0.0,
                ];
            })
            ->sortByDesc('cantidad')
            ->take(10)
            ->values()
            ->all();

        /** @var array<int, array{categoria: string, cantidad: float, total: float}> $porCategoria */
        $porCategoria = $pedidoItems
            ->groupBy(fn (stdClass $item): string => (string) ($item->categoria_nombre ?? 'Sin categoría'))
            ->map(function (Collection $grupo, string|int $cat): array {
                $cantSum = $grupo->sum('cantidad');
                $totSum = $grupo->sum('subtotal');

                return [
                    'categoria' => (string) $cat,
                    'cantidad' => is_numeric($cantSum) ? (float) $cantSum : 0.0,
                    'total' => is_numeric($totSum) ? round((float) $totSum, 2) : 0.0,
                ];
            })
            ->sortByDesc('total')
            ->values()
            ->all();

        return [
            'resumen' => $resumen,
            'topPlatos' => $topPlatos,
            'porCategoria' => $porCategoria,
            'totalPedidos' => $totalPedidos,
        ];
    }
}
