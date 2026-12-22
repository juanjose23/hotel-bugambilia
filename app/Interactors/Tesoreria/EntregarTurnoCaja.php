<?php

declare(strict_types=1);

namespace App\Interactors\Tesoreria;

use App\BusinessLogic\Tesoreria\CalcularArqueo;
use App\Enums\Tesoreria\EstadoEntregaTurno;
use App\Repository\Models\Tesoreria\EntregaTurnoCaja;
use App\Repository\Persistencia\Tesoreria\CajaRepositorio;
use App\Repository\Persistencia\Tesoreria\EntregaTurnoCajaRepositorio;
use DomainException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Gestiona la entrega formal de turno de caja entre cajeros.
 *
 * Un cajero entrega su turno a otro cajero responsable.
 * La entrega queda en estado "pendiente" hasta que el destinatario la recibe.
 * Mientras esté pendiente, el cierre de la sesión origen queda bloqueado.
 */
final readonly class EntregarTurnoCaja
{
    public function __construct(
        private EntregaTurnoCajaRepositorio $entregas,
        private CajaRepositorio $cajas,
        private CalcularArqueo $calculo,
    ) {}

    /**
     * Un cajero solicita entregar su turno a otro cajero.
     *
     * @param  array<array{moneda_id:int, importe:float}>  $conteo
     */
    public function solicitar(
        int $origenId,
        int $destinoId,
        array $conteo,
        string $referencia,
        string $clave,
    ): EntregaTurnoCaja {
        return DB::transaction(function () use ($origenId, $destinoId, $conteo, $referencia): EntregaTurnoCaja {
            if ($origenId === $destinoId) {
                throw new DomainException('El cajero de origen y destino deben ser diferentes.');
            }

            $sesion = $this->cajas->activaUsuario($origenId);
            if ($sesion === null || $sesion->estado !== 'abierta') {
                throw new DomainException('El cajero de origen no tiene un turno abierto.');
            }

            $s = $this->cajas->bloquearSesion($sesion->id);

            if ($this->entregas->existePendientePorSesion($sesion->id)) {
                throw new DomainException('Ya existe una entrega de turno pendiente para esta sesión.');
            }

            $saldos = $this->cajas->saldos($s);
            $ids = array_column($conteo, 'moneda_id');
            if (count(array_unique($ids)) !== count($ids)) {
                throw new DomainException('Cada moneda debe contarse una sola vez.');
            }

            foreach ($conteo as $fila) {
                $saldo = $saldos->firstWhere('moneda_id', $fila['moneda_id']);
                if ($saldo === null) {
                    throw new DomainException('Moneda ajena al turno.');
                }
            }

            return $this->entregas->crear([
                'sesion_id' => $sesion->id,
                'origen_id' => $origenId,
                'destino_id' => $destinoId,
                'referencia' => $referencia,
                'clave_operacion' => Str::uuid()->toString(),
                'estado' => EstadoEntregaTurno::PENDIENTE->value,
                'conteo' => $conteo,
                'solicitado_at' => now(),
            ]);
        });
    }

    /**
     * El cajero destino recibe el turno entregado.
     */
    public function recibir(
        int $destinoId,
        int $entregaId,
        string $clave,
    ): EntregaTurnoCaja {
        $calculo = $this->calculo;

        return DB::transaction(function () use ($destinoId, $entregaId, $calculo): EntregaTurnoCaja {
            $e = $this->entregas->bloquear($entregaId);

            if ($e->destino_id !== $destinoId) {
                throw new DomainException('Solo el cajero destino puede recibir este turno.');
            }
            if ($e->estado !== EstadoEntregaTurno::PENDIENTE) {
                throw new DomainException('La entrega ya fue procesada.');
            }

            $sesion = $this->cajas->bloquearSesion($e->sesion_id);
            if ($sesion->estado !== 'abierta') {
                throw new DomainException('La sesión de caja ya no está abierta.');
            }

            $conteo = $e->conteo ?? [];
            foreach ($conteo as $fila) {
                $saldo = $this->cajas->saldo($sesion, $fila['moneda_id']);
                if ($saldo === null) {
                    throw new DomainException('Moneda ajena al turno.');
                }
                $c = $calculo->comparar(
                    $this->cajas->esperado($sesion, $saldo),
                    (float) $fila['importe'],
                );
                $this->cajas->guardarConteo($saldo, [
                    'esperado_cierre' => $c['esperado'],
                    'contado' => $c['contado'],
                    'diferencia' => $c['diferencia'],
                ]);
            }

            $this->entregas->actualizar($e, [
                'estado' => EstadoEntregaTurno::RECIBIDA->value,
                'recibido_por' => $destinoId,
                'recibido_at' => now(),
            ]);

            $diferencia = false;
            foreach ($conteo as $fila) {
                $saldo = $this->cajas->saldo($sesion, $fila['moneda_id']);
                if ($saldo !== null && (float) $saldo->diferencia !== 0.0) {
                    $diferencia = true;
                }
            }

            $this->cajas->actualizarSesion($sesion, [
                'estado' => $diferencia ? 'pendiente_revision' : 'cerrada',
                'contada_at' => now(),
                'cerrada_at' => $diferencia ? null : now(),
                'cerrada_por' => $diferencia ? null : $destinoId,
                'motivo_diferencia' => $diferencia ? 'Entrega de turno con diferencia de arqueo' : null,
            ]);

            return $e->refresh();
        });
    }

    /**
     * Cancela una entrega de turno pendiente.
     */
    public function cancelar(
        int $actorId,
        int $entregaId,
        string $motivo,
        string $clave,
    ): void {
        $this->entregas->cancelar($actorId, $entregaId, $motivo, $clave);
    }
}
