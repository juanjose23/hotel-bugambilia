# Implementación de las cuatro prioridades altas

Fecha: **2 de diciembre de 2026**, America/Managua. Alcance: código y validación local aislada; la base operativa no se migró.

## RF-64: anulación, evento y nota de crédito

`AnularFacturaFiscal` bloquea la factura y sus folios, valida el estado y el motivo de diez caracteres, anula y despacha `FacturaFiscalAnulada` dentro de la misma transacción. El listener síncrono `EmitirNotaCreditoAlAnularFactura` llama a `EmitirNotaCreditoAnulacion`. Si falla cualquier paso, se revierten también la anulación y el folio.

La tabla `factura_notas_credito` conserva una nota única por factura. Incluye número interno `NC-<id de factura con diez posiciones>`, fecha, responsable, motivo, moneda, tasa e importes originales; snapshot de receptor, documento y líneas; y reversión de los componentes monetarios con signo opuesto. No se consume otro folio ni se reutiliza el anulado. La nota se puede descargar desde la ficha de factura con autorización `view` de su Policy.

Este registro revierte documentalmente los importes de la factura; no implementa un libro mayor de partida doble. La devolución de un pago se tramita por caja/pasarela y no ocurre por anular la factura. No se recalculan los importes originales con precios o tasas actuales. Los registros anulados antes de esta entrega no se modifican ni se completan automáticamente al migrar.

Fuentes: [anulación](../../app/Interactors/Facturacion/AnularFacturaFiscal.php), [emisión de nota](../../app/Interactors/Facturacion/EmitirNotaCreditoAnulacion.php), [preparación de reversión](../../app/BusinessLogic/Facturacion/PrepararReversionFactura.php), [evento](../../app/Events/Facturacion/FacturaFiscalAnulada.php), [listener](../../app/Listeners/Facturacion/EmitirNotaCreditoAlAnularFactura.php), [modelo](../../app/Repository/Models/Facturacion/NotaCredito.php).

## Permisos de descargas financieras

La autorización se centraliza en `AutorizarReporteFinanciero`. Cada reporte exige su permiso específico o el permiso general explícito `Page:ReportesEjecutivos`:

| Código / alias                   | Permiso específico                  |
| -------------------------------- | ----------------------------------- |
| HTB-FIN-001 / cuentas_cobrar     | Financiero:ReporteCuentasCobrar     |
| HTB-FIN-002 / facturacion_ventas | Financiero:ReporteFacturacionVentas |
| HTB-FIN-003 / resumen_ejecutivo  | Financiero:ReporteResumenEjecutivo  |

Se comprueba antes de la descarga HTTP, al generar desde Livewire y antes de ejecutar un trabajo financiero en cola. El trabajo usa la identidad del solicitante y revalida sus permisos actuales, no los de otra sesión del worker. Se comprueban también alias para evitar una vía alternativa sin autorización. El selector muestra sólo reportes permitidos y el tablero oculta las métricas de resumen a quien sólo tiene otro permiso específico.

Las rutas administrativas de factura impresa, factura PDF y nota de crédito aplican `FacturaPolicy::view`. El portal conserva su autorización por cuenta/reserva; no se sustituye por un permiso administrativo global.

Fuentes: [autorización](../../app/Interactors/Reportes/Financiero/AutorizarReporteFinanciero.php), [controller financiero](../../app/Http/Controllers/Financiero/ReporteFinancieroController.php), [controller fiscal](../../app/Http/Controllers/Facturacion/FacturaImpresionController.php), [página](../../app/Filament/Pages/Reportes/ReportesEjecutivos.php), [job](../../app/Jobs/GenerarReporteJob.php).

## Resumen ejecutivo: alcance y moneda

Se denomina **Resumen operativo financiero por moneda**. El tablero y el PDF comparten `ResumenEjecutivoQuery`, mediante `ObtenerMetricasEjecutivasQuery` en la página.

| Indicador                            | Fuente y período                                     | Estados / criterio                                                                          |
| ------------------------------------ | ---------------------------------------------------- | ------------------------------------------------------------------------------------------- |
| Total y cantidad de reservas creadas | Reserva.created_at, fechas inclusivas                | Estado actual distinto de CANCELADA y NO_SHOW; no se etiqueta como reservas atendidas       |
| Pagos aplicados registrados          | PagoCuenta.created_at, fechas inclusivas             | Sólo APLICADO; no incluye PENDIENTE, ANULADO o REEMBOLSADO ni implica conciliación bancaria |
| Saldos pendientes                    | Obligaciones creadas en el período, con saldo actual | Mismo conjunto sin duplicidad que cuentas por cobrar                                        |
| Facturación vigente emitida          | Factura.fecha_emision, fechas inclusivas             | Emitida o Ajustada; excluye Borrador y Anulada                                              |

