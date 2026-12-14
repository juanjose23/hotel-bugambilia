<?php

declare(strict_types=1);

namespace App\BusinessLogic\Reservas\Calculos;

use App\Enums\Promociones\TipoBeneficioCliente;
use App\Repository\Models\Clientes\Cliente;
use App\Repository\Models\Promociones\PromocionBeneficio;
use App\Repository\Models\Reservas\Reserva;
use App\Repository\Queries\Habitaciones\ObtenerHabitacionDetalleWebQuery;
use App\Repository\Queries\Promociones\ObtenerBeneficiosClienteElegiblesQuery;
use Illuminate\Support\Collection;

final readonly class BeneficiosAnticipoReserva
{
    public function __construct(
        private ObtenerBeneficiosClienteElegiblesQuery $beneficios,
        private ObtenerHabitacionDetalleWebQuery $habitaciones,
    ) {}

    /**
     * @param  array<string, mixed>  $contexto
     * @return Collection<int, array{
     *     id: int,
     *     nombre: string,
     *     porcentaje: float,
     *     descripcion: string|null,
     *     vigente_hasta: string|null,
     *     promocion: string|null,
     *     condiciones: Collection<int, string>
     * }>
     */
    public function opciones(?Cliente $cliente, ?int $habitacionId = null, ?int $promocionId = null, array $contexto = [], bool $catalogo = false): Collection
    {
        if ($cliente === null) {
            return collect();
        }

        if ($habitacionId !== null) {
            $contexto['categoria_habitacion_id'] = $this->habitaciones->categoriaPorId($habitacionId);
        }

        if (! $catalogo) {
            $fechaNacimiento = $cliente->persona?->personaNatural?->fecha_nacimiento;
            $cumpleanos = is_string($fechaNacimiento) ? substr($fechaNacimiento, 5, 5) : null;
            $fecha = $contexto['fecha'] ?? null;
            $contexto['es_cumpleanos'] = $cumpleanos !== null && is_string($fecha)
                && $cumpleanos === substr($fecha, 5, 5);
            $contexto['primera_reserva'] = ! Reserva::query()->where('cliente_id', $cliente->id)->exists();
        }

        return $this->beneficios->paraCliente($cliente, $contexto, evaluarContexto: ! $catalogo)
            ->filter(fn (PromocionBeneficio $beneficio): bool => $beneficio->tipo === TipoBeneficioCliente::AnticipoReducido
                && $beneficio->es_porcentaje
                && is_numeric($beneficio->valor)
                && $beneficio->valor >= 0 && $beneficio->valor <= 100
                && ($catalogo || $beneficio->promocion_id === null || (int) $beneficio->promocion_id === $promocionId))
            ->map(fn (PromocionBeneficio $beneficio): array => [
                'id' => (int) $beneficio->id,
                'nombre' => $beneficio->nombre,
                'porcentaje' => (float) $beneficio->valor,
                'descripcion' => $beneficio->descripcion,
                'vigente_hasta' => $beneficio->fecha_fin?->toDateString(),
                'promocion' => $beneficio->promocion?->nombre,
                'condiciones' => $beneficio->reglas->map(fn ($regla): string => $regla->tipo_regla->getLabel())->values(),
            ])->values();
    }
}
