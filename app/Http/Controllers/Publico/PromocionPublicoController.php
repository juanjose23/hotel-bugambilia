<?php

declare(strict_types=1);

namespace App\Http\Controllers\Publico;

use App\Http\Controllers\Controller;
use App\Interactors\Promociones\ObtenerPromocionDetalle;
use App\Interactors\Promociones\ObtenerPromociones;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use InvalidArgumentException;

final class PromocionPublicoController extends Controller
{
    public function index(Request $request, ObtenerPromociones $interactor): Response
    {
        $categoria = $request->string('categoria')->toString();
        $busqueda = $request->string('buscar')->toString();

        $data = $interactor->ejecutar(
            categoria: $categoria !== '' ? $categoria : null,
            busqueda: $busqueda !== '' ? $busqueda : null,
        );

        return Inertia::render('promociones/Promociones', [
            'promociones' => $data['promociones'],
            'categorias' => $data['categorias'],
            'selectedCategory' => $categoria !== '' ? $categoria : null,
            'searchQuery' => $busqueda,
        ]);
    }

    public function show(string $promocion, ObtenerPromocionDetalle $obtenerDetalle): Response
    {
        try {
            $data = $obtenerDetalle->ejecutar($promocion);
        } catch (InvalidArgumentException) {
            abort(404, 'La promoción ya no está disponible.');
        }

        return Inertia::render('promociones/DetallePromocion', $data);
    }
}
