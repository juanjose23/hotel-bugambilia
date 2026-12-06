# Modelos y relaciones vigentes

Contraste: **2026-12-02**. Referencias al esquema actual; no se declara ejecución de pruebas.

[Flujo del operador](operacion.md) · [Cocina y buffet](../cocina/operacion.md) · [Contratos completos por caso de uso](../auditoria/trazabilidad-casos-uso.md)

La cuenta y el pago se comparten con el dominio Cuentas. Pedido/PedidoItem conservan la operación de restaurante. Los valores de estado, las relaciones y las firmas siguientes proceden del archivo enlazado; no son nuevas tablas ni API propuestas.

## CargoFacturacion

**Fuente:** [app/Repository/Models/Cuentas/CargoFacturacion.php](../../app/Repository/Models/Cuentas/CargoFacturacion.php)

**Operaciones públicas declaradas:**

```php
public function scopeActivos(Builder $query): Builder
```

**Tabla explícita:** `cargos_facturacion`

**Propiedades documentadas en el modelo (no sustituyen el esquema de migración):**

- `int $id`
- `string $codigo`
- `string $nombre`
- `TipoCargo $tipo`
- `ModoCargo $modo_calculo`
- `float $valor`
- `BaseCalculo $base_calculo`
- `int $orden`
- `bool $obligatorio`
- `bool $permite_modificacion`
- `array<string>\|null $areas`
- `string\|null $fecha_inicio`
- `string\|null $fecha_fin`
- `int $estado`

**Dependencias de aplicación:** [BaseCalculo](../../app/Enums/Cuentas/BaseCalculo.php); [ModoCargo](../../app/Enums/Cuentas/ModoCargo.php); [TipoCargo](../../app/Enums/Cuentas/TipoCargo.php)

## Cuenta

**Fuente:** [app/Repository/Models/Cuentas/Cuenta.php](../../app/Repository/Models/Cuentas/Cuenta.php)

**Operaciones públicas declaradas:**

```php
public function cliente(): BelongsTo
public function estancia(): BelongsTo
public function reserva(): BelongsTo
public function moneda(): BelongsTo
public function usuarioQueAbrio(): BelongsTo
public function usuarioQueCerro(): BelongsTo
public function detalles(): HasMany
public function pagos(): HasMany
public function cargos(): HasMany
public function ventas(): HasMany
public function facturas(): HasMany
public function transaccionesPasarela(): HasMany
public function estaAbierta(): bool
public function permiteNuevosCargos(): bool
public function tieneEstanciaActiva(): bool
public function tieneSaldoPendiente(): bool
```

**Tabla explícita:** Sin $table literal; consultar convención Eloquent y migración.

**Propiedades documentadas en el modelo (no sustituyen el esquema de migración):**

- `int $id`
- `string $numero_cuenta`
- `TipoCuenta $tipo_cuenta`
- `EstadoCuenta $estado`
- `int\|null $cliente_id`
- `int\|null $estancia_id`
- `int\|null $reserva_id`
- `int\|null $moneda_id`
- `float\|null $limite_autorizado`
- `float $subtotal`
- `float $descuento_total`
- `float $impuesto_total`
- `float $cargo_servicio_total`
- `float $propina_total`
- `float $recargo_total`
- `float $total`
- `float $total_pagado`
- `float $saldo`
- `Carbon $abierta_at`
- `Carbon\|null $cerrada_at`
- `int\|null $abierta_por`
- `int\|null $cerrada_por`
- `Cliente\|null $cliente`
- `Estancia\|null $estancia`
- `Reserva\|null $reserva`

| Relación                | Declaración                                              |
| ----------------------- | -------------------------------------------------------- |
| `cliente`               | `return $this->belongsTo(Cliente::class, 'cliente_id');` |
| `estancia`              | `return $this->belongsTo(Estancia::class);`              |
| `reserva`               | `return $this->belongsTo(Reserva::class);`               |
| `moneda`                | `return $this->belongsTo(Moneda::class);`                |
| `usuarioQueAbrio`       | `return $this->belongsTo(User::class, 'abierta_por');`   |
| `usuarioQueCerro`       | `return $this->belongsTo(User::class, 'cerrada_por');`   |
| `detalles`              | `return $this->hasMany(CuentaDetalle::class);`           |
| `pagos`                 | `return $this->hasMany(PagoCuenta::class);`              |
| `cargos`                | `return $this->hasMany(CuentaCargo::class);`             |
| `ventas`                | `return $this->hasMany(Venta::class);`                   |
| `facturas`              | `return $this->hasMany(Factura::class);`                 |
| `transaccionesPasarela` | `return $this->hasMany(PagoTransaccion::class);`         |

