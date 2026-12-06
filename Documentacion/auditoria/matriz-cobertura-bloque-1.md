# Matriz maestra de cobertura documental — Bloque 1

Fecha: 2026-12-02
Alcance: **Habitaciones & Espacios** y **Activos Fijos**.
Método: el código es la fuente de verdad; cada fila se contrastó contra las clases, rutas, jobs y recursos reales.

Esta matriz es el punto de partida de un esfuerzo mayor por eliminar funcionalidad implementada sin documentar. Las columnas indican dónde queda cubierta cada capacidad tras la reescritura de `habitaciones/flujos.md`, `activos/flujos.md` y el anexo `anexos/imagenes.md`.

**Leyenda**

- **Cubierto:** documentado explícitamente en este bloque.
- **Ajustado:** existía documentación parcial o desactualizada y se corrigió.
- **Pendiente:** identificado pero fuera del alcance del Bloque 1.
- **N/A:** no aplica al dominio.

---

## 1. Habitaciones & Espacios

| #    | Capacidad                                                              | Evidencia en código                                                                                                                                           | Documento destino                                        | Estado               |
| ---- | ---------------------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------- | -------------------- |
| H-01 | CRUD de habitaciones (alta, edición, listado, detalle admin)           | `app/Filament/Resources/Habitaciones/HabitacionResource/` (`HabitacionResource`, Pages, `Schemas/HabitacionForm`, `Tables/HabitacionTable`)                   | `habitaciones/flujos.md` §1                              | Cubierto             |
| H-02 | Generación de código y slug únicos                                     | `app/Interactors/Habitaciones/GenerarCodigoHabitacion.php`, `GenerarSlugHabitacion.php`, `app/Repository/Persistencia/Habitaciones/HabitacionRepositorio.php` | `habitaciones/flujos.md` §2                              | Cubierto             |
| H-03 | Detalle de habitación (capacidades, medidas, vistas, camas)            | `app/Repository/Models/Habitaciones/DetalleHabitacion.php`, `HabitacionInfolist`                                                                              | `habitaciones/flujos.md` §1 y §3                         | Cubierto             |
| H-04 | Galería de imágenes por habitación                                     | `app/Filament/Shared/RelationManagers/ImagenesRelationManager.php`, `SincronizarGaleriaImagenesHabitacion.php`                                                | `anexos/imagenes.md`, `habitaciones/flujos.md` §4        | Cubierto             |
| H-05 | Vistas de habitación y compatibilidad legacy                           | `SincronizarVistasHabitacion.php`, columna `vistas_legacy` en `DetalleHabitacion`                                                                             | `habitaciones/flujos.md` §4                              | Cubierto             |
| H-06 | Clonación integral de habitación                                       | `app/Interactors/Habitaciones/ClonarHabitacion.php`, acción en `HabitacionTable` y `ViewHabitacion`                                                           | `habitaciones/flujos.md` §5                              | Ajustado             |
| H-07 | Asignación de packs de inventario a habitación/espacio/ubicación       | `app/Interactors/Habitaciones/AsignarPackAHabitacion.php`                                                                                                     | `habitaciones/flujos.md` §6                              | Cubierto             |
| H-08 | Precios, políticas, servicios, stocks e inventario fijo por habitación | `PreciosRelationManager`, `PoliticasRelationManager`, `ServiciosRelationManager`, `StocksRelationManager`, `InventarioFijoRelationManager`                    | `habitaciones/flujos.md` §1                              | Cubierto             |
| H-09 | Portal web agrupado por categoría                                      | `app/Interactors/Habitaciones/ObtenerHabitaciones.php`, `HabitacionCategoriaPresenter`, `pages/habitaciones/Habitaciones.tsx`                                 | `habitaciones/flujos.md` §7                              | Ajustado             |
| H-10 | Detalle público `/habitaciones/{slug}`                                 | `ObtenerHabitacionDetalle.php`, `pages/habitaciones/HabitacionDetalle.tsx`                                                                                    | `habitaciones/flujos.md` §8                              | Ajustado             |
| H-11 | Historial de estados de habitación                                     | `app/Repository/Observers/Habitaciones/HabitacionHistorialObserver.php`, `HabitacionHistorial`                                                                | `habitaciones/flujos.md` §9                              | Cubierto             |
| H-12 | Soft deletes y auditoría                                               | `Habitacion` (`SoftDeletes`, `Auditable`), `DetalleHabitacion`                                                                                                | `habitaciones/flujos.md` §1 y §10                        | Cubierto             |
| E-01 | Jerarquía multinivel de espacios                                       | `app/Repository/Models/Espacios/Espacio.php`, `EspacioResource`                                                                                               | `habitaciones/flujos.md` §11, `habitaciones/espacios.md` | Ajustado             |
| E-02 | Sub-espacios en Slide-Over con pestañas                                | `SubEspaciosRelationManager` (`$relationship = 'hijos'`)                                                                                                      | `habitaciones/flujos.md` §12, `habitaciones/espacios.md` | Cubierto             |
| E-03 | Código correlativo de sub-espacio                                      | `app/Interactors/Espacios/GenerarCodigoSubEspacio.php` (`{PREFIJO}-{NNNN}`)                                                                                   | `habitaciones/flujos.md` §13                             | Cubierto             |
| E-04 | Validación de jerarquía y ubicación                                    | `ValidarUbicacionEspacio`, `ValidarJerarquiaEspacio`, `ObtenerJerarquiaEspaciosQuery`                                                                         | `habitaciones/flujos.md` §14                             | Cubierto             |
| E-05 | Validación de capacidad de mesas por restaurante                       | `ValidarCapacidadMesas`, `ConsultarCapacidadMesas`                                                                                                            | `habitaciones/flujos.md` §14                             | Cubierto             |
| E-06 | Operatividad de mesa según mobiliario asignado                         | `app/BusinessLogic/Espacios/ValidarEspacioOperativoConActivo.php`, `AbrirPedidoMesa`                                                                          | `habitaciones/flujos.md` §15, `habitaciones/espacios.md` | Ajustado             |
| E-07 | Sincronización de activos fijos del espacio                            | `app/Interactors/Espacios/SincronizarActivosEspacio.php`                                                                                                      | `habitaciones/flujos.md` §16                             | Cubierto             |
| E-08 | Enums de estado y tipo de espacio                                      | `app/Enums/HabitacionesEspacios/EstadoEspacio.php`, `TipoEspacio.php`                                                                                         | `habitaciones/flujos.md` §17                             | Cubierto             |
| F-01 | Frontend de habitaciones (listado, detalle, reserva)                   | `resources/js/pages/habitaciones/`, `resources/js/modules/habitaciones/`                                                                                      | `habitaciones/flujos.md` §7 y §8                         | Ajustado             |
| F-02 | Frontend de espacios (mapa de mesas / TPV)                             | `resources/js/modules/restaurante/` (consumo desde TPV)                                                                                                       | `habitaciones/espacios.md`, `restaurante/flujos.md`      | Pendiente (enlazado) |

