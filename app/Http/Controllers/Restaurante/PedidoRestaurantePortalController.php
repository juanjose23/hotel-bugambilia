<?php

declare(strict_types=1);

namespace App\Http\Controllers\Restaurante;

use App\BusinessLogic\Restaurante\Mesas\VerificarRestauranteActivo;
use App\Http\Controllers\Controller;
use App\Interactors\Restaurante\Pedidos\PedirRestauranteDesdePortal;
use App\Repository\Models\User;
use App\Repository\Queries\Restaurante\Pedidos\ObtenerPreordenPublicaQuery;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

final class PedidoRestaurantePortalController extends Controller
{
    public function create(VerificarRestauranteActivo $restaurante, ObtenerPreordenPublicaQuery $menu): Response
    {
        abort_unless($restaurante->estaHabilitadoWeb(), 404);

        return Inertia::render('restaurante/Pedir', ['menu' => $menu->menu()]);
    }

    public function store(Request $request, PedirRestauranteDesdePortal $pedir): RedirectResponse
    {
        $usuario = $request->user();
        abort_unless($usuario instanceof User, 401);

        /** @var array{clave: string, items: list<array{plato_id: int, cantidad: int, precio: float, observaciones?: ?string}>} $datos */
        $datos = $request->validate([
            'clave' => ['required', 'uuid'],
            'items' => ['required', 'array', 'list', 'min:1', 'max:20'],
            'items.*' => ['array:plato_id,cantidad,precio,observaciones'],
            'items.*.plato_id' => ['required', 'integer', 'distinct'],
            'items.*.cantidad' => ['required', 'integer', 'min:1', 'max:10'],
            'items.*.precio' => ['required', 'numeric', 'min:0.01'],
            'items.*.observaciones' => ['nullable', 'string', 'max:150'],
        ]);

        try {
            $pedido = $pedir->ejecutar($usuario, $datos['clave'], $datos['items']);
        } catch (DomainException $exception) {
            throw ValidationException::withMessages(['items' => $exception->getMessage()]);
        }

        return to_route('portal.pedidos.index')->with('success', "Pedido {$pedido->codigo} enviado a preparación.");
    }
}
