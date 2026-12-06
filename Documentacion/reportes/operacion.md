# Operación de reportes y paneles

Fecha de contraste: **2026-12-02**. Documentación de implementación; validación de cifras/formatos/permisos pendiente de ejecución.

## Actores y controles

Personal con acceso a la página y permiso de la descarga; cliente sólo para sus documentos en portal. Proteger pantalla, ruta directa y formato por separado. La comprobación del propietario del visor temporal no sustituye la autorización del generador.

## Consulta y descarga

1. Elegir reporte/documento y revisar su objetivo en el [catálogo](catalogo.md).
2. Fijar filtros aceptados por su contrato; distinguir fechas de creación, emisión, recepción o estancia.
3. Revisar moneda, unidad, estado y ámbito antes de interpretar totales.
4. Solicitar el formato disponible. No asumir Excel donde sólo existe PDF.
5. Consultar la salida, incluidos período, columnas, subtotales y resultado sin datos.
6. Comparar con datos fuente conocidos antes de utilizarlo como aceptación financiera.

## Ruta directa y segundo plano

La descarga desde una página con `ManejaPaginaReporte` puede pasar por `DecidirModoReporte`; salvo opciones directo/forzar_directo, un rango mayor que el umbral configurado de 31 días o la elección explícita puede despachar `GenerarReporteJob`. El trabajo genera el temporal, su metadata y notificación. El visor comprueba propietario o excepción de superadministrador, caducidad y existencia. La vigencia predeterminada del token es de 30 minutos; revisar `config/reportes.php` para el entorno.

`ReporteController::manejarReporte` ejecuta el generador recibido de forma directa en la cadena revisada. La existencia de `despacharEnSegundoPlano` no garantiza que cada entrada lo utilice. Por tanto, RNF-02 es una exigencia de aceptación que no queda acreditada para todas las descargas por este código. Excel puede tener una cadena diferente a PDF.

## Semántica financiera que debe conservarse

- Pago capturado no es abono bancario conciliado. El comprobante pendiente tampoco es un pago aplicado.
- El resumen operativo financiero muestra reservas vigentes creadas, pagos aplicados registrados, saldo actual de obligaciones creadas y facturación vigente emitida por moneda. No calcula egresos ni utilidad; se retiró el título de estado de resultados.
- Cuentas por cobrar utiliza cuentas y únicamente reservas sin ninguna cuenta vinculada. Ambos conjuntos se filtran por su fecha de creación, con saldos actuales y totales por moneda; no duplica el espejo de una reserva ni reconstruye saldos históricos.
- Facturación fiscal y resumen incluyen Emitida/Ajustada, excluyendo Borrador/Anulada. La nota de crédito de una anulada no se vuelve a restar de un conjunto que ya la excluye.
- Los tres reportes financieros muestran y totalizan por moneda original, sin una conversión implícita. Esta corrección no acredita todas las consultas de otros módulos.

## Documentos fuera del catálogo y BI

El catálogo central no incluye todas las fichas individuales, facturas, recibos, vouchers, comandas, etiquetas, exportaciones de auditoría ni consultas de paneles. Se registran por separado en el catálogo documental, con sus referencias de implementación. No se suman rutas, alias y códigos como si fueran reportes únicos.

## Errores y recuperación

Filtro inválido: corregir sin cambiar registros de negocio. Token vencido o archivo ausente: solicitar regeneración autorizada. Fallo de generación: consultar trabajo y metadata, no repetir cobros ni operaciones físicas para producir un reporte. Un archivo no vacío puede contener datos equivocados: es insuficiente para aceptar su cálculo.

## Matriz de aceptación

Por cada reporte: formato disponible × usuario permitido/denegado × datos presentes/vacíos × límites de fecha × estado incluido/excluido × moneda/unidad × acceso directo/cola cuando aplique. Verificar contenido y sumas con datos sintéticos; para documentos individuales incluir entidad inexistente/ajena y estado anulado. Las pruebas que se omiten por falta de entidades no certifican esos documentos.

La revisión documental inicial no ejecutó generadores ni pruebas financieras; posteriormente las prioridades altas incorporan pruebas aisladas de los tres reportes y sus controles. El plan y la evidencia pendiente figuran en [validación documental](../auditoria/validacion-documental-2026-12-02.md).

## Controles implementados en las prioridades altas

[Implementación de prioridades altas](../auditoria/implementacion-prioridades-altas-2026-12-02.md). Las rutas, la generación desde página y los jobs financieros verifican permiso específico o Page:ReportesEjecutivos, incluidos alias; el job revalida al solicitante.
