<?php

declare(strict_types=1);

namespace App\Http\Controllers\Clientes;

use App\Http\Controllers\Controller;
use App\Http\Requests\Clientes\ActualizarPerfilClienteRequest;
use App\Interactors\Clientes\ActualizarPerfilClientePortal;
use App\Presenters\Clientes\PortalPresenter;
use App\Repository\Models\User;
use App\Repository\Queries\Clientes\ObtenerReservasPortalClienteQuery;
use DomainException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

final class PortalPerfilController extends Controller
{
    public function __construct(
        private readonly ObtenerReservasPortalClienteQuery $reservas,
        private readonly PortalPresenter $presenter,
        private readonly ActualizarPerfilClientePortal $actualizarPerfil,
    ) {}

    public function edit(Request $request): Response
    {
        /** @var User $user */
        $user = $request->user();
        $cliente = $user->persona?->cliente;

        return Inertia::render('portal/Perfil', [
            'cliente' => $this->presenter->cliente($user, $cliente),
            'estadisticas' => $this->reservas->estadisticasPerfil($cliente?->id, $user->hasVerifiedEmail() ? $user->email : null),
        ]);
    }

    public function update(ActualizarPerfilClienteRequest $request): RedirectResponse|JsonResponse
    {
        /** @var User $user */
        $user = $request->user();

        /** @var array{nombre: string, email: string, telefono?: string|null, identificacion?: string|null, tipo_identificacion?: string|null} $datos */
        $datos = $request->validated();

        try {
            $resultado = $this->actualizarPerfil->ejecutar($user, $datos);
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
                'message' => 'Perfil actualizado exitosamente.',
            ]);
        }

        return redirect()->route('portal.perfil')
            ->with('success', 'Perfil actualizado exitosamente.');
    }
}
