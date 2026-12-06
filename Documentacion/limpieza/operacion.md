# Limpieza, carritos y lavandería: flujos operativos

Fecha de contraste con código: **2026-12-02**. Estado: **documentado por lectura de implementación; aceptación funcional pendiente de ejecución**.

[Índice general](../README.md) · [Contratos técnicos por caso de uso](../auditoria/trazabilidad-casos-uso.md) · [Reportes y descargas](../reportes/catalogo.md)

## Actores, acceso y precondiciones

**Actores:** Planificador/supervisor; colaborador de limpieza; operador de lavandería y almacén.

**Acceso:** Permisos de tablero/acciones y alcance de ejecución asignada; no operar carritos/ejecuciones ajenos sólo por conocer el ID.

**Precondiciones comunes:** Turnos/horarios, recursos limpiables, colaboradores, carritos, almacenes y existencias configurados.

**Controles e integración:** Separar ejecución de limpieza, movimiento de blancos y consumo de insumos. El carrito representa existencias/asignación operativa; bloquear asignaciones incompatibles. Lavandería no equivale a limpieza de habitación.

Un error de validación exige corregir la entrada; un error después de un envío exige consultar el resultado antes de repetirlo. No se garantiza idempotencia en operaciones que no la declaran en su contrato. Los eventos y validaciones indicados en el anexo técnico son locales al archivo, no un análisis transitivo completo.

## Recorridos documentados

### LIMPIEZA-01 — Planificar y materializar trabajo

**Responsable y acceso:** Planificador/supervisor; colaborador de limpieza; operador de lavandería y almacén. Aplican los controles de acceso indicados arriba según la acción.

**Disparador y entradas:** Horario activo, turno, fecha y recurso limpiable.

**Secuencia:**

1. Configurar planificación.
2. materializar ejecuciones del día.
3. consultar pendientes.
4. enviar recordatorios según horario.

**Salida y efecto:** Trabajo operativo pendiente/asignable; materializar no marca limpio.

**Excepciones y recuperación:** Duplicidad de ejecución, horario inactivo o recurso inválido; verificar idempotencia del materializador.

**Aceptación por ejecutar:** comprobar la salida descrita con un caso válido; repetir con estado/entrada inválidos y con un actor sin permiso/propiedad cuando corresponda. En operaciones monetarias o físicas, comparar saldos y movimientos antes/después, incluidos reintentos sólo si existe garantía de idempotencia.

**Implementación:** [MaterializarEjecuciones](../../app/Interactors/Limpieza/Procesos/MaterializarEjecuciones.php); [EnviarRecordatorios](../../app/Interactors/Limpieza/Procesos/EnviarRecordatorios.php)

**Pruebas relacionadas por referencia de clase (no ejecutadas en esta actualización):** Sin correspondencia nominal automática; aceptación de esta ficha pendiente. Esto no demuestra ausencia de otras pruebas.

### LIMPIEZA-02 — Solicitud, asignación e inicio

**Responsable y acceso:** Planificador/supervisor; colaborador de limpieza; operador de lavandería y almacén. Aplican los controles de acceso indicados arriba según la acción.

**Disparador y entradas:** Recurso, tipo de solicitud, colaborador y ejecución.

**Secuencia:**

1. Registrar solicitud.
2. asignar o reclamar trabajo permitido.
3. iniciar.
4. consultar responsable/estado.

**Salida y efecto:** Solicitud/ejecución en atención con responsable.

**Excepciones y recuperación:** Asignación ajena, estado no permitido o conflicto de trabajo; permiso de menú no autoriza otra ejecución.

**Aceptación por ejecutar:** comprobar la salida descrita con un caso válido; repetir con estado/entrada inválidos y con un actor sin permiso/propiedad cuando corresponda. En operaciones monetarias o físicas, comparar saldos y movimientos antes/después, incluidos reintentos sólo si existe garantía de idempotencia.

**Implementación:** [RegistrarSolicitudLimpieza](../../app/Interactors/Limpieza/Ejecucion/RegistrarSolicitudLimpieza.php); [AsignarSolicitudLimpieza](../../app/Interactors/Limpieza/Ejecucion/AsignarSolicitudLimpieza.php); [ReclamarEIniciarLimpieza](../../app/Interactors/Limpieza/Ejecucion/ReclamarEIniciarLimpieza.php); [IniciarLimpieza](../../app/Interactors/Limpieza/Ejecucion/IniciarLimpieza.php)

