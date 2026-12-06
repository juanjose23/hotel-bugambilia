# Requerimientos del Sistema: Habitaciones, Espacios y Mobiliario Físico

### 3. Requerimientos del Sistema

#### 3.1. Requerimientos Funcionales (RF)

##### Requerimientos del Módulo de Gestión de Habitaciones (Admin)

- **RF-17:** El software listará las habitaciones del hotel con soporte para papelera de reciclaje (soft deletes), mostrando en pantalla miniatura de imagen, código único, número de habitación, nombre descriptivo, categoría, estado operativo actual, tarifa y ubicación física (edificio/nivel).
    - i) El listado precargará las relaciones `detalle`, `categoria`, `ubicacion` e `imagenes`, y usará la imagen de menor `orden` como miniatura.
- **RF-18:** El S.I. permitirá registrar y actualizar habitaciones, solicitando código, número de habitación, categoría de catálogo (`CATEGORIA_HABITACION`), ubicación física, detalle de capacidades (adultos, niños), dimensiones en metros cuadrados, tipo de vistas, camas e inventario de amenidades, verificando la unicidad del número de habitación dentro de la misma ubicación.
    - i) El sistema generará automáticamente el código (`GenerarCodigoHabitacion`) y el slug (`GenerarSlugHabitacion`) al crear, validando que el número sea mayor a cero y no exista.
    - ii) El detalle físico (`DetalleHabitacion`) almacenará capacidades, medidas `decimal:2`, camas y vistas, conservando `vistas_legacy` para compatibilidad.
    - iii) La galería usará `ImagenesRelationManager` (disco `public`, directorio `galeria`, máximo 4096 KB, orden) y persistirá `Imagen` polimórfico resuelto con `Imagen::getUrlCompletaAttribute`.
- **RF-19:** Se asignará un código único alfanumérico (ej. `HAB-XXXX`) y un slug amigable con el cual se vincularán las reservas, comandas de restaurante, registros de housekeeping y el portal web.
    - i) El slug se normalizará con `Str::slug` y resolverá colisiones con sufijo numérico; será la clave pública en `/habitaciones/{slug}`.
- _Excepción/Regla:_ Se podrán modificar las características físicas y descripciones de la habitación a excepción del código de habitación y los históricos de ocupación y facturación previos.

##### Requerimientos de la Clonación Rápida de Habitaciones

- **RF-20:** El software permitirá la clonación integral de una habitación existente, mostrando en pantalla un diálogo de confirmación con los datos base a replicar.
- **RF-21:** El S.I. permitirá duplicar una habitación seleccionada, solicitando el nuevo número identificador y verificando que dicho número no se encuentre asignado a otra habitación activa.
- **RF-22:** El sistema duplicará la habitación seleccionada derivando el código (`HAB-{numero}` con relleno a 4 dígitos) y el slug (`Str::slug` del nombre) con los cuales el repositorio de `ClonarHabitacion` creará en una única transacción de base de datos la copia de `DetalleHabitacion`, vistas, `ServicioAsignaciones`, precios, políticas y stocks (con `cantidad_ideal` preservada y `cantidad_actual = 0`).
    - i) La acción estará disponible tanto en el listado (`HabitacionTable`) como en la ficha (`ViewHabitacion`), solicitando el nuevo número y validando su unicidad antes de ejecutar.
    - ii) No se clonarán imágenes, reservas, consumos ni históricos de la habitación origen.
- _Excepción/Regla:_ La habitación resultante se creará por defecto en estado "Mantenimiento" para exigir la asignación de activos fijos y el surtido de stock antes de operar.

##### Requerimientos del Módulo de Espacios, Sub-espacios y Jerarquías Físicas

