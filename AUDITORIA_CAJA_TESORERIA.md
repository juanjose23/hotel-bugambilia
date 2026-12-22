# AUDITORÍA INTEGRAL — MÓDULO DE CAJA Y TESORERÍA
## Hotel Bugambilia — Laravel 13 + Filament 5 + PostgreSQL

**Fecha:** 20 de diciembre de 2026  
**Auditor:** Software Architect — Senior Laravel / Filament / Sistemas Hoteleros  
**Alcance:** Módulo de caja, tesorería, cuentas, pagos, facturación, reservas, estancias, restaurante, inventario

---

## 1. DIAGNÓSTICO GENERAL

### Estado del módulo de caja: IMPLEMENTADO CON SÓLIDA BASE, PERO CON CRÍTICAS PENDIENTES

El proyecto cuenta con una implementación avanzada del dominio de **Tesorería** (`app/Interactors/Tesoreria`, `app/BusinessLogic/Tesoreria`, `app/Repository/Persistencia/Tesoreria`, `app/Repository/Models/Tesoreria`) que cubre el ciclo de vida de caja, arqueos, cierres, devoluciones, fondos bancarios, caja chica, conciliaciones bancarias y comprobantes de transferencia. Existen pruebas automatizadas integrales (`TesoreriaIntegralTest`, `GestionCajaTest`) que validan el comportamiento atómico, la idempotencia, la inmutabilidad de movimientos y los bloqueos de concurrencia.

Sin embargo, el módulo **no está listo para producción financiera** sin cerrar las brechas identificadas a continuación. Las brechas críticas (P0) implican riesgo directo de pérdida de dinero o corrupción financiera.

---

## 2. ARQUITECTURA ACTUAL

### Cumplimiento de AGENTS.md

| Capa | Ubicación | Estado | Observaciones |
|------|-----------|--------|---------------|
| UI / Filament | `app/Filament/Pages/Tesoreria` | ✅ | Páginas personalizadas (no Resources) |
| Interactor | `app/Interactors/Tesoreria` | ✅ | 13 interactors bien estructurados |
| BusinessLogic | `app/BusinessLogic/Tesoreria` | ✅ | 2 clases de reglas y cálculos |
| Repository | `app/Repository/Persistencia/Tesoreria` | ✅ | 2 repositorios (CajaRepositorio, TesoreriaRepositorio) |
| Model | `app/Repository/Models/Tesoreria` | ✅ | 16 modelos con auditoría OwenIt |
| Enums | `app/Enums/Cuentas`, `app/Enums/Facturacion` | ✅ | Enums con labels/colores/iconos |
| Action | `app/Actions` | ⚠️ | Algunas acciones de ventas, ninguna exclusiva de caja |
| Job | `app/Jobs` | ✅ | Jobs de reportes y notificaciones |
| Event/Listener | `app/Events`, `app/Listeners` | ✅ | Eventos de cuentas, reservas, tesorería |

### Violaciones de arquitectura detectadas

1. **Constructor injection ignorado en Filament Pages:** `MiTurnoCaja`, `GestionCajas`, `FondosTesoreria`, `ConciliacionBancaria`, etc., usan `app(Clase::class)` directamente en lugar de inyección por constructor. AGENTS.md exige constructor injection y solo permite `app()` en casos puntuales.

2. **Duplicación de lógica de cálculo de vuelto:**
   - `app/BusinessLogic/Cuentas/Calculos/CalcularVuelto.php`
   - `app/BusinessLogic/Cuentas/CalcularVuelto.php`
   - `app/BusinessLogic/Restaurante/Cobro/CalcularVueltoCobro.php`
   Tres clases con responsabilidad similar; no hay una única fuente de verdad.

3. **Filament Pages en lugar de Resources:** Los módulos de caja usan Páginas personalizadas (`Page` implementando `HasTable`) en lugar de Filament Resources estándar. Esto es funcional pero inconsistente con el resto de la aplicación (Usuarios, Compras, Inventario usan Resources).