**Pruebas relacionadas por referencia de clase (no ejecutadas en esta actualización):** [AsignarSolicitudLimpiezaTest](../../tests/Feature/Limpieza/AsignarSolicitudLimpiezaTest.php); [SeguridadTableroLimpiezaTest](../../tests/Feature/Limpieza/SeguridadTableroLimpiezaTest.php); [MesaTrazabilidadYLimpiezaTest](../../tests/Feature/Restaurante/MesaTrazabilidadYLimpiezaTest.php)

### LIMPIEZA-03 — Operación y finalización

**Responsable y acceso:** Planificador/supervisor; colaborador de limpieza; operador de lavandería y almacén. Aplican los controles de acceso indicados arriba según la acción.

**Disparador y entradas:** Ejecución en curso; blancos, insumos, consumos, sustituciones y adicionales reales.

**Secuencia:**

1. Registrar movimientos por categoría.
2. revisar cantidades.
3. completar ejecución asignada/finalizar.
4. revisar estado del recurso.

**Salida y efecto:** Limpieza completada y movimientos documentados según operación.

**Excepciones y recuperación:** Faltantes, selección inválida o ejecución ajena; no marcar terminado sin revisar movimientos requeridos.

**Aceptación por ejecutar:** comprobar la salida descrita con un caso válido; repetir con estado/entrada inválidos y con un actor sin permiso/propiedad cuando corresponda. En operaciones monetarias o físicas, comparar saldos y movimientos antes/después, incluidos reintentos sólo si existe garantía de idempotencia.

**Implementación:** [ProcesarOperacionLimpieza](../../app/Interactors/Limpieza/Procesos/ProcesarOperacionLimpieza.php); [ProcesarBlancosLimpieza](../../app/Interactors/Limpieza/Procesos/ProcesarBlancosLimpieza.php); [ProcesarInsumosLimpieza](../../app/Interactors/Limpieza/Procesos/ProcesarInsumosLimpieza.php); [ProcesarConsumosLimpieza](../../app/Interactors/Limpieza/Procesos/ProcesarConsumosLimpieza.php); [ProcesarAdicionalesLimpieza](../../app/Interactors/Limpieza/Procesos/ProcesarAdicionalesLimpieza.php); [ProcesarSustitucionesLimpieza](../../app/Interactors/Limpieza/Procesos/ProcesarSustitucionesLimpieza.php); [TerminarLimpieza](../../app/Interactors/Limpieza/Ejecucion/TerminarLimpieza.php); [CompletarEjecucionAsignada](../../app/Interactors/Limpieza/Ejecucion/CompletarEjecucionAsignada.php); [FinalizarEjecucionLimpieza](../../app/Interactors/Limpieza/Ejecucion/FinalizarEjecucionLimpieza.php)

**Pruebas relacionadas por referencia de clase (no ejecutadas en esta actualización):** [SeguridadTableroLimpiezaTest](../../tests/Feature/Limpieza/SeguridadTableroLimpiezaTest.php); [MesaTrazabilidadYLimpiezaTest](../../tests/Feature/Restaurante/MesaTrazabilidadYLimpiezaTest.php)

### LIMPIEZA-04 — Crear, asignar y liberar carrito

**Responsable y acceso:** Planificador/supervisor; colaborador de limpieza; operador de lavandería y almacén. Aplican los controles de acceso indicados arriba según la acción.

**Disparador y entradas:** Carrito, colaborador y ejecución.

**Secuencia:**

1. Crear carrito.
2. asignar colaborador.
3. vincular a ejecución.
4. comprobar bloqueo durante uso.
5. liberar al terminar por operación apropiada.

**Salida y efecto:** Carrito y colaborador asociados/liberados con estado consistente.

**Excepciones y recuperación:** Carrito ocupado, ejecución incompatible o liberación no autorizada.

**Aceptación por ejecutar:** comprobar la salida descrita con un caso válido; repetir con estado/entrada inválidos y con un actor sin permiso/propiedad cuando corresponda. En operaciones monetarias o físicas, comparar saldos y movimientos antes/después, incluidos reintentos sólo si existe garantía de idempotencia.

