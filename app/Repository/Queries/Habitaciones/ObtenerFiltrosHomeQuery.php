<?php

declare(strict_types=1);

namespace App\Repository\Queries\Habitaciones;

use App\Repository\Models\Habitaciones\DetalleHabitacion;
use App\Repository\Models\Habitaciones\Habitacion;
use App\Repository\Models\Servicios\Servicio;
use App\Repository\Queries\Catalogos\ObtenerMapaCatalogosQuery;
use Illuminate\Database\Eloquent\Builder;

final class ObtenerFiltrosHomeQuery
{
    private const CODIGOS_CATEGORIA = ['CATEGORIA_HABITACION', 'categoria_habitacion'];

    private const CODIGOS_VISTA = ['TIPO_VISTA', 'tipo_vista'];

    public function __construct(
        private readonly ObtenerMapaCatalogosQuery $catalogos,
    ) {}

    /**
     * @return array{
     *     categorias: array<int, array{id: int, nombre: string, slug: string, habitaciones_count: int}>,
     *     vistas: array<int, string>,
     *     servicios: array<int, array{id: int, nombre: string, slug: string, categoria: string}>,
     *     capacidades: array<int, int>,
     *     precioMin: float,
     *     precioMax: float
     * }
     */
    public function ejecutar(): array
    {
        $mapaCatalogos = $this->catalogos->ejecutar();
        $rangoPrecios = $this->rangoPrecios();

        return [
            'categorias' => $this->categorias($mapaCatalogos),
            'vistas' => $this->vistas($mapaCatalogos),
            'servicios' => $this->servicios($mapaCatalogos),
            'capacidades' => $this->capacidades(),
            'precioMin' => $rangoPrecios[0],
            'precioMax' => $rangoPrecios[1],
        ];
    }

    /**
     * @param  array<int, array{nombre: string, slug: string, tipo_codigo: string|null}>  $mapaCatalogos
     * @return array<int, array{id: int, nombre: string, slug: string, habitaciones_count: int}>
     */
    private function categorias(array $mapaCatalogos): array
    {
        $conteoPorCategoria = Habitacion::query()
            ->visiblesWeb()
            ->selectRaw('categoria_id, count(*) as total')
            ->groupBy('categoria_id')
            ->pluck('total', 'categoria_id');

        $categorias = [];

        foreach ($this->catalogos->porTipos(self::CODIGOS_CATEGORIA, $mapaCatalogos) as $id => $catalogo) {
            $total = $conteoPorCategoria[$id] ?? 0;

            $categorias[] = [
                'id' => $id,
                'nombre' => $catalogo['nombre'],
                'slug' => $catalogo['slug'],
                'habitaciones_count' => is_numeric($total) ? (int) $total : 0,
            ];
        }

        return $categorias;
    }

    /**
     * @param  array<int, array{nombre: string, slug: string, tipo_codigo: string|null}>  $mapaCatalogos
     * @return array<int, string>
     */
    private function vistas(array $mapaCatalogos): array
    {
        return collect($this->catalogos->porTipos(self::CODIGOS_VISTA, $mapaCatalogos))
            ->pluck('nombre')
            ->map(fn (mixed $nombre): string => is_string($nombre) ? $nombre : '')
            ->filter()
            ->values()
            ->all();
    }

    /**
     * @param  array<int, array{nombre: string, slug: string, tipo_codigo: string|null}>  $mapaCatalogos
     * @return array<int, array{id: int, nombre: string, slug: string, categoria: string}>
     */
    private function servicios(array $mapaCatalogos): array
    {
        return Servicio::query()
            ->where(function (Builder $query): void {
                $query->whereHas('servicioAsignaciones', function (Builder $asignaciones): void {
                    $asignaciones->whereHasMorph('serviceable', Habitacion::class, function (Builder $habitaciones): void {
                        $habitaciones->visiblesWeb();
                    });
                })->orWhere('web', true);
            })
            ->activos()
            ->get(['id', 'nombre', 'categoria_id'])
            ->unique('id')
            ->map(fn (Servicio $servicio): array => [
                'id' => (int) $servicio->id,
                'nombre' => (string) $servicio->nombre,
                'slug' => (string) ($servicio->slug ?? (string) $servicio->id),
                'categoria' => $this->catalogos->nombre((int) $servicio->categoria_id, $mapaCatalogos) ?: 'Servicio',
            ])
            ->values()
            ->all();
    }

    /**
     * @return array<int, int>
     */
    private function capacidades(): array
    {
        $capacidades = DetalleHabitacion::query()
            ->whereIn('habitacion_id', Habitacion::query()->visiblesWeb()->select('id'))
            ->selectRaw('DISTINCT (capacidad_adultos + capacidad_ninos) AS capacidad')
            ->orderBy('capacidad')
            ->pluck('capacidad')
            ->map(fn (mixed $capacidad): int => is_numeric($capacidad) ? (int) $capacidad : 0)
            ->values()
            ->all();

        return ! empty($capacidades) ? $capacidades : [1, 2, 3, 4];
    }

    /**
     * @return array{0: float, 1: float}
     */
    private function rangoPrecios(): array
    {
        $rango = Habitacion::query()
            ->visiblesWeb()
            ->withMin('precios', 'precio')
            ->withMax('precios', 'precio')
            ->first(['id']);

        $precioMin = $rango?->getAttribute('precios_min_precio');
        $precioMax = $rango?->getAttribute('precios_max_precio');

        return [
            is_numeric($precioMin) ? (float) $precioMin : 0.0,
            is_numeric($precioMax) ? (float) $precioMax : 0.0,
        ];
    }
}
