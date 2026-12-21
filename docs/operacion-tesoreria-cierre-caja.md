# Operación de Tesorería — Cierre de caja / arqueo de turno

## Versión de referencia (auditoría, sin cambios de dependencias)

- `filament/filament` **v5.12.6** (locked, `composer show --locked`), release 2026-12-12.
- Código revisado: `app/Interactors/Tesoreria/GestionarCaja.php`, métodos `cerrar()` (líneas 205-252) y `aprobarCierre()` (líneas 254-271).
- No se modificó `composer.json`, `composer.lock` ni ninguna dependencia.

## Regla de negocio vigente

**Cualquier diferencia distinta de cero en el arqueo exige revisión por otra persona (supervisor). No existe una tolerancia configurada.**

El ejemplo de **C$20 no es una tolerancia configurada**. En el flujo actual:

1. `cerrar(int $actorId, int $sesionId, array $conteo, ?string $motivo)` compara, para cada moneda del turno, el importe esperado vs el contado (`calculo->comparar`).
2. Guarda el conteo con `esperado_cierre`, `contado` y `diferencia`.
3. Evalúa un `$limite` por caja y moneda (`limites->obtenerPorCajaYMoneda`). Ese límite es un **tope de validación del arqueo**, no una tolerancia que permita cerrar con diferencia.
4. Si al menos una moneda tiene `diferencia !== 0.0`:
   - La sesión pasa a estado `pendiente_revision`.
   - Se exige un `motivo_diferencia` de entre 10 y 2000 caracteres.
   - **No se cierra directamente.**
5. Si no hay diferencia, la sesión se cierra (`cerrada`) sin intervención de otro usuario.

## Aprobación del cierre con diferencia

`aprobarCierre(int $actorId, int $sesionId)`:

- Requiere el permiso `CerrarDiferencia:Caja`.
- Rechaza si el actor es el mismo usuario que registró el arqueo (`'El cierre con diferencia requiere otro usuario autorizado.'`).
- Solo aplica cuando la sesión está en `pendiente_revision`.
- Al aprobar, pasa la sesión a `cerrada` y registra quién la cerró (`cerrada_por`).

## Cambios de política

Queda **pendiente de su revisión** cualquier cambio de política sobre este flujo, por ejemplo:

- Introducir una tolerancia monetaria (ej. C$20) que permita cerrar sin revisión.
- Modificar el tope de `$limite` por caja y moneda.
- Cambiar el requisito de "otro usuario autorizado" para la aprobación.

**No se implementó ninguno de estos cambios.** Queda a su disposición para revisar antes de proceder.

## Archivos relacionados

- `app/Interactors/Tesoreria/GestionarCaja.php`
- `app/Repository/Persistencia` (repositorios de cajas: `saldo`, `esperado`, `guardarConteo`, `actualizarSesion`)
- `app/BusinessLogic` (validadores de límites y diferencia de arqueo)
