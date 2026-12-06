# Revisión de flujos de proceso — 2026-12-02

Auditoría de los 12 documentos `flujos*.md` de `Documentacion/` contra el código actual.
El código es la fuente de verdad; los documentos se corrigieron para reflejarlo.

## Alcance

| Documento                     | Estado previo            | Estado tras corrección |
| ----------------------------- | ------------------------ | ---------------------- |
| `activos/flujos.md`           | Parcial                  | Corregido              |
| `catalogos/flujos.md`         | Obsoleto (parcial)       | Corregido              |
| `clientes/flujos.md`          | Parcial                  | Corregido              |
| `compras/flujos.md`           | Parcial                  | Corregido              |
| `facturacion/flujos.md`       | Parcial                  | Corregido              |
| `habitaciones/flujos.md`      | Obsoleto (nombres)       | Corregido              |
| `inventario/flujos.md`        | Parcial                  | Corregido              |
| `limpieza/flujos.md`          | Parcial                  | Corregido              |
| `promociones/flujos.md`       | Vigente                  | Sin cambios            |
| `reservas/flujos-publicos.md` | Obsoleto (frontend)      | Corregido              |
| `restaurante/flujos.md`       | Obsoleto (observer/enum) | Corregido              |
| `servicios/flujos.md`         | Obsoleto (nombres)       | Corregido              |

## Resumen ejecutivo

- **3 documentos vigentes sin cambios relevantes:** `promociones` (solo detalles) y `espacios.md` (anexo).
- **6 documentos con referencias a clases renombradas o movidas:** activos, clientes, habitaciones, inventario, servicios, facturacion.
- **3 documentos con funcionalidad descrita que ya no existe tal cual:** catalogos (resource de tipos), restaurante (PedidoObserver), reservas (árbol frontend `modules/reservations`).

---

## Hallazgos por documento

### Activos — `activos/flujos.md`

- **Evento inexistente:** se documentaba `ActivoAsignado`; `AsignarActivo` no dispara evento. Corregido.
- **Arquitectura desubicada:** `ProcesadorIndividualizacionActivos` y `CreadorActivoConAsignacion` están en `app/BusinessLogic/Activos`, no en `app/Interactors/Activos`. Corregido y se listaron los interactors reales (`Gestion/`, `Mantenimiento/`, `Reportes/`).
- Jobs y frecuencia (07:00, 06:00, 06:15, 06:40) verificados en `routes/console.php` y `config/jobs.php`.

### Catálogos — `catalogos/flujos.md`

- **Resource inexistente:** no existe `Catalogos/CatalogoTipo/` ni `CatalogoTipoResource`. Los tipos se siembran con `Configuracion/CatalogoTipoSeeder` y se exponen vía `Enums/Catalogos/CatalogoTipo`. Corregido; además el resource real es `Catalogos/Catalogos/CatalogoResource.php`.
- Seeders `CatalogoSeeder` y `CatalogoTipoSeeder` existen.

### Clientes — `clientes/flujos.md`

- `AutenticacionController` → real `App\Http\Controllers\Auth\AuthController` (método `registrar`).
- Interactors movidos a subcarpetas: `Usuarios/Clientes/RegistrarCliente`, `Usuarios/Clientes/RegistrarClienteNuevo`, `Usuarios/Identidad/VincularPersonaExistenteAUser`.
- Modelos y middleware verificados (`RequerirAdmin`, `RequerirCambioContrasena`).

### Compras — `compras/flujos.md`

- Modelo `Devolucion` → `DevolucionCompra` (más `DevolucionItem`); resource `Devoluciones/` → `DevolucionCompra/`.
- BusinessLogic (`ScoringCotizaciones`, `ResolverEstrategiaCompra`, `ValidarTransicionRecepcion`, `ValidarCancelacionOrden`, `CalcularTotalesOrden`) y eventos/listeners verificados.
- `CreadorLoteRecepcion` vive en `BusinessLogic/Inventario/Servicios`.

