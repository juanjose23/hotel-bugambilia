# Contratos de reportes y consultas de indicadores

Corte: 2026-12-02. Extracción estática de contratos existentes; no ejecución de SQL ni de PDF/Excel.

Las claves de arrays y parámetros listadas pertenecen al archivo, no necesariamente a todos sus métodos ni a un formulario público. Las expresiones se reproducen con número de línea para verificar campos, fechas, exclusiones y agregaciones. No constituyen una nueva fórmula propuesta. Seguir las dependencias para resolver las variables y denominadores de una expresión.

Los filtros aceptados de una descarga se identifican desde su método de controller y su generador/Action; no debe asumirse que todos los filtros de una clase compartida afectan a cada salida. Diferenciar stock actual, movimientos del período, valoración, ventas, facturación y cobros.

## FiltrosActivos

**Fuente:** [app/Actions/Activos/Concerns/FiltrosActivos.php](../../app/Actions/Activos/Concerns/FiltrosActivos.php)

**Contrato público:**

```php
// Consultar fuente para constructor u operaciones heredadas.
```

**Claves de entrada leídas en este archivo:** No se leen claves literales de filtros aquí; usar firma y dependencias.

**Dependencias de aplicación:** [ActivoFiltrosData](../../app/BusinessLogic/Activos/Data/ActivoFiltrosData.php); [EstadoActivo](../../app/Enums/Activos/EstadoActivo.php); [Activo](../../app/Repository/Models/Activos/Activo.php)

**Expresiones observadas (número de línea del corte):**

```php
23: $query->where('producto_id', $filtros->productoId);
27: $query->where('estado', $filtros->estado);
32: $query->whereHas('asignacionActiva', function ($q) use ($tipo): void {
33: $q->where('asignable_type', $tipo);
```

## GenerarEtiquetasCodigosBarrasActivosAction

**Fuente:** [app/Actions/Activos/GenerarEtiquetasCodigosBarrasActivosAction.php](../../app/Actions/Activos/GenerarEtiquetasCodigosBarrasActivosAction.php)

**Contrato público:**

```php
public function ejecutar(ActivoFiltrosData $filtros): PdfDocumento
```

**Claves de entrada leídas en este archivo:** No se leen claves literales de filtros aquí; usar firma y dependencias.

**Dependencias de aplicación:** [FiltrosActivos](../../app/Actions/Activos/Concerns/FiltrosActivos.php); [ActivoFiltrosData](../../app/BusinessLogic/Activos/Data/ActivoFiltrosData.php); [EtiquetaProductoData](../../app/BusinessLogic/Catalogos/Data/EtiquetaProductoData.php); [Activo](../../app/Repository/Models/Activos/Activo.php); [BarcodeColor](../../app/Support/Barcode/Support/Barcode/BarcodeColor.php); [BarcodeGenerator](../../app/Support/Barcode/Support/Barcode/BarcodeGenerator.php); [HotelInfo](../../app/Support/Barcode/Support/HotelInfo.php); [GuardaReporte](../../app/Support/Barcode/Support/Pdf/Concerns/GuardaReporte.php); [LayoutPdf](../../app/Support/Barcode/Support/Pdf/LayoutPdf.php); [TipoPaginaResolver](../../app/Support/Barcode/Support/Pdf/TipoPaginaResolver.php); [TiposReporte](../../app/Support/Barcode/Support/Pdf/TiposReporte.php); [ReportePaginador](../../app/Support/Barcode/Support/ReportePaginador.php)

**Expresiones observadas (número de línea del corte):**

```php
66: 'totalRegistros' => $etiquetasArray->count(),
134: $query->whereKey($filtros->activoId);
159: ? max($columnas, $porPagina - $columnas)
162: if ($etiquetas->count() <= $primeraPagina) {
```

## GenerarFichasActivosAction

**Fuente:** [app/Actions/Activos/Reportes/GenerarFichasActivosAction.php](../../app/Actions/Activos/Reportes/GenerarFichasActivosAction.php)

**Contrato público:**

```php
public function fichaActivo(array $params): DomPdfInstance
public function fichaMantenimiento(array $params): DomPdfInstance
```

**Claves de entrada leídas en este archivo:** `activo`, `formato_pagina`, `mantenimiento`, `orientation`, `pageSize`

**Dependencias de aplicación:** [Activo](../../app/Repository/Models/Activos/Activo.php); [ActivoMantenimiento](../../app/Repository/Models/Activos/ActivoMantenimiento.php); [ObtenerFichasReportesUseCase](../../app/Repository/Queries/Activos/ObtenerFichasReportesUseCase.php); [HotelInfo](../../app/Support/Barcode/Support/HotelInfo.php); [LayoutPdf](../../app/Support/Barcode/Support/Pdf/LayoutPdf.php); [Orientacion](../../app/Support/Barcode/Support/Pdf/Orientacion.php); [TamanoPapel](../../app/Support/Barcode/Support/Pdf/TamanoPapel.php)

**Expresiones observadas (número de línea del corte):**

```php
// Cálculo/filtrado delegado; seguir dependencias.
```

## GenerarReporteActivosUbicacionAction

**Fuente:** [app/Actions/Activos/Reportes/GenerarReporteActivosUbicacionAction.php](../../app/Actions/Activos/Reportes/GenerarReporteActivosUbicacionAction.php)

**Contrato público:**

```php
public function porUbicacion(array $params): DomPdfInstance
public function hojaHabitacion(array $params): DomPdfInstance
```

**Claves de entrada leídas en este archivo:** `formato_pagina`, `id`, `orientation`, `pageSize`, `tipo`, `ubicacion_tipo`

**Dependencias de aplicación:** [ConvertirMoneda](../../app/BusinessLogic/Monedas/ConvertirMoneda.php); [ObtenerActivosPorUbicacionUseCase](../../app/Repository/Queries/Activos/ObtenerActivosPorUbicacionUseCase.php); [ObtenerHojaHabitacionEspacioUseCase](../../app/Repository/Queries/Activos/ObtenerHojaHabitacionEspacioUseCase.php); [HotelInfo](../../app/Support/Barcode/Support/HotelInfo.php); [LayoutPdf](../../app/Support/Barcode/Support/Pdf/LayoutPdf.php); [Orientacion](../../app/Support/Barcode/Support/Pdf/Orientacion.php); [TamanoPapel](../../app/Support/Barcode/Support/Pdf/TamanoPapel.php); [TiposReporte](../../app/Support/Barcode/Support/Pdf/TiposReporte.php); [ReportePaginador](../../app/Support/Barcode/Support/ReportePaginador.php)

**Expresiones observadas (número de línea del corte):**

```php
100: 'totalActivos' => $resultado['activos']->count(),
```

## GenerarReporteHistorialYMantenimientosAction

**Fuente:** [app/Actions/Activos/Reportes/GenerarReporteHistorialYMantenimientosAction.php](../../app/Actions/Activos/Reportes/GenerarReporteHistorialYMantenimientosAction.php)

**Contrato público:**

```php
public function historial(array $params): DomPdfInstance
public function enMantenimiento(array $params): DomPdfInstance
public function garantiasProximas(array $params): DomPdfInstance
public function dadosDeBaja(array $params): DomPdfInstance
public function extraviados(array $params): DomPdfInstance
public function sinAsignacion(array $params): DomPdfInstance
public function mantenimientosVencidos(array $params): DomPdfInstance
```

**Claves de entrada leídas en este archivo:** `activo_id`, `dias`, `formato_pagina`, `orientation`, `pageSize`

**Dependencias de aplicación:** [ConvertirMoneda](../../app/BusinessLogic/Monedas/ConvertirMoneda.php); [ObtenerHistorialMovimientosUseCase](../../app/Repository/Queries/Activos/ObtenerHistorialMovimientosUseCase.php); [ObtenerMantenimientosReportesUseCase](../../app/Repository/Queries/Activos/ObtenerMantenimientosReportesUseCase.php); [ObtenerReportesActivosVariosUseCase](../../app/Repository/Queries/Activos/ObtenerReportesActivosVariosUseCase.php); [HotelInfo](../../app/Support/Barcode/Support/HotelInfo.php); [LayoutPdf](../../app/Support/Barcode/Support/Pdf/LayoutPdf.php); [Orientacion](../../app/Support/Barcode/Support/Pdf/Orientacion.php); [TamanoPapel](../../app/Support/Barcode/Support/Pdf/TamanoPapel.php); [TiposReporte](../../app/Support/Barcode/Support/Pdf/TiposReporte.php); [ReportePaginador](../../app/Support/Barcode/Support/ReportePaginador.php)

**Expresiones observadas (número de línea del corte):**

```php
53: 'totalEnMantenimiento' => $activos->count(),
67: 'totalPorVencer' => $activos->count(),
87: 'totalBajas' => $bajas->count(),
108: 'totalExtraviados' => $activos->count(),
121: 'totalSinAsignacion' => $activos->count(),
133: 'totalVencidos' => $activos->count(),
159: 'totalRegistros' => $items->count(),
```

## GenerarReporteInventarioGeneralActivosAction

**Fuente:** [app/Actions/Activos/Reportes/GenerarReporteInventarioGeneralActivosAction.php](../../app/Actions/Activos/Reportes/GenerarReporteInventarioGeneralActivosAction.php)

**Contrato público:**

```php
public function pdf(array $params = []): DomPdfInstance
public function excel(): StreamedResponse
```

**Claves de entrada leídas en este archivo:** `estado`, `formato_pagina`, `orientation`, `pageSize`, `producto_id`, `ubicacion_tipo`

**Dependencias de aplicación:** [ConvertirMoneda](../../app/BusinessLogic/Monedas/ConvertirMoneda.php); [ObtenerReportesActivosVariosUseCase](../../app/Repository/Queries/Activos/ObtenerReportesActivosVariosUseCase.php); [ColumnaExcel](../../app/Support/Barcode/Support/Excel/ColumnaExcel.php); [GeneradorExcel](../../app/Support/Barcode/Support/Excel/GeneradorExcel.php); [HotelInfo](../../app/Support/Barcode/Support/HotelInfo.php); [LayoutPdf](../../app/Support/Barcode/Support/Pdf/LayoutPdf.php); [Orientacion](../../app/Support/Barcode/Support/Pdf/Orientacion.php); [TamanoPapel](../../app/Support/Barcode/Support/Pdf/TamanoPapel.php); [TiposReporte](../../app/Support/Barcode/Support/Pdf/TiposReporte.php); [ReportePaginador](../../app/Support/Barcode/Support/ReportePaginador.php)

**Expresiones observadas (número de línea del corte):**

```php
59: 'totalRegistros' => $activos->count(),
```

## GenerarReporteAnalisisPrecioPdfAction

**Fuente:** [app/Actions/Compras/Analisis/GenerarReporteAnalisisPrecioPdfAction.php](../../app/Actions/Compras/Analisis/GenerarReporteAnalisisPrecioPdfAction.php)

**Contrato público:**

```php
public function ejecutar(AnalisisPrecioHistoricoReporteData $reportData, array $params = []): PdfDocumento
```

**Claves de entrada leídas en este archivo:** `formato_pagina`, `orientacion`, `orientation`, `pageSize`, `tamano`

**Dependencias de aplicación:** [AnalisisPrecioHistoricoReporteData](../../app/BusinessLogic/Compras/Data/Reportes/AnalisisPrecioHistoricoReporteData.php); [HotelInfo](../../app/Support/Barcode/Support/HotelInfo.php); [GuardaReporte](../../app/Support/Barcode/Support/Pdf/Concerns/GuardaReporte.php); [LayoutPdf](../../app/Support/Barcode/Support/Pdf/LayoutPdf.php); [Orientacion](../../app/Support/Barcode/Support/Pdf/Orientacion.php); [TamanoPapel](../../app/Support/Barcode/Support/Pdf/TamanoPapel.php); [TiposReporte](../../app/Support/Barcode/Support/Pdf/TiposReporte.php); [ReportePaginador](../../app/Support/Barcode/Support/ReportePaginador.php)

**Expresiones observadas (número de línea del corte):**

```php
// Cálculo/filtrado delegado; seguir dependencias.
```

## GenerarReporteResumenDepartamentosPdfAction

**Fuente:** [app/Actions/Compras/Analisis/GenerarReporteResumenDepartamentosPdfAction.php](../../app/Actions/Compras/Analisis/GenerarReporteResumenDepartamentosPdfAction.php)

**Contrato público:**

```php
public function ejecutar(?string $fechaInicio = null, ?string $fechaFin = null, array $params = []): PdfDocumento
```

**Claves de entrada leídas en este archivo:** `formato_pagina`, `orientacion`, `orientation`, `pageSize`, `tamano`

**Dependencias de aplicación:** [ObtenerResumenDepartamentosCompras](../../app/Repository/Queries/Compras/Reportes/ObtenerResumenDepartamentosCompras.php); [HotelInfo](../../app/Support/Barcode/Support/HotelInfo.php); [GuardaReporte](../../app/Support/Barcode/Support/Pdf/Concerns/GuardaReporte.php); [LayoutPdf](../../app/Support/Barcode/Support/Pdf/LayoutPdf.php); [Orientacion](../../app/Support/Barcode/Support/Pdf/Orientacion.php); [TamanoPapel](../../app/Support/Barcode/Support/Pdf/TamanoPapel.php); [TiposReporte](../../app/Support/Barcode/Support/Pdf/TiposReporte.php); [ReportePaginador](../../app/Support/Barcode/Support/ReportePaginador.php)

**Expresiones observadas (número de línea del corte):**

```php
58: 'totalGeneral' => $items->sum('total_oc'),
```

## GenerarReporteRotacionPdfAction

**Fuente:** [app/Actions/Compras/Analisis/GenerarReporteRotacionPdfAction.php](../../app/Actions/Compras/Analisis/GenerarReporteRotacionPdfAction.php)

**Contrato público:**

```php
public function ejecutar(RotacionComprasReporteData $reportData, array $params = []): PdfDocumento
```

**Claves de entrada leídas en este archivo:** `formato_pagina`, `orientacion`, `orientation`, `pageSize`, `tamano`

**Dependencias de aplicación:** [RotacionComprasReporteData](../../app/BusinessLogic/Compras/Data/Reportes/RotacionComprasReporteData.php); [HotelInfo](../../app/Support/Barcode/Support/HotelInfo.php); [GuardaReporte](../../app/Support/Barcode/Support/Pdf/Concerns/GuardaReporte.php); [LayoutPdf](../../app/Support/Barcode/Support/Pdf/LayoutPdf.php); [Orientacion](../../app/Support/Barcode/Support/Pdf/Orientacion.php); [TamanoPapel](../../app/Support/Barcode/Support/Pdf/TamanoPapel.php); [TiposReporte](../../app/Support/Barcode/Support/Pdf/TiposReporte.php); [ReportePaginador](../../app/Support/Barcode/Support/ReportePaginador.php)

**Expresiones observadas (número de línea del corte):**

```php
// Cálculo/filtrado delegado; seguir dependencias.
```

## GenerarReporteTiemposEntregaPdfAction

**Fuente:** [app/Actions/Compras/Analisis/GenerarReporteTiemposEntregaPdfAction.php](../../app/Actions/Compras/Analisis/GenerarReporteTiemposEntregaPdfAction.php)

**Contrato público:**

```php
public function ejecutar(TiemposEntregaReporteData $reportData): PdfDocumento
```

**Claves de entrada leídas en este archivo:** No se leen claves literales de filtros aquí; usar firma y dependencias.

**Dependencias de aplicación:** [TiemposEntregaReporteData](../../app/BusinessLogic/Compras/Data/Reportes/TiemposEntregaReporteData.php); [HotelInfo](../../app/Support/Barcode/Support/HotelInfo.php); [GuardaReporte](../../app/Support/Barcode/Support/Pdf/Concerns/GuardaReporte.php); [LayoutPdf](../../app/Support/Barcode/Support/Pdf/LayoutPdf.php); [TiposReporte](../../app/Support/Barcode/Support/Pdf/TiposReporte.php); [ReportePaginador](../../app/Support/Barcode/Support/ReportePaginador.php)

**Expresiones observadas (número de línea del corte):**

```php
// Cálculo/filtrado delegado; seguir dependencias.
```

## GenerarReporteTrazabilidadCompletaPdfAction

**Fuente:** [app/Actions/Compras/Analisis/GenerarReporteTrazabilidadCompletaPdfAction.php](../../app/Actions/Compras/Analisis/GenerarReporteTrazabilidadCompletaPdfAction.php)

**Contrato público:**

```php
public function ejecutar(TrazabilidadCompletaReporteData $reportData): PdfDocumento
```

**Claves de entrada leídas en este archivo:** No se leen claves literales de filtros aquí; usar firma y dependencias.

**Dependencias de aplicación:** [TrazabilidadCompletaReporteData](../../app/BusinessLogic/Compras/Data/Reportes/TrazabilidadCompletaReporteData.php); [HotelInfo](../../app/Support/Barcode/Support/HotelInfo.php); [GuardaReporte](../../app/Support/Barcode/Support/Pdf/Concerns/GuardaReporte.php); [LayoutPdf](../../app/Support/Barcode/Support/Pdf/LayoutPdf.php)

**Expresiones observadas (número de línea del corte):**

```php
// Cálculo/filtrado delegado; seguir dependencias.
```

## GenerarReporteValorizacionPdfAction

**Fuente:** [app/Actions/Compras/Analisis/GenerarReporteValorizacionPdfAction.php](../../app/Actions/Compras/Analisis/GenerarReporteValorizacionPdfAction.php)

**Contrato público:**

```php
public function ejecutar(ValorizacionCategoriaReporteData $reportData): PdfDocumento
```

**Claves de entrada leídas en este archivo:** No se leen claves literales de filtros aquí; usar firma y dependencias.

**Dependencias de aplicación:** [ValorizacionCategoriaReporteData](../../app/BusinessLogic/Compras/Data/Reportes/ValorizacionCategoriaReporteData.php); [HotelInfo](../../app/Support/Barcode/Support/HotelInfo.php); [GuardaReporte](../../app/Support/Barcode/Support/Pdf/Concerns/GuardaReporte.php); [LayoutPdf](../../app/Support/Barcode/Support/Pdf/LayoutPdf.php); [TiposReporte](../../app/Support/Barcode/Support/Pdf/TiposReporte.php); [ReportePaginador](../../app/Support/Barcode/Support/ReportePaginador.php)

**Expresiones observadas (número de línea del corte):**

```php
// Cálculo/filtrado delegado; seguir dependencias.
```

## GenerarReporteComparativaPdfAction

**Fuente:** [app/Actions/Compras/Cotizaciones/GenerarReporteComparativaPdfAction.php](../../app/Actions/Compras/Cotizaciones/GenerarReporteComparativaPdfAction.php)

**Contrato público:**

```php
public function ejecutar(Solicitud $solicitud): PdfDocumento
```

**Claves de entrada leídas en este archivo:** No se leen claves literales de filtros aquí; usar firma y dependencias.

**Dependencias de aplicación:** [Solicitud](../../app/Repository/Models/Compras/Solicitud.php); [ObtenerComparativaReporteQuery](../../app/Repository/Queries/Compras/Cotizaciones/ObtenerComparativaReporteQuery.php); [HotelInfo](../../app/Support/Barcode/Support/HotelInfo.php); [GuardaReporte](../../app/Support/Barcode/Support/Pdf/Concerns/GuardaReporte.php); [LayoutPdf](../../app/Support/Barcode/Support/Pdf/LayoutPdf.php)

**Expresiones observadas (número de línea del corte):**

```php
// Cálculo/filtrado delegado; seguir dependencias.
```

## GenerarReporteCotizacionPdfAction

**Fuente:** [app/Actions/Compras/Cotizaciones/GenerarReporteCotizacionPdfAction.php](../../app/Actions/Compras/Cotizaciones/GenerarReporteCotizacionPdfAction.php)

**Contrato público:**

```php
public function ejecutar(Cotizacion $cotizacion): PdfDocumento
```

**Claves de entrada leídas en este archivo:** No se leen claves literales de filtros aquí; usar firma y dependencias.

**Dependencias de aplicación:** [Cotizacion](../../app/Repository/Models/Compras/Cotizacion.php); [ObtenerCotizacionReporteQuery](../../app/Repository/Queries/Compras/Cotizaciones/ObtenerCotizacionReporteQuery.php); [BarcodeGenerator](../../app/Support/Barcode/Support/Barcode/BarcodeGenerator.php); [HotelInfo](../../app/Support/Barcode/Support/HotelInfo.php); [GuardaReporte](../../app/Support/Barcode/Support/Pdf/Concerns/GuardaReporte.php); [LayoutPdf](../../app/Support/Barcode/Support/Pdf/LayoutPdf.php)

**Expresiones observadas (número de línea del corte):**

```php
// Cálculo/filtrado delegado; seguir dependencias.
```

## GenerarReporteDevolucionesPdfAction

**Fuente:** [app/Actions/Compras/Devoluciones/GenerarReporteDevolucionesPdfAction.php](../../app/Actions/Compras/Devoluciones/GenerarReporteDevolucionesPdfAction.php)

**Contrato público:**

```php
public function ejecutar(DevolucionesProveedorReporteData $reportData): PdfDocumento
```

**Claves de entrada leídas en este archivo:** No se leen claves literales de filtros aquí; usar firma y dependencias.

**Dependencias de aplicación:** [DevolucionesProveedorReporteData](../../app/BusinessLogic/Compras/Data/Reportes/DevolucionesProveedorReporteData.php); [HotelInfo](../../app/Support/Barcode/Support/HotelInfo.php); [GuardaReporte](../../app/Support/Barcode/Support/Pdf/Concerns/GuardaReporte.php); [LayoutPdf](../../app/Support/Barcode/Support/Pdf/LayoutPdf.php); [TiposReporte](../../app/Support/Barcode/Support/Pdf/TiposReporte.php); [ReportePaginador](../../app/Support/Barcode/Support/ReportePaginador.php)

**Expresiones observadas (número de línea del corte):**

```php
// Cálculo/filtrado delegado; seguir dependencias.
```

## GenerarReporteDevolucionPdfAction

**Fuente:** [app/Actions/Compras/Devoluciones/GenerarReporteDevolucionPdfAction.php](../../app/Actions/Compras/Devoluciones/GenerarReporteDevolucionPdfAction.php)

**Contrato público:**

```php
public function ejecutar(DevolucionCompra $devolucion): PdfDocumento
```

**Claves de entrada leídas en este archivo:** No se leen claves literales de filtros aquí; usar firma y dependencias.

**Dependencias de aplicación:** [DevolucionCompra](../../app/Repository/Models/Compras/DevolucionCompra.php); [ObtenerDevolucionReporteQuery](../../app/Repository/Queries/Compras/Devoluciones/ObtenerDevolucionReporteQuery.php); [BarcodeGenerator](../../app/Support/Barcode/Support/Barcode/BarcodeGenerator.php); [HotelInfo](../../app/Support/Barcode/Support/HotelInfo.php); [GuardaReporte](../../app/Support/Barcode/Support/Pdf/Concerns/GuardaReporte.php); [LayoutPdf](../../app/Support/Barcode/Support/Pdf/LayoutPdf.php)

**Expresiones observadas (número de línea del corte):**

```php
// Cálculo/filtrado delegado; seguir dependencias.
```

## GenerarReporteOrdenCompraPdfAction

**Fuente:** [app/Actions/Compras/OrdenesCompra/GenerarReporteOrdenCompraPdfAction.php](../../app/Actions/Compras/OrdenesCompra/GenerarReporteOrdenCompraPdfAction.php)

**Contrato público:**

```php
public function ejecutar(OrdenCompra $ordenCompra): PdfDocumento
```

**Claves de entrada leídas en este archivo:** No se leen claves literales de filtros aquí; usar firma y dependencias.

**Dependencias de aplicación:** [OrdenCompra](../../app/Repository/Models/Compras/OrdenCompra.php); [ObtenerOrdenCompraReporteQuery](../../app/Repository/Queries/Compras/OrdenesCompra/ObtenerOrdenCompraReporteQuery.php); [BarcodeGenerator](../../app/Support/Barcode/Support/Barcode/BarcodeGenerator.php); [HotelInfo](../../app/Support/Barcode/Support/HotelInfo.php); [GuardaReporte](../../app/Support/Barcode/Support/Pdf/Concerns/GuardaReporte.php); [LayoutPdf](../../app/Support/Barcode/Support/Pdf/LayoutPdf.php)

**Expresiones observadas (número de línea del corte):**

```php
// Cálculo/filtrado delegado; seguir dependencias.
```

## GenerarReporteSeguimientoOcPdfAction

**Fuente:** [app/Actions/Compras/OrdenesCompra/GenerarReporteSeguimientoOcPdfAction.php](../../app/Actions/Compras/OrdenesCompra/GenerarReporteSeguimientoOcPdfAction.php)

**Contrato público:**

```php
public function ejecutar(SeguimientoOrdenCompraReporteData $reportData, array $params = []): PdfDocumento
```

**Claves de entrada leídas en este archivo:** `formato_pagina`, `orientacion`, `orientation`, `pageSize`, `tamano`

**Dependencias de aplicación:** [SeguimientoOrdenCompraReporteData](../../app/BusinessLogic/Compras/Data/Reportes/SeguimientoOrdenCompraReporteData.php); [HotelInfo](../../app/Support/Barcode/Support/HotelInfo.php); [GuardaReporte](../../app/Support/Barcode/Support/Pdf/Concerns/GuardaReporte.php); [LayoutPdf](../../app/Support/Barcode/Support/Pdf/LayoutPdf.php); [Orientacion](../../app/Support/Barcode/Support/Pdf/Orientacion.php); [TamanoPapel](../../app/Support/Barcode/Support/Pdf/TamanoPapel.php); [TiposReporte](../../app/Support/Barcode/Support/Pdf/TiposReporte.php); [ReportePaginador](../../app/Support/Barcode/Support/ReportePaginador.php)