**Implementación:** [CrearCarrito](../../app/Interactors/Limpieza/Carrito/CrearCarrito.php); [AsignarColaboradorCarrito](../../app/Interactors/Limpieza/Carrito/AsignarColaboradorCarrito.php); [AsignarCarritoAEjecucion](../../app/Interactors/Limpieza/Carrito/AsignarCarritoAEjecucion.php); [LiberarColaboradorCarrito](../../app/Interactors/Limpieza/Carrito/LiberarColaboradorCarrito.php); [LiberarCarritoDeEjecucion](../../app/Interactors/Limpieza/Carrito/LiberarCarritoDeEjecucion.php)

**Pruebas relacionadas por referencia de clase (no ejecutadas en esta actualización):** [GestionCarritoTest](../../tests/Feature/Limpieza/GestionCarritoTest.php)

### LIMPIEZA-05 — Abastecimiento, stock elegido y salida de carrito

**Responsable y acceso:** Planificador/supervisor; colaborador de limpieza; operador de lavandería y almacén. Aplican los controles de acceso indicados arriba según la acción.

**Disparador y entradas:** Origen/destino, stock_id, lote y cantidad.

**Secuencia:**

1. Agregar productos/reabastecer.
2. seleccionar stock concreto.
3. trasladar.
4. registrar salida.
5. consultar existencias.

**Salida y efecto:** Movimiento de existencias del carrito; no crear stock por asignar colaborador.

**Excepciones y recuperación:** Cantidad superior a disponible, stock ajeno o carrito bloqueado.

**Aceptación por ejecutar:** comprobar la salida descrita con un caso válido; repetir con estado/entrada inválidos y con un actor sin permiso/propiedad cuando corresponda. En operaciones monetarias o físicas, comparar saldos y movimientos antes/después, incluidos reintentos sólo si existe garantía de idempotencia.

**Implementación:** [AgregarProductosACarrito](../../app/Interactors/Limpieza/Carrito/AgregarProductosACarrito.php); [ReabastecerCarrito](../../app/Interactors/Limpieza/Carrito/ReabastecerCarrito.php); [TrasladarStockSeleccionadoCarrito](../../app/Interactors/Limpieza/Carrito/TrasladarStockSeleccionadoCarrito.php); [RegistrarSalidaCarrito](../../app/Interactors/Limpieza/Carrito/RegistrarSalidaCarrito.php); [ReabastecerUbicacion](../../app/Interactors/Limpieza/Stock/ReabastecerUbicacion.php); [RegistrarConsumoInsumoLimpieza](../../app/Interactors/Limpieza/Stock/RegistrarConsumoInsumoLimpieza.php)

**Pruebas relacionadas por referencia de clase (no ejecutadas en esta actualización):** Sin correspondencia nominal automática; aceptación de esta ficha pendiente. Esto no demuestra ausencia de otras pruebas.

### LIMPIEZA-06 — Blancos: envío y reposición

**Responsable y acceso:** Planificador/supervisor; colaborador de limpieza; operador de lavandería y almacén. Aplican los controles de acceso indicados arriba según la acción.

**Disparador y entradas:** Blancos sucios/limpios, cantidad y origen/destino.

**Secuencia:**

1. Registrar envío de blancos.
2. enviar a lavandería.
3. reponer desde lavandería.
4. registrar reposición de blancos/consumos en limpieza.

**Salida y efecto:** Movimientos diferenciados entre sucio, limpio y consumo.

**Excepciones y recuperación:** No reponer más de lo disponible ni duplicar salida al ejecutar procesos encadenados.

**Aceptación por ejecutar:** comprobar la salida descrita con un caso válido; repetir con estado/entrada inválidos y con un actor sin permiso/propiedad cuando corresponda. En operaciones monetarias o físicas, comparar saldos y movimientos antes/después, incluidos reintentos sólo si existe garantía de idempotencia.

**Implementación:** [ProcesarEnvioBlancos](../../app/Interactors/Limpieza/Procesos/ProcesarEnvioBlancos.php); [EnviarALavanderia](../../app/Interactors/Limpieza/Lavanderia/EnviarALavanderia.php); [ReponerDesdeLavanderia](../../app/Interactors/Limpieza/Lavanderia/ReponerDesdeLavanderia.php); [ProcesarReposicionBlancos](../../app/Interactors/Limpieza/Procesos/ProcesarReposicionBlancos.php); [ProcesarReposicionConsumos](../../app/Interactors/Limpieza/Procesos/ProcesarReposicionConsumos.php)

