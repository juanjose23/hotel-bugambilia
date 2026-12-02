<?php

declare(strict_types=1);
use App\Enums\Cuentas\EstadoCuenta;
use App\Enums\Cuentas\EstadoPago;
use App\Enums\Cuentas\MetodoPago;
use App\Enums\Cuentas\TipoCuenta;
use App\Enums\Facturacion\EstadoFactura;
use App\Enums\Reservas\ControlDisponibilidad;
use App\Enums\Reservas\EstadoReserva;
use App\Enums\Reservas\TipoRecursoReservable;
use App\Enums\Reservas\TipoReserva;
use App\Enums\Shared\EstadoGeneral;
use App\Interactors\Clientes\GestionarSolicitudesPortal;
use App\Interactors\Clientes\ObtenerCatalogoServiciosEstancia;
use App\Interactors\Clientes\ObtenerDetalleReservaPortal;
use App\Interactors\Clientes\ObtenerReservasCliente;
use App\Interactors\Clientes\RegistrarValoracionEstancia;
use App\Interactors\Clientes\SolicitarServicioEstancia;
use App\Interactors\Cuentas\Gestion\AbrirCuenta;
use App\Interactors\Reservas\Gestion\CrearReserva;
use App\Repository\Models\Catalogos\Catalogo;
use App\Repository\Models\Catalogos\CatalogoTipo;
use App\Repository\Models\Clientes\Cliente;
use App\Repository\Models\Clientes\SolicitudPortal;
use App\Repository\Models\Cuentas\Cuenta;
use App\Repository\Models\Cuentas\CuentaDetalle;
use App\Repository\Models\Cuentas\PagoCuenta;
use App\Repository\Models\Facturacion\Factura;
use App\Repository\Models\Facturacion\FacturaSerie;
use App\Repository\Models\Habitaciones\Habitacion;
use App\Repository\Models\Monedas\Moneda;
use App\Repository\Models\Reservas\RecursoReservable;
use App\Repository\Models\Reservas\Reserva;
use App\Repository\Models\Reservas\ReservaDetalle;
use App\Repository\Models\Servicios\Servicio;
use App\Repository\Models\Shared\Precio;
use App\Repository\Models\User;
use App\Repository\Persistencia\Monedas\TasaCambioPersistencia;
use App\Repository\Persistencia\Usuarios\PersonaPersistencia;
use App\Repository\Queries\Clientes\ObtenerReservasPortalClienteQuery;
use App\Repository\Queries\Reservas\DisponibilidadRecursoQuery;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Permission;

function reservaPortalFlujo(User $user): Reserva
{
    $moneda = Moneda::query()->where('codigo', 'NIO')->first() ?? Moneda::create(['codigo' => 'NIO', 'nombre' => 'Córdoba', 'simbolo' => 'C$', 'es_predeterminada' => true]);

    return Reserva::create(['codigo_reserva' => 'PORTAL-'.Str::random(12), 'tipo_reserva' => TipoReserva::HABITACION,
        'estado' => EstadoReserva::CONFIRMADA, 'nombre_cliente' => $user->name, 'email_cliente' => $user->email,
        'moneda_id' => $moneda->id, 'habitacion_id' => Habitacion::factory()->create()->id,
        'fecha_check_in' => today()->addDays(2), 'fecha_check_out' => today()->addDays(5), 'adultos' => 2, 'ninos' => 0,
        'total' => 300, 'total_pagado' => 0, 'saldo' => 300]);
}
function servicioPortalFlujo(Reserva $reserva): Servicio
{
    $s = Servicio::create(['nombre' => 'Servicio portal', 'codigo' => 'SP-'.Str::random(8), 'estado' => 1]);
    Precio::create(['priceable_type' => Servicio::class, 'priceable_id' => $s->id, 'moneda_id' => $reserva->moneda_id,
        'precio' => 25, 'fecha_inicio' => today()->subDay(), 'estado' => EstadoGeneral::Activo]);

    return $s;
}

