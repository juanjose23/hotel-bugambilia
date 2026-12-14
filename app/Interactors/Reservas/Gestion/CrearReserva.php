<?php

declare(strict_types=1);

namespace App\Interactors\Reservas\Gestion;

use App\Actions\Reservas\GenerarCodigoReserva;
use App\BusinessLogic\Reservas\Builders\ReservaBuilder;
use App\BusinessLogic\Reservas\Calculos\BeneficiosAnticipoReserva;
use App\BusinessLogic\Reservas\Data\CrearReservaInputData;
use App\BusinessLogic\Reservas\Data\EspacioAdicionalItemData;
use App\BusinessLogic\Reservas\Data\HabitacionAdicionalItemData;
use App\BusinessLogic\Reservas\Data\ReservaPasarelaResultado;
use App\BusinessLogic\Reservas\Data\ServicioAdicionalItemData;
use App\BusinessLogic\Reservas\Factories\ReservaScenarioFactory;
use App\BusinessLogic\Reservas\Normalizadores\NormalizarPagoPublicoReserva;
use App\BusinessLogic\Reservas\Resolutores\ResolverTipoPagoReserva;
use App\BusinessLogic\Reservas\Support\ConstruirBitacoraReserva;
use App\BusinessLogic\Reservas\Validaciones\ValidarDisponibilidadRecursoLote;
use App\BusinessLogic\Reservas\Validaciones\ValidarFechasReserva;
use App\Enums\Cuentas\MetodoPago;
use App\Enums\Reservas\ControlDisponibilidad;
use App\Enums\Reservas\EstadoReserva;
use App\Enums\Reservas\EstadoReservaDetalle;
use App\Enums\Reservas\TipoPagoReserva;
use App\Enums\Reservas\TipoReserva;
use App\Events\Reservas\ReservaCreada;
use App\Interactors\Facturacion\Stripe\CrearIntentoPagoStripe;
use App\Interactors\Reservas\Operaciones\RegistrarCobroInicialReserva;
use App\Interactors\Servicios\ValidarCupoServicio;
use App\Repository\Models\Promociones\PromocionBeneficio;
use App\Repository\Models\Reservas\RecursoReservable;
use App\Repository\Models\Reservas\Reserva;
use App\Repository\Models\Reservas\ReservaDetalle;
use App\Repository\Models\User;
use App\Repository\Persistencia\Promociones\RegistrarUsoBeneficioCliente;
use App\Repository\Persistencia\Reservas\ReservaRepositorioInterface;
use App\Repository\Persistencia\Usuarios\ClientePersistencia;
use App\Repository\Queries\Monedas\ObtenerMonedaPredeterminadaQuery;
use App\Repository\Queries\Reservas\DisponibilidadRecursoQuery;
use DateTimeImmutable;
use DomainException;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use InvalidArgumentException;
use Throwable;

