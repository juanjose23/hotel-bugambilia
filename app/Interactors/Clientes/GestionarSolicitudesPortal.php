<?php

declare(strict_types=1);

namespace App\Interactors\Clientes;

use App\BusinessLogic\Clientes\ValidarTransicionSolicitudPortal;
use App\BusinessLogic\Monedas\ConvertirMoneda;
use App\Enums\Cuentas\EstadoCuenta;
use App\Enums\Cuentas\TipoCuenta;
use App\Enums\Reservas\EstadoRecursoReservable;
use App\Enums\Reservas\EstadoReserva;
use App\Enums\Reservas\TipoReserva;
use App\Interactors\Cuentas\Gestion\AbrirCuenta;
use App\Interactors\Cuentas\Gestion\RegistrarDetalleCuenta;
use App\Interactors\Reservas\Gestion\ActualizarReserva;
use App\Repository\Models\Clientes\SolicitudPortal;
use App\Repository\Models\Reservas\Reserva;
use App\Repository\Models\User;
use App\Repository\Persistencia\Clientes\SolicitudPortalRepositorio;
use App\Repository\Persistencia\Cuentas\CuentaRepositorioInterface;
use App\Repository\Persistencia\Reservas\ReservaRepositorioInterface;
use App\Repository\Queries\Clientes\CatalogoPortalQuery;
use App\Repository\Queries\Reservas\DisponibilidadRecursoQuery;
use Carbon\Carbon;
use DomainException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

