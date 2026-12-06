# Clientes y portal: flujos operativos

Fecha de contraste con código: **2026-12-02**. Estado: **documentado por lectura de implementación; aceptación funcional pendiente de ejecución**.

[Índice general](../README.md) · [Contratos técnicos por caso de uso](../auditoria/trazabilidad-casos-uso.md) · [Reportes y descargas](../reportes/catalogo.md)

## Actores, acceso y precondiciones

**Actores:** Cliente/huésped; recepción para cambios; encargado de servicios; caja para comprobantes.

**Acceso:** AutorizarReservaPortal verifica código, identidad, correo verificado o acceso administrativo permitido. Los documentos aceptan propiedad de la cuenta del cliente o autorización por su reserva; sin reserva, la excepción administrativa exige is_admin/View:Cuenta. Una sesión sola no autoriza otra cuenta. Update:Reserva/Update:Servicio para atender solicitudes.

**Precondiciones comunes:** Cliente vinculado o acceso por código según ruta; reserva/cuenta vigente y moneda identificada.

**Controles e integración:** Cambio de correo elimina su verificación. No alterar la reserva al enviar una solicitud: requiere propuesta aceptada. Conservar cuenta y moneda de cada documento.

Un error de validación exige corregir la entrada; un error después de un envío exige consultar el resultado antes de repetirlo. No se garantiza idempotencia en operaciones que no la declaran en su contrato. Los eventos y validaciones indicados en el anexo técnico son locales al archivo, no un análisis transitivo completo.

## Recorridos documentados

### CLIENTES-01 — Acceso, panel y reservas propias

**Responsable y acceso:** Cliente/huésped; recepción para cambios; encargado de servicios; caja para comprobantes. Aplican los controles de acceso indicados arriba según la acción.

**Disparador y entradas:** Credenciales o código admitido, identidad del cliente.

**Secuencia:**

1. Autenticar por el mecanismo de acceso.
2. autorizar alcance.
3. consultar panel/listado.
4. abrir detalle autorizado.

**Salida y efecto:** Sólo reservas y datos permitidos; el código no sustituye permisos administrativos.

**Excepciones y recuperación:** Código inválido, identidad sin relación o intento de acceso a otra reserva.

**Aceptación por ejecutar:** comprobar la salida descrita con un caso válido; repetir con estado/entrada inválidos y con un actor sin permiso/propiedad cuando corresponda. En operaciones monetarias o físicas, comparar saldos y movimientos antes/después, incluidos reintentos sólo si existe garantía de idempotencia.

**Implementación:** [AutenticarClientePorCodigoReserva](../../app/Interactors/Clientes/AutenticarClientePorCodigoReserva.php); [AutorizarReservaPortal](../../app/Interactors/Clientes/AutorizarReservaPortal.php); [ObtenerDashboardPortalCliente](../../app/Interactors/Clientes/ObtenerDashboardPortalCliente.php); [ObtenerReservasCliente](../../app/Interactors/Clientes/ObtenerReservasCliente.php); [ObtenerDetalleReservaPortal](../../app/Interactors/Clientes/ObtenerDetalleReservaPortal.php)

**Pruebas relacionadas por referencia de clase (no ejecutadas en esta actualización):** [PagarSaldoPortalStripeTest](../../tests/Feature/Facturacion/PagarSaldoPortalStripeTest.php); [FlujosPortalTest](../../tests/Feature/Portal/FlujosPortalTest.php); [NormalizacionModulosCriticosTest](../../tests/Feature/Reservas/NormalizacionModulosCriticosTest.php)

### CLIENTES-02 — Perfil y acompañantes

**Responsable y acceso:** Cliente/huésped; recepción para cambios; encargado de servicios; caja para comprobantes. Aplican los controles de acceso indicados arriba según la acción.

**Disparador y entradas:** Datos personales permitidos, identificación y huéspedes de reserva.

**Secuencia:**

1. Abrir perfil/acompañantes.
2. validar.
3. guardar.
4. volver a consultar.

