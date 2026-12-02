<?php

declare(strict_types=1);

namespace App\Repository\Persistencia\Monedas;

use App\Repository\Models\Monedas\TasaCambio;

/** Persiste nuevas vigencias sin modificar las tasas históricas. */
final class TasaCambioPersistencia
{
    public function registrar(int $origenId, int $destinoId, string $fecha, string $tasa): TasaCambio
    {
        return TasaCambio::query()->create([
            'moneda_origen_id' => $origenId,
            'moneda_destino_id' => $destinoId,
            'fecha' => $fecha,
            'tasa' => $tasa,
        ]);
    }
}
