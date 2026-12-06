# Compras y proveedores: flujos operativos

Fecha de contraste con código: **2026-12-02**. Estado: **documentado por lectura de implementación; aceptación funcional pendiente de ejecución**.

[Índice general](../README.md) · [Contratos técnicos por caso de uso](../auditoria/trazabilidad-casos-uso.md) · [Reportes y descargas](../reportes/catalogo.md)

## Actores, acceso y precondiciones

**Actores:** Solicitante; aprobador; compras; almacén receptor; responsable de devoluciones.

**Acceso:** Policies y acciones de cada documento; aprobaciones y cambios de estado se ejecutan por casos de uso.

**Precondiciones comunes:** Proveedor, producto/variante, unidad, moneda y departamento según solicitud.

**Controles e integración:** Solicitud aprobada no es orden emitida; orden emitida no es recepción ni ingreso a stock. Conservar cantidades solicitadas/ordenadas/recibidas/devueltas.

Un error de validación exige corregir la entrada; un error después de un envío exige consultar el resultado antes de repetirlo. No se garantiza idempotencia en operaciones que no la declaran en su contrato. Los eventos y validaciones indicados en el anexo técnico son locales al archivo, no un análisis transitivo completo.

## Recorridos documentados

### COMPRAS-01 — Proveedor y solicitud

**Responsable y acceso:** Solicitante; aprobador; compras; almacén receptor; responsable de devoluciones. Aplican los controles de acceso indicados arriba según la acción.

**Disparador y entradas:** Datos del proveedor; necesidad, ítems y cantidades.

**Secuencia:**

1. Crear/actualizar proveedor.
2. crear solicitud con ítems.
3. revisar.
4. aprobar/rechazar/cancelar según estado.

**Salida y efecto:** Proveedor/solicitud y decisión registrados con código.

**Excepciones y recuperación:** Datos inválidos o estado no permitido; eliminación/restauración usan acciones separadas y dependencias.

**Aceptación por ejecutar:** comprobar la salida descrita con un caso válido; repetir con estado/entrada inválidos y con un actor sin permiso/propiedad cuando corresponda. En operaciones monetarias o físicas, comparar saldos y movimientos antes/después, incluidos reintentos sólo si existe garantía de idempotencia.

**Implementación:** [CrearProveedor](../../app/Interactors/Compras/Proveedores/CrearProveedor.php); [ActualizarProveedor](../../app/Interactors/Compras/Proveedores/ActualizarProveedor.php); [GenerarCodigoProveedor](../../app/Interactors/Compras/Proveedores/GenerarCodigoProveedor.php); [CrearSolicitudConItems](../../app/Interactors/Compras/Solicitudes/CrearSolicitudConItems.php); [GenerarCodigoSolicitud](../../app/Interactors/Compras/Solicitudes/GenerarCodigoSolicitud.php); [AprobarSolicitud](../../app/Interactors/Compras/Solicitudes/AprobarSolicitud.php); [RechazarSolicitud](../../app/Interactors/Compras/Solicitudes/RechazarSolicitud.php); [CancelarSolicitud](../../app/Interactors/Compras/Solicitudes/CancelarSolicitud.php)

**Pruebas relacionadas por referencia de clase (no ejecutadas en esta actualización):** Sin correspondencia nominal automática; aceptación de esta ficha pendiente. Esto no demuestra ausencia de otras pruebas.

### COMPRAS-02 — Eliminar/restaurar solicitud

**Responsable y acceso:** Solicitante; aprobador; compras; almacén receptor; responsable de devoluciones. Aplican los controles de acceso indicados arriba según la acción.

**Disparador y entradas:** Solicitud elegible y acción autorizada.

**Secuencia:**

1. Revisar dependencias.
2. eliminar lógicamente o restaurar.
3. eliminación permanente sólo por acción específica.

**Salida y efecto:** Estado de conservación de solicitud actualizado.

**Excepciones y recuperación:** No eliminar documentos relacionados para ocultar compromisos; respetar bloqueo por estado/dependencias.

**Aceptación por ejecutar:** comprobar la salida descrita con un caso válido; repetir con estado/entrada inválidos y con un actor sin permiso/propiedad cuando corresponda. En operaciones monetarias o físicas, comparar saldos y movimientos antes/después, incluidos reintentos sólo si existe garantía de idempotencia.

