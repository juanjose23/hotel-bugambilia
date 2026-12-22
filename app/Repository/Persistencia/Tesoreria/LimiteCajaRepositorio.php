<?php

declare(strict_types=1);

namespace App\Repository\Persistencia\Tesoreria;

use App\Repository\Models\Tesoreria\LimiteCaja;

final class LimiteCajaRepositorio
{
    public function obtenerPorCajaYMoneda(int $cajaId, int $monedaId): ?LimiteCaja
    {
        return LimiteCaja::query()
            ->where('caja_id', $cajaId)
            ->where('moneda_id', $monedaId)
            ->first();
    }

    /** @param array<string,mixed> $data */
    public function crear(array $data): LimiteCaja
    {
        return LimiteCaja::query()->create($data);
    }

    /** @param array<string,mixed> $data */
    public function actualizar(LimiteCaja $limite, array $data): LimiteCaja
    {
        $limite->update($data);

        return $limite->refresh();
    }
}
