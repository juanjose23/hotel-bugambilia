<?php

declare(strict_types=1);

namespace App\Http\Controllers\Espacios;

use App\Http\Controllers\Controller;
use App\Interactors\Espacios\ObtenerEspacioDetalle;
use App\Interactors\Espacios\ObtenerEspacios;
use App\Interactors\Reservas\Gestion\ObtenerOpcionesReserva;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

final class EspacioController extends Controller
{
    public function index(Request $request, ObtenerEspacios $interactor): Response
    {
        $tipo = $request->string('tipo')->toString();

        return Inertia::render('espacios/Espacios', [
            'espacios' => $interactor->ejecutar($tipo !== '' ? $tipo : null),
            'tipos' => $interactor->tiposDisponibles(),
            'tipoSeleccionado' => $tipo !== '' ? $tipo : 'TODOS',
        ]);
    }

    public function show(
        string|int $slug,
        ObtenerEspacioDetalle $interactor,
        ObtenerOpcionesReserva $opciones,
    ): Response|RedirectResponse {
        return $this->renderizarEspacio('espacios/EspacioDetalle', $slug, $interactor, $opciones);
    }

    public function mostrarReserva(
        string|int $slug,
        ObtenerEspacioDetalle $interactor,
        ObtenerOpcionesReserva $opciones,
    ): Response|RedirectResponse {
        return $this->renderizarEspacio('espacios/EspacioReservar', $slug, $interactor, $opciones);
    }

    private function renderizarEspacio(
        string $pagina,
        string|int $slug,
        ObtenerEspacioDetalle $interactor,
        ObtenerOpcionesReserva $opciones,
    ): Response|RedirectResponse {
        $detalle = $interactor->ejecutar($slug);
        $space = $detalle['space'];

        if (! empty($space['es_restaurante']) || (is_string($space['tipo'] ?? null) && strtolower($space['tipo']) === 'restaurante') || $slug === 'restaurante') {
            return to_route('restaurante');
        }

        $rawId = $space['id'] ?? null;
        $espacioId = is_numeric($rawId) ? (int) $rawId : 0;

        return Inertia::render($pagina, [
            ...$detalle,
            'fechaMinima' => now('America/Managua')->toDateString(),
            'whatsappEventos' => config('hotel.eventos.whatsapp'),
            'opcionesReserva' => $opciones->ejecutar($espacioId),
        ]);
    }
}