**Implementación:** [EliminarSolicitud](../../app/Interactors/Compras/Solicitudes/EliminarSolicitud.php); [RestaurarSolicitud](../../app/Interactors/Compras/Solicitudes/RestaurarSolicitud.php); [EliminarSolicitudPermanente](../../app/Interactors/Compras/Solicitudes/EliminarSolicitudPermanente.php)

**Pruebas relacionadas por referencia de clase (no ejecutadas en esta actualización):** Sin correspondencia nominal automática; aceptación de esta ficha pendiente. Esto no demuestra ausencia de otras pruebas.

### COMPRAS-03 — Cotización, comparativa y adjudicación

**Responsable y acceso:** Solicitante; aprobador; compras; almacén receptor; responsable de devoluciones. Aplican los controles de acceso indicados arriba según la acción.

**Disparador y entradas:** Ofertas, precios, impuestos, tiempos/logística e ítems.

**Secuencia:**

1. Capturar cotizaciones.
2. obtener comparativa.
3. seleccionar ganador global o por ítem.
4. aplicar recomendación logística cuando proceda.
5. actualizar estados/rechazar alternativas.

**Salida y efecto:** Adjudicación trazable por oferta/ítem.

**Excepciones y recuperación:** Comparar unidades/monedas/condiciones equivalentes; no asumir menor precio como única regla automática.

**Aceptación por ejecutar:** comprobar la salida descrita con un caso válido; repetir con estado/entrada inválidos y con un actor sin permiso/propiedad cuando corresponda. En operaciones monetarias o físicas, comparar saldos y movimientos antes/después, incluidos reintentos sólo si existe garantía de idempotencia.

**Implementación:** [ObtenerDatosComparativa](../../app/Interactors/Compras/Cotizaciones/ObtenerDatosComparativa.php); [ElegirCotizacionGanadora](../../app/Interactors/Compras/Cotizaciones/ElegirCotizacionGanadora.php); [SeleccionarItemGanador](../../app/Interactors/Compras/Cotizaciones/SeleccionarItemGanador.php); [AplicarRecomendacionLogistica](../../app/Interactors/Compras/Cotizaciones/AplicarRecomendacionLogistica.php); [ActualizarEstadosCotizacionesSolicitud](../../app/Interactors/Compras/Cotizaciones/ActualizarEstadosCotizacionesSolicitud.php); [RechazarCotizacion](../../app/Interactors/Compras/Cotizaciones/RechazarCotizacion.php)

**Pruebas relacionadas por referencia de clase (no ejecutadas en esta actualización):** Sin correspondencia nominal automática; aceptación de esta ficha pendiente. Esto no demuestra ausencia de otras pruebas.

### COMPRAS-04 — Generar y emitir orden

**Responsable y acceso:** Solicitante; aprobador; compras; almacén receptor; responsable de devoluciones. Aplican los controles de acceso indicados arriba según la acción.

**Disparador y entradas:** Cotización/comparativa adjudicada, proveedor e ítems.

**Secuencia:**

1. Generar orden(es) desde adjudicación.
2. revisar.
3. emitir.
4. consultar seguimiento.

**Salida y efecto:** Orden emitida según estado; puede haber varias por proveedores.

**Excepciones y recuperación:** Ítems sin ganador, cantidades inválidas o emisión no permitida; no duplicar orden al reintentar.

**Aceptación por ejecutar:** comprobar la salida descrita con un caso válido; repetir con estado/entrada inválidos y con un actor sin permiso/propiedad cuando corresponda. En operaciones monetarias o físicas, comparar saldos y movimientos antes/después, incluidos reintentos sólo si existe garantía de idempotencia.

**Implementación:** [GenerarOrdenDesdeCotizacion](../../app/Interactors/Compras/OrdenesCompra/GenerarOrdenDesdeCotizacion.php); [GenerarOrdenesDesdeComparativa](../../app/Interactors/Compras/OrdenesCompra/GenerarOrdenesDesdeComparativa.php); [EmitirOrdenCompra](../../app/Interactors/Compras/OrdenesCompra/EmitirOrdenCompra.php); [GenerarCodigoOrdenCompra](../../app/Interactors/Compras/OrdenesCompra/GenerarCodigoOrdenCompra.php)

