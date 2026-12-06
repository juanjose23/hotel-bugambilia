# Requerimientos del Sistema: Ventas, Pasarelas de Pago y Cajas

### 3. Requerimientos del Sistema

#### 3.1. Requerimientos Funcionales (RF)

##### Alcance de ventas y comprobantes

El sistema registra ventas, cobros y recibos. Puede registrar la referencia de un talonario manual. La emisión y anulación de facturas fiscales, las autorizaciones DGI y la administración de series y folios quedan fuera del alcance vigente (RF-60 a RF-64 retirados).

##### Requerimientos de Pasarelas de Pago Electrónico y Conciliación Bancaria

- **RF-65:** El software registrará las transacciones cursadas por pasarelas de pago digitales (Stripe, POS bancario, transferencias), mostrando en pantalla referencia interna, ID de pasarela, moneda, monto original, estado de captura y conciliación bancaria.
- **RF-66:** El S.I. gestionará cobros electrónicos mediante `RegistrarTransaccionPasarela`, solicitando monto, moneda, canal de pago y clave de idempotencia (`idempotency_key`), verificando que no se dupliquen transacciones ante reintentos de red.
- **RF-67:** Se asignará un registro de conciliación (`pago_conciliaciones`) con el cual se comparará el monto liquidado por la entidad bancaria contra el importe de los cobros registrados en el sistema, alertando cualquier discrepancia de comisiones o depósitos.

##### Requerimientos del Módulo de Turnos, Arqueos y Cierre de Caja

- **RF-68:** El software gestionará las sesiones de caja por cajero y turno, mostrando en pantalla monto de apertura, ingresos en efectivo por moneda, cobros con tarjeta, egresos autorizados, transferencias bancarias y saldo teórico esperado en caja.
- **RF-69:** Proceso de Cierre y Cuadre de Caja (Corte de Turno):
    1. Verificación del conteo físico de divisas y vouchers contra el saldo teórico del sistema:
        - i) Condición A (Conteo físico coincide con el arqueo teórico o la diferencia está dentro de la tolerancia de redondeo): El sistema ejecutará el cierre de la sesión de caja, congelará los movimientos, emitirá el comprobante de corte Z y autorizará el depósito a caja fuerte o tesorería.
        - ii) Condición B (Presencia de faltantes o sobrantes superiores a la tolerancia): El sistema registrará el descuadre como incidencia formal con desglose por moneda, solicitará la justificación escrita del cajero y notificará de forma inmediata a la gerencia de finanzas y auditoría interna.
- **RF-70:** Operación Multiárea y Cajero Centralizado (Cajero Único):
    1. El sistema soportará tanto la operación distribuida por áreas (cajeros concurrentes en Recepción, Restaurante, Bar Piscina y Eventos) como la modalidad de Cajero Único (turno nocturno o baja ocupación). En este modo, el colaborador que abra una sola caja física podrá cobrar en efectivo folios y comandas de cualquier departamento del hotel (estancias, restaurante, lavandería o tours), centralizando los ingresos y vueltos exclusivamente en su sesión activa, manteniendo las demás cajas disponibles y cerradas sin generar descuadres ni bloqueos.
- **RF-71:** Vínculo Obligatorio de Cobro en Efectivo a Sesión Activa:
    1. Todo cobro realizado con método de pago en efectivo exigirá que el usuario autenticado cuente con un turno de caja abierto en estado operativo. El movimiento se asignará de manera transaccional a la caja física vinculada a esa sesión. Los pagos con tarjeta, transferencias bancarias o pasarelas digitales actualizarán los saldos de folios sin impactar el saldo teórico del arqueo físico de billetes.
