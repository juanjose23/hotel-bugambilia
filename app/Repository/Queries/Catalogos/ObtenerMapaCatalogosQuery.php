<?php

declare(strict_types=1);

namespace App\Repository\Queries\Catalogos;

use App\Repository\Models\Catalogos\Catalogo;
use Illuminate\Support\Facades\Cache;

final class ObtenerMapaCatalogosQuery
{
    public const CACHE_KEY = 'catalogos:mapa';

    private const CACHE_TTL_MINUTOS = 10;

    /**
     * Mapa en memoria de todos los catálogos: id => datos mínimos.
     *
     * @return array<int, array{nombre: string, slug: string, tipo_codigo: string|null}>
     */
    public function ejecutar(): array
    {
        /** @var array<int, array{nombre: string, slug: string, tipo_codigo: string|null}> $mapa */
        $mapa = Cache::remember(
            self::CACHE_KEY,
            now()->addMinutes(self::CACHE_TTL_MINUTOS),
            function (): array {
                $resultado = [];

                Catalogo::query()
                    ->with('catalogoTipo:id,codigo')
                    ->get(['id', 'nombre', 'catalogo_tipo_id'])
                    ->each(function (Catalogo $catalogo) use (&$resultado): void {
                        $codigo = $catalogo->catalogoTipo?->getAttribute('codigo');
                        $nombre = (string) $catalogo->nombre;

                        $resultado[(int) $catalogo->id] = [
                            'nombre' => $nombre,
                            'slug' => strtolower(str_replace(' ', '-', $nombre)),
                            'tipo_codigo' => is_string($codigo) ? $codigo : null,
                        ];
                    });

                return $resultado;
            },
        );

        return $mapa;
    }

    /**
     * @param  array<int, array{nombre: string, slug: string, tipo_codigo: string|null}>|null  $mapa
     */
    public function nombre(int $catalogoId, ?array $mapa = null): string
    {
        $mapa ??= $this->ejecutar();

        return $mapa[$catalogoId]['nombre'] ?? '';
    }

    /**
     * Catálogos cuyo tipo coincida con alguno de los códigos indicados (case-insensitive).
     *
     * @param  array<int, string>  $codigos
     * @param  array<int, array{nombre: string, slug: string, tipo_codigo: string|null}>|null  $mapa
     * @return array<int, array{nombre: string, slug: string, tipo_codigo: string|null}>
     */
    public function porTipos(array $codigos, ?array $mapa = null): array
    {
        $normalizados = array_map(static fn (string $codigo): string => strtolower($codigo), $codigos);

        return array_filter(
            $mapa ?? $this->ejecutar(),
            static fn (array $catalogo): bool => $catalogo['tipo_codigo'] !== null
                && in_array(strtolower($catalogo['tipo_codigo']), $normalizados, true),
        );
    }
}
