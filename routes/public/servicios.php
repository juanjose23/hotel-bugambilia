<?php

declare(strict_types=1);

use App\Http\Controllers\Publico\SolicitudPublicaController;
use App\Http\Controllers\Reservas\ReservaController;
use App\Http\Controllers\Servicios\ServicioController;
use App\Http\Middleware\MostrarAccesoReserva;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Servicios & Experiencias
|--------------------------------------------------------------------------
*/
Route::get('/servicios', [ServicioController::class, 'index'])->name('servicios');
Route::get('/servicios/{slug}', [ServicioController::class, 'show'])->name('servicio-detalle');

Route::get('/servicios/{slug}/reservar', [ServicioController::class, 'mostrarReserva'])->middleware(MostrarAccesoReserva::class.':servicio')->name('servicios.reservar');
Route::post('/servicios/reservas', [ReservaController::class, 'crear'])->middleware('auth')->name('servicios.reservas.crear');

Route::post('/servicios/{servicio}/cotizaciones', [SolicitudPublicaController::class, 'cotizacion'])->middleware('throttle:5,1')->name('servicios.cotizaciones.store');