**Dependencias de aplicación:** [EstadoCuenta](../../app/Enums/Cuentas/EstadoCuenta.php); [TipoCuenta](../../app/Enums/Cuentas/TipoCuenta.php); [EstadoEstancia](../../app/Enums/Estancias/EstadoEstancia.php); [Cliente](../../app/Repository/Models/Clientes/Cliente.php); [Estancia](../../app/Repository/Models/Estancias/Estancia.php); [Factura](../../app/Repository/Models/Facturacion/Factura.php); [PagoTransaccion](../../app/Repository/Models/Facturacion/PagoTransaccion.php); [Moneda](../../app/Repository/Models/Monedas/Moneda.php); [Reserva](../../app/Repository/Models/Reservas/Reserva.php); [User](../../app/Repository/Models/User.php); [ObtenerMonedaPredeterminadaQuery](../../app/Repository/Queries/Monedas/ObtenerMonedaPredeterminadaQuery.php)

## CuentaCargo

**Fuente:** [app/Repository/Models/Cuentas/CuentaCargo.php](../../app/Repository/Models/Cuentas/CuentaCargo.php)

**Operaciones públicas declaradas:**

```php
public function cuenta(): BelongsTo
public function moneda(): BelongsTo
public function cargoCatalogo(): BelongsTo
public function origen(): MorphTo
public function aplicadoPor(): BelongsTo
public function anuladoPor(): BelongsTo
```

**Tabla explícita:** `cuenta_cargos`

**Propiedades documentadas en el modelo (no sustituyen el esquema de migración):**

- `int $id`
- `int $cuenta_id`
- `int\|null $cargo_id`
- `TipoCargo $tipo`
- `string $codigo`
- `string $nombre`
- `ModoCargo $modo_calculo`
- `float $valor`
- `BaseCalculo $base_calculo`
- `float $base_monto`
- `float $monto`
- `string\|null $origen_type`
- `int\|null $origen_id`
- `int $moneda_id`
- `int\|null $aplicado_por`
- `int $estado`
- `string\|null $observaciones`
- `int\|null $anulado_por`
- `Moneda\|null $moneda`

| Relación        | Declaración                                                     |
| --------------- | --------------------------------------------------------------- |
| `cuenta`        | `return $this->belongsTo(Cuenta::class);`                       |
| `moneda`        | `return $this->belongsTo(Moneda::class);`                       |
| `cargoCatalogo` | `return $this->belongsTo(CargoFacturacion::class, 'cargo_id');` |
| `origen`        | `return $this->morphTo();`                                      |
| `aplicadoPor`   | `return $this->belongsTo(User::class, 'aplicado_por');`         |
| `anuladoPor`    | `return $this->belongsTo(User::class, 'anulado_por');`          |

**Dependencias de aplicación:** [BaseCalculo](../../app/Enums/Cuentas/BaseCalculo.php); [ModoCargo](../../app/Enums/Cuentas/ModoCargo.php); [TipoCargo](../../app/Enums/Cuentas/TipoCargo.php); [Moneda](../../app/Repository/Models/Monedas/Moneda.php); [User](../../app/Repository/Models/User.php)

## CuentaDetalle

**Fuente:** [app/Repository/Models/Cuentas/CuentaDetalle.php](../../app/Repository/Models/Cuentas/CuentaDetalle.php)

**Operaciones públicas declaradas:**

```php
public function cuenta(): BelongsTo
public function moneda(): BelongsTo
public function origen(): MorphTo
public function espacio(): BelongsTo
public function creador(): BelongsTo
public function anuladoPor(): BelongsTo
```

**Tabla explícita:** `cuenta_detalles`

**Propiedades documentadas en el modelo (no sustituyen el esquema de migración):**

- `int $id`
- `int $cuenta_id`
- `string\|null $origen_type`
- `int\|null $origen_id`
- `int\|null $tipo_detalle`
- `int\|null $espacio_id`
- `string $concepto`
- `string\|null $descripcion`
- `float $cantidad`
- `float $precio_unitario`
- `float $subtotal`
- `float $total`
- `int $estado`
- `array<string, mixed>\|null $metadatos`
- `int $moneda_id`
- `int\|null $creador_id`
- `int\|null $anulado_por`
- `string\|null $anulado_en`
- `Moneda\|null $moneda`

