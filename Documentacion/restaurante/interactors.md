# Casos de uso de restaurante

Contraste: **2026-12-02**. Referencias al esquema actual; no se declara ejecución de pruebas.

[Flujo del operador](operacion.md) · [Cocina y buffet](../cocina/operacion.md) · [Contratos completos por caso de uso](../auditoria/trazabilidad-casos-uso.md)

La cuenta y el pago se comparten con el dominio Cuentas. Pedido/PedidoItem conservan la operación de restaurante. Los valores de estado, las relaciones y las firmas siguientes proceden del archivo enlazado; no son nuevas tablas ni API propuestas.

## AnularItemPedido

**Fuente:** [app/Interactors/Restaurante/Cocina/AnularItemPedido.php](../../app/Interactors/Restaurante/Cocina/AnularItemPedido.php)

**Operaciones públicas declaradas:**

```php
public function ejecutar(int $itemId): ?PedidoItem
```

**Dependencias de aplicación:** [EstadoItemPedido](../../app/Enums/Restaurante/EstadoItemPedido.php); [RecalcularTotalesPedido](../../app/Interactors/Restaurante/Pedidos/RecalcularTotalesPedido.php); [Pedido](../../app/Repository/Models/Restaurante/Pedido.php); [PedidoItem](../../app/Repository/Models/Restaurante/PedidoItem.php); [CargosPedidoRepositorio](../../app/Repository/Persistencia/Restaurante/CargosPedidoRepositorio.php); [RestauranteRepositorioInterface](../../app/Repository/Persistencia/Restaurante/RestauranteRepositorioInterface.php); [ItemPreordenIncluidoEnReservaQuery](../../app/Repository/Queries/Restaurante/Pedidos/ItemPreordenIncluidoEnReservaQuery.php); [ObtenerItemPedidoQuery](../../app/Repository/Queries/Restaurante/Pedidos/ObtenerItemPedidoQuery.php)

## AnularTodosItemsActivos

**Fuente:** [app/Interactors/Restaurante/Cocina/AnularTodosItemsActivos.php](../../app/Interactors/Restaurante/Cocina/AnularTodosItemsActivos.php)

**Operaciones públicas declaradas:**

```php
public function ejecutar(int $pedidoId): array
```

**Dependencias de aplicación:** [PedidoItem](../../app/Repository/Models/Restaurante/PedidoItem.php); [ObtenerItemPedidoQuery](../../app/Repository/Queries/Restaurante/Pedidos/ObtenerItemPedidoQuery.php)

## AutorizarSustitucionIngrediente

**Fuente:** [app/Interactors/Restaurante/Cocina/AutorizarSustitucionIngrediente.php](../../app/Interactors/Restaurante/Cocina/AutorizarSustitucionIngrediente.php)

**Operaciones públicas declaradas:**

```php
public function ejecutar(
        PedidoItem $item,
        int $varianteOriginalId,
        int $varianteSustitutaId,
        float $cantidadRequerida,
        ?float $cantidadUsada = null,
        ?int $usuarioId = null,
        ?string $motivo = null,
    ): SustitucionIngrediente
```

**Dependencias de aplicación:** [EstadoItemPedido](../../app/Enums/Restaurante/EstadoItemPedido.php); [ProductoVariante](../../app/Repository/Models/Catalogos/ProductoVariante.php); [PedidoItem](../../app/Repository/Models/Restaurante/PedidoItem.php); [SustitucionIngrediente](../../app/Repository/Models/Restaurante/SustitucionIngrediente.php); [ExistenciasCocinaRepositorio](../../app/Repository/Persistencia/Restaurante/ExistenciasCocinaRepositorio.php); [RestauranteRepositorioInterface](../../app/Repository/Persistencia/Restaurante/RestauranteRepositorioInterface.php); [ObtenerItemPedidoQuery](../../app/Repository/Queries/Restaurante/Pedidos/ObtenerItemPedidoQuery.php)

## ConfirmarProduccionCocina

**Fuente:** [app/Interactors/Restaurante/Cocina/ConfirmarProduccionCocina.php](../../app/Interactors/Restaurante/Cocina/ConfirmarProduccionCocina.php)

**Operaciones públicas declaradas:**

```php
public function plan(ProcesoCocina $proceso, int $ubicacionId): array
public function ejecutar(int $procesoId, int $varianteResultadoId, int $ubicacionId, float $cantidadObtenida, string $fechaVencimiento, ?int $usuarioId = null, ?string $confirmacion = null, ?array $seleccion = null, ?string $motivo = null): ProcesoCocina
```

**Dependencias de aplicación:** [MedidasCocina](../../app/BusinessLogic/Restaurante/Cocina/MedidasCocina.php); [SeleccionLotes](../../app/BusinessLogic/Restaurante/Cocina/SeleccionLotes.php); [EstadoLote](../../app/Enums/Inventario/EstadoLote.php); [ProductoVariante](../../app/Repository/Models/Catalogos/ProductoVariante.php); [ProcesoCocina](../../app/Repository/Models/Restaurante/ProcesoCocina.php); [ExistenciasCocinaRepositorio](../../app/Repository/Persistencia/Restaurante/ExistenciasCocinaRepositorio.php); [ProduccionCocinaRepositorio](../../app/Repository/Persistencia/Restaurante/ProduccionCocinaRepositorio.php)

## ConfirmarRetiroComanda

**Fuente:** [app/Interactors/Restaurante/Cocina/ConfirmarRetiroComanda.php](../../app/Interactors/Restaurante/Cocina/ConfirmarRetiroComanda.php)

**Operaciones públicas declaradas:**

```php
public function plan(PedidoItem $item): ?array
public function ejecutar(int $itemId, string $confirmacion, ?int $usuarioId, ?array $seleccion = null, ?string $motivo = null): void
```

**Dependencias de aplicación:** [SeleccionLotes](../../app/BusinessLogic/Restaurante/Cocina/SeleccionLotes.php); [EstadoItemPedido](../../app/Enums/Restaurante/EstadoItemPedido.php); [DescontarStockProductoPedido](../../app/Interactors/Restaurante/Pedidos/DescontarStockProductoPedido.php); [Ubicacion](../../app/Repository/Models/Catalogos/Ubicacion.php); [Espacio](../../app/Repository/Models/Espacios/Espacio.php); [PedidoItem](../../app/Repository/Models/Restaurante/PedidoItem.php); [ExistenciasCocinaRepositorio](../../app/Repository/Persistencia/Restaurante/ExistenciasCocinaRepositorio.php); [ObtenerItemPedidoQuery](../../app/Repository/Queries/Restaurante/Pedidos/ObtenerItemPedidoQuery.php)

## ConsumirExistenciasCocina

**Fuente:** [app/Interactors/Restaurante/Cocina/ConsumirExistenciasCocina.php](../../app/Interactors/Restaurante/Cocina/ConsumirExistenciasCocina.php)

**Operaciones públicas declaradas:**

```php
public function ejecutar(Collection $stocks, float $cantidad, array $contexto = [], bool $permitirNoDisponibles = false, ?array $seleccion = null): array
```

**Dependencias de aplicación:** [EstadoLote](../../app/Enums/Inventario/EstadoLote.php); [Ubicacion](../../app/Repository/Models/Catalogos/Ubicacion.php); [Stock](../../app/Repository/Models/Shared/Stock.php); [ExistenciasCocinaRepositorio](../../app/Repository/Persistencia/Restaurante/ExistenciasCocinaRepositorio.php)

## ConsumirIngredientesPedido

**Fuente:** [app/Interactors/Restaurante/Cocina/ConsumirIngredientesPedido.php](../../app/Interactors/Restaurante/Cocina/ConsumirIngredientesPedido.php)

**Operaciones públicas declaradas:**

```php
public function ejecutar(PedidoItem $item, ?int $usuarioId = null, ?array $seleccion = null, ?string $motivo = null): array
public function necesidades(PedidoItem $item): array
```

**Dependencias de aplicación:** [CalcularCantidadIngredienteReceta](../../app/BusinessLogic/Restaurante/Cocina/CalcularCantidadIngredienteReceta.php); [PedidoItem](../../app/Repository/Models/Restaurante/PedidoItem.php); [ExistenciasCocinaRepositorio](../../app/Repository/Persistencia/Restaurante/ExistenciasCocinaRepositorio.php); [RestauranteRepositorioInterface](../../app/Repository/Persistencia/Restaurante/RestauranteRepositorioInterface.php); [ObtenerIngredientesPedidoQuery](../../app/Repository/Queries/Restaurante/Pedidos/ObtenerIngredientesPedidoQuery.php); [ObtenerItemPedidoQuery](../../app/Repository/Queries/Restaurante/Pedidos/ObtenerItemPedidoQuery.php)

