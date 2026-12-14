<?php

declare(strict_types=1);

namespace App\Repository\Queries\Monedas;

use App\Repository\Models\Monedas\Moneda;
use Illuminate\Support\Facades\Cache;

final class ObtenerMonedaPredeterminadaQuery
{
    public const CACHE_KEY = 'monedas:predeterminada:v2';

    private const CACHE_TTL_MINUTOS = 60;

    public function ejecutar(): ?Moneda
    {
        /** @var array<string, mixed>|null $atributos */
        $atributos = Cache::remember(
            self::CACHE_KEY,
            now()->addMinutes(self::CACHE_TTL_MINUTOS),
            function (): ?array {
                $predeterminada = Moneda::query()
                    ->where('es_predeterminada', true)
                    ->first();

                if (! $predeterminada instanceof Moneda) {
                    $predeterminada = Moneda::query()->first();
                }

                return $predeterminada instanceof Moneda
                    ? $predeterminada->getAttributes()
                    : null;
            },
        );

        if (! is_array($atributos)) {
            return null;
        }

        // Se rehidrata en memoria: nunca se serializa un modelo Eloquent en la caché.
        $moneda = Moneda::hydrate([$atributos])->first();

        return $moneda instanceof Moneda ? $moneda : null;
    }
}