- **RF-23:** El software modelará la estructura arquitectónica del hotel en forma de árbol jerárquico multinivel (Hotel → Espacio Contenedor → Áreas/Zonas → Puntos de Servicio/Mesas), mostrando en pantalla el tipo de espacio (`RESTAURANTE`, `AMBIENTE`, `TERRAZA`, `BAR`, `MESA`, `SALON`, `GYM`, `SPA`, `PISCINA`, `CANCHA`), nivel de anidación, capacidad de personas, estado y total de elementos subordinados.
    - i) La jerarquía se validará con `ValidarJerarquiaEspacio` para impedir ciclos y padres inexistentes.
    - ii) Los tipos se expondrán mediante el enum `TipoEspacio`, que además incluye `OTRO`.
- **RF-24:** El S.I. permitirá crear y configurar sub-espacios mediante paneles laterales deslizables (_Slide-Over_), solicitando nombre, tipo de espacio, capacidad máxima de comensales, orden visual, estado y mobiliario/activos fijos asociados, verificando que no se supere la capacidad máxima de mesas configurada en el restaurante padre.
    - i) El panel incluirá las pestañas Datos Principales, Mobiliario/Activos, Configuración del Tipo y Descripción.
    - ii) Al guardar se ejecutará `SincronizarActivosEspacio` para asignar altas y cerrar bajas de mobiliario.
- **RF-25:** Se asignará un código correlativo único (ej. `MESA-0001`, `TERR-0001`, `SALN-0001`) con el cual se identificarán los centros de consumo en el punto de venta y reservas.
    - i) El código se generará con `GenerarCodigoSubEspacio` en formato `{PREFIJO}-{NNNN}`, con `withTrashed()` y bloqueo para evitar colisiones concurrentes.
- _Excepción/Regla:_ Se podrán reubicar o renombrar los sub-espacios a excepción de su tipo de espacio y su identificador numérico primario una vez que hayan registrado transacciones de comandas o consumos.

##### Requerimientos de la Regla de Operatividad de Mesas basada en Mobiliario Físico

- **RF-26:** Proceso de Validación Operativa de Mesa para Apertura de Comanda:
    1. Verificación de la vinculación de activos fijos activos en la mesa (`ValidarEspacioOperativoConActivo`):
        - i) Condición A (Mesa con al menos un activo fijo asignado con asignación activa en `inventarioFijo`): El sistema habilitará la mesa en el mapa interactivo con badge de disponible y permitirá abrir comandas y registrar pedidos.
        - ii) Condición B (Mesa sin activo fijo asignado o con asignación finalizada): El sistema marcará la mesa con badge rojo "Sin Mobiliario", bloqueará la apertura de comandas e impedirá su selección en el TPV hasta que se asigne formalmente el mobiliario desde el inventario de activos.
        - iii) La validación se ejecutará en backend dentro de `AbrirPedidoMesa`, además de la señal visual en el mapa.

##### Requerimientos del Portal Web de Habitaciones

- **RF-27:** El software presentará las habitaciones públicas agrupadas por categoría en el portal web (`/habitaciones`), mostrando en pantalla tarjetas interactivas con badge de disponibilidad semántico ("3 de 5 disponibles" en verde, "Última disponible" en ámbar, "Agotado" en rojo), capacidad de huéspedes, precio mínimo desde y acceso al detalle.
    - i) La agrupación y los cálculos se resolverán con `HabitacionCategoriaPresenter` sobre `ObtenerHabitacionesWebQuery`, paginando 6 grupos por página.
    - ii) Las tarjetas se implementarán en `HabitacionReservaCard`.
- **RF-28:** El S.I. permitirá consultar el detalle completo de la habitación (`/habitaciones/{slug}`), solicitando el slug público y verificando que la habitación cuente con estado activo y precios vigentes en el sistema, cargando la galería fotográfica, amenidades, políticas de cancelación y habitaciones similares recomendadas.
    - i) El detalle resolverá la habitación por slug o código y responderá 404 si no existe.
    - ii) La galería se cargará desde `Imagen` (`url_completa`), con fallback de servicios, políticas y equipamiento cuando falten datos.
    - iii) Se calculará un horizonte de 18 meses de días agotados para el flujo de reserva (`ObtenerHabitacionReserva`).
    - iv) Los cambios de estado y la trazabilidad se registrarán vía `HabitacionHistorialObserver` y el trait `Auditable`.
