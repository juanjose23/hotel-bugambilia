<?php

declare(strict_types=1);

use App\BusinessLogic\Reservas\Calculos\ResolverPorcentajeAnticipoBeneficios;
use App\Enums\Promociones\TipoBeneficioCliente;
use App\Repository\Models\Promociones\PromocionBeneficio;

test('elige el menor anticipo porcentual elegible sin superar el porcentaje base', function (): void {
    $beneficio = static fn (?float $valor, bool $porcentaje = true): PromocionBeneficio => (new PromocionBeneficio)->setRawAttributes([
        'tipo' => TipoBeneficioCliente::AnticipoReducido->value,
        'es_porcentaje' => $porcentaje,
        'valor' => $valor,
    ]);

    $resolver = new ResolverPorcentajeAnticipoBeneficios;

    expect($resolver->ejecutar([$beneficio(60), $beneficio(2, false), $beneficio(null)], 35.0))->toBe(35.0)
        ->and($resolver->ejecutar([$beneficio(20), $beneficio(12.5), $beneficio(-1)], 35.0))->toBe(12.5)
        ->and($resolver->ejecutar([$beneficio(15), $beneficio(0)], 35.0))->toBe(0.0);
});
