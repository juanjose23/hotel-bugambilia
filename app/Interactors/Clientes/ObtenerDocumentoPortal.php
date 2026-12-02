<?php

declare(strict_types=1);

namespace App\Interactors\Clientes;

use App\Actions\Clientes\GenerarReciboPortal;
use App\Enums\Facturacion\EstadoFactura;
use App\Interactors\Facturacion\ImprimirFactura;
use App\Repository\Models\Cuentas\Cuenta;
use App\Repository\Models\Cuentas\PagoCuenta;
use App\Repository\Models\Facturacion\Factura;
use App\Repository\Models\User;
use Symfony\Component\HttpFoundation\Response;

final readonly class ObtenerDocumentoPortal
{
    public function __construct(
        private AutorizarReservaPortal $autorizar,
        private ImprimirFactura $imprimir,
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

    public function factura(Factura $factura, ?User $user): Response
    {
        $this->autorizar($factura->cuenta, $user);
        abort_if($factura->estado === EstadoFactura::Borrador, 404);

        return $this->imprimir->ejecutarPdf($factura, true, guardarArchivoAuditoria: false);
    }

    public function recibo(PagoCuenta $pago, ?User $user): Response
    {
        $this->autorizar($pago->cuenta, $user);

        return $this->generarRecibo->ejecutar($pago);
    }
}
