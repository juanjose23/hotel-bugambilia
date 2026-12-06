# Reservas, recepción y estancias: flujos operativos

Fecha de contraste con código: **2026-12-02**. Estado: **documentado por lectura de implementación; aceptación funcional pendiente de ejecución**.

[Índice general](../README.md) · [Contratos técnicos por caso de uso](../auditoria/trazabilidad-casos-uso.md) · [Reportes y descargas](../reportes/catalogo.md)

## Actores, acceso y precondiciones

**Actores:** Cliente/visitante; recepción; cajero para pagos; personal autorizado para cancelaciones.

**Acceso:** Autorización de reserva para clientes; Policy/acciones administrativas para recepción. El pago usa permisos y sesión de caja de su propio flujo.

**Precondiciones comunes:** Recurso disponible, tarifa y moneda conocidas; identidad del titular y política de pago resueltas.

**Controles e integración:** Distinguir cabecera y detalles: el ingreso/salida de una habitación puede dejar la reserva parcialmente atendida. SIN_PAGO no exige cobrar automáticamente; ABONO_50 y PAGO_COMPLETO dependen de la política vigente. Transferencia presentada no confirma antes de aprobación.

Un error de validación exige corregir la entrada; un error después de un envío exige consultar el resultado antes de repetirlo. No se garantiza idempotencia en operaciones que no la declaran en su contrato. Los eventos y validaciones indicados en el anexo técnico son locales al archivo, no un análisis transitivo completo.

## Recorridos documentados

### RESERVAS-01 — Cotizar y crear reserva

**Responsable y acceso:** Cliente/visitante; recepción; cajero para pagos; personal autorizado para cancelaciones. Aplican los controles de acceso indicados arriba según la acción.

**Disparador y entradas:** Fechas, recurso, adultos/niños, titular, adicionales, moneda y modalidad de pago.

**Secuencia:**

1. Consultar opciones.
2. validar fechas/capacidad/disponibilidad.
3. cotizar.
4. registrar cabecera/detalles.
5. sincronizar cuenta y cobro inicial según canal.

**Salida y efecto:** Reserva con su estado real y cuenta vinculada; obligación y pago registrados separadamente.

**Excepciones y recuperación:** Recurso ocupado, fechas inválidas, tarifa ausente o política incumplida; no duplicar ante reintento.

**Aceptación por ejecutar:** comprobar la salida descrita con un caso válido; repetir con estado/entrada inválidos y con un actor sin permiso/propiedad cuando corresponda. En operaciones monetarias o físicas, comparar saldos y movimientos antes/después, incluidos reintentos sólo si existe garantía de idempotencia.

**Implementación:** [ObtenerOpcionesReserva](../../app/Interactors/Reservas/Gestion/ObtenerOpcionesReserva.php); [CrearReserva](../../app/Interactors/Reservas/Gestion/CrearReserva.php); [SincronizarCuentaReserva](../../app/Interactors/Reservas/Operaciones/SincronizarCuentaReserva.php); [RegistrarCobroInicialReserva](../../app/Interactors/Reservas/Operaciones/RegistrarCobroInicialReserva.php)

