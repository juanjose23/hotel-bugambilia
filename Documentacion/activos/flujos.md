# Documentación de Flujos de Procesos: Módulo Activos Fijos

> Actualización operativa 2026-12-02: [Activos fijos y mantenimiento](operacion.md). Las fichas enlazadas complementan este detalle técnico; documentado no equivale a funcionalmente validado.

> Fuente de verdad: código actual (`app/`, `routes/admin/activos.php`, `routes/console.php`). Reemplaza la versión previa de 141 líneas y amplía la cobertura de reportes, planes, notificaciones, eventos y jobs.
> Operación exclusivamente administrativa en Filament; no se identificaron páginas Inertia propias del dominio.

## Índice

1. Registro manual de activos
2. Origen desde compras e individualización
3. Asignación y reasignación
4. Envío y ejecución de mantenimiento
5. Planes y detección de mantenimiento preventivo
6. Notificaciones de mantenimiento
7. Garantías
8. Depreciación
9. Bajas y desincorporación
10. Reportes, PDF/Excel y etiquetas
11. Enums, estados y auditoría
12. Jobs y schedules
13. Arquitectura del módulo

---

## 1. Registro manual de activos

- **Descripción de la Pantalla / Vista:** `ActivoResource` en `activos/registro` (grupo `Activos & Mantenimiento`, icono `CpuChip`, etiqueta `Inventario de Activos`). Formulario `ActivoForm` con cinco pestañas: **Origen y Adquisición**, **Información General**, **Comercial Financiera**, **Ubicación Asignación** y **Observaciones**. Incluye `ActivoInfolist` y `ActivoTable` con filtros por estado, categoría y ubicación.
- **Disparador (Trigger):** Navegación a `Activos & Mantenimiento > Inventario de Activos` y alta desde el listado.
- **Flujo Paso a Paso:**
    1. El administrador completa los datos del activo. En **Origen y Adquisición** puede asociar una recepción de compra (`recepcion_item_id`); `AutocompletarActivoDesdeRecepcion` y `ObtenerOpcionesRecepcionItems` rellenan producto, variante, costo y proveedor.
    2. `CreateActivo::handleRecordCreation` delega en `RegistrarActivoFijo::execute`.
    3. `RegistrarActivoFijo` orquesta en transacción: `GeneradorCodigoInventario`, `ProcesadorIndividualizacionCompra`, `CreadorActivoConAsignacion`, `BuscarProductoPorId` y `ObtenerRecepcionItemConCompra`.
    4. `CreadorActivoConAsignacion` crea el `Activo`, su asignación inicial, el registro de stock y el movimiento de entrada.
    5. El activo nace con estado `Activo` (o el que corresponda al flujo) y queda disponible en el listado.
    6. `ActivoTable` expone las acciones de fila "Asignar / Mover", "Enviar a Mantenimiento", "Dar de Baja", "Marcar para Repuestos" e "Imprimir Ficha" (esta última con permiso `Activos:ReporteFicha`); en el encabezado, "Exportar Inventario (Excel)" (`Activos:ReporteInventario`) e "Imprimir Códigos de Barras" (`Activos:ReporteEtiquetas`); y el bulk action "Traslado Masivo" para reasignar varios activos a la vez.

---

## 2. Origen desde compras e individualización

- **Descripción de la Pantalla / Vista:** `RegistroIndividualizacionResource` en `activos/individualizaciones` (icono `PuzzlePiece`, solo index). La bandeja muestra recepción, producto, cantidades y estado (`Pendiente`, `EnProceso`, `Completado`).
- **Disparador (Trigger):** Recepción de compra con ítems catalogados como activo fijo; o acción manual desde la bandeja.
- **Flujo Paso a Paso:**
    1. Al recepcionar, `ProcesadorIndividualizacionCompra` busca o crea el `RegistroIndividualizacion` (`buscarOrCreate`) e incrementa `cantidad_registrada`.
    2. La bandeja `RegistroIndividualizacionTable` inyecta `IndividualizarActivos` y ofrece la acción de individualización.
    3. `IndividualizarActivos` rechaza registros en estado `Completado` y valida la cantidad con `ReglasIndividualizacion::validarCantidad` (lanza `RuntimeException` si se excede lo recibido).
    4. Obtiene el almacén patrimonial y, en transacción, `ProcesadorIndividualizacionActivos` genera un `Activo` por unidad con `GeneradorCodigoInventario`, asigna ubicación, crea stock individual y registra movimiento de entrada.
    5. `ReglasIndividualizacion::determinarNuevoEstado` actualiza el estado del registro: `Pendiente` → `EnProceso` → `Completado`.
    6. El código patrimonial se compone de prefijo por categoría + año + correlativo (`GeneradorPrefijo`, `PrefijoCodigo`, `PrefijoCodigoRepositorioInterface`; por defecto `ACT`, 3 caracteres, normalizando acentos).

