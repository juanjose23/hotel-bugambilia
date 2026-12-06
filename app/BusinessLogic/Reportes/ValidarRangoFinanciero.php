<?php

declare(strict_types=1);

namespace App\BusinessLogic\Reportes;

use DateTimeImmutable;
use DomainException;

final readonly class ValidarRangoFinanciero
{
    public function normalizar(string $fecha): string
    {
        foreach (['Y-m-d', 'Y-m-d H:i:s'] as $formato) {
            $valor = DateTimeImmutable::createFromFormat('!'.$formato, $fecha);
            if ($valor !== false && $valor->format($formato) === $fecha) {
                return $valor->format('Y-m-d');
            }
        }

        throw new DomainException('Indica una fecha válida para el reporte.');
    }

    public function ejecutar(string $inicio, string $fin): void
    {
        foreach ([$inicio, $fin] as $fecha) {
            $valor = DateTimeImmutable::createFromFormat('!Y-m-d', $fecha);
            if ($valor === false || $valor->format('Y-m-d') !== $fecha) {
                throw new DomainException('Indica fechas válidas con formato AAAA-MM-DD.');
            }
        }
        if ($inicio > $fin) {
            throw new DomainException('La fecha inicial no puede ser posterior a la final.');
        }
    }
}
