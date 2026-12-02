<?php

declare(strict_types=1);

namespace App\Repository\Persistencia\Shared;

use App\Enums\Reservas\EstadoRecursoReservable;
use App\Repository\Models\Servicios\Servicio;
use App\Repository\Models\Shared\SolicitudPublica;
use App\Repository\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Str;

final class SolicitudPublicaPersistencia
{
    /** @param array<string, mixed> $datos */
    public function registrar(array $datos): SolicitudPublica
    {
        return SolicitudPublica::query()->create(['folio' => Str::uuid()->toString(), ...$datos]);
    }

    /** @return list<string> */
    public function alternativas(Servicio $servicio): array
    {
        if ($servicio->categoria_id === null) {
            return [];
        }

        return array_values(Servicio::query()->activosWeb()
            ->where('categoria_id', $servicio->categoria_id)
            ->whereKeyNot($servicio->id)
            ->where(fn ($query) => $query->whereNull('reservable_id')
                ->orWhereHas('reservable', fn ($recurso) => $recurso->where('estado', EstadoRecursoReservable::ACTIVO)))
            ->orderBy('nombre')
            ->limit(3)
            ->get(['nombre'])
            ->map(fn (Servicio $alternativa): string => $alternativa->nombre)
            ->values()
            ->all());
    }

    /** @return Collection<int, User> */
    public function destinatarios(string $permiso): Collection
    {
        return User::query()
            ->where(function ($query) use ($permiso): void {
                $query->whereHas('roles', fn ($roles) => $roles->where('name', 'super_admin'))
                    ->orWhere(function ($personal) use ($permiso): void {
                        $personal->where('is_admin', true)
                            ->where(function ($permisos) use ($permiso): void {
                                $permisos->whereHas('permissions', fn ($directos) => $directos->where('name', $permiso))
                                    ->orWhereHas('roles.permissions', fn ($roles) => $roles->where('name', $permiso));
                            });
                    });
            })->get();
    }
}
