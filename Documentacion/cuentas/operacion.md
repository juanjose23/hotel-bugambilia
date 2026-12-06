# Cuentas, cargos, cobros y cierre: flujos operativos

Fecha de contraste con código: **2026-12-02**. Estado: **documentado por lectura de implementación; aceptación funcional pendiente de ejecución**.

[Índice general](../README.md) · [Contratos técnicos por caso de uso](../auditoria/trazabilidad-casos-uso.md) · [Reportes y descargas](../reportes/catalogo.md)

## Actores, acceso y precondiciones

**Actores:** Recepción, mesero/operador y cajero con permisos de cuenta; supervisor para anulaciones según Policy.

**Acceso:** Policy Cuenta y permisos de cobro/venta; efectivo exige sesión y Operar:Caja cuando tesorería está habilitada. Tarjeta o transferencia no justifican movimiento de billetes.

**Precondiciones comunes:** Cuenta con tipo, cliente/reserva y moneda definidos; estado admite la operación solicitada.

**Controles e integración:** Recalcular antes y después de aplicar cambios; distinguir total, total pagado, saldo y vuelto. Pago, venta y factura son registros distintos. No asumir que anular factura devuelve dinero.

Un error de validación exige corregir la entrada; un error después de un envío exige consultar el resultado antes de repetirlo. No se garantiza idempotencia en operaciones que no la declaran en su contrato. Los eventos y validaciones indicados en el anexo técnico son locales al archivo, no un análisis transitivo completo.

## Recorridos documentados

### CUENTAS-01 — Abrir y registrar cargos/consumos

**Responsable y acceso:** Recepción, mesero/operador y cajero con permisos de cuenta; supervisor para anulaciones según Policy. Aplican los controles de acceso indicados arriba según la acción.

**Disparador y entradas:** Tipo de cuenta, cliente/reserva, moneda y conceptos/cantidades/precios.

**Secuencia:**

1. Abrir cuenta.
2. validar crédito cuando se cargue a habitación.
3. registrar detalle o pedido.
4. recalcular cargos e importes.

**Salida y efecto:** Cuenta abierta con saldo derivado de detalles/pagos válidos.

**Excepciones y recuperación:** Cuenta cerrada o no autorizada, crédito no permitido, concepto o moneda inválidos.

**Aceptación por ejecutar:** comprobar la salida descrita con un caso válido; repetir con estado/entrada inválidos y con un actor sin permiso/propiedad cuando corresponda. En operaciones monetarias o físicas, comparar saldos y movimientos antes/después, incluidos reintentos sólo si existe garantía de idempotencia.

**Implementación:** [AbrirCuenta](../../app/Interactors/Cuentas/Gestion/AbrirCuenta.php); [RegistrarDetalleCuenta](../../app/Interactors/Cuentas/Gestion/RegistrarDetalleCuenta.php); [TransferirPedidoACuenta](../../app/Interactors/Cuentas/Gestion/TransferirPedidoACuenta.php); [RecalcularCuenta](../../app/Interactors/Cuentas/Gestion/RecalcularCuenta.php)

**Pruebas relacionadas por referencia de clase (no ejecutadas en esta actualización):** [escenarios-integridad-fiscal](../../tests/Support/escenarios-integridad-fiscal.php); [AnularPagoCuentaTest](../../tests/Feature/Cuentas/AnularPagoCuentaTest.php); [AplicarPropinaCuentaTest](../../tests/Feature/Cuentas/AplicarPropinaCuentaTest.php); [ProcesarCobroCuentaTest](../../tests/Feature/Cuentas/ProcesarCobroCuentaTest.php); [RegistrarPagosMultiplesCuentaTest](../../tests/Feature/Cuentas/RegistrarPagosMultiplesCuentaTest.php); [CrearYConfirmarPagoStripeCuentaTest](../../tests/Feature/Facturacion/CrearYConfirmarPagoStripeCuentaTest.php); [FlujosPortalTest](../../tests/Feature/Portal/FlujosPortalTest.php); [RealizarCheckOutHabitacionTest](../../tests/Feature/Reservas/RealizarCheckOutHabitacionTest.php); [RegistrarConsumoCuentaTest](../../tests/Feature/Reservas/RegistrarConsumoCuentaTest.php); [RegistrarPagoCuentaTest](../../tests/Feature/Reservas/RegistrarPagoCuentaTest.php); [GestionCajaTest](../../tests/Feature/Tesoreria/GestionCajaTest.php); [OperacionCajeroUnicoTest](../../tests/Feature/Tesoreria/OperacionCajeroUnicoTest.php); [TesoreriaIntegralTest](../../tests/Feature/Tesoreria/TesoreriaIntegralTest.php)