---

## 3. Asignación y reasignación

- **Descripción de la Pantalla / Vista:** Pestaña **Ubicación Asignación** del `ActivoForm` (administrada con `TipoDestinoAsignacionActivo`) y acción directa `AsignarActivo` desde la tabla. No existe un `ActivoAsignacionResource` separado; la asignación vive dentro del activo.
- **Disparador (Trigger):** Alta de activo, edición del activo o acción "Asignar".
- **Flujo Paso a Paso:**
    1. El sistema solicita el tipo de destino (`habitacion`, `espacio`, `ubicacion` o `colaborador`) y el destino concreto.
    2. `AsignarActivo` verifica que el activo no esté `DadoDeBaja`.
    3. Cierra la asignación vigente (si existe) con `fecha_fin = now()` y estado `Cerrada`.
    4. Crea una nueva `ActivoAsignacion` con estado `Vigente`, `asignable` polimórfico y fecha de inicio.
    5. En `EditActivo`, los campos `asignacion_tipo`, `destino_id` y `motivo` se rellenan al abrir y se limpian tras `afterSave`, donde se ejecuta la asignación.
    6. `AsignarActivo` **no** dispara evento de dominio (comportamiento actual documentado).

### 3.1 Marcar para repuestos y traslado masivo

- **Marcar para Repuestos:** la acción de fila cambia el estado a `EstadoActivo::Repuesto`, cierra las asignaciones vigentes (`EstadoAsignacion::Cerrada`), obtiene el almacén general con `ObtenerAlmacen` y crea una nueva asignación `Vigente` a esa ubicación con motivo "Designado para repuestos (Canibalizado)", todo en transacción.
- **Traslado Masivo:** `BulkAction` que recorre los activos seleccionados omitiendo los `DadoDeBaja` y ejecuta `AsignarActivo` por cada uno, reportando el total trasladado.

---

## 4. Envío y ejecución de mantenimiento

- **Descripción de la Pantalla / Vista:** `ActivoMantenimientoResource` en `activos/mantenimientos`. `ActivoMantenimientoTable` inyecta `CompletarMantenimiento`; `ListActivoMantenimientos` enlaza `CalendarioMantenimientos` y "Nueva Orden de Mantenimiento"; `ViewActivoMantenimiento` permite imprimir con `route('admin.activos.reportes.mantenimiento.pdf', $record)` si el usuario tiene el permiso `Activos:ReporteMantenimiento`.
- **Disparador (Trigger):** Acción "Enviar a mantenimiento" desde el activo, alta manual de orden o detección automática de planes vencidos.
- **Flujo Paso a Paso:**
    1. `EnviarAMantenimiento` valida que el activo no esté dado de baja.
    2. `CerrarAsignacionActivaAction` cierra la asignación operativa vigente.
    3. `CrearAsignacionTallerAction` crea una asignación de tipo taller.
    4. `RegistrarMantenimientoAction` cambia el activo a `EnMantenimiento` y crea la orden con estado `EnProceso`.
    5. Se disparan `ActivoEnviadoMantenimiento` y, ante error, `ActivoMantenimientoFallido`.
    6. Al completar, `CompletarMantenimiento` marca la orden como `Completado`, restaura el activo, lo devuelve al almacén y actualiza las fechas del plan asociado.
    7. `SincronizarEstadoActivo` restaura `EnMantenimiento` → `Activo` solo si no quedan mantenimientos abiertos (`Programado` o `EnProceso`).

---

## 5. Planes y detección de mantenimiento preventivo

- **Descripción de la Pantalla / Vista:** `ActPlanMantenimientoResource` en `activos/planes-mantenimiento` (icono `DocumentCheck`, `navigationSort = 3`, `recordTitleAttribute = 'nombre'`). Formulario con `ActivoSelect`, `MonedaSelect`, `ProveedorSelect`, `UserSelect` y un `Repeater` de tareas. Tabla con nombre, tipo, frecuencia en días, fecha de inicio, total de mantenimientos y proveedor. `ViewActPlanMantenimiento` expone `EditAction`.
- **Disparador (Trigger):** Alta manual de plan o job diario `VerificarMantenimientosPreventivosJob` (06:00 por defecto).
- **Flujo Paso a Paso:**
    1. El administrador registra el plan con tipo (`preventivo`, `correctivo`, `garantia`, `inspeccion`), frecuencia, fechas y costo.
    2. `DetectarMantenimientosPreventivos::ejecutar()` revisa planes activos vencidos.
    3. Por cada plan vencido sin mantenimiento abierto, crea una orden `Programado`.
    4. `EstadoPlanMantenimiento` controla el ciclo `Activo`, `Inactivo`, `Completado`.
    5. Al completar una orden, `CompletarMantenimiento` actualiza las fechas del plan para la siguiente periodicidad.

