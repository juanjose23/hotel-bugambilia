<?php

declare(strict_types=1);

use App\Enums\Compras\EstadoSolicitud;
use App\Filament\Pages\Restaurante\CocinaPedidos;
use App\Filament\Pages\Restaurante\MateriaPrimaCocina;
use App\Filament\Pages\Restaurante\RecepcionesCocina;
use App\Interactors\Restaurante\Cocina\AutorizarSustitucionIngrediente;
use App\Interactors\Restaurante\Cocina\ConfirmarProduccionCocina;
use App\Interactors\Restaurante\Cocina\ConfirmarRetiroComanda;
use App\Interactors\Restaurante\Cocina\CrearSolicitudAbastecimientoCocina;
use App\Interactors\Restaurante\Cocina\DespacharSolicitudAbastecimientoCocina;
use App\Interactors\Restaurante\Cocina\GestionarBuffet;
use App\Interactors\Restaurante\Cocina\OrganizarServicioBuffet;
use App\Interactors\Restaurante\Cocina\ProcesarProcesoCocina;
use App\Interactors\Restaurante\Cocina\RecibirDespachoCocina;
use App\Interactors\Restaurante\Cocina\SustituirIngredienteEnPreparacion;
use App\Interactors\Restaurante\Cocina\TransformarMateriaPrimaCocina;
use App\Interactors\Restaurante\Pedidos\EnviarPedidoACocina;
use App\Repository\Models\Catalogos\Ubicacion;
use App\Repository\Models\Colaboradores\Colaborador;
use App\Repository\Models\Espacios\Espacio;
use App\Repository\Models\Inventario\Lote;
use App\Repository\Models\Inventario\ProductoKit;
use App\Repository\Models\Monedas\Moneda;
use App\Repository\Models\Restaurante\Buffet;
use App\Repository\Models\Restaurante\DespachoCocina;
use App\Repository\Models\Shared\Stock;
use App\Repository\Models\User;
use Filament\Actions\Testing\TestAction;
use Filament\Facades\Filament;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Livewire\Livewire;

require_once __DIR__.'/../../Support/CocinaFixtures.php';

function loteAlternativoRetiro(array $f, ?int $ubicacion = null): Stock
{
    $lote = Lote::query()->create([
        'producto_id' => $f['productoOrigen']->id, 'producto_variante_id' => $f['varianteOrigen']->id,
        'ubicacion_id' => $ubicacion ?? $f['cocina']->id, 'codigo_lote' => 'ALT-'.bin2hex(random_bytes(4)),
        'cantidad_inicial' => 5, 'cantidad_disponible' => 5, 'costo_unitario' => 10, 'costo_total' => 50,
        'estado' => 1, 'fecha_recepcion' => today(), 'fecha_vencimiento' => today()->addDays(2),
    ]);

    return Stock::query()->create([
        'stockable_type' => Ubicacion::class, 'stockable_id' => $ubicacion ?? $f['cocina']->id,
        'producto_variante_id' => $f['varianteOrigen']->id, 'lote_id' => $lote->id,
        'cantidad_actual' => 5, 'cantidad_ideal' => 0,
    ]);
}

test('la comanda usa exactamente el lote alternativo y conserva motivo y responsable', function (): void {
    $f = fixtureCorreccionesCocina();
    [$pedido, $item] = pedidoCorreccionesCocina($f);
    $otro = loteAlternativoRetiro($f);
    $usuario = User::factory()->create();
    app(EnviarPedidoACocina::class)->ejecutar($pedido);
    $retiro = app(ConfirmarRetiroComanda::class);
    $retiro->ejecutar($item->id, '', $usuario->id, [$otro->id => 1.0], 'El envase sugerido está dañado');
    $retiro->ejecutar($item->id, '', $usuario->id, [$otro->id => 1.0], 'Reintento');
    expect((float) $otro->refresh()->cantidad_actual)->toBe(4.0)
        ->and((float) $f['stockOrigen']->refresh()->cantidad_actual)->toBe(10.0);
    $movimiento = DB::table('inv_movimientos')->where('documento_tipo', 'pedido_item')->where('documento_id', $item->id)->first();
    expect($movimiento->notas)->toBe('El envase sugerido está dañado')->and($movimiento->creado_por_id)->toBe($usuario->id);
});