## CrearSolicitudAbastecimientoCocina

**Fuente:** [app/Interactors/Restaurante/Cocina/CrearSolicitudAbastecimientoCocina.php](../../app/Interactors/Restaurante/Cocina/CrearSolicitudAbastecimientoCocina.php)

**Operaciones públicas declaradas:**

```php
public function ejecutar(
        string $motivo,
        array $items,
        ?string $fechaNecesita = null,
        ?int $colaboradorId = null
    ): Solicitud
```

**Dependencias de aplicación:** [EstadoSolicitud](../../app/Enums/Compras/EstadoSolicitud.php); [NotificadorCompras](../../app/Notifications/Compras/NotificadorCompras.php); [Solicitud](../../app/Repository/Models/Compras/Solicitud.php); [RestauranteRepositorioInterface](../../app/Repository/Persistencia/Restaurante/RestauranteRepositorioInterface.php)

## DespacharSolicitudAbastecimientoCocina

**Fuente:** [app/Interactors/Restaurante/Cocina/DespacharSolicitudAbastecimientoCocina.php](../../app/Interactors/Restaurante/Cocina/DespacharSolicitudAbastecimientoCocina.php)

**Operaciones públicas declaradas:**

```php
public function ejecutar(
        Solicitud $solicitud,
        int $ubicacionOrigenId,
        ?int $ubicacionDestinoId = null,
        ?int $usuarioId = null,
        ?array $lotes = null,
        ?string $motivo = null,
    ): Solicitud
public function opciones(SolicitudItem $item, int $origenId): array
public function sugerencia(SolicitudItem $item, int $origenId, bool $bloquear = false): array
public function cantidad(SolicitudItem $item): float
```

**Dependencias de aplicación:** [EstadoSolicitud](../../app/Enums/Compras/EstadoSolicitud.php); [Ubicacion](../../app/Repository/Models/Catalogos/Ubicacion.php); [Solicitud](../../app/Repository/Models/Compras/Solicitud.php); [SolicitudItem](../../app/Repository/Models/Compras/SolicitudItem.php); [Stock](../../app/Repository/Models/Shared/Stock.php); [User](../../app/Repository/Models/User.php); [ExistenciasCocinaRepositorio](../../app/Repository/Persistencia/Restaurante/ExistenciasCocinaRepositorio.php); [RestauranteRepositorioInterface](../../app/Repository/Persistencia/Restaurante/RestauranteRepositorioInterface.php)

## GestionarBuffet

**Fuente:** [app/Interactors/Restaurante/Cocina/GestionarBuffet.php](../../app/Interactors/Restaurante/Cocina/GestionarBuffet.php)

**Operaciones públicas declaradas:**

```php
public function crear(array $data, ?int $usuarioId = null): Buffet
public function abastecer(int $buffetId, int $stockId, float $cantidad): Buffet
public function cerrar(int $buffetId, int $comensales, array $mediciones): Buffet
public function cargarCuenta(int $buffetId, int $cuentaId, int $personas, int $paquetes, ?int $usuarioId = null): Buffet
public function descartarSobrantes(int $buffetId, string $motivo): void
```

**Dependencias de aplicación:** [EstadoLote](../../app/Enums/Inventario/EstadoLote.php); [RegistrarDetalleCuenta](../../app/Interactors/Cuentas/Gestion/RegistrarDetalleCuenta.php); [Ubicacion](../../app/Repository/Models/Catalogos/Ubicacion.php); [Buffet](../../app/Repository/Models/Restaurante/Buffet.php); [BuffetRepositorio](../../app/Repository/Persistencia/Restaurante/BuffetRepositorio.php); [ExistenciasCocinaRepositorio](../../app/Repository/Persistencia/Restaurante/ExistenciasCocinaRepositorio.php)

## MarcarItemPedidoListo

**Fuente:** [app/Interactors/Restaurante/Cocina/MarcarItemPedidoListo.php](../../app/Interactors/Restaurante/Cocina/MarcarItemPedidoListo.php)

**Operaciones públicas declaradas:**

```php
public function ejecutar(int $itemId): ?PedidoItem
```

**Dependencias de aplicación:** [EstadoItemPedido](../../app/Enums/Restaurante/EstadoItemPedido.php); [EstadoPedido](../../app/Enums/Restaurante/EstadoPedido.php); [RecalcularTotalesPedido](../../app/Interactors/Restaurante/Pedidos/RecalcularTotalesPedido.php); [Pedido](../../app/Repository/Models/Restaurante/Pedido.php); [PedidoItem](../../app/Repository/Models/Restaurante/PedidoItem.php); [RestauranteRepositorioInterface](../../app/Repository/Persistencia/Restaurante/RestauranteRepositorioInterface.php); [ObtenerItemPedidoQuery](../../app/Repository/Queries/Restaurante/Pedidos/ObtenerItemPedidoQuery.php)

## MarcarItemServido

**Fuente:** [app/Interactors/Restaurante/Cocina/MarcarItemServido.php](../../app/Interactors/Restaurante/Cocina/MarcarItemServido.php)

**Operaciones públicas declaradas:**

```php
public function ejecutar(int $itemId): ?PedidoItem
```

**Dependencias de aplicación:** [EstadoItemPedido](../../app/Enums/Restaurante/EstadoItemPedido.php); [EstadoPedido](../../app/Enums/Restaurante/EstadoPedido.php); [RecalcularTotalesPedido](../../app/Interactors/Restaurante/Pedidos/RecalcularTotalesPedido.php); [Pedido](../../app/Repository/Models/Restaurante/Pedido.php); [PedidoItem](../../app/Repository/Models/Restaurante/PedidoItem.php); [RestauranteRepositorioInterface](../../app/Repository/Persistencia/Restaurante/RestauranteRepositorioInterface.php); [ObtenerItemPedidoQuery](../../app/Repository/Queries/Restaurante/Pedidos/ObtenerItemPedidoQuery.php)

## MarcarTodosItemsServidos

**Fuente:** [app/Interactors/Restaurante/Cocina/MarcarTodosItemsServidos.php](../../app/Interactors/Restaurante/Cocina/MarcarTodosItemsServidos.php)

**Operaciones públicas declaradas:**

```php
public function ejecutar(int $pedidoId): array
```

**Dependencias de aplicación:** [PedidoItem](../../app/Repository/Models/Restaurante/PedidoItem.php); [ObtenerItemPedidoQuery](../../app/Repository/Queries/Restaurante/Pedidos/ObtenerItemPedidoQuery.php)

## OrganizarServicioBuffet

**Fuente:** [app/Interactors/Restaurante/Cocina/OrganizarServicioBuffet.php](../../app/Interactors/Restaurante/Cocina/OrganizarServicioBuffet.php)

**Operaciones públicas declaradas:**

```php
public function crear(array $datos, string $servicio, array $menu, ?int $usuarioId = null): Buffet
public function autorizarBodegas(int $buffetId, array $ids): void
public function configurar(int $buffetId, string $servicio, array $menu): Buffet
```

**Dependencias de aplicación:** [Buffet](../../app/Repository/Models/Restaurante/Buffet.php); [BuffetRepositorio](../../app/Repository/Persistencia/Restaurante/BuffetRepositorio.php)

## ProcesarProcesoCocina

**Fuente:** [app/Interactors/Restaurante/Cocina/ProcesarProcesoCocina.php](../../app/Interactors/Restaurante/Cocina/ProcesarProcesoCocina.php)

**Operaciones públicas declaradas:**

```php
public function guardar(?ProcesoCocina $proceso, array $data, ?int $usuarioId = null): ProcesoCocina
```

**Dependencias de aplicación:** [CalcularCostoProcesoCocina](../../app/BusinessLogic/Restaurante/Cocina/CalcularCostoProcesoCocina.php); [UbicacionCocina](../../app/Enums/Restaurante/UbicacionCocina.php); [ProcesoCocina](../../app/Repository/Models/Restaurante/ProcesoCocina.php); [RestauranteRepositorioInterface](../../app/Repository/Persistencia/Restaurante/RestauranteRepositorioInterface.php)

## RecibirDespachoCocina

**Fuente:** [app/Interactors/Restaurante/Cocina/RecibirDespachoCocina.php](../../app/Interactors/Restaurante/Cocina/RecibirDespachoCocina.php)

**Operaciones públicas declaradas:**

```php
public function ejecutar(int $id, float $cantidad, float $pendienteEsperado, int $usuarioId, ?string $observaciones = null): void
```

