<?php

declare(strict_types=1);

namespace App\Interactors\Clientes;

use App\Enums\HabitacionesEspacios\TipoEspacio;
use App\Enums\Reservas\EstadoReserva;
use App\Enums\Reservas\TipoReserva;
use App\Repository\Models\Reservas\Reserva;
use App\Repository\Models\User;
use App\Repository\Queries\Restaurante\Pedidos\ObtenerPreordenPublicaQuery;
use Illuminate\Support\Facades\DB;

final readonly class GestionarPreordenMesaPortal
{
    public const BITACORA = 'preorden_portal';

    public function __construct(
        private AutorizarReservaPortal $autorizar,
        private ObtenerPreordenPublicaQuery $menu,
    ) {}

    public function disponible(Reserva $reserva, ?User $usuario): bool
    {
        return $reserva->tipo_reserva === TipoReserva::RESTAURANTE
            && in_array($reserva->estado, [EstadoReserva::PENDIENTE, EstadoReserva::CONFIRMADA], true)
            && $reserva->fecha_check_in !== null
            && $reserva->fecha_check_in->toDateString() >= today()->toDateString()
            && $this->autorizar->esPropietario($reserva, $usuario)
            && $reserva->espacio?->tipo === TipoEspacio::MESA;
    }

    /** @return array<string, mixed> */
    public function preparar(int $id, ?User $usuario): array
    {
        $reserva = Reserva::query()->findOrFail($id);
        abort_unless($this->disponible($reserva, $usuario), 404);

        return [
            'reserva' => ['id' => $reserva->id, 'codigo' => $reserva->codigo_reserva, 'mesa' => $reserva->espacio?->nombre],
            'menu' => $this->menu->menu($reserva->moneda_id),
            'incluidos' => $reserva->ultimaEntradaBitacora('preorden')['items'] ?? [],
            'seleccion' => $reserva->ultimaEntradaBitacora(self::BITACORA)['items'] ?? [],
        ];
    }

    /** @param array<array-key, mixed> $items */
    public function guardar(int $id, ?User $usuario, array $items): void
    {
        $normalizados = [];

        foreach ($items as $item) {
            if (! is_array($item)) {
                continue;
            }

            $platoId = $item['plato_id'] ?? null;
            $cantidad = $item['cantidad'] ?? null;
            $observaciones = $item['observaciones'] ?? null;

            if (! is_numeric($platoId) || ! is_numeric($cantidad)) {
                continue;
            }

            $normalizados[] = [
                'plato_id' => (int) $platoId,
                'cantidad' => (int) $cantidad,
                'observaciones' => is_string($observaciones) ? $observaciones : null,
            ];
        }

        DB::transaction(function () use ($id, $usuario, $normalizados): void {
            $reserva = Reserva::query()->lockForUpdate()->findOrFail($id);
            abort_unless($this->disponible($reserva, $usuario), 404);
            $reserva->actualizarOCrearEntradaBitacora(self::BITACORA, [
                'items' => $this->menu->ejecutar($normalizados, $reserva->moneda_id),
            ]);
        });
    }
}