test('el detalle exige propietario verificado o codigo y rechaza ids anonimos', function (): void {
    $dueno = User::factory()->create();
    $ajeno = User::factory()->create();
    $reserva = reservaPortalFlujo($dueno);
    $detalle = app(ObtenerDetalleReservaPortal::class);
    expect(fn () => $detalle->ejecutar($reserva->id))->toThrow(DomainException::class);
    expect(fn () => $detalle->ejecutar($reserva->id, $ajeno))->toThrow(DomainException::class);
    expect(fn () => $detalle->ejecutar($reserva->id, codigo: 'incorrecto'))->toThrow(DomainException::class);
    expect($detalle->ejecutar($reserva->id, $dueno)['id'])->toBe($reserva->id);
    expect($detalle->ejecutar($reserva->id, codigo: $reserva->codigo_reserva)['id'])->toBe($reserva->id);
    $dueno->update(['email_verified_at' => null]);
    expect(fn () => $detalle->ejecutar($reserva->id, $dueno->refresh()))->toThrow(DomainException::class);
    $this->get(route('portal.reservas.show', $reserva->id))->assertNotFound();
});

test('solicitar servicio ajeno no crea solicitudes ni cargos', function (): void {
    $reserva = reservaPortalFlujo(User::factory()->create());
    $s = servicioPortalFlujo($reserva);
    $ajeno = User::factory()->create();
    $this->actingAs($ajeno)->postJson(route('portal.reservas.servicios.store', $reserva->id), ['servicio_id' => $s->id, 'cantidad' => 1])->assertStatus(422);
    expect(SolicitudPortal::count())->toBe(0)->and(CuentaDetalle::count())->toBe(0);
});

test('servicio se atiende y cobra una sola vez con permisos y solicitud idempotente', function (): void {
    $dueno = User::factory()->create();
    $reserva = reservaPortalFlujo($dueno);
    $s = servicioPortalFlujo($reserva);
    $datos = ['servicio_id' => $s->id, 'cantidad' => 2.0, 'clave' => (string) Str::uuid()];
    $solicitar = app(SolicitarServicioEstancia::class);
    $r = $solicitar->ejecutar($reserva->id, $datos, $dueno);
    expect($solicitar->ejecutar($reserva->id, $datos, $dueno)['id'])->toBe($r['id']);
    expect(CuentaDetalle::count())->toBe(0)->and(SolicitudPortal::count())->toBe(1);
    $gestionar = app(GestionarSolicitudesPortal::class);
    expect(fn () => $gestionar->transicionar($r['id'], 'aceptada', $dueno, false))->toThrow(DomainException::class);
    expect(fn () => $gestionar->transicionar($r['id'], 'completada', $dueno, true))->toThrow(DomainException::class);
    $operador = User::factory()->create();
    $operador->givePermissionTo(Permission::findOrCreate('Update:Servicio', 'web'));
    $gestionar->transicionar($r['id'], 'aceptada', $operador, false);
    $gestionar->transicionar($r['id'], 'en_atencion', $operador, false);
    $gestionar->transicionar($r['id'], 'completada', $operador, false);
    $gestionar->transicionar($r['id'], 'completada', $operador, false);
    expect(CuentaDetalle::count())->toBe(1)->and((float) Cuenta::sole()->subtotal)->toBe(50.0)->and((float) Cuenta::sole()->saldo)->toBe(57.5);
    $this->actingAs($dueno)->get(route('portal.reservas.show', $reserva->id))->assertOk()
        ->assertInertia(fn ($page) => $page->where('reserva.cuentas.0.saldo', 57.5)->where('reserva.solicitudes.0.estado', 'completada'));
});

test('tarifa vencida se rechaza y no se inventa un servicio gratuito', function (): void {
    $dueno = User::factory()->create();
    $reserva = reservaPortalFlujo($dueno);
    $s = servicioPortalFlujo($reserva);
    $s->precios()->update(['fecha_fin' => today()->subDay()]);
    expect(fn () => app(SolicitarServicioEstancia::class)->ejecutar($reserva->id, ['servicio_id' => $s->id, 'cantidad' => 1.0], $dueno))->toThrow(DomainException::class);
    expect(SolicitudPortal::count())->toBe(0);
});

