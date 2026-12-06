# Arquitectura vigente de restaurante

Corte: 2026-12-02. Inventario del código, sin cambios de implementación.

## Recorrido de capas

Filament/Controller → Interactor → reglas BusinessLogic → Queries/Persistencia → Model. La presentación consume datos preparados; no debe asumirse un observer como coordinador de todo el ciclo.

## Casos de uso existentes

| Área        | Implementación                                                                                                                    |
| ----------- | --------------------------------------------------------------------------------------------------------------------------------- |
| Cocina      | [AnularItemPedido](../../app/Interactors/Restaurante/Cocina/AnularItemPedido.php)                                                 |
| Cocina      | [AnularTodosItemsActivos](../../app/Interactors/Restaurante/Cocina/AnularTodosItemsActivos.php)                                   |
| Cocina      | [AutorizarSustitucionIngrediente](../../app/Interactors/Restaurante/Cocina/AutorizarSustitucionIngrediente.php)                   |
| Cocina      | [ConfirmarProduccionCocina](../../app/Interactors/Restaurante/Cocina/ConfirmarProduccionCocina.php)                               |
| Cocina      | [ConfirmarRetiroComanda](../../app/Interactors/Restaurante/Cocina/ConfirmarRetiroComanda.php)                                     |
| Cocina      | [ConsumirExistenciasCocina](../../app/Interactors/Restaurante/Cocina/ConsumirExistenciasCocina.php)                               |
| Cocina      | [ConsumirIngredientesPedido](../../app/Interactors/Restaurante/Cocina/ConsumirIngredientesPedido.php)                             |
| Cocina      | [CrearSolicitudAbastecimientoCocina](../../app/Interactors/Restaurante/Cocina/CrearSolicitudAbastecimientoCocina.php)             |
| Cocina      | [DespacharSolicitudAbastecimientoCocina](../../app/Interactors/Restaurante/Cocina/DespacharSolicitudAbastecimientoCocina.php)     |
| Cocina      | [GestionarBuffet](../../app/Interactors/Restaurante/Cocina/GestionarBuffet.php)                                                   |
| Cocina      | [MarcarItemPedidoListo](../../app/Interactors/Restaurante/Cocina/MarcarItemPedidoListo.php)                                       |
| Cocina      | [MarcarItemServido](../../app/Interactors/Restaurante/Cocina/MarcarItemServido.php)                                               |
| Cocina      | [MarcarTodosItemsServidos](../../app/Interactors/Restaurante/Cocina/MarcarTodosItemsServidos.php)                                 |
| Cocina      | [OrganizarServicioBuffet](../../app/Interactors/Restaurante/Cocina/OrganizarServicioBuffet.php)                                   |
| Cocina      | [ProcesarProcesoCocina](../../app/Interactors/Restaurante/Cocina/ProcesarProcesoCocina.php)                                       |
| Cocina      | [RecibirDespachoCocina](../../app/Interactors/Restaurante/Cocina/RecibirDespachoCocina.php)                                       |
| Cocina      | [ReenviarItemsPendientesACocina](../../app/Interactors/Restaurante/Cocina/ReenviarItemsPendientesACocina.php)                     |
| Cocina      | [RegistrarMermaCocina](../../app/Interactors/Restaurante/Cocina/RegistrarMermaCocina.php)                                         |
| Cocina      | [RegistrarProcesoCocina](../../app/Interactors/Restaurante/Cocina/RegistrarProcesoCocina.php)                                     |
| Cocina      | [RegistrarReglaTransformacionMateriaPrima](../../app/Interactors/Restaurante/Cocina/RegistrarReglaTransformacionMateriaPrima.php) |
| Cocina      | [ReimprimirComanda](../../app/Interactors/Restaurante/Cocina/ReimprimirComanda.php)                                               |
| Cocina      | [ResolverSolicitudAbastecimientoCocina](../../app/Interactors/Restaurante/Cocina/ResolverSolicitudAbastecimientoCocina.php)       |
| Cocina      | [SustituirIngredienteEnPreparacion](../../app/Interactors/Restaurante/Cocina/SustituirIngredienteEnPreparacion.php)               |
| Cocina      | [TransformarMateriaPrimaCocina](../../app/Interactors/Restaurante/Cocina/TransformarMateriaPrimaCocina.php)                       |
| Cocina      | [TrasladarExistenciasCocina](../../app/Interactors/Restaurante/Cocina/TrasladarExistenciasCocina.php)                             |
| Cuentas     | [AbrirCuentaYConsumoRestaurante](../../app/Interactors/Restaurante/Cuentas/AbrirCuentaYConsumoRestaurante.php)                    |
| Cuentas     | [AplicarDescuentoCuenta](../../app/Interactors/Restaurante/Cuentas/AplicarDescuentoCuenta.php)                                    |
| Mesas       | [CambiarEstadoMesa](../../app/Interactors/Restaurante/Mesas/CambiarEstadoMesa.php)                                                |
| Mesas       | [CancelarReservaMesa](../../app/Interactors/Restaurante/Mesas/CancelarReservaMesa.php)                                            |
| Mesas       | [ConfirmarLlegadaReservaMesa](../../app/Interactors/Restaurante/Mesas/ConfirmarLlegadaReservaMesa.php)                            |
| Mesas       | [CrearReservaMesaPublica](../../app/Interactors/Restaurante/Mesas/CrearReservaMesaPublica.php)                                    |
| Mesas       | [MoverCuentaMesa](../../app/Interactors/Restaurante/Mesas/MoverCuentaMesa.php)                                                    |
| Mesas       | [ObtenerMesasDisponibles](../../app/Interactors/Restaurante/Mesas/ObtenerMesasDisponibles.php)                                    |
| Mesas       | [ProcesarNoShowsRestaurante](../../app/Interactors/Restaurante/Mesas/ProcesarNoShowsRestaurante.php)                              |
| Mesas       | [ReasignarMesaReserva](../../app/Interactors/Restaurante/Mesas/ReasignarMesaReserva.php)                                          |
| Mesas       | [SepararMesas](../../app/Interactors/Restaurante/Mesas/SepararMesas.php)                                                          |
| Mesas       | [UnirMesas](../../app/Interactors/Restaurante/Mesas/UnirMesas.php)                                                                |
| Restaurante | [ObtenerRestaurante](../../app/Interactors/Restaurante/ObtenerRestaurante.php)                                                    |
| Pedidos     | [AbrirPedidoMesa](../../app/Interactors/Restaurante/Pedidos/AbrirPedidoMesa.php)                                                  |
| Pedidos     | [AplicarPagoPedidoStripe](../../app/Interactors/Restaurante/Pedidos/AplicarPagoPedidoStripe.php)                                  |
| Pedidos     | [AsignarCuentaAPedido](../../app/Interactors/Restaurante/Pedidos/AsignarCuentaAPedido.php)                                        |
| Pedidos     | [BloquearItemsPorFaltaStock](../../app/Interactors/Restaurante/Pedidos/BloquearItemsPorFaltaStock.php)                            |
| Pedidos     | [CancelarPedido](../../app/Interactors/Restaurante/Pedidos/CancelarPedido.php)                                                    |
| Pedidos     | [CargarPedidoACuenta](../../app/Interactors/Restaurante/Pedidos/CargarPedidoACuenta.php)                                          |
| Pedidos     | [CerrarPedidoMesa](../../app/Interactors/Restaurante/Pedidos/CerrarPedidoMesa.php)                                                |
| Pedidos     | [ConfirmarPagoStripePedido](../../app/Interactors/Restaurante/Pedidos/ConfirmarPagoStripePedido.php)                              |
| Pedidos     | [ConfirmarPedidoKiosko](../../app/Interactors/Restaurante/Pedidos/ConfirmarPedidoKiosko.php)                                      |
| Pedidos     | [CrearPedidoPublico](../../app/Interactors/Restaurante/Pedidos/CrearPedidoPublico.php)                                            |
| Pedidos     | [DescontarStockProductoPedido](../../app/Interactors/Restaurante/Pedidos/DescontarStockProductoPedido.php)                        |
| Pedidos     | [EnviarPedidoACocina](../../app/Interactors/Restaurante/Pedidos/EnviarPedidoACocina.php)                                          |
| Pedidos     | [FinalizarPedidosServidosCuenta](../../app/Interactors/Restaurante/Pedidos/FinalizarPedidosServidosCuenta.php)                    |
| Pedidos     | [PrepararCuentaPedidoPublico](../../app/Interactors/Restaurante/Pedidos/PrepararCuentaPedidoPublico.php)                          |
| Pedidos     | [RecalcularTotalesPedido](../../app/Interactors/Restaurante/Pedidos/RecalcularTotalesPedido.php)                                  |
| Pedidos     | [RegistrarClienteRapido](../../app/Interactors/Restaurante/Pedidos/RegistrarClienteRapido.php)                                    |
| Pedidos     | [ResolverFaltanteStockPedido](../../app/Interactors/Restaurante/Pedidos/ResolverFaltanteStockPedido.php)                          |
| Pedidos     | [SepararPedido](../../app/Interactors/Restaurante/Pedidos/SepararPedido.php)                                                      |
| Platos      | [GenerarCodigoPlato](../../app/Interactors/Restaurante/Platos/GenerarCodigoPlato.php)                                             |
| Platos      | [SincronizarGaleriaPlatoImagenes](../../app/Interactors/Restaurante/Platos/SincronizarGaleriaPlatoImagenes.php)                   |
| Reportes    | [GenerarReporteCostosCocina](../../app/Interactors/Restaurante/Reportes/GenerarReporteCostosCocina.php)                           |
| Reportes    | [GenerarReporteRestaurante](../../app/Interactors/Restaurante/Reportes/GenerarReporteRestaurante.php)                             |

