# Servicios y aforo: flujos operativos

Fecha de contraste con código: **2026-12-02**. Estado: **documentado por lectura de implementación; aceptación funcional pendiente de ejecución**.

[Índice general](../README.md) · [Contratos técnicos por caso de uso](../auditoria/trazabilidad-casos-uso.md) · [Reportes y descargas](../reportes/catalogo.md)

## Actores, acceso y precondiciones

**Actores:** Administrador de servicios; visitante; recepción y personal de atención.

**Acceso:** CRUD protegido por Policy/Shield; solicitudes del portal requieren autorización de reserva y Update:Servicio para su atención.

**Precondiciones comunes:** Servicio activo, precio vigente y recurso reservable cuando corresponda.

**Controles e integración:** La disponibilidad del servicio no se deduce sólo de que esté activo. Las solicitudes se cobran al completar su atención, según el flujo del portal.

Un error de validación exige corregir la entrada; un error después de un envío exige consultar el resultado antes de repetirlo. No se garantiza idempotencia en operaciones que no la declaran en su contrato. Los eventos y validaciones indicados en el anexo técnico son locales al archivo, no un análisis transitivo completo.

## Recorridos documentados

### SERVICIOS-01 — Configuración y publicación

**Responsable y acceso:** Administrador de servicios; visitante; recepción y personal de atención. Aplican los controles de acceso indicados arriba según la acción.

**Disparador y entradas:** Nombre, código, descripción, imágenes, precio y configuración reservable.

**Secuencia:**

1. Crear/editar.
2. generar código.
3. asociar tarifa.
4. sincronizar galería.
5. publicar.
6. revisar detalle público.

**Salida y efecto:** Servicio consultable y utilizable por reservas/portal.

**Excepciones y recuperación:** Tarifa inexistente, galería inválida o recurso no activo.

**Aceptación por ejecutar:** comprobar la salida descrita con un caso válido; repetir con estado/entrada inválidos y con un actor sin permiso/propiedad cuando corresponda. En operaciones monetarias o físicas, comparar saldos y movimientos antes/después, incluidos reintentos sólo si existe garantía de idempotencia.

**Implementación:** [GenerarCodigoServicio](../../app/Interactors/Servicios/GenerarCodigoServicio.php); [SincronizarGaleriaImagenes](../../app/Interactors/Servicios/SincronizarGaleriaImagenes.php); [ObtenerServicios](../../app/Interactors/Servicios/ObtenerServicios.php); [ObtenerServicioDetalle](../../app/Interactors/Servicios/ObtenerServicioDetalle.php)

**Pruebas relacionadas por referencia de clase (no ejecutadas en esta actualización):** [ServiciosTest](../../tests/Feature/Services/ServiciosTest.php)

### SERVICIOS-02 — Aforo y disponibilidad

**Responsable y acceso:** Administrador de servicios; visitante; recepción y personal de atención. Aplican los controles de acceso indicados arriba según la acción.

**Disparador y entradas:** Servicio/recurso, horario y cantidad de personas.

**Secuencia:**

1. Consultar aforo.
2. comprobar cupo y conflictos.
3. presentar disponibilidad.
4. volver a validar al registrar.

**Salida y efecto:** Disponibilidad para el intervalo y cantidad solicitados.

**Excepciones y recuperación:** Cupo agotado, solapamiento o recurso inactivo; no reservar sólo con el resultado de una consulta anterior.

**Aceptación por ejecutar:** comprobar la salida descrita con un caso válido; repetir con estado/entrada inválidos y con un actor sin permiso/propiedad cuando corresponda. En operaciones monetarias o físicas, comparar saldos y movimientos antes/después, incluidos reintentos sólo si existe garantía de idempotencia.

**Implementación:** [ObtenerAforoServicio](../../app/Interactors/Servicios/ObtenerAforoServicio.php); [ValidarCupoServicio](../../app/Interactors/Servicios/ValidarCupoServicio.php)

**Pruebas relacionadas por referencia de clase (no ejecutadas en esta actualización):** [ValidarCupoServicioTest](../../tests/Feature/Services/ValidarCupoServicioTest.php)

### SERVICIOS-03 — Histórico de precios y reportes

**Responsable y acceso:** Administrador de servicios; visitante; recepción y personal de atención. Aplican los controles de acceso indicados arriba según la acción.

**Disparador y entradas:** Servicio y filtros admitidos por el reporte.

**Secuencia:**

1. Elegir filtros.
2. generar formato disponible.
3. comprobar vigencias e importes mostrados.

**Salida y efecto:** Reporte de precios/servicios; no equivale a ingresos cobrados.

**Excepciones y recuperación:** Sin registros o filtros fuera del alcance del generador.

**Aceptación por ejecutar:** comprobar la salida descrita con un caso válido; repetir con estado/entrada inválidos y con un actor sin permiso/propiedad cuando corresponda. En operaciones monetarias o físicas, comparar saldos y movimientos antes/después, incluidos reintentos sólo si existe garantía de idempotencia.

**Implementación:** [GenerarReporteServicio](../../app/Interactors/Servicios/Reportes/GenerarReporteServicio.php)

**Pruebas relacionadas por referencia de clase (no ejecutadas en esta actualización):** Sin correspondencia nominal automática; aceptación de esta ficha pendiente. Esto no demuestra ausencia de otras pruebas.

## Estados y puntos de entrada

Los estados se obtienen de los enums y modelos del dominio; los valores exactos y rutas están en los anexos enlazados. No todos los estados enumerados admiten transición directa entre sí.

## Requerimientos y documentación complementaria

[Requerimientos relacionados por ámbito (no equivalencia uno a uno)](../requerimientos/02_servicios.md)

[Matriz RF → documentación → evidencia pendiente](../auditoria/trazabilidad-requerimientos.md)

[Detalle técnico y fichas previas conservadas](flujos.md)
