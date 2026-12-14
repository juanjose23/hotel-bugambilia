<?php

declare(strict_types=1);

use App\Http\Controllers\Publico\ConsultarAgendaPromocionController;
use App\Http\Controllers\Publico\PromocionPublicoController;
use App\Http\Controllers\Publico\ReservarPromocionController;
use App\Http\Middleware\MostrarAccesoReserva;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Promociones & Ofertas Especiales
|--------------------------------------------------------------------------
*/
Route::get('/promociones', [PromocionPublicoController::class, 'index'])->name('promociones');

Route::get('/promociones/{promocion}', [PromocionPublicoController::class, 'show'])
    ->where('promocion', '[A-Za-z0-9][A-Za-z0-9_-]*')->name('promociones.detalle');

Route::get('/promociones/{promocion}/reservar', [ReservarPromocionController::class, 'show'])
    ->where('promocion', '[A-Za-z0-9][A-Za-z0-9_-]*')->middleware(MostrarAccesoReserva::class.':promoción')->name('promociones.reservar');
Route::post('/promociones/{promocion}/reservar', [ReservarPromocionController::class, 'store'])
    ->where('promocion', '[A-Za-z0-9][A-Za-z0-9_-]*')->middleware(['auth', 'throttle:12,1'])->name('promociones.reservar.store');

Route::get('/promociones/{promocion}/agenda', ConsultarAgendaPromocionController::class)
    ->middleware(['auth', 'throttle:60,1'])->name('promociones.agenda');
