<?php

declare(strict_types=1);

use App\BusinessLogic\Promociones\ValidarPromocionReserva;
use App\Enums\Cuentas\MetodoPago;
use App\Enums\HabitacionesEspacios\TipoEspacio;
use App\Enums\Promociones\TipoBeneficioCliente;
use App\Enums\Restaurante\EstadoItemPedido;
use App\Enums\Restaurante\EstadoPedido;
use App\Events\Reservas\ReservaCreada;
use App\Filament\Pages\Restaurante\GestionMesas;
use App\Interactors\Cuentas\Cobros\RegistrarPagoCuenta;
use App\Interactors\Reservas\Gestion\ResolverClienteDeCuenta;
use App\Interactors\Restaurante\Cocina\MarcarTodosItemsServidos;
use App\Interactors\Restaurante\Mesas\ConfirmarLlegadaReservaMesa;
use App\Interactors\Restaurante\Pedidos\CerrarPedidoMesa;
use App\Repository\Models\Activos\Activo;
use App\Repository\Models\Catalogos\Producto;
use App\Repository\Models\Cuentas\PagoCuenta;
use App\Repository\Models\Espacios\Espacio;
use App\Repository\Models\Monedas\Moneda;
use App\Repository\Models\Personas\Persona;
use App\Repository\Models\Promociones\Promocion;
use App\Repository\Models\Promociones\PromocionBeneficio;
use App\Repository\Models\Reservas\Reserva;
use App\Repository\Models\Restaurante\Pedido;
use App\Repository\Models\Restaurante\Plato;
use App\Repository\Models\User;
use App\Repository\Queries\Promociones\ObtenerPromocionesPublicasQuery;
use Filament\Facades\Filament;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Http;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;

beforeEach(function (): void {
    $this->actingAs(User::factory()->create());
    Carbon::setTestNow('2027-01-01 10:00:00');
    Moneda::query()->firstOrCreate(['codigo' => 'NIO'], ['nombre' => 'Córdoba', 'simbolo' => 'C$', 'es_predeterminada' => true, 'estado' => 1]);
    $restaurante = Espacio::query()->create(['codigo' => 'REST-TEST', 'nombre' => 'Restaurante', 'tipo' => TipoEspacio::RESTAURANTE, 'estado' => 1, 'web' => true, 'reservable' => true, 'capacidad_personas' => 40]);
    $this->mesa = Espacio::query()->create(['padre_id' => $restaurante->id, 'codigo' => 'M-TEST', 'nombre' => 'Mesa prueba', 'tipo' => TipoEspacio::MESA, 'estado' => 1, 'reservable' => true, 'capacidad_personas' => 4]);
    $producto = Producto::factory()->create();
    $activo = Activo::query()->create(['codigo_inventario' => 'AF-FLUJO-TEST', 'producto_id' => $producto->id, 'nombre_descriptivo' => 'Mesa de prueba', 'estado' => 1, 'fecha_adquisicion' => now()->toDateString()]);
    $this->mesa->asignacionesActivos()->create(['activo_id' => $activo->id, 'fecha_inicio' => now()->toDateString(), 'estado' => 1]);
    $this->plato = Plato::query()->create(['codigo' => 'PL-TEST', 'nombre' => 'Almuerzo', 'estado' => 1, 'web' => true, 'precio_base' => 120]);
    $this->plato->precios()->create(['moneda_id' => Moneda::query()->where('codigo', 'NIO')->value('id'), 'precio' => 120, 'fecha_inicio' => '2026-01-01', 'estado' => 1]);
});

afterEach(function (): void {
    Carbon::setTestNow();
});

it('guarda la preorden pública con el precio del servidor', function (): void {
    Event::fake([ReservaCreada::class]);
    $respuesta = $this->postJson(route('restaurante.reservar-mesa'), ['nombre_cliente' => 'Ana Pérez', 'telefono_cliente' => '88889999', 'email_cliente' => 'ana@example.test', 'fecha' => '2027-01-03', 'hora' => '12:00', 'duracion_horas' => 2, 'adultos' => 2, 'espacio_id' => $this->mesa->id, 'items_preorden' => [['plato_id' => $this->plato->id, 'cantidad' => 2, 'precio_unitario' => 1]], 'tipo_pago_reserva' => 'sin_pago']);
    $respuesta->assertSuccessful()->assertJsonPath('success', true);
    $reserva = Reserva::query()->findOrFail($respuesta->json('reserva_id'));
    expect($reserva->ultimaEntradaBitacora('preorden')['items'][0]['precio_unitario'])->toEqual(120);
    expect($reserva->ultimaEntradaBitacora('preorden')['items'][0]['cantidad'])->toEqual(2);
});

