<?php

declare(strict_types=1);

namespace App\Repository\Queries\Reservas;

use App\Enums\Reservas\EstadoReservaDetalle;
use App\Repository\Models\Clientes\SolicitudPortal;
use App\Repository\Models\Reservas\RecursoReservable;
use App\Repository\Models\Reservas\ReservaDetalle;
use Carbon\CarbonImmutable;
use DateTimeInterface;

final class DisponibilidadRecursoQuery
{
    /**
     * @param  array<int, int>  $recursoIds
     * @return array<int, list<array{0: CarbonImmutable|null, 1: CarbonImmutable|null}>>
     */
    public function intervalosOcupados(array $recursoIds, DateTimeInterface $inicio, DateTimeInterface $fin): array
    {
        if ($recursoIds === []) {
            return [];
        }

        $reservas = ReservaDetalle::query()
            ->whereIn('reservable_id', $recursoIds)
            ->whereNotIn('estado', [EstadoReservaDetalle::CANCELADO, EstadoReservaDetalle::COMPLETADO])
            ->where('fecha_inicio', '<', $fin)
            ->where(fn ($query) => $query->whereNull('fecha_fin')->orWhere('fecha_fin', '>', $inicio))
            ->get(['reservable_id', 'fecha_inicio', 'fecha_fin']);

        $solicitudes = SolicitudPortal::query()->whereIn('reservable_id', $recursoIds)
            ->whereIn('estado', ['programada', 'en_atencion'])
            ->where('programada_para', '<', $fin)->where('programada_hasta', '>', $inicio)
            ->get(['reservable_id', 'programada_para', 'programada_hasta']);

        $intervalos = [];
        foreach ($reservas as $reserva) {
            $intervalos[$reserva->reservable_id][] = [
                CarbonImmutable::parse($reserva->fecha_inicio),
                $reserva->fecha_fin === null ? null : CarbonImmutable::parse($reserva->fecha_fin),
            ];
        }
        foreach ($solicitudes as $solicitud) {
            $recursoId = $solicitud->reservable_id;
            if ($recursoId === null) {
                continue;
            }
            $intervalos[$recursoId][] = [
                CarbonImmutable::parse($solicitud->programada_para),
                CarbonImmutable::parse($solicitud->programada_hasta),
            ];
        }

        return $intervalos;
    }

    public function bloquear(int $recursoId): RecursoReservable
    {
        return RecursoReservable::query()->lockForUpdate()->findOrFail($recursoId);
    }

    public function existeConflicto(
        int $recursoId,
        DateTimeInterface $inicio,
        DateTimeInterface $fin,
        ?int $reservaExcluidaId = null,
    ): bool {
        if (SolicitudPortal::query()->where('reservable_id', $recursoId)
            ->whereIn('estado', ['programada', 'en_atencion'])->where('programada_para', '<', $fin)->where('programada_hasta', '>', $inicio)->exists()) {
            return true;
        }

        return ReservaDetalle::query()
            ->when($reservaExcluidaId !== null, fn ($query) => $query->where('reserva_id', '!=', $reservaExcluidaId))
            ->where('reservable_id', $recursoId)
            ->whereNotIn('estado', [EstadoReservaDetalle::CANCELADO, EstadoReservaDetalle::COMPLETADO])
            ->where('fecha_inicio', '<', $fin)
            ->where(function ($query) use ($inicio): void {
                $query->whereNull('fecha_fin')->orWhere('fecha_fin', '>', $inicio);
            })
            ->exists();
    }

    /**
     * Bloquea múltiples recursos reservables para prevenir condiciones de carrera.
     *
     * Ejecuta un SELECT FOR UPDATE en batch para serializar el acceso a los recursos
     * durante operaciones concurrentes de reserva.
     *
     * @param  array<int, int>  $recursoIds  IDs de los recursos a bloquear
     */
    public function bloquearRecursos(array $recursoIds): void
    {
        if ($recursoIds === []) {
            return;
        }

        RecursoReservable::query()
            ->whereIn('id', $recursoIds)
            ->lockForUpdate()
            ->get();
    }

    /**
     * Verifica conflictos de disponibilidad para múltiples recursos en una sola query.
     *
     * Optimiza el rendimiento al evitar N+1 queries cuando se valida disponibilidad
     * de múltiples recursos (ej: habitaciones adicionales en una reserva).
     *
     * Un conflicto existe cuando el recurso tiene un detalle en estado distinto a
     * CANCELADO o COMPLETADO cuyo rango de fechas se superpone con el solicitado.
     *
     * @param  array<int, int>  $recursoIds  IDs de los recursos a verificar
     * @return array<int, int> IDs de recursos con conflicto (sin duplicados)
     */
    public function existeConflictos(
        array $recursoIds,
        DateTimeInterface $inicio,
        DateTimeInterface $fin,
        ?int $reservaExcluidaId = null,
    ): array {
        if ($recursoIds === []) {
            return [];
        }

        /** @var list<int> $conflictos */
        $conflictos = ReservaDetalle::query()
            ->when($reservaExcluidaId !== null, fn ($query) => $query->where('reserva_id', '!=', $reservaExcluidaId))
            ->whereIn('reservable_id', $recursoIds)
            ->whereNotIn('estado', [EstadoReservaDetalle::CANCELADO, EstadoReservaDetalle::COMPLETADO])
            ->where('fecha_inicio', '<', $fin)
            ->where(function ($query) use ($inicio): void {
                $query->whereNull('fecha_fin')->orWhere('fecha_fin', '>', $inicio);
            })
            ->pluck('reservable_id')
            ->unique()
            ->values()
            ->all();
        $programadas = SolicitudPortal::query()->whereIn('reservable_id', $recursoIds)
            ->whereIn('estado', ['programada', 'en_atencion'])->where('programada_para', '<', $fin)->where('programada_hasta', '>', $inicio)->get();
        foreach ($programadas as $solicitud) {
            if ($solicitud->reservable_id !== null && ! in_array($solicitud->reservable_id, $conflictos, true)) {
                $conflictos[] = $solicitud->reservable_id;
            }
        }

        return $conflictos;
    }

    /**
     * @param  array<int, int>  $recursoIds
     * @return array<int, bool> Mapa [recurso_id => bool]
     */
    public function existenConflictosLote(
        array $recursoIds,
        DateTimeInterface $inicio,
        DateTimeInterface $fin,
        ?int $reservaExcluidaId = null,
    ): array {
        $conflictivos = $this->existeConflictos($recursoIds, $inicio, $fin, $reservaExcluidaId);
        $mapa = [];
        foreach ($conflictivos as $id) {
            $mapa[$id] = true;
        }

        return $mapa;
    }
}
