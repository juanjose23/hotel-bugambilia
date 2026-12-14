<?php

declare(strict_types=1);

namespace App\Repository\Queries\Restaurante\Mesas;

use App\Enums\HabitacionesEspacios\TipoEspacio;
use App\Repository\Models\Espacios\Espacio;

final class ObtenerMesaQuery
{
    public function porId(int $mesaId): ?Espacio
    {
        return Espacio::query()->with('padre')->where('tipo', TipoEspacio::MESA)->find($mesaId);
    }
}
