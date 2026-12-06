<?php

declare(strict_types=1);

use App\Enums\Cuentas\EstadoCuenta;
use App\Enums\Cuentas\EstadoPago;
use App\Enums\Cuentas\EstadoVenta;
use App\Enums\Cuentas\MetodoPago;
use App\Enums\Cuentas\TipoCuenta;
use App\Enums\Reservas\EstadoReserva;
use App\Enums\Reservas\TipoReserva;
use App\Filament\Pages\Reportes\ReportesEjecutivos;
use App\Interactors\Ventas\RegistrarVentaDirecta;
use App\Jobs\GenerarReporteJob;
use App\Repository\Models\Cuentas\Cuenta;
use App\Repository\Models\Cuentas\PagoCuenta;
use App\Repository\Models\Monedas\Moneda;
use App\Repository\Models\Reservas\Reserva;
use App\Repository\Models\User;
use App\Repository\Queries\Reportes\CuentasCobrarQuery;
use App\Repository\Queries\Reportes\ObtenerMetricasEjecutivasQuery;
use App\Repository\Queries\Reportes\ResumenEjecutivoQuery;
use Database\Seeders\Facturacion\ReportesFinancierosPermisosSeeder;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Permission;

beforeEach(function (): void {
    Http::preventStrayRequests();
    Storage::fake('local');
    Storage::fake('public');
});

/** @param array<string, mixed> $datos */
function reservaPrioridadFinanciera(Moneda $moneda, array $datos = []): Reserva
{
    $reserva = Reserva::create(array_merge([
        'codigo_reserva' => 'ALTA-'.bin2hex(random_bytes(5)), 'nombre_cliente' => 'Cliente sintético',
        'tipo_reserva' => TipoReserva::HABITACION, 'estado' => EstadoReserva::CONFIRMADA,
        'fecha_check_in' => '2026-12-10', 'fecha_check_out' => '2026-12-12',
        'moneda_id' => $moneda->id, 'total' => 100, 'total_pagado' => 0, 'saldo' => 100,
    ], $datos));
    $reserva->forceFill(['created_at' => '2026-12-02 23:59:59'])->save();

    return $reserva;
}

/** @param array<string, mixed> $datos */
function cuentaPrioridadFinanciera(Moneda $moneda, array $datos = []): Cuenta
{
    $cuenta = Cuenta::create(array_merge([
        'numero_cuenta' => 'ALTA-C-'.bin2hex(random_bytes(5)), 'tipo_cuenta' => TipoCuenta::RESTAURANTE_DIRECTO,
        'moneda_id' => $moneda->id, 'estado' => EstadoCuenta::ABIERTA, 'abierta_at' => '2026-12-02 10:00:00',
        'total' => 100, 'total_pagado' => 0, 'saldo' => 100,
    ], $datos));
    $cuenta->forceFill(['created_at' => '2026-12-02 23:59:59'])->save();

    return $cuenta;
}

function permisoPrioridadFinanciera(User $usuario, string $permiso): void
{
    $usuario->givePermissionTo(Permission::firstOrCreate(['name' => $permiso, 'guard_name' => 'web']));
}

test('las descargas vigentes financieras deniegan al cliente autenticado sin permiso', function (string $slug): void {
    $this->actingAs(User::factory()->create(['is_admin' => false]))
        ->get(route('admin.financiero.reportes.'.$slug.'.pdf'))->assertForbidden();
})->with(['cuentas-cobrar', 'resumen-ejecutivo']);

test('un permiso financiero especifico no concede el resumen ejecutivo', function (): void {
    $usuario = User::factory()->create(['is_admin' => true]);
    permisoPrioridadFinanciera($usuario, 'Financiero:ReporteCuentasCobrar');
    $this->actingAs($usuario)->get(route('admin.financiero.reportes.cuentas-cobrar.pdf'))->assertOk()->assertHeader('content-type', 'application/pdf');
    $this->get(route('admin.financiero.reportes.resumen-ejecutivo.pdf'))->assertForbidden();
    $this->get('/admin/financiero/reportes/facturacion-ventas/pdf')->assertNotFound();
});

test('el permiso de pagina ejecutiva conserva el acceso general explicito', function (): void {
    $usuario = User::factory()->create(['is_admin' => true]);
    permisoPrioridadFinanciera($usuario, 'Page:ReportesEjecutivos');
    $this->actingAs($usuario)->get(route('admin.financiero.reportes.resumen-ejecutivo.pdf'))->assertOk();
});