**Dependencias de aplicación:** [EstadoLote](../../app/Enums/Inventario/EstadoLote.php); [DespachoCocinaRepositorio](../../app/Repository/Persistencia/Restaurante/DespachoCocinaRepositorio.php); [ExistenciasCocinaRepositorio](../../app/Repository/Persistencia/Restaurante/ExistenciasCocinaRepositorio.php)

## ReenviarItemsPendientesACocina

**Fuente:** [app/Interactors/Restaurante/Cocina/ReenviarItemsPendientesACocina.php](../../app/Interactors/Restaurante/Cocina/ReenviarItemsPendientesACocina.php)

**Operaciones públicas declaradas:**

```php
public function ejecutar(Pedido $pedido): Pedido
```

**Dependencias de aplicación:** [EstadoItemPedido](../../app/Enums/Restaurante/EstadoItemPedido.php); [PedidoEnviadoACocina](../../app/Events/Restaurante/PedidoEnviadoACocina.php); [RegistrarDetalleCuenta](../../app/Interactors/Cuentas/Gestion/RegistrarDetalleCuenta.php); [BloquearItemsPorFaltaStock](../../app/Interactors/Restaurante/Pedidos/BloquearItemsPorFaltaStock.php); [RecalcularTotalesPedido](../../app/Interactors/Restaurante/Pedidos/RecalcularTotalesPedido.php); [NotificadorRestaurante](../../app/Notifications/Restaurante/NotificadorRestaurante.php); [Cuenta](../../app/Repository/Models/Cuentas/Cuenta.php); [Pedido](../../app/Repository/Models/Restaurante/Pedido.php); [RestauranteRepositorioInterface](../../app/Repository/Persistencia/Restaurante/RestauranteRepositorioInterface.php)

## RegistrarMermaCocina

**Fuente:** [app/Interactors/Restaurante/Cocina/RegistrarMermaCocina.php](../../app/Interactors/Restaurante/Cocina/RegistrarMermaCocina.php)

**Operaciones públicas declaradas:**

```php
public function ejecutar(string $fecha, int $ubicacionId, array $items, ?int $usuarioId = null): array
```

**Dependencias de aplicación:** [ExistenciasCocinaRepositorio](../../app/Repository/Persistencia/Restaurante/ExistenciasCocinaRepositorio.php)

## RegistrarProcesoCocina

**Fuente:** [app/Interactors/Restaurante/Cocina/RegistrarProcesoCocina.php](../../app/Interactors/Restaurante/Cocina/RegistrarProcesoCocina.php)

**Operaciones públicas declaradas:**

```php
public function ejecutar(array $data): ProcesoCocina
```

**Dependencias de aplicación:** [UbicacionCocina](../../app/Enums/Restaurante/UbicacionCocina.php); [ProcesoCocina](../../app/Repository/Models/Restaurante/ProcesoCocina.php); [RestauranteRepositorioInterface](../../app/Repository/Persistencia/Restaurante/RestauranteRepositorioInterface.php)

## RegistrarReglaTransformacionMateriaPrima

**Fuente:** [app/Interactors/Restaurante/Cocina/RegistrarReglaTransformacionMateriaPrima.php](../../app/Interactors/Restaurante/Cocina/RegistrarReglaTransformacionMateriaPrima.php)

**Operaciones públicas declaradas:**

```php
public function ejecutar(array $datos): RecetaTransformacionMateriaPrima
```

**Dependencias de aplicación:** [RecetaTransformacionMateriaPrima](../../app/Repository/Models/Restaurante/RecetaTransformacionMateriaPrima.php); [RecetaTransformacionMateriaPrimaRepositorioInterface](../../app/Repository/Persistencia/Restaurante/RecetaTransformacionMateriaPrimaRepositorioInterface.php)

## ReimprimirComanda

**Fuente:** [app/Interactors/Restaurante/Cocina/ReimprimirComanda.php](../../app/Interactors/Restaurante/Cocina/ReimprimirComanda.php)

**Operaciones públicas declaradas:**

```php
public function ejecutar(int $pedidoId): Pedido
```

**Dependencias de aplicación:** [ReimprimirComandaAction](../../app/Actions/Restaurante/Cocina/ReimprimirComandaAction.php); [Pedido](../../app/Repository/Models/Restaurante/Pedido.php)

## ResolverSolicitudAbastecimientoCocina

**Fuente:** [app/Interactors/Restaurante/Cocina/ResolverSolicitudAbastecimientoCocina.php](../../app/Interactors/Restaurante/Cocina/ResolverSolicitudAbastecimientoCocina.php)

**Operaciones públicas declaradas:**

```php
public function ejecutar(Solicitud $solicitud, ?int $usuarioId = null, ?string $confirmacion = null): Solicitud
public function plan(Solicitud $solicitud, ?int $destinoId = null): array
```

**Dependencias de aplicación:** [EstadoSolicitud](../../app/Enums/Compras/EstadoSolicitud.php); [NotificadorCompras](../../app/Notifications/Compras/NotificadorCompras.php); [Solicitud](../../app/Repository/Models/Compras/Solicitud.php); [SolicitudItem](../../app/Repository/Models/Compras/SolicitudItem.php); [User](../../app/Repository/Models/User.php); [ExistenciasCocinaRepositorio](../../app/Repository/Persistencia/Restaurante/ExistenciasCocinaRepositorio.php); [RestauranteRepositorioInterface](../../app/Repository/Persistencia/Restaurante/RestauranteRepositorioInterface.php)

## SustituirIngredienteEnPreparacion

**Fuente:** [app/Interactors/Restaurante/Cocina/SustituirIngredienteEnPreparacion.php](../../app/Interactors/Restaurante/Cocina/SustituirIngredienteEnPreparacion.php)

**Operaciones públicas declaradas:**

```php
public function opciones(PedidoItem $item): array
public function ejecutar(int $itemId, int $originalId, int $sustitutaId, float $cantidadUsada, int $usuarioId, string $motivo): void
```

**Dependencias de aplicación:** [CalcularCantidadIngredienteReceta](../../app/BusinessLogic/Restaurante/Cocina/CalcularCantidadIngredienteReceta.php); [EstadoItemPedido](../../app/Enums/Restaurante/EstadoItemPedido.php); [PedidoItem](../../app/Repository/Models/Restaurante/PedidoItem.php); [ObtenerIngredientesPedidoQuery](../../app/Repository/Queries/Restaurante/Pedidos/ObtenerIngredientesPedidoQuery.php); [ObtenerItemPedidoQuery](../../app/Repository/Queries/Restaurante/Pedidos/ObtenerItemPedidoQuery.php)

## TransformarMateriaPrimaCocina

**Fuente:** [app/Interactors/Restaurante/Cocina/TransformarMateriaPrimaCocina.php](../../app/Interactors/Restaurante/Cocina/TransformarMateriaPrimaCocina.php)

**Operaciones públicas declaradas:**

```php
public function plan(int $varianteId, int $ubicacionId, float $cantidad): array
public function ejecutar(array $data, ?int $usuarioId = null): TransformacionMateriaPrima
```

**Dependencias de aplicación:** [MedidasCocina](../../app/BusinessLogic/Restaurante/Cocina/MedidasCocina.php); [SeleccionLotes](../../app/BusinessLogic/Restaurante/Cocina/SeleccionLotes.php); [TipoProducto](../../app/Enums/Catalogos/TipoProducto.php); [EstadoLote](../../app/Enums/Inventario/EstadoLote.php); [Producto](../../app/Repository/Models/Catalogos/Producto.php); [ProductoVariante](../../app/Repository/Models/Catalogos/ProductoVariante.php); [Ubicacion](../../app/Repository/Models/Catalogos/Ubicacion.php); [TransformacionMateriaPrima](../../app/Repository/Models/Restaurante/TransformacionMateriaPrima.php); [Stock](../../app/Repository/Models/Shared/Stock.php); [ExistenciasCocinaRepositorio](../../app/Repository/Persistencia/Restaurante/ExistenciasCocinaRepositorio.php); [RestauranteRepositorioInterface](../../app/Repository/Persistencia/Restaurante/RestauranteRepositorioInterface.php)

## TrasladarExistenciasCocina

**Fuente:** [app/Interactors/Restaurante/Cocina/TrasladarExistenciasCocina.php](../../app/Interactors/Restaurante/Cocina/TrasladarExistenciasCocina.php)

**Operaciones públicas declaradas:**

```php
public function ejecutar(int $varianteId, int $origenId, int $destinoId, float $cantidad, array $contexto = [], ?int $stockId = null): void
```