| Relación     | Declaración                                            |
| ------------ | ------------------------------------------------------ |
| `cuenta`     | `return $this->belongsTo(Cuenta::class);`              |
| `moneda`     | `return $this->belongsTo(Moneda::class);`              |
| `origen`     | `return $this->morphTo();`                             |
| `espacio`    | `return $this->belongsTo(Espacio::class);`             |
| `creador`    | `return $this->belongsTo(User::class, 'creador_id');`  |
| `anuladoPor` | `return $this->belongsTo(User::class, 'anulado_por');` |

**Dependencias de aplicación:** [Espacio](../../app/Repository/Models/Espacios/Espacio.php); [Moneda](../../app/Repository/Models/Monedas/Moneda.php); [User](../../app/Repository/Models/User.php)

## PagoCuenta

**Fuente:** [app/Repository/Models/Cuentas/PagoCuenta.php](../../app/Repository/Models/Cuentas/PagoCuenta.php)

**Operaciones públicas declaradas:**

```php
public function devoluciones(): HasMany
public function cuenta(): BelongsTo
public function moneda(): BelongsTo
public function usuario(): BelongsTo
public function venta(): BelongsTo
public function transaccionesPasarela(): HasMany
public function montoTotal(): float
```

**Tabla explícita:** `pagos_cuenta`

**Propiedades documentadas en el modelo (no sustituyen el esquema de migración):**

- `int $id`
- `int $cuenta_id`
- `MetodoPago $forma_pago`
- `int\|null $moneda_id`
- `EstadoPago $estado`
- `float $monto`
- `float $propina`
- `string\|null $referencia_transaccion`
- `string\|null $observaciones`
- `int\|null $usuario_id`
- `Carbon $created_at`
- `Cuenta $cuenta`

| Relación                | Declaración                                                       |
| ----------------------- | ----------------------------------------------------------------- |
| `devoluciones`          | `return $this->hasMany(DevolucionCaja::class, 'pago_cuenta_id');` |
| `cuenta`                | `return $this->belongsTo(Cuenta::class);`                         |
| `moneda`                | `return $this->belongsTo(Moneda::class);`                         |
| `usuario`               | `return $this->belongsTo(User::class);`                           |
| `venta`                 | `return $this->belongsTo(Venta::class);`                          |
| `transaccionesPasarela` | `return $this->hasMany(PagoTransaccion::class);`                  |

**Dependencias de aplicación:** [EstadoPago](../../app/Enums/Cuentas/EstadoPago.php); [MetodoPago](../../app/Enums/Cuentas/MetodoPago.php); [PagoTransaccion](../../app/Repository/Models/Facturacion/PagoTransaccion.php); [Moneda](../../app/Repository/Models/Monedas/Moneda.php); [DevolucionCaja](../../app/Repository/Models/Tesoreria/DevolucionCaja.php); [User](../../app/Repository/Models/User.php)

## Venta

**Fuente:** [app/Repository/Models/Cuentas/Venta.php](../../app/Repository/Models/Cuentas/Venta.php)

**Operaciones públicas declaradas:**

```php
public function cuenta(): BelongsTo
public function cliente(): BelongsTo
public function moneda(): BelongsTo
public function creador(): BelongsTo
public function detalles(): HasMany
public function facturas(): HasMany
public function transaccionesPasarela(): HasMany
```

**Tabla explícita:** `ventas`

**Propiedades documentadas en el modelo (no sustituyen el esquema de migración):**

- `int $id`
- `string $numero_venta`
- `int\|null $cuenta_id`
- `int\|null $cliente_id`
- `int\|null $moneda_id`
- `float $subtotal`
- `float $descuento_total`
- `float $impuesto_total`
- `float $servicio_total`
- `float $propina_total`
- `float $recargo_total`
- `float $total`
- `EstadoVenta $estado`
- `array<string, mixed>\|null $datos_fiscales`
- `int\|null $creada_por`
- `int\|null $anulada_por`
- `Carbon\|null $anulada_en`

| Relación                | Declaración                                           |
| ----------------------- | ----------------------------------------------------- |
| `cuenta`                | `return $this->belongsTo(Cuenta::class);`             |
| `cliente`               | `return $this->belongsTo(Cliente::class);`            |
| `moneda`                | `return $this->belongsTo(Moneda::class);`             |
| `creador`               | `return $this->belongsTo(User::class, 'creada_por');` |
| `detalles`              | `return $this->hasMany(VentaDetalle::class);`         |
| `facturas`              | `return $this->hasMany(Factura::class);`              |
| `transaccionesPasarela` | `return $this->hasMany(PagoTransaccion::class);`      |