**Pruebas relacionadas por referencia de clase (no ejecutadas en esta actualización):** [SolicitarServicioEstanciaTest](../../tests/Feature/Estancias/SolicitarServicioEstanciaTest.php); [FlujosPortalTest](../../tests/Feature/Portal/FlujosPortalTest.php); [ActualizarReservaTest](../../tests/Feature/Reservas/ActualizarReservaTest.php); [CrearReservaHabitacionTest](../../tests/Feature/Reservas/CrearReservaHabitacionTest.php); [CrearReservaPaqueteHibridoTest](../../tests/Feature/Reservas/CrearReservaPaqueteHibridoTest.php); [CrearReservaPublicaTest](../../tests/Feature/Reservas/CrearReservaPublicaTest.php); [CrearReservaTest](../../tests/Feature/Reservas/CrearReservaTest.php); [CuentaReservaClienteTest](../../tests/Feature/Reservas/CuentaReservaClienteTest.php); [HabitacionesAdicionalesReservaTest](../../tests/Feature/Reservas/HabitacionesAdicionalesReservaTest.php); [RegistrarCobroInicialReservaTest](../../tests/Feature/Reservas/RegistrarCobroInicialReservaTest.php); [ReservaDisponibilidadEspacioTest](../../tests/Feature/Reservas/ReservaDisponibilidadEspacioTest.php); [ReservaFechasPasadasTest](../../tests/Feature/Reservas/ReservaFechasPasadasTest.php); [SincronizarCuentaReservaTest](../../tests/Feature/Reservas/SincronizarCuentaReservaTest.php); [ReservaRestauranteFlujoCompletoTest](../../tests/Feature/Restaurante/ReservaRestauranteFlujoCompletoTest.php); [ValidarCupoServicioTest](../../tests/Feature/Services/ValidarCupoServicioTest.php)

### RESERVAS-02 — Confirmar reserva

**Responsable y acceso:** Cliente/visitante; recepción; cajero para pagos; personal autorizado para cancelaciones. Aplican los controles de acceso indicados arriba según la acción.

**Disparador y entradas:** Reserva pendiente y cumplimiento de política de confirmación.

**Secuencia:**

1. Revisar identidad y condiciones.
2. validar pago exigible o modalidad SIN_PAGO.
3. confirmar y recalcular detalles.

**Salida y efecto:** Reserva confirmada conforme a sus condiciones; no confundir con conciliación bancaria.

**Excepciones y recuperación:** Reserva cancelada, datos incompletos o importe insuficiente según política.

**Aceptación por ejecutar:** comprobar la salida descrita con un caso válido; repetir con estado/entrada inválidos y con un actor sin permiso/propiedad cuando corresponda. En operaciones monetarias o físicas, comparar saldos y movimientos antes/después, incluidos reintentos sólo si existe garantía de idempotencia.

**Implementación:** [ConfirmarReserva](../../app/Interactors/Reservas/Gestion/ConfirmarReserva.php); [ConfirmarReservaHabitacion](../../app/Interactors/Reservas/Habitaciones/ConfirmarReservaHabitacion.php)

**Pruebas relacionadas por referencia de clase (no ejecutadas en esta actualización):** [ConfirmarReservaHabitacionTest](../../tests/Feature/Reservas/ConfirmarReservaHabitacionTest.php); [ConfirmarReservaTest](../../tests/Feature/Reservas/ConfirmarReservaTest.php); [CrearReservaTest](../../tests/Feature/Reservas/CrearReservaTest.php)

### RESERVAS-03 — Actualizar antes del ingreso

**Responsable y acceso:** Cliente/visitante; recepción; cajero para pagos; personal autorizado para cancelaciones. Aplican los controles de acceso indicados arriba según la acción.

**Disparador y entradas:** Reserva, nuevas fechas/recurso/ocupantes y adicionales.

**Secuencia:**

1. Cotizar cambios.
2. comprobar disponibilidad y condiciones.
3. actualizar.
4. sincronizar importes sin eliminar adicionales válidos.

**Salida y efecto:** Reserva actualizada y cuenta consistente con la operación.

**Excepciones y recuperación:** Conflicto de disponibilidad, capacidad o cambio de tarifa; el portal usa propuesta y aceptación propias.

**Aceptación por ejecutar:** comprobar la salida descrita con un caso válido; repetir con estado/entrada inválidos y con un actor sin permiso/propiedad cuando corresponda. En operaciones monetarias o físicas, comparar saldos y movimientos antes/después, incluidos reintentos sólo si existe garantía de idempotencia.

**Implementación:** [ActualizarReserva](../../app/Interactors/Reservas/Gestion/ActualizarReserva.php); [CambiarEstadoReserva](../../app/Interactors/Reservas/Gestion/CambiarEstadoReserva.php)

