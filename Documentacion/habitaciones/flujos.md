# Documentación de Flujos de Procesos: Módulo Habitaciones y Espacios

> Actualización operativa 2026-12-02: [Habitaciones y espacios](operacion.md). Las fichas enlazadas complementan este detalle técnico; documentado no equivale a funcionalmente validado.

> Fuente de verdad: código actual (`app/` y `resources/js/`). Este documento reemplaza la versión previa de 82 líneas y amplía la cobertura de galería, vistas, historial, packs, espacios y validaciones.
> Para el detalle de jerarquías, tipos de espacio y reglas de mesas, ver el anexo [`espacios.md`](espacios.md). Para imágenes, ver [`../anexos/imagenes.md`](../anexos/imagenes.md).

## Índice

1. Gestión administrativa de habitaciones
2. Código y slug
3. Detalle, vistas y atributos físicos
4. Galería de imágenes
5. Clonación de habitación
6. Asignación de packs de inventario
7. Portal web: listado agrupado por categoría
8. Portal web: detalle de habitación
9. Historial y auditoría
10. Eliminación lógica y papelera
11. Estructura jerárquica de espacios
12. Sub-espacios (Slide-Over)
13. Código correlativo de sub-espacios
14. Validaciones de espacios
15. Operatividad de mesas según mobiliario
16. Sincronización de activos en espacios
17. Enums y estados
18. Arquitectura del módulo

---

## 1. Gestión administrativa de habitaciones

- **Descripción de la Pantalla / Vista:** `HabitacionResource` en `habitaciones/habitaciones` (grupo `Habitaciones & Espacios`, icono `HomeModern`). Listado con imagen principal, código, número, nombre, categoría, estado, precio y ubicación. Formulario administrativo con datos base, detalle físico, precios, políticas, servicios, stocks, inventario fijo e imágenes.
- **Disparador (Trigger):** Navegación a `Habitaciones > Habitaciones` en el panel Filament, o `CreateAction` "Registrar Habitación" en el listado.
- **Flujo Paso a Paso:**
    1. El administrador accede al listado. `HabitacionTable` usa `modifyQueryUsing` para precargar `detalle`, `categoria`, `ubicacion` e `imagenes`, y muestra la columna `imagen_principal` tomada de `imagenes->sortBy('orden')->first()?->url_completa`.
    2. Al crear, `CreateHabitacion` (`$hasDatabaseTransactions = true`) usa `HabitacionForm`, que inyecta `GenerarCodigoHabitacion` y `GenerarSlugHabitacion`; el campo `numero` es numérico con `minValue(1)` y se valida su unicidad.
    3. En `afterCreate`, el sistema sincroniza las vistas (`SincronizarVistasHabitacion`) y la galería de imágenes (`SincronizarGaleriaImagenesHabitacion`).
    4. Al editar, `EditHabitacion` marca `galeriaEditada` con `#[Locked]`; en `afterSave` sincroniza las vistas siempre y las imágenes solo cuando la galería fue modificada.
    5. Las relaciones administrativas se gestionan con `PreciosRelationManager` (morphMany), `PoliticasRelationManager` (attach/detach), `ServiciosRelationManager`, `StocksRelationManager`, `InventarioFijoRelationManager` e `ImagenesRelationManager`.
    6. `ViewHabitacion` precarga las relaciones y expone en el encabezado las acciones **Clonar** y **Asignar pack**, apoyándose en `ClonarHabitacion`, `ObtenerOpcionesColaborador` y `AsignarPackAHabitacion`.
    7. Todo el dominio usa `Habitacion` (`SoftDeletes`, `Auditable`) y `DetalleHabitacion` (casts de capacidades, medidas `decimal:2`, vistas legacy ocultas).

---

## 2. Código y slug

- **Descripción de la Pantalla / Vista:** Campos autogenerados de identificación de la habitación.
- **Disparador (Trigger):** Alta de habitación y clonación.
- **Flujo Paso a Paso:**
    1. `GenerarCodigoHabitacion` delega en `HabitacionRepositorio::generarCodigo()` el correlativo alfanumérico `HAB-XXXX`.
    2. `GenerarSlugHabitacion` construye el slug con `Str::slug` y resuelve colisiones agregando un sufijo numérico, consultando `HabitacionRepositorio::existePorSlug`.
    3. Antes de persistir, `HabitacionRepositorio` valida duplicados con `existePorNumero` y `existePorSlug`.
    4. El slug es la clave pública del portal (`/habitaciones/{slug}`) y el código se usa en reservas, comandas y housekeeping.