**Dependencias de aplicación:** [EstadoVenta](../../app/Enums/Cuentas/EstadoVenta.php); [Cliente](../../app/Repository/Models/Clientes/Cliente.php); [Factura](../../app/Repository/Models/Facturacion/Factura.php); [PagoTransaccion](../../app/Repository/Models/Facturacion/PagoTransaccion.php); [Moneda](../../app/Repository/Models/Monedas/Moneda.php); [User](../../app/Repository/Models/User.php)

## VentaDetalle

**Fuente:** [app/Repository/Models/Cuentas/VentaDetalle.php](../../app/Repository/Models/Cuentas/VentaDetalle.php)

**Operaciones públicas declaradas:**

```php
public function venta(): BelongsTo
public function moneda(): BelongsTo
public function facturaDetalles(): HasMany
public function origen(): MorphTo
```

**Tabla explícita:** `venta_detalles`

**Propiedades documentadas en el modelo (no sustituyen el esquema de migración):**

- `int $id`
- `int $venta_id`
- `string $concepto`
- `float $cantidad`
- `float $precio_unitario`
- `float $subtotal`
- `float $descuento`
- `float $impuesto`
- `float $servicio`
- `float $propina`
- `float $recargo`
- `float $total_linea`
- `string\|null $origen_type`
- `int\|null $origen_id`
- `int $moneda_id`
- `Moneda\|null $moneda`

| Relación          | Declaración                                     |
| ----------------- | ----------------------------------------------- |
| `venta`           | `return $this->belongsTo(Venta::class);`        |
| `moneda`          | `return $this->belongsTo(Moneda::class);`       |
| `facturaDetalles` | `return $this->hasMany(FacturaDetalle::class);` |
| `origen`          | `return $this->morphTo();`                      |

**Dependencias de aplicación:** [FacturaDetalle](../../app/Repository/Models/Facturacion/FacturaDetalle.php); [Moneda](../../app/Repository/Models/Monedas/Moneda.php)

## Buffet

**Fuente:** [app/Repository/Models/Restaurante/Buffet.php](../../app/Repository/Models/Restaurante/Buffet.php)

**Operaciones públicas declaradas:**

```php
public function ubicacionesAutorizadas(): BelongsToMany
public function moneda(): BelongsTo
public function menu(): HasMany
public function existencias(): MorphMany
```

**Tabla explícita:** `restaurante_buffets`

| Relación                 | Declaración                                                                                                     |
| ------------------------ | --------------------------------------------------------------------------------------------------------------- |
| `ubicacionesAutorizadas` | `return $this->belongsToMany(Ubicacion::class, 'restaurante_buffet_ubicaciones', 'buffet_id', 'ubicacion_id');` |
| `moneda`                 | `return $this->belongsTo(Moneda::class);`                                                                       |
| `menu`                   | `return $this->hasMany(BuffetPlato::class);`                                                                    |
| `existencias`            | `return $this->morphMany(Stock::class, 'stockable');`                                                           |

**Dependencias de aplicación:** [Ubicacion](../../app/Repository/Models/Catalogos/Ubicacion.php); [Moneda](../../app/Repository/Models/Monedas/Moneda.php); [Stock](../../app/Repository/Models/Shared/Stock.php)

## BuffetCierre

**Fuente:** [app/Repository/Models/Restaurante/BuffetCierre.php](../../app/Repository/Models/Restaurante/BuffetCierre.php)

**Operaciones públicas declaradas:**

```php
// Métodos heredados/configuración; consultar la fuente.
```

**Tabla explícita:** `restaurante_buffet_cierres`

**Dependencias de aplicación:** Sin referencia local identificada por el extractor.

## BuffetPlato

**Fuente:** [app/Repository/Models/Restaurante/BuffetPlato.php](../../app/Repository/Models/Restaurante/BuffetPlato.php)

**Operaciones públicas declaradas:**

```php
public function plato(): BelongsTo
public function variante(): BelongsTo
```

**Tabla explícita:** `restaurante_buffet_platos`

| Relación   | Declaración                                                                 |
| ---------- | --------------------------------------------------------------------------- |
| `plato`    | `return $this->belongsTo(Plato::class);`                                    |
| `variante` | `return $this->belongsTo(ProductoVariante::class, 'producto_variante_id');` |

