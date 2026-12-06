<?php

declare(strict_types=1);

namespace App\Http\Controllers\Financiero;

use App\Http\Controllers\ReporteController;
use App\Interactors\Reportes\Financiero\AutorizarReporteFinanciero;
use App\Interactors\Reportes\Financiero\GenerarReporteFinanciero;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Validator;
use Symfony\Component\HttpFoundation\StreamedResponse;

final class ReporteFinancieroController extends ReporteController
{
    public function __construct(private readonly AutorizarReporteFinanciero $autorizar) {}

    public function cuentasCobrarPdf(Request $request, GenerarReporteFinanciero $reporte): Response|StreamedResponse|JsonResponse
    {
        $this->autorizar->ejecutar('HTB-FIN-001');

        [$fechaInicio, $fechaFin] = $this->rangoRequest($request);
        $formato = $this->textoRequest($request, 'formato_pagina');

        $params = ['fecha_inicio' => $fechaInicio, 'fecha_fin' => $fechaFin, 'formato_pagina' => $formato];

        return $this->manejarReporte(
            $request,
            'HTB-FIN-001',
            $params,
            fn () => $reporte->cuentasCobrarPdf($fechaInicio, $fechaFin, $formato),
        );
    }

    public function resumenEjecutivoPdf(Request $request, GenerarReporteFinanciero $reporte): Response|StreamedResponse|JsonResponse
    {
        $this->autorizar->ejecutar('HTB-FIN-003');

        [$fechaInicio, $fechaFin] = $this->rangoRequest($request);
        $formato = $this->textoRequest($request, 'formato_pagina');

        $params = ['fecha_inicio' => $fechaInicio, 'fecha_fin' => $fechaFin, 'formato_pagina' => $formato];

        return $this->manejarReporte($request, 'HTB-FIN-003', $params, fn () => $reporte->resumenEjecutivoPdf($fechaInicio, $fechaFin, $formato));
    }

    /** @return array{string, string} */
    private function rangoRequest(Request $request): array
    {
        $datos = [
            'fecha_inicio' => $this->fechaRequest($request, 'fecha_inicio', now()->startOfMonth()->format('Y-m-d')),
            'fecha_fin' => $this->fechaRequest($request, 'fecha_fin', now()->format('Y-m-d')),
        ];
        Validator::make($datos, [
            'fecha_inicio' => ['required', 'date_format:Y-m-d'],
            'fecha_fin' => ['required', 'date_format:Y-m-d', 'after_or_equal:fecha_inicio'],
        ], [
            'fecha_inicio.date_format' => 'La fecha inicial debe ser válida y tener formato AAAA-MM-DD.',
            'fecha_fin.date_format' => 'La fecha final debe ser válida y tener formato AAAA-MM-DD.',
            'fecha_fin.after_or_equal' => 'La fecha final no puede ser anterior a la inicial.',
        ])->validate();

        return [$datos['fecha_inicio'], $datos['fecha_fin']];
    }
}
