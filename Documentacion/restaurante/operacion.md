# Restaurante, mesas, pedidos y entrega: flujos operativos

Fecha de contraste con código: **2026-12-02**. Estado: **documentado por lectura de implementación; aceptación funcional pendiente de ejecución**.

[Índice general](../README.md) · [Contratos técnicos por caso de uso](../auditoria/trazabilidad-casos-uso.md) · [Reportes y descargas](../reportes/catalogo.md)

## Actores, acceso y precondiciones

**Actores:** Cliente; mesero/POS; cocina; encargado de entrega; cajero.

**Acceso:** Policies y permisos de páginas/acciones; la cuenta usa CuentaPolicy. Kiosco y pedidos públicos no conceden permisos de caja.

**Precondiciones comunes:** Mesas/espacios, catálogo publicado, precios, zonas de entrega y almacenes configurados.

**Controles e integración:** Separar estado de pedido y de cada partida. Pedido pagado anticipadamente requiere servir antes de finalizar atención; cerrar no debe cobrar otra vez. Inventario se confirma por retiro físico en cocina.

Un error de validación exige corregir la entrada; un error después de un envío exige consultar el resultado antes de repetirlo. No se garantiza idempotencia en operaciones que no la declaran en su contrato. Los eventos y validaciones indicados en el anexo técnico son locales al archivo, no un análisis transitivo completo.

## Recorridos documentados

### RESTAURANTE-01 — Reserva de mesa y llegada

**Responsable y acceso:** Cliente; mesero/POS; cocina; encargado de entrega; cajero. Aplican los controles de acceso indicados arriba según la acción.

**Disparador y entradas:** Fecha, hora, personas, mesa y contacto.

**Secuencia:**

1. Consultar mesas.
2. crear reserva.
3. reasignar/unir si procede.
4. confirmar llegada.
5. abrir atención.

**Salida y efecto:** Reserva atendida y mesa coordinada con pedido/cuenta.

**Excepciones y recuperación:** Capacidad/horario incompatible; cancelar o procesar no-show con tolerancia del proceso.

**Aceptación por ejecutar:** comprobar la salida descrita con un caso válido; repetir con estado/entrada inválidos y con un actor sin permiso/propiedad cuando corresponda. En operaciones monetarias o físicas, comparar saldos y movimientos antes/después, incluidos reintentos sólo si existe garantía de idempotencia.

**Implementación:** [ObtenerMesasDisponibles](../../app/Interactors/Restaurante/Mesas/ObtenerMesasDisponibles.php); [CrearReservaMesaPublica](../../app/Interactors/Restaurante/Mesas/CrearReservaMesaPublica.php); [ReasignarMesaReserva](../../app/Interactors/Restaurante/Mesas/ReasignarMesaReserva.php); [ConfirmarLlegadaReservaMesa](../../app/Interactors/Restaurante/Mesas/ConfirmarLlegadaReservaMesa.php); [CancelarReservaMesa](../../app/Interactors/Restaurante/Mesas/CancelarReservaMesa.php); [ProcesarNoShowsRestaurante](../../app/Interactors/Restaurante/Mesas/ProcesarNoShowsRestaurante.php)

**Pruebas relacionadas por referencia de clase (no ejecutadas en esta actualización):** [FlujoPublicoRestauranteTest](../../tests/Feature/Restaurante/FlujoPublicoRestauranteTest.php); [NoShowRestauranteTest](../../tests/Feature/Restaurante/NoShowRestauranteTest.php); [ReasignarYUnionMesasTest](../../tests/Feature/Restaurante/ReasignarYUnionMesasTest.php)

### RESTAURANTE-02 — Abrir atención, consumo directo y cliente rápido

**Responsable y acceso:** Cliente; mesero/POS; cocina; encargado de entrega; cajero. Aplican los controles de acceso indicados arriba según la acción.

**Disparador y entradas:** Mesa/canal, cliente, artículos y cantidades.

**Secuencia:**

1. Identificar cliente.
2. abrir pedido/cuenta según modalidad.
3. agregar conceptos.
4. recalcular totales.

**Salida y efecto:** Pedido/cuenta vinculados con sus importes actuales.

**Excepciones y recuperación:** Mesa no disponible, precio ausente o artículos no aptos; no confundir consumo directo con crédito a habitación.

**Aceptación por ejecutar:** comprobar la salida descrita con un caso válido; repetir con estado/entrada inválidos y con un actor sin permiso/propiedad cuando corresponda. En operaciones monetarias o físicas, comparar saldos y movimientos antes/después, incluidos reintentos sólo si existe garantía de idempotencia.

