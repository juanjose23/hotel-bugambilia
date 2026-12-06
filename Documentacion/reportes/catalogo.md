# Catálogo de reportes, documentos y paneles

Corte: 2026-12-02. **47 entradas centrales: 47 PDF y 13 también Excel.** Las rutas se contrastan con el router; existencia no implica generación aceptada ni corrección de cifras.

[Flujo de consulta, cola, seguridad y aceptación](operacion.md) · [Contratos de generadores y consultas](contratos.md)

La finalidad de cada entrada procede del catálogo de la aplicación. Los detalles reales de filtros, agrupación, estados y fórmulas se conservan en los contratos enlazados; cuando contradicen el título, prevalece la observación explícita de implementación y se registra el pendiente. No se inventa un filtro común para todos los reportes.

## Financiero

### HTB-FIN-001 — Reporte de Cuentas por Cobrar

**Finalidad declarada:** Informe detallado de saldos pendientes de reservaciones y cuentas corporativas por cobrar.

**Entrada y salida:** elegir el reporte en su página, completar los filtros admitidos en el contrato y descargar el formato declarado a continuación. La selección de una entidad es obligatoria sólo en los documentos que la exigen.

| Formato | Ruta                                           | Método / URI                                            | Responsable                                                                                                                                           | Middleware registrados                       |
| ------- | ---------------------------------------------- | ------------------------------------------------------- | ----------------------------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------- |
| PDF     | `admin.financiero.reportes.cuentas-cobrar.pdf` | GET\|HEAD /admin/financiero/reportes/cuentas-cobrar/pdf | [App\Http\Controllers\Financiero\ReporteFinancieroController@cuentasCobrarPdf](../../app/Http/Controllers/Financiero/ReporteFinancieroController.php) | web, Illuminate\Auth\Middleware\Authenticate |

**Datos, filtros y cálculo específicos:** [CuentasCobrarQuery](../../app/Repository/Queries/Reportes/CuentasCobrarQuery.php). [Firmas, entradas y expresiones de filtrado/agregación de estas fuentes](contratos.md). Revisar la fecha usada y las agrupaciones; el nombre del reporte no demuestra fórmula financiera ni rotación contable.

**Permisos:** validar autorización de pantalla y descarga directa. El middleware registrado no acredita por sí solo el permiso de negocio; para los tres financieros se implementó autorización específica/general en ruta, página y job; consultar la evidencia de las prioridades altas.

**Aceptación pendiente:** comprobar filtros soportados y no soportados; un caso vacío y uno con datos; estado anulado/cancelado; agrupaciones y totales esperados por moneda/unidad; acceso ajeno. Comparar PDF/Excel cuando ambos existan. La ejecución local y el control de acceso se validan en las pruebas de prioridades altas; no equivale a aceptación de todos los reportes del sistema.

**Advertencia de cálculo observado:** cuentas con saldo actual y reservas de respaldo sin cuenta, ambos creados en el rango; exclusión de estados no cobrables y totales por moneda. La cuenta sustituye el espejo de la reserva.

### HTB-FIN-002 — Reporte de Facturación Fiscal y Ventas

**Finalidad declarada:** Recaudación total de ventas con desglose subtotal e impuestos fiscales.

**Entrada y salida:** elegir el reporte en su página, completar los filtros admitidos en el contrato y descargar el formato declarado a continuación. La selección de una entidad es obligatoria sólo en los documentos que la exigen.

| Formato | Ruta                                               | Método / URI                                                | Responsable                                                                                                                                               | Middleware registrados                       |
| ------- | -------------------------------------------------- | ----------------------------------------------------------- | --------------------------------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------- |
| PDF     | `admin.financiero.reportes.facturacion-ventas.pdf` | GET\|HEAD /admin/financiero/reportes/facturacion-ventas/pdf | [App\Http\Controllers\Financiero\ReporteFinancieroController@facturacionVentasPdf](../../app/Http/Controllers/Financiero/ReporteFinancieroController.php) | web, Illuminate\Auth\Middleware\Authenticate |

**Datos, filtros y cálculo específicos:** [FacturacionVentasQuery](../../app/Repository/Queries/Reportes/FacturacionVentasQuery.php). [Firmas, entradas y expresiones de filtrado/agregación de estas fuentes](contratos.md). Revisar la fecha usada y las agrupaciones; el nombre del reporte no demuestra fórmula financiera ni rotación contable.

**Permisos:** validar autorización de pantalla y descarga directa. El middleware registrado no acredita por sí solo el permiso de negocio; para los tres financieros se implementó autorización específica/general en ruta, página y job; consultar la evidencia de las prioridades altas.

**Aceptación pendiente:** comprobar filtros soportados y no soportados; un caso vacío y uno con datos; estado anulado/cancelado; agrupaciones y totales esperados por moneda/unidad; acceso ajeno. Comparar PDF/Excel cuando ambos existan. La ejecución local y el control de acceso se validan en las pruebas de prioridades altas; no equivale a aceptación de todos los reportes del sistema.

**Cálculo observado:** sumar subtotal, iva_total y total de facturas en fecha_emision dentro del rango, excluyendo Anulada. No mezclarlo con efectivo de caja ni con cobros del período sin conciliación de fuentes.

### HTB-FIN-003 — Resumen operativo financiero por moneda

**Finalidad declarada:** Informe consolidado de ingresos brutos, recaudaciones y facturación para la toma de decisiones.

**Entrada y salida:** elegir el reporte en su página, completar los filtros admitidos en el contrato y descargar el formato declarado a continuación. La selección de una entidad es obligatoria sólo en los documentos que la exigen.

| Formato | Ruta                                              | Método / URI                                               | Responsable                                                                                                                                              | Middleware registrados                       |
| ------- | ------------------------------------------------- | ---------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------- |
| PDF     | `admin.financiero.reportes.resumen-ejecutivo.pdf` | GET\|HEAD /admin/financiero/reportes/resumen-ejecutivo/pdf | [App\Http\Controllers\Financiero\ReporteFinancieroController@resumenEjecutivoPdf](../../app/Http/Controllers/Financiero/ReporteFinancieroController.php) | web, Illuminate\Auth\Middleware\Authenticate |

**Datos, filtros y cálculo específicos:** [ResumenEjecutivoQuery](../../app/Repository/Queries/Reportes/ResumenEjecutivoQuery.php). [Firmas, entradas y expresiones de filtrado/agregación de estas fuentes](contratos.md). Revisar la fecha usada y las agrupaciones; el nombre del reporte no demuestra fórmula financiera ni rotación contable.

**Permisos:** validar autorización de pantalla y descarga directa. El middleware registrado no acredita por sí solo el permiso de negocio; para los tres financieros se implementó autorización específica/general en ruta, página y job; consultar la evidencia de las prioridades altas.

**Aceptación pendiente:** comprobar filtros soportados y no soportados; un caso vacío y uno con datos; estado anulado/cancelado; agrupaciones y totales esperados por moneda/unidad; acceso ajeno. Comparar PDF/Excel cuando ambos existan. La ejecución local y el control de acceso se validan en las pruebas de prioridades altas; no equivale a aceptación de todos los reportes del sistema.

**Alcance observado:** reservas vigentes por created_at, pagos APLICADO por created_at, saldos sin duplicidad y facturas Emitida/Ajustada por fecha_emision. Fechas inclusivas y agrupación por moneda. No calcula egresos/utilidad ni reconstruye saldos históricos.

## Reservas

### HTB-RES-001 — Reporte de Ocupación y Estadías

**Finalidad declarada:** Informe detallado de porcentaje de ocupación, check-in, check-out y noches reservadas por rango de fecha.

**Entrada y salida:** elegir el reporte en su página, completar los filtros admitidos en el contrato y descargar el formato declarado a continuación. La selección de una entidad es obligatoria sólo en los documentos que la exigen.

| Formato | Ruta                                    | Método / URI                                     | Responsable                                                                                                                             | Middleware registrados                       |
| ------- | --------------------------------------- | ------------------------------------------------ | --------------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------- |
| PDF     | `admin.reservas.reportes.ocupacion.pdf` | GET\|HEAD /admin/reservas/reportes/ocupacion/pdf | [App\Http\Controllers\Reservas\ReporteReservaController@ocupacionPdf](../../app/Http/Controllers/Reservas/ReporteReservaController.php) | web, Illuminate\Auth\Middleware\Authenticate |

**Datos, filtros y cálculo específicos:** [ReservasOcupacionQuery](../../app/Repository/Queries/Reportes/ReservasOcupacionQuery.php). [Firmas, entradas y expresiones de filtrado/agregación de estas fuentes](contratos.md). Revisar la fecha usada y las agrupaciones; el nombre del reporte no demuestra fórmula financiera ni rotación contable.

**Permisos:** validar autorización de pantalla y descarga directa. El middleware registrado no acredita por sí solo el permiso de negocio; para los tres financieros se implementó autorización específica/general en ruta, página y job; consultar la evidencia de las prioridades altas.

**Aceptación pendiente:** comprobar filtros soportados y no soportados; un caso vacío y uno con datos; estado anulado/cancelado; agrupaciones y totales esperados por moneda/unidad; acceso ajeno. Comparar PDF/Excel cuando ambos existan. No hay ejecución nueva de este reporte en esta actualización.

### HTB-RES-002 — Ventas e Ingresos por Canal de Pago

**Finalidad declarada:** Recaudación total de ventas desglosada por pasarela (Stripe, Transferencia, Efectivo) y saldos cobrados.

**Entrada y salida:** elegir el reporte en su página, completar los filtros admitidos en el contrato y descargar el formato declarado a continuación. La selección de una entidad es obligatoria sólo en los documentos que la exigen.

| Formato | Ruta                                          | Método / URI                                           | Responsable                                                                                                                                  | Middleware registrados                       |
| ------- | --------------------------------------------- | ------------------------------------------------------ | -------------------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------- |
| PDF     | `admin.reservas.reportes.ventas-ingresos.pdf` | GET\|HEAD /admin/reservas/reportes/ventas-ingresos/pdf | [App\Http\Controllers\Reservas\ReporteReservaController@ventasIngresosPdf](../../app/Http/Controllers/Reservas/ReporteReservaController.php) | web, Illuminate\Auth\Middleware\Authenticate |

**Datos, filtros y cálculo específicos:** [ReservasOcupacionQuery](../../app/Repository/Queries/Reportes/ReservasOcupacionQuery.php). [Firmas, entradas y expresiones de filtrado/agregación de estas fuentes](contratos.md). Revisar la fecha usada y las agrupaciones; el nombre del reporte no demuestra fórmula financiera ni rotación contable.

**Permisos:** validar autorización de pantalla y descarga directa. El middleware registrado no acredita por sí solo el permiso de negocio; para los tres financieros se implementó autorización específica/general en ruta, página y job; consultar la evidencia de las prioridades altas.

**Aceptación pendiente:** comprobar filtros soportados y no soportados; un caso vacío y uno con datos; estado anulado/cancelado; agrupaciones y totales esperados por moneda/unidad; acceso ajeno. Comparar PDF/Excel cuando ambos existan. No hay ejecución nueva de este reporte en esta actualización.

### HTB-RES-003 — Reservas Agrupadas por Estado

**Finalidad declarada:** Listado y totales acumulados de reservas clasificadas por estado (Confirmada, Pendiente, Cancelada, Finalizada).

**Entrada y salida:** elegir el reporte en su página, completar los filtros admitidos en el contrato y descargar el formato declarado a continuación. La selección de una entidad es obligatoria sólo en los documentos que la exigen.

| Formato | Ruta                                          | Método / URI                                           | Responsable                                                                                                                                  | Middleware registrados                       |
| ------- | --------------------------------------------- | ------------------------------------------------------ | -------------------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------- |
| PDF     | `admin.reservas.reportes.reservas-estado.pdf` | GET\|HEAD /admin/reservas/reportes/reservas-estado/pdf | [App\Http\Controllers\Reservas\ReporteReservaController@reservasEstadoPdf](../../app/Http/Controllers/Reservas/ReporteReservaController.php) | web, Illuminate\Auth\Middleware\Authenticate |