**Pruebas relacionadas por referencia de clase (no ejecutadas en esta actualización):** [ActualizarReservaTest](../../tests/Feature/Reservas/ActualizarReservaTest.php); [CambiarEstadoReservaTest](../../tests/Feature/Reservas/CambiarEstadoReservaTest.php); [HabitacionesAdicionalesReservaTest](../../tests/Feature/Reservas/HabitacionesAdicionalesReservaTest.php)

### RESERVAS-04 — Registrar huéspedes e ingreso

**Responsable y acceso:** Cliente/visitante; recepción; cajero para pagos; personal autorizado para cancelaciones. Aplican los controles de acceso indicados arriba según la acción.

**Disparador y entradas:** Titular, acompañantes, documentos, reserva/detalle y fecha de ingreso.

**Secuencia:**

1. Registrar huéspedes.
2. validar requisitos de ingreso.
3. realizar ingreso del detalle.
4. recalcular estado global.

**Salida y efecto:** Detalle en uso; cabecera parcial o completamente ingresada según detalles.

**Excepciones y recuperación:** Identidad o requisitos pendientes, estado incompatible, pago exigible o habitación no disponible.

**Aceptación por ejecutar:** comprobar la salida descrita con un caso válido; repetir con estado/entrada inválidos y con un actor sin permiso/propiedad cuando corresponda. En operaciones monetarias o físicas, comparar saldos y movimientos antes/después, incluidos reintentos sólo si existe garantía de idempotencia.

**Implementación:** [RegistrarHuespedes](../../app/Interactors/Reservas/Gestion/RegistrarHuespedes.php); [RegistrarCheckIn](../../app/Interactors/Reservas/Operaciones/RegistrarCheckIn.php); [RealizarCheckInHabitacion](../../app/Interactors/Reservas/Habitaciones/RealizarCheckInHabitacion.php)

**Pruebas relacionadas por referencia de clase (no ejecutadas en esta actualización):** [SolicitarServicioEstanciaTest](../../tests/Feature/Estancias/SolicitarServicioEstanciaTest.php); [CrearReservaTest](../../tests/Feature/Reservas/CrearReservaTest.php); [NormalizacionModulosCriticosTest](../../tests/Feature/Reservas/NormalizacionModulosCriticosTest.php); [RealizarCheckInHabitacionTest](../../tests/Feature/Reservas/RealizarCheckInHabitacionTest.php); [RegistrarHuespedesTest](../../tests/Feature/Reservas/RegistrarHuespedesTest.php)

### RESERVAS-05 — Cambio de habitación en estancia

**Responsable y acceso:** Cliente/visitante; recepción; cajero para pagos; personal autorizado para cancelaciones. Aplican los controles de acceso indicados arriba según la acción.

**Disparador y entradas:** Detalle en uso, habitación destino, fecha y condiciones económicas.

**Secuencia:**

1. Seleccionar destino.
2. comprobar disponibilidad/capacidad.
3. confirmar cambio mediante el caso de uso.
4. consultar detalle e importes resultantes.

**Salida y efecto:** Estancia trasladada según operación y registro de sus cambios.

**Excepciones y recuperación:** Destino ocupado, estado incompatible o fechas inválidas; no editar directamente IDs en la base.

**Aceptación por ejecutar:** comprobar la salida descrita con un caso válido; repetir con estado/entrada inválidos y con un actor sin permiso/propiedad cuando corresponda. En operaciones monetarias o físicas, comparar saldos y movimientos antes/después, incluidos reintentos sólo si existe garantía de idempotencia.

**Implementación:** [CambiarHabitacionEstancia](../../app/Interactors/Reservas/Habitaciones/CambiarHabitacionEstancia.php)

**Pruebas relacionadas por referencia de clase (no ejecutadas en esta actualización):** [CambiarHabitacionEstanciaTest](../../tests/Feature/Reservas/CambiarHabitacionEstanciaTest.php)

### RESERVAS-06 — Extender estancia