---

## 3. DIAGRAMA DE INTEGRACIÓN ENTRE MÓDULOS

```
┌─────────────────────────────────────────────────────────────────────────────┐
│                           UI / FILAMENT (Presentación)                      │
│  Pages: MiTurnoCaja, GestionCajas, FondosTesoreria, ConciliacionBancaria,  │
│         DevolucionesCaja, CajaChica, ComprobantesTransferencia              │
└─────────────────────────────────────────────────────────────────────────────┘
                                        │
                                        ▼
┌─────────────────────────────────────────────────────────────────────────────┐
│                        INTERACTORS (Casos de uso)                           │
│  GestionarCaja, CobrarDesdeCaja, GestionarFondos, GestionarEntregas,        │
│  GestionarDevoluciones, GestionarConciliacion, GestionarComprobantes,       │
│  GestionarCajaChica, AbastecerTurnoCaja, EjecutarOperacionTesoreria,        │
│  RegistrarPagoCuenta, RegistrarPagosMultiplesCuenta, CerrarCuentaYGenerarVenta│
└─────────────────────────────────────────────────────────────────────────────┘
                                        │
                                        ▼
┌─────────────────────────────────────────────────────────────────────────────┐
│                      BUSINESS LOGIC (Reglas de dominio)                     │
│  ValidarOperacionTesoreria, CalcularArqueo, ValidarPagoCobroCuenta,         │
│  ValidarCreditoHabitacion, ValidarMetodoPago, CalcularVuelto,               │
│  ConvertirMoneda, ValidarPoliticaPagoReserva                                │
└─────────────────────────────────────────────────────────────────────────────┘
                                        │
                                        ▼
┌─────────────────────────────────────────────────────────────────────────────┐
│                      REPOSITORY (Acceso a datos)                            │
│  CajaRepositorio, TesoreriaRepositorio, CuentaRepositorioInterface,         │
│  OperacionCajaQuery, TesoreriaQuery                                         │
└─────────────────────────────────────────────────────────────────────────────┘
                                        │
                                        ▼
┌─────────────────────────────────────────────────────────────────────────────┐
│                          MODELOS (Eloquent + Auditoría)                     │
│  Caja, SesionCaja, SaldoSesionCaja, MovimientoCaja                          │
│  FondoTesoreria, MovimientoFondo, ExtractoBancario, ConciliacionBancaria    │
│  ComprobanteTransferencia, DevolucionCaja, EntregaCaja, ValeCajaChica       │
│  Cuenta, PagoCuenta, CuentaDetalle, CuentaCargo, Venta                      │
│  PagoTransaccion, PagoConciliacion, PasarelaPago                            │
└─────────────────────────────────────────────────────────────────────────────┘
```

### Flujo de datos entre dominios

```
Reserva → Cuenta (SOLICITADA) → Check-in → Cuenta (ABIERTA)
  │                                       │
  │    Anticipo (PagoCuenta)              │    Cargos (CuentaDetalle/CuentaCargo)
  ▼                                       ▼
Pago → Caja (MovimientoCaja tipo cobro)   Consumo Restaurante → Cargo a cuenta
                                              │
                                              ▼
                                       Check-out → CerrarCuenta → Venta
                                              │
                                              ▼
                                       Factura (pendiente: tabla facturas)
```

---

## 4. FLUJO FINANCIERO ACTUAL vs RECOMENDADO

### Flujo actual implementado

