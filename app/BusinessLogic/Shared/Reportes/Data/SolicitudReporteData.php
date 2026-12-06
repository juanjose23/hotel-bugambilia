<?php

declare(strict_types=1);

namespace App\BusinessLogic\Shared\Reportes\Data;

use App\Enums\Reportes\FormatoReporte;

final readonly class SolicitudReporteData
{
    /** @param array<string, mixed> $parametros */
    public function __construct(
        public string $codigo,
        public array $parametros,
        public FormatoReporte $formato,
        public ?string $token,
    ) {}
}