**Dependencias de aplicación:** [EstadoLote](../../app/Enums/Inventario/EstadoLote.php); [DespachoCocinaRepositorio](../../app/Repository/Persistencia/Restaurante/DespachoCocinaRepositorio.php); [ExistenciasCocinaRepositorio](../../app/Repository/Persistencia/Restaurante/ExistenciasCocinaRepositorio.php)

## AbrirCuentaYConsumoRestaurante

**Fuente:** [app/Interactors/Restaurante/Cuentas/AbrirCuentaYConsumoRestaurante.php](../../app/Interactors/Restaurante/Cuentas/AbrirCuentaYConsumoRestaurante.php)

**Operaciones públicas declaradas:**

```php
public function ejecutar(Pedido $pedido, ?int $usuarioId = null): array
```

**Dependencias de aplicación:** [TipoCuenta](../../app/Enums/Cuentas/TipoCuenta.php); [AbrirCuenta](../../app/Interactors/Cuentas/Gestion/AbrirCuenta.php); [TransferirPedidoACuenta](../../app/Interactors/Cuentas/Gestion/TransferirPedidoACuenta.php); [AsignarCuentaAPedido](../../app/Interactors/Restaurante/Pedidos/AsignarCuentaAPedido.php); [Cuenta](../../app/Repository/Models/Cuentas/Cuenta.php); [CuentaDetalle](../../app/Repository/Models/Cuentas/CuentaDetalle.php); [Pedido](../../app/Repository/Models/Restaurante/Pedido.php)

## AplicarDescuentoCuenta

**Fuente:** [app/Interactors/Restaurante/Cuentas/AplicarDescuentoCuenta.php](../../app/Interactors/Restaurante/Cuentas/AplicarDescuentoCuenta.php)

**Operaciones públicas declaradas:**

```php
public function ejecutar(
        int $pedidoId,
        float $descuentoPorcentaje = 0.0,
        float $descuentoMonto = 0.0,
        ?string $motivo = null,
        ?int $usuarioId = null
    ): Pedido
```

**Dependencias de aplicación:** [BaseCalculo](../../app/Enums/Cuentas/BaseCalculo.php); [ModoCargo](../../app/Enums/Cuentas/ModoCargo.php); [TipoCargo](../../app/Enums/Cuentas/TipoCargo.php); [EstadoGeneral](../../app/Enums/Shared/EstadoGeneral.php); [RecalcularCuenta](../../app/Interactors/Cuentas/Gestion/RecalcularCuenta.php); [Cuenta](../../app/Repository/Models/Cuentas/Cuenta.php); [CuentaCargo](../../app/Repository/Models/Cuentas/CuentaCargo.php); [Pedido](../../app/Repository/Models/Restaurante/Pedido.php); [CuentaRepositorioInterface](../../app/Repository/Persistencia/Cuentas/CuentaRepositorioInterface.php); [RestauranteRepositorioInterface](../../app/Repository/Persistencia/Restaurante/RestauranteRepositorioInterface.php)

## CambiarEstadoMesa

**Fuente:** [app/Interactors/Restaurante/Mesas/CambiarEstadoMesa.php](../../app/Interactors/Restaurante/Mesas/CambiarEstadoMesa.php)

**Operaciones públicas declaradas:**

```php
public function ejecutar(
        int $mesaId,
        EstadoEspacio $estado,
        MotivoTransicionMesa $motivo = MotivoTransicionMesa::Manual,
    ): Espacio
```

**Dependencias de aplicación:** [ValidarTransicionMesa](../../app/BusinessLogic/Restaurante/Mesas/ValidarTransicionMesa.php); [EstadoEspacio](../../app/Enums/HabitacionesEspacios/EstadoEspacio.php); [MotivoTransicionMesa](../../app/Enums/Restaurante/MotivoTransicionMesa.php); [RegistrarSolicitudLimpieza](../../app/Interactors/Limpieza/Ejecucion/RegistrarSolicitudLimpieza.php); [Espacio](../../app/Repository/Models/Espacios/Espacio.php); [RestauranteRepositorioInterface](../../app/Repository/Persistencia/Restaurante/RestauranteRepositorioInterface.php); [ObtenerMesaQuery](../../app/Repository/Queries/Restaurante/Mesas/ObtenerMesaQuery.php)

## CancelarReservaMesa

**Fuente:** [app/Interactors/Restaurante/Mesas/CancelarReservaMesa.php](../../app/Interactors/Restaurante/Mesas/CancelarReservaMesa.php)

**Operaciones públicas declaradas:**

```php
public function ejecutar(int $mesaId, ?string $motivo = null): void
```

**Dependencias de aplicación:** [EstadoEspacio](../../app/Enums/HabitacionesEspacios/EstadoEspacio.php); [EstadoReserva](../../app/Enums/Reservas/EstadoReserva.php); [MotivoTransicionMesa](../../app/Enums/Restaurante/MotivoTransicionMesa.php); [Espacio](../../app/Repository/Models/Espacios/Espacio.php); [Reserva](../../app/Repository/Models/Reservas/Reserva.php); [ReservaRepositorioInterface](../../app/Repository/Persistencia/Reservas/ReservaRepositorioInterface.php); [RestauranteRepositorioInterface](../../app/Repository/Persistencia/Restaurante/RestauranteRepositorioInterface.php); [ObtenerReservasVigentesMesaQuery](../../app/Repository/Queries/Restaurante/Mesas/ObtenerReservasVigentesMesaQuery.php)

## ConfirmarLlegadaReservaMesa

**Fuente:** [app/Interactors/Restaurante/Mesas/ConfirmarLlegadaReservaMesa.php](../../app/Interactors/Restaurante/Mesas/ConfirmarLlegadaReservaMesa.php)

**Operaciones públicas declaradas:**

```php
public function ejecutar(int $mesaId, ?int $meseroId = null): Pedido
```

**Dependencias de aplicación:** [EstadoEspacio](../../app/Enums/HabitacionesEspacios/EstadoEspacio.php); [EstadoReserva](../../app/Enums/Reservas/EstadoReserva.php); [MotivoTransicionMesa](../../app/Enums/Restaurante/MotivoTransicionMesa.php); [AbrirPedidoMesa](../../app/Interactors/Restaurante/Pedidos/AbrirPedidoMesa.php); [EnviarPedidoACocina](../../app/Interactors/Restaurante/Pedidos/EnviarPedidoACocina.php); [Pedido](../../app/Repository/Models/Restaurante/Pedido.php); [CuentaRepositorioInterface](../../app/Repository/Persistencia/Cuentas/CuentaRepositorioInterface.php); [ReservaRepositorioInterface](../../app/Repository/Persistencia/Reservas/ReservaRepositorioInterface.php); [RestauranteRepositorioInterface](../../app/Repository/Persistencia/Restaurante/RestauranteRepositorioInterface.php); [BloquearLlegadaReservaMesaQuery](../../app/Repository/Queries/Restaurante/Mesas/BloquearLlegadaReservaMesaQuery.php); [ObtenerReservasVigentesMesaQuery](../../app/Repository/Queries/Restaurante/Mesas/ObtenerReservasVigentesMesaQuery.php); [ObtenerDatosPedidoFormQuery](../../app/Repository/Queries/Restaurante/Pedidos/ObtenerDatosPedidoFormQuery.php)

## CrearReservaMesaPublica

**Fuente:** [app/Interactors/Restaurante/Mesas/CrearReservaMesaPublica.php](../../app/Interactors/Restaurante/Mesas/CrearReservaMesaPublica.php)

**Operaciones públicas declaradas:**

```php
public function ejecutar(array $datos): array
```

**Dependencias de aplicación:** [ConstruirUrlWhatsapp](../../app/Actions/Restaurante/ConstruirUrlWhatsapp.php); [ResolverUnionMesasAuto](../../app/BusinessLogic/Restaurante/Mesas/ResolverUnionMesasAuto.php); [VerificarRestauranteActivo](../../app/BusinessLogic/Restaurante/Mesas/VerificarRestauranteActivo.php); [PasarelaCodigo](../../app/Enums/Facturacion/PasarelaCodigo.php); [TipoPagoReserva](../../app/Enums/Reservas/TipoPagoReserva.php); [TipoReserva](../../app/Enums/Reservas/TipoReserva.php); [CrearReserva](../../app/Interactors/Reservas/Gestion/CrearReserva.php); [RegistrarClienteRapido](../../app/Interactors/Restaurante/Pedidos/RegistrarClienteRapido.php); [Cliente](../../app/Repository/Models/Clientes/Cliente.php); [Espacio](../../app/Repository/Models/Espacios/Espacio.php); [Reserva](../../app/Repository/Models/Reservas/Reserva.php); [ObtenerMesaQuery](../../app/Repository/Queries/Restaurante/Mesas/ObtenerMesaQuery.php); [ObtenerMesasActivasQuery](../../app/Repository/Queries/Restaurante/Mesas/ObtenerMesasActivasQuery.php); [ObtenerPreordenPublicaQuery](../../app/Repository/Queries/Restaurante/Pedidos/ObtenerPreordenPublicaQuery.php)

