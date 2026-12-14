<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Symfony\Component\HttpFoundation\Response;

final class MostrarAccesoReserva
{
    public function handle(Request $request, Closure $next, string $tipo): Response
    {
        if ($request->user() !== null) {
            return $next($request);
        }

        $catalogo = match ($tipo) {
            'habitación' => 'habitaciones',
            'promoción' => 'promociones',
            'espacio' => 'espacios',
            'servicio' => 'servicios',
            default => 'restaurante',
        };

        $referencia = (string) ($request->route('slug') ?? $request->route('promocion') ?? '');
        $datos = array_filter([
            $referencia !== '' ? 'Referencia: '.$referencia : null,
            $request->filled('check_in') ? 'Llegada: '.$request->string('check_in')->limit(25) : null,
            $request->filled('check_out') ? 'Salida: '.$request->string('check_out')->limit(25) : null,
            $request->filled('adultos') || $request->filled('huespedes') ? 'Adultos: '.$request->integer('adultos', $request->integer('huespedes')) : null,
            $request->filled('ninos') ? 'Niños: '.$request->integer('ninos') : null,
        ]);
        $consulta = [
            'asunto' => 'Solicitud de reserva de '.$tipo,
            'mensaje' => 'Quisiera consultar disponibilidad para una reserva de '.$tipo.'.'
                .($datos === [] ? '' : "\n".implode("\n", $datos)),
        ];

        return Inertia::render('reservas/AccesoReserva', [
            'tipo' => $tipo,
            'urlLogin' => route('login', ['reserva' => $request->getRequestUri()], false),
            'urlSolicitud' => route('contacto', $consulta, false).'#formulario-contacto',
            'urlCatalogo' => route($catalogo, absolute: false),
        ])->toResponse($request);
    }
}
