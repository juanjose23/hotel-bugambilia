<?php

declare(strict_types=1);

use App\BusinessLogic\Reservas\Validaciones\ValidarDisponibilidadRecursoLote;
use App\Enums\Reservas\ControlDisponibilidad;
use App\Enums\Reservas\EstadoRecursoReservable;
use App\Enums\Reservas\TipoRecursoReservable;
use App\Enums\Reservas\TipoReserva;
use App\Interactors\Reservas\Gestion\CrearReserva;
use App\Interactors\Servicios\ObtenerAforoServicio;
use App\Interactors\Servicios\ValidarCupoServicio;
use App\Repository\Models\Reservas\RecursoReservable;
use App\Repository\Models\Servicios\Servicio;

function crearServicioReservableQA(int $capacidad, EstadoRecursoReservable $estadoRecurso = EstadoRecursoReservable::ACTIVO): Servicio
{
    $recurso = RecursoReservable::query()->create([
        'nombre' => 'Servicio QA '.Str::random(6),
        'tipo' => TipoRecursoReservable::SERVICIO,
        'control_disponibilidad' => ControlDisponibilidad::SIN_BLOQUEO,
        'capacidad' => $capacidad,
        'estado' => $estadoRecurso,
    ]);

    return Servicio::query()->create([
        'codigo' => 'QA-SRV-'.Str::random(6),
        'nombre' => 'Servicio QA',
        'estado' => 1,
        'reservable_id' => $recurso->id,
    ]);
}

test('permite reservar un servicio sin flota aunque supere el aforo base', function (): void {
    $servicio = Servicio::query()->create([
        'codigo' => 'QA-SIN-FLOTA',
        'nombre' => 'Servicio sin flota',
        'estado' => 1,
    ]);

    app(ValidarCupoServicio::class)->ejecutar((int) $servicio->id, 10);

    expect(app(ObtenerAforoServicio::class)->ejecutar((int) $servicio->id))->toBe(0);
});

test('rechaza una reserva de servicio con recurso publicado inactivo', function (): void {
    $servicio = crearServicioReservableQA(10, EstadoRecursoReservable::INACTIVO);

    expect(fn () => app(CrearReserva::class)->ejecutar([
        'nombre_cliente' => 'Cliente Admin QA',
        'tipo_reserva' => TipoReserva::SERVICIO->value,
        'servicio_id' => $servicio->id,
        'fecha_check_in' => now()->addDay()->toDateString(),
        'hora_reserva' => '10:00',
        'adultos' => 1,
    ]))->toThrow(DomainException::class);
});

test('rechaza una reserva de servicio por encima de la capacidad del recurso', function (): void {
    $servicio = crearServicioReservableQA(2);

    expect(fn () => app(CrearReserva::class)->ejecutar([
        'nombre_cliente' => 'Cliente Admin QA',
        'tipo_reserva' => TipoReserva::SERVICIO->value,
        'servicio_id' => $servicio->id,
        'fecha_check_in' => now()->addDay()->toDateString(),
        'hora_reserva' => '10:00',
        'adultos' => 5,
    ]))->toThrow(DomainException::class, 'cupo del servicio');
});

test('rechaza recursos adicionales con recurso reservable inactivo', function (): void {
    $servicio = crearServicioReservableQA(10, EstadoRecursoReservable::INACTIVO);

    expect(fn () => app(ValidarDisponibilidadRecursoLote::class)->ejecutar(
        [],
        [['servicio_id' => (int) $servicio->id, 'cantidad' => 1, 'precio' => 10.0]],
        [],
        new DateTimeImmutable('+1 day'),
        new DateTimeImmutable('+1 day +1 hour'),
    ))->toThrow(InvalidArgumentException::class);
});
