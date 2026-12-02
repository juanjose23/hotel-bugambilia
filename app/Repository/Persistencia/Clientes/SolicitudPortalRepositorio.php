<?php

declare(strict_types=1);

namespace App\Repository\Persistencia\Clientes;

use App\Repository\Models\Clientes\SolicitudPortal;
use App\Repository\Models\Reservas\RecursoReservable;
use App\Repository\Models\Reservas\Reserva;
use Illuminate\Database\Eloquent\Collection;

final class SolicitudPortalRepositorio
{
    /** @param array<string, mixed> $datos */
    public function crear(array $datos): SolicitudPortal
    {
        return SolicitudPortal::create($datos);
    }

    public function bloquearRecurso(int $id): RecursoReservable
    {
        return RecursoReservable::query()->lockForUpdate()->findOrFail($id);
    }

    public function conflictoHorario(int $recursoId, \DateTimeInterface $inicio, \DateTimeInterface $fin, int $excluir): bool
    {
        return SolicitudPortal::query()->where('reservable_id', $recursoId)->where('id', '!=', $excluir)
            ->whereIn('estado', ['programada', 'en_atencion'])->where('programada_para', '<', $fin)->where('programada_hasta', '>', $inicio)->exists();
    }

    public function bloquear(int $id): SolicitudPortal
    {
        return SolicitudPortal::query()->lockForUpdate()->findOrFail($id);
    }

    /** @return array<string, mixed> */
    public function datosCambio(Reserva $reserva): array
    {
        $datos = $reserva->only(['cliente_id', 'nombre_cliente', 'email_cliente', 'telefono_cliente', 'habitacion_id', 'espacio_id', 'servicio_id', 'adultos', 'ninos', 'promocion_id', 'solicita_cuenta', 'limite_cuenta_solicitado']);
        $datos['tipo_reserva'] = $reserva->tipo_reserva->value;
        $datos['fecha_check_in'] = $reserva->fecha_check_in?->format('Y-m-d');
        $datos['fecha_check_out'] = $reserva->fecha_check_out?->format('Y-m-d');
        $datos['hora_reserva'] = $reserva->hora_reserva;
        foreach (['servicios_adicionales', 'espacios_adicionales', 'habitaciones_adicionales'] as $campo) {
            $datos[$campo] = [];
        }
        foreach ($reserva->detalles()->with(['reservable.servicio', 'reservable.espacio', 'reservable.habitacion'])->whereNotNull('parent_id')->get() as $detalle) {
            foreach (['servicio' => 'servicios', 'espacio' => 'espacios', 'habitacion' => 'habitaciones'] as $relacion => $plural) {
                $entidad = $detalle->reservable?->{$relacion};
                if ($entidad !== null) {
                    $datos[$plural.'_adicionales'][] = [$relacion.'_id' => $entidad->id, 'cantidad' => $relacion === 'servicio' ? $detalle->cantidad : 1];
                }
            }
        }

        return $datos;
    }

    public function porClave(string $clave): ?SolicitudPortal
    {
        return SolicitudPortal::query()->where('clave', $clave)->first();
    }

    /** @return Collection<int, SolicitudPortal> */
    public function porReserva(int $id): Collection
    {
        return SolicitudPortal::query()->where('reserva_id', $id)->latest('id')->get();
    }

    /** @param array<string, mixed> $datos */
    public function actualizar(SolicitudPortal $solicitud, array $datos): SolicitudPortal
    {
        $solicitud->update($datos);

        return $solicitud;
    }
}
