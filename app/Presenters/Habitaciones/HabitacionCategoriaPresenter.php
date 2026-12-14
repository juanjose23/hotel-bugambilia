<?php

declare(strict_types=1);

namespace App\Presenters\Habitaciones;

use App\Repository\Models\Habitaciones\Habitacion;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

/**
 * @phpstan-type GrupoCategoria array{
 *     categoria_id: int,
 *     categoria: string,
 *     codigo_categoria: string,
 *     descripcion: string,
 *     ids: array<int, int>,
 *     precios: array<int, float>,
 *     monedas: array<int, string>,
 *     imagenes: array<int, string|null>,
 *     capacidades: array<int, int>,
 *     servicios: array<int, array{id: int, nombre: string}>,
 * }
 */
final class HabitacionCategoriaPresenter
{
    /**
     * Agrupa las habitaciones por categoría acumulando precios, imágenes y capacidades.
     *
     * @param  Collection<int, Habitacion>  $habitaciones
     * @return array<int|string, GrupoCategoria>
     */
    public function agrupar(Collection $habitaciones): array
    {
        /** @var array<int|string, GrupoCategoria> $grupos */
        $grupos = [];

        foreach ($habitaciones as $h) {
            $key = (string) (int) ($h->categoria_id ?? 0);

            if (! isset($grupos[$key])) {
                $grupos[$key] = $this->grupoVacio($h);
            }

            $this->acumular($grupos[$key], $h);
        }

        return $grupos;
    }

    /**
     * @param  array<int, int|string>  $categoriaIds
     * @return Collection<int|string, mixed>
     */
    public function totalesPorCategoria(array $categoriaIds): Collection
    {
        if ($categoriaIds === []) {
            return collect();
        }

        return Habitacion::visiblesWeb()
            ->whereIn('categoria_id', $categoriaIds)
            ->selectRaw('categoria_id, count(*) as total')
            ->groupBy('categoria_id')
            ->pluck('total', 'categoria_id');
    }

    /**
     * @param  array<int|string, GrupoCategoria>  $grupos
     * @param  Collection<int|string, mixed>  $totalesPorCategoria
     * @param  array<int, array{disponibles: int, total: int, disponible: bool}>  $disponibilidadPorCategoria
     * @return array<int, array<string, mixed>>
     */
    public function resultados(array $grupos, Collection $totalesPorCategoria, array $disponibilidadPorCategoria = []): array
    {
        $resultados = [];

        foreach ($grupos as $grupo) {
            $totalValue = $totalesPorCategoria->get($grupo['categoria_id'], 0);
            $total = is_numeric($totalValue) ? (int) $totalValue : 0;
            $disponibilidad = $disponibilidadPorCategoria[$grupo['categoria_id']] ?? null;
            $resultados[] = $this->resultado($grupo, $total, $disponibilidad);
        }

        return $resultados;
    }

    /**
     * @return GrupoCategoria
     */
    private function grupoVacio(Habitacion $h): array
    {
        return [
            'categoria_id' => (int) ($h->categoria_id ?? 0),
            'categoria' => $h->categoria->nombre ?? 'Habitación',
            'codigo_categoria' => $h->categoria->codigo ?? '',
            'descripcion' => $h->descripcion ?? '',
            'ids' => [],
            'precios' => [],
            'monedas' => [],
            'imagenes' => [],
            'capacidades' => [],
            'servicios' => $h->relationLoaded('servicioAsignaciones') ? $h->servicioAsignaciones
                ->filter(static fn ($asignacion): bool => $asignacion->incluido && $asignacion->servicio !== null)
                ->map(static fn ($asignacion): array => ['id' => (int) $asignacion->servicio_id, 'nombre' => (string) $asignacion->servicio?->nombre])
                ->unique('id')->values()->all() : [],
        ];
    }

    /**
     * @param  GrupoCategoria  $grupo
     */
    private function acumular(array &$grupo, Habitacion $h): void
    {
        $grupo['ids'][] = (int) $h->id;

        $precioObj = $h->precios->first();
        if ($precioObj !== null) {
            $grupo['precios'][] = (float) $precioObj->precio;
            if ($precioObj->moneda) {
                $grupo['monedas'][] = $precioObj->moneda->simbolo;
            }
        }

        $imagenObj = $h->imagenes->first();
        $grupo['imagenes'][] = $imagenObj !== null ? $imagenObj->url : null;

        $detalle = $h->detalle;
        $grupo['capacidades'][] = $detalle !== null
            ? (int) ($detalle->capacidad_adultos + $detalle->capacidad_ninos)
            : 2;
    }

    /**
     * @param  GrupoCategoria  $grupo
     * @param  array{disponibles: int, total: int, disponible: bool}|null  $disponibilidad
     * @return array<string, mixed>
     */
    private function resultado(array $grupo, int $total, ?array $disponibilidad = null): array
    {
        $cantidadGrupo = count($grupo['ids']);
        $disponibles = $disponibilidad !== null ? $disponibilidad['disponibles'] : $cantidadGrupo;
        $totalCategoria = $total > 0 ? $total : $cantidadGrupo;
        $disponibleFechas = $disponibilidad !== null ? $disponibilidad['disponible'] : true;
        $precioMin = $grupo['precios'] !== [] ? min($grupo['precios']) : null;
        $simboloMoneda = $grupo['monedas'] !== [] ? $grupo['monedas'][0] : '$';
        $imagen = $this->imagenPrincipal($grupo['imagenes'], $cantidadGrupo);

        return [
            'id' => $grupo['categoria_id'],
            'codigo' => $grupo['codigo_categoria'],
            'slug' => Str::slug($grupo['categoria']).'-'.$grupo['ids'][0],
            'nombre' => $grupo['categoria'],
            'descripcion' => $grupo['descripcion'],
            'categoria' => $grupo['categoria'],
            'precio' => $precioMin,
            'precio_desde' => $precioMin,
            'moneda' => $simboloMoneda,
            'imagen' => $imagen,
            'disponibles' => $disponibles,
            'total' => $totalCategoria,
            'disponible_fechas' => $disponibleFechas,
            'capacidad' => $this->capacidadTexto($grupo['capacidades']),
            'ids' => $grupo['ids'],
            'servicios' => $grupo['servicios'],
        ];
    }

    /**
     * @param  array<int, string|null>  $imagenes
     */
    private function imagenPrincipal(array $imagenes, int $disponibles): string
    {
        foreach ($imagenes as $img) {
            if (is_string($img) && $img !== '') {
                return $img;
            }
        }

        return match ($disponibles % 3) {
            0 => '/images/group-room.jpg',
            1 => '/images/room-detail.jpg',
            default => '/images/main-room.jpg',
        };
    }

    /**
     * @param  array<int, int>  $capacidades
     */
    private function capacidadTexto(array $capacidades): string
    {
        if ($capacidades === []) {
            return '2';
        }

        $capacidadMax = max($capacidades);
        $capacidadMin = min($capacidades);

        return $capacidadMax === $capacidadMin
            ? (string) $capacidadMax
            : "{$capacidadMin}-{$capacidadMax}";
    }
}