**Datos, filtros y cálculo específicos:** [ReservasOcupacionQuery](../../app/Repository/Queries/Reportes/ReservasOcupacionQuery.php). [Firmas, entradas y expresiones de filtrado/agregación de estas fuentes](contratos.md). Revisar la fecha usada y las agrupaciones; el nombre del reporte no demuestra fórmula financiera ni rotación contable.

**Permisos:** validar autorización de pantalla y descarga directa. El middleware registrado no acredita por sí solo el permiso de negocio; para los tres financieros se implementó autorización específica/general en ruta, página y job; consultar la evidencia de las prioridades altas.

**Aceptación pendiente:** comprobar filtros soportados y no soportados; un caso vacío y uno con datos; estado anulado/cancelado; agrupaciones y totales esperados por moneda/unidad; acceso ajeno. Comparar PDF/Excel cuando ambos existan. No hay ejecución nueva de este reporte en esta actualización.

### HTB-RES-004 — Listado y Fichas de Huéspedes

**Finalidad declarada:** Directorio de clientes titulares, historial de reservas y montos acumulados de estadía.

**Entrada y salida:** elegir el reporte en su página, completar los filtros admitidos en el contrato y descargar el formato declarado a continuación. La selección de una entidad es obligatoria sólo en los documentos que la exigen.

| Formato | Ruta                                    | Método / URI                                     | Responsable                                                                                                                             | Middleware registrados                       |
| ------- | --------------------------------------- | ------------------------------------------------ | --------------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------- |
| PDF     | `admin.reservas.reportes.huespedes.pdf` | GET\|HEAD /admin/reservas/reportes/huespedes/pdf | [App\Http\Controllers\Reservas\ReporteReservaController@huespedesPdf](../../app/Http/Controllers/Reservas/ReporteReservaController.php) | web, Illuminate\Auth\Middleware\Authenticate |

**Datos, filtros y cálculo específicos:** [HuespedesQuery](../../app/Repository/Queries/Reportes/HuespedesQuery.php). [Firmas, entradas y expresiones de filtrado/agregación de estas fuentes](contratos.md). Revisar la fecha usada y las agrupaciones; el nombre del reporte no demuestra fórmula financiera ni rotación contable.

**Permisos:** validar autorización de pantalla y descarga directa. El middleware registrado no acredita por sí solo el permiso de negocio; para los tres financieros se implementó autorización específica/general en ruta, página y job; consultar la evidencia de las prioridades altas.

**Aceptación pendiente:** comprobar filtros soportados y no soportados; un caso vacío y uno con datos; estado anulado/cancelado; agrupaciones y totales esperados por moneda/unidad; acceso ajeno. Comparar PDF/Excel cuando ambos existan. No hay ejecución nueva de este reporte en esta actualización.

**Alcance temporal observado:** el dispatch del generador llama a huespedesPdf sin pasar fecha_inicio/fecha_fin. No asumir que seleccionar fechas en una página limita este listado.

### HTB-RES-005 — Rendimiento por Categoría de Habitación

**Finalidad declarada:** Estadísticas de demanda, ingresos promedio por noche (ADR) y categoría más reservada.

**Entrada y salida:** elegir el reporte en su página, completar los filtros admitidos en el contrato y descargar el formato declarado a continuación. La selección de una entidad es obligatoria sólo en los documentos que la exigen.

| Formato | Ruta                                                   | Método / URI                                                    | Responsable                                                                                                                                           | Middleware registrados                       |
| ------- | ------------------------------------------------------ | --------------------------------------------------------------- | ----------------------------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------- |
| PDF     | `admin.reservas.reportes.rendimiento-habitaciones.pdf` | GET\|HEAD /admin/reservas/reportes/rendimiento-habitaciones/pdf | [App\Http\Controllers\Reservas\ReporteReservaController@rendimientoHabitacionesPdf](../../app/Http/Controllers/Reservas/ReporteReservaController.php) | web, Illuminate\Auth\Middleware\Authenticate |

**Datos, filtros y cálculo específicos:** [RendimientoHabitacionesQuery](../../app/Repository/Queries/Reportes/RendimientoHabitacionesQuery.php). [Firmas, entradas y expresiones de filtrado/agregación de estas fuentes](contratos.md). Revisar la fecha usada y las agrupaciones; el nombre del reporte no demuestra fórmula financiera ni rotación contable.

**Permisos:** validar autorización de pantalla y descarga directa. El middleware registrado no acredita por sí solo el permiso de negocio; para los tres financieros se implementó autorización específica/general en ruta, página y job; consultar la evidencia de las prioridades altas.

**Aceptación pendiente:** comprobar filtros soportados y no soportados; un caso vacío y uno con datos; estado anulado/cancelado; agrupaciones y totales esperados por moneda/unidad; acceso ajeno. Comparar PDF/Excel cuando ambos existan. No hay ejecución nueva de este reporte en esta actualización.

**Alcance observado:** el dispatch no pasa rango temporal a rendimientoHabitacionesPdf; la consulta devuelve categorías, capacidad y cantidad de habitaciones. No asumir un cálculo de rentabilidad monetaria por el título.

## Compras

### HTB-COM-010 — Solicitudes por Estado

**Finalidad declarada:** Detalle de las solicitudes de compra agrupadas y filtradas por su estado actual.

**Entrada y salida:** elegir el reporte en su página, completar los filtros admitidos en el contrato y descargar el formato declarado a continuación. La selección de una entidad es obligatoria sólo en los documentos que la exigen.

| Formato | Ruta                                        | Método / URI                                         | Responsable                                                                                                                              | Middleware registrados                       |
| ------- | ------------------------------------------- | ---------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------- |
| PDF     | `admin.compras.reportes.solicitudes-estado` | GET\|HEAD /admin/compras/reportes/solicitudes-estado | [App\Http\Controllers\Compras\ReporteCompraController@solicitudesEstado](../../app/Http/Controllers/Compras/ReporteCompraController.php) | web, Illuminate\Auth\Middleware\Authenticate |

**Datos, filtros y cálculo específicos:** [ObtenerSolicitudesPorEstadoQuery](../../app/Repository/Queries/Compras/Reportes/ObtenerSolicitudesPorEstadoQuery.php). [Firmas, entradas y expresiones de filtrado/agregación de estas fuentes](contratos.md). Revisar la fecha usada y las agrupaciones; el nombre del reporte no demuestra fórmula financiera ni rotación contable.

**Permisos:** validar autorización de pantalla y descarga directa. El middleware registrado no acredita por sí solo el permiso de negocio; para los tres financieros se implementó autorización específica/general en ruta, página y job; consultar la evidencia de las prioridades altas.

**Aceptación pendiente:** comprobar filtros soportados y no soportados; un caso vacío y uno con datos; estado anulado/cancelado; agrupaciones y totales esperados por moneda/unidad; acceso ajeno. Comparar PDF/Excel cuando ambos existan. No hay ejecución nueva de este reporte en esta actualización.

### HTB-COM-011 — Seguimiento de OC

**Finalidad declarada:** Muestra el estado de avance, recepción y facturación de las Órdenes de Compra.

**Entrada y salida:** elegir el reporte en su página, completar los filtros admitidos en el contrato y descargar el formato declarado a continuación. La selección de una entidad es obligatoria sólo en los documentos que la exigen.

| Formato | Ruta                                    | Método / URI                                     | Responsable                                                                                                                          | Middleware registrados                       |
| ------- | --------------------------------------- | ------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------------------------ | -------------------------------------------- |
| PDF     | `admin.compras.reportes.seguimiento-oc` | GET\|HEAD /admin/compras/reportes/seguimiento-oc | [App\Http\Controllers\Compras\ReporteCompraController@seguimientoOc](../../app/Http/Controllers/Compras/ReporteCompraController.php) | web, Illuminate\Auth\Middleware\Authenticate |

**Datos, filtros y cálculo específicos:** [ObtenerSeguimientoOrdenesCompraQuery](../../app/Repository/Queries/Compras/Reportes/ObtenerSeguimientoOrdenesCompraQuery.php). [Firmas, entradas y expresiones de filtrado/agregación de estas fuentes](contratos.md). Revisar la fecha usada y las agrupaciones; el nombre del reporte no demuestra fórmula financiera ni rotación contable.

**Permisos:** validar autorización de pantalla y descarga directa. El middleware registrado no acredita por sí solo el permiso de negocio; para los tres financieros se implementó autorización específica/general en ruta, página y job; consultar la evidencia de las prioridades altas.

**Aceptación pendiente:** comprobar filtros soportados y no soportados; un caso vacío y uno con datos; estado anulado/cancelado; agrupaciones y totales esperados por moneda/unidad; acceso ajeno. Comparar PDF/Excel cuando ambos existan. No hay ejecución nueva de este reporte en esta actualización.

### HTB-COM-012 — Recepciones por Proveedor

**Finalidad declarada:** Historial de recepciones de mercancías clasificadas por proveedor.

**Entrada y salida:** elegir el reporte en su página, completar los filtros admitidos en el contrato y descargar el formato declarado a continuación. La selección de una entidad es obligatoria sólo en los documentos que la exigen.

| Formato | Ruta                                           | Método / URI                                            | Responsable                                                                                                                                    | Middleware registrados                       |
| ------- | ---------------------------------------------- | ------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------- |
| PDF     | `admin.compras.reportes.recepciones-proveedor` | GET\|HEAD /admin/compras/reportes/recepciones-proveedor | [App\Http\Controllers\Compras\ReporteCompraController@recepcionesPorProveedor](../../app/Http/Controllers/Compras/ReporteCompraController.php) | web, Illuminate\Auth\Middleware\Authenticate |

**Datos, filtros y cálculo específicos:** [ObtenerRecepcionesPorProveedorQuery](../../app/Repository/Queries/Compras/Reportes/ObtenerRecepcionesPorProveedorQuery.php). [Firmas, entradas y expresiones de filtrado/agregación de estas fuentes](contratos.md). Revisar la fecha usada y las agrupaciones; el nombre del reporte no demuestra fórmula financiera ni rotación contable.

**Permisos:** validar autorización de pantalla y descarga directa. El middleware registrado no acredita por sí solo el permiso de negocio; para los tres financieros se implementó autorización específica/general en ruta, página y job; consultar la evidencia de las prioridades altas.

**Aceptación pendiente:** comprobar filtros soportados y no soportados; un caso vacío y uno con datos; estado anulado/cancelado; agrupaciones y totales esperados por moneda/unidad; acceso ajeno. Comparar PDF/Excel cuando ambos existan. No hay ejecución nueva de este reporte en esta actualización.

### HTB-COM-017 — Resumen por Departamento

**Finalidad declarada:** Resumen acumulado del gasto en compras por departamento solicitante.

**Entrada y salida:** elegir el reporte en su página, completar los filtros admitidos en el contrato y descargar el formato declarado a continuación. La selección de una entidad es obligatoria sólo en los documentos que la exigen.

| Formato | Ruta                                           | Método / URI                                            | Responsable                                                                                                                                         | Middleware registrados                       |
| ------- | ---------------------------------------------- | ------------------------------------------------------- | --------------------------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------- |
| PDF     | `admin.compras.reportes.resumen-departamentos` | GET\|HEAD /admin/compras/reportes/resumen-departamentos | [App\Http\Controllers\Compras\ReporteCompraController@imprimirResumenDepartamentos](../../app/Http/Controllers/Compras/ReporteCompraController.php) | web, Illuminate\Auth\Middleware\Authenticate |

**Datos, filtros y cálculo específicos:** [ObtenerResumenDepartamentosCompras](../../app/Repository/Queries/Compras/Reportes/ObtenerResumenDepartamentosCompras.php). [Firmas, entradas y expresiones de filtrado/agregación de estas fuentes](contratos.md). Revisar la fecha usada y las agrupaciones; el nombre del reporte no demuestra fórmula financiera ni rotación contable.

