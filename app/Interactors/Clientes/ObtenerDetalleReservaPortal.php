<?php

declare(strict_types=1);

namespace App\Interactors\Clientes;

use App\Enums\Reservas\EstadoReserva;
use App\Presenters\Clientes\CuentaPortalPresenter;
use App\Repository\Models\Cuentas\Cuenta;
use App\Repository\Models\Reservas\Reserva;
use App\Repository\Models\User;
use App\Repository\Persistencia\Clientes\SolicitudPortalRepositorio;
use App\Repository\Persistencia\Tesoreria\TesoreriaRepositorio;
use App\Repository\Queries\Clientes\CatalogoPortalQuery;
use App\Repository\Queries\Clientes\DetalleReservaPortalQuery;
use DomainException;

final class ObtenerDetalleReservaPortal
{
    public function __construct(
        private readonly AutorizarReservaPortal $autorizar,
        private readonly SolicitudPortalRepositorio $solicitudes,
        private readonly CatalogoPortalQuery $catalogo,
        private readonly DetalleReservaPortalQuery $detalleQuery,
        private readonly CuentaPortalPresenter $cuentaPresenter,
        private readonly TesoreriaRepositorio $tesoreria,
        private readonly GestionarPreordenMesaPortal $preorden,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function ejecutar(int $reservaId, ?User $user = null, ?string $codigo = null): array
    {
        $reserva = $this->detalleQuery->ejecutar($reservaId);

        if ($reserva === null) {
            throw new DomainException("La reserva #{$reservaId} no existe.");
        }

        $this->autorizar->ejecutar($reserva, $user, $codigo);
        $this->detalleQuery->cargarDetalle($reserva);

        $hab = $reserva->habitacion;
        /** @var Cuenta|null $cuentaPrincipal */
        $cuentaPrincipal = $reserva->cuentas->first();

        $destinos = $reserva->detalles->filter(fn ($d): bool => $d->reservable?->habitacion !== null);
        if ($destinos->isEmpty()) {
            $destinos = $reserva->detalles;
        }

        $cuentas = [];
        foreach ($reserva->cuentas->sortBy('id') as $cuenta) {
            $cuentas[] = $this->cuentaPresenter->presentar($cuenta, config('tesoreria.habilitado') === true && $this->tesoreria->reservaAdmitePago($cuenta));
        }
        $solicitudes = $this->solicitudes->porReserva($reserva->id)->map(fn ($s): array => ['id' => $s->id, 'tipo' => $s->tipo, 'estado' => $s->estado, 'datos' => $s->datos, 'respuesta' => $s->respuesta, 'programada_para' => $s->programada_para?->toIso8601String(), 'historial' => $s->historial])->all();

        $principal = $reserva->detalles->firstWhere('parent_id', null);
        $agenda = $reserva->promocion_id && $hab !== null && $principal !== null
            ? $reserva->detalles->filter(fn ($detalle): bool => $detalle->parent_id !== null
                && $detalle->reservable?->habitacion === null
                && ($detalle->fecha_inicio != $principal->fecha_inicio || $detalle->fecha_fin != $principal->fecha_fin))
                ->sortBy('fecha_inicio')->map(fn ($detalle): array => [
                    'id' => $detalle->id,
                    'nombre' => $detalle->reservable?->nombre,
                    'fecha' => $detalle->fecha_inicio->format('d/m/Y'),
                    'inicio' => $detalle->fecha_inicio->format('H:i'),
                    'fin' => $detalle->fecha_fin?->format('H:i'),
                ])->values()->all()
            : [];

        return [
            'id' => $reserva->id,
            'agenda_promocion' => $agenda,
            'codigo_reserva' => $reserva->codigo_reserva,
            'url_preorden_mesa' => $this->preorden->disponible($reserva, $user)
                ? route('portal.reservas.preorden', ['id' => $reserva->id])
                : null,
            'estado' => $reserva->estado->value,
            'estado_label' => $reserva->estado->getLabel(),
            'tipo_reserva' => $reserva->tipo_reserva->value,
            'tipo_reserva_label' => $reserva->tipo_reserva->getLabel(),
            'nombre_cliente' => $reserva->nombre_cliente,
            'email_cliente' => $reserva->email_cliente,
            'telefono_cliente' => $reserva->telefono_cliente,
            'fecha_check_in' => $reserva->fecha_check_in?->format('Y-m-d'),
            'fecha_check_out' => $reserva->fecha_check_out?->format('Y-m-d'),
            'hora_reserva' => $reserva->hora_reserva,
            'noches' => $reserva->noches,
            'adultos' => $reserva->adultos,
            'ninos' => $reserva->ninos,
            'total' => (float) $reserva->total,
            'beneficio_anticipo_aplicado' => $reserva->beneficio_anticipo_aplicado,
            'total_pagado' => (float) $reserva->total_pagado,
            'saldo' => (float) $reserva->saldo,
            'moneda' => [
                'id' => $reserva->moneda?->id,
                'codigo' => $reserva->moneda !== null ? (string) $reserva->moneda->codigo : 'USD',
                'simbolo' => $reserva->moneda !== null ? (string) $reserva->moneda->simbolo : '$',
                'nombre' => $reserva->moneda !== null ? (string) $reserva->moneda->nombre : 'Dólar',
            ],
            'recurso' => [
                'id' => $hab !== null ? (int) $hab->id : ($reserva->espacio !== null ? (int) $reserva->espacio->id : null),
                'nombre' => $hab !== null ? (string) $hab->nombre : ($reserva->espacio !== null ? (string) $reserva->espacio->nombre : 'Hospedaje'),
                'categoria' => $hab !== null && $hab->categoria !== null ? (string) $hab->categoria->nombre : 'Suite',
                'codigo' => $hab !== null ? $hab->codigo : ($reserva->espacio !== null ? $reserva->espacio->codigo : null),
                'imagenes' => $hab !== null ? $hab->imagenes->map(fn ($img) => ['url' => (string) $img->url])->all() : [],
                'servicios_incluidos' => $hab !== null ? $hab->servicioAsignaciones->map(fn ($sa) => [
                    'id' => $sa->servicio !== null ? (int) $sa->servicio->id : null,
                    'nombre' => $sa->servicio !== null ? (string) $sa->servicio->nombre : null,
                ])->filter(fn ($s) => $s['id'] !== null)->values()->all() : [],
            ],
            'alojamientos' => $destinos->map(fn ($d): array => ['id' => $d->id, 'nombre' => (string) ($d->reservable->nombre ?? '')])->values()->all(),
            'acompanantes' => $reserva->acompanantes,
            'cuenta' => $cuentas[0] ?? null,
            'cuentas' => $cuentas,
            'solicitudes' => $solicitudes,
            'habitaciones_opciones' => ($hab !== null && in_array($reserva->estado, [EstadoReserva::PENDIENTE, EstadoReserva::CONFIRMADA, EstadoReserva::CHECKED_IN], true))
                ? $this->catalogo->habitaciones()
                : [],
            'devolucion_cancelacion' => $reserva->estado === EstadoReserva::CANCELADA ? $this->resumenDevolucion($reserva) : null,
            'puede_reportar_transferencia' => $cuentaPrincipal !== null
                && $this->tesoreria->reservaAdmitePago($cuentaPrincipal),
            'puede_cancelar' => in_array($reserva->estado, [EstadoReserva::PENDIENTE, EstadoReserva::CONFIRMADA], true),
            'puede_solicitar_servicios' => in_array($reserva->estado, [EstadoReserva::CONFIRMADA, EstadoReserva::CHECKED_IN], true),
            'url_voucher' => route('reservas.voucher', [
                'reserva' => $reserva->id,
                'codigo' => $reserva->codigo_reserva,
            ]),
            'url_pago_saldo' => $reserva->admitePagoPortal() ? route('reservas.pago', [
                'reserva' => $reserva->id,
                'codigo' => $reserva->codigo_reserva,
            ]) : null,
        ];
    }

    /** @return array<string, mixed>|null */
    private function resumenDevolucion(Reserva $reserva): ?array
    {
        $cancelacion = $this->detalleQuery->cancelacion($reserva);
        if ($cancelacion === null) {
            return null;
        }
        $politica = is_array($cancelacion['politica'] ?? null) ? $cancelacion['politica'] : [];
        $pendientes = $cancelacion['reembolsos_pendientes_administracion'] ?? [];

        return ['importe' => (is_numeric($cancelacion['monto_reembolso'] ?? null) ? (float) $cancelacion['monto_reembolso'] : 0.0),
            'penalizacion' => (is_numeric($politica['monto_penalizacion'] ?? null) ? (float) $politica['monto_penalizacion'] : 0.0),
            'estado' => $pendientes !== [] ? 'Al cancelar quedó una devolución pendiente de administración. Consulta su resolución en tus pagos.' : 'Consulta los reembolsos registrados en tus pagos.'];
    }
}
