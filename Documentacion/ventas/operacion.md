# Ventas directas y anulaciones: flujos operativos

Fecha de contraste con código: **2026-12-02**. Estado: **documentado por lectura de implementación; aceptación funcional pendiente de ejecución**.

[Índice general](../README.md) · [Contratos técnicos por caso de uso](../auditoria/trazabilidad-casos-uso.md) · [Reportes y descargas](../reportes/catalogo.md)

## Actores, acceso y precondiciones

**Actores:** Operador de ventas y supervisor autorizado.

**Acceso:** Policy Venta y autorizaciones del punto de entrada; emisión fiscal y cobro conservan permisos separados.

**Precondiciones comunes:** Cliente/detalles/moneda conocidos; cuenta liquidada si se origina por cierre.

**Controles e integración:** No tratar total vendido como efectivo recibido ni como factura emitida. Una devolución requiere su proceso financiero y físico correspondiente.

Un error de validación exige corregir la entrada; un error después de un envío exige consultar el resultado antes de repetirlo. No se garantiza idempotencia en operaciones que no la declaran en su contrato. Los eventos y validaciones indicados en el anexo técnico son locales al archivo, no un análisis transitivo completo.

## Recorridos documentados

### VENTAS-01 — Registrar venta directa

**Responsable y acceso:** Operador de ventas y supervisor autorizado. Aplican los controles de acceso indicados arriba según la acción.

**Disparador y entradas:** Cliente, conceptos, cantidades, precios y moneda.

**Secuencia:**

1. Validar datos.
2. registrar venta/detalles.
3. consultar importes y estado.
4. continuar facturación/cobro según el punto de entrada.

**Salida y efecto:** Venta persistida con su origen; comprobar relación con pagos/documentos.

**Excepciones y recuperación:** Datos inválidos, producto/importe no permitido; no asumir stock y factura por la sola existencia de venta.

**Aceptación por ejecutar:** comprobar la salida descrita con un caso válido; repetir con estado/entrada inválidos y con un actor sin permiso/propiedad cuando corresponda. En operaciones monetarias o físicas, comparar saldos y movimientos antes/después, incluidos reintentos sólo si existe garantía de idempotencia.

**Implementación:** [RegistrarVentaDirecta](../../app/Interactors/Ventas/RegistrarVentaDirecta.php)

**Pruebas relacionadas por referencia de clase (no ejecutadas en esta actualización):** Sin correspondencia nominal automática; aceptación de esta ficha pendiente. Esto no demuestra ausencia de otras pruebas.

### VENTAS-02 — Venta por cuenta y anulación

**Responsable y acceso:** Operador de ventas y supervisor autorizado. Aplican los controles de acceso indicados arriba según la acción.

**Disparador y entradas:** Cuenta cerrable o venta existente; motivo para anular.

**Secuencia:**

1. Cerrar cuenta por su caso de uso.
2. consultar venta vinculada.
3. si procede anular venta por acción autorizada.
4. revisar documentos relacionados.

**Salida y efecto:** Venta registrada/anulada según operación; reversión de pago/factura no se presume.

**Excepciones y recuperación:** Estado incompatible o relaciones fiscales; conservar historial y no borrar folios.

**Aceptación por ejecutar:** comprobar la salida descrita con un caso válido; repetir con estado/entrada inválidos y con un actor sin permiso/propiedad cuando corresponda. En operaciones monetarias o físicas, comparar saldos y movimientos antes/después, incluidos reintentos sólo si existe garantía de idempotencia.

**Implementación:** [AnularVenta](../../app/Interactors/Ventas/AnularVenta.php); [CerrarCuentaYGenerarVenta](../../app/Interactors/Cuentas/Gestion/CerrarCuentaYGenerarVenta.php)

**Pruebas relacionadas por referencia de clase (no ejecutadas en esta actualización):** [escenarios-integridad-fiscal](../../tests/Support/escenarios-integridad-fiscal.php); [IntegridadFiscalTest](../../tests/Feature/Facturacion/IntegridadFiscalTest.php)

## Estados y puntos de entrada

Los estados se obtienen de los enums y modelos del dominio; los valores exactos y rutas están en los anexos enlazados. No todos los estados enumerados admiten transición directa entre sí.

## Requerimientos y documentación complementaria

[Requerimientos relacionados por ámbito (no equivalencia uno a uno)](../requerimientos/06_facturacion_caja.md)

[Matriz RF → documentación → evidencia pendiente](../auditoria/trazabilidad-requerimientos.md)
