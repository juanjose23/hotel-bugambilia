<?php

declare(strict_types=1);

namespace App\Http\Controllers\Clientes;

use App\BusinessLogic\Reservas\Calculos\BeneficiosAnticipoReserva;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

final class PortalBeneficiosController
{
    public function __invoke(Request $request, BeneficiosAnticipoReserva $beneficios): Response
    {
        return Inertia::render('portal/MisBeneficios', [
            'beneficios' => $beneficios->opciones($request->user()?->persona?->cliente, catalogo: true),
        ]);
    }
}
