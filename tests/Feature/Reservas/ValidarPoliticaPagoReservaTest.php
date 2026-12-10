<?php

declare(strict_types=1);

use App\BusinessLogic\Reservas\Validaciones\ValidarPoliticaPagoReserva;
use App\Enums\Reservas\EstadoReserva;
use App\Enums\Reservas\TipoPagoReserva;
use App\Enums\Reservas\TipoReserva;
use App\Repository\Models\Reservas\Reserva;

test('validar politica pago exige 50 por ciento si tipo pago es ABONO_50', function (): void {
    $reserva = Reserva::query()->create([
        'codigo_reserva' => 'RES-TEST-POL-01',
        'nombre_cliente' => 'Cliente Politica',
        'tipo_reserva' => TipoReserva::HABITACION,
        'fecha_check_in' => now(),
        'fecha_check_out' => now()->addDays(2),
        'estado' => EstadoReserva::PENDIENTE,
        'subtotal' => 200.00,
        'total' => 200.00,
        'tipo_pago' => TipoPagoReserva::ABONO_50,
        'total_pagado' => 40.00, // Menos del 50% (100.00)
    ]);

    $validator = new ValidarPoliticaPagoReserva;

    expect(fn () => $validator->validarMontoParaConfirmacion($reserva))
        ->toThrow(DomainException::class);
});

test('validar politica pago aprueba confirmacion cuando el abono cumple o supera el 50 por ciento', function (): void {
    $reserva = Reserva::query()->create([
        'codigo_reserva' => 'RES-TEST-POL-02',
        'nombre_cliente' => 'Cliente Politica 2',
        'tipo_reserva' => TipoReserva::HABITACION,
        'fecha_check_in' => now(),
        'fecha_check_out' => now()->addDays(2),
        'estado' => EstadoReserva::PENDIENTE,
        'subtotal' => 200.00,
        'total' => 200.00,
        'tipo_pago' => TipoPagoReserva::ABONO_50,
        'total_pagado' => 100.00, // Exactamente 50%
    ]);

    $validator = new ValidarPoliticaPagoReserva;
    $validator->validarMontoParaConfirmacion($reserva);

    expect(true)->toBeTrue();
});

test('validar politica pago respeta el porcentaje de anticipo por beneficio', function (): void {
    $reserva = Reserva::query()->create([
        'codigo_reserva' => 'RES-TEST-POL-03',
        'nombre_cliente' => 'Cliente Beneficio',
        'tipo_reserva' => TipoReserva::HABITACION,
        'fecha_check_in' => now(),
        'fecha_check_out' => now()->addDays(2),
        'estado' => EstadoReserva::PENDIENTE,
        'subtotal' => 200.00,
        'total' => 200.00,
        'tipo_pago' => TipoPagoReserva::ABONO_50,
        'porcentaje_anticipo' => 20.00,
        'total_pagado' => 40.00, // Cumple el 20% por beneficio (no el 50% de la póliza)
        'saldo' => 160.00,
    ]);

    $validator = new ValidarPoliticaPagoReserva;
    $validator->validarMontoParaConfirmacion($reserva);

    expect($validator->obtenerMontoFaltantePolitica($reserva))->toBe(160.00);
});

test('validar politica pago rechaza abono por debajo del porcentaje de beneficio', function (): void {
    $reserva = Reserva::query()->create([
        'codigo_reserva' => 'RES-TEST-POL-04',
        'nombre_cliente' => 'Cliente Beneficio 2',
        'tipo_reserva' => TipoReserva::HABITACION,
        'fecha_check_in' => now(),
        'fecha_check_out' => now()->addDays(2),
        'estado' => EstadoReserva::PENDIENTE,
        'subtotal' => 200.00,
        'total' => 200.00,
        'tipo_pago' => TipoPagoReserva::ABONO_50,
        'porcentaje_anticipo' => 20.00,
        'total_pagado' => 30.00, // Menos del 20% (40.00)
    ]);

    $validator = new ValidarPoliticaPagoReserva;

    expect(fn () => $validator->validarMontoParaConfirmacion($reserva))
        ->toThrow(DomainException::class);
});
