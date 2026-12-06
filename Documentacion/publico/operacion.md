# Sitio público, contacto y consulta: flujos operativos

Fecha de contraste con código: **2026-12-02**. Estado: **documentado por lectura de implementación; aceptación funcional pendiente de ejecución**.

[Índice general](../README.md) · [Contratos técnicos por caso de uso](../auditoria/trazabilidad-casos-uso.md) · [Reportes y descargas](../reportes/catalogo.md)

## Actores, acceso y precondiciones

**Actores:** Visitante; personal que atiende las solicitudes públicas.

**Acceso:** Las consultas públicas no conceden acceso a datos privados; el acceso por código de reserva se limita al alcance de su autorización.

**Precondiciones comunes:** Habitaciones, espacios, servicios y promociones publicados; datos de contacto configurados.

**Controles e integración:** No interpretar una solicitud enviada como una reserva confirmada. La atención y cierre de contactos no tienen un recorrido completo acreditado por esta revisión.

Un error de validación exige corregir la entrada; un error después de un envío exige consultar el resultado antes de repetirlo. No se garantiza idempotencia en operaciones que no la declaran en su contrato. Los eventos y validaciones indicados en el anexo técnico son locales al archivo, no un análisis transitivo completo.

## Recorridos documentados

### PUBLICO-01 — Inicio y navegación

**Responsable y acceso:** Visitante; personal que atiende las solicitudes públicas. Aplican los controles de acceso indicados arriba según la acción.

**Disparador y entradas:** Fechas, recursos o categoría de interés.

**Secuencia:**

1. Abrir inicio.
2. consultar oferta publicada.
3. abrir detalle.
4. continuar a disponibilidad o solicitud.

**Salida y efecto:** Información pública; sin aplicar cobros ni inventario por navegar.

**Excepciones y recuperación:** Recurso no publicado o sin disponibilidad; mostrar alternativas sin exponer información interna.

**Aceptación por ejecutar:** comprobar la salida descrita con un caso válido; repetir con estado/entrada inválidos y con un actor sin permiso/propiedad cuando corresponda. En operaciones monetarias o físicas, comparar saldos y movimientos antes/después, incluidos reintentos sólo si existe garantía de idempotencia.

**Implementación:** [ObtenerDatosHome](../../app/Interactors/Home/ObtenerDatosHome.php)

**Pruebas relacionadas por referencia de clase (no ejecutadas en esta actualización):** Sin correspondencia nominal automática; aceptación de esta ficha pendiente. Esto no demuestra ausencia de otras pruebas.

### PUBLICO-02 — Solicitud de contacto o cotización

**Responsable y acceso:** Visitante; personal que atiende las solicitudes públicas. Aplican los controles de acceso indicados arriba según la acción.

**Disparador y entradas:** Identidad, contacto y contenido de solicitud según formulario.

**Secuencia:**

1. Capturar datos.
2. validar.
3. registrar solicitud.
4. consultar el resultado de envío.

**Salida y efecto:** Solicitud registrada; su atención posterior requiere seguimiento del hotel.

**Excepciones y recuperación:** Error de validación o envío; no prometer seguimiento automatizado que no está acreditado.

**Aceptación por ejecutar:** comprobar la salida descrita con un caso válido; repetir con estado/entrada inválidos y con un actor sin permiso/propiedad cuando corresponda. En operaciones monetarias o físicas, comparar saldos y movimientos antes/después, incluidos reintentos sólo si existe garantía de idempotencia.

**Implementación:** [RegistrarSolicitudPublica](../../app/Interactors/Shared/RegistrarSolicitudPublica.php)

**Pruebas relacionadas por referencia de clase (no ejecutadas en esta actualización):** Sin correspondencia nominal automática; aceptación de esta ficha pendiente. Esto no demuestra ausencia de otras pruebas.

### PUBLICO-03 — Consulta pública de pago

**Responsable y acceso:** Visitante; personal que atiende las solicitudes públicas. Aplican los controles de acceso indicados arriba según la acción.

**Disparador y entradas:** Identificador o token permitido por el punto de entrada.

**Secuencia:**

1. Acceder al enlace.
2. resolver el pago autorizado.
3. consultar su estado.

**Salida y efecto:** Estado informativo del pago; no equivale a aprobación bancaria.

**Excepciones y recuperación:** Token o recurso inválido; no inferir autorización por conocer un ID.

**Aceptación por ejecutar:** comprobar la salida descrita con un caso válido; repetir con estado/entrada inválidos y con un actor sin permiso/propiedad cuando corresponda. En operaciones monetarias o físicas, comparar saldos y movimientos antes/después, incluidos reintentos sólo si existe garantía de idempotencia.

**Implementación:** [ObtenerPagoPublico](../../app/Interactors/Publico/ObtenerPagoPublico.php)

**Pruebas relacionadas por referencia de clase (no ejecutadas en esta actualización):** Sin correspondencia nominal automática; aceptación de esta ficha pendiente. Esto no demuestra ausencia de otras pruebas.

## Estados y puntos de entrada

Los estados se obtienen de los enums y modelos del dominio; los valores exactos y rutas están en los anexos enlazados. No todos los estados enumerados admiten transición directa entre sí.

## Requerimientos y documentación complementaria

[Requerimientos relacionados por ámbito (no equivalencia uno a uno)](../requerimientos/01_catalogos_configuracion.md)

[Matriz RF → documentación → evidencia pendiente](../auditoria/trazabilidad-requerimientos.md)
