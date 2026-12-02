<?php

declare(strict_types=1);

use App\Repository\Models\Monedas\Moneda;
use App\Repository\Models\Monedas\TasaCambio;
use App\Repository\Persistencia\Monedas\TasaCambioPersistencia;

it('resuelve la última tasa vigente sin usar una programada para el futuro', function (): void {
    $usd = Moneda::firstOrCreate(['codigo' => 'USD'], ['nombre' => 'Dólar', 'simbolo' => '$']);
    $nio = Moneda::firstOrCreate(['codigo' => 'NIO'], ['nombre' => 'Córdoba', 'simbolo' => 'C$']);
    $tasas = app(TasaCambioPersistencia::class);
    $hoy = today();
    $vigente = $tasas->registrar($usd->id, $nio->id, $hoy->toDateString(), '36.1234');
    $futura = $tasas->registrar($usd->id, $nio->id, $hoy->copy()->addDays(2)->toDateString(), '37.1234');

    expect(TasaCambio::resolverTasa($hoy->copy()->addDay())?->id)->toBe($vigente->id)
        ->and(TasaCambio::resolverTasa($hoy->copy()->addDays(3))?->id)->toBe($futura->id)
        ->and(TasaCambio::resolverTasa($hoy->copy()->subDay()))->toBeNull()
        ->and((string) $vigente->refresh()->tasa)->toBe('36.1234');
});