test('cancelar solicitud impide atencion y otro cliente no puede cancelarla', function (): void {
    $dueno = User::factory()->create();
    $reserva = reservaPortalFlujo($dueno);
    $s = servicioPortalFlujo($reserva);
    $r = app(SolicitarServicioEstancia::class)->ejecutar($reserva->id, ['servicio_id' => $s->id, 'cantidad' => 1.0], $dueno);
    $g = app(GestionarSolicitudesPortal::class);
    expect(fn () => $g->transicionar($r['id'], 'cancelada', User::factory()->create(), true))->toThrow(DomainException::class);
    $g->transicionar($r['id'], 'cancelada', $dueno, true);
    expect(SolicitudPortal::sole()->estado)->toBe('cancelada');
    expect(CuentaDetalle::count())->toBe(0);
});

test('documentos solo se descargan por el titular y las cuentas conservan sus monedas', function (): void {
    $dueno = User::factory()->create();
    $reserva = reservaPortalFlujo($dueno);
    $otraMoneda = Moneda::query()->where('codigo', 'USD')->first() ?? Moneda::create(['codigo' => 'USD', 'nombre' => 'Dólar', 'simbolo' => '$', 'es_predeterminada' => false]);
    $cuentas = [];
    foreach ([$reserva->moneda_id, $otraMoneda->id] as $indice => $monedaId) {
        $cuentas[] = Cuenta::create(['reserva_id' => $reserva->id, 'numero_cuenta' => 'CUENTA-PORTAL-'.$indice,
            'tipo_cuenta' => TipoCuenta::ESTANCIA, 'estado' => EstadoCuenta::ABIERTA,
            'abierta_at' => now(), 'moneda_id' => $monedaId, 'subtotal' => 100, 'total' => 100, 'total_pagado' => 25, 'saldo' => 75]);
    }
    $pago = PagoCuenta::create(['cuenta_id' => $cuentas[1]->id, 'moneda_id' => $otraMoneda->id,
        'forma_pago' => MetodoPago::EFECTIVO, 'estado' => EstadoPago::APLICADO, 'monto' => 25]);
    Storage::fake('local');
    Storage::fake('public');
    $serie = FacturaSerie::create(['codigo' => 'PORTAL-TEST', 'nombre' => 'Serie prueba portal']);
    $factura = Factura::create(['factura_serie_id' => $serie->id, 'numero_correlativo' => 1, 'moneda_base_id' => $reserva->moneda_id, 'fecha_emision' => now(), 'cuenta_id' => $cuentas[1]->id, 'moneda_id' => $otraMoneda->id, 'numero' => 'FAC-PORTAL-1', 'estado' => EstadoFactura::Emitida]);
    $this->actingAs(User::factory()->create())->get(route('portal.recibos', $pago->id))->assertNotFound();
    $this->get(route('portal.facturas', $factura->id))->assertNotFound();
    $this->actingAs($dueno)->get(route('portal.recibos', $pago->id))->assertOk()->assertHeader('content-type', 'application/pdf');
    $this->get(route('portal.facturas', $factura->id))->assertOk()->assertHeader('content-type', 'application/pdf');
    expect(Storage::disk('public')->allFiles())->toBe([]);
    $detalle = app(ObtenerDetalleReservaPortal::class)->ejecutar($reserva->id, $dueno);
    expect($detalle['cuentas'])->toHaveCount(2)
        ->and($detalle['cuentas'][0]['moneda']['codigo'])->toBe('NIO')
        ->and($detalle['cuentas'][1]['moneda']['codigo'])->toBe('USD')
        ->and($detalle['cuentas'][1]['pagos'][0]['estado_label'])->toBe('Aplicado');
});

