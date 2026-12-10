<?php

declare(strict_types=1);

namespace App\Http\Requests\Concerns;

trait ReutilizaContactoDeReserva
{
    protected function prepareForValidation(): void
    {
        $usuario = $this->user();
        if ($usuario === null) {
            return;
        }

        $this->merge(array_filter([
            'nombre_cliente' => $usuario->persona?->nombre_completo ?: $usuario->name,
            'email_cliente' => $usuario->email,
            'telefono_cliente' => $usuario->persona?->telefono,
        ], static fn ($valor): bool => is_string($valor) && trim($valor) !== ''));
    }
}