**Expresiones observadas (número de línea del corte):**

```php
// Cálculo/filtrado delegado; seguir dependencias.
```

## GenerarReporteRankingProveedoresPdfAction

**Fuente:** [app/Actions/Compras/Proveedores/GenerarReporteRankingProveedoresPdfAction.php](../../app/Actions/Compras/Proveedores/GenerarReporteRankingProveedoresPdfAction.php)

**Contrato público:**

```php
public function ejecutar(RankingProveedoresReporteData $reportData): PdfDocumento
```

**Claves de entrada leídas en este archivo:** No se leen claves literales de filtros aquí; usar firma y dependencias.

**Dependencias de aplicación:** [RankingProveedoresReporteData](../../app/BusinessLogic/Compras/Data/Reportes/RankingProveedoresReporteData.php); [HotelInfo](../../app/Support/Barcode/Support/HotelInfo.php); [GuardaReporte](../../app/Support/Barcode/Support/Pdf/Concerns/GuardaReporte.php); [LayoutPdf](../../app/Support/Barcode/Support/Pdf/LayoutPdf.php); [TiposReporte](../../app/Support/Barcode/Support/Pdf/TiposReporte.php); [ReportePaginador](../../app/Support/Barcode/Support/ReportePaginador.php)

**Expresiones observadas (número de línea del corte):**

```php
// Cálculo/filtrado delegado; seguir dependencias.
```

## GenerarReporteRecepcionesPorProveedorPdfAction

**Fuente:** [app/Actions/Compras/Recepciones/GenerarReporteRecepcionesPorProveedorPdfAction.php](../../app/Actions/Compras/Recepciones/GenerarReporteRecepcionesPorProveedorPdfAction.php)

**Contrato público:**

```php
public function ejecutar(RecepcionesPorProveedorReporteData $reportData, array $params = []): PdfDocumento
```

**Claves de entrada leídas en este archivo:** `formato_pagina`, `orientacion`, `orientation`, `pageSize`, `tamano`

**Dependencias de aplicación:** [RecepcionesPorProveedorReporteData](../../app/BusinessLogic/Compras/Data/Reportes/RecepcionesPorProveedorReporteData.php); [HotelInfo](../../app/Support/Barcode/Support/HotelInfo.php); [GuardaReporte](../../app/Support/Barcode/Support/Pdf/Concerns/GuardaReporte.php); [LayoutPdf](../../app/Support/Barcode/Support/Pdf/LayoutPdf.php); [Orientacion](../../app/Support/Barcode/Support/Pdf/Orientacion.php); [TamanoPapel](../../app/Support/Barcode/Support/Pdf/TamanoPapel.php); [TiposReporte](../../app/Support/Barcode/Support/Pdf/TiposReporte.php); [ReportePaginador](../../app/Support/Barcode/Support/ReportePaginador.php)

**Expresiones observadas (número de línea del corte):**

```php
// Cálculo/filtrado delegado; seguir dependencias.
```

## GenerarReporteRecepcionPdfAction

**Fuente:** [app/Actions/Compras/Recepciones/GenerarReporteRecepcionPdfAction.php](../../app/Actions/Compras/Recepciones/GenerarReporteRecepcionPdfAction.php)

**Contrato público:**

```php
public function ejecutar(RecepcionCompra $recepcion): PdfDocumento
```

**Claves de entrada leídas en este archivo:** No se leen claves literales de filtros aquí; usar firma y dependencias.

**Dependencias de aplicación:** [RecepcionCompra](../../app/Repository/Models/Compras/RecepcionCompra.php); [ObtenerRecepcionReporteQuery](../../app/Repository/Queries/Compras/Recepciones/ObtenerRecepcionReporteQuery.php); [BarcodeGenerator](../../app/Support/Barcode/Support/Barcode/BarcodeGenerator.php); [HotelInfo](../../app/Support/Barcode/Support/HotelInfo.php); [GuardaReporte](../../app/Support/Barcode/Support/Pdf/Concerns/GuardaReporte.php); [LayoutPdf](../../app/Support/Barcode/Support/Pdf/LayoutPdf.php)

**Expresiones observadas (número de línea del corte):**

```php
// Cálculo/filtrado delegado; seguir dependencias.
```

## GenerarReporteSolicitudesEstadoPdfAction

**Fuente:** [app/Actions/Compras/Solicitudes/GenerarReporteSolicitudesEstadoPdfAction.php](../../app/Actions/Compras/Solicitudes/GenerarReporteSolicitudesEstadoPdfAction.php)

**Contrato público:**

```php
public function ejecutar(SolicitudesEstadoReporteData $reportData, array $params = []): PdfDocumento
```

**Claves de entrada leídas en este archivo:** `formato_pagina`, `orientacion`, `orientation`, `pageSize`, `tamano`

**Dependencias de aplicación:** [SolicitudesEstadoReporteData](../../app/BusinessLogic/Compras/Data/Reportes/SolicitudesEstadoReporteData.php); [Solicitud](../../app/Repository/Models/Compras/Solicitud.php); [HotelInfo](../../app/Support/Barcode/Support/HotelInfo.php); [GuardaReporte](../../app/Support/Barcode/Support/Pdf/Concerns/GuardaReporte.php); [LayoutPdf](../../app/Support/Barcode/Support/Pdf/LayoutPdf.php); [Orientacion](../../app/Support/Barcode/Support/Pdf/Orientacion.php); [TamanoPapel](../../app/Support/Barcode/Support/Pdf/TamanoPapel.php); [TiposReporte](../../app/Support/Barcode/Support/Pdf/TiposReporte.php); [ReportePaginador](../../app/Support/Barcode/Support/ReportePaginador.php)

**Expresiones observadas (número de línea del corte):**

```php
// Cálculo/filtrado delegado; seguir dependencias.
```

## GenerarReporteSolicitudPdfAction

**Fuente:** [app/Actions/Compras/Solicitudes/GenerarReporteSolicitudPdfAction.php](../../app/Actions/Compras/Solicitudes/GenerarReporteSolicitudPdfAction.php)

**Contrato público:**

```php
public function ejecutar(Solicitud $solicitud): PdfDocumento
```

**Claves de entrada leídas en este archivo:** No se leen claves literales de filtros aquí; usar firma y dependencias.

**Dependencias de aplicación:** [SolicitudReporteData](../../app/BusinessLogic/Compras/Data/Solicitudes/SolicitudReporteData.php); [Solicitud](../../app/Repository/Models/Compras/Solicitud.php); [ObtenerSolicitudReporteQuery](../../app/Repository/Queries/Compras/Solicitudes/ObtenerSolicitudReporteQuery.php); [BarcodeGenerator](../../app/Support/Barcode/Support/Barcode/BarcodeGenerator.php); [HotelInfo](../../app/Support/Barcode/Support/HotelInfo.php); [GuardaReporte](../../app/Support/Barcode/Support/Pdf/Concerns/GuardaReporte.php); [LayoutPdf](../../app/Support/Barcode/Support/Pdf/LayoutPdf.php)

**Expresiones observadas (número de línea del corte):**

```php
// Cálculo/filtrado delegado; seguir dependencias.
```

## GenerarReporteAlertasInventarioAction

**Fuente:** [app/Actions/Inventario/Reportes/GenerarReporteAlertasInventarioAction.php](../../app/Actions/Inventario/Reportes/GenerarReporteAlertasInventarioAction.php)

**Contrato público:**

```php
public function cuarentenaPdf(array $params): DomPdfInstance
public function cuarentenaExcel(array $params): StreamedResponse
public function proximosVencerPdf(array $params): DomPdfInstance
public function proximosVencerExcel(array $params): StreamedResponse
public function vencidosPdf(array $params): DomPdfInstance
public function vencidosExcel(array $params): StreamedResponse
```

**Claves de entrada leídas en este archivo:** `dias`, `formato_pagina`, `orientation`, `pageSize`, `producto_id`

**Dependencias de aplicación:** [ObtenerLotesCuarentena](../../app/Repository/Queries/Inventario/Alertas/ObtenerLotesCuarentena.php); [ObtenerLotesProximosVencer](../../app/Repository/Queries/Inventario/Alertas/ObtenerLotesProximosVencer.php); [ObtenerLotesVencidos](../../app/Repository/Queries/Inventario/Alertas/ObtenerLotesVencidos.php); [ColumnaExcel](../../app/Support/Barcode/Support/Excel/ColumnaExcel.php); [GeneradorExcel](../../app/Support/Barcode/Support/Excel/GeneradorExcel.php); [HotelInfo](../../app/Support/Barcode/Support/HotelInfo.php); [LayoutPdf](../../app/Support/Barcode/Support/Pdf/LayoutPdf.php); [Orientacion](../../app/Support/Barcode/Support/Pdf/Orientacion.php); [TamanoPapel](../../app/Support/Barcode/Support/Pdf/TamanoPapel.php); [TiposReporte](../../app/Support/Barcode/Support/Pdf/TiposReporte.php); [ReportePaginador](../../app/Support/Barcode/Support/ReportePaginador.php)

**Expresiones observadas (número de línea del corte):**

```php
40: 'totalLotes' => $lotes->count(),
75: 'totalLotes' => $lotes->count(),
109: 'totalLotes' => $lotes->count(),
```

## GenerarReporteCostoVentasInventarioAction

**Fuente:** [app/Actions/Inventario/Reportes/GenerarReporteCostoVentasInventarioAction.php](../../app/Actions/Inventario/Reportes/GenerarReporteCostoVentasInventarioAction.php)

**Contrato público:**

```php
public function pdf(array $params): DomPdfInstance
public function excel(array $params): StreamedResponse
```

**Claves de entrada leídas en este archivo:** `fecha_desde`, `fecha_fin`, `fecha_hasta`, `fecha_inicio`, `formato_pagina`, `orientation`, `pageSize`

**Dependencias de aplicación:** [ObtenerAnalisisCostoVentas](../../app/Repository/Queries/Inventario/Stock/ObtenerAnalisisCostoVentas.php); [ColumnaExcel](../../app/Support/Barcode/Support/Excel/ColumnaExcel.php); [GeneradorExcel](../../app/Support/Barcode/Support/Excel/GeneradorExcel.php); [HotelInfo](../../app/Support/Barcode/Support/HotelInfo.php); [LayoutPdf](../../app/Support/Barcode/Support/Pdf/LayoutPdf.php); [Orientacion](../../app/Support/Barcode/Support/Pdf/Orientacion.php); [TamanoPapel](../../app/Support/Barcode/Support/Pdf/TamanoPapel.php); [TiposReporte](../../app/Support/Barcode/Support/Pdf/TiposReporte.php); [ReportePaginador](../../app/Support/Barcode/Support/ReportePaginador.php)

**Expresiones observadas (número de línea del corte):**

```php
// Cálculo/filtrado delegado; seguir dependencias.
```

## GenerarReporteMermasYAjustesAction

**Fuente:** [app/Actions/Inventario/Reportes/GenerarReporteMermasYAjustesAction.php](../../app/Actions/Inventario/Reportes/GenerarReporteMermasYAjustesAction.php)

**Contrato público:**

```php
public function mermasPdf(array $params): DomPdfInstance
public function mermasExcel(array $params): StreamedResponse
public function ajustesPdf(array $params): DomPdfInstance
public function ajustesExcel(array $params): StreamedResponse
```

**Claves de entrada leídas en este archivo:** `fecha_desde`, `fecha_fin`, `fecha_hasta`, `fecha_inicio`, `formato_pagina`, `orientation`, `pageSize`, `producto_id`

**Dependencias de aplicación:** [ObtenerLotesMerma](../../app/Repository/Queries/Inventario/Mermas/ObtenerLotesMerma.php); [ObtenerMermasTotales](../../app/Repository/Queries/Inventario/Mermas/ObtenerMermasTotales.php); [ObtenerAjustesInventario](../../app/Repository/Queries/Inventario/Stock/ObtenerAjustesInventario.php); [ColumnaExcel](../../app/Support/Barcode/Support/Excel/ColumnaExcel.php); [GeneradorExcel](../../app/Support/Barcode/Support/Excel/GeneradorExcel.php); [HotelInfo](../../app/Support/Barcode/Support/HotelInfo.php); [LayoutPdf](../../app/Support/Barcode/Support/Pdf/LayoutPdf.php); [Orientacion](../../app/Support/Barcode/Support/Pdf/Orientacion.php); [TamanoPapel](../../app/Support/Barcode/Support/Pdf/TamanoPapel.php); [TiposReporte](../../app/Support/Barcode/Support/Pdf/TiposReporte.php); [ReportePaginador](../../app/Support/Barcode/Support/ReportePaginador.php)

**Expresiones observadas (número de línea del corte):**

```php
49: 'totalRegistros' => $mermas->count(),
```

## GenerarReporteMovimientosInventarioAction

**Fuente:** [app/Actions/Inventario/Reportes/GenerarReporteMovimientosInventarioAction.php](../../app/Actions/Inventario/Reportes/GenerarReporteMovimientosInventarioAction.php)

**Contrato público:**

```php
public function movimientosPdf(array $params): DomPdfInstance
public function rotacionPdf(array $params): DomPdfInstance
public function rotacionExcel(array $params): StreamedResponse
public function movimientosExcel(array $params): StreamedResponse
```

**Claves de entrada leídas en este archivo:** `fecha_desde`, `fecha_fin`, `fecha_hasta`, `fecha_inicio`, `formato_pagina`, `meses`, `orientation`, `pageSize`, `producto_id`

**Dependencias de aplicación:** [ObtenerRotacionInventario](../../app/Repository/Queries/Inventario/Gestion/ObtenerRotacionInventario.php); [ObtenerMovimientosInventario](../../app/Repository/Queries/Inventario/Stock/ObtenerMovimientosInventario.php); [ColumnaExcel](../../app/Support/Barcode/Support/Excel/ColumnaExcel.php); [GeneradorExcel](../../app/Support/Barcode/Support/Excel/GeneradorExcel.php); [HotelInfo](../../app/Support/Barcode/Support/HotelInfo.php); [LayoutPdf](../../app/Support/Barcode/Support/Pdf/LayoutPdf.php); [Orientacion](../../app/Support/Barcode/Support/Pdf/Orientacion.php); [TamanoPapel](../../app/Support/Barcode/Support/Pdf/TamanoPapel.php); [TiposReporte](../../app/Support/Barcode/Support/Pdf/TiposReporte.php); [ReportePaginador](../../app/Support/Barcode/Support/ReportePaginador.php)

**Expresiones observadas (número de línea del corte):**

```php
95: 'totalRegistros' => $items->count(),
```

## GenerarReporteStockInventarioAction

**Fuente:** [app/Actions/Inventario/Reportes/GenerarReporteStockInventarioAction.php](../../app/Actions/Inventario/Reportes/GenerarReporteStockInventarioAction.php)

**Contrato público:**

```php
public function stockPdf(array $params): DomPdfInstance
public function stockExcel(array $params): StreamedResponse
public function stockMinimoPdf(array $params): DomPdfInstance
public function stockMinimoExcel(array $params): StreamedResponse
```

**Claves de entrada leídas en este archivo:** `categoria_id`, `formato_pagina`, `orientation`, `pageSize`, `producto_id`, `ubicacion_id`

**Dependencias de aplicación:** [ObtenerStockMinimo](../../app/Repository/Queries/Inventario/Stock/ObtenerStockMinimo.php); [ObtenerStockPorProducto](../../app/Repository/Queries/Inventario/Stock/ObtenerStockPorProducto.php); [ColumnaExcel](../../app/Support/Barcode/Support/Excel/ColumnaExcel.php); [GeneradorExcel](../../app/Support/Barcode/Support/Excel/GeneradorExcel.php); [HotelInfo](../../app/Support/Barcode/Support/HotelInfo.php); [LayoutPdf](../../app/Support/Barcode/Support/Pdf/LayoutPdf.php); [Orientacion](../../app/Support/Barcode/Support/Pdf/Orientacion.php); [TamanoPapel](../../app/Support/Barcode/Support/Pdf/TamanoPapel.php); [TiposReporte](../../app/Support/Barcode/Support/Pdf/TiposReporte.php); [ReportePaginador](../../app/Support/Barcode/Support/ReportePaginador.php)

**Expresiones observadas (número de línea del corte):**

```php
55: 'totalStock' => $stock->sum('stockDisponible'),
56: 'totalCuarentena' => $stock->sum('stockCuarentena'),
57: 'totalRegistros' => $stock->count(),
121: 'totalCriticos' => $stock->count(),
122: 'totalStockActual' => $stock->sum('stockActual'),
123: 'totalPendiente' => $stock->sum('pendienteReplenish'),
```

## GenerarReporteTrazabilidadInventarioAction

**Fuente:** [app/Actions/Inventario/Reportes/GenerarReporteTrazabilidadInventarioAction.php](../../app/Actions/Inventario/Reportes/GenerarReporteTrazabilidadInventarioAction.php)

**Contrato público:**

```php
public function pdf(array $params): DomPdfInstance
```

**Claves de entrada leídas en este archivo:** `formato_pagina`, `lote_id`, `orientation`, `pageSize`

**Dependencias de aplicación:** [TrazabilidadLoteHaciaAdelante](../../app/Repository/Queries/Inventario/Trazabilidad/TrazabilidadLoteHaciaAdelante.php); [HotelInfo](../../app/Support/Barcode/Support/HotelInfo.php); [LayoutPdf](../../app/Support/Barcode/Support/Pdf/LayoutPdf.php); [Orientacion](../../app/Support/Barcode/Support/Pdf/Orientacion.php); [TamanoPapel](../../app/Support/Barcode/Support/Pdf/TamanoPapel.php)

**Expresiones observadas (número de línea del corte):**

```php
// Cálculo/filtrado delegado; seguir dependencias.
```

## GenerarReporteValorizacionInventarioAction

**Fuente:** [app/Actions/Inventario/Reportes/GenerarReporteValorizacionInventarioAction.php](../../app/Actions/Inventario/Reportes/GenerarReporteValorizacionInventarioAction.php)

**Contrato público:**

```php
public function pdf(array $params): DomPdfInstance
public function excel(array $params): StreamedResponse
```

**Claves de entrada leídas en este archivo:** `formato_pagina`, `orientation`, `pageSize`, `ubicacion_id`

**Dependencias de aplicación:** [ObtenerValorizacionInventario](../../app/Repository/Queries/Inventario/Stock/ObtenerValorizacionInventario.php); [ObtenerMonedaBase](../../app/Repository/Queries/Shared/ObtenerMonedaBase.php); [ColumnaExcel](../../app/Support/Barcode/Support/Excel/ColumnaExcel.php); [GeneradorExcel](../../app/Support/Barcode/Support/Excel/GeneradorExcel.php); [HotelInfo](../../app/Support/Barcode/Support/HotelInfo.php); [LayoutPdf](../../app/Support/Barcode/Support/Pdf/LayoutPdf.php); [Orientacion](../../app/Support/Barcode/Support/Pdf/Orientacion.php); [TamanoPapel](../../app/Support/Barcode/Support/Pdf/TamanoPapel.php); [TiposReporte](../../app/Support/Barcode/Support/Pdf/TiposReporte.php); [ReportePaginador](../../app/Support/Barcode/Support/ReportePaginador.php)

**Expresiones observadas (número de línea del corte):**

```php
52: 'totalStock' => $items->sum('stockTotal'),
53: 'totalItems' => $items->count(),
```

## GenerarReporteOperacionHoteleraAction

**Fuente:** [app/Actions/Limpieza/Reportes/GenerarReporteOperacionHoteleraAction.php](../../app/Actions/Limpieza/Reportes/GenerarReporteOperacionHoteleraAction.php)

**Contrato público:**

```php
public function pdf(array $params = []): DomPdfInstance
```

**Claves de entrada leídas en este archivo:** `orientation`, `pageSize`, `reporte`

**Dependencias de aplicación:** [ObtenerReporteOperacionHoteleraQuery](../../app/Repository/Queries/Limpieza/Reportes/ObtenerReporteOperacionHoteleraQuery.php); [HotelInfo](../../app/Support/Barcode/Support/HotelInfo.php)

**Expresiones observadas (número de línea del corte):**

```php
// Cálculo/filtrado delegado; seguir dependencias.
```

## GenerarHistoricoPreciosExcelAction

**Fuente:** [app/Actions/Servicios/Reportes/GenerarHistoricoPreciosExcelAction.php](../../app/Actions/Servicios/Reportes/GenerarHistoricoPreciosExcelAction.php)

**Contrato público:**

```php
public function ejecutar(array $filtros = []): StreamedResponse
```

**Claves de entrada leídas en este archivo:** No se leen claves literales de filtros aquí; usar firma y dependencias.

**Dependencias de aplicación:** [EstadoGeneral](../../app/Enums/Shared/EstadoGeneral.php); [RegistrarAuditoriaReporte](../../app/Interactors/Reportes/RegistrarAuditoriaReporte.php); [ObtenerHistoricoServiciosPrecios](../../app/Repository/Queries/Servicios/ObtenerHistoricoServiciosPrecios.php); [ColumnaExcel](../../app/Support/Barcode/Support/Excel/ColumnaExcel.php); [GeneradorExcel](../../app/Support/Barcode/Support/Excel/GeneradorExcel.php)

**Expresiones observadas (número de línea del corte):**

```php
// Cálculo/filtrado delegado; seguir dependencias.
```

## GenerarHistoricoPreciosPdfAction

**Fuente:** [app/Actions/Servicios/Reportes/GenerarHistoricoPreciosPdfAction.php](../../app/Actions/Servicios/Reportes/GenerarHistoricoPreciosPdfAction.php)

**Contrato público:**

```php
public function ejecutar(array $filtros = []): Response
```

**Claves de entrada leídas en este archivo:** No se leen claves literales de filtros aquí; usar firma y dependencias.

**Dependencias de aplicación:** [RegistrarAuditoriaReporte](../../app/Interactors/Reportes/RegistrarAuditoriaReporte.php); [ObtenerHistoricoServiciosPrecios](../../app/Repository/Queries/Servicios/ObtenerHistoricoServiciosPrecios.php); [HotelInfo](../../app/Support/Barcode/Support/HotelInfo.php); [LayoutPdf](../../app/Support/Barcode/Support/Pdf/LayoutPdf.php); [ReportePaginador](../../app/Support/Barcode/Support/ReportePaginador.php)

**Expresiones observadas (número de línea del corte):**

```php
31: $filtrosTipados = array_filter($filtros, fn (string $key) => in_array($key, ['servicio_id', 'moneda_id', 'estado', 'categoria_id'], true), ARRAY_FILTER_USE_KEY);
97: return array_values(array_filter($chunks, fn ($c) => count($c) > 0));
```

## ParsearFecha

**Fuente:** [app/Actions/Shared/ParsearFecha.php](../../app/Actions/Shared/ParsearFecha.php)

**Contrato público:**

```php
public function ejecutar(?string $fecha, CarbonInterface $default): CarbonInterface
```

**Claves de entrada leídas en este archivo:** No se leen claves literales de filtros aquí; usar firma y dependencias.

**Dependencias de aplicación:** Sin referencia local identificada por el extractor.

**Expresiones observadas (número de línea del corte):**

```php
// Cálculo/filtrado delegado; seguir dependencias.
```

## ActivoFiltrosData

**Fuente:** [app/BusinessLogic/Activos/Data/ActivoFiltrosData.php](../../app/BusinessLogic/Activos/Data/ActivoFiltrosData.php)

**Contrato público:**

```php
public static function fromArray(array $input): self
public function toArray(): array
```

**Claves de entrada leídas en este archivo:** No se leen claves literales de filtros aquí; usar firma y dependencias.

**Dependencias de aplicación:** Sin referencia local identificada por el extractor.

**Expresiones observadas (número de línea del corte):**

```php
// Cálculo/filtrado delegado; seguir dependencias.
```

## EtiquetaProductoData

**Fuente:** [app/BusinessLogic/Catalogos/Data/EtiquetaProductoData.php](../../app/BusinessLogic/Catalogos/Data/EtiquetaProductoData.php)

**Contrato público:**

```php
public function toArray(): array
```

**Claves de entrada leídas en este archivo:** No se leen claves literales de filtros aquí; usar firma y dependencias.

**Dependencias de aplicación:** Sin referencia local identificada por el extractor.

**Expresiones observadas (número de línea del corte):**

```php
// Cálculo/filtrado delegado; seguir dependencias.
```

## CotizacionItemReporteData

**Fuente:** [app/BusinessLogic/Compras/Data/Cotizaciones/CotizacionItemReporteData.php](../../app/BusinessLogic/Compras/Data/Cotizaciones/CotizacionItemReporteData.php)

**Contrato público:**

```php
// Consultar fuente para constructor u operaciones heredadas.
```

**Claves de entrada leídas en este archivo:** No se leen claves literales de filtros aquí; usar firma y dependencias.

**Dependencias de aplicación:** [ProductoReporteData](../../app/BusinessLogic/Compras/Data/Shared/ProductoReporteData.php); [VarianteReporteData](../../app/BusinessLogic/Compras/Data/Shared/VarianteReporteData.php)

**Expresiones observadas (número de línea del corte):**

```php
// Cálculo/filtrado delegado; seguir dependencias.
```

## CotizacionReporteData

**Fuente:** [app/BusinessLogic/Compras/Data/Cotizaciones/CotizacionReporteData.php](../../app/BusinessLogic/Compras/Data/Cotizaciones/CotizacionReporteData.php)

**Contrato público:**

```php
// Consultar fuente para constructor u operaciones heredadas.
```

**Claves de entrada leídas en este archivo:** No se leen claves literales de filtros aquí; usar firma y dependencias.

**Dependencias de aplicación:** [MonedaReporteData](../../app/BusinessLogic/Compras/Data/Shared/MonedaReporteData.php); [ProveedorReporteData](../../app/BusinessLogic/Compras/Data/Shared/ProveedorReporteData.php); [SolicitudReporteData](../../app/BusinessLogic/Compras/Data/Solicitudes/SolicitudReporteData.php)