## Modelos compartidos y de operación

[CargoFacturacion](../../app/Repository/Models/Cuentas/CargoFacturacion.php); [Cuenta](../../app/Repository/Models/Cuentas/Cuenta.php); [CuentaCargo](../../app/Repository/Models/Cuentas/CuentaCargo.php); [CuentaDetalle](../../app/Repository/Models/Cuentas/CuentaDetalle.php); [PagoCuenta](../../app/Repository/Models/Cuentas/PagoCuenta.php); [Venta](../../app/Repository/Models/Cuentas/Venta.php); [VentaDetalle](../../app/Repository/Models/Cuentas/VentaDetalle.php); [Buffet](../../app/Repository/Models/Restaurante/Buffet.php); [BuffetCierre](../../app/Repository/Models/Restaurante/BuffetCierre.php); [BuffetPlato](../../app/Repository/Models/Restaurante/BuffetPlato.php); [DespachoCocina](../../app/Repository/Models/Restaurante/DespachoCocina.php); [Pedido](../../app/Repository/Models/Restaurante/Pedido.php); [PedidoItem](../../app/Repository/Models/Restaurante/PedidoItem.php); [Plato](../../app/Repository/Models/Restaurante/Plato.php); [ProcesoCocina](../../app/Repository/Models/Restaurante/ProcesoCocina.php); [ProcesoItem](../../app/Repository/Models/Restaurante/ProcesoItem.php); [RecetaTransformacionMateriaPrima](../../app/Repository/Models/Restaurante/RecetaTransformacionMateriaPrima.php); [SustitucionIngrediente](../../app/Repository/Models/Restaurante/SustitucionIngrediente.php); [TransformacionMateriaPrima](../../app/Repository/Models/Restaurante/TransformacionMateriaPrima.php); [TransformacionMateriaPrimaItem](../../app/Repository/Models/Restaurante/TransformacionMateriaPrimaItem.php); [ZonaDelivery](../../app/Repository/Models/Restaurante/ZonaDelivery.php)

