<?php

declare(strict_types=1);

namespace App\Http\Controllers\Clientes;

use App\Interactors\Clientes\ObtenerDocumentoPortal;
use App\Repository\Models\Cuentas\PagoCuenta;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

final readonly class PortalDocumentosController
{
    public function __construct(private ObtenerDocumentoPortal $documentos) {}

    public function recibo(PagoCuenta $pago, Request $request): Response
    {
        return $this->documentos->recibo($pago, $request->user());
    }
}