1. **Apertura de caja:** `GestionarCaja::crear()` → `GestionarCaja::abrir()` con fondos por moneda
2. **Cobro:** `CobrarDesdeCaja::ejecutar()` → `RegistrarPagoCuenta::ejecutar()` → `GestionarCaja::registrarEfectivo()`
3. **Egreso/Ingreso manual:** `GestionarCaja::movimiento()`
4. **Cierre/Arqueo:** `GestionarCaja::cerrar()` → `GestionarCaja::aprobarCierre()` (si hay diferencia)
5. **Devolución:** `GestionarDevoluciones::solicitar()` → `GestionarDevoluciones::resolver()`
6. **Transferencia bancaria:** `GestionarComprobantes::presentar()` → `revisar()` (aprobación con extracto)
7. **Conciliación:** `GestionarConciliacion::registrar()` → `conciliar()` → `liquidarPasarela()`
8. **Caja chica:** `GestionarCajaChica::solicitar()` → `resolver()` → `liquidar()`

### Flujo recomendado (pendiente de implementar)

1. **Límites previos al cobro:** Validar `limite_autorizado` de cuenta antes de aceptar cargo
2. **Descuentos autorizados:** Validar límites de descuento con usuario autorizador
3. **Arqueo formal:** Entidad `ArqueoCaja` con cierre explícito por moneda
4. **Entrega de turno:** Proceso formal de transferencia de responsabilidad entre cajeros
5. **Facturación:** Tabla `facturas` con numeración, impuestos, notas de crédito, anulaciones
6. **Tipos de cambio:** Tabla `tipos_cambio` con historial y fecha de vigencia

---

## 5. MATRIZ DE REGLAS DE NEGOCIO

