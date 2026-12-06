<?php

declare(strict_types=1);

namespace App\Interactors\Ventas;

use App\Enums\Cuentas\EstadoVenta;
use App\Enums\Facturacion\EstadoFactura;
use App\Repository\Models\Cuentas\Venta;
use DomainException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

final readonly class AnularVenta
{
    public function ejecutar(Venta $venta, string $motivo, ?int $usuarioId = null): Venta
    {
        if ($venta->estado === EstadoVenta::Anulada) {
            throw new DomainException("La venta {$venta->numero_venta} ya está anulada.");
        }

        return DB::transaction(function () use ($venta, $motivo, $usuarioId): Venta {
            if (Schema::hasTable('facturas') && DB::table('facturas')->where('venta_id', $venta->id)->where('estado', EstadoFactura::Emitida->value)->exists()) {
                throw new DomainException('La venta está vinculada a un documento histórico emitido. Se requiere revisión administrativa.');
            }

            $datosFiscales = is_array($venta->datos_fiscales) ? $venta->datos_fiscales : [];
            $datosFiscales['motivo_anulacion'] = $motivo;
            $datosFiscales['anulada_en'] = now()->toIso8601String();

            $venta->update([
                'estado' => EstadoVenta::Anulada,
                'anulada_por' => $usuarioId,
                'anulada_en' => now(),
                'datos_fiscales' => $datosFiscales,
            ]);

            return $venta->refresh();
        });
    }
}
