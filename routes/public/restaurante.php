<?php

declare(strict_types=1);

use App\Http\Controllers\Restaurante\ConsultarMesasDisponiblesController;
use App\Http\Controllers\Restaurante\CrearReservaMesaPublicaController;
use App\Http\Controllers\Restaurante\PedidoRestaurantePortalController;
use App\Http\Controllers\Restaurante\RestauranteController;
use App\Http\Controllers\Restaurante\RestauranteReservarController;
use App\Http\Middleware\MostrarAccesoReserva;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Restaurante Bugambilias
|--------------------------------------------------------------------------
*/
Route::get('/restaurante', RestauranteController::class)->name('restaurante');
Route::get('/restaurante/reservar', RestauranteReservarController::class)->middleware(MostrarAccesoReserva::class.':mesa')->name('restaurante.reservar');
Route::get('/restaurante/mesas-disponibles', ConsultarMesasDisponiblesController::class)->name('restaurante.mesas-disponibles');
Route::post('/restaurante/reservar-mesa', CrearReservaMesaPublicaController::class)->middleware(['auth', 'throttle:12,1'])->name('restaurante.reservar-mesa');

Route::middleware('auth')->group(function (): void {
    Route::get('/restaurante/pedir', [PedidoRestaurantePortalController::class, 'create'])->name('restaurante.pedir');
    Route::post('/restaurante/pedir', [PedidoRestaurantePortalController::class, 'store'])
        ->middleware('throttle:6,1')->name('restaurante.pedir.store');
});
