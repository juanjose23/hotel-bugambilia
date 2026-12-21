<?php

declare(strict_types=1);

namespace App\Interactors\Tesoreria;

use App\BusinessLogic\Tesoreria\CalcularArqueo;
use App\Repository\Models\Tesoreria\ArqueoCaja;
use App\Repository\Persistencia\Tesoreria\ArqueoCajaRepositorio;
use App\Repository\Persistencia\Tesoreria\CajaRepositorio;
use DomainException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Genera el registro formal de arqueo de caja por moneda a partir de una
 * sesión ya cerrada o en revisión.
 *
 * El arqueo es una entidad independiente del saldo de sesión, lo que permite
 * mantener un historial separado y trazable de cada arqueo realizado.
 */
final readonly class GenerarArqueoCaja
{
    public function __construct(
        private ArqueoCajaRepositorio $arqueos,
        private CajaRepositorio $cajas,
        private CalcularArqueo $calculo,
    ) {}

    /**
     * Genera el arqueo para una moneda específica de una sesión cerrada.
     */
    public function generar(
        int $actorId,
        int $sesionId,
        int $monedaId,
        ?float $efectivoContado = null,
        string $clave = '',
    ): ArqueoCaja {
        return DB::transaction(function () use ($actorId, $sesionId, $monedaId, $efectivoContado): ArqueoCaja {
            $s = $this->cajas->bloquearSesion($sesionId);

            if (! in_array($s->estado, ['cerrada', 'pendiente_revision'], true)) {
                throw new DomainException('La sesión debe estar cerrada o pendiente de revisión para generar el arqueo.');
            }

            if ($this->arqueos->obtenerPorSesionYMoneda($sesionId, $monedaId) !== null) {
                throw new DomainException('Ya existe un arqueo para esta sesión y moneda.');
            }

            $saldo = $this->cajas->saldo($s, $monedaId);
            if ($saldo === null) {
                throw new DomainException('La moneda no pertenece a esta sesión.');
            }

            $efectivoEsperado = $this->cajas->esperado($s, $saldo);
            $contado = $efectivoContado ?? $saldo->contado;

            if ($contado === null) {
                throw new DomainException('No hay conteo registrado para esta moneda. Registre el conteo primero.');
            }

            $comparacion = $this->calculo->comparar($efectivoEsperado, (float) $contado);
            $diferencia = $comparacion['diferencia'];
            $sobrante = max(0.0, $diferencia);
            $faltante = max(0.0, -$diferencia);

            // Calcular ingresos y egresos por tipo de movimiento
            $ingresos = 0.0;
            $egresos = 0.0;
            $devoluciones = 0.0;
            $retiros = 0.0;
            $reposiciones = 0.0;

            foreach ($s->movimientos()->where('moneda_id', $monedaId)->get() as $m) {
                $importe = (float) $m->importe;
                match ($m->tipo) {
                    'cobro', 'ingreso' => $ingresos += $importe,
                    'egreso' => $egresos += $importe,
                    'vuelto' => $devoluciones += $importe,
                    default => null,
                };
            }

            $arqueo = $this->arqueos->crear([
                'codigo' => Str::uuid()->toString(),
                'sesion_id' => $s->id,
                'caja_id' => $s->caja_id,
                'moneda_id' => $monedaId,
                'usuario_id' => $actorId,
                'fondo_inicial' => (float) $saldo->apertura,
                'ingresos_efectivo' => $ingresos,
                'egresos_efectivo' => $egresos,
                'devoluciones_efectivo' => $devoluciones,
                'retiros' => $retiros,
                'reposiciones' => $reposiciones,
                'efectivo_esperado' => $comparacion['esperado'],
                'efectivo_contado' => $comparacion['contado'],
                'diferencia' => $diferencia,
                'sobrante' => $sobrante,
                'faltante' => $faltante,
                'estado' => $diferencia !== 0.0 ? 'pendiente_revision' : 'cerrado',
                'motivo_diferencia' => $diferencia !== 0.0 ? null : null,
            ]);

            return $arqueo;
        });
    }

    public function aprobar(
        int $actorId,
        int $arqueoId,
        string $motivo,
        string $clave,
    ): ArqueoCaja {
        return DB::transaction(function () use ($actorId, $arqueoId, $motivo): ArqueoCaja {
            $a = ArqueoCaja::query()->lockForUpdate()->findOrFail($arqueoId);

            if ($a->estado !== 'pendiente_revision') {
                throw new DomainException('El arqueo no está pendiente de revisión.');
            }
            if ($a->usuario_id === $actorId) {
                throw new DomainException('El arqueo con diferencia requiere aprobación de otro usuario.');
            }

            $a->update([
                'estado' => 'cerrado',
                'aprobado_por' => $actorId,
                'aprobado_at' => now(),
                'motivo_diferencia' => $motivo,
            ]);

            return $a->refresh();
        });
    }
}
