<?php

declare(strict_types=1);

use App\Http\Controllers\Clientes\PortalAccesoCodigoController;
use App\Http\Controllers\Clientes\PortalAcompanantesController;
use App\Http\Controllers\Clientes\PortalBeneficiosController;
use App\Http\Controllers\Clientes\PortalDashboardController;
use App\Http\Controllers\Clientes\PortalDocumentosController;
use App\Http\Controllers\Clientes\PortalDocumentosListadoController;
use App\Http\Controllers\Clientes\PortalPedidosController;
use App\Http\Controllers\Clientes\PortalPerfilController;
use App\Http\Controllers\Clientes\PortalPreordenMesaController;
use App\Http\Controllers\Clientes\PortalReservasController;
use App\Http\Controllers\Clientes\PortalServiciosEstanciaController;
use App\Http\Controllers\Clientes\PortalSolicitudesController;
use App\Http\Controllers\Clientes\PortalValoracionController;
use App\Http\Controllers\Tesoreria\ArchivosTesoreriaController;
use App\Http\Controllers\Tesoreria\ComprobanteClienteController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Portal del Huésped / Portal del Cliente
|--------------------------------------------------------------------------
*/

Route::prefix('portal')->name('portal.')->group(function (): void {
    // Acceso y autenticación directa mediante código de reserva
    Route::post('/acceso-codigo', PortalAccesoCodigoController::class)->name('acceso-codigo');

    // Rutas públicas/híbridas con soporte de código de reserva
    Route::get('/reservas', [PortalReservasController::class, 'index'])->name('reservas.index');
    Route::get('/reservas/{id}', [PortalReservasController::class, 'show'])->name('reservas.show');
    Route::post('/reservas/{id}/valoracion', [PortalValoracionController::class, 'store'])->name('reservas.valoracion.store');

    // Rutas protegidas bajo autenticación de cliente/huésped
    Route::middleware('auth')->group(function (): void {
        Route::get('/beneficios', PortalBeneficiosController::class)->name('beneficios');
        Route::get('/reservas/{id}/preorden', [PortalPreordenMesaController::class, 'edit'])->name('reservas.preorden');
        Route::put('/reservas/{id}/preorden', [PortalPreordenMesaController::class, 'update'])
            ->middleware('throttle:20,1')->name('reservas.preorden.update');

        Route::get('/documentos', PortalDocumentosListadoController::class)->name('documentos');
        Route::get('/recibos/{pago}', [PortalDocumentosController::class, 'recibo'])->name('recibos');
        Route::get('/', PortalDashboardController::class)->name('dashboard');
        Route::get('/pedidos', PortalPedidosController::class)->name('pedidos.index');

        Route::post('/reservas/{id}/cambios', [PortalSolicitudesController::class, 'store'])->name('reservas.cambios');
        Route::post('/solicitudes/{solicitud}', [PortalSolicitudesController::class, 'update'])->name('solicitudes.update');

        // Servicios adicionales de la estancia
        Route::get('/reservas/{id}/servicios', [PortalServiciosEstanciaController::class, 'create'])->name('reservas.servicios.create');
        Route::post('/reservas/{id}/servicios', [PortalServiciosEstanciaController::class, 'store'])->name('reservas.servicios.store');

        // Gestión de acompañantes para check-in
        Route::get('/reservas/{id}/acompanantes', [PortalAcompanantesController::class, 'create'])->name('reservas.acompanantes.create');
        Route::post('/reservas/{id}/acompanantes', [PortalAcompanantesController::class, 'store'])->name('reservas.acompanantes.store');

        // Perfil y preferencias
        Route::get('/perfil', [PortalPerfilController::class, 'edit'])->name('perfil');
        Route::post('/perfil', [PortalPerfilController::class, 'update'])->name('perfil.update');
    });
});

Route::middleware('auth')->group(function (): void {
    Route::get('/portal/cuentas/{cuenta}/comprobantes', [ComprobanteClienteController::class, 'index'])->name('portal.comprobantes');
    Route::post('/portal/cuentas/{cuenta}/comprobantes', [ComprobanteClienteController::class, 'store'])->middleware('throttle:12,1')->name('portal.comprobantes.store');
    Route::get('/tesoreria/archivo/{tipo}/{id}', [ArchivosTesoreriaController::class, 'archivo'])->name('tesoreria.archivo');
    Route::get('/tesoreria/auditoria.csv', [ArchivosTesoreriaController::class, 'auditoria'])->name('tesoreria.auditoria');
});
