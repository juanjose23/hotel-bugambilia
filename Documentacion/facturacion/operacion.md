# Facturación fiscal y pasarelas: flujos operativos

Fecha de contraste con código: **2026-12-02**. Estado: **documentado por lectura de implementación; aceptación funcional pendiente de ejecución**.

[Índice general](../README.md) · [Contratos técnicos por caso de uso](../auditoria/trazabilidad-casos-uso.md) · [Reportes y descargas](../reportes/catalogo.md)

## Actores, acceso y precondiciones

**Actores:** Cajero/administrador fiscal autorizado; proveedor de pagos mediante webhook firmado; tesorería para liquidación.

**Acceso:** Policy de factura/serie; Create:Factura cuando la acción lo exige; firma de Stripe para webhook. Las descargas financieras verifican permiso específico/general y las descargas fiscales aplican FacturaPolicy::view; evidencia en la implementación de prioridades altas.

**Precondiciones comunes:** Venta apta, serie activa y autorización vigente con folios disponibles; cuenta/moneda para cobros.

**Controles e integración:** No confundir emisión, pago, captura, conciliación y reembolso. AnularFacturaFiscal despacha el evento que emite la nota de crédito/reversión documental; no acredita devolución de dinero.

Un error de validación exige corregir la entrada; un error después de un envío exige consultar el resultado antes de repetirlo. No se garantiza idempotencia en operaciones que no la declaran en su contrato. Los eventos y validaciones indicados en el anexo técnico son locales al archivo, no un análisis transitivo completo.

## Recorridos documentados

### FACTURACION-01 — Series y reserva de folio

**Responsable y acceso:** Cajero/administrador fiscal autorizado; proveedor de pagos mediante webhook firmado; tesorería para liquidación. Aplican los controles de acceso indicados arriba según la acción.

**Disparador y entradas:** Serie, autorización, rango y fechas vigentes.

**Secuencia:**

1. Configurar serie/autorización.
2. verificar vigencia/rango.
3. bloquear y reservar correlativo.
4. vincular folio a emisión.

**Salida y efecto:** Folio reservado/emitido según proceso; consecutivo trazable.

**Excepciones y recuperación:** Serie inactiva, rango agotado o autorización vencida; no reutilizar un folio anulado.

**Aceptación por ejecutar:** comprobar la salida descrita con un caso válido; repetir con estado/entrada inválidos y con un actor sin permiso/propiedad cuando corresponda. En operaciones monetarias o físicas, comparar saldos y movimientos antes/después, incluidos reintentos sólo si existe garantía de idempotencia.

**Implementación:** [ReservarFolioFactura](../../app/Interactors/Facturacion/ReservarFolioFactura.php)

**Pruebas relacionadas por referencia de clase (no ejecutadas en esta actualización):** Sin correspondencia nominal automática; aceptación de esta ficha pendiente. Esto no demuestra ausencia de otras pruebas.

### FACTURACION-02 — Emitir desde venta

**Responsable y acceso:** Cajero/administrador fiscal autorizado; proveedor de pagos mediante webhook firmado; tesorería para liquidación. Aplican los controles de acceso indicados arriba según la acción.

**Disparador y entradas:** Venta sin factura emitida activa, serie y datos del receptor.

**Secuencia:**

1. Bloquear venta.
2. validar.
3. reservar folio.
4. copiar cabecera/detalles e importes.
5. marcar factura y folio emitidos.

**Salida y efecto:** Factura fiscal vinculada a venta y folio.

**Excepciones y recuperación:** Doble emisión concurrente, falta de serie/rango; no inventar importes fiscales fuera de la venta.

**Aceptación por ejecutar:** comprobar la salida descrita con un caso válido; repetir con estado/entrada inválidos y con un actor sin permiso/propiedad cuando corresponda. En operaciones monetarias o físicas, comparar saldos y movimientos antes/después, incluidos reintentos sólo si existe garantía de idempotencia.

**Implementación:** [EmitirFacturaDesdeVenta](../../app/Interactors/Facturacion/EmitirFacturaDesdeVenta.php); [ImprimirFactura](../../app/Interactors/Facturacion/ImprimirFactura.php)

**Pruebas relacionadas por referencia de clase (no ejecutadas en esta actualización):** [IntegridadFiscalTest](../../tests/Feature/Facturacion/IntegridadFiscalTest.php); [CorreccionesCriticasTest](../../tests/Unit/Seguridad/CorreccionesCriticasTest.php)

### FACTURACION-03 — Anular factura emitida

**Responsable y acceso:** Cajero/administrador fiscal autorizado; proveedor de pagos mediante webhook firmado; tesorería para liquidación. Aplican los controles de acceso indicados arriba según la acción.

**Disparador y entradas:** Factura emitida, motivo de al menos diez caracteres y usuario.

**Secuencia:**

1. Bloquear factura/folios.
2. si ya anulada retornar.
3. comprobar Emitida.
4. marcar Anulada con motivo/fecha/actor.
5. anular folios.

**Salida y efecto:** Factura y folios anulados, evento emitido y nota de crédito única generada con snapshot y reversión de importes. Los tres efectos se revierten si falla la transacción.

**Excepciones y recuperación:** Motivo corto o estado no emitido; pago y eventual devolución se tratan por sus flujos separados.

**Aceptación por ejecutar:** comprobar la salida descrita con un caso válido; repetir con estado/entrada inválidos y con un actor sin permiso/propiedad cuando corresponda. En operaciones monetarias o físicas, comparar saldos y movimientos antes/después, incluidos reintentos sólo si existe garantía de idempotencia.

