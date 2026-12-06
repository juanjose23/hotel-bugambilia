# Requerimientos del Sistema: Activos Fijos y Mobiliario

### 3. Requerimientos del Sistema

#### 3.1. Requerimientos Funcionales (RF)

##### Requerimientos del Módulo de Registro y Codificación de Activos Fijos

- **RF-99:** El software listará todos los activos fijos y bienes muebles del hotel (televisores, aires acondicionados, mesas, sillas, camas, maquinaria), mostrando en pantalla código de inventario, nombre, categoría, marca, modelo, número de serie de fábrica, fecha de adquisición, valor monetario, ubicación física actual y estado operativo.
    - i) El listado precargará asignaciones, mantenimientos, garantías y relaciones de origen, y permitirá filtrar por estado, categoría y ubicación.
    - ii) Los activos usarán `SoftDeletes` y auditoría (`Auditable`).
    - iii) El sistema expondrá los reportes `HTB-ACT-001` a `HTB-ACT-013` (inventario general PDF/Excel, ficha de activo, ficha de mantenimiento, etiquetas, por ubicación, historial de movimientos, en mantenimiento, garantías próximas, dados de baja, extraviados, sin asignación, mantenimientos vencidos y hoja de habitación/espacio), además de las definiciones `HTB-ACT-014` y `HTB-ACT-015` para fichas de espacio.
- **RF-100:** El S.I. permitirá registrar activos fijos individuales o crearlos automáticamente al recepcionar compras de bienes patrimoniales, solicitando nombre, categoría, marca, modelo, número de serie, ubicación inicial y fecha de compra, verificando que el número de serie de fábrica no se encuentre duplicado para la misma marca.
    - i) El alta manual delega en `RegistrarActivoFijo`, que orquesta código, individualización, creación con asignación, stock y movimiento de entrada en una transacción.
    - ii) El formulario administrativo se organiza en cinco pestañas: Origen y Adquisición, Información General, Comercial Financiera, Ubicación Asignación y Observaciones.
    - iii) La asociación opcional a una recepción de compra se resuelve con `AutocompletarActivoDesdeRecepcion` y `ObtenerOpcionesRecepcionItems`.
- **RF-101:** Se asignará un código patrimonial único de inventario generado por `GeneradorCodigoInventario` con estructura semántica (Prefijo por categoría + Año + Correlativo numérico, ej. `TV-2026-0001`, `AC-2026-0012`) con el cual se etiquetarán físicamente los bienes mediante códigos de barras o QR.
    - i) El prefijo se resuelve por categoría con `GeneradorPrefijo`, normalizando acentos y usando `ACT` por defecto; el correlativo se persiste en `PrefijoCodigo`.
    - ii) Las etiquetas se generan con `GenerarEtiquetasCodigosBarrasActivosAction` (código de barras/QR, `LayoutPdf`) y se imprimen desde `HTB-ACT-004`.
- _Excepción/Regla:_ El código de inventario patrimonial y el valor histórico de adquisición serán inmutables tras su registro inicial.

##### Requerimientos del Proceso de Individualización de Activos Comprados en Lote

- **RF-102:** Proceso de Individualización de Compras Masivas de Activos Fijos:
    1. Verificación de la recepción de compra que contenga artículos catalogados como activos fijos:
        - i) Condición A (Recepción de compra aprobada con ítems tipo activo fijo): El sistema ejecutará `ProcesadorIndividualizacionCompra`, generará un código de inventario patrimonial único para cada unidad física individual, creará el registro de stock y registrará el movimiento de entrada en el almacén patrimonial hasta completar el total adquirido.
        - ii) Condición B (Cantidad a individualizar superior a la cantidad recibida en la orden): El sistema bloqueará la generación de activos excedentes conforme a las reglas de validación (`ReglasIndividualizacion`) y alertará al encargado de inventario.
        - iii) La bandeja `RegistroIndividualizacionResource` mostrará recepción, producto, cantidades y estado, y permitirá ejecutar `IndividualizarActivos`.
        - iv) Los estados del registro serán `Pendiente`, `EnProceso` y `Completado` (`EstadoIndividualizacion`).

##### Requerimientos de Asignación y Traslado de Activos Fijos

- **RF-103:** El software controlará la tenencia de cada activo fijo mediante asignaciones a espacios físicos (Habitación, Terraza, Restaurante, Lavandería) o colaboradores responsables, mostrando en pantalla el custodio actual y la fecha de asignación.
    - i) La asignación usa `ActivoAsignacion` con relación polimórfica `asignable` y estado `Vigente`, `Cerrada` o `EnTransito`.
    - ii) No existe un resource independiente de asignaciones; la operación se gestiona desde la pestaña "Ubicación Asignación" del activo.
