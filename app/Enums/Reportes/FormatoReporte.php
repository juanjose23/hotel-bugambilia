<?php

declare(strict_types=1);

namespace App\Enums\Reportes;

enum FormatoReporte: string
{
    case Pdf = 'pdf';
    case Excel = 'excel';

    public function extension(): string
    {
        return $this === self::Pdf ? 'pdf' : 'xlsx';
    }

    public function mime(): string
    {
        return $this === self::Pdf ? 'application/pdf' : 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet';
    }
}