test('un lote ajeno a la bodega o una cantidad incorrecta revierte el retiro manual', function (): void {
    $f = fixtureCorreccionesCocina();
    [$pedido, $item] = pedidoCorreccionesCocina($f);
    $ubicacion = Ubicacion::query()->create(['nombre' => 'Otra bodega', 'tipo' => 'almacen', 'estado' => 1, 'orden' => 200]);
    $otro = loteAlternativoRetiro($f, $ubicacion->id);
    app(EnviarPedidoACocina::class)->ejecutar($pedido);
    $retiro = app(ConfirmarRetiroComanda::class);
    expect(fn () => $retiro->ejecutar($item->id, '', null, [$otro->id => 1.0], 'Prueba'))->toThrow(DomainException::class);
    expect(fn () => $retiro->ejecutar($item->id, '', null, [$f['stockOrigen']->id => 2.0], 'Prueba'))->toThrow(DomainException::class);
    expect((float) $otro->refresh()->cantidad_actual)->toBe(5.0)->and((float) $f['stockOrigen']->refresh()->cantidad_actual)->toBe(10.0);
});

test('produccion y transformación consumen los lotes manuales indicados', function (): void {
    $f = fixtureCorreccionesCocina();
    [, $item] = pedidoCorreccionesCocina($f);
    $otro = loteAlternativoRetiro($f);
    $proceso = app(ProcesarProcesoCocina::class)->guardar(null, ['plato_id' => $item->plato_id, 'cantidad_platos' => 1, 'items' => []]);
    app(ConfirmarProduccionCocina::class)->ejecutar($proceso->id, $f['varianteDestino']->id, $f['cocina']->id, .8, today()->addDay()->toDateString(), null, null, [$otro->id => 1.0], 'Envase abierto');
    $datos = datosTransformacionCocina($f, .8);
    $datos['seleccion_manual'] = true;
    $datos['lotes_elegidos'] = [['stock_id' => $otro->id, 'cantidad' => 1]];
    $datos['motivo_lotes'] = 'Terminar envase abierto';
    app(TransformarMateriaPrimaCocina::class)->ejecutar($datos);
    expect((float) $otro->refresh()->cantidad_actual)->toBe(3.0)->and((float) $f['stockOrigen']->refresh()->cantidad_actual)->toBe(10.0);
});

test('una partida en preparación puede sustituir un faltante antes del retiro', function (): void {
    $f = fixtureCorreccionesCocina();
    [$pedido, $item] = pedidoCorreccionesCocina($f);
    app(EnviarPedidoACocina::class)->ejecutar($pedido);
    $f['stockOrigen']->update(['cantidad_actual' => 0]);
    $sustituto = Stock::query()->create(['stockable_type' => Ubicacion::class, 'stockable_id' => $f['cocina']->id, 'producto_variante_id' => $f['varianteDestino']->id, 'cantidad_actual' => 5, 'cantidad_ideal' => 0]);
    $usuario = User::factory()->create();
    app(SustituirIngredienteEnPreparacion::class)->ejecutar($item->id, $f['varianteOrigen']->id, $f['varianteDestino']->id, 1, $usuario->id, 'Cliente autoriza sustitución');
    $retiro = app(ConfirmarRetiroComanda::class);
    $plan = $retiro->plan($item->refresh());
    expect($plan['completo'])->toBeTrue();
    $retiro->ejecutar($item->id, $plan['confirmacion'], $usuario->id);
    expect((float) $sustituto->refresh()->cantidad_actual)->toBe(4.0);
    expect(fn () => app(SustituirIngredienteEnPreparacion::class)->ejecutar($item->id, $f['varianteOrigen']->id, $f['varianteDestino']->id, 1, $usuario->id, 'Nuevo cambio'))->toThrow(DomainException::class);
});