## MoverCuentaMesa

**Fuente:** [app/Interactors/Restaurante/Mesas/MoverCuentaMesa.php](../../app/Interactors/Restaurante/Mesas/MoverCuentaMesa.php)

**Operaciones públicas declaradas:**

```php
public function ejecutar(int $mesaOrigenId, int $mesaDestinoId): void
```

**Dependencias de aplicación:** [ValidarTransicionMesa](../../app/BusinessLogic/Restaurante/Mesas/ValidarTransicionMesa.php); [EstadoEspacio](../../app/Enums/HabitacionesEspacios/EstadoEspacio.php); [MotivoTransicionMesa](../../app/Enums/Restaurante/MotivoTransicionMesa.php); [Espacio](../../app/Repository/Models/Espacios/Espacio.php); [RestauranteRepositorioInterface](../../app/Repository/Persistencia/Restaurante/RestauranteRepositorioInterface.php)

## ObtenerMesasDisponibles

**Fuente:** [app/Interactors/Restaurante/Mesas/ObtenerMesasDisponibles.php](../../app/Interactors/Restaurante/Mesas/ObtenerMesasDisponibles.php)

**Operaciones públicas declaradas:**

```php
public function ejecutar(
        string $fecha,
        string $hora = '13:00',
        int $duracionHoras = 1,
        int $comensales = 2,
    ): array
```

**Dependencias de aplicación:** [ResolverUnionMesasAuto](../../app/BusinessLogic/Restaurante/Mesas/ResolverUnionMesasAuto.php); [ControlDisponibilidad](../../app/Enums/Reservas/ControlDisponibilidad.php); [TipoReserva](../../app/Enums/Reservas/TipoReserva.php); [MesaDisponiblePresenter](../../app/Presenters/Restaurante/MesaDisponiblePresenter.php); [Espacio](../../app/Repository/Models/Espacios/Espacio.php); [ReservaRepositorioInterface](../../app/Repository/Persistencia/Reservas/ReservaRepositorioInterface.php); [DisponibilidadRecursoQuery](../../app/Repository/Queries/Reservas/DisponibilidadRecursoQuery.php); [ObtenerMesasActivasQuery](../../app/Repository/Queries/Restaurante/Mesas/ObtenerMesasActivasQuery.php)

## ProcesarNoShowsRestaurante

**Fuente:** [app/Interactors/Restaurante/Mesas/ProcesarNoShowsRestaurante.php](../../app/Interactors/Restaurante/Mesas/ProcesarNoShowsRestaurante.php)

**Operaciones públicas declaradas:**

```php
public function ejecutar(int $minutosTolerancia = 30): int
```

**Dependencias de aplicación:** [ValidarTransicionMesa](../../app/BusinessLogic/Restaurante/Mesas/ValidarTransicionMesa.php); [EstadoEspacio](../../app/Enums/HabitacionesEspacios/EstadoEspacio.php); [EstadoReserva](../../app/Enums/Reservas/EstadoReserva.php); [MotivoTransicionMesa](../../app/Enums/Restaurante/MotivoTransicionMesa.php); [Espacio](../../app/Repository/Models/Espacios/Espacio.php); [ReservaRepositorioInterface](../../app/Repository/Persistencia/Reservas/ReservaRepositorioInterface.php); [RestauranteRepositorioInterface](../../app/Repository/Persistencia/Restaurante/RestauranteRepositorioInterface.php)

## ReasignarMesaReserva

**Fuente:** [app/Interactors/Restaurante/Mesas/ReasignarMesaReserva.php](../../app/Interactors/Restaurante/Mesas/ReasignarMesaReserva.php)

**Operaciones públicas declaradas:**

```php
public function ejecutar(Reserva $reserva, int $nuevaMesaPrincipalId): Espacio
```

**Dependencias de aplicación:** [NormalizarMetaDatosAction](../../app/Actions/Restaurante/NormalizarMetaDatosAction.php); [ResolverUnionMesasAuto](../../app/BusinessLogic/Restaurante/Mesas/ResolverUnionMesasAuto.php); [ValidarTransicionMesa](../../app/BusinessLogic/Restaurante/Mesas/ValidarTransicionMesa.php); [EstadoEspacio](../../app/Enums/HabitacionesEspacios/EstadoEspacio.php); [MotivoTransicionMesa](../../app/Enums/Restaurante/MotivoTransicionMesa.php); [Espacio](../../app/Repository/Models/Espacios/Espacio.php); [Reserva](../../app/Repository/Models/Reservas/Reserva.php); [ReservaRepositorioInterface](../../app/Repository/Persistencia/Reservas/ReservaRepositorioInterface.php); [RestauranteRepositorioInterface](../../app/Repository/Persistencia/Restaurante/RestauranteRepositorioInterface.php)

## SepararMesas

**Fuente:** [app/Interactors/Restaurante/Mesas/SepararMesas.php](../../app/Interactors/Restaurante/Mesas/SepararMesas.php)

**Operaciones públicas declaradas:**

```php
public function ejecutar(int $mesaId): void
```

**Dependencias de aplicación:** [NormalizarMetaDatosAction](../../app/Actions/Restaurante/NormalizarMetaDatosAction.php); [ValidarTransicionMesa](../../app/BusinessLogic/Restaurante/Mesas/ValidarTransicionMesa.php); [EstadoEspacio](../../app/Enums/HabitacionesEspacios/EstadoEspacio.php); [MotivoTransicionMesa](../../app/Enums/Restaurante/MotivoTransicionMesa.php); [Espacio](../../app/Repository/Models/Espacios/Espacio.php); [RestauranteRepositorioInterface](../../app/Repository/Persistencia/Restaurante/RestauranteRepositorioInterface.php)

## UnirMesas

**Fuente:** [app/Interactors/Restaurante/Mesas/UnirMesas.php](../../app/Interactors/Restaurante/Mesas/UnirMesas.php)

**Operaciones públicas declaradas:**

```php
public function ejecutar(
        int $mesaPrincipalId,
        array $mesasSecundariasIds,
        ?int $reservaId = null,
        string $motivo = 'uso_inmediato'
    ): void
```

**Dependencias de aplicación:** [NormalizarMetaDatosAction](../../app/Actions/Restaurante/NormalizarMetaDatosAction.php); [ValidarTransicionMesa](../../app/BusinessLogic/Restaurante/Mesas/ValidarTransicionMesa.php); [EstadoEspacio](../../app/Enums/HabitacionesEspacios/EstadoEspacio.php); [EstadoReserva](../../app/Enums/Reservas/EstadoReserva.php); [MotivoTransicionMesa](../../app/Enums/Restaurante/MotivoTransicionMesa.php); [Espacio](../../app/Repository/Models/Espacios/Espacio.php); [RestauranteRepositorioInterface](../../app/Repository/Persistencia/Restaurante/RestauranteRepositorioInterface.php)

## ObtenerRestaurante

**Fuente:** [app/Interactors/Restaurante/ObtenerRestaurante.php](../../app/Interactors/Restaurante/ObtenerRestaurante.php)

**Operaciones públicas declaradas:**

```php
public function execute(): array
public function ejecutar(): array
```

**Dependencias de aplicación:** [RestaurantePresenter](../../app/Presenters/Restaurante/RestaurantePresenter.php); [RestauranteRepositorioInterface](../../app/Repository/Persistencia/Restaurante/RestauranteRepositorioInterface.php)

## AbrirPedidoMesa

**Fuente:** [app/Interactors/Restaurante/Pedidos/AbrirPedidoMesa.php](../../app/Interactors/Restaurante/Pedidos/AbrirPedidoMesa.php)

**Operaciones públicas declaradas:**

```php
public function ejecutar(
        ?Espacio $mesa = null,
        ?int $meseroId = null,
        ?int $clienteId = null,
        ?string $notas = null,
        array $items = [],
    ): Pedido
```

