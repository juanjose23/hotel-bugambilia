# Cocina, materias primas y buffet: flujos operativos

Fecha de contraste con código: **2026-12-02**. Estado: **documentado por lectura de implementación; aceptación funcional pendiente de ejecución**.

[Índice general](../README.md) · [Contratos técnicos por caso de uso](../auditoria/trazabilidad-casos-uso.md) · [Reportes y descargas](../reportes/catalogo.md)

## Actores, acceso y precondiciones

**Actores:** Cocinero; encargado de producción; almacén despachador y receptor; supervisor de sustituciones/buffet.

**Acceso:** Permisos de cocina/abastecimiento y almacenes autorizados. La selección de lotes pertenece al retiro físico, no a un descuento invisible al enviar la comanda.

**Precondiciones comunes:** Recetas/unidades/transformaciones, lotes utilizables, stocks y ubicaciones de cocina configurados.

**Controles e integración:** Mostrar producto/variante, cantidad/unidad, almacén, lote y vencimiento. Confirmar lo retirado; si cambió el plan revisar nuevamente. No tratar tránsito como stock disponible en destino.

Un error de validación exige corregir la entrada; un error después de un envío exige consultar el resultado antes de repetirlo. No se garantiza idempotencia en operaciones que no la declaran en su contrato. Los eventos y validaciones indicados en el anexo técnico son locales al archivo, no un análisis transitivo completo.

## Recorridos documentados

### COCINA-01 — Plan FEFO y retiro de comanda

**Responsable y acceso:** Cocinero; encargado de producción; almacén despachador y receptor; supervisor de sustituciones/buffet. Aplican los controles de acceso indicados arriba según la acción.

**Disparador y entradas:** Partida en preparación y necesidades de receta/producto.

**Secuencia:**

1. Consultar plan sugerido.
2. revisar lote/ubicación/vencimiento/cantidad.
3. retirar físicamente.
4. confirmar sugerencia o selección con motivo.
5. registrar consumo.

**Salida y efecto:** Consumo trazable una vez por partida; consulta del plan no descuenta.

**Excepciones y recuperación:** Stock insuficiente, plan cambiado o estado no preparación; selección alternativa exige validación. Partida consumida no vuelve a descontar.

**Aceptación por ejecutar:** comprobar la salida descrita con un caso válido; repetir con estado/entrada inválidos y con un actor sin permiso/propiedad cuando corresponda. En operaciones monetarias o físicas, comparar saldos y movimientos antes/después, incluidos reintentos sólo si existe garantía de idempotencia.

**Implementación:** [ConfirmarRetiroComanda](../../app/Interactors/Restaurante/Cocina/ConfirmarRetiroComanda.php); [ConsumirIngredientesPedido](../../app/Interactors/Restaurante/Cocina/ConsumirIngredientesPedido.php); [DescontarStockProductoPedido](../../app/Interactors/Restaurante/Pedidos/DescontarStockProductoPedido.php)

**Pruebas relacionadas por referencia de clase (no ejecutadas en esta actualización):** [ConsumirIngredientesPedidoTest](../../tests/Feature/Restaurante/ConsumirIngredientesPedidoTest.php); [CorreccionesFlujoCocinaTest](../../tests/Feature/Restaurante/CorreccionesFlujoCocinaTest.php); [InterfazOperacionCocinaTest](../../tests/Feature/Restaurante/InterfazOperacionCocinaTest.php); [LotesRecepcionCocinaTest](../../tests/Feature/Restaurante/LotesRecepcionCocinaTest.php); [ProduccionBebidasBuffetTest](../../tests/Feature/Restaurante/ProduccionBebidasBuffetTest.php); [VentaProductosRestauranteTest](../../tests/Feature/Restaurante/VentaProductosRestauranteTest.php)

### COCINA-02 — Producción y transformación

**Responsable y acceso:** Cocinero; encargado de producción; almacén despachador y receptor; supervisor de sustituciones/buffet. Aplican los controles de acceso indicados arriba según la acción.

