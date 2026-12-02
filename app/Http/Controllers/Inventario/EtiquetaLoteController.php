<?php

declare(strict_types=1);

namespace App\Http\Controllers\Inventario;

use App\Http\Controllers\Controller;
use App\Repository\Models\Inventario\Lote;
use App\Repository\Queries\Inventario\Lotes\ObtenerEtiquetaLote;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Gate;

final class EtiquetaLoteController extends Controller
{
    public function __invoke(Lote $lote, ObtenerEtiquetaLote $etiquetas): View
    {
        $preparado = str_starts_with($lote->codigo_lote, 'TMP-') || str_starts_with($lote->codigo_lote, 'PRD-');
        $puedeCocina = auth()->user()?->can('Page:MateriaPrimaCocina') || auth()->user()?->can('Page:CocinaPedidos');
        abort_unless(Gate::allows('view', $lote) || ($preparado && $puedeCocina), 403);

        return view('reports.inventario.etiqueta-lote', ['etiqueta' => $etiquetas->ejecutar($lote)]);
    }
}
