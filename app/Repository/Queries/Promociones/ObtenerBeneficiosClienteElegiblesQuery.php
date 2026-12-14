<?php

declare(strict_types=1);

namespace App\Repository\Queries\Promociones;

use App\BusinessLogic\Promociones\EvaluarReglasBeneficioCliente;
use App\Enums\Promociones\TipoReglaBeneficioCliente;
use App\Repository\Models\Clientes\Cliente;
use App\Repository\Models\Promociones\PromocionBeneficio;
use Illuminate\Database\Eloquent\Collection;

final readonly class ObtenerBeneficiosClienteElegiblesQuery
{
    public function __construct(
        private EvaluarReglasBeneficioCliente $evaluarReglas,
    ) {}

    /**
     * @param  array<string, mixed>  $contexto
     * @return Collection<int, PromocionBeneficio>
     */
    public function paraCliente(Cliente $cliente, array $contexto = [], bool $evaluarContexto = true): Collection
    {
        $beneficios = PromocionBeneficio::query()
            ->with(['promocion', 'reglas', 'segmentoCliente'])
            ->withCount(['usos as usos_cliente_count' => fn ($query) => $query->where('cliente_id', $cliente->id)])
            ->vigentes()
            ->where(fn ($query) => $query
                ->whereNull('segmento_cliente_id')
                ->orWhere('segmento_cliente_id', $cliente->catalogo_id)
            )
            ->latest()
            ->get();

        return $beneficios
            ->filter(fn (PromocionBeneficio $beneficio): bool => $this->cumpleLimiteUso($beneficio))
            ->filter(fn (PromocionBeneficio $beneficio): bool => ! $evaluarContexto || $this->evaluarReglas->cumple($beneficio, $contexto))
            ->values();
    }

    private function cumpleLimiteUso(PromocionBeneficio $beneficio): bool
    {
        $limitaUnaVez = $beneficio->reglas
            ->contains(fn ($regla): bool => $regla->tipo_regla === TipoReglaBeneficioCliente::UnaVezPorCliente);

        $limite = $limitaUnaVez ? 1 : $beneficio->limite_usos_por_cliente;

        if ($limite === null) {
            return true;
        }

        return (int) $beneficio->usos_cliente_count < $limite;
    }
}
