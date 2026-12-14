<?php

declare(strict_types=1);

namespace App\Repository\Queries\Clientes;

use App\Enums\Reservas\EstadoReserva;
use App\Repository\Models\Reservas\Reserva;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

final class ObtenerReservasPortalClienteQuery
{
    /**
     * @return Collection<int, Reserva>
     */
    public function ejecutar(?int $clienteId, ?string $email): Collection
    {
        return $this->consulta($clienteId, $email)->with([
            'habitacion.categoria',
            'habitacion.imagenes',
            'espacio',
            'moneda',
            'servicio',
        ])->orderByDesc('id')->get();
    }

    /**
     * @return array{total_reservas: int, completadas: int}
     */
    public function estadisticasPerfil(?int $clienteId, ?string $email): array
    {
        $conteos = $this->consulta($clienteId, $email)
            ->selectRaw('estado, COUNT(*) AS cantidad')
            ->groupBy('estado')
            ->pluck('cantidad', 'estado')
            ->map(fn (mixed $cantidad): int => is_numeric($cantidad) ? (int) $cantidad : 0);

        $total = 0;
        foreach ($conteos as $cantidad) {
            $total += $cantidad;
        }

        return [
            'total_reservas' => $total,
            'completadas' => $conteos->get(EstadoReserva::CHECKED_OUT->value, 0),
        ];
    }

    /** @return Builder<Reserva> */
    private function consulta(?int $clienteId, ?string $email): Builder
    {
        if ($clienteId === null && ($email === null || trim($email) === '')) {
            return Reserva::query()->whereRaw('1 = 0');
        }

        return Reserva::query()->where(function (Builder $q) use ($clienteId, $email): void {
            if ($clienteId !== null) {
                $q->where('cliente_id', $clienteId);
            }
            if (is_string($email) && trim($email) !== '') {
                if ($clienteId !== null) {
                    $q->orWhere('email_cliente', trim($email));
                } else {
                    $q->where('email_cliente', trim($email));
                }
            }
        });
    }
}