- **RF-104:** El S.I. procesará reasignaciones de activos cerrando la asignación previa con `fecha_fin = now()`, creando la nueva asignación activa en `ActivoAsignacion` y actualizando la ficha del bien con su ubicación y custodio vigentes.
    - i) `AsignarActivo` rechazará activos en estado `DadoDeBaja` y no disparará evento de dominio (comportamiento actual).

##### Requerimientos de Mantenimiento Preventivo y Correctivo

- **RF-105:** El software planificará programas de mantenimiento preventivo y atenderá reportes de mantenimiento correctivo por averías, mostrando en pantalla tipo de mantenimiento, periodicidad, fecha programada, costo incurrido, técnico o proveedor responsable y estado (`Programado`, `En Proceso`, `Completado`, `Cancelado`).
    - i) Los planes se administran en `ActPlanMantenimientoResource` con tipo, frecuencia en días, fechas, costo, proveedor y responsable.
    - ii) El envío a taller cerrará la asignación operativa (`CerrarAsignacionActivaAction`), creará la asignación de taller (`CrearAsignacionTallerAction`) y registrará la orden (`RegistrarMantenimientoAction`).
    - iii) Al completar, `CompletarMantenimiento` restaura el activo, lo devuelve al almacén y actualiza las fechas del plan.
- **RF-106:** Los jobs programados diarios `VerificarMantenimientosPreventivosJob` (06:00 AM) y `NotificarMantenimientosJob` (07:00 AM) inspeccionarán los planes activos y emitirán alertas a mantenimiento sobre órdenes pendientes.
    - i) `NotificarMantenimientos` evalúa umbrales de 7, 3, 1 y 0 días, además de vencido, crítico y prolongado.
    - ii) La deduplicación se realiza con `ProcesadorNotificacionesMantenimiento::yaFueNotificado` sobre `inv_mantenimiento_notificaciones`.
    - iii) Los destinatarios son los roles `super_admin`, `activos_encargado`, `activos_responsable` y `administrador` (`DestinatariosActivos`).
- **RF-107:** Durante la ejecución de un mantenimiento, el sistema actualizará temporalmente el estado del activo a "En Mantenimiento", y al finalizar el trabajo, `SincronizarEstadoActivoJob` (06:40 AM) restaurará automáticamente el estado operativo del bien a "Activo".
    - i) La sincronización solo restaura el estado si no quedan mantenimientos `Programado` o `EnProceso`.

##### Requerimientos de Control y Alertas de Garantías

- **RF-108:** El software supervisará las fechas de vencimiento de las garantías comerciales de los fabricantes de cada bien mueble y equipo.
    - i) La fecha límite se almacena en `fecha_garantia_fin` del activo.
- **RF-109:** El job diario `VerificarGarantiasJob` (06:15 AM) examinará los activos fijos e identificará las garantías con vencimiento inferior a 30 días, emitiendo notificaciones preventivas al área de administración para agendar revisiones técnicas antes de la expiración de la cobertura.
    - i) La notificación se envía con `NotificadorActivos::garantiaProxima`.

##### Requerimientos de Depreciación Contable en Libros

- **RF-110:** El software calculará en tiempo real la depreciación contable lineal de los activos fijos mediante `CalcularDepreciacionActivo`, mostrando en pantalla el valor original de adquisición, vida útil en meses, valor residual estimado, depreciación acumulada a la fecha y valor neto en libros actual sin alterar registros de transacciones.
    - i) El cálculo devuelve `depreciacion_acumulada` y `valor_libros`, con valor 0 cuando la vida útil está agotada.

##### Requerimientos del Proceso de Baja Definitiva de Activos

- **RF-111:** Proceso de Desincorporación y Baja de Activo Fijo:
    1. Verificación del estado del activo y motivo formal de desincorporación (Obsolescencia, Daño irreparable, Venta, Pérdida o Robo):
        - i) Condición A (Activo en estado operativo con motivo de baja justificado, dictamen técnico adjunto y autorización de gerencia): El sistema registrará el acta formal de baja (`ActivoBaja`), cambiará el estado del activo a "Dado de Baja", desvinculará de inmediato cualquier asignación activa a mesas, habitaciones o colaboradores, ajustará el saldo contable y disparará el evento `ActivoDadoDeBaja`.
        - ii) Condición B (Activo previamente dado de baja, en proceso de mantenimiento activo o sin justificación reglamentaria): El sistema denegará la desincorporación y emitirá una advertencia al usuario.
        - iii) La baja genera el correlativo `BAJA-{AÑO}` con `GenerarCorrelativoCodigoAction`, crea `ActivoBaja`, decrementa stock (`DecrementarStockActivoAction`) y dispara `ActivoDadoDeBaja` o `ActivoBajaFallida`.
        - iv) Los motivos válidos son `obsolescencia`, `daño_irreparable`, `robo`, `perdida`, `donacion` y `venta` (`TipoBaja`).
