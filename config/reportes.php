<?php

declare(strict_types=1);

return [
    'conexion_cola' => env('REPORTE_QUEUE_CONNECTION'),
    'cola' => env('REPORTE_QUEUE', 'default'),
    'espera_ttl_minutos' => (int) env('REPORTE_ESPERA_TTL_MINUTOS', 1440),
    // Estos listados no acotan su consulta por el rango de fechas del formulario.
    'sin_filtro_temporal' => [
        'HTB-INV-001', 'HTB-INV-004', 'HTB-INV-005', 'HTB-INV-007', 'HTB-INV-009', 'HTB-INV-012', 'HTB-INV-008',
        'HTB-ACT-001', 'HTB-ACT-004', 'HTB-ACT-005', 'HTB-ACT-007', 'HTB-ACT-008', 'HTB-ACT-009',
        'HTB-ACT-010', 'HTB-ACT-011', 'HTB-ACT-012', 'HTB-ACT-015', 'HTB-RES-004', 'HTB-RES-005', 'HTB-SER-001',
        'HTB-CP001', 'HTB-CP002', 'HTB-CP003',
    ],
    'documentos_individuales' => [
        'HTB-ACT-002', 'HTB-ACT-003', 'HTB-ACT-013', 'HTB-ACT-014', 'HTB-INV-011',
        'HTB-COM-001', 'HTB-COM-002', 'HTB-COM-003', 'HTB-COM-004', 'HTB-COM-005', 'HTB-COM-006', 'HTB-COM-009',
    ],
    /*
    |--------------------------------------------------------------------------
    | Tiempo de Expiración del Token del Visor (Minutos)
    |--------------------------------------------------------------------------
    | Define la duración válida del enlace del reporte generado.
    | Al expirar, el visor deniega el acceso y elimina el archivo físico.
    */
    'token_ttl_minutos' => (int) env('REPORTE_TOKEN_TTL_MINUTOS', 30),

    /*
    |--------------------------------------------------------------------------
    | Umbral de días para despacho a segundo plano
    |--------------------------------------------------------------------------
    | Consultas con un rango superior a este número de días se procesarán
    | en segundo plano (Queue Job) para evitar saturación y timeouts.
    */
    'umbral_dias_background' => (int) env('REPORTE_UMBRAL_DIAS_BACKGROUND', 31),
];