it('envía la preorden con anticipo al checkout sin iniciar el cobro', function (): void {
    Event::fake([ReservaCreada::class]);
    config([
        'services.stripe.enabled' => true,
        'services.stripe.key' => 'pk_test_checkout',
        'services.stripe.secret' => 'sk_test_checkout',
    ]);
    Http::preventStrayRequests();

    $respuesta = $this->postJson(route('restaurante.reservar-mesa'), [
        'nombre_cliente' => 'Ana Pérez',
        'telefono_cliente' => '88889999',
        'fecha' => '2027-01-03',
        'hora' => '12:00',
        'adultos' => 2,
        'espacio_id' => $this->mesa->id,
        'items_preorden' => [['plato_id' => $this->plato->id, 'cantidad' => 2]],
        'tipo_pago_reserva' => 'abono_50',
        'canal_pago_reserva' => 'stripe',
    ])->assertCreated()
        ->assertJsonPath('estado', 'pendiente')
        ->assertJsonPath('requiere_pago_stripe', true)
        ->assertJsonPath('stripe_pago', null);

    $reserva = Reserva::query()->findOrFail($respuesta->json('reserva_id'));
    expect($respuesta->json('url_pago'))->toBe(route('reservas.pago', [
        'reserva' => $reserva->id, 'codigo' => $reserva->codigo_reserva,
    ]))->and((float) $reserva->total_pagado)->toBe(0.0);
    $this->assertDatabaseMissing('pago_transacciones', ['reserva_id' => $reserva->id]);
    Http::assertNothingSent();
});

it('rechaza horarios inválidos', function (): void {
    $this->getJson(route('restaurante.mesas-disponibles', ['fecha' => '2027-01-03', 'hora' => '99:99', 'comensales' => 2, 'duracion_horas' => 2]))->assertUnprocessable();
    $this->plato->update(['web' => false]);
    expect(Pedido::query()->count())->toBe(0);
});

it('aplica la promoción gastronómica en una reserva real y protege sus componentes', function (): void {
    Event::fake([ReservaCreada::class]);
    $promocion = Promocion::query()->create(['codigo' => 'MENU-PROMO', 'nombre' => 'Menú de prueba', 'web' => true, 'estado' => 1, 'fecha_inicio' => '2026-12-01', 'fecha_fin' => '2027-02-01', 'precio_paquete' => 100, 'descuento_porcentaje' => 10, 'personas_incluidas' => 2]);
    $promocion->items()->create(['item_type' => Plato::class, 'item_id' => $this->plato->id]);
    $this->get(route('promociones.reservar', $promocion->codigo))->assertOk();
    $respuesta = $this->postJson(route('promociones.reservar.store', $promocion->codigo), ['opcion' => 'restaurante:0', 'nombre_cliente' => 'Ana Pérez', 'telefono_cliente' => '88889999', 'email_cliente' => 'ana@example.test', 'fecha_check_in' => '2027-01-03', 'hora_reserva' => '12:00', 'duracion_horas' => 2, 'adultos' => 2, 'tipo_pago_reserva' => 'sin_pago']);
    $respuesta->assertCreated()->assertJsonPath('success', true);
    $reserva = Reserva::query()->findOrFail($respuesta->json('reserva_id'));
    expect($reserva->promocion_id)->toBe($promocion->id)->and((float) $reserva->total)->toBe(103.5);
    $this->postJson(route('restaurante.reservar-mesa'), ['nombre_cliente' => 'Otra persona', 'telefono_cliente' => '88889999', 'fecha' => '2027-01-04', 'hora' => '12:00', 'adultos' => 2, 'promocion_id' => $promocion->id, 'items_preorden' => [['plato_id' => $this->plato->id, 'cantidad' => 50]]])->assertUnprocessable();
});

it('oculta promociones privadas futuras y vencidas', function (): void {
    $base = ['nombre' => 'Oferta', 'web' => true, 'estado' => 1, 'fecha_inicio' => '2026-12-01', 'fecha_fin' => '2027-02-01'];
    $modelo = Promocion::class;
    $visible = $modelo::query()->create(array_merge($base, ['codigo' => 'VISIBLE']));
    $privada = $modelo::query()->create(array_merge($base, ['codigo' => 'PRIVADA', 'web' => false]));
    $futura = $modelo::query()->create(array_merge($base, ['codigo' => 'FUTURA', 'fecha_inicio' => '2027-01-02']));
    $vencida = $modelo::query()->create(array_merge($base, ['codigo' => 'VENCIDA', 'fecha_fin' => '2026-12-31']));
    expect(app(ObtenerPromocionesPublicasQuery::class)->ejecutar()->modelKeys())->toBe([$visible->id]);
    expect(app(ValidarPromocionReserva::class)->vigente($privada->id)->id)->toBe($privada->id);
    expect(fn () => app(ValidarPromocionReserva::class)->vigente($privada->id, publica: true))->toThrow(InvalidArgumentException::class);
    foreach ([$privada, $futura, $vencida] as $oferta) {
        $this->get(route('promociones.reservar', $oferta->codigo))->assertNotFound();
    }
});

