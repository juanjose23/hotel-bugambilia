<?php

declare(strict_types=1);

use App\Repository\Models\User;

it('requiere una cuenta al confirmar por la web', function (string $ruta): void {
    $this->postJson($ruta)->assertUnauthorized();
})->with([
    '/reservas',
    '/espacios/reservas',
    '/servicios/reservas',
    '/promociones/TEST/reservar',
    '/restaurante/reservar-mesa',
]);

it('conserva fechas y huéspedes al iniciar sesión desde una reserva', function (): void {
    $destino = '/habitaciones/suite-1/reservar?check_in=2027-04-10&check_out=2027-04-12&adultos=2&ninos=1';
    $usuario = User::factory()->create();

    $this->get(route('login', ['reserva' => $destino]))->assertOk()->assertSessionHas('url.intended', $destino);
    $this->post(route('login.post'), ['email' => $usuario->email, 'password' => 'password'])->assertRedirect($destino);
});

it('solo acepta destinos locales de reserva para el retorno de inicio de sesión', function (string $destino): void {
    $this->get(route('login', ['reserva' => $destino]))->assertOk()->assertSessionMissing('url.intended');
})->with([
    'https://otro.example/habitaciones/suite-1/reservar',
    '//otro.example/habitaciones/suite-1/reservar',
    '/contacto',
]);

it('precarga una consulta pública sin pedir una cuenta', function (): void {
    $this->get(route('contacto', ['asunto' => 'Solicitud de reserva', 'mensaje' => 'Dos huéspedes, del 10 al 12 de abril.']))
        ->assertOk()
        ->assertInertia(fn ($page) => $page
            ->component('contacto/Contacto')
            ->where('asuntoInicial', 'Solicitud de reserva')
            ->where('mensajeInicial', 'Dos huéspedes, del 10 al 12 de abril.'));
});

it('conserva adultos y niños en las opciones públicas de reserva', function (string $ruta): void {
    $seleccion = $ruta.'?adultos=2&ninos=1&check_in=2027-04-10';

    $this->get($seleccion)->assertOk()->assertInertia(fn ($page) => $page
        ->component('reservas/AccesoReserva')
        ->where('urlLogin', route('login', ['reserva' => $seleccion], false))
        ->where('urlSolicitud', fn (string $url): bool => str_contains(urldecode($url), 'Adultos: 2')
            && str_contains(urldecode($url), 'Niños: 1')
            && str_contains(urldecode($url), '2027-04-10')));
})->with([
    '/habitaciones/suite-1/reservar',
    '/promociones/OFERTA/reservar',
    '/servicios/piscina/reservar',
    '/restaurante/reservar',
]);
