<?php

declare(strict_types=1);

use App\Enums\HabitacionesEspacios\EstadoEspacio;
use App\Enums\HabitacionesEspacios\TipoEspacio;
use App\Repository\Models\Espacios\Espacio;
use App\Repository\Models\Habitaciones\Habitacion;
use App\Repository\Models\Reservas\Reserva;
use App\Repository\Models\User;
use Database\Seeders\Colaboradores\ColaboradorBaseSeeder;
use Database\Seeders\Configuracion\CatalogoSeeder;
use Database\Seeders\Configuracion\CatalogoTipoSeeder;
use Database\Seeders\Configuracion\MonedaSeeder;
use Database\Seeders\Configuracion\PaisSeeder;
use Database\Seeders\Configuracion\UbicacionSeeder;
use Database\Seeders\EspacioSeeder;
use Database\Seeders\HabitacionSeeder;
use Database\Seeders\TasaCambioSeeder;

test('la ruta publica /espacios carga correctamente y lista solo espacios activos con web igual a true', function () {
    $this->seed([
        PaisSeeder::class,
        MonedaSeeder::class,
        CatalogoTipoSeeder::class,
        CatalogoSeeder::class,
        TasaCambioSeeder::class,
        ColaboradorBaseSeeder::class,
        UbicacionSeeder::class,
        EspacioSeeder::class,
    ]);

    // Crear un espacio oculto en la web
    Espacio::create([
        'codigo' => 'ESP-OCULTO',
        'nombre' => 'Bodega Oculta',
        'tipo' => TipoEspacio::OTRO->value,
        'estado' => EstadoEspacio::Disponible->value,
        'capacidad_personas' => 2,
        'web' => false,
        'reservable' => false,
    ]);

    $response = $this->get(route('espacios'));

    $response->assertOk()
        ->assertInertia(fn ($page) => $page
            ->component('espacios/Espacios', false)
            ->has('espacios')
            ->where('espacios', function ($espacios) {
                $nombres = collect($espacios)->pluck('nombre')->toArray();

                return ! in_array('Bodega Oculta', $nombres) && count($espacios) > 0;
            })
        );
});

test('se puede guardar acompañantes en una reserva de habitacion', function () {
    $this->seed([
        PaisSeeder::class,
        MonedaSeeder::class,
        CatalogoTipoSeeder::class,
        CatalogoSeeder::class,
        UbicacionSeeder::class,
        TasaCambioSeeder::class,
        HabitacionSeeder::class,
    ]);

    $habitacion = Habitacion::query()->firstOrFail();

    $this->actingAs(User::factory()->create(['name' => 'Carlos Mendoza', 'email' => 'carlos@ejemplo.com']));

    $response = $this->post(route('reservas.crear'), [
        'nombre_cliente' => 'Carlos Mendoza',
        'telefono_cliente' => '+505 8888 1111',
        'email_cliente' => 'carlos@ejemplo.com',
        'tipo_reserva' => 'habitacion',
        'habitacion_id' => $habitacion->id,
        'fecha_check_in' => now()->addDays(5)->format('Y-m-d'),
        'fecha_check_out' => now()->addDays(9)->format('Y-m-d'),
        'adultos' => 2,
        'acompanantes' => [
            ['nombre' => 'Ana Mendoza', 'identificacion' => '001-020295-0002B', 'tipo' => 'adulto'],
        ],
        'total' => 350.00,
    ]);

    $response->assertRedirect();

    $this->assertDatabaseHas('reservas', [
        'nombre_cliente' => 'Carlos Mendoza',
        'email_cliente' => 'carlos@ejemplo.com',
    ]);

    $reserva = Reserva::where('email_cliente', 'carlos@ejemplo.com')->first();
    expect($reserva)->not->toBeNull()
        ->and($reserva?->acompanantes)->toBeArray()
        ->and($reserva?->acompanantes[0]['nombre'])->toBe('Ana Mendoza');
});

test('la ruta publica /espacios/{slug} carga el detalle del espacio con politicas y penalizaciones sin lazy loading violation', function () {
    $espacio = Espacio::query()->activosWeb()->whereNull('padre_id')->first();

    if (! $espacio) {
        $espacio = Espacio::create([
            'codigo' => 'ESP-GIMNASIO-TEST',
            'nombre' => 'Gimnasio Fitness Center',
            'slug' => 'gimnasio-fitness-center',
            'tipo' => TipoEspacio::GYM,
            'estado' => EstadoEspacio::Disponible,
            'capacidad_personas' => 30,
            'web' => true,
            'reservable' => true,
        ]);
    }

    $response = $this->get('/espacios/'.($espacio->slug ?? $espacio->codigo));

    $response->assertOk();
    $response->assertInertia(fn ($page) => $page
        ->component('espacios/EspacioDetalle', false)
        ->has('space')
    );
});
