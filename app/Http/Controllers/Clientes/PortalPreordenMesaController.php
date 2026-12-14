<?php

declare(strict_types=1);

namespace App\Http\Controllers\Clientes;

use App\Interactors\Clientes\GestionarPreordenMesaPortal;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

final class PortalPreordenMesaController
{
    public function edit(int $id, Request $request, GestionarPreordenMesaPortal $preorden): Response
    {
        return Inertia::render('portal/PreordenMesa', $preorden->preparar($id, $request->user()));
    }

    public function update(int $id, Request $request, GestionarPreordenMesaPortal $preorden): RedirectResponse
    {
        $datos = $request->validate([
            'items' => ['present', 'array', 'max:30'],
            'items.*.plato_id' => ['required', 'integer', 'min:1', 'distinct'],
            'items.*.cantidad' => ['required', 'integer', 'min:1', 'max:50'],
            'items.*.observaciones' => ['nullable', 'string', 'max:250'],
        ]);

        try {
            $preorden->guardar($id, $request->user(), $datos['items']);
        } catch (DomainException $exception) {
            throw ValidationException::withMessages(['items' => $exception->getMessage()]);
        }

        return redirect()->route('portal.reservas.show', ['id' => $id])->with('success', 'Tu preorden quedó guardada.');
    }
}
