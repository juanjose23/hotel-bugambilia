# Activos fijos y mantenimiento: flujos operativos

Fecha de contraste con código: **2026-12-02**. Estado: **documentado por lectura de implementación; aceptación funcional pendiente de ejecución**.

[Índice general](../README.md) · [Contratos técnicos por caso de uso](../auditoria/trazabilidad-casos-uso.md) · [Reportes y descargas](../reportes/catalogo.md)

## Actores, acceso y precondiciones

**Actores:** Responsable de activos; mantenimiento; supervisor de baja/asignación.

**Acceso:** Policies/acciones de activo, asignación y mantenimiento; reporte conserva permisos de descarga.

**Precondiciones comunes:** Activo individualizado, ubicación/responsable y parámetros de vida útil/mantenimiento según operación.

**Controles e integración:** Se mantienen las fichas detalladas existentes. La documentación no certifica depreciación, disponibilidad física ni cierre de mantenimientos: requieren datos de prueba y revisión de resultados.

Un error de validación exige corregir la entrada; un error después de un envío exige consultar el resultado antes de repetirlo. No se garantiza idempotencia en operaciones que no la declaran en su contrato. Los eventos y validaciones indicados en el anexo técnico son locales al archivo, no un análisis transitivo completo.

## Recorridos documentados

### ACTIVOS-01 — Registrar e individualizar activos

**Responsable y acceso:** Responsable de activos; mantenimiento; supervisor de baja/asignación. Aplican los controles de acceso indicados arriba según la acción.

**Disparador y entradas:** Origen, producto, cantidad, código y datos individuales.

**Secuencia:**

1. Registrar adquisición/activo.
2. individualizar unidades.
3. comprobar identidad y datos por activo.

**Salida y efecto:** Activos identificables con trazabilidad al origen.

**Excepciones y recuperación:** Identificación duplicada, cantidades/datos inválidos; no confundir lote de producto con activo individual.

**Aceptación por ejecutar:** comprobar la salida descrita con un caso válido; repetir con estado/entrada inválidos y con un actor sin permiso/propiedad cuando corresponda. En operaciones monetarias o físicas, comparar saldos y movimientos antes/después, incluidos reintentos sólo si existe garantía de idempotencia.

**Implementación:** [RegistrarActivoFijo](../../app/Interactors/Activos/Gestion/RegistrarActivoFijo.php); [IndividualizarActivos](../../app/Interactors/Activos/Gestion/IndividualizarActivos.php)

**Pruebas relacionadas por referencia de clase (no ejecutadas en esta actualización):** Sin correspondencia nominal automática; aceptación de esta ficha pendiente. Esto no demuestra ausencia de otras pruebas.

### ACTIVOS-02 — Asignación y estado

**Responsable y acceso:** Responsable de activos; mantenimiento; supervisor de baja/asignación. Aplican los controles de acceso indicados arriba según la acción.

**Disparador y entradas:** Activo, ubicación/persona/espacio y fecha.

**Secuencia:**

1. Validar disponibilidad.
2. asignar.
3. consultar historial.
4. sincronizar estado cuando corresponda.

**Salida y efecto:** Asignación y estado lógico actualizados.

**Excepciones y recuperación:** Asignación incompatible o mantenimiento pendiente; revisar consistencia entre historial y ubicación actual.

**Aceptación por ejecutar:** comprobar la salida descrita con un caso válido; repetir con estado/entrada inválidos y con un actor sin permiso/propiedad cuando corresponda. En operaciones monetarias o físicas, comparar saldos y movimientos antes/después, incluidos reintentos sólo si existe garantía de idempotencia.

**Implementación:** [AsignarActivo](../../app/Interactors/Activos/Gestion/AsignarActivo.php); [SincronizarEstadoActivo](../../app/Interactors/Activos/Gestion/SincronizarEstadoActivo.php)

