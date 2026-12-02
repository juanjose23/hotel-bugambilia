<?php

declare(strict_types=1);

namespace App\Interactors\Clientes;

use App\Repository\Models\Reservas\Reserva;
use App\Repository\Models\Reservas\ReservaBitacora;
use App\Repository\Models\User;
use DomainException;

final class RegistrarValoracionEstancia
{
    public function __construct(private readonly AutorizarReservaPortal $autorizar) {}

    /**
     * @return array<string, mixed>
     */
    public function ejecutar(int $reservaId, int $estrellas, ?string $comentario = null, ?User $user = null, ?string $codigo = null): array
    {
        /** @var Reserva|null $reserva */
        $reserva = Reserva::find($reservaId);

        if ($reserva === null) {
            throw new DomainException("La reserva #{$reservaId} no existe.");
        }

        $this->autorizar->ejecutar($reserva, $user, $codigo);

        $bitacora = ReservaBitacora::create([
            'reserva_id' => $reserva->id,
            'tipo' => 'valoracion_estancia',
            'datos' => [
                'estrellas' => $estrellas,
                'comentario' => $comentario,
                'valorado_por' => $user !== null ? $user->name : $reserva->nombre_cliente,
                'fecha' => now()->toIso8601String(),
            ],
        ]);

        return [
            'id' => $bitacora->id,
            'estrellas' => $estrellas,
            'comentario' => $comentario,
        ];
    }
}
