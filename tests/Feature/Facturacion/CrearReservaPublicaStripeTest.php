<?php

declare(strict_types=1);

use App\Enums\Facturacion\EstadoTransaccionPago;
use App\Enums\HabitacionesEspacios\TipoEspacio;
use App\Enums\Promociones\TipoBeneficioCliente;
use App\Enums\Reservas\ControlDisponibilidad;
use App\Enums\Reservas\EstadoReserva;
use App\Enums\Reservas\TipoPagoReserva;
use App\Enums\Reservas\TipoReserva;
use App\Events\Reservas\ReservaCreada;
use App\Filament\Pages\Reservas\ConfiguracionAnticipos;
use App\Interactors\Reservas\Gestion\ResolverClienteDeCuenta;
use App\Repository\Models\Espacios\Espacio;
use App\Repository\Models\Facturacion\PagoTransaccion;
use App\Repository\Models\Habitaciones\Habitacion;
use App\Repository\Models\Monedas\Moneda;
use App\Repository\Models\Personas\Persona;
use App\Repository\Models\Promociones\Promocion;
use App\Repository\Models\Promociones\PromocionBeneficio;
use App\Repository\Models\Reservas\Reserva;
use App\Repository\Models\Servicios\Servicio;
use App\Repository\Models\User;
use App\Repository\Persistencia\Reservas\ReservaRepositorioInterface;
use Database\Seeders\Configuracion\CatalogoSeeder;
use Database\Seeders\Configuracion\CatalogoTipoSeeder;
use Database\Seeders\Configuracion\MonedaSeeder;
use Database\Seeders\Configuracion\PaisSeeder;
use Database\Seeders\Configuracion\UbicacionSeeder;
use Database\Seeders\HabitacionSeeder;
use Filament\Facades\Filament;
use Illuminate\Http\Client\Request as ClientRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Http;
use Livewire\Livewire;

beforeEach(function (): void {
    $this->actingAs(User::factory()->create());
    $this->seed([
        PaisSeeder::class,
        MonedaSeeder::class,
        CatalogoTipoSeeder::class,
        CatalogoSeeder::class,
        UbicacionSeeder::class,
        TasaCambioSeeder::class,
        HabitacionSeeder::class,
    ]);

    config([
        'services.stripe' => [
            'enabled' => true,
            'key' => 'pk_test_123',
            'secret' => 'sk_test_123',
            'webhook_secret' => 'whsec_test_123',
            'mode' => 'test',
        ],
    ]);
});

test('si Stripe falla al crear la reserva publica no se crea nada (rollback)', function (): void {
    Http::fake([
        'https://api.stripe.com/v1/customers*' => Http::response(['id' => 'cus_test_123'], 200),
        'https://api.stripe.com/v1/payment_intents' => Http::response([
            'error' => [
                'type' => 'invalid_request_error',
                'message' => 'Su tarjeta fue rechazada.',
            ],
        ], 402),
    ]);

    $habitacion = Habitacion::query()->firstOrFail();

    $response = $this->postJson(route('reservas.crear'), [
        'nombre_cliente' => 'Cliente Stripe Fallo',
        'telefono_cliente' => '+505 8888 1234',
        'email_cliente' => 'stripe-fallo@ejemplo.com',
        'tipo_reserva' => TipoReserva::HABITACION->value,
        'habitacion_id' => $habitacion->id,
        'fecha_check_in' => now()->addDays(30)->format('Y-m-d'),
        'fecha_check_out' => now()->addDays(32)->format('Y-m-d'),
        'adultos' => 2,
        'tipo_pago_reserva' => TipoPagoReserva::ABONO_50->value,
        'canal_pago_reserva' => 'stripe',
    ]);

    $response->assertStatus(502)
        ->assertJsonPath('error', 'stripe_api_error')
        ->assertJsonPath('message', 'No se pudo conectar con Stripe. No se creo la reserva.');

    $this->assertDatabaseMissing('reservas', ['email_cliente' => 'stripe-fallo@ejemplo.com']);
    $this->assertDatabaseCount('cuentas', 0);
    $this->assertDatabaseCount('pago_transacciones', 0);
});

