# Colaboradores y datos laborales: flujos operativos

Fecha de contraste con código: **2026-12-02**. Estado: **documentado por lectura de implementación; aceptación funcional pendiente de ejecución**.

[Índice general](../README.md) · [Contratos técnicos por caso de uso](../auditoria/trazabilidad-casos-uso.md) · [Reportes y descargas](../reportes/catalogo.md)

## Actores, acceso y precondiciones

**Actores:** Administrador de personal autorizado.

**Acceso:** Policy de colaborador y controles de acceso a información personal; no conceder acceso salarial por ser usuario del panel.

**Precondiciones comunes:** Persona identificada y catálogos laborales disponibles.

**Controles e integración:** Los recursos de colaborador no acreditan una nómina completa: cálculo de planilla, retenciones y pago masivo no se declaran implementados por esta guía.

Un error de validación exige corregir la entrada; un error después de un envío exige consultar el resultado antes de repetirlo. No se garantiza idempotencia en operaciones que no la declaran en su contrato. Los eventos y validaciones indicados en el anexo técnico son locales al archivo, no un análisis transitivo completo.

## Recorridos documentados

### COLABORADORES-01 — Registro e historial de colaborador

**Responsable y acceso:** Administrador de personal autorizado. Aplican los controles de acceso indicados arriba según la acción.

**Disparador y entradas:** Persona, cargo, documentos y datos laborales permitidos.

**Secuencia:**

1. Registrar/editar colaborador.
2. asociar identidad y documentos.
3. registrar cambios de cargo/salario desde acciones disponibles.
4. consultar historial autorizado.

**Salida y efecto:** Expediente laboral con sus datos y relaciones reales.

**Excepciones y recuperación:** Identidad duplicada o acceso indebido a datos personales; no confundir asignación de limpieza con mantenimiento del expediente.

**Aceptación por ejecutar:** comprobar la salida descrita con un caso válido; repetir con estado/entrada inválidos y con un actor sin permiso/propiedad cuando corresponda. En operaciones monetarias o físicas, comparar saldos y movimientos antes/después, incluidos reintentos sólo si existe garantía de idempotencia.

**Implementación:** La operación se resuelve en recursos, acciones o repositorios; consultar los puntos de entrada de este módulo en el anexo técnico. No se inventa un Interactor inexistente.

**Pruebas relacionadas por referencia de clase (no ejecutadas en esta actualización):** Sin correspondencia nominal automática; aceptación de esta ficha pendiente. Esto no demuestra ausencia de otras pruebas.

## Estados y puntos de entrada

Los estados se obtienen de los enums y modelos del dominio; los valores exactos y rutas están en los anexos enlazados. No todos los estados enumerados admiten transición directa entre sí.

## Requerimientos y documentación complementaria

[Requerimientos relacionados por ámbito (no equivalencia uno a uno)](../requerimientos/12_clientes_usuarios_seguridad.md)

[Matriz RF → documentación → evidencia pendiente](../auditoria/trazabilidad-requerimientos.md)