**Dependencias de aplicación:** [ValidarEspacioOperativoConActivo](../../app/BusinessLogic/Espacios/ValidarEspacioOperativoConActivo.php); [ValidarTransicionMesa](../../app/BusinessLogic/Restaurante/Mesas/ValidarTransicionMesa.php); [AsignarClienteTemporal](../../app/BusinessLogic/Restaurante/Pedidos/AsignarClienteTemporal.php); [EstadoEspacio](../../app/Enums/HabitacionesEspacios/EstadoEspacio.php); [AreaCocina](../../app/Enums/Restaurante/AreaCocina.php); [EstadoItemPedido](../../app/Enums/Restaurante/EstadoItemPedido.php); [EstadoPedido](../../app/Enums/Restaurante/EstadoPedido.php); [MotivoTransicionMesa](../../app/Enums/Restaurante/MotivoTransicionMesa.php); [Espacio](../../app/Repository/Models/Espacios/Espacio.php); [Pedido](../../app/Repository/Models/Restaurante/Pedido.php); [Plato](../../app/Repository/Models/Restaurante/Plato.php); [RestauranteRepositorioInterface](../../app/Repository/Persistencia/Restaurante/RestauranteRepositorioInterface.php)

## AplicarPagoPedidoStripe

**Fuente:** [app/Interactors/Restaurante/Pedidos/AplicarPagoPedidoStripe.php](../../app/Interactors/Restaurante/Pedidos/AplicarPagoPedidoStripe.php)

**Operaciones públicas declaradas:**

```php
public function ejecutar(int $pedidoId, string $referencia, array $intent, array $webhook = []): PagoTransaccion
```

**Dependencias de aplicación:** [StripeMontoMenorUnidad](../../app/Actions/Facturacion/StripeMontoMenorUnidad.php); [EstadoPedido](../../app/Enums/Restaurante/EstadoPedido.php); [ConfirmarPagoPasarela](../../app/Interactors/Facturacion/ConfirmarPagoPasarela.php); [PagoTransaccion](../../app/Repository/Models/Facturacion/PagoTransaccion.php); [PagoTransaccionPersistencia](../../app/Repository/Persistencia/Facturacion/PagoTransaccionPersistencia.php); [ObtenerTransaccionPorReferenciaQuery](../../app/Repository/Queries/Facturacion/ObtenerTransaccionPorReferenciaQuery.php); [ObtenerPedidoParaConfirmacionPagoQuery](../../app/Repository/Queries/Restaurante/Pedidos/ObtenerPedidoParaConfirmacionPagoQuery.php)

## AsignarCuentaAPedido

**Fuente:** [app/Interactors/Restaurante/Pedidos/AsignarCuentaAPedido.php](../../app/Interactors/Restaurante/Pedidos/AsignarCuentaAPedido.php)

**Operaciones públicas declaradas:**

```php
public function ejecutar(Pedido $pedido, int $cuentaId): Pedido
```

**Dependencias de aplicación:** [Pedido](../../app/Repository/Models/Restaurante/Pedido.php); [RestauranteRepositorioInterface](../../app/Repository/Persistencia/Restaurante/RestauranteRepositorioInterface.php)

## BloquearItemsPorFaltaStock

**Fuente:** [app/Interactors/Restaurante/Pedidos/BloquearItemsPorFaltaStock.php](../../app/Interactors/Restaurante/Pedidos/BloquearItemsPorFaltaStock.php)

**Operaciones públicas declaradas:**

```php
public function ejecutar(Pedido $pedido): array
```

**Dependencias de aplicación:** [EstadoItemPedido](../../app/Enums/Restaurante/EstadoItemPedido.php); [Pedido](../../app/Repository/Models/Restaurante/Pedido.php); [PedidoItem](../../app/Repository/Models/Restaurante/PedidoItem.php); [RestauranteRepositorioInterface](../../app/Repository/Persistencia/Restaurante/RestauranteRepositorioInterface.php); [AnalizarFaltantesPedidoCocina](../../app/Repository/Queries/Restaurante/Cocina/AnalizarFaltantesPedidoCocina.php)

## CancelarPedido

**Fuente:** [app/Interactors/Restaurante/Pedidos/CancelarPedido.php](../../app/Interactors/Restaurante/Pedidos/CancelarPedido.php)

**Operaciones públicas declaradas:**

```php
public function ejecutar(Pedido $pedido): Pedido
```

**Dependencias de aplicación:** [ValidarTransicionPedido](../../app/BusinessLogic/Restaurante/Validaciones/ValidarTransicionPedido.php); [EstadoTransaccionPago](../../app/Enums/Facturacion/EstadoTransaccionPago.php); [EstadoEspacio](../../app/Enums/HabitacionesEspacios/EstadoEspacio.php); [EstadoItemPedido](../../app/Enums/Restaurante/EstadoItemPedido.php); [EstadoPedido](../../app/Enums/Restaurante/EstadoPedido.php); [MotivoTransicionMesa](../../app/Enums/Restaurante/MotivoTransicionMesa.php); [EstadoGeneral](../../app/Enums/Shared/EstadoGeneral.php); [RecalcularCuenta](../../app/Interactors/Cuentas/Gestion/RecalcularCuenta.php); [AnularItemPedido](../../app/Interactors/Restaurante/Cocina/AnularItemPedido.php); [CambiarEstadoMesa](../../app/Interactors/Restaurante/Mesas/CambiarEstadoMesa.php); [NotificadorRestaurante](../../app/Notifications/Restaurante/NotificadorRestaurante.php); [Pedido](../../app/Repository/Models/Restaurante/Pedido.php); [CuentaRepositorioInterface](../../app/Repository/Persistencia/Cuentas/CuentaRepositorioInterface.php); [RestauranteRepositorioInterface](../../app/Repository/Persistencia/Restaurante/RestauranteRepositorioInterface.php); [ObtenerCargoEnvioPedidoQuery](../../app/Repository/Queries/Restaurante/Pedidos/ObtenerCargoEnvioPedidoQuery.php); [ObtenerPedidoParaConfirmacionPagoQuery](../../app/Repository/Queries/Restaurante/Pedidos/ObtenerPedidoParaConfirmacionPagoQuery.php); [ObtenerSeguimientoPedidoQuery](../../app/Repository/Queries/Restaurante/Pedidos/ObtenerSeguimientoPedidoQuery.php); [StripePaymentIntentClient](../../app/WebServices/Stripe/StripePaymentIntentClient.php)

## CargarPedidoACuenta

**Fuente:** [app/Interactors/Restaurante/Pedidos/CargarPedidoACuenta.php](../../app/Interactors/Restaurante/Pedidos/CargarPedidoACuenta.php)

**Operaciones públicas declaradas:**

```php
public function ejecutar(
        Pedido $pedido,
        Cuenta $cuenta,
        ?int $usuarioId = null,
    ): Cuenta
```

**Dependencias de aplicación:** [ValidarTransicionPedido](../../app/BusinessLogic/Restaurante/Validaciones/ValidarTransicionPedido.php); [EstadoPedido](../../app/Enums/Restaurante/EstadoPedido.php); [RegistrarDetalleCuenta](../../app/Interactors/Cuentas/Gestion/RegistrarDetalleCuenta.php); [NotificadorRestaurante](../../app/Notifications/Restaurante/NotificadorRestaurante.php); [Cuenta](../../app/Repository/Models/Cuentas/Cuenta.php); [Pedido](../../app/Repository/Models/Restaurante/Pedido.php); [RestauranteRepositorioInterface](../../app/Repository/Persistencia/Restaurante/RestauranteRepositorioInterface.php)

## CerrarPedidoMesa

**Fuente:** [app/Interactors/Restaurante/Pedidos/CerrarPedidoMesa.php](../../app/Interactors/Restaurante/Pedidos/CerrarPedidoMesa.php)

**Operaciones públicas declaradas:**

```php
public function ejecutar(
        Pedido $pedido,
        bool $cargarAHabitacion = false,
        ?Cuenta $cuentaEstancia = null,
        ?int $usuarioId = null,
        ?MetodoPago $metodoPago = null,
        ?float $montoRecibido = null,
        ?string $referenciaPago = null,
        ?int $clienteId = null,
        ?int $monedaId = null,
    ): Pedido
```