test('prepara el pago de la reserva publica sin persistir la reserva', function (): void {
    Http::fake([
        'https://api.stripe.com/v1/customers*' => Http::response(['id' => 'cus_test_456'], 200),
        'https://api.stripe.com/v1/payment_intents' => Http::response([
            'id' => 'pi_test_456',
            'client_secret' => 'pi_test_456_secret',
            'status' => 'requires_payment_method',
        ], 200),
    ]);

    $habitacion = Habitacion::query()->firstOrFail();

    $response = $this->postJson(route('reservas.crear'), [
        'nombre_cliente' => 'Cliente Stripe Ok',
        'telefono_cliente' => '+505 8888 5678',
        'email_cliente' => 'stripe-ok@ejemplo.com',
        'tipo_reserva' => TipoReserva::HABITACION->value,
        'habitacion_id' => $habitacion->id,
        'fecha_check_in' => now()->addDays(35)->format('Y-m-d'),
        'fecha_check_out' => now()->addDays(37)->format('Y-m-d'),
        'adultos' => 2,
        'tipo_pago_reserva' => TipoPagoReserva::ABONO_50->value,
        'canal_pago_reserva' => 'stripe',
    ]);

    $response->assertOk()
        ->assertJsonPath('requiere_pago_stripe', true)
        ->assertJsonPath('reserva', null)
        ->assertJsonPath('stripe_pago.payment_intent_id', 'pi_test_456')
        ->assertJsonPath('stripe_pago.client_secret', 'pi_test_456_secret')
        ->assertJsonPath('stripe_pago.publishable_key', 'pk_test_123')
        ->assertJsonPath('stripe_pago.moneda', 'NIO');

    $this->assertDatabaseMissing('reservas', ['email_cliente' => 'stripe-ok@ejemplo.com']);
    $this->assertDatabaseCount('cuentas', 0);
    $this->assertDatabaseHas('pago_transacciones', [
        'referencia_pasarela' => 'pi_test_456',
        'estado' => EstadoTransaccionPago::Pendiente->value,
        'reserva_id' => null,
        'cuenta_id' => null,
    ]);
});

