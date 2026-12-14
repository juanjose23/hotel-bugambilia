<?php

declare(strict_types=1);

namespace App\Interactors\Reservas\Gestion;

use App\Repository\Models\Clientes\Cliente;
use App\Repository\Models\Personas\Persona;
use App\Repository\Models\User;
use App\Repository\Persistencia\Usuarios\ClientePersistencia;
use Illuminate\Support\Facades\DB;

final readonly class ResolverClienteDeCuenta
{
    public function __construct(private ClientePersistencia $clientes) {}

    public function ejecutar(?User $usuario): ?Cliente
    {
        $persona = $usuario?->persona;
        if ($persona === null) {
            return null;
        }

        if ($persona->cliente instanceof Cliente) {
            return $persona->cliente;
        }

        $cliente = DB::transaction(function () use ($persona): Cliente {
            $titular = Persona::query()->lockForUpdate()->findOrFail($persona->id);

            return $this->clientes->crearORecuperarDesdePersona($titular, []);
        });

        $persona->setRelation('cliente', $cliente);

        return $cliente;
    }
}