test('cambio de reserva exige propuesta y consentimiento antes de aplicar fechas y tarifa', function (): void {
    $dueno = User::factory()->create();
    $moneda = Moneda::query()->where('es_predeterminada', true)->firstOrFail();
    $habitacion = Habitacion::factory()->create();
    $recurso = RecursoReservable::create(['nombre' => 'Habitación cambios',
        'tipo' => TipoRecursoReservable::HABITACION, 'control_disponibilidad' => ControlDisponibilidad::FECHAS, 'capacidad' => 4]);
    $habitacion->update(['reservable_id' => $recurso->id]);
    Precio::create(['priceable_type' => Habitacion::class, 'priceable_id' => $habitacion->id, 'moneda_id' => $moneda->id,
        'tipo_precio' => 'base', 'precio' => 100, 'fecha_inicio' => today()->subDay(), 'estado' => EstadoGeneral::Activo]);
    $reserva = app(CrearReserva::class)->ejecutar(['tipo_reserva' => 'habitacion', 'nombre_cliente' => $dueno->name,
        'email_cliente' => $dueno->email, 'habitacion_id' => $habitacion->id, 'moneda_id' => $moneda->id,
        'fecha_check_in' => today()->addDays(4)->toDateString(), 'fecha_check_out' => today()->addDays(6)->toDateString(), 'adultos' => 2, 'ninos' => 0]);
    $reserva->update(['estado' => EstadoReserva::CONFIRMADA]);
    $g = app(GestionarSolicitudesPortal::class);
    $s = $g->solicitarCambio($reserva->id, ['fecha_check_in' => today()->addDays(5)->toDateString(), 'fecha_check_out' => today()->addDays(8)->toDateString(),
        'habitacion_id' => $habitacion->id, 'adultos' => 2, 'ninos' => 0], $dueno);
    expect(fn () => $g->transicionar($s->id, 'completada', $dueno, true))->toThrow(DomainException::class);
    $operador = User::factory()->create();
    $operador->givePermissionTo(Permission::findOrCreate('Update:Reserva', 'web'));
    $g->transicionar($s->id, 'propuesta', $operador, false);
    expect($reserva->refresh()->fecha_check_out?->toDateString())->toBe(today()->addDays(6)->toDateString());
    $propuesta = SolicitudPortal::findOrFail($s->id);
    $datos = $propuesta->datos;
    $datos['vence'] = now()->subMinute()->toIso8601String();
    $propuesta->update(['datos' => $datos]);
    expect(fn () => $g->transicionar($s->id, 'completada', $dueno, true))->toThrow(DomainException::class);
    $g->transicionar($s->id, 'propuesta', $operador, false);
    $habitacion->precios()->update(['precio' => 120]);
    expect(fn () => $g->transicionar($s->id, 'completada', $dueno, true))->toThrow(DomainException::class);
    $g->transicionar($s->id, 'propuesta', $operador, false);
    $otra = reservaPortalFlujo(User::factory()->create());
    $bloqueo = ReservaDetalle::create(['reserva_id' => $otra->id, 'reservable_id' => $recurso->id,
        'fecha_inicio' => today()->addDays(6), 'fecha_fin' => today()->addDays(7)]);
    expect(fn () => $g->transicionar($s->id, 'completada', $dueno, true))->toThrow(DomainException::class);
    expect($reserva->refresh()->fecha_check_out?->toDateString())->toBe(today()->addDays(6)->toDateString());
    $bloqueo->delete();
    $g->transicionar($s->id, 'completada', $dueno, true);
    expect($reserva->refresh()->fecha_check_out?->toDateString())->toBe(today()->addDays(8)->toDateString());
    expect(SolicitudPortal::findOrFail($s->id)->estado)->toBe('completada');
});