it('conserva la cuenta y el abono al llegar sin duplicar el menú reservado', function (): void {
    Event::fake([ReservaCreada::class]);
    $respuesta = $this->postJson(route('restaurante.reservar-mesa'), ['nombre_cliente' => 'Ana Pérez', 'telefono_cliente' => '88889999', 'fecha' => '2027-01-03', 'hora' => '12:00', 'adultos' => 2, 'items_preorden' => [['plato_id' => $this->plato->id, 'cantidad' => 2]]])->assertCreated();
    $reserva = Reserva::query()->findOrFail($respuesta->json('reserva_id'));
    $cuenta = $reserva->cuentas()->firstOrFail();
    app(RegistrarPagoCuenta::class)->ejecutar($cuenta, MetodoPago::TRANSFERENCIA, 100, referenciaTransaccion: 'ABONO-TEST');
    $total = (float) $cuenta->refresh()->total;
    $pagos = PagoCuenta::query()->count();
    Carbon::setTestNow('2027-01-03 11:45:00');
    $pedido = app(ConfirmarLlegadaReservaMesa::class)->ejecutar($this->mesa->id);
    expect($pedido->cuenta_id)->toBe($cuenta->id)->and($pedido->items)->toHaveCount(1)->and((float) $cuenta->refresh()->total)->toBe($total)->and(PagoCuenta::query()->count())->toBe($pagos);
    expect(fn () => app(ConfirmarLlegadaReservaMesa::class)->ejecutar($this->mesa->id))->toThrow(DomainException::class);
    app(CerrarPedidoMesa::class)->ejecutar($pedido, metodoPago: MetodoPago::TRANSFERENCIA, montoRecibido: $total - 100);
    expect((float) $cuenta->refresh()->saldo)->toBe(0.0)->and(PagoCuenta::query()->count())->toBe($pagos + 1);
});

it('rechaza reservas solapadas y grupos que no caben en las mesas compatibles', function (): void {
    Event::fake([ReservaCreada::class]);
    $datos = ['nombre_cliente' => 'Ana Pérez', 'telefono_cliente' => '88889999', 'fecha' => '2027-01-03', 'hora' => '12:00', 'duracion_horas' => 2, 'adultos' => 2, 'espacio_id' => $this->mesa->id];
    $this->postJson(route('restaurante.reservar-mesa'), $datos)->assertCreated();
    $this->postJson(route('restaurante.reservar-mesa'), $datos)->assertUnprocessable();
    $this->postJson(route('restaurante.reservar-mesa'), array_merge($datos, ['fecha' => '2027-01-04', 'adultos' => 30]))->assertUnprocessable();
    expect(Reserva::query()->count())->toBe(1);
});

it('permite finalizar desde gestión de mesas una atención servida que ya está pagada', function (): void {
    Event::fake([ReservaCreada::class]);
    $this->postJson(route('restaurante.reservar-mesa'), [
        'nombre_cliente' => 'Ana Pérez', 'telefono_cliente' => '88889999',
        'fecha' => '2027-01-03', 'hora' => '12:00', 'adultos' => 2, 'espacio_id' => $this->mesa->id,
        'items_preorden' => [['plato_id' => $this->plato->id, 'cantidad' => 1]],
    ])->assertCreated();
    Carbon::setTestNow('2027-01-03 11:45:00');
    $pedido = app(ConfirmarLlegadaReservaMesa::class)->ejecutar($this->mesa->id);
    app(RegistrarPagoCuenta::class)->ejecutar($pedido->cuenta, MetodoPago::TRANSFERENCIA, (float) $pedido->cuenta->saldo);
    $pedido->items()->update(['estado' => EstadoItemPedido::LISTO]);
    app(MarcarTodosItemsServidos::class)->ejecutar($pedido->id);
    $usuario = User::factory()->create(['is_admin' => true]);
    $usuario->assignRole(Role::findOrCreate('super_admin', 'web'));
    $this->actingAs($usuario);
    Filament::setCurrentPanel(Filament::getPanel('admin'));
    Livewire::test(GestionMesas::class)->set('pedidoCobroId', $pedido->id)->callAction('finalizarPedidoPagado')->assertHasNoFormErrors();
    expect($pedido->refresh()->estado)->toBe(EstadoPedido::PAGADO)->and($pedido->cuenta->ventas()->count())->toBe(1)->and($pedido->cuenta->pagos()->count())->toBe(1);
});