**Dependencias de aplicación:** [ProductoVariante](../../app/Repository/Models/Catalogos/ProductoVariante.php)

## DespachoCocina

**Fuente:** [app/Repository/Models/Restaurante/DespachoCocina.php](../../app/Repository/Models/Restaurante/DespachoCocina.php)

**Operaciones públicas declaradas:**

```php
public function stock(): BelongsTo
public function solicitud(): BelongsTo
public function destino(): BelongsTo
```

**Tabla explícita:** `restaurante_despachos_cocina`

| Relación    | Declaración                                                          |
| ----------- | -------------------------------------------------------------------- |
| `stock`     | `return $this->belongsTo(Stock::class, 'stock_transito_id');`        |
| `solicitud` | `return $this->belongsTo(Solicitud::class);`                         |
| `destino`   | `return $this->belongsTo(Ubicacion::class, 'ubicacion_destino_id');` |

**Dependencias de aplicación:** [Ubicacion](../../app/Repository/Models/Catalogos/Ubicacion.php); [Solicitud](../../app/Repository/Models/Compras/Solicitud.php); [Stock](../../app/Repository/Models/Shared/Stock.php)

## Pedido

**Fuente:** [app/Repository/Models/Restaurante/Pedido.php](../../app/Repository/Models/Restaurante/Pedido.php)

**Operaciones públicas declaradas:**

```php
public function mesa(): BelongsTo
public function mesero(): BelongsTo
public function cliente(): BelongsTo
public function cuenta(): BelongsTo
public function pedidoPadre(): BelongsTo
public function subCuentas(): HasMany
public function items(): HasMany
public function calcularSubtotal(): float
```

**Tabla explícita:** `pedidos`

**Propiedades documentadas en el modelo (no sustituyen el esquema de migración):**

- `int $id`
- `string $codigo`
- `int\|null $mesa_id`
- `int\|null $mesero_id`
- `int\|null $cliente_id`
- `int\|null $cuenta_id`
- `EstadoPedido $estado`
- `float $subtotal`
- `int $consecutivo_comanda`
- `int\|null $padre_pedido_id`
- `CarbonInterface\|null $abierto_en`
- `CarbonInterface\|null $cerrado_en`
- `CarbonInterface\|null $cargado_en`
- `string\|null $notas`

| Relación      | Declaración                                                 |
| ------------- | ----------------------------------------------------------- |
| `mesa`        | `return $this->belongsTo(Espacio::class, 'mesa_id');`       |
| `mesero`      | `return $this->belongsTo(Colaborador::class, 'mesero_id');` |
| `cliente`     | `return $this->belongsTo(Cliente::class, 'cliente_id');`    |
| `cuenta`      | `return $this->belongsTo(Cuenta::class, 'cuenta_id');`      |
| `pedidoPadre` | `return $this->belongsTo(self::class, 'padre_pedido_id');`  |
| `subCuentas`  | `return $this->hasMany(self::class, 'padre_pedido_id');`    |
| `items`       | `return $this->hasMany(PedidoItem::class, 'pedido_id');`    |

**Dependencias de aplicación:** [EstadoItemPedido](../../app/Enums/Restaurante/EstadoItemPedido.php); [EstadoPedido](../../app/Enums/Restaurante/EstadoPedido.php); [Cliente](../../app/Repository/Models/Clientes/Cliente.php); [Colaborador](../../app/Repository/Models/Colaboradores/Colaborador.php); [Cuenta](../../app/Repository/Models/Cuentas/Cuenta.php); [Espacio](../../app/Repository/Models/Espacios/Espacio.php)

## PedidoItem

**Fuente:** [app/Repository/Models/Restaurante/PedidoItem.php](../../app/Repository/Models/Restaurante/PedidoItem.php)

**Operaciones públicas declaradas:**

```php
public function scopePorPreparar(Builder $query): void
public function scopePorDespachar(Builder $query): void
public function scopeParaArea(Builder $query, ?string $area): void
public function pedido(): BelongsTo
public function plato(): BelongsTo
public function producto(): BelongsTo
public function variante(): BelongsTo
public function esProducto(): bool
public function esPlato(): bool
public function tieneVariante(): bool
```

**Tabla explícita:** `pedido_items`

**Propiedades documentadas en el modelo (no sustituyen el esquema de migración):**