---

## 6. Notificaciones de mantenimiento

- **Descripción de la Pantalla / Vista:** Notificaciones al equipo de mantenimiento y administración; se enlazan al recurso mediante `UrlNotificador`.
- **Disparador (Trigger):** Job diario `NotificarMantenimientosJob` (07:00 por defecto).
- **Flujo Paso a Paso:**
    1. `NotificarMantenimientos::ejecutar()` evalúa órdenes próximas y vencidas.
    2. Agrupa por umbrales de 7, 3, 1 y 0 días, además de vencido, crítico y prolongado.
    3. `ProcesadorNotificacionesMantenimiento` deduplica con `yaFueNotificado` (tabla `inv_mantenimiento_notificaciones`).
    4. `NotificadorActivos` (extiende `NotificadorBase`) envía `mantenimientoProximo`, `mantenimientoAtrasado`, `mantenimientoProlongado` y `garantiaProxima`.
    5. `MensajesActivos` construye el `DatosNotificacion` con `TipoNotificacion` (por ejemplo `MaintenanceScheduled`, `MaintenanceOverdueNotification`) y una acción `view` hacia el recurso.
    6. `DestinatariosActivos` resuelve los roles `super_admin`, `activos_encargado`, `activos_responsable` y `administrador`.
    7. `UrlNotificador` genera URLs con `::getUrl` para activo, mantenimiento, plan y baja.

---

## 7. Garantías

- **Descripción de la Pantalla / Vista:** Seguimiento de la fecha de fin de garantía de cada activo y alertas preventivas.
- **Disparador (Trigger):** Job diario `VerificarGarantiasJob` (06:15 por defecto) y consulta del activo.
- **Flujo Paso a Paso:**
    1. Al registrar el activo se captura `fecha_garantia_fin`.
    2. `VerificarGarantiasActivos::ejecutar()` identifica garantías que vencen en los próximos 30 días.
    3. `NotificadorActivos::garantiaProxima` emite la notificación al área administrativa.
    4. El administrador puede revisar el detalle del activo y su historial de mantenimientos.
    5. La auditoría se apoya en el trait `Auditable` del modelo `Activo`.

---

## 8. Depreciación

- **Descripción de la Pantalla / Vista:** Cálculo de valor en libros mostrado en la ficha del activo.
- **Disparador (Trigger):** Consulta del detalle del activo.
- **Flujo Paso a Paso:**
    1. `CalcularDepreciacionActivo` aplica depreciación lineal: `(costo_adquisicion - valor_residual) / vida_util_meses`.
    2. Devuelve `depreciacion_acumulada` y `valor_libros`.
    3. Si la vida útil está agotada, el valor en libros es 0.
    4. Es lógica pura (BusinessLogic), sin efectos secundarios ni escritura en base de datos.

---

## 9. Bajas y desincorporación

- **Descripción de la Pantalla / Vista:** `ActivoBajaResource` en `activos/bajas`. `ListActivoBajas` expone "Nueva Acta de Baja". `CreateActivoBaja` delega en `DarDeBajaActivo`.
- **Disparador (Trigger):** Acción "Dar de baja" desde el activo o alta de acta de baja.
- **Flujo Paso a Paso:**
    1. El administrador selecciona el activo y captura motivo (`TipoBaja`), fecha y valor residual.
    2. `DarDeBajaActivo::ejecutar` rechaza la operación si el activo ya está `DadoDeBaja`.
    3. `CerrarAsignacionActivaAction` cierra la asignación vigente.
    4. `RegistrarBajaAction` genera el correlativo `BAJA-{AÑO}` con `GenerarCorrelativoCodigoAction`, cambia el estado a `DadoDeBaja` y crea el `ActivoBaja`.
    5. `DecrementarStockActivoAction` busca el stock con bloqueo, decrementa con piso 0 y registra el movimiento `MOV_SALIDA`.
    6. Se dispara `ActivoDadoDeBaja`; ante error, `ActivoBajaFallida` (con `activoId` y `Throwable`).
    7. `CreateActivoBaja` mapea el motivo del formulario al enum `TipoBaja` (`obsolescencia`, `daño_irreparable`, `robo`, `perdida`, `donacion`, `venta`).