test('programacion bloquea horarios del servicio para otras solicitudes y reservas', function (): void {
    $dueno = User::factory()->create();
    $reserva = reservaPortalFlujo($dueno);
    $servicio = servicioPortalFlujo($reserva);
    $recurso = RecursoReservable::create(['nombre' => 'Servicio agendado',
        'tipo' => TipoRecursoReservable::SERVICIO, 'control_disponibilidad' => ControlDisponibilidad::HORARIO, 'duracion_minutos' => 60]);
    $servicio->update(['reservable_id' => $recurso->id]);
    $operador = User::factory()->create();
    $operador->givePermissionTo(Permission::findOrCreate('Update:Servicio', 'web'));
    $solicitar = app(SolicitarServicioEstancia::class);
    $g = app(GestionarSolicitudesPortal::class);
    $uno = $solicitar->ejecutar($reserva->id, ['servicio_id' => $servicio->id, 'cantidad' => 1.0], $dueno);
    $dos = $solicitar->ejecutar($reserva->id, ['servicio_id' => $servicio->id, 'cantidad' => 1.0], $dueno);
    $hora = today()->addDays(3)->setTime(10, 0);
    $g->transicionar($uno['id'], 'aceptada', $operador, false);
    $g->transicionar($uno['id'], 'programada', $operador, false, ['programada_para' => $hora->toDateTimeString()]);
    $g->transicionar($dos['id'], 'aceptada', $operador, false);
    expect(fn () => $g->transicionar($dos['id'], 'programada', $operador, false, ['programada_para' => $hora->toDateTimeString()]))->toThrow(DomainException::class);
    $query = app(DisponibilidadRecursoQuery::class);
    expect($query->existeConflicto($recurso->id, $hora, $hora->copy()->addHour()))->toBeTrue();
    $g->transicionar($uno['id'], 'rechazada', $operador, false, ['respuesta' => 'El huésped solicita otra hora.']);
    expect($query->existeConflicto($recurso->id, $hora, $hora->copy()->addHour()))->toBeFalse();
});

test('cotiza servicios en la moneda de la reserva y rechaza conversiones sin tasa', function (): void {
    $dueno = User::factory()->create();
    $reserva = reservaPortalFlujo($dueno);
    $s = servicioPortalFlujo($reserva);
    $usd = Moneda::firstOrCreate(['codigo' => 'USD'], ['nombre' => 'Dólar', 'simbolo' => '$']);
    $s->precios()->update(['moneda_id' => $usd->id, 'precio' => 10]);
    $solicitar = app(SolicitarServicioEstancia::class);
    expect(fn () => $solicitar->ejecutar($reserva->id, ['servicio_id' => $s->id, 'cantidad' => 2.0], $dueno))->toThrow(DomainException::class);
    app(TasaCambioPersistencia::class)->registrar($usd->id, $reserva->moneda_id, today()->toDateString(), '36.5000');
    $r = $solicitar->ejecutar($reserva->id, ['servicio_id' => $s->id, 'cantidad' => 2.0], $dueno);
    $datos = SolicitudPortal::findOrFail($r['id'])->datos;
    expect($datos['precio_unitario'])->toBe(365)->and($datos['total'])->toBe(730)->and($datos['precio_origen'])->toBe(10);
    $catalogo = app(ObtenerCatalogoServiciosEstancia::class)->ejecutar($reserva->moneda_id);
    expect(collect($catalogo)->firstWhere('id', $s->id)['precio'])->toBe(365.0);
});

test('el perfil conserva apellidos al editar identificacion y exige tipo documental', function (): void {
    $user = User::factory()->create();
    $persona = app(PersonaPersistencia::class)->crearConIdentidad([
        'primer_nombre' => $user->name, 'primer_apellido' => 'Ríos', 'segundo_apellido' => 'Martínez', 'tipo_persona' => 'natural']);
    $user->update(['persona_id' => $persona->id]);
    $this->actingAs($user)->post(route('portal.perfil.update'), ['nombre' => $user->name, 'email' => $user->email, 'identificacion' => 'P123456'])
        ->assertSessionHasErrors('tipo_identificacion');
    $this->post(route('portal.perfil.update'), ['nombre' => $user->name, 'email' => $user->email, 'identificacion' => 'P123456', 'tipo_identificacion' => 'pasaporte'])
        ->assertSessionHasNoErrors();
    expect($persona->refresh()->personaNatural?->primer_apellido)->toBe('Ríos')
        ->and($persona->personaNatural?->segundo_apellido)->toBe('Martínez');
    $this->get(route('portal.perfil'))->assertOk()->assertInertia(fn ($page) => $page->where('cliente.identificacion', 'P123456')->where('cliente.tipo_identificacion', 'pasaporte'));
});

