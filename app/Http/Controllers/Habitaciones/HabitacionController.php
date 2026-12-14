<?php

declare(strict_types=1);

namespace App\Http\Controllers\Habitaciones;

use App\Http\Controllers\Controller;
use App\Http\Requests\Habitaciones\ConsultarDisponibilidadHabitacionRequest;
use App\Interactors\Habitaciones\ObtenerHabitacionDetalle;
use App\Interactors\Habitaciones\ObtenerHabitaciones;
use App\Interactors\Habitaciones\ObtenerHabitacionReserva;
use App\Repository\Queries\Habitaciones\ObtenerFiltrosHomeQuery;
use App\Support\Barcode\Support\Utilidades\FormatearPaginacion;
use Carbon\CarbonImmutable;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

final class HabitacionController extends Controller
{
    public function index(Request $request, ObtenerHabitaciones $interactor, ObtenerFiltrosHomeQuery $filtros): Response
    {
        $categoria = $request->string('categoria')->toString();
        $busqueda = $request->string('buscar')->toString();
        $adultos = min(20, max(0, $request->integer('adultos', $request->integer('huespedes', $request->integer('personas')))));
        $ninos = min(20, max(0, $request->integer('ninos')));
        $checkIn = $this->parseFecha($request->string('check_in')->toString());
        $checkOut = $this->parseFecha($request->string('check_out')->toString());

        $paginator = $interactor->ejecutar(
            categoria: $categoria !== '' ? $categoria : null,
            busqueda: $busqueda !== '' ? $busqueda : null,
            huespedes: $adultos > 0 ? $adultos : null,
            ninos: $ninos,
            checkIn: $checkIn,
            checkOut: $checkOut,
            precioMin: $request->query('precio_min') !== null && is_numeric($request->query('precio_min')) ? max(0, (float) $request->query('precio_min')) : null,
            precioMax: $request->query('precio_max') !== null && is_numeric($request->query('precio_max')) ? max(0, (float) $request->query('precio_max')) : null,
            servicioId: $request->integer('amenidad') ?: null,
            orden: $request->string('orden')->toString(),
        );

        return Inertia::render('habitaciones/Habitaciones', [
            'rooms' => $paginator->items(),
            'categorias' => $interactor->categorias(),
            'selectedCategory' => $categoria !== '' ? $categoria : null,
            'searchQuery' => $busqueda,
            'filtrosDisponibles' => $filtros->ejecutar(),
            'pagination' => FormatearPaginacion::ejecutar($paginator),
        ]);
    }

    private function parseFecha(string $valor): ?CarbonImmutable
    {
        if (trim($valor) === '') {
            return null;
        }

        try {
            return CarbonImmutable::parse($valor)->startOfDay();
        } catch (\Throwable) {
            return null;
        }
    }

    public function show(string $slug, ObtenerHabitacionDetalle $interactor): Response
    {
        return Inertia::render('habitaciones/HabitacionDetalle', $interactor->ejecutar($slug));
    }

    public function mostrarReserva(
        string $slug,
        Request $request,
        ObtenerHabitacionDetalle $interactor,
    ): Response {
        $data = $interactor->ejecutar($slug);

        return Inertia::render('reservas/ReservarHabitacion', [
            ...$data,
            'initialCheckIn' => $request->query('check_in', ''),
            'initialCheckOut' => $request->query('check_out', ''),
            'initialAdultos' => min(20, max(1, $request->integer('adultos', $request->integer('huespedes', 2)))),
            'initialNinos' => min(20, max(0, $request->integer('ninos'))),
        ]);
    }

    public function disponibilidad(
        string $slug,
        ConsultarDisponibilidadHabitacionRequest $request,
        ObtenerHabitacionReserva $interactor,
    ): JsonResponse {
        /** @var array{fecha_check_in: string, fecha_check_out: string, adultos?: int|null, ninos?: int|null} $validated */
        $validated = $request->validated();

        return response()->json($interactor->recomendarDisponibilidad(
            slug: $slug,
            checkIn: CarbonImmutable::parse((string) $validated['fecha_check_in']),
            checkOut: CarbonImmutable::parse((string) $validated['fecha_check_out']),
            adultos: is_numeric($validated['adultos'] ?? null) ? (int) $validated['adultos'] : 1,
            ninos: is_numeric($validated['ninos'] ?? null) ? (int) $validated['ninos'] : 0,
        ));
    }

    public function diasAgotados(
        string $slug,
        Request $request,
        ObtenerHabitacionReserva $interactor,
    ): JsonResponse {
        $meses = is_numeric($request->query('meses'))
            ? min(18, max(1, (int) $request->query('meses')))
            : 12;

        $adultos = is_numeric($request->query('adultos'))
            ? max(1, (int) $request->query('adultos'))
            : null;

        $ninos = is_numeric($request->query('ninos'))
            ? max(0, (int) $request->query('ninos'))
            : null;

        return response()->json($interactor->calendarioDisponibilidad($slug, $meses, $adultos, $ninos));
    }
}