### Facturación — `facturacion/flujos.md`

- Interactors Stripe renombrados: `Stripe/CrearIntentoPagoStripe`, `Stripe/ConfirmarPagoStripe` (no `CrearIntentoPagoStripeReserva` / `ConfirmarPagoStripeReserva`).
- `VerificarFirmaWebhookStripe` está en `BusinessLogic/Facturacion/Stripe/`.
- Cliente Stripe en `app/WebServices/Stripe/StripePaymentIntentClient` (no `Services/Stripe`).
- Controlador en `Http/Controllers/WebServices/Stripe/StripeReservaPaymentController` (no `Controllers/Pagos`).
- **Eliminados por no existir:** enum `TipoDocumentoAjuste` y tabla `documentos_ajuste_fiscales`.

### Habitaciones — `habitaciones/flujos.md`

- `ObtenerHabitacionesLanding` → `ObtenerHabitaciones`; `ObtenerHabitacionDetalleLanding` → `ObtenerHabitacionDetalle`.
- `ServicioClonacionHabitacion` → `ClonarHabitacion`; `ServicioAsignacionPacks` → `AsignarPackAHabitacion`.
- **No existe** `app/BusinessLogic/Habitaciones`; ambas acciones son Interactors en `app/Interactors/Habitaciones`.
- Frontend real: `resources/js/pages/habitaciones/Habitaciones.tsx` y `HabitacionDetalle.tsx`; `modules/habitaciones/components` con `HabitacionReservaCard` (no `TarjetaHabitacion`).

### Inventario — `inventario/flujos.md`

- Modelo `Kit` → `ProductoKit`; `MovimientoStock` vive en `Repository/Models/Inventario` (no `Shared`).
- `ServicioAsignacionPacks` → `AsignarPackAHabitacion` (cross-module); `VerificarDisponibilidadPack` existe.
- Resources reales: `Lote/`, `MovimientoStock/`, `StockResource/`, `PackResource/`, `InventarioFisico/`; productos en `Catalogos/Productos/`.

### Limpieza — `limpieza/flujos.md`

- **Frecuencia incorrecta:** `limpieza:materializar-ejecuciones` corre diario a las 00:05 (config `jobs.limpieza_materializar`), no cada hora.
- Nombres de notificación conceptuales (`NuevasAsignacionesLimpiezaDisponibles`, `RecordatorioLimpiezaPendiente`) → métodos reales `NotificadorLimpieza::nuevasAsignaciones()` y `::recordatorioPendiente()`.
- Resources adicionales reales: `LimpiezaHorarioResource`, `SolicitudLimpiezaResource` (además de `TurnoResource`, `LimpiezaEjecucionResource`).

### Promociones — `promociones/flujos.md`

- Sin referencias obsoletas. `GenerarCodigoPromocion`, `PromocionItem` polimórfico, RelationManagers `Stocks`/`Politicas` y `PromocionSeeder` verificados. Sin cambios.

### Reservas — `reservas/flujos-publicos.md`

- **El árbol `resources/js/modules/reservations` no existe.** El flujo real usa `resources/js/pages/reservas/ReservarHabitacion.tsx` y `resources/js/modules/reservas/` (`ReservaPasoCliente`, `ReservaPasoFechas`, `ReservaPasoPago`, `ReservaPasoServicios`, `ReservaResumenSidebar`, `ReservaConfirmada`, `StripePaymentForm`, `useCrearReservaForm`, `usePagoReserva`, `CalendarioRangoReserva`).
- `HabitacionReservar` → página `ReservarHabitacion`; `useFormularioReservaHabitacion`/`useCalculoFechasDisponibilidad` → `useCrearReservaForm` + `CalendarioRangoReserva`.
- Interactors Stripe sin sufijo `Reserva` (ver Facturación).
- Rutas de BusinessLogic corregidas a subcarpetas (`Resolutores/`, `Calculos/`, `Validaciones/`, `Support/`).
- `SolicitudCuentaEstancia` no existe como componente; la solicitud de cuenta se integra en el paso de complementos.

