# Integraciones vigentes de restaurante

Corte: **2026-12-02**. Cada integración se ejecuta desde los casos de uso; no existe una garantía global de efectos por cambiar un estado directamente.

| Integración                  | Disparador y secuencia                                                                                     | Resultado y control                                                                                                                                                |
| ---------------------------- | ---------------------------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------ |
| Inventario y cocina          | Enviar partida → consultar plan de lotes → retirar físicamente → confirmar retiro → preparar/listo/servido | El envío a cocina no se documenta como descuento invisible. Reintento de retiro ya consumido no vuelve a descontar; selección alternativa exige validación/motivo. |
| Producción y materias primas | Regla de transformación → insumos/lotes → confirmar producción → entrada de producto y merma aplicable     | Conservar origen, rendimiento, lote, caducidad y costo según proceso. No confundir producción con venta.                                                           |
| Almacenes y abastecimiento   | Solicitar → resolver → despachar → tránsito → recepción parcial/completa                                   | Sólo cantidades recibidas son disponibilidad en destino; respetar almacenes autorizados de buffet.                                                                 |
| Cuentas y estancia           | Abrir/asignar cuenta → registrar consumos → cargar a habitación si crédito autorizado                      | Usar Cuenta y PagoCuenta compartidos; preservar moneda y origen, sin duplicar cargo.                                                                               |
| Caja y pasarela              | Cuenta pendiente → efectivo con turno o Stripe → pago aplicado → cierre/venta cuando procede               | Transferencia requiere revisión de comprobante; captura Stripe permanece pendiente de conciliación bancaria.                                                       |
| Reserva y mesa               | Disponibilidad/capacidad → reserva → llegada → atención → servicio → cierre → limpieza                     | No liberar/volver a cobrar sólo porque un pedido tenga pago anticipado.                                                                                            |
| Fiscal y reportes            | Venta → emisión fiscal si solicitada; consulta de operación/costos por separado                            | Comanda o reporte operativo no es factura ni prueba de cobro conciliado.                                                                                           |

## Rutas para revisar cada recorrido

- [Operación de mesas y pedidos](operacion.md).
- [Cocina y buffet](../cocina/operacion.md).
- [Cuentas y cobros](../cuentas/operacion.md).
- [Tesorería y comprobantes](../tesoreria/operacion.md).
- [Inventario](../inventario/operacion.md).
- [Reservas y recepción](../reservas/operacion.md).
- [Fiscal y pasarela](../facturacion/operacion.md).
- [Contratos técnicos y pruebas relacionadas](../auditoria/trazabilidad-casos-uso.md).

Ante cancelación o anulación revisar por separado inventario consumido/merma, saldo de cuenta, pago, venta, factura y devolución. Un cambio de estado no demuestra reversión automática de todos esos registros. Las pruebas relacionadas conservan su alcance; esta actualización no ejecutó una validación funcional nueva.
