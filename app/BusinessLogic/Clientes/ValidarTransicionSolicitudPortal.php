<?php

declare(strict_types=1);

namespace App\BusinessLogic\Clientes;

use App\Enums\Clientes\EstadoSolicitudPortal;
use DomainException;

final class ValidarTransicionSolicitudPortal
{
    public function ejecutar(string $tipo, string $actual, string $nuevo, bool $cliente): void
    {
        if (EstadoSolicitudPortal::tryFrom($actual) === null || EstadoSolicitudPortal::tryFrom($nuevo) === null) {
            throw new DomainException('Estado de solicitud inválido.');
        }
        $destinos = $cliente
            ? match ($actual) {
                'pendiente', 'propuesta' => ['cancelada'],
                default => [],
            }
        : ($tipo === 'servicio' ? match ($actual) {
            'pendiente' => ['aceptada', 'rechazada'],
            'aceptada' => ['programada', 'en_atencion', 'rechazada'],
            'programada' => ['en_atencion', 'rechazada'],
            'en_atencion' => ['completada', 'rechazada'],
            default => [],
        } : match ($actual) {
            'pendiente', 'propuesta' => ['propuesta', 'rechazada'],
            default => [],
        });
        if ($cliente && $tipo === 'cambio_reserva' && $actual === 'propuesta') {
            $destinos[] = 'completada';
        }
        if (! in_array($nuevo, $destinos, true)) {
            throw new DomainException('Esta solicitud no admite la operación seleccionada.');
        }
    }
}