**Expresiones observadas (número de línea del corte):**

```php
// Cálculo/filtrado delegado; seguir dependencias.
```

## DevolucionItemReporteData

**Fuente:** [app/BusinessLogic/Compras/Data/Devoluciones/DevolucionItemReporteData.php](../../app/BusinessLogic/Compras/Data/Devoluciones/DevolucionItemReporteData.php)

**Contrato público:**

```php
// Consultar fuente para constructor u operaciones heredadas.
```

**Claves de entrada leídas en este archivo:** No se leen claves literales de filtros aquí; usar firma y dependencias.

**Dependencias de aplicación:** [ProductoReporteData](../../app/BusinessLogic/Compras/Data/Shared/ProductoReporteData.php); [ValorReporteData](../../app/BusinessLogic/Compras/Data/Shared/ValorReporteData.php); [VarianteReporteData](../../app/BusinessLogic/Compras/Data/Shared/VarianteReporteData.php)

**Expresiones observadas (número de línea del corte):**

```php
// Cálculo/filtrado delegado; seguir dependencias.
```

## DevolucionReporteData

**Fuente:** [app/BusinessLogic/Compras/Data/Devoluciones/DevolucionReporteData.php](../../app/BusinessLogic/Compras/Data/Devoluciones/DevolucionReporteData.php)

**Contrato público:**

```php
// Consultar fuente para constructor u operaciones heredadas.
```

**Claves de entrada leídas en este archivo:** No se leen claves literales de filtros aquí; usar firma y dependencias.

**Dependencias de aplicación:** [ColaboradorReporteData](../../app/BusinessLogic/Compras/Data/Shared/ColaboradorReporteData.php); [EstadoReporteData](../../app/BusinessLogic/Compras/Data/Shared/EstadoReporteData.php)

**Expresiones observadas (número de línea del corte):**

```php
// Cálculo/filtrado delegado; seguir dependencias.
```

## OrdenCompraItemReporteData

**Fuente:** [app/BusinessLogic/Compras/Data/OrdenesCompra/OrdenCompraItemReporteData.php](../../app/BusinessLogic/Compras/Data/OrdenesCompra/OrdenCompraItemReporteData.php)

**Contrato público:**

```php
// Consultar fuente para constructor u operaciones heredadas.
```

**Claves de entrada leídas en este archivo:** No se leen claves literales de filtros aquí; usar firma y dependencias.

**Dependencias de aplicación:** [ProductoReporteData](../../app/BusinessLogic/Compras/Data/Shared/ProductoReporteData.php); [ValorReporteData](../../app/BusinessLogic/Compras/Data/Shared/ValorReporteData.php); [VarianteReporteData](../../app/BusinessLogic/Compras/Data/Shared/VarianteReporteData.php)

**Expresiones observadas (número de línea del corte):**

```php
// Cálculo/filtrado delegado; seguir dependencias.
```

## OrdenCompraReporteData

**Fuente:** [app/BusinessLogic/Compras/Data/OrdenesCompra/OrdenCompraReporteData.php](../../app/BusinessLogic/Compras/Data/OrdenesCompra/OrdenCompraReporteData.php)

**Contrato público:**

```php
// Consultar fuente para constructor u operaciones heredadas.
```

**Claves de entrada leídas en este archivo:** No se leen claves literales de filtros aquí; usar firma y dependencias.

**Dependencias de aplicación:** [CotizacionReporteData](../../app/BusinessLogic/Compras/Data/Cotizaciones/CotizacionReporteData.php); [EstadoReporteData](../../app/BusinessLogic/Compras/Data/Shared/EstadoReporteData.php); [ProveedorReporteData](../../app/BusinessLogic/Compras/Data/Shared/ProveedorReporteData.php); [ValorReporteData](../../app/BusinessLogic/Compras/Data/Shared/ValorReporteData.php); [SolicitudReporteData](../../app/BusinessLogic/Compras/Data/Solicitudes/SolicitudReporteData.php)

**Expresiones observadas (número de línea del corte):**

```php
// Cálculo/filtrado delegado; seguir dependencias.
```

## RecepcionItemReporteData

**Fuente:** [app/BusinessLogic/Compras/Data/Recepciones/RecepcionItemReporteData.php](../../app/BusinessLogic/Compras/Data/Recepciones/RecepcionItemReporteData.php)

**Contrato público:**

```php
// Consultar fuente para constructor u operaciones heredadas.
```

**Claves de entrada leídas en este archivo:** No se leen claves literales de filtros aquí; usar firma y dependencias.

**Dependencias de aplicación:** [ProductoReporteData](../../app/BusinessLogic/Compras/Data/Shared/ProductoReporteData.php); [ValorReporteData](../../app/BusinessLogic/Compras/Data/Shared/ValorReporteData.php); [VarianteReporteData](../../app/BusinessLogic/Compras/Data/Shared/VarianteReporteData.php)

**Expresiones observadas (número de línea del corte):**

```php
// Cálculo/filtrado delegado; seguir dependencias.
```

## RecepcionReporteData

**Fuente:** [app/BusinessLogic/Compras/Data/Recepciones/RecepcionReporteData.php](../../app/BusinessLogic/Compras/Data/Recepciones/RecepcionReporteData.php)

**Contrato público:**

```php
// Consultar fuente para constructor u operaciones heredadas.
```

**Claves de entrada leídas en este archivo:** No se leen claves literales de filtros aquí; usar firma y dependencias.

**Dependencias de aplicación:** [OrdenCompraReporteData](../../app/BusinessLogic/Compras/Data/OrdenesCompra/OrdenCompraReporteData.php); [ColaboradorReporteData](../../app/BusinessLogic/Compras/Data/Shared/ColaboradorReporteData.php); [EstadoReporteData](../../app/BusinessLogic/Compras/Data/Shared/EstadoReporteData.php)

**Expresiones observadas (número de línea del corte):**

```php
// Cálculo/filtrado delegado; seguir dependencias.
```

## AnalisisPrecioHistoricoReporteData

**Fuente:** [app/BusinessLogic/Compras/Data/Reportes/AnalisisPrecioHistoricoReporteData.php](../../app/BusinessLogic/Compras/Data/Reportes/AnalisisPrecioHistoricoReporteData.php)

**Contrato público:**

```php
public function toArray(): array
```

**Claves de entrada leídas en este archivo:** No se leen claves literales de filtros aquí; usar firma y dependencias.

**Dependencias de aplicación:** Sin referencia local identificada por el extractor.

**Expresiones observadas (número de línea del corte):**

```php
// Cálculo/filtrado delegado; seguir dependencias.
```

## DevolucionesProveedorReporteData

**Fuente:** [app/BusinessLogic/Compras/Data/Reportes/DevolucionesProveedorReporteData.php](../../app/BusinessLogic/Compras/Data/Reportes/DevolucionesProveedorReporteData.php)

**Contrato público:**

```php
public function toArray(): array
```

**Claves de entrada leídas en este archivo:** No se leen claves literales de filtros aquí; usar firma y dependencias.

**Dependencias de aplicación:** Sin referencia local identificada por el extractor.

**Expresiones observadas (número de línea del corte):**

```php
// Cálculo/filtrado delegado; seguir dependencias.
```

## RankingProveedoresReporteData

**Fuente:** [app/BusinessLogic/Compras/Data/Reportes/RankingProveedoresReporteData.php](../../app/BusinessLogic/Compras/Data/Reportes/RankingProveedoresReporteData.php)

**Contrato público:**

```php
public function toArray(): array
```

**Claves de entrada leídas en este archivo:** No se leen claves literales de filtros aquí; usar firma y dependencias.

**Dependencias de aplicación:** Sin referencia local identificada por el extractor.

**Expresiones observadas (número de línea del corte):**

```php
// Cálculo/filtrado delegado; seguir dependencias.
```

## RecepcionesPorProveedorReporteData

**Fuente:** [app/BusinessLogic/Compras/Data/Reportes/RecepcionesPorProveedorReporteData.php](../../app/BusinessLogic/Compras/Data/Reportes/RecepcionesPorProveedorReporteData.php)

**Contrato público:**

```php
public function toArray(): array
```

**Claves de entrada leídas en este archivo:** No se leen claves literales de filtros aquí; usar firma y dependencias.

**Dependencias de aplicación:** Sin referencia local identificada por el extractor.

**Expresiones observadas (número de línea del corte):**

```php
// Cálculo/filtrado delegado; seguir dependencias.
```

## ResumenDepartamentosReporteData

**Fuente:** [app/BusinessLogic/Compras/Data/Reportes/ResumenDepartamentosReporteData.php](../../app/BusinessLogic/Compras/Data/Reportes/ResumenDepartamentosReporteData.php)

**Contrato público:**

```php
public function toArray(): array
```

**Claves de entrada leídas en este archivo:** No se leen claves literales de filtros aquí; usar firma y dependencias.

**Dependencias de aplicación:** Sin referencia local identificada por el extractor.

**Expresiones observadas (número de línea del corte):**

```php
// Cálculo/filtrado delegado; seguir dependencias.
```

## RotacionComprasReporteData

**Fuente:** [app/BusinessLogic/Compras/Data/Reportes/RotacionComprasReporteData.php](../../app/BusinessLogic/Compras/Data/Reportes/RotacionComprasReporteData.php)

**Contrato público:**

```php
public function toArray(): array
```

**Claves de entrada leídas en este archivo:** No se leen claves literales de filtros aquí; usar firma y dependencias.

**Dependencias de aplicación:** Sin referencia local identificada por el extractor.

**Expresiones observadas (número de línea del corte):**

```php
// Cálculo/filtrado delegado; seguir dependencias.
```

## SeguimientoOrdenCompraReporteData

**Fuente:** [app/BusinessLogic/Compras/Data/Reportes/SeguimientoOrdenCompraReporteData.php](../../app/BusinessLogic/Compras/Data/Reportes/SeguimientoOrdenCompraReporteData.php)

**Contrato público:**

```php
public function toArray(): array
```

**Claves de entrada leídas en este archivo:** No se leen claves literales de filtros aquí; usar firma y dependencias.

**Dependencias de aplicación:** Sin referencia local identificada por el extractor.

**Expresiones observadas (número de línea del corte):**

```php
// Cálculo/filtrado delegado; seguir dependencias.
```

## SolicitudesEstadoReporteData

**Fuente:** [app/BusinessLogic/Compras/Data/Reportes/SolicitudesEstadoReporteData.php](../../app/BusinessLogic/Compras/Data/Reportes/SolicitudesEstadoReporteData.php)

**Contrato público:**

```php
public function toArray(): array
```

**Claves de entrada leídas en este archivo:** No se leen claves literales de filtros aquí; usar firma y dependencias.

**Dependencias de aplicación:** [Solicitud](../../app/Repository/Models/Compras/Solicitud.php)

**Expresiones observadas (número de línea del corte):**

```php
// Cálculo/filtrado delegado; seguir dependencias.
```

## TiemposEntregaReporteData

**Fuente:** [app/BusinessLogic/Compras/Data/Reportes/TiemposEntregaReporteData.php](../../app/BusinessLogic/Compras/Data/Reportes/TiemposEntregaReporteData.php)

**Contrato público:**

```php
public function toArray(): array
```

**Claves de entrada leídas en este archivo:** No se leen claves literales de filtros aquí; usar firma y dependencias.

**Dependencias de aplicación:** Sin referencia local identificada por el extractor.

**Expresiones observadas (número de línea del corte):**

```php
// Cálculo/filtrado delegado; seguir dependencias.
```

## TrazabilidadCompletaReporteData

**Fuente:** [app/BusinessLogic/Compras/Data/Reportes/TrazabilidadCompletaReporteData.php](../../app/BusinessLogic/Compras/Data/Reportes/TrazabilidadCompletaReporteData.php)

**Contrato público:**

```php
public function toArray(): array
```

**Claves de entrada leídas en este archivo:** No se leen claves literales de filtros aquí; usar firma y dependencias.

**Dependencias de aplicación:** Sin referencia local identificada por el extractor.

**Expresiones observadas (número de línea del corte):**

```php
// Cálculo/filtrado delegado; seguir dependencias.
```

## ValorizacionCategoriaReporteData

**Fuente:** [app/BusinessLogic/Compras/Data/Reportes/ValorizacionCategoriaReporteData.php](../../app/BusinessLogic/Compras/Data/Reportes/ValorizacionCategoriaReporteData.php)

**Contrato público:**

```php
public function toArray(): array
```

**Claves de entrada leídas en este archivo:** No se leen claves literales de filtros aquí; usar firma y dependencias.

**Dependencias de aplicación:** Sin referencia local identificada por el extractor.

**Expresiones observadas (número de línea del corte):**

```php
// Cálculo/filtrado delegado; seguir dependencias.
```

## ColaboradorReporteData

**Fuente:** [app/BusinessLogic/Compras/Data/Shared/ColaboradorReporteData.php](../../app/BusinessLogic/Compras/Data/Shared/ColaboradorReporteData.php)

**Contrato público:**

```php
// Consultar fuente para constructor u operaciones heredadas.
```

**Claves de entrada leídas en este archivo:** No se leen claves literales de filtros aquí; usar firma y dependencias.

**Dependencias de aplicación:** Sin referencia local identificada por el extractor.

**Expresiones observadas (número de línea del corte):**

```php
// Cálculo/filtrado delegado; seguir dependencias.
```

## DepartamentoReporteData

**Fuente:** [app/BusinessLogic/Compras/Data/Shared/DepartamentoReporteData.php](../../app/BusinessLogic/Compras/Data/Shared/DepartamentoReporteData.php)

**Contrato público:**

```php
// Consultar fuente para constructor u operaciones heredadas.
```

**Claves de entrada leídas en este archivo:** No se leen claves literales de filtros aquí; usar firma y dependencias.

**Dependencias de aplicación:** Sin referencia local identificada por el extractor.

**Expresiones observadas (número de línea del corte):**

```php
// Cálculo/filtrado delegado; seguir dependencias.
```

## EstadoReporteData

**Fuente:** [app/BusinessLogic/Compras/Data/Shared/EstadoReporteData.php](../../app/BusinessLogic/Compras/Data/Shared/EstadoReporteData.php)

**Contrato público:**

```php
public function label(): string
```

**Claves de entrada leídas en este archivo:** No se leen claves literales de filtros aquí; usar firma y dependencias.

**Dependencias de aplicación:** Sin referencia local identificada por el extractor.

**Expresiones observadas (número de línea del corte):**

```php
// Cálculo/filtrado delegado; seguir dependencias.
```

## MonedaReporteData

**Fuente:** [app/BusinessLogic/Compras/Data/Shared/MonedaReporteData.php](../../app/BusinessLogic/Compras/Data/Shared/MonedaReporteData.php)

**Contrato público:**

```php
// Consultar fuente para constructor u operaciones heredadas.
```

**Claves de entrada leídas en este archivo:** No se leen claves literales de filtros aquí; usar firma y dependencias.

**Dependencias de aplicación:** Sin referencia local identificada por el extractor.

**Expresiones observadas (número de línea del corte):**

```php
// Cálculo/filtrado delegado; seguir dependencias.
```

## PersonaReporteData

**Fuente:** [app/BusinessLogic/Compras/Data/Shared/PersonaReporteData.php](../../app/BusinessLogic/Compras/Data/Shared/PersonaReporteData.php)

**Contrato público:**

```php
// Consultar fuente para constructor u operaciones heredadas.
```

**Claves de entrada leídas en este archivo:** No se leen claves literales de filtros aquí; usar firma y dependencias.

**Dependencias de aplicación:** Sin referencia local identificada por el extractor.

**Expresiones observadas (número de línea del corte):**

```php
// Cálculo/filtrado delegado; seguir dependencias.
```

## ProductoReporteData

**Fuente:** [app/BusinessLogic/Compras/Data/Shared/ProductoReporteData.php](../../app/BusinessLogic/Compras/Data/Shared/ProductoReporteData.php)

**Contrato público:**

```php
// Consultar fuente para constructor u operaciones heredadas.
```

**Claves de entrada leídas en este archivo:** No se leen claves literales de filtros aquí; usar firma y dependencias.

**Dependencias de aplicación:** Sin referencia local identificada por el extractor.

**Expresiones observadas (número de línea del corte):**

```php
// Cálculo/filtrado delegado; seguir dependencias.
```

## ProveedorReporteData

**Fuente:** [app/BusinessLogic/Compras/Data/Shared/ProveedorReporteData.php](../../app/BusinessLogic/Compras/Data/Shared/ProveedorReporteData.php)

**Contrato público:**

```php
// Consultar fuente para constructor u operaciones heredadas.
```

**Claves de entrada leídas en este archivo:** No se leen claves literales de filtros aquí; usar firma y dependencias.

**Dependencias de aplicación:** Sin referencia local identificada por el extractor.

**Expresiones observadas (número de línea del corte):**

```php
// Cálculo/filtrado delegado; seguir dependencias.
```

## ValorReporteData

**Fuente:** [app/BusinessLogic/Compras/Data/Shared/ValorReporteData.php](../../app/BusinessLogic/Compras/Data/Shared/ValorReporteData.php)

**Contrato público:**

```php
// Consultar fuente para constructor u operaciones heredadas.
```

**Claves de entrada leídas en este archivo:** No se leen claves literales de filtros aquí; usar firma y dependencias.

**Dependencias de aplicación:** Sin referencia local identificada por el extractor.

**Expresiones observadas (número de línea del corte):**

```php
// Cálculo/filtrado delegado; seguir dependencias.
```

## VarianteReporteData

**Fuente:** [app/BusinessLogic/Compras/Data/Shared/VarianteReporteData.php](../../app/BusinessLogic/Compras/Data/Shared/VarianteReporteData.php)

**Contrato público:**

```php
// Consultar fuente para constructor u operaciones heredadas.
```

**Claves de entrada leídas en este archivo:** No se leen claves literales de filtros aquí; usar firma y dependencias.

**Dependencias de aplicación:** Sin referencia local identificada por el extractor.

**Expresiones observadas (número de línea del corte):**

```php
// Cálculo/filtrado delegado; seguir dependencias.
```

## SolicitudItemReporteData

**Fuente:** [app/BusinessLogic/Compras/Data/Solicitudes/SolicitudItemReporteData.php](../../app/BusinessLogic/Compras/Data/Solicitudes/SolicitudItemReporteData.php)

**Contrato público:**

```php
// Consultar fuente para constructor u operaciones heredadas.
```

**Claves de entrada leídas en este archivo:** No se leen claves literales de filtros aquí; usar firma y dependencias.

**Dependencias de aplicación:** [ProductoReporteData](../../app/BusinessLogic/Compras/Data/Shared/ProductoReporteData.php); [VarianteReporteData](../../app/BusinessLogic/Compras/Data/Shared/VarianteReporteData.php)

**Expresiones observadas (número de línea del corte):**

```php
// Cálculo/filtrado delegado; seguir dependencias.
```

## SolicitudReporteData

**Fuente:** [app/BusinessLogic/Compras/Data/Solicitudes/SolicitudReporteData.php](../../app/BusinessLogic/Compras/Data/Solicitudes/SolicitudReporteData.php)

**Contrato público:**

```php
// Consultar fuente para constructor u operaciones heredadas.
```

**Claves de entrada leídas en este archivo:** No se leen claves literales de filtros aquí; usar firma y dependencias.

**Dependencias de aplicación:** [CotizacionReporteData](../../app/BusinessLogic/Compras/Data/Cotizaciones/CotizacionReporteData.php); [ColaboradorReporteData](../../app/BusinessLogic/Compras/Data/Shared/ColaboradorReporteData.php); [DepartamentoReporteData](../../app/BusinessLogic/Compras/Data/Shared/DepartamentoReporteData.php); [EstadoReporteData](../../app/BusinessLogic/Compras/Data/Shared/EstadoReporteData.php)

**Expresiones observadas (número de línea del corte):**

```php
// Cálculo/filtrado delegado; seguir dependencias.
```

## RotacionProductoData

**Fuente:** [app/BusinessLogic/Inventario/Data/Gestion/RotacionProductoData.php](../../app/BusinessLogic/Inventario/Data/Gestion/RotacionProductoData.php)

**Contrato público:**

```php
// Consultar fuente para constructor u operaciones heredadas.
```

**Claves de entrada leídas en este archivo:** No se leen claves literales de filtros aquí; usar firma y dependencias.

**Dependencias de aplicación:** Sin referencia local identificada por el extractor.

**Expresiones observadas (número de línea del corte):**

```php
// Cálculo/filtrado delegado; seguir dependencias.
```

## LoteAlertaData

**Fuente:** [app/BusinessLogic/Inventario/Data/Lotes/LoteAlertaData.php](../../app/BusinessLogic/Inventario/Data/Lotes/LoteAlertaData.php)

**Contrato público:**

```php
// Consultar fuente para constructor u operaciones heredadas.
```

**Claves de entrada leídas en este archivo:** No se leen claves literales de filtros aquí; usar firma y dependencias.

**Dependencias de aplicación:** [EstadoLote](../../app/Enums/Inventario/EstadoLote.php)

**Expresiones observadas (número de línea del corte):**

```php
// Cálculo/filtrado delegado; seguir dependencias.
```

## MermaDetalleData

**Fuente:** [app/BusinessLogic/Inventario/Data/Mermas/MermaDetalleData.php](../../app/BusinessLogic/Inventario/Data/Mermas/MermaDetalleData.php)

**Contrato público:**

```php
// Consultar fuente para constructor u operaciones heredadas.
```

**Claves de entrada leídas en este archivo:** No se leen claves literales de filtros aquí; usar firma y dependencias.

**Dependencias de aplicación:** Sin referencia local identificada por el extractor.

**Expresiones observadas (número de línea del corte):**

```php
// Cálculo/filtrado delegado; seguir dependencias.
```

## CostoVentasData

**Fuente:** [app/BusinessLogic/Inventario/Data/Stock/CostoVentasData.php](../../app/BusinessLogic/Inventario/Data/Stock/CostoVentasData.php)

**Contrato público:**

```php
// Consultar fuente para constructor u operaciones heredadas.
```

**Claves de entrada leídas en este archivo:** No se leen claves literales de filtros aquí; usar firma y dependencias.

**Dependencias de aplicación:** Sin referencia local identificada por el extractor.

**Expresiones observadas (número de línea del corte):**

```php
// Cálculo/filtrado delegado; seguir dependencias.
```

## StockMinimoData

**Fuente:** [app/BusinessLogic/Inventario/Data/Stock/StockMinimoData.php](../../app/BusinessLogic/Inventario/Data/Stock/StockMinimoData.php)

**Contrato público:**

```php
// Consultar fuente para constructor u operaciones heredadas.
```

**Claves de entrada leídas en este archivo:** No se leen claves literales de filtros aquí; usar firma y dependencias.

**Dependencias de aplicación:** Sin referencia local identificada por el extractor.

**Expresiones observadas (número de línea del corte):**

```php
// Cálculo/filtrado delegado; seguir dependencias.
```

## StockProductoData

**Fuente:** [app/BusinessLogic/Inventario/Data/Stock/StockProductoData.php](../../app/BusinessLogic/Inventario/Data/Stock/StockProductoData.php)

**Contrato público:**

```php
// Consultar fuente para constructor u operaciones heredadas.
```

**Claves de entrada leídas en este archivo:** No se leen claves literales de filtros aquí; usar firma y dependencias.

**Dependencias de aplicación:** Sin referencia local identificada por el extractor.

**Expresiones observadas (número de línea del corte):**

```php
// Cálculo/filtrado delegado; seguir dependencias.
```

## ValorizacionCategoriaData

**Fuente:** [app/BusinessLogic/Inventario/Data/Stock/ValorizacionCategoriaData.php](../../app/BusinessLogic/Inventario/Data/Stock/ValorizacionCategoriaData.php)

**Contrato público:**

```php
// Consultar fuente para constructor u operaciones heredadas.
```

**Claves de entrada leídas en este archivo:** No se leen claves literales de filtros aquí; usar firma y dependencias.

**Dependencias de aplicación:** Sin referencia local identificada por el extractor.

**Expresiones observadas (número de línea del corte):**

```php
// Cálculo/filtrado delegado; seguir dependencias.
```

## MovimientoTrazabilidadData

**Fuente:** [app/BusinessLogic/Inventario/Data/Trazabilidad/MovimientoTrazabilidadData.php](../../app/BusinessLogic/Inventario/Data/Trazabilidad/MovimientoTrazabilidadData.php)

**Contrato público:**

```php
// Consultar fuente para constructor u operaciones heredadas.
```

**Claves de entrada leídas en este archivo:** No se leen claves literales de filtros aquí; usar firma y dependencias.

**Dependencias de aplicación:** Sin referencia local identificada por el extractor.

**Expresiones observadas (número de línea del corte):**

```php
// Cálculo/filtrado delegado; seguir dependencias.
```

## TrazabilidadAdelanteData

**Fuente:** [app/BusinessLogic/Inventario/Data/Trazabilidad/TrazabilidadAdelanteData.php](../../app/BusinessLogic/Inventario/Data/Trazabilidad/TrazabilidadAdelanteData.php)

**Contrato público:**

```php
// Consultar fuente para constructor u operaciones heredadas.
```

**Claves de entrada leídas en este archivo:** No se leen claves literales de filtros aquí; usar firma y dependencias.

**Dependencias de aplicación:** [LoteAlertaData](../../app/BusinessLogic/Inventario/Data/Lotes/LoteAlertaData.php)

**Expresiones observadas (número de línea del corte):**

```php
// Cálculo/filtrado delegado; seguir dependencias.
```

## ConvertirMoneda

**Fuente:** [app/BusinessLogic/Monedas/ConvertirMoneda.php](../../app/BusinessLogic/Monedas/ConvertirMoneda.php)

**Contrato público:**