---

## 2. Activos Fijos

| #     | Capacidad                                           | Evidencia en código                                                                                                                                       | Documento destino            | Estado   |
| ----- | --------------------------------------------------- | --------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------- | -------- |
| A-01  | CRUD y ficha de activos                             | `app/Filament/Resources/Activos/Activo/` (`ActivoResource`, `ActivoForm` 5 tabs, `ActivoInfolist`, `ActivoTable`, Pages)                                  | `activos/flujos.md` §1       | Ajustado |
| A-02  | Registro manual con asignación inicial y stock      | `app/Interactors/Activos/Gestion/RegistrarActivoFijo.php`, `CreadorActivoConAsignacion`                                                                   | `activos/flujos.md` §1 y §3  | Cubierto |
| A-03  | Registro automático desde recepción de compra       | `ProcesadorIndividualizacionCompra`, `ProcesadorIndividualizacionActivos`, `AutocompletarActivoDesdeRecepcion`                                            | `activos/flujos.md` §2       | Cubierto |
| A-04  | Codificación patrimonial y prefijos                 | `GeneradorCodigoInventario`, `GeneradorPrefijo`, `PrefijoCodigo`, `PrefijoCodigoRepositorioInterface`                                                     | `activos/flujos.md` §2       | Cubierto |
| A-05  | Bandeja y proceso de individualización              | `RegistroIndividualizacionResource`, `IndividualizarActivos`, `ReglasIndividualizacion`, `RegistroIndividualizacion`                                      | `activos/flujos.md` §2       | Cubierto |
| A-06  | Asignación y reasignación (ubicación/colaborador)   | `AsignarActivo`, `ActivoAsignacion`, `EditActivo`, `TipoDestinoAsignacionActivo`                                                                          | `activos/flujos.md` §3       | Cubierto |
| A-06b | Repuestos y traslado masivo                         | `ActivoTable` acciones `marcar_repuestos` y `traslado_masivo`, `EstadoActivo::Repuesto`, `ObtenerAlmacen`                                                 | `activos/flujos.md` §3.1     | Cubierto |
| A-07  | Envío a mantenimiento (orden + asignación taller)   | `EnviarAMantenimiento`, `RegistrarMantenimientoAction`, `CrearAsignacionTallerAction`, `CerrarAsignacionActivaAction`                                     | `activos/flujos.md` §4       | Cubierto |
| A-08  | Completar mantenimiento y sincronizar estado        | `CompletarMantenimiento`, `SincronizarEstadoActivo`, `SincronizarEstadoActivoJob`                                                                         | `activos/flujos.md` §4 y §5  | Cubierto |
| A-09  | Planes de mantenimiento preventivo                  | `ActPlanMantenimientoResource`, `ActPlanMantenimiento`, `DetectarMantenimientosPreventivos`                                                               | `activos/flujos.md` §5       | Cubierto |
| A-10  | Notificaciones de mantenimiento                     | `NotificarMantenimientos`, `NotificadorActivos`, `MensajesActivos`, `DestinatariosActivos`, `UrlNotificador`, `NotificarMantenimientosJob`                | `activos/flujos.md` §6       | Cubierto |
| A-11  | Alertas y verificación de garantías                 | `VerificarGarantiasActivos`, `VerificarGarantiasJob`, `NotificadorActivos::garantiaProxima`                                                               | `activos/flujos.md` §7       | Cubierto |
| A-12  | Depreciación lineal en libros                       | `app/BusinessLogic/Activos/CalcularDepreciacionActivo.php`                                                                                                | `activos/flujos.md` §8       | Cubierto |
| A-13  | Bajas y desincorporación                            | `DarDeBajaActivo`, `RegistrarBajaAction`, `ActivoBajaResource`, `DecrementarStockActivoAction`, eventos `ActivoDadoDeBaja`/`ActivoBajaFallida`            | `activos/flujos.md` §9       | Ajustado |
| A-14  | Reportes PDF/Excel y etiquetas con código de barras | `routes/admin/activos.php`, `ReporteActivoController`, `GenerarReporteActivo`, `Actions/Activos/Reportes/*`, `GenerarEtiquetasCodigosBarrasActivosAction` | `activos/flujos.md` §10      | Cubierto |
| A-15  | Enums de estado, asignación, mantenimiento y baja   | `app/Enums/Activos/*`                                                                                                                                     | `activos/flujos.md` §11      | Cubierto |
| A-16  | Soft deletes y auditoría                            | `Activo` (`SoftDeletes`, `Auditable`), modelos de asignación/baja/mantenimiento                                                                           | `activos/flujos.md` §1 y §11 | Cubierto |
| A-17  | Jobs programados y schedules                        | `app/Jobs/Activos/*`, `routes/console.php` (06:00, 06:15, 06:40, 07:00)                                                                                   | `activos/flujos.md` §12      | Ajustado |
| A-18  | Frontend Inertia del dominio                        | — (no se identificaron páginas Inertia propias; la operación es 100% panel Filament)                                                                      | `activos/flujos.md` §13      | Cubierto |

