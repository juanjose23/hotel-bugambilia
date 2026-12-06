# Trazabilidad técnica de casos de uso

Corte: 2026-12-02. 286 archivos Interactor. Lectura estática: no son resultados de pruebas.

Cada entrada conserva contrato público, dependencias, controles declarados y referencias. Las excepciones/permisos extraídos pertenecen al archivo; pueden existir controles adicionales en la UI, Policy, regla, repositorio o listener. «No declarado aquí» no significa «inexistente». Las referencias de pruebas no acreditan que pasaron ni cubren toda la ficha.

[Índice operativo](../README.md) · [Estados y rutas](estados-y-rutas.md) · [Alcance y pendientes](validacion-documental-2026-12-02.md)

## Activos

### AsignarActivo

**Fuente:** [app/Interactors/Activos/Gestion/AsignarActivo.php](../../app/Interactors/Activos/Gestion/AsignarActivo.php)

**Ficha o ámbito operativo:** [ACTIVOS-02](../activos/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(int $activoId, string $asignableType, int $asignableId, int $userId, ?string $motivo = null): void
```

**Dependencias de aplicación:** [EstadoActivo](../../app/Enums/Activos/EstadoActivo.php); [EstadoAsignacion](../../app/Enums/Activos/EstadoAsignacion.php); [Activo](../../app/Repository/Models/Activos/Activo.php); [ActivoAsignacionRepositorioInterface](../../app/Repository/Persistencia/Activos/ActivoAsignacionRepositorioInterface.php); [ActivoRepositorioInterface](../../app/Repository/Persistencia/Activos/ActivoRepositorioInterface.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** transacción DB explícita

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

### DarDeBajaActivo

**Fuente:** [app/Interactors/Activos/Gestion/DarDeBajaActivo.php](../../app/Interactors/Activos/Gestion/DarDeBajaActivo.php)

**Ficha o ámbito operativo:** [ACTIVOS-04](../activos/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function execute(
        int $activoId,
        TipoBaja $motivoTipo,
        string $motivoDetalle,
        int $userId,
        ?float $valorResidual = null,
        ?int $aprobadoPorId = null,
        ?string $documentoSoporte = null
    ): void
```

**Dependencias de aplicación:** [CerrarAsignacionActivaAction](../../app/Actions/Activos/CerrarAsignacionActivaAction.php); [DecrementarStockActivoAction](../../app/Actions/Activos/DecrementarStockActivoAction.php); [RegistrarBajaAction](../../app/Actions/Activos/RegistrarBajaAction.php); [EstadoActivo](../../app/Enums/Activos/EstadoActivo.php); [TipoBaja](../../app/Enums/Activos/TipoBaja.php); [ActivoBajaFallida](../../app/Events/Activos/ActivoBajaFallida.php); [ActivoDadoDeBaja](../../app/Events/Activos/ActivoDadoDeBaja.php); [Ubicacion](../../app/Repository/Models/Catalogos/Ubicacion.php); [ActivoRepositorioInterface](../../app/Repository/Persistencia/Activos/ActivoRepositorioInterface.php); [ObtenerUbicacionAlmacen](../../app/Repository/Queries/Catalogos/ObtenerUbicacionAlmacen.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** transacción DB explícita

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

### IndividualizarActivos

**Fuente:** [app/Interactors/Activos/Gestion/IndividualizarActivos.php](../../app/Interactors/Activos/Gestion/IndividualizarActivos.php)

**Ficha o ámbito operativo:** [ACTIVOS-01](../activos/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(int $registroId, array $items, int $usuarioId): void
```

**Dependencias de aplicación:** [ProcesadorIndividualizacionActivos](../../app/BusinessLogic/Activos/ProcesadorIndividualizacionActivos.php); [ReglasIndividualizacion](../../app/BusinessLogic/Activos/ReglasIndividualizacion.php); [EstadoIndividualizacion](../../app/Enums/Activos/EstadoIndividualizacion.php); [RegistroIndividualizacionRepositorioInterface](../../app/Repository/Persistencia/Activos/RegistroIndividualizacionRepositorioInterface.php); [ObtenerUbicacionAlmacen](../../app/Repository/Queries/Catalogos/ObtenerUbicacionAlmacen.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** transacción DB explícita

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

### RegistrarActivoFijo

**Fuente:** [app/Interactors/Activos/Gestion/RegistrarActivoFijo.php](../../app/Interactors/Activos/Gestion/RegistrarActivoFijo.php)

**Ficha o ámbito operativo:** [ACTIVOS-01](../activos/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function execute(
        ?int $recepcionItemId,
        int $productoId,
        ?int $productoVarianteId,
        string $nombreDescriptivo,
        ?string $numeroSerie,
        ?float $costoAdquisicion,
        ?int $monedaId,
        ?int $proveedorId,
        string $fechaAdquisicion,
        int $userId,
        ?string $asignacionType = null,
        ?int $asignableId = null,
        ?string $asignacionMotivo = null
    ): Activo
```

**Dependencias de aplicación:** [CreadorActivoConAsignacion](../../app/BusinessLogic/Activos/CreadorActivoConAsignacion.php); [GeneradorCodigoInventario](../../app/BusinessLogic/Activos/GeneradorCodigoInventario.php); [ProcesadorIndividualizacionCompra](../../app/BusinessLogic/Activos/ProcesadorIndividualizacionCompra.php); [Activo](../../app/Repository/Models/Activos/Activo.php); [BuscarProductoPorId](../../app/Repository/Queries/Catalogos/BuscarProductoPorId.php); [ObtenerRecepcionItemConCompra](../../app/Repository/Queries/Compras/Recepciones/ObtenerRecepcionItemConCompra.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** transacción DB explícita

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

### SincronizarEstadoActivo

**Fuente:** [app/Interactors/Activos/Gestion/SincronizarEstadoActivo.php](../../app/Interactors/Activos/Gestion/SincronizarEstadoActivo.php)

**Ficha o ámbito operativo:** [ACTIVOS-02](../activos/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function execute(): int
```

**Dependencias de aplicación:** [EstadoActivo](../../app/Enums/Activos/EstadoActivo.php); [EstadoMantenimiento](../../app/Enums/Activos/EstadoMantenimiento.php); [ActivoRepositorioInterface](../../app/Repository/Persistencia/Activos/ActivoRepositorioInterface.php); [ObtenerMantenimientosCompletados](../../app/Repository/Queries/Activos/ObtenerMantenimientosCompletados.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** Consultar reglas y repositorios enlazados; no se infiere ausencia de controles.

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

### CompletarMantenimiento

**Fuente:** [app/Interactors/Activos/Mantenimiento/CompletarMantenimiento.php](../../app/Interactors/Activos/Mantenimiento/CompletarMantenimiento.php)

**Ficha o ámbito operativo:** [ACTIVOS-03](../activos/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function execute(
        ActivoMantenimiento $mantenimiento,
        string $fechaRealizada,
        float $costoReal,
        string $notas,
        int $usuarioId
    ): void
```

**Dependencias de aplicación:** [EstadoActivo](../../app/Enums/Activos/EstadoActivo.php); [EstadoAsignacion](../../app/Enums/Activos/EstadoAsignacion.php); [EstadoMantenimiento](../../app/Enums/Activos/EstadoMantenimiento.php); [ActivoMantenimiento](../../app/Repository/Models/Activos/ActivoMantenimiento.php); [Ubicacion](../../app/Repository/Models/Catalogos/Ubicacion.php); [ActivoAsignacionRepositorioInterface](../../app/Repository/Persistencia/Activos/ActivoAsignacionRepositorioInterface.php); [ActivoMantenimientoRepositorioInterface](../../app/Repository/Persistencia/Activos/ActivoMantenimientoRepositorioInterface.php); [ActivoRepositorioInterface](../../app/Repository/Persistencia/Activos/ActivoRepositorioInterface.php); [ActPlanMantenimientoRepositorioInterface](../../app/Repository/Persistencia/Activos/ActPlanMantenimientoRepositorioInterface.php); [ObtenerUbicacionAlmacen](../../app/Repository/Queries/Catalogos/ObtenerUbicacionAlmacen.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** transacción DB explícita

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

### DetectarMantenimientosPreventivos

**Fuente:** [app/Interactors/Activos/Mantenimiento/DetectarMantenimientosPreventivos.php](../../app/Interactors/Activos/Mantenimiento/DetectarMantenimientosPreventivos.php)

**Ficha o ámbito operativo:** [ACTIVOS-03](../activos/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(): int
```

**Dependencias de aplicación:** [EstadoActivo](../../app/Enums/Activos/EstadoActivo.php); [EstadoMantenimiento](../../app/Enums/Activos/EstadoMantenimiento.php); [ActivoMantenimientoRepositorioInterface](../../app/Repository/Persistencia/Activos/ActivoMantenimientoRepositorioInterface.php); [ActPlanMantenimientoRepositorioInterface](../../app/Repository/Persistencia/Activos/ActPlanMantenimientoRepositorioInterface.php); [ObtenerPlanesMantenimientoPreventivosActivos](../../app/Repository/Queries/Activos/ObtenerPlanesMantenimientoPreventivosActivos.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** Consultar reglas y repositorios enlazados; no se infiere ausencia de controles.

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** [ActivosSeederTest](../../tests/Feature/Activos/ActivosSeederTest.php)

### EnviarAMantenimiento

**Fuente:** [app/Interactors/Activos/Mantenimiento/EnviarAMantenimiento.php](../../app/Interactors/Activos/Mantenimiento/EnviarAMantenimiento.php)

**Ficha o ámbito operativo:** [ACTIVOS-03](../activos/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function execute(
        int $activoId,
        TipoMantenimiento $tipo,
        string $descripcion,
        int $userId,
        ?float $costo = null,
        ?int $monedaId = null,
        ?int $proveedorId = null,
        ?string $notes = null
    ): void
```

**Dependencias de aplicación:** [CerrarAsignacionActivaAction](../../app/Actions/Activos/CerrarAsignacionActivaAction.php); [CrearAsignacionTallerAction](../../app/Actions/Activos/CrearAsignacionTallerAction.php); [RegistrarMantenimientoAction](../../app/Actions/Activos/RegistrarMantenimientoAction.php); [EstadoActivo](../../app/Enums/Activos/EstadoActivo.php); [TipoMantenimiento](../../app/Enums/Activos/TipoMantenimiento.php); [ActivoEnviadoMantenimiento](../../app/Events/Activos/ActivoEnviadoMantenimiento.php); [ActivoMantenimientoFallido](../../app/Events/Activos/ActivoMantenimientoFallido.php); [ActivoRepositorioInterface](../../app/Repository/Persistencia/Activos/ActivoRepositorioInterface.php); [ObtenerUbicacionTaller](../../app/Repository/Queries/Catalogos/ObtenerUbicacionTaller.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** transacción DB explícita

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

### NotificarMantenimientos

**Fuente:** [app/Interactors/Activos/Mantenimiento/NotificarMantenimientos.php](../../app/Interactors/Activos/Mantenimiento/NotificarMantenimientos.php)

**Ficha o ámbito operativo:** [ACTIVOS-03](../activos/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(): int
```

**Dependencias de aplicación:** [ProcesadorNotificacionesMantenimiento](../../app/BusinessLogic/Activos/ProcesadorNotificacionesMantenimiento.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** Consultar reglas y repositorios enlazados; no se infiere ausencia de controles.

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

### VerificarGarantiasActivos

**Fuente:** [app/Interactors/Activos/Mantenimiento/VerificarGarantiasActivos.php](../../app/Interactors/Activos/Mantenimiento/VerificarGarantiasActivos.php)

**Ficha o ámbito operativo:** [ACTIVOS-04](../activos/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(): int
```

**Dependencias de aplicación:** [NotificadorActivos](../../app/Notifications/Activos/NotificadorActivos.php); [ObtenerActivosConGarantiaPorVencer](../../app/Repository/Queries/Activos/ObtenerActivosConGarantiaPorVencer.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** Consultar reglas y repositorios enlazados; no se infiere ausencia de controles.

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

### GenerarReporteActivo

**Fuente:** [app/Interactors/Activos/Reportes/GenerarReporteActivo.php](../../app/Interactors/Activos/Reportes/GenerarReporteActivo.php)

**Ficha o ámbito operativo:** [ACTIVOS-04](../activos/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(string $reportName, array $params = []): DomPdfInstance|StreamedResponse
public function execute(string $reportName, array $params = []): DomPdfInstance|StreamedResponse
```

**Dependencias de aplicación:** [GenerarEtiquetasCodigosBarrasActivosAction](../../app/Actions/Activos/GenerarEtiquetasCodigosBarrasActivosAction.php); [GenerarFichasActivosAction](../../app/Actions/Activos/Reportes/GenerarFichasActivosAction.php); [GenerarReporteActivosUbicacionAction](../../app/Actions/Activos/Reportes/GenerarReporteActivosUbicacionAction.php); [GenerarReporteHistorialYMantenimientosAction](../../app/Actions/Activos/Reportes/GenerarReporteHistorialYMantenimientosAction.php); [GenerarReporteInventarioGeneralActivosAction](../../app/Actions/Activos/Reportes/GenerarReporteInventarioGeneralActivosAction.php); [ActivoFiltrosData](../../app/BusinessLogic/Activos/Data/ActivoFiltrosData.php); [RegistrarAuditoriaReporte](../../app/Interactors/Reportes/RegistrarAuditoriaReporte.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** Consultar reglas y repositorios enlazados; no se infiere ausencia de controles.

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

## Auditoria

### EjecutarJobManual

**Fuente:** [app/Interactors/Auditoria/EjecutarJobManual.php](../../app/Interactors/Auditoria/EjecutarJobManual.php)

**Ficha o ámbito operativo:** [Procesos automáticos](../jobs/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(TipoJob $tipoJob, array $parametros = []): AuditoriaJob
```

**Dependencias de aplicación:** [EstadoEjecucionJob](../../app/Enums/Shared/EstadoEjecucionJob.php); [TipoJob](../../app/Enums/Shared/TipoJob.php); [AuditoriaJob](../../app/Repository/Models/Audits/AuditoriaJob.php); [AuditoriaJobRepositorioInterface](../../app/Repository/Persistencia/Shared/AuditoriaJobRepositorioInterface.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** Consultar reglas y repositorios enlazados; no se infiere ausencia de controles.

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** [AuditoriaJobsTest](../../tests/Feature/Auditoria/AuditoriaJobsTest.php)

## Auth

### ProcesarGoogleCallback

**Fuente:** [app/Interactors/Auth/ProcesarGoogleCallback.php](../../app/Interactors/Auth/ProcesarGoogleCallback.php)

**Ficha o ámbito operativo:** [USUARIOS-03](../usuarios/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(SocialiteUser $googleUser): User
```

**Dependencias de aplicación:** [RegistrarClienteNuevo](../../app/Interactors/Usuarios/Clientes/RegistrarClienteNuevo.php); [User](../../app/Repository/Models/User.php); [SocialAccountRepositorioInterface](../../app/Repository/Persistencia/Usuarios/SocialAccountRepositorioInterface.php); [UsuarioCuentaPersistencia](../../app/Repository/Persistencia/Usuarios/UsuarioCuentaPersistencia.php); [ObtenerCatalogoClienteRegularQuery](../../app/Repository/Queries/Catalogos/ObtenerCatalogoClienteRegularQuery.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** transacción DB explícita

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

## Catalogos

### GenerarReporteProductos

**Fuente:** [app/Interactors/Catalogos/Productos/GenerarReporteProductos.php](../../app/Interactors/Catalogos/Productos/GenerarReporteProductos.php)

**Ficha o ámbito operativo:** [Catálogos, monedas, precios y políticas](../catalogos/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function simple(array $input): PDF
public function detallado(array $input): PDF
public function etiquetas(array $input): PDF
public function excel(array $input, bool $incluirVariantes = false): StreamedResponse
```

**Dependencias de aplicación:** [GenerarEtiquetasCodigosBarrasAction](../../app/Actions/Catalogos/GenerarEtiquetasCodigosBarrasAction.php); [GenerarReporteProductosAction](../../app/Actions/Catalogos/GenerarReporteProductosAction.php); [ProductoFiltrosData](../../app/BusinessLogic/Catalogos/Data/ProductoFiltrosData.php); [RegistrarAuditoriaReporte](../../app/Interactors/Reportes/RegistrarAuditoriaReporte.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** Consultar reglas y repositorios enlazados; no se infiere ausencia de controles.

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

### ImportarProductos

**Fuente:** [app/Interactors/Catalogos/Productos/ImportarProductos.php](../../app/Interactors/Catalogos/Productos/ImportarProductos.php)

**Ficha o ámbito operativo:** [CATALOGOS-01](../catalogos/operacion.md); [CATALOGOS-02](../catalogos/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(string $path): array
```

**Dependencias de aplicación:** [ImportadorProductos](../../app/BusinessLogic/Catalogos/ImportadorProductos.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** Consultar reglas y repositorios enlazados; no se infiere ausencia de controles.

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

## Clientes

### ActualizarPerfilClientePortal

**Fuente:** [app/Interactors/Clientes/ActualizarPerfilClientePortal.php](../../app/Interactors/Clientes/ActualizarPerfilClientePortal.php)

**Ficha o ámbito operativo:** [CLIENTES-02](../clientes/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(User $user, array $datos): array
```

**Dependencias de aplicación:** [Persona](../../app/Repository/Models/Personas/Persona.php); [User](../../app/Repository/Models/User.php); [PersonaPersistencia](../../app/Repository/Persistencia/Usuarios/PersonaPersistencia.php); [UsuarioCuentaPersistencia](../../app/Repository/Persistencia/Usuarios/UsuarioCuentaPersistencia.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** transacción DB explícita

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

### AutenticarClientePorCodigoReserva

**Fuente:** [app/Interactors/Clientes/AutenticarClientePorCodigoReserva.php](../../app/Interactors/Clientes/AutenticarClientePorCodigoReserva.php)

**Ficha o ámbito operativo:** [CLIENTES-01](../clientes/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(string $codigo): ?array
```

**Dependencias de aplicación:** [Persona](../../app/Repository/Models/Personas/Persona.php); [Reserva](../../app/Repository/Models/Reservas/Reserva.php); [User](../../app/Repository/Models/User.php); [ReservaRepositorioInterface](../../app/Repository/Persistencia/Reservas/ReservaRepositorioInterface.php); [ClientePersistencia](../../app/Repository/Persistencia/Usuarios/ClientePersistencia.php); [PersonaPersistencia](../../app/Repository/Persistencia/Usuarios/PersonaPersistencia.php); [UsuarioCuentaPersistencia](../../app/Repository/Persistencia/Usuarios/UsuarioCuentaPersistencia.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** transacción DB explícita

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

### AutorizarReservaPortal

**Fuente:** [app/Interactors/Clientes/AutorizarReservaPortal.php](../../app/Interactors/Clientes/AutorizarReservaPortal.php)

**Ficha o ámbito operativo:** [CLIENTES-01](../clientes/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(Reserva $reserva, ?User $user, ?string $codigo = null): void
```

**Dependencias de aplicación:** [Reserva](../../app/Repository/Models/Reservas/Reserva.php); [User](../../app/Repository/Models/User.php)

**Permisos literales en este archivo:** `View:Reserva`

**Controles locales identificados:** Consultar reglas y repositorios enlazados; no se infiere ausencia de controles.

**Rechazos literales declarados:** «No tienes permiso para consultar esta reservación.»

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

### CotizarServicioPortal

**Fuente:** [app/Interactors/Clientes/CotizarServicioPortal.php](../../app/Interactors/Clientes/CotizarServicioPortal.php)

**Ficha o ámbito operativo:** [CLIENTES-03](../clientes/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(Servicio $servicio, int $monedaId): array
```

**Dependencias de aplicación:** [ConvertirMoneda](../../app/BusinessLogic/Monedas/ConvertirMoneda.php); [EstadoGeneral](../../app/Enums/Shared/EstadoGeneral.php); [Servicio](../../app/Repository/Models/Servicios/Servicio.php); [Precio](../../app/Repository/Models/Shared/Precio.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** Consultar reglas y repositorios enlazados; no se infiere ausencia de controles.

**Rechazos literales declarados:** «El servicio no tiene una tarifa vigente.»

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

### GestionarAcompanantesReserva

**Fuente:** [app/Interactors/Clientes/GestionarAcompanantesReserva.php](../../app/Interactors/Clientes/GestionarAcompanantesReserva.php)

**Ficha o ámbito operativo:** [CLIENTES-02](../clientes/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(int $reservaId, array $acompanantes, ?User $user = null): array
```

**Dependencias de aplicación:** [Reserva](../../app/Repository/Models/Reservas/Reserva.php); [User](../../app/Repository/Models/User.php); [AcompanantesReservaRepositorio](../../app/Repository/Persistencia/Reservas/AcompanantesReservaRepositorio.php); [ReservaRepositorioInterface](../../app/Repository/Persistencia/Reservas/ReservaRepositorioInterface.php)

**Permisos literales en este archivo:** `Update:Reserva`

**Controles locales identificados:** transacción DB explícita; bloqueo explícito en este archivo

**Rechazos literales declarados:** «Debe iniciar sesion para modificar los acompanantes.»; «No tienes permiso para modificar los acompanantes de esta reserva.»

**Referencias de pruebas, sin ejecución nueva:** [NormalizacionModulosCriticosTest](../../tests/Feature/Reservas/NormalizacionModulosCriticosTest.php)

### GestionarSolicitudesPortal

**Fuente:** [app/Interactors/Clientes/GestionarSolicitudesPortal.php](../../app/Interactors/Clientes/GestionarSolicitudesPortal.php)

**Ficha o ámbito operativo:** [CLIENTES-03](../clientes/operacion.md); [CLIENTES-04](../clientes/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function solicitarCambio(int $reservaId, array $datos, User $user): SolicitudPortal
public function transicionar(int $id, string $estado, User $user, bool $cliente, array $entrada = []): SolicitudPortal
```

**Dependencias de aplicación:** [ValidarTransicionSolicitudPortal](../../app/BusinessLogic/Clientes/ValidarTransicionSolicitudPortal.php); [ConvertirMoneda](../../app/BusinessLogic/Monedas/ConvertirMoneda.php); [EstadoCuenta](../../app/Enums/Cuentas/EstadoCuenta.php); [TipoCuenta](../../app/Enums/Cuentas/TipoCuenta.php); [EstadoRecursoReservable](../../app/Enums/Reservas/EstadoRecursoReservable.php); [EstadoReserva](../../app/Enums/Reservas/EstadoReserva.php); [TipoReserva](../../app/Enums/Reservas/TipoReserva.php); [AbrirCuenta](../../app/Interactors/Cuentas/Gestion/AbrirCuenta.php); [RegistrarDetalleCuenta](../../app/Interactors/Cuentas/Gestion/RegistrarDetalleCuenta.php); [ActualizarReserva](../../app/Interactors/Reservas/Gestion/ActualizarReserva.php); [SolicitudPortal](../../app/Repository/Models/Clientes/SolicitudPortal.php); [Reserva](../../app/Repository/Models/Reservas/Reserva.php); [User](../../app/Repository/Models/User.php); [SolicitudPortalRepositorio](../../app/Repository/Persistencia/Clientes/SolicitudPortalRepositorio.php); [CuentaRepositorioInterface](../../app/Repository/Persistencia/Cuentas/CuentaRepositorioInterface.php); [ReservaRepositorioInterface](../../app/Repository/Persistencia/Reservas/ReservaRepositorioInterface.php); [CatalogoPortalQuery](../../app/Repository/Queries/Clientes/CatalogoPortalQuery.php); [DisponibilidadRecursoQuery](../../app/Repository/Queries/Reservas/DisponibilidadRecursoQuery.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** transacción DB explícita; bloqueo explícito en este archivo

**Rechazos literales declarados:** «La reserva no existe.»; «Solo puedes cambiar una reserva antes del ingreso.»; «Solicita a recepción los cambios de reservas de espacios o servicios.»; «La solicitud no pertenece a esta reserva.»; «No tienes permiso para atender esta solicitud.»; «Explica el motivo del rechazo.»; «La reserva ya no admite servicios.»; «Indica una fecha futura para la atención.»; «El horario debe estar dentro de la estancia.»; «El recurso del servicio no está disponible.»; «El servicio ya está reservado en ese horario.»; «Programa primero el horario de este servicio.»; «La solicitud no contiene una cotización válida.»; «La reserva ya no admite cambios.»; «La solicitud no contiene los cambios solicitados.»; «La propuesta está incompleta.»; «La propuesta venció o la reserva cambió. Solicita una nueva propuesta al hotel.»; «La tarifa cambió. El hotel debe emitir una nueva propuesta.»

**Referencias de pruebas, sin ejecución nueva:** [FlujosPortalTest](../../tests/Feature/Portal/FlujosPortalTest.php)

### ObtenerCatalogoServiciosEstancia

**Fuente:** [app/Interactors/Clientes/ObtenerCatalogoServiciosEstancia.php](../../app/Interactors/Clientes/ObtenerCatalogoServiciosEstancia.php)

**Ficha o ámbito operativo:** [CLIENTES-03](../clientes/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(?int $monedaId = null): array
```

**Dependencias de aplicación:** [Servicio](../../app/Repository/Models/Servicios/Servicio.php); [CatalogoPortalQuery](../../app/Repository/Queries/Clientes/CatalogoPortalQuery.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** Consultar reglas y repositorios enlazados; no se infiere ausencia de controles.

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** [FlujosPortalTest](../../tests/Feature/Portal/FlujosPortalTest.php)

### ObtenerDashboardPortalCliente

**Fuente:** [app/Interactors/Clientes/ObtenerDashboardPortalCliente.php](../../app/Interactors/Clientes/ObtenerDashboardPortalCliente.php)

**Ficha o ámbito operativo:** [CLIENTES-01](../clientes/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(User $user): array
```

**Dependencias de aplicación:** [EstadoReserva](../../app/Enums/Reservas/EstadoReserva.php); [TipoReserva](../../app/Enums/Reservas/TipoReserva.php); [EstadoPedido](../../app/Enums/Restaurante/EstadoPedido.php); [PortalPresenter](../../app/Presenters/Clientes/PortalPresenter.php); [Reserva](../../app/Repository/Models/Reservas/Reserva.php); [Pedido](../../app/Repository/Models/Restaurante/Pedido.php); [User](../../app/Repository/Models/User.php); [ObtenerPedidosPortalClienteQuery](../../app/Repository/Queries/Clientes/ObtenerPedidosPortalClienteQuery.php); [ObtenerReservasPortalClienteQuery](../../app/Repository/Queries/Clientes/ObtenerReservasPortalClienteQuery.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** Consultar reglas y repositorios enlazados; no se infiere ausencia de controles.

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

### ObtenerDetalleReservaPortal

**Fuente:** [app/Interactors/Clientes/ObtenerDetalleReservaPortal.php](../../app/Interactors/Clientes/ObtenerDetalleReservaPortal.php)

**Ficha o ámbito operativo:** [CLIENTES-01](../clientes/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(int $reservaId, ?User $user = null, ?string $codigo = null): array
```

**Dependencias de aplicación:** [EstadoReserva](../../app/Enums/Reservas/EstadoReserva.php); [CuentaPortalPresenter](../../app/Presenters/Clientes/CuentaPortalPresenter.php); [Cuenta](../../app/Repository/Models/Cuentas/Cuenta.php); [Reserva](../../app/Repository/Models/Reservas/Reserva.php); [User](../../app/Repository/Models/User.php); [SolicitudPortalRepositorio](../../app/Repository/Persistencia/Clientes/SolicitudPortalRepositorio.php); [TesoreriaRepositorio](../../app/Repository/Persistencia/Tesoreria/TesoreriaRepositorio.php); [CatalogoPortalQuery](../../app/Repository/Queries/Clientes/CatalogoPortalQuery.php); [DetalleReservaPortalQuery](../../app/Repository/Queries/Clientes/DetalleReservaPortalQuery.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** Consultar reglas y repositorios enlazados; no se infiere ausencia de controles.

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** [PagarSaldoPortalStripeTest](../../tests/Feature/Facturacion/PagarSaldoPortalStripeTest.php); [FlujosPortalTest](../../tests/Feature/Portal/FlujosPortalTest.php); [NormalizacionModulosCriticosTest](../../tests/Feature/Reservas/NormalizacionModulosCriticosTest.php)

### ObtenerDocumentoPortal

**Fuente:** [app/Interactors/Clientes/ObtenerDocumentoPortal.php](../../app/Interactors/Clientes/ObtenerDocumentoPortal.php)

**Ficha o ámbito operativo:** [CLIENTES-05](../clientes/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function factura(Factura $factura, ?User $user): Response
public function recibo(PagoCuenta $pago, ?User $user): Response
```

**Dependencias de aplicación:** [GenerarReciboPortal](../../app/Actions/Clientes/GenerarReciboPortal.php); [EstadoFactura](../../app/Enums/Facturacion/EstadoFactura.php); [ImprimirFactura](../../app/Interactors/Facturacion/ImprimirFactura.php); [Cuenta](../../app/Repository/Models/Cuentas/Cuenta.php); [PagoCuenta](../../app/Repository/Models/Cuentas/PagoCuenta.php); [Factura](../../app/Repository/Models/Facturacion/Factura.php); [User](../../app/Repository/Models/User.php)

**Permisos literales en este archivo:** `View:Cuenta`

**Controles locales identificados:** Consultar reglas y repositorios enlazados; no se infiere ausencia de controles.

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

### ObtenerDocumentosPortal

**Fuente:** [app/Interactors/Clientes/ObtenerDocumentosPortal.php](../../app/Interactors/Clientes/ObtenerDocumentosPortal.php)

**Ficha o ámbito operativo:** [CLIENTES-05](../clientes/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(User $user): array
```

**Dependencias de aplicación:** [CuentaPortalPresenter](../../app/Presenters/Clientes/CuentaPortalPresenter.php); [PortalPresenter](../../app/Presenters/Clientes/PortalPresenter.php); [User](../../app/Repository/Models/User.php); [TesoreriaRepositorio](../../app/Repository/Persistencia/Tesoreria/TesoreriaRepositorio.php); [DocumentosPortalQuery](../../app/Repository/Queries/Clientes/DocumentosPortalQuery.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** Consultar reglas y repositorios enlazados; no se infiere ausencia de controles.

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

### ObtenerReservasCliente

**Fuente:** [app/Interactors/Clientes/ObtenerReservasCliente.php](../../app/Interactors/Clientes/ObtenerReservasCliente.php)

**Ficha o ámbito operativo:** [CLIENTES-01](../clientes/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(?string $emailOrCode = null): array
```

**Dependencias de aplicación:** [EstadoReserva](../../app/Enums/Reservas/EstadoReserva.php); [Habitacion](../../app/Repository/Models/Habitaciones/Habitacion.php); [Reserva](../../app/Repository/Models/Reservas/Reserva.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** Consultar reglas y repositorios enlazados; no se infiere ausencia de controles.

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** [PagarSaldoPortalStripeTest](../../tests/Feature/Facturacion/PagarSaldoPortalStripeTest.php); [FlujosPortalTest](../../tests/Feature/Portal/FlujosPortalTest.php)

### RegistrarValoracionEstancia

**Fuente:** [app/Interactors/Clientes/RegistrarValoracionEstancia.php](../../app/Interactors/Clientes/RegistrarValoracionEstancia.php)

**Ficha o ámbito operativo:** [CLIENTES-06](../clientes/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(int $reservaId, int $estrellas, ?string $comentario = null, ?User $user = null, ?string $codigo = null): array
```

**Dependencias de aplicación:** [Reserva](../../app/Repository/Models/Reservas/Reserva.php); [ReservaBitacora](../../app/Repository/Models/Reservas/ReservaBitacora.php); [User](../../app/Repository/Models/User.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** Consultar reglas y repositorios enlazados; no se infiere ausencia de controles.

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** [FlujosPortalTest](../../tests/Feature/Portal/FlujosPortalTest.php)

### SolicitarServicioEstancia

**Fuente:** [app/Interactors/Clientes/SolicitarServicioEstancia.php](../../app/Interactors/Clientes/SolicitarServicioEstancia.php)

**Ficha o ámbito operativo:** [CLIENTES-03](../clientes/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(int $reservaId, array $datos, ?User $user = null): array
```

**Dependencias de aplicación:** [EstadoReserva](../../app/Enums/Reservas/EstadoReserva.php); [User](../../app/Repository/Models/User.php); [SolicitudPortalRepositorio](../../app/Repository/Persistencia/Clientes/SolicitudPortalRepositorio.php); [ReservaRepositorioInterface](../../app/Repository/Persistencia/Reservas/ReservaRepositorioInterface.php); [ServicioRepositorioInterface](../../app/Repository/Persistencia/Servicios/ServicioRepositorioInterface.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** transacción DB explícita; bloqueo explícito en este archivo

**Rechazos literales declarados:** «La reserva no existe.»; «Inicia sesión para solicitar servicios.»; «La solicitud no pertenece a esta reserva.»; «La reserva debe estar confirmada o con estancia activa.»; «El servicio no está disponible.»; «La cantidad debe estar entre 1 y 50.»; «La reserva no tiene una moneda configurada.»

**Referencias de pruebas, sin ejecución nueva:** [SolicitarServicioEstanciaTest](../../tests/Feature/Estancias/SolicitarServicioEstanciaTest.php); [FlujosPortalTest](../../tests/Feature/Portal/FlujosPortalTest.php)

## Colaboradores

### CrearNuevoSalario

**Fuente:** [app/Interactors/Colaboradores/CrearNuevoSalario.php](../../app/Interactors/Colaboradores/CrearNuevoSalario.php)

**Ficha o ámbito operativo:** [Colaboradores y datos laborales](../colaboradores/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function execute(int $colaboradorId, array $data): ColaboradorSalario
public function __invoke(int $colaboradorId, array $data): ColaboradorSalario
```

**Dependencias de aplicación:** [EstadoGeneral](../../app/Enums/Shared/EstadoGeneral.php); [ColaboradorSalario](../../app/Repository/Models/Colaboradores/ColaboradorSalario.php); [ColaboradorRepositorioInterface](../../app/Repository/Persistencia/Usuarios/ColaboradorRepositorioInterface.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** transacción DB explícita

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

### GenerarCodigoColaborador

**Fuente:** [app/Interactors/Colaboradores/GenerarCodigoColaborador.php](../../app/Interactors/Colaboradores/GenerarCodigoColaborador.php)

**Ficha o ámbito operativo:** [Colaboradores y datos laborales](../colaboradores/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function execute(): string
```

**Dependencias de aplicación:** [GenerarCorrelativoCodigoAction](../../app/Actions/Shared/GenerarCorrelativoCodigoAction.php); [Colaborador](../../app/Repository/Models/Colaboradores/Colaborador.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** Consultar reglas y repositorios enlazados; no se infiere ausencia de controles.

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

## Compras

### ActualizarEstadosCotizacionesSolicitud

**Fuente:** [app/Interactors/Compras/Cotizaciones/ActualizarEstadosCotizacionesSolicitud.php](../../app/Interactors/Compras/Cotizaciones/ActualizarEstadosCotizacionesSolicitud.php)

**Ficha o ámbito operativo:** [COMPRAS-03](../compras/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(int $solicitudId): void
```

**Dependencias de aplicación:** [EstadoCotizacion](../../app/Enums/Compras/EstadoCotizacion.php); [Solicitud](../../app/Repository/Models/Compras/Solicitud.php); [CotizacionRepositorioInterface](../../app/Repository/Persistencia/Compras/CotizacionRepositorioInterface.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** Consultar reglas y repositorios enlazados; no se infiere ausencia de controles.

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

### AplicarRecomendacionLogistica

**Fuente:** [app/Interactors/Compras/Cotizaciones/AplicarRecomendacionLogistica.php](../../app/Interactors/Compras/Cotizaciones/AplicarRecomendacionLogistica.php)

**Ficha o ámbito operativo:** [COMPRAS-03](../compras/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(Solicitud $solicitud, array $recomendacion): void
```

**Dependencias de aplicación:** [VerificarSolicitudBloqueada](../../app/BusinessLogic/Compras/VerificarSolicitudBloqueada.php); [Solicitud](../../app/Repository/Models/Compras/Solicitud.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** Consultar reglas y repositorios enlazados; no se infiere ausencia de controles.

**Rechazos literales declarados:** «No se puede aplicar la recomendación porque la solicitud tiene órdenes activas.»

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

### ElegirCotizacionGanadora

**Fuente:** [app/Interactors/Compras/Cotizaciones/ElegirCotizacionGanadora.php](../../app/Interactors/Compras/Cotizaciones/ElegirCotizacionGanadora.php)

**Ficha o ámbito operativo:** [COMPRAS-03](../compras/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(int $cotizacionId): void
```

**Dependencias de aplicación:** [CotizacionRepositorioInterface](../../app/Repository/Persistencia/Compras/CotizacionRepositorioInterface.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** transacción DB explícita

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

### ObtenerDatosComparativa

**Fuente:** [app/Interactors/Compras/Cotizaciones/ObtenerDatosComparativa.php](../../app/Interactors/Compras/Cotizaciones/ObtenerDatosComparativa.php)

**Ficha o ámbito operativo:** [COMPRAS-03](../compras/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(int $solicitudId): array
public function buildComparisonData(Solicitud $solicitud): array
```

**Dependencias de aplicación:** [ResolverEstrategiaCompra](../../app/BusinessLogic/Compras/ResolverEstrategiaCompra.php); [Cotizacion](../../app/Repository/Models/Compras/Cotizacion.php); [CotizacionItem](../../app/Repository/Models/Compras/CotizacionItem.php); [Proveedor](../../app/Repository/Models/Compras/Proveedor.php); [Solicitud](../../app/Repository/Models/Compras/Solicitud.php); [SolicitudItem](../../app/Repository/Models/Compras/SolicitudItem.php); [ObtenerCotizacionesParaComparativa](../../app/Repository/Queries/Compras/Cotizaciones/ObtenerCotizacionesParaComparativa.php); [ObtenerNombrePersona](../../app/Repository/Queries/Shared/ObtenerNombrePersona.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** Consultar reglas y repositorios enlazados; no se infiere ausencia de controles.

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

### RechazarCotizacion

**Fuente:** [app/Interactors/Compras/Cotizaciones/RechazarCotizacion.php](../../app/Interactors/Compras/Cotizaciones/RechazarCotizacion.php)

**Ficha o ámbito operativo:** [COMPRAS-03](../compras/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(Cotizacion $cotizacion, string $motivo): void
```

**Dependencias de aplicación:** [VerificarSolicitudBloqueada](../../app/BusinessLogic/Compras/VerificarSolicitudBloqueada.php); [EstadoCotizacion](../../app/Enums/Compras/EstadoCotizacion.php); [Cotizacion](../../app/Repository/Models/Compras/Cotizacion.php); [CotizacionRepositorioInterface](../../app/Repository/Persistencia/Compras/CotizacionRepositorioInterface.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** Consultar reglas y repositorios enlazados; no se infiere ausencia de controles.

**Rechazos literales declarados:** «Solo se pueden rechazar cotizaciones activas.»; «No se puede rechazar la cotización porque la solicitud tiene órdenes activas.»

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

### SeleccionarItemGanador

**Fuente:** [app/Interactors/Compras/Cotizaciones/SeleccionarItemGanador.php](../../app/Interactors/Compras/Cotizaciones/SeleccionarItemGanador.php)

**Ficha o ámbito operativo:** [COMPRAS-03](../compras/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(int $cotizacionId, int $productoId): void
```

**Dependencias de aplicación:** [CotizacionRepositorioInterface](../../app/Repository/Persistencia/Compras/CotizacionRepositorioInterface.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** transacción DB explícita

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

### DevolverMercanciaProveedor

**Fuente:** [app/Interactors/Compras/Devoluciones/DevolverMercanciaProveedor.php](../../app/Interactors/Compras/Devoluciones/DevolverMercanciaProveedor.php)

**Ficha o ámbito operativo:** [COMPRAS-06](../compras/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(DevolucionCompra $devolucion, int $usuarioId): void
```

**Dependencias de aplicación:** [EstadoDevolucion](../../app/Enums/Compras/EstadoDevolucion.php); [DevolucionConfirmada](../../app/Events/Compras/DevolucionConfirmada.php); [DevolucionCompra](../../app/Repository/Models/Compras/DevolucionCompra.php); [DevolucionRepositorioInterface](../../app/Repository/Persistencia/Compras/DevolucionRepositorioInterface.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** despacho de eventos/trabajos: DevolucionConfirmada

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

### GenerarCodigoDevolucion

**Fuente:** [app/Interactors/Compras/Devoluciones/GenerarCodigoDevolucion.php](../../app/Interactors/Compras/Devoluciones/GenerarCodigoDevolucion.php)

**Ficha o ámbito operativo:** [COMPRAS-06](../compras/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(): string
```

**Dependencias de aplicación:** [GenerarCorrelativoCodigoAction](../../app/Actions/Shared/GenerarCorrelativoCodigoAction.php); [DevolucionCompra](../../app/Repository/Models/Compras/DevolucionCompra.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** Consultar reglas y repositorios enlazados; no se infiere ausencia de controles.

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

### ActualizarEstadoOrdenCompra

**Fuente:** [app/Interactors/Compras/OrdenesCompra/ActualizarEstadoOrdenCompra.php](../../app/Interactors/Compras/OrdenesCompra/ActualizarEstadoOrdenCompra.php)

**Ficha o ámbito operativo:** [COMPRAS-06](../compras/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(OrdenCompra $orden): void
```

**Dependencias de aplicación:** [EstadoOrdenCompra](../../app/Enums/Compras/EstadoOrdenCompra.php); [OrdenCompra](../../app/Repository/Models/Compras/OrdenCompra.php); [OrdenCompraRepositorioInterface](../../app/Repository/Persistencia/Compras/OrdenCompraRepositorioInterface.php); [VerificarEstadoOrdenCompra](../../app/Repository/Queries/Compras/OrdenesCompra/VerificarEstadoOrdenCompra.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** Consultar reglas y repositorios enlazados; no se infiere ausencia de controles.

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

### CancelarOrdenCompra

**Fuente:** [app/Interactors/Compras/OrdenesCompra/CancelarOrdenCompra.php](../../app/Interactors/Compras/OrdenesCompra/CancelarOrdenCompra.php)

**Ficha o ámbito operativo:** [COMPRAS-06](../compras/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(OrdenCompra $orden): void
```

**Dependencias de aplicación:** [ValidarCancelacionOrden](../../app/BusinessLogic/Compras/ValidarCancelacionOrden.php); [EstadoOrdenCompra](../../app/Enums/Compras/EstadoOrdenCompra.php); [OrdenCancelada](../../app/Events/Compras/OrdenCancelada.php); [OrdenCompra](../../app/Repository/Models/Compras/OrdenCompra.php); [OrdenCompraRepositorioInterface](../../app/Repository/Persistencia/Compras/OrdenCompraRepositorioInterface.php); [VerificarRecepcionesOrden](../../app/Repository/Queries/Compras/Recepciones/VerificarRecepcionesOrden.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** despacho de eventos/trabajos: OrdenCancelada

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

### EmitirOrdenCompra

**Fuente:** [app/Interactors/Compras/OrdenesCompra/EmitirOrdenCompra.php](../../app/Interactors/Compras/OrdenesCompra/EmitirOrdenCompra.php)

**Ficha o ámbito operativo:** [COMPRAS-04](../compras/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(OrdenCompra $orden): void
```

**Dependencias de aplicación:** [EstadoOrdenCompra](../../app/Enums/Compras/EstadoOrdenCompra.php); [OrdenEmitida](../../app/Events/Compras/OrdenEmitida.php); [OrdenCompra](../../app/Repository/Models/Compras/OrdenCompra.php); [OrdenCompraRepositorioInterface](../../app/Repository/Persistencia/Compras/OrdenCompraRepositorioInterface.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** despacho de eventos/trabajos: OrdenEmitida

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

### FinalizarOrdenCompra

**Fuente:** [app/Interactors/Compras/OrdenesCompra/FinalizarOrdenCompra.php](../../app/Interactors/Compras/OrdenesCompra/FinalizarOrdenCompra.php)

**Ficha o ámbito operativo:** [COMPRAS-06](../compras/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(OrdenCompra $orden): void
```

**Dependencias de aplicación:** [EstadoOrdenCompra](../../app/Enums/Compras/EstadoOrdenCompra.php); [OrdenCompra](../../app/Repository/Models/Compras/OrdenCompra.php); [OrdenCompraRepositorioInterface](../../app/Repository/Persistencia/Compras/OrdenCompraRepositorioInterface.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** Consultar reglas y repositorios enlazados; no se infiere ausencia de controles.

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

### GenerarCodigoOrdenCompra

**Fuente:** [app/Interactors/Compras/OrdenesCompra/GenerarCodigoOrdenCompra.php](../../app/Interactors/Compras/OrdenesCompra/GenerarCodigoOrdenCompra.php)

**Ficha o ámbito operativo:** [COMPRAS-04](../compras/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(): string
```

**Dependencias de aplicación:** [OrdenCompraRepositorioInterface](../../app/Repository/Persistencia/Compras/OrdenCompraRepositorioInterface.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** transacción DB explícita

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

### GenerarOrdenDesdeCotizacion

**Fuente:** [app/Interactors/Compras/OrdenesCompra/GenerarOrdenDesdeCotizacion.php](../../app/Interactors/Compras/OrdenesCompra/GenerarOrdenDesdeCotizacion.php)

**Ficha o ámbito operativo:** [COMPRAS-04](../compras/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function execute(int $cotizacionId): OrdenCompra
public function ejecutar(int $cotizacionId): OrdenCompra
```

**Dependencias de aplicación:** [CalcularTotalesOrden](../../app/BusinessLogic/Compras/CalcularTotalesOrden.php); [EstadoSolicitud](../../app/Enums/Compras/EstadoSolicitud.php); [OrdenCreada](../../app/Events/Compras/OrdenCreada.php); [SolicitudAprobada](../../app/Events/Compras/SolicitudAprobada.php); [CotizacionItem](../../app/Repository/Models/Compras/CotizacionItem.php); [OrdenCompra](../../app/Repository/Models/Compras/OrdenCompra.php); [CotizacionRepositorioInterface](../../app/Repository/Persistencia/Compras/CotizacionRepositorioInterface.php); [OrdenCompraRepositorioInterface](../../app/Repository/Persistencia/Compras/OrdenCompraRepositorioInterface.php); [SolicitudRepositorioInterface](../../app/Repository/Persistencia/Compras/SolicitudRepositorioInterface.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** despacho de eventos/trabajos: OrdenCreada, SolicitudAprobada

**Rechazos literales declarados:** «Debe seleccionar al menos un ítem para generar la orden.»

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

### GenerarOrdenesDesdeComparativa

**Fuente:** [app/Interactors/Compras/OrdenesCompra/GenerarOrdenesDesdeComparativa.php](../../app/Interactors/Compras/OrdenesCompra/GenerarOrdenesDesdeComparativa.php)

**Ficha o ámbito operativo:** [COMPRAS-04](../compras/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(int $solicitudId): int
```

**Dependencias de aplicación:** [CalcularTotalesOrden](../../app/BusinessLogic/Compras/CalcularTotalesOrden.php); [SolicitudAprobada](../../app/Events/Compras/SolicitudAprobada.php); [Cotizacion](../../app/Repository/Models/Compras/Cotizacion.php); [CotizacionItem](../../app/Repository/Models/Compras/CotizacionItem.php); [OrdenCompra](../../app/Repository/Models/Compras/OrdenCompra.php); [Solicitud](../../app/Repository/Models/Compras/Solicitud.php); [CotizacionRepositorioInterface](../../app/Repository/Persistencia/Compras/CotizacionRepositorioInterface.php); [OrdenCompraRepositorioInterface](../../app/Repository/Persistencia/Compras/OrdenCompraRepositorioInterface.php); [SolicitudRepositorioInterface](../../app/Repository/Persistencia/Compras/SolicitudRepositorioInterface.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** despacho de eventos/trabajos: SolicitudAprobada

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

### ActualizarProveedor

**Fuente:** [app/Interactors/Compras/Proveedores/ActualizarProveedor.php](../../app/Interactors/Compras/Proveedores/ActualizarProveedor.php)

**Ficha o ámbito operativo:** [COMPRAS-01](../compras/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function execute(Proveedor $proveedor, array $datos): Proveedor
public function ejecutar(Proveedor $proveedor, array $datos): Proveedor
```

**Dependencias de aplicación:** [Proveedor](../../app/Repository/Models/Compras/Proveedor.php); [ProveedorRepositorioInterface](../../app/Repository/Persistencia/Compras/ProveedorRepositorioInterface.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** Consultar reglas y repositorios enlazados; no se infiere ausencia de controles.

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

### CrearProveedor

**Fuente:** [app/Interactors/Compras/Proveedores/CrearProveedor.php](../../app/Interactors/Compras/Proveedores/CrearProveedor.php)

**Ficha o ámbito operativo:** [COMPRAS-01](../compras/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(array $datos): Proveedor
```

**Dependencias de aplicación:** [Proveedor](../../app/Repository/Models/Compras/Proveedor.php); [ProveedorRepositorioInterface](../../app/Repository/Persistencia/Compras/ProveedorRepositorioInterface.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** Consultar reglas y repositorios enlazados; no se infiere ausencia de controles.

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

### GenerarCodigoProveedor

**Fuente:** [app/Interactors/Compras/Proveedores/GenerarCodigoProveedor.php](../../app/Interactors/Compras/Proveedores/GenerarCodigoProveedor.php)

**Ficha o ámbito operativo:** [COMPRAS-01](../compras/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(): string
```

**Dependencias de aplicación:** [GenerarCorrelativoCodigoAction](../../app/Actions/Shared/GenerarCorrelativoCodigoAction.php); [Proveedor](../../app/Repository/Models/Compras/Proveedor.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** Consultar reglas y repositorios enlazados; no se infiere ausencia de controles.

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

### CalcularYPrepararRecepcion

**Fuente:** [app/Interactors/Compras/Recepciones/CalcularYPrepararRecepcion.php](../../app/Interactors/Compras/Recepciones/CalcularYPrepararRecepcion.php)

**Ficha o ámbito operativo:** [COMPRAS-05](../compras/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(array $data): array
```

**Dependencias de aplicación:** [EstadoRecepcion](../../app/Enums/Compras/EstadoRecepcion.php); [RecepcionRepositorioInterface](../../app/Repository/Persistencia/Compras/RecepcionRepositorioInterface.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** Consultar reglas y repositorios enlazados; no se infiere ausencia de controles.

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

### GenerarCodigoRecepcion

**Fuente:** [app/Interactors/Compras/Recepciones/GenerarCodigoRecepcion.php](../../app/Interactors/Compras/Recepciones/GenerarCodigoRecepcion.php)

**Ficha o ámbito operativo:** [COMPRAS-05](../compras/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(): string
```

**Dependencias de aplicación:** [RecepcionRepositorioInterface](../../app/Repository/Persistencia/Compras/RecepcionRepositorioInterface.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** transacción DB explícita

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

### GestionarTransicionRecepcion

**Fuente:** [app/Interactors/Compras/Recepciones/GestionarTransicionRecepcion.php](../../app/Interactors/Compras/Recepciones/GestionarTransicionRecepcion.php)

**Ficha o ámbito operativo:** [COMPRAS-05](../compras/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(RecepcionCompra $recepcion, EstadoRecepcion $nuevoEstado): RecepcionCompra
```

**Dependencias de aplicación:** [ValidarTransicionRecepcion](../../app/BusinessLogic/Compras/ValidarTransicionRecepcion.php); [EstadoRecepcion](../../app/Enums/Compras/EstadoRecepcion.php); [RecepcionCompletada](../../app/Events/Compras/RecepcionCompletada.php); [RecepcionConDiscrepancia](../../app/Events/Compras/RecepcionConDiscrepancia.php); [RecepcionRechazada](../../app/Events/Compras/RecepcionRechazada.php); [RecepcionCompra](../../app/Repository/Models/Compras/RecepcionCompra.php); [RecepcionRepositorioInterface](../../app/Repository/Persistencia/Compras/RecepcionRepositorioInterface.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** despacho de eventos/trabajos: RecepcionCompletada, RecepcionConDiscrepancia, RecepcionRechazada

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

### GenerarReporteCompra

**Fuente:** [app/Interactors/Compras/Reportes/GenerarReporteCompra.php](../../app/Interactors/Compras/Reportes/GenerarReporteCompra.php)

**Ficha o ámbito operativo:** [Compras y proveedores](../compras/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(string $reportName, array $params = []): PDF
public function execute(string $reportName, array $params = []): PDF
```

**Dependencias de aplicación:** [GenerarReporteAnalisisPrecioPdfAction](../../app/Actions/Compras/Analisis/GenerarReporteAnalisisPrecioPdfAction.php); [GenerarReporteResumenDepartamentosPdfAction](../../app/Actions/Compras/Analisis/GenerarReporteResumenDepartamentosPdfAction.php); [GenerarReporteRotacionPdfAction](../../app/Actions/Compras/Analisis/GenerarReporteRotacionPdfAction.php); [GenerarReporteTiemposEntregaPdfAction](../../app/Actions/Compras/Analisis/GenerarReporteTiemposEntregaPdfAction.php); [GenerarReporteTrazabilidadCompletaPdfAction](../../app/Actions/Compras/Analisis/GenerarReporteTrazabilidadCompletaPdfAction.php); [GenerarReporteValorizacionPdfAction](../../app/Actions/Compras/Analisis/GenerarReporteValorizacionPdfAction.php); [GenerarReporteComparativaPdfAction](../../app/Actions/Compras/Cotizaciones/GenerarReporteComparativaPdfAction.php); [GenerarReporteCotizacionPdfAction](../../app/Actions/Compras/Cotizaciones/GenerarReporteCotizacionPdfAction.php); [GenerarReporteDevolucionesPdfAction](../../app/Actions/Compras/Devoluciones/GenerarReporteDevolucionesPdfAction.php); [GenerarReporteDevolucionPdfAction](../../app/Actions/Compras/Devoluciones/GenerarReporteDevolucionPdfAction.php); [GenerarReporteOrdenCompraPdfAction](../../app/Actions/Compras/OrdenesCompra/GenerarReporteOrdenCompraPdfAction.php); [GenerarReporteSeguimientoOcPdfAction](../../app/Actions/Compras/OrdenesCompra/GenerarReporteSeguimientoOcPdfAction.php); [GenerarReporteRankingProveedoresPdfAction](../../app/Actions/Compras/Proveedores/GenerarReporteRankingProveedoresPdfAction.php); [GenerarReporteRecepcionesPorProveedorPdfAction](../../app/Actions/Compras/Recepciones/GenerarReporteRecepcionesPorProveedorPdfAction.php); [GenerarReporteRecepcionPdfAction](../../app/Actions/Compras/Recepciones/GenerarReporteRecepcionPdfAction.php); [GenerarReporteSolicitudesEstadoPdfAction](../../app/Actions/Compras/Solicitudes/GenerarReporteSolicitudesEstadoPdfAction.php); [GenerarReporteSolicitudPdfAction](../../app/Actions/Compras/Solicitudes/GenerarReporteSolicitudPdfAction.php); [Cotizacion](../../app/Repository/Models/Compras/Cotizacion.php); [DevolucionCompra](../../app/Repository/Models/Compras/DevolucionCompra.php); [OrdenCompra](../../app/Repository/Models/Compras/OrdenCompra.php); [RecepcionCompra](../../app/Repository/Models/Compras/RecepcionCompra.php); [Solicitud](../../app/Repository/Models/Compras/Solicitud.php); [ObtenerAnalisisPrecioHistoricoQuery](../../app/Repository/Queries/Compras/Reportes/ObtenerAnalisisPrecioHistoricoQuery.php); [ObtenerDevolucionesPorProveedorQuery](../../app/Repository/Queries/Compras/Reportes/ObtenerDevolucionesPorProveedorQuery.php); [ObtenerRankingProveedoresQuery](../../app/Repository/Queries/Compras/Reportes/ObtenerRankingProveedoresQuery.php); [ObtenerRecepcionesPorProveedorQuery](../../app/Repository/Queries/Compras/Reportes/ObtenerRecepcionesPorProveedorQuery.php); [ObtenerRotacionComprasQuery](../../app/Repository/Queries/Compras/Reportes/ObtenerRotacionComprasQuery.php); [ObtenerSeguimientoOrdenesCompraQuery](../../app/Repository/Queries/Compras/Reportes/ObtenerSeguimientoOrdenesCompraQuery.php); [ObtenerSolicitudesPorEstadoQuery](../../app/Repository/Queries/Compras/Reportes/ObtenerSolicitudesPorEstadoQuery.php); [ObtenerTiemposEntregaQuery](../../app/Repository/Queries/Compras/Reportes/ObtenerTiemposEntregaQuery.php); [ObtenerTrazabilidadCompletaQuery](../../app/Repository/Queries/Compras/Reportes/ObtenerTrazabilidadCompletaQuery.php); [ObtenerValorizacionPorCategoriaQuery](../../app/Repository/Queries/Compras/Reportes/ObtenerValorizacionPorCategoriaQuery.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** Consultar reglas y repositorios enlazados; no se infiere ausencia de controles.

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** [ReportesDocumentosTest](../../tests/Feature/Reportes/ReportesDocumentosTest.php)

### AprobarSolicitud

**Fuente:** [app/Interactors/Compras/Solicitudes/AprobarSolicitud.php](../../app/Interactors/Compras/Solicitudes/AprobarSolicitud.php)

**Ficha o ámbito operativo:** [COMPRAS-01](../compras/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(Solicitud $solicitud, array $itemsAprobados = []): void
```

**Dependencias de aplicación:** [EstadoSolicitud](../../app/Enums/Compras/EstadoSolicitud.php); [SolicitudAprobada](../../app/Events/Compras/SolicitudAprobada.php); [Solicitud](../../app/Repository/Models/Compras/Solicitud.php); [SolicitudRepositorioInterface](../../app/Repository/Persistencia/Compras/SolicitudRepositorioInterface.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** transacción DB explícita; despacho de eventos/trabajos: SolicitudAprobada

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

### CancelarSolicitud

**Fuente:** [app/Interactors/Compras/Solicitudes/CancelarSolicitud.php](../../app/Interactors/Compras/Solicitudes/CancelarSolicitud.php)

**Ficha o ámbito operativo:** [COMPRAS-01](../compras/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(
        Solicitud $solicitud,
        array $itemsCancelacion = [],
        string $notaCompras = 'Cancelado desde listado de solicitudes'
    ): void
```

**Dependencias de aplicación:** [SolicitudCancelada](../../app/Events/Compras/SolicitudCancelada.php); [Solicitud](../../app/Repository/Models/Compras/Solicitud.php); [SolicitudRepositorioInterface](../../app/Repository/Persistencia/Compras/SolicitudRepositorioInterface.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** despacho de eventos/trabajos: SolicitudCancelada

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

### CrearSolicitudConItems

**Fuente:** [app/Interactors/Compras/Solicitudes/CrearSolicitudConItems.php](../../app/Interactors/Compras/Solicitudes/CrearSolicitudConItems.php)

**Ficha o ámbito operativo:** [COMPRAS-01](../compras/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(array $datos, array $items): Solicitud
```

**Dependencias de aplicación:** [Solicitud](../../app/Repository/Models/Compras/Solicitud.php); [SolicitudRepositorioInterface](../../app/Repository/Persistencia/Compras/SolicitudRepositorioInterface.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** Consultar reglas y repositorios enlazados; no se infiere ausencia de controles.

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

### EliminarSolicitud

**Fuente:** [app/Interactors/Compras/Solicitudes/EliminarSolicitud.php](../../app/Interactors/Compras/Solicitudes/EliminarSolicitud.php)

**Ficha o ámbito operativo:** [COMPRAS-02](../compras/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(Solicitud $solicitud): void
```

**Dependencias de aplicación:** [Solicitud](../../app/Repository/Models/Compras/Solicitud.php); [SolicitudRepositorioInterface](../../app/Repository/Persistencia/Compras/SolicitudRepositorioInterface.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** Consultar reglas y repositorios enlazados; no se infiere ausencia de controles.

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

### EliminarSolicitudPermanente

**Fuente:** [app/Interactors/Compras/Solicitudes/EliminarSolicitudPermanente.php](../../app/Interactors/Compras/Solicitudes/EliminarSolicitudPermanente.php)

**Ficha o ámbito operativo:** [COMPRAS-02](../compras/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(Solicitud $solicitud): void
```

**Dependencias de aplicación:** [Solicitud](../../app/Repository/Models/Compras/Solicitud.php); [SolicitudRepositorioInterface](../../app/Repository/Persistencia/Compras/SolicitudRepositorioInterface.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** Consultar reglas y repositorios enlazados; no se infiere ausencia de controles.

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

### GenerarCodigoSolicitud

**Fuente:** [app/Interactors/Compras/Solicitudes/GenerarCodigoSolicitud.php](../../app/Interactors/Compras/Solicitudes/GenerarCodigoSolicitud.php)

**Ficha o ámbito operativo:** [COMPRAS-01](../compras/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(int $departamentoId): string
```

**Dependencias de aplicación:** [SolicitudRepositorioInterface](../../app/Repository/Persistencia/Compras/SolicitudRepositorioInterface.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** Consultar reglas y repositorios enlazados; no se infiere ausencia de controles.

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

### RechazarSolicitud

**Fuente:** [app/Interactors/Compras/Solicitudes/RechazarSolicitud.php](../../app/Interactors/Compras/Solicitudes/RechazarSolicitud.php)

**Ficha o ámbito operativo:** [COMPRAS-01](../compras/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(Solicitud $solicitud): void
```

**Dependencias de aplicación:** [EstadoSolicitud](../../app/Enums/Compras/EstadoSolicitud.php); [SolicitudRechazada](../../app/Events/Compras/SolicitudRechazada.php); [Solicitud](../../app/Repository/Models/Compras/Solicitud.php); [SolicitudRepositorioInterface](../../app/Repository/Persistencia/Compras/SolicitudRepositorioInterface.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** despacho de eventos/trabajos: SolicitudRechazada

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

### RestaurarSolicitud

**Fuente:** [app/Interactors/Compras/Solicitudes/RestaurarSolicitud.php](../../app/Interactors/Compras/Solicitudes/RestaurarSolicitud.php)

**Ficha o ámbito operativo:** [COMPRAS-02](../compras/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(Solicitud $solicitud): void
```

**Dependencias de aplicación:** [Solicitud](../../app/Repository/Models/Compras/Solicitud.php); [SolicitudRepositorioInterface](../../app/Repository/Persistencia/Compras/SolicitudRepositorioInterface.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** Consultar reglas y repositorios enlazados; no se infiere ausencia de controles.

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

## Cuentas

### AplicarBeneficioClienteCuenta

**Fuente:** [app/Interactors/Cuentas/Beneficios/AplicarBeneficioClienteCuenta.php](../../app/Interactors/Cuentas/Beneficios/AplicarBeneficioClienteCuenta.php)

**Ficha o ámbito operativo:** [CUENTAS-02](../cuentas/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function aplicar(Cuenta $cuenta, ?int $usuarioId = null): ?CuentaCargo
public function registrarUso(Cuenta $cuenta, ?Venta $venta = null): ?PromocionBeneficioUso
```

**Dependencias de aplicación:** [BaseCalculo](../../app/Enums/Cuentas/BaseCalculo.php); [ModoCargo](../../app/Enums/Cuentas/ModoCargo.php); [TipoCargo](../../app/Enums/Cuentas/TipoCargo.php); [EstadoUsoBeneficioCliente](../../app/Enums/Promociones/EstadoUsoBeneficioCliente.php); [TipoBeneficioCliente](../../app/Enums/Promociones/TipoBeneficioCliente.php); [EstadoGeneral](../../app/Enums/Shared/EstadoGeneral.php); [RecalcularCuenta](../../app/Interactors/Cuentas/Gestion/RecalcularCuenta.php); [Cuenta](../../app/Repository/Models/Cuentas/Cuenta.php); [CuentaCargo](../../app/Repository/Models/Cuentas/CuentaCargo.php); [Venta](../../app/Repository/Models/Cuentas/Venta.php); [PromocionBeneficio](../../app/Repository/Models/Promociones/PromocionBeneficio.php); [PromocionBeneficioUso](../../app/Repository/Models/Promociones/PromocionBeneficioUso.php); [CuentaRepositorioInterface](../../app/Repository/Persistencia/Cuentas/CuentaRepositorioInterface.php); [PromocionRepositorioInterface](../../app/Repository/Persistencia/Promociones/PromocionRepositorioInterface.php); [RegistrarUsoBeneficioCliente](../../app/Repository/Persistencia/Promociones/RegistrarUsoBeneficioCliente.php); [ResolverClienteDeCuentaQuery](../../app/Repository/Queries/Cuentas/ResolverClienteDeCuentaQuery.php); [ObtenerBeneficiosClienteElegiblesQuery](../../app/Repository/Queries/Promociones/ObtenerBeneficiosClienteElegiblesQuery.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** Consultar reglas y repositorios enlazados; no se infiere ausencia de controles.

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

### AnularPagoCuenta

**Fuente:** [app/Interactors/Cuentas/Cobros/AnularPagoCuenta.php](../../app/Interactors/Cuentas/Cobros/AnularPagoCuenta.php)

**Ficha o ámbito operativo:** [CUENTAS-06](../cuentas/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(PagoCuenta $pago, string $motivo, ?int $usuarioId = null): Cuenta
```

**Dependencias de aplicación:** [EstadoPago](../../app/Enums/Cuentas/EstadoPago.php); [RecalcularCuenta](../../app/Interactors/Cuentas/Gestion/RecalcularCuenta.php); [Cuenta](../../app/Repository/Models/Cuentas/Cuenta.php); [PagoCuenta](../../app/Repository/Models/Cuentas/PagoCuenta.php); [CuentaRepositorioInterface](../../app/Repository/Persistencia/Cuentas/CuentaRepositorioInterface.php); [CajaRepositorio](../../app/Repository/Persistencia/Tesoreria/CajaRepositorio.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** transacción DB explícita

**Rechazos literales declarados:** «Este pago tiene movimientos de caja. Requiere una devolución autorizada vinculada al efectivo entregado.»; «El pago ya se encuentra anulado.»; «Debe ingresar un motivo para anular el pago.»

**Referencias de pruebas, sin ejecución nueva:** [AnularPagoCuentaTest](../../tests/Feature/Cuentas/AnularPagoCuentaTest.php)

### AplicarPropinaCuenta

**Fuente:** [app/Interactors/Cuentas/Cobros/AplicarPropinaCuenta.php](../../app/Interactors/Cuentas/Cobros/AplicarPropinaCuenta.php)

**Ficha o ámbito operativo:** [CUENTAS-02](../cuentas/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(
        Cuenta $cuenta,
        float $porcentajeOMonto,
        bool $esPorcentaje = true,
        ?int $usuarioId = null,
    ): Cuenta
```

**Dependencias de aplicación:** [BaseCalculo](../../app/Enums/Cuentas/BaseCalculo.php); [ModoCargo](../../app/Enums/Cuentas/ModoCargo.php); [TipoCargo](../../app/Enums/Cuentas/TipoCargo.php); [EstadoGeneral](../../app/Enums/Shared/EstadoGeneral.php); [RecalcularCuenta](../../app/Interactors/Cuentas/Gestion/RecalcularCuenta.php); [Cuenta](../../app/Repository/Models/Cuentas/Cuenta.php); [CuentaRepositorioInterface](../../app/Repository/Persistencia/Cuentas/CuentaRepositorioInterface.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** transacción DB explícita

**Rechazos literales declarados:** «Sólo se puede modificar la propina en una cuenta abierta.»; «El valor de la propina no puede ser negativo.»

**Referencias de pruebas, sin ejecución nueva:** [AplicarPropinaCuentaTest](../../tests/Feature/Cuentas/AplicarPropinaCuentaTest.php)

### CobrarCuenta

**Fuente:** [app/Interactors/Cuentas/Cobros/CobrarCuenta.php](../../app/Interactors/Cuentas/Cobros/CobrarCuenta.php)

**Ficha o ámbito operativo:** [CUENTAS-04](../cuentas/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(Cuenta $cuenta, ?int $usuarioId, array $data): array
```

**Dependencias de aplicación:** [CalcularVuelto](../../app/BusinessLogic/Cuentas/CalcularVuelto.php); [ConvertirMoneda](../../app/BusinessLogic/Monedas/ConvertirMoneda.php); [MetodoPago](../../app/Enums/Cuentas/MetodoPago.php); [FinalizarPedidosServidosCuenta](../../app/Interactors/Restaurante/Pedidos/FinalizarPedidosServidosCuenta.php); [Cuenta](../../app/Repository/Models/Cuentas/Cuenta.php); [Venta](../../app/Repository/Models/Cuentas/Venta.php); [ObtenerMonedaPorIdQuery](../../app/Repository/Queries/Monedas/ObtenerMonedaPorIdQuery.php); [ObtenerTasaCambioQuery](../../app/Repository/Queries/Monedas/ObtenerTasaCambioQuery.php); [MonedaHelper](../../app/Support/Barcode/Support/MonedaHelper.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** transacción DB explícita

**Rechazos literales declarados:** «Registre el importe exacto en efectivo para un abono parcial. Para liquidar, el recibido debe cubrir el saldo.»; «El vuelto de caja debe entregarse en la moneda del folio.»

**Referencias de pruebas, sin ejecución nueva:** [FlujoPublicoRestauranteTest](../../tests/Feature/Restaurante/FlujoPublicoRestauranteTest.php)

### ProcesarCobroCuenta

**Fuente:** [app/Interactors/Cuentas/Cobros/ProcesarCobroCuenta.php](../../app/Interactors/Cuentas/Cobros/ProcesarCobroCuenta.php)

**Ficha o ámbito operativo:** [CUENTAS-04](../cuentas/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(Cuenta $cuenta, ?int $usuarioId, array $data): array
```

**Dependencias de aplicación:** [ValidarPagoCobroCuenta](../../app/BusinessLogic/Cuentas/ValidarPagoCobroCuenta.php); [ConvertirMoneda](../../app/BusinessLogic/Monedas/ConvertirMoneda.php); [MetodoPago](../../app/Enums/Cuentas/MetodoPago.php); [AplicarBeneficioClienteCuenta](../../app/Interactors/Cuentas/Beneficios/AplicarBeneficioClienteCuenta.php); [CerrarCuentaYGenerarVenta](../../app/Interactors/Cuentas/Gestion/CerrarCuentaYGenerarVenta.php); [RegistrarClienteRapido](../../app/Interactors/Restaurante/Pedidos/RegistrarClienteRapido.php); [Cuenta](../../app/Repository/Models/Cuentas/Cuenta.php); [Venta](../../app/Repository/Models/Cuentas/Venta.php); [CuentaRepositorioInterface](../../app/Repository/Persistencia/Cuentas/CuentaRepositorioInterface.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** transacción DB explícita; bloqueo explícito en este archivo

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** [ProcesarCobroCuentaTest](../../tests/Feature/Cuentas/ProcesarCobroCuentaTest.php); [IntegridadFiscalTest](../../tests/Feature/Facturacion/IntegridadFiscalTest.php); [RealizarCheckOutHabitacionTest](../../tests/Feature/Reservas/RealizarCheckOutHabitacionTest.php)

### ReembolsarPagoCuenta

**Fuente:** [app/Interactors/Cuentas/Cobros/ReembolsarPagoCuenta.php](../../app/Interactors/Cuentas/Cobros/ReembolsarPagoCuenta.php)

**Ficha o ámbito operativo:** [CUENTAS-06](../cuentas/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(
        Cuenta $cuenta,
        float $montoReembolso,
        string $motivo,
        ?int $usuarioId = null,
        ?array $pagoCuentaIds = null,
    ): Cuenta
```

**Dependencias de aplicación:** [EstadoPago](../../app/Enums/Cuentas/EstadoPago.php); [RecalcularCuenta](../../app/Interactors/Cuentas/Gestion/RecalcularCuenta.php); [Cuenta](../../app/Repository/Models/Cuentas/Cuenta.php); [PagoCuenta](../../app/Repository/Models/Cuentas/PagoCuenta.php); [CuentaRepositorioInterface](../../app/Repository/Persistencia/Cuentas/CuentaRepositorioInterface.php); [CajaRepositorio](../../app/Repository/Persistencia/Tesoreria/CajaRepositorio.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** Consultar reglas y repositorios enlazados; no se infiere ausencia de controles.

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

### RegistrarPagoCuenta

**Fuente:** [app/Interactors/Cuentas/Cobros/RegistrarPagoCuenta.php](../../app/Interactors/Cuentas/Cobros/RegistrarPagoCuenta.php)

**Ficha o ámbito operativo:** [CUENTAS-04](../cuentas/operacion.md); [CUENTAS-05](../cuentas/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(
        Cuenta $cuenta,
        MetodoPago $metodoPago,
        float $monto,
        float $propina = 0.0,
        EstadoPago $estado = EstadoPago::APLICADO,
        ?string $referenciaTransaccion = null,
        ?string $observaciones = null,
        ?int $monedaId = null,
        ?int $usuarioId = null,
    ): PagoCuenta
```

**Dependencias de aplicación:** [CalcularVuelto](../../app/BusinessLogic/Cuentas/Calculos/CalcularVuelto.php); [EstadoPago](../../app/Enums/Cuentas/EstadoPago.php); [MetodoPago](../../app/Enums/Cuentas/MetodoPago.php); [TipoPagoReserva](../../app/Enums/Reservas/TipoPagoReserva.php); [PagoCuentaRegistrado](../../app/Events/Cuentas/PagoCuentaRegistrado.php); [RecalcularCuenta](../../app/Interactors/Cuentas/Gestion/RecalcularCuenta.php); [GestionarCaja](../../app/Interactors/Tesoreria/GestionarCaja.php); [Cuenta](../../app/Repository/Models/Cuentas/Cuenta.php); [PagoCuenta](../../app/Repository/Models/Cuentas/PagoCuenta.php); [CuentaRepositorioInterface](../../app/Repository/Persistencia/Cuentas/CuentaRepositorioInterface.php); [ReservaRepositorioInterface](../../app/Repository/Persistencia/Reservas/ReservaRepositorioInterface.php); [MonedaHelper](../../app/Support/Barcode/Support/MonedaHelper.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** transacción DB explícita; bloqueo explícito en este archivo; despacho de eventos/trabajos: PagoCuentaRegistrado

**Rechazos literales declarados:** «El monto del pago debe ser mayor a cero.»; «El cobro en efectivo requiere cajero identificado y saldo pendiente.»; «Cobra en la moneda de la cuenta; el cambio entre divisas requiere un desglose específico.»; «Agrega la propina como cargo de la cuenta antes de cobrar en caja.»; «La cuenta necesita una moneda para cobrar en caja.»

**Referencias de pruebas, sin ejecución nueva:** [AnularPagoCuentaTest](../../tests/Feature/Cuentas/AnularPagoCuentaTest.php); [IntegridadFiscalTest](../../tests/Feature/Facturacion/IntegridadFiscalTest.php); [RegistrarPagoCuentaTest](../../tests/Feature/Reservas/RegistrarPagoCuentaTest.php); [FlujoPublicoRestauranteTest](../../tests/Feature/Restaurante/FlujoPublicoRestauranteTest.php); [GestionCajaTest](../../tests/Feature/Tesoreria/GestionCajaTest.php); [OperacionCajeroUnicoTest](../../tests/Feature/Tesoreria/OperacionCajeroUnicoTest.php); [TesoreriaIntegralTest](../../tests/Feature/Tesoreria/TesoreriaIntegralTest.php); [escenarios-integridad-fiscal](../../tests/Support/escenarios-integridad-fiscal.php); [CorreccionesCriticasTest](../../tests/Unit/Seguridad/CorreccionesCriticasTest.php)

### RegistrarPagosMultiplesCuenta

**Fuente:** [app/Interactors/Cuentas/Cobros/RegistrarPagosMultiplesCuenta.php](../../app/Interactors/Cuentas/Cobros/RegistrarPagosMultiplesCuenta.php)

**Ficha o ámbito operativo:** [CUENTAS-05](../cuentas/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(
        Cuenta $cuenta,
        array $pagos,
        ?int $usuarioId = null,
    ): array
```

**Dependencias de aplicación:** [EstadoPago](../../app/Enums/Cuentas/EstadoPago.php); [MetodoPago](../../app/Enums/Cuentas/MetodoPago.php); [Cuenta](../../app/Repository/Models/Cuentas/Cuenta.php); [PagoCuenta](../../app/Repository/Models/Cuentas/PagoCuenta.php); [CuentaRepositorioInterface](../../app/Repository/Persistencia/Cuentas/CuentaRepositorioInterface.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** transacción DB explícita

**Rechazos literales declarados:** «Debe proporcionar al menos un método de pago.»; «El monto de cada pago individual debe ser mayor a cero.»; «Se especificó un método de pago inválido.»

**Referencias de pruebas, sin ejecución nueva:** [RegistrarPagosMultiplesCuentaTest](../../tests/Feature/Cuentas/RegistrarPagosMultiplesCuentaTest.php)

### SolicitarCobroCuenta

**Fuente:** [app/Interactors/Cuentas/Cobros/SolicitarCobroCuenta.php](../../app/Interactors/Cuentas/Cobros/SolicitarCobroCuenta.php)

**Ficha o ámbito operativo:** [CUENTAS-04](../cuentas/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(Cuenta $cuenta, ?int $usuarioId): Cuenta
```

**Dependencias de aplicación:** [EstadoCuenta](../../app/Enums/Cuentas/EstadoCuenta.php); [Cuenta](../../app/Repository/Models/Cuentas/Cuenta.php); [CuentaRepositorioInterface](../../app/Repository/Persistencia/Cuentas/CuentaRepositorioInterface.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** transacción DB explícita; bloqueo explícito en este archivo

**Rechazos literales declarados:** «Solo puede solicitar cobro para una cuenta abierta con saldo y sin estancia activa.»

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

### AbrirCuenta

**Fuente:** [app/Interactors/Cuentas/Gestion/AbrirCuenta.php](../../app/Interactors/Cuentas/Gestion/AbrirCuenta.php)

**Ficha o ámbito operativo:** [CUENTAS-01](../cuentas/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(
        TipoCuenta $tipo,
        ?Cuenta $cuentaExistente = null,
        ?Reserva $reserva = null,
        ?Estancia $estancia = null,
        ?Cliente $cliente = null,
        ?float $limite = null,
        ?int $monedaId = null,
        ?int $usuarioId = null,
    ): Cuenta
```

**Dependencias de aplicación:** [ValidarCuenta](../../app/BusinessLogic/Cuentas/ValidarCuenta.php); [EstadoCuenta](../../app/Enums/Cuentas/EstadoCuenta.php); [TipoCuenta](../../app/Enums/Cuentas/TipoCuenta.php); [CuentaAbierta](../../app/Events/Cuentas/CuentaAbierta.php); [Cliente](../../app/Repository/Models/Clientes/Cliente.php); [Cuenta](../../app/Repository/Models/Cuentas/Cuenta.php); [Estancia](../../app/Repository/Models/Estancias/Estancia.php); [Reserva](../../app/Repository/Models/Reservas/Reserva.php); [CuentaRepositorioInterface](../../app/Repository/Persistencia/Cuentas/CuentaRepositorioInterface.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** transacción DB explícita; despacho de eventos/trabajos: CuentaAbierta

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** [FlujosPortalTest](../../tests/Feature/Portal/FlujosPortalTest.php)

### AnularCuenta

**Fuente:** [app/Interactors/Cuentas/Gestion/AnularCuenta.php](../../app/Interactors/Cuentas/Gestion/AnularCuenta.php)

**Ficha o ámbito operativo:** [CUENTAS-08](../cuentas/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(Cuenta $cuenta, string $motivo, ?int $usuarioId = null): Cuenta
```

**Dependencias de aplicación:** [EstadoCuenta](../../app/Enums/Cuentas/EstadoCuenta.php); [Cuenta](../../app/Repository/Models/Cuentas/Cuenta.php); [CuentaRepositorioInterface](../../app/Repository/Persistencia/Cuentas/CuentaRepositorioInterface.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** Consultar reglas y repositorios enlazados; no se infiere ausencia de controles.

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

### CerrarCuenta

**Fuente:** [app/Interactors/Cuentas/Gestion/CerrarCuenta.php](../../app/Interactors/Cuentas/Gestion/CerrarCuenta.php)

**Ficha o ámbito operativo:** [CUENTAS-07](../cuentas/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(Cuenta $cuenta, ?int $usuarioId = null): Cuenta
```

**Dependencias de aplicación:** [ValidarCuenta](../../app/BusinessLogic/Cuentas/ValidarCuenta.php); [EstadoCuenta](../../app/Enums/Cuentas/EstadoCuenta.php); [CuentaCerrada](../../app/Events/Cuentas/CuentaCerrada.php); [Cuenta](../../app/Repository/Models/Cuentas/Cuenta.php); [CuentaRepositorioInterface](../../app/Repository/Persistencia/Cuentas/CuentaRepositorioInterface.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** transacción DB explícita; despacho de eventos/trabajos: CuentaCerrada

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

### CerrarCuentaYGenerarVenta

**Fuente:** [app/Interactors/Cuentas/Gestion/CerrarCuentaYGenerarVenta.php](../../app/Interactors/Cuentas/Gestion/CerrarCuentaYGenerarVenta.php)

**Ficha o ámbito operativo:** [CUENTAS-07](../cuentas/operacion.md); [VENTAS-02](../ventas/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(Cuenta $cuenta, ?int $usuarioId = null, ?array $datosFiscales = null): Venta
```

**Dependencias de aplicación:** [GenerarNumeroVenta](../../app/Actions/Ventas/GenerarNumeroVenta.php); [ConstruirFotografiaVenta](../../app/BusinessLogic/Ventas/ConstruirFotografiaVenta.php); [EstadoCuenta](../../app/Enums/Cuentas/EstadoCuenta.php); [TipoFactura](../../app/Enums/Facturacion/TipoFactura.php); [EmitirFacturaDesdeVenta](../../app/Interactors/Facturacion/EmitirFacturaDesdeVenta.php); [Cuenta](../../app/Repository/Models/Cuentas/Cuenta.php); [Venta](../../app/Repository/Models/Cuentas/Venta.php); [CuentaRepositorioInterface](../../app/Repository/Persistencia/Cuentas/CuentaRepositorioInterface.php); [VentaRepositorioInterface](../../app/Repository/Persistencia/Ventas/VentaRepositorioInterface.php); [MonedaHelper](../../app/Support/Barcode/Support/MonedaHelper.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** transacción DB explícita; bloqueo explícito en este archivo

**Rechazos literales declarados:** «La cuenta ya fue cerrada o cambió de estado. Consulta su venta existente.»; «Finaliza la estancia desde Check-out antes de cerrar el folio.»

**Referencias de pruebas, sin ejecución nueva:** [IntegridadFiscalTest](../../tests/Feature/Facturacion/IntegridadFiscalTest.php); [escenarios-integridad-fiscal](../../tests/Support/escenarios-integridad-fiscal.php)

### DividirCuenta

**Fuente:** [app/Interactors/Cuentas/Gestion/DividirCuenta.php](../../app/Interactors/Cuentas/Gestion/DividirCuenta.php)

**Ficha o ámbito operativo:** [CUENTAS-03](../cuentas/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(Cuenta $cuenta, int $partes): array
public function ejecutarFraccionado(Cuenta $cuenta, int $partes): array
public function ejecutarPorItems(Cuenta $cuentaOrigen, array $detallesIds, ?int $usuarioId = null): array
```

**Dependencias de aplicación:** [CalcularDivisionEquitativaCuenta](../../app/BusinessLogic/Cuentas/Calculos/CalcularDivisionEquitativaCuenta.php); [Cuenta](../../app/Repository/Models/Cuentas/Cuenta.php); [CuentaDetalle](../../app/Repository/Models/Cuentas/CuentaDetalle.php); [CuentaRepositorioInterface](../../app/Repository/Persistencia/Cuentas/CuentaRepositorioInterface.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** transacción DB explícita

**Rechazos literales declarados:** «Sólo se pueden separar consumos de una cuenta en estado abierta.»; «Debe seleccionar al menos un detalle de consumo para dividir la cuenta.»; «No se encontraron ítems válidos para transferir a la nueva cuenta.»

**Referencias de pruebas, sin ejecución nueva:** [CobroMultiMonedaYSeparacionCuentaTest](../../tests/Feature/Restaurante/CobroMultiMonedaYSeparacionCuentaTest.php)

### RecalcularCuenta

**Fuente:** [app/Interactors/Cuentas/Gestion/RecalcularCuenta.php](../../app/Interactors/Cuentas/Gestion/RecalcularCuenta.php)

**Ficha o ámbito operativo:** [CUENTAS-01](../cuentas/operacion.md); [CUENTAS-02](../cuentas/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(Cuenta $cuenta, ?int $usuarioId = null): Cuenta
```

**Dependencias de aplicación:** [CalcularMontoCargo](../../app/BusinessLogic/Cuentas/CalcularMontoCargo.php); [CalcularTotalesCuenta](../../app/BusinessLogic/Cuentas/Calculos/CalcularTotalesCuenta.php); [TipoCargo](../../app/Enums/Cuentas/TipoCargo.php); [EstadoGeneral](../../app/Enums/Shared/EstadoGeneral.php); [Cuenta](../../app/Repository/Models/Cuentas/Cuenta.php); [CuentaRepositorioInterface](../../app/Repository/Persistencia/Cuentas/CuentaRepositorioInterface.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** Consultar reglas y repositorios enlazados; no se infiere ausencia de controles.

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

### RegistrarDetalleCuenta

**Fuente:** [app/Interactors/Cuentas/Gestion/RegistrarDetalleCuenta.php](../../app/Interactors/Cuentas/Gestion/RegistrarDetalleCuenta.php)

**Ficha o ámbito operativo:** [CUENTAS-01](../cuentas/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(
        Cuenta $cuenta,
        string $concepto,
        float $precioUnitario,
        float $cantidad = 1.0,
        ?Model $origen = null,
        int|string|null $espacioId = null,
        int|string|null $creadorId = null,
        ?string $descripcion = null,
        ?int $tipoDetalle = null,
        ?array $metadatos = null,
    ): CuentaDetalle
```

**Dependencias de aplicación:** [ValidarCuenta](../../app/BusinessLogic/Cuentas/ValidarCuenta.php); [EstadoGeneral](../../app/Enums/Shared/EstadoGeneral.php); [DetalleCuentaRegistrado](../../app/Events/Cuentas/DetalleCuentaRegistrado.php); [Cuenta](../../app/Repository/Models/Cuentas/Cuenta.php); [CuentaDetalle](../../app/Repository/Models/Cuentas/CuentaDetalle.php); [CuentaRepositorioInterface](../../app/Repository/Persistencia/Cuentas/CuentaRepositorioInterface.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** transacción DB explícita; despacho de eventos/trabajos: DetalleCuentaRegistrado

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** [AnularPagoCuentaTest](../../tests/Feature/Cuentas/AnularPagoCuentaTest.php); [AplicarPropinaCuentaTest](../../tests/Feature/Cuentas/AplicarPropinaCuentaTest.php); [ProcesarCobroCuentaTest](../../tests/Feature/Cuentas/ProcesarCobroCuentaTest.php); [RegistrarPagosMultiplesCuentaTest](../../tests/Feature/Cuentas/RegistrarPagosMultiplesCuentaTest.php); [CrearYConfirmarPagoStripeCuentaTest](../../tests/Feature/Facturacion/CrearYConfirmarPagoStripeCuentaTest.php); [RealizarCheckOutHabitacionTest](../../tests/Feature/Reservas/RealizarCheckOutHabitacionTest.php); [RegistrarConsumoCuentaTest](../../tests/Feature/Reservas/RegistrarConsumoCuentaTest.php); [RegistrarPagoCuentaTest](../../tests/Feature/Reservas/RegistrarPagoCuentaTest.php); [GestionCajaTest](../../tests/Feature/Tesoreria/GestionCajaTest.php); [OperacionCajeroUnicoTest](../../tests/Feature/Tesoreria/OperacionCajeroUnicoTest.php); [TesoreriaIntegralTest](../../tests/Feature/Tesoreria/TesoreriaIntegralTest.php); [escenarios-integridad-fiscal](../../tests/Support/escenarios-integridad-fiscal.php)

### TransferirPedidoACuenta

**Fuente:** [app/Interactors/Cuentas/Gestion/TransferirPedidoACuenta.php](../../app/Interactors/Cuentas/Gestion/TransferirPedidoACuenta.php)

**Ficha o ámbito operativo:** [CUENTAS-01](../cuentas/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(Pedido $pedido, Cuenta $cuenta, ?int $usuarioId = null): array
```

**Dependencias de aplicación:** [ValidarCreditoHabitacion](../../app/BusinessLogic/Cuentas/ValidarCreditoHabitacion.php); [CategoriaConsumo](../../app/Enums/Cuentas/CategoriaConsumo.php); [TipoCuenta](../../app/Enums/Cuentas/TipoCuenta.php); [EstadoItemPedido](../../app/Enums/Restaurante/EstadoItemPedido.php); [EstadoGeneral](../../app/Enums/Shared/EstadoGeneral.php); [Cuenta](../../app/Repository/Models/Cuentas/Cuenta.php); [CuentaDetalle](../../app/Repository/Models/Cuentas/CuentaDetalle.php); [Pedido](../../app/Repository/Models/Restaurante/Pedido.php); [CuentaRepositorioInterface](../../app/Repository/Persistencia/Cuentas/CuentaRepositorioInterface.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** transacción DB explícita

**Rechazos literales declarados:** «El cliente del pedido no coincide con el cliente de la cuenta seleccionada.»

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

## Espacios

### GenerarCodigoSubEspacio

**Fuente:** [app/Interactors/Espacios/GenerarCodigoSubEspacio.php](../../app/Interactors/Espacios/GenerarCodigoSubEspacio.php)

**Ficha o ámbito operativo:** [Habitaciones y espacios](../habitaciones/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function execute(TipoEspacio $tipo): string
```

**Dependencias de aplicación:** [TipoEspacio](../../app/Enums/HabitacionesEspacios/TipoEspacio.php); [Espacio](../../app/Repository/Models/Espacios/Espacio.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** transacción DB explícita; bloqueo explícito en este archivo

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

### ObtenerEspacioDetalle

**Fuente:** [app/Interactors/Espacios/ObtenerEspacioDetalle.php](../../app/Interactors/Espacios/ObtenerEspacioDetalle.php)

**Ficha o ámbito operativo:** [HABITACIONES-03](../habitaciones/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(string|int $identificador): array
```

**Dependencias de aplicación:** [EspacioDetallePresenter](../../app/Presenters/Espacios/EspacioDetallePresenter.php); [Espacio](../../app/Repository/Models/Espacios/Espacio.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** Consultar reglas y repositorios enlazados; no se infiere ausencia de controles.

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

### ObtenerEspacios

**Fuente:** [app/Interactors/Espacios/ObtenerEspacios.php](../../app/Interactors/Espacios/ObtenerEspacios.php)

**Ficha o ámbito operativo:** [HABITACIONES-03](../habitaciones/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(?string $categoriaTipo = null): array
public function tiposDisponibles(): array
```

**Dependencias de aplicación:** [TipoEspacio](../../app/Enums/HabitacionesEspacios/TipoEspacio.php); [EspacioTarjetaPresenter](../../app/Presenters/Espacios/EspacioTarjetaPresenter.php); [Espacio](../../app/Repository/Models/Espacios/Espacio.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** Consultar reglas y repositorios enlazados; no se infiere ausencia de controles.

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

### SincronizarActivosEspacio

**Fuente:** [app/Interactors/Espacios/SincronizarActivosEspacio.php](../../app/Interactors/Espacios/SincronizarActivosEspacio.php)

**Ficha o ámbito operativo:** [HABITACIONES-03](../habitaciones/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(Espacio $espacio, array $activosIds, int $userId, ?string $motivo = null): void
```

**Dependencias de aplicación:** [EstadoAsignacion](../../app/Enums/Activos/EstadoAsignacion.php); [AsignarActivo](../../app/Interactors/Activos/Gestion/AsignarActivo.php); [Espacio](../../app/Repository/Models/Espacios/Espacio.php); [ActivoAsignacionRepositorioInterface](../../app/Repository/Persistencia/Activos/ActivoAsignacionRepositorioInterface.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** transacción DB explícita

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** [SincronizarActivosEspacioTest](../../tests/Feature/Espacios/SincronizarActivosEspacioTest.php)

### ValidarCapacidadMesas

**Fuente:** [app/Interactors/Espacios/ValidarCapacidadMesas.php](../../app/Interactors/Espacios/ValidarCapacidadMesas.php)

**Ficha o ámbito operativo:** [Habitaciones y espacios](../habitaciones/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function execute(
        int $restauranteId,
        bool $crearSiValida = false,
        array $datosMesa = [],
    ): ?Espacio
```

**Dependencias de aplicación:** [ValidarCapacidadMesasRestaurante](../../app/BusinessLogic/Restaurante/Mesas/ValidarCapacidadMesasRestaurante.php); [TipoEspacio](../../app/Enums/HabitacionesEspacios/TipoEspacio.php); [Espacio](../../app/Repository/Models/Espacios/Espacio.php); [EspacioRepositorioInterface](../../app/Repository/Persistencia/Espacios/EspacioRepositorioInterface.php); [ConsultarCapacidadMesas](../../app/Repository/Queries/Espacios/ConsultarCapacidadMesas.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** Consultar reglas y repositorios enlazados; no se infiere ausencia de controles.

**Rechazos literales declarados:** «El tipo del sub-espacio que se intenta crear debe ser MESA.»

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

### ValidarUbicacionEspacio

**Fuente:** [app/Interactors/Espacios/ValidarUbicacionEspacio.php](../../app/Interactors/Espacios/ValidarUbicacionEspacio.php)

**Ficha o ámbito operativo:** [Habitaciones y espacios](../habitaciones/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(?int $id, ?int $padreId): void
```

**Dependencias de aplicación:** [ValidarJerarquiaEspacio](../../app/BusinessLogic/Espacios/ValidarJerarquiaEspacio.php); [ObtenerJerarquiaEspaciosQuery](../../app/Repository/Queries/Espacios/ObtenerJerarquiaEspaciosQuery.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** Consultar reglas y repositorios enlazados; no se infiere ausencia de controles.

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

## Facturacion

### AnularFacturaFiscal

**Fuente vigente:** [AnularFacturaFiscal](../../app/Interactors/Facturacion/AnularFacturaFiscal.php)

**Contrato público:**

```php
public function ejecutar(Factura $factura, string $motivo, ?int $usuarioId = null): Factura
```

**Dependencias:** [EstadoFactura](../../app/Enums/Facturacion/EstadoFactura.php); [EstadoFolioFactura](../../app/Enums/Facturacion/EstadoFolioFactura.php); [FacturaFiscalAnulada](../../app/Events/Facturacion/FacturaFiscalAnulada.php); [Factura](../../app/Repository/Models/Facturacion/Factura.php); [FacturaFolioPersistencia](../../app/Repository/Persistencia/Facturacion/FacturaFolioPersistencia.php); [FacturaPersistencia](../../app/Repository/Persistencia/Facturacion/FacturaPersistencia.php); [FacturaQuery](../../app/Repository/Queries/Facturacion/FacturaQuery.php)

**Aceptación y alcance:** [implementación de prioridades altas](implementacion-prioridades-altas-2026-12-02.md). Pruebas: [PrioridadesFinancierasTest](../../tests/Feature/Facturacion/PrioridadesFinancierasTest.php). No se declara aceptación de todos los flujos por esta referencia.

**Controles:** consultar la cadena enlazada y la Policy del punto de entrada. Anulación/nota son atómicas; autorización financiera se centraliza y revalida en el job. Los otros casos mantienen sus propias reglas.

### ConfirmarPagoPasarela

**Fuente:** [app/Interactors/Facturacion/ConfirmarPagoPasarela.php](../../app/Interactors/Facturacion/ConfirmarPagoPasarela.php)

**Ficha o ámbito operativo:** [FACTURACION-04](../facturacion/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(
        PagoTransaccion $transaccion,
        ?string $referenciaPasarela = null,
        array $webhookPayload = [],
        MetodoPago $metodoPago = MetodoPago::TARJETA_CREDITO,
        ?int $usuarioId = null,
    ): PagoTransaccion
```

**Dependencias de aplicación:** [EstadoPago](../../app/Enums/Cuentas/EstadoPago.php); [MetodoPago](../../app/Enums/Cuentas/MetodoPago.php); [EstadoConciliacionPago](../../app/Enums/Facturacion/EstadoConciliacionPago.php); [EstadoTransaccionPago](../../app/Enums/Facturacion/EstadoTransaccionPago.php); [RegistrarPagoCuenta](../../app/Interactors/Cuentas/Cobros/RegistrarPagoCuenta.php); [PagoTransaccion](../../app/Repository/Models/Facturacion/PagoTransaccion.php); [PagoConciliacionPersistencia](../../app/Repository/Persistencia/Facturacion/PagoConciliacionPersistencia.php); [PagoTransaccionPersistencia](../../app/Repository/Persistencia/Facturacion/PagoTransaccionPersistencia.php); [PagoTransaccionQuery](../../app/Repository/Queries/Facturacion/PagoTransaccionQuery.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** transacción DB explícita; bloqueo explícito en este archivo

**Rechazos literales declarados:** «La transaccion no esta vinculada a una cuenta.»

**Referencias de pruebas, sin ejecución nueva:** [TesoreriaIntegralTest](../../tests/Feature/Tesoreria/TesoreriaIntegralTest.php)

### EmitirFacturaDesdeVenta

**Fuente:** [app/Interactors/Facturacion/EmitirFacturaDesdeVenta.php](../../app/Interactors/Facturacion/EmitirFacturaDesdeVenta.php)

**Ficha o ámbito operativo:** [FACTURACION-02](../facturacion/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(
        Venta $venta,
        ?int $serieId = null,
        TipoFactura $tipo = TipoFactura::Contado,
        array $datosReceptor = [],
        ?int $usuarioId = null,
    ): Factura
```

**Dependencias de aplicación:** [CalcularIvaProporcionalFactura](../../app/BusinessLogic/Facturacion/Calculos/CalcularIvaProporcionalFactura.php); [EstadoFactura](../../app/Enums/Facturacion/EstadoFactura.php); [EstadoFolioFactura](../../app/Enums/Facturacion/EstadoFolioFactura.php); [TipoFactura](../../app/Enums/Facturacion/TipoFactura.php); [Venta](../../app/Repository/Models/Cuentas/Venta.php); [VentaDetalle](../../app/Repository/Models/Cuentas/VentaDetalle.php); [Factura](../../app/Repository/Models/Facturacion/Factura.php); [FacturaAutorizacionDgi](../../app/Repository/Models/Facturacion/FacturaAutorizacionDgi.php); [FacturaSerie](../../app/Repository/Models/Facturacion/FacturaSerie.php); [Moneda](../../app/Repository/Models/Monedas/Moneda.php); [TasaCambio](../../app/Repository/Models/Monedas/TasaCambio.php); [FacturaFolioPersistencia](../../app/Repository/Persistencia/Facturacion/FacturaFolioPersistencia.php); [FacturaPersistencia](../../app/Repository/Persistencia/Facturacion/FacturaPersistencia.php); [FacturaQuery](../../app/Repository/Queries/Facturacion/FacturaQuery.php); [ObtenerMonedaPredeterminadaQuery](../../app/Repository/Queries/Monedas/ObtenerMonedaPredeterminadaQuery.php); [ObtenerTasaCambioQuery](../../app/Repository/Queries/Monedas/ObtenerTasaCambioQuery.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** transacción DB explícita; bloqueo explícito en este archivo

**Rechazos literales declarados:** «No existe una tasa válida entre la moneda de la venta y la moneda base.»; «No existe una serie de facturacion activa.»; «No existe una moneda configurada en el sistema.»

**Referencias de pruebas, sin ejecución nueva:** [IntegridadFiscalTest](../../tests/Feature/Facturacion/IntegridadFiscalTest.php); [CorreccionesCriticasTest](../../tests/Unit/Seguridad/CorreccionesCriticasTest.php)

### ImprimirFactura

**Fuente:** [app/Interactors/Facturacion/ImprimirFactura.php](../../app/Interactors/Facturacion/ImprimirFactura.php)

**Ficha o ámbito operativo:** [FACTURACION-02](../facturacion/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutarPdf(Factura $factura, bool $download = false, bool $guardarArchivoAuditoria = true): StreamedResponse
```

**Dependencias de aplicación:** [GenerarFacturaPdfAction](../../app/Actions/Facturacion/Impresion/GenerarFacturaPdfAction.php); [Factura](../../app/Repository/Models/Facturacion/Factura.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** Consultar reglas y repositorios enlazados; no se infiere ausencia de controles.

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** [IntegridadFiscalTest](../../tests/Feature/Facturacion/IntegridadFiscalTest.php)

### RegistrarTransaccionPasarela

**Fuente:** [app/Interactors/Facturacion/RegistrarTransaccionPasarela.php](../../app/Interactors/Facturacion/RegistrarTransaccionPasarela.php)

**Ficha o ámbito operativo:** [FACTURACION-04](../facturacion/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(
        PasarelaPago $pasarela,
        float $monto,
        Moneda $moneda,
        string $idempotencyKey,
        ?Cuenta $cuenta = null,
        ?Reserva $reserva = null,
        ?Venta $venta = null,
        ?Factura $factura = null,
        ?PagoCuenta $pagoCuenta = null,
        EstadoTransaccionPago $estado = EstadoTransaccionPago::Pendiente,
        ?string $referenciaPasarela = null,
        array $requestPayload = [],
        array $responsePayload = [],
    ): PagoTransaccion
```

**Dependencias de aplicación:** [EstadoTransaccionPago](../../app/Enums/Facturacion/EstadoTransaccionPago.php); [Cuenta](../../app/Repository/Models/Cuentas/Cuenta.php); [PagoCuenta](../../app/Repository/Models/Cuentas/PagoCuenta.php); [Venta](../../app/Repository/Models/Cuentas/Venta.php); [Factura](../../app/Repository/Models/Facturacion/Factura.php); [PagoTransaccion](../../app/Repository/Models/Facturacion/PagoTransaccion.php); [PasarelaPago](../../app/Repository/Models/Facturacion/PasarelaPago.php); [Moneda](../../app/Repository/Models/Monedas/Moneda.php); [Reserva](../../app/Repository/Models/Reservas/Reserva.php); [PagoTransaccionPersistencia](../../app/Repository/Persistencia/Facturacion/PagoTransaccionPersistencia.php); [PagoTransaccionQuery](../../app/Repository/Queries/Facturacion/PagoTransaccionQuery.php); [ObtenerMonedaPredeterminadaQuery](../../app/Repository/Queries/Monedas/ObtenerMonedaPredeterminadaQuery.php); [ObtenerTasaCambioQuery](../../app/Repository/Queries/Monedas/ObtenerTasaCambioQuery.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** transacción DB explícita; referencias a idempotencia

**Rechazos literales declarados:** «El monto de la transaccion debe ser mayor a cero.»

**Referencias de pruebas, sin ejecución nueva:** [TesoreriaIntegralTest](../../tests/Feature/Tesoreria/TesoreriaIntegralTest.php)

### ReservarFolioFactura

**Fuente:** [app/Interactors/Facturacion/ReservarFolioFactura.php](../../app/Interactors/Facturacion/ReservarFolioFactura.php)

**Ficha o ámbito operativo:** [FACTURACION-01](../facturacion/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(FacturaSerie $serie, FacturaAutorizacionDgi $autorizacion, ?int $usuarioId = null): FacturaFolio
```

**Dependencias de aplicación:** [FacturaAutorizacionDgi](../../app/Repository/Models/Facturacion/FacturaAutorizacionDgi.php); [FacturaFolio](../../app/Repository/Models/Facturacion/FacturaFolio.php); [FacturaSerie](../../app/Repository/Models/Facturacion/FacturaSerie.php); [FacturaFolioPersistencia](../../app/Repository/Persistencia/Facturacion/FacturaFolioPersistencia.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** Consultar reglas y repositorios enlazados; no se infiere ausencia de controles.

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

### CobrarCuentaConTarjetaStripe

**Fuente:** [app/Interactors/Facturacion/Stripe/CobrarCuentaConTarjetaStripe.php](../../app/Interactors/Facturacion/Stripe/CobrarCuentaConTarjetaStripe.php)

**Ficha o ámbito operativo:** [FACTURACION-04](../facturacion/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(
        Cuenta $cuenta,
        float $monto,
        array $datosTarjeta,
        ?int $usuarioId = null,
    ): array
```

**Dependencias de aplicación:** [AsegurarPasarelaDesdeConfig](../../app/Actions/Facturacion/AsegurarPasarelaDesdeConfig.php); [StripeMontoMenorUnidad](../../app/Actions/Facturacion/StripeMontoMenorUnidad.php); [MetodoPago](../../app/Enums/Cuentas/MetodoPago.php); [PasarelaCodigo](../../app/Enums/Facturacion/PasarelaCodigo.php); [RegistrarPagoCuenta](../../app/Interactors/Cuentas/Cobros/RegistrarPagoCuenta.php); [Cuenta](../../app/Repository/Models/Cuentas/Cuenta.php); [PagoCuenta](../../app/Repository/Models/Cuentas/PagoCuenta.php); [StripePaymentIntentClient](../../app/WebServices/Stripe/StripePaymentIntentClient.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** referencias a idempotencia

**Rechazos literales declarados:** «El monto a cobrar mediante Stripe debe ser mayor a cero.»; «La cuenta no tiene moneda configurada.»; «El número de tarjeta debe tener entre 13 y 19 dígitos.»; «El código de seguridad (CVC) debe tener 3 o 4 dígitos.»

**Referencias de pruebas, sin ejecución nueva:** [CobrarCuentaConTarjetaStripeTest](../../tests/Feature/Facturacion/CobrarCuentaConTarjetaStripeTest.php)

### ConfirmarPagoStripe

**Fuente:** [app/Interactors/Facturacion/Stripe/ConfirmarPagoStripe.php](../../app/Interactors/Facturacion/Stripe/ConfirmarPagoStripe.php)

**Ficha o ámbito operativo:** [FACTURACION-04](../facturacion/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutarParaCliente(int $reservaId, string $codigoReserva, string $paymentIntentId): PagoTransaccion
public function ejecutarParaCuenta(
        Cuenta $cuenta,
        string $paymentIntentId,
        ?int $usuarioId = null,
    ): array
public function ejecutarParaReserva(string $paymentIntentId, array $webhookPayload = []): PagoTransaccion
```

**Dependencias de aplicación:** [EstadoPago](../../app/Enums/Cuentas/EstadoPago.php); [MetodoPago](../../app/Enums/Cuentas/MetodoPago.php); [EstadoIntentoStripe](../../app/Enums/Facturacion/EstadoIntentoStripe.php); [EstadoTransaccionPago](../../app/Enums/Facturacion/EstadoTransaccionPago.php); [EventoWebhookStripe](../../app/Enums/Facturacion/EventoWebhookStripe.php); [EstadoReserva](../../app/Enums/Reservas/EstadoReserva.php); [TipoPagoReserva](../../app/Enums/Reservas/TipoPagoReserva.php); [RegistrarPagoCuenta](../../app/Interactors/Cuentas/Cobros/RegistrarPagoCuenta.php); [ConfirmarPagoPasarela](../../app/Interactors/Facturacion/ConfirmarPagoPasarela.php); [Cuenta](../../app/Repository/Models/Cuentas/Cuenta.php); [PagoCuenta](../../app/Repository/Models/Cuentas/PagoCuenta.php); [PagoTransaccion](../../app/Repository/Models/Facturacion/PagoTransaccion.php); [PagoTransaccionPersistencia](../../app/Repository/Persistencia/Facturacion/PagoTransaccionPersistencia.php); [ReservaRepositorioInterface](../../app/Repository/Persistencia/Reservas/ReservaRepositorioInterface.php); [ObtenerUltimaCuentaActivaReservaQuery](../../app/Repository/Queries/Cuentas/ObtenerUltimaCuentaActivaReservaQuery.php); [PagoTransaccionQuery](../../app/Repository/Queries/Facturacion/PagoTransaccionQuery.php); [StripePaymentIntentClient](../../app/WebServices/Stripe/StripePaymentIntentClient.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** transacción DB explícita

**Rechazos literales declarados:** «La transacción de Stripe no está vinculada a una reserva.»; «La reserva no tiene una cuenta abierta para abonar el pago de Stripe.»; «El monto recibido por Stripe es inválido.»

**Referencias de pruebas, sin ejecución nueva:** [CrearYConfirmarPagoStripeCuentaTest](../../tests/Feature/Facturacion/CrearYConfirmarPagoStripeCuentaTest.php)

### CrearIntentoPagoStripe

**Fuente:** [app/Interactors/Facturacion/Stripe/CrearIntentoPagoStripe.php](../../app/Interactors/Facturacion/Stripe/CrearIntentoPagoStripe.php)

**Ficha o ámbito operativo:** [FACTURACION-04](../facturacion/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutarParaCuenta(Cuenta $cuenta, ?float $montoACobrar = null): array
public function ejecutarParaReserva(Reserva $reserva, ?float $montoACobrar = null): array
```

**Dependencias de aplicación:** [AsegurarPasarelaDesdeConfig](../../app/Actions/Facturacion/AsegurarPasarelaDesdeConfig.php); [StripeMontoMenorUnidad](../../app/Actions/Facturacion/StripeMontoMenorUnidad.php); [ValidarPoliticaPagoReserva](../../app/BusinessLogic/Reservas/Validaciones/ValidarPoliticaPagoReserva.php); [EstadoTransaccionPago](../../app/Enums/Facturacion/EstadoTransaccionPago.php); [PasarelaCodigo](../../app/Enums/Facturacion/PasarelaCodigo.php); [RegistrarTransaccionPasarela](../../app/Interactors/Facturacion/RegistrarTransaccionPasarela.php); [Cuenta](../../app/Repository/Models/Cuentas/Cuenta.php); [PagoTransaccion](../../app/Repository/Models/Facturacion/PagoTransaccion.php); [Moneda](../../app/Repository/Models/Monedas/Moneda.php); [Reserva](../../app/Repository/Models/Reservas/Reserva.php); [StripePaymentIntentClient](../../app/WebServices/Stripe/StripePaymentIntentClient.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** referencias a idempotencia

**Rechazos literales declarados:** «La cuenta no tiene moneda configurada.»; «El monto a cobrar mediante Stripe debe ser mayor a cero.»; «La reserva no admite pagos en línea o no tiene saldo pendiente.»; «La reserva no tiene moneda configurada.»; «La política de pago de esta reserva no requiere cobro en línea o no cuenta con saldo pendiente.»; «Stripe no devolvió un intento de pago válido.»; «Stripe no tiene STRIPE_KEY configurado.»

**Referencias de pruebas, sin ejecución nueva:** [CrearYConfirmarPagoStripeCuentaTest](../../tests/Feature/Facturacion/CrearYConfirmarPagoStripeCuentaTest.php); [PagarSaldoPortalStripeTest](../../tests/Feature/Facturacion/PagarSaldoPortalStripeTest.php)

### MarcarPagoStripeFallido

**Fuente:** [app/Interactors/Facturacion/Stripe/MarcarPagoStripeFallido.php](../../app/Interactors/Facturacion/Stripe/MarcarPagoStripeFallido.php)

**Ficha o ámbito operativo:** [FACTURACION-04](../facturacion/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(string $paymentIntentId, array $webhookPayload): ?PagoTransaccion
```

**Dependencias de aplicación:** [EstadoTransaccionPago](../../app/Enums/Facturacion/EstadoTransaccionPago.php); [PagoTransaccion](../../app/Repository/Models/Facturacion/PagoTransaccion.php); [PagoTransaccionPersistencia](../../app/Repository/Persistencia/Facturacion/PagoTransaccionPersistencia.php); [PagoTransaccionQuery](../../app/Repository/Queries/Facturacion/PagoTransaccionQuery.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** transacción DB explícita

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** [FlujoPublicoRestauranteTest](../../tests/Feature/Restaurante/FlujoPublicoRestauranteTest.php)

### ProcesarReembolsoStripeWebhook

**Fuente:** [app/Interactors/Facturacion/Stripe/ProcesarReembolsoStripeWebhook.php](../../app/Interactors/Facturacion/Stripe/ProcesarReembolsoStripeWebhook.php)

**Ficha o ámbito operativo:** [FACTURACION-05](../facturacion/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(array $webhookPayload): ?PagoTransaccion
```

**Dependencias de aplicación:** [EstadoTransaccionPago](../../app/Enums/Facturacion/EstadoTransaccionPago.php); [ReembolsarPagoCuenta](../../app/Interactors/Cuentas/Cobros/ReembolsarPagoCuenta.php); [PagoTransaccion](../../app/Repository/Models/Facturacion/PagoTransaccion.php); [PagoTransaccionPersistencia](../../app/Repository/Persistencia/Facturacion/PagoTransaccionPersistencia.php); [PagoTransaccionQuery](../../app/Repository/Queries/Facturacion/PagoTransaccionQuery.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** transacción DB explícita

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

### ReembolsarPagoStripeReserva

**Fuente:** [app/Interactors/Facturacion/Stripe/ReembolsarPagoStripeReserva.php](../../app/Interactors/Facturacion/Stripe/ReembolsarPagoStripeReserva.php)

**Ficha o ámbito operativo:** [FACTURACION-05](../facturacion/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(
        Reserva $reserva,
        float $montoReembolso,
        string $motivo,
        ?int $usuarioId = null,
        bool $lanzarSiFallaConexion = false,
    ): array
```

**Dependencias de aplicación:** [StripeMontoMenorUnidad](../../app/Actions/Facturacion/StripeMontoMenorUnidad.php); [DistribuirReembolsoStripe](../../app/BusinessLogic/Facturacion/Stripe/DistribuirReembolsoStripe.php); [EstadoConciliacionPago](../../app/Enums/Facturacion/EstadoConciliacionPago.php); [EstadoTransaccionPago](../../app/Enums/Facturacion/EstadoTransaccionPago.php); [PasarelaCodigo](../../app/Enums/Facturacion/PasarelaCodigo.php); [StripeApiException](../../app/Exceptions/StripeApiException.php); [PagoTransaccion](../../app/Repository/Models/Facturacion/PagoTransaccion.php); [Reserva](../../app/Repository/Models/Reservas/Reserva.php); [PagoConciliacionPersistencia](../../app/Repository/Persistencia/Facturacion/PagoConciliacionPersistencia.php); [PagoTransaccionPersistencia](../../app/Repository/Persistencia/Facturacion/PagoTransaccionPersistencia.php); [PagoTransaccionQuery](../../app/Repository/Queries/Facturacion/PagoTransaccionQuery.php); [StripePaymentIntentClient](../../app/WebServices/Stripe/StripePaymentIntentClient.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** referencias a idempotencia

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

### ResolverReservaPagoStripe

**Fuente:** [app/Interactors/Facturacion/Stripe/ResolverReservaPagoStripe.php](../../app/Interactors/Facturacion/Stripe/ResolverReservaPagoStripe.php)

**Ficha o ámbito operativo:** [FACTURACION-05](../facturacion/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(int $reservaId, string $codigoReserva): Reserva
```

**Dependencias de aplicación:** [EstadoReserva](../../app/Enums/Reservas/EstadoReserva.php); [Reserva](../../app/Repository/Models/Reservas/Reserva.php); [ReservaRepositorioInterface](../../app/Repository/Persistencia/Reservas/ReservaRepositorioInterface.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** Consultar reglas y repositorios enlazados; no se infiere ausencia de controles.

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

## Habitaciones

### AsignarPackAHabitacion

**Fuente:** [app/Interactors/Habitaciones/AsignarPackAHabitacion.php](../../app/Interactors/Habitaciones/AsignarPackAHabitacion.php)

**Ficha o ámbito operativo:** [HABITACIONES-02](../habitaciones/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function execute(
        int $destinoId,
        int $productoPackId,
        int $bodegaOrigenId,
        float $cantidadPacks = 1.0,
        ?int $creadoPorId = null,
        ?string $referencia = null,
        string $destinoTipo = 'habitacion',
        ?int $colaboradorId = null,
    ): array
```

**Dependencias de aplicación:** [ConsumirStock](../../app/Interactors/Inventario/ConsumirStock.php); [Ubicacion](../../app/Repository/Models/Catalogos/Ubicacion.php); [Espacio](../../app/Repository/Models/Espacios/Espacio.php); [Habitacion](../../app/Repository/Models/Habitaciones/Habitacion.php); [PackRepositorioInterface](../../app/Repository/Persistencia/Inventario/PackRepositorioInterface.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** transacción DB explícita

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

### ClonarHabitacion

**Fuente:** [app/Interactors/Habitaciones/ClonarHabitacion.php](../../app/Interactors/Habitaciones/ClonarHabitacion.php)

**Ficha o ámbito operativo:** [HABITACIONES-02](../habitaciones/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function execute(
        Habitacion $origen,
        int $nuevoNumero,
        ?string $nuevoNombre = null,
        ?string $nuevoSlug = null,
        ?string $nuevoCodigo = null,
    ): Habitacion
public function ejecutar(
        Habitacion $origen,
        int $nuevoNumero,
        ?string $nuevoNombre = null,
        ?string $nuevoSlug = null,
        ?string $nuevoCodigo = null,
    ): Habitacion
```

**Dependencias de aplicación:** [Habitacion](../../app/Repository/Models/Habitaciones/Habitacion.php); [HabitacionRepositorioInterface](../../app/Repository/Persistencia/Habitaciones/HabitacionRepositorioInterface.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** transacción DB explícita

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

### GenerarCodigoHabitacion

**Fuente:** [app/Interactors/Habitaciones/GenerarCodigoHabitacion.php](../../app/Interactors/Habitaciones/GenerarCodigoHabitacion.php)

**Ficha o ámbito operativo:** [HABITACIONES-01](../habitaciones/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(): string
```

**Dependencias de aplicación:** [HabitacionRepositorioInterface](../../app/Repository/Persistencia/Habitaciones/HabitacionRepositorioInterface.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** Consultar reglas y repositorios enlazados; no se infiere ausencia de controles.

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

### GenerarSlugHabitacion

**Fuente:** [app/Interactors/Habitaciones/GenerarSlugHabitacion.php](../../app/Interactors/Habitaciones/GenerarSlugHabitacion.php)

**Ficha o ámbito operativo:** [HABITACIONES-01](../habitaciones/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(string $nombre, ?int $idAIgnorar = null): string
```

**Dependencias de aplicación:** [HabitacionRepositorioInterface](../../app/Repository/Persistencia/Habitaciones/HabitacionRepositorioInterface.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** Consultar reglas y repositorios enlazados; no se infiere ausencia de controles.

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

### ObtenerHabitacionDetalle

**Fuente:** [app/Interactors/Habitaciones/ObtenerHabitacionDetalle.php](../../app/Interactors/Habitaciones/ObtenerHabitacionDetalle.php)

**Ficha o ámbito operativo:** [HABITACIONES-01](../habitaciones/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(string $slug): array
```

**Dependencias de aplicación:** [HabitacionDetallePresenter](../../app/Presenters/Habitaciones/HabitacionDetallePresenter.php); [Habitacion](../../app/Repository/Models/Habitaciones/Habitacion.php); [Servicio](../../app/Repository/Models/Servicios/Servicio.php); [ObtenerHabitacionDetalleWebQuery](../../app/Repository/Queries/Habitaciones/ObtenerHabitacionDetalleWebQuery.php); [ObtenerBeneficiosClienteElegiblesQuery](../../app/Repository/Queries/Promociones/ObtenerBeneficiosClienteElegiblesQuery.php); [ObtenerDiasAgotadosHabitacionQuery](../../app/Repository/Queries/Reservas/ObtenerDiasAgotadosHabitacionQuery.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** Consultar reglas y repositorios enlazados; no se infiere ausencia de controles.

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

### ObtenerHabitaciones

**Fuente:** [app/Interactors/Habitaciones/ObtenerHabitaciones.php](../../app/Interactors/Habitaciones/ObtenerHabitaciones.php)

**Ficha o ámbito operativo:** [HABITACIONES-01](../habitaciones/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(int $perPage = 6, ?string $categoria = null, ?string $busqueda = null, ?int $huespedes = null): LengthAwarePaginator
public function categorias(): array
```

**Dependencias de aplicación:** [HabitacionCategoriaPresenter](../../app/Presenters/Habitaciones/HabitacionCategoriaPresenter.php); [ObtenerHabitacionesWebQuery](../../app/Repository/Queries/Habitaciones/ObtenerHabitacionesWebQuery.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** Consultar reglas y repositorios enlazados; no se infiere ausencia de controles.

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

### ObtenerHabitacionReserva

**Fuente:** [app/Interactors/Habitaciones/ObtenerHabitacionReserva.php](../../app/Interactors/Habitaciones/ObtenerHabitacionReserva.php)

**Ficha o ámbito operativo:** [HABITACIONES-01](../habitaciones/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(string $slug): array
public function recomendarDisponibilidad(
        string $slug,
        CarbonInterface $checkIn,
        CarbonInterface $checkOut,
        int $adultos,
        int $ninos,
    ): array
public function calendarioDisponibilidad(
        string $slug,
        int $meses,
        ?int $adultos = null,
        ?int $ninos = null,
    ): array
```

**Dependencias de aplicación:** [ObtenerDiasAgotadosHabitacionQuery](../../app/Repository/Queries/Reservas/ObtenerDiasAgotadosHabitacionQuery.php); [ObtenerOpcionesReservaPublicaQuery](../../app/Repository/Queries/Reservas/ObtenerOpcionesReservaPublicaQuery.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** Consultar reglas y repositorios enlazados; no se infiere ausencia de controles.

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

### SincronizarGaleriaImagenesHabitacion

**Fuente:** [app/Interactors/Habitaciones/SincronizarGaleriaImagenesHabitacion.php](../../app/Interactors/Habitaciones/SincronizarGaleriaImagenesHabitacion.php)

**Ficha o ámbito operativo:** [HABITACIONES-01](../habitaciones/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(Habitacion $habitacion, array $imagenes): void
```

**Dependencias de aplicación:** [Habitacion](../../app/Repository/Models/Habitaciones/Habitacion.php); [HabitacionRepositorioInterface](../../app/Repository/Persistencia/Habitaciones/HabitacionRepositorioInterface.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** transacción DB explícita

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** [VistasHabitacionFormularioTest](../../tests/Feature/Habitaciones/VistasHabitacionFormularioTest.php)

### SincronizarVistasHabitacion

**Fuente:** [app/Interactors/Habitaciones/SincronizarVistasHabitacion.php](../../app/Interactors/Habitaciones/SincronizarVistasHabitacion.php)

**Ficha o ámbito operativo:** [HABITACIONES-01](../habitaciones/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(Habitacion $habitacion, array $ids): void
```

**Dependencias de aplicación:** [Habitacion](../../app/Repository/Models/Habitaciones/Habitacion.php); [VistasHabitacionRepositorio](../../app/Repository/Persistencia/Habitaciones/VistasHabitacionRepositorio.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** transacción DB explícita

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** [NormalizacionModulosCriticosTest](../../tests/Feature/Reservas/NormalizacionModulosCriticosTest.php)

## Home

### ObtenerDatosHome

**Fuente:** [app/Interactors/Home/ObtenerDatosHome.php](../../app/Interactors/Home/ObtenerDatosHome.php)

**Ficha o ámbito operativo:** [PUBLICO-01](../publico/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(): array
```

**Dependencias de aplicación:** [ObtenerEspaciosHomeQuery](../../app/Repository/Queries/Espacios/ObtenerEspaciosHomeQuery.php); [ObtenerFiltrosHomeQuery](../../app/Repository/Queries/Habitaciones/ObtenerFiltrosHomeQuery.php); [ObtenerHabitacionesHomeQuery](../../app/Repository/Queries/Habitaciones/ObtenerHabitacionesHomeQuery.php); [ObtenerServiciosHomeQuery](../../app/Repository/Queries/Servicios/ObtenerServiciosHomeQuery.php); [HotelInfo](../../app/Support/Barcode/Support/HotelInfo.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** Consultar reglas y repositorios enlazados; no se infiere ausencia de controles.

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

## Inventario

### ConsumirStock

**Fuente:** [app/Interactors/Inventario/ConsumirStock.php](../../app/Interactors/Inventario/ConsumirStock.php)

**Ficha o ámbito operativo:** [INVENTARIO-02](../inventario/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function execute(
        int $productoId,
        float $cantidadRequerida,
        int $ubicacionId,
        string $tipoMovimiento = 'CONSUMO',
        ?int $productoVarianteId = null,
        ?int $documentoId = null,
        ?string $documentoTipo = null,
        ?int $creadoPorId = null,
        ?string $referencia = null,
        ?string $notas = null,
        ?int $ubicacionDestinoId = null,
    ): array
```

**Dependencias de aplicación:** [ServicioConsumos](../../app/BusinessLogic/Inventario/Servicios/ServicioConsumos.php); [Stock](../../app/Repository/Models/Inventario/Stock.php); [ObtenerStockParaConsumo](../../app/Repository/Queries/Inventario/Stock/ObtenerStockParaConsumo.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** transacción DB explícita

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** [CorreccionesCriticasTest](../../tests/Unit/Seguridad/CorreccionesCriticasTest.php)

### ProcesarInventarioFisico

**Fuente:** [app/Interactors/Inventario/InventarioFisico/ProcesarInventarioFisico.php](../../app/Interactors/Inventario/InventarioFisico/ProcesarInventarioFisico.php)

**Ficha o ámbito operativo:** [INVENTARIO-06](../inventario/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(InventarioFisico $inventario, int $creadoPorId): void
```

**Dependencias de aplicación:** [ConciliadorInventarioFisico](../../app/BusinessLogic/Inventario/ConciliadorInventarioFisico.php); [EstadoInventarioFisico](../../app/Enums/Inventario/EstadoInventarioFisico.php); [InventarioFisicoProcesado](../../app/Events/Inventario/InventarioFisicoProcesado.php); [InventarioFisico](../../app/Repository/Models/Inventario/InventarioFisico.php); [InventarioFisicoRepositorioInterface](../../app/Repository/Persistencia/Inventario/InventarioFisicoRepositorioInterface.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** transacción DB explícita

**Rechazos literales declarados:** «El inventario físico no tiene datos de hoja válidos.»

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

### AsignarSubUbicacionLote

**Fuente:** [app/Interactors/Inventario/Lotes/AsignarSubUbicacionLote.php](../../app/Interactors/Inventario/Lotes/AsignarSubUbicacionLote.php)

**Ficha o ámbito operativo:** [INVENTARIO-04](../inventario/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(int $loteId, int $ubicacionDetalleId): void
```

**Dependencias de aplicación:** [ServicioSubUbicacion](../../app/BusinessLogic/Inventario/Servicios/ServicioSubUbicacion.php); [Lote](../../app/Repository/Models/Inventario/Lote.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** transacción DB explícita

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

### EnviarACuarentena

**Fuente:** [app/Interactors/Inventario/Lotes/EnviarACuarentena.php](../../app/Interactors/Inventario/Lotes/EnviarACuarentena.php)

**Ficha o ámbito operativo:** [INVENTARIO-03](../inventario/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(
        int $loteId,
        ?int $ubicacionCuarentenaId = null,
        ?string $motivo = null,
        ?int $creadoPorId = null,
    ): void
```

**Dependencias de aplicación:** [ServicioCuarentena](../../app/BusinessLogic/Inventario/Servicios/ServicioCuarentena.php); [LoteEnviadoACuarentena](../../app/Events/Inventario/LoteEnviadoACuarentena.php); [Lote](../../app/Repository/Models/Inventario/Lote.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** transacción DB explícita

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

### LiberarLotesCuarentena

**Fuente:** [app/Interactors/Inventario/Lotes/LiberarLotesCuarentena.php](../../app/Interactors/Inventario/Lotes/LiberarLotesCuarentena.php)

**Ficha o ámbito operativo:** [INVENTARIO-03](../inventario/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function execute(array $loteIds, ?int $usuarioId = null): array
```

**Dependencias de aplicación:** [ServicioCuarentena](../../app/BusinessLogic/Inventario/Servicios/ServicioCuarentena.php); [LoteLiberadoCuarentena](../../app/Events/Inventario/LoteLiberadoCuarentena.php); [Lote](../../app/Repository/Models/Inventario/Lote.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** transacción DB explícita

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

### RechazarLotesCuarentena

**Fuente:** [app/Interactors/Inventario/Lotes/RechazarLotesCuarentena.php](../../app/Interactors/Inventario/Lotes/RechazarLotesCuarentena.php)

**Ficha o ámbito operativo:** [INVENTARIO-03](../inventario/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function execute(array $loteIds, string $motivo, ?int $usuarioId = null): array
```

**Dependencias de aplicación:** [ServicioCuarentena](../../app/BusinessLogic/Inventario/Servicios/ServicioCuarentena.php); [LoteRechazadoCuarentena](../../app/Events/Inventario/LoteRechazadoCuarentena.php); [Lote](../../app/Repository/Models/Inventario/Lote.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** transacción DB explícita

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

### RegistrarMerma

**Fuente:** [app/Interactors/Inventario/Lotes/RegistrarMerma.php](../../app/Interactors/Inventario/Lotes/RegistrarMerma.php)

**Ficha o ámbito operativo:** [INVENTARIO-05](../inventario/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(
        int $loteId,
        float $cantidad,
        ?string $motivo = null,
        ?int $creadoPorId = null,
    ): void
```

**Dependencias de aplicación:** [ServicioMermas](../../app/BusinessLogic/Inventario/Servicios/ServicioMermas.php); [MermaRegistrada](../../app/Events/Inventario/MermaRegistrada.php); [Lote](../../app/Repository/Models/Inventario/Lote.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** transacción DB explícita

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

### RegistrarMermaGlobalDiaria

**Fuente:** [app/Interactors/Inventario/Lotes/RegistrarMermaGlobalDiaria.php](../../app/Interactors/Inventario/Lotes/RegistrarMermaGlobalDiaria.php)

**Ficha o ámbito operativo:** [INVENTARIO-05](../inventario/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(
        string $fecha,
        int $ubicacionId,
        array $items,
        ?int $usuarioId = null,
    ): array
```

**Dependencias de aplicación:** [FEFOStrategy](../../app/BusinessLogic/Inventario/Estrategias/FEFOStrategy.php); [ServicioMermas](../../app/BusinessLogic/Inventario/Servicios/ServicioMermas.php); [Lote](../../app/Repository/Models/Inventario/Lote.php); [UbicacionRepositorioInterface](../../app/Repository/Persistencia/Catalogos/UbicacionRepositorioInterface.php); [ObtenerStockParaConsumo](../../app/Repository/Queries/Inventario/Stock/ObtenerStockParaConsumo.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** transacción DB explícita

**Rechazos literales declarados:** «Ubicación no encontrada.»

**Referencias de pruebas, sin ejecución nueva:** [RestauranteInterfazBrowserTest](../../tests/Browser/RestauranteInterfazBrowserTest.php)

### TrasladarLote

**Fuente:** [app/Interactors/Inventario/Lotes/TrasladarLote.php](../../app/Interactors/Inventario/Lotes/TrasladarLote.php)

**Ficha o ámbito operativo:** [INVENTARIO-02](../inventario/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(
        int $loteId,
        int $destinoId,
        ?int $creadoPorId = null,
        ?string $referencia = null,
        ?string $notas = null,
        ?int $destinoDetalleId = null,
    ): void
```

**Dependencias de aplicación:** [ServicioTraslados](../../app/BusinessLogic/Inventario/Servicios/ServicioTraslados.php); [LoteTrasladado](../../app/Events/Inventario/LoteTrasladado.php); [Lote](../../app/Repository/Models/Inventario/Lote.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** transacción DB explícita

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

### VerificarCaducidades

**Fuente:** [app/Interactors/Inventario/Lotes/VerificarCaducidades.php](../../app/Interactors/Inventario/Lotes/VerificarCaducidades.php)

**Ficha o ámbito operativo:** [INVENTARIO-03](../inventario/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function execute(): void
public function ejecutar(): void
```

**Dependencias de aplicación:** [NotificadorInventario](../../app/Notifications/Inventario/NotificadorInventario.php); [Lote](../../app/Repository/Models/Inventario/Lote.php); [UbicacionRepositorioInterface](../../app/Repository/Persistencia/Catalogos/UbicacionRepositorioInterface.php); [LoteRepositorioInterface](../../app/Repository/Persistencia/Inventario/LoteRepositorioInterface.php); [MovimientoStockRepositorioInterface](../../app/Repository/Persistencia/Inventario/MovimientoStockRepositorioInterface.php); [StockRepositorioInterface](../../app/Repository/Persistencia/Inventario/StockRepositorioInterface.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** Consultar reglas y repositorios enlazados; no se infiere ausencia de controles.

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

### ConvertirItemAUbicaciones

**Fuente:** [app/Interactors/Inventario/Recepciones/ConvertirItemAUbicaciones.php](../../app/Interactors/Inventario/Recepciones/ConvertirItemAUbicaciones.php)

**Ficha o ámbito operativo:** [INVENTARIO-01](../inventario/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function execute(array $data): array
```

**Dependencias de aplicación:** [GeneradorEstructurasUbicacion](../../app/BusinessLogic/Inventario/Generadores/GeneradorEstructurasUbicacion.php); [Ubicacion](../../app/Repository/Models/Catalogos/Ubicacion.php); [ObtenerRecepcionItemConProducto](../../app/Repository/Queries/Compras/Recepciones/ObtenerRecepcionItemConProducto.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** transacción DB explícita

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

### RegistrarEntradaRecepcion

**Fuente:** [app/Interactors/Inventario/Recepciones/RegistrarEntradaRecepcion.php](../../app/Interactors/Inventario/Recepciones/RegistrarEntradaRecepcion.php)

**Ficha o ámbito operativo:** [INVENTARIO-01](../inventario/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(
        string $nuevoEstado,
        array $items,
        ?int $proveedorId = null,
        ?int $creadoPorId = null,
        array $decisionesDiscrepancia = []
    ): void
```

**Dependencias de aplicación:** [CreadorLoteRecepcion](../../app/BusinessLogic/Inventario/Servicios/CreadorLoteRecepcion.php); [IndividualizadorAutomaticoRecepcion](../../app/BusinessLogic/Inventario/Servicios/IndividualizadorAutomaticoRecepcion.php); [ReglasLotesRecepcion](../../app/BusinessLogic/Inventario/Validacion/ReglasLotesRecepcion.php); [EstadoIndividualizacion](../../app/Enums/Activos/EstadoIndividualizacion.php); [TipoProducto](../../app/Enums/Catalogos/TipoProducto.php); [EstadoLote](../../app/Enums/Inventario/EstadoLote.php); [RegistroIndividualizacionRepositorioInterface](../../app/Repository/Persistencia/Activos/RegistroIndividualizacionRepositorioInterface.php); [BuscarProductoPorId](../../app/Repository/Queries/Catalogos/BuscarProductoPorId.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** Consultar reglas y repositorios enlazados; no se infiere ausencia de controles.

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

### GenerarReporteInventario

**Fuente:** [app/Interactors/Inventario/Reportes/GenerarReporteInventario.php](../../app/Interactors/Inventario/Reportes/GenerarReporteInventario.php)

**Ficha o ámbito operativo:** [Inventario, lotes y almacenes](../inventario/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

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

**Dependencias de aplicación:** [GenerarReporteAlertasInventarioAction](../../app/Actions/Inventario/Reportes/GenerarReporteAlertasInventarioAction.php); [GenerarReporteCostoVentasInventarioAction](../../app/Actions/Inventario/Reportes/GenerarReporteCostoVentasInventarioAction.php); [GenerarReporteMermasYAjustesAction](../../app/Actions/Inventario/Reportes/GenerarReporteMermasYAjustesAction.php); [GenerarReporteMovimientosInventarioAction](../../app/Actions/Inventario/Reportes/GenerarReporteMovimientosInventarioAction.php); [GenerarReporteStockInventarioAction](../../app/Actions/Inventario/Reportes/GenerarReporteStockInventarioAction.php); [GenerarReporteTrazabilidadInventarioAction](../../app/Actions/Inventario/Reportes/GenerarReporteTrazabilidadInventarioAction.php); [GenerarReporteValorizacionInventarioAction](../../app/Actions/Inventario/Reportes/GenerarReporteValorizacionInventarioAction.php); [RegistrarAuditoriaReporte](../../app/Interactors/Reportes/RegistrarAuditoriaReporte.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** Consultar reglas y repositorios enlazados; no se infiere ausencia de controles.

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

### TrasladarEntreBodegas

**Fuente:** [app/Interactors/Inventario/TrasladarEntreBodegas.php](../../app/Interactors/Inventario/TrasladarEntreBodegas.php)

**Ficha o ámbito operativo:** [INVENTARIO-02](../inventario/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function execute(
        int $productoId,
        int $loteId,
        float $cantidad,
        int $origenId,
        int $destinoId,
        ?int $productoVarianteId = null,
        ?int $creadoPorId = null,
        ?string $referencia = null,
        ?string $notas = null,
        ?int $ubicacionDestinoDetalleId = null,
    ): void
```

**Dependencias de aplicación:** [ServicioTraslados](../../app/BusinessLogic/Inventario/Servicios/ServicioTraslados.php); [LoteRepositorioInterface](../../app/Repository/Persistencia/Inventario/LoteRepositorioInterface.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** transacción DB explícita

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

## Limpieza

### AgregarProductosACarrito

**Fuente:** [app/Interactors/Limpieza/Carrito/AgregarProductosACarrito.php](../../app/Interactors/Limpieza/Carrito/AgregarProductosACarrito.php)

**Ficha o ámbito operativo:** [LIMPIEZA-05](../limpieza/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function execute(int $carritoId, int $productoId, float $cantidad, ?int $productoVarianteId = null, ?int $loteId = null): void
public function ejecutar(int $carritoId, int $productoId, float $cantidad, ?int $productoVarianteId = null, ?int $loteId = null): void
```

**Dependencias de aplicación:** [ProductoRepositorioInterface](../../app/Repository/Persistencia/Catalogos/ProductoRepositorioInterface.php); [LimpiezaRepositorioInterface](../../app/Repository/Persistencia/Limpieza/LimpiezaRepositorioInterface.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** transacción DB explícita

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

### AsignarCarritoAEjecucion

**Fuente:** [app/Interactors/Limpieza/Carrito/AsignarCarritoAEjecucion.php](../../app/Interactors/Limpieza/Carrito/AsignarCarritoAEjecucion.php)

**Ficha o ámbito operativo:** [LIMPIEZA-04](../limpieza/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function execute(int $ejecucionId, int $carritoId): LimpiezaEjecucion
```

**Dependencias de aplicación:** [LimpiezaEjecucion](../../app/Repository/Models/Limpieza/LimpiezaEjecucion.php); [EjecucionLimpiezaRepositoryInterface](../../app/Repository/Persistencia/Limpieza/EjecucionLimpiezaRepositoryInterface.php); [BloquearCarritoParaLimpieza](../../app/Repository/Queries/Limpieza/Carrito/BloquearCarritoParaLimpieza.php); [ObtenerEjecucionLimpieza](../../app/Repository/Queries/Limpieza/Ejecucion/ObtenerEjecucionLimpieza.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** transacción DB explícita

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** [GestionCarritoTest](../../tests/Feature/Limpieza/GestionCarritoTest.php)

### AsignarColaboradorCarrito

**Fuente:** [app/Interactors/Limpieza/Carrito/AsignarColaboradorCarrito.php](../../app/Interactors/Limpieza/Carrito/AsignarColaboradorCarrito.php)

**Ficha o ámbito operativo:** [LIMPIEZA-04](../limpieza/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function execute(int $colaboradorId, int $carritoId, ?string $fecha = null): LimpiezaEjecucion
public function ejecutar(int $colaboradorId, int $carritoId, ?string $fecha = null): LimpiezaEjecucion
```

**Dependencias de aplicación:** [TipoUbicacion](../../app/Enums/Catalogos/TipoUbicacion.php); [LimpiezaEjecucion](../../app/Repository/Models/Limpieza/LimpiezaEjecucion.php); [UbicacionRepositorioInterface](../../app/Repository/Persistencia/Catalogos/UbicacionRepositorioInterface.php); [LimpiezaRepositorioInterface](../../app/Repository/Persistencia/Limpieza/LimpiezaRepositorioInterface.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** Consultar reglas y repositorios enlazados; no se infiere ausencia de controles.

**Rechazos literales declarados:** «No se encontró una tarea de limpieza activa o pendiente para el colaborador hoy.»

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

### CrearCarrito

**Fuente:** [app/Interactors/Limpieza/Carrito/CrearCarrito.php](../../app/Interactors/Limpieza/Carrito/CrearCarrito.php)

**Ficha o ámbito operativo:** [LIMPIEZA-04](../limpieza/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function execute(string $nombre, ?string $descripcion = null): Ubicacion
public function ejecutar(string $nombre, ?string $descripcion = null): Ubicacion
```

**Dependencias de aplicación:** [Ubicacion](../../app/Repository/Models/Catalogos/Ubicacion.php); [LimpiezaRepositorioInterface](../../app/Repository/Persistencia/Limpieza/LimpiezaRepositorioInterface.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** Consultar reglas y repositorios enlazados; no se infiere ausencia de controles.

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

### LiberarCarritoDeEjecucion

**Fuente:** [app/Interactors/Limpieza/Carrito/LiberarCarritoDeEjecucion.php](../../app/Interactors/Limpieza/Carrito/LiberarCarritoDeEjecucion.php)

**Ficha o ámbito operativo:** [LIMPIEZA-04](../limpieza/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function execute(LimpiezaEjecucion $ejecucion): LimpiezaEjecucion
```

**Dependencias de aplicación:** [LimpiezaEjecucion](../../app/Repository/Models/Limpieza/LimpiezaEjecucion.php); [EjecucionLimpiezaRepositoryInterface](../../app/Repository/Persistencia/Limpieza/EjecucionLimpiezaRepositoryInterface.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** Consultar reglas y repositorios enlazados; no se infiere ausencia de controles.

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** [GestionCarritoTest](../../tests/Feature/Limpieza/GestionCarritoTest.php)

### LiberarColaboradorCarrito

**Fuente:** [app/Interactors/Limpieza/Carrito/LiberarColaboradorCarrito.php](../../app/Interactors/Limpieza/Carrito/LiberarColaboradorCarrito.php)

**Ficha o ámbito operativo:** [LIMPIEZA-04](../limpieza/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function execute(int $colaboradorId, ?string $fecha = null): bool
public function ejecutar(int $colaboradorId, ?string $fecha = null): bool
```

**Dependencias de aplicación:** [LimpiezaRepositorioInterface](../../app/Repository/Persistencia/Limpieza/LimpiezaRepositorioInterface.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** Consultar reglas y repositorios enlazados; no se infiere ausencia de controles.

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

### ReabastecerCarrito

**Fuente:** [app/Interactors/Limpieza/Carrito/ReabastecerCarrito.php](../../app/Interactors/Limpieza/Carrito/ReabastecerCarrito.php)

**Ficha o ámbito operativo:** [LIMPIEZA-05](../limpieza/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function execute(int $bodegaOrigenId, int $carritoDestinoId, array $items, ?int $creadoPorId = null): void
```

**Dependencias de aplicación:** [ReabastecedorFefo](../../app/BusinessLogic/Inventario/Servicios/ReabastecedorFefo.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** transacción DB explícita

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

### RegistrarSalidaCarrito

**Fuente:** [app/Interactors/Limpieza/Carrito/RegistrarSalidaCarrito.php](../../app/Interactors/Limpieza/Carrito/RegistrarSalidaCarrito.php)

**Ficha o ámbito operativo:** [LIMPIEZA-05](../limpieza/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function execute(
        int $stockId,
        float $cantidad,
        int $carritoId,
        string $tipoSalida,
        ?int $ejecucionId,
        ?int $creadoPorId,
        ?string $notas,
    ): void
public function ejecutar(
        int $stockId,
        float $cantidad,
        int $carritoId,
        string $tipoSalida,
        ?int $ejecucionId,
        ?int $creadoPorId,
        ?string $notas,
    ): void
```

**Dependencias de aplicación:** [ServicioConsumos](../../app/BusinessLogic/Inventario/Servicios/ServicioConsumos.php); [LimpiezaRepositorioInterface](../../app/Repository/Persistencia/Limpieza/LimpiezaRepositorioInterface.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** transacción DB explícita; bloqueo explícito en este archivo

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

### TrasladarStockSeleccionadoCarrito

**Fuente:** [app/Interactors/Limpieza/Carrito/TrasladarStockSeleccionadoCarrito.php](../../app/Interactors/Limpieza/Carrito/TrasladarStockSeleccionadoCarrito.php)

**Ficha o ámbito operativo:** [LIMPIEZA-05](../limpieza/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function execute(
        int $stockId,
        float $cantidad,
        int $origenId,
        int $destinoId,
        ?int $creadoPorId,
        string $referencia,
        string $notas,
    ): void
public function ejecutar(
        int $stockId,
        float $cantidad,
        int $origenId,
        int $destinoId,
        ?int $creadoPorId,
        string $referencia,
        string $notas,
    ): void
```

**Dependencias de aplicación:** [TrasladarEntreBodegas](../../app/Interactors/Inventario/TrasladarEntreBodegas.php); [LimpiezaRepositorioInterface](../../app/Repository/Persistencia/Limpieza/LimpiezaRepositorioInterface.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** transacción DB explícita; bloqueo explícito en este archivo

**Rechazos literales declarados:** «La cantidad debe ser mayor a cero.»

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

### AsignarSolicitudLimpieza

**Fuente:** [app/Interactors/Limpieza/Ejecucion/AsignarSolicitudLimpieza.php](../../app/Interactors/Limpieza/Ejecucion/AsignarSolicitudLimpieza.php)

**Ficha o ámbito operativo:** [LIMPIEZA-02](../limpieza/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function execute(User $usuario, int $solicitudId): LimpiezaEjecucion
public function ejecutar(User $usuario, int $solicitudId): LimpiezaEjecucion
```

**Dependencias de aplicación:** [OperacionLimpiezaNoPermitida](../../app/BusinessLogic/Limpieza/Exceptions/OperacionLimpiezaNoPermitida.php); [EstadoLimpieza](../../app/Enums/Limpieza/EstadoLimpieza.php); [Colaborador](../../app/Repository/Models/Colaboradores/Colaborador.php); [LimpiezaEjecucion](../../app/Repository/Models/Limpieza/LimpiezaEjecucion.php); [SolicitudLimpieza](../../app/Repository/Models/Limpieza/SolicitudLimpieza.php); [User](../../app/Repository/Models/User.php); [LimpiezaRepositorioInterface](../../app/Repository/Persistencia/Limpieza/LimpiezaRepositorioInterface.php); [ResolverTurnoParaLimpiable](../../app/Repository/Queries/Limpieza/Ejecucion/ResolverTurnoParaLimpiable.php)

**Permisos literales en este archivo:** `page_GestionMesas`, `page_TableroLimpieza`

**Controles locales identificados:** transacción DB explícita

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** [AsignarSolicitudLimpiezaTest](../../tests/Feature/Limpieza/AsignarSolicitudLimpiezaTest.php)

### CompletarEjecucionAsignada

**Fuente:** [app/Interactors/Limpieza/Ejecucion/CompletarEjecucionAsignada.php](../../app/Interactors/Limpieza/Ejecucion/CompletarEjecucionAsignada.php)

**Ficha o ámbito operativo:** [LIMPIEZA-03](../limpieza/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function execute(
        int $ejecucionId,
        int $colaboradorId,
        array $checklist,
        string $observaciones,
        array $consumos,
        ?int $usuarioId = null,
    ): LimpiezaEjecucion
public function ejecutar(
        int $ejecucionId,
        int $colaboradorId,
        array $checklist,
        string $observaciones,
        array $consumos,
        ?int $usuarioId = null,
    ): LimpiezaEjecucion
```

**Dependencias de aplicación:** [TerminarLimpiezaData](../../app/BusinessLogic/Limpieza/Data/TerminarLimpiezaData.php); [OperacionLimpiezaNoPermitida](../../app/BusinessLogic/Limpieza/Exceptions/OperacionLimpiezaNoPermitida.php); [EstadoLimpieza](../../app/Enums/Limpieza/EstadoLimpieza.php); [LimpiezaEjecucion](../../app/Repository/Models/Limpieza/LimpiezaEjecucion.php); [ObtenerEjecucionParaActualizar](../../app/Repository/Queries/Limpieza/Ejecucion/ObtenerEjecucionParaActualizar.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** transacción DB explícita

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** [SeguridadTableroLimpiezaTest](../../tests/Feature/Limpieza/SeguridadTableroLimpiezaTest.php)

### FinalizarEjecucionLimpieza

**Fuente:** [app/Interactors/Limpieza/Ejecucion/FinalizarEjecucionLimpieza.php](../../app/Interactors/Limpieza/Ejecucion/FinalizarEjecucionLimpieza.php)

**Ficha o ámbito operativo:** [LIMPIEZA-03](../limpieza/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function finalizar(LimpiezaEjecucion $ejecucion, TerminarLimpiezaData $dto): void
```

**Dependencias de aplicación:** [ReabastecerItemData](../../app/BusinessLogic/Limpieza/Data/ReabastecerItemData.php); [ReabastecerUbicacionData](../../app/BusinessLogic/Limpieza/Data/ReabastecerUbicacionData.php); [TerminarLimpiezaData](../../app/BusinessLogic/Limpieza/Data/TerminarLimpiezaData.php); [EstadoLimpieza](../../app/Enums/Limpieza/EstadoLimpieza.php); [ReabastecerUbicacion](../../app/Interactors/Limpieza/Stock/ReabastecerUbicacion.php); [Ubicacion](../../app/Repository/Models/Catalogos/Ubicacion.php); [Espacio](../../app/Repository/Models/Espacios/Espacio.php); [Habitacion](../../app/Repository/Models/Habitaciones/Habitacion.php); [LimpiezaEjecucion](../../app/Repository/Models/Limpieza/LimpiezaEjecucion.php); [LimpiezaRepositorioInterface](../../app/Repository/Persistencia/Limpieza/LimpiezaRepositorioInterface.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** Consultar reglas y repositorios enlazados; no se infiere ausencia de controles.

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

### IniciarLimpieza

**Fuente:** [app/Interactors/Limpieza/Ejecucion/IniciarLimpieza.php](../../app/Interactors/Limpieza/Ejecucion/IniciarLimpieza.php)

**Ficha o ámbito operativo:** [LIMPIEZA-02](../limpieza/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function execute(IniciarLimpiezaData $dto): void
public function ejecutar(IniciarLimpiezaData $dto): void
```

**Dependencias de aplicación:** [IniciarLimpiezaData](../../app/BusinessLogic/Limpieza/Data/IniciarLimpiezaData.php); [EstadoEspacio](../../app/Enums/HabitacionesEspacios/EstadoEspacio.php); [EstadoLimpieza](../../app/Enums/Limpieza/EstadoLimpieza.php); [Espacio](../../app/Repository/Models/Espacios/Espacio.php); [Habitacion](../../app/Repository/Models/Habitaciones/Habitacion.php); [LimpiezaEjecucion](../../app/Repository/Models/Limpieza/LimpiezaEjecucion.php); [SolicitudLimpieza](../../app/Repository/Models/Limpieza/SolicitudLimpieza.php); [LimpiezaRepositorioInterface](../../app/Repository/Persistencia/Limpieza/LimpiezaRepositorioInterface.php); [BloquearCarritoParaLimpieza](../../app/Repository/Queries/Limpieza/Carrito/BloquearCarritoParaLimpieza.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** transacción DB explícita

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** [MesaTrazabilidadYLimpiezaTest](../../tests/Feature/Restaurante/MesaTrazabilidadYLimpiezaTest.php)

### ReclamarEIniciarLimpieza

**Fuente:** [app/Interactors/Limpieza/Ejecucion/ReclamarEIniciarLimpieza.php](../../app/Interactors/Limpieza/Ejecucion/ReclamarEIniciarLimpieza.php)

**Ficha o ámbito operativo:** [LIMPIEZA-02](../limpieza/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function execute(int $ejecucionId, int $colaboradorId, ?int $carritoId, ?int $usuarioId = null): LimpiezaEjecucion
public function ejecutar(int $ejecucionId, int $colaboradorId, ?int $carritoId, ?int $usuarioId = null): LimpiezaEjecucion
```

**Dependencias de aplicación:** [IniciarLimpiezaData](../../app/BusinessLogic/Limpieza/Data/IniciarLimpiezaData.php); [OperacionLimpiezaNoPermitida](../../app/BusinessLogic/Limpieza/Exceptions/OperacionLimpiezaNoPermitida.php); [EstadoLimpieza](../../app/Enums/Limpieza/EstadoLimpieza.php); [LimpiezaEjecucion](../../app/Repository/Models/Limpieza/LimpiezaEjecucion.php); [BloquearCarritoParaLimpieza](../../app/Repository/Queries/Limpieza/Carrito/BloquearCarritoParaLimpieza.php); [ObtenerEjecucionParaActualizar](../../app/Repository/Queries/Limpieza/Ejecucion/ObtenerEjecucionParaActualizar.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** transacción DB explícita

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** [SeguridadTableroLimpiezaTest](../../tests/Feature/Limpieza/SeguridadTableroLimpiezaTest.php)

### RegistrarSolicitudLimpieza

**Fuente:** [app/Interactors/Limpieza/Ejecucion/RegistrarSolicitudLimpieza.php](../../app/Interactors/Limpieza/Ejecucion/RegistrarSolicitudLimpieza.php)

**Ficha o ámbito operativo:** [LIMPIEZA-02](../limpieza/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function execute(
        mixed $limpiable,
        ?int $limpiableId = null,
        string $prioridad = 'normal',
        ?string $notas = null,
    ): SolicitudLimpieza
public function ejecutar(
        mixed $limpiable,
        ?int $limpiableId = null,
        string $prioridad = 'normal',
        ?string $notas = null,
    ): SolicitudLimpieza
```

**Dependencias de aplicación:** [EstadoEspacio](../../app/Enums/HabitacionesEspacios/EstadoEspacio.php); [EstadoLimpieza](../../app/Enums/Limpieza/EstadoLimpieza.php); [Ubicacion](../../app/Repository/Models/Catalogos/Ubicacion.php); [Espacio](../../app/Repository/Models/Espacios/Espacio.php); [Habitacion](../../app/Repository/Models/Habitaciones/Habitacion.php); [SolicitudLimpieza](../../app/Repository/Models/Limpieza/SolicitudLimpieza.php); [HabitacionRepositorioInterface](../../app/Repository/Persistencia/Habitaciones/HabitacionRepositorioInterface.php); [LimpiezaRepositorioInterface](../../app/Repository/Persistencia/Limpieza/LimpiezaRepositorioInterface.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** transacción DB explícita; bloqueo explícito en este archivo

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** [MesaTrazabilidadYLimpiezaTest](../../tests/Feature/Restaurante/MesaTrazabilidadYLimpiezaTest.php)

### TerminarLimpieza

**Fuente:** [app/Interactors/Limpieza/Ejecucion/TerminarLimpieza.php](../../app/Interactors/Limpieza/Ejecucion/TerminarLimpieza.php)

**Ficha o ámbito operativo:** [LIMPIEZA-03](../limpieza/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function execute(TerminarLimpiezaData $dto): void
public function ejecutar(TerminarLimpiezaData $dto): void
```

**Dependencias de aplicación:** [ActualizadorEstadoEspacioLimpieza](../../app/BusinessLogic/Limpieza/ActualizadorEstadoEspacioLimpieza.php); [TerminarLimpiezaData](../../app/BusinessLogic/Limpieza/Data/TerminarLimpiezaData.php); [EstadoLimpieza](../../app/Enums/Limpieza/EstadoLimpieza.php); [LimpiezaEjecucion](../../app/Repository/Models/Limpieza/LimpiezaEjecucion.php); [SolicitudLimpieza](../../app/Repository/Models/Limpieza/SolicitudLimpieza.php); [LimpiezaRepositorioInterface](../../app/Repository/Persistencia/Limpieza/LimpiezaRepositorioInterface.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** transacción DB explícita

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** [MesaTrazabilidadYLimpiezaTest](../../tests/Feature/Restaurante/MesaTrazabilidadYLimpiezaTest.php)

### EnviarALavanderia

**Fuente:** [app/Interactors/Limpieza/Lavanderia/EnviarALavanderia.php](../../app/Interactors/Limpieza/Lavanderia/EnviarALavanderia.php)

**Ficha o ámbito operativo:** [LIMPIEZA-06](../limpieza/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function execute(EnviarALavanderiaData $dto): void
public function ejecutar(EnviarALavanderiaData $dto): void
```

**Dependencias de aplicación:** [EnviarALavanderiaData](../../app/BusinessLogic/Limpieza/Data/EnviarALavanderiaData.php); [Ubicacion](../../app/Repository/Models/Catalogos/Ubicacion.php); [Espacio](../../app/Repository/Models/Espacios/Espacio.php); [Habitacion](../../app/Repository/Models/Habitaciones/Habitacion.php); [LavanderiaRepositorioInterface](../../app/Repository/Persistencia/Limpieza/LavanderiaRepositorioInterface.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** transacción DB explícita

**Rechazos literales declarados:** «Debe seleccionar al menos un item para enviar a lavandería.»

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

### RegistrarConsumoJornadaLavanderia

**Fuente:** [app/Interactors/Limpieza/Lavanderia/RegistrarConsumoJornadaLavanderia.php](../../app/Interactors/Limpieza/Lavanderia/RegistrarConsumoJornadaLavanderia.php)

**Ficha o ámbito operativo:** [LIMPIEZA-08](../limpieza/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function execute(
        int|array $ubicacionLavanderiaId,
        string $fechaJornada,
        string|int $turno,
        array $insumos,
        ?string $operadorNombre = null,
        ?float $kilosLavados = null,
        ?int $cargasLavadas = null,
        ?int $creadoPorId = null,
        ?string $observacionesGenerales = null,
        array $mermas = [],
    ): array
public function ejecutar(
        int|array $ubicacionLavanderiaId,
        string $fechaJornada,
        string|int $turno,
        array $insumos,
        ?string $operadorNombre = null,
        ?float $kilosLavados = null,
        ?int $cargasLavadas = null,
        ?int $creadoPorId = null,
        ?string $observacionesGenerales = null,
        array $mermas = [],
    ): array
```

**Dependencias de aplicación:** [FinalizarProcesosLavanderia](../../app/Actions/Limpieza/Lavanderia/FinalizarProcesosLavanderia.php); [LavanderiaRepositorioInterface](../../app/Repository/Persistencia/Limpieza/LavanderiaRepositorioInterface.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** transacción DB explícita

**Rechazos literales declarados:** «Debe seleccionar al menos un insumo con cantidad mayor a cero.»

**Referencias de pruebas, sin ejecución nueva:** [ConsumoJornadaLavanderiaTest](../../tests/Feature/Limpieza/ConsumoJornadaLavanderiaTest.php)

### RegistrarConsumoMermaLavanderia

**Fuente:** [app/Interactors/Limpieza/Lavanderia/RegistrarConsumoMermaLavanderia.php](../../app/Interactors/Limpieza/Lavanderia/RegistrarConsumoMermaLavanderia.php)

**Ficha o ámbito operativo:** [LIMPIEZA-08](../limpieza/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function execute(int $stockId, float $cantidad, int|array $lavanderiaId, ?int $creadoPorId, ?string $notas): void
public function ejecutar(int $stockId, float $cantidad, int|array $lavanderiaId, ?int $creadoPorId, ?string $notas): void
```

**Dependencias de aplicación:** [FinalizarProcesosLavanderia](../../app/Actions/Limpieza/Lavanderia/FinalizarProcesosLavanderia.php); [ServicioConsumos](../../app/BusinessLogic/Inventario/Servicios/ServicioConsumos.php); [LavanderiaRepositorioInterface](../../app/Repository/Persistencia/Limpieza/LavanderiaRepositorioInterface.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** transacción DB explícita; bloqueo explícito en este archivo

**Rechazos literales declarados:** «La cantidad a consumir debe ser mayor a cero.»

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

### RegistrarEntradaDirectaLavanderia

**Fuente:** [app/Interactors/Limpieza/Lavanderia/RegistrarEntradaDirectaLavanderia.php](../../app/Interactors/Limpieza/Lavanderia/RegistrarEntradaDirectaLavanderia.php)

**Ficha o ámbito operativo:** [LIMPIEZA-07](../limpieza/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function execute(
        int $productoVarianteId,
        float $cantidad,
        int $ubicacionLavanderiaId,
        ?int $creadoPorId,
        ?string $notas = null,
        ?string $tipoOrigen = null,
        ?int $origenId = null,
        ?int $loteId = null,
    ): void
public function ejecutar(
        int $productoVarianteId,
        float $cantidad,
        int $ubicacionLavanderiaId,
        ?int $creadoPorId,
        ?string $notas = null,
        ?string $tipoOrigen = null,
        ?int $origenId = null,
        ?int $loteId = null,
    ): void
public function ejecutarLote(
        array $items,
        int $ubicacionLavanderiaId,
        ?int $creadoPorId,
        ?string $notasGenerales = null,
        ?string $tipoOrigen = null,
        ?int $origenId = null,
    ): array
```

**Dependencias de aplicación:** [ProductoRepositorioInterface](../../app/Repository/Persistencia/Catalogos/ProductoRepositorioInterface.php); [LavanderiaRepositorioInterface](../../app/Repository/Persistencia/Limpieza/LavanderiaRepositorioInterface.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** transacción DB explícita

**Rechazos literales declarados:** «La cantidad a ingresar debe ser mayor a cero.»; «Debe ingresar al menos un producto con cantidad mayor a cero.»

**Referencias de pruebas, sin ejecución nueva:** [EntradaDirectaLavanderiaTest](../../tests/Feature/Limpieza/EntradaDirectaLavanderiaTest.php)

### RegistrarEntradaInsumosLavanderia

**Fuente:** [app/Interactors/Limpieza/Lavanderia/RegistrarEntradaInsumosLavanderia.php](../../app/Interactors/Limpieza/Lavanderia/RegistrarEntradaInsumosLavanderia.php)

**Ficha o ámbito operativo:** [LIMPIEZA-07](../limpieza/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function execute(
        string $tipoOrigen,
        array $items,
        int|array $ubicacionLavanderiaId,
        ?int $bodegaOrigenId = null,
        ?int $creadoPorId = null,
        ?string $documentoReferencia = null,
        ?string $notasGenerales = null,
    ): array
public function ejecutar(
        string $tipoOrigen,
        array $items,
        int|array $ubicacionLavanderiaId,
        ?int $bodegaOrigenId = null,
        ?int $creadoPorId = null,
        ?string $documentoReferencia = null,
        ?string $notasGenerales = null,
    ): array
```

**Dependencias de aplicación:** [ProductoRepositorioInterface](../../app/Repository/Persistencia/Catalogos/ProductoRepositorioInterface.php); [UbicacionRepositorioInterface](../../app/Repository/Persistencia/Catalogos/UbicacionRepositorioInterface.php); [LavanderiaRepositorioInterface](../../app/Repository/Persistencia/Limpieza/LavanderiaRepositorioInterface.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** transacción DB explícita

**Rechazos literales declarados:** «Ubicación de lavandería no válida.»; «Debe ingresar al menos un insumo con cantidad mayor a cero.»; «Debe seleccionar el almacén / bodega de origen.»

**Referencias de pruebas, sin ejecución nueva:** [EntradaInsumosLavanderiaTest](../../tests/Feature/Limpieza/EntradaInsumosLavanderiaTest.php)

### ReponerDesdeLavanderia

**Fuente:** [app/Interactors/Limpieza/Lavanderia/ReponerDesdeLavanderia.php](../../app/Interactors/Limpieza/Lavanderia/ReponerDesdeLavanderia.php)

**Ficha o ámbito operativo:** [LIMPIEZA-06](../limpieza/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function execute(
        int $stockId,
        float $cantidad,
        int|array $ubicacionLavanderiaId,
        string $tipoDestino,
        int $destinoId,
        ?int $creadoPorId,
    ): void
public function ejecutar(
        int $stockId,
        float $cantidad,
        int|array $ubicacionLavanderiaId,
        string $tipoDestino,
        int $destinoId,
        ?int $creadoPorId,
    ): void
```

**Dependencias de aplicación:** [FinalizarProcesosLavanderia](../../app/Actions/Limpieza/Lavanderia/FinalizarProcesosLavanderia.php); [ServicioConsumos](../../app/BusinessLogic/Inventario/Servicios/ServicioConsumos.php); [Ubicacion](../../app/Repository/Models/Catalogos/Ubicacion.php); [Espacio](../../app/Repository/Models/Espacios/Espacio.php); [Habitacion](../../app/Repository/Models/Habitaciones/Habitacion.php); [LavanderiaRepositorioInterface](../../app/Repository/Persistencia/Limpieza/LavanderiaRepositorioInterface.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** transacción DB explícita; bloqueo explícito en este archivo

**Rechazos literales declarados:** «La cantidad a reponer debe ser mayor a cero.»

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

### EnviarRecordatorios

**Fuente:** [app/Interactors/Limpieza/Procesos/EnviarRecordatorios.php](../../app/Interactors/Limpieza/Procesos/EnviarRecordatorios.php)

**Ficha o ámbito operativo:** [LIMPIEZA-01](../limpieza/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function execute(): array
public function ejecutar(): array
```

**Dependencias de aplicación:** [ResolverDestinatarios](../../app/BusinessLogic/Limpieza/ResolverDestinatarios.php); [NotificadorLimpieza](../../app/Notifications/Limpieza/NotificadorLimpieza.php); [LimpiezaEjecucion](../../app/Repository/Models/Limpieza/LimpiezaEjecucion.php); [LimpiezaRepositorioInterface](../../app/Repository/Persistencia/Limpieza/LimpiezaRepositorioInterface.php); [ObtenerUsuariosPorPersonaIds](../../app/Repository/Queries/Limpieza/ObtenerUsuariosPorPersonaIds.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** Consultar reglas y repositorios enlazados; no se infiere ausencia de controles.

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

### MaterializarEjecuciones

**Fuente:** [app/Interactors/Limpieza/Procesos/MaterializarEjecuciones.php](../../app/Interactors/Limpieza/Procesos/MaterializarEjecuciones.php)

**Ficha o ámbito operativo:** [LIMPIEZA-01](../limpieza/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function execute(?string $fechaInput = null): array
public function ejecutar(?string $fechaInput = null): array
public function ejecutarHorario(int $horarioId, ?string $fechaInput = null): array
```

**Dependencias de aplicación:** [ResolverDestinatarios](../../app/BusinessLogic/Limpieza/ResolverDestinatarios.php); [EstadoLimpieza](../../app/Enums/Limpieza/EstadoLimpieza.php); [NotificadorLimpieza](../../app/Notifications/Limpieza/NotificadorLimpieza.php); [LimpiezaHorario](../../app/Repository/Models/Limpieza/LimpiezaHorario.php); [LimpiezaRepositorioInterface](../../app/Repository/Persistencia/Limpieza/LimpiezaRepositorioInterface.php); [ObtenerUsuariosPorPersonaIds](../../app/Repository/Queries/Limpieza/ObtenerUsuariosPorPersonaIds.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** Consultar reglas y repositorios enlazados; no se infiere ausencia de controles.

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

### ProcesarAdicionalesLimpieza

**Fuente:** [app/Interactors/Limpieza/Procesos/ProcesarAdicionalesLimpieza.php](../../app/Interactors/Limpieza/Procesos/ProcesarAdicionalesLimpieza.php)

**Ficha o ámbito operativo:** [LIMPIEZA-03](../limpieza/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function execute(LimpiezaEjecucion $ejecucion, array $data, ?int $carritoId, string $tipoDestino, ?int $usuarioId): void
public function ejecutar(LimpiezaEjecucion $ejecucion, array $data, ?int $carritoId, string $tipoDestino, ?int $usuarioId): void
```

**Dependencias de aplicación:** [ReabastecerItemData](../../app/BusinessLogic/Limpieza/Data/ReabastecerItemData.php); [ReabastecerUbicacionData](../../app/BusinessLogic/Limpieza/Data/ReabastecerUbicacionData.php); [ReabastecerUbicacion](../../app/Interactors/Limpieza/Stock/ReabastecerUbicacion.php); [LimpiezaEjecucion](../../app/Repository/Models/Limpieza/LimpiezaEjecucion.php); [LimpiezaRepositorioInterface](../../app/Repository/Persistencia/Limpieza/LimpiezaRepositorioInterface.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** Consultar reglas y repositorios enlazados; no se infiere ausencia de controles.

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

### ProcesarBlancosLimpieza

**Fuente:** [app/Interactors/Limpieza/Procesos/ProcesarBlancosLimpieza.php](../../app/Interactors/Limpieza/Procesos/ProcesarBlancosLimpieza.php)

**Ficha o ámbito operativo:** [LIMPIEZA-03](../limpieza/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function execute(LimpiezaEjecucion $ejecucion, array $data, ?int $carritoId, string $tipoDestino, ?int $usuarioId): array
public function ejecutar(LimpiezaEjecucion $ejecucion, array $data, ?int $carritoId, string $tipoDestino, ?int $usuarioId): array
```

**Dependencias de aplicación:** [LimpiezaEjecucion](../../app/Repository/Models/Limpieza/LimpiezaEjecucion.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** Consultar reglas y repositorios enlazados; no se infiere ausencia de controles.

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

### ProcesarConsumosLimpieza

**Fuente:** [app/Interactors/Limpieza/Procesos/ProcesarConsumosLimpieza.php](../../app/Interactors/Limpieza/Procesos/ProcesarConsumosLimpieza.php)

**Ficha o ámbito operativo:** [LIMPIEZA-03](../limpieza/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function execute(LimpiezaEjecucion $ejecucion, array $data, ?int $usuarioId, ?int $carritoId, string $tipoDestino): void
public function ejecutar(LimpiezaEjecucion $ejecucion, array $data, ?int $usuarioId, ?int $carritoId, string $tipoDestino): void
```

**Dependencias de aplicación:** [ProcesadorConsumoAmenities](../../app/BusinessLogic/Limpieza/ProcesadorConsumoAmenities.php); [LimpiezaEjecucion](../../app/Repository/Models/Limpieza/LimpiezaEjecucion.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** Consultar reglas y repositorios enlazados; no se infiere ausencia de controles.

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

### ProcesarEnvioBlancos

**Fuente:** [app/Interactors/Limpieza/Procesos/ProcesarEnvioBlancos.php](../../app/Interactors/Limpieza/Procesos/ProcesarEnvioBlancos.php)

**Ficha o ámbito operativo:** [LIMPIEZA-06](../limpieza/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function procesar(array $blancosEnviar, string $tipoDestino, ?int $usuarioId, int $ejecucionId): void
```

**Dependencias de aplicación:** [EnviarALavanderiaData](../../app/BusinessLogic/Limpieza/Data/EnviarALavanderiaData.php); [EnviarLavanderiaItemData](../../app/BusinessLogic/Limpieza/Data/EnviarLavanderiaItemData.php); [EnviarALavanderia](../../app/Interactors/Limpieza/Lavanderia/EnviarALavanderia.php); [UbicacionRepositorioInterface](../../app/Repository/Persistencia/Catalogos/UbicacionRepositorioInterface.php); [LimpiezaRepositorioInterface](../../app/Repository/Persistencia/Limpieza/LimpiezaRepositorioInterface.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** bloqueo explícito en este archivo

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

### ProcesarInsumosLimpieza

**Fuente:** [app/Interactors/Limpieza/Procesos/ProcesarInsumosLimpieza.php](../../app/Interactors/Limpieza/Procesos/ProcesarInsumosLimpieza.php)

**Ficha o ámbito operativo:** [LIMPIEZA-03](../limpieza/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function execute(LimpiezaEjecucion $ejecucion, array $data, int $carritoId, ?int $usuarioId): void
public function ejecutar(LimpiezaEjecucion $ejecucion, array $data, int $carritoId, ?int $usuarioId): void
```

**Dependencias de aplicación:** [RegistrarConsumoInsumoLimpieza](../../app/Interactors/Limpieza/Stock/RegistrarConsumoInsumoLimpieza.php); [LimpiezaEjecucion](../../app/Repository/Models/Limpieza/LimpiezaEjecucion.php); [ProductoRepositorioInterface](../../app/Repository/Persistencia/Catalogos/ProductoRepositorioInterface.php); [LimpiezaRepositorioInterface](../../app/Repository/Persistencia/Limpieza/LimpiezaRepositorioInterface.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** Consultar reglas y repositorios enlazados; no se infiere ausencia de controles.

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

### ProcesarOperacionLimpieza

**Fuente:** [app/Interactors/Limpieza/Procesos/ProcesarOperacionLimpieza.php](../../app/Interactors/Limpieza/Procesos/ProcesarOperacionLimpieza.php)

**Ficha o ámbito operativo:** [LIMPIEZA-03](../limpieza/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function execute(int $ejecucionId, array $data, ?int $usuarioId = null): void
public function ejecutar(int $ejecucionId, array $data, ?int $usuarioId = null): void
```

**Dependencias de aplicación:** [EstadoEspacio](../../app/Enums/HabitacionesEspacios/EstadoEspacio.php); [EstadoLimpieza](../../app/Enums/Limpieza/EstadoLimpieza.php); [FaltanteReposicionDetectado](../../app/Events/Limpieza/FaltanteReposicionDetectado.php); [Ubicacion](../../app/Repository/Models/Catalogos/Ubicacion.php); [Espacio](../../app/Repository/Models/Espacios/Espacio.php); [Habitacion](../../app/Repository/Models/Habitaciones/Habitacion.php); [LimpiezaRepositorioInterface](../../app/Repository/Persistencia/Limpieza/LimpiezaRepositorioInterface.php); [ObtenerCarritoAsignado](../../app/Repository/Queries/Limpieza/Carrito/ObtenerCarritoAsignado.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** transacción DB explícita; bloqueo explícito en este archivo

**Rechazos literales declarados:** «Tipo de limpiable inválido»

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

### ProcesarReposicionBlancos

**Fuente:** [app/Interactors/Limpieza/Procesos/ProcesarReposicionBlancos.php](../../app/Interactors/Limpieza/Procesos/ProcesarReposicionBlancos.php)

**Ficha o ámbito operativo:** [LIMPIEZA-06](../limpieza/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function procesar(array $blancosReponer, ?int $carritoId, string $tipoDestino, int $destinoId, ?int $usuarioId, int $ejecucionId): array
```

**Dependencias de aplicación:** [ReabastecerItemData](../../app/BusinessLogic/Limpieza/Data/ReabastecerItemData.php); [ReabastecerUbicacionData](../../app/BusinessLogic/Limpieza/Data/ReabastecerUbicacionData.php); [ReabastecerUbicacion](../../app/Interactors/Limpieza/Stock/ReabastecerUbicacion.php); [LimpiezaRepositorioInterface](../../app/Repository/Persistencia/Limpieza/LimpiezaRepositorioInterface.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** bloqueo explícito en este archivo

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

### ProcesarReposicionConsumos

**Fuente:** [app/Interactors/Limpieza/Procesos/ProcesarReposicionConsumos.php](../../app/Interactors/Limpieza/Procesos/ProcesarReposicionConsumos.php)

**Ficha o ámbito operativo:** [LIMPIEZA-06](../limpieza/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function procesar(array $consumosReponer, ?int $carritoId, string $tipoDestino, int $destinoId, ?int $usuarioId, int $ejecucionId): void
```

**Dependencias de aplicación:** [ReabastecerItemData](../../app/BusinessLogic/Limpieza/Data/ReabastecerItemData.php); [ReabastecerUbicacionData](../../app/BusinessLogic/Limpieza/Data/ReabastecerUbicacionData.php); [ReabastecerUbicacion](../../app/Interactors/Limpieza/Stock/ReabastecerUbicacion.php); [LimpiezaRepositorioInterface](../../app/Repository/Persistencia/Limpieza/LimpiezaRepositorioInterface.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** bloqueo explícito en este archivo

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

### ProcesarSustitucionesLimpieza

**Fuente:** [app/Interactors/Limpieza/Procesos/ProcesarSustitucionesLimpieza.php](../../app/Interactors/Limpieza/Procesos/ProcesarSustitucionesLimpieza.php)

**Ficha o ámbito operativo:** [LIMPIEZA-03](../limpieza/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function execute(LimpiezaEjecucion $ejecucion, array $data, ?int $carritoId, ?int $usuarioId): void
public function ejecutar(LimpiezaEjecucion $ejecucion, array $data, ?int $carritoId, ?int $usuarioId): void
```

**Dependencias de aplicación:** [ConsumirStock](../../app/Interactors/Inventario/ConsumirStock.php); [LimpiezaEjecucion](../../app/Repository/Models/Limpieza/LimpiezaEjecucion.php); [ProductoRepositorioInterface](../../app/Repository/Persistencia/Catalogos/ProductoRepositorioInterface.php); [LimpiezaRepositorioInterface](../../app/Repository/Persistencia/Limpieza/LimpiezaRepositorioInterface.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** Consultar reglas y repositorios enlazados; no se infiere ausencia de controles.

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

### ReabastecerUbicacion

**Fuente:** [app/Interactors/Limpieza/Stock/ReabastecerUbicacion.php](../../app/Interactors/Limpieza/Stock/ReabastecerUbicacion.php)

**Ficha o ámbito operativo:** [LIMPIEZA-05](../limpieza/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function execute(ReabastecerUbicacionData $dto): void
public function ejecutar(ReabastecerUbicacionData $dto): void
```

**Dependencias de aplicación:** [ReabastecerUbicacionData](../../app/BusinessLogic/Limpieza/Data/ReabastecerUbicacionData.php); [ConsumirStock](../../app/Interactors/Inventario/ConsumirStock.php); [Ubicacion](../../app/Repository/Models/Catalogos/Ubicacion.php); [Espacio](../../app/Repository/Models/Espacios/Espacio.php); [Habitacion](../../app/Repository/Models/Habitaciones/Habitacion.php); [ProductoRepositorioInterface](../../app/Repository/Persistencia/Catalogos/ProductoRepositorioInterface.php); [LavanderiaRepositorioInterface](../../app/Repository/Persistencia/Limpieza/LavanderiaRepositorioInterface.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** transacción DB explícita

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

### RegistrarConsumoInsumoLimpieza

**Fuente:** [app/Interactors/Limpieza/Stock/RegistrarConsumoInsumoLimpieza.php](../../app/Interactors/Limpieza/Stock/RegistrarConsumoInsumoLimpieza.php)

**Ficha o ámbito operativo:** [LIMPIEZA-05](../limpieza/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function execute(int $carritoId, int $productoId, float $cantidad, ?int $productoVarianteId = null, ?int $ejecucionId = null, ?int $creadoPorId = null): void
public function ejecutar(int $carritoId, int $productoId, float $cantidad, ?int $productoVarianteId = null, ?int $ejecucionId = null, ?int $creadoPorId = null): void
```

**Dependencias de aplicación:** [ConsumirStock](../../app/Interactors/Inventario/ConsumirStock.php); [ProductoRepositorioInterface](../../app/Repository/Persistencia/Catalogos/ProductoRepositorioInterface.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** Consultar reglas y repositorios enlazados; no se infiere ausencia de controles.

**Rechazos literales declarados:** «La cantidad a consumir debe ser mayor a cero.»

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

## Promociones

### GenerarCodigoPromocion

**Fuente:** [app/Interactors/Promociones/GenerarCodigoPromocion.php](../../app/Interactors/Promociones/GenerarCodigoPromocion.php)

**Ficha o ámbito operativo:** [Promociones y paquetes](../promociones/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(): string
```

**Dependencias de aplicación:** [GenerarCorrelativoCodigoAction](../../app/Actions/Shared/GenerarCorrelativoCodigoAction.php); [Promocion](../../app/Repository/Models/Promociones/Promocion.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** Consultar reglas y repositorios enlazados; no se infiere ausencia de controles.

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

### ObtenerPromociones

**Fuente:** [app/Interactors/Promociones/ObtenerPromociones.php](../../app/Interactors/Promociones/ObtenerPromociones.php)

**Ficha o ámbito operativo:** [PROMOCIONES-01](../promociones/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(?string $categoria = null, ?string $busqueda = null): array
public function categorias(): array
```

**Dependencias de aplicación:** [PromocionPresenter](../../app/Presenters/Promociones/PromocionPresenter.php); [ObtenerPromocionesPublicasQuery](../../app/Repository/Queries/Promociones/ObtenerPromocionesPublicasQuery.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** Consultar reglas y repositorios enlazados; no se infiere ausencia de controles.

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

### ReservarPromocionPublica

**Fuente:** [app/Interactors/Promociones/ReservarPromocionPublica.php](../../app/Interactors/Promociones/ReservarPromocionPublica.php)

**Ficha o ámbito operativo:** [PROMOCIONES-02](../promociones/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(int $promocionId, array $datos): array
```

**Dependencias de aplicación:** [ValidarPeriodoPromocion](../../app/BusinessLogic/Promociones/ValidarPeriodoPromocion.php); [ValidarPromocionReserva](../../app/BusinessLogic/Promociones/ValidarPromocionReserva.php); [TipoEspacio](../../app/Enums/HabitacionesEspacios/TipoEspacio.php); [CrearReserva](../../app/Interactors/Reservas/Gestion/CrearReserva.php); [CrearReservaMesaPublica](../../app/Interactors/Restaurante/Mesas/CrearReservaMesaPublica.php); [RegistrarClienteRapido](../../app/Interactors/Restaurante/Pedidos/RegistrarClienteRapido.php); [Espacio](../../app/Repository/Models/Espacios/Espacio.php); [Habitacion](../../app/Repository/Models/Habitaciones/Habitacion.php); [Plato](../../app/Repository/Models/Restaurante/Plato.php); [Servicio](../../app/Repository/Models/Servicios/Servicio.php); [ObtenerOpcionesReservaPromocionQuery](../../app/Repository/Queries/Promociones/ObtenerOpcionesReservaPromocionQuery.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** transacción DB explícita

**Rechazos literales declarados:** «La selección ya no está disponible para esta promoción.»; «Selecciona la fecha de salida de la habitación.»

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

### SincronizarGaleriaPromocion

**Fuente:** [app/Interactors/Promociones/SincronizarGaleriaPromocion.php](../../app/Interactors/Promociones/SincronizarGaleriaPromocion.php)

**Ficha o ámbito operativo:** [PROMOCIONES-01](../promociones/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(Promocion $promocion, array $imageUrls): void
```

**Dependencias de aplicación:** [Promocion](../../app/Repository/Models/Promociones/Promocion.php); [PromocionRepositorioInterface](../../app/Repository/Persistencia/Promociones/PromocionRepositorioInterface.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** Consultar reglas y repositorios enlazados; no se infiere ausencia de controles.

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

## Publico

### ObtenerPagoPublico

**Fuente:** [app/Interactors/Publico/ObtenerPagoPublico.php](../../app/Interactors/Publico/ObtenerPagoPublico.php)

**Ficha o ámbito operativo:** [PUBLICO-03](../publico/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function sinReserva(): array
public function paraReserva(Reserva $reserva): array
```

**Dependencias de aplicación:** [Reserva](../../app/Repository/Models/Reservas/Reserva.php); [Servicio](../../app/Repository/Models/Servicios/Servicio.php); [ObtenerHabitacionDetalleWebQuery](../../app/Repository/Queries/Habitaciones/ObtenerHabitacionDetalleWebQuery.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** Consultar reglas y repositorios enlazados; no se infiere ausencia de controles.

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

## Reportes

### GenerarReporteFinanciero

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

**Aceptación y alcance:** [implementación de prioridades altas](implementacion-prioridades-altas-2026-12-02.md). Pruebas: [PrioridadesFinancierasTest](../../tests/Feature/Facturacion/PrioridadesFinancierasTest.php). No se declara aceptación de todos los flujos por esta referencia.

**Controles:** consultar la cadena enlazada y la Policy del punto de entrada. Anulación/nota son atómicas; autorización financiera se centraliza y revalida en el job. Los otros casos mantienen sus propias reglas.

### RegistrarAuditoriaReporte

**Fuente:** [app/Interactors/Reportes/RegistrarAuditoriaReporte.php](../../app/Interactors/Reportes/RegistrarAuditoriaReporte.php)

**Ficha o ámbito operativo:** [Reportes](../reportes/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(string $tipoReporte, array $parametros = [], ?string $rutaArchivo = null, ?int $usuarioId = null): void
```

**Dependencias de aplicación:** [ReporteRepositorioInterface](../../app/Repository/Persistencia/Shared/ReporteRepositorioInterface.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** Consultar reglas y repositorios enlazados; no se infiere ausencia de controles.

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

### GenerarReporteReserva

**Fuente:** [app/Interactors/Reportes/Reservas/GenerarReporteReserva.php](../../app/Interactors/Reportes/Reservas/GenerarReporteReserva.php)

**Ficha o ámbito operativo:** [Reportes](../reportes/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(string $reportName, array $params = []): Response
public function execute(string $reportName, array $params = []): Response
public function ocupacionPdf(string $fechaInicio, string $fechaFin, ?string $estado, ?string $formatoPagina = null): Response
public function ventasIngresosPdf(string $fechaInicio, string $fechaFin, ?string $tipoPago, ?string $formatoPagina = null): Response
public function reservasEstadoPdf(string $fechaInicio, string $fechaFin, ?string $estado, ?string $formatoPagina = null): Response
public function huespedesPdf(?string $formatoPagina = null): Response
public function rendimientoHabitacionesPdf(?string $formatoPagina = null): Response
```

**Dependencias de aplicación:** [RegistrarAuditoriaReporte](../../app/Interactors/Reportes/RegistrarAuditoriaReporte.php); [Reserva](../../app/Repository/Models/Reservas/Reserva.php); [HuespedesQuery](../../app/Repository/Queries/Reportes/HuespedesQuery.php); [RendimientoHabitacionesQuery](../../app/Repository/Queries/Reportes/RendimientoHabitacionesQuery.php); [ReservasOcupacionQuery](../../app/Repository/Queries/Reportes/ReservasOcupacionQuery.php); [HotelInfo](../../app/Support/Barcode/Support/HotelInfo.php); [FormatoPagina](../../app/Support/Barcode/Support/Pdf/FormatoPagina.php); [LayoutPdf](../../app/Support/Barcode/Support/Pdf/LayoutPdf.php); [TiposReporte](../../app/Support/Barcode/Support/Pdf/TiposReporte.php); [ReportePaginador](../../app/Support/Barcode/Support/ReportePaginador.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** Consultar reglas y repositorios enlazados; no se infiere ausencia de controles.

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

## Reservas

### SolicitarServicioEstancia

**Fuente:** [app/Interactors/Reservas/Estancias/SolicitarServicioEstancia.php](../../app/Interactors/Reservas/Estancias/SolicitarServicioEstancia.php)

**Ficha o ámbito operativo:** [CLIENTES-03](../clientes/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(array $datos): ReservaDetalle|array
```

**Dependencias de aplicación:** [ControlDisponibilidad](../../app/Enums/Reservas/ControlDisponibilidad.php); [EstadoReservaDetalle](../../app/Enums/Reservas/EstadoReservaDetalle.php); [OrigenReservaDetalle](../../app/Enums/Reservas/OrigenReservaDetalle.php); [EstadoGeneral](../../app/Enums/Shared/EstadoGeneral.php); [SincronizarCuentaReserva](../../app/Interactors/Reservas/Operaciones/SincronizarCuentaReserva.php); [CuentaDetalle](../../app/Repository/Models/Cuentas/CuentaDetalle.php); [RecursoReservable](../../app/Repository/Models/Reservas/RecursoReservable.php); [ReservaDetalle](../../app/Repository/Models/Reservas/ReservaDetalle.php); [CuentaRepositorioInterface](../../app/Repository/Persistencia/Cuentas/CuentaRepositorioInterface.php); [ReservaRepositorioInterface](../../app/Repository/Persistencia/Reservas/ReservaRepositorioInterface.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** bloqueo explícito en este archivo

**Rechazos literales declarados:** «No hay una cuenta activa asignada a la estancia.»

**Referencias de pruebas, sin ejecución nueva:** [SolicitarServicioEstanciaTest](../../tests/Feature/Estancias/SolicitarServicioEstanciaTest.php); [FlujosPortalTest](../../tests/Feature/Portal/FlujosPortalTest.php)

### ActualizarReserva

**Fuente:** [app/Interactors/Reservas/Gestion/ActualizarReserva.php](../../app/Interactors/Reservas/Gestion/ActualizarReserva.php)

**Ficha o ámbito operativo:** [RESERVAS-03](../reservas/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function cotizar(Reserva $reserva, array $datos): array
public function ejecutar(Reserva $reserva, array $datos): Reserva
```

**Dependencias de aplicación:** [CalcularPeriodoReserva](../../app/BusinessLogic/Reservas/Calculos/CalcularPeriodoReserva.php); [CalcularResumenRestauranteLogica](../../app/BusinessLogic/Reservas/Calculos/CalcularResumenRestauranteLogica.php); [ResolverIdEntidadPrincipal](../../app/BusinessLogic/Reservas/Resolutores/ResolverIdEntidadPrincipal.php); [ConstruirBitacoraReserva](../../app/BusinessLogic/Reservas/Support/ConstruirBitacoraReserva.php); [LeerDatoReserva](../../app/BusinessLogic/Reservas/Support/LeerDatoReserva.php); [ValidarDisponibilidadRecursoLote](../../app/BusinessLogic/Reservas/Validaciones/ValidarDisponibilidadRecursoLote.php); [ValidarFechasReserva](../../app/BusinessLogic/Reservas/Validaciones/ValidarFechasReserva.php); [ValidarSeleccionAdicionales](../../app/BusinessLogic/Reservas/Validaciones/ValidarSeleccionAdicionales.php); [TipoCuenta](../../app/Enums/Cuentas/TipoCuenta.php); [ControlDisponibilidad](../../app/Enums/Reservas/ControlDisponibilidad.php); [EstadoRecursoReservable](../../app/Enums/Reservas/EstadoRecursoReservable.php); [EstadoReserva](../../app/Enums/Reservas/EstadoReserva.php); [EstadoReservaDetalle](../../app/Enums/Reservas/EstadoReservaDetalle.php); [TipoPagoReserva](../../app/Enums/Reservas/TipoPagoReserva.php); [TipoReserva](../../app/Enums/Reservas/TipoReserva.php); [AbrirCuenta](../../app/Interactors/Cuentas/Gestion/AbrirCuenta.php); [SincronizarCuentaReserva](../../app/Interactors/Reservas/Operaciones/SincronizarCuentaReserva.php); [RecursoReservable](../../app/Repository/Models/Reservas/RecursoReservable.php); [Reserva](../../app/Repository/Models/Reservas/Reserva.php); [ReservaDetalle](../../app/Repository/Models/Reservas/ReservaDetalle.php); [AcompanantesReservaRepositorio](../../app/Repository/Persistencia/Reservas/AcompanantesReservaRepositorio.php); [ReservaRepositorioInterface](../../app/Repository/Persistencia/Reservas/ReservaRepositorioInterface.php); [ObtenerCuentaReservaQuery](../../app/Repository/Queries/Cuentas/ObtenerCuentaReservaQuery.php); [CalcularVistaPreviaFinancieraReservaQuery](../../app/Repository/Queries/Reservas/CalcularVistaPreviaFinancieraReservaQuery.php); [DisponibilidadRecursoQuery](../../app/Repository/Queries/Reservas/DisponibilidadRecursoQuery.php); [ObtenerTarifasReservaQuery](../../app/Repository/Queries/Reservas/ObtenerTarifasReservaQuery.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** transacción DB explícita; bloqueo explícito en este archivo

**Rechazos literales declarados:** «La reserva no tiene una moneda configurada.»; «El recurso solicitado no está disponible.»; «La habitación no tiene capacidad para los huéspedes solicitados.»; «No se pueden modificar los recursos de una reserva que ya fue completada o cancelada.»; «El recurso principal seleccionado no está disponible en el periodo indicado.»

**Referencias de pruebas, sin ejecución nueva:** [ActualizarReservaTest](../../tests/Feature/Reservas/ActualizarReservaTest.php); [HabitacionesAdicionalesReservaTest](../../tests/Feature/Reservas/HabitacionesAdicionalesReservaTest.php)

### CambiarEstadoReserva

**Fuente:** [app/Interactors/Reservas/Gestion/CambiarEstadoReserva.php](../../app/Interactors/Reservas/Gestion/CambiarEstadoReserva.php)

**Ficha o ámbito operativo:** [RESERVAS-03](../reservas/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(
        Reserva $reserva,
        EstadoReserva $estado,
        ?int $usuarioId,
        string $motivo,
    ): void
```

**Dependencias de aplicación:** [ValidarTransicionEstadoReserva](../../app/BusinessLogic/Reservas/Validaciones/ValidarTransicionEstadoReserva.php); [EstadoReserva](../../app/Enums/Reservas/EstadoReserva.php); [Reserva](../../app/Repository/Models/Reservas/Reserva.php); [ReservaRepositorioInterface](../../app/Repository/Persistencia/Reservas/ReservaRepositorioInterface.php); [ObtenerReservaBloqueadaQuery](../../app/Repository/Queries/Reservas/ObtenerReservaBloqueadaQuery.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** transacción DB explícita

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** [CambiarEstadoReservaTest](../../tests/Feature/Reservas/CambiarEstadoReservaTest.php)

### CancelarReserva

**Fuente:** [app/Interactors/Reservas/Gestion/CancelarReserva.php](../../app/Interactors/Reservas/Gestion/CancelarReserva.php)

**Ficha o ámbito operativo:** [RESERVAS-08](../reservas/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(
        Reserva|CancelarReservaHabitacionData $data,
        ?int $usuarioId = null,
        string $motivo = 'Reserva cancelada',
    ): array
```

**Dependencias de aplicación:** [ReintentarOperacionStripe](../../app/BusinessLogic/Facturacion/Stripe/ReintentarOperacionStripe.php); [CancelarReservaHabitacionData](../../app/BusinessLogic/Reservas/Data/CancelarReservaHabitacionData.php); [StripeApiException](../../app/Exceptions/StripeApiException.php); [CancelarReservaHabitacion](../../app/Interactors/Reservas/Habitaciones/CancelarReservaHabitacion.php); [Reserva](../../app/Repository/Models/Reservas/Reserva.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** Consultar reglas y repositorios enlazados; no se infiere ausencia de controles.

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** [CancelarReservaDispatchUnicoTest](../../tests/Feature/Reservas/CancelarReservaDispatchUnicoTest.php); [CancelarReservaPublicaTest](../../tests/Feature/Reservas/CancelarReservaPublicaTest.php)

### CancelarReservaPorPagoFallido

**Fuente:** [app/Interactors/Reservas/Gestion/CancelarReservaPorPagoFallido.php](../../app/Interactors/Reservas/Gestion/CancelarReservaPorPagoFallido.php)

**Ficha o ámbito operativo:** [RESERVAS-08](../reservas/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(PagoTransaccion $transaccion): void
```

**Dependencias de aplicación:** [EstadoCuenta](../../app/Enums/Cuentas/EstadoCuenta.php); [EstadoReserva](../../app/Enums/Reservas/EstadoReserva.php); [EstadoReservaDetalle](../../app/Enums/Reservas/EstadoReservaDetalle.php); [ReservaCancelada](../../app/Events/Reservas/ReservaCancelada.php); [AnularCuenta](../../app/Interactors/Cuentas/Gestion/AnularCuenta.php); [Cuenta](../../app/Repository/Models/Cuentas/Cuenta.php); [PagoTransaccion](../../app/Repository/Models/Facturacion/PagoTransaccion.php); [Reserva](../../app/Repository/Models/Reservas/Reserva.php); [CuentaRepositorioInterface](../../app/Repository/Persistencia/Cuentas/CuentaRepositorioInterface.php); [ReservaRepositorioInterface](../../app/Repository/Persistencia/Reservas/ReservaRepositorioInterface.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** transacción DB explícita; despacho de eventos/trabajos: ReservaCancelada

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** [CancelarReservaPorPagoFallidoTest](../../tests/Feature/Reservas/CancelarReservaPorPagoFallidoTest.php)

### ConfirmarReserva

**Fuente:** [app/Interactors/Reservas/Gestion/ConfirmarReserva.php](../../app/Interactors/Reservas/Gestion/ConfirmarReserva.php)

**Ficha o ámbito operativo:** [RESERVAS-02](../reservas/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(Reserva $reserva, ?int $usuarioId = null): void
```

**Dependencias de aplicación:** [EstadoReserva](../../app/Enums/Reservas/EstadoReserva.php); [ReservaConfirmada](../../app/Events/Reservas/ReservaConfirmada.php); [Reserva](../../app/Repository/Models/Reservas/Reserva.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** despacho de eventos/trabajos: ReservaConfirmada

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** [ConfirmarReservaTest](../../tests/Feature/Reservas/ConfirmarReservaTest.php); [CrearReservaTest](../../tests/Feature/Reservas/CrearReservaTest.php)

### CrearReserva

**Fuente:** [app/Interactors/Reservas/Gestion/CrearReserva.php](../../app/Interactors/Reservas/Gestion/CrearReserva.php)

**Ficha o ámbito operativo:** [RESERVAS-01](../reservas/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutarConPasarela(
        CrearReservaInputData|array $datos,
        array $serviciosAdicionales = [],
        array $espaciosAdicionales = [],
        array $habitacionesAdicionales = [],
        ?int $clienteId = null,
    ): ReservaPasarelaResultado
public function ejecutar(
        CrearReservaInputData|array $datos,
        array $serviciosAdicionales = [],
        array $espaciosAdicionales = [],
        array $habitacionesAdicionales = [],
    ): Reserva
```

**Dependencias de aplicación:** [GenerarCodigoReserva](../../app/Actions/Reservas/GenerarCodigoReserva.php); [ReservaBuilder](../../app/BusinessLogic/Reservas/Builders/ReservaBuilder.php); [CrearReservaInputData](../../app/BusinessLogic/Reservas/Data/CrearReservaInputData.php); [ReservaPasarelaResultado](../../app/BusinessLogic/Reservas/Data/ReservaPasarelaResultado.php); [ReservaScenarioFactory](../../app/BusinessLogic/Reservas/Factories/ReservaScenarioFactory.php); [NormalizarPagoPublicoReserva](../../app/BusinessLogic/Reservas/Normalizadores/NormalizarPagoPublicoReserva.php); [ResolverTipoPagoReserva](../../app/BusinessLogic/Reservas/Resolutores/ResolverTipoPagoReserva.php); [ConstruirBitacoraReserva](../../app/BusinessLogic/Reservas/Support/ConstruirBitacoraReserva.php); [ValidarDisponibilidadRecursoLote](../../app/BusinessLogic/Reservas/Validaciones/ValidarDisponibilidadRecursoLote.php); [ValidarFechasReserva](../../app/BusinessLogic/Reservas/Validaciones/ValidarFechasReserva.php); [MetodoPago](../../app/Enums/Cuentas/MetodoPago.php); [ControlDisponibilidad](../../app/Enums/Reservas/ControlDisponibilidad.php); [EstadoReserva](../../app/Enums/Reservas/EstadoReserva.php); [EstadoReservaDetalle](../../app/Enums/Reservas/EstadoReservaDetalle.php); [TipoPagoReserva](../../app/Enums/Reservas/TipoPagoReserva.php); [TipoReserva](../../app/Enums/Reservas/TipoReserva.php); [ReservaCreada](../../app/Events/Reservas/ReservaCreada.php); [CrearIntentoPagoStripe](../../app/Interactors/Facturacion/Stripe/CrearIntentoPagoStripe.php); [RegistrarCobroInicialReserva](../../app/Interactors/Reservas/Operaciones/RegistrarCobroInicialReserva.php); [ValidarCupoServicio](../../app/Interactors/Servicios/ValidarCupoServicio.php); [RecursoReservable](../../app/Repository/Models/Reservas/RecursoReservable.php); [Reserva](../../app/Repository/Models/Reservas/Reserva.php); [ReservaDetalle](../../app/Repository/Models/Reservas/ReservaDetalle.php); [ReservaRepositorioInterface](../../app/Repository/Persistencia/Reservas/ReservaRepositorioInterface.php); [ObtenerMonedaPredeterminadaQuery](../../app/Repository/Queries/Monedas/ObtenerMonedaPredeterminadaQuery.php); [DisponibilidadRecursoQuery](../../app/Repository/Queries/Reservas/DisponibilidadRecursoQuery.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** transacción DB explícita; bloqueo explícito en este archivo; despacho de eventos/trabajos: ReservaCreada

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** [SolicitarServicioEstanciaTest](../../tests/Feature/Estancias/SolicitarServicioEstanciaTest.php); [FlujosPortalTest](../../tests/Feature/Portal/FlujosPortalTest.php); [ActualizarReservaTest](../../tests/Feature/Reservas/ActualizarReservaTest.php); [CrearReservaHabitacionTest](../../tests/Feature/Reservas/CrearReservaHabitacionTest.php); [CrearReservaPaqueteHibridoTest](../../tests/Feature/Reservas/CrearReservaPaqueteHibridoTest.php); [CrearReservaPublicaTest](../../tests/Feature/Reservas/CrearReservaPublicaTest.php); [CrearReservaTest](../../tests/Feature/Reservas/CrearReservaTest.php); [HabitacionesAdicionalesReservaTest](../../tests/Feature/Reservas/HabitacionesAdicionalesReservaTest.php); [ReservaDisponibilidadEspacioTest](../../tests/Feature/Reservas/ReservaDisponibilidadEspacioTest.php); [ReservaFechasPasadasTest](../../tests/Feature/Reservas/ReservaFechasPasadasTest.php); [ReservaRestauranteFlujoCompletoTest](../../tests/Feature/Restaurante/ReservaRestauranteFlujoCompletoTest.php); [ValidarCupoServicioTest](../../tests/Feature/Services/ValidarCupoServicioTest.php)

### LimpiarReservasNoConfirmadas

**Fuente:** [app/Interactors/Reservas/Gestion/LimpiarReservasNoConfirmadas.php](../../app/Interactors/Reservas/Gestion/LimpiarReservasNoConfirmadas.php)

**Ficha o ámbito operativo:** [RESERVAS-09](../reservas/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(): int
```

**Dependencias de aplicación:** [EstadoReserva](../../app/Enums/Reservas/EstadoReserva.php); [NotificadorReservas](../../app/Notifications/Reservas/NotificadorReservas.php); [ObtenerDestinatariosRecordatorioReservaQuery](../../app/Repository/Queries/Reservas/ObtenerDestinatariosRecordatorioReservaQuery.php); [ObtenerReservaBloqueadaQuery](../../app/Repository/Queries/Reservas/ObtenerReservaBloqueadaQuery.php); [ObtenerReservasPendientesExpiradasQuery](../../app/Repository/Queries/Reservas/ObtenerReservasPendientesExpiradasQuery.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** transacción DB explícita

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** [LimpiarReservasNoConfirmadasTest](../../tests/Feature/Reservas/LimpiarReservasNoConfirmadasTest.php)

### ObtenerOpcionesReserva

**Fuente:** [app/Interactors/Reservas/Gestion/ObtenerOpcionesReserva.php](../../app/Interactors/Reservas/Gestion/ObtenerOpcionesReserva.php)

**Ficha o ámbito operativo:** [RESERVAS-01](../reservas/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(?int $espacioPrincipalId = null): array
```

**Dependencias de aplicación:** [ObtenerOpcionesReservaPublicaQuery](../../app/Repository/Queries/Reservas/ObtenerOpcionesReservaPublicaQuery.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** Consultar reglas y repositorios enlazados; no se infiere ausencia de controles.

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

### RegistrarHuespedes

**Fuente:** [app/Interactors/Reservas/Gestion/RegistrarHuespedes.php](../../app/Interactors/Reservas/Gestion/RegistrarHuespedes.php)

**Ficha o ámbito operativo:** [RESERVAS-04](../reservas/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function agregar(Reserva $reserva, array $datos): ReservaHuesped
public function actualizar(Reserva $reserva, ReservaHuesped $huesped, array $datos): ReservaHuesped
public function eliminar(Reserva $reserva, ReservaHuesped $huesped): void
```

**Dependencias de aplicación:** [ValidarHuespedes](../../app/BusinessLogic/Huespedes/ValidarHuespedes.php); [HuespedModificado](../../app/Events/Reservas/HuespedModificado.php); [Reserva](../../app/Repository/Models/Reservas/Reserva.php); [ReservaHuesped](../../app/Repository/Models/Reservas/ReservaHuesped.php); [DestinoHuespedRepositorio](../../app/Repository/Persistencia/Reservas/DestinoHuespedRepositorio.php); [ReservaRepositorioInterface](../../app/Repository/Persistencia/Reservas/ReservaRepositorioInterface.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** transacción DB explícita; despacho de eventos/trabajos: HuespedModificado

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** [NormalizacionModulosCriticosTest](../../tests/Feature/Reservas/NormalizacionModulosCriticosTest.php); [RegistrarHuespedesTest](../../tests/Feature/Reservas/RegistrarHuespedesTest.php)

### CambiarHabitacionEstancia

**Fuente:** [app/Interactors/Reservas/Habitaciones/CambiarHabitacionEstancia.php](../../app/Interactors/Reservas/Habitaciones/CambiarHabitacionEstancia.php)

**Ficha o ámbito operativo:** [RESERVAS-05](../reservas/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(CambiarHabitacionData $data): Estancia
```

**Dependencias de aplicación:** [CambiarHabitacionData](../../app/BusinessLogic/Reservas/Data/CambiarHabitacionData.php); [ValidarDisponibilidadHabitacion](../../app/BusinessLogic/Reservas/Validaciones/ValidarDisponibilidadHabitacion.php); [EstadoEstancia](../../app/Enums/Estancias/EstadoEstancia.php); [EstadoEspacio](../../app/Enums/HabitacionesEspacios/EstadoEspacio.php); [HabitacionPendienteDeLimpieza](../../app/Events/Reservas/HabitacionPendienteDeLimpieza.php); [HuespedCambiadoDeHabitacion](../../app/Events/Reservas/HuespedCambiadoDeHabitacion.php); [Estancia](../../app/Repository/Models/Estancias/Estancia.php); [Habitacion](../../app/Repository/Models/Habitaciones/Habitacion.php); [HabitacionRepositorioInterface](../../app/Repository/Persistencia/Habitaciones/HabitacionRepositorioInterface.php); [ReservaRepositorioInterface](../../app/Repository/Persistencia/Reservas/ReservaRepositorioInterface.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** transacción DB explícita; bloqueo explícito en este archivo; despacho de eventos/trabajos: HabitacionPendienteDeLimpieza, HuespedCambiadoDeHabitacion

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** [CambiarHabitacionEstanciaTest](../../tests/Feature/Reservas/CambiarHabitacionEstanciaTest.php)

### CancelarReservaHabitacion

**Fuente:** [app/Interactors/Reservas/Habitaciones/CancelarReservaHabitacion.php](../../app/Interactors/Reservas/Habitaciones/CancelarReservaHabitacion.php)

**Ficha o ámbito operativo:** [RESERVAS-08](../reservas/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(CancelarReservaHabitacionData $data, bool $esNoShow = false): Reserva
```

**Dependencias de aplicación:** [CalcularReembolsoCancelacion](../../app/BusinessLogic/Cuentas/CalcularReembolsoCancelacion.php); [CalcularPenalizacionCancelacion](../../app/BusinessLogic/Reservas/Calculos/CalcularPenalizacionCancelacion.php); [ResultadoPenalizacion](../../app/BusinessLogic/Reservas/Calculos/ResultadoPenalizacion.php); [CancelarReservaHabitacionData](../../app/BusinessLogic/Reservas/Data/CancelarReservaHabitacionData.php); [BaseCalculo](../../app/Enums/Cuentas/BaseCalculo.php); [ModoCargo](../../app/Enums/Cuentas/ModoCargo.php); [TipoCargo](../../app/Enums/Cuentas/TipoCargo.php); [EventoWebhookStripe](../../app/Enums/Facturacion/EventoWebhookStripe.php); [EstadoReserva](../../app/Enums/Reservas/EstadoReserva.php); [EstadoReservaDetalle](../../app/Enums/Reservas/EstadoReservaDetalle.php); [EstadoGeneral](../../app/Enums/Shared/EstadoGeneral.php); [ReservaCancelada](../../app/Events/Reservas/ReservaCancelada.php); [ReembolsarPagoCuenta](../../app/Interactors/Cuentas/Cobros/ReembolsarPagoCuenta.php); [AnularCuenta](../../app/Interactors/Cuentas/Gestion/AnularCuenta.php); [ConfirmarPagoStripe](../../app/Interactors/Facturacion/Stripe/ConfirmarPagoStripe.php); [ReembolsarPagoStripeReserva](../../app/Interactors/Facturacion/Stripe/ReembolsarPagoStripeReserva.php); [Cuenta](../../app/Repository/Models/Cuentas/Cuenta.php); [Reserva](../../app/Repository/Models/Reservas/Reserva.php); [CuentaRepositorioInterface](../../app/Repository/Persistencia/Cuentas/CuentaRepositorioInterface.php); [ReservaRepositorioInterface](../../app/Repository/Persistencia/Reservas/ReservaRepositorioInterface.php); [ObtenerTransaccionesPagoReservaQuery](../../app/Repository/Queries/Reservas/ObtenerTransaccionesPagoReservaQuery.php); [ObtenerTransaccionesStripePendientesReservaQuery](../../app/Repository/Queries/Reservas/ObtenerTransaccionesStripePendientesReservaQuery.php); [StripePaymentIntentClient](../../app/WebServices/Stripe/StripePaymentIntentClient.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** transacción DB explícita; bloqueo explícito en este archivo; despacho de eventos/trabajos: ReservaCancelada

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** [ConciliacionReembolsoTest](../../tests/Feature/Facturacion/ConciliacionReembolsoTest.php); [ReembolsoStripeTest](../../tests/Feature/Facturacion/ReembolsoStripeTest.php); [CancelarReservaConPenalizacionTest](../../tests/Feature/Reservas/CancelarReservaConPenalizacionTest.php); [CancelarReservaHabitacionTest](../../tests/Feature/Reservas/CancelarReservaHabitacionTest.php)

### ConfirmarReservaHabitacion

**Fuente:** [app/Interactors/Reservas/Habitaciones/ConfirmarReservaHabitacion.php](../../app/Interactors/Reservas/Habitaciones/ConfirmarReservaHabitacion.php)

**Ficha o ámbito operativo:** [RESERVAS-02](../reservas/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(ConfirmarReservaHabitacionData $data): Reserva
```

**Dependencias de aplicación:** [ConfirmarReservaHabitacionData](../../app/BusinessLogic/Reservas/Data/ConfirmarReservaHabitacionData.php); [RecalcularEstadoReservaHabitacion](../../app/BusinessLogic/Reservas/Resolutores/RecalcularEstadoReservaHabitacion.php); [ValidarDisponibilidadHabitacion](../../app/BusinessLogic/Reservas/Validaciones/ValidarDisponibilidadHabitacion.php); [ValidarPoliticaPagoReserva](../../app/BusinessLogic/Reservas/Validaciones/ValidarPoliticaPagoReserva.php); [EstadoReserva](../../app/Enums/Reservas/EstadoReserva.php); [EstadoReservaDetalle](../../app/Enums/Reservas/EstadoReservaDetalle.php); [ReservaConfirmada](../../app/Events/Reservas/ReservaConfirmada.php); [Reserva](../../app/Repository/Models/Reservas/Reserva.php); [ReservaRepositorioInterface](../../app/Repository/Persistencia/Reservas/ReservaRepositorioInterface.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** transacción DB explícita; bloqueo explícito en este archivo; despacho de eventos/trabajos: ReservaConfirmada

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** [ConfirmarReservaHabitacionTest](../../tests/Feature/Reservas/ConfirmarReservaHabitacionTest.php)

### ExtenderEstanciaHabitacion

**Fuente:** [app/Interactors/Reservas/Habitaciones/ExtenderEstanciaHabitacion.php](../../app/Interactors/Reservas/Habitaciones/ExtenderEstanciaHabitacion.php)

**Ficha o ámbito operativo:** [RESERVAS-06](../reservas/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(ExtenderEstanciaData $data): Estancia
```

**Dependencias de aplicación:** [RecalcularTotalesReservaHabitacion](../../app/BusinessLogic/Reservas/Calculos/RecalcularTotalesReservaHabitacion.php); [ExtenderEstanciaData](../../app/BusinessLogic/Reservas/Data/ExtenderEstanciaData.php); [ValidarDisponibilidadHabitacion](../../app/BusinessLogic/Reservas/Validaciones/ValidarDisponibilidadHabitacion.php); [EstadoEstancia](../../app/Enums/Estancias/EstadoEstancia.php); [EstanciaHabitacionExtendida](../../app/Events/Reservas/EstanciaHabitacionExtendida.php); [Estancia](../../app/Repository/Models/Estancias/Estancia.php); [ReservaRepositorioInterface](../../app/Repository/Persistencia/Reservas/ReservaRepositorioInterface.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** transacción DB explícita; bloqueo explícito en este archivo; despacho de eventos/trabajos: EstanciaHabitacionExtendida

**Rechazos literales declarados:** «La estancia no tiene una fecha de salida programada.»; «La nueva fecha de salida debe ser posterior a la fecha de salida actual.»; «La estancia no tiene una reserva asociada.»

**Referencias de pruebas, sin ejecución nueva:** [ExtenderEstanciaHabitacionTest](../../tests/Feature/Reservas/ExtenderEstanciaHabitacionTest.php)

### NotificarCheckOutsProximos

**Fuente:** [app/Interactors/Reservas/Habitaciones/NotificarCheckOutsProximos.php](../../app/Interactors/Reservas/Habitaciones/NotificarCheckOutsProximos.php)

**Ficha o ámbito operativo:** [RESERVAS-09](../reservas/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(): int
```

**Dependencias de aplicación:** [NotificadorReservas](../../app/Notifications/Reservas/NotificadorReservas.php); [ObtenerDestinatariosRecordatorioReservaQuery](../../app/Repository/Queries/Reservas/ObtenerDestinatariosRecordatorioReservaQuery.php); [ObtenerEstanciasProximasCheckOutQuery](../../app/Repository/Queries/Reservas/ObtenerEstanciasProximasCheckOutQuery.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** Consultar reglas y repositorios enlazados; no se infiere ausencia de controles.

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** [NotificarCheckOutsProximosTest](../../tests/Feature/Reservas/NotificarCheckOutsProximosTest.php)

### RealizarCheckInHabitacion

**Fuente:** [app/Interactors/Reservas/Habitaciones/RealizarCheckInHabitacion.php](../../app/Interactors/Reservas/Habitaciones/RealizarCheckInHabitacion.php)

**Ficha o ámbito operativo:** [RESERVAS-04](../reservas/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(RealizarCheckInData $data): Estancia
```

**Dependencias de aplicación:** [ValidarRequisitosCheckIn](../../app/BusinessLogic/CheckIn/ValidarRequisitosCheckIn.php); [RealizarCheckInData](../../app/BusinessLogic/Reservas/Data/RealizarCheckInData.php); [RecalcularEstadoReservaHabitacion](../../app/BusinessLogic/Reservas/Resolutores/RecalcularEstadoReservaHabitacion.php); [EstadoCuenta](../../app/Enums/Cuentas/EstadoCuenta.php); [TipoCuenta](../../app/Enums/Cuentas/TipoCuenta.php); [EstadoEstancia](../../app/Enums/Estancias/EstadoEstancia.php); [EstadoEspacio](../../app/Enums/HabitacionesEspacios/EstadoEspacio.php); [EstadoReservaDetalle](../../app/Enums/Reservas/EstadoReservaDetalle.php); [CheckInRegistrado](../../app/Events/Reservas/CheckInRegistrado.php); [Estancia](../../app/Repository/Models/Estancias/Estancia.php); [CuentaRepositorioInterface](../../app/Repository/Persistencia/Cuentas/CuentaRepositorioInterface.php); [HabitacionRepositorioInterface](../../app/Repository/Persistencia/Habitaciones/HabitacionRepositorioInterface.php); [ReservaRepositorioInterface](../../app/Repository/Persistencia/Reservas/ReservaRepositorioInterface.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** transacción DB explícita; bloqueo explícito en este archivo; despacho de eventos/trabajos: CheckInRegistrado

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** [SolicitarServicioEstanciaTest](../../tests/Feature/Estancias/SolicitarServicioEstanciaTest.php); [RealizarCheckInHabitacionTest](../../tests/Feature/Reservas/RealizarCheckInHabitacionTest.php)

### RealizarCheckOutHabitacion

**Fuente:** [app/Interactors/Reservas/Habitaciones/RealizarCheckOutHabitacion.php](../../app/Interactors/Reservas/Habitaciones/RealizarCheckOutHabitacion.php)

**Ficha o ámbito operativo:** [RESERVAS-07](../reservas/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(RealizarCheckOutData $data): Estancia
```

**Dependencias de aplicación:** [ValidarRequisitosCheckOut](../../app/BusinessLogic/CheckOut/ValidarRequisitosCheckOut.php); [RealizarCheckOutData](../../app/BusinessLogic/Reservas/Data/RealizarCheckOutData.php); [RecalcularEstadoReservaHabitacion](../../app/BusinessLogic/Reservas/Resolutores/RecalcularEstadoReservaHabitacion.php); [EstadoCuenta](../../app/Enums/Cuentas/EstadoCuenta.php); [EstadoEstancia](../../app/Enums/Estancias/EstadoEstancia.php); [EstadoEspacio](../../app/Enums/HabitacionesEspacios/EstadoEspacio.php); [EstadoReservaDetalle](../../app/Enums/Reservas/EstadoReservaDetalle.php); [CheckOutRegistrado](../../app/Events/Reservas/CheckOutRegistrado.php); [HabitacionPendienteDeLimpieza](../../app/Events/Reservas/HabitacionPendienteDeLimpieza.php); [CerrarCuentaYGenerarVenta](../../app/Interactors/Cuentas/Gestion/CerrarCuentaYGenerarVenta.php); [Estancia](../../app/Repository/Models/Estancias/Estancia.php); [CuentaRepositorioInterface](../../app/Repository/Persistencia/Cuentas/CuentaRepositorioInterface.php); [HabitacionRepositorioInterface](../../app/Repository/Persistencia/Habitaciones/HabitacionRepositorioInterface.php); [ReservaRepositorioInterface](../../app/Repository/Persistencia/Reservas/ReservaRepositorioInterface.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** transacción DB explícita; bloqueo explícito en este archivo; despacho de eventos/trabajos: CheckOutRegistrado, HabitacionPendienteDeLimpieza

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** [RealizarCheckOutHabitacionTest](../../tests/Feature/Reservas/RealizarCheckOutHabitacionTest.php)

### RegistrarNoShowHabitacion

**Fuente:** [app/Interactors/Reservas/Habitaciones/RegistrarNoShowHabitacion.php](../../app/Interactors/Reservas/Habitaciones/RegistrarNoShowHabitacion.php)

**Ficha o ámbito operativo:** [RESERVAS-09](../reservas/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(RegistrarNoShowData $data): Reserva
```

**Dependencias de aplicación:** [CancelarReservaHabitacionData](../../app/BusinessLogic/Reservas/Data/CancelarReservaHabitacionData.php); [RegistrarNoShowData](../../app/BusinessLogic/Reservas/Data/RegistrarNoShowData.php); [ReservaHabitacionNoShow](../../app/Events/Reservas/ReservaHabitacionNoShow.php); [Reserva](../../app/Repository/Models/Reservas/Reserva.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** despacho de eventos/trabajos: ReservaHabitacionNoShow

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** [RegistrarNoShowHabitacionTest](../../tests/Feature/Reservas/RegistrarNoShowHabitacionTest.php)

### EnviarRecordatoriosReservas

**Fuente:** [app/Interactors/Reservas/Operaciones/EnviarRecordatoriosReservas.php](../../app/Interactors/Reservas/Operaciones/EnviarRecordatoriosReservas.php)

**Ficha o ámbito operativo:** [RESERVAS-09](../reservas/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(): int
```

**Dependencias de aplicación:** [NotificadorHuesped](../../app/Notifications/Reservas/NotificadorHuesped.php); [NotificadorReservas](../../app/Notifications/Reservas/NotificadorReservas.php); [Reserva](../../app/Repository/Models/Reservas/Reserva.php); [ObtenerDestinatariosRecordatorioReservaQuery](../../app/Repository/Queries/Reservas/ObtenerDestinatariosRecordatorioReservaQuery.php); [ObtenerReservasProximasQuery](../../app/Repository/Queries/Reservas/ObtenerReservasProximasQuery.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** Consultar reglas y repositorios enlazados; no se infiere ausencia de controles.

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** [EnviarRecordatoriosReservasTest](../../tests/Feature/Reservas/EnviarRecordatoriosReservasTest.php)

### RegistrarCheckIn

**Fuente:** [app/Interactors/Reservas/Operaciones/RegistrarCheckIn.php](../../app/Interactors/Reservas/Operaciones/RegistrarCheckIn.php)

**Ficha o ámbito operativo:** [RESERVAS-04](../reservas/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(Reserva $reserva, ?int $usuarioId = null, array $datos = []): Estancia
```

**Dependencias de aplicación:** [NormalizarDatosClienteCheckIn](../../app/BusinessLogic/CheckIn/NormalizarDatosClienteCheckIn.php); [ValidarRequisitosCheckIn](../../app/BusinessLogic/CheckIn/ValidarRequisitosCheckIn.php); [TipoCuenta](../../app/Enums/Cuentas/TipoCuenta.php); [EstadoEstancia](../../app/Enums/Estancias/EstadoEstancia.php); [EstadoEspacio](../../app/Enums/HabitacionesEspacios/EstadoEspacio.php); [EstadoReserva](../../app/Enums/Reservas/EstadoReserva.php); [CheckInRegistrado](../../app/Events/Reservas/CheckInRegistrado.php); [AbrirCuenta](../../app/Interactors/Cuentas/Gestion/AbrirCuenta.php); [CambiarEstadoReserva](../../app/Interactors/Reservas/Gestion/CambiarEstadoReserva.php); [ActualizarCliente](../../app/Interactors/Usuarios/Clientes/ActualizarCliente.php); [Estancia](../../app/Repository/Models/Estancias/Estancia.php); [Reserva](../../app/Repository/Models/Reservas/Reserva.php); [HabitacionRepositorioInterface](../../app/Repository/Persistencia/Habitaciones/HabitacionRepositorioInterface.php); [ReservaRepositorioInterface](../../app/Repository/Persistencia/Reservas/ReservaRepositorioInterface.php); [RestauranteRepositorioInterface](../../app/Repository/Persistencia/Restaurante/RestauranteRepositorioInterface.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** transacción DB explícita; despacho de eventos/trabajos: CheckInRegistrado

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** [CrearReservaTest](../../tests/Feature/Reservas/CrearReservaTest.php)

### RegistrarCheckOut

**Fuente:** [app/Interactors/Reservas/Operaciones/RegistrarCheckOut.php](../../app/Interactors/Reservas/Operaciones/RegistrarCheckOut.php)

**Ficha o ámbito operativo:** [RESERVAS-07](../reservas/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(Reserva $reserva, ?int $usuarioId = null, array $datos = []): Estancia
```

**Dependencias de aplicación:** [ValidarRequisitosCheckOut](../../app/BusinessLogic/CheckOut/ValidarRequisitosCheckOut.php); [EstadoCuenta](../../app/Enums/Cuentas/EstadoCuenta.php); [EstadoEstancia](../../app/Enums/Estancias/EstadoEstancia.php); [EstadoEspacio](../../app/Enums/HabitacionesEspacios/EstadoEspacio.php); [EstadoReserva](../../app/Enums/Reservas/EstadoReserva.php); [CheckOutRegistrado](../../app/Events/Reservas/CheckOutRegistrado.php); [CambiarEstadoReserva](../../app/Interactors/Reservas/Gestion/CambiarEstadoReserva.php); [Estancia](../../app/Repository/Models/Estancias/Estancia.php); [Reserva](../../app/Repository/Models/Reservas/Reserva.php); [CuentaRepositorioInterface](../../app/Repository/Persistencia/Cuentas/CuentaRepositorioInterface.php); [HabitacionRepositorioInterface](../../app/Repository/Persistencia/Habitaciones/HabitacionRepositorioInterface.php); [ReservaRepositorioInterface](../../app/Repository/Persistencia/Reservas/ReservaRepositorioInterface.php); [RestauranteRepositorioInterface](../../app/Repository/Persistencia/Restaurante/RestauranteRepositorioInterface.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** transacción DB explícita; despacho de eventos/trabajos: CheckOutRegistrado

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** [CrearReservaTest](../../tests/Feature/Reservas/CrearReservaTest.php)

### RegistrarCobroInicialReserva

**Fuente:** [app/Interactors/Reservas/Operaciones/RegistrarCobroInicialReserva.php](../../app/Interactors/Reservas/Operaciones/RegistrarCobroInicialReserva.php)

**Ficha o ámbito operativo:** [RESERVAS-01](../reservas/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(
        Reserva $reserva,
        TipoPagoReserva $tipoPago,
        ?int $monedaId,
        ?MetodoPago $metodoPago,
        ?string $referencia,
        ?int $usuarioId,
        ?float $montoSolicitado = null,
        array $cargosFacturacionIds = [],
    ): Reserva
```

**Dependencias de aplicación:** [CalcularMontoCargo](../../app/BusinessLogic/Cuentas/CalcularMontoCargo.php); [ConvertirMoneda](../../app/BusinessLogic/Monedas/ConvertirMoneda.php); [BaseCalculo](../../app/Enums/Cuentas/BaseCalculo.php); [MetodoPago](../../app/Enums/Cuentas/MetodoPago.php); [ModoCargo](../../app/Enums/Cuentas/ModoCargo.php); [TipoCargo](../../app/Enums/Cuentas/TipoCargo.php); [TipoCuenta](../../app/Enums/Cuentas/TipoCuenta.php); [EstadoReserva](../../app/Enums/Reservas/EstadoReserva.php); [TipoPagoReserva](../../app/Enums/Reservas/TipoPagoReserva.php); [TipoReserva](../../app/Enums/Reservas/TipoReserva.php); [EstadoGeneral](../../app/Enums/Shared/EstadoGeneral.php); [RegistrarPagoCuenta](../../app/Interactors/Cuentas/Cobros/RegistrarPagoCuenta.php); [AbrirCuenta](../../app/Interactors/Cuentas/Gestion/AbrirCuenta.php); [RecalcularCuenta](../../app/Interactors/Cuentas/Gestion/RecalcularCuenta.php); [RegistrarDetalleCuenta](../../app/Interactors/Cuentas/Gestion/RegistrarDetalleCuenta.php); [Cuenta](../../app/Repository/Models/Cuentas/Cuenta.php); [Reserva](../../app/Repository/Models/Reservas/Reserva.php); [CuentaRepositorioInterface](../../app/Repository/Persistencia/Cuentas/CuentaRepositorioInterface.php); [ReservaRepositorioInterface](../../app/Repository/Persistencia/Reservas/ReservaRepositorioInterface.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** Consultar reglas y repositorios enlazados; no se infiere ausencia de controles.

**Rechazos literales declarados:** «Debe existir una moneda configurada para registrar la reserva.»; «El monto recibido no puede ser negativo.»; «El monto recibido no puede ser mayor que el total pendiente de la reserva.»; «Para registrar un pago completo debe ingresar exactamente el total pendiente de la reserva.»; «Seleccione una forma de pago para registrar el cobro de la reserva.»

**Referencias de pruebas, sin ejecución nueva:** [CuentaReservaClienteTest](../../tests/Feature/Reservas/CuentaReservaClienteTest.php); [RegistrarCobroInicialReservaTest](../../tests/Feature/Reservas/RegistrarCobroInicialReservaTest.php)

### SincronizarCuentaReserva

**Fuente:** [app/Interactors/Reservas/Operaciones/SincronizarCuentaReserva.php](../../app/Interactors/Reservas/Operaciones/SincronizarCuentaReserva.php)

**Ficha o ámbito operativo:** [RESERVAS-01](../reservas/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(Reserva $reserva, Cuenta $cuenta, ?int $usuarioId = null): Reserva
```

**Dependencias de aplicación:** [ConvertirMoneda](../../app/BusinessLogic/Monedas/ConvertirMoneda.php); [BaseCalculo](../../app/Enums/Cuentas/BaseCalculo.php); [ModoCargo](../../app/Enums/Cuentas/ModoCargo.php); [TipoCargo](../../app/Enums/Cuentas/TipoCargo.php); [TipoCuenta](../../app/Enums/Cuentas/TipoCuenta.php); [TipoReserva](../../app/Enums/Reservas/TipoReserva.php); [EstadoGeneral](../../app/Enums/Shared/EstadoGeneral.php); [AbrirCuenta](../../app/Interactors/Cuentas/Gestion/AbrirCuenta.php); [RecalcularCuenta](../../app/Interactors/Cuentas/Gestion/RecalcularCuenta.php); [Cuenta](../../app/Repository/Models/Cuentas/Cuenta.php); [Reserva](../../app/Repository/Models/Reservas/Reserva.php); [CuentaRepositorioInterface](../../app/Repository/Persistencia/Cuentas/CuentaRepositorioInterface.php); [ReservaRepositorioInterface](../../app/Repository/Persistencia/Reservas/ReservaRepositorioInterface.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** Consultar reglas y repositorios enlazados; no se infiere ausencia de controles.

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** [SincronizarCuentaReservaTest](../../tests/Feature/Reservas/SincronizarCuentaReservaTest.php)

### UnirMesasReserva

**Fuente:** [app/Interactors/Reservas/Operaciones/UnirMesasReserva.php](../../app/Interactors/Reservas/Operaciones/UnirMesasReserva.php)

**Ficha o ámbito operativo:** [Reservas, recepción y estancias](../reservas/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(Reserva $reserva, int $mesaPrincipalId, array $mesasSecundariasIds): Reserva
```

**Dependencias de aplicación:** [EstadoReservaDetalle](../../app/Enums/Reservas/EstadoReservaDetalle.php); [TipoReserva](../../app/Enums/Reservas/TipoReserva.php); [Reserva](../../app/Repository/Models/Reservas/Reserva.php); [ReservaRepositorioInterface](../../app/Repository/Persistencia/Reservas/ReservaRepositorioInterface.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** transacción DB explícita

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** [ActualizarReservaTest](../../tests/Feature/Reservas/ActualizarReservaTest.php); [UnirMesasReservaTest](../../tests/Feature/Reservas/UnirMesasReservaTest.php)

## Restaurante

### AnularItemPedido

**Fuente:** [app/Interactors/Restaurante/Cocina/AnularItemPedido.php](../../app/Interactors/Restaurante/Cocina/AnularItemPedido.php)

**Ficha o ámbito operativo:** [RESTAURANTE-08](../restaurante/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(int $itemId): ?PedidoItem
```

**Dependencias de aplicación:** [EstadoItemPedido](../../app/Enums/Restaurante/EstadoItemPedido.php); [RecalcularTotalesPedido](../../app/Interactors/Restaurante/Pedidos/RecalcularTotalesPedido.php); [Pedido](../../app/Repository/Models/Restaurante/Pedido.php); [PedidoItem](../../app/Repository/Models/Restaurante/PedidoItem.php); [CargosPedidoRepositorio](../../app/Repository/Persistencia/Restaurante/CargosPedidoRepositorio.php); [RestauranteRepositorioInterface](../../app/Repository/Persistencia/Restaurante/RestauranteRepositorioInterface.php); [ItemPreordenIncluidoEnReservaQuery](../../app/Repository/Queries/Restaurante/Pedidos/ItemPreordenIncluidoEnReservaQuery.php); [ObtenerItemPedidoQuery](../../app/Repository/Queries/Restaurante/Pedidos/ObtenerItemPedidoQuery.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** transacción DB explícita; bloqueo explícito en este archivo

**Rechazos literales declarados:** «No se puede anular un plato que ya fue servido al cliente.»; «Este platillo está incluido en una reserva. Recepción debe ajustar primero la reserva y su cuenta.»

**Referencias de pruebas, sin ejecución nueva:** [AnularItemPedidoTest](../../tests/Feature/Restaurante/AnularItemPedidoTest.php); [CorreccionesFlujoCocinaTest](../../tests/Feature/Restaurante/CorreccionesFlujoCocinaTest.php)

### AnularTodosItemsActivos

**Fuente:** [app/Interactors/Restaurante/Cocina/AnularTodosItemsActivos.php](../../app/Interactors/Restaurante/Cocina/AnularTodosItemsActivos.php)

**Ficha o ámbito operativo:** [RESTAURANTE-08](../restaurante/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(int $pedidoId): array
```

**Dependencias de aplicación:** [PedidoItem](../../app/Repository/Models/Restaurante/PedidoItem.php); [ObtenerItemPedidoQuery](../../app/Repository/Queries/Restaurante/Pedidos/ObtenerItemPedidoQuery.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** Consultar reglas y repositorios enlazados; no se infiere ausencia de controles.

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

### AutorizarSustitucionIngrediente

**Fuente:** [app/Interactors/Restaurante/Cocina/AutorizarSustitucionIngrediente.php](../../app/Interactors/Restaurante/Cocina/AutorizarSustitucionIngrediente.php)

**Ficha o ámbito operativo:** [COCINA-03](../cocina/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(
        PedidoItem $item,
        int $varianteOriginalId,
        int $varianteSustitutaId,
        float $cantidadRequerida,
        ?float $cantidadUsada = null,
        ?int $usuarioId = null,
        ?string $motivo = null,
    ): SustitucionIngrediente
```

**Dependencias de aplicación:** [EstadoItemPedido](../../app/Enums/Restaurante/EstadoItemPedido.php); [ProductoVariante](../../app/Repository/Models/Catalogos/ProductoVariante.php); [PedidoItem](../../app/Repository/Models/Restaurante/PedidoItem.php); [SustitucionIngrediente](../../app/Repository/Models/Restaurante/SustitucionIngrediente.php); [ExistenciasCocinaRepositorio](../../app/Repository/Persistencia/Restaurante/ExistenciasCocinaRepositorio.php); [RestauranteRepositorioInterface](../../app/Repository/Persistencia/Restaurante/RestauranteRepositorioInterface.php); [ObtenerItemPedidoQuery](../../app/Repository/Queries/Restaurante/Pedidos/ObtenerItemPedidoQuery.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** transacción DB explícita; bloqueo explícito en este archivo

**Rechazos literales declarados:** «La variante sustituta debe ser diferente al ingrediente original.»; «Las variantes especificadas no existen.»; «La cantidad a sustituir debe ser mayor que cero.»; «Partida no encontrada.»; «No se pueden sustituir ingredientes de una partida ya preparada.»; «El retiro ya está confirmado; no se pueden cambiar los ingredientes consumidos.»

**Referencias de pruebas, sin ejecución nueva:** [ConsumirIngredientesPedidoTest](../../tests/Feature/Restaurante/ConsumirIngredientesPedidoTest.php); [LotesRecepcionCocinaTest](../../tests/Feature/Restaurante/LotesRecepcionCocinaTest.php)

### ConfirmarProduccionCocina

**Fuente:** [app/Interactors/Restaurante/Cocina/ConfirmarProduccionCocina.php](../../app/Interactors/Restaurante/Cocina/ConfirmarProduccionCocina.php)

**Ficha o ámbito operativo:** [COCINA-02](../cocina/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function plan(ProcesoCocina $proceso, int $ubicacionId): array
public function ejecutar(int $procesoId, int $varianteResultadoId, int $ubicacionId, float $cantidadObtenida, string $fechaVencimiento, ?int $usuarioId = null, ?string $confirmacion = null, ?array $seleccion = null, ?string $motivo = null): ProcesoCocina
```

**Dependencias de aplicación:** [MedidasCocina](../../app/BusinessLogic/Restaurante/Cocina/MedidasCocina.php); [SeleccionLotes](../../app/BusinessLogic/Restaurante/Cocina/SeleccionLotes.php); [EstadoLote](../../app/Enums/Inventario/EstadoLote.php); [ProductoVariante](../../app/Repository/Models/Catalogos/ProductoVariante.php); [ProcesoCocina](../../app/Repository/Models/Restaurante/ProcesoCocina.php); [ExistenciasCocinaRepositorio](../../app/Repository/Persistencia/Restaurante/ExistenciasCocinaRepositorio.php); [ProduccionCocinaRepositorio](../../app/Repository/Persistencia/Restaurante/ProduccionCocinaRepositorio.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** transacción DB explícita; bloqueo explícito en este archivo

**Rechazos literales declarados:** «La producción ya está confirmada.»; «El consumo de un pedido no puede confirmarse otra vez como producción.»; «Indique cantidad obtenida positiva y vigencia válida.»; «La preparación no tiene una receta configurada.»; «El resultado no puede ser un ingrediente de su propia producción.»; «Ingrediente sin variante configurada.»; «Configure medidas compatibles para justificar el rendimiento de producción.»; «Los lotes de producción cambiaron. Vuelve a abrir la preparación y revisa la lista de retiro.»; «La cantidad obtenida supera las entradas de la receta.»; «La variante no tiene producto asociado.»

**Referencias de pruebas, sin ejecución nueva:** [AsistenteRecetasMenuBuffetTest](../../tests/Feature/Restaurante/AsistenteRecetasMenuBuffetTest.php); [LotesRecepcionCocinaTest](../../tests/Feature/Restaurante/LotesRecepcionCocinaTest.php); [ProduccionBebidasBuffetTest](../../tests/Feature/Restaurante/ProduccionBebidasBuffetTest.php)

### ConfirmarRetiroComanda

**Fuente:** [app/Interactors/Restaurante/Cocina/ConfirmarRetiroComanda.php](../../app/Interactors/Restaurante/Cocina/ConfirmarRetiroComanda.php)

**Ficha o ámbito operativo:** [COCINA-01](../cocina/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function plan(PedidoItem $item): ?array
public function ejecutar(int $itemId, string $confirmacion, ?int $usuarioId, ?array $seleccion = null, ?string $motivo = null): void
```

**Dependencias de aplicación:** [SeleccionLotes](../../app/BusinessLogic/Restaurante/Cocina/SeleccionLotes.php); [EstadoItemPedido](../../app/Enums/Restaurante/EstadoItemPedido.php); [DescontarStockProductoPedido](../../app/Interactors/Restaurante/Pedidos/DescontarStockProductoPedido.php); [Ubicacion](../../app/Repository/Models/Catalogos/Ubicacion.php); [Espacio](../../app/Repository/Models/Espacios/Espacio.php); [PedidoItem](../../app/Repository/Models/Restaurante/PedidoItem.php); [ExistenciasCocinaRepositorio](../../app/Repository/Persistencia/Restaurante/ExistenciasCocinaRepositorio.php); [ObtenerItemPedidoQuery](../../app/Repository/Queries/Restaurante/Pedidos/ObtenerItemPedidoQuery.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** transacción DB explícita; bloqueo explícito en este archivo

**Rechazos literales declarados:** «Partida no encontrada.»; «La partida debe estar en preparación para confirmar el retiro.»; «La lista de lotes cambió. Revisa los lotes actuales antes de confirmar.»

**Referencias de pruebas, sin ejecución nueva:** [ConsumirIngredientesPedidoTest](../../tests/Feature/Restaurante/ConsumirIngredientesPedidoTest.php); [CorreccionesFlujoCocinaTest](../../tests/Feature/Restaurante/CorreccionesFlujoCocinaTest.php); [InterfazOperacionCocinaTest](../../tests/Feature/Restaurante/InterfazOperacionCocinaTest.php); [LotesRecepcionCocinaTest](../../tests/Feature/Restaurante/LotesRecepcionCocinaTest.php); [ProduccionBebidasBuffetTest](../../tests/Feature/Restaurante/ProduccionBebidasBuffetTest.php)

### ConsumirExistenciasCocina

**Fuente:** [app/Interactors/Restaurante/Cocina/ConsumirExistenciasCocina.php](../../app/Interactors/Restaurante/Cocina/ConsumirExistenciasCocina.php)

**Ficha o ámbito operativo:** [COCINA-06](../cocina/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(Collection $stocks, float $cantidad, array $contexto = [], bool $permitirNoDisponibles = false, ?array $seleccion = null): array
```

**Dependencias de aplicación:** [EstadoLote](../../app/Enums/Inventario/EstadoLote.php); [Ubicacion](../../app/Repository/Models/Catalogos/Ubicacion.php); [Stock](../../app/Repository/Models/Shared/Stock.php); [ExistenciasCocinaRepositorio](../../app/Repository/Persistencia/Restaurante/ExistenciasCocinaRepositorio.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** transacción DB explícita

**Rechazos literales declarados:** «La cantidad a consumir debe ser mayor que cero.»; «La cantidad de cada lote debe ser positiva y finita.»; «Las cantidades elegidas deben cubrir exactamente cada ingrediente.»; «Stock insuficiente para completar la operación de cocina.»; «No se encuentra el lote del insumo.»; «El lote está vencido o no está disponible.»; «Otro retiro cambió el saldo. Actualice los lotes o solicite reposición.»; «El saldo del lote no coincide con sus existencias; concilie el inventario antes de continuar.»

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

### ConsumirIngredientesPedido

**Fuente:** [app/Interactors/Restaurante/Cocina/ConsumirIngredientesPedido.php](../../app/Interactors/Restaurante/Cocina/ConsumirIngredientesPedido.php)

**Ficha o ámbito operativo:** [COCINA-01](../cocina/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(PedidoItem $item, ?int $usuarioId = null, ?array $seleccion = null, ?string $motivo = null): array
public function necesidades(PedidoItem $item): array
```

**Dependencias de aplicación:** [CalcularCantidadIngredienteReceta](../../app/BusinessLogic/Restaurante/Cocina/CalcularCantidadIngredienteReceta.php); [PedidoItem](../../app/Repository/Models/Restaurante/PedidoItem.php); [ExistenciasCocinaRepositorio](../../app/Repository/Persistencia/Restaurante/ExistenciasCocinaRepositorio.php); [RestauranteRepositorioInterface](../../app/Repository/Persistencia/Restaurante/RestauranteRepositorioInterface.php); [ObtenerIngredientesPedidoQuery](../../app/Repository/Queries/Restaurante/Pedidos/ObtenerIngredientesPedidoQuery.php); [ObtenerItemPedidoQuery](../../app/Repository/Queries/Restaurante/Pedidos/ObtenerItemPedidoQuery.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** transacción DB explícita; bloqueo explícito en este archivo

**Rechazos literales declarados:** «Partida no encontrada.»; «Stock insuficiente para »

**Referencias de pruebas, sin ejecución nueva:** [ConsumirIngredientesPedidoTest](../../tests/Feature/Restaurante/ConsumirIngredientesPedidoTest.php)

### CrearSolicitudAbastecimientoCocina

**Fuente:** [app/Interactors/Restaurante/Cocina/CrearSolicitudAbastecimientoCocina.php](../../app/Interactors/Restaurante/Cocina/CrearSolicitudAbastecimientoCocina.php)

**Ficha o ámbito operativo:** [COCINA-04](../cocina/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(
        string $motivo,
        array $items,
        ?string $fechaNecesita = null,
        ?int $colaboradorId = null
    ): Solicitud
```

**Dependencias de aplicación:** [EstadoSolicitud](../../app/Enums/Compras/EstadoSolicitud.php); [NotificadorCompras](../../app/Notifications/Compras/NotificadorCompras.php); [Solicitud](../../app/Repository/Models/Compras/Solicitud.php); [RestauranteRepositorioInterface](../../app/Repository/Persistencia/Restaurante/RestauranteRepositorioInterface.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** transacción DB explícita

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** [RestauranteInterfazBrowserTest](../../tests/Browser/RestauranteInterfazBrowserTest.php); [CrearSolicitudAbastecimientoCocinaTest](../../tests/Feature/Restaurante/CrearSolicitudAbastecimientoCocinaTest.php); [LotesRecepcionCocinaTest](../../tests/Feature/Restaurante/LotesRecepcionCocinaTest.php)

### DespacharSolicitudAbastecimientoCocina

**Fuente:** [app/Interactors/Restaurante/Cocina/DespacharSolicitudAbastecimientoCocina.php](../../app/Interactors/Restaurante/Cocina/DespacharSolicitudAbastecimientoCocina.php)

**Ficha o ámbito operativo:** [COCINA-04](../cocina/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(
        Solicitud $solicitud,
        int $ubicacionOrigenId,
        ?int $ubicacionDestinoId = null,
        ?int $usuarioId = null,
        ?array $lotes = null,
        ?string $motivo = null,
    ): Solicitud
public function opciones(SolicitudItem $item, int $origenId): array
public function sugerencia(SolicitudItem $item, int $origenId, bool $bloquear = false): array
public function cantidad(SolicitudItem $item): float
```

**Dependencias de aplicación:** [EstadoSolicitud](../../app/Enums/Compras/EstadoSolicitud.php); [Ubicacion](../../app/Repository/Models/Catalogos/Ubicacion.php); [Solicitud](../../app/Repository/Models/Compras/Solicitud.php); [SolicitudItem](../../app/Repository/Models/Compras/SolicitudItem.php); [Stock](../../app/Repository/Models/Shared/Stock.php); [User](../../app/Repository/Models/User.php); [ExistenciasCocinaRepositorio](../../app/Repository/Persistencia/Restaurante/ExistenciasCocinaRepositorio.php); [RestauranteRepositorioInterface](../../app/Repository/Persistencia/Restaurante/RestauranteRepositorioInterface.php)

**Permisos literales en este archivo:** `Inventario:ResolverAbastecimientoCocina`

**Controles locales identificados:** transacción DB explícita; bloqueo explícito en este archivo

**Rechazos literales declarados:** «La solicitud ya fue abastecida; no se puede repetir el despacho.»; «Solo se puede despachar una solicitud aprobada.»; «Seleccione ubicación origen y destino válidas.»; «Debe autorizar este despacho un usuario con permiso de inventario.»; «Indique un lote distinto y una cantidad positiva en cada línea.»; «Los lotes confirmados deben cubrir la cantidad aprobada.»; «Indique el motivo si retira lotes distintos de los sugeridos.»

**Referencias de pruebas, sin ejecución nueva:** [CrearSolicitudAbastecimientoCocinaTest](../../tests/Feature/Restaurante/CrearSolicitudAbastecimientoCocinaTest.php); [LotesRecepcionCocinaTest](../../tests/Feature/Restaurante/LotesRecepcionCocinaTest.php)

### GestionarBuffet

**Fuente:** [app/Interactors/Restaurante/Cocina/GestionarBuffet.php](../../app/Interactors/Restaurante/Cocina/GestionarBuffet.php)

**Ficha o ámbito operativo:** [COCINA-07](../cocina/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function crear(array $data, ?int $usuarioId = null): Buffet
public function abastecer(int $buffetId, int $stockId, float $cantidad): Buffet
public function cerrar(int $buffetId, int $comensales, array $mediciones): Buffet
public function cargarCuenta(int $buffetId, int $cuentaId, int $personas, int $paquetes, ?int $usuarioId = null): Buffet
public function descartarSobrantes(int $buffetId, string $motivo): void
```

**Dependencias de aplicación:** [EstadoLote](../../app/Enums/Inventario/EstadoLote.php); [RegistrarDetalleCuenta](../../app/Interactors/Cuentas/Gestion/RegistrarDetalleCuenta.php); [Ubicacion](../../app/Repository/Models/Catalogos/Ubicacion.php); [Buffet](../../app/Repository/Models/Restaurante/Buffet.php); [BuffetRepositorio](../../app/Repository/Persistencia/Restaurante/BuffetRepositorio.php); [ExistenciasCocinaRepositorio](../../app/Repository/Persistencia/Restaurante/ExistenciasCocinaRepositorio.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** transacción DB explícita; bloqueo explícito en este archivo

**Rechazos literales declarados:** «Indique nombre y modalidad válidos.»; «Los precios deben ser válidos.»; «Configure una moneda para el buffet.»; «El buffet ya está cerrado.»; «Configure las bodegas autorizadas del buffet antes de enviar alimentos.»; «Existencia o cantidad no válida para abastecer el buffet.»; «Esta presentación no pertenece al menú. Envíe el producto preparado del platillo seleccionado.»; «El lote no está disponible para servir.»; «Estado o comensales inválidos para el cierre.»; «Debe medir todas las existencias del buffet.»; «No repita existencias en el cierre.»; «El sobrante y la pérdida deben corresponder a la cantidad enviada.»; «El buffet ya tiene un cargo registrado.»; «Las cantidades no corresponden a la modalidad.»; «Indique personas o paquetes con precio positivo.»; «La moneda y la reserva de la cuenta deben coincidir con el buffet.»; «Cierre el buffet e indique el motivo del descarte.»

**Referencias de pruebas, sin ejecución nueva:** [AsistenteRecetasMenuBuffetTest](../../tests/Feature/Restaurante/AsistenteRecetasMenuBuffetTest.php); [InterfazOperacionCocinaTest](../../tests/Feature/Restaurante/InterfazOperacionCocinaTest.php); [LotesRecepcionCocinaTest](../../tests/Feature/Restaurante/LotesRecepcionCocinaTest.php); [ProduccionBebidasBuffetTest](../../tests/Feature/Restaurante/ProduccionBebidasBuffetTest.php)

### MarcarItemPedidoListo

**Fuente:** [app/Interactors/Restaurante/Cocina/MarcarItemPedidoListo.php](../../app/Interactors/Restaurante/Cocina/MarcarItemPedidoListo.php)

**Ficha o ámbito operativo:** [RESTAURANTE-04](../restaurante/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(int $itemId): ?PedidoItem
```

**Dependencias de aplicación:** [EstadoItemPedido](../../app/Enums/Restaurante/EstadoItemPedido.php); [EstadoPedido](../../app/Enums/Restaurante/EstadoPedido.php); [RecalcularTotalesPedido](../../app/Interactors/Restaurante/Pedidos/RecalcularTotalesPedido.php); [Pedido](../../app/Repository/Models/Restaurante/Pedido.php); [PedidoItem](../../app/Repository/Models/Restaurante/PedidoItem.php); [RestauranteRepositorioInterface](../../app/Repository/Persistencia/Restaurante/RestauranteRepositorioInterface.php); [ObtenerItemPedidoQuery](../../app/Repository/Queries/Restaurante/Pedidos/ObtenerItemPedidoQuery.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** transacción DB explícita; bloqueo explícito en este archivo

**Rechazos literales declarados:** «El plato debe estar en preparación antes de marcarlo como listo.»; «Confirma los lotes retirados antes de marcar la partida como lista.»

**Referencias de pruebas, sin ejecución nueva:** [MarcarItemPedidoListoTest](../../tests/Feature/Restaurante/MarcarItemPedidoListoTest.php)

### MarcarItemServido

**Fuente:** [app/Interactors/Restaurante/Cocina/MarcarItemServido.php](../../app/Interactors/Restaurante/Cocina/MarcarItemServido.php)

**Ficha o ámbito operativo:** [RESTAURANTE-04](../restaurante/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(int $itemId): ?PedidoItem
```

**Dependencias de aplicación:** [EstadoItemPedido](../../app/Enums/Restaurante/EstadoItemPedido.php); [EstadoPedido](../../app/Enums/Restaurante/EstadoPedido.php); [RecalcularTotalesPedido](../../app/Interactors/Restaurante/Pedidos/RecalcularTotalesPedido.php); [Pedido](../../app/Repository/Models/Restaurante/Pedido.php); [PedidoItem](../../app/Repository/Models/Restaurante/PedidoItem.php); [RestauranteRepositorioInterface](../../app/Repository/Persistencia/Restaurante/RestauranteRepositorioInterface.php); [ObtenerItemPedidoQuery](../../app/Repository/Queries/Restaurante/Pedidos/ObtenerItemPedidoQuery.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** transacción DB explícita; bloqueo explícito en este archivo

**Rechazos literales declarados:** «El plato debe estar listo antes de marcarlo como servido.»

**Referencias de pruebas, sin ejecución nueva:** [MarcarItemServidoTest](../../tests/Feature/Restaurante/MarcarItemServidoTest.php)

### MarcarTodosItemsServidos

**Fuente:** [app/Interactors/Restaurante/Cocina/MarcarTodosItemsServidos.php](../../app/Interactors/Restaurante/Cocina/MarcarTodosItemsServidos.php)

**Ficha o ámbito operativo:** [RESTAURANTE-04](../restaurante/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(int $pedidoId): array
```

**Dependencias de aplicación:** [PedidoItem](../../app/Repository/Models/Restaurante/PedidoItem.php); [ObtenerItemPedidoQuery](../../app/Repository/Queries/Restaurante/Pedidos/ObtenerItemPedidoQuery.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** Consultar reglas y repositorios enlazados; no se infiere ausencia de controles.

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** [FlujoPublicoRestauranteTest](../../tests/Feature/Restaurante/FlujoPublicoRestauranteTest.php)

### OrganizarServicioBuffet

**Fuente:** [app/Interactors/Restaurante/Cocina/OrganizarServicioBuffet.php](../../app/Interactors/Restaurante/Cocina/OrganizarServicioBuffet.php)

**Ficha o ámbito operativo:** [COCINA-07](../cocina/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function crear(array $datos, string $servicio, array $menu, ?int $usuarioId = null): Buffet
public function autorizarBodegas(int $buffetId, array $ids): void
public function configurar(int $buffetId, string $servicio, array $menu): Buffet
```

**Dependencias de aplicación:** [Buffet](../../app/Repository/Models/Restaurante/Buffet.php); [BuffetRepositorio](../../app/Repository/Persistencia/Restaurante/BuffetRepositorio.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** transacción DB explícita; bloqueo explícito en este archivo

**Rechazos literales declarados:** «Seleccione bodegas activas para un servicio abierto.»; «Elija quién sirve e incluya al menos un platillo en un buffet abierto.»; «Cada platillo debe tener receta, presentación activa y porciones previstas positivas.»; «No repita platillos ni asigne la misma presentación a dos platillos.»; «Seleccione el producto terminado del platillo, no uno de sus ingredientes.»; «No quite del menú productos que ya fueron enviados al buffet.»

**Referencias de pruebas, sin ejecución nueva:** [AsistenteRecetasMenuBuffetTest](../../tests/Feature/Restaurante/AsistenteRecetasMenuBuffetTest.php); [LotesRecepcionCocinaTest](../../tests/Feature/Restaurante/LotesRecepcionCocinaTest.php)

### ProcesarProcesoCocina

**Fuente:** [app/Interactors/Restaurante/Cocina/ProcesarProcesoCocina.php](../../app/Interactors/Restaurante/Cocina/ProcesarProcesoCocina.php)

**Ficha o ámbito operativo:** [COCINA-02](../cocina/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function guardar(?ProcesoCocina $proceso, array $data, ?int $usuarioId = null): ProcesoCocina
```

**Dependencias de aplicación:** [CalcularCostoProcesoCocina](../../app/BusinessLogic/Restaurante/Cocina/CalcularCostoProcesoCocina.php); [UbicacionCocina](../../app/Enums/Restaurante/UbicacionCocina.php); [ProcesoCocina](../../app/Repository/Models/Restaurante/ProcesoCocina.php); [RestauranteRepositorioInterface](../../app/Repository/Persistencia/Restaurante/RestauranteRepositorioInterface.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** transacción DB explícita

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** [RestauranteInterfazBrowserTest](../../tests/Browser/RestauranteInterfazBrowserTest.php); [AsistenteRecetasMenuBuffetTest](../../tests/Feature/Restaurante/AsistenteRecetasMenuBuffetTest.php); [LotesRecepcionCocinaTest](../../tests/Feature/Restaurante/LotesRecepcionCocinaTest.php); [ProduccionBebidasBuffetTest](../../tests/Feature/Restaurante/ProduccionBebidasBuffetTest.php)

### RecibirDespachoCocina

**Fuente:** [app/Interactors/Restaurante/Cocina/RecibirDespachoCocina.php](../../app/Interactors/Restaurante/Cocina/RecibirDespachoCocina.php)

**Ficha o ámbito operativo:** [COCINA-05](../cocina/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(int $id, float $cantidad, float $pendienteEsperado, int $usuarioId, ?string $observaciones = null): void
```

**Dependencias de aplicación:** [EstadoLote](../../app/Enums/Inventario/EstadoLote.php); [DespachoCocinaRepositorio](../../app/Repository/Persistencia/Restaurante/DespachoCocinaRepositorio.php); [ExistenciasCocinaRepositorio](../../app/Repository/Persistencia/Restaurante/ExistenciasCocinaRepositorio.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** transacción DB explícita; bloqueo explícito en este archivo

**Rechazos literales declarados:** «La recepción cambió o la cantidad es inválida. Actualice el despacho antes de continuar.»; «Explique la diferencia. El saldo quedará en tránsito hasta completar la recepción.»; «El lote está vencido o bloqueado. Registre la incidencia con inventario antes de recibir.»; «El saldo en tránsito requiere conciliación.»

**Referencias de pruebas, sin ejecución nueva:** [CrearSolicitudAbastecimientoCocinaTest](../../tests/Feature/Restaurante/CrearSolicitudAbastecimientoCocinaTest.php); [LotesRecepcionCocinaTest](../../tests/Feature/Restaurante/LotesRecepcionCocinaTest.php)

### ReenviarItemsPendientesACocina

**Fuente:** [app/Interactors/Restaurante/Cocina/ReenviarItemsPendientesACocina.php](../../app/Interactors/Restaurante/Cocina/ReenviarItemsPendientesACocina.php)

**Ficha o ámbito operativo:** [RESTAURANTE-04](../restaurante/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(Pedido $pedido): Pedido
```

**Dependencias de aplicación:** [EstadoItemPedido](../../app/Enums/Restaurante/EstadoItemPedido.php); [PedidoEnviadoACocina](../../app/Events/Restaurante/PedidoEnviadoACocina.php); [RegistrarDetalleCuenta](../../app/Interactors/Cuentas/Gestion/RegistrarDetalleCuenta.php); [BloquearItemsPorFaltaStock](../../app/Interactors/Restaurante/Pedidos/BloquearItemsPorFaltaStock.php); [RecalcularTotalesPedido](../../app/Interactors/Restaurante/Pedidos/RecalcularTotalesPedido.php); [NotificadorRestaurante](../../app/Notifications/Restaurante/NotificadorRestaurante.php); [Cuenta](../../app/Repository/Models/Cuentas/Cuenta.php); [Pedido](../../app/Repository/Models/Restaurante/Pedido.php); [RestauranteRepositorioInterface](../../app/Repository/Persistencia/Restaurante/RestauranteRepositorioInterface.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** transacción DB explícita

**Rechazos literales declarados:** «Pedido no encontrado.»; «No hay items pendientes para reenviar a cocina.»

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

### RegistrarMermaCocina

**Fuente:** [app/Interactors/Restaurante/Cocina/RegistrarMermaCocina.php](../../app/Interactors/Restaurante/Cocina/RegistrarMermaCocina.php)

**Ficha o ámbito operativo:** [COCINA-06](../cocina/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(string $fecha, int $ubicacionId, array $items, ?int $usuarioId = null): array
```

**Dependencias de aplicación:** [ExistenciasCocinaRepositorio](../../app/Repository/Persistencia/Restaurante/ExistenciasCocinaRepositorio.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** transacción DB explícita

**Rechazos literales declarados:** «Debe registrar al menos una pérdida.»; «Indique el motivo de la pérdida.»

**Referencias de pruebas, sin ejecución nueva:** [CorreccionesFlujoCocinaTest](../../tests/Feature/Restaurante/CorreccionesFlujoCocinaTest.php)

### RegistrarProcesoCocina

**Fuente:** [app/Interactors/Restaurante/Cocina/RegistrarProcesoCocina.php](../../app/Interactors/Restaurante/Cocina/RegistrarProcesoCocina.php)

**Ficha o ámbito operativo:** [COCINA-02](../cocina/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(array $data): ProcesoCocina
```

**Dependencias de aplicación:** [UbicacionCocina](../../app/Enums/Restaurante/UbicacionCocina.php); [ProcesoCocina](../../app/Repository/Models/Restaurante/ProcesoCocina.php); [RestauranteRepositorioInterface](../../app/Repository/Persistencia/Restaurante/RestauranteRepositorioInterface.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** transacción DB explícita

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

### RegistrarReglaTransformacionMateriaPrima

**Fuente:** [app/Interactors/Restaurante/Cocina/RegistrarReglaTransformacionMateriaPrima.php](../../app/Interactors/Restaurante/Cocina/RegistrarReglaTransformacionMateriaPrima.php)

**Ficha o ámbito operativo:** [COCINA-02](../cocina/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(array $datos): RecetaTransformacionMateriaPrima
```

**Dependencias de aplicación:** [RecetaTransformacionMateriaPrima](../../app/Repository/Models/Restaurante/RecetaTransformacionMateriaPrima.php); [RecetaTransformacionMateriaPrimaRepositorioInterface](../../app/Repository/Persistencia/Restaurante/RecetaTransformacionMateriaPrimaRepositorioInterface.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** Consultar reglas y repositorios enlazados; no se infiere ausencia de controles.

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

### ReimprimirComanda

**Fuente:** [app/Interactors/Restaurante/Cocina/ReimprimirComanda.php](../../app/Interactors/Restaurante/Cocina/ReimprimirComanda.php)

**Ficha o ámbito operativo:** [RESTAURANTE-04](../restaurante/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(int $pedidoId): Pedido
```

**Dependencias de aplicación:** [ReimprimirComandaAction](../../app/Actions/Restaurante/Cocina/ReimprimirComandaAction.php); [Pedido](../../app/Repository/Models/Restaurante/Pedido.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** Consultar reglas y repositorios enlazados; no se infiere ausencia de controles.

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

### ResolverSolicitudAbastecimientoCocina

**Fuente:** [app/Interactors/Restaurante/Cocina/ResolverSolicitudAbastecimientoCocina.php](../../app/Interactors/Restaurante/Cocina/ResolverSolicitudAbastecimientoCocina.php)

**Ficha o ámbito operativo:** [COCINA-04](../cocina/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(Solicitud $solicitud, ?int $usuarioId = null, ?string $confirmacion = null): Solicitud
public function plan(Solicitud $solicitud, ?int $destinoId = null): array
```

**Dependencias de aplicación:** [EstadoSolicitud](../../app/Enums/Compras/EstadoSolicitud.php); [NotificadorCompras](../../app/Notifications/Compras/NotificadorCompras.php); [Solicitud](../../app/Repository/Models/Compras/Solicitud.php); [SolicitudItem](../../app/Repository/Models/Compras/SolicitudItem.php); [User](../../app/Repository/Models/User.php); [ExistenciasCocinaRepositorio](../../app/Repository/Persistencia/Restaurante/ExistenciasCocinaRepositorio.php); [RestauranteRepositorioInterface](../../app/Repository/Persistencia/Restaurante/RestauranteRepositorioInterface.php)

**Permisos literales en este archivo:** `Inventario:ResolverAbastecimientoCocina`

**Controles locales identificados:** transacción DB explícita; bloqueo explícito en este archivo

**Rechazos literales declarados:** «La solicitud ya fue abastecida; no se puede repetir el despacho.»; «Solo se puede resolver inventario de una solicitud aprobada.»; «Inventario interno insuficiente. Genere cotización / orden de compra para: »; «Los lotes sugeridos cambiaron. Vuelva a abrir el despacho y revise la lista de retiro.»; «Debe autorizar esta resolución un usuario con permiso de inventario.»

**Referencias de pruebas, sin ejecución nueva:** [CrearSolicitudAbastecimientoCocinaTest](../../tests/Feature/Restaurante/CrearSolicitudAbastecimientoCocinaTest.php)

### SustituirIngredienteEnPreparacion

**Fuente:** [app/Interactors/Restaurante/Cocina/SustituirIngredienteEnPreparacion.php](../../app/Interactors/Restaurante/Cocina/SustituirIngredienteEnPreparacion.php)

**Ficha o ámbito operativo:** [COCINA-03](../cocina/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function opciones(PedidoItem $item): array
public function ejecutar(int $itemId, int $originalId, int $sustitutaId, float $cantidadUsada, int $usuarioId, string $motivo): void
```

**Dependencias de aplicación:** [CalcularCantidadIngredienteReceta](../../app/BusinessLogic/Restaurante/Cocina/CalcularCantidadIngredienteReceta.php); [EstadoItemPedido](../../app/Enums/Restaurante/EstadoItemPedido.php); [PedidoItem](../../app/Repository/Models/Restaurante/PedidoItem.php); [ObtenerIngredientesPedidoQuery](../../app/Repository/Queries/Restaurante/Pedidos/ObtenerIngredientesPedidoQuery.php); [ObtenerItemPedidoQuery](../../app/Repository/Queries/Restaurante/Pedidos/ObtenerItemPedidoQuery.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** transacción DB explícita; bloqueo explícito en este archivo

**Rechazos literales declarados:** «Partida no encontrada.»; «Seleccione un ingrediente de la receta, la cantidad del sustituto y el motivo autorizado.»

**Referencias de pruebas, sin ejecución nueva:** [LotesRecepcionCocinaTest](../../tests/Feature/Restaurante/LotesRecepcionCocinaTest.php)

### TransformarMateriaPrimaCocina

**Fuente:** [app/Interactors/Restaurante/Cocina/TransformarMateriaPrimaCocina.php](../../app/Interactors/Restaurante/Cocina/TransformarMateriaPrimaCocina.php)

**Ficha o ámbito operativo:** [COCINA-02](../cocina/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function plan(int $varianteId, int $ubicacionId, float $cantidad): array
public function ejecutar(array $data, ?int $usuarioId = null): TransformacionMateriaPrima
```

**Dependencias de aplicación:** [MedidasCocina](../../app/BusinessLogic/Restaurante/Cocina/MedidasCocina.php); [SeleccionLotes](../../app/BusinessLogic/Restaurante/Cocina/SeleccionLotes.php); [TipoProducto](../../app/Enums/Catalogos/TipoProducto.php); [EstadoLote](../../app/Enums/Inventario/EstadoLote.php); [Producto](../../app/Repository/Models/Catalogos/Producto.php); [ProductoVariante](../../app/Repository/Models/Catalogos/ProductoVariante.php); [Ubicacion](../../app/Repository/Models/Catalogos/Ubicacion.php); [TransformacionMateriaPrima](../../app/Repository/Models/Restaurante/TransformacionMateriaPrima.php); [Stock](../../app/Repository/Models/Shared/Stock.php); [ExistenciasCocinaRepositorio](../../app/Repository/Persistencia/Restaurante/ExistenciasCocinaRepositorio.php); [RestauranteRepositorioInterface](../../app/Repository/Persistencia/Restaurante/RestauranteRepositorioInterface.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** transacción DB explícita

**Rechazos literales declarados:** «Seleccione producto, variante, ubicación y cantidad origen válidos.»; «Debe registrar al menos un resultado o merma.»; «Resultado de transformación inválido.»; «Cada resultado debe tener producto, variante, ubicación y cantidad válidos.»; «Configure unidades compatibles antes de transformar.»; «El rendimiento supera la materia prima disponible; revise unidades y cantidades.»; «Los lotes cambiaron. Revisa el insumo y la cantidad antes de confirmar de nuevo.»; «El costo de origen debe conciliarse antes de transformar.»; «La vigencia de salida no puede ampliar la del origen ni estar vencida.»; «Indique el vencimiento de la preparación perecedera que quedará en inventario.»

**Referencias de pruebas, sin ejecución nueva:** [CorreccionesFlujoCocinaTest](../../tests/Feature/Restaurante/CorreccionesFlujoCocinaTest.php); [LotesRecepcionCocinaTest](../../tests/Feature/Restaurante/LotesRecepcionCocinaTest.php); [ProcesarProcesoCocinaTest](../../tests/Feature/Restaurante/ProcesarProcesoCocinaTest.php); [ProduccionBebidasBuffetTest](../../tests/Feature/Restaurante/ProduccionBebidasBuffetTest.php)

### TrasladarExistenciasCocina

**Fuente:** [app/Interactors/Restaurante/Cocina/TrasladarExistenciasCocina.php](../../app/Interactors/Restaurante/Cocina/TrasladarExistenciasCocina.php)

**Ficha o ámbito operativo:** [COCINA-05](../cocina/operacion.md); [COCINA-06](../cocina/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(int $varianteId, int $origenId, int $destinoId, float $cantidad, array $contexto = [], ?int $stockId = null): void
```

**Dependencias de aplicación:** [EstadoLote](../../app/Enums/Inventario/EstadoLote.php); [DespachoCocinaRepositorio](../../app/Repository/Persistencia/Restaurante/DespachoCocinaRepositorio.php); [ExistenciasCocinaRepositorio](../../app/Repository/Persistencia/Restaurante/ExistenciasCocinaRepositorio.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** transacción DB explícita

**Rechazos literales declarados:** «Indique ubicaciones distintas y cantidad positiva.»; «Stock insuficiente en bodega para el traslado a cocina.»; «El lote confirmado ya no está disponible para el despacho.»; «Falta la solicitud de despacho.»

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

### AbrirCuentaYConsumoRestaurante

**Fuente:** [app/Interactors/Restaurante/Cuentas/AbrirCuentaYConsumoRestaurante.php](../../app/Interactors/Restaurante/Cuentas/AbrirCuentaYConsumoRestaurante.php)

**Ficha o ámbito operativo:** [RESTAURANTE-02](../restaurante/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(Pedido $pedido, ?int $usuarioId = null): array
```

**Dependencias de aplicación:** [TipoCuenta](../../app/Enums/Cuentas/TipoCuenta.php); [AbrirCuenta](../../app/Interactors/Cuentas/Gestion/AbrirCuenta.php); [TransferirPedidoACuenta](../../app/Interactors/Cuentas/Gestion/TransferirPedidoACuenta.php); [AsignarCuentaAPedido](../../app/Interactors/Restaurante/Pedidos/AsignarCuentaAPedido.php); [Cuenta](../../app/Repository/Models/Cuentas/Cuenta.php); [CuentaDetalle](../../app/Repository/Models/Cuentas/CuentaDetalle.php); [Pedido](../../app/Repository/Models/Restaurante/Pedido.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** transacción DB explícita

**Rechazos literales declarados:** «Ya existe una cuenta abierta para este pedido.»

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

### AplicarDescuentoCuenta

**Fuente:** [app/Interactors/Restaurante/Cuentas/AplicarDescuentoCuenta.php](../../app/Interactors/Restaurante/Cuentas/AplicarDescuentoCuenta.php)

**Ficha o ámbito operativo:** [RESTAURANTE-06](../restaurante/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(
        int $pedidoId,
        float $descuentoPorcentaje = 0.0,
        float $descuentoMonto = 0.0,
        ?string $motivo = null,
        ?int $usuarioId = null
    ): Pedido
```

**Dependencias de aplicación:** [BaseCalculo](../../app/Enums/Cuentas/BaseCalculo.php); [ModoCargo](../../app/Enums/Cuentas/ModoCargo.php); [TipoCargo](../../app/Enums/Cuentas/TipoCargo.php); [EstadoGeneral](../../app/Enums/Shared/EstadoGeneral.php); [RecalcularCuenta](../../app/Interactors/Cuentas/Gestion/RecalcularCuenta.php); [Cuenta](../../app/Repository/Models/Cuentas/Cuenta.php); [CuentaCargo](../../app/Repository/Models/Cuentas/CuentaCargo.php); [Pedido](../../app/Repository/Models/Restaurante/Pedido.php); [CuentaRepositorioInterface](../../app/Repository/Persistencia/Cuentas/CuentaRepositorioInterface.php); [RestauranteRepositorioInterface](../../app/Repository/Persistencia/Restaurante/RestauranteRepositorioInterface.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** transacción DB explícita

**Rechazos literales declarados:** «El porcentaje de descuento debe estar entre 0% y 100%.»; «El monto de descuento no puede ser negativo.»; «Para aplicar un descuento el pedido debe estar asociado a una cuenta.»

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

### CambiarEstadoMesa

**Fuente:** [app/Interactors/Restaurante/Mesas/CambiarEstadoMesa.php](../../app/Interactors/Restaurante/Mesas/CambiarEstadoMesa.php)

**Ficha o ámbito operativo:** [RESTAURANTE-05](../restaurante/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(
        int $mesaId,
        EstadoEspacio $estado,
        MotivoTransicionMesa $motivo = MotivoTransicionMesa::Manual,
    ): Espacio
```

**Dependencias de aplicación:** [ValidarTransicionMesa](../../app/BusinessLogic/Restaurante/Mesas/ValidarTransicionMesa.php); [EstadoEspacio](../../app/Enums/HabitacionesEspacios/EstadoEspacio.php); [MotivoTransicionMesa](../../app/Enums/Restaurante/MotivoTransicionMesa.php); [RegistrarSolicitudLimpieza](../../app/Interactors/Limpieza/Ejecucion/RegistrarSolicitudLimpieza.php); [Espacio](../../app/Repository/Models/Espacios/Espacio.php); [RestauranteRepositorioInterface](../../app/Repository/Persistencia/Restaurante/RestauranteRepositorioInterface.php); [ObtenerMesaQuery](../../app/Repository/Queries/Restaurante/Mesas/ObtenerMesaQuery.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** Consultar reglas y repositorios enlazados; no se infiere ausencia de controles.

**Rechazos literales declarados:** «La mesa seleccionada no existe.»

**Referencias de pruebas, sin ejecución nueva:** [MesaTrazabilidadYLimpiezaTest](../../tests/Feature/Restaurante/MesaTrazabilidadYLimpiezaTest.php)

### CancelarReservaMesa

**Fuente:** [app/Interactors/Restaurante/Mesas/CancelarReservaMesa.php](../../app/Interactors/Restaurante/Mesas/CancelarReservaMesa.php)

**Ficha o ámbito operativo:** [RESTAURANTE-01](../restaurante/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(int $mesaId, ?string $motivo = null): void
```

**Dependencias de aplicación:** [EstadoEspacio](../../app/Enums/HabitacionesEspacios/EstadoEspacio.php); [EstadoReserva](../../app/Enums/Reservas/EstadoReserva.php); [MotivoTransicionMesa](../../app/Enums/Restaurante/MotivoTransicionMesa.php); [Espacio](../../app/Repository/Models/Espacios/Espacio.php); [Reserva](../../app/Repository/Models/Reservas/Reserva.php); [ReservaRepositorioInterface](../../app/Repository/Persistencia/Reservas/ReservaRepositorioInterface.php); [RestauranteRepositorioInterface](../../app/Repository/Persistencia/Restaurante/RestauranteRepositorioInterface.php); [ObtenerReservasVigentesMesaQuery](../../app/Repository/Queries/Restaurante/Mesas/ObtenerReservasVigentesMesaQuery.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** transacción DB explícita

**Rechazos literales declarados:** «Mesa no encontrada.»

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

### ConfirmarLlegadaReservaMesa

**Fuente:** [app/Interactors/Restaurante/Mesas/ConfirmarLlegadaReservaMesa.php](../../app/Interactors/Restaurante/Mesas/ConfirmarLlegadaReservaMesa.php)

**Ficha o ámbito operativo:** [RESTAURANTE-01](../restaurante/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(int $mesaId, ?int $meseroId = null): Pedido
```

**Dependencias de aplicación:** [EstadoEspacio](../../app/Enums/HabitacionesEspacios/EstadoEspacio.php); [EstadoReserva](../../app/Enums/Reservas/EstadoReserva.php); [MotivoTransicionMesa](../../app/Enums/Restaurante/MotivoTransicionMesa.php); [AbrirPedidoMesa](../../app/Interactors/Restaurante/Pedidos/AbrirPedidoMesa.php); [EnviarPedidoACocina](../../app/Interactors/Restaurante/Pedidos/EnviarPedidoACocina.php); [Pedido](../../app/Repository/Models/Restaurante/Pedido.php); [CuentaRepositorioInterface](../../app/Repository/Persistencia/Cuentas/CuentaRepositorioInterface.php); [ReservaRepositorioInterface](../../app/Repository/Persistencia/Reservas/ReservaRepositorioInterface.php); [RestauranteRepositorioInterface](../../app/Repository/Persistencia/Restaurante/RestauranteRepositorioInterface.php); [BloquearLlegadaReservaMesaQuery](../../app/Repository/Queries/Restaurante/Mesas/BloquearLlegadaReservaMesaQuery.php); [ObtenerReservasVigentesMesaQuery](../../app/Repository/Queries/Restaurante/Mesas/ObtenerReservasVigentesMesaQuery.php); [ObtenerDatosPedidoFormQuery](../../app/Repository/Queries/Restaurante/Pedidos/ObtenerDatosPedidoFormQuery.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** transacción DB explícita

**Rechazos literales declarados:** «La mesa ya está ocupada o no permite confirmar otra llegada.»; «No existe una reserva vigente para confirmar en este horario.»; «La llegada de esta reserva ya fue confirmada o la reserva no está vigente.»; «La reserva no tiene una cuenta válida. Recepción debe revisarla antes de confirmar.»

**Referencias de pruebas, sin ejecución nueva:** [FlujoPublicoRestauranteTest](../../tests/Feature/Restaurante/FlujoPublicoRestauranteTest.php)

### CrearReservaMesaPublica

**Fuente:** [app/Interactors/Restaurante/Mesas/CrearReservaMesaPublica.php](../../app/Interactors/Restaurante/Mesas/CrearReservaMesaPublica.php)

**Ficha o ámbito operativo:** [RESTAURANTE-01](../restaurante/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(array $datos): array
```

**Dependencias de aplicación:** [ConstruirUrlWhatsapp](../../app/Actions/Restaurante/ConstruirUrlWhatsapp.php); [ResolverUnionMesasAuto](../../app/BusinessLogic/Restaurante/Mesas/ResolverUnionMesasAuto.php); [VerificarRestauranteActivo](../../app/BusinessLogic/Restaurante/Mesas/VerificarRestauranteActivo.php); [PasarelaCodigo](../../app/Enums/Facturacion/PasarelaCodigo.php); [TipoPagoReserva](../../app/Enums/Reservas/TipoPagoReserva.php); [TipoReserva](../../app/Enums/Reservas/TipoReserva.php); [CrearReserva](../../app/Interactors/Reservas/Gestion/CrearReserva.php); [RegistrarClienteRapido](../../app/Interactors/Restaurante/Pedidos/RegistrarClienteRapido.php); [Cliente](../../app/Repository/Models/Clientes/Cliente.php); [Espacio](../../app/Repository/Models/Espacios/Espacio.php); [Reserva](../../app/Repository/Models/Reservas/Reserva.php); [ObtenerMesaQuery](../../app/Repository/Queries/Restaurante/Mesas/ObtenerMesaQuery.php); [ObtenerMesasActivasQuery](../../app/Repository/Queries/Restaurante/Mesas/ObtenerMesasActivasQuery.php); [ObtenerPreordenPublicaQuery](../../app/Repository/Queries/Restaurante/Pedidos/ObtenerPreordenPublicaQuery.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** transacción DB explícita

**Rechazos literales declarados:** «El restaurante no está disponible para reservaciones.»; «Mesa no encontrada para la reserva.»; «La mesa seleccionada ya no está disponible. Elige otra mesa u horario.»; «No hay capacidad suficiente en mesas compatibles para este grupo. Selecciona otro horario.»

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

### MoverCuentaMesa

**Fuente:** [app/Interactors/Restaurante/Mesas/MoverCuentaMesa.php](../../app/Interactors/Restaurante/Mesas/MoverCuentaMesa.php)

**Ficha o ámbito operativo:** [RESTAURANTE-05](../restaurante/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(int $mesaOrigenId, int $mesaDestinoId): void
```

**Dependencias de aplicación:** [ValidarTransicionMesa](../../app/BusinessLogic/Restaurante/Mesas/ValidarTransicionMesa.php); [EstadoEspacio](../../app/Enums/HabitacionesEspacios/EstadoEspacio.php); [MotivoTransicionMesa](../../app/Enums/Restaurante/MotivoTransicionMesa.php); [Espacio](../../app/Repository/Models/Espacios/Espacio.php); [RestauranteRepositorioInterface](../../app/Repository/Persistencia/Restaurante/RestauranteRepositorioInterface.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** transacción DB explícita

**Rechazos literales declarados:** «La mesa de origen y destino deben ser distintas.»; «Mesa de origen o destino no encontrada.»

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

### ObtenerMesasDisponibles

**Fuente:** [app/Interactors/Restaurante/Mesas/ObtenerMesasDisponibles.php](../../app/Interactors/Restaurante/Mesas/ObtenerMesasDisponibles.php)

**Ficha o ámbito operativo:** [RESTAURANTE-01](../restaurante/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(
        string $fecha,
        string $hora = '13:00',
        int $duracionHoras = 1,
        int $comensales = 2,
    ): array
```

**Dependencias de aplicación:** [ResolverUnionMesasAuto](../../app/BusinessLogic/Restaurante/Mesas/ResolverUnionMesasAuto.php); [ControlDisponibilidad](../../app/Enums/Reservas/ControlDisponibilidad.php); [TipoReserva](../../app/Enums/Reservas/TipoReserva.php); [MesaDisponiblePresenter](../../app/Presenters/Restaurante/MesaDisponiblePresenter.php); [Espacio](../../app/Repository/Models/Espacios/Espacio.php); [ReservaRepositorioInterface](../../app/Repository/Persistencia/Reservas/ReservaRepositorioInterface.php); [DisponibilidadRecursoQuery](../../app/Repository/Queries/Reservas/DisponibilidadRecursoQuery.php); [ObtenerMesasActivasQuery](../../app/Repository/Queries/Restaurante/Mesas/ObtenerMesasActivasQuery.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** Consultar reglas y repositorios enlazados; no se infiere ausencia de controles.

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

### ProcesarNoShowsRestaurante

**Fuente:** [app/Interactors/Restaurante/Mesas/ProcesarNoShowsRestaurante.php](../../app/Interactors/Restaurante/Mesas/ProcesarNoShowsRestaurante.php)

**Ficha o ámbito operativo:** [RESTAURANTE-01](../restaurante/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(int $minutosTolerancia = 30): int
```

**Dependencias de aplicación:** [ValidarTransicionMesa](../../app/BusinessLogic/Restaurante/Mesas/ValidarTransicionMesa.php); [EstadoEspacio](../../app/Enums/HabitacionesEspacios/EstadoEspacio.php); [EstadoReserva](../../app/Enums/Reservas/EstadoReserva.php); [MotivoTransicionMesa](../../app/Enums/Restaurante/MotivoTransicionMesa.php); [Espacio](../../app/Repository/Models/Espacios/Espacio.php); [ReservaRepositorioInterface](../../app/Repository/Persistencia/Reservas/ReservaRepositorioInterface.php); [RestauranteRepositorioInterface](../../app/Repository/Persistencia/Restaurante/RestauranteRepositorioInterface.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** transacción DB explícita

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** [NoShowRestauranteTest](../../tests/Feature/Restaurante/NoShowRestauranteTest.php)

### ReasignarMesaReserva

**Fuente:** [app/Interactors/Restaurante/Mesas/ReasignarMesaReserva.php](../../app/Interactors/Restaurante/Mesas/ReasignarMesaReserva.php)

**Ficha o ámbito operativo:** [RESTAURANTE-01](../restaurante/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(Reserva $reserva, int $nuevaMesaPrincipalId): Espacio
```

**Dependencias de aplicación:** [NormalizarMetaDatosAction](../../app/Actions/Restaurante/NormalizarMetaDatosAction.php); [ResolverUnionMesasAuto](../../app/BusinessLogic/Restaurante/Mesas/ResolverUnionMesasAuto.php); [ValidarTransicionMesa](../../app/BusinessLogic/Restaurante/Mesas/ValidarTransicionMesa.php); [EstadoEspacio](../../app/Enums/HabitacionesEspacios/EstadoEspacio.php); [MotivoTransicionMesa](../../app/Enums/Restaurante/MotivoTransicionMesa.php); [Espacio](../../app/Repository/Models/Espacios/Espacio.php); [Reserva](../../app/Repository/Models/Reservas/Reserva.php); [ReservaRepositorioInterface](../../app/Repository/Persistencia/Reservas/ReservaRepositorioInterface.php); [RestauranteRepositorioInterface](../../app/Repository/Persistencia/Restaurante/RestauranteRepositorioInterface.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** transacción DB explícita

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** [ReasignarYUnionMesasTest](../../tests/Feature/Restaurante/ReasignarYUnionMesasTest.php)

### SepararMesas

**Fuente:** [app/Interactors/Restaurante/Mesas/SepararMesas.php](../../app/Interactors/Restaurante/Mesas/SepararMesas.php)

**Ficha o ámbito operativo:** [RESTAURANTE-05](../restaurante/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(int $mesaId): void
```

**Dependencias de aplicación:** [NormalizarMetaDatosAction](../../app/Actions/Restaurante/NormalizarMetaDatosAction.php); [ValidarTransicionMesa](../../app/BusinessLogic/Restaurante/Mesas/ValidarTransicionMesa.php); [EstadoEspacio](../../app/Enums/HabitacionesEspacios/EstadoEspacio.php); [MotivoTransicionMesa](../../app/Enums/Restaurante/MotivoTransicionMesa.php); [Espacio](../../app/Repository/Models/Espacios/Espacio.php); [RestauranteRepositorioInterface](../../app/Repository/Persistencia/Restaurante/RestauranteRepositorioInterface.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** transacción DB explícita

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** [UnirMesasTest](../../tests/Feature/Restaurante/UnirMesasTest.php)

### UnirMesas

**Fuente:** [app/Interactors/Restaurante/Mesas/UnirMesas.php](../../app/Interactors/Restaurante/Mesas/UnirMesas.php)

**Ficha o ámbito operativo:** [RESTAURANTE-05](../restaurante/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(
        int $mesaPrincipalId,
        array $mesasSecundariasIds,
        ?int $reservaId = null,
        string $motivo = 'uso_inmediato'
    ): void
```

**Dependencias de aplicación:** [NormalizarMetaDatosAction](../../app/Actions/Restaurante/NormalizarMetaDatosAction.php); [ValidarTransicionMesa](../../app/BusinessLogic/Restaurante/Mesas/ValidarTransicionMesa.php); [EstadoEspacio](../../app/Enums/HabitacionesEspacios/EstadoEspacio.php); [EstadoReserva](../../app/Enums/Reservas/EstadoReserva.php); [MotivoTransicionMesa](../../app/Enums/Restaurante/MotivoTransicionMesa.php); [Espacio](../../app/Repository/Models/Espacios/Espacio.php); [RestauranteRepositorioInterface](../../app/Repository/Persistencia/Restaurante/RestauranteRepositorioInterface.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** transacción DB explícita

**Rechazos literales declarados:** «Debe seleccionar al menos una mesa secundaria para unir.»; «La mesa principal no puede unirse a sí misma.»

**Referencias de pruebas, sin ejecución nueva:** [UnirMesasTest](../../tests/Feature/Restaurante/UnirMesasTest.php)

### ObtenerRestaurante

**Fuente:** [app/Interactors/Restaurante/ObtenerRestaurante.php](../../app/Interactors/Restaurante/ObtenerRestaurante.php)

**Ficha o ámbito operativo:** [RESTAURANTE-03](../restaurante/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function execute(): array
public function ejecutar(): array
```

**Dependencias de aplicación:** [RestaurantePresenter](../../app/Presenters/Restaurante/RestaurantePresenter.php); [RestauranteRepositorioInterface](../../app/Repository/Persistencia/Restaurante/RestauranteRepositorioInterface.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** Consultar reglas y repositorios enlazados; no se infiere ausencia de controles.

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

### AbrirPedidoMesa

**Fuente:** [app/Interactors/Restaurante/Pedidos/AbrirPedidoMesa.php](../../app/Interactors/Restaurante/Pedidos/AbrirPedidoMesa.php)

**Ficha o ámbito operativo:** [RESTAURANTE-02](../restaurante/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(
        ?Espacio $mesa = null,
        ?int $meseroId = null,
        ?int $clienteId = null,
        ?string $notas = null,
        array $items = [],
    ): Pedido
```

**Dependencias de aplicación:** [ValidarEspacioOperativoConActivo](../../app/BusinessLogic/Espacios/ValidarEspacioOperativoConActivo.php); [ValidarTransicionMesa](../../app/BusinessLogic/Restaurante/Mesas/ValidarTransicionMesa.php); [AsignarClienteTemporal](../../app/BusinessLogic/Restaurante/Pedidos/AsignarClienteTemporal.php); [EstadoEspacio](../../app/Enums/HabitacionesEspacios/EstadoEspacio.php); [AreaCocina](../../app/Enums/Restaurante/AreaCocina.php); [EstadoItemPedido](../../app/Enums/Restaurante/EstadoItemPedido.php); [EstadoPedido](../../app/Enums/Restaurante/EstadoPedido.php); [MotivoTransicionMesa](../../app/Enums/Restaurante/MotivoTransicionMesa.php); [Espacio](../../app/Repository/Models/Espacios/Espacio.php); [Pedido](../../app/Repository/Models/Restaurante/Pedido.php); [Plato](../../app/Repository/Models/Restaurante/Plato.php); [RestauranteRepositorioInterface](../../app/Repository/Persistencia/Restaurante/RestauranteRepositorioInterface.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** transacción DB explícita

**Rechazos literales declarados:** «La mesa no está disponible.»

**Referencias de pruebas, sin ejecución nueva:** [RestauranteInterfazBrowserTest](../../tests/Browser/RestauranteInterfazBrowserTest.php); [FlujoRestauranteTest](../../tests/Feature/Restaurante/FlujoRestauranteTest.php); [UnirMesasTest](../../tests/Feature/Restaurante/UnirMesasTest.php); [VentaProductosRestauranteTest](../../tests/Feature/Restaurante/VentaProductosRestauranteTest.php)

### AplicarPagoPedidoStripe

**Fuente:** [app/Interactors/Restaurante/Pedidos/AplicarPagoPedidoStripe.php](../../app/Interactors/Restaurante/Pedidos/AplicarPagoPedidoStripe.php)

**Ficha o ámbito operativo:** [RESTAURANTE-07](../restaurante/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(int $pedidoId, string $referencia, array $intent, array $webhook = []): PagoTransaccion
```

**Dependencias de aplicación:** [StripeMontoMenorUnidad](../../app/Actions/Facturacion/StripeMontoMenorUnidad.php); [EstadoPedido](../../app/Enums/Restaurante/EstadoPedido.php); [ConfirmarPagoPasarela](../../app/Interactors/Facturacion/ConfirmarPagoPasarela.php); [PagoTransaccion](../../app/Repository/Models/Facturacion/PagoTransaccion.php); [PagoTransaccionPersistencia](../../app/Repository/Persistencia/Facturacion/PagoTransaccionPersistencia.php); [ObtenerTransaccionPorReferenciaQuery](../../app/Repository/Queries/Facturacion/ObtenerTransaccionPorReferenciaQuery.php); [ObtenerPedidoParaConfirmacionPagoQuery](../../app/Repository/Queries/Restaurante/Pedidos/ObtenerPedidoParaConfirmacionPagoQuery.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** transacción DB explícita

**Rechazos literales declarados:** «El pago no corresponde a este pedido o no está aprobado.»; «El importe, moneda o cuenta del pago no coincide con el pedido.»

**Referencias de pruebas, sin ejecución nueva:** [FlujoPublicoRestauranteTest](../../tests/Feature/Restaurante/FlujoPublicoRestauranteTest.php)

### AsignarCuentaAPedido

**Fuente:** [app/Interactors/Restaurante/Pedidos/AsignarCuentaAPedido.php](../../app/Interactors/Restaurante/Pedidos/AsignarCuentaAPedido.php)

**Ficha o ámbito operativo:** [RESTAURANTE-02](../restaurante/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(Pedido $pedido, int $cuentaId): Pedido
```

**Dependencias de aplicación:** [Pedido](../../app/Repository/Models/Restaurante/Pedido.php); [RestauranteRepositorioInterface](../../app/Repository/Persistencia/Restaurante/RestauranteRepositorioInterface.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** Consultar reglas y repositorios enlazados; no se infiere ausencia de controles.

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

### BloquearItemsPorFaltaStock

**Fuente:** [app/Interactors/Restaurante/Pedidos/BloquearItemsPorFaltaStock.php](../../app/Interactors/Restaurante/Pedidos/BloquearItemsPorFaltaStock.php)

**Ficha o ámbito operativo:** [RESTAURANTE-04](../restaurante/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(Pedido $pedido): array
```

**Dependencias de aplicación:** [EstadoItemPedido](../../app/Enums/Restaurante/EstadoItemPedido.php); [Pedido](../../app/Repository/Models/Restaurante/Pedido.php); [PedidoItem](../../app/Repository/Models/Restaurante/PedidoItem.php); [RestauranteRepositorioInterface](../../app/Repository/Persistencia/Restaurante/RestauranteRepositorioInterface.php); [AnalizarFaltantesPedidoCocina](../../app/Repository/Queries/Restaurante/Cocina/AnalizarFaltantesPedidoCocina.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** Consultar reglas y repositorios enlazados; no se infiere ausencia de controles.

**Rechazos literales declarados:** «Pedido bloqueado por stock insuficiente. Confirme con el cliente si desea sustituir ingrediente, cambiar platillo, quitar el item o cancelar el pedido. »

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

### CancelarPedido

**Fuente:** [app/Interactors/Restaurante/Pedidos/CancelarPedido.php](../../app/Interactors/Restaurante/Pedidos/CancelarPedido.php)

**Ficha o ámbito operativo:** [RESTAURANTE-08](../restaurante/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(Pedido $pedido): Pedido
```

**Dependencias de aplicación:** [ValidarTransicionPedido](../../app/BusinessLogic/Restaurante/Validaciones/ValidarTransicionPedido.php); [EstadoTransaccionPago](../../app/Enums/Facturacion/EstadoTransaccionPago.php); [EstadoEspacio](../../app/Enums/HabitacionesEspacios/EstadoEspacio.php); [EstadoItemPedido](../../app/Enums/Restaurante/EstadoItemPedido.php); [EstadoPedido](../../app/Enums/Restaurante/EstadoPedido.php); [MotivoTransicionMesa](../../app/Enums/Restaurante/MotivoTransicionMesa.php); [EstadoGeneral](../../app/Enums/Shared/EstadoGeneral.php); [RecalcularCuenta](../../app/Interactors/Cuentas/Gestion/RecalcularCuenta.php); [AnularItemPedido](../../app/Interactors/Restaurante/Cocina/AnularItemPedido.php); [CambiarEstadoMesa](../../app/Interactors/Restaurante/Mesas/CambiarEstadoMesa.php); [NotificadorRestaurante](../../app/Notifications/Restaurante/NotificadorRestaurante.php); [Pedido](../../app/Repository/Models/Restaurante/Pedido.php); [CuentaRepositorioInterface](../../app/Repository/Persistencia/Cuentas/CuentaRepositorioInterface.php); [RestauranteRepositorioInterface](../../app/Repository/Persistencia/Restaurante/RestauranteRepositorioInterface.php); [ObtenerCargoEnvioPedidoQuery](../../app/Repository/Queries/Restaurante/Pedidos/ObtenerCargoEnvioPedidoQuery.php); [ObtenerPedidoParaConfirmacionPagoQuery](../../app/Repository/Queries/Restaurante/Pedidos/ObtenerPedidoParaConfirmacionPagoQuery.php); [ObtenerSeguimientoPedidoQuery](../../app/Repository/Queries/Restaurante/Pedidos/ObtenerSeguimientoPedidoQuery.php); [StripePaymentIntentClient](../../app/WebServices/Stripe/StripePaymentIntentClient.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** transacción DB explícita

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** [CancelarPedidoTest](../../tests/Feature/Restaurante/CancelarPedidoTest.php); [FlujoPublicoRestauranteTest](../../tests/Feature/Restaurante/FlujoPublicoRestauranteTest.php)

### CargarPedidoACuenta

**Fuente:** [app/Interactors/Restaurante/Pedidos/CargarPedidoACuenta.php](../../app/Interactors/Restaurante/Pedidos/CargarPedidoACuenta.php)

**Ficha o ámbito operativo:** [RESTAURANTE-06](../restaurante/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(
        Pedido $pedido,
        Cuenta $cuenta,
        ?int $usuarioId = null,
    ): Cuenta
```

**Dependencias de aplicación:** [ValidarTransicionPedido](../../app/BusinessLogic/Restaurante/Validaciones/ValidarTransicionPedido.php); [EstadoPedido](../../app/Enums/Restaurante/EstadoPedido.php); [RegistrarDetalleCuenta](../../app/Interactors/Cuentas/Gestion/RegistrarDetalleCuenta.php); [NotificadorRestaurante](../../app/Notifications/Restaurante/NotificadorRestaurante.php); [Cuenta](../../app/Repository/Models/Cuentas/Cuenta.php); [Pedido](../../app/Repository/Models/Restaurante/Pedido.php); [RestauranteRepositorioInterface](../../app/Repository/Persistencia/Restaurante/RestauranteRepositorioInterface.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** transacción DB explícita

**Rechazos literales declarados:** «La cuenta seleccionada no está abierta.»; «El cliente del pedido no coincide con el cliente de la cuenta seleccionada.»

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

### CerrarPedidoMesa

**Fuente:** [app/Interactors/Restaurante/Pedidos/CerrarPedidoMesa.php](../../app/Interactors/Restaurante/Pedidos/CerrarPedidoMesa.php)

**Ficha o ámbito operativo:** [RESTAURANTE-07](../restaurante/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(
        Pedido $pedido,
        bool $cargarAHabitacion = false,
        ?Cuenta $cuentaEstancia = null,
        ?int $usuarioId = null,
        ?MetodoPago $metodoPago = null,
        ?float $montoRecibido = null,
        ?string $referenciaPago = null,
        ?int $clienteId = null,
        ?int $monedaId = null,
    ): Pedido
```

**Dependencias de aplicación:** [ConvertirMoneda](../../app/BusinessLogic/Monedas/ConvertirMoneda.php); [ResolverMonedaCobro](../../app/BusinessLogic/Restaurante/Cobro/ResolverMonedaCobro.php); [ValidarMetodoPago](../../app/BusinessLogic/Restaurante/Cobro/ValidarMetodoPago.php); [CalcularTotalesCuenta](../../app/BusinessLogic/Restaurante/Cuentas/CalcularTotalesCuenta.php); [ValidarMontoSuficienteCobro](../../app/BusinessLogic/Restaurante/Validaciones/ValidarMontoSuficienteCobro.php); [ValidarTransicionPedido](../../app/BusinessLogic/Restaurante/Validaciones/ValidarTransicionPedido.php); [EstadoPago](../../app/Enums/Cuentas/EstadoPago.php); [MetodoPago](../../app/Enums/Cuentas/MetodoPago.php); [TipoCuenta](../../app/Enums/Cuentas/TipoCuenta.php); [EstadoEspacio](../../app/Enums/HabitacionesEspacios/EstadoEspacio.php); [EstadoPedido](../../app/Enums/Restaurante/EstadoPedido.php); [MotivoTransicionMesa](../../app/Enums/Restaurante/MotivoTransicionMesa.php); [RegistrarPagoCuenta](../../app/Interactors/Cuentas/Cobros/RegistrarPagoCuenta.php); [AbrirCuenta](../../app/Interactors/Cuentas/Gestion/AbrirCuenta.php); [CerrarCuentaYGenerarVenta](../../app/Interactors/Cuentas/Gestion/CerrarCuentaYGenerarVenta.php); [RegistrarDetalleCuenta](../../app/Interactors/Cuentas/Gestion/RegistrarDetalleCuenta.php); [RegistrarSolicitudLimpieza](../../app/Interactors/Limpieza/Ejecucion/RegistrarSolicitudLimpieza.php); [CambiarEstadoMesa](../../app/Interactors/Restaurante/Mesas/CambiarEstadoMesa.php); [Cuenta](../../app/Repository/Models/Cuentas/Cuenta.php); [Espacio](../../app/Repository/Models/Espacios/Espacio.php); [Pedido](../../app/Repository/Models/Restaurante/Pedido.php); [CuentaRepositorioInterface](../../app/Repository/Persistencia/Cuentas/CuentaRepositorioInterface.php); [RestauranteRepositorioInterface](../../app/Repository/Persistencia/Restaurante/RestauranteRepositorioInterface.php); [ObtenerPedidoParaConfirmacionPagoQuery](../../app/Repository/Queries/Restaurante/Pedidos/ObtenerPedidoParaConfirmacionPagoQuery.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** transacción DB explícita

**Rechazos literales declarados:** «Debe seleccionar una cuenta activa para cargar el pedido.»; «Registra el cobro del saldo pendiente antes de cerrar el pedido.»

**Referencias de pruebas, sin ejecución nueva:** [RestauranteInterfazBrowserTest](../../tests/Browser/RestauranteInterfazBrowserTest.php); [FlujoPublicoRestauranteTest](../../tests/Feature/Restaurante/FlujoPublicoRestauranteTest.php); [FlujoRestauranteTest](../../tests/Feature/Restaurante/FlujoRestauranteTest.php)

### ConfirmarPagoStripePedido

**Fuente:** [app/Interactors/Restaurante/Pedidos/ConfirmarPagoStripePedido.php](../../app/Interactors/Restaurante/Pedidos/ConfirmarPagoStripePedido.php)

**Ficha o ámbito operativo:** [RESTAURANTE-07](../restaurante/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(int $pedidoId, string $paymentIntentId): array
```

**Dependencias de aplicación:** [ConstruirUrlWhatsapp](../../app/Actions/Restaurante/ConstruirUrlWhatsapp.php); [CalcularCostoYDetalleDelivery](../../app/BusinessLogic/Restaurante/Delivery/CalcularCostoYDetalleDelivery.php); [ObtenerPedidoParaConfirmacionPagoQuery](../../app/Repository/Queries/Restaurante/Pedidos/ObtenerPedidoParaConfirmacionPagoQuery.php); [MonedaHelper](../../app/Support/Barcode/Support/MonedaHelper.php); [StripePaymentIntentClient](../../app/WebServices/Stripe/StripePaymentIntentClient.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** Consultar reglas y repositorios enlazados; no se infiere ausencia de controles.

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

### ConfirmarPedidoKiosko

**Fuente:** [app/Interactors/Restaurante/Pedidos/ConfirmarPedidoKiosko.php](../../app/Interactors/Restaurante/Pedidos/ConfirmarPedidoKiosko.php)

**Ficha o ámbito operativo:** [RESTAURANTE-03](../restaurante/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(
        array $items,
        ?Espacio $mesa = null,
        ?int $meseroId = null,
        ?string $notas = null,
    ): Pedido
```

**Dependencias de aplicación:** [EstadoItemPedido](../../app/Enums/Restaurante/EstadoItemPedido.php); [Espacio](../../app/Repository/Models/Espacios/Espacio.php); [Pedido](../../app/Repository/Models/Restaurante/Pedido.php); [RestauranteRepositorioInterface](../../app/Repository/Persistencia/Restaurante/RestauranteRepositorioInterface.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** transacción DB explícita

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

### CrearPedidoPublico

**Fuente:** [app/Interactors/Restaurante/Pedidos/CrearPedidoPublico.php](../../app/Interactors/Restaurante/Pedidos/CrearPedidoPublico.php)

**Ficha o ámbito operativo:** [RESTAURANTE-03](../restaurante/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(array $datos): array
```

**Dependencias de aplicación:** [AsegurarPasarelaDesdeConfig](../../app/Actions/Facturacion/AsegurarPasarelaDesdeConfig.php); [StripeMontoMenorUnidad](../../app/Actions/Facturacion/StripeMontoMenorUnidad.php); [ConstruirUrlWhatsapp](../../app/Actions/Restaurante/ConstruirUrlWhatsapp.php); [ObtenerDepartamentosDelivery](../../app/BusinessLogic/Restaurante/Delivery/ObtenerDepartamentosDelivery.php); [ValidarDepartamentoDelivery](../../app/BusinessLogic/Restaurante/Delivery/ValidarDepartamentoDelivery.php); [VerificarRestauranteActivo](../../app/BusinessLogic/Restaurante/Mesas/VerificarRestauranteActivo.php); [EstadoTransaccionPago](../../app/Enums/Facturacion/EstadoTransaccionPago.php); [PasarelaCodigo](../../app/Enums/Facturacion/PasarelaCodigo.php); [AreaCocina](../../app/Enums/Restaurante/AreaCocina.php); [EstadoItemPedido](../../app/Enums/Restaurante/EstadoItemPedido.php); [EstadoPedido](../../app/Enums/Restaurante/EstadoPedido.php); [RegistrarTransaccionPasarela](../../app/Interactors/Facturacion/RegistrarTransaccionPasarela.php); [Cliente](../../app/Repository/Models/Clientes/Cliente.php); [Moneda](../../app/Repository/Models/Monedas/Moneda.php); [Pedido](../../app/Repository/Models/Restaurante/Pedido.php); [Plato](../../app/Repository/Models/Restaurante/Plato.php); [User](../../app/Repository/Models/User.php); [RestauranteRepositorioInterface](../../app/Repository/Persistencia/Restaurante/RestauranteRepositorioInterface.php); [ObtenerMonedaPredeterminadaQuery](../../app/Repository/Queries/Monedas/ObtenerMonedaPredeterminadaQuery.php); [ObtenerPreordenPublicaQuery](../../app/Repository/Queries/Restaurante/Pedidos/ObtenerPreordenPublicaQuery.php); [ObtenerPlatosPorIdsQuery](../../app/Repository/Queries/Restaurante/Platos/ObtenerPlatosPorIdsQuery.php); [StripePaymentIntentClient](../../app/WebServices/Stripe/StripePaymentIntentClient.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** transacción DB explícita; referencias a idempotencia

**Rechazos literales declarados:** «El restaurante no está disponible para pedidos.»; «El pedido debe contener al menos un platillo.»; «No se encontraron platillos válidos para procesar el pedido.»; «No hay una moneda predeterminada configurada para pagos con Stripe.»

**Referencias de pruebas, sin ejecución nueva:** [CorreccionesCriticasTest](../../tests/Unit/Seguridad/CorreccionesCriticasTest.php)

### DescontarStockProductoPedido

**Fuente:** [app/Interactors/Restaurante/Pedidos/DescontarStockProductoPedido.php](../../app/Interactors/Restaurante/Pedidos/DescontarStockProductoPedido.php)

**Ficha o ámbito operativo:** [COCINA-01](../cocina/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(PedidoItem $item, ?int $usuarioId = null, ?array $seleccion = null, ?string $motivo = null): array
```

**Dependencias de aplicación:** [ConsumirExistenciasCocina](../../app/Interactors/Restaurante/Cocina/ConsumirExistenciasCocina.php); [PedidoItem](../../app/Repository/Models/Restaurante/PedidoItem.php); [ExistenciasCocinaRepositorio](../../app/Repository/Persistencia/Restaurante/ExistenciasCocinaRepositorio.php); [ObtenerItemPedidoQuery](../../app/Repository/Queries/Restaurante/Pedidos/ObtenerItemPedidoQuery.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** transacción DB explícita; bloqueo explícito en este archivo

**Rechazos literales declarados:** «Partida no encontrada.»

**Referencias de pruebas, sin ejecución nueva:** [VentaProductosRestauranteTest](../../tests/Feature/Restaurante/VentaProductosRestauranteTest.php)

### EnviarPedidoACocina

**Fuente:** [app/Interactors/Restaurante/Pedidos/EnviarPedidoACocina.php](../../app/Interactors/Restaurante/Pedidos/EnviarPedidoACocina.php)

**Ficha o ámbito operativo:** [RESTAURANTE-04](../restaurante/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutarPorId(int $pedidoId): Pedido
public function ejecutar(Pedido $pedido): Pedido
```

**Dependencias de aplicación:** [TipoCuenta](../../app/Enums/Cuentas/TipoCuenta.php); [EstadoItemPedido](../../app/Enums/Restaurante/EstadoItemPedido.php); [EstadoPedido](../../app/Enums/Restaurante/EstadoPedido.php); [PedidoEnviadoACocina](../../app/Events/Restaurante/PedidoEnviadoACocina.php); [AbrirCuenta](../../app/Interactors/Cuentas/Gestion/AbrirCuenta.php); [RegistrarDetalleCuenta](../../app/Interactors/Cuentas/Gestion/RegistrarDetalleCuenta.php); [NotificadorRestaurante](../../app/Notifications/Restaurante/NotificadorRestaurante.php); [Cuenta](../../app/Repository/Models/Cuentas/Cuenta.php); [Pedido](../../app/Repository/Models/Restaurante/Pedido.php); [CuentaRepositorioInterface](../../app/Repository/Persistencia/Cuentas/CuentaRepositorioInterface.php); [RestauranteRepositorioInterface](../../app/Repository/Persistencia/Restaurante/RestauranteRepositorioInterface.php); [ItemPreordenIncluidoEnReservaQuery](../../app/Repository/Queries/Restaurante/Pedidos/ItemPreordenIncluidoEnReservaQuery.php); [ObtenerPedidoParaConfirmacionPagoQuery](../../app/Repository/Queries/Restaurante/Pedidos/ObtenerPedidoParaConfirmacionPagoQuery.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** transacción DB explícita

**Rechazos literales declarados:** «Pedido no encontrado.»; «Este pedido ya fue enviado a preparación.»; «No se puede enviar un pedido a cocina sin platillos seleccionados.»

**Referencias de pruebas, sin ejecución nueva:** [RestauranteInterfazBrowserTest](../../tests/Browser/RestauranteInterfazBrowserTest.php); [ConsumirIngredientesPedidoTest](../../tests/Feature/Restaurante/ConsumirIngredientesPedidoTest.php); [CorreccionesFlujoCocinaTest](../../tests/Feature/Restaurante/CorreccionesFlujoCocinaTest.php); [FlujoRestauranteTest](../../tests/Feature/Restaurante/FlujoRestauranteTest.php); [InterfazOperacionCocinaTest](../../tests/Feature/Restaurante/InterfazOperacionCocinaTest.php); [LotesRecepcionCocinaTest](../../tests/Feature/Restaurante/LotesRecepcionCocinaTest.php); [ProduccionBebidasBuffetTest](../../tests/Feature/Restaurante/ProduccionBebidasBuffetTest.php)

### FinalizarPedidosServidosCuenta

**Fuente:** [app/Interactors/Restaurante/Pedidos/FinalizarPedidosServidosCuenta.php](../../app/Interactors/Restaurante/Pedidos/FinalizarPedidosServidosCuenta.php)

**Ficha o ámbito operativo:** [RESTAURANTE-07](../restaurante/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(Cuenta $cuenta, ?int $usuarioId): array
```

**Dependencias de aplicación:** [EstadoEspacio](../../app/Enums/HabitacionesEspacios/EstadoEspacio.php); [Cuenta](../../app/Repository/Models/Cuentas/Cuenta.php); [ObtenerPedidosServidosCuentaQuery](../../app/Repository/Queries/Restaurante/Pedidos/ObtenerPedidosServidosCuentaQuery.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** Consultar reglas y repositorios enlazados; no se infiere ausencia de controles.

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

### PrepararCuentaPedidoPublico

**Fuente:** [app/Interactors/Restaurante/Pedidos/PrepararCuentaPedidoPublico.php](../../app/Interactors/Restaurante/Pedidos/PrepararCuentaPedidoPublico.php)

**Ficha o ámbito operativo:** [RESTAURANTE-03](../restaurante/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(Pedido $pedido, float $costoEnvio): Cuenta
```

**Dependencias de aplicación:** [CategoriaConsumo](../../app/Enums/Cuentas/CategoriaConsumo.php); [TipoCuenta](../../app/Enums/Cuentas/TipoCuenta.php); [AbrirCuenta](../../app/Interactors/Cuentas/Gestion/AbrirCuenta.php); [RegistrarDetalleCuenta](../../app/Interactors/Cuentas/Gestion/RegistrarDetalleCuenta.php); [Cuenta](../../app/Repository/Models/Cuentas/Cuenta.php); [Pedido](../../app/Repository/Models/Restaurante/Pedido.php); [CuentaRepositorioInterface](../../app/Repository/Persistencia/Cuentas/CuentaRepositorioInterface.php); [RestauranteRepositorioInterface](../../app/Repository/Persistencia/Restaurante/RestauranteRepositorioInterface.php); [ObtenerCargoEnvioPedidoQuery](../../app/Repository/Queries/Restaurante/Pedidos/ObtenerCargoEnvioPedidoQuery.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** Consultar reglas y repositorios enlazados; no se infiere ausencia de controles.

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

### RecalcularTotalesPedido

**Fuente:** [app/Interactors/Restaurante/Pedidos/RecalcularTotalesPedido.php](../../app/Interactors/Restaurante/Pedidos/RecalcularTotalesPedido.php)

**Ficha o ámbito operativo:** [RESTAURANTE-02](../restaurante/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(Pedido $pedido, bool $esItemNuevo = false): void
```

**Dependencias de aplicación:** [EstadoPedido](../../app/Enums/Restaurante/EstadoPedido.php); [RecalcularCuenta](../../app/Interactors/Cuentas/Gestion/RecalcularCuenta.php); [Cuenta](../../app/Repository/Models/Cuentas/Cuenta.php); [Pedido](../../app/Repository/Models/Restaurante/Pedido.php); [RestauranteRepositorioInterface](../../app/Repository/Persistencia/Restaurante/RestauranteRepositorioInterface.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** Consultar reglas y repositorios enlazados; no se infiere ausencia de controles.

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

### RegistrarClienteRapido

**Fuente:** [app/Interactors/Restaurante/Pedidos/RegistrarClienteRapido.php](../../app/Interactors/Restaurante/Pedidos/RegistrarClienteRapido.php)

**Ficha o ámbito operativo:** [RESTAURANTE-02](../restaurante/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function execute(array $datos): Cliente
public function ejecutar(array $datos): Cliente
```

**Dependencias de aplicación:** [Cliente](../../app/Repository/Models/Clientes/Cliente.php); [RestauranteRepositorioInterface](../../app/Repository/Persistencia/Restaurante/RestauranteRepositorioInterface.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** transacción DB explícita

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

### ResolverFaltanteStockPedido

**Fuente:** [app/Interactors/Restaurante/Pedidos/ResolverFaltanteStockPedido.php](../../app/Interactors/Restaurante/Pedidos/ResolverFaltanteStockPedido.php)

**Ficha o ámbito operativo:** [RESTAURANTE-04](../restaurante/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(
        Pedido $pedido,
        string $accion,
        ?int $itemId = null,
        ?int $platoId = null,
        array $sustituciones = [],
    ): Pedido
```

**Dependencias de aplicación:** [EstadoItemPedido](../../app/Enums/Restaurante/EstadoItemPedido.php); [EstadoPedido](../../app/Enums/Restaurante/EstadoPedido.php); [AutorizarSustitucionIngrediente](../../app/Interactors/Restaurante/Cocina/AutorizarSustitucionIngrediente.php); [Pedido](../../app/Repository/Models/Restaurante/Pedido.php); [PedidoItem](../../app/Repository/Models/Restaurante/PedidoItem.php); [RestauranteRepositorioInterface](../../app/Repository/Persistencia/Restaurante/RestauranteRepositorioInterface.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** transacción DB explícita

**Rechazos literales declarados:** «Acción de resolución no válida.»; «Seleccione el item que desea resolver.»; «El item seleccionado no está bloqueado por stock.»; «Agregue al menos una sustitución autorizada por el cliente.»; «Complete la variante original y la variante sustituta.»; «Seleccione el nuevo platillo autorizado por el cliente.»; «El platillo seleccionado no existe.»

**Referencias de pruebas, sin ejecución nueva:** [ConsumirIngredientesPedidoTest](../../tests/Feature/Restaurante/ConsumirIngredientesPedidoTest.php)

### SepararPedido

**Fuente:** [app/Interactors/Restaurante/Pedidos/SepararPedido.php](../../app/Interactors/Restaurante/Pedidos/SepararPedido.php)

**Ficha o ámbito operativo:** [RESTAURANTE-05](../restaurante/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(
        Pedido $pedidoOriginal,
        array $itemIds,
    ): Pedido
```

**Dependencias de aplicación:** [ValidarTransicionPedido](../../app/BusinessLogic/Restaurante/Validaciones/ValidarTransicionPedido.php); [EstadoItemPedido](../../app/Enums/Restaurante/EstadoItemPedido.php); [EstadoPedido](../../app/Enums/Restaurante/EstadoPedido.php); [Cuenta](../../app/Repository/Models/Cuentas/Cuenta.php); [Pedido](../../app/Repository/Models/Restaurante/Pedido.php); [PedidoItem](../../app/Repository/Models/Restaurante/PedidoItem.php); [RestauranteRepositorioInterface](../../app/Repository/Persistencia/Restaurante/RestauranteRepositorioInterface.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** transacción DB explícita

**Rechazos literales declarados:** «No se puede dividir un pedido con cuenta cerrada.»; «Debe seleccionar al menos un ítem para mover.»; «Ninguno de los ítems seleccionados puede moverse.»; «Debe dejar al menos un ítem en el pedido original.»

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

### GenerarCodigoPlato

**Fuente:** [app/Interactors/Restaurante/Platos/GenerarCodigoPlato.php](../../app/Interactors/Restaurante/Platos/GenerarCodigoPlato.php)

**Ficha o ámbito operativo:** [Restaurante, mesas, pedidos y entrega](../restaurante/operacion.md); [Cocina, materias primas y buffet](../cocina/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(): string
```

**Dependencias de aplicación:** [GenerarCodigoPlato](../../app/Actions/Restaurante/Platos/GenerarCodigoPlato.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** Consultar reglas y repositorios enlazados; no se infiere ausencia de controles.

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

### SincronizarGaleriaPlatoImagenes

**Fuente:** [app/Interactors/Restaurante/Platos/SincronizarGaleriaPlatoImagenes.php](../../app/Interactors/Restaurante/Platos/SincronizarGaleriaPlatoImagenes.php)

**Ficha o ámbito operativo:** [Restaurante, mesas, pedidos y entrega](../restaurante/operacion.md); [Cocina, materias primas y buffet](../cocina/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(Plato $plato, array $imageUrls): void
```

**Dependencias de aplicación:** [Plato](../../app/Repository/Models/Restaurante/Plato.php); [RestauranteRepositorioInterface](../../app/Repository/Persistencia/Restaurante/RestauranteRepositorioInterface.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** Consultar reglas y repositorios enlazados; no se infiere ausencia de controles.

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

### GenerarReporteCostosCocina

**Fuente:** [app/Interactors/Restaurante/Reportes/GenerarReporteCostosCocina.php](../../app/Interactors/Restaurante/Reportes/GenerarReporteCostosCocina.php)

**Ficha o ámbito operativo:** [Restaurante, mesas, pedidos y entrega](../restaurante/operacion.md); [Cocina, materias primas y buffet](../cocina/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(?string $fechaInicio = null, ?string $fechaFin = null): array
```

**Dependencias de aplicación:** [ProcesoCocina](../../app/Repository/Models/Restaurante/ProcesoCocina.php); [RestauranteRepositorioInterface](../../app/Repository/Persistencia/Restaurante/RestauranteRepositorioInterface.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** Consultar reglas y repositorios enlazados; no se infiere ausencia de controles.

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

### GenerarReporteRestaurante

**Fuente:** [app/Interactors/Restaurante/Reportes/GenerarReporteRestaurante.php](../../app/Interactors/Restaurante/Reportes/GenerarReporteRestaurante.php)

**Ficha o ámbito operativo:** [Restaurante, mesas, pedidos y entrega](../restaurante/operacion.md); [Cocina, materias primas y buffet](../cocina/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(string $fechaInicio, string $fechaFin): array
```

**Dependencias de aplicación:** [CalcularReportesRestaurante](../../app/BusinessLogic/Restaurante/Reportes/CalcularReportesRestaurante.php); [ObtenerReportesRestauranteQuery](../../app/Repository/Queries/Restaurante/Reportes/ObtenerReportesRestauranteQuery.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** Consultar reglas y repositorios enlazados; no se infiere ausencia de controles.

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** [GenerarTodosLosReportesSistemaTest](../../tests/Feature/Reportes/GenerarTodosLosReportesSistemaTest.php); [OptimizacionOperacionRestauranteTest](../../tests/Feature/Restaurante/OptimizacionOperacionRestauranteTest.php)

## Roles

### SincronizarPermisosRole

**Fuente:** [app/Interactors/Roles/SincronizarPermisosRole.php](../../app/Interactors/Roles/SincronizarPermisosRole.php)

**Ficha o ámbito operativo:** [USUARIOS-04](../usuarios/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function execute(Role $role, array $formData, Collection $permissions): void
```

**Dependencias de aplicación:** Sin referencia local identificada por el extractor.

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** Consultar reglas y repositorios enlazados; no se infiere ausencia de controles.

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

## Servicios

### GenerarCodigoServicio

**Fuente:** [app/Interactors/Servicios/GenerarCodigoServicio.php](../../app/Interactors/Servicios/GenerarCodigoServicio.php)

**Ficha o ámbito operativo:** [SERVICIOS-01](../servicios/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(): string
```

**Dependencias de aplicación:** [GenerarCorrelativoCodigoAction](../../app/Actions/Shared/GenerarCorrelativoCodigoAction.php); [Servicio](../../app/Repository/Models/Servicios/Servicio.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** Consultar reglas y repositorios enlazados; no se infiere ausencia de controles.

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** [ServiciosTest](../../tests/Feature/Services/ServiciosTest.php)

### ObtenerAforoServicio

**Fuente:** [app/Interactors/Servicios/ObtenerAforoServicio.php](../../app/Interactors/Servicios/ObtenerAforoServicio.php)

**Ficha o ámbito operativo:** [SERVICIOS-02](../servicios/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(int $servicioId): int
```

**Dependencias de aplicación:** [Servicio](../../app/Repository/Models/Servicios/Servicio.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** Consultar reglas y repositorios enlazados; no se infiere ausencia de controles.

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** [ValidarCupoServicioTest](../../tests/Feature/Services/ValidarCupoServicioTest.php)

### ObtenerServicioDetalle

**Fuente:** [app/Interactors/Servicios/ObtenerServicioDetalle.php](../../app/Interactors/Servicios/ObtenerServicioDetalle.php)

**Ficha o ámbito operativo:** [SERVICIOS-01](../servicios/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(string $slug): array
```

**Dependencias de aplicación:** [Servicio](../../app/Repository/Models/Servicios/Servicio.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** Consultar reglas y repositorios enlazados; no se infiere ausencia de controles.

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

### ObtenerServicios

**Fuente:** [app/Interactors/Servicios/ObtenerServicios.php](../../app/Interactors/Servicios/ObtenerServicios.php)

**Ficha o ámbito operativo:** [SERVICIOS-01](../servicios/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(int $perPage = 9, ?string $categoria = null, ?string $busqueda = null): LengthAwarePaginator
public function categoriasConConteo(): array
public function categorias(): array
```

**Dependencias de aplicación:** [ServicioTarjetaPresenter](../../app/Presenters/Servicios/ServicioTarjetaPresenter.php); [Servicio](../../app/Repository/Models/Servicios/Servicio.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** Consultar reglas y repositorios enlazados; no se infiere ausencia de controles.

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

### GenerarReporteServicio

**Fuente:** [app/Interactors/Servicios/Reportes/GenerarReporteServicio.php](../../app/Interactors/Servicios/Reportes/GenerarReporteServicio.php)

**Ficha o ámbito operativo:** [SERVICIOS-03](../servicios/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(string $reportName, array $params = []): Response|StreamedResponse
public function execute(string $reportName, array $params = []): Response|StreamedResponse
```

**Dependencias de aplicación:** [GenerarHistoricoPreciosExcelAction](../../app/Actions/Servicios/Reportes/GenerarHistoricoPreciosExcelAction.php); [GenerarHistoricoPreciosPdfAction](../../app/Actions/Servicios/Reportes/GenerarHistoricoPreciosPdfAction.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** Consultar reglas y repositorios enlazados; no se infiere ausencia de controles.

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

### SincronizarGaleriaImagenes

**Fuente:** [app/Interactors/Servicios/SincronizarGaleriaImagenes.php](../../app/Interactors/Servicios/SincronizarGaleriaImagenes.php)

**Ficha o ámbito operativo:** [SERVICIOS-01](../servicios/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function execute(Servicio $servicio, array $imageUrls): void
```

**Dependencias de aplicación:** [Servicio](../../app/Repository/Models/Servicios/Servicio.php); [ServicioRepositorioInterface](../../app/Repository/Persistencia/Servicios/ServicioRepositorioInterface.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** Consultar reglas y repositorios enlazados; no se infiere ausencia de controles.

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

### ValidarCupoServicio

**Fuente:** [app/Interactors/Servicios/ValidarCupoServicio.php](../../app/Interactors/Servicios/ValidarCupoServicio.php)

**Ficha o ámbito operativo:** [SERVICIOS-02](../servicios/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(int $servicioId, int $participantes): void
```

**Dependencias de aplicación:** [Servicio](../../app/Repository/Models/Servicios/Servicio.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** Consultar reglas y repositorios enlazados; no se infiere ausencia de controles.

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** [ValidarCupoServicioTest](../../tests/Feature/Services/ValidarCupoServicioTest.php)

## Shared

### ActualizarPrecio

**Fuente:** [app/Interactors/Shared/ActualizarPrecio.php](../../app/Interactors/Shared/ActualizarPrecio.php)

**Ficha o ámbito operativo:** [CATALOGOS-03](../catalogos/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(Precio $record, array $data, bool $hasTipoPrecioField = false): Precio
```

**Dependencias de aplicación:** [Precio](../../app/Repository/Models/Shared/Precio.php); [PrecioRepositorioInterface](../../app/Repository/Persistencia/Shared/PrecioRepositorioInterface.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** transacción DB explícita

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

### AsignarPrecio

**Fuente:** [app/Interactors/Shared/AsignarPrecio.php](../../app/Interactors/Shared/AsignarPrecio.php)

**Ficha o ámbito operativo:** [CATALOGOS-03](../catalogos/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(
        string $priceableType,
        int $priceableId,
        int $monedaId,
        float $precio,
        string $fechaInicio,
        ?string $fechaFin = null,
        int $estado = 1,
        bool $esOferta = false,
        string $tipoPrecio = 'base',
    ): Precio
public function execute(
        string $priceableType,
        int $priceableId,
        int $monedaId,
        float $precio,
        string $fechaInicio,
        ?string $fechaFin = null,
        int $estado = 1,
        bool $esOferta = false,
        string $tipoPrecio = 'base',
    ): Precio
```

**Dependencias de aplicación:** [Precio](../../app/Repository/Models/Shared/Precio.php); [PrecioRepositorioInterface](../../app/Repository/Persistencia/Shared/PrecioRepositorioInterface.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** transacción DB explícita

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** [SharedUseCasesTest](../../tests/Feature/Shared/SharedUseCasesTest.php)

### AsignarServicio

**Fuente:** [app/Interactors/Shared/AsignarServicio.php](../../app/Interactors/Shared/AsignarServicio.php)

**Ficha o ámbito operativo:** [CATALOGOS-03](../catalogos/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function execute(
        int $servicioId,
        string $serviceableType,
        int $serviceableId,
        bool $incluido = false,
        int $estado = 1,
    ): ServicioAsignacion
```

**Dependencias de aplicación:** [ServicioAsignacion](../../app/Repository/Models/Shared/ServicioAsignacion.php); [ServicioRepositorioInterface](../../app/Repository/Persistencia/Servicios/ServicioRepositorioInterface.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** Consultar reglas y repositorios enlazados; no se infiere ausencia de controles.

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** [SharedUseCasesTest](../../tests/Feature/Shared/SharedUseCasesTest.php)

### RegistrarSolicitudPublica

**Fuente:** [app/Interactors/Shared/RegistrarSolicitudPublica.php](../../app/Interactors/Shared/RegistrarSolicitudPublica.php)

**Ficha o ámbito operativo:** [PUBLICO-02](../publico/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(array $datos, ?Servicio $servicio = null): SolicitudPublica
```

**Dependencias de aplicación:** [ControlDisponibilidad](../../app/Enums/Reservas/ControlDisponibilidad.php); [EstadoRecursoReservable](../../app/Enums/Reservas/EstadoRecursoReservable.php); [ValidarCupoServicio](../../app/Interactors/Servicios/ValidarCupoServicio.php); [Servicio](../../app/Repository/Models/Servicios/Servicio.php); [SolicitudPublica](../../app/Repository/Models/Shared/SolicitudPublica.php); [SolicitudPublicaPersistencia](../../app/Repository/Persistencia/Shared/SolicitudPublicaPersistencia.php); [DisponibilidadRecursoQuery](../../app/Repository/Queries/Reservas/DisponibilidadRecursoQuery.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** transacción DB explícita

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

## Tesoreria

### AbastecerTurnoCaja

**Fuente:** [app/Interactors/Tesoreria/AbastecerTurnoCaja.php](../../app/Interactors/Tesoreria/AbastecerTurnoCaja.php)

**Ficha o ámbito operativo:** [TESORERIA-04](../tesoreria/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function solicitar(int $actor, int $origen, float $importe, string $referencia, string $clave): void
public function resolver(int $actor, int $id, bool $aprobar, string $motivo, string $clave, ?int $extracto = null): void
```

**Dependencias de aplicación:** [ValidarOperacionTesoreria](../../app/BusinessLogic/Tesoreria/ValidarOperacionTesoreria.php); [OperacionTesoreria](../../app/Repository/Models/Tesoreria/OperacionTesoreria.php); [CajaRepositorio](../../app/Repository/Persistencia/Tesoreria/CajaRepositorio.php); [TesoreriaRepositorio](../../app/Repository/Persistencia/Tesoreria/TesoreriaRepositorio.php)

**Permisos literales en este archivo:** `Autorizar:FondoTurno`, `Solicitar:FondoTurno`

**Controles locales identificados:** Consultar reglas y repositorios enlazados; no se infiere ausencia de controles.

**Rechazos literales declarados:** «Abre tu turno antes de solicitar el fondo.»; «El turno y la moneda del fondo deben estar habilitados.»; «Otro usuario debe resolver la solicitud pendiente.»; «El turno ya no está disponible para recibir el fondo.»; «El retiro del banco requiere el débito coincidente del extracto.»

**Referencias de pruebas, sin ejecución nueva:** [TesoreriaIntegralTest](../../tests/Feature/Tesoreria/TesoreriaIntegralTest.php)

### ArchivosTesoreria

**Fuente:** [app/Interactors/Tesoreria/ArchivosTesoreria.php](../../app/Interactors/Tesoreria/ArchivosTesoreria.php)

**Ficha o ámbito operativo:** [TESORERIA-05](../tesoreria/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function guardar(UploadedFile $archivo): string
public function huella(string $ruta): string
```

**Dependencias de aplicación:** Sin referencia local identificada por el extractor.

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** Consultar reglas y repositorios enlazados; no se infiere ausencia de controles.

**Rechazos literales declarados:** «No se pudo conservar el comprobante. Intenta de nuevo.»; «Adjunta un comprobante privado válido.»; «El comprobante debe ser imagen o PDF de hasta 5 MB.»

**Referencias de pruebas, sin ejecución nueva:** [TesoreriaIntegralTest](../../tests/Feature/Tesoreria/TesoreriaIntegralTest.php)

### AutorizarTesoreria

**Fuente:** [app/Interactors/Tesoreria/AutorizarTesoreria.php](../../app/Interactors/Tesoreria/AutorizarTesoreria.php)

**Ficha o ámbito operativo:** [TESORERIA-12](../tesoreria/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(int $actor, string $permiso): User
```

**Dependencias de aplicación:** [User](../../app/Repository/Models/User.php); [CajaRepositorio](../../app/Repository/Persistencia/Tesoreria/CajaRepositorio.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** Consultar reglas y repositorios enlazados; no se infiere ausencia de controles.

**Rechazos literales declarados:** «Tesorería no está activada en este entorno.»

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

### CobrarDesdeCaja

**Fuente:** [app/Interactors/Tesoreria/CobrarDesdeCaja.php](../../app/Interactors/Tesoreria/CobrarDesdeCaja.php)

**Ficha o ámbito operativo:** [TESORERIA-02](../tesoreria/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(int $actorId, int $cuentaId, float $recibido, bool $factura, ?int $serieId = null, ?string $clave = null): array
```

**Dependencias de aplicación:** [CalcularArqueo](../../app/BusinessLogic/Tesoreria/CalcularArqueo.php); [MetodoPago](../../app/Enums/Cuentas/MetodoPago.php); [RegistrarPagoCuenta](../../app/Interactors/Cuentas/Cobros/RegistrarPagoCuenta.php); [CerrarCuentaYGenerarVenta](../../app/Interactors/Cuentas/Gestion/CerrarCuentaYGenerarVenta.php); [Venta](../../app/Repository/Models/Cuentas/Venta.php); [CuentaRepositorioInterface](../../app/Repository/Persistencia/Cuentas/CuentaRepositorioInterface.php); [CajaRepositorio](../../app/Repository/Persistencia/Tesoreria/CajaRepositorio.php)

**Permisos literales en este archivo:** `Create:Factura`, `Operar:Caja`

**Controles locales identificados:** transacción DB explícita; bloqueo explícito en este archivo

**Rechazos literales declarados:** «El cobro requiere caja habilitada y una clave de operación válida.»; «La clave del cobro ya corresponde a otros datos.»; «La cuenta ya no tiene saldo pendiente.»

**Referencias de pruebas, sin ejecución nueva:** [GestionCajaTest](../../tests/Feature/Tesoreria/GestionCajaTest.php); [OperacionCajeroUnicoTest](../../tests/Feature/Tesoreria/OperacionCajeroUnicoTest.php)

### EjecutarOperacionTesoreria

**Fuente:** [app/Interactors/Tesoreria/EjecutarOperacionTesoreria.php](../../app/Interactors/Tesoreria/EjecutarOperacionTesoreria.php)

**Ficha o ámbito operativo:** [TESORERIA-12](../tesoreria/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(int $actor, string $tipo, string $clave, array $datos, \Closure $accion): array
```

**Dependencias de aplicación:** [ValidarOperacionTesoreria](../../app/BusinessLogic/Tesoreria/ValidarOperacionTesoreria.php); [OperacionTesoreria](../../app/Repository/Models/Tesoreria/OperacionTesoreria.php); [TesoreriaRepositorio](../../app/Repository/Persistencia/Tesoreria/TesoreriaRepositorio.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** transacción DB explícita

**Rechazos literales declarados:** «La referencia de operación ya se usó con otros datos.»; «La referencia o el código ya está registrado. Consulta la operación existente.»

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

### GestionarCaja

**Fuente:** [app/Interactors/Tesoreria/GestionarCaja.php](../../app/Interactors/Tesoreria/GestionarCaja.php)

**Ficha o ámbito operativo:** [TESORERIA-01](../tesoreria/operacion.md); [TESORERIA-02](../tesoreria/operacion.md); [TESORERIA-03](../tesoreria/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function crear(int $actorId, string $codigo, string $nombre, string $ubicacion, array $monedas, ?int $ubicacionId = null, ?int $tipoCajaId = null): Caja
public function abrir(int $actorId, int $cajaId, array $fondos, string $origen, string $clave): SesionCaja
public function movimiento(int $actorId, int $sesionId, int $monedaId, string $tipo, float $importe, string $concepto, string $clave, ?string $referencia = null): MovimientoCaja
public function registrarEfectivo(int $actorId, PagoCuenta $pago, int $monedaId, float $recibido, float $vuelto): void
public function cerrar(int $actorId, int $sesionId, array $conteo, ?string $motivo = null): SesionCaja
public function aprobarCierre(int $actorId, int $sesionId): SesionCaja
```

**Dependencias de aplicación:** [CalcularArqueo](../../app/BusinessLogic/Tesoreria/CalcularArqueo.php); [PagoCuenta](../../app/Repository/Models/Cuentas/PagoCuenta.php); [Caja](../../app/Repository/Models/Tesoreria/Caja.php); [MovimientoCaja](../../app/Repository/Models/Tesoreria/MovimientoCaja.php); [SesionCaja](../../app/Repository/Models/Tesoreria/SesionCaja.php); [User](../../app/Repository/Models/User.php); [CajaRepositorio](../../app/Repository/Persistencia/Tesoreria/CajaRepositorio.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** transacción DB explícita

**Rechazos literales declarados:** «La gestión de caja no está activada en este entorno.»; «Revisa el código, nombre, ubicación y monedas de la caja. El código debe ser único.»; «Identifica quién entrega el fondo y su procedencia (al menos diez caracteres).»; «La referencia de apertura pertenece a otra operación.»; «La apertura ya fue registrada con otros importes.»; «La caja o el cajero ya tiene un turno abierto o pendiente de revisión.»; «Registra una vez el fondo de cada moneda de la caja, incluso si es cero.»; «Los movimientos manuales corresponden al responsable del turno.»; «Registra un importe positivo, referencia válida y motivo de al menos diez caracteres.»; «Esta referencia ya se usó con otros datos.»; «El turno está cerrado o en revisión y no admite movimientos.»; «La moneda no pertenece al turno.»; «El egreso supera el efectivo registrado en esta moneda.»; «Abre tu turno de caja antes de recibir efectivo.»; «El turno no está abierto para esta moneda.»; «El efectivo recibido y el vuelto no corresponden al pago.»; «Solo el responsable registra el arqueo de su turno.»; «El arqueo ya está pendiente de revisión por un supervisor.»; «Resuelve la solicitud de fondo pendiente antes de cerrar el turno.»; «Cuenta todas las monedas del turno una sola vez.»; «Moneda ajena al turno.»; «Explica la diferencia con al menos diez caracteres para revisión del supervisor.»; «El cierre con diferencia requiere otro usuario autorizado.»; «El turno no está pendiente de revisión.»

**Referencias de pruebas, sin ejecución nueva:** [GestionCajaTest](../../tests/Feature/Tesoreria/GestionCajaTest.php); [OperacionCajeroUnicoTest](../../tests/Feature/Tesoreria/OperacionCajeroUnicoTest.php); [TesoreriaIntegralTest](../../tests/Feature/Tesoreria/TesoreriaIntegralTest.php)

### GestionarCajaChica

**Fuente:** [app/Interactors/Tesoreria/GestionarCajaChica.php](../../app/Interactors/Tesoreria/GestionarCajaChica.php)

**Ficha o ámbito operativo:** [TESORERIA-09](../tesoreria/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function solicitar(int $actor, int $fondo, string $beneficiario, float $importe, string $concepto, string $vence, string $clave): void
public function resolver(int $actor, int $id, bool $aprobar, string $motivo, string $clave): void
public function liquidar(int $actor, int $id, float $gastado, string $referencia, string $soporte, string $clave): void
```

**Dependencias de aplicación:** [ValidarOperacionTesoreria](../../app/BusinessLogic/Tesoreria/ValidarOperacionTesoreria.php); [OperacionTesoreria](../../app/Repository/Models/Tesoreria/OperacionTesoreria.php); [TesoreriaRepositorio](../../app/Repository/Persistencia/Tesoreria/TesoreriaRepositorio.php)

**Permisos literales en este archivo:** `Aprobar:CajaChica`, `Operar:CajaChica`

**Controles locales identificados:** Consultar reglas y repositorios enlazados; no se infiere ausencia de controles.

**Rechazos literales declarados:** «Indica una fecha válida de liquidación.»; «Revisa el responsable, estado y límite del fondo de caja chica.»; «Otro usuario debe revisar el vale pendiente.»; «La liquidación requiere otro revisor y no puede superar el vale entregado.»

**Referencias de pruebas, sin ejecución nueva:** [TesoreriaIntegralTest](../../tests/Feature/Tesoreria/TesoreriaIntegralTest.php)

### GestionarComprobantes

**Fuente:** [app/Interactors/Tesoreria/GestionarComprobantes.php](../../app/Interactors/Tesoreria/GestionarComprobantes.php)

**Ficha o ámbito operativo:** [TESORERIA-05](../tesoreria/operacion.md); [TESORERIA-06](../tesoreria/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function presentar(int $actor, int $cuenta, int $banco, float $importe, string $fecha, string $referencia, UploadedFile $archivo, string $clave, ?int $aclaracion = null): void
public function revisar(int $actor, int $id, string $decision, string $motivo, string $clave, ?int $extracto = null, bool $emitirFactura = false, ?int $serieId = null): void
```

**Dependencias de aplicación:** [ValidarOperacionTesoreria](../../app/BusinessLogic/Tesoreria/ValidarOperacionTesoreria.php); [MetodoPago](../../app/Enums/Cuentas/MetodoPago.php); [EstadoReserva](../../app/Enums/Reservas/EstadoReserva.php); [TipoPagoReserva](../../app/Enums/Reservas/TipoPagoReserva.php); [RegistrarPagoCuenta](../../app/Interactors/Cuentas/Cobros/RegistrarPagoCuenta.php); [CerrarCuentaYGenerarVenta](../../app/Interactors/Cuentas/Gestion/CerrarCuentaYGenerarVenta.php); [ConfirmarReserva](../../app/Interactors/Reservas/Gestion/ConfirmarReserva.php); [OperacionTesoreria](../../app/Repository/Models/Tesoreria/OperacionTesoreria.php); [TesoreriaRepositorio](../../app/Repository/Persistencia/Tesoreria/TesoreriaRepositorio.php); [ObtenerReservaBloqueadaQuery](../../app/Repository/Queries/Reservas/ObtenerReservaBloqueadaQuery.php)

**Permisos literales en este archivo:** `Create:Factura`, `Revisar:Comprobante`

**Controles locales identificados:** Consultar reglas y repositorios enlazados; no se infiere ausencia de controles.

**Rechazos literales declarados:** «Revisa el banco, la moneda y el saldo. Si la reserva ya venció o se canceló, solicita revisión al hotel.»; «Solo puedes adjuntar una aclaración a tu comprobante solicitado, conservando los datos originales.»; «Esta referencia ya fue reportada. Consulta su estado o solicita aclaración.»; «Selecciona aprobar, rechazar o pedir aclaración.»; «Otro usuario debe revisar el comprobante pendiente.»; «Elige el movimiento verificado en el extracto bancario.»; «Referencia, fecha, importe y moneda deben coincidir con una partida bancaria pendiente y una cuenta vigente.»; «La cuenta debe estar liquidada y habilitada para cierre antes de emitir la factura.»

**Referencias de pruebas, sin ejecución nueva:** [TesoreriaIntegralTest](../../tests/Feature/Tesoreria/TesoreriaIntegralTest.php)

### GestionarConciliacion

**Fuente:** [app/Interactors/Tesoreria/GestionarConciliacion.php](../../app/Interactors/Tesoreria/GestionarConciliacion.php)

**Ficha o ámbito operativo:** [TESORERIA-07](../tesoreria/operacion.md); [TESORERIA-08](../tesoreria/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function registrar(int $actor, int $fondo, string $fecha, string $referencia, float $importe, string $soporte, string $clave): void
public function conciliar(int $actor, int $extracto, int $movimiento, string $clave): void
public function liquidarPasarela(int $actor, int $transaccion, int $extracto, float $comision, string $clave): void
```

**Dependencias de aplicación:** [ValidarOperacionTesoreria](../../app/BusinessLogic/Tesoreria/ValidarOperacionTesoreria.php); [EstadoTransaccionPago](../../app/Enums/Facturacion/EstadoTransaccionPago.php); [OperacionTesoreria](../../app/Repository/Models/Tesoreria/OperacionTesoreria.php); [TesoreriaRepositorio](../../app/Repository/Persistencia/Tesoreria/TesoreriaRepositorio.php)

**Permisos literales en este archivo:** `Conciliar:Banco`, `Registrar:Extracto`

**Controles locales identificados:** Consultar reglas y repositorios enlazados; no se infiere ausencia de controles.

**Rechazos literales declarados:** «Selecciona una cuenta bancaria activa.»; «La referencia bancaria ya fue registrada en esta cuenta.»; «Cuenta e importe deben coincidir y ambas partidas deben estar pendientes.»; «La comisión no puede ser negativa.»; «La liquidación requiere captura pendiente, misma moneda e importe neto comprobado en el banco.»

**Referencias de pruebas, sin ejecución nueva:** [TesoreriaIntegralTest](../../tests/Feature/Tesoreria/TesoreriaIntegralTest.php)

### GestionarDevoluciones

**Fuente:** [app/Interactors/Tesoreria/GestionarDevoluciones.php](../../app/Interactors/Tesoreria/GestionarDevoluciones.php)

**Ficha o ámbito operativo:** [TESORERIA-11](../tesoreria/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function solicitar(int $actor, int $pago, float $importe, string $motivo, string $clave): void
public function resolver(int $actor, int $id, bool $aprobar, string $motivo, string $clave): void
```

**Dependencias de aplicación:** [ValidarOperacionTesoreria](../../app/BusinessLogic/Tesoreria/ValidarOperacionTesoreria.php); [EstadoPago](../../app/Enums/Cuentas/EstadoPago.php); [MetodoPago](../../app/Enums/Cuentas/MetodoPago.php); [OperacionTesoreria](../../app/Repository/Models/Tesoreria/OperacionTesoreria.php); [CajaRepositorio](../../app/Repository/Persistencia/Tesoreria/CajaRepositorio.php); [TesoreriaRepositorio](../../app/Repository/Persistencia/Tesoreria/TesoreriaRepositorio.php)

**Permisos literales en este archivo:** `Aprobar:Devolucion`, `Solicitar:Devolucion`

**Controles locales identificados:** Consultar reglas y repositorios enlazados; no se infiere ausencia de controles.

**Rechazos literales declarados:** «La devolución requiere un pago de efectivo registrado y tu turno abierto en esa moneda.»; «El importe supera el efectivo pendiente de devolver del pago original.»; «Otro usuario debe revisar la solicitud pendiente.»; «Conserva la trazabilidad y registra antes la anulación o ajuste de la factura emitida.»; «El turno solicitado ya no está abierto o no tiene efectivo suficiente. Rechaza y crea la solicitud en un turno disponible.»

**Referencias de pruebas, sin ejecución nueva:** [TesoreriaIntegralTest](../../tests/Feature/Tesoreria/TesoreriaIntegralTest.php)

### GestionarEntregas

**Fuente:** [app/Interactors/Tesoreria/GestionarEntregas.php](../../app/Interactors/Tesoreria/GestionarEntregas.php)

**Ficha o ámbito operativo:** [TESORERIA-10](../tesoreria/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function entregar(int $actor, int $destino, float $importe, string $referencia, string $clave): void
public function recibir(int $actor, int $id, string $clave, ?int $extracto = null): void
```

**Dependencias de aplicación:** [ValidarOperacionTesoreria](../../app/BusinessLogic/Tesoreria/ValidarOperacionTesoreria.php); [OperacionTesoreria](../../app/Repository/Models/Tesoreria/OperacionTesoreria.php); [CajaRepositorio](../../app/Repository/Persistencia/Tesoreria/CajaRepositorio.php); [TesoreriaRepositorio](../../app/Repository/Persistencia/Tesoreria/TesoreriaRepositorio.php)

**Permisos literales en este archivo:** `Entregar:Caja`, `Recibir:Fondos`

**Controles locales identificados:** Consultar reglas y repositorios enlazados; no se infiere ausencia de controles.

**Rechazos literales declarados:** «Abre tu turno para registrar la entrega.»; «Revisa el turno abierto, moneda y fondos disponibles.»; «Otro responsable debe confirmar la entrega pendiente.»; «El depósito requiere un abono bancario coincidente y pendiente de conciliación.»

**Referencias de pruebas, sin ejecución nueva:** [TesoreriaIntegralTest](../../tests/Feature/Tesoreria/TesoreriaIntegralTest.php)

### GestionarFondos

**Fuente:** [app/Interactors/Tesoreria/GestionarFondos.php](../../app/Interactors/Tesoreria/GestionarFondos.php)

**Ficha o ámbito operativo:** [TESORERIA-12](../tesoreria/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function crear(int $actor, string $codigo, string $nombre, string $tipo, int $moneda, int $responsable, float $saldo, string $origen, float $limite, string $clave, ?string $banco = null, ?string $identificacion = null): void
public function transferir(int $actor, int $origen, int $destino, float $importe, string $concepto, string $clave): void
public function movimiento(int $actor, int $fondo, float $importe, string $concepto, string $referencia, string $clave): void
public function anotar(FondoTesoreria $f, OperacionTesoreria $o, int $actor, float $importe, string $concepto, string $referencia): int
```

**Dependencias de aplicación:** [ValidarOperacionTesoreria](../../app/BusinessLogic/Tesoreria/ValidarOperacionTesoreria.php); [FondoTesoreria](../../app/Repository/Models/Tesoreria/FondoTesoreria.php); [OperacionTesoreria](../../app/Repository/Models/Tesoreria/OperacionTesoreria.php); [TesoreriaRepositorio](../../app/Repository/Persistencia/Tesoreria/TesoreriaRepositorio.php)

**Permisos literales en este archivo:** `Administrar:Fondos`, `Transferir:Fondos`

**Controles locales identificados:** Consultar reglas y repositorios enlazados; no se infiere ausencia de controles.

**Rechazos literales declarados:** «Revisa el código, tipo, banco, cuenta y fondo autorizado.»; «El código del fondo ya existe.»; «Selecciona fondos distintos.»; «La transferencia requiere dos fondos en la misma moneda.»; «Para caja chica usa vales y reposiciones; para bóveda usa traslados.»; «El fondo está inactivo.»; «El fondo no tiene saldo suficiente.»

**Referencias de pruebas, sin ejecución nueva:** [TesoreriaIntegralTest](../../tests/Feature/Tesoreria/TesoreriaIntegralTest.php)

## Usuarios

### ActualizarCliente

**Fuente:** [app/Interactors/Usuarios/Clientes/ActualizarCliente.php](../../app/Interactors/Usuarios/Clientes/ActualizarCliente.php)

**Ficha o ámbito operativo:** [USUARIOS-01](../usuarios/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(Cliente $cliente, array $datos): Cliente
```

**Dependencias de aplicación:** [ActualizarDatosPersona](../../app/Interactors/Usuarios/Identidad/ActualizarDatosPersona.php); [Cliente](../../app/Repository/Models/Clientes/Cliente.php); [Persona](../../app/Repository/Models/Personas/Persona.php); [ClientePersistencia](../../app/Repository/Persistencia/Usuarios/ClientePersistencia.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** transacción DB explícita

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

### RegistrarCliente

**Fuente:** [app/Interactors/Usuarios/Clientes/RegistrarCliente.php](../../app/Interactors/Usuarios/Clientes/RegistrarCliente.php)

**Ficha o ámbito operativo:** [USUARIOS-01](../usuarios/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(array $datos, ?int $usuarioId = null): array
```

**Dependencias de aplicación:** [ResolverIdentidadPersona](../../app/BusinessLogic/Usuarios/ResolverIdentidadPersona.php); [TipoConflictoIdentidad](../../app/Enums/Usuarios/TipoConflictoIdentidad.php); [TipoResolucionIdentidad](../../app/Enums/Usuarios/TipoResolucionIdentidad.php); [ClienteRegistrado](../../app/Events/Usuarios/ClienteRegistrado.php); [PersonaConflictoIdentidad](../../app/Events/Usuarios/PersonaConflictoIdentidad.php); [YaTieneCuentaException](../../app/Exceptions/YaTieneCuentaException.php); [VincularPersonaAUser](../../app/Interactors/Usuarios/Identidad/VincularPersonaAUser.php); [Cliente](../../app/Repository/Models/Clientes/Cliente.php); [Persona](../../app/Repository/Models/Personas/Persona.php); [User](../../app/Repository/Models/User.php); [ClientePersistencia](../../app/Repository/Persistencia/Usuarios/ClientePersistencia.php); [ConflictoIdentidadPersistencia](../../app/Repository/Persistencia/Usuarios/ConflictoIdentidadPersistencia.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** transacción DB explícita; despacho de eventos/trabajos: ClienteRegistrado, PersonaConflictoIdentidad

**Rechazos literales declarados:** «Se esperaba una persona existente.»; «No se pudo crear el usuario para el nuevo cliente.»; «No se pudo refrescar la persona.»; «Se detectó un conflicto de identidad. Un administrador deberá revisarlo antes de continuar.»

**Referencias de pruebas, sin ejecución nueva:** [RegistrarClienteTest](../../tests/Feature/Usuarios/RegistrarClienteTest.php)

### RegistrarClienteNuevo

**Fuente:** [app/Interactors/Usuarios/Clientes/RegistrarClienteNuevo.php](../../app/Interactors/Usuarios/Clientes/RegistrarClienteNuevo.php)

**Ficha o ámbito operativo:** [USUARIOS-01](../usuarios/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(array $datos, bool $crearUsuario = true): array
```

**Dependencias de aplicación:** [Cliente](../../app/Repository/Models/Clientes/Cliente.php); [Persona](../../app/Repository/Models/Personas/Persona.php); [User](../../app/Repository/Models/User.php); [ClientePersistencia](../../app/Repository/Persistencia/Usuarios/ClientePersistencia.php); [PersonaPersistencia](../../app/Repository/Persistencia/Usuarios/PersonaPersistencia.php); [UsuarioCuentaPersistencia](../../app/Repository/Persistencia/Usuarios/UsuarioCuentaPersistencia.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** transacción DB explícita

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

### CambiarContrasena

**Fuente:** [app/Interactors/Usuarios/Credenciales/CambiarContrasena.php](../../app/Interactors/Usuarios/Credenciales/CambiarContrasena.php)

**Ficha o ámbito operativo:** [USUARIOS-03](../usuarios/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(User $usuario, string $currentPassword, string $newPassword): void
```

**Dependencias de aplicación:** [User](../../app/Repository/Models/User.php); [UsuarioCuentaPersistencia](../../app/Repository/Persistencia/Usuarios/UsuarioCuentaPersistencia.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** Consultar reglas y repositorios enlazados; no se infiere ausencia de controles.

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

### GenerarCredencialesUsuario

**Fuente:** [app/Interactors/Usuarios/Credenciales/GenerarCredencialesUsuario.php](../../app/Interactors/Usuarios/Credenciales/GenerarCredencialesUsuario.php)

**Ficha o ámbito operativo:** [USUARIOS-03](../usuarios/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function execute(Persona $persona): array
```

**Dependencias de aplicación:** [GeneradorCredenciales](../../app/BusinessLogic/Usuarios/GeneradorCredenciales.php); [Persona](../../app/Repository/Models/Personas/Persona.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** Consultar reglas y repositorios enlazados; no se infiere ausencia de controles.

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

### ActualizarDatosPersona

**Fuente:** [app/Interactors/Usuarios/Identidad/ActualizarDatosPersona.php](../../app/Interactors/Usuarios/Identidad/ActualizarDatosPersona.php)

**Ficha o ámbito operativo:** [USUARIOS-01](../usuarios/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(Persona $persona, array $datos): Persona
```

**Dependencias de aplicación:** [Persona](../../app/Repository/Models/Personas/Persona.php); [PersonaPersistencia](../../app/Repository/Persistencia/Usuarios/PersonaPersistencia.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** transacción DB explícita

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

### ResolverConflictoIdentidad

**Fuente:** [app/Interactors/Usuarios/Identidad/ResolverConflictoIdentidad.php](../../app/Interactors/Usuarios/Identidad/ResolverConflictoIdentidad.php)

**Ficha o ámbito operativo:** [USUARIOS-02](../usuarios/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function vincular(ConflictoIdentidad $conflicto, array $datos, ?int $usuarioId = null): array
public function rechazar(ConflictoIdentidad $conflicto, string $notas, ?int $usuarioId = null): void
```

**Dependencias de aplicación:** [ClienteRegistrado](../../app/Events/Usuarios/ClienteRegistrado.php); [Cliente](../../app/Repository/Models/Clientes/Cliente.php); [Persona](../../app/Repository/Models/Personas/Persona.php); [User](../../app/Repository/Models/User.php); [ConflictoIdentidad](../../app/Repository/Models/Usuarios/ConflictoIdentidad.php); [ClientePersistencia](../../app/Repository/Persistencia/Usuarios/ClientePersistencia.php); [ConflictoIdentidadPersistencia](../../app/Repository/Persistencia/Usuarios/ConflictoIdentidadPersistencia.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** transacción DB explícita; despacho de eventos/trabajos: ClienteRegistrado

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** [ConflictoIdentidadTest](../../tests/Feature/Usuarios/ConflictoIdentidadTest.php)

### VincularPersonaAUser

**Fuente:** [app/Interactors/Usuarios/Identidad/VincularPersonaAUser.php](../../app/Interactors/Usuarios/Identidad/VincularPersonaAUser.php)

**Ficha o ámbito operativo:** [USUARIOS-01](../usuarios/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(Persona $persona, array $datos): User
```

**Dependencias de aplicación:** [SincronizarContactoPersona](../../app/BusinessLogic/Usuarios/SincronizarContactoPersona.php); [YaTieneCuentaException](../../app/Exceptions/YaTieneCuentaException.php); [Persona](../../app/Repository/Models/Personas/Persona.php); [User](../../app/Repository/Models/User.php); [PersonaPersistencia](../../app/Repository/Persistencia/Usuarios/PersonaPersistencia.php); [UsuarioCuentaPersistencia](../../app/Repository/Persistencia/Usuarios/UsuarioCuentaPersistencia.php); [BuscarUsuarioCuentaQuery](../../app/Repository/Queries/Usuarios/BuscarUsuarioCuentaQuery.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** transacción DB explícita

**Rechazos literales declarados:** «El correo electrónico ya está vinculado a otra cuenta.»

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

### VincularPersonaExistenteAUser

**Fuente:** [app/Interactors/Usuarios/Identidad/VincularPersonaExistenteAUser.php](../../app/Interactors/Usuarios/Identidad/VincularPersonaExistenteAUser.php)

**Ficha o ámbito operativo:** [USUARIOS-01](../usuarios/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(Persona $persona, array $datos): User
```

**Dependencias de aplicación:** [Persona](../../app/Repository/Models/Personas/Persona.php); [User](../../app/Repository/Models/User.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** Consultar reglas y repositorios enlazados; no se infiere ausencia de controles.

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

## Ventas

### AnularVenta

**Fuente:** [app/Interactors/Ventas/AnularVenta.php](../../app/Interactors/Ventas/AnularVenta.php)

**Ficha o ámbito operativo:** [VENTAS-02](../ventas/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(Venta $venta, string $motivo, ?int $usuarioId = null): Venta
```

**Dependencias de aplicación:** [EstadoVenta](../../app/Enums/Cuentas/EstadoVenta.php); [EstadoFactura](../../app/Enums/Facturacion/EstadoFactura.php); [AnularFacturaFiscal](../../app/Interactors/Facturacion/AnularFacturaFiscal.php); [Venta](../../app/Repository/Models/Cuentas/Venta.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** transacción DB explícita

**Rechazos literales declarados:** No se extrajo un mensaje literal; revisar excepciones dinámicas y dependencias.

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

### RegistrarVentaDirecta

**Fuente:** [app/Interactors/Ventas/RegistrarVentaDirecta.php](../../app/Interactors/Ventas/RegistrarVentaDirecta.php)

**Ficha o ámbito operativo:** [VENTAS-01](../ventas/operacion.md)

**Contrato público (firma real; valores y tipos de entrada/salida):**

```php
public function ejecutar(
        ?int $clienteId,
        int $monedaId,
        array $items,
        ?int $usuarioId = null,
        bool $emitirFactura = false,
        ?int $facturaSerieId = null,
        ?TipoFactura $tipoFactura = null,
        array $datosFiscales = [],
    ): Venta
```

**Dependencias de aplicación:** [GenerarNumeroVentaDirecta](../../app/Actions/Ventas/GenerarNumeroVentaDirecta.php); [EstadoVenta](../../app/Enums/Cuentas/EstadoVenta.php); [TipoFactura](../../app/Enums/Facturacion/TipoFactura.php); [EmitirFacturaDesdeVenta](../../app/Interactors/Facturacion/EmitirFacturaDesdeVenta.php); [Venta](../../app/Repository/Models/Cuentas/Venta.php); [VentaRepositorioInterface](../../app/Repository/Persistencia/Ventas/VentaRepositorioInterface.php)

**Permisos literales en este archivo:** No declarados literalmente aquí; revisar punto de entrada/Policy y dependencias.

**Controles locales identificados:** transacción DB explícita

**Rechazos literales declarados:** «No se puede registrar una venta sin ítems.»

**Referencias de pruebas, sin ejecución nueva:** Sin referencia local identificada por el extractor.

## Adición de prioridades altas

### EmitirNotaCreditoAnulacion

**Fuente vigente:** [EmitirNotaCreditoAnulacion](../../app/Interactors/Facturacion/EmitirNotaCreditoAnulacion.php)

**Contrato público:**

```php
public function ejecutar(Factura $factura): NotaCredito
```

**Dependencias:** [PrepararReversionFactura](../../app/BusinessLogic/Facturacion/PrepararReversionFactura.php); [EstadoFactura](../../app/Enums/Facturacion/EstadoFactura.php); [Factura](../../app/Repository/Models/Facturacion/Factura.php); [NotaCredito](../../app/Repository/Models/Facturacion/NotaCredito.php); [NotaCreditoPersistencia](../../app/Repository/Persistencia/Facturacion/NotaCreditoPersistencia.php); [FacturaQuery](../../app/Repository/Queries/Facturacion/FacturaQuery.php)

**Aceptación y alcance:** [implementación de prioridades altas](implementacion-prioridades-altas-2026-12-02.md). Pruebas: [PrioridadesFinancierasTest](../../tests/Feature/Facturacion/PrioridadesFinancierasTest.php). No se declara aceptación de todos los flujos por esta referencia.

**Controles:** consultar la cadena enlazada y la Policy del punto de entrada. Anulación/nota son atómicas; autorización financiera se centraliza y revalida en el job. Los otros casos mantienen sus propias reglas.

## Adición de prioridades altas

### ImprimirNotaCredito

**Fuente vigente:** [ImprimirNotaCredito](../../app/Interactors/Facturacion/ImprimirNotaCredito.php)

**Contrato público:**

```php
public function ejecutar(Factura $factura): StreamedResponse
```

**Dependencias:** [GenerarNotaCreditoPdfAction](../../app/Actions/Facturacion/Impresion/GenerarNotaCreditoPdfAction.php); [Factura](../../app/Repository/Models/Facturacion/Factura.php)

**Aceptación y alcance:** [implementación de prioridades altas](implementacion-prioridades-altas-2026-12-02.md). Pruebas: [PrioridadesFinancierasTest](../../tests/Feature/Facturacion/PrioridadesFinancierasTest.php). No se declara aceptación de todos los flujos por esta referencia.

**Controles:** consultar la cadena enlazada y la Policy del punto de entrada. Anulación/nota son atómicas; autorización financiera se centraliza y revalida en el job. Los otros casos mantienen sus propias reglas.

## Adición de prioridades altas

### AutorizarReporteFinanciero

**Fuente vigente:** [AutorizarReporteFinanciero](../../app/Interactors/Reportes/Financiero/AutorizarReporteFinanciero.php)

**Contrato público:**

```php
public function esFinanciero(string $codigo): bool
public function puede(string $codigo, ?User $usuario = null): bool
public function ejecutar(string $codigo, ?User $usuario = null): void
```

**Dependencias:** [User](../../app/Repository/Models/User.php)

**Aceptación y alcance:** [implementación de prioridades altas](implementacion-prioridades-altas-2026-12-02.md). Pruebas: [PrioridadesFinancierasTest](../../tests/Feature/Facturacion/PrioridadesFinancierasTest.php). No se declara aceptación de todos los flujos por esta referencia.

**Controles:** consultar la cadena enlazada y la Policy del punto de entrada. Anulación/nota son atómicas; autorización financiera se centraliza y revalida en el job. Los otros casos mantienen sus propias reglas.