---

## 3. Detalle, vistas y atributos físicos

- **Descripción de la Pantalla / Vista:** `HabitacionInfolist` presenta capacidades (adultos/niños), medidas, camas, vistas y demás atributos del `DetalleHabitacion`.
- **Disparador (Trigger):** Vista de detalle administrativa o registro público.
- **Flujo Paso a Paso:**
    1. `DetalleHabitacion` almacena capacidades y `medidas` con cast `decimal:2`.
    2. Las vistas se persisten en el campo actual y se conserva `vistas_legacy` (array) oculto para compatibilidad con datos previos.
    3. `SincronizarVistasHabitacion` sincroniza las vistas seleccionadas en transacción vía `VistasHabitacionRepositorio`; se ejecuta siempre en creación y edición.
    4. El presenter `HabitacionCategoriaPresenter` calcula capacidades combinadas (adultos + niños) para el portal.

---

## 4. Galería de imágenes

- **Descripción de la Pantalla / Vista:** `ImagenesRelationManager` compartido (`$relationship = 'imagenes'`), disco `public`, directorio `galeria`, tamaño máximo 4096 KB y campo `orden`.
- **Disparador (Trigger):** Creación/edición de habitación, espacio o cualquier entidad con galería.
- **Flujo Paso a Paso:**
    1. El administrador sube imágenes desde el relation manager; cada registro es un `Imagen` polimórfico (`imagenable`).
    2. En creación, `CreateHabitacion::afterCreate` llama a `SincronizarGaleriaImagenesHabitacion`, que sincroniza en transacción vía `HabitacionRepositorio::sincronizarImagenes`.
    3. En edición, solo se sincroniza si `galeriaEditada` es verdadero; así se evita borrar imágenes no tocadas.
    4. La URL pública se resuelve con `Imagen::getUrlCompletaAttribute`, que soporta rutas absolutas, `/images`, `/storage` o `Storage::disk('public')->url`.
    5. El listado usa la imagen de menor `orden` como imagen principal.
    6. Detalle completo del componente en [`../anexos/imagenes.md`](../anexos/imagenes.md).

---

## 5. Clonación de habitación

- **Descripción de la Pantalla / Vista:** Acción "Clonar" disponible en el listado (`HabitacionTable`) y en la vista (`ViewHabitacion`). El formulario solo solicita el nuevo número (obligatorio, `minValue(1)`, único) y un nombre opcional.
- **Disparador (Trigger):** Click en **Clonar** sobre una habitación existente.
- **Flujo Paso a Paso:**
    1. El sistema valida el nuevo número con la regla `unique` del formulario y, de nuevo, en `ClonarHabitacion::ejecutar` (lanza `InvalidArgumentException` si es menor a 0 o ya existe, consultando `HabitacionRepositorio::existePorNumero` con `withTrashed`).
    2. `ClonarHabitacion` abre una transacción y delega en `HabitacionRepositorio::clonar`.
    3. El repositorio deriva el nombre (si no se indicó, reemplaza el primer número del nombre origen por el nuevo), el slug con `Str::slug($nombre)` y el código con `HAB-{numero}` con relleno a 4 dígitos. **No** invoca `GenerarCodigoHabitacion` ni `GenerarSlugHabitacion` en este flujo.
    4. Replica `DetalleHabitacion` (excluyendo `vistas_legacy`), vistas, `ServicioAsignaciones`, precios y políticas (sync). Los stocks se copian con `cantidad_ideal` preservada y `cantidad_actual = 0`.
    5. **No** se clonan imágenes ni reservas, consumos o históricos.
    6. La habitación resultante se crea en estado **Mantenimiento**; la notificación recuerda asignar activos fijos y surtir el stock.
    7. Se muestra una notificación con el código de la nueva habitación; desde la vista se redirige a su ficha.

---

## 6. Asignación de packs de inventario