test('crea la reserva solo al finalizar un pago aprobado en Stripe', function (): void {
    config(['tesoreria.habilitado' => true]);
    DB::table('configuracion_reservas')->where('id', 1)->update(['anticipo_porcentaje' => 10]);
    Http::fake(function (ClientRequest $request) {
        if (str_contains($request->url(), '/customers')) {
            return Http::response(['id' => 'cus_test_789'], 200);
        }

        if ($request->method() === 'GET' && str_contains($request->url(), '/payment_intents/pi_test_789')) {
            return Http::response([
                'id' => 'pi_test_789',
                'status' => 'succeeded',
                'amount_received' => 1000,
                'currency' => 'nio',
            ], 200);
        }

        return Http::response([
            'id' => 'pi_test_789',
            'client_secret' => 'pi_test_789_secret',
            'status' => 'requires_payment_method',
        ], 200);
    });

    $habitacion = Habitacion::query()->firstOrFail();

    $payload = [
        'nombre_cliente' => 'Cliente Pago Exitoso',
        'telefono_cliente' => '+505 8888 9012',
        'email_cliente' => 'stripe-exitoso@ejemplo.com',
        'tipo_reserva' => TipoReserva::HABITACION->value,
        'habitacion_id' => $habitacion->id,
        'fecha_check_in' => now()->addDays(40)->format('Y-m-d'),
        'fecha_check_out' => now()->addDays(42)->format('Y-m-d'),
        'adultos' => 2,
        'tipo_pago_reserva' => TipoPagoReserva::ABONO_50->value,
        'canal_pago_reserva' => 'stripe',
    ];

    $persona = Persona::create([
        'primer_nombre' => 'Cliente Pago Exitoso',
        'tipo_persona' => 'natural',
        'telefono' => '+505 8888 9012',
        'direccion' => 'Estelí',
    ]);
    $usuario = User::factory()->create([
        'name' => 'Cliente Pago Exitoso', 'email' => 'stripe-exitoso@ejemplo.com', 'persona_id' => $persona->id,
    ]);
    $this->actingAs($usuario);
    app(ResolverClienteDeCuenta::class)->ejecutar($usuario);

    $beneficio = PromocionBeneficio::create([
        'codigo' => 'TEST-ANTICIPO-25', 'nombre' => 'Anticipo de prueba',
        'tipo' => TipoBeneficioCliente::AnticipoReducido,
        'valor' => 25, 'es_porcentaje' => true, 'activo' => true,
    ]);
    $this->getJson(route('reservas.beneficios-anticipo'))
        ->assertOk()->assertJsonPath('porcentaje_base', 10)
        ->assertJsonPath('beneficios.0.id', $beneficio->id);
    $payload['beneficio_anticipo_id'] = $beneficio->id;
    $this->postJson(route('reservas.crear'), $payload)
        ->assertOk()
        ->assertJsonPath('requiere_pago_stripe', true)
        ->assertJsonPath('reserva', null);

    $this->assertDatabaseMissing('reservas', ['email_cliente' => 'stripe-exitoso@ejemplo.com']);

    $transaccion = PagoTransaccion::query()
        ->where('referencia_pasarela', 'pi_test_789')->firstOrFail();
    $totalCotizado = $transaccion->request_payload['cotizacion']['total'];
    $montoEsperado = (int) round($totalCotizado * 25);
    Http::assertSent(fn (ClientRequest $request): bool => str_ends_with($request->url(), '/payment_intents')
        && (int) $request['amount'] === $montoEsperado);

    DB::table('configuracion_reservas')->where('id', 1)->update(['anticipo_porcentaje' => 40]);

    $finalizar = $this->postJson(route('pagos.stripe.reservas.finalizar'), [
        'payment_intent_id' => 'pi_test_789',
    ]);

    $finalizar->assertOk()
        ->assertJsonPath('reserva.estado', EstadoReserva::CONFIRMADA->value);

    $reserva = Reserva::query()->where('email_cliente', 'stripe-exitoso@ejemplo.com')->firstOrFail();

    expect($reserva->estado)->toBe(EstadoReserva::CONFIRMADA)
        ->and($reserva->tipo_pago)->toBe(TipoPagoReserva::ABONO_50)
        ->and((float) $reserva->porcentaje_anticipo)->toBe(25.0)
        ->and($reserva->beneficio_anticipo_aplicado['id'])->toBe($beneficio->id)
        ->and((float) $reserva->total_pagado)->toBeGreaterThan(0.0)
        ->and($reserva->cuentas)->not->toBeEmpty();

    $this->assertDatabaseHas('pago_transacciones', [
        'reserva_id' => $reserva->id,
        'referencia_pasarela' => 'pi_test_789',
    ]);
});

