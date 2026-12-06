# Inventario, lotes y almacenes: flujos operativos

Fecha de contraste con código: **2026-12-02**. Estado: **documentado por lectura de implementación; aceptación funcional pendiente de ejecución**.

[Índice general](../README.md) · [Contratos técnicos por caso de uso](../auditoria/trazabilidad-casos-uso.md) · [Reportes y descargas](../reportes/catalogo.md)

## Actores, acceso y precondiciones

**Actores:** Almacenero; recepción de compras; supervisor de inventario/cuarentena.

**Acceso:** Policy/acciones de stock, lote, traslado e inventario físico; distinguir bodega autorizada y destino.

**Precondiciones comunes:** Producto/variante/unidad, ubicación y lote existentes; recepción apta si procede de compra.

**Controles e integración:** Stock por producto/variante, lote y ubicación; FEFO orienta selección de lotes utilizables. Una merma es salida con motivo; no sustituye ajuste por conteo. Rutas de reportes no acreditan cifras correctas.

Un error de validación exige corregir la entrada; un error después de un envío exige consultar el resultado antes de repetirlo. No se garantiza idempotencia en operaciones que no la declaran en su contrato. Los eventos y validaciones indicados en el anexo técnico son locales al archivo, no un análisis transitivo completo.

## Recorridos documentados

### INVENTARIO-01 — Entrada desde recepción

**Responsable y acceso:** Almacenero; recepción de compras; supervisor de inventario/cuarentena. Aplican los controles de acceso indicados arriba según la acción.

**Disparador y entradas:** Recepción, ítems, cantidades, lotes y distribución por ubicación.

**Secuencia:**

1. Validar recepción.
2. convertir ítems a ubicaciones.
3. registrar entrada.
4. consultar stock y movimientos.

**Salida y efecto:** Existencias según cantidades aceptadas y lote; compra pendiente no es stock.

**Excepciones y recuperación:** Recepción no apta, unidad/cantidad inválida o entrada repetida.

**Aceptación por ejecutar:** comprobar la salida descrita con un caso válido; repetir con estado/entrada inválidos y con un actor sin permiso/propiedad cuando corresponda. En operaciones monetarias o físicas, comparar saldos y movimientos antes/después, incluidos reintentos sólo si existe garantía de idempotencia.

**Implementación:** [ConvertirItemAUbicaciones](../../app/Interactors/Inventario/Recepciones/ConvertirItemAUbicaciones.php); [RegistrarEntradaRecepcion](../../app/Interactors/Inventario/Recepciones/RegistrarEntradaRecepcion.php)

**Pruebas relacionadas por referencia de clase (no ejecutadas en esta actualización):** Sin correspondencia nominal automática; aceptación de esta ficha pendiente. Esto no demuestra ausencia de otras pruebas.

### INVENTARIO-02 — Consumo y traslado

**Responsable y acceso:** Almacenero; recepción de compras; supervisor de inventario/cuarentena. Aplican los controles de acceso indicados arriba según la acción.

**Disparador y entradas:** Stock origen, cantidad y destino válido.

**Secuencia:**

1. Comprobar disponible.
2. consumir o trasladar por caso de uso.
3. revisar movimiento/saldos de origen/destino.

**Salida y efecto:** Salida/traslado trazable; verificar si el proceso consumidor incluye etapa en tránsito.

**Excepciones y recuperación:** Stock insuficiente, destino inválido o unidades incompatibles; no ajustar directamente cantidad_actual.

**Aceptación por ejecutar:** comprobar la salida descrita con un caso válido; repetir con estado/entrada inválidos y con un actor sin permiso/propiedad cuando corresponda. En operaciones monetarias o físicas, comparar saldos y movimientos antes/después, incluidos reintentos sólo si existe garantía de idempotencia.

**Implementación:** [ConsumirStock](../../app/Interactors/Inventario/ConsumirStock.php); [TrasladarEntreBodegas](../../app/Interactors/Inventario/TrasladarEntreBodegas.php); [TrasladarLote](../../app/Interactors/Inventario/Lotes/TrasladarLote.php)

**Pruebas relacionadas por referencia de clase (no ejecutadas en esta actualización):** [CorreccionesCriticasTest](../../tests/Unit/Seguridad/CorreccionesCriticasTest.php)

### INVENTARIO-03 — Cuarentena y caducidad

**Responsable y acceso:** Almacenero; recepción de compras; supervisor de inventario/cuarentena. Aplican los controles de acceso indicados arriba según la acción.

**Disparador y entradas:** Lote, inspección, motivo y fecha de vencimiento.

**Secuencia:**

1. Enviar a cuarentena.
2. revisar.
3. liberar o rechazar según resultado.
4. ejecutar verificación de caducidad por tarea prevista.

**Salida y efecto:** Lote con estado actualizado y restricciones según reglas.

**Excepciones y recuperación:** No utilizar lote vencido/rechazado como si fuera disponible; revisar destino de rechazo/merma.

**Aceptación por ejecutar:** comprobar la salida descrita con un caso válido; repetir con estado/entrada inválidos y con un actor sin permiso/propiedad cuando corresponda. En operaciones monetarias o físicas, comparar saldos y movimientos antes/después, incluidos reintentos sólo si existe garantía de idempotencia.

