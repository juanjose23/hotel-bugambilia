<?php

declare(strict_types=1);

namespace App\Repository\Queries\Servicios;

use App\Repository\Models\Servicios\Servicio;
use App\Repository\Queries\Catalogos\ObtenerMapaCatalogosQuery;
use App\Repository\Queries\Monedas\ObtenerMonedasQuery;

final class ObtenerServiciosHomeQuery
{
    public function __construct(
        private readonly ObtenerMapaCatalogosQuery $catalogos,
        private readonly ObtenerMonedasQuery $monedas,
    ) {}

    /**
     * @return array<int, array<string, mixed>>
     */
    public function ejecutar(int $limite = 4): array
    {
        $servicios = Servicio::query()
            ->with([
                'imagenes:id,imagenable_id,imagenable_type,url',
                'precios:id,priceable_id,priceable_type,precio,moneda_id',
            ])
            ->activos()
            ->where('web', true)
            ->take($limite)
            ->get(['id', 'codigo', 'nombre', 'descripcion', 'categoria_id']);

        $mapaCatalogos = $this->catalogos->ejecutar();
        $mapaMonedas = $this->monedas->mapaSimbolos();

        return $servicios
            ->map(fn (Servicio $s): array => $this->mapear($s, $mapaCatalogos, $mapaMonedas))
            ->values()
            ->all();
    }

    /**
     * @param  array<int, array{nombre: string, slug: string, tipo_codigo: string|null}>  $mapaCatalogos
     * @param  array<int, string>  $mapaMonedas
     * @return array<string, mixed>
     */
    private function mapear(Servicio $s, array $mapaCatalogos, array $mapaMonedas): array
    {
        $precioObj = $s->precios->first();
        $imagen = $s->imagenes->first();

        $urlImagen = null;
        if ($imagen && ! empty($imagen->url)) {
            $url = trim((string) $imagen->url);
            $urlImagen = (str_starts_with($url, 'http://') || str_starts_with($url, 'https://') || str_starts_with($url, '/'))
                ? $url
                : '/storage/'.ltrim($url, '/');
        }

        return [
            'id' => $s->id,
            'codigo' => $s->codigo,
            'slug' => $s->slug ?? (string) $s->id,
            'nombre' => $s->nombre,
            'descripcion' => $s->descripcion ?? '',
            'categoria' => $this->catalogos->nombre((int) $s->categoria_id, $mapaCatalogos),
            'precio' => $precioObj ? (float) $precioObj->precio : null,
            'moneda' => $precioObj !== null
                ? $this->monedas->simbolo((int) $precioObj->moneda_id, $mapaMonedas)
                : '$',
            'imagen' => $urlImagen ?? '',
        ];
    }
}
