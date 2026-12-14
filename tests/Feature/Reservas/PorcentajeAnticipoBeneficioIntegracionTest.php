<?php

declare(strict_types=1);

use App\Enums\Promociones\TipoBeneficioCliente;
use App\Enums\Reservas\TipoReserva;
use App\Interactors\Reservas\Gestion\CrearReserva;
use App\Repository\Models\Catalogos\Catalogo;
use App\Repository\Models\Clientes\Cliente;
use App\Repository\Models\Habitaciones\Habitacion;
use App\Repository\Models\Personas\Persona;
use App\Repository\Models\Personas\PersonaNatural;
use App\Repository\Models\Promociones\PromocionBeneficio;
use Database\Seeders\Configuracion\CatalogoSeeder;
use Database\Seeders\Configuracion\CatalogoTipoSeeder;
use Database\Seeders\Configuracion\MonedaSeeder;
use Database\Seeders\Configuracion\PaisSeeder;
use Database\Seeders\Configuracion\UbicacionSeeder;
use Database\Seeders\EspacioSeeder;
use Database\Seeders\HabitacionSeeder;
use Database\Seeders\ServicioSeeder;
use Database\Seeders\TasaCambioSeeder;
use Illuminate\Support\Carbon;

beforeEach(function (): void {
    $this->travelTo(Carbon::parse('2026-11-01 08:00:00'));
    $this->seed([
        PaisSeeder::class,
        MonedaSeeder::class,
        CatalogoTipoSeeder::class,
        CatalogoSeeder::class,
        UbicacionSeeder::class,
        TasaCambioSeeder::class,
        HabitacionSeeder::class,
        ServicioSeeder::class,
        EspacioSeeder::class,
    ]);
});

function crearClienteCorporativoConAnticipo(float $porcentaje): Cliente
{
    $corporativo = Catalogo::query()->where('codigo', 'CLI_CORPORATIVO')->firstOrFail();

    $persona = Persona::query()->create([
        'primer_nombre' => 'Empresa',
        'tipo_persona' => 'natural',
    ]);
    PersonaNatural::query()->create([
        'persona_id' => $persona->id,
        'primer_apellido' => 'Corporativa',
    ]);

    $cliente = Cliente::query()->create([
        'persona_id' => $persona->id,
        'catalogo_id' => $corporativo->id,
        'estado' => 1,
    ]);

    PromocionBeneficio::query()->create([
        'codigo' => 'BEN-TEST-ANTICIPO-'.(int) $porcentaje,
        'nombre' => 'Anticipo corporativo',
        'segmento_cliente_id' => $corporativo->id,
        'tipo' => TipoBeneficioCliente::AnticipoReducido,
        'valor' => $porcentaje,
        'es_porcentaje' => true,
        'activo' => true,
        'fecha_inicio' => now()->subDay()->toDateString(),
        'fecha_fin' => now()->addYear()->toDateString(),
    ]);

    return $cliente;
}

test('crear reserva persiste el porcentaje de anticipo por beneficio del cliente', function (): void {
    $cliente = crearClienteCorporativoConAnticipo(20.0);
    $habitacion = Habitacion::query()->firstOrFail();

    $reserva = app(CrearReserva::class)->ejecutar([
        'nombre_cliente' => 'Cliente Corporativo',
        'cliente_id' => $cliente->id,
        'tipo_reserva' => TipoReserva::HABITACION->value,
        'habitacion_id' => $habitacion->id,
        'fecha_check_in' => '2026-11-10',
        'fecha_check_out' => '2026-11-11',
        'adultos' => 1,
    ]);

    expect((float) $reserva->porcentaje_anticipo)->toBe(20.0);
});

test('crear reserva sin beneficio conserva el porcentaje de anticipo base', function (): void {
    $habitacion = Habitacion::query()->firstOrFail();

    $reserva = app(CrearReserva::class)->ejecutar([
        'nombre_cliente' => 'Cliente Sin Beneficio',
        'tipo_reserva' => TipoReserva::HABITACION->value,
        'habitacion_id' => $habitacion->id,
        'fecha_check_in' => '2026-11-10',
        'fecha_check_out' => '2026-11-11',
        'adultos' => 1,
    ]);

    expect((float) $reserva->porcentaje_anticipo)->toBe(50.0);
});
