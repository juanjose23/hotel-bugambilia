# Requerimientos del sistema — Hotel Bugambilias

Esta carpeta es la fuente normativa de los **Requerimientos Funcionales (RF)** y **Requerimientos No Funcionales (RNF)** del sistema. Define qué debe hacer el software y bajo qué restricciones; no sustituye la documentación operativa ni la evidencia de pruebas.

## Estructura esperada de la carpeta

```text
Documentacion/requerimientos/
├── README.md                          # Este índice (reglas y catálogo)
├── PLANTILLA_REQUERIMIENTOS.md        # Formato obligatorio para RF/RNF nuevos
├── 01_<modulo>.md                     # Requerimientos funcionales por módulo
├── ...
├── 14_requerimientos_no_funcionales.md
└── 15_pruebas_k6_rendimiento.md       # Requerimientos de rendimiento/pruebas (si aplica)
```

### Reglas de organización

- **Un archivo por módulo/proceso**, nombrado con prefijo numérico de dos dígitos y slug en snake_case: `NN_<modulo>.md` (ej. `07_inventario_almacenes.md`).
- **Numeración correlativa** (`01`, `02`, …). Al agregar un módulo nuevo, usar el siguiente número disponible y registrarlo en la tabla de este README.
- **IDs únicos y trazables**: cada requerimiento tiene un identificador estable (`RF-XX` / `RNF-XX`) que no se reutiliza ni se renumera. Los rangos por archivo se documentan en la tabla índice.
- **Sin archivos huérfanos**: todo archivo de requerimientos debe estar listado en la tabla índice de este README.
- **Plantilla obligatoria**: los RF/RNF nuevos deben seguir `PLANTILLA_REQUERIMIENTOS.md`.
- **Trazabilidad**: cuando un requerimiento tenga implementación/pruebas, enlazar la evidencia en `../auditoria/trazabilidad-requerimientos.md`; la existencia de código o ficha no acredita cumplimiento por sí sola.
- **Idioma y redacción**: español, verbos en futuro/presente (“El S.I. permitirá…”, “El sistema validará…”), criterios verificables (campos, validaciones, resultados en pantalla).

## Formato estándar (resumen)

Usar siempre la plantilla completa en [PLANTILLA_REQUERIMIENTOS.md](PLANTILLA_REQUERIMIENTOS.md). Resumen:

```markdown
##### Requerimientos de [Módulo / Proceso]

- **RF-XX:** El S.I. permitirá [función], solicitando [campos obligatorios] y verificando [criterio].
- **RF-YY:** Se asignará [código/ID] con el cual se [control/regla de negocio].
- _Excepción/Regla:_ Se podrán modificar los datos a excepción de [campos inmutables].

##### Requerimientos de [Proceso condicional / transaccional]

- **RF-ZZ:** [Nombre del proceso]:
  1) [Paso de verificación]
  - i) [Condición A]: el sistema ejecutará [acción A].
  - ii) [Condición B]: el sistema aplicará [acción B / reversión].
```

Para RNF, indicar categoría (desempeño, seguridad, disponibilidad, integridad, calidad) y criterio medible.

## Catálogo índice

| # | Archivo | Módulo / Proceso | Rango | Tipo |
| :-: | :-- | :-- | :-- | :-- |
| - | [PLANTILLA_REQUERIMIENTOS.md](PLANTILLA_REQUERIMIENTOS.md) | Formato estándar y guía de redacción | - | Plantilla |
| 01 | [01_catalogos_configuracion.md](01_catalogos_configuracion.md) | Tipos de catálogo, entradas, monedas y tasas de cambio | `RF-01` a `RF-07` | Funcional |
| 02 | [02_servicios.md](02_servicios.md) | Servicios del hotel, tarifas, galería y portal web | `RF-08` a `RF-16` | Funcional |
| 03 | [03_habitaciones_espacios.md](03_habitaciones_espacios.md) | Habitaciones, clonación, espacios jerárquicos y mobiliario | `RF-17` a `RF-28` | Funcional |
| 04 | [04_reservas_estancias.md](04_reservas_estancias.md) | Reservas públicas, bloqueo de días, Stripe, check-in/out | `RF-29` a `RF-41` | Funcional |
| 05 | [05_restaurante_pos.md](05_restaurante_pos.md) | Platos, recetas, KDS, consumo FEFO, mesas y POS | `RF-42` a `RF-59` | Funcional |
| 06 | [06_facturacion_caja.md](06_facturacion_caja.md) | Series DGI, folios, emisión fiscal, anulaciones, caja | `RF-60` a `RF-71` | Funcional |
| 07 | [07_inventario_almacenes.md](07_inventario_almacenes.md) | Productos, SKU, lotes FEFO, traslados, inventario físico, kits | `RF-72` a `RF-86` | Funcional |
| 08 | [08_compras_proveedores.md](08_compras_proveedores.md) | Solicitudes, cotizaciones, scoring, OC y recepciones | `RF-87` a `RF-98` | Funcional |
| 09 | [09_activos_fijos.md](09_activos_fijos.md) | Registro patrimonial, individualización, mantenimiento, bajas | `RF-99` a `RF-111` | Funcional |
| 10 | [10_limpieza_housekeeping.md](10_limpieza_housekeeping.md) | Turnos, planificación, materialización, consumos, recordatorios | `RF-112` a `RF-122` | Funcional |
| 11 | [11_promociones_paquetes.md](11_promociones_paquetes.md) | Promociones, combos polimórficos, descuentos y ofertas web | `RF-123` a `RF-130` | Funcional |
| 12 | [12_clientes_usuarios_seguridad.md](12_clientes_usuarios_seguridad.md) | Registro natural/jurídico, conflictos, roles y seguridad | `RF-131` a `RF-141` | Funcional |
| 13 | [13_background_jobs_auditoria.md](13_background_jobs_auditoria.md) | Tareas programadas (no-shows, caducidades, etc.) y auditoría | `RF-142` a `RF-148` | Funcional |
| 14 | [14_requerimientos_no_funcionales.md](14_requerimientos_no_funcionales.md) | Desempeño, seguridad, integridad, disponibilidad y calidad | `RNF-01` a `RNF-12` | No funcional |
| 15 | [15_pruebas_k6_rendimiento.md](15_pruebas_k6_rendimiento.md) | Carga/estrés/concurrencia/regresión con k6 | `RF-149` a `RF-154` / `RNF-13` a `RNF-14` | Pruebas / calidad |

## Cómo agregar o modificar requerimientos

1. Definir el módulo/proceso y ubicar (o crear) el archivo `NN_<modulo>.md`.
2. Redactar el RF/RNF siguiendo la plantilla (ID, acción, datos, validación, excepción).
3. Asignar el siguiente ID disponible dentro del rango del módulo (no reutilizar IDs).
4. Actualizar la tabla índice de este README (y el rango si cambió).
5. Registrar trazabilidad/evidencia en `../auditoria/trazabilidad-requerimientos.md` cuando corresponda.
6. Si el cambio afecta comportamiento, alinear también la ficha operativa en `Documentacion/<modulo>/`.

## Referencias

- [Plantilla de requerimientos](PLANTILLA_REQUERIMIENTOS.md)
- [Índice de flujos por módulo](../README.md)
- [Matriz de trazabilidad RF](../auditoria/trazabilidad-requerimientos.md)
- [Validación documental](../auditoria/validacion-documental-2026-12-02.md)
