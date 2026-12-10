<?php

declare(strict_types=1);

namespace App\BusinessLogic\Reservas\Handlers;

use App\BusinessLogic\Promociones\ValidarPromocionReserva;
use App\BusinessLogic\Reservas\Builders\ReservaBuilder;
use App\BusinessLogic\Reservas\Calculos\AplicarPromocionReserva;
use App\BusinessLogic\Reservas\Calculos\CalcularPeriodoReserva;
use App\BusinessLogic\Reservas\Calculos\CalcularUnidadesReserva;
use App\BusinessLogic\Reservas\Contracts\ReservaScenarioHandlerInterface;
use App\BusinessLogic\Reservas\Data\CrearReservaInputData;
use App\BusinessLogic\Reservas\Validaciones\ValidarDisponibilidadHabitacion;
use App\BusinessLogic\Reservas\Validaciones\ValidarSeleccionAdicionales;
use App\Enums\HabitacionesEspacios\EstadoEspacio;
use App\Enums\Reservas\ControlDisponibilidad;
use App\Enums\Reservas\EstadoRecursoReservable;
use App\Enums\Reservas\TipoReserva;
use App\Repository\Models\Espacios\Espacio;
use App\Repository\Models\Habitaciones\Habitacion;
use App\Repository\Models\Servicios\Servicio;
use App\Repository\Persistencia\Reservas\ReservaRepositorioInterface;
use App\Repository\Queries\Reservas\DisponibilidadRecursoQuery;
use App\Repository\Queries\Reservas\ObtenerTarifasReservaQuery;
use DateTimeImmutable;
use InvalidArgumentException;