test('el despacho queda en tránsito y la recepción parcial registra diferencia sin duplicar stock', function (): void {
    Gate::before(static fn (): bool => true);
    $f = fixtureCorreccionesCocina();
    $usuario = User::factory()->create();
    $origen = Ubicacion::query()->create(['nombre' => 'Bodega despacho', 'tipo' => 'almacen', 'estado' => 1, 'orden' => 200]);
    $stock = loteAlternativoRetiro($f, $origen->id);
    $colaborador = Colaborador::factory()->create();
    $solicitud = app(CrearSolicitudAbastecimientoCocina::class)->ejecutar('Abastecimiento', [['producto_variante_id' => $f['varianteOrigen']->id, 'cantidad' => 3]], colaboradorId: $colaborador->id);
    $solicitud->items()->firstOrFail()->update(['cantidad_aprobada' => 3]);
    $solicitud->update(['estado' => EstadoSolicitud::Aprobada]);
    app(DespacharSolicitudAbastecimientoCocina::class)->ejecutar($solicitud, $origen->id, $f['cocina']->id, $usuario->id);
    $despacho = DespachoCocina::query()->where('solicitud_id', $solicitud->id)->firstOrFail();
    expect((float) $stock->refresh()->cantidad_actual)->toBe(2.0)
        ->and(Stock::query()->where('stockable_type', Ubicacion::class)->where('stockable_id', $f['cocina']->id)->where('lote_id', $stock->lote_id)->exists())->toBeFalse();
    $recibir = app(RecibirDespachoCocina::class);
    expect(fn () => $recibir->ejecutar($despacho->id, 2, 3, $usuario->id))->toThrow(DomainException::class);
    $recibir->ejecutar($despacho->id, 2, 3, $usuario->id, 'Falta un envase');
    expect(fn () => $recibir->ejecutar($despacho->id, 2, 3, $usuario->id, 'Reintento'))->toThrow(DomainException::class);
    $this->actingAs($usuario);
    Filament::setCurrentPanel(Filament::getPanel('admin'));
    Livewire::test(RecepcionesCocina::class)
        ->callAction(TestAction::make('recibir')->table($despacho), ['cantidad' => 1])
        ->assertHasNoFormErrors()->assertNotified('Recepción registrada');
    expect((float) $despacho->refresh()->cantidad_recibida)->toBe(3.0)
        ->and((float) $stock->lote->refresh()->cantidad_disponible)->toBe(5.0)
        ->and(DB::table('restaurante_recepciones_cocina')->where('despacho_id', $despacho->id)->count())->toBe(2);
});

test('el buffet solo admite bodegas autorizadas y activas', function (): void {
    $f = fixtureCorreccionesCocina();
    $moneda = Moneda::firstOrCreate(['codigo' => 'NIO'], ['nombre' => 'Córdoba', 'simbolo' => 'C$', 'es_predeterminada' => true]);
    $buffet = Buffet::query()->create(['moneda_id' => $moneda->id, 'nombre' => 'Servicio', 'fecha_servicio' => today(), 'modalidad' => 'persona', 'estado' => 'abierto', 'comensales_previstos' => 5]);
    expect(fn () => app(GestionarBuffet::class)->abastecer($buffet->id, $f['stockOrigen']->id, 1))->toThrow(DomainException::class, 'bodegas autorizadas');
    app(OrganizarServicioBuffet::class)->autorizarBodegas($buffet->id, [$f['cocina']->id]);
    app(GestionarBuffet::class)->abastecer($buffet->id, $f['stockOrigen']->id, 1);
    expect((float) $f['stockOrigen']->refresh()->cantidad_actual)->toBe(9.0);
});

test('la etiqueta de preparación requiere permiso y muestra lote y vencimiento', function (): void {
    $f = fixtureCorreccionesCocina();
    $datos = datosTransformacionCocina($f, .8);
    $resultado = app(TransformarMateriaPrimaCocina::class)->ejecutar($datos);
    $lote = Lote::query()->where('codigo_lote', 'like', 'TMP-%')->firstOrFail();
    $url = route('admin.inventario.lotes.etiqueta', $lote);
    $this->get($url)->assertRedirect();
    $this->actingAs(User::factory()->create());
    Gate::before(static fn (): bool => true);
    $this->get($url)->assertOk()->assertSee($lote->codigo_lote)->assertSee('Imprimir etiqueta')->assertSee('Usar hasta');
});

test('el formulario de comanda permite confirmar un lote alternativo', function (): void {
    Gate::before(static fn (): bool => true);
    $usuario = User::factory()->create();
    $this->actingAs($usuario);
    Filament::setCurrentPanel(Filament::getPanel('admin'));
    $f = fixtureCorreccionesCocina();
    [$pedido, $item] = pedidoCorreccionesCocina($f);
    Espacio::query()->create(['nombre' => 'Restaurante lotes', 'codigo' => 'LOT-'.bin2hex(random_bytes(4)), 'tipo' => 'restaurante', 'estado' => 1]);
    $otro = loteAlternativoRetiro($f);
    app(EnviarPedidoACocina::class)->ejecutar($pedido);
    Livewire::test(CocinaPedidos::class)
        ->callAction('seleccionarLotes', ['lotes_elegidos' => [['stock_id' => $otro->id, 'cantidad' => 1]], 'motivo_lotes' => 'Usar envase abierto'], ['item' => $item->id])
        ->assertHasNoFormErrors()->assertNotified('Retiro registrado');
    expect((float) $otro->refresh()->cantidad_actual)->toBe(4.0);
});