**Dependencias de aplicación:** [ConvertirMoneda](../../app/BusinessLogic/Monedas/ConvertirMoneda.php); [ResolverMonedaCobro](../../app/BusinessLogic/Restaurante/Cobro/ResolverMonedaCobro.php); [ValidarMetodoPago](../../app/BusinessLogic/Restaurante/Cobro/ValidarMetodoPago.php); [CalcularTotalesCuenta](../../app/BusinessLogic/Restaurante/Cuentas/CalcularTotalesCuenta.php); [ValidarMontoSuficienteCobro](../../app/BusinessLogic/Restaurante/Validaciones/ValidarMontoSuficienteCobro.php); [ValidarTransicionPedido](../../app/BusinessLogic/Restaurante/Validaciones/ValidarTransicionPedido.php); [EstadoPago](../../app/Enums/Cuentas/EstadoPago.php); [MetodoPago](../../app/Enums/Cuentas/MetodoPago.php); [TipoCuenta](../../app/Enums/Cuentas/TipoCuenta.php); [EstadoEspacio](../../app/Enums/HabitacionesEspacios/EstadoEspacio.php); [EstadoPedido](../../app/Enums/Restaurante/EstadoPedido.php); [MotivoTransicionMesa](../../app/Enums/Restaurante/MotivoTransicionMesa.php); [RegistrarPagoCuenta](../../app/Interactors/Cuentas/Cobros/RegistrarPagoCuenta.php); [AbrirCuenta](../../app/Interactors/Cuentas/Gestion/AbrirCuenta.php); [CerrarCuentaYGenerarVenta](../../app/Interactors/Cuentas/Gestion/CerrarCuentaYGenerarVenta.php); [RegistrarDetalleCuenta](../../app/Interactors/Cuentas/Gestion/RegistrarDetalleCuenta.php); [RegistrarSolicitudLimpieza](../../app/Interactors/Limpieza/Ejecucion/RegistrarSolicitudLimpieza.php); [CambiarEstadoMesa](../../app/Interactors/Restaurante/Mesas/CambiarEstadoMesa.php); [Cuenta](../../app/Repository/Models/Cuentas/Cuenta.php); [Espacio](../../app/Repository/Models/Espacios/Espacio.php); [Pedido](../../app/Repository/Models/Restaurante/Pedido.php); [CuentaRepositorioInterface](../../app/Repository/Persistencia/Cuentas/CuentaRepositorioInterface.php); [RestauranteRepositorioInterface](../../app/Repository/Persistencia/Restaurante/RestauranteRepositorioInterface.php); [ObtenerPedidoParaConfirmacionPagoQuery](../../app/Repository/Queries/Restaurante/Pedidos/ObtenerPedidoParaConfirmacionPagoQuery.php)

## ConfirmarPagoStripePedido

**Fuente:** [app/Interactors/Restaurante/Pedidos/ConfirmarPagoStripePedido.php](../../app/Interactors/Restaurante/Pedidos/ConfirmarPagoStripePedido.php)

**Operaciones públicas declaradas:**

```php
public function ejecutar(int $pedidoId, string $paymentIntentId): array
```

**Dependencias de aplicación:** [ConstruirUrlWhatsapp](../../app/Actions/Restaurante/ConstruirUrlWhatsapp.php); [CalcularCostoYDetalleDelivery](../../app/BusinessLogic/Restaurante/Delivery/CalcularCostoYDetalleDelivery.php); [ObtenerPedidoParaConfirmacionPagoQuery](../../app/Repository/Queries/Restaurante/Pedidos/ObtenerPedidoParaConfirmacionPagoQuery.php); [MonedaHelper](../../app/Support/Barcode/Support/MonedaHelper.php); [StripePaymentIntentClient](../../app/WebServices/Stripe/StripePaymentIntentClient.php)

## ConfirmarPedidoKiosko

**Fuente:** [app/Interactors/Restaurante/Pedidos/ConfirmarPedidoKiosko.php](../../app/Interactors/Restaurante/Pedidos/ConfirmarPedidoKiosko.php)

**Operaciones públicas declaradas:**

```php
public function ejecutar(
        array $items,
        ?Espacio $mesa = null,
        ?int $meseroId = null,
        ?string $notas = null,
    ): Pedido
```

**Dependencias de aplicación:** [EstadoItemPedido](../../app/Enums/Restaurante/EstadoItemPedido.php); [Espacio](../../app/Repository/Models/Espacios/Espacio.php); [Pedido](../../app/Repository/Models/Restaurante/Pedido.php); [RestauranteRepositorioInterface](../../app/Repository/Persistencia/Restaurante/RestauranteRepositorioInterface.php)

## CrearPedidoPublico

**Fuente:** [app/Interactors/Restaurante/Pedidos/CrearPedidoPublico.php](../../app/Interactors/Restaurante/Pedidos/CrearPedidoPublico.php)

**Operaciones públicas declaradas:**

```php
public function ejecutar(array $datos): array
```

**Dependencias de aplicación:** [AsegurarPasarelaDesdeConfig](../../app/Actions/Facturacion/AsegurarPasarelaDesdeConfig.php); [StripeMontoMenorUnidad](../../app/Actions/Facturacion/StripeMontoMenorUnidad.php); [ConstruirUrlWhatsapp](../../app/Actions/Restaurante/ConstruirUrlWhatsapp.php); [ObtenerDepartamentosDelivery](../../app/BusinessLogic/Restaurante/Delivery/ObtenerDepartamentosDelivery.php); [ValidarDepartamentoDelivery](../../app/BusinessLogic/Restaurante/Delivery/ValidarDepartamentoDelivery.php); [VerificarRestauranteActivo](../../app/BusinessLogic/Restaurante/Mesas/VerificarRestauranteActivo.php); [EstadoTransaccionPago](../../app/Enums/Facturacion/EstadoTransaccionPago.php); [PasarelaCodigo](../../app/Enums/Facturacion/PasarelaCodigo.php); [AreaCocina](../../app/Enums/Restaurante/AreaCocina.php); [EstadoItemPedido](../../app/Enums/Restaurante/EstadoItemPedido.php); [EstadoPedido](../../app/Enums/Restaurante/EstadoPedido.php); [RegistrarTransaccionPasarela](../../app/Interactors/Facturacion/RegistrarTransaccionPasarela.php); [Cliente](../../app/Repository/Models/Clientes/Cliente.php); [Moneda](../../app/Repository/Models/Monedas/Moneda.php); [Pedido](../../app/Repository/Models/Restaurante/Pedido.php); [Plato](../../app/Repository/Models/Restaurante/Plato.php); [User](../../app/Repository/Models/User.php); [RestauranteRepositorioInterface](../../app/Repository/Persistencia/Restaurante/RestauranteRepositorioInterface.php); [ObtenerMonedaPredeterminadaQuery](../../app/Repository/Queries/Monedas/ObtenerMonedaPredeterminadaQuery.php); [ObtenerPreordenPublicaQuery](../../app/Repository/Queries/Restaurante/Pedidos/ObtenerPreordenPublicaQuery.php); [ObtenerPlatosPorIdsQuery](../../app/Repository/Queries/Restaurante/Platos/ObtenerPlatosPorIdsQuery.php); [StripePaymentIntentClient](../../app/WebServices/Stripe/StripePaymentIntentClient.php)

## DescontarStockProductoPedido

**Fuente:** [app/Interactors/Restaurante/Pedidos/DescontarStockProductoPedido.php](../../app/Interactors/Restaurante/Pedidos/DescontarStockProductoPedido.php)

**Operaciones públicas declaradas:**

```php
public function ejecutar(PedidoItem $item, ?int $usuarioId = null, ?array $seleccion = null, ?string $motivo = null): array
```

**Dependencias de aplicación:** [ConsumirExistenciasCocina](../../app/Interactors/Restaurante/Cocina/ConsumirExistenciasCocina.php); [PedidoItem](../../app/Repository/Models/Restaurante/PedidoItem.php); [ExistenciasCocinaRepositorio](../../app/Repository/Persistencia/Restaurante/ExistenciasCocinaRepositorio.php); [ObtenerItemPedidoQuery](../../app/Repository/Queries/Restaurante/Pedidos/ObtenerItemPedidoQuery.php)

## EnviarPedidoACocina

**Fuente:** [app/Interactors/Restaurante/Pedidos/EnviarPedidoACocina.php](../../app/Interactors/Restaurante/Pedidos/EnviarPedidoACocina.php)

**Operaciones públicas declaradas:**

```php
public function ejecutarPorId(int $pedidoId): Pedido
public function ejecutar(Pedido $pedido): Pedido
```

**Dependencias de aplicación:** [TipoCuenta](../../app/Enums/Cuentas/TipoCuenta.php); [EstadoItemPedido](../../app/Enums/Restaurante/EstadoItemPedido.php); [EstadoPedido](../../app/Enums/Restaurante/EstadoPedido.php); [PedidoEnviadoACocina](../../app/Events/Restaurante/PedidoEnviadoACocina.php); [AbrirCuenta](../../app/Interactors/Cuentas/Gestion/AbrirCuenta.php); [RegistrarDetalleCuenta](../../app/Interactors/Cuentas/Gestion/RegistrarDetalleCuenta.php); [NotificadorRestaurante](../../app/Notifications/Restaurante/NotificadorRestaurante.php); [Cuenta](../../app/Repository/Models/Cuentas/Cuenta.php); [Pedido](../../app/Repository/Models/Restaurante/Pedido.php); [CuentaRepositorioInterface](../../app/Repository/Persistencia/Cuentas/CuentaRepositorioInterface.php); [RestauranteRepositorioInterface](../../app/Repository/Persistencia/Restaurante/RestauranteRepositorioInterface.php); [ItemPreordenIncluidoEnReservaQuery](../../app/Repository/Queries/Restaurante/Pedidos/ItemPreordenIncluidoEnReservaQuery.php); [ObtenerPedidoParaConfirmacionPagoQuery](../../app/Repository/Queries/Restaurante/Pedidos/ObtenerPedidoParaConfirmacionPagoQuery.php)