---

## 3. Anexo transversal de imágenes y archivos

| #    | Capacidad                                 | Evidencia en código                                                                                                   | Documento destino                                    | Estado   |
| ---- | ----------------------------------------- | --------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------- | -------- |
| I-01 | Modelo polimórfico de imágenes            | `app/Repository/Models/Shared/Imagen.php` (`imagenable`, `SoftDeletes`, `Auditable`)                                  | `anexos/imagenes.md` §1                              | Cubierto |
| I-02 | Resolución de URL pública                 | `Imagen::getUrlCompletaAttribute` (`/images`, `/storage`, `Storage::disk('public')`)                                  | `anexos/imagenes.md` §1                              | Cubierto |
| I-03 | Gestor de galería reutilizable            | `app/Filament/Shared/RelationManagers/ImagenesRelationManager.php` (disk `public`, dir `galeria`, max 4096 KB, orden) | `anexos/imagenes.md` §2                              | Cubierto |
| I-04 | Sincronización de galería en habitaciones | `SincronizarGaleriaImagenesHabitacion`, `EditHabitacion::$galeriaEditada`, `CreateHabitacion`                         | `anexos/imagenes.md` §3, `habitaciones/flujos.md` §4 | Cubierto |
| I-05 | Imagen principal en listados              | `HabitacionTable` (`imagenes->sortBy('orden')->first()?->url_completa`)                                               | `anexos/imagenes.md` §4                              | Cubierto |

