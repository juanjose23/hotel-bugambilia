<?php

declare(strict_types=1);

namespace App\Http\Controllers\Publico;

use App\Http\Controllers\Controller;
use App\Interactors\Sitio\ObtenerDatosAcercaDe;
use App\Presenters\Sitio\AcercaDePresenter;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

final class AcercaDeController extends Controller
{
    public function __invoke(
        Request $request,
        ObtenerDatosAcercaDe $obtenerDatos,
        AcercaDePresenter $presenter
    ): Response {
        $datos = $presenter->presentar($obtenerDatos->ejecutar());

        return Inertia::render('acerca-de/AcercaDe', $datos);
    }
}
