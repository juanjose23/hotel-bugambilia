<?php

declare(strict_types=1);

use App\BusinessLogic\Reservas\Calculos\ResolverPorcentajeAnticipoBeneficios;
use App\Enums\Promociones\TipoBeneficioCliente;
use App\Repository\Models\Promociones\PromocionBeneficio;

function beneficioAnticipo(float $valor, bool $esPorcentaje = true, TipoBeneficioCliente $tipo = TipoBeneficioCliente::AnticipoReducido): PromocionBeneficio
{
    return new PromocionBeneficio([
        'tipo' => $tipo,
        'valor' => $valor,
        'es_porcentaje' => $esPorcentaje,
    ]);
}

test('usa el valor del beneficio de anticipo reducido', function (): void {
    $resolver = new ResolverPorcentajeAnticipoBeneficios;

    $resultado = $resolver->ejecutar([beneficioAnticipo(20.0)], 50.0);

    expect($resultado)->toBe(20.0);
});

test('ignora beneficios que no son de anticipo reducido', function (): void {
    $resolver = new ResolverPorcentajeAnticipoBeneficios;

    $resultado = $resolver->ejecutar([
        beneficioAnticipo(10.0, true, TipoBeneficioCliente::DescuentoReserva),
    ], 50.0);

    expect($resultado)->toBe(50.0);
});

test('ignora beneficios de anticipo que no son porcentaje', function (): void {
    $resolver = new ResolverPorcentajeAnticipoBeneficios;

    $resultado = $resolver->ejecutar([beneficioAnticipo(20.0, false)], 50.0);

    expect($resultado)->toBe(50.0);
});

test('ignora porcentajes de anticipo fuera de rango', function (float $invalido): void {
    $resolver = new ResolverPorcentajeAnticipoBeneficios;

    $resultado = $resolver->ejecutar([beneficioAnticipo($invalido)], 50.0);

    expect($resultado)->toBe(50.0);
})->with([0.0, -5.0, 150.0]);

test('conserva el porcentaje base cuando no hay beneficios', function (): void {
    $resolver = new ResolverPorcentajeAnticipoBeneficios;

    $resultado = $resolver->ejecutar([], 50.0);

    expect($resultado)->toBe(50.0);
});
