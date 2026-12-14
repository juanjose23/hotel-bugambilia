<?php

declare(strict_types=1);

namespace App\Repository\Queries\Clientes;

use App\Repository\Models\Habitaciones\Habitacion;
use App\Repository\Models\Monedas\Moneda;
use App\Repository\Models\Servicios\Servicio;
use Illuminate\Database\Eloquent\Collection;

final class CatalogoPortalQuery
{
    /** @return Collection<int, Servicio> */
    public function servicios(): Collection
    {
        return Servicio::with(['categoria', 'precios.moneda', 'imagenes', 'reservable'])->activos()->get();
    }

    public function habitacionNombre(int $id): string
    {
        return (string) Habitacion::findOrFail($id)->nombre;
    }

    public function moneda(int $id): Moneda
    {
        return Moneda::findOrFail($id);
    }

    /** @return array<int, array{id: int, nombre: string}> */
    public function habitaciones(): array
    {
        return Habitacion::query()->orderBy('nombre')->get(['id', 'nombre'])->map(fn (Habitacion $h): array => ['id' => $h->id, 'nombre' => $h->nombre])->all();
    }
}
