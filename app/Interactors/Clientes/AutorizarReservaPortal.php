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
        $propietario = $this->esPropietario($reserva, $user);
        if (! $codigoValido && ! $propietario && ! ($user !== null && ($user->is_admin || $user->can('View:Reserva')))) {
            throw new DomainException('No tienes permiso para consultar esta reservación.');
        }
    }

    public function esPropietario(Reserva $reserva, ?User $usuario): bool
    {
        if ($usuario === null) {
            return false;
        }

        $clienteId = $usuario->persona?->cliente?->id;

        return ($clienteId !== null && $clienteId === $reserva->cliente_id)
            || ($usuario->hasVerifiedEmail() && strcasecmp((string) $usuario->email, (string) $reserva->email_cliente) === 0);
    }
}
