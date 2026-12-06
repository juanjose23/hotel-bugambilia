# Enums vigentes de restaurante y cuentas

Contraste: **2026-12-02**. Referencias al esquema actual; no se declara ejecución de pruebas.

[Flujo del operador](operacion.md) · [Cocina y buffet](../cocina/operacion.md) · [Contratos completos por caso de uso](../auditoria/trazabilidad-casos-uso.md)

La cuenta y el pago se comparten con el dominio Cuentas. Pedido/PedidoItem conservan la operación de restaurante. Los valores de estado, las relaciones y las firmas siguientes proceden del archivo enlazado; no son nuevas tablas ni API propuestas.

## BaseCalculo

**Fuente:** [app/Enums/Cuentas/BaseCalculo.php](../../app/Enums/Cuentas/BaseCalculo.php)

| Caso                | Valor |
| ------------------- | ----- |
| `SubtotalBruto`     | `1`   |
| `SubtotalNeto`      | `2`   |
| `TotalConImpuestos` | `3`   |
| `BaseManual`        | `4`   |

Los casos no implican transición libre entre todos los estados. Consultar reglas del proceso y getLabel/getColor del enum para presentación.

## CategoriaConsumo

**Fuente:** [app/Enums/Cuentas/CategoriaConsumo.php](../../app/Enums/Cuentas/CategoriaConsumo.php)

| Caso                  | Valor |
| --------------------- | ----- |
| `HOSPEDAJE`           | `1`   |
| `RESTAURANTE`         | `2`   |
| `BAR`                 | `3`   |
| `MINIBAR`             | `4`   |
| `LAVANDERIA`          | `5`   |
| `TRANSPORTE`          | `6`   |
| `SERVICIO_HABITACION` | `7`   |
| `SPA`                 | `8`   |
| `DANOS`               | `9`   |
| `PENALIZACIONES`      | `10`  |
| `OTROS_SERVICIOS`     | `11`  |
| `DESCUENTO`           | `12`  |
| `AJUSTE`              | `13`  |

Los casos no implican transición libre entre todos los estados. Consultar reglas del proceso y getLabel/getColor del enum para presentación.

## EstadoCuenta

**Fuente:** [app/Enums/Cuentas/EstadoCuenta.php](../../app/Enums/Cuentas/EstadoCuenta.php)

| Caso             | Valor |
| ---------------- | ----- |
| `SOLICITADA`     | `1`   |
| `ABIERTA`        | `2`   |
| `BLOQUEADA`      | `3`   |
| `PENDIENTE_PAGO` | `4`   |
| `CERRADA`        | `5`   |
| `ANULADA`        | `6`   |

Los casos no implican transición libre entre todos los estados. Consultar reglas del proceso y getLabel/getColor del enum para presentación.

## EstadoPago

**Fuente:** [app/Enums/Cuentas/EstadoPago.php](../../app/Enums/Cuentas/EstadoPago.php)

| Caso          | Valor |
| ------------- | ----- |
| `PENDIENTE`   | `1`   |
| `APLICADO`    | `2`   |
| `ANULADO`     | `3`   |
| `REEMBOLSADO` | `4`   |

Los casos no implican transición libre entre todos los estados. Consultar reglas del proceso y getLabel/getColor del enum para presentación.

## EstadoVenta

**Fuente:** [app/Enums/Cuentas/EstadoVenta.php](../../app/Enums/Cuentas/EstadoVenta.php)

| Caso          | Valor |
| ------------- | ----- |
| `Emitida`     | `1`   |
| `Anulada`     | `2`   |
| `NotaCredito` | `3`   |

Los casos no implican transición libre entre todos los estados. Consultar reglas del proceso y getLabel/getColor del enum para presentación.

## MetodoPago

**Fuente:** [app/Enums/Cuentas/MetodoPago.php](../../app/Enums/Cuentas/MetodoPago.php)

| Caso                  | Valor |
| --------------------- | ----- |
| `EFECTIVO`            | `1`   |
| `TARJETA_CREDITO`     | `2`   |
| `TARJETA_DEBITO`      | `3`   |
| `TRANSFERENCIA`       | `4`   |
| `DEPOSITO`            | `5`   |
| `PAGO_QR`             | `6`   |
| `CHEQUE`              | `7`   |
| `CARGO_HABITACION`    | `8`   |
| `CREDITO_CORPORATIVO` | `9`   |
| `PUNTOS_LEALTAD`      | `10`  |
| `CORTESIA`            | `11`  |

Los casos no implican transición libre entre todos los estados. Consultar reglas del proceso y getLabel/getColor del enum para presentación.

