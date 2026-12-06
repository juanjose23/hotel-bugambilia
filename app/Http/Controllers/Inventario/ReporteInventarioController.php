<?php

declare(strict_types=1);

namespace App\Http\Controllers\Inventario;

use App\Enums\Reportes\FormatoReporte;
use App\Http\Controllers\ReporteController;
use App\Interactors\Inventario\Reportes\GenerarReporteInventario;
use App\Repository\Models\Inventario\Lote;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

final class ReporteInventarioController extends ReporteController
{
    public function __construct(
        private readonly GenerarReporteInventario $generarReporteInventario,
    ) {}

    public function stockPorProductoPdf(Request $request): Response|StreamedResponse|JsonResponse
    {
        return $this->manejarReporte(
            $request,
            'HTB-INV-001',
            $request->all(),
            fn () => $this->streamPdf(
                $this->generarReporteInventario->execute('stockPorProductoPdf', $request->all()),
                'HTB-INV-001-Stock-Producto.pdf',
            ),
        );
    }

    public function stockPorProductoExcel(Request $request): Response|StreamedResponse|JsonResponse
    {
        return $this->manejarReporte($request, 'HTB-INV-001', $request->all(), fn () => $this->generarReporteInventario->executeExcel('stockPorProductoExcel', $request->all()), FormatoReporte::Excel);
    }

    public function movimientosPdf(Request $request): Response|StreamedResponse|JsonResponse
    {
        return $this->manejarReporte(
            $request,
            'HTB-INV-002',
            $request->all(),
            fn () => $this->streamPdf(
                $this->generarReporteInventario->execute('movimientosPdf', $request->all()),
                'HTB-INV-002-Movimientos.pdf',
            ),
        );
    }

    public function movimientosExcel(Request $request): Response|StreamedResponse|JsonResponse
    {
        return $this->manejarReporte($request, 'HTB-INV-002', $request->all(), fn () => $this->generarReporteInventario->executeExcel('movimientosExcel', $request->all()), FormatoReporte::Excel);
    }

    public function cuarentenaPdf(Request $request): Response|StreamedResponse|JsonResponse
    {
        return $this->manejarReporte(
            $request,
            'HTB-INV-004',
            $request->all(),
            fn () => $this->streamPdf(
                $this->generarReporteInventario->execute('cuarentenaPdf', $request->all()),
                'HTB-INV-004-Cuarentena.pdf',
            ),
        );
    }

    public function cuarentenaExcel(Request $request): Response|StreamedResponse|JsonResponse
    {
        return $this->manejarReporte($request, 'HTB-INV-004', $request->all(), fn () => $this->generarReporteInventario->executeExcel('cuarentenaExcel', $request->all()), FormatoReporte::Excel);
    }

    public function proximosVencerPdf(Request $request): Response|StreamedResponse|JsonResponse
    {
        return $this->manejarReporte(
            $request,
            'HTB-INV-005',
            $request->all(),
            fn () => $this->streamPdf(
                $this->generarReporteInventario->execute('proximosVencerPdf', $request->all()),
                'HTB-INV-005-Proximos-Vencer.pdf',
            ),
        );
    }

    public function proximosVencerExcel(Request $request): Response|StreamedResponse|JsonResponse
    {
        return $this->manejarReporte($request, 'HTB-INV-005', $request->all(), fn () => $this->generarReporteInventario->executeExcel('proximosVencerExcel', $request->all()), FormatoReporte::Excel);
    }

    public function mermasPdf(Request $request): Response|StreamedResponse|JsonResponse
    {
        return $this->manejarReporte(
            $request,
            'HTB-INV-006',
            $request->all(),
            fn () => $this->streamPdf(
                $this->generarReporteInventario->execute('mermasPdf', $request->all()),
                'HTB-INV-006-Mermas.pdf',
            ),
        );
    }

    public function mermasExcel(Request $request): Response|StreamedResponse|JsonResponse
    {
        return $this->manejarReporte($request, 'HTB-INV-006', $request->all(), fn () => $this->generarReporteInventario->executeExcel('mermasExcel', $request->all()), FormatoReporte::Excel);
    }

    public function valorizacionPdf(Request $request): Response|StreamedResponse|JsonResponse
    {
        return $this->manejarReporte(
            $request,
            'HTB-INV-007',
            $request->all(),
            fn () => $this->streamPdf(
                $this->generarReporteInventario->execute('valorizacionPdf', $request->all()),
                'HTB-INV-007-Valorizacion.pdf',
            ),
        );
    }

