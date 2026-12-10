<?php

declare(strict_types=1);

namespace App\Http\Controllers\Clientes;

use App\Http\Controllers\Controller;
use App\Interactors\Clientes\ObtenerDashboardPortalCliente;
use App\Presenters\Clientes\PortalPresenter;
use App\Repository\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

final class PortalPedidosController extends Controller
{
    public function __construct(
        private readonly ObtenerDashboardPortalCliente $obtenerDashboard,
        private readonly PortalPresenter $presenter,
    ) {}

    public function __invoke(Request $request): Response
    {
        /** @var User $user */
        $user = $request->user();
        $cliente = $user->persona?->cliente;
        $pedidos = null;

        $obtenerPedidos = function () use ($cliente, &$pedidos): array {
            return $pedidos ??= $this->obtenerDashboard->pedidos($cliente?->id);
        };

        return Inertia::render('portal/MisPedidos', [
            'pedidos_activos' => fn () => $obtenerPedidos()['pedidos_activos'],
            'historial_pedidos' => fn () => $obtenerPedidos()['historial_pedidos'],
            'cliente' => fn () => $this->presenter->cliente($user, $cliente),
        ]);
    }
}