**Disparador y entradas:** Materia prima origen, rendimiento, destino, lote y vencimiento aplicable.

**Secuencia:**

1. Configurar regla.
2. planificar producción.
3. seleccionar lotes de origen.
4. confirmar producción.
5. registrar salida/entrada/rendimiento y merma según proceso.

**Salida y efecto:** Producto producido con trazabilidad a insumos, lote y caducidad; disponibilidad sólo tras registro válido.

**Excepciones y recuperación:** Cantidad/rendimiento inválido, insumo faltante o vencimiento requerido ausente; no producir con lote no utilizable.

**Aceptación por ejecutar:** comprobar la salida descrita con un caso válido; repetir con estado/entrada inválidos y con un actor sin permiso/propiedad cuando corresponda. En operaciones monetarias o físicas, comparar saldos y movimientos antes/después, incluidos reintentos sólo si existe garantía de idempotencia.

**Implementación:** [RegistrarReglaTransformacionMateriaPrima](../../app/Interactors/Restaurante/Cocina/RegistrarReglaTransformacionMateriaPrima.php); [TransformarMateriaPrimaCocina](../../app/Interactors/Restaurante/Cocina/TransformarMateriaPrimaCocina.php); [RegistrarProcesoCocina](../../app/Interactors/Restaurante/Cocina/RegistrarProcesoCocina.php); [ProcesarProcesoCocina](../../app/Interactors/Restaurante/Cocina/ProcesarProcesoCocina.php); [ConfirmarProduccionCocina](../../app/Interactors/Restaurante/Cocina/ConfirmarProduccionCocina.php)

**Pruebas relacionadas por referencia de clase (no ejecutadas en esta actualización):** [RestauranteInterfazBrowserTest](../../tests/Browser/RestauranteInterfazBrowserTest.php); [AsistenteRecetasMenuBuffetTest](../../tests/Feature/Restaurante/AsistenteRecetasMenuBuffetTest.php); [CorreccionesFlujoCocinaTest](../../tests/Feature/Restaurante/CorreccionesFlujoCocinaTest.php); [LotesRecepcionCocinaTest](../../tests/Feature/Restaurante/LotesRecepcionCocinaTest.php); [ProcesarProcesoCocinaTest](../../tests/Feature/Restaurante/ProcesarProcesoCocinaTest.php); [ProduccionBebidasBuffetTest](../../tests/Feature/Restaurante/ProduccionBebidasBuffetTest.php)

### COCINA-03 — Sustitución y faltantes

**Responsable y acceso:** Cocinero; encargado de producción; almacén despachador y receptor; supervisor de sustituciones/buffet. Aplican los controles de acceso indicados arriba según la acción.

**Disparador y entradas:** Ingrediente faltante, alternativa, cantidades y motivo.

**Secuencia:**

1. Identificar bloqueo.
2. solicitar/autorizar sustitución.
3. aplicar en preparación.
4. revalidar necesidades y retiro.
5. continuar.

**Salida y efecto:** Alternativa documentada en la preparación; consumo de lotes reales.

**Excepciones y recuperación:** Alternativa incompatible o no autorizada; no modificar silenciosamente receta maestra ni ocultar faltante.

**Aceptación por ejecutar:** comprobar la salida descrita con un caso válido; repetir con estado/entrada inválidos y con un actor sin permiso/propiedad cuando corresponda. En operaciones monetarias o físicas, comparar saldos y movimientos antes/después, incluidos reintentos sólo si existe garantía de idempotencia.

**Implementación:** [AutorizarSustitucionIngrediente](../../app/Interactors/Restaurante/Cocina/AutorizarSustitucionIngrediente.php); [SustituirIngredienteEnPreparacion](../../app/Interactors/Restaurante/Cocina/SustituirIngredienteEnPreparacion.php)

