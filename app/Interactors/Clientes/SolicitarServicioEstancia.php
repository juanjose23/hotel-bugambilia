<?php

declare(strict_types=1);

namespace App\Interactors\Clientes;

use App\Enums\Reservas\EstadoRecursoReservable;
use App\Enums\Reservas\EstadoReserva;
use App\Repository\Models\User;
use App\Repository\Persistencia\Clientes\SolicitudPortalRepositorio;
use App\Repository\Persistencia\Reservas\ReservaRepositorioInterface;
use App\Repository\Persistencia\Servicios\ServicioRepositorioInterface;
use DomainException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

final readonly class SolicitarServicioEstancia
{
    public function __construct(
        private ReservaRepositorioInterface $reservas,
        private ServicioRepositorioInterface $servicios,
        private SolicitudPortalRepositorio $solicitudes,
        private AutorizarReservaPortal $autorizar,
        private CotizarServicioPortal $cotizar,
    ) {}

    /** @param array{servicio_id: int, cantidad: float, notas?: string|null, clave?: string} $datos
     * @return array<string, mixed> */
    public function ejecutar(int $reservaId, array $datos, ?User $user = null): array
    {
        return DB::transaction(function () use ($reservaId, $datos, $user): array {
            $reserva = $this->reservas->obtenerPorIdConCuentasYMonedaConLock($reservaId);
            if ($reserva === null) {
                throw new DomainException('La reserva no existe.');
            }
            $this->autorizar->ejecutar($reserva, $user);
            if ($user === null) {
                throw new DomainException('Inicia sesión para solicitar servicios.');
            }
            $clave = $datos['clave'] ?? (string) Str::uuid();
            $existente = $this->solicitudes->porClave($clave);
            if ($existente !== null) {
                if ($existente->reserva_id !== $reservaId || $existente->usuario_id !== $user->id) {
                    throw new DomainException('La solicitud no pertenece a esta reserva.');
                }

                return ['id' => $existente->id, 'servicio' => $existente->datos['nombre'] ?? 'Servicio', 'estado' => $existente->estado];
            }
            if (! in_array($reserva->estado, [EstadoReserva::CONFIRMADA, EstadoReserva::CHECKED_IN], true)) {
                throw new DomainException('La reserva debe estar confirmada o con estancia activa.');
            }
            $servicio = $this->servicios->buscarActivoConPrecios((int) $datos['servicio_id']);
            if ($servicio === null || ($servicio->reservable_id !== null
                && $servicio->reservable?->estado !== EstadoRecursoReservable::ACTIVO)) {
                throw new DomainException('El servicio no está disponible.');
            }
            $cantidad = (float) $datos['cantidad'];
            if (! is_finite($cantidad) || $cantidad < 1 || $cantidad > 50) {
                throw new DomainException('La cantidad debe estar entre 1 y 50.');
            }
            if ($reserva->moneda_id === null) {
                throw new DomainException('La reserva no tiene una moneda configurada.');
            }
            $precio = $this->cotizar->ejecutar($servicio, (int) $reserva->moneda_id);
            $solicitud = $this->solicitudes->crear(['reserva_id' => $reservaId, 'usuario_id' => $user->id,
                'reservable_id' => $servicio->reservable_id, 'tipo' => 'servicio', 'estado' => 'pendiente', 'clave' => $clave,
                'datos' => $precio + ['servicio_id' => $servicio->id, 'nombre' => $servicio->nombre, 'cantidad' => $cantidad,
                    'notas' => $datos['notas'] ?? null, 'total' => round($precio['precio_unitario'] * $cantidad, 2), 'requiere_reserva' => $servicio->reservable_id !== null],
                'historial' => [['estado' => 'pendiente', 'fecha' => now()->toIso8601String(), 'usuario_id' => $user->id]]]);

            return ['id' => $solicitud->id, 'servicio' => $servicio->nombre, 'estado' => 'pendiente'];
        });
    }
}