**Responsable y acceso:** Cliente/visitante; recepción; cajero para pagos; personal autorizado para cancelaciones. Aplican los controles de acceso indicados arriba según la acción.

**Disparador y entradas:** Detalle, nueva salida y tarifa aplicable.

**Secuencia:**

1. Cotizar extensión.
2. verificar disponibilidad del intervalo adicional.
3. confirmar.
4. revisar fechas y cuenta.

**Salida y efecto:** Estancia ampliada con importes recalculados por su proceso.

**Excepciones y recuperación:** Conflicto con próxima reserva, fechas inválidas o tarifa inexistente.

**Aceptación por ejecutar:** comprobar la salida descrita con un caso válido; repetir con estado/entrada inválidos y con un actor sin permiso/propiedad cuando corresponda. En operaciones monetarias o físicas, comparar saldos y movimientos antes/después, incluidos reintentos sólo si existe garantía de idempotencia.

**Implementación:** [ExtenderEstanciaHabitacion](../../app/Interactors/Reservas/Habitaciones/ExtenderEstanciaHabitacion.php)

**Pruebas relacionadas por referencia de clase (no ejecutadas en esta actualización):** [ExtenderEstanciaHabitacionTest](../../tests/Feature/Reservas/ExtenderEstanciaHabitacionTest.php)

### RESERVAS-07 — Salida parcial y salida completa

**Responsable y acceso:** Cliente/visitante; recepción; cajero para pagos; personal autorizado para cancelaciones. Aplican los controles de acceso indicados arriba según la acción.

**Disparador y entradas:** Detalle(s) atendidos, consumos, pagos y requisitos de salida.

**Secuencia:**

1. Revisar cuenta y requisitos.
2. completar detalle.
3. recalcular cabecera.
4. completar salida global cuando corresponda.

**Salida y efecto:** Detalle completado; reserva parcialmente o completamente salida; limpieza según integración.

**Excepciones y recuperación:** Pendientes de cuenta/requisitos o estado inválido; no cerrar toda la reserva por salir una habitación.

**Aceptación por ejecutar:** comprobar la salida descrita con un caso válido; repetir con estado/entrada inválidos y con un actor sin permiso/propiedad cuando corresponda. En operaciones monetarias o físicas, comparar saldos y movimientos antes/después, incluidos reintentos sólo si existe garantía de idempotencia.

**Implementación:** [RealizarCheckOutHabitacion](../../app/Interactors/Reservas/Habitaciones/RealizarCheckOutHabitacion.php); [RegistrarCheckOut](../../app/Interactors/Reservas/Operaciones/RegistrarCheckOut.php)

**Pruebas relacionadas por referencia de clase (no ejecutadas en esta actualización):** [CrearReservaTest](../../tests/Feature/Reservas/CrearReservaTest.php); [RealizarCheckOutHabitacionTest](../../tests/Feature/Reservas/RealizarCheckOutHabitacionTest.php)

### RESERVAS-08 — Cancelación, penalización y devolución

**Responsable y acceso:** Cliente/visitante; recepción; cajero para pagos; personal autorizado para cancelaciones. Aplican los controles de acceso indicados arriba según la acción.

**Disparador y entradas:** Reserva, motivo, política y pagos existentes.

**Secuencia:**

1. Calcular penalización/reembolsable.
2. cancelar por el proceso correspondiente.
3. registrar reembolso o solicitud de devolución.
4. consultar ejecución real.

**Salida y efecto:** Cancelación y obligación de devolver según caso; solicitud pendiente no significa dinero entregado.

**Excepciones y recuperación:** Estado no cancelable, política o fallo de pasarela; conservar referencia y evitar duplicados.

**Aceptación por ejecutar:** comprobar la salida descrita con un caso válido; repetir con estado/entrada inválidos y con un actor sin permiso/propiedad cuando corresponda. En operaciones monetarias o físicas, comparar saldos y movimientos antes/después, incluidos reintentos sólo si existe garantía de idempotencia.

