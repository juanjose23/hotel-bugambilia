# Actualización documental integral y aceptación pendiente

Fecha: **2026-12-02**. Trabajo documental solicitado después de la revisión integral.

## Qué se actualizó

Se incorporan 102 fichas operativas en 19 áreas, más las guías de reportes y procesos automáticos. Se conserva y enlaza el detalle previo de módulos. El anexo técnico registra 283 casos de uso, el catálogo central sus 47 entradas y la matriz de requerimientos 154 RF. Estos conteos son inventarios, no porcentajes de cumplimiento.

Se corrigen captura frente a conciliación, longitud de motivo de anulación, acceso a documentos de cuenta sin reserva, programación de limpieza y referencias antiguas de restaurante. El índice deja de declarar todos los módulos «Completo» sin aceptación.

## Qué se verificó y qué no

Contraste estático con fuentes locales, rutas exportadas, firmas, enums, configuración y referencias de pruebas. Comprobación de enlaces locales, existencia de fuentes y coherencia de conteos. No se ejecutaron pruebas de negocio, cargas k6, generadores PDF/Excel, migraciones ni operaciones financieras/físicas. No se modificó código de aplicación ni se activó tesorería.

Las referencias de pruebas significan que el archivo cita la clase; no garantizan cobertura de cada bifurcación ni resultado vigente. El extractor muestra controles locales y dependencias, no una prueba formal de todas las cadenas. Las matrices por RF relacionan ámbitos; falta aceptación individual para declarar cumplimiento.

## Brechas registradas en la revisión documental

**Actualización posterior:** las cuatro filas de prioridad alta tienen implementación y validación aislada descritas en [prioridades altas](implementacion-prioridades-altas-2026-12-02.md). Se conserva a continuación el diagnóstico original; no representa su estado actual. Las prioridades medias continúan pendientes.

| Prioridad | Diferencia observada                                                                            | Acción de aceptación o implementación pendiente                                                              |
| --------- | ----------------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------ |
| Alta      | RF-64 exige reversión/nota de crédito automática; AnularFacturaFiscal sólo anula factura/folios | Definir y completar ese efecto o ajustar el requisito mediante decisión funcional; no simularlo en el manual |
| Alta      | No se acreditó autorización por permiso de descarga financiera directa                          | Probar con cliente autenticado sin permiso, por cada ruta/formato, en aislamiento; corregir si falla         |
| Alta      | Resumen ejecutivo no calcula egresos/utilidad; criterios de anuladas/moneda no uniformes        | Acordar alcance contable y probar importes conocidos antes de llamarlo estado de resultados                  |
| Alta      | Cuentas por cobrar mezcla reservas y cuentas y filtros temporales diferentes                    | Probar una reserva con cuenta vinculada y varias monedas; eliminar duplicidad si se confirma                 |
| Media     | Segundo plano depende del punto de entrada                                                      | Aceptar RNF-02 con descarga directa, página y Excel; un helper disponible no prueba uso universal            |
| Media     | Seguimiento/cierre completo de contacto público no acreditado                                   | Definir responsables, estado y respuesta; documentar como pendiente hasta existir recorrido completo         |
| Media     | Existen reportes/documentos fuera del catálogo central y alias                                  | Mantener inventario de salidas y validar cada entidad/permiso sin duplicar el conteo                         |
| Media     | Evidencia histórica y pruebas con saltos por falta de entidades                                 | Crear datos sintéticos para cada documento; no aceptar por contenido no vacío o prueba omitida               |

## Plan para aceptar los flujos

1. Reservas → cuenta → comprobante/pago → caja → conciliación → venta/factura → cancelación/devolución.
2. Restaurante → retiro por lote → preparación → entrega → cobro/finalización → limpieza; incluir pago anticipado, habitación y faltantes.
3. Compra → recepción → lote/stock → traslado/tránsito → recepción parcial → producción/merma → inventario físico.
4. Limpieza → asignación/carrito → operación → blancos/lavandería → jornada/merma → cierre.
5. Portal: cliente propio/ajeno → servicio con cargo único → cambio propuesto/aceptado/vencido → documentos y comprobantes.
6. Configuración, activos, promociones, colaboradores, permisos y tareas automáticas con sus efectos transversales.
7. Cada reporte y panel: filtros, fórmulas, estados, moneda/unidad, formatos, autorización y ruta/cola.

Registrar por escenario: ID de ficha/RF, versión/commit, actor, base y almacenamiento aislados, entradas/estado inicial, resultado esperado/obtenido, evidencia, fecha y responsable. Las pruebas de reportes con limpieza de temporales requieren también almacenamiento aislado; una base aislada sola no evita borrar archivos compartidos.

## Conservación de trabajo previo

Las ampliaciones complementan las fichas editadas antes de esta tarea. El texto normativo de RF-64 se conserva con una nota de brecha. Las guías de arquitectura/integraciones de restaurante se consolidan con el código vigente. La propuesta se genera con manifiesto de huellas; se conserva copia previa fuera del repositorio antes de aplicar y se rechaza sobrescribir archivos cambiados desde la generación.

Ver [índice general](../README.md), [RF](trazabilidad-requerimientos.md), [permisos](permisos-operativos.md), [reportes](../reportes/catalogo.md) y [contratos técnicos](trazabilidad-casos-uso.md).
