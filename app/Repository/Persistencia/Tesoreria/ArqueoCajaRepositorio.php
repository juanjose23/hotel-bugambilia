<?php

declare(strict_types=1);

namespace App\Repository\Persistencia\Tesoreria;

use App\Repository\Models\Tesoreria\ArqueoCaja;

/**
 * @param  array<string,mixed>  $data
 */
final class ArqueoCajaRepositorio
{
    public function obtenerPorSesionYMoneda(int $sesionId, int $monedaId): ?ArqueoCaja
    {
        return ArqueoCaja::query()
            ->where('sesion_id', $sesionId)
            ->where('moneda_id', $monedaId)
            ->first();
    }

    /**
     * @param  array<string,mixed>  $data
     */
    public function crear(array $data): ArqueoCaja
    {
        return ArqueoCaja::query()->create($data);
    }

    /**
     * @param  array<string,mixed>  $data
     */
    public function actualizar(ArqueoCaja $arqueo, array $data): void
    {
        $arqueo->update($data);
    }
}