test('no crea la reserva si el pago no esta aprobado', function (): void {
    Http::fake(function (ClientRequest $request) {
        if (str_contains($request->url(), '/customers')) {
            return Http::response(['id' => 'cus_test_000'], 200);
        }

        if ($request->method() === 'GET' && str_contains($request->url(), '/payment_intents/pi_test_000')) {
            return Http::response([
                'id' => 'pi_test_000',
                'status' => 'requires_payment_method',
            ], 200);
        }

        return Http::response([
            'id' => 'pi_test_000',
            'client_secret' => 'pi_test_000_secret',
            'status' => 'requires_payment_method',
        ], 200);
    });

    $habitacion = Habitacion::query()->firstOrFail();

    $this->postJson(route('reservas.crear'), [
        'nombre_cliente' => 'Cliente Pago Pendiente',
        'telefono_cliente' => '+505 8888 3456',
        'email_cliente' => 'stripe-pendiente@ejemplo.com',
        'tipo_reserva' => TipoReserva::HABITACION->value,
        'habitacion_id' => $habitacion->id,
        'fecha_check_in' => now()->addDays(45)->format('Y-m-d'),
        'fecha_check_out' => now()->addDays(47)->format('Y-m-d'),
        'adultos' => 2,
        'tipo_pago_reserva' => TipoPagoReserva::ABONO_50->value,
        'canal_pago_reserva' => 'stripe',
    ])->assertOk();

    $this->postJson(route('pagos.stripe.reservas.finalizar'), [
        'payment_intent_id' => 'pi_test_000',
    ])->assertStatus(422);

    $this->assertDatabaseMissing('reservas', ['email_cliente' => 'stripe-pendiente@ejemplo.com']);
    $this->assertDatabaseHas('pago_transacciones', [
        'referencia_pasarela' => 'pi_test_000',
        'reserva_id' => null,
    ]);
});

test('el anticipo de servicio usa el porcentaje que eligió el cliente', function (): void {
    Http::fake([
        'https://api.stripe.com/v1/customers*' => Http::response(['id' => 'cus_servicio'], 200),
        'https://api.stripe.com/v1/payment_intents' => Http::response([
            'id' => 'pi_servicio_beneficio', 'client_secret' => 'secret_test', 'status' => 'requires_payment_method',
        ], 200),
    ]);

    $persona = Persona::create([
        'primer_nombre' => 'Ana', 'tipo_persona' => 'natural', 'telefono' => '88889999', 'direccion' => 'Estelí',
    ]);
    $usuario = User::factory()->create(['persona_id' => $persona->id]);
    $this->actingAs($usuario);
    app(ResolverClienteDeCuenta::class)->ejecutar($usuario);
    $servicio = Servicio::create([
        'codigo' => 'SRV-BEN', 'nombre' => 'Servicio de prueba', 'estado' => 1, 'web' => true,
    ]);
    $servicio->precios()->create([
        'moneda_id' => Moneda::where('codigo', 'NIO')->value('id'),
        'precio' => 300, 'fecha_inicio' => now()->toDateString(), 'estado' => 1,
    ]);
    $beneficio = PromocionBeneficio::create([
        'codigo' => 'BEN-SRV', 'nombre' => 'Anticipo de servicio',
        'tipo' => TipoBeneficioCliente::AnticipoReducido,
        'valor' => 20, 'es_porcentaje' => true, 'activo' => true,
    ]);

    $this->postJson(route('servicios.reservas.crear'), [
        'servicio_id' => $servicio->id, 'nombre_cliente' => 'Ana Pérez',
        'telefono_cliente' => '88889999', 'email_cliente' => $usuario->email,
        'fecha_check_in' => now()->addDays(5)->toDateString(), 'hora_reserva' => '13:00', 'adultos' => 2,
        'tipo_pago_reserva' => 'abono_50', 'beneficio_anticipo_id' => $beneficio->id,
    ])->assertOk()->assertJsonPath('requiere_pago_stripe', true);

    $transaccion = PagoTransaccion::where('referencia_pasarela', 'pi_servicio_beneficio')->firstOrFail();
    expect($transaccion->request_payload['beneficio_anticipo']['id'])->toBe($beneficio->id)
        ->and((float) $transaccion->monto)->toBe(round($transaccion->request_payload['cotizacion']['total'] * 0.2, 2));
});

test('el administrador puede guardar el anticipo base desde el panel', function (): void {
    $this->actingAs(User::factory()->create(['is_admin' => true]));
    Filament::setCurrentPanel(Filament::getPanel('admin'));

    Livewire::test(ConfiguracionAnticipos::class)
        ->set('porcentaje', '27.50')->call('guardar')->assertHasNoErrors();

    expect(TipoPagoReserva::porcentajeAnticipoBase())->toBe(27.5);
});