final readonly class CrearReserva
{
    public function __construct(
        private ValidarFechasReserva $validarFechas,
        private ReservaScenarioFactory $scenarioFactory,
        private ReservaRepositorioInterface $reservas,
        private GenerarCodigoReserva $generarCodigo,
        private ObtenerMonedaPredeterminadaQuery $obtenerMonedaPredeterminada,
        private DisponibilidadRecursoQuery $disponibilidadRecursos,
        private ValidarDisponibilidadRecursoLote $validarLote,
        private ConstruirBitacoraReserva $construirBitacoraReserva,
        private ResolverTipoPagoReserva $resolverTipoPago,
        private RegistrarCobroInicialReserva $registrarCobroInicial,
        private CrearIntentoPagoStripe $crearIntentoStripe,
        private NormalizarPagoPublicoReserva $normalizarPagoPublico,
        private ValidarCupoServicio $validarCupoServicio,
        private ClientePersistencia $clientes,
        private BeneficiosAnticipoReserva $beneficiosAnticipo,
    ) {}

    /**
     * @param  CrearReservaInputData|array<string, mixed>  $datos
     * @param  array<int, mixed>  $serviciosAdicionales
     * @param  array<int, mixed>  $espaciosAdicionales
     * @param  array<int, mixed>  $habitacionesAdicionales
     * @param  array<string, array{inicio: DateTimeImmutable, fin: DateTimeImmutable}>  $agenda
     *
     * @throws Throwable
     */
    public function ejecutarConPasarela(
        CrearReservaInputData|array $datos,
        array $serviciosAdicionales = [],
        array $espaciosAdicionales = [],
        array $habitacionesAdicionales = [],
        ?int $clienteId = null,
        bool $crearIntentoInmediato = true,
        array $agenda = [],
    ): ReservaPasarelaResultado {
        return DB::transaction(function () use ($datos, $serviciosAdicionales, $espaciosAdicionales, $habitacionesAdicionales, $clienteId, $crearIntentoInmediato, $agenda): ReservaPasarelaResultado {
            $input = $this->construirEntrada($datos, $serviciosAdicionales, $espaciosAdicionales, $habitacionesAdicionales, $clienteId);

            $reserva = $this->ejecutar($input, agenda: $agenda);

            $requierePagoStripe = $input->canalPago === 'stripe'
                && $reserva->tipo_pago !== TipoPagoReserva::SIN_PAGO;

            $stripePago = null;
            if ($requierePagoStripe) {
                if ($crearIntentoInmediato) {
                    $stripePago = $this->crearIntentoStripe->ejecutarParaReserva($reserva);
                } elseif (! config('services.stripe.enabled', true)
                    || blank(config('services.stripe.key'))
                    || blank(config('services.stripe.secret'))) {
                    throw new DomainException('El pago con tarjeta no está disponible en este momento.');
                }
            }

            return new ReservaPasarelaResultado(
                reserva: $reserva,
                requierePagoStripe: $requierePagoStripe,
                stripePago: $stripePago,
            );
        });
    }

    /**
     * Prepara el cobro con Stripe antes de persistir la reserva. Cuando el flujo
     * requiere pago en línea crea el PaymentIntent y un borrador de transacción
     * (sin reserva asociada); la reserva solo se crea al finalizar el pago.
     *
     * @param  CrearReservaInputData|array<string, mixed>  $datos
     * @param  array<int, mixed>  $serviciosAdicionales
     * @param  array<int, mixed>  $espaciosAdicionales
     * @param  array<int, mixed>  $habitacionesAdicionales
     *
     * @throws Throwable
     */
    public function prepararConPasarela(
        CrearReservaInputData|array $datos,
        array $serviciosAdicionales = [],
        array $espaciosAdicionales = [],
        array $habitacionesAdicionales = [],
        ?int $clienteId = null,
    ): ReservaPasarelaResultado {
        $input = $this->construirEntrada($datos, $serviciosAdicionales, $espaciosAdicionales, $habitacionesAdicionales, $clienteId);

        $tipoPago = $this->resolverTipoPago->resolver($input->datosOriginales);

        if ($input->canalPago !== 'stripe' || $tipoPago === TipoPagoReserva::SIN_PAGO) {
            $reserva = $this->ejecutar($input);

            return new ReservaPasarelaResultado(
                reserva: $reserva,
                requierePagoStripe: false,
                stripePago: null,
            );
        }

        $cotizacion = $this->cotizar($input);
        $politica = $this->resolverAnticipo($input, $cotizacion['total']);
        $porcentajeAnticipo = $politica['porcentaje'];

        if ($tipoPago === TipoPagoReserva::ABONO_50 && $porcentajeAnticipo === 0.0) {
            return new ReservaPasarelaResultado(
                reserva: $this->ejecutar($input, porcentajeAnticipoConfirmado: $porcentajeAnticipo, beneficioAnticipoConfirmado: $politica['beneficio']),
                requierePagoStripe: false,
                stripePago: null,
            );
        }
        $monto = $tipoPago === TipoPagoReserva::ABONO_50
            ? round($cotizacion['total'] * $porcentajeAnticipo / 100, 2)
            : round($tipoPago->monto($cotizacion['total']), 2);

        if ($monto <= 0.0) {
            throw new DomainException('El monto a cobrar mediante Stripe debe ser mayor a cero.');
        }

        $moneda = $this->obtenerMonedaPredeterminada->ejecutar();

        if ($moneda === null) {
            throw new DomainException('No hay una moneda configurada para procesar el pago.');
        }

        $referencia = (string) Str::uuid();

        $stripePago = $this->crearIntentoStripe->ejecutarParaPreparacion(
            monto: $monto,
            moneda: $moneda,
            emailCliente: $input->emailCliente,
            nombreCliente: $input->nombreCliente,
            telefonoCliente: $input->telefonoCliente,
            referencia: $referencia,
            metadata: [
                'referencia_reserva' => $referencia,
                'tipo' => 'reserva_pendiente',
            ],
            requestPayload: [
                'tipo_flujo' => 'reserva',
                'referencia' => $referencia,
                'datos' => $input->datosOriginales,
                'servicios_adicionales' => $this->serializarServicios($input->serviciosAdicionales),
                'espacios_adicionales' => $this->serializarEspacios($input->espaciosAdicionales),
                'habitaciones_adicionales' => $this->serializarHabitaciones($input->habitacionesAdicionales),
                'cotizacion' => $cotizacion,
                'porcentaje_anticipo' => $porcentajeAnticipo,
                'beneficio_anticipo' => $politica['beneficio'],
            ],
        );

        return new ReservaPasarelaResultado(
            reserva: $this->reservaTemporal($input, $tipoPago, $cotizacion, $porcentajeAnticipo),
            requierePagoStripe: true,
            stripePago: $stripePago,
        );
    }

    /**
     * Cotiza la reserva sin persistirla ni consumir la secuencia de códigos.
     *
     * @return array{subtotal: float, descuento: float, total: float}
     *
     * @throws Throwable
     */
    public function cotizar(CrearReservaInputData $input): array
    {
        $this->validarFechas->validar($input->checkIn, $input->horaReserva);

        if ($input->tipo === TipoReserva::SERVICIO && ! ($input->datosOriginales['reserva_servicio_publica'] ?? false)) {
            $this->validarCupoServicio->ejecutar(
                servicioId: $input->entidadPrincipalId,
                participantes: $input->adultos + $input->ninos,
            );
        }

        $handler = $this->scenarioFactory->fabricar($input->tipo);

        $builder = ReservaBuilder::nuevo();
        $builder = $handler->configurar(
            builder: $builder,
            datos: $input,
            serviciosAdicionales: $input->serviciosAdicionales,
            espaciosAdicionales: $input->espaciosAdicionales,
            habitacionesAdicionales: $input->habitacionesAdicionales,
        );

        return [
            'subtotal' => $builder->obtenerSubtotal(),
            'descuento' => $builder->obtenerDescuento(),
            'total' => $builder->obtenerTotal(),
        ];
    }

    /**
     * @return array{porcentaje: float, beneficio: array{
     *     id: int,
     *     nombre: string,
     *     porcentaje: float,
     *     descripcion: string|null,
     *     vigente_hasta: string|null,
     *     promocion: string|null,
     *     condiciones: Collection<int, string>
     * }|null}
     */
    private function resolverAnticipo(CrearReservaInputData $input, ?float $total = null): array
    {
        $base = ['porcentaje' => TipoPagoReserva::porcentajeAnticipoBase(), 'beneficio' => null];
        $seleccion = $input->datosOriginales['beneficio_anticipo_id'] ?? null;

        if ($input->origenPago === 'publico'
            && $this->resolverTipoPago->resolver($input->datosOriginales) !== TipoPagoReserva::ABONO_50) {
            return $base;
        }

        $cliente = $input->clienteId === null ? null : $this->clientes->buscarPorIdConTipo($input->clienteId);

        $usuario = auth()->user();
        $personaUsuario = $usuario instanceof User ? $usuario->persona_id : null;
        $personaCliente = $cliente !== null ? $cliente->persona_id : null;

        if ($input->origenPago === 'publico' && (int) $personaUsuario !== (int) $personaCliente) {
            $cliente = null;
        }

        $promocionId = $input->datosOriginales['promocion_id'] ?? null;
        $opciones = $this->beneficiosAnticipo->opciones(
            $cliente,
            $input->tipo === TipoReserva::HABITACION ? $input->entidadPrincipalId : null,
            is_numeric($promocionId) ? (int) $promocionId : null,
            [
                'fecha' => $input->checkIn->format('Y-m-d'),
                'noches' => $input->checkOut === null ? 0 : (int) $input->checkIn->diff($input->checkOut)->days,
                'monto' => $total ?? ($cliente === null ? 0 : $this->cotizar($input)['total']),
            ],
        );

        if ($seleccion === null) {
            if ($input->origenPago === 'publico') {
                if ($opciones->isNotEmpty()) {
                    throw new DomainException('Selecciona un beneficio de anticipo para continuar.');
                }

                return $base;
            }

            $beneficio = null;
            foreach ($opciones as $opcion) {
                if ($beneficio === null || $opcion['porcentaje'] < $beneficio['porcentaje']) {
                    $beneficio = $opcion;
                }
            }

            return $beneficio === null
                ? $base
                : ['porcentaje' => $beneficio['porcentaje'], 'beneficio' => $beneficio];
        }

        $idSeleccion = is_numeric($seleccion) ? (int) $seleccion : null;
        $beneficio = null;
        foreach ($opciones as $opcion) {
            if ($idSeleccion !== null && $opcion['id'] === $idSeleccion) {
                $beneficio = $opcion;
                break;
            }
        }

        if ($beneficio === null) {
            throw new DomainException('El beneficio seleccionado ya no está disponible para esta reserva. Actualiza la lista y elige nuevamente.');
        }

        return ['porcentaje' => $beneficio['porcentaje'], 'beneficio' => $beneficio];
    }

    /**
     * @param  CrearReservaInputData|array<string, mixed>  $datos
     * @param  array<int, mixed>  $serviciosAdicionales
     * @param  array<int, mixed>  $espaciosAdicionales
     * @param  array<int, mixed>  $habitacionesAdicionales
     */
    private function construirEntrada(
        CrearReservaInputData|array $datos,
        array $serviciosAdicionales,
        array $espaciosAdicionales,
        array $habitacionesAdicionales,
        ?int $clienteId,
    ): CrearReservaInputData {
        $input = $datos instanceof CrearReservaInputData
            ? $datos
            : CrearReservaInputData::fromArray($datos, $serviciosAdicionales, $espaciosAdicionales, $habitacionesAdicionales, $clienteId);

        $datosNormalizados = $input->datosOriginales;
        $datosNormalizados['cliente_id'] = $clienteId ?? $input->clienteId;
        $datosNormalizados['origen_pago_reserva'] = $input->origenPago !== '' ? $input->origenPago : 'publico';
        $datosNormalizados = $this->normalizarPagoPublico->normalizar($datosNormalizados);

        $entrada = CrearReservaInputData::fromArray(
            $datosNormalizados,
            $serviciosAdicionales !== [] ? $serviciosAdicionales : $this->extraerListaOriginal($input, 'servicios_adicionales'),
            $espaciosAdicionales !== [] ? $espaciosAdicionales : $this->extraerListaOriginal($input, 'espacios_adicionales'),
            $habitacionesAdicionales !== [] ? $habitacionesAdicionales : $this->extraerListaOriginal($input, 'habitaciones_adicionales'),
            $clienteId ?? $input->clienteId,
        );

        $aplicaPoliticaAnticipo = $entrada->tipo !== TipoReserva::RESTAURANTE
            && ($entrada->tipo === TipoReserva::HABITACION || ! empty($entrada->datosOriginales['promocion_id']));

        if ($entrada->origenPago === 'publico' && $aplicaPoliticaAnticipo
            && $this->resolverTipoPago->resolver($entrada->datosOriginales) === TipoPagoReserva::SIN_PAGO) {
            $cliente = $entrada->clienteId === null ? null : $this->clientes->buscarPorIdConTipo($entrada->clienteId);
            $tipoPagoCliente = $this->resolverTipoPago->resolverDesdeCliente($entrada->datosOriginales);

            if (! ($cliente !== null && $cliente->puede_coordinar_pago_hotel)
                && $tipoPagoCliente !== null
                && $tipoPagoCliente !== TipoPagoReserva::SIN_PAGO) {
                throw new DomainException('Esta reserva requiere un anticipo o el pago completo.');
            }
        }

        return $entrada;
    }

    /**
     * @return array<int, mixed>
     */
    private function extraerListaOriginal(CrearReservaInputData $input, string $clave): array
    {
        $valor = $input->datosOriginales[$clave] ?? null;

        return is_array($valor) ? array_values($valor) : [];
    }

    /**
     * @param  array{subtotal: float, descuento: float, total: float}  $cotizacion
     */
    private function reservaTemporal(CrearReservaInputData $input, TipoPagoReserva $tipoPago, array $cotizacion, float $porcentajeAnticipo): Reserva
    {
        $reserva = new Reserva;
        $reserva->forceFill([
            'nombre_cliente' => $input->nombreCliente,
            'tipo_reserva' => $input->tipo,
            'tipo_pago' => $tipoPago,
            'porcentaje_anticipo' => $porcentajeAnticipo,
            'subtotal' => $cotizacion['subtotal'],
            'descuento' => $cotizacion['descuento'],
            'total' => $cotizacion['total'],
            'total_pagado' => 0,
            'saldo' => $cotizacion['total'],
            'estado' => EstadoReserva::PENDIENTE,
            'moneda_id' => $input->monedaId,
            'fecha_check_in' => $input->checkIn->format('Y-m-d'),
            'fecha_check_out' => $input->checkOut?->format('Y-m-d'),
            'adultos' => $input->adultos,
            'ninos' => $input->ninos,
        ]);

        return $reserva;
    }

    /**
     * @param  array<int, ServicioAdicionalItemData>  $items
     * @return array<int, array<string, mixed>>
     */
    private function serializarServicios(array $items): array
    {
        return array_map(static fn (ServicioAdicionalItemData $item): array => array_filter([
            'servicio_id' => $item->servicioId,
            'cantidad' => $item->cantidad,
            'precio' => $item->precio,
        ], static fn (mixed $valor): bool => $valor !== null), $items);
    }

    /**
     * @param  array<int, EspacioAdicionalItemData>  $items
     * @return array<int, array<string, mixed>>
     */
    private function serializarEspacios(array $items): array
    {
        return array_map(static fn (EspacioAdicionalItemData $item): array => array_filter([
            'espacio_id' => $item->espacioId,
            'cantidad' => $item->cantidad,
            'precio' => $item->precio,
        ], static fn (mixed $valor): bool => $valor !== null), $items);
    }

    /**
     * @param  array<int, HabitacionAdicionalItemData>  $items
     * @return array<int, array<string, mixed>>
     */
    private function serializarHabitaciones(array $items): array
    {
        return array_map(static fn (HabitacionAdicionalItemData $item): array => array_filter([
            'habitacion_id' => $item->habitacionId,
            'cantidad' => $item->cantidad,
            'precio' => $item->precio,
        ], static fn (mixed $valor): bool => $valor !== null), $items);
    }

    /**
     * @param  CrearReservaInputData|array<string, mixed>  $datos
     * @param  array<int, mixed>  $serviciosAdicionales
     * @param  array<int, mixed>  $espaciosAdicionales
     * @param  array<int, mixed>  $habitacionesAdicionales
     * @param  array{id: int, nombre: string, porcentaje: float, descripcion: string|null, vigente_hasta: string|null, promocion: string|null, condiciones: Collection<int, string>}|null  $beneficioAnticipoConfirmado
     * @param  array<string, array{inicio: DateTimeImmutable, fin: DateTimeImmutable}>  $agenda
     *
     * @throws Throwable
     */
    public function ejecutar(
        CrearReservaInputData|array $datos,
        array $serviciosAdicionales = [],
        array $espaciosAdicionales = [],
        array $habitacionesAdicionales = [],
        ?float $porcentajeAnticipoConfirmado = null,
        ?array $beneficioAnticipoConfirmado = null,
        array $agenda = [],
    ): Reserva {
        return DB::transaction(callback: function () use ($datos, $serviciosAdicionales, $espaciosAdicionales, $habitacionesAdicionales, $porcentajeAnticipoConfirmado, $beneficioAnticipoConfirmado, $agenda): Reserva {
            $input = $datos instanceof CrearReservaInputData
                ? $datos
                : CrearReservaInputData::fromArray($datos, $serviciosAdicionales, $espaciosAdicionales, $habitacionesAdicionales);

            $politica = $porcentajeAnticipoConfirmado === null
                ? $this->resolverAnticipo($input)
                : ['porcentaje' => $porcentajeAnticipoConfirmado, 'beneficio' => $beneficioAnticipoConfirmado];

            if ($politica['porcentaje'] === 0.0
                && $this->resolverTipoPago->resolver($input->datosOriginales) === TipoPagoReserva::ABONO_50) {
                $input = CrearReservaInputData::fromArray(
                    array_replace($input->datosOriginales, [
                        'tipo_pago_reserva' => TipoPagoReserva::SIN_PAGO->value,
                        'canal_pago_reserva' => 'sin_pago',
                    ]),
                    $this->extraerListaOriginal($input, 'servicios_adicionales'),
                    $this->extraerListaOriginal($input, 'espacios_adicionales'),
                    $this->extraerListaOriginal($input, 'habitaciones_adicionales'),
                    $input->clienteId,
                );
            }

            $this->validarFechas->validar($input->checkIn, $input->horaReserva);

            // Guard-clause de cupo: una salida/recorrido de servicio no puede exceder su aforo (flota fija).
            if ($input->tipo === TipoReserva::SERVICIO && ! ($input->datosOriginales['reserva_servicio_publica'] ?? false)) {
                $this->validarCupoServicio->ejecutar(
                    servicioId: $input->entidadPrincipalId,
                    participantes: $input->adultos + $input->ninos,
                );
            }

            // 1. Factoría (Factory Method): obtener el manejador según TipoReserva
            $handler = $this->scenarioFactory->fabricar($input->tipo);

            // 2. Builder: construir y validar el agregado de datos
            $builder = ReservaBuilder::nuevo();
            $builder = $handler->configurar(
                builder: $builder,
                datos: $input,
                serviciosAdicionales: $input->serviciosAdicionales,
                espaciosAdicionales: $input->espaciosAdicionales,
                habitacionesAdicionales: $input->habitacionesAdicionales,
            );

            $builder->conPorcentajeAnticipo($politica['porcentaje']);

            // 3. Persistencia de la cabecera
            $atributosReserva = $builder->construirAtributos(
                generarCodigo: $this->generarCodigo,
                obtenerMoneda: $this->obtenerMonedaPredeterminada,
            );
            $atributosReserva['beneficio_anticipo_aplicado'] = $politica['beneficio'];
            $reserva = $this->reservas->crear($atributosReserva);

            if ($politica['beneficio'] !== null && $input->clienteId !== null) {
                $beneficio = PromocionBeneficio::withTrashed()->find($politica['beneficio']['id']);
                $cliente = $this->clientes->buscarPorIdConTipo($input->clienteId);
                if ($beneficio !== null && $cliente !== null) {
                    app(RegistrarUsoBeneficioCliente::class)
                        ->registrar($beneficio, $cliente, ['reserva_id' => $reserva->id, 'metadata' => $politica['beneficio']]);
                }
            }

            // 4. Registrar bitácora inicial
            $this->registrarBitacora($reserva, $builder->obtenerDatosOriginales(), $builder->obtenerResumenRestaurante());

            // 5. Crear detalle principal
            $recursoPrincipal = $this->reservas->resolverRecurso($builder->obtenerTipo(), $builder->obtenerEntidadPrincipalId());
            $detallePrincipal = $this->crearDetallePrincipal(
                reserva: $reserva,
                recursoPrincipal: $recursoPrincipal,
                inicio: $builder->obtenerInicioPeriodo(),
                fin: $builder->obtenerFinPeriodo(),
                subtotal: $builder->obtenerSubtotal(),
                unidades: $builder->obtenerUnidades(),
                tipo: $builder->obtenerTipo(),
                precioPrincipal: $builder->obtenerPrecioPrincipal(),
                builder: $builder,
            );

            // 6. Validar y crear detalles adicionales
            $this->validarYCrearDetallesAdicionales(
                reserva: $reserva,
                detallePrincipal: $detallePrincipal,
                habitaciones: $builder->obtenerHabitacionesAdicionales(),
                servicios: $builder->obtenerServiciosAdicionales(),
                espacios: $builder->obtenerEspaciosAdicionales(),
                inicio: $builder->obtenerInicioPeriodo(),
                fin: $builder->obtenerFinPeriodo(),
                unidades: $builder->obtenerUnidades(),
                resumenRestaurante: $builder->obtenerResumenRestaurante(),
                agenda: $agenda,
            );

            // 7. Procesar pago inicial
            $reserva = $this->procesarPago($reserva, $builder->obtenerDatosOriginales());

            // 8. Carga de relaciones y despacho de evento
            $reservaCargada = $reserva->load('detalles.reservable', 'detalles.huespedes', 'historialEstados');
            ReservaCreada::dispatch($reservaCargada);

            return $reservaCargada;
        });
    }

    /**
     * @param  array<string, mixed>  $datos
     * @param  array<string, mixed>|null  $resumenRestaurante
     */
    private function registrarBitacora(Reserva $reserva, array $datos, ?array $resumenRestaurante): void
    {
        /** @var list<array{tipo: string, datos: array<string, mixed>}> $entradasBitacora */
        $entradasBitacora = $this->construirBitacoraReserva->paraCreacion($datos, $resumenRestaurante);

        foreach ($entradasBitacora as $entradaBitacora) {
            $reserva->crearEntradaBitacora($entradaBitacora['tipo'], $entradaBitacora['datos']);
        }
    }

    private function crearDetallePrincipal(
        Reserva $reserva,
        RecursoReservable $recursoPrincipal,
        DateTimeImmutable $inicio,
        DateTimeImmutable $fin,
        float $subtotal,
        int $unidades,
        TipoReserva $tipo,
        float $precioPrincipal,
        ReservaBuilder $builder,
    ): ReservaDetalle {
        $this->disponibilidadRecursos->bloquear($recursoPrincipal->id);

        if ($recursoPrincipal->control_disponibilidad !== ControlDisponibilidad::SIN_BLOQUEO
            && $this->disponibilidadRecursos->existeConflicto($recursoPrincipal->id, $inicio, $fin)) {
            throw new InvalidArgumentException("El recurso {$recursoPrincipal->nombre} no se encuentra disponible en las fechas y horas indicadas.");
        }

        $precioUnitarioDetalle = $tipo === TipoReserva::RESTAURANTE
            ? round($subtotal / max(1, $unidades), 2)
            : $precioPrincipal;

        $detallePrincipal = $this->reservas->crearDetalle($reserva, $recursoPrincipal, [
            'estado' => EstadoReservaDetalle::CONFIRMADO,
            'fecha_inicio' => $inicio,
            'fecha_fin' => $fin,
            'cantidad' => 1,
            'precio_unitario' => $precioUnitarioDetalle,
            'subtotal' => round($precioUnitarioDetalle * $unidades, 2),
        ]);

        $this->registrarHuespedes($detallePrincipal, $builder);

        return $detallePrincipal;
    }

    private function registrarHuespedes(ReservaDetalle $detalle, ReservaBuilder $builder): void
    {
        $huespedes = $builder->obtenerHuespedes();
        if ($huespedes === []) {
            $acompanantes = $builder->obtenerAcompanantes();
            if (is_array($acompanantes)) {
                $huespedes = $acompanantes;
            }
        }

        if ($huespedes !== []) {
            $this->reservas->crearHuespedes($detalle, $huespedes);
        }
    }

    /**
     * @param  array<int, array{habitacion_id: int, precio: float, periodo?: array{inicio: DateTimeImmutable, fin: DateTimeImmutable}|null}>  $habitaciones
     * @param  array<int, array{servicio_id: int, cantidad: int, precio: float, periodo?: array{inicio: DateTimeImmutable, fin: DateTimeImmutable}|null}>  $servicios
     * @param  array<int, array{espacio_id: int, cantidad: int, precio: float, periodo?: array{inicio: DateTimeImmutable, fin: DateTimeImmutable}|null}>  $espacios
     * @param  array<string, mixed>|null  $resumenRestaurante
     * @param  array<string, array{inicio: DateTimeImmutable, fin: DateTimeImmutable}>  $agenda
     */
    private function validarYCrearDetallesAdicionales(
        Reserva $reserva,
        ReservaDetalle $detallePrincipal,
        array $habitaciones,
        array $servicios,
        array $espacios,
        DateTimeImmutable $inicio,
        DateTimeImmutable $fin,
        int $unidades,
        ?array $resumenRestaurante,
        array $agenda,
    ): void {
        foreach ($servicios as &$servicio) {
            $servicio['periodo'] = $agenda['servicio:'.$servicio['servicio_id']] ?? null;
        }
        unset($servicio);
        foreach ($espacios as &$espacio) {
            $espacio['periodo'] = $agenda['espacio:'.$espacio['espacio_id']] ?? null;
        }
        unset($espacio);

        $recursos = $this->validarLote->ejecutar($habitaciones, $servicios, $espacios, $inicio, $fin);
        $horasVal = is_numeric($resumenRestaurante['horas'] ?? null) ? (float) $resumenRestaurante['horas'] : null;
        $this->reservas->crearDetallesAdicionales($reserva, $detallePrincipal, $recursos, $habitaciones, $servicios, $espacios, $inicio, $fin, $unidades, $horasVal);
    }

    /**
     * @param  array<string, mixed>  $datos
     */
    private function procesarPago(Reserva $reserva, array $datos): Reserva
    {
        $metodoPagoValor = $datos['metodo_pago_reserva'] ?? $datos['metodo_pago_abono'] ?? null;
        $metodoPago = is_numeric($metodoPagoValor) ? MetodoPago::tryFrom((int) $metodoPagoValor) : null;
        $monedaId = is_numeric($datos['moneda_id'] ?? null) ? (int) $datos['moneda_id'] : null;
        $referenciaPago = is_string($datos['referencia_pago_reserva'] ?? null)
            ? trim($datos['referencia_pago_reserva'])
            : (is_string($datos['referencia_abono'] ?? null) ? trim($datos['referencia_abono']) : null);

        $cargosIds = array_map(
            static function (mixed $id): int|string {
                if (is_int($id)) {
                    return $id;
                }
                if (is_numeric($id)) {
                    return (int) $id;
                }

                return is_string($id) ? $id : '';
            },
            is_array($datos['cargos_facturacion_ids'] ?? null) ? $datos['cargos_facturacion_ids'] : [],
        );

        $pagoStripe = $this->normalizarPagoPublico->esPagoPorStripe($datos);
        $pagoPublicoPorRevisar = ($datos['origen_pago_reserva'] ?? null) === 'publico'
            && $this->resolverTipoPago->resolver($datos) !== TipoPagoReserva::SIN_PAGO;
        if ($pagoStripe || $pagoPublicoPorRevisar) {
            $reserva = $this->registrarCobroInicial->ejecutar(
                reserva: $reserva,
                tipoPago: TipoPagoReserva::SIN_PAGO,
                monedaId: $monedaId,
                metodoPago: null,
                referencia: null,
                usuarioId: auth()->id() !== null ? (int) auth()->id() : null,
                montoSolicitado: null,
                cargosFacturacionIds: $cargosIds,
            );

            $tipoPagoPolitica = $this->resolverTipoPago->resolver($datos);
            $reserva->crearEntradaBitacora('politica_pago', [
                'canal' => 'sistema_publico',
                'pasarela' => $pagoStripe ? 'stripe' : 'transferencia',
                'tipo_cliente' => is_string($datos['tipo_cliente_pago'] ?? null) ? trim($datos['tipo_cliente_pago']) : 'publico',
                'tipo_pago_requerido' => $tipoPagoPolitica->value,
                'porcentaje_requerido' => $reserva->porcentaje_anticipo !== null ? (float) $reserva->porcentaje_anticipo : TipoPagoReserva::porcentajeAnticipoBase(),
                'opciones_disponibles' => ['stripe', 'transferencia'],
                'estado' => $pagoStripe ? 'pendiente_pasarela' : 'pendiente_revision',
            ]);

            return $this->reservas->actualizar($reserva, [
                'tipo_pago' => $tipoPagoPolitica,
                'total_pagado' => 0,
                'saldo' => (float) $reserva->total,
                'estado' => EstadoReserva::PENDIENTE,
            ]);
        }

        return $this->registrarCobroInicial->ejecutar(
            reserva: $reserva,
            tipoPago: $this->resolverTipoPago->resolver($datos),
            monedaId: $monedaId,
            metodoPago: $metodoPago,
            referencia: $referenciaPago !== '' ? $referenciaPago : null,
            usuarioId: auth()->id() !== null ? (int) auth()->id() : null,
            montoSolicitado: is_numeric($datos['monto_pago_reserva'] ?? null) ? (float) $datos['monto_pago_reserva'] : null,
            cargosFacturacionIds: $cargosIds,
        );
    }
}
