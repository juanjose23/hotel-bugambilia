<?php

declare(strict_types=1);

use App\Filament\Resources\SolicitudesPublicas\SolicitudPublicaResource;
use App\Repository\Models\Servicios\Servicio;
use App\Repository\Models\Shared\SolicitudPublica;
use App\Repository\Models\User;
use Spatie\Permission\Models\Permission;

it('registra el contacto y avisa solo al personal con permiso', function (): void {
    $permiso = Permission::findOrCreate('ViewAny:Reserva', 'web');
    $recepcion = User::factory()->create(['is_admin' => true]);
    $recepcion->givePermissionTo($permiso);
    $otro = User::factory()->create(['is_admin' => true]);

    $this->from('/contacto')->post(route('contacto.store'), [
        'nombre' => 'Cliente de prueba',
        'email' => 'cliente@example.test',
        'telefono' => '12345678',
        'asunto' => 'Consulta general',
        'mensaje' => 'Mensaje de contacto de prueba',
    ])->assertRedirect('/contacto')->assertSessionHasNoErrors();

    $solicitud = SolicitudPublica::query()->sole();
    expect($solicitud->getAttribute('tipo'))->toBe('contacto')
        ->and(session('exito'))->toContain($solicitud->getAttribute('folio'))
        ->and($recepcion->notifications()->count())->toBe(1)
        ->and($otro->notifications()->count())->toBe(0);

    $this->actingAs($recepcion);
    expect(SolicitudPublicaResource::canViewAny())->toBeTrue()
        ->and(SolicitudPublicaResource::getEloquentQuery()->count())->toBe(1);
    $this->actingAs($otro);
    expect(SolicitudPublicaResource::canViewAny())->toBeFalse()
        ->and(SolicitudPublicaResource::getEloquentQuery()->count())->toBe(0);
});

it('registra la cotización con hora preferida de un servicio publicado', function (): void {
    $servicio = Servicio::query()->create(['nombre' => 'Consulta de prueba', 'codigo' => 'QA-SERV', 'estado' => 1, 'web' => true]);
    $datos = [
        'nombre' => 'Cliente de prueba',
        'email' => 'cliente@example.test',
        'telefono' => '12345678',
        'fecha_solicitada' => today()->addDay()->toDateString(),
        'hora_preferida' => '14:30',
        'personas' => 3,
    ];

    $this->from('/servicios')->post(route('servicios.cotizaciones.store', $servicio), $datos)
        ->assertRedirect('/servicios')->assertSessionHasNoErrors();
    $this->assertDatabaseHas('solicitudes_publicas', [
        'tipo' => 'cotizacion',
        'servicio_id' => $servicio->id,
        'hora_preferida' => '14:30:00',
        'personas' => 3,
    ]);

    $servicio->update(['web' => false]);
    $this->post(route('servicios.cotizaciones.store', $servicio), $datos)->assertSessionHasErrors('solicitud');
    $this->post(route('servicios.cotizaciones.store', $servicio), [...$datos, 'fecha_solicitada' => today()->subDay()->toDateString()])
        ->assertSessionHasErrors('fecha_solicitada');
    expect(SolicitudPublica::query()->count())->toBe(1);
});
