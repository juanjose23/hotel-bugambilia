<?php

declare(strict_types=1);

namespace App\Interactors\Habitaciones;

use App\Presenters\Habitaciones\HabitacionCategoriaPresenter;
use App\Repository\Models\Habitaciones\Habitacion;
use App\Repository\Queries\Habitaciones\ObtenerHabitacionesWebQuery;
use App\Repository\Queries\Reservas\ObtenerDiasAgotadosHabitacionQuery;
use Carbon\CarbonImmutable;
use Illuminate\Pagination\LengthAwarePaginator;

final readonly class ObtenerHabitaciones
{
    public function __construct(
        private HabitacionCategoriaPresenter $categoriaPresenter,
        private ObtenerHabitacionesWebQuery $habitacionesQuery,
        private ObtenerDiasAgotadosHabitacionQuery $diasAgotadosQuery,
    ) {}

    /**
     * @return LengthAwarePaginator<int, array<string, mixed>>
     */
    public function ejecutar(
        int $perPage = 6,
        ?string $categoria = null,
        ?string $busqueda = null,
        ?int $huespedes = null,
        ?CarbonImmutable $checkIn = null,
        ?CarbonImmutable $checkOut = null,
        ?float $precioMin = null,
        ?float $precioMax = null,
        ?int $servicioId = null,
        string $orden = '',
        int $ninos = 0,
    ): LengthAwarePaginator {
        $habitaciones = $this->habitacionesQuery->obtenerConFiltros($categoria, $busqueda, $huespedes === null && $ninos === 0 ? null : max(1, $huespedes ?? 1) + $ninos, $servicioId);

        if ($precioMin !== null || $precioMax !== null) {
            $habitaciones = $habitaciones->filter(static function (Habitacion $habitacion) use ($precioMin, $precioMax): bool {
                $precio = $habitacion->precios->first()?->precio;

                return $precio !== null
                    && ($precioMin === null || $precio >= $precioMin)
                    && ($precioMax === null || $precio <= $precioMax);
            });
        }

        $grupos = $this->categoriaPresenter->agrupar($habitaciones);
        $totales = $this->categoriaPresenter->totalesPorCategoria(array_keys($grupos));
        $categoriaIds = array_map(static fn (int|string $id): int => (int) $id, array_keys($grupos));
        $idsPorCategoria = ($precioMin !== null || $precioMax !== null || $servicioId !== null)
            ? array_map(static fn (array $grupo): array => $grupo['ids'], $grupos)
            : [];
        $disponibilidad = $this->calcularDisponibilidad($categoriaIds, $huespedes, $checkIn, $checkOut, $idsPorCategoria, $ninos);

        $resultados = $this->categoriaPresenter->resultados($grupos, $totales, $disponibilidad);

        if ($checkIn !== null && $checkOut !== null) {
            $resultados = array_values(array_filter(
                $resultados,
                static fn (array $resultado): bool => ($resultado['disponible_fechas'] ?? true) === true,
            ));
        }

        if ($orden === 'precio-asc' || $orden === 'precio-desc') {
            usort($resultados, static function (array $a, array $b) use ($orden): int {
                if ($a['precio'] === null || $b['precio'] === null) {
                    return ($a['precio'] === null) <=> ($b['precio'] === null);
                }

                return $orden === 'precio-asc' ? $a['precio'] <=> $b['precio'] : $b['precio'] <=> $a['precio'];
            });
        }

        return $this->paginar($resultados, $perPage);
    }

    /**
     * @return array<int, string>
     */
    public function categorias(): array
    {
        return $this->habitacionesQuery->obtenerCategoriasActivas();
    }

    /**
     * Calcula la disponibilidad real por categoria para un rango de fechas.
     * La disponibilidad depende del calendario de reservas, no del estado operativo.
     *
     * @param  array<int, int>  $categoriaIds
     * @param  array<int|string, array<int, int>>  $idsPorCategoria
     * @return array<int, array{disponibles: int, total: int, disponible: bool}>
     */
    private function calcularDisponibilidad(
        array $categoriaIds,
        ?int $huespedes,
        ?CarbonImmutable $checkIn,
        ?CarbonImmutable $checkOut,
        array $idsPorCategoria,
        int $ninos,
    ): array {
        if ($checkIn === null || $checkOut === null || $checkOut->lessThanOrEqualTo($checkIn)) {
            return [];
        }

        $adultos = $huespedes !== null && $huespedes > 0 ? $huespedes : 1;
        $disponibilidad = [];

        foreach ($categoriaIds as $categoriaId) {
            if ($categoriaId <= 0) {
                continue;
            }

            $resultado = $this->diasAgotadosQuery->porCategoria(
                categoriaId: $categoriaId,
                inicio: $checkIn,
                fin: $checkOut,
                adultos: $adultos,
                ninos: $ninos,
                limitarHabitaciones: $idsPorCategoria[$categoriaId] ?? null,
            );

            $total = (int) $resultado['total_habitaciones'];
            $disponibles = $total;

            foreach ($resultado['ocupacion_por_dia'] as $dia) {
                $disponibles = min($disponibles, (int) $dia['disponibles']);
            }

            $disponibilidad[$categoriaId] = [
                'disponibles' => $disponibles,
                'total' => $total,
                'disponible' => $disponibles > 0,
            ];
        }

        return $disponibilidad;
    }

    /**
     * @param  array<int, array<string, mixed>>  $resultados
     * @return LengthAwarePaginator<int, array<string, mixed>>
     */
    private function paginar(array $resultados, int $perPage): LengthAwarePaginator
    {
        $pageParam = request()->get('page', '1');
        $pagina = max(1, is_numeric($pageParam) ? (int) $pageParam : 1);
        $totalItems = count($resultados);
        $offset = ($pagina - 1) * $perPage;
        $itemsPagina = array_slice($resultados, $offset, $perPage);

        return new LengthAwarePaginator(
            items: $itemsPagina,
            total: $totalItems,
            perPage: $perPage,
            currentPage: $pagina,
            options: ['path' => request()->url(), 'query' => request()->query()],
        );
    }
}