- `int $id`
- `int $pedido_id`
- `int\|null $plato_id`
- `string $tipo_item`
- `int\|null $producto_id`
- `int\|null $producto_variante_id`
- `AreaCocina\|null $area_cocina`
- `float $cantidad`
- `float $precio_unitario`
- `float $subtotal`
- `EstadoItemPedido $estado`
- `array<int, array<string, mixed>>\|null $bloqueo_stock_detalle`
- `CarbonInterface\|null $bloqueado_stock_en`
- `string\|null $notas`
- `string\|null $observaciones`
- `Plato\|null $plato`
- `Producto\|null $producto`
- `ProductoVariante\|null $variante`
- `Pedido\|null $pedido`

| Relación   | Declaración                                                                 |
| ---------- | --------------------------------------------------------------------------- |
| `pedido`   | `return $this->belongsTo(Pedido::class, 'pedido_id');`                      |
| `plato`    | `return $this->belongsTo(Plato::class, 'plato_id');`                        |
| `producto` | `return $this->belongsTo(Producto::class, 'producto_id');`                  |
| `variante` | `return $this->belongsTo(ProductoVariante::class, 'producto_variante_id');` |

**Dependencias de aplicación:** [AreaCocina](../../app/Enums/Restaurante/AreaCocina.php); [EstadoItemPedido](../../app/Enums/Restaurante/EstadoItemPedido.php); [Producto](../../app/Repository/Models/Catalogos/Producto.php); [ProductoVariante](../../app/Repository/Models/Catalogos/ProductoVariante.php)

## Plato

**Fuente:** [app/Repository/Models/Restaurante/Plato.php](../../app/Repository/Models/Restaurante/Plato.php)

**Operaciones públicas declaradas:**

```php
public function categoria(): BelongsTo
public function receta(): BelongsTo
public function ingredientes(): HasManyThrough
public function precios(): MorphMany
public function imagenes(): MorphMany
public function politicas(): MorphToMany
public function itemsPedido(): HasMany
public function scopeActivos(Builder $query): Builder
```

**Tabla explícita:** `platos`

**Propiedades documentadas en el modelo (no sustituyen el esquema de migración):**

- `int $id`
- `string $codigo`
- `string $nombre`
- `int\|null $categoria_id`
- `int\|null $producto_receta_id`
- `AreaCocina\|null $area_cocina`
- `string\|null $descripcion`
- `bool $web`
- `int $estado`
- `string\|null $tiempo_preparacion`

| Relación      | Declaración                                                       |
| ------------- | ----------------------------------------------------------------- |
| `categoria`   | `return $this->belongsTo(Catalogo::class, 'categoria_id');`       |
| `receta`      | `return $this->belongsTo(Producto::class, 'producto_receta_id');` |
| `precios`     | `return $this->morphMany(Precio::class, 'priceable');`            |
| `imagenes`    | `return $this->morphMany(Imagen::class, 'imagenable');`           |
| `itemsPedido` | `return $this->hasMany(PedidoItem::class, 'plato_id');`           |

**Dependencias de aplicación:** [AreaCocina](../../app/Enums/Restaurante/AreaCocina.php); [Catalogo](../../app/Repository/Models/Catalogos/Catalogo.php); [Producto](../../app/Repository/Models/Catalogos/Producto.php); [ProductoKit](../../app/Repository/Models/Inventario/ProductoKit.php); [Politica](../../app/Repository/Models/Politicas/Politica.php); [Imagen](../../app/Repository/Models/Shared/Imagen.php); [Precio](../../app/Repository/Models/Shared/Precio.php)

## ProcesoCocina

**Fuente:** [app/Repository/Models/Restaurante/ProcesoCocina.php](../../app/Repository/Models/Restaurante/ProcesoCocina.php)

**Operaciones públicas declaradas:**

```php
public function plato(): BelongsTo
public function productoOrigen(): BelongsTo
public function varianteOrigen(): BelongsTo
public function realizadoPor(): BelongsTo
public function loteResultado(): BelongsTo
public function items(): HasMany
public function getCostoPorPlatoAttribute(): float
```

**Tabla explícita:** `procesos_cocina`

| Relación         | Declaración                                                               |
| ---------------- | ------------------------------------------------------------------------- |
| `plato`          | `return $this->belongsTo(Plato::class, 'plato_id');`                      |
| `productoOrigen` | `return $this->belongsTo(Producto::class, 'producto_origen_id');`         |
| `varianteOrigen` | `return $this->belongsTo(ProductoVariante::class, 'variante_origen_id');` |
| `realizadoPor`   | `return $this->belongsTo(User::class, 'realizado_por');`                  |
| `loteResultado`  | `return $this->belongsTo(Lote::class, 'lote_resultado_id');`              |
| `items`          | `return $this->hasMany(ProcesoItem::class, 'proceso_id');`                |

