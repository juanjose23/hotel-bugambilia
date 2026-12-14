<?php

declare(strict_types=1);

namespace App\Repository\Queries\Clientes;

use App\Repository\Models\Reservas\Reserva;

final class DetalleReservaPortalQuery
{
    public function ejecutar(int $reservaId): ?Reserva
    {
        return Reserva::find($reservaId);
    }

    public function cargarDetalle(Reserva $reserva): void
    {
        $reserva->loadMissing([
            'habitacion.categoria',
            'habitacion.imagenes',
            'habitacion.servicioAsignaciones.servicio',
            'espacio',
            'moneda',
            'cuentas.detalles',
            'cuentas.moneda',
            'cuentas.pagos.devoluciones',
            'cuentas.pagos.moneda',
            'detalles.reservable.habitacion',
        ]);
        foreach ($reserva->cuentas as $cuenta) {
            $cuenta->setRelation('reserva', $reserva);
        }
    }

    /** @return array<string, mixed>|null */
    public function cancelacion(Reserva $reserva): ?array
    {
        return $reserva->ultimaEntradaBitacora('cancelacion');
    }
}
