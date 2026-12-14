<?php

declare(strict_types=1);

namespace App\Repository\Queries\Habitaciones;

use App\Repository\Models\Habitaciones\Habitacion;
use App\Repository\Queries\Catalogos\ObtenerMapaCatalogosQuery;
use App\Repository\Queries\Monedas\ObtenerMonedasQuery;

final class ObtenerHabitacionesHomeQuery
{
    public function __construct(
        private readonly ObtenerMapaCatalogosQuery $catalogos,
        private readonly ObtenerMonedasQuery $monedas,
    ) {}

    /**
     * @return array<int, array<string, mixed>>
     */
    public function ejecutar(int $limite = 12): array
    {
        $habitaciones = Habitacion::query()
            ->with([
                'detalle:id,habitacion_id,capacidad_adultos,capacidad_ninos',
                'imagenes:id,imagenable_id,imagenable_type,url',
                'precios:id,priceable_id,priceable_type,precio,moneda_id',
                'servicioAsignaciones:id,serviceable_id,serviceable_type,servicio_id',
                'servicioAsignaciones.servicio:id,nombre',
            ])
            ->visiblesWeb()
            ->orderBy('id', 'asc')
            ->take($limite)
            ->get(['id', 'codigo', 'numero', 'slug', 'nombre', 'descripcion', 'categoria_id']);

        $mapaCatalogos = $this->catalogos->ejecutar();
        $mapaMonedas = $this->monedas->mapaSimbolos();

        return $habitaciones
            ->map(fn (Habitacion $h): array => $this->mapear($h, $mapaCatalogos, $mapaMonedas))
            ->values()
            ->all();
    }

    /**
     * @param  array<int, array{nombre: string, slug: string, tipo_codigo: string|null}>  $mapaCatalogos
     * @param  array<int, string>  $mapaMonedas
     * @return array<string, mixed>
     */
    private function mapear(Habitacion $h, array $mapaCatalogos, array $mapaMonedas): array
    {
        $precioObj = $h->precios->first();
        $precio = $precioObj !== null ? (float) $precioObj->precio : 0.00;
        $moneda = $precioObj !== null
            ? $this->monedas->simbolo((int) $precioObj->moneda_id, $mapaMonedas)
            : '$';

        $detalle = $h->detalle;
        $capacidad = $detalle ? (int) ($detalle->capacidad_adultos + $detalle->capacidad_ninos) : 2;

        $imagenes = $h->imagenes->map(function ($img): ?string {
            $url = trim((string) $img->url);
            if ($url === '') {
                return null;
            }
            if (str_starts_with($url, 'http://') || str_starts_with($url, 'https://') || str_starts_with($url, '/')) {
                return $url;
            }

            return '/storage/'.ltrim($url, '/');
        })->filter()->values()->all();

        $servicios = $h->servicioAsignaciones
            ->map(fn ($sa) => $sa->servicio)
            ->filter()
            ->map(fn ($s) => [
                'id' => $s->id,
                'nombre' => $s->nombre,
            ])
            ->values()
            ->all();

        $serviciosIds = array_column($servicios, 'id');

        return [
            'id' => $h->id,
            'codigo' => $h->codigo,
            'numero' => $h->numero,
            'slug' => $h->slug,
            'nombre' => $h->nombre,
            'descripcion' => $h->descripcion ?? '',
            'categoria' => $this->catalogos->nombre((int) $h->categoria_id, $mapaCatalogos),
            'precio' => $precio,
            'precio_desde' => $precio,
            'moneda' => $moneda,
            'capacidad' => $capacidad,
            'imagen' => $imagenes[0] ?? null,
            'imagenes' => $imagenes,
            'servicios' => $servicios,
            'servicios_ids' => $serviciosIds,
        ];
    }
}