## FinalizarPedidosServidosCuenta

**Fuente:** [app/Interactors/Restaurante/Pedidos/FinalizarPedidosServidosCuenta.php](../../app/Interactors/Restaurante/Pedidos/FinalizarPedidosServidosCuenta.php)

**Operaciones públicas declaradas:**

```php
public function ejecutar(Cuenta $cuenta, ?int $usuarioId): array
```

**Dependencias de aplicación:** [EstadoEspacio](../../app/Enums/HabitacionesEspacios/EstadoEspacio.php); [Cuenta](../../app/Repository/Models/Cuentas/Cuenta.php); [ObtenerPedidosServidosCuentaQuery](../../app/Repository/Queries/Restaurante/Pedidos/ObtenerPedidosServidosCuentaQuery.php)

## PrepararCuentaPedidoPublico

**Fuente:** [app/Interactors/Restaurante/Pedidos/PrepararCuentaPedidoPublico.php](../../app/Interactors/Restaurante/Pedidos/PrepararCuentaPedidoPublico.php)

**Operaciones públicas declaradas:**

```php
public function ejecutar(Pedido $pedido, float $costoEnvio): Cuenta
```

**Dependencias de aplicación:** [CategoriaConsumo](../../app/Enums/Cuentas/CategoriaConsumo.php); [TipoCuenta](../../app/Enums/Cuentas/TipoCuenta.php); [AbrirCuenta](../../app/Interactors/Cuentas/Gestion/AbrirCuenta.php); [RegistrarDetalleCuenta](../../app/Interactors/Cuentas/Gestion/RegistrarDetalleCuenta.php); [Cuenta](../../app/Repository/Models/Cuentas/Cuenta.php); [Pedido](../../app/Repository/Models/Restaurante/Pedido.php); [CuentaRepositorioInterface](../../app/Repository/Persistencia/Cuentas/CuentaRepositorioInterface.php); [RestauranteRepositorioInterface](../../app/Repository/Persistencia/Restaurante/RestauranteRepositorioInterface.php); [ObtenerCargoEnvioPedidoQuery](../../app/Repository/Queries/Restaurante/Pedidos/ObtenerCargoEnvioPedidoQuery.php)

## RecalcularTotalesPedido

**Fuente:** [app/Interactors/Restaurante/Pedidos/RecalcularTotalesPedido.php](../../app/Interactors/Restaurante/Pedidos/RecalcularTotalesPedido.php)

**Operaciones públicas declaradas:**

```php
public function ejecutar(Pedido $pedido, bool $esItemNuevo = false): void
```

**Dependencias de aplicación:** [EstadoPedido](../../app/Enums/Restaurante/EstadoPedido.php); [RecalcularCuenta](../../app/Interactors/Cuentas/Gestion/RecalcularCuenta.php); [Cuenta](../../app/Repository/Models/Cuentas/Cuenta.php); [Pedido](../../app/Repository/Models/Restaurante/Pedido.php); [RestauranteRepositorioInterface](../../app/Repository/Persistencia/Restaurante/RestauranteRepositorioInterface.php)

## RegistrarClienteRapido

**Fuente:** [app/Interactors/Restaurante/Pedidos/RegistrarClienteRapido.php](../../app/Interactors/Restaurante/Pedidos/RegistrarClienteRapido.php)

**Operaciones públicas declaradas:**

```php
public function execute(array $datos): Cliente
public function ejecutar(array $datos): Cliente
```

**Dependencias de aplicación:** [Cliente](../../app/Repository/Models/Clientes/Cliente.php); [RestauranteRepositorioInterface](../../app/Repository/Persistencia/Restaurante/RestauranteRepositorioInterface.php)

## ResolverFaltanteStockPedido

**Fuente:** [app/Interactors/Restaurante/Pedidos/ResolverFaltanteStockPedido.php](../../app/Interactors/Restaurante/Pedidos/ResolverFaltanteStockPedido.php)

**Operaciones públicas declaradas:**

```php
public function ejecutar(
        Pedido $pedido,
        string $accion,
        ?int $itemId = null,
        ?int $platoId = null,
        array $sustituciones = [],
    ): Pedido
```

**Dependencias de aplicación:** [EstadoItemPedido](../../app/Enums/Restaurante/EstadoItemPedido.php); [EstadoPedido](../../app/Enums/Restaurante/EstadoPedido.php); [AutorizarSustitucionIngrediente](../../app/Interactors/Restaurante/Cocina/AutorizarSustitucionIngrediente.php); [Pedido](../../app/Repository/Models/Restaurante/Pedido.php); [PedidoItem](../../app/Repository/Models/Restaurante/PedidoItem.php); [RestauranteRepositorioInterface](../../app/Repository/Persistencia/Restaurante/RestauranteRepositorioInterface.php)

## SepararPedido

**Fuente:** [app/Interactors/Restaurante/Pedidos/SepararPedido.php](../../app/Interactors/Restaurante/Pedidos/SepararPedido.php)

**Operaciones públicas declaradas:**

```php
public function ejecutar(
        Pedido $pedidoOriginal,
        array $itemIds,
    ): Pedido
```

**Dependencias de aplicación:** [ValidarTransicionPedido](../../app/BusinessLogic/Restaurante/Validaciones/ValidarTransicionPedido.php); [EstadoItemPedido](../../app/Enums/Restaurante/EstadoItemPedido.php); [EstadoPedido](../../app/Enums/Restaurante/EstadoPedido.php); [Cuenta](../../app/Repository/Models/Cuentas/Cuenta.php); [Pedido](../../app/Repository/Models/Restaurante/Pedido.php); [PedidoItem](../../app/Repository/Models/Restaurante/PedidoItem.php); [RestauranteRepositorioInterface](../../app/Repository/Persistencia/Restaurante/RestauranteRepositorioInterface.php)

## GenerarCodigoPlato

**Fuente:** [app/Interactors/Restaurante/Platos/GenerarCodigoPlato.php](../../app/Interactors/Restaurante/Platos/GenerarCodigoPlato.php)

**Operaciones públicas declaradas:**

```php
public function ejecutar(): string
```

**Dependencias de aplicación:** [GenerarCodigoPlato](../../app/Actions/Restaurante/Platos/GenerarCodigoPlato.php)

## SincronizarGaleriaPlatoImagenes

**Fuente:** [app/Interactors/Restaurante/Platos/SincronizarGaleriaPlatoImagenes.php](../../app/Interactors/Restaurante/Platos/SincronizarGaleriaPlatoImagenes.php)

**Operaciones públicas declaradas:**

```php
public function ejecutar(Plato $plato, array $imageUrls): void
```

**Dependencias de aplicación:** [Plato](../../app/Repository/Models/Restaurante/Plato.php); [RestauranteRepositorioInterface](../../app/Repository/Persistencia/Restaurante/RestauranteRepositorioInterface.php)

## GenerarReporteCostosCocina

**Fuente:** [app/Interactors/Restaurante/Reportes/GenerarReporteCostosCocina.php](../../app/Interactors/Restaurante/Reportes/GenerarReporteCostosCocina.php)

**Operaciones públicas declaradas:**

```php
public function ejecutar(?string $fechaInicio = null, ?string $fechaFin = null): array
```

**Dependencias de aplicación:** [ProcesoCocina](../../app/Repository/Models/Restaurante/ProcesoCocina.php); [RestauranteRepositorioInterface](../../app/Repository/Persistencia/Restaurante/RestauranteRepositorioInterface.php)

## GenerarReporteRestaurante

**Fuente:** [app/Interactors/Restaurante/Reportes/GenerarReporteRestaurante.php](../../app/Interactors/Restaurante/Reportes/GenerarReporteRestaurante.php)

**Operaciones públicas declaradas:**

```php
public function ejecutar(string $fechaInicio, string $fechaFin): array
```

**Dependencias de aplicación:** [CalcularReportesRestaurante](../../app/BusinessLogic/Restaurante/Reportes/CalcularReportesRestaurante.php); [ObtenerReportesRestauranteQuery](../../app/Repository/Queries/Restaurante/Reportes/ObtenerReportesRestauranteQuery.php)