**Implementación:** [RegistrarClienteRapido](../../app/Interactors/Restaurante/Pedidos/RegistrarClienteRapido.php); [AbrirPedidoMesa](../../app/Interactors/Restaurante/Pedidos/AbrirPedidoMesa.php); [AbrirCuentaYConsumoRestaurante](../../app/Interactors/Restaurante/Cuentas/AbrirCuentaYConsumoRestaurante.php); [RecalcularTotalesPedido](../../app/Interactors/Restaurante/Pedidos/RecalcularTotalesPedido.php); [AsignarCuentaAPedido](../../app/Interactors/Restaurante/Pedidos/AsignarCuentaAPedido.php)

**Pruebas relacionadas por referencia de clase (no ejecutadas en esta actualización):** [RestauranteInterfazBrowserTest](../../tests/Browser/RestauranteInterfazBrowserTest.php); [FlujoRestauranteTest](../../tests/Feature/Restaurante/FlujoRestauranteTest.php); [UnirMesasTest](../../tests/Feature/Restaurante/UnirMesasTest.php); [VentaProductosRestauranteTest](../../tests/Feature/Restaurante/VentaProductosRestauranteTest.php)

### RESTAURANTE-03 — Pedido público, kiosco y delivery

**Responsable y acceso:** Cliente; mesero/POS; cocina; encargado de entrega; cajero. Aplican los controles de acceso indicados arriba según la acción.

**Disparador y entradas:** Carrito, modalidad, cliente, dirección/zona y pago.

**Secuencia:**

1. Crear pedido.
2. preparar cuenta.
3. confirmar kiosco/canal.
4. validar zona y condiciones.
5. enviar a cocina según flujo.

**Salida y efecto:** Pedido público con cuenta y estado real; entrega y cobro continúan por sus operaciones.

**Excepciones y recuperación:** Zona no atendida, importe/precio cambiado o pago pendiente; no prometer entrega sólo por crear carrito.

**Aceptación por ejecutar:** comprobar la salida descrita con un caso válido; repetir con estado/entrada inválidos y con un actor sin permiso/propiedad cuando corresponda. En operaciones monetarias o físicas, comparar saldos y movimientos antes/después, incluidos reintentos sólo si existe garantía de idempotencia.

**Implementación:** [CrearPedidoPublico](../../app/Interactors/Restaurante/Pedidos/CrearPedidoPublico.php); [PrepararCuentaPedidoPublico](../../app/Interactors/Restaurante/Pedidos/PrepararCuentaPedidoPublico.php); [ConfirmarPedidoKiosko](../../app/Interactors/Restaurante/Pedidos/ConfirmarPedidoKiosko.php); [ObtenerRestaurante](../../app/Interactors/Restaurante/ObtenerRestaurante.php)

**Pruebas relacionadas por referencia de clase (no ejecutadas en esta actualización):** [CorreccionesCriticasTest](../../tests/Unit/Seguridad/CorreccionesCriticasTest.php)

### RESTAURANTE-04 — Enviar, preparar y servir

**Responsable y acceso:** Cliente; mesero/POS; cocina; encargado de entrega; cajero. Aplican los controles de acceso indicados arriba según la acción.

**Disparador y entradas:** Pedido abierto, partidas y disponibilidad de ingredientes/productos.

**Secuencia:**

1. Enviar a cocina.
2. plan de lotes y confirmación de retiro.
3. preparar.
4. marcar listo.
5. registrar servido.

**Salida y efecto:** Partidas con estado propio; pedido recalculado según conjunto de partidas.

**Excepciones y recuperación:** Falta de stock bloquea; resolver faltante/sustitución antes de reenviar. Reimprimir no vuelve a descontar.

**Aceptación por ejecutar:** comprobar la salida descrita con un caso válido; repetir con estado/entrada inválidos y con un actor sin permiso/propiedad cuando corresponda. En operaciones monetarias o físicas, comparar saldos y movimientos antes/después, incluidos reintentos sólo si existe garantía de idempotencia.

**Implementación:** [EnviarPedidoACocina](../../app/Interactors/Restaurante/Pedidos/EnviarPedidoACocina.php); [BloquearItemsPorFaltaStock](../../app/Interactors/Restaurante/Pedidos/BloquearItemsPorFaltaStock.php); [ResolverFaltanteStockPedido](../../app/Interactors/Restaurante/Pedidos/ResolverFaltanteStockPedido.php); [MarcarItemPedidoListo](../../app/Interactors/Restaurante/Cocina/MarcarItemPedidoListo.php); [MarcarItemServido](../../app/Interactors/Restaurante/Cocina/MarcarItemServido.php); [MarcarTodosItemsServidos](../../app/Interactors/Restaurante/Cocina/MarcarTodosItemsServidos.php); [ReenviarItemsPendientesACocina](../../app/Interactors/Restaurante/Cocina/ReenviarItemsPendientesACocina.php); [ReimprimirComanda](../../app/Interactors/Restaurante/Cocina/ReimprimirComanda.php)

