<?php

declare(strict_types=1);

namespace App\Actions\Reportes;

use App\Enums\Reportes\FormatoReporte;
use App\Repository\Queries\Reportes\ArchivoReporteQuery;
use Barryvdh\DomPDF\PDF;
use RuntimeException;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

final readonly class GuardarArchivoReporteAction
{
    public function __construct(private ArchivoReporteQuery $archivos) {}

    public function ejecutar(PDF|Response $resultado, string $token, FormatoReporte $formato): string
    {
        $ruta = $this->archivos->ruta($token, $formato);
        $directorio = dirname($ruta);
        if (! is_dir($directorio) && ! mkdir($directorio, 0755, true) && ! is_dir($directorio)) {
            throw new RuntimeException('No se pudo preparar el almacenamiento del reporte.');
        }
        $temporal = tempnam($directorio, 'generando-');
        if ($temporal === false) {
            throw new RuntimeException('No se pudo crear el archivo temporal.');
        }
        try {
            if ($resultado instanceof PDF) {
                if (file_put_contents($temporal, $resultado->output()) === false) {
                    throw new RuntimeException('No se pudo guardar el PDF.');
                }
            } elseif ($resultado instanceof StreamedResponse) {
                $salida = fopen($temporal, 'wb');
                if ($salida === false) {
                    throw new RuntimeException('No se pudo escribir el archivo del reporte.');
                }
                $nivel = ob_get_level();
                $falloEscritura = false;
                ob_start(static function (string $bytes) use ($salida, &$falloEscritura): string {
                    if (fwrite($salida, $bytes) !== strlen($bytes)) {
                        $falloEscritura = true;
                    }

                    return '';
                }, 8192);
                try {
                    $resultado->sendContent();
                    ob_end_flush();
                } finally {
                    while (ob_get_level() > $nivel) {
                        ob_end_clean();
                    }
                    fclose($salida);
                }
                if ($falloEscritura) {
                    throw new RuntimeException('El reporte no pudo guardarse completo.');
                }
            } elseif (! $resultado->isSuccessful() || file_put_contents($temporal, $resultado->getContent()) === false) {
                throw new RuntimeException('El generador no produjo un archivo válido.');
            }
            $cabecera = file_get_contents($temporal, false, null, 0, 5);
            $valido = is_string($cabecera) && ($formato === FormatoReporte::Pdf ? str_starts_with($cabecera, '%PDF-') : str_starts_with($cabecera, 'PK'));
            if (! $valido || ! rename($temporal, $ruta)) {
                throw new RuntimeException('El archivo generado no corresponde al formato solicitado.');
            }

            return $ruta;
        } finally {
            if (is_file($temporal)) {
                unlink($temporal);
            }
        }
    }
}
