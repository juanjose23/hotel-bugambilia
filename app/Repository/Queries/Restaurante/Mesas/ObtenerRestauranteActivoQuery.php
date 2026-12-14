<?php

declare(strict_types=1);

namespace App\Repository\Queries\Restaurante\Mesas;

use App\Repository\Models\Espacios\Espacio;
use Illuminate\Support\Facades\Cache;

final class ObtenerRestauranteActivoQuery
{
    public const CACHE_KEY_PUBLICO = 'restaurante:publico:activo';

    public const CACHE_KEY_ACTIVO = 'restaurante:activo';

    public const CACHE_TTL_MINUTOS = 10;

    public function ejecutar(): bool
    {
        return Cache::remember(
            self::CACHE_KEY_ACTIVO,
            now()->addMinutes(self::CACHE_TTL_MINUTOS),
            static fn (): bool => Espacio::tieneRestauranteActivo(),
        );
    }

    public function ejecutarParaWeb(): bool
    {
        return Cache::remember(
            self::CACHE_KEY_PUBLICO,
            now()->addMinutes(self::CACHE_TTL_MINUTOS),
            static fn (): bool => Espacio::tieneRestaurantePublico(),
        );
    }
}