### CUENTAS-02 — Beneficios, descuentos y propina

**Responsable y acceso:** Recepción, mesero/operador y cajero con permisos de cuenta; supervisor para anulaciones según Policy. Aplican los controles de acceso indicados arriba según la acción.

**Disparador y entradas:** Cliente elegible, beneficio/cargo y valores permitidos.

**Secuencia:**

1. Revisar elegibilidad/base de cálculo.
2. aplicar beneficio o propina.
3. recalcular.
4. revisar importe antes de cobrar.

**Salida y efecto:** Total actualizado y uso del beneficio según reglas.

**Excepciones y recuperación:** Beneficio no aplicable, duplicado o importe inválido; descuentos de restaurante tienen su propio caso.

**Aceptación por ejecutar:** comprobar la salida descrita con un caso válido; repetir con estado/entrada inválidos y con un actor sin permiso/propiedad cuando corresponda. En operaciones monetarias o físicas, comparar saldos y movimientos antes/después, incluidos reintentos sólo si existe garantía de idempotencia.

**Implementación:** [AplicarBeneficioClienteCuenta](../../app/Interactors/Cuentas/Beneficios/AplicarBeneficioClienteCuenta.php); [AplicarPropinaCuenta](../../app/Interactors/Cuentas/Cobros/AplicarPropinaCuenta.php); [RecalcularCuenta](../../app/Interactors/Cuentas/Gestion/RecalcularCuenta.php)

**Pruebas relacionadas por referencia de clase (no ejecutadas en esta actualización):** [AplicarPropinaCuentaTest](../../tests/Feature/Cuentas/AplicarPropinaCuentaTest.php)

### CUENTAS-03 — Dividir cuenta

**Responsable y acceso:** Recepción, mesero/operador y cajero con permisos de cuenta; supervisor para anulaciones según Policy. Aplican los controles de acceso indicados arriba según la acción.

**Disparador y entradas:** Cuenta origen y líneas/cantidades elegidas.

**Secuencia:**

1. Revisar conceptos.
2. seleccionar partición.
3. dividir por el caso de uso.
4. consultar cuentas resultantes y sus saldos.

**Salida y efecto:** Obligaciones separadas conservando relaciones e importes.

**Excepciones y recuperación:** División no permitida por estado o selección; comprobar conservación de totales y pagos, sin duplicarlos.

**Aceptación por ejecutar:** comprobar la salida descrita con un caso válido; repetir con estado/entrada inválidos y con un actor sin permiso/propiedad cuando corresponda. En operaciones monetarias o físicas, comparar saldos y movimientos antes/después, incluidos reintentos sólo si existe garantía de idempotencia.

**Implementación:** [DividirCuenta](../../app/Interactors/Cuentas/Gestion/DividirCuenta.php)

**Pruebas relacionadas por referencia de clase (no ejecutadas en esta actualización):** [CobroMultiMonedaYSeparacionCuentaTest](../../tests/Feature/Restaurante/CobroMultiMonedaYSeparacionCuentaTest.php)

### CUENTAS-04 — Solicitar y procesar cobro

**Responsable y acceso:** Recepción, mesero/operador y cajero con permisos de cuenta; supervisor para anulaciones según Policy. Aplican los controles de acceso indicados arriba según la acción.

**Disparador y entradas:** Cuenta, método, monto, moneda y responsable.

**Secuencia:**

1. Solicitar cobro cuando corresponda.
2. revisar saldo actualizado.
3. procesar según canal.
4. registrar pago.
5. recalcular.
6. comprobar resultado.

**Salida y efecto:** Pago con estado real y saldo actualizado; efectivo registra recibido/vuelto cuando aplica.

**Excepciones y recuperación:** Monto no positivo, cuenta que no admite pagos, falta de cajero o moneda distinta en caja; no convertir efectivo sin desglose.

**Aceptación por ejecutar:** comprobar la salida descrita con un caso válido; repetir con estado/entrada inválidos y con un actor sin permiso/propiedad cuando corresponda. En operaciones monetarias o físicas, comparar saldos y movimientos antes/después, incluidos reintentos sólo si existe garantía de idempotencia.

**Implementación:** [SolicitarCobroCuenta](../../app/Interactors/Cuentas/Cobros/SolicitarCobroCuenta.php); [ProcesarCobroCuenta](../../app/Interactors/Cuentas/Cobros/ProcesarCobroCuenta.php); [CobrarCuenta](../../app/Interactors/Cuentas/Cobros/CobrarCuenta.php); [RegistrarPagoCuenta](../../app/Interactors/Cuentas/Cobros/RegistrarPagoCuenta.php)