## Puntos de entrada

[AutoPedido](../../app/Filament/Pages/Restaurante/AutoPedido.php); [BuffetsCocina](../../app/Filament/Pages/Restaurante/BuffetsCocina.php); [CocinaPedidos](../../app/Filament/Pages/Restaurante/CocinaPedidos.php); [ConciliacionRecetasCocina](../../app/Filament/Pages/Restaurante/ConciliacionRecetasCocina.php); [ControlCocina](../../app/Filament/Pages/Restaurante/ControlCocina.php); [GestionMesas](../../app/Filament/Pages/Restaurante/GestionMesas.php); [MateriaPrimaCocina](../../app/Filament/Pages/Restaurante/MateriaPrimaCocina.php); [PantallaPedidos](../../app/Filament/Pages/Restaurante/PantallaPedidos.php); [RecepcionesCocina](../../app/Filament/Pages/Restaurante/RecepcionesCocina.php); [ReportesRestaurante](../../app/Filament/Pages/Restaurante/ReportesRestaurante.php); [ComandaController](../../app/Http/Controllers/Restaurante/ComandaController.php); [ConfirmarPagoStripePedidoController](../../app/Http/Controllers/Restaurante/ConfirmarPagoStripePedidoController.php); [ConsultarMesasDisponiblesController](../../app/Http/Controllers/Restaurante/ConsultarMesasDisponiblesController.php); [CrearPedidoPublicoController](../../app/Http/Controllers/Restaurante/CrearPedidoPublicoController.php); [CrearReservaMesaPublicaController](../../app/Http/Controllers/Restaurante/CrearReservaMesaPublicaController.php); [RestauranteCheckoutController](../../app/Http/Controllers/Restaurante/RestauranteCheckoutController.php); [RestauranteController](../../app/Http/Controllers/Restaurante/RestauranteController.php); [RestauranteReservarController](../../app/Http/Controllers/Restaurante/RestauranteReservarController.php); [SeguimientoPedidoController](../../app/Http/Controllers/Restaurante/SeguimientoPedidoController.php); [VoucherRestauranteController](../../app/Http/Controllers/Restaurante/VoucherRestauranteController.php)

[Fichas operativas](operacion.md) · [Firmas, dependencias, errores y pruebas relacionadas](../auditoria/trazabilidad-casos-uso.md)

Los enum EstadoPedido y EstadoItemPedido son enteros y describen estados distintos. El listado no garantiza todas las transiciones. La ausencia de un observer no elimina listeners o eventos; se consultan desde cada caso de uso.
