<?php

declare(strict_types=1);

namespace App\Interactors\Shared;

use App\Enums\Reservas\ControlDisponibilidad;
use App\Enums\Reservas\EstadoRecursoReservable;
use App\Interactors\Servicios\ValidarCupoServicio;
use App\Repository\Models\Servicios\Servicio;
use App\Repository\Models\Shared\SolicitudPublica;
use App\Repository\Persistencia\Shared\SolicitudPublicaPersistencia;
use App\Repository\Queries\Reservas\DisponibilidadRecursoQuery;
use Carbon\CarbonImmutable;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

final readonly class RegistrarSolicitudPublica
{
    public function __construct(private SolicitudPublicaPersistencia $persistencia, private ValidarCupoServicio $validarCupo, private DisponibilidadRecursoQuery $disponibilidad) {}

    /** @param array{nombre:string,email:string,telefono:string,asunto:string,mensaje:?string,fecha_solicitada?:string,hora_preferida?:?string,personas?:int} $datos */
    public function ejecutar(array $datos, ?Servicio $servicio = null): SolicitudPublica
    {
        if ($servicio !== null && ($servicio->estado !== 1 || ! $servicio->web
            || ($servicio->reservable !== null && $servicio->reservable->estado !== EstadoRecursoReservable::ACTIVO))) {
            throw ValidationException::withMessages(['solicitud' => $this->conAlternativas($servicio, 'El servicio no está disponible para recibir solicitudes.')]);
        }

        if ($servicio !== null && $servicio->asignacionesActivos()->exists()) {
            try {
                $this->validarCupo->ejecutar($servicio->id, $datos['personas'] ?? 0);
            } catch (ValidationException $exception) {
                throw ValidationException::withMessages(['personas' => $this->conAlternativas($servicio, $exception->getMessage())]);
            }
        }

        if ($servicio !== null) {
            $this->validarHorario($servicio, $datos);
        }

        return DB::transaction(function () use ($datos, $servicio): SolicitudPublica {
            $solicitud = $this->persistencia->registrar([
                ...$datos,
                'tipo' => $servicio === null ? 'contacto' : 'cotizacion',
                'servicio_id' => $servicio?->id,
                'asunto' => $servicio === null ? $datos['asunto'] : $servicio->nombre,
            ]);

            $destinatarios = $this->persistencia->destinatarios($servicio === null ? 'ViewAny:Reserva' : 'ViewAny:Servicio');
            Notification::make()
                ->title($servicio === null ? 'Nuevo mensaje de contacto' : 'Nueva solicitud de cotización')
                ->body('Folio '.$solicitud->folio.'. Consulta la bandeja de solicitudes públicas.')
                ->sendToDatabase($destinatarios);

            return $solicitud;
        });
    }

    /** @param array{nombre:string,email:string,telefono:string,asunto:string,mensaje:?string,fecha_solicitada?:string,hora_preferida?:?string,personas?:int} $datos */
    private function validarHorario(Servicio $servicio, array $datos): void
    {
        $recurso = $servicio->reservable;
        if ($recurso === null || $recurso->control_disponibilidad === ControlDisponibilidad::SIN_BLOQUEO) {
            return;
        }

        $fecha = $datos['fecha_solicitada'] ?? null;
        if ($fecha === null) {
            return;
        }
        $hora = $datos['hora_preferida'] ?? null;
        if ($recurso->control_disponibilidad === ControlDisponibilidad::FECHAS) {
            $inicio = CarbonImmutable::parse($fecha)->startOfDay();
            $fin = $inicio->addDay();
        } elseif (is_string($hora) && $recurso->duracion_minutos > 0) {
            $inicio = CarbonImmutable::parse($fecha.' '.$hora);
            $fin = $inicio->addMinutes($recurso->duracion_minutos);
        } else {
            return;
        }

        if ($this->disponibilidad->existeConflicto($recurso->id, $inicio, $fin)) {
            throw ValidationException::withMessages([
                'fecha_solicitada' => $this->conAlternativas($servicio, 'El servicio no está disponible en la fecha u hora solicitada.'),
            ]);
        }
    }

    private function conAlternativas(Servicio $servicio, string $mensaje): string
    {
        $alternativas = $this->persistencia->alternativas($servicio);

        return $alternativas === []
            ? $mensaje
            : $mensaje.' Consulta también: '.implode(', ', $alternativas).'.';
    }
}