Todos se agrupan por moneda original. No se suman monedas distintas ni se realizan conversiones con una tasa actual. Los escalares conservados para compatibilidad corresponden exclusivamente a la moneda predeterminada; la pantalla/PDF utilizan el conjunto por moneda. No se calculan egresos, costos ni utilidad: se retiró el título de estado de resultados. Los estados/saldos son actuales; no se promete reconstrucción histórica del saldo o del estado al día de corte.

Fuentes: [resumen](../../app/Repository/Queries/Reportes/ResumenEjecutivoQuery.php), [métricas del tablero](../../app/Repository/Queries/Reportes/ObtenerMetricasEjecutivasQuery.php), [generador PDF](../../app/Interactors/Reportes/Financiero/GenerarReporteFinanciero.php).

## Cuentas por cobrar sin deuda duplicada

Se utilizan las cuentas como fuente de saldo cuando una reserva tiene cualquier cuenta vinculada, incluso si está cerrada, anulada o eliminada lógicamente. En esos casos no se vuelve a sumar el saldo espejo de la reserva. Una cuenta dividida conserva cada obligación resultante; no se agrega además la cabecera de reserva.

Las reservas sin ninguna cuenta vinculada se usan como respaldo, siempre con saldo positivo y sin estado CANCELADA/NO_SHOW. Las cuentas deben tener saldo positivo y estado distinto de CERRADA/ANULADA. Ambos conjuntos se filtran por su propia fecha de creación, inclusive hasta el último día. Los totales del PDF se presentan separados por moneda y cada línea identifica la suya. No es un saldo histórico reconstruido ni una antigüedad de saldos calculada; representa los saldos actuales de las obligaciones creadas en el rango.

La facturación fiscal también muestra moneda por línea y totales por moneda, conservando únicamente facturas Emitidas/Ajustadas.

Fuentes: [consulta de saldos](../../app/Repository/Queries/Reportes/CuentasCobrarQuery.php), [facturación](../../app/Repository/Queries/Reportes/FacturacionVentasQuery.php).

## Validación y puesta en servicio

- **25/25 pruebas específicas, 77 comprobaciones**, incluyendo anulación desde Filament con nota visible sin recargar, descarga autorizada, rollback, idempotencia, alias, revocación, fechas y separación monetaria.
- **53/53 pruebas de regresión focalizada, 131 comprobaciones**, en PrioridadesFinancierasTest, IntegridadFiscalTest y FilamentPaginasReportesTest. Esta ejecución precede a la última prueba de operador; sus escenarios se solapan con las 25 específicas, por lo que no deben sumarse como 78 pruebas distintas.
- La exploración extensa previa recorrió **257 casos: 240 aprobados, 13 omitidos, 1 fallo y 3 errores**. Dos incidencias correspondían al formato de fecha con hora de Filament y dos a las nuevas fixtures (hash de factura replicado e importación de clase). Se corrigieron y los escenarios afectados pasaron en la regresión focalizada. No se repitió la batería extensa completa después de corregirlos. Las omisiones por falta de entidades no acreditan sus documentos.
- **PHPStan nivel 9: cero errores. Pint y git diff --check: aprobados.** La evidencia de esta entrega no certifica todos los flujos ni todos los reportes del sistema.

Las pruebas utilizan PostgreSQL temporal en `127.0.0.1:55449`, base `hotel_altas_20261202_testing`, y almacenamiento separado para PDF/temporales. Se bloquean solicitudes HTTP externas en los escenarios nuevos. La base y los archivos operativos del hotel no se utilizan.

Los permisos específicos se registran mediante [ReportesFinancierosPermisosSeeder](../../database/seeders/Facturacion/ReportesFinancierosPermisosSeeder.php), también declarados en config/filament-shield.php. El seeder es idempotente y no asigna privilegios a usuarios/roles. Puede ejecutarse de forma dirigida como parte del despliegue, después de aplicar las migraciones, con `php artisan db:seed --class='Database\Seeders\Facturacion\ReportesFinancierosPermisosSeeder'`. Ese comando modifica la base configurada; no se ejecutó sobre la base operativa durante este trabajo.

Migración nueva: [2026_12_02_000001_create_factura_notas_credito_table.php](../../database/migrations/Facturacion/2026_12_02_000001_create_factura_notas_credito_table.php). Debe incluirse en el despliegue antes de utilizar la anulación/notas; no se aplicó a la base operativa durante este trabajo.

El código conserva las capas del proyecto: UI/Controller → Interactor → BusinessLogic → Query/Persistencia → Model. Las pruebas específicas están en [PrioridadesFinancierasTest](../../tests/Feature/Facturacion/PrioridadesFinancierasTest.php). No se realizó un análisis fiscal normativo ni se declara aceptación integral del resto de los RF.