**Permisos:** validar autorización de pantalla y descarga directa. El middleware registrado no acredita por sí solo el permiso de negocio; para los tres financieros se implementó autorización específica/general en ruta, página y job; consultar la evidencia de las prioridades altas.

**Aceptación pendiente:** comprobar filtros soportados y no soportados; un caso vacío y uno con datos; estado anulado/cancelado; agrupaciones y totales esperados por moneda/unidad; acceso ajeno. Comparar PDF/Excel cuando ambos existan. No hay ejecución nueva de este reporte en esta actualización.

### HTB-COM-013 — Análisis de Precios

**Finalidad declarada:** Análisis histórico de la variación de precios de compra para insumos clave.

**Entrada y salida:** elegir el reporte en su página, completar los filtros admitidos en el contrato y descargar el formato declarado a continuación. La selección de una entidad es obligatoria sólo en los documentos que la exigen.

| Formato | Ruta                                     | Método / URI                                      | Responsable                                                                                                                           | Middleware registrados                       |
| ------- | ---------------------------------------- | ------------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------- |
| PDF     | `admin.compras.reportes.analisis-precio` | GET\|HEAD /admin/compras/reportes/analisis-precio | [App\Http\Controllers\Compras\ReporteCompraController@analisisPrecio](../../app/Http/Controllers/Compras/ReporteCompraController.php) | web, Illuminate\Auth\Middleware\Authenticate |

**Datos, filtros y cálculo específicos:** [ObtenerAnalisisPrecioHistoricoQuery](../../app/Repository/Queries/Compras/Reportes/ObtenerAnalisisPrecioHistoricoQuery.php). [Firmas, entradas y expresiones de filtrado/agregación de estas fuentes](contratos.md). Revisar la fecha usada y las agrupaciones; el nombre del reporte no demuestra fórmula financiera ni rotación contable.

**Permisos:** validar autorización de pantalla y descarga directa. El middleware registrado no acredita por sí solo el permiso de negocio; para los tres financieros se implementó autorización específica/general en ruta, página y job; consultar la evidencia de las prioridades altas.

**Aceptación pendiente:** comprobar filtros soportados y no soportados; un caso vacío y uno con datos; estado anulado/cancelado; agrupaciones y totales esperados por moneda/unidad; acceso ajeno. Comparar PDF/Excel cuando ambos existan. No hay ejecución nueva de este reporte en esta actualización.

### HTB-COM-014 — Valorización por Categoría

**Finalidad declarada:** Valorización total de las compras realizadas agrupadas por categorías.

**Entrada y salida:** elegir el reporte en su página, completar los filtros admitidos en el contrato y descargar el formato declarado a continuación. La selección de una entidad es obligatoria sólo en los documentos que la exigen.

| Formato | Ruta                                  | Método / URI                                   | Responsable                                                                                                                         | Middleware registrados                       |
| ------- | ------------------------------------- | ---------------------------------------------- | ----------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------- |
| PDF     | `admin.compras.reportes.valorizacion` | GET\|HEAD /admin/compras/reportes/valorizacion | [App\Http\Controllers\Compras\ReporteCompraController@valorizacion](../../app/Http/Controllers/Compras/ReporteCompraController.php) | web, Illuminate\Auth\Middleware\Authenticate |

**Datos, filtros y cálculo específicos:** [ObtenerValorizacionPorCategoriaQuery](../../app/Repository/Queries/Compras/Reportes/ObtenerValorizacionPorCategoriaQuery.php). [Firmas, entradas y expresiones de filtrado/agregación de estas fuentes](contratos.md). Revisar la fecha usada y las agrupaciones; el nombre del reporte no demuestra fórmula financiera ni rotación contable.

**Permisos:** validar autorización de pantalla y descarga directa. El middleware registrado no acredita por sí solo el permiso de negocio; para los tres financieros se implementó autorización específica/general en ruta, página y job; consultar la evidencia de las prioridades altas.

**Aceptación pendiente:** comprobar filtros soportados y no soportados; un caso vacío y uno con datos; estado anulado/cancelado; agrupaciones y totales esperados por moneda/unidad; acceso ajeno. Comparar PDF/Excel cuando ambos existan. No hay ejecución nueva de este reporte en esta actualización.

### HTB-COM-007 — Rotación de Compras

**Finalidad declarada:** Cálculo del índice de rotación de las compras realizadas en un periodo de tiempo.

**Entrada y salida:** elegir el reporte en su página, completar los filtros admitidos en el contrato y descargar el formato declarado a continuación. La selección de una entidad es obligatoria sólo en los documentos que la exigen.

| Formato | Ruta                              | Método / URI                               | Responsable                                                                                                                     | Middleware registrados                       |
| ------- | --------------------------------- | ------------------------------------------ | ------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------- |
| PDF     | `admin.compras.reportes.rotacion` | GET\|HEAD /admin/compras/reportes/rotacion | [App\Http\Controllers\Compras\ReporteCompraController@rotacion](../../app/Http/Controllers/Compras/ReporteCompraController.php) | web, Illuminate\Auth\Middleware\Authenticate |

**Datos, filtros y cálculo específicos:** [ObtenerRotacionComprasQuery](../../app/Repository/Queries/Compras/Reportes/ObtenerRotacionComprasQuery.php). [Firmas, entradas y expresiones de filtrado/agregación de estas fuentes](contratos.md). Revisar la fecha usada y las agrupaciones; el nombre del reporte no demuestra fórmula financiera ni rotación contable.

**Permisos:** validar autorización de pantalla y descarga directa. El middleware registrado no acredita por sí solo el permiso de negocio; para los tres financieros se implementó autorización específica/general en ruta, página y job; consultar la evidencia de las prioridades altas.

**Aceptación pendiente:** comprobar filtros soportados y no soportados; un caso vacío y uno con datos; estado anulado/cancelado; agrupaciones y totales esperados por moneda/unidad; acceso ajeno. Comparar PDF/Excel cuando ambos existan. No hay ejecución nueva de este reporte en esta actualización.

### HTB-COM-008 — Lead Time Proveedores

**Finalidad declarada:** Lead time o tiempo promedio de entrega por cada proveedor.

**Entrada y salida:** elegir el reporte en su página, completar los filtros admitidos en el contrato y descargar el formato declarado a continuación. La selección de una entidad es obligatoria sólo en los documentos que la exigen.

| Formato | Ruta                                     | Método / URI                                      | Responsable                                                                                                                           | Middleware registrados                       |
| ------- | ---------------------------------------- | ------------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------- |
| PDF     | `admin.compras.reportes.tiempos-entrega` | GET\|HEAD /admin/compras/reportes/tiempos-entrega | [App\Http\Controllers\Compras\ReporteCompraController@tiemposEntrega](../../app/Http/Controllers/Compras/ReporteCompraController.php) | web, Illuminate\Auth\Middleware\Authenticate |

**Datos, filtros y cálculo específicos:** [ObtenerTiemposEntregaQuery](../../app/Repository/Queries/Compras/Reportes/ObtenerTiemposEntregaQuery.php). [Firmas, entradas y expresiones de filtrado/agregación de estas fuentes](contratos.md). Revisar la fecha usada y las agrupaciones; el nombre del reporte no demuestra fórmula financiera ni rotación contable.

**Permisos:** validar autorización de pantalla y descarga directa. El middleware registrado no acredita por sí solo el permiso de negocio; para los tres financieros se implementó autorización específica/general en ruta, página y job; consultar la evidencia de las prioridades altas.

**Aceptación pendiente:** comprobar filtros soportados y no soportados; un caso vacío y uno con datos; estado anulado/cancelado; agrupaciones y totales esperados por moneda/unidad; acceso ajeno. Comparar PDF/Excel cuando ambos existan. No hay ejecución nueva de este reporte en esta actualización.

### HTB-COM-015 — Ranking Proveedores

**Finalidad declarada:** Evaluación y ranking de proveedores basado en volumen de compra e incidencias.

**Entrada y salida:** elegir el reporte en su página, completar los filtros admitidos en el contrato y descargar el formato declarado a continuación. La selección de una entidad es obligatoria sólo en los documentos que la exigen.

| Formato | Ruta                                         | Método / URI                                          | Responsable                                                                                                                               | Middleware registrados                       |
| ------- | -------------------------------------------- | ----------------------------------------------------- | ----------------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------- |
| PDF     | `admin.compras.reportes.ranking-proveedores` | GET\|HEAD /admin/compras/reportes/ranking-proveedores | [App\Http\Controllers\Compras\ReporteCompraController@rankingProveedores](../../app/Http/Controllers/Compras/ReporteCompraController.php) | web, Illuminate\Auth\Middleware\Authenticate |

**Datos, filtros y cálculo específicos:** [ObtenerRankingProveedoresQuery](../../app/Repository/Queries/Compras/Reportes/ObtenerRankingProveedoresQuery.php). [Firmas, entradas y expresiones de filtrado/agregación de estas fuentes](contratos.md). Revisar la fecha usada y las agrupaciones; el nombre del reporte no demuestra fórmula financiera ni rotación contable.

**Permisos:** validar autorización de pantalla y descarga directa. El middleware registrado no acredita por sí solo el permiso de negocio; para los tres financieros se implementó autorización específica/general en ruta, página y job; consultar la evidencia de las prioridades altas.

**Aceptación pendiente:** comprobar filtros soportados y no soportados; un caso vacío y uno con datos; estado anulado/cancelado; agrupaciones y totales esperados por moneda/unidad; acceso ajeno. Comparar PDF/Excel cuando ambos existan. No hay ejecución nueva de este reporte en esta actualización.

### HTB-COM-016 — Devoluciones y Reclamos

**Finalidad declarada:** Reporte detallado de devoluciones y reclamos a proveedores.

**Entrada y salida:** elegir el reporte en su página, completar los filtros admitidos en el contrato y descargar el formato declarado a continuación. La selección de una entidad es obligatoria sólo en los documentos que la exigen.

| Formato | Ruta                                  | Método / URI                                   | Responsable                                                                                                                         | Middleware registrados                       |
| ------- | ------------------------------------- | ---------------------------------------------- | ----------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------- |
| PDF     | `admin.compras.reportes.devoluciones` | GET\|HEAD /admin/compras/reportes/devoluciones | [App\Http\Controllers\Compras\ReporteCompraController@devoluciones](../../app/Http/Controllers/Compras/ReporteCompraController.php) | web, Illuminate\Auth\Middleware\Authenticate |

**Datos, filtros y cálculo específicos:** [ObtenerDevolucionesPorProveedorQuery](../../app/Repository/Queries/Compras/Reportes/ObtenerDevolucionesPorProveedorQuery.php). [Firmas, entradas y expresiones de filtrado/agregación de estas fuentes](contratos.md). Revisar la fecha usada y las agrupaciones; el nombre del reporte no demuestra fórmula financiera ni rotación contable.

**Permisos:** validar autorización de pantalla y descarga directa. El middleware registrado no acredita por sí solo el permiso de negocio; para los tres financieros se implementó autorización específica/general en ruta, página y job; consultar la evidencia de las prioridades altas.

**Aceptación pendiente:** comprobar filtros soportados y no soportados; un caso vacío y uno con datos; estado anulado/cancelado; agrupaciones y totales esperados por moneda/unidad; acceso ajeno. Comparar PDF/Excel cuando ambos existan. No hay ejecución nueva de este reporte en esta actualización.

## Inventario

### HTB-INV-001 — Inventario de Productos

**Finalidad declarada:** Filtra y descarga el stock disponible actual de tus almacenes.

**Entrada y salida:** elegir el reporte en su página, completar los filtros admitidos en el contrato y descargar el formato declarado a continuación. La selección de una entidad es obligatoria sólo en los documentos que la exigen.

