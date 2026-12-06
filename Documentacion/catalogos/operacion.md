# Catálogos, monedas, precios y políticas: flujos operativos

Fecha de contraste con código: **2026-12-02**. Estado: **documentado por lectura de implementación; aceptación funcional pendiente de ejecución**.

[Índice general](../README.md) · [Contratos técnicos por caso de uso](../auditoria/trazabilidad-casos-uso.md) · [Reportes y descargas](../reportes/catalogo.md)

## Actores, acceso y precondiciones

**Actores:** Administrador de configuración y personal con permisos del catálogo correspondiente.

**Acceso:** Aplicar la Policy/Shield del recurso y el permiso de cada acción; el nombre exacto se consulta en la matriz técnica. No usar un rol fijo como sustituto del permiso.

**Precondiciones comunes:** Catálogos base, unidades, monedas y ubicaciones relacionados existentes.

**Controles e integración:** Conservar la diferencia entre configuración futura y transacciones históricas. La importación no demuestra por sí sola la creación correcta de stock. Políticas y monedas tienen operaciones fuera de Interactors.

Un error de validación exige corregir la entrada; un error después de un envío exige consultar el resultado antes de repetirlo. No se garantiza idempotencia en operaciones que no la declaran en su contrato. Los eventos y validaciones indicados en el anexo técnico son locales al archivo, no un análisis transitivo completo.

## Recorridos documentados

### CATALOGOS-01 — Mantenimiento de catálogos y productos

**Responsable y acceso:** Administrador de configuración y personal con permisos del catálogo correspondiente. Aplican los controles de acceso indicados arriba según la acción.

**Disparador y entradas:** Datos de categoría, unidad, marca, proveedor de referencia, producto y variante.

**Secuencia:**

1. Abrir recurso autorizado.
2. completar relaciones.
3. validar.
4. guardar.
5. revisar detalle y disponibilidad para selección.

**Salida y efecto:** Catálogo disponible para operaciones posteriores; no crea una recepción por guardar un producto.

**Excepciones y recuperación:** Duplicados y relaciones inválidas; revisar dependencias antes de desactivar o eliminar.

**Aceptación por ejecutar:** comprobar la salida descrita con un caso válido; repetir con estado/entrada inválidos y con un actor sin permiso/propiedad cuando corresponda. En operaciones monetarias o físicas, comparar saldos y movimientos antes/después, incluidos reintentos sólo si existe garantía de idempotencia.

**Implementación:** [ImportarProductos](../../app/Interactors/Catalogos/Productos/ImportarProductos.php)

**Pruebas relacionadas por referencia de clase (no ejecutadas en esta actualización):** Sin correspondencia nominal automática; aceptación de esta ficha pendiente. Esto no demuestra ausencia de otras pruebas.

### CATALOGOS-02 — Importación de productos

**Responsable y acceso:** Administrador de configuración y personal con permisos del catálogo correspondiente. Aplican los controles de acceso indicados arriba según la acción.

**Disparador y entradas:** Archivo y estructura admitidos por ImportarProductos.

**Secuencia:**

1. Seleccionar archivo.
2. validar contenido.
3. ejecutar importación.
4. revisar resultado y errores antes de operar con los productos.

**Salida y efecto:** Productos según el resultado real de la importación.

**Excepciones y recuperación:** Columnas, referencias o valores inválidos; verificar las unidades y variantes importadas.

**Aceptación por ejecutar:** comprobar la salida descrita con un caso válido; repetir con estado/entrada inválidos y con un actor sin permiso/propiedad cuando corresponda. En operaciones monetarias o físicas, comparar saldos y movimientos antes/después, incluidos reintentos sólo si existe garantía de idempotencia.

**Implementación:** [ImportarProductos](../../app/Interactors/Catalogos/Productos/ImportarProductos.php)

**Pruebas relacionadas por referencia de clase (no ejecutadas en esta actualización):** Sin correspondencia nominal automática; aceptación de esta ficha pendiente. Esto no demuestra ausencia de otras pruebas.

### CATALOGOS-03 — Precios y servicios asociados

**Responsable y acceso:** Administrador de configuración y personal con permisos del catálogo correspondiente. Aplican los controles de acceso indicados arriba según la acción.

**Disparador y entradas:** Entidad, moneda, tarifa, vigencia y servicio.

**Secuencia:**

1. Asignar precio/servicio.
2. comprobar duplicidad y vigencia.
3. guardar.
4. consultar la tarifa usada por la operación consumidora.

