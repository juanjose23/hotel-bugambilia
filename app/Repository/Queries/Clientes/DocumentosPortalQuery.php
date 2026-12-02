<?php

declare(strict_types=1);

namespace App\Repository\Queries\Clientes;

use App\Repository\Models\Cuentas\Cuenta;
use App\Repository\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

final class DocumentosPortalQuery
{
    /** @return Collection<int, Cuenta> */
    public function cuentas(User $user): Collection
    {
        $clienteId = $user->persona?->cliente?->id;
        $email = $user->hasVerifiedEmail() ? $user->email : null;

        return Cuenta::query()->with(['reserva', 'moneda', 'facturas', 'pagos.moneda', 'pagos.devoluciones', 'detalles'])
            ->where(function (Builder $query) use ($clienteId, $email): void {
                $query->whereRaw('1 = 0');
                if ($clienteId !== null) {
                    $query->orWhere('cliente_id', $clienteId)->orWhereHas('reserva', fn (Builder $reserva) => $reserva->where('cliente_id', $clienteId));
                }
                if ($email !== null && trim($email) !== '') {
                    $query->orWhereHas('reserva', fn (Builder $reserva) => $reserva->where('email_cliente', $email));
                }
            })->orderByDesc('id')->get();
    }
}