| Formato | Ruta                                             | Método / URI                                              | Responsable                                                                                                                                                | Middleware registrados                       |
| ------- | ------------------------------------------------ | --------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------- |
| PDF     | `admin.inventario.reportes.stock-producto.pdf`   | GET\|HEAD /admin/inventario/reportes/stock-producto/pdf   | [App\Http\Controllers\Inventario\ReporteInventarioController@stockPorProductoPdf](../../app/Http/Controllers/Inventario/ReporteInventarioController.php)   | web, Illuminate\Auth\Middleware\Authenticate |
| EXCEL   | `admin.inventario.reportes.stock-producto.excel` | GET\|HEAD /admin/inventario/reportes/stock-producto/excel | [App\Http\Controllers\Inventario\ReporteInventarioController@stockPorProductoExcel](../../app/Http/Controllers/Inventario/ReporteInventarioController.php) | web, Illuminate\Auth\Middleware\Authenticate |

**Datos, filtros y cálculo específicos:** [ObtenerStockPorProducto](../../app/Repository/Queries/Inventario/Stock/ObtenerStockPorProducto.php). [Firmas, entradas y expresiones de filtrado/agregación de estas fuentes](contratos.md). Revisar la fecha usada y las agrupaciones; el nombre del reporte no demuestra fórmula financiera ni rotación contable.

**Permisos:** validar autorización de pantalla y descarga directa. El middleware registrado no acredita por sí solo el permiso de negocio; para los tres financieros se implementó autorización específica/general en ruta, página y job; consultar la evidencia de las prioridades altas.

**Aceptación pendiente:** comprobar filtros soportados y no soportados; un caso vacío y uno con datos; estado anulado/cancelado; agrupaciones y totales esperados por moneda/unidad; acceso ajeno. Comparar PDF/Excel cuando ambos existan. No hay ejecución nueva de este reporte en esta actualización.

### HTB-INV-002 — Movimientos de Inventario

**Finalidad declarada:** Historial de todos los movimientos de entradas, salidas, traslados y devoluciones.

**Entrada y salida:** elegir el reporte en su página, completar los filtros admitidos en el contrato y descargar el formato declarado a continuación. La selección de una entidad es obligatoria sólo en los documentos que la exigen.

| Formato | Ruta                                          | Método / URI                                           | Responsable                                                                                                                                           | Middleware registrados                       |
| ------- | --------------------------------------------- | ------------------------------------------------------ | ----------------------------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------- |
| PDF     | `admin.inventario.reportes.movimientos.pdf`   | GET\|HEAD /admin/inventario/reportes/movimientos/pdf   | [App\Http\Controllers\Inventario\ReporteInventarioController@movimientosPdf](../../app/Http/Controllers/Inventario/ReporteInventarioController.php)   | web, Illuminate\Auth\Middleware\Authenticate |
| EXCEL   | `admin.inventario.reportes.movimientos.excel` | GET\|HEAD /admin/inventario/reportes/movimientos/excel | [App\Http\Controllers\Inventario\ReporteInventarioController@movimientosExcel](../../app/Http/Controllers/Inventario/ReporteInventarioController.php) | web, Illuminate\Auth\Middleware\Authenticate |

**Datos, filtros y cálculo específicos:** [ObtenerMovimientosInventario](../../app/Repository/Queries/Inventario/Stock/ObtenerMovimientosInventario.php). [Firmas, entradas y expresiones de filtrado/agregación de estas fuentes](contratos.md). Revisar la fecha usada y las agrupaciones; el nombre del reporte no demuestra fórmula financiera ni rotación contable.

**Permisos:** validar autorización de pantalla y descarga directa. El middleware registrado no acredita por sí solo el permiso de negocio; para los tres financieros se implementó autorización específica/general en ruta, página y job; consultar la evidencia de las prioridades altas.

**Aceptación pendiente:** comprobar filtros soportados y no soportados; un caso vacío y uno con datos; estado anulado/cancelado; agrupaciones y totales esperados por moneda/unidad; acceso ajeno. Comparar PDF/Excel cuando ambos existan. No hay ejecución nueva de este reporte en esta actualización.

### HTB-INV-012 — Productos Vencidos

**Finalidad declarada:** Descarga la lista de lotes cuya fecha de vencimiento ya expiró.

**Entrada y salida:** elegir el reporte en su página, completar los filtros admitidos en el contrato y descargar el formato declarado a continuación. La selección de una entidad es obligatoria sólo en los documentos que la exigen.

| Formato | Ruta                                       | Método / URI                                        | Responsable                                                                                                                                        | Middleware registrados                       |
| ------- | ------------------------------------------ | --------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------- |
| PDF     | `admin.inventario.reportes.vencidos.pdf`   | GET\|HEAD /admin/inventario/reportes/vencidos/pdf   | [App\Http\Controllers\Inventario\ReporteInventarioController@vencidosPdf](../../app/Http/Controllers/Inventario/ReporteInventarioController.php)   | web, Illuminate\Auth\Middleware\Authenticate |
| EXCEL   | `admin.inventario.reportes.vencidos.excel` | GET\|HEAD /admin/inventario/reportes/vencidos/excel | [App\Http\Controllers\Inventario\ReporteInventarioController@vencidosExcel](../../app/Http/Controllers/Inventario/ReporteInventarioController.php) | web, Illuminate\Auth\Middleware\Authenticate |

**Datos, filtros y cálculo específicos:** [ObtenerLotesVencidos](../../app/Repository/Queries/Inventario/Alertas/ObtenerLotesVencidos.php). [Firmas, entradas y expresiones de filtrado/agregación de estas fuentes](contratos.md). Revisar la fecha usada y las agrupaciones; el nombre del reporte no demuestra fórmula financiera ni rotación contable.

**Permisos:** validar autorización de pantalla y descarga directa. El middleware registrado no acredita por sí solo el permiso de negocio; para los tres financieros se implementó autorización específica/general en ruta, página y job; consultar la evidencia de las prioridades altas.

**Aceptación pendiente:** comprobar filtros soportados y no soportados; un caso vacío y uno con datos; estado anulado/cancelado; agrupaciones y totales esperados por moneda/unidad; acceso ajeno. Comparar PDF/Excel cuando ambos existan. No hay ejecución nueva de este reporte en esta actualización.

### HTB-INV-005 — Próximos Vencimientos

**Finalidad declarada:** Filtra los productos que expiran en los siguientes días.

**Entrada y salida:** elegir el reporte en su página, completar los filtros admitidos en el contrato y descargar el formato declarado a continuación. La selección de una entidad es obligatoria sólo en los documentos que la exigen.

| Formato | Ruta                                              | Método / URI                                               | Responsable                                                                                                                                              | Middleware registrados                       |
| ------- | ------------------------------------------------- | ---------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------- |
| PDF     | `admin.inventario.reportes.proximos-vencer.pdf`   | GET\|HEAD /admin/inventario/reportes/proximos-vencer/pdf   | [App\Http\Controllers\Inventario\ReporteInventarioController@proximosVencerPdf](../../app/Http/Controllers/Inventario/ReporteInventarioController.php)   | web, Illuminate\Auth\Middleware\Authenticate |
| EXCEL   | `admin.inventario.reportes.proximos-vencer.excel` | GET\|HEAD /admin/inventario/reportes/proximos-vencer/excel | [App\Http\Controllers\Inventario\ReporteInventarioController@proximosVencerExcel](../../app/Http/Controllers/Inventario/ReporteInventarioController.php) | web, Illuminate\Auth\Middleware\Authenticate |

**Datos, filtros y cálculo específicos:** [ObtenerLotesProximosVencer](../../app/Repository/Queries/Inventario/Alertas/ObtenerLotesProximosVencer.php). [Firmas, entradas y expresiones de filtrado/agregación de estas fuentes](contratos.md). Revisar la fecha usada y las agrupaciones; el nombre del reporte no demuestra fórmula financiera ni rotación contable.

**Permisos:** validar autorización de pantalla y descarga directa. El middleware registrado no acredita por sí solo el permiso de negocio; para los tres financieros se implementó autorización específica/general en ruta, página y job; consultar la evidencia de las prioridades altas.

**Aceptación pendiente:** comprobar filtros soportados y no soportados; un caso vacío y uno con datos; estado anulado/cancelado; agrupaciones y totales esperados por moneda/unidad; acceso ajeno. Comparar PDF/Excel cuando ambos existan. No hay ejecución nueva de este reporte en esta actualización.

### HTB-INV-004 — Productos en Cuarentena

**Finalidad declarada:** Descarga la lista de lotes retenidos por calidad en bodega.

**Entrada y salida:** elegir el reporte en su página, completar los filtros admitidos en el contrato y descargar el formato declarado a continuación. La selección de una entidad es obligatoria sólo en los documentos que la exigen.

| Formato | Ruta                                         | Método / URI                                          | Responsable                                                                                                                                          | Middleware registrados                       |
| ------- | -------------------------------------------- | ----------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------- |
| PDF     | `admin.inventario.reportes.cuarentena.pdf`   | GET\|HEAD /admin/inventario/reportes/cuarentena/pdf   | [App\Http\Controllers\Inventario\ReporteInventarioController@cuarentenaPdf](../../app/Http/Controllers/Inventario/ReporteInventarioController.php)   | web, Illuminate\Auth\Middleware\Authenticate |
| EXCEL   | `admin.inventario.reportes.cuarentena.excel` | GET\|HEAD /admin/inventario/reportes/cuarentena/excel | [App\Http\Controllers\Inventario\ReporteInventarioController@cuarentenaExcel](../../app/Http/Controllers/Inventario/ReporteInventarioController.php) | web, Illuminate\Auth\Middleware\Authenticate |

**Datos, filtros y cálculo específicos:** [ObtenerLotesCuarentena](../../app/Repository/Queries/Inventario/Alertas/ObtenerLotesCuarentena.php). [Firmas, entradas y expresiones de filtrado/agregación de estas fuentes](contratos.md). Revisar la fecha usada y las agrupaciones; el nombre del reporte no demuestra fórmula financiera ni rotación contable.

**Permisos:** validar autorización de pantalla y descarga directa. El middleware registrado no acredita por sí solo el permiso de negocio; para los tres financieros se implementó autorización específica/general en ruta, página y job; consultar la evidencia de las prioridades altas.

**Aceptación pendiente:** comprobar filtros soportados y no soportados; un caso vacío y uno con datos; estado anulado/cancelado; agrupaciones y totales esperados por moneda/unidad; acceso ajeno. Comparar PDF/Excel cuando ambos existan. No hay ejecución nueva de este reporte en esta actualización.

### HTB-INV-007 — Valorización de Almacén

**Finalidad declarada:** Genera el costo acumulado de todo el stock activo en Córdobas.

**Entrada y salida:** elegir el reporte en su página, completar los filtros admitidos en el contrato y descargar el formato declarado a continuación. La selección de una entidad es obligatoria sólo en los documentos que la exigen.

| Formato | Ruta                                           | Método / URI                                            | Responsable                                                                                                                                            | Middleware registrados                       |
| ------- | ---------------------------------------------- | ------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------ | -------------------------------------------- |
| PDF     | `admin.inventario.reportes.valorizacion.pdf`   | GET\|HEAD /admin/inventario/reportes/valorizacion/pdf   | [App\Http\Controllers\Inventario\ReporteInventarioController@valorizacionPdf](../../app/Http/Controllers/Inventario/ReporteInventarioController.php)   | web, Illuminate\Auth\Middleware\Authenticate |
| EXCEL   | `admin.inventario.reportes.valorizacion.excel` | GET\|HEAD /admin/inventario/reportes/valorizacion/excel | [App\Http\Controllers\Inventario\ReporteInventarioController@valorizacionExcel](../../app/Http/Controllers/Inventario/ReporteInventarioController.php) | web, Illuminate\Auth\Middleware\Authenticate |

**Datos, filtros y cálculo específicos:** [ObtenerValorizacionInventario](../../app/Repository/Queries/Inventario/Stock/ObtenerValorizacionInventario.php). [Firmas, entradas y expresiones de filtrado/agregación de estas fuentes](contratos.md). Revisar la fecha usada y las agrupaciones; el nombre del reporte no demuestra fórmula financiera ni rotación contable.

**Permisos:** validar autorización de pantalla y descarga directa. El middleware registrado no acredita por sí solo el permiso de negocio; para los tres financieros se implementó autorización específica/general en ruta, página y job; consultar la evidencia de las prioridades altas.