**Salida y efecto:** Precio o servicio asociado; su aplicación depende de la consulta de vigencia.

**Excepciones y recuperación:** Duplicidad, moneda sin tasa o falta de tarifa; no sustituir por un importe inventado.

**Aceptación por ejecutar:** comprobar la salida descrita con un caso válido; repetir con estado/entrada inválidos y con un actor sin permiso/propiedad cuando corresponda. En operaciones monetarias o físicas, comparar saldos y movimientos antes/después, incluidos reintentos sólo si existe garantía de idempotencia.

**Implementación:** [AsignarPrecio](../../app/Interactors/Shared/AsignarPrecio.php); [ActualizarPrecio](../../app/Interactors/Shared/ActualizarPrecio.php); [AsignarServicio](../../app/Interactors/Shared/AsignarServicio.php)

**Pruebas relacionadas por referencia de clase (no ejecutadas en esta actualización):** [SharedUseCasesTest](../../tests/Feature/Shared/SharedUseCasesTest.php)

### CATALOGOS-04 — Monedas y tasas de cambio

**Responsable y acceso:** Administrador de configuración y personal con permisos del catálogo correspondiente. Aplican los controles de acceso indicados arriba según la acción.

**Disparador y entradas:** Moneda origen/destino, valor y fecha de vigencia.

**Secuencia:**

1. Registrar moneda/tasa desde el recurso.
2. validar.
3. consultar tasa aplicable a la fecha.
4. efectuar la conversión a través de la regla de monedas.

**Salida y efecto:** Valor convertido según la tasa aplicable; conservar la moneda de la cuenta/documento.

**Excepciones y recuperación:** Falta de tasa o vigencias conflictivas; no sumar importes de monedas distintas como si fueran equivalentes.

**Aceptación por ejecutar:** comprobar la salida descrita con un caso válido; repetir con estado/entrada inválidos y con un actor sin permiso/propiedad cuando corresponda. En operaciones monetarias o físicas, comparar saldos y movimientos antes/después, incluidos reintentos sólo si existe garantía de idempotencia.

**Implementación:** La operación se resuelve en recursos, acciones o repositorios; consultar los puntos de entrada de este módulo en el anexo técnico. No se inventa un Interactor inexistente.

**Pruebas relacionadas por referencia de clase (no ejecutadas en esta actualización):** Sin correspondencia nominal automática; aceptación de esta ficha pendiente. Esto no demuestra ausencia de otras pruebas.

### CATALOGOS-05 — Políticas del hotel

**Responsable y acceso:** Administrador de configuración y personal con permisos del catálogo correspondiente. Aplican los controles de acceso indicados arriba según la acción.

**Disparador y entradas:** Entidad afectada, regla de pago/cancelación, anticipación y parámetros disponibles.

**Secuencia:**

1. Configurar política autorizada.
2. guardar.
3. revisar su aplicación al cotizar, confirmar o cancelar.

**Salida y efecto:** Condición disponible para las reglas del proceso correspondiente.

**Excepciones y recuperación:** No asumir que toda política modifica reservas ya cerradas; validar el caso consumidor y su fecha.

**Aceptación por ejecutar:** comprobar la salida descrita con un caso válido; repetir con estado/entrada inválidos y con un actor sin permiso/propiedad cuando corresponda. En operaciones monetarias o físicas, comparar saldos y movimientos antes/después, incluidos reintentos sólo si existe garantía de idempotencia.

**Implementación:** La operación se resuelve en recursos, acciones o repositorios; consultar los puntos de entrada de este módulo en el anexo técnico. No se inventa un Interactor inexistente.

**Pruebas relacionadas por referencia de clase (no ejecutadas en esta actualización):** Sin correspondencia nominal automática; aceptación de esta ficha pendiente. Esto no demuestra ausencia de otras pruebas.

## Estados y puntos de entrada

Los estados se obtienen de los enums y modelos del dominio; los valores exactos y rutas están en los anexos enlazados. No todos los estados enumerados admiten transición directa entre sí.

## Requerimientos y documentación complementaria

[Requerimientos relacionados por ámbito (no equivalencia uno a uno)](../requerimientos/01_catalogos_configuracion.md)

[Matriz RF → documentación → evidencia pendiente](../auditoria/trazabilidad-requerimientos.md)

[Detalle técnico y fichas previas conservadas](flujos.md)
