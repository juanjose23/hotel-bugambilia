<?php

declare(strict_types=1);

namespace App\Repository\Queries\Restaurante\Pedidos;

use App\Repository\Models\Monedas\Moneda;
use App\Repository\Models\Restaurante\Plato;
use App\Repository\Queries\Monedas\ObtenerMonedaPredeterminadaQuery;
use DomainException;
use Illuminate\Database\Eloquent\Collection;

final readonly class ObtenerPreordenPublicaQuery
{
    public function __construct(private ObtenerMonedaPredeterminadaQuery $monedas) {}

    /**
     * @param  array<int, array{plato_id: int, cantidad: int, observaciones?: ?string}>  $items
     * @return list<array{plato_id: int, cantidad: int, precio_unitario: float, observaciones: ?string}>
     */
    public function ejecutar(array $items, ?int $monedaId = null): array
    {
        if ($items === []) {
            return [];
        }
        $moneda = $this->moneda($monedaId) ?? throw new DomainException('Configura la moneda del restaurante antes de recibir pedidos.');
        $platos = $this->platos($moneda->id, array_column($items, 'plato_id'));
        $resultado = [];
        foreach ($items as $item) {
            $plato = $platos->get($item['plato_id']);
            if (! $plato instanceof Plato || $item['cantidad'] < 1 || $item['cantidad'] > 50) {
                throw new DomainException('Uno de los platillos ya no está disponible. Revisa tu selección.');
            }
            $precio = $this->precio($plato, (bool) $moneda->es_predeterminada);
            if ($precio === null) {
                throw new DomainException("El platillo {$plato->nombre} no tiene una tarifa de venta disponible.");
            }
            $resultado[] = ['plato_id' => $plato->id, 'cantidad' => $item['cantidad'],
                'precio_unitario' => $precio, 'observaciones' => $item['observaciones'] ?? null];
        }

        return $resultado;
    }

    /** @return list<array{id: int, nombre: string, precio: float, moneda: string}> */
    public function menu(?int $monedaId = null): array
    {
        $moneda = $this->moneda($monedaId);
        if ($moneda === null) {
            return [];
        }

        return array_values($this->platos($moneda->id)->map(function (Plato $plato) use ($moneda): ?array {
            $precio = $this->precio($plato, (bool) $moneda->es_predeterminada);

            return $precio === null ? null : [
                'id' => $plato->id,
                'nombre' => $plato->nombre,
                'precio' => $precio,
                'moneda' => $moneda->simbolo,
            ];
        })->filter()->values()->all());
    }

    /** @param list<int>|null $ids
     * @return Collection<int, Plato>
     */
    private function platos(int $monedaId, ?array $ids = null): Collection
    {
        return Plato::query()->when($ids !== null, fn ($query) => $query->whereIn('id', $ids))
            ->where('estado', 1)->where('web', true)
            ->with(['precios' => fn ($query) => $query->where('moneda_id', $monedaId)
                ->where('estado', 1)
                ->where(fn ($q) => $q->whereNull('fecha_inicio')->orWhereDate('fecha_inicio', '<=', today()))
                ->where(fn ($q) => $q->whereNull('fecha_fin')->orWhereDate('fecha_fin', '>=', today()))
                ->orderByDesc('fecha_inicio')->orderByDesc('id')])
            ->get()->keyBy('id');
    }

    private function moneda(?int $id): ?Moneda
    {
        return $id === null ? $this->monedas->ejecutar() : Moneda::query()->find($id);
    }

    private function precio(Plato $plato, bool $permitePrecioBase): ?float
    {
        $precio = $plato->precios->first()->precio ?? ($permitePrecioBase ? $plato->getAttribute('precio_base') : null);

        return is_numeric($precio) && (float) $precio > 0 ? round((float) $precio, 2) : null;
    }
}
