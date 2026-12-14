<?php

declare(strict_types=1);

namespace App\Actions\Reservas;

use App\Repository\Models\User;

final class GuardarTelefonoDeCuenta
{
    public function ejecutar(?User $usuario, mixed $telefono): void
    {
        if (! is_string($telefono)) {
            return;
        }

        $telefono = trim($telefono);
        if ($usuario === null || $telefono === '') {
            return;
        }

        $usuario->persona()->update(['telefono' => $telefono]);
    }
}