it('registra adultos y niños por separado y actualiza el teléfono de la cuenta', function (): void {
    $persona = Persona::factory()->create(['telefono' => null]);
    $usuario = User::factory()->create(['persona_id' => $persona->id]);
    $this->actingAs($usuario);

    $respuesta = $this->postJson(route('restaurante.reservar-mesa'), [
        'nombre_cliente' => 'Huésped de prueba',
        'telefono_cliente' => '+505 8888 1234',
        'email_cliente' => $usuario->email,
        'fecha' => '2027-01-03',
        'hora' => '12:00',
        'adultos' => 2,
        'ninos' => 1,
        'espacio_id' => $this->mesa->id,
        'tipo_pago_reserva' => 'sin_pago',
    ])->assertCreated();

    $this->assertDatabaseHas('reservas', ['id' => $respuesta->json('reserva_id'), 'adultos' => 2, 'ninos' => 1]);
    expect($persona->refresh()->telefono)->toBe('+505 8888 1234');
});

it('conserva el anticipo elegido en mesas y promociones gastronómicas', function (bool $usarPromocion): void {
    Event::fake([ReservaCreada::class]);
    config(['services.stripe.enabled' => true, 'services.stripe.key' => 'pk_test', 'services.stripe.secret' => 'sk_test', 'services.stripe.webhook_secret' => 'whsec_test']);
    Http::fake([
        'https://api.stripe.com/v1/customers*' => Http::response(['id' => 'cus_beneficio'], 200),
        'https://api.stripe.com/v1/payment_intents' => Http::response([
            'id' => 'pi_beneficio_mesa', 'client_secret' => 'secret_test', 'status' => 'requires_payment_method',
        ], 200),
    ]);

    $persona = Persona::create([
        'primer_nombre' => 'Ana', 'tipo_persona' => 'natural', 'telefono' => '88889999', 'direccion' => 'Estelí',
    ]);
    $usuario = User::factory()->create(['persona_id' => $persona->id]);
    $this->actingAs($usuario);
    app(ResolverClienteDeCuenta::class)->ejecutar($usuario);
    $beneficio = PromocionBeneficio::create([
        'codigo' => 'TEST-BEN-MESA', 'nombre' => 'Anticipo del 18 %',
        'tipo' => TipoBeneficioCliente::AnticipoReducido,
        'valor' => 18, 'es_porcentaje' => true, 'activo' => true,
    ]);

    $datos = [
        'nombre_cliente' => 'Ana Pérez', 'telefono_cliente' => '88889999', 'email_cliente' => $usuario->email,
        'adultos' => 2, 'duracion_horas' => 2, 'tipo_pago_reserva' => 'abono_50',
        'canal_pago_reserva' => 'stripe', 'beneficio_anticipo_id' => $beneficio->id,
    ];
    if ($usarPromocion) {
        $promocion = Promocion::create([
            'codigo' => 'TEST-BEN-PROMO', 'nombre' => 'Menú de prueba', 'web' => true, 'estado' => 1,
            'fecha_inicio' => '2026-12-01', 'fecha_fin' => '2027-02-01', 'precio_paquete' => 100,
        ]);
        $promocion->items()->create(['item_type' => Plato::class, 'item_id' => $this->plato->id]);
        $respuesta = $this->postJson(route('promociones.reservar.store', $promocion->codigo), $datos + [
            'opcion' => 'restaurante:0', 'fecha_check_in' => '2027-01-03', 'hora_reserva' => '12:00',
        ]);
    } else {
        $respuesta = $this->postJson(route('restaurante.reservar-mesa'), $datos + [
            'fecha' => '2027-01-03', 'hora' => '12:00', 'espacio_id' => $this->mesa->id,
            'items_preorden' => [['plato_id' => $this->plato->id, 'cantidad' => 2]],
        ]);
    }

    $respuesta->assertCreated()->assertJsonPath('requiere_pago_stripe', true);
    $reserva = Reserva::findOrFail($respuesta->json('reserva_id'));
    expect((float) $reserva->porcentaje_anticipo)->toBe(18.0)
        ->and($reserva->beneficio_anticipo_aplicado['id'])->toBe($beneficio->id);

    $this->get($respuesta->json('url_pago'))->assertOk()->assertInertia(fn ($pagina) => $pagina
        ->component('pago/Pago')
        ->where('datosReserva.beneficioAnticipo.id', $beneficio->id)
        ->where('datosReserva.montoPendiente', round((float) $reserva->total * 0.18, 2)));

    $checkout = $this->postJson(route('pagos.stripe.reservas.intento'), [
        'reserva_id' => $reserva->id, 'codigo_reserva' => $reserva->codigo_reserva, 'monto' => (float) $reserva->total,
    ])->assertOk();

    expect((float) $checkout->json('monto'))->toBe(round((float) $reserva->total * 0.18, 2));
})->with([false, true]);