**Implementación:** [CancelarReserva](../../app/Interactors/Reservas/Gestion/CancelarReserva.php); [CancelarReservaHabitacion](../../app/Interactors/Reservas/Habitaciones/CancelarReservaHabitacion.php); [CancelarReservaPorPagoFallido](../../app/Interactors/Reservas/Gestion/CancelarReservaPorPagoFallido.php)

**Pruebas relacionadas por referencia de clase (no ejecutadas en esta actualización):** [ConciliacionReembolsoTest](../../tests/Feature/Facturacion/ConciliacionReembolsoTest.php); [ReembolsoStripeTest](../../tests/Feature/Facturacion/ReembolsoStripeTest.php); [CancelarReservaConPenalizacionTest](../../tests/Feature/Reservas/CancelarReservaConPenalizacionTest.php); [CancelarReservaDispatchUnicoTest](../../tests/Feature/Reservas/CancelarReservaDispatchUnicoTest.php); [CancelarReservaHabitacionTest](../../tests/Feature/Reservas/CancelarReservaHabitacionTest.php); [CancelarReservaPorPagoFallidoTest](../../tests/Feature/Reservas/CancelarReservaPorPagoFallidoTest.php); [CancelarReservaPublicaTest](../../tests/Feature/Reservas/CancelarReservaPublicaTest.php)

### RESERVAS-09 — No presentación y vencimientos

**Responsable y acceso:** Cliente/visitante; recepción; cajero para pagos; personal autorizado para cancelaciones. Aplican los controles de acceso indicados arriba según la acción.

**Disparador y entradas:** Reserva no atendida, horarios y tolerancia/configuración.

**Secuencia:**

1. Identificar vencimiento.
2. verificar estado actual.
3. registrar no-show o limpiar no confirmada.
4. notificar según proceso.

**Salida y efecto:** Estado actualizado y disponibilidad liberada conforme a la operación.

**Excepciones y recuperación:** No cancelar una estancia ya ingresada por un job de reservas pendientes.

**Aceptación por ejecutar:** comprobar la salida descrita con un caso válido; repetir con estado/entrada inválidos y con un actor sin permiso/propiedad cuando corresponda. En operaciones monetarias o físicas, comparar saldos y movimientos antes/después, incluidos reintentos sólo si existe garantía de idempotencia.

**Implementación:** [RegistrarNoShowHabitacion](../../app/Interactors/Reservas/Habitaciones/RegistrarNoShowHabitacion.php); [LimpiarReservasNoConfirmadas](../../app/Interactors/Reservas/Gestion/LimpiarReservasNoConfirmadas.php); [EnviarRecordatoriosReservas](../../app/Interactors/Reservas/Operaciones/EnviarRecordatoriosReservas.php); [NotificarCheckOutsProximos](../../app/Interactors/Reservas/Habitaciones/NotificarCheckOutsProximos.php)

**Pruebas relacionadas por referencia de clase (no ejecutadas en esta actualización):** [EnviarRecordatoriosReservasTest](../../tests/Feature/Reservas/EnviarRecordatoriosReservasTest.php); [LimpiarReservasNoConfirmadasTest](../../tests/Feature/Reservas/LimpiarReservasNoConfirmadasTest.php); [NotificarCheckOutsProximosTest](../../tests/Feature/Reservas/NotificarCheckOutsProximosTest.php); [RegistrarNoShowHabitacionTest](../../tests/Feature/Reservas/RegistrarNoShowHabitacionTest.php)

## Estados y puntos de entrada

Los estados se obtienen de los enums y modelos del dominio; los valores exactos y rutas están en los anexos enlazados. No todos los estados enumerados admiten transición directa entre sí.

## Requerimientos y documentación complementaria

[Requerimientos relacionados por ámbito (no equivalencia uno a uno)](../requerimientos/04_reservas_estancias.md)

[Matriz RF → documentación → evidencia pendiente](../auditoria/trazabilidad-requerimientos.md)

[Detalle técnico y fichas previas conservadas](flujos-publicos.md)
