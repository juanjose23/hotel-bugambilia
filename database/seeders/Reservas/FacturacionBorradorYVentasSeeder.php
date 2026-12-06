<?php

declare(strict_types=1);

namespace Database\Seeders\Reservas;

use App\Enums\Cuentas\EstadoVenta;
use App\Repository\Models\Clientes\Cliente;
use App\Repository\Models\Cuentas\Venta;
use App\Repository\Models\Cuentas\VentaDetalle;
use App\Repository\Models\Monedas\Moneda;
use App\Repository\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

final class FacturacionBorradorYVentasSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::query()->where('email', 'admin@hotel.com')->first() ?? User::query()->first();
        $adminId = $admin?->id;

        $monedaUsd = Moneda::query()->where('codigo', 'USD')->first()
            ?? Moneda::query()->where('codigo', 'NIO')->first()
            ?? Moneda::query()->first();

        if (! $monedaUsd) {
            return;
        }

        $clientes = Cliente::query()->with(['persona.personaJuridica'])->get();
        if ($clientes->isEmpty()) {
            return;
        }

        for ($pos = 1; $pos <= 15; $pos++) {
            $cliente = $clientes->get(($pos * 7) % $clientes->count());
            $subtotalPos = 15.00 + ($pos * 4.50);
            $ivaPos = round($subtotalPos * 0.15, 2);
            $propinaPos = round($subtotalPos * 0.10, 2);
            $totalPos = round($subtotalPos + $ivaPos + $propinaPos, 2);
            $fechaPos = Carbon::today()->subDays($pos * 2)->setTime(12 + ($pos % 8), 15);

            $numeroVenta = 'VNT-POS-'.str_pad((string) $pos, 5, '0', STR_PAD_LEFT);
            $venta = Venta::query()->updateOrCreate(
                ['numero_venta' => $numeroVenta],
                [
                    'cliente_id' => $cliente?->id,
                    'moneda_id' => $monedaUsd->id,
                    'subtotal' => $subtotalPos,
                    'descuento_total' => 0.00,
                    'impuesto_total' => $ivaPos,
                    'servicio_total' => 0.00,
                    'propina_total' => $propinaPos,
                    'recargo_total' => 0.00,
                    'total' => $totalPos,
                    'estado' => EstadoVenta::Emitida,
                    'datos_fiscales' => [
                        'tipo' => 'pos_mostrador',
                        'terminal' => 'CAJA-POS-01',
                    ],
                    'creada_por' => $adminId,
                    'created_at' => $fechaPos,
                ]
            );

            VentaDetalle::query()->updateOrCreate(
                ['venta_id' => $venta->id, 'concepto' => "Consumo Directo Mostrador / Cafetería POS #{$pos}"],
                ['cantidad' => 1, 'precio_unitario' => $subtotalPos, 'subtotal' => $subtotalPos, 'descuento' => 0.00, 'impuesto' => $ivaPos, 'total_linea' => $subtotalPos]
            );
        }

        $this->command->info('Ventas directas POS de demostración registradas.');
    }
}