test('cancelacion publica el importe y la penalizacion sin prometer un reembolso terminado', function (): void {
    $dueno = User::factory()->create();
    $reserva = reservaPortalFlujo($dueno);
    $reserva->update(['estado' => EstadoReserva::CANCELADA]);
    $reserva->crearEntradaBitacora('cancelacion', ['monto_reembolso' => 80, 'politica' => ['monto_penalizacion' => 20],
        'reembolsos_pendientes_administracion' => [['monto' => 80]]]);
    $detalle = app(ObtenerDetalleReservaPortal::class)->ejecutar($reserva->id, $dueno);
    expect($detalle['devolucion_cancelacion']['importe'])->toBe(80.0)
        ->and($detalle['devolucion_cancelacion']['penalizacion'])->toBe(20.0)
        ->and($detalle['devolucion_cancelacion']['estado'])->toContain('pendiente');
});

test('los listados no exponen codigos mediante correos sin verificar ni busquedas anonimas por email', function (): void {
    $dueno = User::factory()->create(['email_verified_at' => null]);
    $reserva = reservaPortalFlujo($dueno);
    $this->actingAs($dueno)->get(route('portal.reservas.index'))->assertOk()
        ->assertInertia(fn ($page) => $page->has('reservas_activas', 0)->has('historial_reservas', 0));
    expect(app(ObtenerReservasCliente::class)->ejecutar())->toBe([]);
    expect(app(ObtenerReservasPortalClienteQuery::class)->ejecutar(null, null))->toBeEmpty();
    Auth::logout();
    expect(app(ObtenerReservasCliente::class)->ejecutar($dueno->email))->toBe([]);
    expect(app(ObtenerReservasCliente::class)->ejecutar($reserva->codigo_reserva))->toHaveCount(1);
    expect(fn () => app(RegistrarValoracionEstancia::class)->ejecutar($reserva->id, 5, user: $dueno))->toThrow(DomainException::class);
});

test('mis documentos filtra cuentas por cliente incluso sin reserva y rechaza documentos ajenos', function (): void {
    $dueno = User::factory()->create();
    $ajeno = User::factory()->create();
    $persona = app(PersonaPersistencia::class)->crearConIdentidad(['primer_nombre' => $dueno->name, 'tipo_persona' => 'natural']);
    $tipo = CatalogoTipo::firstOrCreate(['codigo' => 'TIPO-CLIENTE'], ['nombre' => 'Tipo cliente', 'estado' => EstadoGeneral::Activo]);
    $catalogo = Catalogo::firstOrCreate(['codigo' => 'REGULAR'], ['catalogo_tipo_id' => $tipo->id, 'nombre' => 'Regular', 'estado' => EstadoGeneral::Activo]);
    $cliente = Cliente::create(['persona_id' => $persona->id, 'catalogo_id' => $catalogo->id, 'estado' => 1]);
    $dueno->update(['persona_id' => $persona->id]);
    $cuenta = app(AbrirCuenta::class)->ejecutar(TipoCuenta::RESTAURANTE_DIRECTO, cliente: $cliente, usuarioId: $dueno->id);
    $pago = PagoCuenta::create(['cuenta_id' => $cuenta->id, 'moneda_id' => $cuenta->moneda_id,
        'forma_pago' => MetodoPago::EFECTIVO, 'estado' => EstadoPago::APLICADO, 'monto' => 25]);
    $this->actingAs($dueno)->get(route('portal.documentos'))->assertOk()->assertInertia(fn ($page) => $page->component('portal/Documentos')->has('cuentas', 1));
    $this->get(route('portal.recibos', $pago->id))->assertOk()->assertHeader('content-type', 'application/pdf');
    $this->actingAs($ajeno)->get(route('portal.documentos'))->assertOk()->assertInertia(fn ($page) => $page->has('cuentas', 0));
    $this->get(route('portal.recibos', $pago->id))->assertNotFound();
});