**Pruebas relacionadas por referencia de clase (no ejecutadas en esta actualización):** [escenarios-integridad-fiscal](../../tests/Support/escenarios-integridad-fiscal.php); [AnularPagoCuentaTest](../../tests/Feature/Cuentas/AnularPagoCuentaTest.php); [ProcesarCobroCuentaTest](../../tests/Feature/Cuentas/ProcesarCobroCuentaTest.php); [IntegridadFiscalTest](../../tests/Feature/Facturacion/IntegridadFiscalTest.php); [RealizarCheckOutHabitacionTest](../../tests/Feature/Reservas/RealizarCheckOutHabitacionTest.php); [RegistrarPagoCuentaTest](../../tests/Feature/Reservas/RegistrarPagoCuentaTest.php); [FlujoPublicoRestauranteTest](../../tests/Feature/Restaurante/FlujoPublicoRestauranteTest.php); [GestionCajaTest](../../tests/Feature/Tesoreria/GestionCajaTest.php); [OperacionCajeroUnicoTest](../../tests/Feature/Tesoreria/OperacionCajeroUnicoTest.php); [TesoreriaIntegralTest](../../tests/Feature/Tesoreria/TesoreriaIntegralTest.php); [CorreccionesCriticasTest](../../tests/Unit/Seguridad/CorreccionesCriticasTest.php)

### CUENTAS-05 — Pagos múltiples y vuelto

**Responsable y acceso:** Recepción, mesero/operador y cajero con permisos de cuenta; supervisor para anulaciones según Policy. Aplican los controles de acceso indicados arriba según la acción.

**Disparador y entradas:** Desglose de métodos/importes y cuenta.

**Secuencia:**

1. Validar desglose.
2. registrar pagos por el proceso múltiple.
3. aplicar sólo importe permitido.
4. consultar saldo y vuelto.

**Salida y efecto:** Pagos relacionados a la misma obligación; no una venta independiente por cada abono.

**Excepciones y recuperación:** Desglose inválido o saldo cambiado; probar conservación monetaria y ausencia de duplicados.

**Aceptación por ejecutar:** comprobar la salida descrita con un caso válido; repetir con estado/entrada inválidos y con un actor sin permiso/propiedad cuando corresponda. En operaciones monetarias o físicas, comparar saldos y movimientos antes/después, incluidos reintentos sólo si existe garantía de idempotencia.

**Implementación:** [RegistrarPagosMultiplesCuenta](../../app/Interactors/Cuentas/Cobros/RegistrarPagosMultiplesCuenta.php); [RegistrarPagoCuenta](../../app/Interactors/Cuentas/Cobros/RegistrarPagoCuenta.php)

**Pruebas relacionadas por referencia de clase (no ejecutadas en esta actualización):** [escenarios-integridad-fiscal](../../tests/Support/escenarios-integridad-fiscal.php); [AnularPagoCuentaTest](../../tests/Feature/Cuentas/AnularPagoCuentaTest.php); [RegistrarPagosMultiplesCuentaTest](../../tests/Feature/Cuentas/RegistrarPagosMultiplesCuentaTest.php); [IntegridadFiscalTest](../../tests/Feature/Facturacion/IntegridadFiscalTest.php); [RegistrarPagoCuentaTest](../../tests/Feature/Reservas/RegistrarPagoCuentaTest.php); [FlujoPublicoRestauranteTest](../../tests/Feature/Restaurante/FlujoPublicoRestauranteTest.php); [GestionCajaTest](../../tests/Feature/Tesoreria/GestionCajaTest.php); [OperacionCajeroUnicoTest](../../tests/Feature/Tesoreria/OperacionCajeroUnicoTest.php); [TesoreriaIntegralTest](../../tests/Feature/Tesoreria/TesoreriaIntegralTest.php); [CorreccionesCriticasTest](../../tests/Unit/Seguridad/CorreccionesCriticasTest.php)

### CUENTAS-06 — Anular o reembolsar pago

**Responsable y acceso:** Recepción, mesero/operador y cajero con permisos de cuenta; supervisor para anulaciones según Policy. Aplican los controles de acceso indicados arriba según la acción.

**Disparador y entradas:** Pago, motivo y responsable; referencia externa cuando corresponda.

**Secuencia:**

