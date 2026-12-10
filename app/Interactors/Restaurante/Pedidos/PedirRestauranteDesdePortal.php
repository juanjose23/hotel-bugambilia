<?php

declare(strict_types=1);

namespace App\Interactors\Restaurante\Pedidos;

use App\BusinessLogic\Restaurante\Mesas\VerificarRestauranteActivo;
use App\Interactors\Reservas\Gestion\ResolverClienteDeCuenta;
use App\Repository\Models\Clientes\Cliente;
use App\Repository\Models\Restaurante\Pedido;
use App\Repository\Models\User;
use App\Repository\Queries\Restaurante\Pedidos\ObtenerPreordenPublicaQuery;
use DomainException;
use Illuminate\Support\Facades\DB;

final readonly class PedirRestauranteDesdePortal
{
    public function __construct(
        private VerificarRestauranteActivo $restaurante,
        private ResolverClienteDeCuenta $resolverCliente,
        private ObtenerPreordenPublicaQuery $menu,
        private AbrirPedidoMesa $abrirPedido,
        private EnviarPedidoACocina $enviar,
    ) {}

    /** @param list<array{plato_id: int, cantidad: int, precio: float, observaciones?: ?string}> $items */
    public function ejecutar(User $usuario, string $clave, array $items): Pedido
    {
        if (! $this->restaurante->estaHabilitadoWeb()) {
            throw new DomainException('El restaurante no está recibiendo pedidos en línea.');
        }

        $cliente = $this->resolverCliente->ejecutar($usuario);
        if ($cliente === null) {
            throw new DomainException('Completa tu perfil para solicitar un pedido.');
        }

        return DB::transaction(function () use ($cliente, $clave, $items): Pedido {
            Cliente::query()->whereKey($cliente->id)->lockForUpdate()->firstOrFail();
            $codigo = 'PED-WEB-'.strtoupper(substr(hash('sha256', $cliente->id.':'.$clave), 0, 24));
            $existente = Pedido::query()->where('codigo', $codigo)->where('cliente_id', $cliente->id)->first();
            if ($existente !== null) {
                return $existente;
            }

            $lineas = $this->menu->ejecutar($items);
            foreach ($lineas as $indice => $linea) {
                if ($linea['precio_unitario'] !== round((float) $items[$indice]['precio'], 2)) {
                    throw new DomainException('Cambió el precio de un platillo. Recarga el menú antes de enviar el pedido.');
                }
            }

            $pedido = $this->abrirPedido->ejecutar(
                clienteId: $cliente->id,
                notas: 'Pedido en línea · Retiro en el restaurante',
                items: $lineas,
                codigoPedido: $codigo,
            );

            return $this->enviar->ejecutar($pedido);
        });
    }
}