test('identificacion ya registrada se informa como validacion sin error de base de datos', function (): void {
    app(PersonaPersistencia::class)->crearConIdentidad([
        'primer_nombre' => 'Otra persona', 'tipo_persona' => 'natural', 'tipo_identificacion' => 'pasaporte', 'numero_identificacion' => 'PAS-DUPLICADO']);
    $user = User::factory()->create();
    $this->actingAs($user)->post(route('portal.perfil.update'), ['nombre' => $user->name, 'email' => $user->email, 'identificacion' => 'PAS-DUPLICADO', 'tipo_identificacion' => 'pasaporte'])
        ->assertSessionHasErrors('identificacion');
});

test('propuesta multimoneda conserva habitaciones adicionales con tarifas convertidas', function (): void {
    $dueno = User::factory()->create();
    $base = Moneda::query()->where('es_predeterminada', true)->firstOrFail();
    $usd = Moneda::firstOrCreate(['codigo' => 'USD'], ['nombre' => 'Dólar', 'simbolo' => '$']);
    app(TasaCambioPersistencia::class)->registrar($usd->id, $base->id, today()->toDateString(), '36.5000');
    $habitaciones = [];
    foreach ([100, 50] as $precio) {
        $recurso = RecursoReservable::create(['nombre' => 'Habitación múltiple '.$precio,
            'tipo' => TipoRecursoReservable::HABITACION, 'control_disponibilidad' => ControlDisponibilidad::FECHAS, 'capacidad' => 4]);
        $hab = Habitacion::factory()->create(['reservable_id' => $recurso->id]);
        Precio::create(['priceable_type' => Habitacion::class, 'priceable_id' => $hab->id, 'moneda_id' => $base->id,
            'tipo_precio' => 'base', 'precio' => $precio, 'fecha_inicio' => today()->subDay(), 'estado' => EstadoGeneral::Activo]);
        $habitaciones[] = $hab;
    }
    $reserva = app(CrearReserva::class)->ejecutar(['tipo_reserva' => 'habitacion', 'nombre_cliente' => $dueno->name,
        'email_cliente' => $dueno->email, 'habitacion_id' => $habitaciones[0]->id, 'moneda_id' => $usd->id,
        'fecha_check_in' => today()->addDays(4)->toDateString(), 'fecha_check_out' => today()->addDays(6)->toDateString(), 'adultos' => 2, 'ninos' => 0], [], [], [['habitacion_id' => $habitaciones[1]->id]]);
    $reserva->update(['estado' => EstadoReserva::CONFIRMADA]);
    $g = app(GestionarSolicitudesPortal::class);
    $solicitud = $g->solicitarCambio($reserva->id, ['fecha_check_in' => today()->addDays(4)->toDateString(), 'fecha_check_out' => today()->addDays(7)->toDateString(), 'habitacion_id' => $habitaciones[0]->id, 'adultos' => 2, 'ninos' => 0], $dueno);
    $operador = User::factory()->create();
    $operador->givePermissionTo(Permission::findOrCreate('Update:Reserva', 'web'));
    $g->transicionar($solicitud->id, 'propuesta', $operador, false);
    $g->transicionar($solicitud->id, 'completada', $dueno, true);
    expect($reserva->detalles()->count())->toBe(2);
    $extra = $reserva->detalles()->where('reservable_id', $habitaciones[1]->reservable_id)->firstOrFail();
    expect((float) $extra->precio_unitario)->toBe(1.37);
    expect((float) $reserva->refresh()->total)->toBeLessThan(20);
});