- **Descripción de la Pantalla / Vista:** Acción **Asignar pack** en la vista de habitación.
- **Disparador (Trigger):** Click en **Asignar pack** desde `ViewHabitacion`.
- **Flujo Paso a Paso:**
    1. El sistema obtiene las opciones de colaborador (`ObtenerOpcionesColaborador`) y las opciones de pack.
    2. `AsignarPackAHabitacion` soporta destinos `habitacion`, `espacio` y `ubicacion`.
    3. El interactor consume stock con `ConsumirStock` y usa `PackRepositorio` para resolver los componentes del pack.
    4. La asignación deja trazabilidad en el inventario fijo del destino.

---

## 7. Portal web: listado agrupado por categoría

- **Descripción de la Pantalla / Vista:** Página `/habitaciones` con hero y grid de tarjetas agrupadas por categoría. Cada tarjeta muestra imagen, badge de disponibilidad, capacidad, precio desde y total de habitaciones del tipo.
- **Disparador (Trigger):** Navegación desde el header o el Home.
- **Flujo Paso a Paso:**
    1. El usuario navega a `/habitaciones`.
    2. `ObtenerHabitaciones::ejecutar()` consulta habitaciones activas mediante `ObtenerHabitacionesWebQuery` y agrupa con `HabitacionCategoriaPresenter`.
    3. Por grupo calcula `precio_desde`, `disponibles`, `total`, `capacidad` (rango), `ids[]` e `imagen` (primera disponible).
    4. El sistema pagina los grupos con `perPage = 6`.
    5. El badge usa color semántico: verde para varias disponibles, ámbar para "Última disponible", rojo para "Agotado".
    6. "Ver disponibilidad" redirige al detalle de la primera habitación del grupo.
    7. Frontend: `resources/js/pages/habitaciones/Habitaciones.tsx` y `modules/habitaciones/components/HabitacionReservaCard.tsx`.

---

## 8. Portal web: detalle de habitación

- **Descripción de la Pantalla / Vista:** Página `/habitaciones/{slug}` con galería, información física, servicios, políticas, equipamiento y habitaciones similares.
- **Disparador (Trigger):** Click en una tarjeta o URL directa.
- **Flujo Paso a Paso:**
    1. El usuario accede a `/habitaciones/{slug}`.
    2. `ObtenerHabitacionDetalle::ejecutar($slug)` resuelve la habitación por slug o código y responde 404 si no existe.
    3. Precarga relaciones, normaliza imágenes, calcula capacidades (adultos + niños), resuelve servicios incluidos (con fallback), políticas (con fallback de tres por defecto) y equipamiento desde `inventarioFijo`.
    4. Calcula los días agotados y consulta habitaciones similares (misma categoría, top 3, excluyendo la actual).
    5. `ObtenerHabitacionReserva` combina el detalle con opciones de reserva y un horizonte de 18 meses de días agotados.
    6. Renderiza `resources/js/pages/habitaciones/HabitacionDetalle.tsx` con `room` y `similarRooms`.

---

## 9. Historial y auditoría

- **Descripción de la Pantalla / Vista:** Registro histórico de cambios de la habitación.
- **Disparador (Trigger):** Cambios de estado y actualizaciones sobre `Habitacion`.
- **Flujo Paso a Paso:**
    1. `HabitacionHistorialObserver` registra las transiciones de estado y mantiene el slug consistente.
    2. `HabitacionHistorial` (tabla `habitacion_historial`) conserva la trazabilidad.
    3. El modelo `Habitacion` usa el trait `Auditable` de OwenIt para auditoría de cambios.

---

## 10. Eliminación lógica y papelera

- **Descripción de la Pantalla / Vista:** El listado incluye habitaciones eliminadas mediante filtro de papelera.
- **Disparador (Trigger):** Acción de eliminación en Filament.
- **Flujo Paso a Paso:**
    1. `Habitacion` usa `SoftDeletes`; los registros se conservan con `deleted_at`.
    2. El listado puede incluir eliminados con el filtro de papelera y permite restaurarlos.
    3. Las relaciones (detalle, imágenes) se mantienen para no perder trazabilidad.

---

## 11. Estructura jerárquica de espacios

