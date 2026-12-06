# Reglas de negocio de restaurante

Contraste: **2026-12-02**. Referencias al esquema actual; no se declara ejecución de pruebas.

[Flujo del operador](operacion.md) · [Cocina y buffet](../cocina/operacion.md) · [Contratos completos por caso de uso](../auditoria/trazabilidad-casos-uso.md)

La cuenta y el pago se comparten con el dominio Cuentas. Pedido/PedidoItem conservan la operación de restaurante. Los valores de estado, las relaciones y las firmas siguientes proceden del archivo enlazado; no son nuevas tablas ni API propuestas.

## CalcularSubtotalCarrito

**Fuente:** [app/BusinessLogic/Restaurante/Cobro/CalcularSubtotalCarrito.php](../../app/BusinessLogic/Restaurante/Cobro/CalcularSubtotalCarrito.php)

**Operaciones públicas declaradas:**

```php
public function calcular(array $carrito): float
```

**Dependencias de aplicación:** [CalcularSubtotalItems](../../app/BusinessLogic/Shared/Calculos/CalcularSubtotalItems.php)

## CalcularVueltoCobro

**Fuente:** [app/BusinessLogic/Restaurante/Cobro/CalcularVueltoCobro.php](../../app/BusinessLogic/Restaurante/Cobro/CalcularVueltoCobro.php)

**Operaciones públicas declaradas:**

```php
public function calcular(float $montoRecibido, float $saldoPendiente): float
public function calcularPropinaImplicita(float $montoRecibido, float $saldoPendiente): float
```

**Dependencias de aplicación:** Sin referencia local identificada por el extractor.

## ResolverMonedaCobro

**Fuente:** [app/BusinessLogic/Restaurante/Cobro/ResolverMonedaCobro.php](../../app/BusinessLogic/Restaurante/Cobro/ResolverMonedaCobro.php)

**Operaciones públicas declaradas:**

```php
public function obtenerSimbolo(Moneda $moneda): string
public function resolverTasaCambio(string $desdeCodigo, string $hastaCodigo): float
public function resolverMoneda(?int $monedaId): Moneda
```

**Dependencias de aplicación:** [Moneda](../../app/Repository/Models/Monedas/Moneda.php); [ObtenerMonedaPorIdQuery](../../app/Repository/Queries/Monedas/ObtenerMonedaPorIdQuery.php); [ObtenerMonedaPredeterminadaQuery](../../app/Repository/Queries/Monedas/ObtenerMonedaPredeterminadaQuery.php); [ObtenerTasaCambioQuery](../../app/Repository/Queries/Monedas/ObtenerTasaCambioQuery.php); [MonedaHelper](../../app/Support/Barcode/Support/MonedaHelper.php)

## ValidarMetodoPago

**Fuente:** [app/BusinessLogic/Restaurante/Cobro/ValidarMetodoPago.php](../../app/BusinessLogic/Restaurante/Cobro/ValidarMetodoPago.php)

**Operaciones públicas declaradas:**

```php
public function validar(MetodoPago $metodo, float $montoRecibido): void
public function esEfectivo(MetodoPago $metodo): bool
public function requiereReferencia(MetodoPago $metodo): bool
public function esCortesia(MetodoPago $metodo): bool
public function esCreditoCorporativo(MetodoPago $metodo): bool
public function esPuntosLealtad(MetodoPago $metodo): bool
public function esCargoHabitacion(MetodoPago $metodo): bool
```

**Dependencias de aplicación:** [MetodoPago](../../app/Enums/Cuentas/MetodoPago.php)

## CalcularCantidadIngredienteReceta

**Fuente:** [app/BusinessLogic/Restaurante/Cocina/CalcularCantidadIngredienteReceta.php](../../app/BusinessLogic/Restaurante/Cocina/CalcularCantidadIngredienteReceta.php)

**Operaciones públicas declaradas:**

```php
public function ejecutar(ProductoKit $ingrediente, PedidoItem $item): float
```

**Dependencias de aplicación:** [ProductoKit](../../app/Repository/Models/Inventario/ProductoKit.php); [PedidoItem](../../app/Repository/Models/Restaurante/PedidoItem.php)

## CalcularCostoProcesoCocina

**Fuente:** [app/BusinessLogic/Restaurante/Cocina/CalcularCostoProcesoCocina.php](../../app/BusinessLogic/Restaurante/Cocina/CalcularCostoProcesoCocina.php)

**Operaciones públicas declaradas:**

```php
public function calcularDesdeArray(int $cantidadPlatos, array $itemsData): array
```

**Dependencias de aplicación:** Sin referencia local identificada por el extractor.

## MedidasCocina

**Fuente:** [app/BusinessLogic/Restaurante/Cocina/MedidasCocina.php](../../app/BusinessLogic/Restaurante/Cocina/MedidasCocina.php)

**Operaciones públicas declaradas:**

```php
public function resolver(int $id, string $nombre, string $codigo, float $volumenMl = 0, float $pesoGramos = 0, float $unidadesPorEmpaque = 1): array
```