**Dependencias de aplicación:** [Producto](../../app/Repository/Models/Catalogos/Producto.php); [ProductoVariante](../../app/Repository/Models/Catalogos/ProductoVariante.php); [Lote](../../app/Repository/Models/Inventario/Lote.php); [User](../../app/Repository/Models/User.php)

## ProcesoItem

**Fuente:** [app/Repository/Models/Restaurante/ProcesoItem.php](../../app/Repository/Models/Restaurante/ProcesoItem.php)

**Operaciones públicas declaradas:**

```php
public function proceso(): BelongsTo
public function productoDestino(): BelongsTo
public function varianteDestino(): BelongsTo
public function ubicacionDestino(): BelongsTo
```

**Tabla explícita:** `proceso_items`

| Relación           | Declaración                                                                |
| ------------------ | -------------------------------------------------------------------------- |
| `proceso`          | `return $this->belongsTo(ProcesoCocina::class, 'proceso_id');`             |
| `productoDestino`  | `return $this->belongsTo(Producto::class, 'producto_destino_id');`         |
| `varianteDestino`  | `return $this->belongsTo(ProductoVariante::class, 'variante_destino_id');` |
| `ubicacionDestino` | `return $this->belongsTo(Ubicacion::class, 'ubicacion_destino_id');`       |

**Dependencias de aplicación:** [Producto](../../app/Repository/Models/Catalogos/Producto.php); [ProductoVariante](../../app/Repository/Models/Catalogos/ProductoVariante.php); [Ubicacion](../../app/Repository/Models/Catalogos/Ubicacion.php)

## RecetaTransformacionMateriaPrima

**Fuente:** [app/Repository/Models/Restaurante/RecetaTransformacionMateriaPrima.php](../../app/Repository/Models/Restaurante/RecetaTransformacionMateriaPrima.php)

**Operaciones públicas declaradas:**

```php
public function productoMateriaPrima(): BelongsTo
public function varianteMateriaPrima(): BelongsTo
public function productoBruto(): BelongsTo
public function varianteBruta(): BelongsTo
public function unidadMedida(): BelongsTo
```

**Tabla explícita:** `restaurante_recetas_transformacion_materia_prima`

| Relación               | Declaración                                                                      |
| ---------------------- | -------------------------------------------------------------------------------- |
| `productoMateriaPrima` | `return $this->belongsTo(Producto::class, 'producto_materia_prima_id');`         |
| `varianteMateriaPrima` | `return $this->belongsTo(ProductoVariante::class, 'variante_materia_prima_id');` |
| `productoBruto`        | `return $this->belongsTo(Producto::class, 'producto_bruto_id');`                 |
| `varianteBruta`        | `return $this->belongsTo(ProductoVariante::class, 'variante_bruta_id');`         |
| `unidadMedida`         | `return $this->belongsTo(Catalogo::class, 'unidad_medida_id');`                  |

**Dependencias de aplicación:** [Catalogo](../../app/Repository/Models/Catalogos/Catalogo.php); [Producto](../../app/Repository/Models/Catalogos/Producto.php); [ProductoVariante](../../app/Repository/Models/Catalogos/ProductoVariante.php)

## SustitucionIngrediente

**Fuente:** [app/Repository/Models/Restaurante/SustitucionIngrediente.php](../../app/Repository/Models/Restaurante/SustitucionIngrediente.php)

**Operaciones públicas declaradas:**

```php
public function pedidoItem(): BelongsTo
public function plato(): BelongsTo
public function productoOriginal(): BelongsTo
public function varianteOriginal(): BelongsTo
public function productoSustituto(): BelongsTo
public function varianteSustituta(): BelongsTo
public function autorizadoPor(): BelongsTo
```

**Tabla explícita:** `restaurante_sustituciones_ingredientes`

| Relación            | Declaración                                                                  |
| ------------------- | ---------------------------------------------------------------------------- |
| `pedidoItem`        | `return $this->belongsTo(PedidoItem::class);`                                |
| `plato`             | `return $this->belongsTo(Plato::class);`                                     |
| `productoOriginal`  | `return $this->belongsTo(Producto::class, 'producto_original_id');`          |
| `varianteOriginal`  | `return $this->belongsTo(ProductoVariante::class, 'variante_original_id');`  |
| `productoSustituto` | `return $this->belongsTo(Producto::class, 'producto_sustituto_id');`         |
| `varianteSustituta` | `return $this->belongsTo(ProductoVariante::class, 'variante_sustituta_id');` |
| `autorizadoPor`     | `return $this->belongsTo(User::class, 'autorizado_por');`                    |