**Pruebas relacionadas por referencia de clase (no ejecutadas en esta actualización):** [RestauranteInterfazBrowserTest](../../tests/Browser/RestauranteInterfazBrowserTest.php); [ConsumirIngredientesPedidoTest](../../tests/Feature/Restaurante/ConsumirIngredientesPedidoTest.php); [CorreccionesFlujoCocinaTest](../../tests/Feature/Restaurante/CorreccionesFlujoCocinaTest.php); [FlujoPublicoRestauranteTest](../../tests/Feature/Restaurante/FlujoPublicoRestauranteTest.php); [FlujoRestauranteTest](../../tests/Feature/Restaurante/FlujoRestauranteTest.php); [InterfazOperacionCocinaTest](../../tests/Feature/Restaurante/InterfazOperacionCocinaTest.php); [LotesRecepcionCocinaTest](../../tests/Feature/Restaurante/LotesRecepcionCocinaTest.php); [MarcarItemPedidoListoTest](../../tests/Feature/Restaurante/MarcarItemPedidoListoTest.php); [MarcarItemServidoTest](../../tests/Feature/Restaurante/MarcarItemServidoTest.php); [ProduccionBebidasBuffetTest](../../tests/Feature/Restaurante/ProduccionBebidasBuffetTest.php)

### RESTAURANTE-05 — Mover/unir/separar mesa, pedido o cuenta

**Responsable y acceso:** Cliente; mesero/POS; cocina; encargado de entrega; cajero. Aplican los controles de acceso indicados arriba según la acción.

**Disparador y entradas:** Mesa/cuenta origen y destino; partidas seleccionadas.

**Secuencia:**

1. Comprobar estado.
2. unir/mover/separar con su acción.
3. revisar cuenta, pedido y ocupación de ambas mesas.

**Salida y efecto:** Relaciones actualizadas conservando trazabilidad e importes.

**Excepciones y recuperación:** Destino ocupado o selección inválida; no duplicar pedidos, consumos ni pagos.

**Aceptación por ejecutar:** comprobar la salida descrita con un caso válido; repetir con estado/entrada inválidos y con un actor sin permiso/propiedad cuando corresponda. En operaciones monetarias o físicas, comparar saldos y movimientos antes/después, incluidos reintentos sólo si existe garantía de idempotencia.

**Implementación:** [CambiarEstadoMesa](../../app/Interactors/Restaurante/Mesas/CambiarEstadoMesa.php); [UnirMesas](../../app/Interactors/Restaurante/Mesas/UnirMesas.php); [SepararMesas](../../app/Interactors/Restaurante/Mesas/SepararMesas.php); [MoverCuentaMesa](../../app/Interactors/Restaurante/Mesas/MoverCuentaMesa.php); [SepararPedido](../../app/Interactors/Restaurante/Pedidos/SepararPedido.php)

**Pruebas relacionadas por referencia de clase (no ejecutadas en esta actualización):** [MesaTrazabilidadYLimpiezaTest](../../tests/Feature/Restaurante/MesaTrazabilidadYLimpiezaTest.php); [UnirMesasTest](../../tests/Feature/Restaurante/UnirMesasTest.php)

### RESTAURANTE-06 — Cargar a habitación y descontar

**Responsable y acceso:** Cliente; mesero/POS; cocina; encargado de entrega; cajero. Aplican los controles de acceso indicados arriba según la acción.

**Disparador y entradas:** Pedido, cuenta de estancia y descuento permitido.

**Secuencia:**

1. Autorizar cuenta/crédito.
2. cargar pedido.
3. aplicar descuento si procede.
4. recalcular cuenta.

**Salida y efecto:** Consumo asociado a estancia; no equivale a pago inmediato.

**Excepciones y recuperación:** Habitación sin crédito, cuenta cerrada o descuento inválido.

**Aceptación por ejecutar:** comprobar la salida descrita con un caso válido; repetir con estado/entrada inválidos y con un actor sin permiso/propiedad cuando corresponda. En operaciones monetarias o físicas, comparar saldos y movimientos antes/después, incluidos reintentos sólo si existe garantía de idempotencia.

**Implementación:** [CargarPedidoACuenta](../../app/Interactors/Restaurante/Pedidos/CargarPedidoACuenta.php); [AplicarDescuentoCuenta](../../app/Interactors/Restaurante/Cuentas/AplicarDescuentoCuenta.php)