- **Descripción de la Pantalla / Vista:** `EspacioResource` en `habitaciones/espacios` (icono `Home`). Modela el árbol físico del hotel: contenedor → zona → punto de servicio/mesa.
- **Disparador (Trigger):** Navegación a `Habitaciones & Espacios > Espacios`.
- **Flujo Paso a Paso:**
    1. `EspacioTable` filtra los nodos raíz con `whereNull('padre_id')` y precarga `padre`, `ubicacion` e `imagenes`.
    2. `Espacio` define `padre` (`BelongsTo`), `hijos` (`HasMany`) e `inventarioFijo` (`MorphMany` sobre `ActivoAsignacion` con `fecha_fin IS NULL`).
    3. `EspacioForm` captura nombre, tipo, capacidad, orden, estado y configuración específica (por ejemplo, bodegas de cocina/bar y tipo de servicio).
    4. La jerarquía puede ser multinivel; cada nodo hereda la ubicación del padre cuando no se especifica.
    5. Detalle completo y tipos en [`espacios.md`](espacios.md).

---

## 12. Sub-espacios (Slide-Over)

- **Descripción de la Pantalla / Vista:** `SubEspaciosRelationManager` con `$relationship = 'hijos'`. Usa un panel deslizable (`slideOver()`, ancho `2xl`) con pestañas: Datos Principales, Mobiliario/Activos, Configuración del Tipo y Descripción.
- **Disparador (Trigger):** Alta/edición de un sub-espacio desde el espacio padre.
- **Flujo Paso a Paso:**
    1. El administrador abre el panel lateral y completa los datos del sub-espacio (nombre, tipo, código opcional, capacidad, orden, estado, toggles web/reservas).
    2. En **Mobiliario/Activos**, el selector múltiple filtra activos en estado `Activo` disponibles o ya vinculados al espacio.
    3. En **Configuración del Tipo**, se muestran opciones condicionales (forma de mesa, características de terrazas/salones).
    4. Al guardar, se invoca `SincronizarActivosEspacio::ejecutar()` (ver §16).
    5. La tabla muestra contadores de hijos y mobiliario, con alerta roja "Sin Mobiliario Asignado" cuando aplica, y un botón para administrar mesas hijas en una nueva pestaña.

---

## 13. Código correlativo de sub-espacios

- **Descripción de la Pantalla / Vista:** Campo de código autogenerado en el panel de sub-espacios.
- **Disparador (Trigger):** Alta de sub-espacio.
- **Flujo Paso a Paso:**
    1. `GenerarCodigoSubEspacio` toma el prefijo del tipo (por ejemplo `MESA`, `TERR`, `SALN`).
    2. Genera el formato `{PREFIJO}-{NNNN}` (por ejemplo `MESA-0012`).
    3. Consulta con `withTrashed()` y `lockForUpdate` para evitar colisiones concurrentes.
    4. El código identifica el centro de consumo en TPV y reservas.

---

## 14. Validaciones de espacios

- **Descripción de la Pantalla / Vista:** Validaciones ejecutadas en creación y edición de espacios.
- **Disparador (Trigger):** `CreateEspacio::beforeCreate` y `EditEspacio::beforeSave`.
- **Flujo Paso a Paso:**
    1. `ValidarUbicacionEspacio` delega en `ValidarJerarquiaEspacio` usando `ObtenerJerarquiaEspaciosQuery`, rechazando ciclos o padres inexistentes.
    2. `CreateEspacio` valida además `ValidarCapacidadMesas` cuando el tipo es `MESA` y el padre es `RESTAURANTE`.
    3. `ValidarCapacidadMesas` consulta `ConsultarCapacidadMesas` y lanza `InvalidArgumentException`/`OverflowException` si se excede `meta_datos.capacidad_mesas` del restaurante.
    4. `ConsultarCapacidadMesas` devuelve `capacidad_configurada`, `mesas_activas`, `mesas_disponibles` y `puede_agregar`, contando recursivamente mesas hijas y nietas.
    5. Las transacciones con comandas o consumos impiden cambiar el tipo de espacio y su identificador primario.

---

## 15. Operatividad de mesas según mobiliario

- **Descripción de la Pantalla / Vista:** Regla que bloquea la operación de una mesa sin activos físicos asignados.
- **Disparador (Trigger):** Apertura de comanda o selección de mesa en TPV.
- **Flujo Paso a Paso:**
    1. `ValidarEspacioOperativoConActivo::validar($mesa)` verifica que la mesa (`tipo === MESA`) tenga al menos un activo en `inventarioFijo` con asignación vigente.
    2. **Condición A:** con mobiliario asignado, la mesa se habilita y permite abrir comandas.
    3. **Condición B:** sin mobiliario o con asignación finalizada, la mesa se marca "Sin Mobiliario", se bloquea la comanda y no puede seleccionarse en el TPV.
    4. `AbrirPedidoMesa` ejecuta la validación en backend antes de crear el pedido.
    5. Detalle de UI y reglas en [`espacios.md`](espacios.md).

