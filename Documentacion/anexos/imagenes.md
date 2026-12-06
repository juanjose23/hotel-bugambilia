# Anexo transversal: imágenes y archivos

> Documento compartido por los módulos que usan galería de imágenes (Habitaciones, Espacios, Promociones y otros).
> Fuente de verdad: `app/Repository/Models/Shared/Imagen.php` y `app/Filament/Shared/RelationManagers/ImagenesRelationManager.php`.

## 1. Modelo `Imagen`

- Ubicación: `app/Repository/Models/Shared/Imagen.php`.
- Tabla: `imagenes`.
- Traits: `Auditable` (OwenIt), `SoftDeletes`.
- Relación: `imagenable()` (`MorphTo`), lo que permite adjuntar imágenes a cualquier entidad.
- Casts: `orden` → `integer`.
- Campos relevantes: `url`, `orden`, `imagenable_type`, `imagenable_id`.

### Resolución de URL pública

`Imagen::getUrlCompletaAttribute` resuelve la ruta almacenada en este orden:

1. Si `url` está vacío, devuelve cadena vacía.
2. Si es URL absoluta válida (`FILTER_VALIDATE_URL`) o un `data:` URI, la devuelve tal cual.
3. Si empieza con `/images/` o `images/`, usa `asset()`.
4. Si empieza con `/storage/` o `storage/`, usa `asset()`.
5. En cualquier otro caso, usa `Storage::disk('public')->url($url)`.

Esto permite mezclar rutas sembradas del proyecto (`/images/...`), archivos subidos (`galeria/...`) y URLs externas sin romper el render.

---

## 2. Gestor de galería en Filament

- Ubicación: `app/Filament/Shared/RelationManagers/ImagenesRelationManager.php` (namespace `App\Filament\Shared\RelationManagers`).
- Relación: `$relationship = 'imagenes'`.
- Título: **Galería de Imágenes**.
- Uso: cualquier Resource puede incluirlo como relation manager para habilitar alta/edición/baja de imágenes.

### Formulario

| Campo   | Configuración                                                                                                      |
| ------- | ------------------------------------------------------------------------------------------------------------------ |
| `url`   | `FileUpload` con `image()`, disco `public`, visibilidad `public`, directorio `galeria`, requerido, `maxSize(4096)` |
| `orden` | `TextInput` numérico, por defecto `0`, requerido                                                                   |

### Tabla

- `ImageColumn` con vista previa resuelta por `url_completa` (alto 70, ancho 120).
- `TextColumn` de ruta/URL (límite 50, buscable).
- `TextColumn` de `orden` (ordenable).
- `TextColumn` de `created_at` (`d/m/Y H:i`).
- Orden por defecto: `orden` ascendente.
- Acciones: `CreateAction` "Agregar Imagen", `EditAction` y `DeleteAction` por registro.

---

## 3. Sincronización en habitaciones

- En creación, `CreateHabitacion::afterCreate` llama a `SincronizarGaleriaImagenesHabitacion`, que persiste las imágenes en transacción vía `HabitacionRepositorio::sincronizarImagenes`.
- En edición, `EditHabitacion` usa el flag `galeriaEditada` (`#[Locked]`); `afterSave` solo sincroniza imágenes si el flag es verdadero. Las vistas se sincronizan siempre.
- Esto evita que guardar otros datos borre o reordene imágenes no modificadas.

---

## 4. Imagen principal en listados

`HabitacionTable` calcula la imagen principal con:

```php
$record->imagenes->sortBy('orden')->first()?->url_completa
```

Es decir, la imagen con menor `orden` (y la primera cargada en caso de empate) se usa como miniatura del listado. El mismo criterio puede reutilizarse en otros recursos que incluyan `ImagenesRelationManager`.

---

## 5. Convenciones para nuevos módulos

- Usar siempre `ImagenesRelationManager` en lugar de crear gestores ad hoc.
- Nombrar la relación `imagenes()` con `morphMany(Imagen::class, 'imagenable')` en el modelo dueño.
- Persistir la ruta relativa en `url`; dejar que `url_completa` resuelva el acceso público.
- Respetar `orden` para controlar la imagen principal y el orden de la galería.
- No almacenar binarios en la base de datos: el archivo vive en `storage/app/public/galeria`.
