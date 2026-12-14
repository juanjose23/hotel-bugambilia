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
use App\BusinessLogic\Reservas\Validaciones\ValidarSeleccionAdicionales;
use App\Enums\Reservas\ControlDisponibilidad;
use App\Enums\Reservas\EstadoRecursoReservable;
use App\Enums\Reservas\TipoReserva;
use App\Interactors\Servicios\ValidarCupoServicio;
use App\Repository\Models\Servicios\Servicio;
use App\Repository\Persistencia\Reservas\ReservaRepositorioInterface;
use App\Repository\Queries\Reservas\DisponibilidadRecursoQuery;
use App\Repository\Queries\Reservas\ObtenerTarifasReservaQuery;
use DomainException;

final readonly class ServicioScenarioHandler implements ReservaScenarioHandlerInterface
{
    public function __construct(
        private ObtenerTarifasReservaQuery $tarifas,
        private ReservaRepositorioInterface $reservas,
        private CalcularPeriodoReserva $calcularPeriodo,
        private CalcularUnidadesReserva $calcularUnidades,
        private ValidarSeleccionAdicionales $validarAdicionales,
        private ValidarPromocionReserva $promociones,
        private AplicarPromocionReserva $aplicarPromocion,
        private DisponibilidadRecursoQuery $disponibilidad,
        private ValidarCupoServicio $validarCupo,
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
        $checkOut = $input->checkOut ?? $checkIn;
        $horaReserva = $input->horaReserva;
        $adultos = $input->adultos;
        $ninos = $input->ninos;

        // 1. Resolver y validar servicio principal
        $servicioId = $input->entidadPrincipalId;

        $esReservaPublica = ($input->datosOriginales['reserva_servicio_publica'] ?? false) === true;

        $servicioQuery = Servicio::query()->activos();
        if ($esReservaPublica) {
            $servicioQuery->where('web', true);
        }

        $servicio = $servicioQuery->lockForUpdate()->find($servicioId);
        $recursoPublicado = $servicio?->reservable;

        if ($servicio === null || ($servicio->reservable_id !== null
            && $recursoPublicado?->estado !== EstadoRecursoReservable::ACTIVO)) {
            throw new DomainException($esReservaPublica
                ? 'Este servicio no admite reservas en línea.'
                : 'El servicio seleccionado no está disponible para reservas.');
        }

        if ($servicio->asignacionesActivos()->exists()) {
            $this->validarCupo->ejecutar($servicioId, $adultos + $ninos);
        }

        // 2. Resolver adicionales
        $servicios = $this->validarAdicionales->resolverServicios($input->serviciosAdicionales, $servicioId);
        $espacios = $this->validarAdicionales->resolverEspacios($input->espaciosAdicionales, null);
        $habitaciones = $this->validarAdicionales->resolverHabitaciones($input->habitacionesAdicionales, null);

        // 3. Periodo y unidades
        $recursoPrincipal = $this->reservas->resolverRecurso(TipoReserva::SERVICIO, $servicioId);
        [$inicio, $fin] = $this->calcularPeriodo->calcular($checkIn, $checkOut, $input->datosOriginales, $recursoPrincipal->duracion_minutos);
        $unidades = $this->calcularUnidades->calcular(TipoReserva::SERVICIO, $checkIn, $checkOut, false, $inicio, $fin);

        $capacidad = $recursoPrincipal->capacidad;
        if ($capacidad !== null && $capacidad > 0 && $adultos + $ninos > $capacidad) {
            throw new DomainException('La cantidad de participantes supera el cupo del servicio.');
        }

        $inicioDisponibilidad = $inicio;
        $finDisponibilidad = $fin;
        if ($recursoPrincipal->control_disponibilidad === ControlDisponibilidad::FECHAS) {
            $inicioDisponibilidad = $inicio->setTime(0, 0);
            $finDisponibilidad = $inicioDisponibilidad->modify('+1 day');
        }

        if ($recursoPrincipal->control_disponibilidad !== ControlDisponibilidad::SIN_BLOQUEO
            && $this->disponibilidad->existeConflicto($recursoPrincipal->id, $inicioDisponibilidad, $finDisponibilidad)) {
            throw new DomainException('Este horario está agotado. Elige otra fecha u hora.');
        }

        // 4. Precio principal y subtotales
        $precioPrincipal = $this->tarifas->servicio($servicioId);
        if ($esReservaPublica && $precioPrincipal <= 0.0) {
            throw new DomainException('El servicio requiere una cotización porque aún no tiene tarifa en línea.');
        }

        $subtotalServicios = (float) array_sum(array_map(static fn (array $s): float => (float) $s['precio'] * (int) $s['cantidad'], $servicios));
        $subtotalEspacios = (float) array_sum(array_map(static fn (array $e): float => (float) $e['precio'] * (int) $e['cantidad'], $espacios));
        $subtotalHabitaciones = (float) array_sum(array_map(static fn (array $h): float => (float) $h['precio'] * $unidades, $habitaciones));
        $subtotal = round(($precioPrincipal * $unidades) + $subtotalServicios + $subtotalEspacios + $subtotalHabitaciones, 2);

        // 5. Promoción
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
            ->paraTipo(TipoReserva::SERVICIO)
            ->conCliente(
                clienteId: $input->clienteId,
                nombre: $input->nombreCliente,
                telefono: $input->telefonoCliente,
                email: $input->emailCliente,
            )
            ->conFechas($checkIn, $checkOut, $horaReserva)
            ->conCapacidad($adultos, $ninos)
            ->conPeriodoCalculado($inicio, $fin, $unidades)
            ->conRecursoPrincipal(entidadId: $servicioId, precioPrincipal: $precioPrincipal, servicioId: $servicioId)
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
}
