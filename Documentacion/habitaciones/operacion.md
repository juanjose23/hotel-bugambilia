# Habitaciones y espacios: flujos operativos

Fecha de contraste con código: **2026-12-02**. Estado: **documentado por lectura de implementación; aceptación funcional pendiente de ejecución**.

[Índice general](../README.md) · [Contratos técnicos por caso de uso](../auditoria/trazabilidad-casos-uso.md) · [Reportes y descargas](../reportes/catalogo.md)

## Actores, acceso y precondiciones

**Actores:** Administrador de alojamiento/espacios; recepción; visitante para consultas públicas.

**Acceso:** Permisos de recurso y acciones de habitación/espacio; disponibilidad pública sin información de huéspedes.

**Precondiciones comunes:** Tipos, capacidad, tarifas y estados configurados; activos y packs disponibles cuando se asignen.

**Controles e integración:** La galería y los atributos no reservan capacidad. Las fichas detalladas existentes se conservan; vincular cada cambio con disponibilidad, reserva y limpieza.

Un error de validación exige corregir la entrada; un error después de un envío exige consultar el resultado antes de repetirlo. No se garantiza idempotencia en operaciones que no la declaran en su contrato. Los eventos y validaciones indicados en el anexo técnico son locales al archivo, no un análisis transitivo completo.

## Recorridos documentados

### HABITACIONES-01 — Configuración de habitación y galería

**Responsable y acceso:** Administrador de alojamiento/espacios; recepción; visitante para consultas públicas. Aplican los controles de acceso indicados arriba según la acción.

**Disparador y entradas:** Tipo, número/código, capacidad, vistas, imágenes, precios y estado.

**Secuencia:**

1. Crear/editar.
2. generar código/slug.
3. sincronizar vistas/galería.
4. guardar.
5. revisar detalle público y opciones de reserva.

**Salida y efecto:** Habitación configurada; estado y tarifa usados por consultas de disponibilidad.

**Excepciones y recuperación:** Duplicados, tarifa ausente o capacidad inválida; no publicar recursos incompletos.

**Aceptación por ejecutar:** comprobar la salida descrita con un caso válido; repetir con estado/entrada inválidos y con un actor sin permiso/propiedad cuando corresponda. En operaciones monetarias o físicas, comparar saldos y movimientos antes/después, incluidos reintentos sólo si existe garantía de idempotencia.

**Implementación:** [GenerarCodigoHabitacion](../../app/Interactors/Habitaciones/GenerarCodigoHabitacion.php); [GenerarSlugHabitacion](../../app/Interactors/Habitaciones/GenerarSlugHabitacion.php); [SincronizarVistasHabitacion](../../app/Interactors/Habitaciones/SincronizarVistasHabitacion.php); [SincronizarGaleriaImagenesHabitacion](../../app/Interactors/Habitaciones/SincronizarGaleriaImagenesHabitacion.php); [ObtenerHabitaciones](../../app/Interactors/Habitaciones/ObtenerHabitaciones.php); [ObtenerHabitacionDetalle](../../app/Interactors/Habitaciones/ObtenerHabitacionDetalle.php); [ObtenerHabitacionReserva](../../app/Interactors/Habitaciones/ObtenerHabitacionReserva.php)

**Pruebas relacionadas por referencia de clase (no ejecutadas en esta actualización):** [VistasHabitacionFormularioTest](../../tests/Feature/Habitaciones/VistasHabitacionFormularioTest.php); [NormalizacionModulosCriticosTest](../../tests/Feature/Reservas/NormalizacionModulosCriticosTest.php)

### HABITACIONES-02 — Clonación y packs

**Responsable y acceso:** Administrador de alojamiento/espacios; recepción; visitante para consultas públicas. Aplican los controles de acceso indicados arriba según la acción.

**Disparador y entradas:** Habitación origen, nuevos datos y pack seleccionado.

**Secuencia:**

1. Clonar.
2. revisar identidad y configuración copiada.
3. asignar pack.
4. comprobar componentes/activos vinculados.

**Salida y efecto:** Nueva habitación o asignación de pack según operación.

**Excepciones y recuperación:** No asumir que clonar copia reservas ni inventario físico; revisar activos resultantes.

**Aceptación por ejecutar:** comprobar la salida descrita con un caso válido; repetir con estado/entrada inválidos y con un actor sin permiso/propiedad cuando corresponda. En operaciones monetarias o físicas, comparar saldos y movimientos antes/después, incluidos reintentos sólo si existe garantía de idempotencia.

**Implementación:** [ClonarHabitacion](../../app/Interactors/Habitaciones/ClonarHabitacion.php); [AsignarPackAHabitacion](../../app/Interactors/Habitaciones/AsignarPackAHabitacion.php)

**Pruebas relacionadas por referencia de clase (no ejecutadas en esta actualización):** Sin correspondencia nominal automática; aceptación de esta ficha pendiente. Esto no demuestra ausencia de otras pruebas.

### HABITACIONES-03 — Espacios, mesas y activos

**Responsable y acceso:** Administrador de alojamiento/espacios; recepción; visitante para consultas públicas. Aplican los controles de acceso indicados arriba según la acción.

**Disparador y entradas:** Espacio, tipo, capacidad, servicios y activos seleccionados.

**Secuencia:**

1. Crear/editar espacio.
2. sincronizar relaciones.
3. consultar detalle.
4. usar disponibilidad de su proceso de reserva.

**Salida y efecto:** Espacio disponible para la operación correspondiente; mesas coordinadas con restaurante.

**Excepciones y recuperación:** Conflictos de capacidad, estado o asignaciones; la disponibilidad se revalida al reservar.

**Aceptación por ejecutar:** comprobar la salida descrita con un caso válido; repetir con estado/entrada inválidos y con un actor sin permiso/propiedad cuando corresponda. En operaciones monetarias o físicas, comparar saldos y movimientos antes/después, incluidos reintentos sólo si existe garantía de idempotencia.

**Implementación:** [ObtenerEspacios](../../app/Interactors/Espacios/ObtenerEspacios.php); [ObtenerEspacioDetalle](../../app/Interactors/Espacios/ObtenerEspacioDetalle.php); [SincronizarActivosEspacio](../../app/Interactors/Espacios/SincronizarActivosEspacio.php)

**Pruebas relacionadas por referencia de clase (no ejecutadas en esta actualización):** [SincronizarActivosEspacioTest](../../tests/Feature/Espacios/SincronizarActivosEspacioTest.php)

## Estados y puntos de entrada

Los estados se obtienen de los enums y modelos del dominio; los valores exactos y rutas están en los anexos enlazados. No todos los estados enumerados admiten transición directa entre sí.

## Requerimientos y documentación complementaria

[Requerimientos relacionados por ámbito (no equivalencia uno a uno)](../requerimientos/03_habitaciones_espacios.md)

[Matriz RF → documentación → evidencia pendiente](../auditoria/trazabilidad-requerimientos.md)

[Detalle técnico y fichas previas conservadas](flujos.md)