final readonly class PaqueteScenarioHandler implements ReservaScenarioHandlerInterface
{
    public function __construct(
        private ValidarDisponibilidadHabitacion $validarDisponibilidad,
        private DisponibilidadRecursoQuery $disponibilidad,
        private ObtenerTarifasReservaQuery $tarifas,
        private ReservaRepositorioInterface $reservas,
        private CalcularPeriodoReserva $calcularPeriodo,
        private CalcularUnidadesReserva $calcularUnidades,
        private ValidarSeleccionAdicionales $validarAdicionales,
        private ValidarPromocionReserva $promociones,
        private AplicarPromocionReserva $aplicarPromocion,
    ) {}

    /**
     * @param  CrearReservaInputData|array<string, mixed>  $datos
     * @param  array<int, mixed>  $serviciosAdicionales
     * @param  array<int, mixed>  $espaciosAdicionales
     * @param  array<int, mixed>  $habitacionesAdicionales
     */
    public function configurar(
        ReservaBuilder $builder,
        CrearReservaInputData|array $datos,
        array $serviciosAdicionales = [],
        array $espaciosAdicionales = [],
        array $habitacionesAdicionales = [],
    ): ReservaBuilder {
        $input = $datos instanceof CrearReservaInputData
            ? $datos
            : CrearReservaInputData::fromArray($datos, $serviciosAdicionales, $espaciosAdicionales, $habitacionesAdicionales);

        $checkIn = $input->checkIn;
        $checkOut = $input->checkOut ?? $checkIn->modify('+1 day');
        $horaReserva = $input->horaReserva;
        $adultos = $input->adultos;
        $ninos = $input->ninos;

        // 1. Resolver entidad principal del paquete
        $entidadId = $input->entidadPrincipalId;

        // 2. Resolver adicionales
        $servicios = $this->validarAdicionales->resolverServicios($input->serviciosAdicionales, null);
        $espacios = $this->validarAdicionales->resolverEspacios($input->espaciosAdicionales, null);
        $habitaciones = $this->validarAdicionales->resolverHabitaciones($input->habitacionesAdicionales, null);

        // 3. Periodo y unidades
        $recursoPrincipal = $this->reservas->resolverRecurso(TipoReserva::PAQUETE, $entidadId);
        [$inicio, $fin] = $this->calcularPeriodo->calcular($checkIn, $checkOut, $input->datosOriginales, $recursoPrincipal->duracion_minutos);
        $unidades = $this->calcularUnidades->calcular(TipoReserva::PAQUETE, $checkIn, $checkOut, false, $inicio, $fin);

        // 4. Calcular precio principal sumando componentes definidos
        $habitacionId = is_numeric($input->datosOriginales['habitacion_id'] ?? null) ? (int) $input->datosOriginales['habitacion_id'] : null;
        $espacioId = is_numeric($input->datosOriginales['espacio_id'] ?? null) ? (int) $input->datosOriginales['espacio_id'] : null;
        $servicioId = is_numeric($input->datosOriginales['servicio_id'] ?? null) ? (int) $input->datosOriginales['servicio_id'] : null;

        $precioHabitacion = $habitacionId !== null ? $this->obtenerPrecioHabitacion($habitacionId, $checkIn, $checkOut, $adultos + $ninos) : 0.0;
        $precioEspacio = $espacioId !== null ? $this->obtenerPrecioEspacio($espacioId, $inicio, $fin) : 0.0;
        $precioServicio = $servicioId !== null ? $this->obtenerPrecioServicio($servicioId, $inicio, $fin) : 0.0;

        $precioPrincipal = $precioHabitacion + $precioEspacio + $precioServicio;

        // 5. Subtotales
        $subtotalServicios = (float) array_sum(array_map(static fn (array $s): float => (float) $s['precio'] * (int) $s['cantidad'], $servicios));
        $subtotalEspacios = (float) array_sum(array_map(static fn (array $e): float => (float) $e['precio'] * (int) $e['cantidad'], $espacios));
        $subtotalHabitaciones = (float) array_sum(array_map(static fn (array $h): float => (float) $h['precio'] * $unidades, $habitaciones));
        $subtotal = round(($precioPrincipal * $unidades) + $subtotalServicios + $subtotalEspacios + $subtotalHabitaciones, 2);

        // 6. Promoción
        $promocionId = is_numeric($input->datosOriginales['promocion_id'] ?? null) ? (int) $input->datosOriginales['promocion_id'] : null;
        $promocion = $promocionId !== null ? $this->promociones->vigente($promocionId, $checkIn, $input->datosOriginales) : null;
        $totales = $this->aplicarPromocion->calcular(
            $subtotal,
            $promocion?->descuento_porcentaje !== null ? (float) $promocion->descuento_porcentaje : null,
            $promocion?->descuento_monto !== null ? (float) $promocion->descuento_monto : null,
            $promocion?->precio_paquete !== null ? (float) $promocion->precio_paquete : null,
        );

        $huespedes = $input->huespedes !== []
            ? $input->huespedes
            : (is_array($input->datosOriginales['acompanantes'] ?? null) ? $input->datosOriginales['acompanantes'] : []);

        return $builder
            ->paraTipo(TipoReserva::PAQUETE)
            ->conCliente(
                clienteId: $input->clienteId,
                nombre: $input->nombreCliente,
                telefono: $input->telefonoCliente,
                email: $input->emailCliente,
            )
            ->conFechas($checkIn, $checkOut, $horaReserva)
            ->conCapacidad($adultos, $ninos)
            ->conPeriodoCalculado($inicio, $fin, $unidades)
            ->conRecursoPrincipal(
                entidadId: $entidadId,
                precioPrincipal: $precioPrincipal,
                habitacionId: $habitacionId,
                espacioId: $espacioId,
                servicioId: $servicioId,
            )
            ->conServiciosAdicionales($servicios)
            ->conEspaciosAdicionales($espacios)
            ->conHabitacionesAdicionales($habitaciones)
            ->conMoneda($input->monedaId)
            ->conPromocion($promocion?->id)
            ->conTotales($totales['subtotal'], $totales['descuento'], $totales['total'])
            ->conNotas($input->notas)
            ->conAcompanantes($input->datosOriginales['acompanantes'] ?? null)
            ->conHuespedes($huespedes)
            ->conDatosOriginales($input->datosOriginales);
    }

    private function obtenerPrecioHabitacion(int $habitacionId, DateTimeImmutable $checkIn, ?DateTimeImmutable $checkOut, int $huespedes): float
    {
        $habitacion = Habitacion::query()->with('detalle')->find($habitacionId);

        if ($habitacion === null) {
            throw new InvalidArgumentException('La habitación del paquete no existe.');
        }

        $detalle = $habitacion->detalle;
        if ($detalle !== null) {
            $capacidad = (int) $detalle->capacidad_adultos + (int) $detalle->capacidad_ninos;
            if ($capacidad > 0 && $huespedes > $capacidad) {
                throw new InvalidArgumentException('La cantidad de huéspedes supera la capacidad de la habitación del paquete.');
            }
        }

        $salida = $checkOut ?? $checkIn->modify('+1 day');
        $recurso = $this->reservas->resolverRecurso(TipoReserva::HABITACION, $habitacionId);

        if ($recurso->control_disponibilidad !== ControlDisponibilidad::SIN_BLOQUEO) {
            $this->disponibilidad->bloquear($recurso->id);
            $conflicto = $this->disponibilidad->existeConflicto($recurso->id, $checkIn, $salida);

            if (! $this->validarDisponibilidad->estaDisponible($conflicto)) {
                throw new InvalidArgumentException('La habitación seleccionada no se encuentra disponible en las fechas especificadas.');
            }
        }

        return $this->tarifas->habitacion($habitacionId);
    }

    private function obtenerPrecioEspacio(int $espacioId, DateTimeImmutable $inicio, DateTimeImmutable $fin): float
    {
        $espacio = Espacio::query()->find($espacioId);

        if ($espacio === null || $espacio->estado === EstadoEspacio::Inactivo || ! $espacio->reservable) {
            throw new InvalidArgumentException('El espacio del paquete no está disponible para reservas.');
        }

        $recurso = $espacio->reservable()->first();

        if ($recurso !== null) {
            if ($recurso->estado !== EstadoRecursoReservable::ACTIVO) {
                throw new InvalidArgumentException('El espacio del paquete no está disponible para reservas.');
            }

            if ($recurso->control_disponibilidad !== ControlDisponibilidad::SIN_BLOQUEO) {
                $inicioDisponibilidad = $inicio;
                $finDisponibilidad = $fin;
                if ($recurso->control_disponibilidad === ControlDisponibilidad::FECHAS) {
                    $inicioDisponibilidad = $inicio->setTime(0, 0);
                    $finDisponibilidad = $inicioDisponibilidad->modify('+1 day');
                }

                $this->disponibilidad->bloquear($recurso->id);
                if ($this->disponibilidad->existeConflicto($recurso->id, $inicioDisponibilidad, $finDisponibilidad)) {
                    throw new InvalidArgumentException('El espacio del paquete no está disponible en las fechas especificadas.');
                }
            }
        }

        return $this->tarifas->espacio($espacioId);
    }

    private function obtenerPrecioServicio(int $servicioId, DateTimeImmutable $inicio, DateTimeImmutable $fin): float
    {
        $servicio = Servicio::query()->activos()->find($servicioId);

        if ($servicio === null) {
            throw new InvalidArgumentException('El servicio del paquete no está disponible.');
        }

        $recurso = $servicio->reservable;

        if ($recurso !== null) {
            if ($recurso->estado !== EstadoRecursoReservable::ACTIVO) {
                throw new InvalidArgumentException('El servicio del paquete no está disponible.');
            }

            if ($recurso->control_disponibilidad !== ControlDisponibilidad::SIN_BLOQUEO) {
                $this->disponibilidad->bloquear($recurso->id);
                if ($this->disponibilidad->existeConflicto($recurso->id, $inicio, $fin)) {
                    throw new InvalidArgumentException('El servicio del paquete no está disponible en las fechas especificadas.');
                }
            }
        }

        return $this->tarifas->servicio($servicioId);
    }
}