**Dependencias de aplicación:** [Producto](../../app/Repository/Models/Catalogos/Producto.php); [ProductoVariante](../../app/Repository/Models/Catalogos/ProductoVariante.php); [User](../../app/Repository/Models/User.php)

## TransformacionMateriaPrima

**Fuente:** [app/Repository/Models/Restaurante/TransformacionMateriaPrima.php](../../app/Repository/Models/Restaurante/TransformacionMateriaPrima.php)

**Operaciones públicas declaradas:**

```php
public function productoOrigen(): BelongsTo
public function varianteOrigen(): BelongsTo
public function ubicacionOrigen(): BelongsTo
public function realizadoPor(): BelongsTo
public function entradasInventario(): HasMany
public function items(): HasMany
```

**Tabla explícita:** `restaurante_transformaciones_materia_prima`

| Relación             | Declaración                                                                          |
| -------------------- | ------------------------------------------------------------------------------------ |
| `productoOrigen`     | `return $this->belongsTo(Producto::class, 'producto_origen_id');`                    |
| `varianteOrigen`     | `return $this->belongsTo(ProductoVariante::class, 'variante_origen_id');`            |
| `ubicacionOrigen`    | `return $this->belongsTo(Ubicacion::class, 'ubicacion_origen_id');`                  |
| `realizadoPor`       | `return $this->belongsTo(User::class, 'realizado_por');`                             |
| `entradasInventario` | `return $this->hasMany(MovimientoStock::class, 'documento_id')`                      |
| `items`              | `return $this->hasMany(TransformacionMateriaPrimaItem::class, 'transformacion_id');` |

**Dependencias de aplicación:** [Producto](../../app/Repository/Models/Catalogos/Producto.php); [ProductoVariante](../../app/Repository/Models/Catalogos/ProductoVariante.php); [Ubicacion](../../app/Repository/Models/Catalogos/Ubicacion.php); [MovimientoStock](../../app/Repository/Models/Inventario/MovimientoStock.php); [User](../../app/Repository/Models/User.php)

## TransformacionMateriaPrimaItem

**Fuente:** [app/Repository/Models/Restaurante/TransformacionMateriaPrimaItem.php](../../app/Repository/Models/Restaurante/TransformacionMateriaPrimaItem.php)

**Operaciones públicas declaradas:**

```php
public function transformacion(): BelongsTo
public function productoDestino(): BelongsTo
public function varianteDestino(): BelongsTo
public function ubicacionDestino(): BelongsTo
```

**Tabla explícita:** `restaurante_transformacion_materia_prima_items`

| Relación           | Declaración                                                                        |
| ------------------ | ---------------------------------------------------------------------------------- |
| `transformacion`   | `return $this->belongsTo(TransformacionMateriaPrima::class, 'transformacion_id');` |
| `productoDestino`  | `return $this->belongsTo(Producto::class, 'producto_destino_id');`                 |
| `varianteDestino`  | `return $this->belongsTo(ProductoVariante::class, 'variante_destino_id');`         |
| `ubicacionDestino` | `return $this->belongsTo(Ubicacion::class, 'ubicacion_destino_id');`               |

**Dependencias de aplicación:** [Producto](../../app/Repository/Models/Catalogos/Producto.php); [ProductoVariante](../../app/Repository/Models/Catalogos/ProductoVariante.php); [Ubicacion](../../app/Repository/Models/Catalogos/Ubicacion.php)

## ZonaDelivery

**Fuente:** [app/Repository/Models/Restaurante/ZonaDelivery.php](../../app/Repository/Models/Restaurante/ZonaDelivery.php)

**Operaciones públicas declaradas:**

```php
public function scopeActivas(Builder $query): Builder
public function scopeOrdenadas(Builder $query): Builder
```

**Tabla explícita:** `restaurante_zonas_delivery`

**Propiedades documentadas en el modelo (no sustituyen el esquema de migración):**

- `int $id`
- `string $codigo`
- `string $nombre`
- `float $costo_envio`
- `bool $activo`
- `list<string> $municipios`
- `int $orden`
- `Carbon\|null $created_at`
- `Carbon\|null $updated_at`

**Dependencias de aplicación:** Sin referencia local identificada por el extractor.
