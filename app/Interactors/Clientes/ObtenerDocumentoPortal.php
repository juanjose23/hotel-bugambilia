<?php

declare(strict_types=1);

namespace App\Interactors\Clientes;

use App\Actions\Clientes\GenerarReciboPortal;
use App\Repository\Models\Cuentas\Cuenta;
use App\Repository\Models\Cuentas\PagoCuenta;
use App\Repository\Models\User;
use Symfony\Component\HttpFoundation\Response;

final readonly class ObtenerDocumentoPortal
{
    public function __construct(
        private AutorizarReservaPortal $autorizar,
        private GenerarReciboPortal $generarRecibo,
    ) {}

    private function autorizar(?Cuenta $cuenta, ?User $user): void
    {
        abort_if($cuenta === null || $user === null, 404);
        $clienteId = $user->persona?->cliente?->id;
        if ($clienteId !== null && $clienteId === $cuenta->cliente_id) {
            return;
        }
        if ($cuenta->reserva === null) {
            abort_unless($user->is_admin || $user->can('View:Cuenta'), 404);

            return;
        }
        try {
            $this->autorizar->ejecutar($cuenta->reserva, $user);
        } catch (\DomainException) {
            abort(404);
        }
    }

    public function recibo(PagoCuenta $pago, ?User $user): Response
    {
        $this->autorizar($pago->cuenta, $user);

        return $this->generarRecibo->ejecutar($pago);
    }
}
