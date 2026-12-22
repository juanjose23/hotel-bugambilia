<?php

declare(strict_types=1);

namespace App\Repository\Persistencia\Tesoreria;

use App\Enums\Tesoreria\EstadoEntregaTurno;
use App\Repository\Models\Tesoreria\EntregaTurnoCaja;
use DomainException;
use Illuminate\Support\Facades\DB;

/**
 * @param  array<string,mixed>  $data
 */
final class EntregaTurnoCajaRepositorio
{
    public function bloquear(int $id): EntregaTurnoCaja
    {
        return EntregaTurnoCaja::query()->lockForUpdate()->findOrFail($id);
    }

    public function existePendientePorSesion(int $sesionId): bool
    {
        return EntregaTurnoCaja::query()
            ->where('sesion_id', $sesionId)
            ->where('estado', EstadoEntregaTurno::PENDIENTE->value)
            ->exists();
    }

    /**
     * @param  array<string,mixed>  $data
     */
    public function crear(array $data): EntregaTurnoCaja
    {
        return EntregaTurnoCaja::query()->create($data);
    }

    /**
     * @param  array<string,mixed>  $data
     */
    public function actualizar(EntregaTurnoCaja $entrega, array $data): void
    {
        $entrega->update($data);
    }

    public function cancelar(int $actorId, int $entregaId, string $motivo, string $clave): void
    {
        DB::transaction(function () use ($actorId, $entregaId, $motivo): void {
            $e = $this->bloquear($entregaId);
            if ($e->estado !== EstadoEntregaTurno::PENDIENTE) {
                throw new DomainException('La entrega ya fue procesada y no puede cancelarse.');
            }
            if ($e->origen_id !== $actorId) {
                throw new DomainException('Solo el cajero origen puede cancelar la entrega.');
            }

            $e->update([
                'estado' => EstadoEntregaTurno::CANCELADA->value,
                'motivo_cancelacion' => $motivo,
                'cancelado_por' => $actorId,
                'cancelado_at' => now(),
            ]);
        });
    }
}
