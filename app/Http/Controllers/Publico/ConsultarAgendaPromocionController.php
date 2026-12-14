<?php

declare(strict_types=1);

namespace App\Http\Controllers\Publico;

use App\BusinessLogic\Promociones\AgendaPromocionMixta;
use App\Repository\Queries\Reservas\ObtenerPromocionReservaQuery;
use Carbon\CarbonImmutable;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use InvalidArgumentException;

final class ConsultarAgendaPromocionController
{
    public function __invoke(string $promocion, Request $request, ObtenerPromocionReservaQuery $promociones, AgendaPromocionMixta $agenda): JsonResponse
    {
        $datos = $request->validate([
            'recurso' => ['required', 'string', 'max:40'],
            'mes' => ['required', 'date_format:Y-m'],
            'entrada' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
            'salida' => ['required', 'date_format:Y-m-d', 'after:entrada'],
            'personas' => ['required', 'integer', 'min:1', 'max:50'],
        ]);
        try {
            $oferta = $promociones->vigente($promocion, publica: true);
        } catch (InvalidArgumentException) {
            abort(404);
        }

        $clave = is_string($datos['recurso']) ? $datos['recurso'] : '';
        $recurso = $agenda->componentes($oferta)->get($clave);
        abort_if($recurso === null, 404);
        $mes = CarbonImmutable::createFromFormat('!Y-m', is_string($datos['mes']) ? $datos['mes'] : '');
        if (! $mes instanceof CarbonImmutable) {
            abort(422);
        }

        return response()->json(['horarios' => (object) $agenda->horarios(
            $recurso,
            CarbonImmutable::parse($datos['entrada']),
            CarbonImmutable::parse($datos['salida']),
            $mes,
            $mes->addMonths(2),
            (int) $datos['personas'],
        )]);
    }
}
