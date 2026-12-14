<?php

declare(strict_types=1);

namespace App\BusinessLogic\Promociones;

use App\Enums\HabitacionesEspacios\EstadoEspacio;
use App\Enums\HabitacionesEspacios\TipoEspacio;
use App\Enums\Reservas\ControlDisponibilidad;
use App\Enums\Reservas\EstadoRecursoReservable;
use App\Interactors\Restaurante\Mesas\ObtenerMesasDisponibles;
use App\Repository\Models\Espacios\Espacio;
use App\Repository\Models\Habitaciones\Habitacion;
use App\Repository\Models\Promociones\Promocion;
use App\Repository\Models\Reservas\RecursoReservable;
use App\Repository\Models\Servicios\Servicio;
use App\Repository\Queries\Reservas\DisponibilidadRecursoQuery;
use Carbon\CarbonImmutable;
use DomainException;
use Illuminate\Support\Collection;

final readonly class AgendaPromocionMixta
{
    public function __construct(
        private ObtenerMesasDisponibles $mesas,
        private DisponibilidadRecursoQuery $disponibilidad,
    ) {}

    /** @return Collection<string, Servicio|Espacio> */
    public function componentes(Promocion $promocion): Collection
    {
        $hayHabitacion = false;
        /** @var array<string, Servicio|Espacio> $componentes */
        $componentes = [];

        foreach ($promocion->items as $componente) {
            if (! (bool) ($componente->incluido ?? true)) {
                continue;
            }

            $item = $componente->item;

            if ($item instanceof Habitacion) {
                $hayHabitacion = true;

                continue;
            }

            if ($item instanceof Servicio) {
                $componentes['servicio:'.$item->id] = $item;
            } elseif ($item instanceof Espacio && $item->tipo === TipoEspacio::MESA) {
                $componentes['espacio:'.$item->id] = $item;
            }
        }

        return $hayHabitacion ? collect($componentes) : collect();
    }

    /** @return list<array{clave: string, nombre: string, tipo: 'servicio'|'mesa'}> */
    public function etiquetas(Promocion $promocion): array
    {
        $etiquetas = [];

        foreach ($this->componentes($promocion) as $clave => $item) {
            $etiquetas[] = [
                'clave' => $clave,
                'nombre' => (string) $item->nombre,
                'tipo' => $item instanceof Servicio ? 'servicio' : 'mesa',
            ];
        }

        return $etiquetas;
    }

    /** @return array<string, list<array{hora: string, fin: string}>> */
    public function horarios(
        Servicio|Espacio $item,
        CarbonImmutable $entrada,
        CarbonImmutable $salida,
        CarbonImmutable $desde,
        CarbonImmutable $hasta,
        int $personas,
    ): array {
        $item->loadMissing('reservable');
        $recurso = $item->getRelation('reservable');
        $recurso = $recurso instanceof RecursoReservable ? $recurso : null;

        $esMesa = $item instanceof Espacio;
        $capacidad = $esMesa ? $item->capacidad_personas : $recurso?->capacidad;
        if (($esMesa && $item->estado !== EstadoEspacio::Disponible)
            || (! $esMesa && $item->estado !== 1)
            || ($recurso !== null && $recurso->estado !== EstadoRecursoReservable::ACTIVO)
            || ($capacidad > 0 && $personas > $capacidad)) {
            return [];
        }

        $horaCheckin = config('hotel.checkin');
        $horaCheckout = config('hotel.checkout');
        $entrada = $entrada->setTimeFromTimeString(is_string($horaCheckin) ? $horaCheckin : '13:00');
        $salida = $salida->setTimeFromTimeString(is_string($horaCheckout) ? $horaCheckout : '11:00');
        $inicio = $desde->max($entrada->startOfDay());
        $limite = $hasta->min($salida->startOfDay()->addDay());
        if ($inicio >= $limite) {
            return [];
        }

        $minutos = $this->duracionMinutos($item);
        $franjas = $esMesa
            ? array_column($this->mesas->horariosBase(), 'hora')
            : array_map(fn (int $hora): string => sprintf('%02d:00', $hora), range(8, 17));
        $ocupadas = $recurso !== null && $recurso->control_disponibilidad !== ControlDisponibilidad::SIN_BLOQUEO
            ? ($this->disponibilidad->intervalosOcupados([$recurso->id], $inicio, $limite->addMinutes($minutos))[$recurso->id] ?? [])
            : [];
        $ahora = now();
        $resultado = [];

        for ($dia = $inicio; $dia < $limite; $dia = $dia->addDay()) {
            foreach ($franjas as $hora) {
                $empieza = $dia->setTimeFromTimeString($hora);
                $termina = $empieza->addMinutes($minutos);
                if ($empieza < $ahora || $empieza < $entrada || $termina > $salida
                    || (! $esMesa && $termina > $dia->setTime(18, 0))) {
                    continue;
                }
                $bloqueaFecha = $recurso?->control_disponibilidad === ControlDisponibilidad::FECHAS;
                $desdeConflicto = $bloqueaFecha ? $dia->startOfDay() : $empieza;
                $hastaConflicto = $bloqueaFecha ? $dia->startOfDay()->addDay() : $termina;
                foreach ($ocupadas as [$ocupadaDesde, $ocupadaHasta]) {
                    if ($ocupadaDesde < $hastaConflicto && ($ocupadaHasta === null || $ocupadaHasta > $desdeConflicto)) {
                        continue 2;
                    }
                }
                $resultado[$dia->toDateString()][] = ['hora' => $hora, 'fin' => $termina->format('H:i')];
            }
        }

        return $resultado;
    }

    /**
     * @param  list<array{recurso: string, fecha: string, hora: string}>  $selecciones
     * @return array<string, array{inicio: CarbonImmutable, fin: CarbonImmutable}>
     */
    public function validar(Promocion $promocion, array $selecciones, string $entrada, string $salida, int $personas): array
    {
        $componentes = $this->componentes($promocion);
        if (count($selecciones) !== $componentes->count()) {
            throw new DomainException('Selecciona un horario para cada mesa y servicio incluido.');
        }

        $periodos = [];
        foreach ($selecciones as $seleccion) {
            $clave = $seleccion['recurso'];
            $recurso = $componentes->get($clave);
            if ($recurso === null || isset($periodos[$clave])) {
                throw new DomainException('La agenda contiene un recurso inválido o repetido.');
            }
            $dia = CarbonImmutable::parse($seleccion['fecha'])->startOfDay();
            $slots = $this->horarios($recurso, CarbonImmutable::parse($entrada), CarbonImmutable::parse($salida), $dia, $dia->addDay(), $personas);
            if (! in_array($seleccion['hora'], array_column($slots[$dia->toDateString()] ?? [], 'hora'), true)) {
                throw new DomainException("El horario de {$recurso->nombre} ya no está disponible. Elige otro horario dentro de la estancia.");
            }

            $inicio = $dia->setTimeFromTimeString($seleccion['hora']);
            $fin = $inicio->addMinutes($this->duracionMinutos($recurso));
            foreach ($periodos as $periodo) {
                if ($periodo['inicio'] < $fin && $periodo['fin'] > $inicio) {
                    throw new DomainException('Los horarios de la mesa y los servicios deben ser diferentes y no pueden solaparse.');
                }
            }
            $periodos[$clave] = ['inicio' => $inicio, 'fin' => $fin];
        }

        return $periodos;
    }

    private function duracionMinutos(Servicio|Espacio $item): int
    {
        $item->loadMissing('reservable');
        $recurso = $item->getRelation('reservable');
        $minutos = $recurso instanceof RecursoReservable ? $recurso->duracion_minutos : null;

        return max(1, (int) ($minutos ?? 60));
    }
}