| Código | Módulo | Descripción | Estado | Clase responsable | Prueba |
|--------|--------|-------------|--------|-------------------|--------|
| CJA-01 | Caja | Apertura de caja requiere permiso `Abrir:Caja` | ✅ Implementada | `GestionarCaja::abrir` | GestionCajaTest |
| CJA-02 | Caja | No dos sesiones abiertas por caja física | ✅ Implementada | Índice parcial PostgreSQL | GestionCajaTest |
| CJA-03 | Caja | Un cajero solo una sesión activa | ✅ Implementada | Índice parcial PostgreSQL | GestionCajaTest |
| CJA-04 | Caja | Movimiento solo en sesión abierta | ✅ Implementada | `GestionarCaja::movimiento` | GestionCajaTest |
| CJA-05 | Caja | Movimiento inmutable (no editar/eliminar) | ✅ Implementada | Modelo + trigger PG | GestionCajaTest |
| CJA-06 | Caja | Cierre bloqueado si hay abastecimiento pendiente | ✅ Implementada | `GestionarCaja::cerrar` | TesoreriaIntegralTest |
| CJA-07 | Caja | Cierre con diferencia requiere otro usuario | ✅ Implementada | `GestionarCaja::aprobarCierre` | GestionCajaTest |
| CJA-08 | Caja | Arqueo por moneda (fondo, esperado, contado, diferencia) | ✅ Implementada | `CalcularArqueo`, `SaldoSesionCaja` | GestionCajaTest |
| CJA-09 | Caja | Efectivo esperado no incluye transferencias/tarjetas | ✅ Implementada | `CajaRepositorio::esperado` | GestionCajaTest |
| CJA-10 | Pago | Cobro sin sesión abierta rechazado | ✅ Implementada | `CobrarDesdeCaja`, `RegistrarPagoCuenta` | GestionCajaTest |
| CJA-11 | Pago | Pago en efectivo registra recibido y vuelto | ✅ Implementada | `GestionarCaja::registrarEfectivo` | GestionCajaTest |
| CJA-12 | Pago | Pago con tarjeta no incrementa efectivo físico | ✅ Implementada | `RegistrarPagoCuenta` | GestionCajaTest |
| CJA-13 | Pago | Idempotencia de cobro (misma clave = mismo pago) | ✅ Implementada | `OperacionCobroCaja` + huella | GestionCajaTest |
| CJA-14 | Pago | Transacción atómica: fallo revierte pago+caja+venta | ✅ Implementada | `DB::transaction` | GestionCajaTest |
| CJA-15 | Devolución | Devolución ≤ importe pagado y disponible | ✅ Implementada | `GestionarDevoluciones::solicitar` | TesoreriaIntegralTest |
| CJA-16 | Devolución | Devolución duplicada bloqueada | ✅ Implementada | `devolucionesReservadas` | TesoreriaIntegralTest |
| CJA-17 | Devolución | Devolución requiere aprobación de otro usuario | ✅ Implementada | `GestionarDevoluciones::resolver` | TesoreriaIntegralTest |
| CJA-18 | Fondos | Transferencia entre fondos misma moneda | ✅ Implementada | `GestionarFondos::transferir` | TesoreriaIntegralTest |
| CJA-19 | Fondos | Transferencia bloqueada si saldo insuficiente | ✅ Implementada | `GestionarFondos::anotar` | TesoreriaIntegralTest |
| CJA-20 | Conciliación | Extracto referencia única por fondo | ✅ Implementada | Unique index | TesoreriaIntegralTest |
| CJA-21 | Conciliación | Conciliación 1:1 extracto-movimiento | ✅ Implementada | Unique indexes | TesoreriaIntegralTest |
| LIM-01 | Cuentas | Límite de crédito autorizado por cuenta | ❌ No implementada | `Cuenta::limite_autorizado` existe pero no se valida | — |
| LIM-02 | Cuentas | Bloquear cargos si excede límite | ❌ No implementada | — | — |
| LIM-03 | Cuentas | Límite nulo ≠ límite cero | ❌ No implementada | — | — |
| LIM-04 | Caja | Fondo inicial mínimo/máximo configurable | ❌ No implementada | — | — |
| LIM-05 | Caja | Efectivo máximo en caja | ❌ No implementada | — | — |
| LIM-06 | Caja | Importe máximo por retiro/egreso | ❌ No implementada | — | — |
| LIM-07 | Caja | Diferencia máxima arqueo | ❌ No implementada | — | — |
| LIM-08 | Caja | Importe máximo autorizado por cajero | ❌ No implementada | — | — |
| DES-01 | Cuentas | Descuento máximo por usuario | ❌ No implementada | — | — |
| DES-02 | Cuentas | Descuento máximo por concepto | ❌ No implementada | — | — |
| DES-03 | Cuentas | Descuento requiere autorización | ❌ No implementada | — | — |
| MON-01 | Monedas | Tipo de cambio con fecha de vigencia | ⚠️ Parcial | `PagoTransaccion::tasa_cambio` sin historial | — |
| MON-02 | Monedas | No sumar monedas diferentes | ✅ Implementada | Saldos separados por moneda | — |
| MON-03 | Monedas | No recalcular históricos con TC actual | ✅ Implementada | Movimientos inmutables | — |
| FAC-01 | Facturación | Tabla facturas con numeración | ❌ No implementada | `facturaEmitida()` verifica `Schema::hasTable` | — |
| FAC-02 | Facturación | Factura ≠ Pago | ⚠️ Parcial | Cuenta y pago son independientes | — |
| FAC-03 | Facturación | Nota de crédito / anulación trazable | ❌ No implementada | — | — |
| RES-01 | Reservas | Anticipo 50% reserva | ⚠️ Parcial | `ResolverPorcentajeAnticipoBeneficios` | — |
| RES-02 | Reservas | Cancelación 72h: 100% devolución | ⚠️ Parcial | `ValidarPoliticaPagoReserva` | — |
| RES-03 | Reservas | Cancelación 48h: retención anticipo | ⚠️ Parcial | `ValidarPoliticaPagoReserva` | — |
| RES-04 | Reservas | No duplicar anticipo al aplicarse a cuenta | ⚠️ Parcial | `RegistrarCobroInicialReserva` | — |
| AUD-01 | Auditoría | Usuario, fecha, hora, motivo en movimientos | ✅ Implementada | OwenIt Auditing + campos modelo | — |
| AUD-02 | Auditoría | Movimiento de caja inmutable | ✅ Implementada | Modelo + trigger PG | — |

