<?php

declare(strict_types=1);

namespace App\Http\Controllers\Clientes;

use App\Interactors\Clientes\ObtenerDocumentosPortal;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

final readonly class PortalDocumentosListadoController
{
    public function __construct(private ObtenerDocumentosPortal $documentos) {}

    public function __invoke(Request $request): Response
    {
        $user = $request->user();
        abort_if($user === null, 401);

        return Inertia::render('portal/Documentos', [
            'cuentas' => fn () => $this->documentos->cuentas($user),
            'cliente' => fn () => $this->documentos->perfil($user),
        ]);
    }
}
