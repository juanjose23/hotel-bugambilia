<?php

declare(strict_types=1);

namespace App\Http\Controllers\Reservas;

use App\BusinessLogic\Promociones\AgendaPromocionMixta;
use App\Enums\HabitacionesEspacios\TipoEspacio;
use App\Enums\Reservas\ControlDisponibilidad;
use App\Interactors\Restaurante\Mesas\ObtenerMesasDisponibles;
use App\Repository\Models\Espacios\Espacio;
use App\Repository\Models\Habitaciones\Habitacion;
use App\Repository\Models\Reservas\RecursoReservable;
use App\Repository\Models\Servicios\Servicio;
use App\Repository\Queries\Promociones\ObtenerOpcionesReservaPromocionQuery;
use App\Repository\Queries\Reservas\DisponibilidadRecursoQuery;
use App\Repository\Queries\Reservas\ObtenerDiasAgotadosHabitacionQuery;
use App\Repository\Queries\Reservas\ObtenerPromocionReservaQuery;
use Carbon\CarbonImmutable;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use InvalidArgumentException;

final class CalendarioRecursoController
{
    public function __invoke(
        Request $request,
        ObtenerMesasDisponibles $mesas,
        ObtenerPromocionReservaQuery $promociones,
        ObtenerOpcionesReservaPromocionQuery $opciones,
        ObtenerDiasAgotadosHabitacionQuery $habitaciones,
        DisponibilidadRecursoQuery $disponibilidad,
        AgendaPromocionMixta $agenda,
    ): JsonResponse {
        $datos = $request->validate([
            'mes' => ['required', 'date_format:Y-m'],
            'adultos' => ['required', 'integer', 'min:1', 'max:30'],
            'ninos' => ['nullable', 'integer', 'min:0', 'max:20'],
            'duracion_horas' => ['nullable', 'integer', 'min:1', 'max:5'],
            'mesa_id' => ['nullable', 'integer', 'min:1'],
            'promocion' => ['nullable', 'string', 'max:80'],
            'opcion' => ['required_with:promocion', 'nullable', 'string', 'max:80'],
            'hora' => ['nullable', 'date_format:H:i'],
        ]);

        $mes = is_string($datos['mes']) ? $datos['mes'] : '';
        $inicio = CarbonImmutable::createFromFormat('!Y-m', $mes);
        if (! $inicio instanceof CarbonImmutable) {
            abort(422);
        }
        $inicio = $inicio->startOfMonth();
        $fin = $inicio->addMonths(2);
        abort_if($inicio < CarbonImmutable::today()->startOfMonth() || $inicio > CarbonImmutable::today()->addMonths(24), 422);

        $adultos = (int) $datos['adultos'];
        $ninos = (int) ($datos['ninos'] ?? 0);
        $personas = $adultos + $ninos;
        $duracion = (int) ($datos['duracion_horas'] ?? 1);
        $mesaId = isset($datos['mesa_id']) ? (int) $datos['mesa_id'] : null;

        if (empty($datos['promocion'])) {
            return response()->json(['dias_agotados' => $mesas->diasAgotados($inicio, $fin, $duracion, $personas, $mesaId)]);
        }

        try {
            $promocion = $promociones->vigente($datos['promocion'], publica: true);
        } catch (InvalidArgumentException) {
            abort(404);
        }

        $opcion = collect($opciones->ejecutar($promocion))->firstWhere('key', $datos['opcion']);
        abort_if($opcion === null, 404);
        $id = $opcion['recurso_id'];
        if ($opcion['tipo'] === 'habitacion') {
            $habitacion = Habitacion::findOrFail($id);
            $agotados = $habitaciones->porCategoria((int) $habitacion->categoria_id, $inicio, $fin,
                adultos: $adultos, ninos: $ninos, limitarHabitaciones: [$id])['dias_agotados'];

            $programables = $agenda->componentes($promocion);
            $incluidos = $promocion->items
                ->filter(fn ($item): bool => (bool) ($item->incluido ?? true))
                ->map(fn ($item) => $item->item)
                ->filter(fn ($item): bool => $item instanceof Habitacion || $item instanceof Espacio || $item instanceof Servicio)
                ->reject(fn ($item): bool => $programables->contains(fn ($programable): bool => $programable->is($item)));
            $recursosIds = [];
            foreach ($incluidos as $item) {
                $item->loadMissing('reservable');
                $recurso = $item->getRelation('reservable');
                if ($recurso instanceof RecursoReservable
                    && $recurso->control_disponibilidad !== ControlDisponibilidad::SIN_BLOQUEO) {
                    $recursosIds[] = $recurso->id;
                }
            }
            $intervalos = $disponibilidad->intervalosOcupados($recursosIds, $inicio, $fin);

            for ($dia = $inicio; $dia < $fin; $dia = $dia->addDay()) {
                foreach ($intervalos as $ocupaciones) {
                    foreach ($ocupaciones as [$desde, $hasta]) {
                        if ($desde < $dia->addDay() && ($hasta === null || $hasta > $dia)) {
                            $agotados[] = $dia->toDateString();

                            continue 3;
                        }
                    }
                }
            }
            $agotados = array_values(array_unique($agotados));
        } elseif ($opcion['tipo'] === 'restaurante' && ($id === 0 || Espacio::whereKey($id)
            ->whereIn('tipo', [TipoEspacio::MESA, TipoEspacio::RESTAURANTE])->exists())) {
            $mesa = Espacio::whereKey($id)->where('tipo', TipoEspacio::MESA)->exists() ? $id : null;
            $agotados = $mesas->diasAgotados($inicio, $fin, $duracion, $personas, $mesa);
        } else {
            $recurso = $opcion['tipo'] === 'servicio' ? Servicio::findOrFail($id)->reservable()->first() : Espacio::findOrFail($id)->reservable()->first();
            $intervalos = $recurso === null || $recurso->control_disponibilidad === ControlDisponibilidad::SIN_BLOQUEO
                ? []
                : ($disponibilidad->intervalosOcupados([$recurso->id], $inicio, $fin->addHours($duracion))[$recurso->id] ?? []);
            $agotados = [];
            for ($fecha = $inicio; $fecha < $fin; $fecha = $fecha->addDay()) {
                $entrada = $fecha->setTimeFromTimeString($datos['hora'] ?? '13:00');
                $salida = $entrada->addHours($duracion);
                foreach ($intervalos as [$desde, $hasta]) {
                    if ($desde < $salida && ($hasta === null || $hasta > $entrada)) {
                        $agotados[] = $fecha->toDateString();
                        break;
                    }
                }
            }
        }

        return response()->json(['dias_agotados' => $agotados]);
    }
}
