# Caja, bancos, comprobantes y tesorería: flujos operativos

Fecha de contraste con código: **2026-12-02**. Estado: **documentado por lectura de implementación; aceptación funcional pendiente de ejecución**.

[Índice general](../README.md) · [Contratos técnicos por caso de uso](../auditoria/trazabilidad-casos-uso.md) · [Reportes y descargas](../reportes/catalogo.md)

## Actores, acceso y precondiciones

**Actores:** Cajero; responsable de fondos; revisor distinto del solicitante; cliente que presenta comprobante propio.

**Acceso:** TESORERIA_ENABLED/config tesoreria.habilitado y permisos explícitos de cada método. La separación de funciones se comprueba en servidor; consultar matriz técnica para literales.

**Precondiciones comunes:** Cajas/fondos activos con moneda; usuario autorizado; claves de operación válidas; archivos en disco privado.

**Controles e integración:** No activar ni migrar el entorno como parte de leer esta guía. La clave idempotente conserva el contenido de la operación: reutilizarla con otros datos debe rechazarse. Conciliar requiere evidencia bancaria; presentar imagen no aplica pago.

Un error de validación exige corregir la entrada; un error después de un envío exige consultar el resultado antes de repetirlo. No se garantiza idempotencia en operaciones que no la declaran en su contrato. Los eventos y validaciones indicados en el anexo técnico son locales al archivo, no un análisis transitivo completo.

## Recorridos documentados

### TESORERIA-01 — Configurar caja y abrir turno

**Responsable y acceso:** Cajero; responsable de fondos; revisor distinto del solicitante; cliente que presenta comprobante propio. Aplican los controles de acceso indicados arriba según la acción.

**Disparador y entradas:** Caja física, ubicación, monedas, fondo por cada moneda, procedencia y clave.

**Secuencia:**

1. Crear caja autorizada.
2. abrir turno.
3. registrar fondos incluso cero por moneda.
4. consultar sesión activa.

**Salida y efecto:** Sesión abierta para caja/cajero; saldo separado por moneda.

**Excepciones y recuperación:** Caja/cajero con turno abierto o en revisión; fondos incompletos; procedencia insuficiente.

**Aceptación por ejecutar:** comprobar la salida descrita con un caso válido; repetir con estado/entrada inválidos y con un actor sin permiso/propiedad cuando corresponda. En operaciones monetarias o físicas, comparar saldos y movimientos antes/después, incluidos reintentos sólo si existe garantía de idempotencia.

**Implementación:** [GestionarCaja](../../app/Interactors/Tesoreria/GestionarCaja.php)

**Pruebas relacionadas por referencia de clase (no ejecutadas en esta actualización):** [GestionCajaTest](../../tests/Feature/Tesoreria/GestionCajaTest.php); [OperacionCajeroUnicoTest](../../tests/Feature/Tesoreria/OperacionCajeroUnicoTest.php); [TesoreriaIntegralTest](../../tests/Feature/Tesoreria/TesoreriaIntegralTest.php)

### TESORERIA-02 — Cobrar efectivo y registrar movimiento

**Responsable y acceso:** Cajero; responsable de fondos; revisor distinto del solicitante; cliente que presenta comprobante propio. Aplican los controles de acceso indicados arriba según la acción.

**Disparador y entradas:** Cuenta, recibido, saldo, moneda, clave y opción fiscal.

**Secuencia:**

1. Verificar turno propio abierto.
2. cobrar.
3. registrar importe aplicado y vuelto.
4. asociar movimiento a pago.
5. cerrar/generar venta si corresponde.

**Salida y efecto:** Pago y movimiento de caja consistentes; tarjeta/transferencia no incrementan billetes.

**Excepciones y recuperación:** Saldo/moneda no válidos, fondos insuficientes para egreso o clave usada con otros datos.

