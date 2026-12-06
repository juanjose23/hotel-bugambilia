# Restaurante: documentación del módulo

Fecha de contraste: **2026-12-02**. Los cambios de documentación no certifican operación en producción.

- [Mesas, pedidos, entrega y cobro](operacion.md): recorridos y excepciones.
- [Cocina, retiro físico, abastecimiento y buffet](../cocina/operacion.md).
- [Detalle técnico de flujos](flujos.md).
- [Guía del operador de cocina y buffet](operacion-cocina-buffet.md).
- [Arquitectura vigente](arquitectura.md).
- [Integraciones vigentes](integraciones.md).
- [Guía transversal de reservas, mesas, pedidos y promociones](../../docs/operacion-reservas-mesas-pedidos-promociones.md).
- [Reportes y paneles](../reportes/catalogo.md).

El modelo financiero compartido es Cuenta/PagoCuenta/Venta; las partidas pertenecen a Pedido/PedidoItem. Las transiciones se ejecutan por sus casos de uso y reglas, con estados separados de pedido y partida. Las referencias antiguas a un observer de pedido o cuentas/pagos exclusivos de restaurante no describen la arquitectura actual.

## Referencias técnicas vigentes

- [Modelos y relaciones](modelos.md).
- [Estados y tipos](enums.md).
- [Reglas de negocio](business-logic.md).
- [Casos de uso](interactors.md).
- [Páginas y recursos](filament.md).