---

## 16. Sincronización de activos en espacios

- **Descripción de la Pantalla / Vista:** Sincronización de mobiliario al guardar un sub-espacio.
- **Disparador (Trigger):** Guardado del formulario de sub-espacios.
- **Flujo Paso a Paso:**
    1. `SincronizarActivosEspacio::ejecutar()` compara los activos actuales con los seleccionados.
    2. Activos nuevos: se asignan con `AsignarActivo`.
    3. Activos desmarcados: se cierra su asignación previa (`fecha_fin = now()`, estado `Cerrada`).
    4. Toda la sincronización ocurre en una transacción de base de datos.

---

## 17. Enums y estados

| Enum            | Tipo   | Valores                                                                                                 |
| --------------- | ------ | ------------------------------------------------------------------------------------------------------- |
| `EstadoEspacio` | int    | `Inactivo=0`, `Disponible=1`, `Mantenimiento=2`, `Limpieza=3`, `Reservado=4`, `Ocupado=5`, `Sucio=6`    |
| `TipoEspacio`   | string | `RESTAURANTE`, `AMBIENTE`, `TERRAZA`, `BAR`, `MESA`, `SALON`, `GYM`, `SPA`, `PISCINA`, `CANCHA`, `OTRO` |

`EstadoEspacio` expone alias (`Inactiva`, `Activa`, `EN_LIMPIEZA`, `Reserva`, `Ocupada`, `SUCIA`, `DISPONIBLE`) usados por el TPV y housekeeping.

---

## 18. Arquitectura del módulo

```text
app/
├── Filament/Resources/Habitaciones/
│   ├── HabitacionResource/
│   │   ├── HabitacionResource.php
│   │   ├── Schemas/HabitacionForm.php
│   │   ├── Schemas/HabitacionInfolist.php
│   │   ├── Tables/HabitacionTable.php
│   │   └── Pages/{Create,Edit,List,View}Habitacion*.php
│   └── EspacioResource/
│       ├── EspacioResource.php
│       ├── Schemas/EspacioForm.php
│       ├── Tables/EspacioTable.php
│       ├── Pages/{Create,Edit}Espacio*.php
│       └── RelationManagers/SubEspaciosRelationManager.php
├── Filament/Shared/RelationManagers/ImagenesRelationManager.php
├── Interactors/Habitaciones/
│   ├── ObtenerHabitaciones.php
│   ├── ObtenerHabitacionDetalle.php
│   ├── ObtenerHabitacionReserva.php
│   ├── ClonarHabitacion.php
│   ├── AsignarPackAHabitacion.php
│   ├── GenerarCodigoHabitacion.php
│   ├── GenerarSlugHabitacion.php
│   ├── SincronizarGaleriaImagenesHabitacion.php
│   └── SincronizarVistasHabitacion.php
├── Interactors/Espacios/
│   ├── GenerarCodigoSubEspacio.php
│   ├── SincronizarActivosEspacio.php
│   ├── ValidarCapacidadMesas.php
│   └── ValidarUbicacionEspacio.php
├── BusinessLogic/Espacios/
│   ├── ValidarEspacioOperativoConActivo.php
│   └── ValidarJerarquiaEspacio.php
├── Repository/
│   ├── Models/Habitaciones/{Habitacion,DetalleHabitacion,HabitacionHistorial}.php
│   ├── Models/Espacios/Espacio.php
│   ├── Models/Shared/Imagen.php
│   ├── Persistencia/Habitaciones/HabitacionRepositorio.php
│   ├── Queries/Espacios/{ObtenerJerarquiaEspaciosQuery,ConsultarCapacidadMesas}.php
│   └── Observers/Habitaciones/HabitacionHistorialObserver.php
├── Presenters/Habitaciones/HabitacionCategoriaPresenter.php
├── Enums/HabitacionesEspacios/{EstadoEspacio,TipoEspacio}.php
└── resources/js/
    ├── pages/habitaciones/{Habitaciones,HabitacionDetalle}.tsx
    └── modules/habitaciones/components/{HabitacionReservaCard,HabitacionDetalleInfo}.tsx
```
