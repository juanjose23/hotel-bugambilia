<?php

declare(strict_types=1);

/*
|--------------------------------------------------------------------------
| Hotel Bugambilias — Definición Modular de Rutas Web
|--------------------------------------------------------------------------
|
| Las rutas de la aplicación están organizadas modularmente por dominio:
| - public.php: Carga las rutas públicas organizadas en routes/public/
| - admin.php: Carga las rutas administrativas organizadas en routes/admin/
|
*/

require __DIR__.'/public.php';

/*
|--------------------------------------------------------------------------
| Boost: browser-logs endpoint
|--------------------------------------------------------------------------
|
| The Laravel Boost package registers a POST-only route for /_boost/browser-logs
| to receive browser console logs. This GET route handles browser navigations
| to this endpoint gracefully instead of returning a 405 Method Not Allowed error.
|
*/

Route::get('/_boost/browser-logs', function () {
    return 'Boost browser-logs endpoint. Use POST method for browser logging.';
})->name('boost.browser-logs.get');

require __DIR__.'/admin.php';