```php
public function aBase(float $monto, ?int $monedaId): float
public function desdeBase(float $monto, ?int $monedaId): float
public function entre(float $monto, ?int $monedaOrigenId, ?int $monedaDestinoId): float
```

**Claves de entrada leídas en este archivo:** No se leen claves literales de filtros aquí; usar firma y dependencias.

**Dependencias de aplicación:** [ObtenerMonedaPorIdQuery](../../app/Repository/Queries/Monedas/ObtenerMonedaPorIdQuery.php); [ObtenerTasaCambioQuery](../../app/Repository/Queries/Monedas/ObtenerTasaCambioQuery.php)

**Expresiones observadas (número de línea del corte):**

```php
42: return round($monto, 2);
49: return round($monto, 2);
52: return round($this->calcularConversion(
63: return round($monto, 2);
77: return round($monto * (float) $directa->tasa, 2);
81: return round($monto / (float) $inversa->tasa, 2);
```

## CalcularReportesRestaurante

**Fuente:** [app/BusinessLogic/Restaurante/Reportes/CalcularReportesRestaurante.php](../../app/BusinessLogic/Restaurante/Reportes/CalcularReportesRestaurante.php)

**Contrato público:**

```php
public function calcular(Collection $pedidos, Collection $pedidoItems): array
```

**Claves de entrada leídas en este archivo:** No se leen claves literales de filtros aquí; usar firma y dependencias.

**Dependencias de aplicación:** [EstadoPedido](../../app/Enums/Restaurante/EstadoPedido.php)

**Expresiones observadas (número de línea del corte):**

```php
30: $totalPedidos = $pedidos->count();
32: $sumTotal = $vigentes->sum('subtotal');
35: $pedidosPagados = $pedidos->filter(fn ($p) => ($p->estado instanceof EstadoPedido ? $p->estado->value : $p->estado) === EstadoPedido::PAGADO->value)->count();
40: })->count();
44: 'total_facturado' => round($totalFacturado, 2),
51: ->groupBy(fn (stdClass $item): string => isset($item->plato_id) ? 'plato:'.$item->plato_id : (isset($item->producto_variante_id) ? 'variante:'.$item->producto_variante_id : 'producto:'.($item->producto_id ?? 'sin-identificar')))
59: $cantSum = $grupo->sum('cantidad');
60: $totSum = $grupo->sum('subtotal');
65: 'total' => is_numeric($totSum) ? round((float) $totSum, 2) : 0.0,
75: ->groupBy(fn (stdClass $item): string => (string) ($item->categoria_nombre ?? 'Sin categoría'))
77: $cantSum = $grupo->sum('cantidad');
78: $totSum = $grupo->sum('subtotal');
83: 'total' => is_numeric($totSum) ? round((float) $totSum, 2) : 0.0,
```

## ReporteActivoController

**Fuente:** [app/Http/Controllers/Activos/ReporteActivoController.php](../../app/Http/Controllers/Activos/ReporteActivoController.php)

**Contrato público:**

```php
public function inventarioGeneralPdf(Request $request): Response|StreamedResponse|JsonResponse
public function inventarioGeneralExcel(Request $request): StreamedResponse
public function fichaActivoPdf(Request $request, Activo $activo): Response
public function fichaMantenimientoPdf(Request $request, ActivoMantenimiento $mantenimiento): Response
public function etiquetasPdf(Request $request): Response|StreamedResponse|JsonResponse
public function porUbicacionPdf(Request $request): Response|StreamedResponse|JsonResponse
public function historialMovimientosPdf(Request $request): Response|StreamedResponse|JsonResponse
public function enMantenimientoPdf(Request $request): Response|StreamedResponse|JsonResponse
public function garantiasProximasPdf(Request $request): Response|StreamedResponse|JsonResponse
public function dadosDeBajaPdf(Request $request): Response|StreamedResponse|JsonResponse
public function extraviadosPdf(Request $request): Response|StreamedResponse|JsonResponse
public function sinAsignacionPdf(Request $request): Response|StreamedResponse|JsonResponse
public function mantenimientosVencidosPdf(Request $request): Response|StreamedResponse|JsonResponse
public function hojaHabitacionPdf(Request $request, string $tipo = 'habitacion', int $id = 0): Response|StreamedResponse|JsonResponse
```

**Claves de entrada leídas en este archivo:** No se leen claves literales de filtros aquí; usar firma y dependencias.

**Dependencias de aplicación:** [ReporteController](../../app/Http/Controllers/ReporteController.php); [GenerarReporteActivo](../../app/Interactors/Activos/Reportes/GenerarReporteActivo.php); [Activo](../../app/Repository/Models/Activos/Activo.php); [ActivoMantenimiento](../../app/Repository/Models/Activos/ActivoMantenimiento.php)

**Expresiones observadas (número de línea del corte):**

```php
// Cálculo/filtrado delegado; seguir dependencias.
```

## ReporteCompraController

**Fuente:** [app/Http/Controllers/Compras/ReporteCompraController.php](../../app/Http/Controllers/Compras/ReporteCompraController.php)

**Contrato público:**

```php
public function imprimirCotizacion(Cotizacion $cotizacion): Response
public function imprimirComparativa(Solicitud $solicitud): Response
public function imprimirSolicitud(Solicitud $solicitud): Response
public function imprimirOrdenCompra(OrdenCompra $ordenCompra): Response
public function imprimirRecepcion(RecepcionCompra $recepcion): Response
public function devolucion(DevolucionCompra $devolucion): Response
public function imprimirResumenDepartamentos(Request $request): Response|StreamedResponse|JsonResponse
public function rotacion(Request $request): Response|StreamedResponse|JsonResponse
public function tiemposEntrega(Request $request): Response|StreamedResponse|JsonResponse
public function solicitudesEstado(Request $request): Response|StreamedResponse|JsonResponse
public function seguimientoOc(Request $request): Response|StreamedResponse|JsonResponse
public function recepcionesPorProveedor(Request $request): Response|StreamedResponse|JsonResponse
public function analisisPrecio(Request $request): Response|StreamedResponse|JsonResponse
public function valorizacion(Request $request): Response|StreamedResponse|JsonResponse
public function rankingProveedores(Request $request): Response|StreamedResponse|JsonResponse
public function devoluciones(Request $request): Response|StreamedResponse|JsonResponse
public function trazabilidadCompleta(Solicitud $solicitud): Response
```

**Claves de entrada leídas en este archivo:** No se leen claves literales de filtros aquí; usar firma y dependencias.

**Dependencias de aplicación:** [ReporteController](../../app/Http/Controllers/ReporteController.php); [GenerarReporteCompra](../../app/Interactors/Compras/Reportes/GenerarReporteCompra.php); [Cotizacion](../../app/Repository/Models/Compras/Cotizacion.php); [DevolucionCompra](../../app/Repository/Models/Compras/DevolucionCompra.php); [OrdenCompra](../../app/Repository/Models/Compras/OrdenCompra.php); [RecepcionCompra](../../app/Repository/Models/Compras/RecepcionCompra.php); [Solicitud](../../app/Repository/Models/Compras/Solicitud.php)

**Expresiones observadas (número de línea del corte):**

```php
// Cálculo/filtrado delegado; seguir dependencias.
```

## ReporteFinancieroController

**Fuente:** [app/Http/Controllers/Financiero/ReporteFinancieroController.php](../../app/Http/Controllers/Financiero/ReporteFinancieroController.php)

**Contrato público:**

```php
public function cuentasCobrarPdf(Request $request, GenerarReporteFinanciero $reporte): Response|StreamedResponse|JsonResponse
public function facturacionVentasPdf(Request $request, GenerarReporteFinanciero $reporte): Response|StreamedResponse|JsonResponse
public function resumenEjecutivoPdf(Request $request, GenerarReporteFinanciero $reporte): Response
```

**Claves de entrada leídas en este archivo:** No se leen claves literales de filtros aquí; usar firma y dependencias.

**Dependencias de aplicación:** [ReporteController](../../app/Http/Controllers/ReporteController.php); [GenerarReporteFinanciero](../../app/Interactors/Reportes/Financiero/GenerarReporteFinanciero.php)

**Expresiones observadas (número de línea del corte):**

```php
// Cálculo/filtrado delegado; seguir dependencias.
```

## ReporteInventarioController

**Fuente:** [app/Http/Controllers/Inventario/ReporteInventarioController.php](../../app/Http/Controllers/Inventario/ReporteInventarioController.php)

**Contrato público:**

```php
public function stockPorProductoPdf(Request $request): Response|StreamedResponse|JsonResponse
public function stockPorProductoExcel(Request $request): StreamedResponse
public function movimientosPdf(Request $request): Response|StreamedResponse|JsonResponse
public function movimientosExcel(Request $request): StreamedResponse
public function cuarentenaPdf(Request $request): Response|StreamedResponse|JsonResponse
public function cuarentenaExcel(Request $request): StreamedResponse
public function proximosVencerPdf(Request $request): Response|StreamedResponse|JsonResponse
public function proximosVencerExcel(Request $request): StreamedResponse
public function mermasPdf(Request $request): Response|StreamedResponse|JsonResponse
public function mermasExcel(Request $request): StreamedResponse
public function valorizacionPdf(Request $request): Response|StreamedResponse|JsonResponse
public function valorizacionExcel(Request $request): StreamedResponse
public function rotacionPdf(Request $request): Response|StreamedResponse|JsonResponse
public function rotacionExcel(Request $request): StreamedResponse
public function trazabilidadLotePdf(Request $request, Lote $lote): Response|StreamedResponse|JsonResponse
public function vencidosPdf(Request $request): Response|StreamedResponse|JsonResponse
public function vencidosExcel(Request $request): StreamedResponse
public function mermasTotalesExcel(Request $request): StreamedResponse
public function stockMinimoPdf(Request $request): Response|StreamedResponse|JsonResponse
public function stockMinimoExcel(Request $request): StreamedResponse
public function ajustesPdf(Request $request): Response|StreamedResponse|JsonResponse
public function ajustesExcel(Request $request): StreamedResponse
public function costoVentasPdf(Request $request): Response|StreamedResponse|JsonResponse
public function costoVentasExcel(Request $request): StreamedResponse
```

**Claves de entrada leídas en este archivo:** No se leen claves literales de filtros aquí; usar firma y dependencias.

**Dependencias de aplicación:** [ReporteController](../../app/Http/Controllers/ReporteController.php); [GenerarReporteInventario](../../app/Interactors/Inventario/Reportes/GenerarReporteInventario.php); [Lote](../../app/Repository/Models/Inventario/Lote.php)

**Expresiones observadas (número de línea del corte):**

```php
// Cálculo/filtrado delegado; seguir dependencias.
```

## ReporteLimpiezaController

**Fuente:** [app/Http/Controllers/Limpieza/ReporteLimpiezaController.php](../../app/Http/Controllers/Limpieza/ReporteLimpiezaController.php)

**Contrato público:**

```php
public function operacionHoteleraPdf(Request $request): Response|StreamedResponse|JsonResponse
public function operacionHoteleraPreview(Request $request): Response|StreamedResponse|JsonResponse
public function tiempoPromedioPdf(Request $request): Response|StreamedResponse|JsonResponse
public function tiempoPromedioPreview(Request $request): Response|StreamedResponse|JsonResponse
public function pendientesBloqueadasPdf(Request $request): Response|StreamedResponse|JsonResponse
public function pendientesBloqueadasPreview(Request $request): Response|StreamedResponse|JsonResponse
public function amenitiesHabitacionPdf(Request $request): Response|StreamedResponse|JsonResponse
public function amenitiesHabitacionPreview(Request $request): Response|StreamedResponse|JsonResponse
public function productividadPdf(Request $request): Response|StreamedResponse|JsonResponse
public function productividadPreview(Request $request): Response|StreamedResponse|JsonResponse
```

**Claves de entrada leídas en este archivo:** No se leen claves literales de filtros aquí; usar firma y dependencias.

**Dependencias de aplicación:** [GenerarReporteOperacionHoteleraAction](../../app/Actions/Limpieza/Reportes/GenerarReporteOperacionHoteleraAction.php); [ReporteController](../../app/Http/Controllers/ReporteController.php)

**Expresiones observadas (número de línea del corte):**

```php
// Cálculo/filtrado delegado; seguir dependencias.
```

## ReporteReservaController

**Fuente:** [app/Http/Controllers/Reservas/ReporteReservaController.php](../../app/Http/Controllers/Reservas/ReporteReservaController.php)

**Contrato público:**

```php
public function ocupacionPdf(Request $request, GenerarReporteReserva $reporte): Response|StreamedResponse|JsonResponse
public function ventasIngresosPdf(Request $request, GenerarReporteReserva $reporte): Response|StreamedResponse|JsonResponse
public function reservasEstadoPdf(Request $request, GenerarReporteReserva $reporte): Response|StreamedResponse|JsonResponse
public function huespedesPdf(Request $request, GenerarReporteReserva $reporte): Response|StreamedResponse|JsonResponse
public function rendimientoHabitacionesPdf(Request $request, GenerarReporteReserva $reporte): Response|StreamedResponse|JsonResponse
```

**Claves de entrada leídas en este archivo:** No se leen claves literales de filtros aquí; usar firma y dependencias.

**Dependencias de aplicación:** [ReporteController](../../app/Http/Controllers/ReporteController.php); [GenerarReporteReserva](../../app/Interactors/Reportes/Reservas/GenerarReporteReserva.php)

**Expresiones observadas (número de línea del corte):**

```php
// Cálculo/filtrado delegado; seguir dependencias.
```

## GenerarReporteActivo

**Fuente:** [app/Interactors/Activos/Reportes/GenerarReporteActivo.php](../../app/Interactors/Activos/Reportes/GenerarReporteActivo.php)

**Contrato público:**

```php
public function ejecutar(string $reportName, array $params = []): DomPdfInstance|StreamedResponse
public function execute(string $reportName, array $params = []): DomPdfInstance|StreamedResponse
```

**Claves de entrada leídas en este archivo:** `activo`, `mantenimiento`

**Dependencias de aplicación:** [GenerarEtiquetasCodigosBarrasActivosAction](../../app/Actions/Activos/GenerarEtiquetasCodigosBarrasActivosAction.php); [GenerarFichasActivosAction](../../app/Actions/Activos/Reportes/GenerarFichasActivosAction.php); [GenerarReporteActivosUbicacionAction](../../app/Actions/Activos/Reportes/GenerarReporteActivosUbicacionAction.php); [GenerarReporteHistorialYMantenimientosAction](../../app/Actions/Activos/Reportes/GenerarReporteHistorialYMantenimientosAction.php); [GenerarReporteInventarioGeneralActivosAction](../../app/Actions/Activos/Reportes/GenerarReporteInventarioGeneralActivosAction.php); [ActivoFiltrosData](../../app/BusinessLogic/Activos/Data/ActivoFiltrosData.php); [RegistrarAuditoriaReporte](../../app/Interactors/Reportes/RegistrarAuditoriaReporte.php)

**Expresiones observadas (número de línea del corte):**

```php
// Cálculo/filtrado delegado; seguir dependencias.
```

## GenerarReporteCompra

**Fuente:** [app/Interactors/Compras/Reportes/GenerarReporteCompra.php](../../app/Interactors/Compras/Reportes/GenerarReporteCompra.php)

**Contrato público:**

```php
public function ejecutar(string $reportName, array $params = []): PDF
public function execute(string $reportName, array $params = []): PDF
```

**Claves de entrada leídas en este archivo:** `cotizacion`, `devolucion`, `estado`, `fecha_fin`, `fecha_inicio`, `meses`, `orden`, `recepcion`, `solicitud`

**Dependencias de aplicación:** [GenerarReporteAnalisisPrecioPdfAction](../../app/Actions/Compras/Analisis/GenerarReporteAnalisisPrecioPdfAction.php); [GenerarReporteResumenDepartamentosPdfAction](../../app/Actions/Compras/Analisis/GenerarReporteResumenDepartamentosPdfAction.php); [GenerarReporteRotacionPdfAction](../../app/Actions/Compras/Analisis/GenerarReporteRotacionPdfAction.php); [GenerarReporteTiemposEntregaPdfAction](../../app/Actions/Compras/Analisis/GenerarReporteTiemposEntregaPdfAction.php); [GenerarReporteTrazabilidadCompletaPdfAction](../../app/Actions/Compras/Analisis/GenerarReporteTrazabilidadCompletaPdfAction.php); [GenerarReporteValorizacionPdfAction](../../app/Actions/Compras/Analisis/GenerarReporteValorizacionPdfAction.php); [GenerarReporteComparativaPdfAction](../../app/Actions/Compras/Cotizaciones/GenerarReporteComparativaPdfAction.php); [GenerarReporteCotizacionPdfAction](../../app/Actions/Compras/Cotizaciones/GenerarReporteCotizacionPdfAction.php); [GenerarReporteDevolucionesPdfAction](../../app/Actions/Compras/Devoluciones/GenerarReporteDevolucionesPdfAction.php); [GenerarReporteDevolucionPdfAction](../../app/Actions/Compras/Devoluciones/GenerarReporteDevolucionPdfAction.php); [GenerarReporteOrdenCompraPdfAction](../../app/Actions/Compras/OrdenesCompra/GenerarReporteOrdenCompraPdfAction.php); [GenerarReporteSeguimientoOcPdfAction](../../app/Actions/Compras/OrdenesCompra/GenerarReporteSeguimientoOcPdfAction.php); [GenerarReporteRankingProveedoresPdfAction](../../app/Actions/Compras/Proveedores/GenerarReporteRankingProveedoresPdfAction.php); [GenerarReporteRecepcionesPorProveedorPdfAction](../../app/Actions/Compras/Recepciones/GenerarReporteRecepcionesPorProveedorPdfAction.php); [GenerarReporteRecepcionPdfAction](../../app/Actions/Compras/Recepciones/GenerarReporteRecepcionPdfAction.php); [GenerarReporteSolicitudesEstadoPdfAction](../../app/Actions/Compras/Solicitudes/GenerarReporteSolicitudesEstadoPdfAction.php); [GenerarReporteSolicitudPdfAction](../../app/Actions/Compras/Solicitudes/GenerarReporteSolicitudPdfAction.php); [Cotizacion](../../app/Repository/Models/Compras/Cotizacion.php); [DevolucionCompra](../../app/Repository/Models/Compras/DevolucionCompra.php); [OrdenCompra](../../app/Repository/Models/Compras/OrdenCompra.php); [RecepcionCompra](../../app/Repository/Models/Compras/RecepcionCompra.php); [Solicitud](../../app/Repository/Models/Compras/Solicitud.php); [ObtenerAnalisisPrecioHistoricoQuery](../../app/Repository/Queries/Compras/Reportes/ObtenerAnalisisPrecioHistoricoQuery.php); [ObtenerDevolucionesPorProveedorQuery](../../app/Repository/Queries/Compras/Reportes/ObtenerDevolucionesPorProveedorQuery.php); [ObtenerRankingProveedoresQuery](../../app/Repository/Queries/Compras/Reportes/ObtenerRankingProveedoresQuery.php); [ObtenerRecepcionesPorProveedorQuery](../../app/Repository/Queries/Compras/Reportes/ObtenerRecepcionesPorProveedorQuery.php); [ObtenerRotacionComprasQuery](../../app/Repository/Queries/Compras/Reportes/ObtenerRotacionComprasQuery.php); [ObtenerSeguimientoOrdenesCompraQuery](../../app/Repository/Queries/Compras/Reportes/ObtenerSeguimientoOrdenesCompraQuery.php); [ObtenerSolicitudesPorEstadoQuery](../../app/Repository/Queries/Compras/Reportes/ObtenerSolicitudesPorEstadoQuery.php); [ObtenerTiemposEntregaQuery](../../app/Repository/Queries/Compras/Reportes/ObtenerTiemposEntregaQuery.php); [ObtenerTrazabilidadCompletaQuery](../../app/Repository/Queries/Compras/Reportes/ObtenerTrazabilidadCompletaQuery.php); [ObtenerValorizacionPorCategoriaQuery](../../app/Repository/Queries/Compras/Reportes/ObtenerValorizacionPorCategoriaQuery.php)

**Expresiones observadas (número de línea del corte):**

```php
// Cálculo/filtrado delegado; seguir dependencias.
```

## GenerarReporteInventario

**Fuente:** [app/Interactors/Inventario/Reportes/GenerarReporteInventario.php](../../app/Interactors/Inventario/Reportes/GenerarReporteInventario.php)

**Contrato público:**

```php
public function ejecutar(string $reportName, array $params = []): DomPdfInstance
public function execute(string $reportName, array $params = []): DomPdfInstance
public function executeExcel(string $reportName, array $params = []): StreamedResponse
public function descargarExcel(string $reportName, array $params = []): StreamedResponse
public function stockPorProductoExcel(array $params = []): StreamedResponse
public function movimientosExcel(array $params = []): StreamedResponse
public function cuarentenaExcel(array $params = []): StreamedResponse
public function proximosVencerExcel(array $params = []): StreamedResponse
public function mermasExcel(array $params = []): StreamedResponse
public function valorizacionExcel(array $params = []): StreamedResponse
public function rotacionExcel(array $params = []): StreamedResponse
public function vencidosExcel(array $params = []): StreamedResponse
public function stockMinimoExcel(array $params = []): StreamedResponse
public function ajustesExcel(array $params = []): StreamedResponse
public function costoVentasExcel(array $params = []): StreamedResponse
```

**Claves de entrada leídas en este archivo:** No se leen claves literales de filtros aquí; usar firma y dependencias.

**Dependencias de aplicación:** [GenerarReporteAlertasInventarioAction](../../app/Actions/Inventario/Reportes/GenerarReporteAlertasInventarioAction.php); [GenerarReporteCostoVentasInventarioAction](../../app/Actions/Inventario/Reportes/GenerarReporteCostoVentasInventarioAction.php); [GenerarReporteMermasYAjustesAction](../../app/Actions/Inventario/Reportes/GenerarReporteMermasYAjustesAction.php); [GenerarReporteMovimientosInventarioAction](../../app/Actions/Inventario/Reportes/GenerarReporteMovimientosInventarioAction.php); [GenerarReporteStockInventarioAction](../../app/Actions/Inventario/Reportes/GenerarReporteStockInventarioAction.php); [GenerarReporteTrazabilidadInventarioAction](../../app/Actions/Inventario/Reportes/GenerarReporteTrazabilidadInventarioAction.php); [GenerarReporteValorizacionInventarioAction](../../app/Actions/Inventario/Reportes/GenerarReporteValorizacionInventarioAction.php); [RegistrarAuditoriaReporte](../../app/Interactors/Reportes/RegistrarAuditoriaReporte.php)

**Expresiones observadas (número de línea del corte):**

```php
// Cálculo/filtrado delegado; seguir dependencias.
```

## GenerarReporteFinanciero

**Fuente vigente:** [GenerarReporteFinanciero](../../app/Interactors/Reportes/Financiero/GenerarReporteFinanciero.php)

**Contrato público:**

```php
public function ejecutar(string $reportName, array $params = []): Response
public function execute(string $reportName, array $params = []): Response
public function cuentasCobrarPdf(string $fechaInicio, string $fechaFin, ?string $formatoPagina = null): Response
public function facturacionVentasPdf(string $fechaInicio, string $fechaFin, ?string $formatoPagina = null): Response
public function resumenEjecutivoPdf(string $fechaInicio, string $fechaFin, ?string $formatoPagina = null): Response
```

**Dependencias:** [RegistrarAuditoriaReporte](../../app/Interactors/Reportes/RegistrarAuditoriaReporte.php); [CuentasCobrarQuery](../../app/Repository/Queries/Reportes/CuentasCobrarQuery.php); [FacturacionVentasQuery](../../app/Repository/Queries/Reportes/FacturacionVentasQuery.php); [ResumenEjecutivoQuery](../../app/Repository/Queries/Reportes/ResumenEjecutivoQuery.php); [HotelInfo](../../app/Support/Barcode/Support/HotelInfo.php); [FormatoPagina](../../app/Support/Barcode/Support/Pdf/FormatoPagina.php); [LayoutPdf](../../app/Support/Barcode/Support/Pdf/LayoutPdf.php); [TiposReporte](../../app/Support/Barcode/Support/Pdf/TiposReporte.php); [ReportePaginador](../../app/Support/Barcode/Support/ReportePaginador.php)

**Aceptación y alcance:** [implementación de prioridades altas](../auditoria/implementacion-prioridades-altas-2026-12-02.md). Pruebas: [PrioridadesFinancierasTest](../../tests/Feature/Facturacion/PrioridadesFinancierasTest.php). No se declara aceptación de todos los flujos por esta referencia.

**Claves literales de filtros locales:** fecha_fin, fecha_inicio, formato_pagina

**Expresiones locales:**

```php
89: 'totalRegistros' => $reservasConSaldo->count() + $cuentasPendientes->count(),
123: 'totalRegistros' => $facturas->count(),
```

## RegistrarAuditoriaReporte

**Fuente:** [app/Interactors/Reportes/RegistrarAuditoriaReporte.php](../../app/Interactors/Reportes/RegistrarAuditoriaReporte.php)

**Contrato público:**

```php
public function ejecutar(string $tipoReporte, array $parametros = [], ?string $rutaArchivo = null, ?int $usuarioId = null): void
```

**Claves de entrada leídas en este archivo:** No se leen claves literales de filtros aquí; usar firma y dependencias.

**Dependencias de aplicación:** [ReporteRepositorioInterface](../../app/Repository/Persistencia/Shared/ReporteRepositorioInterface.php)

**Expresiones observadas (número de línea del corte):**

```php
// Cálculo/filtrado delegado; seguir dependencias.
```

## GenerarReporteReserva

**Fuente:** [app/Interactors/Reportes/Reservas/GenerarReporteReserva.php](../../app/Interactors/Reportes/Reservas/GenerarReporteReserva.php)

**Contrato público:**