**Aceptación por ejecutar:** comprobar la salida descrita con un caso válido; repetir con estado/entrada inválidos y con un actor sin permiso/propiedad cuando corresponda. En operaciones monetarias o físicas, comparar saldos y movimientos antes/después, incluidos reintentos sólo si existe garantía de idempotencia.

**Implementación:** [CobrarDesdeCaja](../../app/Interactors/Tesoreria/CobrarDesdeCaja.php); [GestionarCaja](../../app/Interactors/Tesoreria/GestionarCaja.php)

**Pruebas relacionadas por referencia de clase (no ejecutadas en esta actualización):** [GestionCajaTest](../../tests/Feature/Tesoreria/GestionCajaTest.php); [OperacionCajeroUnicoTest](../../tests/Feature/Tesoreria/OperacionCajeroUnicoTest.php); [TesoreriaIntegralTest](../../tests/Feature/Tesoreria/TesoreriaIntegralTest.php)

### TESORERIA-03 — Arqueo y cierre de turno

**Responsable y acceso:** Cajero; responsable de fondos; revisor distinto del solicitante; cliente que presenta comprobante propio. Aplican los controles de acceso indicados arriba según la acción.

**Disparador y entradas:** Conteo por todas las monedas y motivo si hay diferencia.

**Secuencia:**

1. Contar.
2. comparar con teórico.
3. registrar cierre.
4. si hay diferencia dejar en revisión.
5. otro supervisor aprueba.

**Salida y efecto:** Turno cerrado o pendiente de revisión según diferencia; movimientos bloqueados por estado.

**Excepciones y recuperación:** Conteo incompleto, solicitud de fondo pendiente o mismo usuario aprobando su diferencia.

**Aceptación por ejecutar:** comprobar la salida descrita con un caso válido; repetir con estado/entrada inválidos y con un actor sin permiso/propiedad cuando corresponda. En operaciones monetarias o físicas, comparar saldos y movimientos antes/después, incluidos reintentos sólo si existe garantía de idempotencia.

**Implementación:** [GestionarCaja](../../app/Interactors/Tesoreria/GestionarCaja.php)

**Pruebas relacionadas por referencia de clase (no ejecutadas en esta actualización):** [GestionCajaTest](../../tests/Feature/Tesoreria/GestionCajaTest.php); [OperacionCajeroUnicoTest](../../tests/Feature/Tesoreria/OperacionCajeroUnicoTest.php); [TesoreriaIntegralTest](../../tests/Feature/Tesoreria/TesoreriaIntegralTest.php)

### TESORERIA-04 — Fondo para turno

**Responsable y acceso:** Cajero; responsable de fondos; revisor distinto del solicitante; cliente que presenta comprobante propio. Aplican los controles de acceso indicados arriba según la acción.

**Disparador y entradas:** Fondo origen, importe, referencia, clave y extracto si es banco.

**Secuencia:**

1. Cajero solicita con turno abierto.
2. otro autorizado aprueba/rechaza.
3. comprobar débito bancario si aplica.
4. registrar salida del fondo e ingreso de caja.

**Salida y efecto:** Abastecimiento resuelto y movimientos relacionados.

**Excepciones y recuperación:** Mismo solicitante/revisor, turno no disponible, moneda incompatible o extracto ya utilizado.

**Aceptación por ejecutar:** comprobar la salida descrita con un caso válido; repetir con estado/entrada inválidos y con un actor sin permiso/propiedad cuando corresponda. En operaciones monetarias o físicas, comparar saldos y movimientos antes/después, incluidos reintentos sólo si existe garantía de idempotencia.

**Implementación:** [AbastecerTurnoCaja](../../app/Interactors/Tesoreria/AbastecerTurnoCaja.php)

**Pruebas relacionadas por referencia de clase (no ejecutadas en esta actualización):** [TesoreriaIntegralTest](../../tests/Feature/Tesoreria/TesoreriaIntegralTest.php)

### TESORERIA-05 — Presentar transferencia o depósito