**Aceptación pendiente:** comprobar filtros soportados y no soportados; un caso vacío y uno con datos; estado anulado/cancelado; agrupaciones y totales esperados por moneda/unidad; acceso ajeno. Comparar PDF/Excel cuando ambos existan. No hay ejecución nueva de este reporte en esta actualización.

### HTB-INV-008 — Rotación de Inventario

**Finalidad declarada:** Analiza el movimiento promedio mensual de tus artículos.

**Entrada y salida:** elegir el reporte en su página, completar los filtros admitidos en el contrato y descargar el formato declarado a continuación. La selección de una entidad es obligatoria sólo en los documentos que la exigen.

| Formato | Ruta                                       | Método / URI                                        | Responsable                                                                                                                                        | Middleware registrados                       |
| ------- | ------------------------------------------ | --------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------- |
| PDF     | `admin.inventario.reportes.rotacion.pdf`   | GET\|HEAD /admin/inventario/reportes/rotacion/pdf   | [App\Http\Controllers\Inventario\ReporteInventarioController@rotacionPdf](../../app/Http/Controllers/Inventario/ReporteInventarioController.php)   | web, Illuminate\Auth\Middleware\Authenticate |
| EXCEL   | `admin.inventario.reportes.rotacion.excel` | GET\|HEAD /admin/inventario/reportes/rotacion/excel | [App\Http\Controllers\Inventario\ReporteInventarioController@rotacionExcel](../../app/Http/Controllers/Inventario/ReporteInventarioController.php) | web, Illuminate\Auth\Middleware\Authenticate |

**Datos, filtros y cálculo específicos:** [ObtenerRotacionInventario](../../app/Repository/Queries/Inventario/Gestion/ObtenerRotacionInventario.php). [Firmas, entradas y expresiones de filtrado/agregación de estas fuentes](contratos.md). Revisar la fecha usada y las agrupaciones; el nombre del reporte no demuestra fórmula financiera ni rotación contable.

**Permisos:** validar autorización de pantalla y descarga directa. El middleware registrado no acredita por sí solo el permiso de negocio; para los tres financieros se implementó autorización específica/general en ruta, página y job; consultar la evidencia de las prioridades altas.

**Aceptación pendiente:** comprobar filtros soportados y no soportados; un caso vacío y uno con datos; estado anulado/cancelado; agrupaciones y totales esperados por moneda/unidad; acceso ajeno. Comparar PDF/Excel cuando ambos existan. No hay ejecución nueva de este reporte en esta actualización.

### HTB-INV-006 — Mermas y Pérdidas

**Finalidad declarada:** Filtra los productos desechados o perdidos en un rango de fechas.

**Entrada y salida:** elegir el reporte en su página, completar los filtros admitidos en el contrato y descargar el formato declarado a continuación. La selección de una entidad es obligatoria sólo en los documentos que la exigen.

| Formato | Ruta                                     | Método / URI                                      | Responsable                                                                                                                                      | Middleware registrados                       |
| ------- | ---------------------------------------- | ------------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------ | -------------------------------------------- |
| PDF     | `admin.inventario.reportes.mermas.pdf`   | GET\|HEAD /admin/inventario/reportes/mermas/pdf   | [App\Http\Controllers\Inventario\ReporteInventarioController@mermasPdf](../../app/Http/Controllers/Inventario/ReporteInventarioController.php)   | web, Illuminate\Auth\Middleware\Authenticate |
| EXCEL   | `admin.inventario.reportes.mermas.excel` | GET\|HEAD /admin/inventario/reportes/mermas/excel | [App\Http\Controllers\Inventario\ReporteInventarioController@mermasExcel](../../app/Http/Controllers/Inventario/ReporteInventarioController.php) | web, Illuminate\Auth\Middleware\Authenticate |

**Datos, filtros y cálculo específicos:** [ObtenerLotesMerma](../../app/Repository/Queries/Inventario/Mermas/ObtenerLotesMerma.php). [Firmas, entradas y expresiones de filtrado/agregación de estas fuentes](contratos.md). Revisar la fecha usada y las agrupaciones; el nombre del reporte no demuestra fórmula financiera ni rotación contable.

**Permisos:** validar autorización de pantalla y descarga directa. El middleware registrado no acredita por sí solo el permiso de negocio; para los tres financieros se implementó autorización específica/general en ruta, página y job; consultar la evidencia de las prioridades altas.

**Aceptación pendiente:** comprobar filtros soportados y no soportados; un caso vacío y uno con datos; estado anulado/cancelado; agrupaciones y totales esperados por moneda/unidad; acceso ajeno. Comparar PDF/Excel cuando ambos existan. No hay ejecución nueva de este reporte en esta actualización.

### HTB-INV-009 — Stock Mínimo y Punto de Pedido

**Finalidad declarada:** Visualiza qué productos se encuentran bajo los límites mínimos operativos.

**Entrada y salida:** elegir el reporte en su página, completar los filtros admitidos en el contrato y descargar el formato declarado a continuación. La selección de una entidad es obligatoria sólo en los documentos que la exigen.

| Formato | Ruta                                           | Método / URI                                            | Responsable                                                                                                                                           | Middleware registrados                       |
| ------- | ---------------------------------------------- | ------------------------------------------------------- | ----------------------------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------- |
| PDF     | `admin.inventario.reportes.stock-minimo.pdf`   | GET\|HEAD /admin/inventario/reportes/stock-minimo/pdf   | [App\Http\Controllers\Inventario\ReporteInventarioController@stockMinimoPdf](../../app/Http/Controllers/Inventario/ReporteInventarioController.php)   | web, Illuminate\Auth\Middleware\Authenticate |
| EXCEL   | `admin.inventario.reportes.stock-minimo.excel` | GET\|HEAD /admin/inventario/reportes/stock-minimo/excel | [App\Http\Controllers\Inventario\ReporteInventarioController@stockMinimoExcel](../../app/Http/Controllers/Inventario/ReporteInventarioController.php) | web, Illuminate\Auth\Middleware\Authenticate |

**Datos, filtros y cálculo específicos:** [ObtenerStockMinimo](../../app/Repository/Queries/Inventario/Stock/ObtenerStockMinimo.php). [Firmas, entradas y expresiones de filtrado/agregación de estas fuentes](contratos.md). Revisar la fecha usada y las agrupaciones; el nombre del reporte no demuestra fórmula financiera ni rotación contable.

**Permisos:** validar autorización de pantalla y descarga directa. El middleware registrado no acredita por sí solo el permiso de negocio; para los tres financieros se implementó autorización específica/general en ruta, página y job; consultar la evidencia de las prioridades altas.

**Aceptación pendiente:** comprobar filtros soportados y no soportados; un caso vacío y uno con datos; estado anulado/cancelado; agrupaciones y totales esperados por moneda/unidad; acceso ajeno. Comparar PDF/Excel cuando ambos existan. No hay ejecución nueva de este reporte en esta actualización.

### HTB-INV-010 — Ajustes de Inventario

**Finalidad declarada:** Historial completo de ajustes de stock, pérdidas o diferencias.

**Entrada y salida:** elegir el reporte en su página, completar los filtros admitidos en el contrato y descargar el formato declarado a continuación. La selección de una entidad es obligatoria sólo en los documentos que la exigen.

| Formato | Ruta                                      | Método / URI                                       | Responsable                                                                                                                                       | Middleware registrados                       |
| ------- | ----------------------------------------- | -------------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------- |
| PDF     | `admin.inventario.reportes.ajustes.pdf`   | GET\|HEAD /admin/inventario/reportes/ajustes/pdf   | [App\Http\Controllers\Inventario\ReporteInventarioController@ajustesPdf](../../app/Http/Controllers/Inventario/ReporteInventarioController.php)   | web, Illuminate\Auth\Middleware\Authenticate |
| EXCEL   | `admin.inventario.reportes.ajustes.excel` | GET\|HEAD /admin/inventario/reportes/ajustes/excel | [App\Http\Controllers\Inventario\ReporteInventarioController@ajustesExcel](../../app/Http/Controllers/Inventario/ReporteInventarioController.php) | web, Illuminate\Auth\Middleware\Authenticate |

**Datos, filtros y cálculo específicos:** [ObtenerAjustesInventario](../../app/Repository/Queries/Inventario/Stock/ObtenerAjustesInventario.php). [Firmas, entradas y expresiones de filtrado/agregación de estas fuentes](contratos.md). Revisar la fecha usada y las agrupaciones; el nombre del reporte no demuestra fórmula financiera ni rotación contable.

**Permisos:** validar autorización de pantalla y descarga directa. El middleware registrado no acredita por sí solo el permiso de negocio; para los tres financieros se implementó autorización específica/general en ruta, página y job; consultar la evidencia de las prioridades altas.

**Aceptación pendiente:** comprobar filtros soportados y no soportados; un caso vacío y uno con datos; estado anulado/cancelado; agrupaciones y totales esperados por moneda/unidad; acceso ajeno. Comparar PDF/Excel cuando ambos existan. No hay ejecución nueva de este reporte en esta actualización.

### HTB-INV-013 — Análisis de Costo de Ventas

**Finalidad declarada:** Comparativa entre compras de insumos y consumos del servicio de limpieza.

**Entrada y salida:** elegir el reporte en su página, completar los filtros admitidos en el contrato y descargar el formato declarado a continuación. La selección de una entidad es obligatoria sólo en los documentos que la exigen.

| Formato | Ruta                                           | Método / URI                                            | Responsable                                                                                                                                           | Middleware registrados                       |
| ------- | ---------------------------------------------- | ------------------------------------------------------- | ----------------------------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------- |
| PDF     | `admin.inventario.reportes.costo-ventas.pdf`   | GET\|HEAD /admin/inventario/reportes/costo-ventas/pdf   | [App\Http\Controllers\Inventario\ReporteInventarioController@costoVentasPdf](../../app/Http/Controllers/Inventario/ReporteInventarioController.php)   | web, Illuminate\Auth\Middleware\Authenticate |
| EXCEL   | `admin.inventario.reportes.costo-ventas.excel` | GET\|HEAD /admin/inventario/reportes/costo-ventas/excel | [App\Http\Controllers\Inventario\ReporteInventarioController@costoVentasExcel](../../app/Http/Controllers/Inventario/ReporteInventarioController.php) | web, Illuminate\Auth\Middleware\Authenticate |

**Datos, filtros y cálculo específicos:** [ObtenerAnalisisCostoVentas](../../app/Repository/Queries/Inventario/Stock/ObtenerAnalisisCostoVentas.php). [Firmas, entradas y expresiones de filtrado/agregación de estas fuentes](contratos.md). Revisar la fecha usada y las agrupaciones; el nombre del reporte no demuestra fórmula financiera ni rotación contable.

**Permisos:** validar autorización de pantalla y descarga directa. El middleware registrado no acredita por sí solo el permiso de negocio; para los tres financieros se implementó autorización específica/general en ruta, página y job; consultar la evidencia de las prioridades altas.

**Aceptación pendiente:** comprobar filtros soportados y no soportados; un caso vacío y uno con datos; estado anulado/cancelado; agrupaciones y totales esperados por moneda/unidad; acceso ajeno. Comparar PDF/Excel cuando ambos existan. No hay ejecución nueva de este reporte en esta actualización.

## Activos

### HTB-ACT-001 — Inventario General de Activos

**Finalidad declarada:** Reporte completo de todos los activos fijos registrados en el sistema, con filtros por estado.

**Entrada y salida:** elegir el reporte en su página, completar los filtros admitidos en el contrato y descargar el formato declarado a continuación. La selección de una entidad es obligatoria sólo en los documentos que la exigen.