```php
public function ejecutar(string $reportName, array $params = []): Response
public function execute(string $reportName, array $params = []): Response
public function ocupacionPdf(string $fechaInicio, string $fechaFin, ?string $estado, ?string $formatoPagina = null): Response
public function ventasIngresosPdf(string $fechaInicio, string $fechaFin, ?string $tipoPago, ?string $formatoPagina = null): Response
public function reservasEstadoPdf(string $fechaInicio, string $fechaFin, ?string $estado, ?string $formatoPagina = null): Response
public function huespedesPdf(?string $formatoPagina = null): Response
public function rendimientoHabitacionesPdf(?string $formatoPagina = null): Response
```

**Claves de entrada leídas en este archivo:** `estado`, `fecha_fin`, `fecha_inicio`, `formato_pagina`, `tipo_pago`

**Dependencias de aplicación:** [RegistrarAuditoriaReporte](../../app/Interactors/Reportes/RegistrarAuditoriaReporte.php); [Reserva](../../app/Repository/Models/Reservas/Reserva.php); [HuespedesQuery](../../app/Repository/Queries/Reportes/HuespedesQuery.php); [RendimientoHabitacionesQuery](../../app/Repository/Queries/Reportes/RendimientoHabitacionesQuery.php); [ReservasOcupacionQuery](../../app/Repository/Queries/Reportes/ReservasOcupacionQuery.php); [HotelInfo](../../app/Support/Barcode/Support/HotelInfo.php); [FormatoPagina](../../app/Support/Barcode/Support/Pdf/FormatoPagina.php); [LayoutPdf](../../app/Support/Barcode/Support/Pdf/LayoutPdf.php); [TiposReporte](../../app/Support/Barcode/Support/Pdf/TiposReporte.php); [ReportePaginador](../../app/Support/Barcode/Support/ReportePaginador.php)

**Expresiones observadas (número de línea del corte):**

```php
82: $adr = $totalNoches > 0 ? round($totalIngresos / $totalNoches, 2) : 0.0;
92: ? round(($totalOcupadas / ($totalHabitaciones * $diasOcupacion)) * 100, 1)
114: 'totalRegistros' => $reservas->count(),
148: 'totalVentas' => $reservas->sum('total'),
149: 'totalPagado' => $reservas->sum('total_pagado'),
150: 'totalSaldo' => $reservas->sum('saldo'),
151: 'totalRegistros' => $reservas->count(),
185: 'totalRegistros' => $reservas->count(),
217: 'totalRegistros' => $clientes->count(),
```

## GenerarReporteCostosCocina

**Fuente:** [app/Interactors/Restaurante/Reportes/GenerarReporteCostosCocina.php](../../app/Interactors/Restaurante/Reportes/GenerarReporteCostosCocina.php)

**Contrato público:**

```php
public function ejecutar(?string $fechaInicio = null, ?string $fechaFin = null): array
```

**Claves de entrada leídas en este archivo:** No se leen claves literales de filtros aquí; usar firma y dependencias.

**Dependencias de aplicación:** [ProcesoCocina](../../app/Repository/Models/Restaurante/ProcesoCocina.php); [RestauranteRepositorioInterface](../../app/Repository/Persistencia/Restaurante/RestauranteRepositorioInterface.php)

**Expresiones observadas (número de línea del corte):**

```php
33: $sumaCantidadPlatos = $procesos->sum('cantidad_platos');
37: $sumaCostoTotal = $procesos->sum('costo_total');
38: $costoTotalAcumulado = round((float) $sumaCostoTotal, 2);
39: $costoPromedioPorPlato = $totalPlatos > 0 ? round($costoTotalAcumulado / $totalPlatos, 2) : 0.0;
```

## GenerarReporteRestaurante

**Fuente:** [app/Interactors/Restaurante/Reportes/GenerarReporteRestaurante.php](../../app/Interactors/Restaurante/Reportes/GenerarReporteRestaurante.php)

**Contrato público:**

```php
public function ejecutar(string $fechaInicio, string $fechaFin): array
```

**Claves de entrada leídas en este archivo:** No se leen claves literales de filtros aquí; usar firma y dependencias.

**Dependencias de aplicación:** [CalcularReportesRestaurante](../../app/BusinessLogic/Restaurante/Reportes/CalcularReportesRestaurante.php); [ObtenerReportesRestauranteQuery](../../app/Repository/Queries/Restaurante/Reportes/ObtenerReportesRestauranteQuery.php)

**Expresiones observadas (número de línea del corte):**

```php
// Cálculo/filtrado delegado; seguir dependencias.
```

## GenerarReporteServicio

**Fuente:** [app/Interactors/Servicios/Reportes/GenerarReporteServicio.php](../../app/Interactors/Servicios/Reportes/GenerarReporteServicio.php)

**Contrato público:**

```php
public function ejecutar(string $reportName, array $params = []): Response|StreamedResponse
public function execute(string $reportName, array $params = []): Response|StreamedResponse
```

**Claves de entrada leídas en este archivo:** No se leen claves literales de filtros aquí; usar firma y dependencias.

**Dependencias de aplicación:** [GenerarHistoricoPreciosExcelAction](../../app/Actions/Servicios/Reportes/GenerarHistoricoPreciosExcelAction.php); [GenerarHistoricoPreciosPdfAction](../../app/Actions/Servicios/Reportes/GenerarHistoricoPreciosPdfAction.php)

**Expresiones observadas (número de línea del corte):**

```php
23: $filtros = array_filter($params, fn (string $key) => in_array($key, ['servicio_id', 'moneda_id', 'estado', 'categoria_id'], true), ARRAY_FILTER_USE_KEY);
```

## ObtenerActivosPorUbicacionUseCase

**Fuente:** [app/Repository/Queries/Activos/ObtenerActivosPorUbicacionUseCase.php](../../app/Repository/Queries/Activos/ObtenerActivosPorUbicacionUseCase.php)

**Contrato público:**

```php
public function ejecutar(?string $tipoFiltro = null): array
```

**Claves de entrada leídas en este archivo:** No se leen claves literales de filtros aquí; usar firma y dependencias.

**Dependencias de aplicación:** [ConvertirMoneda](../../app/BusinessLogic/Monedas/ConvertirMoneda.php); [TipoDestinoAsignacionActivo](../../app/Filament/Shared/Concerns/TipoDestinoAsignacionActivo.php); [Activo](../../app/Repository/Models/Activos/Activo.php); [ActivoAsignacion](../../app/Repository/Models/Activos/ActivoAsignacion.php)

**Expresiones observadas (número de línea del corte):**

```php
52: ->whereNull('fecha_fin')
53: ->when($tipoFiltro, fn ($q) => $q->where('asignable_type', $tipoFiltro))
55: ->groupBy(fn ($a) => $a->asignable_type.'|'.$a->asignable_id);
65: $subtotal = $activosFiltrados->sum(fn ($a) => (float) ($a instanceof Activo ? $this->convertirMoneda->aBase((float) ($a->costo_adquisicion ?? 0), $a->moneda_id) : 0));
```

## ObtenerFichasReportesUseCase

**Fuente:** [app/Repository/Queries/Activos/ObtenerFichasReportesUseCase.php](../../app/Repository/Queries/Activos/ObtenerFichasReportesUseCase.php)

**Contrato público:**

```php
public function fichaActivo(Activo $activo): Activo
public function fichaMantenimiento(ActivoMantenimiento $mantenimiento): ActivoMantenimiento
```

**Claves de entrada leídas en este archivo:** No se leen claves literales de filtros aquí; usar firma y dependencias.

**Dependencias de aplicación:** [Activo](../../app/Repository/Models/Activos/Activo.php); [ActivoMantenimiento](../../app/Repository/Models/Activos/ActivoMantenimiento.php)

**Expresiones observadas (número de línea del corte):**

```php
// Cálculo/filtrado delegado; seguir dependencias.
```

## ObtenerHistorialMovimientosUseCase

**Fuente:** [app/Repository/Queries/Activos/ObtenerHistorialMovimientosUseCase.php](../../app/Repository/Queries/Activos/ObtenerHistorialMovimientosUseCase.php)

**Contrato público:**

```php
public function ejecutar(int $activoId): array
```

**Claves de entrada leídas en este archivo:** No se leen claves literales de filtros aquí; usar firma y dependencias.

**Dependencias de aplicación:** [Activo](../../app/Repository/Models/Activos/Activo.php); [ActivoAsignacion](../../app/Repository/Models/Activos/ActivoAsignacion.php); [ActivoBaja](../../app/Repository/Models/Activos/ActivoBaja.php); [ActivoMantenimiento](../../app/Repository/Models/Activos/ActivoMantenimiento.php)

**Expresiones observadas (número de línea del corte):**

```php
// Cálculo/filtrado delegado; seguir dependencias.
```

## ObtenerHojaHabitacionEspacioUseCase

**Fuente:** [app/Repository/Queries/Activos/ObtenerHojaHabitacionEspacioUseCase.php](../../app/Repository/Queries/Activos/ObtenerHojaHabitacionEspacioUseCase.php)

**Contrato público:**

```php
public function ejecutar(string $tipo, int $id): array
```

**Claves de entrada leídas en este archivo:** No se leen claves literales de filtros aquí; usar firma y dependencias.

**Dependencias de aplicación:** [ActivoAsignacion](../../app/Repository/Models/Activos/ActivoAsignacion.php); [Espacio](../../app/Repository/Models/Espacios/Espacio.php); [Habitacion](../../app/Repository/Models/Habitaciones/Habitacion.php)

**Expresiones observadas (número de línea del corte):**

```php
27: ->where('asignable_type', Habitacion::class)
28: ->where('asignable_id', $entidad->id)
29: ->whereNull('fecha_fin')
39: ->where('asignable_type', Espacio::class)
40: ->where('asignable_id', $entidad->id)
41: ->whereNull('fecha_fin')
```

## ObtenerMantenimientosReportesUseCase

**Fuente:** [app/Repository/Queries/Activos/ObtenerMantenimientosReportesUseCase.php](../../app/Repository/Queries/Activos/ObtenerMantenimientosReportesUseCase.php)

**Contrato público:**

```php
public function enMantenimiento(): EloquentCollection
public function mantenimientosVencidos(): EloquentCollection
```

**Claves de entrada leídas en este archivo:** No se leen claves literales de filtros aquí; usar firma y dependencias.

**Dependencias de aplicación:** [EstadoActivo](../../app/Enums/Activos/EstadoActivo.php); [EstadoMantenimiento](../../app/Enums/Activos/EstadoMantenimiento.php); [Activo](../../app/Repository/Models/Activos/Activo.php); [ActivoMantenimiento](../../app/Repository/Models/Activos/ActivoMantenimiento.php)

**Expresiones observadas (número de línea del corte):**

```php
22: 'mantenimientos' => fn ($q) => $q->whereIn('estado', [
29: ->where('estado', EstadoActivo::EnMantenimiento->value)
42: ->whereIn('estado', [EstadoMantenimiento::Programado->value, EstadoMantenimiento::EnProceso->value])
43: ->where('fecha_programada', '<', now())
```

## ObtenerReportesActivosVariosUseCase

**Fuente:** [app/Repository/Queries/Activos/ObtenerReportesActivosVariosUseCase.php](../../app/Repository/Queries/Activos/ObtenerReportesActivosVariosUseCase.php)

**Contrato público:**

```php
public function inventarioGeneral(array $filtros = []): Collection
public function garantiasProximas(int $dias = 90): Collection
public function dadosDeBaja(): Collection
public function extraviados(): Collection
public function sinAsignacion(): Collection
```

**Claves de entrada leídas en este archivo:** `estado`, `producto_id`, `ubicacion_tipo`

**Dependencias de aplicación:** [EstadoActivo](../../app/Enums/Activos/EstadoActivo.php); [Activo](../../app/Repository/Models/Activos/Activo.php); [ActivoBaja](../../app/Repository/Models/Activos/ActivoBaja.php)

**Expresiones observadas (número de línea del corte):**

```php
29: $query->where('estado', $filtros['estado']);
32: $query->where('producto_id', $filtros['producto_id']);
36: $query->whereHas('asignacionActiva', function ($q) use ($type) {
37: $q->where('asignable_type', $type);
54: ->whereNotNull('fecha_garantia_fin')
55: ->where('fecha_garantia_fin', '<=', now()->addDays($dias))
83: ->where('estado', EstadoActivo::Extraviado->value)
97: ->whereDoesntHave('asignacionActiva')
98: ->where('estado', '!=', EstadoActivo::DadoDeBaja->value)
```

## ObtenerMetricasReporteActivosQuery

**Fuente:** [app/Repository/Queries/Activos/Reportes/ObtenerMetricasReporteActivosQuery.php](../../app/Repository/Queries/Activos/Reportes/ObtenerMetricasReporteActivosQuery.php)

**Contrato público:**

```php
public function ejecutar(): array
```

**Claves de entrada leídas en este archivo:** No se leen claves literales de filtros aquí; usar firma y dependencias.

**Dependencias de aplicación:** [EstadoMantenimiento](../../app/Enums/Activos/EstadoMantenimiento.php); [Activo](../../app/Repository/Models/Activos/Activo.php); [ActivoMantenimiento](../../app/Repository/Models/Activos/ActivoMantenimiento.php)

**Expresiones observadas (número de línea del corte):**

```php
28: ])->count(),
31: ->whereIn('estado', [
34: ])->count(),
```

## ObtenerOpcionesReportesActivosQuery

**Fuente:** [app/Repository/Queries/Activos/Reportes/ObtenerOpcionesReportesActivosQuery.php](../../app/Repository/Queries/Activos/Reportes/ObtenerOpcionesReportesActivosQuery.php)

**Contrato público:**

```php
public function opcionesHabitaciones(): array
public function opcionesEspacios(): array
public function opcionesActivos(): array
```

**Claves de entrada leídas en este archivo:** No se leen claves literales de filtros aquí; usar firma y dependencias.

**Dependencias de aplicación:** [Activo](../../app/Repository/Models/Activos/Activo.php); [Espacio](../../app/Repository/Models/Espacios/Espacio.php); [Habitacion](../../app/Repository/Models/Habitaciones/Habitacion.php)

**Expresiones observadas (número de línea del corte):**

```php
// Cálculo/filtrado delegado; seguir dependencias.
```

## ObtenerComparativaReporteQuery

**Fuente:** [app/Repository/Queries/Compras/Cotizaciones/ObtenerComparativaReporteQuery.php](../../app/Repository/Queries/Compras/Cotizaciones/ObtenerComparativaReporteQuery.php)

**Contrato público:**

```php
public function ejecutar(int $id): ?SolicitudReporteData
```

**Claves de entrada leídas en este archivo:** No se leen claves literales de filtros aquí; usar firma y dependencias.

**Dependencias de aplicación:** [CotizacionItemReporteData](../../app/BusinessLogic/Compras/Data/Cotizaciones/CotizacionItemReporteData.php); [CotizacionReporteData](../../app/BusinessLogic/Compras/Data/Cotizaciones/CotizacionReporteData.php); [ColaboradorReporteData](../../app/BusinessLogic/Compras/Data/Shared/ColaboradorReporteData.php); [DepartamentoReporteData](../../app/BusinessLogic/Compras/Data/Shared/DepartamentoReporteData.php); [EstadoReporteData](../../app/BusinessLogic/Compras/Data/Shared/EstadoReporteData.php); [MonedaReporteData](../../app/BusinessLogic/Compras/Data/Shared/MonedaReporteData.php); [PersonaReporteData](../../app/BusinessLogic/Compras/Data/Shared/PersonaReporteData.php); [ProductoReporteData](../../app/BusinessLogic/Compras/Data/Shared/ProductoReporteData.php); [ProveedorReporteData](../../app/BusinessLogic/Compras/Data/Shared/ProveedorReporteData.php); [VarianteReporteData](../../app/BusinessLogic/Compras/Data/Shared/VarianteReporteData.php); [SolicitudItemReporteData](../../app/BusinessLogic/Compras/Data/Solicitudes/SolicitudItemReporteData.php); [SolicitudReporteData](../../app/BusinessLogic/Compras/Data/Solicitudes/SolicitudReporteData.php); [Colaborador](../../app/Repository/Models/Colaboradores/Colaborador.php); [Cotizacion](../../app/Repository/Models/Compras/Cotizacion.php); [CotizacionItem](../../app/Repository/Models/Compras/CotizacionItem.php); [Proveedor](../../app/Repository/Models/Compras/Proveedor.php); [Solicitud](../../app/Repository/Models/Compras/Solicitud.php); [SolicitudItem](../../app/Repository/Models/Compras/SolicitudItem.php)

**Expresiones observadas (número de línea del corte):**

```php
// Cálculo/filtrado delegado; seguir dependencias.
```

## ObtenerCotizacionReporteQuery

**Fuente:** [app/Repository/Queries/Compras/Cotizaciones/ObtenerCotizacionReporteQuery.php](../../app/Repository/Queries/Compras/Cotizaciones/ObtenerCotizacionReporteQuery.php)

**Contrato público:**

```php
public function ejecutar(int $id): ?CotizacionReporteData
```

**Claves de entrada leídas en este archivo:** No se leen claves literales de filtros aquí; usar firma y dependencias.

**Dependencias de aplicación:** [CotizacionItemReporteData](../../app/BusinessLogic/Compras/Data/Cotizaciones/CotizacionItemReporteData.php); [CotizacionReporteData](../../app/BusinessLogic/Compras/Data/Cotizaciones/CotizacionReporteData.php); [MonedaReporteData](../../app/BusinessLogic/Compras/Data/Shared/MonedaReporteData.php); [PersonaReporteData](../../app/BusinessLogic/Compras/Data/Shared/PersonaReporteData.php); [ProductoReporteData](../../app/BusinessLogic/Compras/Data/Shared/ProductoReporteData.php); [ProveedorReporteData](../../app/BusinessLogic/Compras/Data/Shared/ProveedorReporteData.php); [VarianteReporteData](../../app/BusinessLogic/Compras/Data/Shared/VarianteReporteData.php); [SolicitudReporteData](../../app/BusinessLogic/Compras/Data/Solicitudes/SolicitudReporteData.php); [Cotizacion](../../app/Repository/Models/Compras/Cotizacion.php); [CotizacionItem](../../app/Repository/Models/Compras/CotizacionItem.php); [Proveedor](../../app/Repository/Models/Compras/Proveedor.php); [Solicitud](../../app/Repository/Models/Compras/Solicitud.php); [Moneda](../../app/Repository/Models/Monedas/Moneda.php)

**Expresiones observadas (número de línea del corte):**

```php
// Cálculo/filtrado delegado; seguir dependencias.
```

## ObtenerDevolucionReporteQuery

**Fuente:** [app/Repository/Queries/Compras/Devoluciones/ObtenerDevolucionReporteQuery.php](../../app/Repository/Queries/Compras/Devoluciones/ObtenerDevolucionReporteQuery.php)

**Contrato público:**

```php
public function ejecutar(int $id): ?DevolucionReporteData
```

**Claves de entrada leídas en este archivo:** No se leen claves literales de filtros aquí; usar firma y dependencias.

**Dependencias de aplicación:** [DevolucionItemReporteData](../../app/BusinessLogic/Compras/Data/Devoluciones/DevolucionItemReporteData.php); [DevolucionReporteData](../../app/BusinessLogic/Compras/Data/Devoluciones/DevolucionReporteData.php); [ColaboradorReporteData](../../app/BusinessLogic/Compras/Data/Shared/ColaboradorReporteData.php); [EstadoReporteData](../../app/BusinessLogic/Compras/Data/Shared/EstadoReporteData.php); [PersonaReporteData](../../app/BusinessLogic/Compras/Data/Shared/PersonaReporteData.php); [ProductoReporteData](../../app/BusinessLogic/Compras/Data/Shared/ProductoReporteData.php); [ValorReporteData](../../app/BusinessLogic/Compras/Data/Shared/ValorReporteData.php); [VarianteReporteData](../../app/BusinessLogic/Compras/Data/Shared/VarianteReporteData.php); [DevolucionCompra](../../app/Repository/Models/Compras/DevolucionCompra.php); [DevolucionItem](../../app/Repository/Models/Compras/DevolucionItem.php); [User](../../app/Repository/Models/User.php)

**Expresiones observadas (número de línea del corte):**

```php
// Cálculo/filtrado delegado; seguir dependencias.
```

## ObtenerOrdenCompraReporteQuery

**Fuente:** [app/Repository/Queries/Compras/OrdenesCompra/ObtenerOrdenCompraReporteQuery.php](../../app/Repository/Queries/Compras/OrdenesCompra/ObtenerOrdenCompraReporteQuery.php)

**Contrato público:**

```php
public function ejecutar(int $id): ?OrdenCompraReporteData
```

**Claves de entrada leídas en este archivo:** No se leen claves literales de filtros aquí; usar firma y dependencias.

**Dependencias de aplicación:** [CotizacionReporteData](../../app/BusinessLogic/Compras/Data/Cotizaciones/CotizacionReporteData.php); [OrdenCompraItemReporteData](../../app/BusinessLogic/Compras/Data/OrdenesCompra/OrdenCompraItemReporteData.php); [OrdenCompraReporteData](../../app/BusinessLogic/Compras/Data/OrdenesCompra/OrdenCompraReporteData.php); [EstadoReporteData](../../app/BusinessLogic/Compras/Data/Shared/EstadoReporteData.php); [MonedaReporteData](../../app/BusinessLogic/Compras/Data/Shared/MonedaReporteData.php); [PersonaReporteData](../../app/BusinessLogic/Compras/Data/Shared/PersonaReporteData.php); [ProductoReporteData](../../app/BusinessLogic/Compras/Data/Shared/ProductoReporteData.php); [ProveedorReporteData](../../app/BusinessLogic/Compras/Data/Shared/ProveedorReporteData.php); [ValorReporteData](../../app/BusinessLogic/Compras/Data/Shared/ValorReporteData.php); [VarianteReporteData](../../app/BusinessLogic/Compras/Data/Shared/VarianteReporteData.php); [SolicitudReporteData](../../app/BusinessLogic/Compras/Data/Solicitudes/SolicitudReporteData.php); [Cotizacion](../../app/Repository/Models/Compras/Cotizacion.php); [OrdenCompra](../../app/Repository/Models/Compras/OrdenCompra.php); [OrdenCompraItem](../../app/Repository/Models/Compras/OrdenCompraItem.php); [Proveedor](../../app/Repository/Models/Compras/Proveedor.php); [Solicitud](../../app/Repository/Models/Compras/Solicitud.php)

**Expresiones observadas (número de línea del corte):**

```php
// Cálculo/filtrado delegado; seguir dependencias.
```

## ObtenerRecepcionReporteQuery

**Fuente:** [app/Repository/Queries/Compras/Recepciones/ObtenerRecepcionReporteQuery.php](../../app/Repository/Queries/Compras/Recepciones/ObtenerRecepcionReporteQuery.php)

**Contrato público:**

```php
public function ejecutar(int $id): ?RecepcionReporteData
```

**Claves de entrada leídas en este archivo:** No se leen claves literales de filtros aquí; usar firma y dependencias.

**Dependencias de aplicación:** [OrdenCompraReporteData](../../app/BusinessLogic/Compras/Data/OrdenesCompra/OrdenCompraReporteData.php); [RecepcionItemReporteData](../../app/BusinessLogic/Compras/Data/Recepciones/RecepcionItemReporteData.php); [RecepcionReporteData](../../app/BusinessLogic/Compras/Data/Recepciones/RecepcionReporteData.php); [ColaboradorReporteData](../../app/BusinessLogic/Compras/Data/Shared/ColaboradorReporteData.php); [EstadoReporteData](../../app/BusinessLogic/Compras/Data/Shared/EstadoReporteData.php); [PersonaReporteData](../../app/BusinessLogic/Compras/Data/Shared/PersonaReporteData.php); [ProductoReporteData](../../app/BusinessLogic/Compras/Data/Shared/ProductoReporteData.php); [ProveedorReporteData](../../app/BusinessLogic/Compras/Data/Shared/ProveedorReporteData.php); [ValorReporteData](../../app/BusinessLogic/Compras/Data/Shared/ValorReporteData.php); [VarianteReporteData](../../app/BusinessLogic/Compras/Data/Shared/VarianteReporteData.php); [OrdenCompra](../../app/Repository/Models/Compras/OrdenCompra.php); [Proveedor](../../app/Repository/Models/Compras/Proveedor.php); [RecepcionCompra](../../app/Repository/Models/Compras/RecepcionCompra.php); [RecepcionItem](../../app/Repository/Models/Compras/RecepcionItem.php); [User](../../app/Repository/Models/User.php)

**Expresiones observadas (número de línea del corte):**

```php
// Cálculo/filtrado delegado; seguir dependencias.
```

## BuscarTrazabilidadPorCodigoQuery

**Fuente:** [app/Repository/Queries/Compras/Reportes/BuscarTrazabilidadPorCodigoQuery.php](../../app/Repository/Queries/Compras/Reportes/BuscarTrazabilidadPorCodigoQuery.php)

**Contrato público:**

```php
public function ejecutar(string $codigo): ?Solicitud
```

**Claves de entrada leídas en este archivo:** No se leen claves literales de filtros aquí; usar firma y dependencias.

**Dependencias de aplicación:** [OrdenCompra](../../app/Repository/Models/Compras/OrdenCompra.php); [Solicitud](../../app/Repository/Models/Compras/Solicitud.php)

**Expresiones observadas (número de línea del corte):**

```php
27: ->whereHas('cotizaciones', fn ($query) => $query->whereKey($cotizacionId))
```

## ObtenerAnalisisPrecioHistoricoQuery

**Fuente:** [app/Repository/Queries/Compras/Reportes/ObtenerAnalisisPrecioHistoricoQuery.php](../../app/Repository/Queries/Compras/Reportes/ObtenerAnalisisPrecioHistoricoQuery.php)