**Dependencias de aplicación:** Sin referencia local identificada por el extractor.

## SeleccionLotes

**Fuente:** [app/BusinessLogic/Restaurante/Cocina/SeleccionLotes.php](../../app/BusinessLogic/Restaurante/Cocina/SeleccionLotes.php)

**Operaciones públicas declaradas:**

```php
public static function cantidades(mixed $filas): array
public static function comprobar(array $seleccion, array $consumidos, ?string $motivo): void
```

**Dependencias de aplicación:** Sin referencia local identificada por el extractor.

## ValidarDisponibilidadIngredientes

**Fuente:** [app/BusinessLogic/Restaurante/Cocina/ValidarDisponibilidadIngredientes.php](../../app/BusinessLogic/Restaurante/Cocina/ValidarDisponibilidadIngredientes.php)

**Operaciones públicas declaradas:**

```php
public function validar(float $requerido, float $disponible, string $ingrediente): void
```

**Dependencias de aplicación:** Sin referencia local identificada por el extractor.

## ConfiguracionRestaurante

**Fuente:** [app/BusinessLogic/Restaurante/ConfiguracionRestaurante.php](../../app/BusinessLogic/Restaurante/ConfiguracionRestaurante.php)

**Operaciones públicas declaradas:**

```php
public function costoEnvioBase(): float
public function pedidoMinimo(): float
public function deliveryHabilitado(): bool
public function whatsapp(): string
public function telefono(): string
```

**Dependencias de aplicación:** Sin referencia local identificada por el extractor.

## CalcularTotalesCuenta

**Fuente:** [app/BusinessLogic/Restaurante/Cuentas/CalcularTotalesCuenta.php](../../app/BusinessLogic/Restaurante/Cuentas/CalcularTotalesCuenta.php)

**Operaciones públicas declaradas:**

```php
public function calcular(Pedido $pedido): array
```

**Dependencias de aplicación:** [EstadoItemPedido](../../app/Enums/Restaurante/EstadoItemPedido.php); [Pedido](../../app/Repository/Models/Restaurante/Pedido.php)

## CalcularCostoYDetalleDelivery

**Fuente:** [app/BusinessLogic/Restaurante/Delivery/CalcularCostoYDetalleDelivery.php](../../app/BusinessLogic/Restaurante/Delivery/CalcularCostoYDetalleDelivery.php)

**Operaciones públicas declaradas:**

```php
public function ejecutar(?string $notas): array
```

**Dependencias de aplicación:** [ConfiguracionRestaurante](../../app/BusinessLogic/Restaurante/ConfiguracionRestaurante.php)

## ObtenerDepartamentosDelivery

**Fuente:** [app/BusinessLogic/Restaurante/Delivery/ObtenerDepartamentosDelivery.php](../../app/BusinessLogic/Restaurante/Delivery/ObtenerDepartamentosDelivery.php)

**Operaciones públicas declaradas:**

```php
public function ejecutar(bool $soloActivos = false): array
```

**Dependencias de aplicación:** [ZonaDelivery](../../app/Repository/Models/Restaurante/ZonaDelivery.php); [ObtenerZonasDeliveryQuery](../../app/Repository/Queries/Restaurante/Delivery/ObtenerZonasDeliveryQuery.php)

## ValidarDepartamentoDelivery

**Fuente:** [app/BusinessLogic/Restaurante/Delivery/ValidarDepartamentoDelivery.php](../../app/BusinessLogic/Restaurante/Delivery/ValidarDepartamentoDelivery.php)

**Operaciones públicas declaradas:**

```php
public function ejecutar(string $departamento, ?string $municipio = null): array
```

**Dependencias de aplicación:** Sin referencia local identificada por el extractor.

## ResolverUnionMesasAuto

**Fuente:** [app/BusinessLogic/Restaurante/Mesas/ResolverUnionMesasAuto.php](../../app/BusinessLogic/Restaurante/Mesas/ResolverUnionMesasAuto.php)

**Operaciones públicas declaradas:**

```php
public function resolver(
        Espacio $mesaPrincipal,
        int $comensalesTotales,
        Collection $mesasDisponibles
    ): array
public function seleccionarMejorAsignacion(int $comensalesTotales, Collection $mesasDisponibles): array
```

**Dependencias de aplicación:** [EstadoEspacio](../../app/Enums/HabitacionesEspacios/EstadoEspacio.php); [TipoEspacio](../../app/Enums/HabitacionesEspacios/TipoEspacio.php); [Espacio](../../app/Repository/Models/Espacios/Espacio.php)

## ValidarCapacidadMesasRestaurante

**Fuente:** [app/BusinessLogic/Restaurante/Mesas/ValidarCapacidadMesasRestaurante.php](../../app/BusinessLogic/Restaurante/Mesas/ValidarCapacidadMesasRestaurante.php)

**Operaciones públicas declaradas:**

```php
public function validar(int $restauranteId, array $metaRestaurante, ?int $espacioIgnoradoId = null): void
```

