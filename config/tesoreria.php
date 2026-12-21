<?php

declare(strict_types=1);

return [

    /*
    |--------------------------------------------------------------------------
    | Habilitación del módulo de Tesorería y Caja
    |--------------------------------------------------------------------------
    |
    | Controla si el módulo de caja, tesorería y operaciones financieras
    | está disponible en el sistema.
    |
    | Valor por defecto: true (el módulo está activo sin requerir
    | configuración adicional en el entorno).
    |
    */

    'habilitado' => env('TESORERIA_HABILITADO', false),

];