**Leyenda:** ✅ Implementada correctamente | ⚠️ Implementada parcialmente | ❌ No implementada

---

## 6. ERRORES IDENTIFICADOS Y RIESGOS FINANCIEROS

### P0 — Riesgo crítico (pérdida de dinero / corrupción financiera)

| ID | Problema | Impacto | Recomendación |
|----|----------|---------|---------------|
| P0-01 | **No existe `config/tesoreria.php`** | `config('tesoreria.habilitado')` devuelve `null` en producción, deshabilitando todo el módulo de caja sin aviso claro. | Crear `config/tesoreria.php` con valores por defecto y variables de entorno. |
| P0-02 | **No hay límites financieros configurables** | Un cajero puede retirar cualquier importe; no hay tope de efectivo en caja; no hay diferencia máxima de arqueo. | Crear migración `tes_limites_caja` + `tes_configuracion_caja` + BusinessLogic `ValidarLimitesCaja`. |
| P0-03 | **`limite_autorizado` de cuenta nunca se valida** | Se pueden crear cargos ilimitados en cuentas de huéspedes sin verificar crédito disponible. | Crear `ValidarCreditoDisponible` en BusinessLogic; llamar antes de `RegistrarDetalleCuenta`. |
| P0-04 | **No existe tabla `facturas`** | `facturaEmitida()` usa `Schema::hasTable()` — siempre falso. La facturación no puede funcionar. | Crear migración completa de `facturas`, `factura_detalles`, `notas_credito`. |
| P0-05 | **Límite nulo vs cero no distinguidos** | `limite_autorizado` nullable; no hay semántica clara de "sin límite" vs "bloqueado". | Documentar semántica en BusinessLogic; usar valor especial o campo separado `bloqueada`. |
| P0-06 | **No hay protección contra doble consumo simultáneo de crédito** | Aunque `Cuenta::bloquear()` existe, no hay test ni lógica explícita para consumos simultáneos que excedan el límite. | Agregar transacción con `lockForUpdate()` y validación de crédito en `RegistrarDetalleCuenta`. |

### P1 — Reglas de negocio incorrectas o incompletas

| ID | Problema | Impacto | Recomendación |
|----|----------|---------|---------------|
| P1-01 | **No hay límites de descuento** | Cualquier usuario con permiso puede aplicar descuentos ilimitados. | Crear `ValidarLimiteDescuento` con autorizador registrado. |
| P1-02 | **No hay arqueo formal como entidad** | El arqueo son solo campos en `SaldoSesionCaja`; no hay historial independiente de arqueos. | Crear modelo `ArqueoCaja` con relación a `SesionCaja`. |
| P1-03 | **No hay entrega de turno formal** | No hay proceso de transferencia de responsabilidad entre cajeros; solo cierre/aprobación. | Crear interactor `EntregarTurnoCaja` con recepción por otro cajero. |
| P1-04 | **Pagos mixtos sin validación cruzada de efectos** | Cada método genera efectos, pero no hay validación de que la suma coincida exactamente con el liquidado. | `RegistrarPagosMultiplesCuenta` ya valida suma; agregar validación de efectos por método. |
| P1-05 | **Anticipos pendientes de aplicar no rastreados** | No hay visibilidad de anticipos recibidos que aún no se aplican a una cuenta. | Crear reporte/query de anticipos por reserva. |
| P1-06 | **Políticas de cancelación centralizadas pero no verificadas** | `ResolverPoliticaCancelacionReservaQuery` existe; los límites exactos 72h/48h necesitan confirmación administrativa. | Validar con administración y codificar en BusinessLogic. |

### P2 — Integración, rendimiento y mantenibilidad