**Dependencias de aplicación:** [RestauranteRepositorioInterface](../../app/Repository/Persistencia/Restaurante/RestauranteRepositorioInterface.php)

## ValidarDisponibilidadMesa

**Fuente:** [app/BusinessLogic/Restaurante/Mesas/ValidarDisponibilidadMesa.php](../../app/BusinessLogic/Restaurante/Mesas/ValidarDisponibilidadMesa.php)

**Operaciones públicas declaradas:**

```php
public function validar(Espacio $mesa): void
```

**Dependencias de aplicación:** [ValidarEspacioOperativoConActivo](../../app/BusinessLogic/Espacios/ValidarEspacioOperativoConActivo.php); [EstadoEspacio](../../app/Enums/HabitacionesEspacios/EstadoEspacio.php); [Espacio](../../app/Repository/Models/Espacios/Espacio.php)

## ValidarTransicionMesa

**Fuente:** [app/BusinessLogic/Restaurante/Mesas/ValidarTransicionMesa.php](../../app/BusinessLogic/Restaurante/Mesas/ValidarTransicionMesa.php)

**Operaciones públicas declaradas:**

```php
public function validar(
        EstadoEspacio $actual,
        EstadoEspacio $nuevo,
        MotivoTransicionMesa $motivo = MotivoTransicionMesa::Manual,
    ): void
```

**Dependencias de aplicación:** [EstadoEspacio](../../app/Enums/HabitacionesEspacios/EstadoEspacio.php); [MotivoTransicionMesa](../../app/Enums/Restaurante/MotivoTransicionMesa.php)

## VerificarRestauranteActivo

**Fuente:** [app/BusinessLogic/Restaurante/Mesas/VerificarRestauranteActivo.php](../../app/BusinessLogic/Restaurante/Mesas/VerificarRestauranteActivo.php)

**Operaciones públicas declaradas:**

```php
public function estaActivo(): bool
public function estaHabilitadoWeb(): bool
```

**Dependencias de aplicación:** [ObtenerRestauranteActivoQuery](../../app/Repository/Queries/Restaurante/Mesas/ObtenerRestauranteActivoQuery.php)

## AsignarClienteTemporal

**Fuente:** [app/BusinessLogic/Restaurante/Pedidos/AsignarClienteTemporal.php](../../app/BusinessLogic/Restaurante/Pedidos/AsignarClienteTemporal.php)

**Operaciones públicas declaradas:**

```php
public function resolverNombreCliente(?Espacio $mesa, ?string $nombreClienteExplicit): string
```

**Dependencias de aplicación:** [Espacio](../../app/Repository/Models/Espacios/Espacio.php)

## CalcularCostoPlato

**Fuente:** [app/BusinessLogic/Restaurante/Platos/CalcularCostoPlato.php](../../app/BusinessLogic/Restaurante/Platos/CalcularCostoPlato.php)

**Operaciones públicas declaradas:**

```php
public function ejecutar(int $productoRecetaId): array
```

**Dependencias de aplicación:** [UbicacionCocina](../../app/Enums/Restaurante/UbicacionCocina.php); [RestauranteRepositorioInterface](../../app/Repository/Persistencia/Restaurante/RestauranteRepositorioInterface.php)

## CalcularReportesRestaurante

**Fuente:** [app/BusinessLogic/Restaurante/Reportes/CalcularReportesRestaurante.php](../../app/BusinessLogic/Restaurante/Reportes/CalcularReportesRestaurante.php)

**Operaciones públicas declaradas:**

```php
public function calcular(Collection $pedidos, Collection $pedidoItems): array
```

**Dependencias de aplicación:** [EstadoPedido](../../app/Enums/Restaurante/EstadoPedido.php)

## ValidarMontoSuficienteCobro

**Fuente:** [app/BusinessLogic/Restaurante/Validaciones/ValidarMontoSuficienteCobro.php](../../app/BusinessLogic/Restaurante/Validaciones/ValidarMontoSuficienteCobro.php)

**Operaciones públicas declaradas:**

```php
public function validar(float $montoRecibido, float $montoRequerido, ?string $monedaSimbolo = null): void
```

**Dependencias de aplicación:** [MonedaHelper](../../app/Support/Barcode/Support/MonedaHelper.php)

## ValidarTransicionPedido

**Fuente:** [app/BusinessLogic/Restaurante/Validaciones/ValidarTransicionPedido.php](../../app/BusinessLogic/Restaurante/Validaciones/ValidarTransicionPedido.php)

**Operaciones públicas declaradas:**

```php
public function esEstadoTerminal(EstadoPedido $estado): bool
public function puedeCancelar(Pedido $pedido): void
public function puedeSeparar(Pedido $pedido): void
public function puedeCargarACuenta(Pedido $pedido): void
public function puedeCerrar(Pedido $pedido): void
public function puedeModificarItems(Pedido $pedido): void
```

**Dependencias de aplicación:** [EstadoPedido](../../app/Enums/Restaurante/EstadoPedido.php); [Pedido](../../app/Repository/Models/Restaurante/Pedido.php)