**Pruebas relacionadas por referencia de clase (no ejecutadas en esta actualización):** Sin correspondencia nominal automática; aceptación de esta ficha pendiente. Esto no demuestra ausencia de otras pruebas.

### ACTIVOS-03 — Mantenimiento correctivo y preventivo

**Responsable y acceso:** Responsable de activos; mantenimiento; supervisor de baja/asignación. Aplican los controles de acceso indicados arriba según la acción.

**Disparador y entradas:** Activo, plan/orden, fecha, costo y resultado.

**Secuencia:**

1. Enviar a mantenimiento o detectar preventivo.
2. notificar.
3. ejecutar.
4. completar.
5. sincronizar estado.

**Salida y efecto:** Orden y activo actualizados según resultado.

**Excepciones y recuperación:** No completar mantenimiento sólo por vencer fecha; revisar permisos y evidencia de trabajo.

**Aceptación por ejecutar:** comprobar la salida descrita con un caso válido; repetir con estado/entrada inválidos y con un actor sin permiso/propiedad cuando corresponda. En operaciones monetarias o físicas, comparar saldos y movimientos antes/después, incluidos reintentos sólo si existe garantía de idempotencia.

**Implementación:** [EnviarAMantenimiento](../../app/Interactors/Activos/Mantenimiento/EnviarAMantenimiento.php); [DetectarMantenimientosPreventivos](../../app/Interactors/Activos/Mantenimiento/DetectarMantenimientosPreventivos.php); [NotificarMantenimientos](../../app/Interactors/Activos/Mantenimiento/NotificarMantenimientos.php); [CompletarMantenimiento](../../app/Interactors/Activos/Mantenimiento/CompletarMantenimiento.php)

**Pruebas relacionadas por referencia de clase (no ejecutadas en esta actualización):** [ActivosSeederTest](../../tests/Feature/Activos/ActivosSeederTest.php)

### ACTIVOS-04 — Garantías, baja y documentos

**Responsable y acceso:** Responsable de activos; mantenimiento; supervisor de baja/asignación. Aplican los controles de acceso indicados arriba según la acción.

**Disparador y entradas:** Activo, vencimiento de garantía o tipo/motivo de baja.

**Secuencia:**

1. Verificar garantías.
2. revisar alertas.
3. tramitar baja si corresponde.
4. generar ficha/reporte autorizado.

**Salida y efecto:** Advertencia/baja/documento con su estado real.

**Excepciones y recuperación:** Baja incompatible o falta de justificación; no borrar historial del activo.

**Aceptación por ejecutar:** comprobar la salida descrita con un caso válido; repetir con estado/entrada inválidos y con un actor sin permiso/propiedad cuando corresponda. En operaciones monetarias o físicas, comparar saldos y movimientos antes/después, incluidos reintentos sólo si existe garantía de idempotencia.

**Implementación:** [VerificarGarantiasActivos](../../app/Interactors/Activos/Mantenimiento/VerificarGarantiasActivos.php); [DarDeBajaActivo](../../app/Interactors/Activos/Gestion/DarDeBajaActivo.php); [GenerarReporteActivo](../../app/Interactors/Activos/Reportes/GenerarReporteActivo.php)

**Pruebas relacionadas por referencia de clase (no ejecutadas en esta actualización):** Sin correspondencia nominal automática; aceptación de esta ficha pendiente. Esto no demuestra ausencia de otras pruebas.

## Estados y puntos de entrada

Los estados se obtienen de los enums y modelos del dominio; los valores exactos y rutas están en los anexos enlazados. No todos los estados enumerados admiten transición directa entre sí.

## Requerimientos y documentación complementaria

[Requerimientos relacionados por ámbito (no equivalencia uno a uno)](../requerimientos/09_activos_fijos.md)

[Matriz RF → documentación → evidencia pendiente](../auditoria/trazabilidad-requerimientos.md)

[Detalle técnico y fichas previas conservadas](flujos.md)
