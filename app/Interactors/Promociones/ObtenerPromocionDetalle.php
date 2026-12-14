<?php

declare(strict_types=1);

namespace App\Interactors\Promociones;

use App\Presenters\Promociones\PromocionPresenter;
use App\Repository\Queries\Promociones\ObtenerOpcionesReservaPromocionQuery;
use App\Repository\Queries\Reservas\ObtenerPromocionReservaQuery;
use InvalidArgumentException;

final readonly class ObtenerPromocionDetalle
{
    public function __construct(
        private ObtenerPromocionReservaQuery $promociones,
        private ObtenerOpcionesReservaPromocionQuery $opciones,
        private PromocionPresenter $presenter,
    ) {}

    /**
     * @return array{
     *     promocion: array<string, mixed>,
     *     opciones: list<array{key: string, tipo: string, recurso_id: int, nombre: string, necesita_salida: bool}>
     * }
     */
    public function ejecutar(string $codigo): array
    {
        try {
            $promocion = $this->promociones->vigente($codigo, publica: true);
        } catch (InvalidArgumentException) {
            throw new InvalidArgumentException('La promoción ya no está disponible.');
        }

        $promocion->loadMissing('tipo', 'imagenes', 'beneficios', 'items.item', 'precios.moneda');

        return [
            'promocion' => $this->presenter->presentar($promocion),
            'opciones' => $this->opciones->ejecutar($promocion),
        ];
    }
}
