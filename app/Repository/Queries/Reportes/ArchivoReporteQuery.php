<?php

declare(strict_types=1);

namespace App\Repository\Queries\Reportes;

use App\Enums\Reportes\FormatoReporte;

/** @phpstan-type MetadatosReporte array{filename: string, codigo: string, titulo: string, user_id: int|null, formato: string, estado: string, expires_at: int|null, created_at: int, error: string|null} */
final readonly class ArchivoReporteQuery
{
    /** @return MetadatosReporte|null */
    public function metadatos(string $token): ?array
    {
        $datos = cache()->get('reporte_meta_'.$token);
        if (! is_array($datos)) {
            return null;
        }
        $owner = $datos['user_id'] ?? null;
        if ($owner !== null && ! is_int($owner)) {
            return null;
        }
        $formato = $datos['formato'] ?? 'pdf';
        if (! is_string($formato) || FormatoReporte::tryFrom($formato) === null) {
            return null;
        }

        return [
            'filename' => is_string($datos['filename'] ?? null) ? $datos['filename'] : 'reporte.'.($formato === 'excel' ? 'xlsx' : 'pdf'),
            'codigo' => is_string($datos['codigo'] ?? null) ? $datos['codigo'] : 'REPORTE',
            'titulo' => is_string($datos['titulo'] ?? null) ? $datos['titulo'] : 'Reporte',
            'user_id' => $owner,
            'formato' => $formato,
            'estado' => is_string($datos['estado'] ?? null) ? $datos['estado'] : 'listo',
            'expires_at' => is_int($datos['expires_at'] ?? null) ? $datos['expires_at'] : null,
            'created_at' => is_int($datos['created_at'] ?? null) ? $datos['created_at'] : 0,
            'error' => is_string($datos['error'] ?? null) ? $datos['error'] : null,
        ];
    }

    public function ruta(string $token, FormatoReporte $formato): string
    {
        if (! preg_match('/^[a-zA-Z0-9_-]{10,64}$/', $token)) {
            throw new \InvalidArgumentException('Identificador de reporte inválido.');
        }

        return storage_path('app/temp-reportes/'.$token.'.'.$formato->extension());
    }
}
