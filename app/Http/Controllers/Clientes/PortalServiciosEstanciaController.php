<?php

declare(strict_types=1);

namespace App\Http\Controllers\Clientes;

use App\Http\Controllers\Controller;
use App\Http\Requests\Clientes\SolicitarServicioEstanciaRequest;
use App\Interactors\Clientes\ObtenerCatalogoServiciosEstancia;
use App\Interactors\Clientes\ObtenerDetalleReservaPortal;
use App\Interactors\Clientes\SolicitarServicioEstancia;
use App\Repository\Models\User;
use DomainException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

final class PortalServiciosEstanciaController extends Controller
{
    public function __construct(
        private readonly ObtenerDetalleReservaPortal $obtenerDetalle,
        private readonly ObtenerCatalogoServiciosEstancia $obtenerCatalogo,
        private readonly SolicitarServicioEstancia $solicitarServicio,
    ) {}

    public function create(int $id, Request $request): Response
    {
        /** @var User|null $user */
        $user = $request->user();
        $codigo = $request->string('codigo')->toString();

        try {
            $reserva = $this->obtenerDetalle->ejecutar($id, $user, $codigo !== '' ? $codigo : null);
        } catch (DomainException $exception) {
            abort(404, $exception->getMessage());
        }

        $moneda = $reserva['moneda'] ?? null;
        $monedaId = is_array($moneda) && is_numeric($moneda['id'] ?? null) ? (int) $moneda['id'] : null;
        $servicios = $this->obtenerCatalogo->ejecutar($monedaId);

        return Inertia::render('portal/SolicitarServicios', [
            'reserva' => $reserva,
            'servicios' => $servicios,
        ]);
    }

    public function store(int $id, SolicitarServicioEstanciaRequest $request): RedirectResponse|JsonResponse
    {
        /** @var User|null $user */
        $user = $request->user();

        try {
            $resultado = $this->solicitarServicio->ejecutar($id, $request->datosServicio(), $user);
        } catch (DomainException $exception) {
            if ($request->expectsJson()) {
                return response()->json(['message' => $exception->getMessage()], 422);
            }

            return back()->withErrors(['error' => $exception->getMessage()]);
        }

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'data' => $resultado,
                'message' => 'Solicitud recibida. El hotel confirmará la atención y el cargo se aplicará al completar el servicio.',
            ]);
        }

        $nombreServicio = is_string($resultado['servicio'] ?? null) ? $resultado['servicio'] : 'solicitado';

        return redirect()->route('portal.reservas.show', ['id' => $id])
            ->with('success', "Solicitud de {$nombreServicio} recibida. Puedes consultar su estado en esta reserva.");
    }
}