**Pruebas relacionadas por referencia de clase (no ejecutadas en esta actualización):** Sin correspondencia nominal automática; aceptación de esta ficha pendiente. Esto no demuestra ausencia de otras pruebas.

### COMPRAS-05 — Recepción parcial/completa y stock

**Responsable y acceso:** Solicitante; aprobador; compras; almacén receptor; responsable de devoluciones. Aplican los controles de acceso indicados arriba según la acción.

**Disparador y entradas:** Orden, cantidades entregadas, inspección, lote/vencimiento y ubicaciones.

**Secuencia:**

1. Calcular/preparar recepción.
2. registrar aceptación/rechazo.
3. transicionar.
4. ingresar sólo cantidades aptas por inventario.
5. revisar pendiente.

**Salida y efecto:** Recepción documentada, stock aceptado y saldo por recibir.

**Excepciones y recuperación:** Exceso o rechazo de mercancía; recepción y registro de stock deben mantenerse relacionados.

**Aceptación por ejecutar:** comprobar la salida descrita con un caso válido; repetir con estado/entrada inválidos y con un actor sin permiso/propiedad cuando corresponda. En operaciones monetarias o físicas, comparar saldos y movimientos antes/después, incluidos reintentos sólo si existe garantía de idempotencia.

**Implementación:** [CalcularYPrepararRecepcion](../../app/Interactors/Compras/Recepciones/CalcularYPrepararRecepcion.php); [GestionarTransicionRecepcion](../../app/Interactors/Compras/Recepciones/GestionarTransicionRecepcion.php); [GenerarCodigoRecepcion](../../app/Interactors/Compras/Recepciones/GenerarCodigoRecepcion.php)

**Pruebas relacionadas por referencia de clase (no ejecutadas en esta actualización):** Sin correspondencia nominal automática; aceptación de esta ficha pendiente. Esto no demuestra ausencia de otras pruebas.

### COMPRAS-06 — Devolución y cierre de orden

**Responsable y acceso:** Solicitante; aprobador; compras; almacén receptor; responsable de devoluciones. Aplican los controles de acceso indicados arriba según la acción.

**Disparador y entradas:** Mercancía recibida, cantidad/motivo de devolución y orden.

**Secuencia:**

1. Registrar devolución.
2. revisar saldos físicos/documentales.
3. actualizar estado de orden.
4. finalizar/cancelar cuando reglas lo permitan.

**Salida y efecto:** Devolución y orden trazables; pendientes identificados.

**Excepciones y recuperación:** No finalizar sólo por imprimir OC; evitar devolver más de lo recibido/disponible.

**Aceptación por ejecutar:** comprobar la salida descrita con un caso válido; repetir con estado/entrada inválidos y con un actor sin permiso/propiedad cuando corresponda. En operaciones monetarias o físicas, comparar saldos y movimientos antes/después, incluidos reintentos sólo si existe garantía de idempotencia.

**Implementación:** [DevolverMercanciaProveedor](../../app/Interactors/Compras/Devoluciones/DevolverMercanciaProveedor.php); [GenerarCodigoDevolucion](../../app/Interactors/Compras/Devoluciones/GenerarCodigoDevolucion.php); [ActualizarEstadoOrdenCompra](../../app/Interactors/Compras/OrdenesCompra/ActualizarEstadoOrdenCompra.php); [FinalizarOrdenCompra](../../app/Interactors/Compras/OrdenesCompra/FinalizarOrdenCompra.php); [CancelarOrdenCompra](../../app/Interactors/Compras/OrdenesCompra/CancelarOrdenCompra.php)

**Pruebas relacionadas por referencia de clase (no ejecutadas en esta actualización):** Sin correspondencia nominal automática; aceptación de esta ficha pendiente. Esto no demuestra ausencia de otras pruebas.

## Estados y puntos de entrada

Los estados se obtienen de los enums y modelos del dominio; los valores exactos y rutas están en los anexos enlazados. No todos los estados enumerados admiten transición directa entre sí.

## Requerimientos y documentación complementaria

[Requerimientos relacionados por ámbito (no equivalencia uno a uno)](../requerimientos/08_compras_proveedores.md)

[Matriz RF → documentación → evidencia pendiente](../auditoria/trazabilidad-requerimientos.md)

[Detalle técnico y fichas previas conservadas](flujos.md)