**Implementación:** [EnviarACuarentena](../../app/Interactors/Inventario/Lotes/EnviarACuarentena.php); [LiberarLotesCuarentena](../../app/Interactors/Inventario/Lotes/LiberarLotesCuarentena.php); [RechazarLotesCuarentena](../../app/Interactors/Inventario/Lotes/RechazarLotesCuarentena.php); [VerificarCaducidades](../../app/Interactors/Inventario/Lotes/VerificarCaducidades.php)

**Pruebas relacionadas por referencia de clase (no ejecutadas en esta actualización):** Sin correspondencia nominal automática; aceptación de esta ficha pendiente. Esto no demuestra ausencia de otras pruebas.

### INVENTARIO-04 — Ubicación física de lote

**Responsable y acceso:** Almacenero; recepción de compras; supervisor de inventario/cuarentena. Aplican los controles de acceso indicados arriba según la acción.

**Disparador y entradas:** Lote y sububicación.

**Secuencia:**

1. Seleccionar sububicación permitida.
2. asignar.
3. consultar localización del lote.

**Salida y efecto:** Referencia física de almacenamiento actualizada.

**Excepciones y recuperación:** Sububicación inválida; asignar ubicación no equivale a un traslado de cantidad.

**Aceptación por ejecutar:** comprobar la salida descrita con un caso válido; repetir con estado/entrada inválidos y con un actor sin permiso/propiedad cuando corresponda. En operaciones monetarias o físicas, comparar saldos y movimientos antes/después, incluidos reintentos sólo si existe garantía de idempotencia.

**Implementación:** [AsignarSubUbicacionLote](../../app/Interactors/Inventario/Lotes/AsignarSubUbicacionLote.php)

**Pruebas relacionadas por referencia de clase (no ejecutadas en esta actualización):** Sin correspondencia nominal automática; aceptación de esta ficha pendiente. Esto no demuestra ausencia de otras pruebas.

### INVENTARIO-05 — Merma individual y diaria

**Responsable y acceso:** Almacenero; recepción de compras; supervisor de inventario/cuarentena. Aplican los controles de acceso indicados arriba según la acción.

**Disparador y entradas:** Lote/stock, cantidad y motivo/fecha.

**Secuencia:**

1. Seleccionar existencias.
2. registrar merma individual o consolidada.
3. comprobar movimientos y saldo.

**Salida y efecto:** Salida por merma identificada por lote y responsable.

**Excepciones y recuperación:** Cantidad inválida o no disponible; no duplicar merma ya registrada por cocina/lavandería.

**Aceptación por ejecutar:** comprobar la salida descrita con un caso válido; repetir con estado/entrada inválidos y con un actor sin permiso/propiedad cuando corresponda. En operaciones monetarias o físicas, comparar saldos y movimientos antes/después, incluidos reintentos sólo si existe garantía de idempotencia.

**Implementación:** [RegistrarMerma](../../app/Interactors/Inventario/Lotes/RegistrarMerma.php); [RegistrarMermaGlobalDiaria](../../app/Interactors/Inventario/Lotes/RegistrarMermaGlobalDiaria.php)

**Pruebas relacionadas por referencia de clase (no ejecutadas en esta actualización):** [RestauranteInterfazBrowserTest](../../tests/Browser/RestauranteInterfazBrowserTest.php)

### INVENTARIO-06 — Inventario físico y ajuste

**Responsable y acceso:** Almacenero; recepción de compras; supervisor de inventario/cuarentena. Aplican los controles de acceso indicados arriba según la acción.

**Disparador y entradas:** Almacén, existencias y cantidades contadas.

**Secuencia:**

1. Preparar conteo.
2. registrar físico.
3. comparar teórico.
4. procesar diferencias por caso de uso.
5. revisar movimientos de ajuste.

**Salida y efecto:** Inventario procesado y diferencias trazables según estado.

**Excepciones y recuperación:** Conteo incompleto, estado incompatible o movimientos concurrentes; probar conservación y autorización de ajustes.

**Aceptación por ejecutar:** comprobar la salida descrita con un caso válido; repetir con estado/entrada inválidos y con un actor sin permiso/propiedad cuando corresponda. En operaciones monetarias o físicas, comparar saldos y movimientos antes/después, incluidos reintentos sólo si existe garantía de idempotencia.

**Implementación:** [ProcesarInventarioFisico](../../app/Interactors/Inventario/InventarioFisico/ProcesarInventarioFisico.php)

**Pruebas relacionadas por referencia de clase (no ejecutadas en esta actualización):** Sin correspondencia nominal automática; aceptación de esta ficha pendiente. Esto no demuestra ausencia de otras pruebas.

## Estados y puntos de entrada

Los estados se obtienen de los enums y modelos del dominio; los valores exactos y rutas están en los anexos enlazados. No todos los estados enumerados admiten transición directa entre sí.

## Requerimientos y documentación complementaria

[Requerimientos relacionados por ámbito (no equivalencia uno a uno)](../requerimientos/07_inventario_almacenes.md)

[Matriz RF → documentación → evidencia pendiente](../auditoria/trazabilidad-requerimientos.md)

[Detalle técnico y fichas previas conservadas](flujos.md)
