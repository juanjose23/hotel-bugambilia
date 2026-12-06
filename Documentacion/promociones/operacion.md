# Promociones y paquetes: flujos operativos

Fecha de contraste con código: **2026-12-02**. Estado: **documentado por lectura de implementación; aceptación funcional pendiente de ejecución**.

[Índice general](../README.md) · [Contratos técnicos por caso de uso](../auditoria/trazabilidad-casos-uso.md) · [Reportes y descargas](../reportes/catalogo.md)

## Actores, acceso y precondiciones

**Actores:** Administrador de promociones; visitante/cliente; recepción.

**Acceso:** Policy de promoción; consulta pública sólo de ofertas públicas vigentes. Las promociones privadas quedan para personal autorizado.

**Precondiciones comunes:** Componentes, precios, vigencia, capacidad y reglas de beneficio configurados.

**Controles e integración:** Un paquete puede combinar recursos: comprobar todos sus componentes, no sólo la habitación. Beneficio de cliente y promoción pública no son el mismo proceso.

Un error de validación exige corregir la entrada; un error después de un envío exige consultar el resultado antes de repetirlo. No se garantiza idempotencia en operaciones que no la declaran en su contrato. Los eventos y validaciones indicados en el anexo técnico son locales al archivo, no un análisis transitivo completo.

## Recorridos documentados

### PROMOCIONES-01 — Configurar y publicar promoción

**Responsable y acceso:** Administrador de promociones; visitante/cliente; recepción. Aplican los controles de acceso indicados arriba según la acción.

**Disparador y entradas:** Componentes, vigencia, precio, imágenes y visibilidad.

**Secuencia:**

1. Crear/editar.
2. sincronizar galería.
3. revisar componentes y reglas.
4. publicar si corresponde.

**Salida y efecto:** Oferta configurada con visibilidad real.

**Excepciones y recuperación:** Componente no disponible, vigencia expirada o promoción privada; no exponerla en catálogo público.

**Aceptación por ejecutar:** comprobar la salida descrita con un caso válido; repetir con estado/entrada inválidos y con un actor sin permiso/propiedad cuando corresponda. En operaciones monetarias o físicas, comparar saldos y movimientos antes/después, incluidos reintentos sólo si existe garantía de idempotencia.

**Implementación:** [SincronizarGaleriaPromocion](../../app/Interactors/Promociones/SincronizarGaleriaPromocion.php); [ObtenerPromociones](../../app/Interactors/Promociones/ObtenerPromociones.php)

**Pruebas relacionadas por referencia de clase (no ejecutadas en esta actualización):** Sin correspondencia nominal automática; aceptación de esta ficha pendiente. Esto no demuestra ausencia de otras pruebas.

### PROMOCIONES-02 — Reservar paquete público

**Responsable y acceso:** Administrador de promociones; visitante/cliente; recepción. Aplican los controles de acceso indicados arriba según la acción.

**Disparador y entradas:** Promoción, fechas, participantes y canal de pago.

**Secuencia:**

1. Consultar promoción vigente pública.
2. comprobar componentes.
3. crear reserva del paquete.
4. sincronizar cuenta.
5. continuar pago según política.

**Salida y efecto:** Reserva vinculada a componentes del paquete; pago y confirmación según su flujo.

**Excepciones y recuperación:** Disponibilidad parcial o condiciones no cumplidas; cancelar/reprogramar mediante reserva, conservando trazabilidad.

**Aceptación por ejecutar:** comprobar la salida descrita con un caso válido; repetir con estado/entrada inválidos y con un actor sin permiso/propiedad cuando corresponda. En operaciones monetarias o físicas, comparar saldos y movimientos antes/después, incluidos reintentos sólo si existe garantía de idempotencia.

**Implementación:** [ReservarPromocionPublica](../../app/Interactors/Promociones/ReservarPromocionPublica.php)

**Pruebas relacionadas por referencia de clase (no ejecutadas en esta actualización):** Sin correspondencia nominal automática; aceptación de esta ficha pendiente. Esto no demuestra ausencia de otras pruebas.

## Estados y puntos de entrada

Los estados se obtienen de los enums y modelos del dominio; los valores exactos y rutas están en los anexos enlazados. No todos los estados enumerados admiten transición directa entre sí.

## Requerimientos y documentación complementaria

[Requerimientos relacionados por ámbito (no equivalencia uno a uno)](../requerimientos/11_promociones_paquetes.md)

[Matriz RF → documentación → evidencia pendiente](../auditoria/trazabilidad-requerimientos.md)

[Detalle técnico y fichas previas conservadas](flujos.md)
