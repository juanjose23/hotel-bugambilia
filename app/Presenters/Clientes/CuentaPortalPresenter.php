<?php

declare(strict_types=1);

namespace App\Presenters\Clientes;

use App\Enums\Facturacion\EstadoFactura;
use App\Enums\Shared\EstadoGeneral;
use App\Repository\Models\Cuentas\Cuenta;
use App\Repository\Models\Cuentas\CuentaDetalle;
use App\Repository\Models\Cuentas\PagoCuenta;
use App\Repository\Models\Tesoreria\DevolucionCaja;

final class CuentaPortalPresenter
{
    /** @return array<string, mixed> */
    public function presentar(Cuenta $cuenta, bool $puedeReportarTransferencia): array
    {
        return [
            'id' => $cuenta->id,
            'numero_cuenta' => $cuenta->numero_cuenta,
            'estado' => $cuenta->estado->value,
            'moneda' => ['codigo' => $cuenta->moneda?->codigo, 'simbolo' => $cuenta->moneda?->simbolo],
            'puede_reportar_transferencia' => $puedeReportarTransferencia,
            'facturas' => $cuenta->facturas->where('estado', '!=', EstadoFactura::Borrador)->map(fn ($f): array => ['id' => $f->id, 'numero' => $f->numero, 'estado' => $f->estado->getLabel(), 'url' => route('portal.facturas', $f->id)])->values()->all(),
            'subtotal' => (float) $cuenta->subtotal,
            'impuesto_total' => (float) $cuenta->impuesto_total,
            'descuento_total' => (float) $cuenta->descuento_total,
            'total' => (float) $cuenta->total,
            'total_pagado' => (float) $cuenta->total_pagado,
            'saldo' => (float) $cuenta->saldo,
            'consumos' => $cuenta->detalles->filter(fn (CuentaDetalle $d): bool => $d->estado === EstadoGeneral::Activo->value)->map(fn (CuentaDetalle $d) => [
                'id' => $d->id,
                'concepto' => $d->concepto,
                'descripcion' => $d->descripcion,
                'cantidad' => (float) $d->cantidad,
                'precio_unitario' => (float) $d->precio_unitario,
                'subtotal' => (float) $d->subtotal,
                'total' => (float) $d->total,
                'created_at' => $d->created_at?->format('d/m/Y H:i'),
            ])->all(),
            'pagos' => $cuenta->pagos->map(fn (PagoCuenta $p) => [
                'id' => $p->id,
                'monto' => (float) $p->monto,
                'forma_pago' => $p->forma_pago->value,
                'forma_pago_label' => $p->forma_pago->getLabel(),
                'estado' => $p->estado->value,
                'estado_label' => $p->estado->getLabel(),
                'moneda_codigo' => $p->moneda?->codigo,
                'url_recibo' => route('portal.recibos', $p->id),
                'devoluciones' => $p->devoluciones->map(fn (DevolucionCaja $d): array => ['id' => $d->id, 'importe' => (float) $d->importe, 'estado' => $d->estado, 'decision' => $d->decision])->all(),
                'fecha_pago' => $p->created_at->format('d/m/Y H:i'),
            ])->all(),
        ];
    }
}
