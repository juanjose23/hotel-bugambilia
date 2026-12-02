<?php

declare(strict_types=1);

namespace App\Interactors\Clientes;

use App\BusinessLogic\Monedas\ConvertirMoneda;
use App\Enums\Shared\EstadoGeneral;
use App\Repository\Models\Servicios\Servicio;
use App\Repository\Models\Shared\Precio;
use DomainException;

final readonly class CotizarServicioPortal
{
    public function __construct(private ConvertirMoneda $convertir) {}

    /** @return array{precio_unitario: float, moneda_id: int, precio_origen: float, moneda_origen_id: int} */
    public function ejecutar(Servicio $servicio, int $monedaId): array
    {
        $vigentes = $servicio->precios->filter(fn (Precio $p): bool => $p->estado === EstadoGeneral::Activo
            && $p->fecha_inicio->startOfDay()->lte(today())
            && ($p->fecha_fin === null || $p->fecha_fin->endOfDay()->gte(now()))
            && $p->moneda !== null && is_finite((float) $p->precio) && (float) $p->precio >= 0)
            ->sortByDesc('fecha_inicio')->sortByDesc('es_oferta');
        $precio = $vigentes->firstWhere('moneda_id', $monedaId) ?? $vigentes->first();
        if ($precio === null) {
            throw new DomainException('El servicio no tiene una tarifa vigente.');
        }

        return ['precio_unitario' => $this->convertir->entre((float) $precio->precio, (int) $precio->moneda_id, $monedaId),
            'moneda_id' => $monedaId, 'precio_origen' => (float) $precio->precio, 'moneda_origen_id' => (int) $precio->moneda_id];
    }
}
