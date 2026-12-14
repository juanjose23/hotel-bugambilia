<?php

declare(strict_types=1);

namespace App\Repository\Queries\Monedas;

use App\Repository\Models\Monedas\Moneda;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

final class ObtenerMonedasQuery
{
    public const CACHE_KEY_SIMBOLOS = 'monedas:simbolos';

    private const CACHE_TTL_MINUTOS = 60;

    /** @return Collection<int, Moneda> */
    public function ejecutar(): Collection
    {
        /** @var Collection<int, Moneda> $monedas */
        $monedas = Moneda::query()->get();

        return $monedas;
    }

    /**
     * Mapa id => símbolo de todas las monedas. Se cachea porque cambia muy rara vez.
     *
     * @return array<int, string>
     */
    public function mapaSimbolos(): array
    {
        /** @var array<int, string> $mapa */
        $mapa = Cache::remember(
            self::CACHE_KEY_SIMBOLOS,
            now()->addMinutes(self::CACHE_TTL_MINUTOS),
            function (): array {
                $mapa = [];

                foreach (Moneda::query()->pluck('simbolo', 'id')->all() as $id => $simbolo) {
                    $mapa[(int) $id] = is_string($simbolo) ? $simbolo : '';
                }

                return $mapa;
            },
        );

        return $mapa;
    }

    /**
     * @param  array<int, string>|null  $mapa
     */
    public function simbolo(int $monedaId, ?array $mapa = null): string
    {
        $mapa ??= $this->mapaSimbolos();

        return $mapa[$monedaId] ?? '$';
    }
}