**Contrato público:**

```php
public function ejecutar(?string $fechaInicioStr, ?string $fechaFinStr, int $meses = 6): AnalisisPrecioHistoricoReporteData
```

**Claves de entrada leídas en este archivo:** No se leen claves literales de filtros aquí; usar firma y dependencias.

**Dependencias de aplicación:** [ParsearFecha](../../app/Actions/Shared/ParsearFecha.php); [AnalisisPrecioHistoricoReporteData](../../app/BusinessLogic/Compras/Data/Reportes/AnalisisPrecioHistoricoReporteData.php)

**Expresiones observadas (número de línea del corte):**

```php
54: ->select(
57: DB::raw('obtener_nombre_completo(prov.persona_id::int) as proveedor_nombre'),
63: ->whereNull('oc.deleted_at')
64: ->whereDate('oc.fecha_orden', '>=', $fechaInicio->toDateString())
65: ->whereDate('oc.fecha_orden', '<=', $fechaFin->toDateString())
77: return $data->groupBy('producto_id')->map(function ($items) {
86: 'precio_min' => $items->min('precio_unitario'),
87: 'precio_max' => $items->max('precio_unitario'),
88: 'precio_promedio' => round((float) $items->avg('precio_unitario'), 2),
```

## ObtenerDevolucionesPorProveedorQuery

**Fuente:** [app/Repository/Queries/Compras/Reportes/ObtenerDevolucionesPorProveedorQuery.php](../../app/Repository/Queries/Compras/Reportes/ObtenerDevolucionesPorProveedorQuery.php)

**Contrato público:**

```php
public function ejecutar(?string $fechaInicioStr, ?string $fechaFinStr): DevolucionesProveedorReporteData
```

**Claves de entrada leídas en este archivo:** No se leen claves literales de filtros aquí; usar firma y dependencias.

**Dependencias de aplicación:** [ParsearFecha](../../app/Actions/Shared/ParsearFecha.php); [DevolucionesProveedorReporteData](../../app/BusinessLogic/Compras/Data/Reportes/DevolucionesProveedorReporteData.php)

**Expresiones observadas (número de línea del corte):**

```php
26: totalDevoluciones: $data->count(),
54: ->select(
61: DB::raw('obtener_nombre_completo(prov.persona_id::int) as proveedor_nombre')
63: ->whereNull('dc.deleted_at')
64: ->whereNull('oc.deleted_at')
65: ->whereBetween('dc.fecha_devolucion', [$fechaInicio, $fechaFin])
```

## ObtenerRankingProveedoresQuery

**Fuente:** [app/Repository/Queries/Compras/Reportes/ObtenerRankingProveedoresQuery.php](../../app/Repository/Queries/Compras/Reportes/ObtenerRankingProveedoresQuery.php)

**Contrato público:**

```php
public function ejecutar(?string $fechaInicioStr, ?string $fechaFinStr): RankingProveedoresReporteData
```

**Claves de entrada leídas en este archivo:** No se leen claves literales de filtros aquí; usar firma y dependencias.

**Dependencias de aplicación:** [ParsearFecha](../../app/Actions/Shared/ParsearFecha.php); [RankingProveedoresReporteData](../../app/BusinessLogic/Compras/Data/Reportes/RankingProveedoresReporteData.php)

**Expresiones observadas (número de línea del corte):**

```php
55: ->whereNull('rc.deleted_at');
57: ->select(
59: DB::raw('obtener_nombre_completo(prov.persona_id::int) as proveedor_nombre'),
60: DB::raw('count(distinct oc.id) as total_ordenes'),
61: DB::raw('count(distinct rc.id) as ordenes_recibidas'),
62: DB::raw('sum(oc.total) as monto_total'),
63: DB::raw('avg(extract(epoch from rc.fecha_recepcion) - extract(epoch from oc.fecha_orden)) / 86400 as promedio_dias_entrega')
65: ->whereNull('oc.deleted_at')
66: ->whereBetween('oc.fecha_orden', [$fechaInicio, $fechaFin])
67: ->whereNotNull('oc.proveedor_id')
68: ->groupBy('prov.id')
79: ->whereNull('dc.deleted_at')
80: ->whereNull('oc.deleted_at')
81: ->whereBetween('dc.created_at', [$fechaInicio, $fechaFin])
82: ->select('oc.proveedor_id', DB::raw('count(*) as total_devoluciones'))
83: ->groupBy('oc.proveedor_id')
100: ? round(($totalDevoluciones / $item->ordenes_recibidas) * 100, 1)
102: $item->promedio_dias_entrega = round((float) ($item->promedio_dias_entrega ?? 0), 1);
```

## ObtenerRecepcionesPorProveedorQuery

**Fuente:** [app/Repository/Queries/Compras/Reportes/ObtenerRecepcionesPorProveedorQuery.php](../../app/Repository/Queries/Compras/Reportes/ObtenerRecepcionesPorProveedorQuery.php)

**Contrato público:**

```php
public function ejecutar(?string $fechaInicioStr, ?string $fechaFinStr): RecepcionesPorProveedorReporteData
```

**Claves de entrada leídas en este archivo:** No se leen claves literales de filtros aquí; usar firma y dependencias.

**Dependencias de aplicación:** [ParsearFecha](../../app/Actions/Shared/ParsearFecha.php); [RecepcionesPorProveedorReporteData](../../app/BusinessLogic/Compras/Data/Reportes/RecepcionesPorProveedorReporteData.php)

**Expresiones observadas (número de línea del corte):**

```php
54: ->select(
56: DB::raw("coalesce(obtener_nombre_completo(prov.persona_id::int), 'Sin Proveedor') as proveedor_nombre"),
60: DB::raw('coalesce(ri.cantidad_recibida, 0) as cantidad_recibida'),
61: DB::raw('coalesce(ri.cantidad_rechazada, 0) as cantidad_rechazada'),
62: DB::raw('coalesce(ri.cantidad_recibida * oci.precio_unitario, 0) as monto_linea')
64: ->whereNull('rc.deleted_at')
65: ->whereNull('oc.deleted_at')
66: ->whereBetween('rc.fecha_recepcion', [$fechaInicio, $fechaFin])
76: return $data->groupBy('proveedor_id')->map(function ($items) {
78: $totalRecepciones = $items->pluck('recepcion_id')->unique()->count();
79: $totalCantRecibida = (float) $items->sum(fn (stdClass $row) => (float) $row->cantidad_recibida);
80: $totalCantRechazada = (float) $items->sum(fn (stdClass $row) => (float) $row->cantidad_rechazada);
81: $montoRecibido = (float) $items->sum(fn (stdClass $row) => (float) $row->monto_linea);
84: $montoRecibido = (float) $items->unique('recepcion_id')->sum(fn (stdClass $row) => (float) $row->orden_total);
```

## ObtenerResumenDepartamentosCompras

**Fuente:** [app/Repository/Queries/Compras/Reportes/ObtenerResumenDepartamentosCompras.php](../../app/Repository/Queries/Compras/Reportes/ObtenerResumenDepartamentosCompras.php)

**Contrato público:**

```php
public function ejecutar(?string $fechaInicioStr, ?string $fechaFinStr): ResumenDepartamentosReporteData
```

**Claves de entrada leídas en este archivo:** No se leen claves literales de filtros aquí; usar firma y dependencias.

**Dependencias de aplicación:** [ParsearFecha](../../app/Actions/Shared/ParsearFecha.php); [ResumenDepartamentosReporteData](../../app/BusinessLogic/Compras/Data/Reportes/ResumenDepartamentosReporteData.php)

**Expresiones observadas (número de línea del corte):**

```php
50: ->select(
52: DB::raw('count(oc.id) as conteo_ordenes'),
53: DB::raw('sum(oc.total) as total_oc')
55: ->whereNull('oc.deleted_at')
56: ->whereBetween('oc.fecha_orden', [$fechaInicio, $fechaFin])
57: ->groupBy('c.id', 'c.nombre')
```

## ObtenerRotacionComprasQuery

**Fuente:** [app/Repository/Queries/Compras/Reportes/ObtenerRotacionComprasQuery.php](../../app/Repository/Queries/Compras/Reportes/ObtenerRotacionComprasQuery.php)

**Contrato público:**

```php
public function ejecutar(?string $fechaInicioStr, ?string $fechaFinStr): RotacionComprasReporteData
```

**Claves de entrada leídas en este archivo:** No se leen claves literales de filtros aquí; usar firma y dependencias.

**Dependencias de aplicación:** [ParsearFecha](../../app/Actions/Shared/ParsearFecha.php); [RotacionComprasReporteData](../../app/BusinessLogic/Compras/Data/Reportes/RotacionComprasReporteData.php)

**Expresiones observadas (número de línea del corte):**

```php
51: ->select(
54: DB::raw('sum(oci.cantidad) as total_cantidad'),
55: DB::raw('sum(oci.subtotal) as total_costo')
57: ->whereNull('oc.deleted_at')
58: ->whereBetween('oc.fecha_orden', [$fechaInicio, $fechaFin])
59: ->groupBy('p.id', 'p.nombre', 'pv.id', 'pv.codigo')
```

## ObtenerSeguimientoOrdenesCompraQuery

**Fuente:** [app/Repository/Queries/Compras/Reportes/ObtenerSeguimientoOrdenesCompraQuery.php](../../app/Repository/Queries/Compras/Reportes/ObtenerSeguimientoOrdenesCompraQuery.php)

**Contrato público:**

```php
public function ejecutar(?string $fechaInicioStr, ?string $fechaFinStr): SeguimientoOrdenCompraReporteData
```

**Claves de entrada leídas en este archivo:** No se leen claves literales de filtros aquí; usar firma y dependencias.

**Dependencias de aplicación:** [ParsearFecha](../../app/Actions/Shared/ParsearFecha.php); [SeguimientoOrdenCompraReporteData](../../app/BusinessLogic/Compras/Data/Reportes/SeguimientoOrdenCompraReporteData.php); [EstadoOrdenCompra](../../app/Enums/Compras/EstadoOrdenCompra.php)

**Expresiones observadas (número de línea del corte):**

```php
54: ->select(
60: DB::raw("coalesce(obtener_nombre_completo(prov.persona_id::int), 'Sin Proveedor') as proveedor_nombre"),
64: ->whereNull('oc.deleted_at')
65: ->whereBetween('oc.fecha_orden', [$fechaInicio, $fechaFin])
76: return $data->groupBy('orden_id')->map(function ($items) {
89: $recepcionCount = $items->where('fecha_recepcion', '!=', null)->count();
```

## ObtenerSolicitudesPorEstadoQuery

**Fuente:** [app/Repository/Queries/Compras/Reportes/ObtenerSolicitudesPorEstadoQuery.php](../../app/Repository/Queries/Compras/Reportes/ObtenerSolicitudesPorEstadoQuery.php)

**Contrato público:**

```php
public function ejecutar(?string $fechaInicioStr, ?string $fechaFinStr, ?string $estado = null): SolicitudesEstadoReporteData
```

**Claves de entrada leídas en este archivo:** No se leen claves literales de filtros aquí; usar firma y dependencias.

**Dependencias de aplicación:** [ParsearFecha](../../app/Actions/Shared/ParsearFecha.php); [SolicitudesEstadoReporteData](../../app/BusinessLogic/Compras/Data/Reportes/SolicitudesEstadoReporteData.php); [Solicitud](../../app/Repository/Models/Compras/Solicitud.php)

**Expresiones observadas (número de línea del corte):**

```php
55: $query->where('estado', $estado);
58: $query->whereBetween('created_at', [$fechaInicio, $fechaFin]);
```

## ObtenerSolicitudParaReporteQuery

**Fuente:** [app/Repository/Queries/Compras/Reportes/ObtenerSolicitudParaReporteQuery.php](../../app/Repository/Queries/Compras/Reportes/ObtenerSolicitudParaReporteQuery.php)

**Contrato público:**

```php
public function ejecutar(int $solicitudId): ?Solicitud
```

**Claves de entrada leídas en este archivo:** No se leen claves literales de filtros aquí; usar firma y dependencias.

**Dependencias de aplicación:** [Solicitud](../../app/Repository/Models/Compras/Solicitud.php)

**Expresiones observadas (número de línea del corte):**

```php
// Cálculo/filtrado delegado; seguir dependencias.
```

## ObtenerTiemposEntregaQuery

**Fuente:** [app/Repository/Queries/Compras/Reportes/ObtenerTiemposEntregaQuery.php](../../app/Repository/Queries/Compras/Reportes/ObtenerTiemposEntregaQuery.php)

**Contrato público:**

```php
public function ejecutar(?string $fechaInicioStr, ?string $fechaFinStr): TiemposEntregaReporteData
```

**Claves de entrada leídas en este archivo:** No se leen claves literales de filtros aquí; usar firma y dependencias.

**Dependencias de aplicación:** [ParsearFecha](../../app/Actions/Shared/ParsearFecha.php); [TiemposEntregaReporteData](../../app/BusinessLogic/Compras/Data/Reportes/TiemposEntregaReporteData.php)

**Expresiones observadas (número de línea del corte):**

```php
53: ->select(
55: DB::raw("coalesce(obtener_nombre_completo(prov.persona_id::int), 'Sin Proveedor') as proveedor_nombre"),
59: ->whereNull('rc.deleted_at')
60: ->whereNull('oc.deleted_at')
61: ->whereBetween('rc.fecha_recepcion', [$fechaInicio, $fechaFin])
71: return $records->groupBy('proveedor_id')->map(function ($items) {
73: $count = $items->count();
84: 'promedio_dias' => $count > 0 ? round($totalDias / $count, 1) : 0,
```

## ObtenerTrazabilidadCompletaQuery

**Fuente:** [app/Repository/Queries/Compras/Reportes/ObtenerTrazabilidadCompletaQuery.php](../../app/Repository/Queries/Compras/Reportes/ObtenerTrazabilidadCompletaQuery.php)

**Contrato público:**

```php
public function ejecutar(Solicitud $solicitud): TrazabilidadCompletaReporteData
```

**Claves de entrada leídas en este archivo:** No se leen claves literales de filtros aquí; usar firma y dependencias.

**Dependencias de aplicación:** [TrazabilidadCompletaReporteData](../../app/BusinessLogic/Compras/Data/Reportes/TrazabilidadCompletaReporteData.php); [Solicitud](../../app/Repository/Models/Compras/Solicitud.php)

**Expresiones observadas (número de línea del corte):**

```php
45: ->select(
52: DB::raw("coalesce(obtener_nombre_completo(col.persona_id::int), 'N/A') as solicitante")
54: ->where('sc.id', $solicitud->id)
66: ->select('p.nombre as producto', 'pv.codigo as variante', 'si.cantidad_solicitada', 'si.cantidad_aprobada')
67: ->where('si.solicitud_id', $solicitud->id)
78: ->select(
80: DB::raw("coalesce(obtener_nombre_completo(prov.persona_id::int), 'Sin Proveedor') as proveedor_nombre"),
85: ->where('cot.solicitud_id', $solicitud->id)
86: ->whereNull('cot.deleted_at')
98: ->select(
100: 'oc.codigo', DB::raw("
116: DB::raw('obtener_nombre_completo(prov.persona_id::int) as proveedor_nombre')
118: ->where('oc.solicitud_id', $solicitud->id)
119: ->whereNull('oc.deleted_at')
130: $recepcionesPorOrden = $this->consultarRecepcionesPorOrden($ordenIds)->groupBy('orden_compra_id');
152: ->select(
155: DB::raw("
168: DB::raw('u.name as receptor')
170: ->whereIn('rc.orden_compra_id', $ordenIds)
171: ->whereNull('rc.deleted_at')
182: ->select(
184: DB::raw("
199: ->where('oc.solicitud_id', $solicitud->id)
200: ->whereNull('rc.deleted_at')
201: ->whereNull('oc.deleted_at')
```

## ObtenerValorizacionPorCategoriaQuery

**Fuente:** [app/Repository/Queries/Compras/Reportes/ObtenerValorizacionPorCategoriaQuery.php](../../app/Repository/Queries/Compras/Reportes/ObtenerValorizacionPorCategoriaQuery.php)

**Contrato público:**

```php
public function ejecutar(?string $fechaInicioStr, ?string $fechaFinStr): ValorizacionCategoriaReporteData
```

**Claves de entrada leídas en este archivo:** No se leen claves literales de filtros aquí; usar firma y dependencias.

**Dependencias de aplicación:** [ParsearFecha](../../app/Actions/Shared/ParsearFecha.php); [ValorizacionCategoriaReporteData](../../app/BusinessLogic/Compras/Data/Reportes/ValorizacionCategoriaReporteData.php)

**Expresiones observadas (número de línea del corte):**

```php
56: ->select(
57: DB::raw("coalesce(cat.nombre, 'Sin Categoría') as categoria"),
58: DB::raw('count(distinct oc.id) as total_ordenes'),
59: DB::raw('sum(oci.subtotal) as total_invertido')
61: ->whereNull('oc.deleted_at')
62: ->whereBetween('oc.fecha_orden', [$fechaInicio, $fechaFin])
63: ->groupBy('cat.id', 'cat.nombre')
73: $sumResult = $data->sum('total_invertido');
85: $item->porcentaje = $totalGeneral > 0 ? round(($item->total_invertido / $totalGeneral) * 100, 1) : 0;
```

## ObtenerSolicitudReporteQuery

**Fuente:** [app/Repository/Queries/Compras/Solicitudes/ObtenerSolicitudReporteQuery.php](../../app/Repository/Queries/Compras/Solicitudes/ObtenerSolicitudReporteQuery.php)

**Contrato público:**

```php
public function ejecutar(int $id): ?SolicitudReporteData
```

**Claves de entrada leídas en este archivo:** No se leen claves literales de filtros aquí; usar firma y dependencias.

**Dependencias de aplicación:** [CotizacionItemReporteData](../../app/BusinessLogic/Compras/Data/Cotizaciones/CotizacionItemReporteData.php); [CotizacionReporteData](../../app/BusinessLogic/Compras/Data/Cotizaciones/CotizacionReporteData.php); [ColaboradorReporteData](../../app/BusinessLogic/Compras/Data/Shared/ColaboradorReporteData.php); [DepartamentoReporteData](../../app/BusinessLogic/Compras/Data/Shared/DepartamentoReporteData.php); [EstadoReporteData](../../app/BusinessLogic/Compras/Data/Shared/EstadoReporteData.php); [MonedaReporteData](../../app/BusinessLogic/Compras/Data/Shared/MonedaReporteData.php); [PersonaReporteData](../../app/BusinessLogic/Compras/Data/Shared/PersonaReporteData.php); [ProductoReporteData](../../app/BusinessLogic/Compras/Data/Shared/ProductoReporteData.php); [ProveedorReporteData](../../app/BusinessLogic/Compras/Data/Shared/ProveedorReporteData.php); [VarianteReporteData](../../app/BusinessLogic/Compras/Data/Shared/VarianteReporteData.php); [SolicitudItemReporteData](../../app/BusinessLogic/Compras/Data/Solicitudes/SolicitudItemReporteData.php); [SolicitudReporteData](../../app/BusinessLogic/Compras/Data/Solicitudes/SolicitudReporteData.php); [Colaborador](../../app/Repository/Models/Colaboradores/Colaborador.php); [Cotizacion](../../app/Repository/Models/Compras/Cotizacion.php); [CotizacionItem](../../app/Repository/Models/Compras/CotizacionItem.php); [Solicitud](../../app/Repository/Models/Compras/Solicitud.php); [SolicitudItem](../../app/Repository/Models/Compras/SolicitudItem.php); [Persona](../../app/Repository/Models/Personas/Persona.php)

**Expresiones observadas (número de línea del corte):**

```php
// Cálculo/filtrado delegado; seguir dependencias.
```

## ObtenerLotesCuarentena

**Fuente:** [app/Repository/Queries/Inventario/Alertas/ObtenerLotesCuarentena.php](../../app/Repository/Queries/Inventario/Alertas/ObtenerLotesCuarentena.php)

**Contrato público:**

```php
public function ejecutar(array $filtros = []): Collection
```

**Claves de entrada leídas en este archivo:** `fecha_desde`, `producto_id`

**Dependencias de aplicación:** [EstadoLote](../../app/Enums/Inventario/EstadoLote.php); [Lote](../../app/Repository/Models/Inventario/Lote.php)

**Expresiones observadas (número de línea del corte):**

```php
30: ->where('estado', EstadoLote::Cuarentena)
33: fn ($q, $productoId) => $q->where('producto_id', $productoId)
37: fn ($q, $fechaDesde) => $q->where('updated_at', '>=', Carbon::parse($fechaDesde)->startOfDay())
```

## ObtenerLotesProximosVencer

**Fuente:** [app/Repository/Queries/Inventario/Alertas/ObtenerLotesProximosVencer.php](../../app/Repository/Queries/Inventario/Alertas/ObtenerLotesProximosVencer.php)

**Contrato público:**

```php
public function ejecutar(array $filtros = []): Collection
```

**Claves de entrada leídas en este archivo:** `dias`, `producto_id`

**Dependencias de aplicación:** [EstadoLote](../../app/Enums/Inventario/EstadoLote.php); [Lote](../../app/Repository/Models/Inventario/Lote.php)

**Expresiones observadas (número de línea del corte):**

```php
31: ->whereIn('estado', [EstadoLote::Disponible, EstadoLote::Cuarentena])
32: ->whereNotNull('fecha_vencimiento')
33: ->where('fecha_vencimiento', '>', now()->toDateString())
34: ->where('fecha_vencimiento', '<=', now()->addDays($dias)->toDateString())
37: fn ($q, $productoId) => $q->where('producto_id', $productoId)
```

## ObtenerLotesVencidos

**Fuente:** [app/Repository/Queries/Inventario/Alertas/ObtenerLotesVencidos.php](../../app/Repository/Queries/Inventario/Alertas/ObtenerLotesVencidos.php)

**Contrato público:**

```php
public function ejecutar(array $filtros = []): Collection
```

**Claves de entrada leídas en este archivo:** `producto_id`

**Dependencias de aplicación:** [EstadoLote](../../app/Enums/Inventario/EstadoLote.php); [Lote](../../app/Repository/Models/Inventario/Lote.php)

**Expresiones observadas (número de línea del corte):**

```php
29: ->where(function ($query) {
30: $query->where('estado', EstadoLote::Vencido)
32: $q->whereNotNull('fecha_vencimiento')
33: ->where('fecha_vencimiento', '<=', now()->toDateString())
34: ->where('cantidad_disponible', '>', 0);
39: fn ($q, $productoId) => $q->where('producto_id', $productoId)
```

## ObtenerRotacionInventario

**Fuente:** [app/Repository/Queries/Inventario/Gestion/ObtenerRotacionInventario.php](../../app/Repository/Queries/Inventario/Gestion/ObtenerRotacionInventario.php)

**Contrato público:**

```php
public function ejecutar(array $filtros = []): Collection
```

**Claves de entrada leídas en este archivo:** `meses`

**Dependencias de aplicación:** [RotacionProductoData](../../app/BusinessLogic/Inventario/Data/Gestion/RotacionProductoData.php)

**Expresiones observadas (número de línea del corte):**

```php
34: $resultado = DB::table(DB::raw('('.$salidasSql.') as sal'))
37: ->select([
40: DB::raw('COALESCE(sp.stock_promedio, 0) as stock_promedio'),
41: DB::raw('CASE WHEN COALESCE(sp.stock_promedio, 0) > 0 THEN ROUND((sal.total_salidas / sp.stock_promedio), 2) ELSE 0 END as indice_rotacion'),
63: ->whereIn('m.tipo', ['MOV_SALIDA', 'MOV_AJUSTE', 'CONSUMO'])
64: ->where('m.created_at', '>=', $fechaDesde)
65: ->select([
68: DB::raw('SUM(m.cantidad) as total_salidas'),
70: ->groupBy('p.id', 'p.nombre');
77: ->whereNull('l.deleted_at')
78: ->select([
80: DB::raw('AVG(l.cantidad_disponible) as stock_promedio'),
82: ->groupBy('p.id');
```

## ObtenerLotesMerma

**Fuente:** [app/Repository/Queries/Inventario/Mermas/ObtenerLotesMerma.php](../../app/Repository/Queries/Inventario/Mermas/ObtenerLotesMerma.php)

**Contrato público:**

```php
public function ejecutar(array $filtros = []): Collection
```

**Claves de entrada leídas en este archivo:** `motivo`, `periodo_desde`, `periodo_hasta`

**Dependencias de aplicación:** [EstadoLote](../../app/Enums/Inventario/EstadoLote.php); [Lote](../../app/Repository/Models/Inventario/Lote.php)

**Expresiones observadas (número de línea del corte):**

```php
30: ->whereIn('estado', [EstadoLote::Vencido, EstadoLote::Rechazado])
33: fn ($q, $periodoDesde) => $q->where('updated_at', '>=', Carbon::parse($periodoDesde)->startOfDay())
37: fn ($q, $periodoHasta) => $q->where('updated_at', '<=', Carbon::parse($periodoHasta)->endOfDay())
41: fn ($q) => $q->where('estado', EstadoLote::Vencido)
45: fn ($q) => $q->where('estado', EstadoLote::Rechazado)
```

## ObtenerMermasTotales

**Fuente:** [app/Repository/Queries/Inventario/Mermas/ObtenerMermasTotales.php](../../app/Repository/Queries/Inventario/Mermas/ObtenerMermasTotales.php)

**Contrato público:**

```php
public function ejecutar(array $filtros = []): Collection
public function totalPerdidas(array $filtros = []): float
```

**Claves de entrada leídas en este archivo:** `periodo_desde`, `periodo_hasta`

**Dependencias de aplicación:** [MermaDetalleData](../../app/BusinessLogic/Inventario/Data/Mermas/MermaDetalleData.php)

**Expresiones observadas (número de línea del corte):**