## ModoCargo

**Fuente:** [app/Enums/Cuentas/ModoCargo.php](../../app/Enums/Cuentas/ModoCargo.php)

| Caso         | Valor |
| ------------ | ----- |
| `Porcentaje` | `1`   |
| `MontoFijo`  | `2`   |
| `Manual`     | `3`   |

Los casos no implican transición libre entre todos los estados. Consultar reglas del proceso y getLabel/getColor del enum para presentación.

## TipoCargo

**Fuente:** [app/Enums/Cuentas/TipoCargo.php](../../app/Enums/Cuentas/TipoCargo.php)

| Caso        | Valor |
| ----------- | ----- |
| `Impuesto`  | `1`   |
| `Servicio`  | `2`   |
| `Propina`   | `3`   |
| `Descuento` | `4`   |
| `Recargo`   | `5`   |
| `Otro`      | `6`   |

Los casos no implican transición libre entre todos los estados. Consultar reglas del proceso y getLabel/getColor del enum para presentación.

## TipoCuenta

**Fuente:** [app/Enums/Cuentas/TipoCuenta.php](../../app/Enums/Cuentas/TipoCuenta.php)

| Caso                  | Valor |
| --------------------- | ----- |
| `ESTANCIA`            | `1`   |
| `RESTAURANTE_DIRECTO` | `2`   |
| `SERVICIO`            | `3`   |

Los casos no implican transición libre entre todos los estados. Consultar reglas del proceso y getLabel/getColor del enum para presentación.

## EstadoEspacio

**Fuente:** [app/Enums/HabitacionesEspacios/EstadoEspacio.php](../../app/Enums/HabitacionesEspacios/EstadoEspacio.php)

| Caso            | Valor |
| --------------- | ----- |
| `Inactivo`      | `0`   |
| `Disponible`    | `1`   |
| `Mantenimiento` | `2`   |
| `Limpieza`      | `3`   |
| `Reservado`     | `4`   |
| `Ocupado`       | `5`   |
| `Sucio`         | `6`   |

Los casos no implican transición libre entre todos los estados. Consultar reglas del proceso y getLabel/getColor del enum para presentación.

## TipoCocina

**Fuente:** [app/Enums/HabitacionesEspacios/TipoCocina.php](../../app/Enums/HabitacionesEspacios/TipoCocina.php)

| Caso     | Valor          |
| -------- | -------------- |
| `Buffet` | `'buffet'`     |
| `ACarta` | `'a_la_carta'` |
| `Mixto`  | `'mixto'`      |
| `Barra`  | `'barra'`      |

Los casos no implican transición libre entre todos los estados. Consultar reglas del proceso y getLabel/getColor del enum para presentación.

## TipoEspacio

**Fuente:** [app/Enums/HabitacionesEspacios/TipoEspacio.php](../../app/Enums/HabitacionesEspacios/TipoEspacio.php)

| Caso          | Valor           |
| ------------- | --------------- |
| `RESTAURANTE` | `'restaurante'` |
| `AMBIENTE`    | `'ambiente'`    |
| `TERRAZA`     | `'terraza'`     |
| `BAR`         | `'bar'`         |
| `MESA`        | `'mesa'`        |
| `GYM`         | `'gym'`         |
| `SALON`       | `'salon'`       |
| `SPA`         | `'spa'`         |
| `PISCINA`     | `'piscina'`     |
| `CANCHA`      | `'cancha'`      |
| `OTRO`        | `'otro'`        |

Los casos no implican transición libre entre todos los estados. Consultar reglas del proceso y getLabel/getColor del enum para presentación.

## TipoPrecioEspacio

**Fuente:** [app/Enums/HabitacionesEspacios/TipoPrecioEspacio.php](../../app/Enums/HabitacionesEspacios/TipoPrecioEspacio.php)

| Caso      | Valor        |
| --------- | ------------ |
| `Base`    | `'base'`     |
| `PorHora` | `'por_hora'` |

Los casos no implican transición libre entre todos los estados. Consultar reglas del proceso y getLabel/getColor del enum para presentación.

## TipoServicioEspacio

**Fuente:** [app/Enums/HabitacionesEspacios/TipoServicioEspacio.php](../../app/Enums/HabitacionesEspacios/TipoServicioEspacio.php)

| Caso           | Valor            |
| -------------- | ---------------- |
| `Meseros`      | `'meseros'`      |
| `Autoservicio` | `'autoservicio'` |
| `Mixto`        | `'mixto'`        |

Los casos no implican transición libre entre todos los estados. Consultar reglas del proceso y getLabel/getColor del enum para presentación.

