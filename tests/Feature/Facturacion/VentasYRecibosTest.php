<?php

declare(strict_types=1);

use App\Enums\Cuentas\EstadoVenta;
use App\Interactors\Ventas\RegistrarVentaDirecta;
use App\Repository\Models\Monedas\Moneda;
use App\Repository\Queries\Reportes\ResumenEjecutivoQuery;
use App\WebServices\Stripe\StripePaymentIntentClient;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;

beforeEach(function (): void {
    config(['services.stripe.enabled' => false]);
    Http::preventStrayRequests();
});

test('registra venta con talonario y la incluye en ventas sin emitir factura', function (): void {
    $moneda = Moneda::query()->firstOrFail();
    $registro = app(RegistrarVentaDirecta::class);
    $items = [['concepto' => 'Consumo de prueba', 'cantidad' => 1, 'precio_unitario' => 100]];
    $venta = $registro->ejecutar(null, $moneda->id, $items, referenciaTalonario: ' MAN-100 ');
    $anulada = $registro->ejecutar(null, $moneda->id, $items);
    $anulada->update(['estado' => EstadoVenta::Anulada]);
    $resumen = app(ResumenEjecutivoQuery::class)->paraRango(today()->toDateString(), today()->toDateString());
    $fila = collect($resumen['resumenPorMoneda'])->firstWhere('moneda_id', $moneda->id);

    expect($venta->datos_fiscales['referencia_talonario'])->toBe('MAN-100')
        ->and(Schema::hasTable('facturas'))->toBeFalse()
        ->and($fila['totalVentas'])->toBe((float) $venta->total)
        ->and($fila['totalRecaudado'])->toBe(0.0);
});

test('conserva los recibos y las reservas de mesa tras el retiro de las rutas antiguas', function (): void {
    $this->get('/restaurante/checkout')->assertNotFound();
    expect(Route::has('restaurante.reservar-mesa'))->toBeTrue()
        ->and(Route::has('portal.recibos'))->toBeTrue()
        ->and(Route::has('portal.facturas'))->toBeFalse()
        ->and(Route::has('admin.facturacion.facturas.imprimir'))->toBeFalse()
        ->and(Route::has('restaurante.pedido'))->toBeFalse()
        ->and(Route::has('restaurante.confirmar-pago-stripe'))->toBeFalse()
        ->and(is_file(app_path('Interactors/Facturacion/EmitirFacturaDesdeVenta.php')))->toBeFalse()
        ->and(is_file(app_path('Interactors/Restaurante/Pedidos/CrearPedidoPublico.php')))->toBeFalse()
        ->and(Route::has('filament.admin.pages.restaurante.auto-pedido'))->toBeTrue();
    expect(fn () => app(StripePaymentIntentClient::class)->crearPaymentIntent(1000, 'USD', 'prueba', []))
        ->toThrow(DomainException::class, 'Stripe no está habilitado');
    Http::assertNothingSent();
});
