<?php

declare(strict_types=1);

namespace App\Enums\Clientes;

enum EstadoSolicitudPortal: string
{
    case PENDIENTE = 'pendiente';
    case ACEPTADA = 'aceptada';
    case PROGRAMADA = 'programada';
    case EN_ATENCION = 'en_atencion';
    case PROPUESTA = 'propuesta';
    case COMPLETADA = 'completada';
    case RECHAZADA = 'rechazada';
    case CANCELADA = 'cancelada';
}