test('transformacion muestra y valida las opciones de lote desde el formulario', function (): void {
    Gate::before(static fn (): bool => true);
    $this->actingAs(User::factory()->create());
    Filament::setCurrentPanel(Filament::getPanel('admin'));
    $f = fixtureCorreccionesCocina();
    Espacio::query()->create(['nombre' => 'Restaurante lotes', 'codigo' => 'LOT-'.bin2hex(random_bytes(4)), 'tipo' => 'restaurante', 'estado' => 1]);
    $otro = loteAlternativoRetiro($f);
    $datos = datosTransformacionCocina($f, .8);
    $datos['variante_origen_id'] = null;
    Livewire::test(MateriaPrimaCocina::class)
        ->set('data', $datos)->set('data.variante_origen_id', $f['varianteOrigen']->id)
        ->set('data.seleccion_manual', true)
        ->set('data.lotes_elegidos', [['stock_id' => $otro->id, 'cantidad' => 1]])
        ->set('data.motivo_lotes', 'Usar envase abierto')->call('guardar')
        ->assertHasNoFormErrors()->assertRedirect(MateriaPrimaCocina::getUrl());
    expect((float) $otro->refresh()->cantidad_actual)->toBe(4.0);
});

test('la pantalla de cocina permite sustituir y preparar la reposición de un faltante', function (): void {
    Gate::before(static fn (): bool => true);
    $usuario = User::factory()->create();
    $this->actingAs($usuario);
    Filament::setCurrentPanel(Filament::getPanel('admin'));
    $f = fixtureCorreccionesCocina();
    [$pedido, $item] = pedidoCorreccionesCocina($f);
    Espacio::query()->create(['nombre' => 'Restaurante lotes', 'codigo' => 'LOT-'.bin2hex(random_bytes(4)), 'tipo' => 'restaurante', 'estado' => 1]);
    app(EnviarPedidoACocina::class)->ejecutar($pedido);
    $f['stockOrigen']->update(['cantidad_actual' => 0]);
    Stock::query()->create(['stockable_type' => Ubicacion::class, 'stockable_id' => $f['cocina']->id, 'producto_variante_id' => $f['varianteDestino']->id, 'cantidad_actual' => 5, 'cantidad_ideal' => 0]);
    $page = Livewire::test(CocinaPedidos::class)
        ->mountAction('solicitarAbastecimientoCocina', ['item' => $item->id])
        ->assertSchemaStateSet(['motivo' => 'Reposición para comanda #'.$pedido->id]);
    $page->unmountAction()->callAction('sustituirRetiro', [
        'original' => $f['varianteOrigen']->id, 'sustituta' => $f['varianteDestino']->id,
        'cantidad' => 1, 'motivo' => 'Cliente autoriza el cambio',
    ], ['item' => $item->id])->assertHasNoFormErrors()->assertNotified('Sustitución registrada. Revisa y confirma los lotes.');
    expect(app(ConfirmarRetiroComanda::class)->plan($item->refresh())['completo'])->toBeTrue();
});

test('la selección manual agrega ingredientes que usan la misma variante sustituta', function (): void {
    $f = fixtureCorreccionesCocina();
    [$pedido, $item] = pedidoCorreccionesCocina($f);
    ProductoKit::query()->create(['producto_padre_id' => $item->plato->producto_receta_id, 'producto_variante_id' => $f['varianteDestino']->id, 'cantidad' => 1]);
    app(AutorizarSustitucionIngrediente::class)->ejecutar($item, $f['varianteDestino']->id, $f['varianteOrigen']->id, 1, 1, null, 'Usar el mismo insumo autorizado');
    $otro = loteAlternativoRetiro($f);
    app(EnviarPedidoACocina::class)->ejecutar($pedido);
    app(ConfirmarRetiroComanda::class)->ejecutar($item->id, '', null, [$otro->id => 2.0], 'Usar envase abierto');
    expect((float) $otro->refresh()->cantidad_actual)->toBe(3.0);
});
