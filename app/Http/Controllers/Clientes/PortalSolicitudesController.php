<?php

declare(strict_types=1);

namespace App\Http\Controllers\Clientes;

use App\Interactors\Clientes\GestionarSolicitudesPortal;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

final readonly class PortalSolicitudesController
{
    public function __construct(private GestionarSolicitudesPortal $gestionar) {}

    public function store(int $id, Request $request): RedirectResponse
    {
        $user = $request->user();
        abort_if($user === null, 401);
        $datos = $request->validate(['fecha_check_in' => ['required', 'date', 'after_or_equal:today'],
            'fecha_check_out' => ['required', 'date', 'after:fecha_check_in'], 'habitacion_id' => ['required', 'integer', 'exists:habitaciones,id'],
            'adultos' => ['required', 'integer', 'min:1', 'max:30'], 'ninos' => ['required', 'integer', 'min:0', 'max:30'],
            'notas' => ['nullable', 'string', 'max:500'], 'clave' => ['required', 'uuid']]);
        try {
            $this->gestionar->solicitarCambio($id, $datos, $user);
        } catch (\DomainException $e) {
            return back()->withErrors(['solicitud' => $e->getMessage()]);
        }

        return back()->with('success', 'Solicitud recibida. El hotel enviará una propuesta para tu aceptación.');
    }

    public function update(int $solicitud, Request $request): RedirectResponse
    {
        $user = $request->user();
        abort_if($user === null, 401);
        $datos = $request->validate(['estado' => ['required', 'in:cancelada,completada']]);
        try {
            $this->gestionar->transicionar($solicitud, $datos['estado'], $user, true);
        } catch (\DomainException $e) {
            return back()->withErrors(['solicitud' => $e->getMessage()]);
        }

        return back()->with('success', 'Solicitud actualizada.');
    }
}