---

## 4. Cobertura de requerimientos (RF)

| Módulo                  | RF existentes  | Sub-items de cobertura añadidos                                                                                            | Estado   |
| ----------------------- | -------------- | -------------------------------------------------------------------------------------------------------------------------- | -------- |
| Habitaciones & Espacios | RF-17 … RF-28  | Galería, vistas legacy, historial, clone UI, packs, enums, validaciones de jerarquía/capacidad, portal paginado            | Ajustado |
| Activos Fijos           | RF-99 … RF-111 | Reportes PDF/Excel, etiquetas, bandeja de individualización, planes, notificaciones, eventos, soft deletes/auditoría, jobs | Ajustado |

No se renumeró ningún requerimiento. La cobertura faltante se agregó como sub-items `i)`, `ii)`, … o como viñetas dentro del RF correspondiente, preservando los rangos `RF-60..RF-71` y `RF-72..RF-154`.

---

## 5. Brechas y observaciones

- **Documentación previa superficial:** `habitaciones/flujos.md` (82 líneas) omitía galería, vistas, historial, packs y validaciones de espacios; `activos/flujos.md` (141 líneas) omitía reportes/PDF, planes, notificaciones, eventos y schedules. Ambos se reescribieron.
- **Espacios canónicos:** la fuente principal es `habitaciones/espacios.md`; `habitaciones/flujos.md` ahora resume el ciclo operativo y enlaza al anexo para no duplicar reglas.
- **Imágenes transversales:** la gestión de galería es compartida (`app/Filament/Shared/RelationManagers/ImagenesRelationManager.php`); se centraliza en `anexos/imagenes.md` para evitar repetirla por módulo.
- **Activos sin frontend Inertia:** la operación es exclusivamente Filament; no se identificaron páginas React del dominio.
- **Fuera del Bloque 1:** Tesorería, Cuentas, Ventas, Políticas, Home, Personas, Roles, Colaboradores, Auditoría, Auth, Solicitudes Portal/Públicas. Quedan para bloques posteriores.
