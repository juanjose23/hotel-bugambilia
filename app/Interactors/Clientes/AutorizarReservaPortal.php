<?php

declare(strict_types=1);

namespace App\Interactors\Clientes;

use App\Repository\Models\Reservas\Reserva;
use App\Repository\Models\User;
use DomainException;

final class AutorizarReservaPortal
{
    public function ejecutar(Reserva $reserva, ?User $user, ?string $codigo = null): void
    {
        $codigoValido = $codigo !== null && trim($codigo) !== ''
            && hash_equals((string) $reserva->codigo_reserva, trim($codigo));
        $propietario = $user !== null && (
            ($user->persona?->cliente?->id !== null && $user->persona->cliente->id === $reserva->cliente_id)
            || ($user->hasVerifiedEmail() && strcasecmp((string) $user->email, (string) $reserva->email_cliente) === 0)
        );
        if (! $codigoValido && ! $propietario && ! ($user !== null && ($user->is_admin || $user->can('View:Reserva')))) {
            throw new DomainException('No tienes permiso para consultar esta reservación.');
        }
    }
}
