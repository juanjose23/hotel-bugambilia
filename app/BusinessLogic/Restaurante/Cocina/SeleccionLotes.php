<?php

declare(strict_types=1);

namespace App\BusinessLogic\Restaurante\Cocina;

use DomainException;

final class SeleccionLotes
{
    /** @return array<int, float> */
    public static function cantidades(mixed $filas): array
    {
        if (! is_array($filas) || $filas === []) {
            throw new DomainException('Seleccione los lotes y las cantidades retiradas.');
        }
        $cantidades = [];
        foreach ($filas as $fila) {
            if (! is_array($fila) || ! is_numeric($fila['stock_id'] ?? null) || ! is_numeric($fila['cantidad'] ?? null)) {
                throw new DomainException('La selección de lotes es inválida.');
            }
            $id = (int) $fila['stock_id'];
            $cantidad = round((float) $fila['cantidad'], 4);
            if ($id <= 0 || ! is_finite($cantidad) || $cantidad <= 0 || isset($cantidades[$id])) {
                throw new DomainException('Cada existencia debe aparecer una vez con una cantidad positiva.');
            }
            $cantidades[$id] = $cantidad;
        }

        return $cantidades;
    }

    /** @param array<int, float> $seleccion
     * @param array<int, float> $consumidos */
    public static function comprobar(array $seleccion, array $consumidos, ?string $motivo): void
    {
        ksort($seleccion);
        ksort($consumidos);
        $consumidos = array_map(static fn (float $cantidad): float => round($cantidad, 4), $consumidos);
        if ($seleccion != $consumidos) {
            throw new DomainException('Los lotes elegidos no corresponden a los ingredientes, ubicación o cantidades requeridas.');
        }
        if (trim($motivo ?? '') === '') {
            throw new DomainException('Indique el motivo de la selección manual de lotes.');
        }
    }
}