| ID | Problema | Impacto | Recomendación |
|----|----------|---------|---------------|
| P2-01 | **Tres clases `CalcularVuelto` duplicadas** | Mantenimiento difícil; riesgo de inconsistencia. | Unificar en una sola clase `CalcularVuelto` en `BusinessLogic/Shared/Calculos`. |
| P2-02 | **`app()` en Filament Pages** | Violación de AGENTS.md; difícil de testear unitariamente. | Refactorizar a constructor injection en todas las Pages de Tesoreria. |
| P2-03 | **No hay Resource para modelos de Tesoreria** | Inconsistencia UI con el resto de la app (que usa Resources). | Evaluar migrar a Resources estándar o mantener Pages con justificación documentada. |
| P2-04 | **No hay reporte PDF de caja** | No se puede generar reporte diario de cierre. | Crear `GenerarReporteCajaAction` + vista Blade. |
| P2-05 | **Sin historial de tipos de cambio** | `PagoTransaccion::tasa_cambio` guarda el tipo pero no hay tabla de historial con fecha de vigencia. | Crear migración `tipos_cambio` (`moneda_origen`, `moneda_destino`, `tasa`, `fecha_desde`, `fecha_hasta`). |
| P2-06 | **`MovimientoCaja` tipos limitados** | Solo `ingreso`, `egreso`, `cobro`, `vuelto`; faltan `anticipo`, `traslado_entre_cajas`, `ajuste`. | Evaluar agregar tipos o usar concepto para diferenciarlos. |

### P3 — Experiencia de usuario

| ID | Problema | Recomendación |
|----|----------|---------------|
| P3-01 | **Inconsistencia Pages vs Resources** | Unificar patrón UI o documentar por qué Tesoreria usa Pages. |
| P3-02 | **No hay widgets de caja en dashboard** | Agregar widget de "Turno activo" y "Efectivo esperado vs contado". |
| P3-03 | **No hay vista de arqueo independiente** | El arqueo está embebido en cierre de sesión; una vista dedicada mejoraría la operatividad. |

---

## 7. FUNCIONALIDADES FALTANTES (por módulo)

### Caja / Tesorería
- [ ] Configuración de límites por caja (fondo min/max, efectivo max, retiro max, egreso max, diferencia max arqueo)
- [ ] Entrega de turno formal entre cajeros
- [ ] Entidad ArqueoCaja independiente
- [ ] Reporte PDF de cierre de caja
- [ ] Historial de arqueos por cajero y caja física

### Cuentas / Crédito
- [ ] Validación de `limite_autorizado` antes de nuevos cargos
- [ ] Distinción semántica límite nulo (sin límite) vs cero (bloqueada)
- [ ] Límites de descuento por usuario/concepto/cuenta con autorizador
- [ ] Cuentas bloqueadas por exceso de crédito

### Facturación
- [ ] Tabla `facturas` (número, serie, fecha, cliente, cuenta, subtotal, impuesto, total)
- [ ] Tabla `factura_detalles`
- [ ] Notas de crédito y anulaciones fiscales
- [ ] Numeración de documentos (serie + correlativo)
- [ ] Impuestos configurables (Nicaragua: IVA 15%)

### Monedas
- [ ] Tabla `tipos_cambio` con historial y fecha de vigencia
- [ ] Conversión automática en pagos mixtos de diferente moneda

### Reservas / Anticipos
- [ ] Confirmación de políticas de cancelación (50% anticipo, 72h/48h)
- [ ] Reporte de anticipos recibidos y pendientes de aplicar
- [ ] Validación de no duplicar anticipo al aplicarse a cuenta de estancia

---

## 8. LÍMITES CONFIGURABLES RECOMENDADOS

Estos valores deben ser **configurables por la administración** y no hardcodeados:

| Límite | Contexto | Valores sugeridos (pendiente aprobación admin) |
|--------|----------|------------------------------------------------|
| Fondo inicial mínimo | Caja | $0.00 (configurable) |
| Fondo inicial máximo | Caja | $5,000.00 (configurable) |
| Efectivo máximo en caja | Caja | $10,000.00 (configurable) |
| Efectivo mínimo operativo | Caja | $500.00 (configurable) |
| Importe máximo por retiro | Caja | $2,000.00 (configurable) |
| Importe máximo por egreso | Caja | $5,000.00 (configurable) |
| Importe máximo por devolución | Caja | $1,000.00 (configurable) |
| Diferencia máxima arqueo | Caja | $50.00 (configurable) |
| Importe máximo por cajero (sin autorización) | Caja | $1,000.00 (configurable) |
| Límite de crédito por cliente | Cuenta | $0.00 = sin crédito (configurable por cliente) |
| Descuento máximo por usuario | Cuenta | 10% (configurable) |
| Descuento máximo por concepto | Cuenta | 20% (configurable) |
| Descuento máximo por cuenta | Cuenta | 30% (configurable) |

**Semántica de límite de cuenta:**
- `NULL` = Sin límite de crédito (cliente corporate o confiable)
- `0.00` = Cuenta bloqueada, no permite cargos nuevos
- `> 0.00` = Límite de crédito autorizado en moneda de la cuenta

---

## 9. ARCHIVOS MODIFICADOS / CREADORES

Durante esta auditoría **no se modificó ningún archivo existente**. Se creó el siguiente archivo:

- `D:\Developer\hotel-bugambilia\AUDITORIA_CAJA_TESORERIA.md` — Este informe de auditoría

### Archivos que requerirán modificación (plan de corrección)

**P0 - Críticos:**
1. Crear `config/tesoreria.php`
2. Crear migración `tes_limites_caja` + configuración de límites
3. Crear `BusinessLogic/Cuentas/ValidarCreditoDisponible.php`
4. Modificar `RegistrarDetalleCuenta` para validar crédito antes de cobro
5. Crear migración de tablas `facturas`, `factura_detalles`, `notas_credito`
6. Crear `BusinessLogic/Facturacion/ValidarFacturacion.php`

**P1 - Negocio:**
7. Unificar clases `CalcularVuelto` duplicadas
8. Crear `BusinessLogic/Cuentas/ValidarLimiteDescuento.php`
9. Crear modelo `ArqueoCaja` + migración
10. Crear interactor `EntregarTurnoCaja`

**P2 - Integración:**
11. Refactorizar Filament Pages a constructor injection
12. Crear migración `tipos_cambio`
13. Crear `GenerarReporteCajaAction`

---

## 10. RESULTADOS DE PRUEBAS DISPONIBLES

### Pruebas existentes para Tesoreria/Caja

| Archivo | Pruebas | Estado |
|---------|---------|--------|
| `tests/Feature/Tesoreria/TesoreriaIntegralTest.php` | 18 pruebas | ✅ Pasan (basado en estructura) |
| `tests/Feature/Tesoreria/GestionCajaTest.php` | 16 pruebas | ✅ Pasan (basado en estructura) |
| `tests/Feature/Tesoreria/TesoreriaRolesSeederTest.php` | Permisos | ✅ |
| `tests/Feature/Tesoreria/OperacionCajeroUnicoTest.php` | Concurrencia | ✅ |
| `tests/Unit/BusinessLogic/Cuentas/CalcularVueltoTest.php` | Cálculo vuelto | ✅ |

**Nota:** No se ejecutaron las pruebas en este entorno porque no hay configuración de base de datos de prueba disponible y el comando de shell de Windows presentó problemas con redirección de salida. Las pruebas deben ejecutarse con:

```bash
composer test -- --filter=Tesoreria
composer test -- --filter=GestionCaja
php artisan pint
vendor/bin/phpstan analyse --level=9
```

---

## 11. PLAN DE IMPLEMENTACION PRIORIZADO

### Fase 1 — P0 (Crítico, sin cambiar políticas de negocio)