## AreaCocina

**Fuente:** [app/Enums/Restaurante/AreaCocina.php](../../app/Enums/Restaurante/AreaCocina.php)

| Caso       | Valor        |
| ---------- | ------------ |
| `COCINA`   | `'cocina'`   |
| `BAR`      | `'bar'`      |
| `POSTRES`  | `'postres'`  |
| `PARRILLA` | `'parrilla'` |

Los casos no implican transición libre entre todos los estados. Consultar reglas del proceso y getLabel/getColor del enum para presentación.

## CategoriaPlato

**Fuente:** [app/Enums/Restaurante/CategoriaPlato.php](../../app/Enums/Restaurante/CategoriaPlato.php)

| Caso       | Valor             |
| ---------- | ----------------- |
| `Entradas` | `'REST_ENTRADAS'` |
| `Platos`   | `'REST_PLATOS'`   |
| `Postres`  | `'REST_POSTRES'`  |
| `Bebidas`  | `'REST_BEBIDAS'`  |
| `General`  | `'RESTAURANTE'`   |

Los casos no implican transición libre entre todos los estados. Consultar reglas del proceso y getLabel/getColor del enum para presentación.

## EstadoItemPedido

**Fuente:** [app/Enums/Restaurante/EstadoItemPedido.php](../../app/Enums/Restaurante/EstadoItemPedido.php)

| Caso              | Valor |
| ----------------- | ----- |
| `PENDIENTE`       | `1`   |
| `EN_PREPARACION`  | `2`   |
| `LISTO`           | `3`   |
| `SERVIDO`         | `4`   |
| `ANULADO`         | `5`   |
| `BLOQUEADO_STOCK` | `6`   |

Los casos no implican transición libre entre todos los estados. Consultar reglas del proceso y getLabel/getColor del enum para presentación.

## EstadoPedido

**Fuente:** [app/Enums/Restaurante/EstadoPedido.php](../../app/Enums/Restaurante/EstadoPedido.php)

| Caso                   | Valor |
| ---------------------- | ----- |
| `ABIERTO`              | `1`   |
| `EN_PREPARACION`       | `2`   |
| `LISTO`                | `3`   |
| `SERVIDO`              | `4`   |
| `PAGADO`               | `5`   |
| `CARGADO_A_HABITACION` | `6`   |
| `CANCELADO`            | `7`   |

Los casos no implican transición libre entre todos los estados. Consultar reglas del proceso y getLabel/getColor del enum para presentación.

## MotivoTransicionMesa

**Fuente:** [app/Enums/Restaurante/MotivoTransicionMesa.php](../../app/Enums/Restaurante/MotivoTransicionMesa.php)

| Caso                 | Valor                   |
| -------------------- | ----------------------- |
| `Manual`             | `'manual'`              |
| `AperturaPedido`     | `'apertura_pedido'`     |
| `CierrePedido`       | `'cierre_pedido'`       |
| `LlegadaReserva`     | `'llegada_reserva'`     |
| `CancelacionReserva` | `'cancelacion_reserva'` |
| `UnionMesas`         | `'union_mesas'`         |
| `SeparacionMesas`    | `'separacion_mesas'`    |
| `MovimientoCuenta`   | `'movimiento_cuenta'`   |
| `LimpiezaIniciada`   | `'limpieza_iniciada'`   |
| `LimpiezaCompletada` | `'limpieza_completada'` |
| `Administracion`     | `'administracion'`      |

Los casos no implican transición libre entre todos los estados. Consultar reglas del proceso y getLabel/getColor del enum para presentación.

## TipoTicketComanda

**Fuente:** [app/Enums/Restaurante/TipoTicketComanda.php](../../app/Enums/Restaurante/TipoTicketComanda.php)

| Caso          | Valor           |
| ------------- | --------------- |
| `NUEVO`       | `'nuevo'`       |
| `AGREGADO`    | `'agregado'`    |
| `CANCELACION` | `'cancelacion'` |
| `REIMPRESION` | `'reimpresion'` |

Los casos no implican transición libre entre todos los estados. Consultar reglas del proceso y getLabel/getColor del enum para presentación.

## UbicacionCocina

**Fuente:** [app/Enums/Restaurante/UbicacionCocina.php](../../app/Enums/Restaurante/UbicacionCocina.php)

| Caso          | Valor                  |
| ------------- | ---------------------- |
| `RESTAURANTE` | `'Cocina Restaurante'` |

Los casos no implican transición libre entre todos los estados. Consultar reglas del proceso y getLabel/getColor del enum para presentación.