test('un trabajo financiero revalida al solicitante aunque otro usuario este autenticado', function (): void {
    $solicitante = User::factory()->create();
    permisoPrioridadFinanciera($solicitante, 'Financiero:ReporteResumenEjecutivo');
    $trabajo = new GenerarReporteJob('HTB-FIN-003', [], $solicitante->id);
    $solicitante->revokePermissionTo('Financiero:ReporteResumenEjecutivo');
    $privilegiado = User::factory()->create();
    permisoPrioridadFinanciera($privilegiado, 'Page:ReportesEjecutivos');
    $this->actingAs($privilegiado);
    expect(fn () => $trabajo->handle())->toThrow(AuthorizationException::class);
});

test('los alias financieros no evitan el permiso al generar desde otra pagina o trabajo', function (): void {
    $usuario = User::factory()->create();
    $this->actingAs($usuario);
    $pagina = app(ReportesEjecutivos::class);
    expect(fn () => $pagina->procesarDescargaReporte('inventario', 'resumen_ejecutivo', []))->toThrow(AuthorizationException::class);
    expect(fn () => (new GenerarReporteJob('resumen_ejecutivo', [], $usuario->id))->handle())->toThrow(AuthorizationException::class);
});

test('cuentas por cobrar no duplica reserva vinculada y conserva cada cuenta dividida', function (): void {
    $m = Moneda::firstOrCreate(['codigo' => 'NIO'], ['nombre' => 'Córdoba', 'simbolo' => 'C$', 'es_predeterminada' => true]);
    $reserva = reservaPrioridadFinanciera($m);
    cuentaPrioridadFinanciera($m, ['reserva_id' => $reserva->id, 'saldo' => 40]);
    cuentaPrioridadFinanciera($m, ['reserva_id' => $reserva->id, 'saldo' => 60]);
    $query = app(CuentasCobrarQuery::class);
    expect($query->reservasConSaldo('2026-12-01', '2026-12-02'))->toHaveCount(0)
        ->and($query->cuentasPendientes('2026-12-01', '2026-12-02'))->toHaveCount(2)
        ->and($query->totalesPorMoneda('2026-12-01', '2026-12-02')[0]['total'])->toBe(100.0);
});

test('una cuenta liquidada anulada o eliminada no resucita el espejo de la reserva', function (string $estado): void {
    $m = Moneda::firstOrCreate(['codigo' => 'NIO'], ['nombre' => 'Córdoba', 'simbolo' => 'C$', 'es_predeterminada' => true]);
    $reserva = reservaPrioridadFinanciera($m);
    $cuenta = cuentaPrioridadFinanciera($m, ['reserva_id' => $reserva->id, 'estado' => $estado === 'anulada' ? EstadoCuenta::ANULADA : EstadoCuenta::CERRADA, 'saldo' => 0]);
    if ($estado === 'eliminada') {
        $cuenta->delete();
    }
    expect(app(CuentasCobrarQuery::class)->totalesPorMoneda('2026-12-01', '2026-12-02'))->toBe([]);
})->with(['cerrada', 'anulada', 'eliminada']);

test('los saldos respetan fechas inclusivas estados y separacion monetaria', function (): void {
    $nio = Moneda::firstOrCreate(['codigo' => 'NIO'], ['nombre' => 'Córdoba', 'simbolo' => 'C$', 'es_predeterminada' => true]);
    $usd = Moneda::firstOrCreate(['codigo' => 'USD'], ['nombre' => 'Dólar', 'simbolo' => '$', 'es_predeterminada' => false]);
    reservaPrioridadFinanciera($nio, ['saldo' => 75]);
    reservaPrioridadFinanciera($nio, ['estado' => EstadoReserva::CANCELADA, 'saldo' => 900]);
    cuentaPrioridadFinanciera($usd, ['saldo' => 20]);
    cuentaPrioridadFinanciera($nio, ['estado' => EstadoCuenta::ANULADA, 'saldo' => 800]);
    cuentaPrioridadFinanciera($nio, ['saldo' => 500])->forceFill(['created_at' => '2026-11-30 23:59:59'])->save();
    $totales = collect(app(CuentasCobrarQuery::class)->totalesPorMoneda('2026-12-01', '2026-12-02'))->keyBy('codigo');
    expect($totales['NIO']['total'])->toBe(75.0)->and($totales['USD']['total'])->toBe(20.0);
});