| Formato | Ruta                                              | Método / URI                                               | Responsable                                                                                                                                   | Middleware registrados                       |
| ------- | ------------------------------------------------- | ---------------------------------------------------------- | --------------------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------- |
| PDF     | `admin.activos.reportes.inventario-general.pdf`   | GET\|HEAD /admin/activos/reportes/inventario-general/pdf   | [App\Http\Controllers\Activos\ReporteActivoController@inventarioGeneralPdf](../../app/Http/Controllers/Activos/ReporteActivoController.php)   | web, Illuminate\Auth\Middleware\Authenticate |
| EXCEL   | `admin.activos.reportes.inventario-general.excel` | GET\|HEAD /admin/activos/reportes/inventario-general/excel | [App\Http\Controllers\Activos\ReporteActivoController@inventarioGeneralExcel](../../app/Http/Controllers/Activos/ReporteActivoController.php) | web, Illuminate\Auth\Middleware\Authenticate |

**Datos, filtros y cálculo específicos:** [GenerarReporteInventarioGeneralActivosAction](../../app/Actions/Activos/Reportes/GenerarReporteInventarioGeneralActivosAction.php). [Firmas, entradas y expresiones de filtrado/agregación de estas fuentes](contratos.md). Revisar la fecha usada y las agrupaciones; el nombre del reporte no demuestra fórmula financiera ni rotación contable.

**Permisos:** validar autorización de pantalla y descarga directa. El middleware registrado no acredita por sí solo el permiso de negocio; para los tres financieros se implementó autorización específica/general en ruta, página y job; consultar la evidencia de las prioridades altas.

**Aceptación pendiente:** comprobar filtros soportados y no soportados; un caso vacío y uno con datos; estado anulado/cancelado; agrupaciones y totales esperados por moneda/unidad; acceso ajeno. Comparar PDF/Excel cuando ambos existan. No hay ejecución nueva de este reporte en esta actualización.

### HTB-ACT-005 — Activos por Ubicación

**Finalidad declarada:** Agrupa los activos según su asignación actual (habitaciones, áreas comunes, bodegas).

**Entrada y salida:** elegir el reporte en su página, completar los filtros admitidos en el contrato y descargar el formato declarado a continuación. La selección de una entidad es obligatoria sólo en los documentos que la exigen.

| Formato | Ruta                                       | Método / URI                                        | Responsable                                                                                                                            | Middleware registrados                       |
| ------- | ------------------------------------------ | --------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------- |
| PDF     | `admin.activos.reportes.por-ubicacion.pdf` | GET\|HEAD /admin/activos/reportes/por-ubicacion/pdf | [App\Http\Controllers\Activos\ReporteActivoController@porUbicacionPdf](../../app/Http/Controllers/Activos/ReporteActivoController.php) | web, Illuminate\Auth\Middleware\Authenticate |

**Datos, filtros y cálculo específicos:** [GenerarReporteActivosUbicacionAction](../../app/Actions/Activos/Reportes/GenerarReporteActivosUbicacionAction.php). [Firmas, entradas y expresiones de filtrado/agregación de estas fuentes](contratos.md). Revisar la fecha usada y las agrupaciones; el nombre del reporte no demuestra fórmula financiera ni rotación contable.

**Permisos:** validar autorización de pantalla y descarga directa. El middleware registrado no acredita por sí solo el permiso de negocio; para los tres financieros se implementó autorización específica/general en ruta, página y job; consultar la evidencia de las prioridades altas.

**Aceptación pendiente:** comprobar filtros soportados y no soportados; un caso vacío y uno con datos; estado anulado/cancelado; agrupaciones y totales esperados por moneda/unidad; acceso ajeno. Comparar PDF/Excel cuando ambos existan. No hay ejecución nueva de este reporte en esta actualización.

### HTB-ACT-013 — Hoja de Habitación o Espacio

**Finalidad declarada:** Genera el inventario de activos fijos asignados a una habitación o espacio en particular.

**Entrada y salida:** elegir el reporte en su página, completar los filtros admitidos en el contrato y descargar el formato declarado a continuación. La selección de una entidad es obligatoria sólo en los documentos que la exigen.

| Formato | Ruta                                         | Método / URI                                                      | Responsable                                                                                                                              | Middleware registrados                       |
| ------- | -------------------------------------------- | ----------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------- |
| PDF     | `admin.activos.reportes.hoja-habitacion.pdf` | GET\|HEAD /admin/activos/reportes/hoja-habitacion/{tipo}/{id}/pdf | [App\Http\Controllers\Activos\ReporteActivoController@hojaHabitacionPdf](../../app/Http/Controllers/Activos/ReporteActivoController.php) | web, Illuminate\Auth\Middleware\Authenticate |

**Datos, filtros y cálculo específicos:** [GenerarReporteActivosUbicacionAction](../../app/Actions/Activos/Reportes/GenerarReporteActivosUbicacionAction.php). [Firmas, entradas y expresiones de filtrado/agregación de estas fuentes](contratos.md). Revisar la fecha usada y las agrupaciones; el nombre del reporte no demuestra fórmula financiera ni rotación contable.

**Permisos:** validar autorización de pantalla y descarga directa. El middleware registrado no acredita por sí solo el permiso de negocio; para los tres financieros se implementó autorización específica/general en ruta, página y job; consultar la evidencia de las prioridades altas.

**Aceptación pendiente:** comprobar filtros soportados y no soportados; un caso vacío y uno con datos; estado anulado/cancelado; agrupaciones y totales esperados por moneda/unidad; acceso ajeno. Comparar PDF/Excel cuando ambos existan. No hay ejecución nueva de este reporte en esta actualización.

### HTB-ACT-015 — Activos por Espacio

**Finalidad declarada:** Lista todos los activos fijos asignados a cada espacio o área común (restaurante, salones, gimnasio, spa, etc.).

**Entrada y salida:** elegir el reporte en su página, completar los filtros admitidos en el contrato y descargar el formato declarado a continuación. La selección de una entidad es obligatoria sólo en los documentos que la exigen.

| Formato | Ruta                                       | Método / URI                                        | Responsable                                                                                                                            | Middleware registrados                       |
| ------- | ------------------------------------------ | --------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------- |
| PDF     | `admin.activos.reportes.por-ubicacion.pdf` | GET\|HEAD /admin/activos/reportes/por-ubicacion/pdf | [App\Http\Controllers\Activos\ReporteActivoController@porUbicacionPdf](../../app/Http/Controllers/Activos/ReporteActivoController.php) | web, Illuminate\Auth\Middleware\Authenticate |

**Datos, filtros y cálculo específicos:** [ReporteActivoController](../../app/Http/Controllers/Activos/ReporteActivoController.php). [Firmas, entradas y expresiones de filtrado/agregación de estas fuentes](contratos.md). Revisar la fecha usada y las agrupaciones; el nombre del reporte no demuestra fórmula financiera ni rotación contable.

**Permisos:** validar autorización de pantalla y descarga directa. El middleware registrado no acredita por sí solo el permiso de negocio; para los tres financieros se implementó autorización específica/general en ruta, página y job; consultar la evidencia de las prioridades altas.

**Aceptación pendiente:** comprobar filtros soportados y no soportados; un caso vacío y uno con datos; estado anulado/cancelado; agrupaciones y totales esperados por moneda/unidad; acceso ajeno. Comparar PDF/Excel cuando ambos existan. No hay ejecución nueva de este reporte en esta actualización.

### HTB-ACT-014 — Ficha de Espacio

**Finalidad declarada:** Genera la hoja de inventario detallada de un espacio específico con todos sus activos asignados y firmas de control.

**Entrada y salida:** elegir el reporte en su página, completar los filtros admitidos en el contrato y descargar el formato declarado a continuación. La selección de una entidad es obligatoria sólo en los documentos que la exigen.

| Formato | Ruta                                         | Método / URI                                                      | Responsable                                                                                                                              | Middleware registrados                       |
| ------- | -------------------------------------------- | ----------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------- |
| PDF     | `admin.activos.reportes.hoja-habitacion.pdf` | GET\|HEAD /admin/activos/reportes/hoja-habitacion/{tipo}/{id}/pdf | [App\Http\Controllers\Activos\ReporteActivoController@hojaHabitacionPdf](../../app/Http/Controllers/Activos/ReporteActivoController.php) | web, Illuminate\Auth\Middleware\Authenticate |

**Datos, filtros y cálculo específicos:** [ReporteActivoController](../../app/Http/Controllers/Activos/ReporteActivoController.php). [Firmas, entradas y expresiones de filtrado/agregación de estas fuentes](contratos.md). Revisar la fecha usada y las agrupaciones; el nombre del reporte no demuestra fórmula financiera ni rotación contable.

**Permisos:** validar autorización de pantalla y descarga directa. El middleware registrado no acredita por sí solo el permiso de negocio; para los tres financieros se implementó autorización específica/general en ruta, página y job; consultar la evidencia de las prioridades altas.

**Aceptación pendiente:** comprobar filtros soportados y no soportados; un caso vacío y uno con datos; estado anulado/cancelado; agrupaciones y totales esperados por moneda/unidad; acceso ajeno. Comparar PDF/Excel cuando ambos existan. No hay ejecución nueva de este reporte en esta actualización.

### HTB-ACT-007 — Activos en Mantenimiento

**Finalidad declarada:** Lista todos los activos que se encuentran actualmente en reparación o mantenimiento.

**Entrada y salida:** elegir el reporte en su página, completar los filtros admitidos en el contrato y descargar el formato declarado a continuación. La selección de una entidad es obligatoria sólo en los documentos que la exigen.

| Formato | Ruta                                          | Método / URI                                           | Responsable                                                                                                                               | Middleware registrados                       |
| ------- | --------------------------------------------- | ------------------------------------------------------ | ----------------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------- |
| PDF     | `admin.activos.reportes.en-mantenimiento.pdf` | GET\|HEAD /admin/activos/reportes/en-mantenimiento/pdf | [App\Http\Controllers\Activos\ReporteActivoController@enMantenimientoPdf](../../app/Http/Controllers/Activos/ReporteActivoController.php) | web, Illuminate\Auth\Middleware\Authenticate |

**Datos, filtros y cálculo específicos:** [GenerarReporteHistorialYMantenimientosAction](../../app/Actions/Activos/Reportes/GenerarReporteHistorialYMantenimientosAction.php). [Firmas, entradas y expresiones de filtrado/agregación de estas fuentes](contratos.md). Revisar la fecha usada y las agrupaciones; el nombre del reporte no demuestra fórmula financiera ni rotación contable.

**Permisos:** validar autorización de pantalla y descarga directa. El middleware registrado no acredita por sí solo el permiso de negocio; para los tres financieros se implementó autorización específica/general en ruta, página y job; consultar la evidencia de las prioridades altas.

**Aceptación pendiente:** comprobar filtros soportados y no soportados; un caso vacío y uno con datos; estado anulado/cancelado; agrupaciones y totales esperados por moneda/unidad; acceso ajeno. Comparar PDF/Excel cuando ambos existan. No hay ejecución nueva de este reporte en esta actualización.

### HTB-ACT-012 — Mantenimientos Vencidos

**Finalidad declarada:** Reporte de todos los mantenimientos cuya fecha programada ya pasó y siguen pendientes.

**Entrada y salida:** elegir el reporte en su página, completar los filtros admitidos en el contrato y descargar el formato declarado a continuación. La selección de una entidad es obligatoria sólo en los documentos que la exigen.

| Formato | Ruta                                                 | Método / URI                                                  | Responsable                                                                                                                                      | Middleware registrados                       |
| ------- | ---------------------------------------------------- | ------------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------ | -------------------------------------------- |
| PDF     | `admin.activos.reportes.mantenimientos-vencidos.pdf` | GET\|HEAD /admin/activos/reportes/mantenimientos-vencidos/pdf | [App\Http\Controllers\Activos\ReporteActivoController@mantenimientosVencidosPdf](../../app/Http/Controllers/Activos/ReporteActivoController.php) | web, Illuminate\Auth\Middleware\Authenticate |

**Datos, filtros y cálculo específicos:** [GenerarReporteHistorialYMantenimientosAction](../../app/Actions/Activos/Reportes/GenerarReporteHistorialYMantenimientosAction.php). [Firmas, entradas y expresiones de filtrado/agregación de estas fuentes](contratos.md). Revisar la fecha usada y las agrupaciones; el nombre del reporte no demuestra fórmula financiera ni rotación contable.