    public function valorizacionExcel(Request $request): Response|StreamedResponse|JsonResponse
    {
        return $this->manejarReporte($request, 'HTB-INV-007', $request->all(), fn () => $this->generarReporteInventario->executeExcel('valorizacionExcel', $request->all()), FormatoReporte::Excel);
    }

    public function rotacionPdf(Request $request): Response|StreamedResponse|JsonResponse
    {
        return $this->manejarReporte(
            $request,
            'HTB-INV-008',
            $request->all(),
            fn () => $this->streamPdf(
                $this->generarReporteInventario->execute('rotacionPdf', $request->all()),
                'HTB-INV-008-Rotacion.pdf',
            ),
        );
    }

    public function rotacionExcel(Request $request): Response|StreamedResponse|JsonResponse
    {
        return $this->manejarReporte($request, 'HTB-INV-008', $request->all(), fn () => $this->generarReporteInventario->executeExcel('rotacionExcel', $request->all()), FormatoReporte::Excel);
    }

    public function trazabilidadLotePdf(Request $request, Lote $lote): Response|StreamedResponse|JsonResponse
    {
        $loteId = (int) $lote->id;
        $codigoLote = (string) $lote->codigo_lote;
        $params = array_merge($request->all(), ['lote_id' => $loteId]);

        return $this->manejarReporte(
            $request,
            'HTB-INV-011',
            $params,
            fn () => $this->streamPdf(
                $this->generarReporteInventario->execute('trazabilidadLotePdf', $params),
                "HTB-INV-011-Trazabilidad-Lote-{$codigoLote}.pdf",
            ),
        );
    }

    public function vencidosPdf(Request $request): Response|StreamedResponse|JsonResponse
    {
        return $this->manejarReporte(
            $request,
            'HTB-INV-012',
            $request->all(),
            fn () => $this->streamPdf(
                $this->generarReporteInventario->execute('vencidosPdf', $request->all()),
                'HTB-INV-012-Lotes-Vencidos.pdf',
            ),
        );
    }

    public function vencidosExcel(Request $request): Response|StreamedResponse|JsonResponse
    {
        return $this->manejarReporte($request, 'HTB-INV-012', $request->all(), fn () => $this->generarReporteInventario->executeExcel('vencidosExcel', $request->all()), FormatoReporte::Excel);
    }

    public function mermasTotalesExcel(Request $request): Response|StreamedResponse|JsonResponse
    {
        return $this->manejarReporte($request, 'HTB-INV-006', $request->all(), fn () => $this->generarReporteInventario->executeExcel('mermasExcel', $request->all()), FormatoReporte::Excel);
    }

    public function stockMinimoPdf(Request $request): Response|StreamedResponse|JsonResponse
    {
        return $this->manejarReporte(
            $request,
            'HTB-INV-009',
            $request->all(),
            fn () => $this->streamPdf(
                $this->generarReporteInventario->execute('stockMinimoPdf', $request->all()),
                'HTB-INV-009-Stock-Minimo.pdf',
            ),
        );
    }

    public function stockMinimoExcel(Request $request): Response|StreamedResponse|JsonResponse
    {
        return $this->manejarReporte($request, 'HTB-INV-009', $request->all(), fn () => $this->generarReporteInventario->executeExcel('stockMinimoExcel', $request->all()), FormatoReporte::Excel);
    }

    public function ajustesPdf(Request $request): Response|StreamedResponse|JsonResponse
    {
        return $this->manejarReporte(
            $request,
            'HTB-INV-010',
            $request->all(),
            fn () => $this->streamPdf(
                $this->generarReporteInventario->execute('ajustesPdf', $request->all()),
                'HTB-INV-010-Ajustes-Inventario.pdf',
            ),
        );
    }

    public function ajustesExcel(Request $request): Response|StreamedResponse|JsonResponse
    {
        return $this->manejarReporte($request, 'HTB-INV-010', $request->all(), fn () => $this->generarReporteInventario->executeExcel('ajustesExcel', $request->all()), FormatoReporte::Excel);
    }

    public function costoVentasPdf(Request $request): Response|StreamedResponse|JsonResponse
    {
        return $this->manejarReporte(
            $request,
            'HTB-INV-013',
            $request->all(),
            fn () => $this->streamPdf(
                $this->generarReporteInventario->execute('costoVentasPdf', $request->all()),
                'HTB-INV-013-Costo-Ventas.pdf',
            ),
        );
    }

    public function costoVentasExcel(Request $request): Response|StreamedResponse|JsonResponse
    {
        return $this->manejarReporte($request, 'HTB-INV-013', $request->all(), fn () => $this->generarReporteInventario->executeExcel('costoVentasExcel', $request->all()), FormatoReporte::Excel);
    }
}