test('el resumen separa ventas y recaudación por moneda y excluye ventas anuladas', function (): void {
    $nio = Moneda::query()->where('codigo', 'NIO')->firstOrFail();
    $usd = Moneda::firstOrCreate(['codigo' => 'USD'], ['nombre' => 'Dólar', 'simbolo' => '$', 'es_predeterminada' => false]);
    $registro = app(RegistrarVentaDirecta::class);
    $venta = $registro->ejecutar(null, $nio->id, [['concepto' => 'Venta NIO', 'cantidad' => 1, 'precio_unitario' => 100]]);
    $ventaUsd = $registro->ejecutar(null, $usd->id, [['concepto' => 'Venta USD', 'cantidad' => 1, 'precio_unitario' => 25]]);
    $anulada = $registro->ejecutar(null, $nio->id, [['concepto' => 'Venta anulada', 'cantidad' => 1, 'precio_unitario' => 999]]);
    foreach ([$venta, $ventaUsd, $anulada] as $documento) {
        $documento->forceFill(['created_at' => '2026-12-02 23:59:59'])->save();
    }
    $anulada->update(['estado' => EstadoVenta::Anulada]);
    reservaPrioridadFinanciera($nio, ['total' => 300, 'saldo' => 300]);
    $cuenta = cuentaPrioridadFinanciera($nio);
    PagoCuenta::create(['cuenta_id' => $cuenta->id, 'moneda_id' => $nio->id, 'monto' => 30, 'estado' => EstadoPago::APLICADO, 'forma_pago' => MetodoPago::EFECTIVO])
        ->forceFill(['created_at' => '2026-12-02 23:59:59'])->save();
    $resumen = app(ResumenEjecutivoQuery::class)->paraRango('2026-12-01', '2026-12-02');
    $totales = collect($resumen['resumenPorMoneda'])->keyBy('codigo');
    expect($totales['NIO']['totalVentas'])->toBe((float) $venta->total)
        ->and($totales['USD']['totalVentas'])->toBe((float) $ventaUsd->total)
        ->and($totales['NIO']['totalRecaudado'])->toBe(30.0)
        ->and($totales['USD']['totalRecaudado'])->toBe(0.0)
        ->and($resumen)->toBe(app(ObtenerMetricasEjecutivasQuery::class)->ejecutar('2026-12-01', '2026-12-02'));
});

test('los pagos pendientes anulados y reembolsados no suman como pagos aplicados', function (): void {
    $m = Moneda::firstOrCreate(['codigo' => 'NIO'], ['nombre' => 'Córdoba', 'simbolo' => 'C$', 'es_predeterminada' => true]);
    $cuenta = cuentaPrioridadFinanciera($m);
    foreach ([EstadoPago::PENDIENTE, EstadoPago::ANULADO, EstadoPago::REEMBOLSADO, EstadoPago::APLICADO] as $estado) {
        PagoCuenta::create(['cuenta_id' => $cuenta->id, 'forma_pago' => MetodoPago::EFECTIVO, 'moneda_id' => $m->id, 'estado' => $estado, 'monto' => 10])->forceFill(['created_at' => '2026-12-02 14:00:00'])->save();
    }
    expect(app(ResumenEjecutivoQuery::class)->paraRango('2026-12-01', '2026-12-02')['totalRecaudado'])->toBe(10.0);
});

test('los reportes rechazan rangos invertidos o fechas inexistentes', function (string $inicio, string $fin): void {
    expect(fn () => app(ResumenEjecutivoQuery::class)->paraRango($inicio, $fin))->toThrow(DomainException::class);
})->with([['2026-12-03', '2026-12-02'], ['2026-02-30', '2026-12-02']]);

test('una solicitud HTTP con rango invertido responde validacion y no error interno', function (): void {
    $usuario = User::factory()->create();
    permisoPrioridadFinanciera($usuario, 'Page:ReportesEjecutivos');
    $this->actingAs($usuario)->getJson(route('admin.financiero.reportes.resumen-ejecutivo.pdf', [
        'fecha_inicio' => '2026-12-03', 'fecha_fin' => '2026-12-02',
    ]))->assertUnprocessable()->assertJsonValidationErrors('fecha_fin');
});

test('el registro de permisos financieros es idempotente y no asigna privilegios', function (): void {
    $usuario = User::factory()->create();
    $this->seed(ReportesFinancierosPermisosSeeder::class);
    $this->seed(ReportesFinancierosPermisosSeeder::class);
    expect(Permission::where('name', 'like', 'Financiero:Reporte%')->count())->toBe(3)
        ->and($usuario->fresh()->can('Financiero:ReporteResumenEjecutivo'))->toBeFalse();
});