### Restaurante — `restaurante/flujos.md`

- `ObtenerRestauranteLanding` → `ObtenerRestaurante`.
- `CalcularCostoPlato` es **BusinessLogic** (`BusinessLogic/Restaurante/Platos`), no Interactor.
- Interactors de cocina movidos a `Interactors/Restaurante/Cocina/` (`RegistrarProcesoCocina`, `ConsumirIngredientesPedido`).
- **`PedidoObserver` no existe.** La mesa pasa a `Ocupado` en `AbrirPedidoMesa`; al cerrar, `CerrarPedidoMesa` la pasa a `Sucio` y registra solicitud de limpieza vía `RegistrarSolicitudLimpieza`.
- **Enum `EstadoPedido` es int-backed**, casos en mayúsculas: `ABIERTO=1`, `EN_PREPARACION=2`, `LISTO=3`, `SERVIDO=4`, `PAGADO=5`, `CARGADO_A_HABITACION=6`, `CANCELADO=7` (no era string-backed y omitía `CARGADO_A_HABITACION`).

### Servicios — `servicios/flujos.md`

- `ObtenerServiciosLanding` → `ObtenerServicios`; `ObtenerServicioDetalleLanding` → `ObtenerServicioDetalle` (en `Interactors/Servicios`, no `Interactors/Landing`).
- Frontend real: páginas en `resources/js/pages/servicios/` y componentes `ServicioCard`, `ServicioFiltros`, `ServicioHero`, etc.; `SeccionServicios.tsx` no existe.

---

## Observaciones de proceso (no corregidas en flujos)

- `docs/` en la raíz contiene 2 guías operativas con encoding Latin-1 que se solapan con `Documentacion/`; se recomienda consolidarlas o marcarlas como obsoletas.
- Dominios con código pero sin documento de flujo propio: `Tesoreria`, `Cuentas`, `Politicas`, `Home`, `Personas`, `Roles`, `Ventas`, `Colaboradores`.
- `Documentacion/README.md` no listaba el módulo Reservas; se añadió.
- **Requerimientos actualizados** el 2026-12-02 para reflejar los flujos: se corrigieron referencias obsoletas (`PedidoObserver`, `SelectorFechasEstancia`, `CrearIntentoPagoStripeReserva`, `StripeWebhookHandler`, `ServicioAsignacionPacks`, `ActivoAsignado`, `AuditLog`, etc.) y se resolvió la colisión de numeración (módulo 06 conserva `RF-60..RF-71`; módulos 07–15 renumerados a `RF-72..RF-154`).
- **Fuera del alcance corregido** (requieren una segunda pasada): `restaurante/arquitectura.md`, `restaurante/integraciones.md` y `restaurante/README.md` aún mencionan `PedidoObserver` y `ObtenerRestauranteLanding`.

---

## Segunda pasada — Bloque 1 (Habitaciones, Espacios y Activos)

- Se reescribieron `habitaciones/flujos.md` y `activos/flujos.md` con cobertura ampliada (galería, vistas, historial, packs, validaciones de espacios, reportes, planes, notificaciones, eventos y schedules).
- Se creó `anexos/imagenes.md` como anexo transversal de galería e `auditoria/matriz-cobertura-bloque-1.md` como matriz de trazabilidad código → documento.
- Se actualizaron los RF de `requerimientos/03_habitaciones_espacios.md` y `09_activos_fijos.md` con sub-items de cobertura, sin renumerar.
- Corrección relevante: **no existe** `ActivoAsignacionResource`; la asignación se gestiona desde la pestaña "Ubicación Asignación" del activo. Los códigos de reporte reales van de `HTB-ACT-001` a `HTB-ACT-013` (más `HTB-ACT-014`/`015` en `ReporteConfig`).
