<?php

declare(strict_types=1);

namespace App\Repository\Queries\Reservas;

use App\BusinessLogic\Monedas\ConvertirMoneda;
use App\Enums\Shared\EstadoGeneral;
use App\Repository\Models\Espacios\Espacio;
use App\Repository\Models\Habitaciones\Habitacion;
use App\Repository\Models\Servicios\Servicio;
use App\Repository\Models\Shared\Precio;
use App\Repository\Queries\Monedas\ObtenerMonedaPredeterminadaQuery;
use Illuminate\Database\Eloquent\Model;

final class ObtenerTarifasReservaQuery
{
    public function __construct(private readonly ConvertirMoneda $convertir, private readonly ObtenerMonedaPredeterminadaQuery $monedaPredeterminada) {}

    public function convertirDesdePredeterminada(float $importe, int $destinoId): float
    {
        $origenId = $this->monedaPredeterminada->ejecutar()?->id;
        if ($origenId === null) {
            throw new \DomainException('Configura la moneda de las tarifas.');
        }

        return $this->convertir->entre($importe, $origenId, $destinoId);
    }

    public function validarTarifaHabitacionPortal(int $id): void
    {
        if (! Precio::query()->where('priceable_type', Habitacion::class)->where('priceable_id', $id)
            ->where('estado', EstadoGeneral::Activo)->where('tipo_precio', 'base')->whereDate('fecha_inicio', '<=', today())
            ->where(fn ($q) => $q->whereNull('fecha_fin')->orWhereDate('fecha_fin', '>=', today()))->exists()) {
            throw new \DomainException('La habitación solicitada no tiene una tarifa vigente.');
        }
    }

    public function habitacion(int $id): float
    {
        return $this->precioVigente(Habitacion::class, $id, 'base');
    }

    public function espacio(int $id): float
    {
        $precioHora = $this->precioVigente(Espacio::class, $id, 'por_hora');
        if ($precioHora > 0) {
            return $precioHora;
        }

        $precioBase = $this->precioVigente(Espacio::class, $id, 'base');
        if ($precioBase > 0) {
            return $precioBase;
        }

        // Fallback al Espacio Padre (ej: Restaurante Principal) si la mesa no tiene tarifa directa
        $padreId = Espacio::query()->where('id', $id)->value('padre_id');
        if (is_numeric($padreId) && (int) $padreId > 0 && (int) $padreId !== $id) {
            $precioPadreHora = $this->precioVigente(Espacio::class, (int) $padreId, 'por_hora');
            if ($precioPadreHora > 0) {
                return $precioPadreHora;
            }

            return $this->precioVigente(Espacio::class, (int) $padreId, 'base');
        }

        return 0.0;
    }

    public function espacioEsPorHora(int $id): bool
    {
        if ($this->precioVigente(Espacio::class, $id, 'por_hora') > 0) {
            return true;
        }

        $padreId = Espacio::query()->where('id', $id)->value('padre_id');
        if (is_numeric($padreId) && (int) $padreId > 0 && (int) $padreId !== $id) {
            return $this->precioVigente(Espacio::class, (int) $padreId, 'por_hora') > 0;
        }

        return false;
    }

    public function servicio(int $id): float
    {
        return $this->precioVigente(Servicio::class, $id, 'base');
    }

    /** @param class-string<Model> $tipo */
    private function precioVigente(string $tipo, int $id, ?string $tipoPrecio = null): float
    {
        $query = Precio::query()
            ->where('priceable_type', $tipo)
            ->where('priceable_id', $id)
            ->where('estado', EstadoGeneral::Activo)
            ->whereDate('fecha_inicio', '<=', today())
            ->where(fn ($q) => $q->whereNull('fecha_fin')->orWhereDate('fecha_fin', '>=', today()))
            ->whereHas('moneda', fn ($q) => $q->where('es_predeterminada', true));

        if ($tipoPrecio !== null) {
            $query->where('tipo_precio', $tipoPrecio);
        }

        $precio = $query->orderByDesc('es_oferta')
            ->orderByDesc('fecha_inicio')
            ->value('precio');

        if (! is_numeric($precio)) {
            $fallbackQuery = Precio::query()
                ->where('priceable_type', $tipo)
                ->where('priceable_id', $id)
                ->where('estado', EstadoGeneral::Activo)
                ->whereDate('fecha_inicio', '<=', today())
                ->where(fn ($q) => $q->whereNull('fecha_fin')->orWhereDate('fecha_fin', '>=', today()));

            if ($tipoPrecio !== null) {
                $fallbackQuery->where('tipo_precio', $tipoPrecio);
            }

            $fallback = $fallbackQuery->orderByDesc('es_oferta')->orderByDesc('fecha_inicio')->first();
            if ($fallback !== null) {
                $destino = $this->monedaPredeterminada->ejecutar();
                if ($destino === null) {
                    throw new \DomainException('Configura la moneda de las tarifas.');
                }

                return $this->convertir->entre((float) $fallback->precio, $fallback->moneda_id, $destino->id);
            }

            return 0.0;
        }

        return (float) $precio;
    }
}
