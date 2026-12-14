<?php

declare(strict_types=1);

namespace App\Interactors\Home;

use App\Interactors\Promociones\ObtenerPromociones;
use App\Repository\Queries\Espacios\ObtenerEspaciosHomeQuery;
use App\Repository\Queries\Habitaciones\ObtenerFiltrosHomeQuery;
use App\Repository\Queries\Habitaciones\ObtenerHabitacionesHomeQuery;
use App\Repository\Queries\Servicios\ObtenerServiciosHomeQuery;
use App\Support\Barcode\Support\HotelInfo;
use Illuminate\Support\Facades\Cache;

final class ObtenerDatosHome
{
    private const CACHE_KEY = 'home:datos:v2';

    private const CACHE_TTL_MINUTOS = 5;

    public function __construct(
        private readonly ObtenerHabitacionesHomeQuery $habitacionesQuery,
        private readonly ObtenerFiltrosHomeQuery $filtrosQuery,
        private readonly ObtenerServiciosHomeQuery $serviciosQuery,
        private readonly ObtenerEspaciosHomeQuery $espaciosQuery,
        private readonly ObtenerPromociones $promociones,
    ) {}

    /**
     * @return array{
     *     hotelInfo: array<string, mixed>,
     *     habitaciones: array<int, array<string, mixed>>,
     *     servicios: array<int, array<string, mixed>>,
     *     espacios: array<int, array<string, mixed>>,
     *     filtrosDisponibles: array{
     *         categorias: array<int, array{id: int, nombre: string, slug: string, habitaciones_count: int}>,
     *         vistas: array<int, string>,
     *         servicios: array<int, array{id: int, nombre: string, slug: string, categoria: string}>,
     *         capacidades: array<int, int>,
     *         precioMin: float,
     *         precioMax: float
     *     },
     *     promociones: array<int, array<string, mixed>>
     * }
     */
    public function ejecutar(): array
    {
        return Cache::remember(
            self::CACHE_KEY,
            now()->addMinutes(self::CACHE_TTL_MINUTOS),
            fn (): array => [
                'hotelInfo' => HotelInfo::getInfo(),
                'habitaciones' => $this->habitacionesQuery->ejecutar(),
                'servicios' => $this->serviciosQuery->ejecutar(),
                'espacios' => $this->espaciosQuery->ejecutar(),
                'filtrosDisponibles' => $this->filtrosQuery->ejecutar(),
                'promociones' => $this->promociones->soloPromociones(6),
            ],
        );
    }
}