```php
47: $sum = $this->ejecutar($filtros)->sum('perdidaTotal');
66: ->where('m.documento_tipo', '=', 'recepcion_item');
69: ->whereIn('m.tipo', array_keys($tiposBaja))
72: fn ($q, $periodoDesde) => $q->where('m.created_at', '>=', Carbon::parse($periodoDesde)->startOfDay())
76: fn ($q, $periodoHasta) => $q->where('m.created_at', '<=', Carbon::parse($periodoHasta)->endOfDay())
78: ->select([
82: DB::raw('SUM(m.cantidad) as cantidad_perdida'),
83: DB::raw('AVG(COALESCE(oci.precio_unitario, 0)) as costo_unitario'),
84: DB::raw('SUM(m.cantidad * COALESCE(oci.precio_unitario, 0)) as perdida_total'),
86: ->groupBy('m.tipo', 'm.referencia', 'p.nombre')
```

## ObtenerAjustesInventario

**Fuente:** [app/Repository/Queries/Inventario/Stock/ObtenerAjustesInventario.php](../../app/Repository/Queries/Inventario/Stock/ObtenerAjustesInventario.php)

**Contrato público:**

```php
public function ejecutar(array $filtros = [], int $perPage = 100): LengthAwarePaginator
```

**Claves de entrada leídas en este archivo:** `producto_id`

**Dependencias de aplicación:** [MovimientoStock](../../app/Repository/Models/Inventario/MovimientoStock.php)

**Expresiones observadas (número de línea del corte):**

```php
52: ->where('tipo', 'MOV_AJUSTE')
55: fn ($q) => $q->where('producto_id', $filtros['producto_id'])
59: fn ($q) => $q->where('created_at', '>=', Carbon::parse($fechaDesde)->startOfDay())
63: fn ($q) => $q->where('created_at', '<=', Carbon::parse($fechaHasta)->endOfDay())
```

## ObtenerAnalisisCostoVentas

**Fuente:** [app/Repository/Queries/Inventario/Stock/ObtenerAnalisisCostoVentas.php](../../app/Repository/Queries/Inventario/Stock/ObtenerAnalisisCostoVentas.php)

**Contrato público:**

```php
public function ejecutar(array $filtros = []): Collection
```

**Claves de entrada leídas en este archivo:** `fecha_desde`, `fecha_hasta`

**Dependencias de aplicación:** [CostoVentasData](../../app/BusinessLogic/Inventario/Data/Stock/CostoVentasData.php)

**Expresiones observadas (número de línea del corte):**

```php
63: ->whereNull('ri.deleted_at')
64: ->whereNull('rc.deleted_at')
65: ->whereBetween('rc.fecha_recepcion', [$fechaDesde->toDateString(), $fechaHasta->toDateString()])
66: ->select([
69: DB::raw('SUM(ri.cantidad_recibida) as cant_comprada'),
70: DB::raw('SUM(ri.cantidad_recibida * COALESCE(oci.precio_unitario * COALESCE(oc.tasa_cambio, 1.0), 0)) as costo_compra'),
72: ->groupBy('ri.producto_id', 'ri.producto_variante_id')
83: ->where('m.tipo', 'CONSUMO')
84: ->whereBetween('m.created_at', [$fechaDesde, $fechaHasta])
85: ->select([
87: DB::raw('SUM(ABS(m.cantidad)) as cant_consumida'),
88: DB::raw('SUM(COALESCE(m.costo_total, 0)) as costo_consumo'),
90: ->groupBy('m.producto_id')
100: ->whereNull('pv.deleted_at')
101: ->whereNull('p.deleted_at')
102: ->select([
126: $cantConsumida = max(0.0, (float) ($consumo->cant_consumida ?? 0.0));
127: $costoConsumo = max(0.0, (float) ($consumo->costo_consumo ?? 0.0));
```

## ObtenerMovimientosInventario

**Fuente:** [app/Repository/Queries/Inventario/Stock/ObtenerMovimientosInventario.php](../../app/Repository/Queries/Inventario/Stock/ObtenerMovimientosInventario.php)

**Contrato público:**

```php
public function ejecutar(array $filtros = [], int $perPage = 50): LengthAwarePaginator
```

**Claves de entrada leídas en este archivo:** `fecha_desde`, `fecha_hasta`, `lote_id`, `producto_id`, `tipo`

**Dependencias de aplicación:** [MovimientoStock](../../app/Repository/Models/Inventario/MovimientoStock.php)

**Expresiones observadas (número de línea del corte):**

```php
53: fn ($q, $tipo) => $q->where('tipo', $tipo)
57: fn ($q, $productoId) => $q->where('producto_id', $productoId)
61: fn ($q, $loteId) => $q->where('lote_id', $loteId)
65: fn ($q, $fechaDesde) => $q->where('created_at', '>=', Carbon::parse($fechaDesde)->startOfDay())
69: fn ($q, $fechaHasta) => $q->where('created_at', '<=', Carbon::parse($fechaHasta)->endOfDay())
```

## ObtenerStockMinimo

**Fuente:** [app/Repository/Queries/Inventario/Stock/ObtenerStockMinimo.php](../../app/Repository/Queries/Inventario/Stock/ObtenerStockMinimo.php)

**Contrato público:**

```php
public function ejecutar(array $filtros = []): Collection
```

**Claves de entrada leídas en este archivo:** `categoria_id`

**Dependencias de aplicación:** [StockMinimoData](../../app/BusinessLogic/Inventario/Data/Stock/StockMinimoData.php)

**Expresiones observadas (número de línea del corte):**

```php
37: ->select([
40: DB::raw('SUM(cantidad) as total_almacen'),
42: ->groupBy('producto_id', 'producto_variante_id')
54: ->whereNull('s.deleted_at')
55: ->select([
58: DB::raw('SUM(s.cantidad_ideal) as total_ideal'),
59: DB::raw('SUM(s.cantidad_actual) as total_actual'),
61: ->groupBy('pv.producto_id', 's.producto_variante_id')
74: ->whereNull('pv.deleted_at')
75: ->whereNull('p.deleted_at')
78: fn ($q) => $q->where('p.categoria_id', $filtros['categoria_id'])
80: ->select([
103: $pendiente = max(0.0, $ideal - $actual);
```

## ObtenerStockPorProducto

**Fuente:** [app/Repository/Queries/Inventario/Stock/ObtenerStockPorProducto.php](../../app/Repository/Queries/Inventario/Stock/ObtenerStockPorProducto.php)

**Contrato público:**

```php
public function ejecutar(array $filtros = []): Collection
```

**Claves de entrada leídas en este archivo:** `categoria_id`, `producto_id`, `ubicacion_id`

**Dependencias de aplicación:** [StockProductoData](../../app/BusinessLogic/Inventario/Data/Stock/StockProductoData.php); [EstadoLote](../../app/Enums/Inventario/EstadoLote.php)

**Expresiones observadas (número de línea del corte):**

```php
50: ->whereNull('l.deleted_at')
53: fn ($q, $productoId) => $q->where('l.producto_id', $productoId)
57: fn ($q, $ubicacionId) => $q->where('l.ubicacion_id', $ubicacionId)
61: fn ($q, $categoriaId) => $q->where('p.categoria_id', $categoriaId)
63: ->select([
70: DB::raw('SUM(CASE WHEN l.estado = '.EstadoLote::Disponible->value.' THEN l.cantidad_disponible ELSE 0 END) as stock_disponible'),
71: DB::raw('SUM(CASE WHEN l.estado = '.EstadoLote::Cuarentena->value.' THEN l.cantidad_disponible ELSE 0 END) as stock_cuarentena'),
72: DB::raw('COUNT(l.id) as total_lotes'),
74: ->groupBy('p.id', 'p.nombre', 'pv.nombre_variante', 'cat.nombre', 'u.id', 'u.nombre')
```

## ObtenerValorizacionInventario

**Fuente:** [app/Repository/Queries/Inventario/Stock/ObtenerValorizacionInventario.php](../../app/Repository/Queries/Inventario/Stock/ObtenerValorizacionInventario.php)

**Contrato público:**

```php
public function ejecutar(array $filtros = []): Collection
public function totalGeneral(array $filtros = []): float
```

**Claves de entrada leídas en este archivo:** `producto_id`, `ubicacion_id`

**Dependencias de aplicación:** [ValorizacionCategoriaData](../../app/BusinessLogic/Inventario/Data/Stock/ValorizacionCategoriaData.php); [EstadoLote](../../app/Enums/Inventario/EstadoLote.php)

**Expresiones observadas (número de línea del corte):**

```php
47: $total = $this->ejecutar($filtros)->sum('valorTotal');
64: ->whereNull('l.deleted_at')
65: ->where('l.estado', EstadoLote::Disponible->value)
66: ->where('l.cantidad_disponible', '>', 0)
69: fn ($q, $ubicacionId) => $q->where('l.ubicacion_id', $ubicacionId)
73: fn ($q, $productoId) => $q->where('l.producto_id', $productoId)
75: ->select([
80: DB::raw('SUM(l.cantidad_disponible) as stock_total'),
81: DB::raw('AVG(COALESCE(l.costo_unitario, 0)) as costo_promedio'),
82: DB::raw('SUM(l.cantidad_disponible * COALESCE(l.costo_unitario, 0)) as valor_total'),
84: ->groupBy('p.id', 'p.nombre', 'cat.nombre', 'u.nombre')
```

## TrazabilidadLoteHaciaAdelante

**Fuente:** [app/Repository/Queries/Inventario/Trazabilidad/TrazabilidadLoteHaciaAdelante.php](../../app/Repository/Queries/Inventario/Trazabilidad/TrazabilidadLoteHaciaAdelante.php)

**Contrato público:**

```php
public function ejecutar(int $loteId): TrazabilidadAdelanteData
```

**Claves de entrada leídas en este archivo:** No se leen claves literales de filtros aquí; usar firma y dependencias.

**Dependencias de aplicación:** [LoteAlertaData](../../app/BusinessLogic/Inventario/Data/Lotes/LoteAlertaData.php); [MovimientoTrazabilidadData](../../app/BusinessLogic/Inventario/Data/Trazabilidad/MovimientoTrazabilidadData.php); [TrazabilidadAdelanteData](../../app/BusinessLogic/Inventario/Data/Trazabilidad/TrazabilidadAdelanteData.php); [Lote](../../app/Repository/Models/Inventario/Lote.php); [MovimientoStock](../../app/Repository/Models/Inventario/MovimientoStock.php)

**Expresiones observadas (número de línea del corte):**

```php
52: ->where('lote_id', $loteId)
```

## ObtenerReporteOperacionHoteleraQuery

**Fuente:** [app/Repository/Queries/Limpieza/Reportes/ObtenerReporteOperacionHoteleraQuery.php](../../app/Repository/Queries/Limpieza/Reportes/ObtenerReporteOperacionHoteleraQuery.php)

**Contrato público:**

```php
public function ejecutar(array $params = []): array
```

**Claves de entrada leídas en este archivo:** `fecha_desde`, `fecha_fin`, `fecha_hasta`, `fecha_inicio`

**Dependencias de aplicación:** [EstadoEspacio](../../app/Enums/HabitacionesEspacios/EstadoEspacio.php); [EstadoLimpieza](../../app/Enums/Limpieza/EstadoLimpieza.php); [Producto](../../app/Repository/Models/Catalogos/Producto.php); [Habitacion](../../app/Repository/Models/Habitaciones/Habitacion.php); [LimpiezaEjecucion](../../app/Repository/Models/Limpieza/LimpiezaEjecucion.php); [SustitucionStock](../../app/Repository/Models/Limpieza/SustitucionStock.php)

**Expresiones observadas (número de línea del corte):**

```php
30: ->whereBetween('fecha', [$fechaInicio, $fechaFin])
48: 'ejecuciones' => $ejecuciones->count(),
49: 'finalizadas' => $finalizadas->count(),
50: 'pendientes' => $ejecuciones->where('estado', EstadoLimpieza::Pendiente)->count(),
51: 'en_progreso' => $ejecuciones->where('estado', EstadoLimpieza::EnProgreso)->count(),
52: 'bloqueadas' => $this->habitacionesBloqueadas()->count(),
53: 'tiempo_promedio_minutos' => $tiempos->isEmpty() ? 0 : (int) round($this->numero($tiempos->avg())),
141: ->whereIn('estado', [
172: ->whereHas('ejecucion', fn ($query) => $query->whereBetween('fecha', [$fechaInicio, $fechaFin]))
191: ->groupBy(fn (array $item): string => $item['habitacion'].'|'.$item['producto'])
195: 'cantidad' => $this->numero($items->sum('cantidad')),
243: ->groupBy(fn (LimpiezaEjecucion $ejecucion): string => ($ejecucion->colaborador_id ?? 0).'|'.($ejecucion->turno_id ?? 0))
255: 'asignadas' => $items->count(),
256: 'finalizadas' => $finalizadas->count(),
257: 'promedio_minutos' => $minutos->isEmpty() ? 0 : (int) round($this->numero($minutos->avg())),
```

## ObtenerMonedaPorIdQuery

**Fuente:** [app/Repository/Queries/Monedas/ObtenerMonedaPorIdQuery.php](../../app/Repository/Queries/Monedas/ObtenerMonedaPorIdQuery.php)

**Contrato público:**

```php
public function ejecutar(int $id): ?Moneda
```

**Claves de entrada leídas en este archivo:** No se leen claves literales de filtros aquí; usar firma y dependencias.

**Dependencias de aplicación:** [Moneda](../../app/Repository/Models/Monedas/Moneda.php)

**Expresiones observadas (número de línea del corte):**

```php
// Cálculo/filtrado delegado; seguir dependencias.
```

## ObtenerTasaCambioQuery

**Fuente:** [app/Repository/Queries/Monedas/ObtenerTasaCambioQuery.php](../../app/Repository/Queries/Monedas/ObtenerTasaCambioQuery.php)

**Contrato público:**

```php
public function ejecutar(
        \DateTimeInterface|string $fecha,
        string $origenCodigo = 'USD',
        string $destinoCodigo = 'NIO',
    ): float
public function ejecutarRegistro(
        \DateTimeInterface|string $fecha,
        string $origenCodigo = 'USD',
        string $destinoCodigo = 'NIO',
    ): ?TasaCambio
```

**Claves de entrada leídas en este archivo:** No se leen claves literales de filtros aquí; usar firma y dependencias.

**Dependencias de aplicación:** [TasaCambio](../../app/Repository/Models/Monedas/TasaCambio.php)

**Expresiones observadas (número de línea del corte):**

```php
// Cálculo/filtrado delegado; seguir dependencias.
```

## CuentasCobrarQuery

**Fuente vigente:** [CuentasCobrarQuery](../../app/Repository/Queries/Reportes/CuentasCobrarQuery.php)

**Contrato público:**

```php
public function reservasConSaldo(string $fechaInicio, string $fechaFin): Collection
public function cuentasPendientes(string $fechaInicio, string $fechaFin): Collection
public function totalesPorMoneda(string $fechaInicio, string $fechaFin): array
```

**Dependencias:** [ValidarRangoFinanciero](../../app/BusinessLogic/Reportes/ValidarRangoFinanciero.php); [EstadoCuenta](../../app/Enums/Cuentas/EstadoCuenta.php); [EstadoReserva](../../app/Enums/Reservas/EstadoReserva.php); [Cuenta](../../app/Repository/Models/Cuentas/Cuenta.php); [Reserva](../../app/Repository/Models/Reservas/Reserva.php)

**Aceptación y alcance:** [implementación de prioridades altas](../auditoria/implementacion-prioridades-altas-2026-12-02.md). Pruebas: [PrioridadesFinancierasTest](../../tests/Feature/Facturacion/PrioridadesFinancierasTest.php). No se declara aceptación de todos los flujos por esta referencia.

**Claves literales de filtros locales:** Ver firmas y dependencias; no se inventan filtros comunes.

**Expresiones locales:**

```php
26: ->where('saldo', '>', 0)
27: ->whereNotIn('estado', [EstadoReserva::CANCELADA->value, EstadoReserva::NO_SHOW->value])
29: ->whereDoesntHave('cuentas', fn ($query) => $query->withTrashed())
30: ->whereDate('created_at', '>=', $fechaInicio)
31: ->whereDate('created_at', '<=', $fechaFin)
44: ->where('saldo', '>', 0)
45: ->whereNotIn('estado', [EstadoCuenta::ANULADA->value, EstadoCuenta::CERRADA->value])
46: ->whereDate('created_at', '>=', $fechaInicio)
47: ->whereDate('created_at', '<=', $fechaFin)
64: $totales[$key]['total'] = round($totales[$key]['total'] + (float) $documento->saldo, 2);
```

## FacturacionVentasQuery

**Fuente vigente:** [FacturacionVentasQuery](../../app/Repository/Queries/Reportes/FacturacionVentasQuery.php)

**Contrato público:**

```php
public function porRango(string $fechaInicio, string $fechaFin): Collection
public function resumenTotales(string $fechaInicio, string $fechaFin, ?int $monedaId = null): array
public function totalesPorMoneda(string $fechaInicio, string $fechaFin): array
```

**Dependencias:** [EstadoFactura](../../app/Enums/Facturacion/EstadoFactura.php); [Factura](../../app/Repository/Models/Facturacion/Factura.php); [Moneda](../../app/Repository/Models/Monedas/Moneda.php)

**Aceptación y alcance:** [implementación de prioridades altas](../auditoria/implementacion-prioridades-altas-2026-12-02.md). Pruebas: [PrioridadesFinancierasTest](../../tests/Feature/Facturacion/PrioridadesFinancierasTest.php). No se declara aceptación de todos los flujos por esta referencia.

**Claves literales de filtros locales:** Ver firmas y dependencias; no se inventan filtros comunes.

**Expresiones locales:**

```php
20: ->whereDate('fecha_emision', '>=', $fechaInicio)
21: ->whereDate('fecha_emision', '<=', $fechaFin)
22: ->whereIn('estado', [EstadoFactura::Emitida->value, EstadoFactura::Ajustada->value])
37: $monedaId ??= Moneda::query()->where('es_predeterminada', true)->first()?->id;
38: $facturas = $this->porRango($fechaInicio, $fechaFin)->where('moneda_id', $monedaId);
41: 'totalSubtotal' => (float) $facturas->sum(fn (Factura $f) => (float) $f->subtotal),
42: 'totalImpuestos' => (float) $facturas->sum(fn (Factura $f) => (float) $f->iva_total),
43: 'totalGeneral' => (float) $facturas->sum(fn (Factura $f) => (float) $f->total),
44: 'cantidadFacturas' => $facturas->count(),
55: $totales[$key]['subtotal'] = round($totales[$key]['subtotal'] + (float) $factura->subtotal, 2);
56: $totales[$key]['impuestos'] = round($totales[$key]['impuestos'] + (float) $factura->iva_total, 2);
57: $totales[$key]['total'] = round($totales[$key]['total'] + (float) $factura->total, 2);
```

## HuespedesQuery

**Fuente:** [app/Repository/Queries/Reportes/HuespedesQuery.php](../../app/Repository/Queries/Reportes/HuespedesQuery.php)

**Contrato público:**

```php
public function todosConReservas(): Collection
```

**Claves de entrada leídas en este archivo:** No se leen claves literales de filtros aquí; usar firma y dependencias.

**Dependencias de aplicación:** [Cliente](../../app/Repository/Models/Clientes/Cliente.php)

**Expresiones observadas (número de línea del corte):**

```php
// Cálculo/filtrado delegado; seguir dependencias.
```

## InteligenciaNegocioDashboardQuery

**Fuente:** [app/Repository/Queries/Reportes/InteligenciaNegocioDashboardQuery.php](../../app/Repository/Queries/Reportes/InteligenciaNegocioDashboardQuery.php)

**Contrato público:**

```php
public static function limpiarCache(): void
public function paraRango(string $fechaInicio, string $fechaFin): array
```

**Claves de entrada leídas en este archivo:** No se leen claves literales de filtros aquí; usar firma y dependencias.

**Dependencias de aplicación:** [EstadoLimpieza](../../app/Enums/Limpieza/EstadoLimpieza.php); [EstadoReserva](../../app/Enums/Reservas/EstadoReserva.php); [EstadoReservaDetalle](../../app/Enums/Reservas/EstadoReservaDetalle.php); [TipoRecursoReservable](../../app/Enums/Reservas/TipoRecursoReservable.php); [Cuenta](../../app/Repository/Models/Cuentas/Cuenta.php); [Factura](../../app/Repository/Models/Facturacion/Factura.php); [Habitacion](../../app/Repository/Models/Habitaciones/Habitacion.php); [Lote](../../app/Repository/Models/Inventario/Lote.php); [Stock](../../app/Repository/Models/Inventario/Stock.php); [LimpiezaEjecucion](../../app/Repository/Models/Limpieza/LimpiezaEjecucion.php); [Promocion](../../app/Repository/Models/Promociones/Promocion.php); [PromocionBeneficioUso](../../app/Repository/Models/Promociones/PromocionBeneficioUso.php); [Reserva](../../app/Repository/Models/Reservas/Reserva.php); [ReservaDetalle](../../app/Repository/Models/Reservas/ReservaDetalle.php); [Pedido](../../app/Repository/Models/Restaurante/Pedido.php)

**Expresiones observadas (número de línea del corte):**

```php
64: ->whereBetween('created_at', [$inicio, $fin])
65: ->count();
68: ->whereBetween('created_at', [$inicio, $fin])
69: ->sum('descuento');
71: $promocionesActivas = (int) Promocion::query()->vigentes()->count();
73: ->whereBetween('created_at', [$inicio, $fin])
74: ->whereNotNull('promocion_id')
75: ->count();
77: ->whereBetween('usado_en', [$inicio, $fin])
78: ->count();
80: ->whereBetween('usado_en', [$inicio, $fin])
81: ->sum('monto_descuento');
83: $habitacionesTotales = (int) Habitacion::query()->count();
85: ->whereNotIn('estado', [EstadoReserva::CANCELADA->value, EstadoReserva::NO_SHOW->value])
86: ->whereDate('fecha_check_in', '<=', $hoy->toDateString())
87: ->whereDate('fecha_check_out', '>=', $hoy->toDateString())
88: ->count();
106: ->whereDate('fecha_check_in', $hoy->toDateString())
107: ->whereNotIn('estado', [EstadoReserva::CANCELADA->value, EstadoReserva::NO_SHOW->value])
108: ->count(),
110: ->whereDate('fecha_check_out', $hoy->toDateString())
111: ->whereNotIn('estado', [EstadoReserva::CANCELADA->value, EstadoReserva::NO_SHOW->value])
112: ->count(),
114: ->whereDate('fecha', $hoy->toDateString())
115: ->count(),
117: ->whereDate('fecha', $hoy->toDateString())
118: ->where('estado', EstadoLimpieza::Pendiente->value)
119: ->count(),
120: 'stock_bajo' => Stock::query()->where('cantidad', '<=', 0)->count(),
122: ->whereBetween('fecha_vencimiento', [$hoy->toDateString(), $hoy->addDays(15)->toDateString()])
123: ->count(),
149: ->whereBetween('created_at', [$inicio, $fin]);
151: $totalReservas = (float) (clone $reservas)->sum('total');
152: $totalCobrado = (float) (clone $reservas)->sum('total_pagado');
153: $totalDescuentos = (float) (clone $reservas)->sum('descuento');
154: $cantidadReservas = (int) (clone $reservas)->count();
156: ->whereIn('estado', [
163: ->count();
165: ->whereIn('estado', [EstadoReserva::CANCELADA->value, EstadoReserva::NO_SHOW->value])
166: ->count();
168: $habitacionesDisponibles = (int) Habitacion::query()->count();
170: $nochesVendidas = max(0, $nochesVendidas);
174: $diasPeriodo = max(1, (int) $inicio->startOfDay()->diffInDays($fin->startOfDay()) + 1);
175: $nochesDisponibles = max(0, $habitacionesDisponibles * $diasPeriodo);
176: $ocupacion = $nochesDisponibles > 0 ? round(($nochesVendidas / $nochesDisponibles) * 100, 1) : 0.0;
177: $adr = $nochesVendidas > 0 ? round($totalReservas / $nochesVendidas, 2) : 0.0;
178: $revpar = $nochesDisponibles > 0 ? round($totalReservas / $nochesDisponibles, 2) : 0.0;
181: ->whereBetween('created_at', [$inicio, $fin])
182: ->sum('subtotal');
185: ->whereBetween('fecha_emision', [$inicio, $fin])
186: ->sum('total');
200: 'conversion' => $cantidadReservas > 0 ? round(($reservasConfirmadas / $cantidadReservas) * 100, 1) : 0.0,
201: 'cancelacion' => $cantidadReservas > 0 ? round(($reservasCanceladas / $cantidadReservas) * 100, 1) : 0.0,
221: ->where('recursos_reservables.tipo', TipoRecursoReservable::HABITACION->value)
222: ->where('reserva_detalles.estado', '!=', EstadoReservaDetalle::CANCELADO->value)
223: ->whereNull('reserva_detalles.parent_id')
224: ->whereBetween('reserva_detalles.fecha_inicio', [$inicio->toDateString(), $fin->toDateString()])
225: ->whereHas('reserva', fn ($q) => $q->whereNotIn('estado', [EstadoReserva::CANCELADA->value, EstadoReserva::NO_SHOW->value]))
232: return max(0, $detalles->sum(function (ReservaDetalle $detalle): int {
235: return max(1, (int) $detalle->fecha_inicio->diffInDays($fin));
245: ->whereBetween('fecha_check_in', [$inicio->toDateString(), $fin->toDateString()])
246: ->whereNotIn('estado', [EstadoReserva::CANCELADA->value, EstadoReserva::NO_SHOW->value])
253: return max(0, $reservas->sum(function (Reserva $reserva): int {
258: return max(1, (int) $reserva->fecha_check_in->diffInDays($reserva->fecha_check_out));
282: ->whereBetween('created_at', [$inicio, $fin]);
284: $creadas = (int) (clone $reservas)->count();
286: ->whereIn('estado', [
293: ->count();
295: ->whereIn('estado', [EstadoReserva::CANCELADA->value, EstadoReserva::NO_SHOW->value])
296: ->count();
298: ->whereBetween('fecha_check_in', [$inicio->toDateString(), $fin->toDateString()])
299: ->whereNotIn('estado', [EstadoReserva::CANCELADA->value, EstadoReserva::NO_SHOW->value])
300: ->count();
307: 'conversion' => $creadas > 0 ? round(($confirmadas / $creadas) * 100, 1) : 0.0,
308: 'cancelacion' => $creadas > 0 ? round(($canceladas / $creadas) * 100, 1) : 0.0,
319: ->whereBetween('reservas.created_at', [$inicio, $fin])
320: ->selectRaw('promociones.nombre as nombre, COUNT(reservas.id) as reservas, COALESCE(SUM(reservas.total), 0) as ingresos, COALESCE(SUM(reservas.descuento), 0) as descuento')
321: ->groupBy('promociones.id', 'promociones.nombre')
340: ->whereBetween('created_at', [$inicio, $fin])
341: ->selectRaw('estado, COUNT(*) as total')
342: ->groupBy('estado')
364: ->whereBetween('created_at', [$inicio, $fin])
365: ->selectRaw('DATE(created_at) as fecha, COALESCE(SUM(total), 0) as total')
366: ->groupByRaw('DATE(created_at)')
382: ->whereBetween('fecha_emision', [$inicio, $fin])
383: ->selectRaw('DATE(fecha_emision) as fecha, COALESCE(SUM(total), 0) as total')
384: ->groupByRaw('DATE(fecha_emision)')
402: ->whereNotIn('estado', [EstadoReserva::CANCELADA->value, EstadoReserva::NO_SHOW->value])
403: ->whereDate('fecha_check_out', '>=', $inicio->toDateString())
404: ->whereDate('fecha_check_in', '<=', $fin->toDateString())
420: })->count();
424: 'ocupacion' => $habitacionesTotales > 0 ? round(($ocupadas / $habitacionesTotales) * 100, 1) : 0.0,
439: ->whereBetween('fecha_check_in', [$inicio->toDateString(), $fin->toDateString()])
440: ->whereNotIn('estado', [EstadoReserva::CANCELADA->value, EstadoReserva::NO_SHOW->value])
442: ->groupBy(fn (Reserva $reserva): string => $reserva->fecha_check_in?->format('Y-m') ?? 'Sin fecha')
445: $sum = $reservas->sum('total');
450: 'reservas' => $reservas->count(),
```