**Pruebas relacionadas por referencia de clase (no ejecutadas en esta actualización):** Sin correspondencia nominal automática; aceptación de esta ficha pendiente. Esto no demuestra ausencia de otras pruebas.

### RESTAURANTE-07 — Cobrar y finalizar atención

**Responsable y acceso:** Cliente; mesero/POS; cocina; encargado de entrega; cajero. Aplican los controles de acceso indicados arriba según la acción.

**Disparador y entradas:** Cuenta/pedido, método, saldo y estado de servicio.

**Secuencia:**

1. Cobrar por cuentas/caja o confirmar Stripe.
2. revisar partidas servidas.
3. finalizar pedido servido.
4. pasar mesa al circuito de limpieza.

**Salida y efecto:** Pago/venta sin duplicación; atención finalizada cuando corresponde.

**Excepciones y recuperación:** Pago pendiente o partidas sin servir; una atención pagada anticipadamente no se cobra otra vez al cerrar.

**Aceptación por ejecutar:** comprobar la salida descrita con un caso válido; repetir con estado/entrada inválidos y con un actor sin permiso/propiedad cuando corresponda. En operaciones monetarias o físicas, comparar saldos y movimientos antes/después, incluidos reintentos sólo si existe garantía de idempotencia.

**Implementación:** [CerrarPedidoMesa](../../app/Interactors/Restaurante/Pedidos/CerrarPedidoMesa.php); [FinalizarPedidosServidosCuenta](../../app/Interactors/Restaurante/Pedidos/FinalizarPedidosServidosCuenta.php); [ConfirmarPagoStripePedido](../../app/Interactors/Restaurante/Pedidos/ConfirmarPagoStripePedido.php); [AplicarPagoPedidoStripe](../../app/Interactors/Restaurante/Pedidos/AplicarPagoPedidoStripe.php)

**Pruebas relacionadas por referencia de clase (no ejecutadas en esta actualización):** [RestauranteInterfazBrowserTest](../../tests/Browser/RestauranteInterfazBrowserTest.php); [FlujoPublicoRestauranteTest](../../tests/Feature/Restaurante/FlujoPublicoRestauranteTest.php); [FlujoRestauranteTest](../../tests/Feature/Restaurante/FlujoRestauranteTest.php)

### RESTAURANTE-08 — Anular partida o cancelar pedido

**Responsable y acceso:** Cliente; mesero/POS; cocina; encargado de entrega; cajero. Aplican los controles de acceso indicados arriba según la acción.

**Disparador y entradas:** Partida/pedido, motivo y responsable.

**Secuencia:**

1. Verificar estado.
2. anular partidas o cancelar.
3. revisar consumo, merma, importe y relación con cuenta.

**Salida y efecto:** Cancelación/anulación trazable; revisar reversión física/financiera según proceso.

**Excepciones y recuperación:** Producto ya consumido o pago existente no desaparece por cambiar estado; gestionar merma/devolución separadamente.

**Aceptación por ejecutar:** comprobar la salida descrita con un caso válido; repetir con estado/entrada inválidos y con un actor sin permiso/propiedad cuando corresponda. En operaciones monetarias o físicas, comparar saldos y movimientos antes/después, incluidos reintentos sólo si existe garantía de idempotencia.

**Implementación:** [CancelarPedido](../../app/Interactors/Restaurante/Pedidos/CancelarPedido.php); [AnularItemPedido](../../app/Interactors/Restaurante/Cocina/AnularItemPedido.php); [AnularTodosItemsActivos](../../app/Interactors/Restaurante/Cocina/AnularTodosItemsActivos.php)

**Pruebas relacionadas por referencia de clase (no ejecutadas en esta actualización):** [AnularItemPedidoTest](../../tests/Feature/Restaurante/AnularItemPedidoTest.php); [CancelarPedidoTest](../../tests/Feature/Restaurante/CancelarPedidoTest.php); [CorreccionesFlujoCocinaTest](../../tests/Feature/Restaurante/CorreccionesFlujoCocinaTest.php); [FlujoPublicoRestauranteTest](../../tests/Feature/Restaurante/FlujoPublicoRestauranteTest.php)

## Estados y puntos de entrada

Los estados se obtienen de los enums y modelos del dominio; los valores exactos y rutas están en los anexos enlazados. No todos los estados enumerados admiten transición directa entre sí.

## Requerimientos y documentación complementaria

[Requerimientos relacionados por ámbito (no equivalencia uno a uno)](../requerimientos/05_restaurante_pos.md)

[Matriz RF → documentación → evidencia pendiente](../auditoria/trazabilidad-requerimientos.md)

[Detalle técnico y fichas previas conservadas](flujos.md)

[Guía transversal de restaurante y reservas](../../docs/operacion-reservas-mesas-pedidos-promociones.md)
