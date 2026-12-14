<?php

declare(strict_types=1);

namespace App\Interactors\Clientes;

use App\Enums\Reservas\EstadoRecursoReservable;
use App\Repository\Models\Servicios\Servicio;
use App\Repository\Queries\Clientes\CatalogoPortalQuery;

final class ObtenerCatalogoServiciosEstancia
{
    public function __construct(private readonly CotizarServicioPortal $cotizar, private readonly CatalogoPortalQuery $catalogo) {}

    /**
     * @return array<int, array<string, mixed>>
     */
    public function ejecutar(?int $monedaId = null): array
    {
        $servicios = $this->catalogo->servicios();

        return $servicios->map(function (Servicio $s) use ($monedaId): ?array {
            $destino = $monedaId ?? $s->precios->first()?->moneda_id;
            if ($destino === null) {
                return null;
            }
            try {
                $cotizacion = $this->cotizar->ejecutar($s, (int) $destino);
            } catch (\DomainException) {
                return null;
            }
            $precio = $cotizacion['precio_unitario'];
            $monedaSimbolo = $this->catalogo->moneda((int) $destino)->codigo;
            $imagen = $s->imagenes->first() !== null ? (string) $s->imagenes->first()->url : null;

            return [
                'id' => (int) $s->id,
                'nombre' => (string) $s->nombre,
                'codigo' => (string) $s->codigo,
                'descripcion' => $s->descripcion,
                'categoria' => $s->categoria !== null ? (string) $s->categoria->nombre : 'General',
                'categoria_id' => $s->categoria_id,
                'precio' => $precio,
                'moneda_simbolo' => $monedaSimbolo,
                'imagen' => $imagen,
                'requiere_reserva' => (bool) $s->reservable_id,
                'disponible' => $s->reservable_id === null || $s->reservable?->estado === EstadoRecursoReservable::ACTIVO,
            ];
        })->filter()->values()->all();
    }
}