---

## 10. Reportes, PDF/Excel y etiquetas

- **Descripción de la Pantalla / Vista:** Rutas agrupadas bajo `activos/reportes` (`routes/admin/activos.php`) y expuestas desde los recursos según permisos.
- **Disparador (Trigger):** Acciones de impresión/exportación en Filament o acceso directo a la ruta.
- **Flujo Paso a Paso:**
    1. `ReporteActivoController` extiende `ReporteController` e inyecta `GenerarReporteActivo`.
    2. `GenerarReporteActivo` hace `match` por nombre de reporte y delega en las acciones de `app/Actions/Activos/Reportes/`.
    3. Los reportes con `manejarReporte` registran auditoría con su código `HTB-ACT-00X`; las fichas y etiquetas generan el PDF directamente.
    4. Las etiquetas usan `GenerarEtiquetasCodigosBarrasActivosAction` (`LayoutPdf`, `BarcodeGenerator`, `TipoPaginaResolver`).
    5. Desde el listado se exponen accesos directos con permisos: `Activos:ReporteFicha` (ficha), `Activos:ReporteInventario` (Excel) y `Activos:ReporteEtiquetas` (etiquetas).

### Rutas y códigos

| Ruta                                   | Controlador                 | Código      |
| -------------------------------------- | --------------------------- | ----------- |
| `inventario-general/pdf`               | `inventarioGeneralPdf`      | HTB-ACT-001 |
| `inventario-general/excel`             | `inventarioGeneralExcel`    | — (Excel)   |
| `ficha/{activo:codigo_inventario}/pdf` | `fichaActivoPdf`            | HTB-ACT-002 |
| `mantenimiento/{mantenimiento}/pdf`    | `fichaMantenimientoPdf`     | HTB-ACT-003 |
| `etiquetas/pdf`                        | `etiquetasPdf`              | HTB-ACT-004 |
| `por-ubicacion/pdf`                    | `porUbicacionPdf`           | HTB-ACT-005 |
| `historial-movimientos/pdf`            | `historialMovimientosPdf`   | HTB-ACT-006 |
| `en-mantenimiento/pdf`                 | `enMantenimientoPdf`        | HTB-ACT-007 |
| `garantias-proximas/pdf`               | `garantiasProximasPdf`      | HTB-ACT-008 |
| `dados-de-baja/pdf`                    | `dadosDeBajaPdf`            | HTB-ACT-009 |
| `extraviados/pdf`                      | `extraviadosPdf`            | HTB-ACT-010 |
| `sin-asignacion/pdf`                   | `sinAsignacionPdf`          | HTB-ACT-011 |
| `mantenimientos-vencidos/pdf`          | `mantenimientosVencidosPdf` | HTB-ACT-012 |
| `hoja-habitacion/{tipo}/{id}/pdf`      | `hojaHabitacionPdf`         | HTB-ACT-013 |

`ReporteConfig` adicionalmente define `HTB-ACT-014` (Ficha de Espacio) y `HTB-ACT-015` (Activos por Espacio), que reutilizan las rutas de hoja de habitación y por ubicación.

---

## 11. Enums, estados y auditoría

| Enum                      | Tipo   | Valores                                                                                       |
| ------------------------- | ------ | --------------------------------------------------------------------------------------------- |
| `EstadoActivo`            | int    | `Activo=1`, `EnMantenimiento=2`, `DadoDeBaja=3`, `Extraviado=4`, `EnTransito=5`, `Repuesto=6` |
| `EstadoAsignacion`        | int    | `Vigente=1`, `Cerrada=2`, `EnTransito=3`                                                      |
| `EstadoIndividualizacion` | int    | `Pendiente=1`, `EnProceso=2`, `Completado=3`                                                  |
| `EstadoMantenimiento`     | int    | `Programado=1`, `EnProceso=2`, `Completado=3`, `Cancelado=4`                                  |
| `EstadoPlanMantenimiento` | int    | `Activo=1`, `Inactivo=2`, `Completado=3`                                                      |
| `TipoBaja`                | string | `obsolescencia`, `daño_irreparable`, `robo`, `perdida`, `donacion`, `venta`                   |
| `TipoMantenimiento`       | string | `preventivo`, `correctivo`, `garantia`, `inspeccion`                                          |

