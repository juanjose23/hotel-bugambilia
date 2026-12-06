<?php

declare(strict_types=1);

use App\Enums\HabitacionesEspacios\EstadoEspacio;
use App\Enums\HabitacionesEspacios\TipoEspacio;
use App\Enums\Shared\EstadoGeneral;
use App\Repository\Models\Catalogos\Catalogo;
use App\Repository\Models\Catalogos\CatalogoTipo;
use App\Repository\Models\Espacios\Espacio;
use App\Repository\Models\Monedas\Moneda;
use Inertia\Testing\AssertableInertia as Assert;

beforeEach(function (): void {
    Espacio::query()->updateOrCreate(['codigo' => 'REST-TEST-001'], ['nombre' => 'Restaurante', 'tipo' => TipoEspacio::RESTAURANTE, 'estado' => EstadoEspacio::Disponible, 'web' => true, 'reservable' => true]);
    if (Moneda::query()->where('codigo', 'NIO')->doesntExist()) {
        Moneda::query()->create([
            'codigo' => 'NIO',
            'nombre' => 'Córdoba Nicaragüense',
            'simbolo' => 'C$',
            'es_predeterminada' => true,
            'estado' => EstadoGeneral::Activo,
        ]);
    }

    $tipoCliente = CatalogoTipo::query()->firstOrCreate(
        ['codigo' => 'TIPO-CLIENTE'],
        ['nombre' => 'Tipo de Cliente', 'estado' => EstadoGeneral::Activo]
    );

    Catalogo::query()->firstOrCreate(
        ['codigo' => 'REGULAR'],
        [
            'catalogo_tipo_id' => $tipoCliente->id,
            'nombre' => 'Cliente Regular',
            'estado' => EstadoGeneral::Activo,
        ]
    );
});

test('la pagina publica de restaurante responde 200 y renderiza componente inertia cuando existe restaurante activo en web', function () {
    $restaurante = Espacio::query()->updateOrCreate(
        ['codigo' => 'REST-TEST-001'],
        [
            'nombre' => 'Restaurante Prueba Bugambilias',
            'descripcion' => 'Restaurante gourmet de alta cocina',
            'tipo' => TipoEspacio::RESTAURANTE,
            'capacidad_personas' => 50,
            'estado' => EstadoEspacio::Disponible,
            'web' => true,
            'reservable' => true,
            'meta_datos' => [
                'tipo_cocina' => 'Nicaragüense Gourmet',
                'tipo_servicio' => 'A la carta',
                'horario_desayuno' => '07:00 - 10:30 AM',
                'horario_almuerzo' => '12:00 - 03:30 PM',
                'horario_cena' => '06:00 - 10:00 PM',
            ],
        ]
    );

    $response = $this->get('/restaurante');

    $response->assertOk();
    $response->assertInertia(fn (Assert $page) => $page
        ->component('restaurante/Restaurante')
        ->has('restaurante')
        ->where('restaurante.nombre', 'Restaurante Prueba Bugambilias')
        ->where('restaurante.tipo_cocina', 'Nicaragüense Gourmet')
        ->where('restaurante_activo', true)
    );
});

test('la pagina publica de restaurante responde 404 cuando el restaurante tiene web=false', function () {
    Espacio::query()
        ->where('tipo', TipoEspacio::RESTAURANTE)
        ->update(['web' => false]);

    $response = $this->get('/restaurante');

    $response->assertNotFound();
});

test('consulta disponibilidad de mesas y horarios para una fecha', function () {
    $mesa = Espacio::firstOrCreate(
        ['codigo' => 'MESA-TEST-01'],
        [
            'nombre' => 'Mesa 1 Terraza',
            'tipo' => TipoEspacio::MESA,
            'capacidad_personas' => 4,
            'estado' => EstadoEspacio::Disponible,
            'web' => true,
            'reservable' => true,
        ]
    );

    $response = $this->getJson('/restaurante/mesas-disponibles?fecha='.date('Y-m-d').'&hora=13:00&comensales=2');

    $response->assertOk();
    $response->assertJsonStructure([
        'fecha',
        'hora',
        'duracion_horas',
        'comensales',
        'mesas_disponibles',
        'horarios_disponibles',
    ]);
});

test('crea una reservacion de mesa por turno horario exitosamente', function () {
    $mesa = Espacio::firstOrCreate(
        ['codigo' => 'MESA-TEST-02'],
        [
            'nombre' => 'Mesa VIP 2',
            'tipo' => TipoEspacio::MESA,
            'capacidad_personas' => 6,
            'estado' => EstadoEspacio::Disponible,
            'web' => true,
            'reservable' => true,
        ]
    );

    $fechaManana = date('Y-m-d', strtotime('+1 day'));

    $payload = [
        'nombre_cliente' => 'Fernando Castillo',
        'telefono_cliente' => '+505 8765 4321',
        'email_cliente' => 'fernando@ejemplo.com',
        'fecha' => $fechaManana,
        'hora' => '19:00',
        'duracion_horas' => 2,
        'adultos' => 4,
        'espacio_id' => $mesa->id,
        'notas' => 'Cena de aniversario',
    ];

    $response = $this->postJson('/restaurante/reservar-mesa', $payload);

    $response->assertStatus(201);
    $response->assertJson([
        'success' => true,
        'fecha' => $fechaManana,
        'hora' => '19:00',
    ]);
});
