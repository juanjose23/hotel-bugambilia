<?php

declare(strict_types=1);

use App\Enums\HabitacionesEspacios\EstadoEspacio;
use App\Enums\Reservas\EstadoReserva;
use App\Enums\Reservas\EstadoReservaDetalle;
use App\Enums\Reservas\TipoReserva;
use App\Repository\Models\Catalogos\Catalogo;
use App\Repository\Models\Habitaciones\Habitacion;
use App\Repository\Models\Reservas\Reserva;
use App\Repository\Persistencia\Reservas\ReservaRepositorioInterface;
use Database\Seeders\Configuracion\CatalogoSeeder;
use Database\Seeders\Configuracion\CatalogoTipoSeeder;
use Database\Seeders\Configuracion\UbicacionSeeder;

beforeEach(function (): void {
    $this->seed([
        CatalogoTipoSeeder::class,
        CatalogoSeeder::class,
        UbicacionSeeder::class,
    ]);
});

test('el listado web muestra habitaciones en estado ocupado agrupadas por categoria', function (): void {
    $categoria = Catalogo::factory()->create(['nombre' => 'Suite Ocupada Test']);

    Habitacion::factory()->create([
        'categoria_id' => $categoria->id,
        'estado' => EstadoEspacio::Ocupado,
    ]);

    $response = $this->get('/habitaciones');

    $response->assertOk()->assertInertia(fn ($page) => $page
        ->component('habitaciones/Habitaciones', false)
        ->has('rooms')
        ->where('rooms', fn ($rooms) => collect($rooms)->pluck('nombre')->contains('Suite Ocupada Test'))
    );
});

test('el detalle de una habitacion ocupada sigue accesible en la web', function (): void {
    $habitacion = Habitacion::factory()->create([
        'estado' => EstadoEspacio::Ocupado,
    ]);

    $response = $this->get("/habitaciones/{$habitacion->slug}");

    $response->assertOk();
});

test('el listado oculta la categoria sin disponibilidad para las fechas seleccionadas', function (): void {
    $categoria = Catalogo::factory()->create(['nombre' => 'Suite Sin Cupo Test']);

    $habitacion = Habitacion::factory()->create([
        'categoria_id' => $categoria->id,
        'estado' => EstadoEspacio::Ocupado,
    ]);

    crearOcupacionHabitacionListado($habitacion, '2030-03-10', '2030-03-15');

    $response = $this->get('/habitaciones?check_in=2030-03-11&check_out=2030-03-13');

    $response->assertOk()->assertInertia(fn ($page) => $page
        ->component('habitaciones/Habitaciones', false)
        ->where('rooms', fn ($rooms) => ! collect($rooms)->pluck('nombre')->contains('Suite Sin Cupo Test'))
    );
});

test('el listado muestra la categoria cuando hay cupo para las fechas seleccionadas', function (): void {
    $categoria = Catalogo::factory()->create(['nombre' => 'Suite Con Cupo Test']);

    Habitacion::factory()->count(2)->create([
        'categoria_id' => $categoria->id,
        'estado' => EstadoEspacio::Ocupado,
    ]);

    $response = $this->get('/habitaciones?check_in=2030-04-10&check_out=2030-04-12');

    $response->assertOk()->assertInertia(fn ($page) => $page
        ->component('habitaciones/Habitaciones', false)
        ->where('rooms', fn ($rooms) => collect($rooms)->pluck('nombre')->contains('Suite Con Cupo Test'))
    );
});

function crearOcupacionHabitacionListado(Habitacion $habitacion, string $checkIn, string $checkOut): void
{
    $recurso = app(ReservaRepositorioInterface::class)->resolverRecurso(TipoReserva::HABITACION, (int) $habitacion->id);

    $reserva = Reserva::query()->create([
        'codigo_reserva' => 'RES-LIS-'.str()->random(8),
        'nombre_cliente' => 'Cliente ocupado',
        'tipo_reserva' => TipoReserva::HABITACION,
        'habitacion_id' => $habitacion->id,
        'fecha_check_in' => $checkIn,
        'fecha_check_out' => $checkOut,
        'adultos' => 1,
        'estado' => EstadoReserva::CONFIRMADA,
        'total' => 100,
    ]);

    $reserva->detalles()->create([
        'reservable_id' => $recurso->id,
        'estado' => EstadoReservaDetalle::CONFIRMADO,
        'fecha_inicio' => $checkIn.' 00:00:00',
        'fecha_fin' => $checkOut.' 00:00:00',
        'cantidad' => 1,
        'precio_unitario' => 100,
        'subtotal' => 100,
    ]);
}
