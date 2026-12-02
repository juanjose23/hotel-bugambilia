<?php

declare(strict_types=1);

namespace App\Repository\Queries\Clientes;

use App\Repository\Models\Reservas\Reserva;

final class DetalleReservaPortalQuery
{
    public function ejecutar(int $reservaId): ?Reserva
    {
        return Reserva::with([
            'huespedes',
            'habitacion.categoria',
            'habitacion.imagenes',
            'habitacion.servicioAsignaciones.servicio',
            'espacio',
            'moneda',
            'cuentas.detalles.moneda',
            'cuentas.moneda',
            'cuentas.reserva',
            'cuentas.facturas',
            'cuentas.pagos.devoluciones',
            'cuentas.cargos.moneda',
            'cuentas.pagos.moneda',
            'detalles.huespedes',
            'detalles.reservable.habitacion',
        ])->find($reservaId);
    }

    /** @return array<string, mixed>|null */
    public function cancelacion(Reserva $reserva): ?array
    {
        return $reserva->ultimaEntradaBitacora('cancelacion');
    }
}