## ObtenerDatosBaseReporte

**Fuente:** [app/Repository/Queries/Reportes/ObtenerDatosBaseReporte.php](../../app/Repository/Queries/Reportes/ObtenerDatosBaseReporte.php)

**Contrato público:**

```php
public function execute(string $codigoReporte, mixed $record = null, array $filtros = []): array
```

**Claves de entrada leídas en este archivo:** `codigo`, `id`, `referencia_id`

**Dependencias de aplicación:** [RegistrarAuditoriaReporte](../../app/Interactors/Reportes/RegistrarAuditoriaReporte.php); [HotelInfo](../../app/Support/Barcode/Support/HotelInfo.php)

**Expresiones observadas (número de línea del corte):**

```php
// Cálculo/filtrado delegado; seguir dependencias.
```

## ObtenerMetricasEjecutivasQuery

**Fuente vigente:** [ObtenerMetricasEjecutivasQuery](../../app/Repository/Queries/Reportes/ObtenerMetricasEjecutivasQuery.php)

**Contrato público:**

```php
public function ejecutar(string $fechaInicio, string $fechaFin): array
```

**Dependencias:** [ValidarRangoFinanciero](../../app/BusinessLogic/Reportes/ValidarRangoFinanciero.php)

**Aceptación y alcance:** [implementación de prioridades altas](../auditoria/implementacion-prioridades-altas-2026-12-02.md). Pruebas: [PrioridadesFinancierasTest](../../tests/Feature/Facturacion/PrioridadesFinancierasTest.php). No se declara aceptación de todos los flujos por esta referencia.

**Claves literales de filtros locales:** Ver firmas y dependencias; no se inventan filtros comunes.

**Expresiones locales:**

```php
// Delegado; seguir dependencias.
```

## ObtenerMetricasOperacionQuery

**Fuente:** [app/Repository/Queries/Reportes/ObtenerMetricasOperacionQuery.php](../../app/Repository/Queries/Reportes/ObtenerMetricasOperacionQuery.php)

**Contrato público:**

```php
public function paraRango(string $fechaInicio, string $fechaFin): array
```

**Claves de entrada leídas en este archivo:** No se leen claves literales de filtros aquí; usar firma y dependencias.

**Dependencias de aplicación:** [EstadoActivo](../../app/Enums/Activos/EstadoActivo.php); [EstadoMantenimiento](../../app/Enums/Activos/EstadoMantenimiento.php); [EstadoEspacio](../../app/Enums/HabitacionesEspacios/EstadoEspacio.php); [EstadoLimpieza](../../app/Enums/Limpieza/EstadoLimpieza.php); [Activo](../../app/Repository/Models/Activos/Activo.php); [ActivoMantenimiento](../../app/Repository/Models/Activos/ActivoMantenimiento.php); [Habitacion](../../app/Repository/Models/Habitaciones/Habitacion.php); [LimpiezaEjecucion](../../app/Repository/Models/Limpieza/LimpiezaEjecucion.php)

**Expresiones observadas (número de línea del corte):**

```php
66: ->whereDate('fecha', '>=', $inicio->toDateString())
67: ->whereDate('fecha', '<=', $fin->toDateString())
79: 'ejecuciones' => $ejecuciones->count(),
80: 'finalizadas' => $finalizadas->count(),
81: 'pendientes' => $ejecuciones->where('estado', EstadoLimpieza::Pendiente)->count(),
82: 'en_progreso' => $ejecuciones->where('estado', EstadoLimpieza::EnProgreso)->count(),
83: 'limpiezas_pendientes' => $ejecuciones->whereIn('estado', [EstadoLimpieza::Pendiente, EstadoLimpieza::EnProgreso])->count(),
84: 'tiempo_promedio_minutos' => $tiempos->isEmpty() ? 0 : (int) round($this->numero($tiempos->avg())),
87: ->whereIn('estado', [EstadoMantenimiento::Programado->value, EstadoMantenimiento::EnProceso->value])
88: ->whereDate('fecha_programada', '<', $hoy->toDateString())
89: ->count(),
91: ->where('estado', EstadoMantenimiento::Programado->value)
92: ->whereDate('fecha_programada', '>=', $hoy->toDateString())
93: ->whereDate('fecha_programada', '<=', $hoy->addDays(7)->toDateString())
94: ->count(),
96: ->where('estado', EstadoActivo::EnMantenimiento->value)
97: ->count(),
99: ->whereNotNull('fecha_garantia_fin')
100: ->where('fecha_garantia_fin', '<=', $hoy->addDays(90)->toDateString())
101: ->count(),
111: ->whereIn('estado', [
130: ->whereIn('estado', [
136: ->count();
146: ->whereIn('estado', [EstadoMantenimiento::Programado->value, EstadoMantenimiento::EnProceso->value])
147: ->whereDate('fecha_programada', '<', CarbonImmutable::today()->toDateString())
168: ->where('estado', EstadoMantenimiento::Programado->value)
169: ->whereDate('fecha_programada', '>=', $hoy->toDateString())
170: ->whereDate('fecha_programada', '<=', $hoy->addDays(7)->toDateString())
```

## RendimientoHabitacionesQuery

**Fuente:** [app/Repository/Queries/Reportes/RendimientoHabitacionesQuery.php](../../app/Repository/Queries/Reportes/RendimientoHabitacionesQuery.php)

**Contrato público:**

```php
public function categorias(): array
```

**Claves de entrada leídas en este archivo:** No se leen claves literales de filtros aquí; usar firma y dependencias.

**Dependencias de aplicación:** [CatalogoTipo](../../app/Enums/Catalogos/CatalogoTipo.php); [EstadoGeneral](../../app/Enums/Shared/EstadoGeneral.php); [Catalogo](../../app/Repository/Models/Catalogos/Catalogo.php); [Habitacion](../../app/Repository/Models/Habitaciones/Habitacion.php); [Precio](../../app/Repository/Models/Shared/Precio.php)

**Expresiones observadas (número de línea del corte):**

```php
27: ->whereHas('catalogoTipo', fn (Builder $q) => $q->where('codigo', CatalogoTipo::CATEGORIA_HABITACION->value))
33: 'capacidad_total' => $categoria->habitaciones->sum(
36: 'habitaciones_activas' => $categoria->habitaciones->count(),
48: ->min('precio');
```

## ReservasOcupacionQuery

**Fuente:** [app/Repository/Queries/Reportes/ReservasOcupacionQuery.php](../../app/Repository/Queries/Reportes/ReservasOcupacionQuery.php)

**Contrato público:**

```php
public function paraOcupacion(string $fechaInicio, string $fechaFin, ?string $estado): Collection
public function paraEstados(string $fechaInicio, string $fechaFin, ?string $estado): Collection
public function paraVentas(string $fechaInicio, string $fechaFin, ?string $tipoPago): Collection
public function ocupacionPorDia(string $fechaInicio, string $fechaFin): array
```

**Claves de entrada leídas en este archivo:** No se leen claves literales de filtros aquí; usar firma y dependencias.

**Dependencias de aplicación:** [EstadoReserva](../../app/Enums/Reservas/EstadoReserva.php); [EstadoReservaDetalle](../../app/Enums/Reservas/EstadoReservaDetalle.php); [Habitacion](../../app/Repository/Models/Habitaciones/Habitacion.php); [Reserva](../../app/Repository/Models/Reservas/Reserva.php); [ReservaDetalle](../../app/Repository/Models/Reservas/ReservaDetalle.php)

**Expresiones observadas (número de línea del corte):**

```php
25: ->whereNotNull('habitacion_id')
26: ->whereDate('fecha_check_in', '>=', $fechaInicio)
27: ->whereDate('fecha_check_in', '<=', $fechaFin)
28: ->when($estado !== null && $estado !== '', fn ($query) => $query->where('estado', $estado))
39: ->whereDate('fecha_check_in', '>=', $fechaInicio)
40: ->whereDate('fecha_check_in', '<=', $fechaFin);
43: $query->where('estado', $estado);
55: ->whereDate('created_at', '>=', $fechaInicio)
56: ->whereDate('created_at', '<=', $fechaFin);
59: $query->where('tipo_pago_reserva', $tipoPago);
95: 'porcentaje' => $totalHabitaciones > 0 ? round(($ocupadas / $totalHabitaciones) * 100, 1) : 0.0,
111: ->select(['id', 'reservable_id', 'fecha_inicio', 'fecha_fin'])
113: ->whereNull('deleted_at')
114: ->whereIn('estado', [
120: ->where('fecha_inicio', '<', $fin)
121: ->where(function (Builder $query) use ($inicio): void {
122: $query->whereNull('fecha_fin')
125: ->where(function (Builder $query): void {
126: $query->whereNull('hold_expires_at')
127: ->orWhere('hold_expires_at', '>', DB::raw('CURRENT_TIMESTAMP'));
129: ->whereHas('reservable.habitacion')
146: inicio: $inicioDetalle->max($inicio),
147: fin: $finDetalle->min($fin),
161: ->select(['id', 'habitacion_id', 'fecha_check_in', 'fecha_check_out'])
162: ->whereNull('deleted_at')
163: ->whereNotNull('habitacion_id')
164: ->whereNotIn('estado', [EstadoReserva::CANCELADA, EstadoReserva::CHECKED_OUT, EstadoReserva::NO_SHOW])
165: ->where('fecha_check_in', '<', $fin->format('Y-m-d'))
166: ->where(function (Builder $query) use ($inicio): void {
167: $query->whereNull('fecha_check_out')
170: ->whereDoesntHave('detalles')
185: inicio: $inicioReserva->max($inicio),
186: fin: $finReserva->min($fin),
```

## ResumenEjecutivoQuery

**Fuente vigente:** [ResumenEjecutivoQuery](../../app/Repository/Queries/Reportes/ResumenEjecutivoQuery.php)

**Contrato público:**

```php
public function paraRango(string $fechaInicio, string $fechaFin): array
```

**Dependencias:** [ValidarRangoFinanciero](../../app/BusinessLogic/Reportes/ValidarRangoFinanciero.php); [EstadoPago](../../app/Enums/Cuentas/EstadoPago.php); [EstadoFactura](../../app/Enums/Facturacion/EstadoFactura.php); [EstadoReserva](../../app/Enums/Reservas/EstadoReserva.php); [PagoCuenta](../../app/Repository/Models/Cuentas/PagoCuenta.php); [Factura](../../app/Repository/Models/Facturacion/Factura.php); [Moneda](../../app/Repository/Models/Monedas/Moneda.php); [Reserva](../../app/Repository/Models/Reservas/Reserva.php)

**Aceptación y alcance:** [implementación de prioridades altas](../auditoria/implementacion-prioridades-altas-2026-12-02.md). Pruebas: [PrioridadesFinancierasTest](../../tests/Feature/Facturacion/PrioridadesFinancierasTest.php). No se declara aceptación de todos los flujos por esta referencia.

**Claves literales de filtros locales:** Ver firmas y dependencias; no se inventan filtros comunes.

**Expresiones locales:**

```php
38: $reservas = Reserva::query()->whereDate('created_at', '>=', $fechaInicio)->whereDate('created_at', '<=', $fechaFin)
39: ->whereNotIn('estado', [EstadoReserva::CANCELADA->value, EstadoReserva::NO_SHOW->value])->get();
44: $resumen[$key]['totalIngresosReservas'] = round($resumen[$key]['totalIngresosReservas'] + (float) $reserva->total, 2);
47: $pagos = PagoCuenta::query()->with('cuenta')->where('estado', EstadoPago::APLICADO->value)
48: ->whereDate('created_at', '>=', $fechaInicio)->whereDate('created_at', '<=', $fechaFin)->get();
54: $resumen[$key]['totalRecaudado'] = round($resumen[$key]['totalRecaudado'] + (float) $pago->monto, 2);
61: $facturas = Factura::query()->whereIn('estado', [EstadoFactura::Emitida->value, EstadoFactura::Ajustada->value])
62: ->whereDate('fecha_emision', '>=', $fechaInicio)->whereDate('fecha_emision', '<=', $fechaFin)->get();
67: $resumen[$key]['totalFacturadoFiscal'] = round($resumen[$key]['totalFacturadoFiscal'] + (float) $factura->total, 2);
75: 'cantidadReservas' => $reservas->count(), 'monedaBaseCodigo' => $base->codigo ?? 'SIN_MONEDA', 'resumenPorMoneda' => array_values($resumen)];
```

## ObtenerMetricasReporteReservasQuery

**Fuente:** [app/Repository/Queries/Reservas/Reportes/ObtenerMetricasReporteReservasQuery.php](../../app/Repository/Queries/Reservas/Reportes/ObtenerMetricasReporteReservasQuery.php)

**Contrato público:**

```php
public function ejecutar(): array
```

**Claves de entrada leídas en este archivo:** No se leen claves literales de filtros aquí; usar firma y dependencias.

**Dependencias de aplicación:** [EstadoReserva](../../app/Enums/Reservas/EstadoReserva.php); [Habitacion](../../app/Repository/Models/Habitaciones/Habitacion.php); [Reserva](../../app/Repository/Models/Reservas/Reserva.php)

**Expresiones observadas (número de línea del corte):**

```php
25: ->whereDate('fecha_check_out', '>=', now()->toDateString())
26: ->whereIn('estado', [EstadoReserva::CONFIRMADA, EstadoReserva::CHECKED_IN])
27: ->count();
28: $porcentajeOcupacion = $totalHabitaciones > 0 ? (int) round(($reservasActivas / $totalHabitaciones) * 100, 0) : 0;
32: 'checkinsHoy' => Reserva::whereDate('fecha_check_in', now()->toDateString())->count(),
34: ->whereYear('created_at', now()->year)
35: ->sum('total'),
37: ->whereIn('estado', [EstadoReserva::CONFIRMADA, EstadoReserva::PENDIENTE, EstadoReserva::CHECKED_IN])
38: ->count(),
```

## ObtenerMetricasRestauranteQuery

**Fuente:** [app/Repository/Queries/Restaurante/Reportes/ObtenerMetricasRestauranteQuery.php](../../app/Repository/Queries/Restaurante/Reportes/ObtenerMetricasRestauranteQuery.php)

**Contrato público:**

```php
public static function limpiarCache(): void
public function paraRango(string $fechaInicio, string $fechaFin): array
```

**Claves de entrada leídas en este archivo:** No se leen claves literales de filtros aquí; usar firma y dependencias.

**Dependencias de aplicación:** [EstadoItemPedido](../../app/Enums/Restaurante/EstadoItemPedido.php); [EstadoPedido](../../app/Enums/Restaurante/EstadoPedido.php); [Pedido](../../app/Repository/Models/Restaurante/Pedido.php); [PedidoItem](../../app/Repository/Models/Restaurante/PedidoItem.php)

**Expresiones observadas (número de línea del corte):**

```php
84: ->whereBetween('created_at', [$inicio, $fin])
85: ->where('estado', '!=', EstadoPedido::CANCELADO->value)
92: ->whereBetween('created_at', [$inicio, $fin])
93: ->where('estado', EstadoPedido::CANCELADO->value)
94: ->count();
128: $tiempoPromedio = count($minutos) > 0 ? (int) round(array_sum($minutos) / count($minutos)) : 0;
131: 'ventas' => round($ventas, 2),
133: 'ticket_promedio' => $cantidad > 0 ? round($ventas / $cantidad, 2) : 0.0,
134: 'ventas_salon' => round($ventasSalon, 2),
135: 'ventas_domicilio' => round($ventasDomicilio, 2),
136: 'ventas_habitacion' => round($ventasHabitacion, 2),
148: ->whereBetween('created_at', [$inicio, $fin])
149: ->select('estado')
150: ->selectRaw('COUNT(*) as total')
151: ->groupBy('estado')
179: ->whereNull('pedidos.deleted_at')
180: ->whereNull('platos.deleted_at')
181: ->where('pedidos.estado', '!=', EstadoPedido::CANCELADO->value)
182: ->where('pedido_items.estado', '!=', EstadoItemPedido::ANULADO->value)
183: ->whereBetween('pedidos.created_at', [$inicio, $fin])
184: ->selectRaw('platos.nombre as plato, SUM(pedido_items.cantidad) as cantidad, SUM(pedido_items.subtotal) as ingresos')
185: ->groupBy('platos.id', 'platos.nombre')
218: 'ventas' => round($fila['ventas'], 2),
```

## ObtenerReportesRestauranteQuery

**Fuente:** [app/Repository/Queries/Restaurante/Reportes/ObtenerReportesRestauranteQuery.php](../../app/Repository/Queries/Restaurante/Reportes/ObtenerReportesRestauranteQuery.php)

**Contrato público:**

```php
public function obtenerPedidosPorRango(string $fechaInicio, string $fechaFin): Collection
public function obtenerItemsPorRango(string $fechaInicio, string $fechaFin): Collection
public function pedidosParaTabla(string $fechaInicio, string $fechaFin): Builder
```

**Claves de entrada leídas en este archivo:** No se leen claves literales de filtros aquí; usar firma y dependencias.

**Dependencias de aplicación:** [EstadoItemPedido](../../app/Enums/Restaurante/EstadoItemPedido.php); [EstadoPedido](../../app/Enums/Restaurante/EstadoPedido.php); [Pedido](../../app/Repository/Models/Restaurante/Pedido.php)

**Expresiones observadas (número de línea del corte):**

```php
26: ->select('id', 'codigo', 'estado', 'subtotal', 'total', 'created_at')
27: ->whereNull('deleted_at')
28: ->whereBetween('created_at', [$inicio, $fin])
45: ->leftJoin('catalogos as c', fn ($join) => $join->on('c.id', '=', DB::raw('COALESCE(pl.categoria_id, pr.categoria_id)')))
46: ->whereNull('p.deleted_at')
47: ->where('p.estado', '!=', EstadoPedido::CANCELADO->value)
48: ->where('pi.estado', '!=', EstadoItemPedido::ANULADO->value)
49: ->whereBetween('p.created_at', [$inicio, $fin])
50: ->select('pi.plato_id', 'pi.producto_id', 'pi.producto_variante_id', 'pl.nombre as plato_nombre', 'pr.nombre as producto_nombre', 'pv.nombre_variante as variante_nombre', 'c.nombre as categoria_nombre')
51: ->selectRaw('SUM(pi.cantidad) as cantidad, SUM(pi.subtotal) as subtotal')
52: ->groupBy('pi.plato_id', 'pi.producto_id', 'pi.producto_variante_id', 'pl.nombre', 'pr.nombre', 'pv.nombre_variante', 'c.nombre')
63: ->whereBetween('created_at', [$fechaInicio.' 00:00:00', $fechaFin.' 23:59:59'])
```

## ObtenerHistoricoServiciosPrecios

**Fuente:** [app/Repository/Queries/Servicios/ObtenerHistoricoServiciosPrecios.php](../../app/Repository/Queries/Servicios/ObtenerHistoricoServiciosPrecios.php)

**Contrato público:**

```php
public function ejecutar(array $filtros = []): Collection
public function agrupadoPorCategoria(array $filtros = []): Collection
```

**Claves de entrada leídas en este archivo:** `categoria_id`, `estado`, `moneda_id`, `servicio_id`

**Dependencias de aplicación:** Sin referencia local identificada por el extractor.

**Expresiones observadas (número de línea del corte):**

```php
28: ->where('p.priceable_type', '=', self::SERVICIO_CLASS);
32: ->whereNull('p.deleted_at')
35: fn ($q, $servicioId) => $q->where('p.priceable_id', $servicioId)
39: fn ($q, $monedaId) => $q->where('p.moneda_id', $monedaId)
43: fn ($q, $categoriaId) => $q->where('s.categoria_id', $categoriaId)
47: fn ($q, $estado) => $q->where('p.estado', (int) $estado)
49: ->select(
82: return $data->groupBy(fn ($item): string => $item->categoria ?? 'Sin categoría')
```

## ObtenerMetricasReporteServiciosQuery

**Fuente:** [app/Repository/Queries/Servicios/Reportes/ObtenerMetricasReporteServiciosQuery.php](../../app/Repository/Queries/Servicios/Reportes/ObtenerMetricasReporteServiciosQuery.php)

**Contrato público:**

```php
public function ejecutar(): array
```

**Claves de entrada leídas en este archivo:** No se leen claves literales de filtros aquí; usar firma y dependencias.

**Dependencias de aplicación:** [CatalogoTipo](../../app/Enums/Catalogos/CatalogoTipo.php); [Moneda](../../app/Repository/Models/Monedas/Moneda.php); [Servicio](../../app/Repository/Models/Servicios/Servicio.php); [Precio](../../app/Repository/Models/Shared/Precio.php); [CachedOptions](../../app/Support/Barcode/Support/CachedOptions.php)

**Expresiones observadas (número de línea del corte):**

```php
27: 'preciosVigentes' => Precio::where('priceable_type', Servicio::class)->where('estado', 1)->count(),
29: 'totalCategorias' => CachedOptions::catalogos(CatalogoTipo::CATEGORIA_SERVICIO->value)->count(),
```

## ObtenerMonedaBase

**Fuente:** [app/Repository/Queries/Shared/ObtenerMonedaBase.php](../../app/Repository/Queries/Shared/ObtenerMonedaBase.php)

**Contrato público:**

```php
public function ejecutar(): ?Moneda
```

**Claves de entrada leídas en este archivo:** No se leen claves literales de filtros aquí; usar firma y dependencias.

**Dependencias de aplicación:** [Moneda](../../app/Repository/Models/Monedas/Moneda.php)

**Expresiones observadas (número de línea del corte):**

```php
14: ->where('es_predeterminada', true)
```

## ValidarRangoFinanciero

**Fuente vigente:** [ValidarRangoFinanciero](../../app/BusinessLogic/Reportes/ValidarRangoFinanciero.php)

**Contrato público:**

```php
public function normalizar(string $fecha): string
public function ejecutar(string $inicio, string $fin): void
```

**Dependencias:**

**Aceptación y alcance:** [implementación de prioridades altas](../auditoria/implementacion-prioridades-altas-2026-12-02.md). Pruebas: [PrioridadesFinancierasTest](../../tests/Feature/Facturacion/PrioridadesFinancierasTest.php). No se declara aceptación de todos los flujos por esta referencia.

**Claves literales de filtros locales:** Ver firmas y dependencias; no se inventan filtros comunes.

**Expresiones locales:**

```php
// Delegado; seguir dependencias.
```

## AutorizarReporteFinanciero

**Fuente vigente:** [AutorizarReporteFinanciero](../../app/Interactors/Reportes/Financiero/AutorizarReporteFinanciero.php)

**Contrato público:**

```php
public function esFinanciero(string $codigo): bool
public function puede(string $codigo, ?User $usuario = null): bool
public function ejecutar(string $codigo, ?User $usuario = null): void
```

**Dependencias:** [User](../../app/Repository/Models/User.php)

**Aceptación y alcance:** [implementación de prioridades altas](../auditoria/implementacion-prioridades-altas-2026-12-02.md). Pruebas: [PrioridadesFinancierasTest](../../tests/Feature/Facturacion/PrioridadesFinancierasTest.php). No se declara aceptación de todos los flujos por esta referencia.

**Claves literales de filtros locales:** Ver firmas y dependencias; no se inventan filtros comunes.

**Expresiones locales:**

```php
// Delegado; seguir dependencias.
```