**Salida y efecto:** Perfil actualizado sin reemplazar indebidamente identidad; acompañantes asociados.

**Excepciones y recuperación:** Reserva ajena, identificación conflictiva o requisitos de formulario; correo cambiado pierde verificación.

**Aceptación por ejecutar:** comprobar la salida descrita con un caso válido; repetir con estado/entrada inválidos y con un actor sin permiso/propiedad cuando corresponda. En operaciones monetarias o físicas, comparar saldos y movimientos antes/después, incluidos reintentos sólo si existe garantía de idempotencia.

**Implementación:** [ActualizarPerfilClientePortal](../../app/Interactors/Clientes/ActualizarPerfilClientePortal.php); [GestionarAcompanantesReserva](../../app/Interactors/Clientes/GestionarAcompanantesReserva.php)

**Pruebas relacionadas por referencia de clase (no ejecutadas en esta actualización):** [NormalizacionModulosCriticosTest](../../tests/Feature/Reservas/NormalizacionModulosCriticosTest.php)

### CLIENTES-03 — Solicitar y atender servicios

**Responsable y acceso:** Cliente/huésped; recepción para cambios; encargado de servicios; caja para comprobantes. Aplican los controles de acceso indicados arriba según la acción.

**Disparador y entradas:** Reserva, servicio, cantidad, tarifa y horario cuando aplique.

**Secuencia:**

1. Consultar catálogo/cotización.
2. solicitar.
3. encargado acepta/rechaza.
4. programa si corresponde.
5. inicia.
6. completa.

**Salida y efecto:** Cargo generado al completar, una sola vez; historial y respuesta consultables.

**Excepciones y recuperación:** Rechazo exige motivo; servicio reservable exige programación y horario sin conflictos; cliente cancela sólo en estado permitido.

**Aceptación por ejecutar:** comprobar la salida descrita con un caso válido; repetir con estado/entrada inválidos y con un actor sin permiso/propiedad cuando corresponda. En operaciones monetarias o físicas, comparar saldos y movimientos antes/después, incluidos reintentos sólo si existe garantía de idempotencia.

**Implementación:** [ObtenerCatalogoServiciosEstancia](../../app/Interactors/Clientes/ObtenerCatalogoServiciosEstancia.php); [CotizarServicioPortal](../../app/Interactors/Clientes/CotizarServicioPortal.php); [SolicitarServicioEstancia](../../app/Interactors/Clientes/SolicitarServicioEstancia.php); [SolicitarServicioEstancia](../../app/Interactors/Reservas/Estancias/SolicitarServicioEstancia.php); [GestionarSolicitudesPortal](../../app/Interactors/Clientes/GestionarSolicitudesPortal.php)

**Pruebas relacionadas por referencia de clase (no ejecutadas en esta actualización):** [SolicitarServicioEstanciaTest](../../tests/Feature/Estancias/SolicitarServicioEstanciaTest.php); [FlujosPortalTest](../../tests/Feature/Portal/FlujosPortalTest.php)

### CLIENTES-04 — Solicitud de cambio y propuesta

**Responsable y acceso:** Cliente/huésped; recepción para cambios; encargado de servicios; caja para comprobantes. Aplican los controles de acceso indicados arriba según la acción.

**Disparador y entradas:** Fechas, habitación y huéspedes de una reserva de alojamiento antes del ingreso.

**Secuencia:**

1. Solicitar.
2. recepción cotiza propuesta.
3. cliente revisa.
4. acepta antes de 24 horas.
5. revalidar disponibilidad, tarifa y versión.
6. aplicar.

**Salida y efecto:** Reserva modificada sólo tras aceptación válida; adicionales conservados.

**Excepciones y recuperación:** Propuesta vencida, reserva cambiada, tarifa distinta o recurso ocupado; volver a cotizar. Espacios/servicios se gestionan con recepción.

