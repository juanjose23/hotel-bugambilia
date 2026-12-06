<?php

declare(strict_types=1);

use App\Http\Controllers\Financiero\ReporteFinancieroController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Reportes Financieros (Admin)
|--------------------------------------------------------------------------
*/
Route::prefix('financiero/reportes')->name('financiero.reportes.')->group(function () {
    Route::get('/cuentas-cobrar/pdf', [ReporteFinancieroController::class, 'cuentasCobrarPdf'])->name('cuentas-cobrar.pdf');
    Route::get('/resumen-ejecutivo/pdf', [ReporteFinancieroController::class, 'resumenEjecutivoPdf'])->name('resumen-ejecutivo.pdf');
});