test('abre la promoción familiar con sesión y beneficios vigentes', function (): void {
    $persona = Persona::create([
        'primer_nombre' => 'Ana', 'tipo_persona' => 'natural', 'telefono' => '88889999', 'direccion' => 'Estelí',
    ]);
    $usuario = User::factory()->create(['persona_id' => $persona->id]);
    $this->actingAs($usuario);
    app(ResolverClienteDeCuenta::class)->ejecutar($usuario);

    $habitacion = Habitacion::query()->firstOrFail();
    $promocion = Promocion::create([
        'codigo' => 'PROM-FAMILIAR', 'nombre' => 'Escapada familiar', 'web' => true, 'estado' => 1,
        'precio_paquete' => 5900, 'fecha_inicio' => now()->subDay()->toDateString(), 'fecha_fin' => now()->addMonth()->toDateString(),
    ]);
    $promocion->items()->create(['item_type' => Habitacion::class, 'item_id' => $habitacion->id]);
    PromocionBeneficio::create([
        'promocion_id' => $promocion->id, 'codigo' => 'FAMILIAR-ANTICIPO', 'nombre' => 'Anticipo familiar',
        'tipo' => TipoBeneficioCliente::AnticipoReducido,
        'valor' => 20, 'es_porcentaje' => true, 'activo' => true,
    ]);

    $this->get(route('promociones.reservar', [
        'promocion' => 'PROM-FAMILIAR', 'adultos' => 2, 'ninos' => 0,
    ]))->assertOk()->assertInertia(fn ($pagina) => $pagina
        ->component('promociones/ReservarPromocion')
        ->where('promocion.codigo', 'PROM-FAMILIAR')
        ->where('opciones.0.recurso_id', $habitacion->id)
        ->where('puede_coordinar_pago_hotel', false)
        ->has('politicas_pago', 1));

    $consulta = ['mes' => now()->format('Y-m'), 'adultos' => 2, 'promocion' => 'PROM-FAMILIAR'];
    $this->getJson(route('reservas.calendario-recursos', $consulta + ['opcion' => 'habitacion:'.$habitacion->id]))
        ->assertOk()->assertJsonStructure(['dias_agotados']);
    $this->getJson(route('reservas.calendario-recursos', $consulta + ['opcion' => 'habitacion:999999']))
        ->assertNotFound();
});

