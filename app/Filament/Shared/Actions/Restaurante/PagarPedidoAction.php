<?php

declare(strict_types=1);

namespace App\Filament\Shared\Actions\Restaurante;

use App\Enums\Cuentas\EstadoCuenta;
use App\Enums\Restaurante\EstadoPedido;
use App\Filament\Shared\Actions\Cuentas\CobrarCuentaAction;
use App\Interactors\Restaurante\Cuentas\AbrirCuentaYConsumoRestaurante;
use App\Repository\Models\Cuentas\Cuenta;
use App\Repository\Models\Restaurante\Pedido;
use Filament\Actions\Action;
use Illuminate\Support\Facades\Gate;

final class PagarPedidoAction
{
    /**
     * Crea una acción unificada de "Pagar / Cerrar Comanda" utilizando la misma estructura
     * y modal de CobrarCuentaAction (resumen de cuenta, multi-moneda y vuelto).
     *
     * @param  (\Closure(mixed): ?Pedido)|null  $resolverPedido
     * @param  (\Closure(string): void)|null  $onSuccess
     */
    public static function make(?\Closure $resolverPedido = null, ?\Closure $onSuccess = null): Action
    {
        $resolver = function (mixed $record = null) use ($resolverPedido): ?Pedido {
            $pedido = null;
            if ($resolverPedido !== null) {
                $pedido = $resolverPedido($record);
            } elseif ($record instanceof Pedido) {
                $pedido = $record;
            }

            if ($pedido instanceof Pedido) {
                $pedido->loadMissing('cuenta');
            }

            return $pedido;
        };

        /**
         * La apertura de la cuenta es un efecto secundario: solo debe ejecutarse al
         * abrir el modal (fillForm/schema/action), nunca al evaluar authorize/visible
         * durante el renderizado de la tabla. Se memoiza por pedido para no duplicar
         * folios cuando el resolver se evalúa varias veces en la misma petición.
         *
         * @var array<int, Cuenta> $cuentasAbiertas
         */
        $cuentasAbiertas = [];

        $resolverCuenta = function (mixed $record = null) use ($resolver, &$cuentasAbiertas): ?Cuenta {
            $pedido = $resolver($record);

            if (! $pedido instanceof Pedido) {
                return null;
            }

            $pedidoId = $pedido->id;

            if (isset($cuentasAbiertas[$pedidoId])) {
                return $cuentasAbiertas[$pedidoId];
            }

            if ($pedido->cuenta_id !== null && $pedido->cuenta !== null && $pedido->cuenta->estaAbierta()) {
                return $cuentasAbiertas[$pedidoId] = $pedido->cuenta;
            }

            if (in_array($pedido->estado, [EstadoPedido::PAGADO, EstadoPedido::CANCELADO], true)) {
                return null;
            }

            $userId = auth()->id() !== null ? (int) auth()->id() : null;
            $resultado = app(AbrirCuentaYConsumoRestaurante::class)->ejecutar($pedido, $userId);
            $cuenta = $resultado['cuenta'];
            $pedido->setRelation('cuenta', $cuenta);

            return $cuentasAbiertas[$pedidoId] = $cuenta;
        };

        return CobrarCuentaAction::makeFromResolver(
            resolverCuenta: $resolverCuenta,
            onSuccess: function (Cuenta $cuenta) use ($resolver, $onSuccess): void {
                if ($onSuccess !== null) {
                    $pedido = $resolver();
                    if ($pedido instanceof Pedido) {
                        $voucherUrl = route('admin.restaurante.voucher', [
                            'pedido' => $pedido->id,
                            'tipo' => 'pago',
                            'formato' => 'html',
                        ]);
                        $onSuccess($voucherUrl);
                    }
                }
            }
        )
            ->name('pagarPedido')
            ->label('Pagar / Cerrar Comanda')
            ->authorize(function (mixed $record = null) use ($resolver): bool {
                // Verificación pura: no abre la cuenta, solo valida estado y permisos.
                $pedido = $resolver($record);

                if (! $pedido instanceof Pedido) {
                    return false;
                }

                if (in_array($pedido->estado, [EstadoPedido::PAGADO, EstadoPedido::CANCELADO], true)) {
                    return false;
                }

                $cuenta = $pedido->cuenta;

                if ($cuenta instanceof Cuenta) {
                    return Gate::allows('registrarPago', $cuenta);
                }

                return Gate::allows('registrarPago', new Cuenta);
            })
            ->visible(function (mixed $record = null) use ($resolver): bool {
                $pedido = $resolver($record);

                if (! $pedido instanceof Pedido) {
                    return false;
                }

                $estado = $pedido->estado;

                if (in_array($estado, [EstadoPedido::PAGADO, EstadoPedido::CANCELADO], true)) {
                    return false;
                }

                if ($pedido->cuenta !== null && ($pedido->cuenta->estado === EstadoCuenta::CERRADA || (float) $pedido->cuenta->saldo <= 0)) {
                    return false;
                }

                return true;
            });
    }
}