**Permisos:** validar autorización de pantalla y descarga directa. El middleware registrado no acredita por sí solo el permiso de negocio; para los tres financieros se implementó autorización específica/general en ruta, página y job; consultar la evidencia de las prioridades altas.

**Aceptación pendiente:** comprobar filtros soportados y no soportados; un caso vacío y uno con datos; estado anulado/cancelado; agrupaciones y totales esperados por moneda/unidad; acceso ajeno. Comparar PDF/Excel cuando ambos existan. No hay ejecución nueva de este reporte en esta actualización.

### HTB-ACT-008 — Garantías Próximas a Vencer

**Finalidad declarada:** Encuentra los activos cuyas garantías están a punto de vencer en los próximos días.

**Entrada y salida:** elegir el reporte en su página, completar los filtros admitidos en el contrato y descargar el formato declarado a continuación. La selección de una entidad es obligatoria sólo en los documentos que la exigen.

| Formato | Ruta                                            | Método / URI                                             | Responsable                                                                                                                                 | Middleware registrados                       |
| ------- | ----------------------------------------------- | -------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------- |
| PDF     | `admin.activos.reportes.garantias-proximas.pdf` | GET\|HEAD /admin/activos/reportes/garantias-proximas/pdf | [App\Http\Controllers\Activos\ReporteActivoController@garantiasProximasPdf](../../app/Http/Controllers/Activos/ReporteActivoController.php) | web, Illuminate\Auth\Middleware\Authenticate |

**Datos, filtros y cálculo específicos:** [GenerarReporteHistorialYMantenimientosAction](../../app/Actions/Activos/Reportes/GenerarReporteHistorialYMantenimientosAction.php). [Firmas, entradas y expresiones de filtrado/agregación de estas fuentes](contratos.md). Revisar la fecha usada y las agrupaciones; el nombre del reporte no demuestra fórmula financiera ni rotación contable.

**Permisos:** validar autorización de pantalla y descarga directa. El middleware registrado no acredita por sí solo el permiso de negocio; para los tres financieros se implementó autorización específica/general en ruta, página y job; consultar la evidencia de las prioridades altas.

**Aceptación pendiente:** comprobar filtros soportados y no soportados; un caso vacío y uno con datos; estado anulado/cancelado; agrupaciones y totales esperados por moneda/unidad; acceso ajeno. Comparar PDF/Excel cuando ambos existan. No hay ejecución nueva de este reporte en esta actualización.

### HTB-ACT-006 — Historial de Movimientos de un Activo

**Finalidad declarada:** Línea de tiempo completa de asignaciones, mantenimientos y bajas de un activo específico.

**Entrada y salida:** elegir el reporte en su página, completar los filtros admitidos en el contrato y descargar el formato declarado a continuación. La selección de una entidad es obligatoria sólo en los documentos que la exigen.

| Formato | Ruta                                               | Método / URI                                                | Responsable                                                                                                                                    | Middleware registrados                       |
| ------- | -------------------------------------------------- | ----------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------- |
| PDF     | `admin.activos.reportes.historial-movimientos.pdf` | GET\|HEAD /admin/activos/reportes/historial-movimientos/pdf | [App\Http\Controllers\Activos\ReporteActivoController@historialMovimientosPdf](../../app/Http/Controllers/Activos/ReporteActivoController.php) | web, Illuminate\Auth\Middleware\Authenticate |

**Datos, filtros y cálculo específicos:** [GenerarReporteHistorialYMantenimientosAction](../../app/Actions/Activos/Reportes/GenerarReporteHistorialYMantenimientosAction.php). [Firmas, entradas y expresiones de filtrado/agregación de estas fuentes](contratos.md). Revisar la fecha usada y las agrupaciones; el nombre del reporte no demuestra fórmula financiera ni rotación contable.

**Permisos:** validar autorización de pantalla y descarga directa. El middleware registrado no acredita por sí solo el permiso de negocio; para los tres financieros se implementó autorización específica/general en ruta, página y job; consultar la evidencia de las prioridades altas.

**Aceptación pendiente:** comprobar filtros soportados y no soportados; un caso vacío y uno con datos; estado anulado/cancelado; agrupaciones y totales esperados por moneda/unidad; acceso ajeno. Comparar PDF/Excel cuando ambos existan. No hay ejecución nueva de este reporte en esta actualización.

### HTB-ACT-009 — Activos Dados de Baja

**Finalidad declarada:** Listado histórico de todos los activos fijos que han sido dados de baja en el hotel.

**Entrada y salida:** elegir el reporte en su página, completar los filtros admitidos en el contrato y descargar el formato declarado a continuación. La selección de una entidad es obligatoria sólo en los documentos que la exigen.

| Formato | Ruta                                       | Método / URI                                        | Responsable                                                                                                                           | Middleware registrados                       |
| ------- | ------------------------------------------ | --------------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------- |
| PDF     | `admin.activos.reportes.dados-de-baja.pdf` | GET\|HEAD /admin/activos/reportes/dados-de-baja/pdf | [App\Http\Controllers\Activos\ReporteActivoController@dadosDeBajaPdf](../../app/Http/Controllers/Activos/ReporteActivoController.php) | web, Illuminate\Auth\Middleware\Authenticate |

**Datos, filtros y cálculo específicos:** [GenerarReporteHistorialYMantenimientosAction](../../app/Actions/Activos/Reportes/GenerarReporteHistorialYMantenimientosAction.php). [Firmas, entradas y expresiones de filtrado/agregación de estas fuentes](contratos.md). Revisar la fecha usada y las agrupaciones; el nombre del reporte no demuestra fórmula financiera ni rotación contable.

**Permisos:** validar autorización de pantalla y descarga directa. El middleware registrado no acredita por sí solo el permiso de negocio; para los tres financieros se implementó autorización específica/general en ruta, página y job; consultar la evidencia de las prioridades altas.

**Aceptación pendiente:** comprobar filtros soportados y no soportados; un caso vacío y uno con datos; estado anulado/cancelado; agrupaciones y totales esperados por moneda/unidad; acceso ajeno. Comparar PDF/Excel cuando ambos existan. No hay ejecución nueva de este reporte en esta actualización.

### HTB-ACT-010 — Activos Extraviados

**Finalidad declarada:** Reportes rápidos para localizar activos marcados como extraviados.

**Entrada y salida:** elegir el reporte en su página, completar los filtros admitidos en el contrato y descargar el formato declarado a continuación. La selección de una entidad es obligatoria sólo en los documentos que la exigen.

| Formato | Ruta                                     | Método / URI                                      | Responsable                                                                                                                           | Middleware registrados                       |
| ------- | ---------------------------------------- | ------------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------- |
| PDF     | `admin.activos.reportes.extraviados.pdf` | GET\|HEAD /admin/activos/reportes/extraviados/pdf | [App\Http\Controllers\Activos\ReporteActivoController@extraviadosPdf](../../app/Http/Controllers/Activos/ReporteActivoController.php) | web, Illuminate\Auth\Middleware\Authenticate |

**Datos, filtros y cálculo específicos:** [GenerarReporteHistorialYMantenimientosAction](../../app/Actions/Activos/Reportes/GenerarReporteHistorialYMantenimientosAction.php). [Firmas, entradas y expresiones de filtrado/agregación de estas fuentes](contratos.md). Revisar la fecha usada y las agrupaciones; el nombre del reporte no demuestra fórmula financiera ni rotación contable.

**Permisos:** validar autorización de pantalla y descarga directa. El middleware registrado no acredita por sí solo el permiso de negocio; para los tres financieros se implementó autorización específica/general en ruta, página y job; consultar la evidencia de las prioridades altas.

**Aceptación pendiente:** comprobar filtros soportados y no soportados; un caso vacío y uno con datos; estado anulado/cancelado; agrupaciones y totales esperados por moneda/unidad; acceso ajeno. Comparar PDF/Excel cuando ambos existan. No hay ejecución nueva de este reporte en esta actualización.

### HTB-ACT-011 — Activos Sin Asignar

**Finalidad declarada:** Reportes rápidos para localizar activos que no tienen ninguna asignación vigente.

**Entrada y salida:** elegir el reporte en su página, completar los filtros admitidos en el contrato y descargar el formato declarado a continuación. La selección de una entidad es obligatoria sólo en los documentos que la exigen.

| Formato | Ruta                                        | Método / URI                                         | Responsable                                                                                                                             | Middleware registrados                       |
| ------- | ------------------------------------------- | ---------------------------------------------------- | --------------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------- |
| PDF     | `admin.activos.reportes.sin-asignacion.pdf` | GET\|HEAD /admin/activos/reportes/sin-asignacion/pdf | [App\Http\Controllers\Activos\ReporteActivoController@sinAsignacionPdf](../../app/Http/Controllers/Activos/ReporteActivoController.php) | web, Illuminate\Auth\Middleware\Authenticate |

**Datos, filtros y cálculo específicos:** [GenerarReporteHistorialYMantenimientosAction](../../app/Actions/Activos/Reportes/GenerarReporteHistorialYMantenimientosAction.php). [Firmas, entradas y expresiones de filtrado/agregación de estas fuentes](contratos.md). Revisar la fecha usada y las agrupaciones; el nombre del reporte no demuestra fórmula financiera ni rotación contable.

**Permisos:** validar autorización de pantalla y descarga directa. El middleware registrado no acredita por sí solo el permiso de negocio; para los tres financieros se implementó autorización específica/general en ruta, página y job; consultar la evidencia de las prioridades altas.

**Aceptación pendiente:** comprobar filtros soportados y no soportados; un caso vacío y uno con datos; estado anulado/cancelado; agrupaciones y totales esperados por moneda/unidad; acceso ajeno. Comparar PDF/Excel cuando ambos existan. No hay ejecución nueva de este reporte en esta actualización.

## Limpieza

### HTB-LIM-001 — Reporte de Limpieza y Operación Hotelera

**Finalidad declarada:** Indicadores de tiempo promedio de limpieza, habitaciones pendientes o bloqueadas, consumo de amenities y productividad por colaborador/turno.

**Entrada y salida:** elegir el reporte en su página, completar los filtros admitidos en el contrato y descargar el formato declarado a continuación. La selección de una entidad es obligatoria sólo en los documentos que la exigen.

| Formato | Ruta                                                 | Método / URI                                                  | Responsable                                                                                                                                           | Middleware registrados                       |
| ------- | ---------------------------------------------------- | ------------------------------------------------------------- | ----------------------------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------- |
| PDF     | `admin.limpieza.reportes.operacion-hotelera.preview` | GET\|HEAD /admin/limpieza/reportes/operacion-hotelera/preview | [App\Http\Controllers\Limpieza\ReporteLimpiezaController@operacionHoteleraPreview](../../app/Http/Controllers/Limpieza/ReporteLimpiezaController.php) | web, Illuminate\Auth\Middleware\Authenticate |

**Datos, filtros y cálculo específicos:** [ObtenerReporteOperacionHoteleraQuery](../../app/Repository/Queries/Limpieza/Reportes/ObtenerReporteOperacionHoteleraQuery.php). [Firmas, entradas y expresiones de filtrado/agregación de estas fuentes](contratos.md). Revisar la fecha usada y las agrupaciones; el nombre del reporte no demuestra fórmula financiera ni rotación contable.

**Permisos:** validar autorización de pantalla y descarga directa. El middleware registrado no acredita por sí solo el permiso de negocio; para los tres financieros se implementó autorización específica/general en ruta, página y job; consultar la evidencia de las prioridades altas.

**Aceptación pendiente:** comprobar filtros soportados y no soportados; un caso vacío y uno con datos; estado anulado/cancelado; agrupaciones y totales esperados por moneda/unidad; acceso ajeno. Comparar PDF/Excel cuando ambos existan. No hay ejecución nueva de este reporte en esta actualización.

### HTB-LIM-002 — Tiempo Promedio de Limpieza

**Finalidad declarada:** Detalle de limpiezas finalizadas con duración por habitación o área y promedio del período.

