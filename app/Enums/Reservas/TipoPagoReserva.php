<?php

declare(strict_types=1);

namespace App\Enums\Reservas;

use App\Enums\Concerns\TieneAyudantesEnum;
use Filament\Support\Contracts\HasLabel;
use Illuminate\Container\Container;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

enum TipoPagoReserva: string implements HasLabel
{
    use TieneAyudantesEnum;

    case SIN_PAGO = 'sin_pago';
    case ABONO_50 = 'abono_50';
    case PAGO_COMPLETO = 'pago_completo';

    public function getLabel(): string
    {
        return match ($this) {
            self::SIN_PAGO => 'Registrar sin pago',
            self::ABONO_50 => 'Pagar anticipo',
            self::PAGO_COMPLETO => 'Pagar el total completo',
        };
    }

    public static function porcentajeAnticipoBase(): float
    {
        $porcentaje = Container::getInstance()->bound('config')
            ? (Schema::hasTable('configuracion_reservas')
                ? DB::table('configuracion_reservas')->where('id', 1)->value('anticipo_porcentaje')
                    ?? config('reservas.anticipo_porcentaje')
                : config('reservas.anticipo_porcentaje'))
            : null;

        return is_numeric($porcentaje) && (float) $porcentaje > 0 && (float) $porcentaje <= 100
            ? round((float) $porcentaje, 2)
            : 50.0;
    }

    public function monto(float $total): float
    {
        return match ($this) {
            self::SIN_PAGO => 0.0,
            self::ABONO_50 => round($total * self::porcentajeAnticipoBase() / 100, 2),
            self::PAGO_COMPLETO => round($total, 2),
        };
    }
}