**Implementación:** [AnularFacturaFiscal](../../app/Interactors/Facturacion/AnularFacturaFiscal.php)

**Pruebas relacionadas por referencia de clase (no ejecutadas en esta actualización):** [IntegridadFiscalTest](../../tests/Feature/Facturacion/IntegridadFiscalTest.php)

### FACTURACION-04 — Intento y captura de pago

**Responsable y acceso:** Cajero/administrador fiscal autorizado; proveedor de pagos mediante webhook firmado; tesorería para liquidación. Aplican los controles de acceso indicados arriba según la acción.

**Disparador y entradas:** Cuenta/reserva, monto pendiente, moneda y clave idempotente.

**Secuencia:**

1. Registrar intento.
2. crear PaymentIntent cuando aplica.
3. recibir confirmación válida.
4. registrar pago.
5. marcar transacción Capturada.
6. crear conciliación Pendiente.

**Salida y efecto:** Pago aplicado y transacción capturada; monto recibido bancario inicial cero y conciliación sin fecha.

**Excepciones y recuperación:** Cuenta no vinculada, firma inválida, intento fallido; captura repetida no duplica el pago.

**Aceptación por ejecutar:** comprobar la salida descrita con un caso válido; repetir con estado/entrada inválidos y con un actor sin permiso/propiedad cuando corresponda. En operaciones monetarias o físicas, comparar saldos y movimientos antes/después, incluidos reintentos sólo si existe garantía de idempotencia.

**Implementación:** [RegistrarTransaccionPasarela](../../app/Interactors/Facturacion/RegistrarTransaccionPasarela.php); [CrearIntentoPagoStripe](../../app/Interactors/Facturacion/Stripe/CrearIntentoPagoStripe.php); [ConfirmarPagoStripe](../../app/Interactors/Facturacion/Stripe/ConfirmarPagoStripe.php); [ConfirmarPagoPasarela](../../app/Interactors/Facturacion/ConfirmarPagoPasarela.php); [CobrarCuentaConTarjetaStripe](../../app/Interactors/Facturacion/Stripe/CobrarCuentaConTarjetaStripe.php); [MarcarPagoStripeFallido](../../app/Interactors/Facturacion/Stripe/MarcarPagoStripeFallido.php)

**Pruebas relacionadas por referencia de clase (no ejecutadas en esta actualización):** [CobrarCuentaConTarjetaStripeTest](../../tests/Feature/Facturacion/CobrarCuentaConTarjetaStripeTest.php); [CrearYConfirmarPagoStripeCuentaTest](../../tests/Feature/Facturacion/CrearYConfirmarPagoStripeCuentaTest.php); [PagarSaldoPortalStripeTest](../../tests/Feature/Facturacion/PagarSaldoPortalStripeTest.php); [FlujoPublicoRestauranteTest](../../tests/Feature/Restaurante/FlujoPublicoRestauranteTest.php); [TesoreriaIntegralTest](../../tests/Feature/Tesoreria/TesoreriaIntegralTest.php)

### FACTURACION-05 — Reembolso Stripe y webhook

**Responsable y acceso:** Cajero/administrador fiscal autorizado; proveedor de pagos mediante webhook firmado; tesorería para liquidación. Aplican los controles de acceso indicados arriba según la acción.

**Disparador y entradas:** Reserva cancelada, transacción capturada e importe reembolsable.

**Secuencia:**

1. Calcular devolución.
2. enviar refund idempotente.
3. conservar respuesta/referencia.
4. procesar actualización de reembolso.
5. consultar pago y estado final.

**Salida y efecto:** Refund registrado/procesado según pasarela y estado interno; no equivale a conciliación del banco.

**Excepciones y recuperación:** Fallo remoto o respuesta pendiente; no registrar otra devolución por reintentar sin revisar referencia.

**Aceptación por ejecutar:** comprobar la salida descrita con un caso válido; repetir con estado/entrada inválidos y con un actor sin permiso/propiedad cuando corresponda. En operaciones monetarias o físicas, comparar saldos y movimientos antes/después, incluidos reintentos sólo si existe garantía de idempotencia.

**Implementación:** [ReembolsarPagoStripeReserva](../../app/Interactors/Facturacion/Stripe/ReembolsarPagoStripeReserva.php); [ProcesarReembolsoStripeWebhook](../../app/Interactors/Facturacion/Stripe/ProcesarReembolsoStripeWebhook.php); [ResolverReservaPagoStripe](../../app/Interactors/Facturacion/Stripe/ResolverReservaPagoStripe.php)

**Pruebas relacionadas por referencia de clase (no ejecutadas en esta actualización):** Sin correspondencia nominal automática; aceptación de esta ficha pendiente. Esto no demuestra ausencia de otras pruebas.

## Estados y puntos de entrada

Los estados se obtienen de los enums y modelos del dominio; los valores exactos y rutas están en los anexos enlazados. No todos los estados enumerados admiten transición directa entre sí.

## Requerimientos y documentación complementaria

[Requerimientos relacionados por ámbito (no equivalencia uno a uno)](../requerimientos/06_facturacion_caja.md)

[Matriz RF → documentación → evidencia pendiente](../auditoria/trazabilidad-requerimientos.md)

[Detalle técnico y fichas previas conservadas](flujos.md)

## Implementación posterior a la revisión documental

[Implementación de prioridades altas](../auditoria/implementacion-prioridades-altas-2026-12-02.md). Incluye la migración de notas, descarga desde la ficha, controles de permiso y pruebas aisladas.
