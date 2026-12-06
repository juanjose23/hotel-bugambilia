# Operación del portal del cliente

## Acceso y perfil

El detalle exige un código de reserva válido, la identidad vinculada al cliente, un correo verificado coincidente o permiso administrativo. Una sesión por sí sola no autoriza a consultar otra reserva. Cambiar el correo elimina su verificación. El perfil guarda tipo y número de identificación sin reemplazar apellidos ni otros datos de identidad.

## Servicios

El huésped solicita un servicio con tarifa vigente en la moneda de la reserva. La solicitud conserva el precio original y el convertido. El subtotal mostrado no incluye los cargos configurados de la cuenta.

En **Solicitudes de huéspedes**, quien tiene `Update:Servicio` acepta o rechaza, programa cuando corresponde, inicia la atención y finalmente completa. El cargo se genera al completar, mediante el recálculo normal de cuentas, una sola vez. Un rechazo exige explicación. Los horarios reservables se bloquean también frente a nuevas reservas. El cliente consulta respuesta, programación e historial y puede cancelar mientras está pendiente.

## Cambios de reserva

Antes del ingreso, el cliente solicita fechas, habitación y huéspedes para una reserva de alojamiento. Quien tiene `Update:Reserva` cotiza el cambio. La propuesta dura 24 horas y el cliente debe aceptarla. Hasta entonces la reserva conserva sus condiciones. Al aceptar se vuelven a validar disponibilidad, capacidad, tarifa y versión de la reserva. Los adicionales existentes se conservan. Si cambian las condiciones o vence la propuesta, recepción puede volver a cotizarla. Los cambios de espacios y servicios se gestionan con recepción.

## Cuentas, documentos y devoluciones

La sección **Documentos**, disponible en la navegación de escritorio y móvil, reúne las cuentas vinculadas al cliente, incluidas las de restaurante sin reserva. El detalle de una reserva muestra cada cuenta con su propia moneda y balance, sus pagos con estado, las devoluciones de caja y sus facturas emitidas o anuladas. Una constancia de pago describe su estado actual y no sustituye la factura fiscal. Los documentos permiten acceso al cliente propietario de la cuenta; si no es propietario, se comprueba la autorización de la reserva vinculada o, para cuentas sin reserva, la excepción administrativa is_admin/View:Cuenta. Las cuentas propias de restaurante sin reserva también tienen acceso autorizado. Las transferencias continúan sujetas a aprobación de caja y a las restricciones de pago de la reserva.

La cancelación muestra el importe calculado y la penalización, y remite al resultado registrado en los pagos. Un registro administrativo pendiente no equivale a dinero devuelto. Los tiempos de ejecución dependen de caja y del medio de pago.

## Puesta en servicio

Aplicar la migración `2026_11_30_000004_create_portal_solicitudes.php` junto con las migraciones pendientes del proyecto y compilar los recursos web mediante el procedimiento habitual. La validación local usa PostgreSQL desechable, sin migrar la base operativa del hotel.

## Recorridos y trazabilidad

[Fichas completas del portal](../Documentacion/clientes/operacion.md) · [Presentación y revisión de comprobantes](../Documentacion/tesoreria/operacion.md). El alcance de la validación vigente se identifica en la matriz documental; esta guía no acredita por sí sola ejecución en producción.
