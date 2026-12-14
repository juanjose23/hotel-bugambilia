<?php

declare(strict_types=1);

namespace App\Presenters\Sitio;

use App\Actions\Shared\ResolverUrlImagen;

final class AcercaDePresenter
{
    public function __construct(
        private readonly ResolverUrlImagen $resolverUrlImagen,
    ) {}

    /**
     * @param  array<string, mixed>  $datos
     * @return array<string, mixed>
     */
    public function presentar(array $datos): array
    {
        $galeriaDatos = $datos['galeria'] ?? [];
        $galeria = is_array($galeriaDatos) ? array_map(
            function (mixed $item): array {
                $item = is_array($item) ? $item : [];
                $imagen = $item['imagen'] ?? '/images/hero-main.webp';

                return [
                    'id' => $item['id'] ?? null,
                    'imagen' => $this->resolverUrlImagen->ejecutar(is_string($imagen) ? $imagen : null),
                    'alt' => $item['alt'] ?? '',
                ];
            },
            $galeriaDatos,
        ) : [];

        $equipoDatos = $datos['equipo'] ?? [];
        $equipo = is_array($equipoDatos) ? array_map(
            function (mixed $miembro): array {
                $miembro = is_array($miembro) ? $miembro : [];
                $imagen = $miembro['imagen'] ?? '/images/hero-main.webp';

                return [
                    'id' => $miembro['id'] ?? null,
                    'nombre' => $miembro['nombre'] ?? '',
                    'cargo' => $miembro['cargo'] ?? '',
                    'descripcion' => $miembro['descripcion'] ?? '',
                    'imagen' => $this->resolverUrlImagen->ejecutar(is_string($imagen) ? $imagen : null),
                ];
            },
            $equipoDatos,
        ) : [];

        return [
            'hotelInfo' => $datos['hotelInfo'] ?? [],
            'historia' => $datos['historia'] ?? '',
            'mision' => $datos['mision'] ?? '',
            'vision' => $datos['vision'] ?? '',
            'valores' => $datos['valores'] ?? [],
            'equipo' => $equipo,
            'galeria' => $galeria,
        ];
    }
}