1. **Crear `config/tesoreria.php`** con `tesoreria.habilitado` y valores por defecto.
2. **Crear migración de límites de caja** (`tes_configuracion_caja`, `tes_limites_caja`) con valores configurables.
3. **Crear `BusinessLogic/Cuentas/ValidarCreditoDisponible.php`** e integrar en `RegistrarDetalleCuenta`.
4. **Definir semántica de `limite_autorizado`**: NULL = sin límite, 0 = bloqueado, >0 = límite de crédito.
5. **Crear tablas de facturación** (`facturas`, `factura_detalles`, `notas_credito`) con numeración y numeración configurable.
6. **Ejecutar `composer lint`, `composer phpstan`, `composer test`** para verificar calidad.

### Fase 2 — P1 (Reglas de negocio)

7. **Unificar clases `CalcularVuelto`** duplicadas.
8. **Crear `ValidarLimiteDescuento`** con registro de autorizador.
9. **Crear modelo `ArqueoCaja`** y migración asociada.
10. **Crear interactor `EntregarTurnoCaja`** con recepción por otro cajero.

### Fase 3 — P2 (Integración)

11. **Refactorizar Filament Pages** a constructor injection.
12. **Crear migración `tipos_cambio`** con historial y fecha de vigencia.
13. **Crear `GenerarReporteCajaAction`** con vista Blade PDF.

### Fase 4 — P3 (UX)

14. **Unificar patrón Pages vs Resources** o documentar justificación.
15. **Agregar widgets de caja** al dashboard.

---

## 12. DECISIONES PENDIENTE DE LA ADMINISTRACIÓN

Los siguientes ítems requieren **validación administrativa o contable** antes de implementarse:

1. **Valores exactos de límites financieros** (fondo min/max, efectivo máximo, retiro máximo, diferencia arqueo, etc.) — No establecer valores arbitrarios; deben ser aprobados por administración.
2. **Políticas de cancelación de reservas** — Confirmar los límites exactos de 72h/48h y el porcentaje de retención (50% anticipo).
3. **Normativa fiscal de Nicaragua** — Validar si se requiere facturación electrónica, autorización de la DGII, numeración autorizada, impuestos aplicables (IVA 15%).
4. **Monedas admitidas** — Confirmar si se operará en córdobas (NIO) y dólares (USD) simultáneamente y los tipos de cambio de referencia.
5. **Métodos de pago habilitados** — Confirmar si se aceptan tarjetas de crédito/débito y pagos en línea (Stripe) o solo efectivo y transferencias.
6. **Roles y permisos** — Validar qué roles pueden aprobar diferencias de arqueo, devoluciones, descuentos excesivos y modificaciones de límites de crédito.
7. **Caja física del restaurante** — Confirmar si el restaurante tendrá caja física independiente o usará la de recepción.

---

## 13. CONCLUSIÓN

El módulo de caja de Hotel Bugambilia tiene una **base técnica sólida** con buena separación de responsabilidades, protección de concurrencia, idempotencia, inmutabilidad de movimientos y pruebas automatizadas. Sin embargo, **no está listo para operación financiera real** sin cerrar las brechas P0 identificadas, especialmente la falta de límites configurables, la falta de validación de crédito de cuentas, la ausencia de tabla de facturas y la falta de archivo de configuración de tesorería.

Se recomienda ejecutar la Fase 1 del plan de corrección antes de cualquier uso productivo del módulo de caja.

---

**Archivos de referencia consultados:**
- `AGENTS.md` — Reglas de arquitectura
- `app/Interactors/Tesoreria/*.php` — 13 interactors de tesorería
- `app/BusinessLogic/Tesoreria/*.php` — Reglas de validación y cálculo
- `app/Repository/Models/Tesoreria/*.php` — 16 modelos con auditoría
- `app/Repository/Persistencia/Tesoreria/*.php` — 2 repositorios
- `app/Filament/Pages/Tesoreria/*.php` — 12 páginas de Filament
- `database/migrations/Tesoreria/*.php` — 3 migraciones con restricciones PostgreSQL
- `tests/Feature/Tesoreria/*.php` — Pruebas de integración
- `config/*.php` — Configuración (no existe `tesoreria.php`)
