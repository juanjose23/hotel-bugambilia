<?php

declare(strict_types=1);

use App\Enums\Reservas\EstadoReserva;
use App\Enums\Reservas\TipoPagoReserva;
use App\Enums\Reservas\TipoReserva;
use App\Repository\Models\Habitaciones\Habitacion;
use App\Repository\Models\Reservas\Reserva;
use App\Repository\Models\User;
use Database\Seeders\Configuracion\CatalogoSeeder;
use Database\Seeders\Configuracion\CatalogoTipoSeeder;
use Database\Seeders\Configuracion\MonedaSeeder;
use Database\Seeders\Configuracion\PaisSeeder;
use Database\Seeders\Configuracion\UbicacionSeeder;
use Database\Seeders\HabitacionSeeder;
use Database\Seeders\TasaCambioSeeder;
use Illuminate\Support\Facades\Event;

test('FI-13 transferencia publica sin aprobacion no debe aplicar dinero ni confirmar reserva', function () {
    Event::fake();
    $this->seed([
        PaisSeeder::class,
        MonedaSeeder::class,
        CatalogoTipoSeeder::class,
        CatalogoSeeder::class,
        UbicacionSeeder::class,
        TasaCambioSeeder::class,
        HabitacionSeeder::class,
    ]);
    $habitacion = Habitacion::firstOrFail();
    $this->actingAs(User::factory()->create(['name' => 'Cliente Transferencia DEMO', 'email' => 'transferencia-auditoria@demo.local']));

    $this->postJson(route('reservas.crear'), [
        'nombre_cliente' => 'Cliente Transferencia DEMO', 'telefono_cliente' => '+505 8888 0000', 'email_cliente' => 'transferencia-auditoria@demo.local',
        'tipo_reserva' => TipoReserva::HABITACION->value, 'habitacion_id' => $habitacion->id,
        'fecha_check_in' => today()->addDays(45)->toDateString(), 'fecha_check_out' => today()->addDays(47)->toDateString(),
        'adultos' => 2, 'tipo_pago_reserva' => TipoPagoReserva::ABONO_50->value, 'canal_pago_reserva' => 'transferencia',
    ])->assertOk();
    $reserva = Reserva::where('email_cliente', 'transferencia-auditoria@demo.local')->firstOrFail();
    expect((float) $reserva->total_pagado)->toBe(0.0)->and($reserva->estado)->toBe(EstadoReserva::PENDIENTE);
});