**Pruebas relacionadas por referencia de clase (no ejecutadas en esta actualización):** Sin correspondencia nominal automática; aceptación de esta ficha pendiente. Esto no demuestra ausencia de otras pruebas.

### LIMPIEZA-07 — Entradas directas e insumos de lavandería

**Responsable y acceso:** Planificador/supervisor; colaborador de limpieza; operador de lavandería y almacén. Aplican los controles de acceso indicados arriba según la acción.

**Disparador y entradas:** Ubicación de lavandería, producto/stock, cantidades y datos de entrada.

**Secuencia:**

1. Seleccionar lavandería.
2. registrar entrada directa de blancos o entrada de insumos.
3. consultar existencias.

**Salida y efecto:** Existencias ingresadas por categoría y ubicación.

**Excepciones y recuperación:** Ubicación no apta, unidad inválida o cantidad no positiva; distinguir blanco de detergente/insumo.

**Aceptación por ejecutar:** comprobar la salida descrita con un caso válido; repetir con estado/entrada inválidos y con un actor sin permiso/propiedad cuando corresponda. En operaciones monetarias o físicas, comparar saldos y movimientos antes/después, incluidos reintentos sólo si existe garantía de idempotencia.

**Implementación:** [RegistrarEntradaDirectaLavanderia](../../app/Interactors/Limpieza/Lavanderia/RegistrarEntradaDirectaLavanderia.php); [RegistrarEntradaInsumosLavanderia](../../app/Interactors/Limpieza/Lavanderia/RegistrarEntradaInsumosLavanderia.php)

**Pruebas relacionadas por referencia de clase (no ejecutadas en esta actualización):** [EntradaDirectaLavanderiaTest](../../tests/Feature/Limpieza/EntradaDirectaLavanderiaTest.php); [EntradaInsumosLavanderiaTest](../../tests/Feature/Limpieza/EntradaInsumosLavanderiaTest.php)

### LIMPIEZA-08 — Jornada y merma de lavandería

**Responsable y acceso:** Planificador/supervisor; colaborador de limpieza; operador de lavandería y almacén. Aplican los controles de acceso indicados arriba según la acción.

**Disparador y entradas:** Fecha, turno, operador, insumos con stock_id/cantidad; kilos/cargas y mermas si corresponde.

**Secuencia:**

1. Registrar jornada.
2. validar al menos un insumo positivo.
3. registrar consumo.
4. finalizar procesos.
5. registrar merma por su operación.
6. consultar resumen.

**Salida y efecto:** Consumos/mermas con fecha, turno y responsable; resultados separados por categoría.

**Excepciones y recuperación:** Sin insumos válidos o existencias insuficientes; no sumar unidades incompatibles como kilos producidos.

**Aceptación por ejecutar:** comprobar la salida descrita con un caso válido; repetir con estado/entrada inválidos y con un actor sin permiso/propiedad cuando corresponda. En operaciones monetarias o físicas, comparar saldos y movimientos antes/después, incluidos reintentos sólo si existe garantía de idempotencia.

**Implementación:** [RegistrarConsumoJornadaLavanderia](../../app/Interactors/Limpieza/Lavanderia/RegistrarConsumoJornadaLavanderia.php); [RegistrarConsumoMermaLavanderia](../../app/Interactors/Limpieza/Lavanderia/RegistrarConsumoMermaLavanderia.php)

**Pruebas relacionadas por referencia de clase (no ejecutadas en esta actualización):** [ConsumoJornadaLavanderiaTest](../../tests/Feature/Limpieza/ConsumoJornadaLavanderiaTest.php)

## Estados y puntos de entrada

Los estados se obtienen de los enums y modelos del dominio; los valores exactos y rutas están en los anexos enlazados. No todos los estados enumerados admiten transición directa entre sí.

## Requerimientos y documentación complementaria

[Requerimientos relacionados por ámbito (no equivalencia uno a uno)](../requerimientos/10_limpieza_housekeeping.md)

[Matriz RF → documentación → evidencia pendiente](../auditoria/trazabilidad-requerimientos.md)

[Detalle técnico y fichas previas conservadas](flujos.md)