1. Verificar estado.
2. ejecutar anulación/reembolso apropiado.
3. recalcular cuenta.
4. consultar efecto en caja/pasarela y devolución.

**Salida y efecto:** Estado del pago e importes actualizados según operación; solicitud externa puede quedar pendiente.

**Excepciones y recuperación:** No tratar anulación como reembolso ejecutado; no repetir devolución ni manipular directamente registros.

**Aceptación por ejecutar:** comprobar la salida descrita con un caso válido; repetir con estado/entrada inválidos y con un actor sin permiso/propiedad cuando corresponda. En operaciones monetarias o físicas, comparar saldos y movimientos antes/después, incluidos reintentos sólo si existe garantía de idempotencia.

**Implementación:** [AnularPagoCuenta](../../app/Interactors/Cuentas/Cobros/AnularPagoCuenta.php); [ReembolsarPagoCuenta](../../app/Interactors/Cuentas/Cobros/ReembolsarPagoCuenta.php)

**Pruebas relacionadas por referencia de clase (no ejecutadas en esta actualización):** [AnularPagoCuentaTest](../../tests/Feature/Cuentas/AnularPagoCuentaTest.php)

### CUENTAS-07 — Cerrar y generar venta

**Responsable y acceso:** Recepción, mesero/operador y cajero con permisos de cuenta; supervisor para anulaciones según Policy. Aplican los controles de acceso indicados arriba según la acción.

**Disparador y entradas:** Cuenta liquidada y condiciones de cierre; emisión fiscal opcional según punto de entrada.

**Secuencia:**

1. Revisar saldo/estado.
2. cerrar.
3. generar o recuperar venta según proceso.
4. emitir factura sólo si se solicitó y es válida.

**Salida y efecto:** Cuenta cerrada y venta vinculada; no cerrar atención de restaurante antes de servir.

**Excepciones y recuperación:** Saldo pendiente, cuenta no apta o fallo fiscal; comprobar transacción y evitar segunda venta en reintento.

**Aceptación por ejecutar:** comprobar la salida descrita con un caso válido; repetir con estado/entrada inválidos y con un actor sin permiso/propiedad cuando corresponda. En operaciones monetarias o físicas, comparar saldos y movimientos antes/después, incluidos reintentos sólo si existe garantía de idempotencia.

**Implementación:** [CerrarCuenta](../../app/Interactors/Cuentas/Gestion/CerrarCuenta.php); [CerrarCuentaYGenerarVenta](../../app/Interactors/Cuentas/Gestion/CerrarCuentaYGenerarVenta.php)

**Pruebas relacionadas por referencia de clase (no ejecutadas en esta actualización):** [escenarios-integridad-fiscal](../../tests/Support/escenarios-integridad-fiscal.php); [IntegridadFiscalTest](../../tests/Feature/Facturacion/IntegridadFiscalTest.php)

### CUENTAS-08 — Anular cuenta

**Responsable y acceso:** Recepción, mesero/operador y cajero con permisos de cuenta; supervisor para anulaciones según Policy. Aplican los controles de acceso indicados arriba según la acción.

**Disparador y entradas:** Cuenta, motivo y operaciones relacionadas.

**Secuencia:**

1. Revisar elegibilidad.
2. anular por caso de uso.
3. verificar detalles/pagos/documentos relacionados.

**Salida y efecto:** Estado de cuenta actualizado según reglas; revisar obligaciones de reversión separadamente.

**Excepciones y recuperación:** No eliminar pagos ni folios para simular anulación.

**Aceptación por ejecutar:** comprobar la salida descrita con un caso válido; repetir con estado/entrada inválidos y con un actor sin permiso/propiedad cuando corresponda. En operaciones monetarias o físicas, comparar saldos y movimientos antes/después, incluidos reintentos sólo si existe garantía de idempotencia.

**Implementación:** [AnularCuenta](../../app/Interactors/Cuentas/Gestion/AnularCuenta.php)

**Pruebas relacionadas por referencia de clase (no ejecutadas en esta actualización):** Sin correspondencia nominal automática; aceptación de esta ficha pendiente. Esto no demuestra ausencia de otras pruebas.

## Estados y puntos de entrada

Los estados se obtienen de los enums y modelos del dominio; los valores exactos y rutas están en los anexos enlazados. No todos los estados enumerados admiten transición directa entre sí.

## Requerimientos y documentación complementaria

[Requerimientos relacionados por ámbito (no equivalencia uno a uno)](../requerimientos/06_facturacion_caja.md)

[Matriz RF → documentación → evidencia pendiente](../auditoria/trazabilidad-requerimientos.md)
