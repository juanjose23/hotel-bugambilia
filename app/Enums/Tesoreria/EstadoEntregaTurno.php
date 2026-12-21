<?php

declare(strict_types=1);

namespace App\Enums\Tesoreria;

use App\Enums\Concerns\TieneAyudantesEnum;
use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum EstadoEntregaTurno: int implements HasColor, HasLabel
{
    use TieneAyudantesEnum;

    case PENDIENTE = 1;
    case RECIBIDA = 2;
    case CANCELADA = 3;

    public function getLabel(): string
    {
        return match ($this) {
            self::PENDIENTE => 'Pendiente de recepción',
            self::RECIBIDA => 'Recibida',
            self::CANCELADA => 'Cancelada',
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::PENDIENTE => 'warning',
            self::RECIBIDA => 'success',
            self::CANCELADA => 'danger',
        };
    }
}