**Pruebas relacionadas por referencia de clase (no ejecutadas en esta actualización):** [ConsumirIngredientesPedidoTest](../../tests/Feature/Restaurante/ConsumirIngredientesPedidoTest.php); [LotesRecepcionCocinaTest](../../tests/Feature/Restaurante/LotesRecepcionCocinaTest.php)

### COCINA-04 — Solicitar y resolver abastecimiento

**Responsable y acceso:** Cocinero; encargado de producción; almacén despachador y receptor; supervisor de sustituciones/buffet. Aplican los controles de acceso indicados arriba según la acción.

**Disparador y entradas:** Variante, cantidades, almacén origen/destino y responsable.

**Secuencia:**

1. Crear solicitud.
2. revisar.
3. aprobar/rechazar.
4. despachar cantidad permitida.

**Salida y efecto:** Solicitud y despacho registrados; despacho no acredita recepción física.

**Excepciones y recuperación:** Origen/destino inválido, stock insuficiente o solicitud no aprobada.

**Aceptación por ejecutar:** comprobar la salida descrita con un caso válido; repetir con estado/entrada inválidos y con un actor sin permiso/propiedad cuando corresponda. En operaciones monetarias o físicas, comparar saldos y movimientos antes/después, incluidos reintentos sólo si existe garantía de idempotencia.

**Implementación:** [CrearSolicitudAbastecimientoCocina](../../app/Interactors/Restaurante/Cocina/CrearSolicitudAbastecimientoCocina.php); [ResolverSolicitudAbastecimientoCocina](../../app/Interactors/Restaurante/Cocina/ResolverSolicitudAbastecimientoCocina.php); [DespacharSolicitudAbastecimientoCocina](../../app/Interactors/Restaurante/Cocina/DespacharSolicitudAbastecimientoCocina.php)

**Pruebas relacionadas por referencia de clase (no ejecutadas en esta actualización):** [RestauranteInterfazBrowserTest](../../tests/Browser/RestauranteInterfazBrowserTest.php); [CrearSolicitudAbastecimientoCocinaTest](../../tests/Feature/Restaurante/CrearSolicitudAbastecimientoCocinaTest.php); [LotesRecepcionCocinaTest](../../tests/Feature/Restaurante/LotesRecepcionCocinaTest.php)

### COCINA-05 — Recibir despacho parcial o completo

**Responsable y acceso:** Cocinero; encargado de producción; almacén despachador y receptor; supervisor de sustituciones/buffet. Aplican los controles de acceso indicados arriba según la acción.

**Disparador y entradas:** Despacho en tránsito, lotes y cantidades recibidas.

**Secuencia:**

1. Contar e inspeccionar.
2. seleccionar recibido.
3. registrar recepción parcial/completa.
4. consultar pendiente y stock destino.

**Salida y efecto:** Sólo recibido entra en disponibilidad de destino; pendiente conserva trazabilidad.

**Excepciones y recuperación:** Recibir más de lo despachado, lote no permitido o repetición indebida; no sumar tránsito como recibido.

**Aceptación por ejecutar:** comprobar la salida descrita con un caso válido; repetir con estado/entrada inválidos y con un actor sin permiso/propiedad cuando corresponda. En operaciones monetarias o físicas, comparar saldos y movimientos antes/después, incluidos reintentos sólo si existe garantía de idempotencia.

**Implementación:** [RecibirDespachoCocina](../../app/Interactors/Restaurante/Cocina/RecibirDespachoCocina.php); [TrasladarExistenciasCocina](../../app/Interactors/Restaurante/Cocina/TrasladarExistenciasCocina.php)

**Pruebas relacionadas por referencia de clase (no ejecutadas en esta actualización):** [CrearSolicitudAbastecimientoCocinaTest](../../tests/Feature/Restaurante/CrearSolicitudAbastecimientoCocinaTest.php); [LotesRecepcionCocinaTest](../../tests/Feature/Restaurante/LotesRecepcionCocinaTest.php)

### COCINA-06 — Existencias y merma de cocina

**Responsable y acceso:** Cocinero; encargado de producción; almacén despachador y receptor; supervisor de sustituciones/buffet. Aplican los controles de acceso indicados arriba según la acción.

