<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Enums\Reportes\FormatoReporte;
use App\Interactors\Reportes\GenerarArchivoReporte;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\Middleware\WithoutOverlapping;
use Illuminate\Support\Str;

final class GenerarReporteJob implements ShouldQueue
{
    use Queueable;

    public int $tries = 2;

    public int $timeout = 600;

    /** @var list<int> */
    public array $backoff = [60, 120];

    // Valores por defecto mantienen compatibles los trabajos ya serializados.
    public string $formato = 'pdf';

    public ?string $token = null;

    /** @param array<string, mixed> $parametros */
    public function __construct(public string $codigoReporte, public array $parametros, public int $usuarioId, string $formato = 'pdf', ?string $token = null)
    {
        $this->formato = $formato;
        $this->token = $token ?? (string) Str::uuid();
    }

    /** @return list<WithoutOverlapping> */
    public function middleware(): array
    {
        return [(new WithoutOverlapping('reporte:'.($this->token ?? $this->usuarioId.':'.$this->codigoReporte)))->shared()->releaseAfter(30)->expireAfter(660)];
    }

    public function handle(): void
    {
        app(GenerarArchivoReporte::class)->ejecutar($this->codigoReporte, $this->parametros, $this->usuarioId, FormatoReporte::from($this->formato), $this->token, true);
    }

    public function failed(?\Throwable $exception): void
    {
        if ($exception !== null) {
            report($exception);
        }
        app(GenerarArchivoReporte::class)->fallar($this->token, $this->usuarioId, $this->codigoReporte);
    }
}
