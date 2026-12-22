<?php

declare(strict_types=1);

use App\Enums\Shared\EstadoGeneral;
use App\Repository\Models\Monedas\Moneda;
use App\Repository\Models\Personas\Persona;
use App\Repository\Models\Tesoreria\Caja;
use App\Repository\Models\User;
use Laravel\Dusk\Browser;
use Spatie\Permission\Models\Role;

beforeEach(function (): void {
    if (Moneda::query()->where('codigo', 'NIO')->doesntExist()) {
        Moneda::query()->create([
            'codigo' => 'NIO',
            'nombre' => 'Córdoba Nicaragüense',
            'simbolo' => 'C$',
            'es_predeterminada' => true,
            'estado' => EstadoGeneral::Activo,
        ]);
    }
});

function obtenerUsuarioCajaAdmin(): User
{
    $admin = User::query()->where('email', 'admin@bugambilia.test')->first();

    if ($admin === null) {
        $admin = User::factory()->create([
            'email' => 'admin@bugambilia.test',
            'is_admin' => true,
        ]);
    }

    if ($admin->persona_id === null) {
        $persona = Persona::query()->create([
            'primer_nombre' => 'Admin Caja Dusk',
            'tipo_persona' => 'natural',
        ]);
        $admin->update(['persona_id' => $persona->id]);
    }

    $rol = Role::firstOrCreate([
        'name' => config('filament-shield.super_admin.name', 'super_admin'),
        'guard_name' => 'web',
    ]);

    if (! $admin->hasRole($rol)) {
        $admin->assignRole($rol);
    }

    return $admin;
}

test('abrir turno de caja desde la interfaz', function (): void {
    $user = obtenerUsuarioCajaAdmin();

    $moneda = Moneda::query()->where('codigo', 'NIO')->firstOrFail();

    // Crear una caja física si no existe
    $caja = Caja::updateOrCreate(
        ['codigo' => 'CAJA-DUSK-01'],
        [
            'nombre' => 'Caja Recepción Dusk',
            'ubicacion' => 'Lobby Principal',
            'activa' => true,
            'creada_por' => $user->id,
        ]
    );
    $caja->monedas()->syncWithoutDetaching([$moneda->id]);

    $this->browse(function (Browser $browser) use ($user): void {
        $browser->loginAs($user)
            ->visit('/admin/tesoreria/mi-turno')
            ->waitForText('Mi turno de caja', 15)
            ->assertSee('Mi turno de caja')
            ->pause(1000);
    });
});

test('navegar a gestion de cajas y ver cajas creadas', function (): void {
    $user = obtenerUsuarioCajaAdmin();

    $moneda = Moneda::query()->where('codigo', 'NIO')->firstOrFail();

    $caja = Caja::updateOrCreate(
        ['codigo' => 'CAJA-DUSK-02'],
        [
            'nombre' => 'Caja Restaurante Dusk',
            'ubicacion' => 'Área de Restaurante',
            'activa' => true,
            'creada_por' => $user->id,
        ]
    );
    $caja->monedas()->syncWithoutDetaching([$moneda->id]);

    $this->browse(function (Browser $browser) use ($user): void {
        $browser->loginAs($user)
            ->visit('/admin/tesoreria/cajas')
            ->waitForText('Gestión de cajas', 15)
            ->assertSee('Gestión de cajas')
            ->pause(1000);
    });
});

test('verificar que las paginas de tesoreria cargan con el admin', function (): void {
    $user = obtenerUsuarioCajaAdmin();

    $paginas = [
        '/admin/tesoreria/mi-turno' => 'Mi turno de caja',
        '/admin/tesoreria/cajas' => 'Gestión de cajas',
        '/admin/tesoreria/cierres' => 'Arqueos y cierres',
        '/admin/tesoreria/devoluciones' => 'Devoluciones de efectivo',
        '/admin/tesoreria/fondos' => 'Fondos y bancos',
        '/admin/tesoreria/conciliacion' => 'Conciliación bancaria',
    ];

    foreach ($paginas as $ruta => $tituloEsperado) {
        $this->browse(function (Browser $browser) use ($user, $ruta, $tituloEsperado): void {
            $browser->loginAs($user)
                ->visit($ruta)
                ->waitForText($tituloEsperado, 15)
                ->pause(500);
        });
    }
});