test('la promoción mixta valida y guarda la estancia y las citas juntas', function (): void {
    Event::fake([ReservaCreada::class]);

    $habitacion = Habitacion::query()->firstOrFail();
    $mesa = Espacio::create([
        'codigo' => 'MESA-MIXTA', 'nombre' => 'Mesa incluida', 'estado' => 1,
        'tipo' => TipoEspacio::MESA,
        'capacidad_personas' => 4, 'web' => true, 'reservable' => true,
    ]);
    $servicio = Servicio::create([
        'codigo' => 'SERV-MIXTO', 'nombre' => 'Servicio incluido', 'estado' => 1, 'web' => true,
    ]);
    $servicio->precios()->create([
        'moneda_id' => Moneda::where('codigo', 'NIO')->value('id'),
        'precio' => 300, 'fecha_inicio' => now()->toDateString(), 'estado' => 1,
    ]);
    $recursoServicio = app(ReservaRepositorioInterface::class)
        ->resolverRecurso(TipoReserva::SERVICIO, $servicio->id);
    $recursoServicio->update(['duracion_minutos' => 90, 'control_disponibilidad' => ControlDisponibilidad::HORARIO]);

    $promocion = Promocion::create([
        'codigo' => 'PAQUETE-MIXTO', 'nombre' => 'Paquete mixto', 'web' => true, 'estado' => 1,
        'precio_paquete' => 5000, 'noches_incluidas' => 2, 'fecha_inicio' => now()->toDateString(),
        'fecha_fin' => now()->addMonth()->toDateString(),
    ]);
    foreach ([$habitacion, $mesa, $servicio] as $modelo) {
        $promocion->items()->create(['item_type' => $modelo::class, 'item_id' => $modelo->id]);
    }

    $entrada = now()->addDays(7)->toDateString();
    $salida = now()->addDays(9)->toDateString();
    $cita = now()->addDays(8)->toDateString();
    $calendario = ['mes' => substr($cita, 0, 7), 'entrada' => $entrada, 'salida' => $salida, 'personas' => 2];
    $urlAgenda = fn (string $recurso): string => route('promociones.agenda', [
        'promocion' => $promocion->codigo, 'recurso' => $recurso, ...$calendario,
    ]);
    $claveMesa = 'espacio:'.$mesa->id;
    $claveServicio = 'servicio:'.$servicio->id;
    $horasMesa = $this->getJson($urlAgenda($claveMesa))->assertOk()->json('horarios.'.$cita);
    $horasServicio = $this->getJson($urlAgenda($claveServicio))->assertOk()->json('horarios.'.$cita);
    expect(array_column($horasMesa, 'hora'))->toContain('12:00')
        ->and(array_column($horasServicio, 'hora'))->toContain('09:00', '12:00');

    $datos = [
        'opcion' => 'habitacion:'.$habitacion->id, 'nombre_cliente' => 'Ana Pérez',
        'telefono_cliente' => '88889999', 'email_cliente' => 'reserva-mixta@example.test',
        'fecha_check_in' => $entrada, 'fecha_check_out' => $salida, 'hora_reserva' => '13:00',
        'adultos' => 2, 'duracion_horas' => 1, 'tipo_pago_reserva' => 'pago_total',
    ];
    $ruta = route('promociones.reservar.store', $promocion->codigo);
    $this->postJson($ruta, $datos)->assertUnprocessable();
    $this->postJson($ruta, $datos + ['agenda' => [
        ['recurso' => $claveMesa, 'fecha' => $cita, 'hora' => '12:00'],
        ['recurso' => $claveServicio, 'fecha' => $cita, 'hora' => '12:00'],
    ]])->assertUnprocessable();
    $this->assertDatabaseMissing('reservas', ['email_cliente' => $datos['email_cliente']]);

    $respuesta = $this->postJson($ruta, $datos + ['agenda' => [
        ['recurso' => $claveMesa, 'fecha' => $cita, 'hora' => '12:00'],
        ['recurso' => $claveServicio, 'fecha' => $cita, 'hora' => '09:00'],
    ]])->assertCreated();

    $reserva = Reserva::findOrFail($respuesta->json('reserva_id'));
    expect($reserva->detalles()->count())->toBe(3);
    $detalleServicio = $reserva->detalles()->where('reservable_id', $recursoServicio->id)->firstOrFail();
    $detalleMesa = $reserva->detalles()->where('reservable_id', $mesa->refresh()->reservable_id)->firstOrFail();
    expect($detalleServicio->fecha_inicio->format('Y-m-d H:i'))->toBe($cita.' 09:00')
        ->and($detalleServicio->fecha_fin->format('H:i'))->toBe('10:30')
        ->and($detalleMesa->fecha_inicio->format('Y-m-d H:i'))->toBe($cita.' 12:00')
        ->and($detalleMesa->fecha_fin->format('H:i'))->toBe('13:00');

    $this->get($respuesta->json('url_detalle'))->assertOk()->assertInertia(fn ($pagina) => $pagina
        ->component('portal/ReservaDetalle')
        ->where('reserva.agenda_promocion.0.inicio', '09:00')
        ->where('reserva.agenda_promocion.1.inicio', '12:00'));

    $horasRestantes = $this->getJson($urlAgenda($claveMesa))->assertOk()->json('horarios.'.$cita);
    expect(array_column($horasRestantes, 'hora'))->not->toContain('12:00');
});
