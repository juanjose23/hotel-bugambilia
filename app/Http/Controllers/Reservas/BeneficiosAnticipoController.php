<?php

declare(strict_types=1);

namespace App\Http\Controllers\Reservas;

use App\BusinessLogic\Reservas\Calculos\BeneficiosAnticipoReserva;
use App\Enums\Reservas\TipoPagoReserva;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class BeneficiosAnticipoController
{
    public function __invoke(Request $request, BeneficiosAnticipoReserva $beneficios): JsonResponse
    {
        $datos = $request->validate([
            'habitacion_id' => ['nullable', 'integer', 'min:1'],
            'promocion_id' => ['nullable', 'integer', 'min:1'],
            'fecha' => ['nullable', 'date_format:Y-m-d'],
            'noches' => ['nullable', 'integer', 'min:0'],
            'monto' => ['nullable', 'numeric', 'min:0'],
        ]);

        return response()->json([
            'porcentaje_base' => TipoPagoReserva::porcentajeAnticipoBase(),
            'beneficios' => $beneficios->opciones(
                $request->user()?->persona?->cliente,
                isset($datos['habitacion_id']) ? (int) $datos['habitacion_id'] : null,
                isset($datos['promocion_id']) ? (int) $datos['promocion_id'] : null,
                $datos,
            ),
        ])->header('Cache-Control', 'private, no-store');
    }
}