**Responsable y acceso:** Cajero; responsable de fondos; revisor distinto del solicitante; cliente que presenta comprobante propio. Aplican los controles de acceso indicados arriba según la acción.

**Disparador y entradas:** Cuenta propia, banco, fecha, referencia, importe y archivo.

**Secuencia:**

1. Cliente adjunta evidencia.
2. validar propiedad/saldo/moneda.
3. guardar archivo privado y huella.
4. registrar pendiente.
5. consultar estado.

**Salida y efecto:** Comprobante pendiente; no reduce saldo ni confirma reserva al adjuntarlo.

**Excepciones y recuperación:** Referencia duplicada, cuenta cancelada/vencida, archivo inválido; aclaración conserva datos originales.

**Aceptación por ejecutar:** comprobar la salida descrita con un caso válido; repetir con estado/entrada inválidos y con un actor sin permiso/propiedad cuando corresponda. En operaciones monetarias o físicas, comparar saldos y movimientos antes/después, incluidos reintentos sólo si existe garantía de idempotencia.

**Implementación:** [GestionarComprobantes](../../app/Interactors/Tesoreria/GestionarComprobantes.php); [ArchivosTesoreria](../../app/Interactors/Tesoreria/ArchivosTesoreria.php)

**Pruebas relacionadas por referencia de clase (no ejecutadas en esta actualización):** [TesoreriaIntegralTest](../../tests/Feature/Tesoreria/TesoreriaIntegralTest.php)

### TESORERIA-06 — Revisar comprobante

**Responsable y acceso:** Cajero; responsable de fondos; revisor distinto del solicitante; cliente que presenta comprobante propio. Aplican los controles de acceso indicados arriba según la acción.

**Disparador y entradas:** Comprobante pendiente, decisión, motivo y extracto coincidente para aprobación.

**Secuencia:**

1. Otro revisor consulta evidencia.
2. aprobar/rechazar/pedir aclaración.
3. al aprobar vincular extracto y aplicar pago.
4. confirmar reserva sólo si cumple política.
5. factura si procede.

**Salida y efecto:** Pago aplicado sólo tras aprobación autorizada; decisión e historial conservados.

**Excepciones y recuperación:** Extracto no coincide en referencia/fecha/importe/moneda, mismo presentador o intento duplicado; no aprobar sólo por fotografía.

**Aceptación por ejecutar:** comprobar la salida descrita con un caso válido; repetir con estado/entrada inválidos y con un actor sin permiso/propiedad cuando corresponda. En operaciones monetarias o físicas, comparar saldos y movimientos antes/después, incluidos reintentos sólo si existe garantía de idempotencia.

**Implementación:** [GestionarComprobantes](../../app/Interactors/Tesoreria/GestionarComprobantes.php)

**Pruebas relacionadas por referencia de clase (no ejecutadas en esta actualización):** [TesoreriaIntegralTest](../../tests/Feature/Tesoreria/TesoreriaIntegralTest.php)

### TESORERIA-07 — Registrar extracto y conciliar movimiento

**Responsable y acceso:** Cajero; responsable de fondos; revisor distinto del solicitante; cliente que presenta comprobante propio. Aplican los controles de acceso indicados arriba según la acción.

**Disparador y entradas:** Banco activo, fecha, referencia, importe con signo, soporte y movimiento.

**Secuencia:**

1. Registrar partida.
2. comprobar referencia única.
3. seleccionar movimiento del mismo fondo/importe pendiente.
4. conciliar.

**Salida y efecto:** Partidas vinculadas una sola vez; evidencia bancaria conservada.

**Excepciones y recuperación:** Importe/fondo distinto, partida usada o soporte inválido.

**Aceptación por ejecutar:** comprobar la salida descrita con un caso válido; repetir con estado/entrada inválidos y con un actor sin permiso/propiedad cuando corresponda. En operaciones monetarias o físicas, comparar saldos y movimientos antes/después, incluidos reintentos sólo si existe garantía de idempotencia.

