<?php

declare(strict_types=1);

namespace App\BusinessLogic\Restaurante;

final class ConfiguracionRestaurante
{
    public function whatsapp(): string
    {
        $config = config('hotel.whatsapp');

        return is_string($config) ? $config : '+50588888888';
    }

    public function telefono(): string
    {
        $config = config('hotel.telefono');

        return is_string($config) ? $config : '+505 8713 6805';
    }
}