it('bloquea en el calendario solo los días sin horarios para la mesa y el grupo', function (): void {
    Event::fake([ReservaCreada::class]);
    $respuesta = $this->postJson(route('restaurante.reservar-mesa'), [
        'nombre_cliente' => 'Ana Pérez',
        'telefono_cliente' => '88889999',
        'fecha' => '2027-01-03',
        'hora' => '12:00',
        'adultos' => 2,
        'espacio_id' => $this->mesa->id,
    ])->assertCreated();

    $consulta = [
        'mes' => '2027-01', 'adultos' => 2, 'ninos' => 0,
        'mesa_id' => $this->mesa->id, 'duracion_horas' => 1,
    ];

    expect($this->getJson(route('reservas.calendario-recursos', $consulta))->assertOk()->json('dias_agotados'))
        ->not->toContain('2027-01-03');

    Reserva::findOrFail($respuesta->json('reserva_id'))->detalles()->update([
        'fecha_inicio' => '2027-01-03 00:00:00',
        'fecha_fin' => '2027-01-04 00:00:00',
    ]);

    $this->getJson(route('reservas.calendario-recursos', $consulta))->assertOk()
        ->assertJsonPath('dias_agotados', ['2027-01-03']);
});

it('permite preordenar desde el portal y cobra los platos adicionales una sola vez al llegar', function (): void {
    Event::fake([ReservaCreada::class]);
    $cliente = User::factory()->create(['email_verified_at' => now()]);
    $this->actingAs($cliente);
    $respuesta = $this->postJson(route('restaurante.reservar-mesa'), [
        'nombre_cliente' => 'Ana Pérez', 'telefono_cliente' => '88889999', 'email_cliente' => $cliente->email,
        'fecha' => '2027-01-03', 'hora' => '12:00', 'adultos' => 2, 'espacio_id' => $this->mesa->id,
        'items_preorden' => [['plato_id' => $this->plato->id, 'cantidad' => 1]],
    ])->assertCreated();
    $reserva = Reserva::findOrFail($respuesta->json('reserva_id'));
    $cuenta = $reserva->cuentas()->firstOrFail();
    $totalOriginal = (float) $cuenta->total;
    $ruta = route('portal.reservas.preorden', ['id' => $reserva->id]);
    $datos = ['items' => [['plato_id' => $this->plato->id, 'cantidad' => 2, 'precio_unitario' => 1]]];

    $this->get($ruta)->assertOk()->assertInertia(fn ($pagina) => $pagina
        ->component('portal/PreordenMesa')->where('reserva.id', $reserva->id));
    $this->put($ruta, $datos)->assertRedirect(route('portal.reservas.show', ['id' => $reserva->id]));
    $this->put($ruta, $datos)->assertRedirect();
    expect((float) $cuenta->refresh()->total)->toBe($totalOriginal)
        ->and($reserva->ultimaEntradaBitacora('preorden_portal')['items'][0]['precio_unitario'])->toEqual(120);
    expect(PagoCuenta::query()->count())->toBe(0);

    $this->actingAs(User::factory()->create())->putJson($ruta, $datos)->assertNotFound();
    $this->actingAs($cliente);
    Carbon::setTestNow('2027-01-03 11:45:00');
    $pedido = app(ConfirmarLlegadaReservaMesa::class)->ejecutar($this->mesa->id);

    expect($pedido->items)->toHaveCount(2)
        ->and((float) $cuenta->refresh()->total)->toBeGreaterThan($totalOriginal)
        ->and($reserva->ultimaEntradaBitacora('llegada_restaurante')['items_incluidos'])->toHaveCount(1);
    $totalConPreorden = (float) $cuenta->total;
    $this->putJson($ruta, $datos)->assertNotFound();
    expect(fn () => app(ConfirmarLlegadaReservaMesa::class)->ejecutar($this->mesa->id))->toThrow(DomainException::class);
    expect((float) $cuenta->refresh()->total)->toBe($totalConPreorden);
});