**Entrada y salida:** elegir el reporte en su página, completar los filtros admitidos en el contrato y descargar el formato declarado a continuación. La selección de una entidad es obligatoria sólo en los documentos que la exigen.

| Formato | Ruta                                              | Método / URI                                               | Responsable                                                                                                                                        | Middleware registrados                       |
| ------- | ------------------------------------------------- | ---------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------- |
| PDF     | `admin.limpieza.reportes.tiempo-promedio.preview` | GET\|HEAD /admin/limpieza/reportes/tiempo-promedio/preview | [App\Http\Controllers\Limpieza\ReporteLimpiezaController@tiempoPromedioPreview](../../app/Http/Controllers/Limpieza/ReporteLimpiezaController.php) | web, Illuminate\Auth\Middleware\Authenticate |

**Datos, filtros y cálculo específicos:** [ObtenerReporteOperacionHoteleraQuery](../../app/Repository/Queries/Limpieza/Reportes/ObtenerReporteOperacionHoteleraQuery.php). [Firmas, entradas y expresiones de filtrado/agregación de estas fuentes](contratos.md). Revisar la fecha usada y las agrupaciones; el nombre del reporte no demuestra fórmula financiera ni rotación contable.

**Permisos:** validar autorización de pantalla y descarga directa. El middleware registrado no acredita por sí solo el permiso de negocio; para los tres financieros se implementó autorización específica/general en ruta, página y job; consultar la evidencia de las prioridades altas.

**Aceptación pendiente:** comprobar filtros soportados y no soportados; un caso vacío y uno con datos; estado anulado/cancelado; agrupaciones y totales esperados por moneda/unidad; acceso ajeno. Comparar PDF/Excel cuando ambos existan. No hay ejecución nueva de este reporte en esta actualización.

### HTB-LIM-003 — Habitaciones Pendientes y Bloqueadas

**Finalidad declarada:** Listado operativo de habitaciones pendientes, en proceso o bloqueadas por mantenimiento, limpieza, suciedad o inactividad.

**Entrada y salida:** elegir el reporte en su página, completar los filtros admitidos en el contrato y descargar el formato declarado a continuación. La selección de una entidad es obligatoria sólo en los documentos que la exigen.

| Formato | Ruta                                                    | Método / URI                                                     | Responsable                                                                                                                                              | Middleware registrados                       |
| ------- | ------------------------------------------------------- | ---------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------- |
| PDF     | `admin.limpieza.reportes.pendientes-bloqueadas.preview` | GET\|HEAD /admin/limpieza/reportes/pendientes-bloqueadas/preview | [App\Http\Controllers\Limpieza\ReporteLimpiezaController@pendientesBloqueadasPreview](../../app/Http/Controllers/Limpieza/ReporteLimpiezaController.php) | web, Illuminate\Auth\Middleware\Authenticate |

**Datos, filtros y cálculo específicos:** [ObtenerReporteOperacionHoteleraQuery](../../app/Repository/Queries/Limpieza/Reportes/ObtenerReporteOperacionHoteleraQuery.php). [Firmas, entradas y expresiones de filtrado/agregación de estas fuentes](contratos.md). Revisar la fecha usada y las agrupaciones; el nombre del reporte no demuestra fórmula financiera ni rotación contable.

**Permisos:** validar autorización de pantalla y descarga directa. El middleware registrado no acredita por sí solo el permiso de negocio; para los tres financieros se implementó autorización específica/general en ruta, página y job; consultar la evidencia de las prioridades altas.

**Aceptación pendiente:** comprobar filtros soportados y no soportados; un caso vacío y uno con datos; estado anulado/cancelado; agrupaciones y totales esperados por moneda/unidad; acceso ajeno. Comparar PDF/Excel cuando ambos existan. No hay ejecución nueva de este reporte en esta actualización.

### HTB-LIM-004 — Consumo de Amenities por Habitación

**Finalidad declarada:** Consumo registrado de amenities, insumos y sustituciones por habitación o área en el período.

**Entrada y salida:** elegir el reporte en su página, completar los filtros admitidos en el contrato y descargar el formato declarado a continuación. La selección de una entidad es obligatoria sólo en los documentos que la exigen.

| Formato | Ruta                                                   | Método / URI                                                    | Responsable                                                                                                                                             | Middleware registrados                       |
| ------- | ------------------------------------------------------ | --------------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------- |
| PDF     | `admin.limpieza.reportes.amenities-habitacion.preview` | GET\|HEAD /admin/limpieza/reportes/amenities-habitacion/preview | [App\Http\Controllers\Limpieza\ReporteLimpiezaController@amenitiesHabitacionPreview](../../app/Http/Controllers/Limpieza/ReporteLimpiezaController.php) | web, Illuminate\Auth\Middleware\Authenticate |

**Datos, filtros y cálculo específicos:** [ObtenerReporteOperacionHoteleraQuery](../../app/Repository/Queries/Limpieza/Reportes/ObtenerReporteOperacionHoteleraQuery.php). [Firmas, entradas y expresiones de filtrado/agregación de estas fuentes](contratos.md). Revisar la fecha usada y las agrupaciones; el nombre del reporte no demuestra fórmula financiera ni rotación contable.

**Permisos:** validar autorización de pantalla y descarga directa. El middleware registrado no acredita por sí solo el permiso de negocio; para los tres financieros se implementó autorización específica/general en ruta, página y job; consultar la evidencia de las prioridades altas.

**Aceptación pendiente:** comprobar filtros soportados y no soportados; un caso vacío y uno con datos; estado anulado/cancelado; agrupaciones y totales esperados por moneda/unidad; acceso ajeno. Comparar PDF/Excel cuando ambos existan. No hay ejecución nueva de este reporte en esta actualización.

### HTB-LIM-005 — Productividad por Colaborador y Turno

**Finalidad declarada:** Resumen de habitaciones asignadas, finalizadas y tiempo promedio por colaborador y turno.

**Entrada y salida:** elegir el reporte en su página, completar los filtros admitidos en el contrato y descargar el formato declarado a continuación. La selección de una entidad es obligatoria sólo en los documentos que la exigen.

| Formato | Ruta                                            | Método / URI                                             | Responsable                                                                                                                                       | Middleware registrados                       |
| ------- | ----------------------------------------------- | -------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------- |
| PDF     | `admin.limpieza.reportes.productividad.preview` | GET\|HEAD /admin/limpieza/reportes/productividad/preview | [App\Http\Controllers\Limpieza\ReporteLimpiezaController@productividadPreview](../../app/Http/Controllers/Limpieza/ReporteLimpiezaController.php) | web, Illuminate\Auth\Middleware\Authenticate |

**Datos, filtros y cálculo específicos:** [ObtenerReporteOperacionHoteleraQuery](../../app/Repository/Queries/Limpieza/Reportes/ObtenerReporteOperacionHoteleraQuery.php). [Firmas, entradas y expresiones de filtrado/agregación de estas fuentes](contratos.md). Revisar la fecha usada y las agrupaciones; el nombre del reporte no demuestra fórmula financiera ni rotación contable.

**Permisos:** validar autorización de pantalla y descarga directa. El middleware registrado no acredita por sí solo el permiso de negocio; para los tres financieros se implementó autorización específica/general en ruta, página y job; consultar la evidencia de las prioridades altas.

**Aceptación pendiente:** comprobar filtros soportados y no soportados; un caso vacío y uno con datos; estado anulado/cancelado; agrupaciones y totales esperados por moneda/unidad; acceso ajeno. Comparar PDF/Excel cuando ambos existan. No hay ejecución nueva de este reporte en esta actualización.

## Servicios

### HTB-SER-001 — Histórico de Precios de Servicios

**Finalidad declarada:** Historial completo de cambios de precios y tarifas para los servicios del hotel.

**Entrada y salida:** elegir el reporte en su página, completar los filtros admitidos en el contrato y descargar el formato declarado a continuación. La selección de una entidad es obligatoria sólo en los documentos que la exigen.

| Formato | Ruta                                               | Método / URI                                                | Responsable                                                                                                                                        | Middleware registrados                       |
| ------- | -------------------------------------------------- | ----------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------- |
| PDF     | `admin.servicios.reportes.historico-precios.pdf`   | GET\|HEAD /admin/servicios/reportes/historico-precios/pdf   | [App\Http\Controllers\Servicios\ServicioReportController@historicoPreciosPdf](../../app/Http/Controllers/Servicios/ServicioReportController.php)   | web, Illuminate\Auth\Middleware\Authenticate |
| EXCEL   | `admin.servicios.reportes.historico-precios.excel` | GET\|HEAD /admin/servicios/reportes/historico-precios/excel | [App\Http\Controllers\Servicios\ServicioReportController@historicoPreciosExcel](../../app/Http/Controllers/Servicios/ServicioReportController.php) | web, Illuminate\Auth\Middleware\Authenticate |

**Datos, filtros y cálculo específicos:** [ObtenerHistoricoServiciosPrecios](../../app/Repository/Queries/Servicios/ObtenerHistoricoServiciosPrecios.php). [Firmas, entradas y expresiones de filtrado/agregación de estas fuentes](contratos.md). Revisar la fecha usada y las agrupaciones; el nombre del reporte no demuestra fórmula financiera ni rotación contable.

**Permisos:** validar autorización de pantalla y descarga directa. El middleware registrado no acredita por sí solo el permiso de negocio; para los tres financieros se implementó autorización específica/general en ruta, página y job; consultar la evidencia de las prioridades altas.

**Aceptación pendiente:** comprobar filtros soportados y no soportados; un caso vacío y uno con datos; estado anulado/cancelado; agrupaciones y totales esperados por moneda/unidad; acceso ajeno. Comparar PDF/Excel cuando ambos existan. No hay ejecución nueva de este reporte en esta actualización.

**Filtros permitidos por el generador:** servicio_id, moneda_id, estado y categoria_id; otras claves no se trasladan como filtros del histórico. No es reporte de ingresos cobrados.

## Documentos y salidas adicionales

| Grupo                    | Salidas existentes y origen                                                                                                                 | Aceptación necesaria                                            |
| ------------------------ | ------------------------------------------------------------------------------------------------------------------------------------------- | --------------------------------------------------------------- |
| Compras individuales     | Solicitud, cotización, comparativa, OC, recepción, devolución y trazabilidad en GenerarReporteCompra                                        | Entidad válida/inexistente, estado y datos completos            |
| Activos y espacios       | Ficha de activo, ficha de mantenimiento y etiquetas, además de las fichas del catálogo                                                      | Selección de entidad, asignación y lectura de etiqueta          |
| Inventario               | Trazabilidad de lote y etiquetas; algunos códigos/alias no son entradas centrales independientes                                            | Origen/destino y cadena de movimientos completa                 |
| Fiscal, cuenta y reserva | Factura, constancia/recibo, voucher y documentos del portal                                                                                 | Propiedad, estado, moneda y distinción pago/factura             |
| Restaurante y cocina     | Comanda/reimpresión, reporte operativo y costos de cocina                                                                                   | Reimprimir no consume; costos no equivalen a facturación fiscal |
| BI                       | Tableros ejecutivos y de operación, ocupación, embudo, ingresos, promociones, estacionalidad y anomalías según consultas/widgets existentes | Período, fuente, estados y fórmula de cada indicador            |
| Exportaciones técnicas   | Auditoría de tesorería CSV, visor/temporales y otras descargas por rutas                                                                    | Permiso, conservación y datos personales                        |

## Fuentes de cálculo

En el anexo de contratos se identifican generadores, acciones y consultas con firmas, claves de entrada y expresiones de filtrado/cálculo del código. Se incluyen consultas fuera del catálogo; su presencia no agrega automáticamente una entrada comercial distinta. Para revisar un cálculo se sigue la dependencia desde el responsable de ruta y el generador correspondiente.

[Inventario completo de rutas, incluidas descargas fuera del catálogo](../auditoria/estados-y-rutas.md)

[Implementación de prioridades altas](../auditoria/implementacion-prioridades-altas-2026-12-02.md). Las rutas siguen existiendo; los controles y fórmulas financieros se actualizaron después del inventario inicial.
