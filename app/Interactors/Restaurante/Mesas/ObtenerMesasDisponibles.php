<?php

declare(strict_types=1);

namespace App\Interactors\Restaurante\Mesas;

use App\BusinessLogic\Restaurante\Horarios\GenerarSlotsReserva;
use App\BusinessLogic\Restaurante\Mesas\ResolverUnionMesasAuto;
use App\Enums\Reservas\ControlDisponibilidad;
use App\Enums\Reservas\TipoReserva;
use App\Presenters\Restaurante\MesaDisponiblePresenter;
use App\Repository\Models\Espacios\Espacio;
use App\Repository\Models\Reservas\RecursoReservable;
use App\Repository\Persistencia\Reservas\ReservaRepositorioInterface;
use App\Repository\Persistencia\Restaurante\RestauranteRepositorioInterface;
use App\Repository\Queries\Reservas\DisponibilidadRecursoQuery;
use App\Repository\Queries\Restaurante\Mesas\ObtenerMesasActivasQuery;
use Carbon\Carbon;
use Carbon\CarbonImmutable;
use DateTimeImmutable;
use Illuminate\Support\Collection;

final readonly class ObtenerMesasDisponibles
{
    public function __construct(
        private DisponibilidadRecursoQuery $disponibilidadQuery,
        private ResolverUnionMesasAuto $resolverUnionMesas,
        private ReservaRepositorioInterface $reservasRepositorio,
        private ObtenerMesasActivasQuery $obtenerMesasActivas,
        private MesaDisponiblePresenter $mesaPresenter,
        private RestauranteRepositorioInterface $restauranteRepositorio,
        private GenerarSlotsReserva $generarSlots,
    ) {}

    /**
     * @return array{
     *     fecha: string,
     *     hora: string,
     *     duracion_horas: int,
     *     comensales: int,
     *     mesa_asignada: ?array{id: int, nombre: string, capacidad: int, ubicacion: string, zona: string},
     *     requiere_union: bool,
     *     zona_asignada: string,
     *     mesas_disponibles: array<int, array{id: int, nombre: string, capacidad: int, ubicacion: string}>,
     *     mesas_sugeridas_union: array<int, array{id: int, nombre: string, capacidad: int, ubicacion: string, zona: string}>,
     *     capacidad_total_disponible: int,
     *     horarios_disponibles: array<int, array{hora: string, turno: string, disponible: bool}>
     * }
     */
    public function ejecutar(
        string $fecha,
        string $hora = '',
        int $duracionHoras = 1,
        int $comensales = 2,
        ?int $mesaId = null,
    ): array {
        $fechaCarbon = Carbon::parse($fecha)->startOfDay();
        $horasCatalogo = $this->horariosBase();
        $hora = $hora !== '' ? $hora : ($horasCatalogo[0]['hora'] ?? '13:00');

        $mesas = $this->obtenerMesasActivas->ejecutar();

        $inicioSolicitado = new DateTimeImmutable($fechaCarbon->format('Y-m-d').' '.$hora);
        $finSolicitado = $inicioSolicitado->modify("+{$duracionHoras} hours");

        $mesasLibres = [];
        $mesasCollectionLibres = collect();
        $capacidadTotal = 0;
        $recursos = [];

        foreach ($mesas as $mesa) {
            $recurso = $this->reservasRepositorio->resolverRecurso(TipoReserva::RESTAURANTE, (int) $mesa->id);

            $recursos[$mesa->id] = $recurso;
            $hayConflicto = false;
            if ($recurso->control_disponibilidad !== ControlDisponibilidad::SIN_BLOQUEO) {
                $hayConflicto = $this->disponibilidadQuery->existeConflicto(
                    recursoId: (int) $recurso->id,
                    inicio: $inicioSolicitado,
                    fin: $finSolicitado,
                );
            }

            if (! $hayConflicto) {
                $mesasLibres[] = $this->mesaPresenter->mesaLibre($mesa);
                $mesasCollectionLibres->push($mesa);
                $capacidadTotal += $this->mesaPresenter->capacidad($mesa);
            }
        }

        // Determinar asignación óptima de mesa (individual o unión de mesas)
        $asignacion = $this->resolverUnionMesas->seleccionarMejorAsignacion($comensales, $mesasCollectionLibres);
        $mesaAsignada = null;
        $mesasSugeridasUnion = [];

        if ($asignacion['mesa_principal'] instanceof Espacio) {
            $mesaPrincipalModel = $asignacion['mesa_principal'];
            $mesaAsignada = $this->mesaPresenter->mesaConZona($mesaPrincipalModel, $asignacion['zona']);

            if ($asignacion['requiere_union'] && ! empty($asignacion['mesas_unidas'])) {
                foreach ($asignacion['mesas_unidas'] as $mUnida) {
                    $mesasSugeridasUnion[] = $this->mesaPresenter->mesaConZona($mUnida, $asignacion['zona']);
                }
            }
        }

        // Evaluar disponibilidad de horarios generales para la fecha
        $horariosDisponibles = [];
        foreach ($horasCatalogo as $slot) {
            $slotInicio = new DateTimeImmutable($fechaCarbon->format('Y-m-d').' '.$slot['hora']);
            $slotFin = $slotInicio->modify("+{$duracionHoras} hours");

            $libresEnHorario = [];
            if (Carbon::instance($slotInicio)->greaterThanOrEqualTo(now())) {
                foreach ($mesas as $m) {
                    $rec = $recursos[$m->id];
                    if ($rec->control_disponibilidad === ControlDisponibilidad::SIN_BLOQUEO
                        || ! $this->disponibilidadQuery->existeConflicto((int) $rec->id, $slotInicio, $slotFin)) {
                        $libresEnHorario[] = $m;
                    }
                }
            }
            $alMenosUnaLibre = $this->tieneMesaParaGrupo(collect($libresEnHorario), $comensales, $mesaId);

            $horariosDisponibles[] = [
                'hora' => $slot['hora'],
                'turno' => $slot['turno'],
                'disponible' => $alMenosUnaLibre,
            ];
        }

        return [
            'fecha' => $fechaCarbon->format('Y-m-d'),
            'hora' => $hora,
            'duracion_horas' => $duracionHoras,
            'comensales' => $comensales,
            'mesa_asignada' => $mesaAsignada,
            'requiere_union' => $asignacion['requiere_union'],
            'zona_asignada' => $asignacion['zona'],
            'mesas_disponibles' => $mesasLibres,
            'mesas_sugeridas_union' => $mesasSugeridasUnion,
            'capacidad_total_disponible' => $capacidadTotal,
            'horarios_disponibles' => $horariosDisponibles,
        ];
    }

    /** @return list<string> */
    public function diasAgotados(
        CarbonImmutable $inicio,
        CarbonImmutable $fin,
        int $duracionHoras,
        int $comensales,
        ?int $mesaId = null,
    ): array {
        $mesas = $this->obtenerMesasActivas->ejecutar()->loadMissing('reservable')->keyBy('id');
        $bloqueables = [];
        foreach ($mesas as $mesa) {
            $recurso = $mesa->getRelation('reservable');
            if ($recurso instanceof RecursoReservable
                && $recurso->control_disponibilidad !== ControlDisponibilidad::SIN_BLOQUEO) {
                $bloqueables[] = $recurso->id;
            }
        }
        $ocupacion = $this->disponibilidadQuery->intervalosOcupados($bloqueables, $inicio, $fin->addHours($duracionHoras));
        $horarios = $this->horariosBase();
        $agotados = [];
        $ahora = now();

        for ($fecha = $inicio; $fecha < $fin; $fecha = $fecha->addDay()) {
            foreach ($horarios as $horario) {
                $entrada = $fecha->setTimeFromTimeString($horario['hora']);
                if ($entrada < $ahora) {
                    continue;
                }
                $salida = $entrada->addHours($duracionHoras);
                $libres = $mesas->filter(function (Espacio $mesa) use ($ocupacion, $entrada, $salida): bool {
                    foreach ($ocupacion[$mesa->reservable_id] ?? [] as [$desde, $hasta]) {
                        if ($desde < $salida && ($hasta === null || $hasta > $entrada)) {
                            return false;
                        }
                    }

                    return true;
                });

                if ($this->tieneMesaParaGrupo($libres, $comensales, $mesaId)) {
                    continue 2;
                }
            }

            $agotados[] = $fecha->toDateString();
        }

        return $agotados;
    }

    /**
     * @param  Collection<int, Espacio>  $libres
     */
    private function tieneMesaParaGrupo(Collection $libres, int $comensales, ?int $mesaId): bool
    {
        if ($mesaId === null) {
            return $this->resolverUnionMesas->seleccionarMejorAsignacion($comensales, $libres)['mesa_principal'] instanceof Espacio;
        }

        $principal = $libres->firstWhere('id', $mesaId);
        if (! $principal instanceof Espacio) {
            return false;
        }

        $union = $this->resolverUnionMesas->resolver($principal, $comensales, $libres);
        $capacidadUnidas = 0;

        foreach ($libres->whereIn('id', $union) as $mesa) {
            $capacidadUnidas += $mesa->capacidad_personas;
        }

        return $principal->capacidad_personas + $capacidadUnidas >= $comensales;
    }

    /** @return list<array{hora: string, turno: string}> */
    public function horariosBase(): array
    {
        return $this->generarSlots->ejecutar($this->metaDatosRestaurante());
    }

    /** @return array<string, mixed> */
    private function metaDatosRestaurante(): array
    {
        $restaurante = $this->restauranteRepositorio->obtenerRestaurantePublico();
        $metaDatos = $restaurante?->meta_datos;

        return is_array($metaDatos) ? $metaDatos : [];
    }
}