**Disparador y entradas:** Stock/lote, cantidad, ubicación y motivo.

**Secuencia:**

1. Consultar existencias.
2. registrar consumo/traslado/merma por operación apropiada.
3. revisar movimientos y saldos.

**Salida y efecto:** Movimiento físico trazable; merma separada de producción/venta.

**Excepciones y recuperación:** Cantidad superior a disponible o motivo inválido; evitar contabilizar dos veces el mismo consumo.

**Aceptación por ejecutar:** comprobar la salida descrita con un caso válido; repetir con estado/entrada inválidos y con un actor sin permiso/propiedad cuando corresponda. En operaciones monetarias o físicas, comparar saldos y movimientos antes/después, incluidos reintentos sólo si existe garantía de idempotencia.

**Implementación:** [ConsumirExistenciasCocina](../../app/Interactors/Restaurante/Cocina/ConsumirExistenciasCocina.php); [RegistrarMermaCocina](../../app/Interactors/Restaurante/Cocina/RegistrarMermaCocina.php); [TrasladarExistenciasCocina](../../app/Interactors/Restaurante/Cocina/TrasladarExistenciasCocina.php)

**Pruebas relacionadas por referencia de clase (no ejecutadas en esta actualización):** [CorreccionesFlujoCocinaTest](../../tests/Feature/Restaurante/CorreccionesFlujoCocinaTest.php)

### COCINA-07 — Buffet y servicio

**Responsable y acceso:** Cocinero; encargado de producción; almacén despachador y receptor; supervisor de sustituciones/buffet. Aplican los controles de acceso indicados arriba según la acción.

**Disparador y entradas:** Menú, producción, cantidades y almacenes autorizados.

**Secuencia:**

1. Organizar servicio.
2. preparar/abastecer.
3. gestionar disponibilidad/consumo.
4. registrar merma y cierre según acciones disponibles.

**Salida y efecto:** Servicio con origen de existencias y movimientos identificables.

**Excepciones y recuperación:** Almacén no autorizado, stock faltante o estado incompatible; no usar cualquier bodega como buffet.

**Aceptación por ejecutar:** comprobar la salida descrita con un caso válido; repetir con estado/entrada inválidos y con un actor sin permiso/propiedad cuando corresponda. En operaciones monetarias o físicas, comparar saldos y movimientos antes/después, incluidos reintentos sólo si existe garantía de idempotencia.

**Implementación:** [OrganizarServicioBuffet](../../app/Interactors/Restaurante/Cocina/OrganizarServicioBuffet.php); [GestionarBuffet](../../app/Interactors/Restaurante/Cocina/GestionarBuffet.php)

**Pruebas relacionadas por referencia de clase (no ejecutadas en esta actualización):** [AsistenteRecetasMenuBuffetTest](../../tests/Feature/Restaurante/AsistenteRecetasMenuBuffetTest.php); [InterfazOperacionCocinaTest](../../tests/Feature/Restaurante/InterfazOperacionCocinaTest.php); [LotesRecepcionCocinaTest](../../tests/Feature/Restaurante/LotesRecepcionCocinaTest.php); [ProduccionBebidasBuffetTest](../../tests/Feature/Restaurante/ProduccionBebidasBuffetTest.php)

## Estados y puntos de entrada

Los estados se obtienen de los enums y modelos del dominio; los valores exactos y rutas están en los anexos enlazados. No todos los estados enumerados admiten transición directa entre sí.

## Requerimientos y documentación complementaria

[Requerimientos relacionados por ámbito (no equivalencia uno a uno)](../requerimientos/05_restaurante_pos.md)

[Matriz RF → documentación → evidencia pendiente](../auditoria/trazabilidad-requerimientos.md)

[Detalle técnico y fichas previas conservadas](../restaurante/operacion-cocina-buffet.md)

[Guía transversal de restaurante y reservas](../../docs/operacion-reservas-mesas-pedidos-promociones.md)
