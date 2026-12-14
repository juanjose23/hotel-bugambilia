<?php

declare(strict_types=1);

namespace App\Interactors\Servicios;

use App\Enums\Reservas\EstadoRecursoReservable;
use App\Repository\Models\Servicios\Servicio;
use App\Repository\Queries\Reservas\ObtenerTarifasReservaQuery;
use Illuminate\Support\Str;

final class ObtenerServicioDetalle
{
    public function __construct(private readonly ObtenerTarifasReservaQuery $tarifas) {}

    /**
     * @return array{service: array<string, mixed>}
     */
    public function ejecutar(string $slug): array
    {
        $servicio = $this->resolverServicio($slug);

        if (! $servicio instanceof Servicio) {
            abort(404, 'Servicio no encontrado.');
        }

        $precioObj = $servicio->precios->first();
        $imagenesUrls = $this->resolverImagenes($servicio);
        $politicasData = $this->formatearPoliticas($servicio);

        return [
            'service' => [
                'id' => $servicio->id,
                'codigo' => $servicio->codigo,
                'slug' => Str::slug($servicio->nombre).'-'.$servicio->id,
                'nombre' => $servicio->nombre,
                'descripcion' => $servicio->descripcion,
                'categoria' => $servicio->categoria->nombre ?? 'Servicio General',
                'precio' => $precioObj ? (float) $precioObj->precio : null,
                'moneda' => $precioObj->moneda->simbolo ?? '$',
                'imagenes' => $imagenesUrls,
                'icono' => $servicio->icono,
                'politicas' => $politicasData,
                'reserva_en_linea' => ($servicio->reservable_id === null
                    || $servicio->reservable?->estado === EstadoRecursoReservable::ACTIVO)
                    && $this->tarifas->servicio($servicio->id) > 0,
                'duracion_minutos' => $servicio->reservable?->duracion_minutos,
            ],
        ];
    }

    private function resolverServicio(string $slug): ?Servicio
    {
        $query = Servicio::with(['categoria', 'imagenes', 'precios.moneda', 'politicas', 'reservable'])->activos()->where('web', true);

        if (is_numeric($slug)) {
            $servicio = (clone $query)->find((int) $slug);
            if ($servicio !== null) {
                return $servicio;
            }
        }

        if (preg_match('/-(\d+)$/', $slug, $matches)) {
            $servicio = (clone $query)->find((int) $matches[1]);
            if ($servicio !== null) {
                return $servicio;
            }
        }

        $servicios = $query->get();

        return $servicios->first(function (Servicio $servicio) use ($slug): bool {
            if ($servicio->codigo === $slug) {
                return true;
            }

            return Str::slug($servicio->nombre) === $slug || (Str::slug($servicio->nombre).'-'.$servicio->id) === $slug;
        });
    }

    /**
     * @return array<int, string>
     */
    private function resolverImagenes(Servicio $servicio): array
    {
        /** @var array<int, string> $urls */
        $urls = $servicio->imagenes->map(function ($img): string {
            $url = trim((string) $img->url);

            return match (true) {
                str_starts_with($url, 'http://'), str_starts_with($url, 'https://'), str_starts_with($url, '/') => $url,
                default => '/storage/'.ltrim($url, '/'),
            };
        })->values()->toArray();

        if ($urls !== []) {
            return $urls;
        }

        $cat = strtolower($servicio->categoria->nombre ?? '');
        $name = strtolower($servicio->nombre);

        return [match (true) {
            str_contains($cat, 'gastro') || str_contains($cat, 'restaurante') || str_contains($name, 'desayuno') || str_contains($name, 'cena') => '/images/service-kitchen.webp',
            str_contains($cat, 'piscina') || str_contains($name, 'piscina') => '/images/service-pool.webp',
            str_contains($cat, 'bar') || str_contains($name, 'bar') => '/images/service-bartender.webp',
            str_contains($cat, 'evento') || str_contains($name, 'evento') => '/images/service-events.webp',
            default => '/images/terrace.webp',
        }];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function formatearPoliticas(Servicio $servicio): array
    {
        /** @var array<int, array<string, mixed>> $politicas */
        $politicas = $servicio->politicas->map(fn ($p): array => [
            'id' => $p->id,
            'nombre' => (string) ($p->nombre ?? ''),
            'descripcion' => $p->descripcion,
            'tipo' => 'Politica',
        ])->values()->toArray();

        return $politicas;
    }
}