Modelos principales: `Activo` (`inv_activos`, `SoftDeletes`, `Auditable`), `ActivoAsignacion` (`inv_activo_asignaciones`, morph `asignable`), `ActivoBaja` (`inv_activo_bajas`), `ActivoMantenimiento` (`inv_mantenimientos`), `ActPlanMantenimiento` (`inv_planes_mantenimiento`), `RegistroIndividualizacion` (`inv_registro_individualizacion`), `PrefijoCodigo` (`inv_prefijos_codigo`) y `ActivoMantenimientoNotificacion` (`inv_mantenimiento_notificaciones`, sin timestamps).

---

## 12. Jobs y schedules

Registrados en `routes/console.php` con horarios por defecto configurables vía `config/jobs.*`, `withoutOverlapping()`, `onOneServer()` y zona horaria de la app.

| Job                                     | Interactor                                    | Horario por defecto | Config                         |
| --------------------------------------- | --------------------------------------------- | ------------------- | ------------------------------ |
| `VerificarMantenimientosPreventivosJob` | `DetectarMantenimientosPreventivos::ejecutar` | 06:00               | `jobs.mtto_preventivo`         |
| `NotificarMantenimientosJob`            | `NotificarMantenimientos::ejecutar`           | 07:00               | `jobs.mtto_notificar_proximos` |
| `SincronizarEstadoActivoJob`            | `SincronizarEstadoActivo::execute`            | 06:40               | `jobs.mtto_sincronizar`        |
| `VerificarGarantiasJob`                 | `VerificarGarantiasActivos::ejecutar`         | 06:15               | `jobs.mtto_garantias`          |

Comando de soporte: `mantenimiento:procesar-todos` ejecuta los cuatro jobs con `dispatchSync()` para pruebas o ejecución manual.

---

## 13. Arquitectura del módulo

```text
app/
├── Filament/Resources/Activos/
│   ├── Activo/                      ← CRUD y ficha (5 tabs)
│   ├── ActivoBaja/                  ← Actas de baja
│   ├── ActivoMantenimiento/         ← Órdenes de mantenimiento
│   ├── ActPlanMantenimiento/        ← Planes preventivos/correctivos
│   └── RegistroIndividualizacion/   ← Bandeja de individualización
├── Interactors/Activos/
│   ├── Gestion/
│   │   ├── RegistrarActivoFijo.php
│   │   ├── IndividualizarActivos.php
│   │   ├── AsignarActivo.php
│   │   ├── DarDeBajaActivo.php
│   │   └── SincronizarEstadoActivo.php
│   ├── Mantenimiento/
│   │   ├── DetectarMantenimientosPreventivos.php
│   │   ├── EnviarAMantenimiento.php
│   │   ├── CompletarMantenimiento.php
│   │   ├── NotificarMantenimientos.php
│   │   └── VerificarGarantiasActivos.php
│   └── Reportes/GenerarReporteActivo.php
├── BusinessLogic/Activos/
│   ├── CalcularDepreciacionActivo.php
│   ├── CreadorActivoConAsignacion.php
│   ├── GeneradorCodigoInventario.php
│   ├── GeneradorPrefijo.php
│   ├── ProcesadorIndividualizacionCompra.php
│   ├── ProcesadorIndividualizacionActivos.php
│   ├── ProcesadorNotificacionesMantenimiento.php
│   ├── ReglasIndividualizacion.php
│   └── Data/ActivoFiltrosData.php
├── Actions/Activos/
│   ├── RegistrarBajaAction.php
│   ├── DecrementarStockActivoAction.php
│   ├── RegistrarMantenimientoAction.php
│   ├── CrearAsignacionTallerAction.php
│   ├── CerrarAsignacionActivaAction.php
│   ├── GenerarEtiquetasCodigosBarrasActivosAction.php
│   ├── Concerns/FiltrosActivos.php
│   └── Reportes/*.php
├── Enums/Activos/*.php
├── Events/Activos/{ActivoDadoDeBaja,ActivoBajaFallida,ActivoEnviadoMantenimiento,ActivoMantenimientoFallido}.php
├── Jobs/Activos/*.php
├── Notifications/Activos/{NotificadorActivos,MensajesActivos,DestinatariosActivos,UrlNotificador}.php
├── Repository/Models/Activos/*.php
├── Http/Controllers/Activos/ReporteActivoController.php
├── Support/Barcode/Support/ReporteConfig.php
└── routes/
    ├── admin/activos.php
    └── console.php
```