**Aceptación por ejecutar:** comprobar la salida descrita con un caso válido; repetir con estado/entrada inválidos y con un actor sin permiso/propiedad cuando corresponda. En operaciones monetarias o físicas, comparar saldos y movimientos antes/después, incluidos reintentos sólo si existe garantía de idempotencia.

**Implementación:** [GestionarSolicitudesPortal](../../app/Interactors/Clientes/GestionarSolicitudesPortal.php)

**Pruebas relacionadas por referencia de clase (no ejecutadas en esta actualización):** [FlujosPortalTest](../../tests/Feature/Portal/FlujosPortalTest.php)

### CLIENTES-05 — Documentos, cuentas y pagos

**Responsable y acceso:** Cliente/huésped; recepción para cambios; encargado de servicios; caja para comprobantes. Aplican los controles de acceso indicados arriba según la acción.

**Disparador y entradas:** Cliente autenticado, cuenta/factura/pago autorizado.

**Secuencia:**

1. Abrir Documentos.
2. consultar cuentas, incluso restaurante sin reserva.
3. revisar moneda/saldo/estado.
4. descargar factura o constancia permitida.

**Salida y efecto:** Documento propio con estado real; constancia de pago no sustituye factura fiscal.

**Excepciones y recuperación:** Cuenta ajena, factura/pago no autorizado o recurso inexistente; devolución pendiente se muestra como pendiente.

**Aceptación por ejecutar:** comprobar la salida descrita con un caso válido; repetir con estado/entrada inválidos y con un actor sin permiso/propiedad cuando corresponda. En operaciones monetarias o físicas, comparar saldos y movimientos antes/después, incluidos reintentos sólo si existe garantía de idempotencia.

**Implementación:** [ObtenerDocumentosPortal](../../app/Interactors/Clientes/ObtenerDocumentosPortal.php); [ObtenerDocumentoPortal](../../app/Interactors/Clientes/ObtenerDocumentoPortal.php)

**Pruebas relacionadas por referencia de clase (no ejecutadas en esta actualización):** Sin correspondencia nominal automática; aceptación de esta ficha pendiente. Esto no demuestra ausencia de otras pruebas.

### CLIENTES-06 — Valoración de estancia

**Responsable y acceso:** Cliente/huésped; recepción para cambios; encargado de servicios; caja para comprobantes. Aplican los controles de acceso indicados arriba según la acción.

**Disparador y entradas:** Reserva autorizada y valoración según formulario.

**Secuencia:**

1. Abrir detalle.
2. verificar condiciones.
3. enviar valoración.
4. consultar resultado.

**Salida y efecto:** Valoración asociada a estancia según caso de uso.

**Excepciones y recuperación:** Reserva ajena o condición de valoración incumplida; no asumir anonimato.

**Aceptación por ejecutar:** comprobar la salida descrita con un caso válido; repetir con estado/entrada inválidos y con un actor sin permiso/propiedad cuando corresponda. En operaciones monetarias o físicas, comparar saldos y movimientos antes/después, incluidos reintentos sólo si existe garantía de idempotencia.

**Implementación:** [RegistrarValoracionEstancia](../../app/Interactors/Clientes/RegistrarValoracionEstancia.php)

**Pruebas relacionadas por referencia de clase (no ejecutadas en esta actualización):** [FlujosPortalTest](../../tests/Feature/Portal/FlujosPortalTest.php)

## Estados y puntos de entrada

Los estados se obtienen de los enums y modelos del dominio; los valores exactos y rutas están en los anexos enlazados. No todos los estados enumerados admiten transición directa entre sí.

## Requerimientos y documentación complementaria

[Requerimientos relacionados por ámbito (no equivalencia uno a uno)](../requerimientos/12_clientes_usuarios_seguridad.md)

[Matriz RF → documentación → evidencia pendiente](../auditoria/trazabilidad-requerimientos.md)

[Detalle técnico y fichas previas conservadas](flujos.md)

[Guía rápida del portal](../../docs/operacion-portal-cliente.md)