**Implementación:** [GestionarConciliacion](../../app/Interactors/Tesoreria/GestionarConciliacion.php)

**Pruebas relacionadas por referencia de clase (no ejecutadas en esta actualización):** [TesoreriaIntegralTest](../../tests/Feature/Tesoreria/TesoreriaIntegralTest.php)

### TESORERIA-08 — Liquidar pasarela

**Responsable y acceso:** Cajero; responsable de fondos; revisor distinto del solicitante; cliente que presenta comprobante propio. Aplican los controles de acceso indicados arriba según la acción.

**Disparador y entradas:** Transacción capturada, extracto neto, comisión y clave.

**Secuencia:**

1. Verificar misma moneda.
2. calcular neto = captura − comisión.
3. comprobar abono bancario.
4. liquidar.
5. actualizar conciliación.

**Salida y efecto:** Captura liquidada contra banco; comisión conservada. La captura sola sigue pendiente de conciliación.

**Excepciones y recuperación:** Comisión negativa, neto no positivo, captura no pendiente o extracto ya conciliado.

**Aceptación por ejecutar:** comprobar la salida descrita con un caso válido; repetir con estado/entrada inválidos y con un actor sin permiso/propiedad cuando corresponda. En operaciones monetarias o físicas, comparar saldos y movimientos antes/después, incluidos reintentos sólo si existe garantía de idempotencia.

**Implementación:** [GestionarConciliacion](../../app/Interactors/Tesoreria/GestionarConciliacion.php)

**Pruebas relacionadas por referencia de clase (no ejecutadas en esta actualización):** [TesoreriaIntegralTest](../../tests/Feature/Tesoreria/TesoreriaIntegralTest.php)

### TESORERIA-09 — Caja chica

**Responsable y acceso:** Cajero; responsable de fondos; revisor distinto del solicitante; cliente que presenta comprobante propio. Aplican los controles de acceso indicados arriba según la acción.

**Disparador y entradas:** Fondo, beneficiario, importe, concepto, vencimiento y soportes.

**Secuencia:**

1. Solicitar vale.
2. otro revisor resuelve.
3. registrar entrega si aprobada.
4. presentar gasto/soporte.
5. liquidar dentro del importe entregado.

**Salida y efecto:** Vale y gasto/retorno registrados según proceso.

**Excepciones y recuperación:** Fondo no autorizado, límite excedido, mismo revisor o gasto mayor al vale.

**Aceptación por ejecutar:** comprobar la salida descrita con un caso válido; repetir con estado/entrada inválidos y con un actor sin permiso/propiedad cuando corresponda. En operaciones monetarias o físicas, comparar saldos y movimientos antes/después, incluidos reintentos sólo si existe garantía de idempotencia.

**Implementación:** [GestionarCajaChica](../../app/Interactors/Tesoreria/GestionarCajaChica.php)

**Pruebas relacionadas por referencia de clase (no ejecutadas en esta actualización):** [TesoreriaIntegralTest](../../tests/Feature/Tesoreria/TesoreriaIntegralTest.php)

### TESORERIA-10 — Entregar fondos y confirmar recepción

**Responsable y acceso:** Cajero; responsable de fondos; revisor distinto del solicitante; cliente que presenta comprobante propio. Aplican los controles de acceso indicados arriba según la acción.

**Disparador y entradas:** Turno, fondo destino, importe y referencia; extracto para depósito.

**Secuencia:**

1. Cajero entrega.
2. registrar pendiente.
3. otro responsable confirma.
4. validar abono bancario cuando destino es banco.

**Salida y efecto:** Entrega recibida con movimientos y conciliación cuando corresponde.

**Excepciones y recuperación:** Falta de efectivo, moneda diferente, misma persona o abono no coincidente.

**Aceptación por ejecutar:** comprobar la salida descrita con un caso válido; repetir con estado/entrada inválidos y con un actor sin permiso/propiedad cuando corresponda. En operaciones monetarias o físicas, comparar saldos y movimientos antes/después, incluidos reintentos sólo si existe garantía de idempotencia.