final readonly class GestionarSolicitudesPortal
{
    public function __construct(
        private SolicitudPortalRepositorio $solicitudes,
        private ReservaRepositorioInterface $reservas,
        private AutorizarReservaPortal $autorizar,
        private ValidarTransicionSolicitudPortal $transiciones,
        private RegistrarDetalleCuenta $registrarDetalle,
        private AbrirCuenta $abrirCuenta,
        private ConvertirMoneda $convertir,
        private ActualizarReserva $actualizarReserva,
        private DisponibilidadRecursoQuery $disponibilidad,
        private CatalogoPortalQuery $catalogo,
        private CuentaRepositorioInterface $cuentas,
    ) {}

    /** @param array<string, mixed> $datos */
    public function solicitarCambio(int $reservaId, array $datos, User $user): SolicitudPortal
    {
        return DB::transaction(function () use ($reservaId, $datos, $user): SolicitudPortal {
            $reserva = $this->reservas->obtenerPorIdConCuentasYMonedaConLock($reservaId);
            if ($reserva === null) {
                throw new DomainException('La reserva no existe.');
            }
            $this->autorizar->ejecutar($reserva, $user);
            if (! in_array($reserva->estado, [EstadoReserva::PENDIENTE, EstadoReserva::CONFIRMADA], true)) {
                throw new DomainException('Solo puedes cambiar una reserva antes del ingreso.');
            }
            if ($reserva->tipo_reserva !== TipoReserva::HABITACION) {
                throw new DomainException('Solicita a recepción los cambios de reservas de espacios o servicios.');
            }
            $clave = is_string($datos['clave'] ?? null) ? $datos['clave'] : (string) Str::uuid();
            $existente = $this->solicitudes->porClave($clave);
            if ($existente !== null) {
                if ($existente->reserva_id !== $reservaId || $existente->usuario_id !== $user->id) {
                    throw new DomainException('La solicitud no pertenece a esta reserva.');
                }

                return $existente;
            }
            $cambio = array_intersect_key($datos, array_flip(['fecha_check_in', 'fecha_check_out', 'habitacion_id', 'adultos', 'ninos', 'notas']));

            return $this->solicitudes->crear(['reserva_id' => $reservaId, 'usuario_id' => $user->id, 'tipo' => 'cambio_reserva',
                'clave' => $clave, 'datos' => ['solicitado' => $cambio, 'habitacion_nombre' => $this->catalogo->habitacionNombre(is_numeric($cambio['habitacion_id'] ?? null) ? (int) $cambio['habitacion_id'] : (int) $reserva->habitacion_id)], 'historial' => [['estado' => 'pendiente', 'fecha' => now()->toIso8601String()]]]);
        });
    }

    /** @param array{respuesta?: string|null, programada_para?: string|null} $entrada */
    public function transicionar(int $id, string $estado, User $user, bool $cliente, array $entrada = []): SolicitudPortal
    {
        return DB::transaction(function () use ($id, $estado, $user, $cliente, $entrada): SolicitudPortal {
            $solicitud = $this->solicitudes->bloquear($id);
            $reserva = $this->reservas->obtenerPorIdConCuentasYMonedaConLock((int) $solicitud->reserva_id);
            if ($reserva === null) {
                throw new DomainException('La reserva no existe.');
            }
            if ($cliente) {
                $this->autorizar->ejecutar($reserva, $user);
            } elseif (! $user->can($solicitud->tipo === 'servicio' ? 'Update:Servicio' : 'Update:Reserva')) {
                throw new DomainException('No tienes permiso para atender esta solicitud.');
            }
            if ($solicitud->estado === 'completada' && $estado === 'completada') {
                return $solicitud;
            }
            $this->transiciones->ejecutar((string) $solicitud->tipo, (string) $solicitud->estado, $estado, $cliente);
            $datos = $solicitud->datos;
            $cambios = ['estado' => $estado];
            if ($estado === 'rechazada' && trim((string) ($entrada['respuesta'] ?? '')) === '') {
                throw new DomainException('Explica el motivo del rechazo.');
            }
            if (isset($entrada['respuesta'])) {
                $cambios['respuesta'] = $entrada['respuesta'];
            }
            if ($solicitud->tipo === 'servicio') {
                if (in_array($estado, ['aceptada', 'programada', 'en_atencion', 'completada'], true)
                    && ! in_array($reserva->estado, [EstadoReserva::CONFIRMADA, EstadoReserva::CHECKED_IN], true)) {
                    throw new DomainException('La reserva ya no admite servicios.');
                }
                if ($estado === 'programada') {
                    $fecha = Carbon::parse((string) ($entrada['programada_para'] ?? ''));
                    if (! isset($entrada['programada_para']) || $fecha->isPast()) {
                        throw new DomainException('Indica una fecha futura para la atención.');
                    }
                    if (($reserva->fecha_check_in !== null && $fecha->lt($reserva->fecha_check_in)) || ($reserva->fecha_check_out !== null && $fecha->gte($reserva->fecha_check_out->copy()->addDay()->startOfDay()))) {
                        throw new DomainException('El horario debe estar dentro de la estancia.');
                    }
                    if ($solicitud->reservable_id !== null) {
                        $recurso = $this->solicitudes->bloquearRecurso($solicitud->reservable_id);
                        if ($recurso->estado !== EstadoRecursoReservable::ACTIVO) {
                            throw new DomainException('El recurso del servicio no está disponible.');
                        }
                        $fin = $fecha->copy()->addMinutes(max(1, $recurso->duracion_minutos ?? 60));
                        if ($this->disponibilidad->existeConflicto($recurso->id, $fecha, $fin)
                            || $this->solicitudes->conflictoHorario($recurso->id, $fecha, $fin, $solicitud->id)) {
                            throw new DomainException('El servicio ya está reservado en ese horario.');
                        }
                        $cambios['programada_hasta'] = $fin;
                    }
                    $cambios['programada_para'] = $fecha;
                }
                if (($datos['requiere_reserva'] ?? false) && in_array($estado, ['en_atencion', 'completada'], true) && $solicitud->programada_para === null) {
                    throw new DomainException('Programa primero el horario de este servicio.');
                }
                if ($estado === 'completada') {
                    if (! isset($datos['precio_unitario'], $datos['moneda_id'], $datos['nombre'], $datos['cantidad'])) {
                        throw new DomainException('La solicitud no contiene una cotización válida.');
                    }
                    $cuenta = $reserva->cuentas->firstWhere('estado', EstadoCuenta::ABIERTA)
                        ?? $this->abrirCuenta->ejecutar(TipoCuenta::ESTANCIA, reserva: $reserva, monedaId: (int) $reserva->moneda_id, usuarioId: $user->id);
                    $cuenta = $this->cuentas->bloquear($cuenta->id);
                    $precio = $this->convertir->entre((float) $datos['precio_unitario'], (int) $datos['moneda_id'], (int) $cuenta->moneda_id);
                    $detalle = $this->registrarDetalle->ejecutar($cuenta, 'Servicio: '.$datos['nombre'], $precio, (float) $datos['cantidad'], $solicitud,
                        creadorId: $user->id, descripcion: $datos['notas'] ?? null, metadatos: ['solicitud_portal_id' => $solicitud->id, 'cotizacion' => $datos]);
                    $cambios['detalle_cuenta_id'] = $detalle->id;
                }
            } elseif (in_array($estado, ['propuesta', 'completada'], true)) {
                if (! in_array($reserva->estado, [EstadoReserva::PENDIENTE, EstadoReserva::CONFIRMADA], true)) {
                    throw new DomainException('La reserva ya no admite cambios.');
                }
                if (! isset($datos['solicitado'])) {
                    throw new DomainException('La solicitud no contiene los cambios solicitados.');
                }
                $payload = $this->solicitudes->datosCambio($reserva);
                $payload = array_replace($payload, $datos['solicitado']);
                $payload['cotizacion_portal'] = true;
                $payload['usuario_id'] = $user->id;
                if ($estado === 'propuesta') {
                    $datos['propuesta'] = $this->cotizarCambio($reserva, $payload);
                    $datos['total_anterior'] = (float) $reserva->total;
                    $datos['moneda_id'] = $reserva->moneda_id;
                    $datos['version_reserva'] = $reserva->updated_at?->toJSON();
                    $datos['vence'] = now()->addHours(24)->toIso8601String();
                    $cambios['datos'] = $datos;
                } else {
                    if (! isset($datos['vence'], $datos['propuesta']) || ! array_key_exists('version_reserva', $datos)) {
                        throw new DomainException('La propuesta está incompleta.');
                    }
                    if (now()->gt(Carbon::parse($datos['vence'])) || $datos['version_reserva'] !== $reserva->updated_at?->toJSON()) {
                        throw new DomainException('La propuesta venció o la reserva cambió. Solicita una nueva propuesta al hotel.');
                    }
                    $cotizacion = $this->cotizarCambio($reserva, $payload);
                    if (abs((float) $cotizacion['total'] - (float) $datos['propuesta']['total']) > 0.005) {
                        throw new DomainException('La tarifa cambió. El hotel debe emitir una nueva propuesta.');
                    }
                    $this->actualizarReserva->ejecutar($reserva, $payload);
                }
            }
            $historial = $solicitud->historial ?? [];
            $historial[] = ['estado' => $estado, 'fecha' => now()->toIso8601String(), 'usuario_id' => $user->id, 'respuesta' => $entrada['respuesta'] ?? null];

            return $this->solicitudes->actualizar($solicitud, $cambios + ['historial' => $historial]);
        });
    }

    /** @param array<string, mixed> $datos
     * @return array{total: float} */
    private function cotizarCambio(Reserva $reserva, array $datos): array
    {
        try {
            return $this->actualizarReserva->cotizar($reserva, $datos);
        } catch (\InvalidArgumentException $e) {
            throw new DomainException($e->getMessage(), previous: $e);
        }
    }
}
