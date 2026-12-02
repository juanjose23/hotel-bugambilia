<?php

declare(strict_types=1);

namespace App\Http\Controllers\Publico;

use App\Http\Requests\SolicitudPublicaRequest;
use App\Interactors\Shared\RegistrarSolicitudPublica;
use App\Repository\Models\Servicios\Servicio;
use Illuminate\Http\RedirectResponse;

final readonly class SolicitudPublicaController
{
    public function __construct(private RegistrarSolicitudPublica $registrar) {}

    public function contacto(SolicitudPublicaRequest $request): RedirectResponse
    {
        $solicitud = $this->registrar->ejecutar($request->datos());

        return back()->with('exito', 'Mensaje registrado. Folio: '.$solicitud->folio.'.');
    }

    public function cotizacion(SolicitudPublicaRequest $request, Servicio $servicio): RedirectResponse
    {
        $solicitud = $this->registrar->ejecutar($request->datos(), $servicio);

        return back()->with('exito', 'Solicitud de cotización registrada. Folio: '.$solicitud->folio.'.');
    }
}