**Implementación:** [GestionarEntregas](../../app/Interactors/Tesoreria/GestionarEntregas.php)

**Pruebas relacionadas por referencia de clase (no ejecutadas en esta actualización):** [TesoreriaIntegralTest](../../tests/Feature/Tesoreria/TesoreriaIntegralTest.php)

### TESORERIA-11 — Devoluciones al cliente

**Responsable y acceso:** Cajero; responsable de fondos; revisor distinto del solicitante; cliente que presenta comprobante propio. Aplican los controles de acceso indicados arriba según la acción.

**Disparador y entradas:** Pago/obligación, importe, motivo y evidencia según medio.

**Secuencia:**

1. Solicitar devolución.
2. revisar/autorizar.
3. ejecutar por el medio previsto.
4. consultar estado y referencia final.

**Salida y efecto:** Devolución trazable; pendiente administrativa no equivale a dinero devuelto.

**Excepciones y recuperación:** Importe inválido, obligación ajena o estado incompatible; evitar devolución doble.

**Aceptación por ejecutar:** comprobar la salida descrita con un caso válido; repetir con estado/entrada inválidos y con un actor sin permiso/propiedad cuando corresponda. En operaciones monetarias o físicas, comparar saldos y movimientos antes/después, incluidos reintentos sólo si existe garantía de idempotencia.

**Implementación:** [GestionarDevoluciones](../../app/Interactors/Tesoreria/GestionarDevoluciones.php)

**Pruebas relacionadas por referencia de clase (no ejecutadas en esta actualización):** [TesoreriaIntegralTest](../../tests/Feature/Tesoreria/TesoreriaIntegralTest.php)

### TESORERIA-12 — Fondos, permisos y auditoría

**Responsable y acceso:** Cajero; responsable de fondos; revisor distinto del solicitante; cliente que presenta comprobante propio. Aplican los controles de acceso indicados arriba según la acción.

**Disparador y entradas:** Fondo, moneda, importe, actor, permiso y clave.

**Secuencia:**

1. Autorizar operación.
2. validar datos.
3. ejecutar transaccionalmente.
4. registrar movimiento y resultado idempotente.
5. consultar evidencia.

**Salida y efecto:** Movimiento de fondo asociado a una operación y responsable.

**Excepciones y recuperación:** Tesorería deshabilitada, permiso faltante o misma clave con contenido diferente.

**Aceptación por ejecutar:** comprobar la salida descrita con un caso válido; repetir con estado/entrada inválidos y con un actor sin permiso/propiedad cuando corresponda. En operaciones monetarias o físicas, comparar saldos y movimientos antes/después, incluidos reintentos sólo si existe garantía de idempotencia.

**Implementación:** [GestionarFondos](../../app/Interactors/Tesoreria/GestionarFondos.php); [AutorizarTesoreria](../../app/Interactors/Tesoreria/AutorizarTesoreria.php); [EjecutarOperacionTesoreria](../../app/Interactors/Tesoreria/EjecutarOperacionTesoreria.php)

**Pruebas relacionadas por referencia de clase (no ejecutadas en esta actualización):** [TesoreriaIntegralTest](../../tests/Feature/Tesoreria/TesoreriaIntegralTest.php)

## Estados y puntos de entrada

Los estados se obtienen de los enums y modelos del dominio; los valores exactos y rutas están en los anexos enlazados. No todos los estados enumerados admiten transición directa entre sí.

## Requerimientos y documentación complementaria

[Requerimientos relacionados por ámbito (no equivalencia uno a uno)](../requerimientos/06_facturacion_caja.md)

[Matriz RF → documentación → evidencia pendiente](../auditoria/trazabilidad-requerimientos.md)

[Guía de tesorería existente](../auditoria/tesoreria-bancos-caja-chica-comprobantes.md)
