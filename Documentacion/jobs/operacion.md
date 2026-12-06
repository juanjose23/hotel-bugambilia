# Procesos automáticos, notificaciones y auditoría

Corte: 2026-12-02. Se documenta la programación del código, no se certifica que scheduler/worker estén activos en producción.

[Registro de tareas](../../routes/console.php) · [Configuración de horarios](../../config/jobs.php) · [Reportes en segundo plano](../reportes/operacion.md)

## Programación vigente en el código

| Trabajo/comando                         | Configuración                          | Variable                                  | Valor predeterminado  |
| --------------------------------------- | -------------------------------------- | ----------------------------------------- | --------------------- |
| `VerificarCaducidadesJob`               | `jobs.inventario_caducidades`          | `JOB_INVENTARIO_CADUCIDADES_AT`           | `06:00`               |
| `VerificarMantenimientosPreventivosJob` | `jobs.mtto_preventivo`                 | `JOB_MANTENIMIENTO_PREVENTIVO_AT`         | `06:00`               |
| `NotificarMantenimientosJob`            | `jobs.mtto_notificar_proximos`         | `JOB_MANTENIMIENTO_NOTIFICAR_PROXIMOS_AT` | `07:00`               |
| `SincronizarEstadoActivoJob`            | `jobs.mtto_sincronizar`                | `JOB_MANTENIMIENTO_SINCRONIZAR_AT`        | `06:40`               |
| `VerificarGarantiasJob`                 | `jobs.mtto_garantias`                  | `JOB_MANTENIMIENTO_GARANTIAS_AT`          | `06:15`               |
| `limpieza:materializar-ejecuciones`     | `jobs.limpieza_materializar`           | `JOB_LIMPIEZA_MATERIALIZAR_AT`            | `00:05`               |
| `limpieza:enviar-recordatorios`         | `jobs.limpieza_recordatorio`           | `JOB_LIMPIEZA_RECORDATORIO_AT`            | `12:00`               |
| `EnviarRecordatoriosReservasJob`        | `jobs.reservas_recordatorio`           | `JOB_RESERVAS_RECORDATORIO_AT`            | `everyfiveminutes`    |
| `ProcesarNoShowsRestauranteJob`         | `jobs.restaurante_noshows`             | `JOB_RESTAURANTE_NOSHOWS_AT`              | `everyfifteenminutes` |
| `LimpiarReservacionesNoConfirmadasJob`  | `jobs.reservas_limpiar_no_confirmadas` | `JOB_RESERVAS_LIMPIAR_NO_CONFIRMADAS_AT`  | `everyfifteenminutes` |
| `NotificarCheckOutsProximosJob`         | `jobs.reservas_checkouts_proximos`     | `JOB_RESERVAS_CHECKOUTS_PROXIMOS_AT`      | `everyfifteenminutes` |
| `reportes:limpiar-temporales`           | `jobs.reportes_limpiar_temporales`     | `JOB_REPORTES_LIMPIAR_TEMPORALES_AT`      | `hourly`              |

La zona horaria procede de app.timezone; el código usa America/Managua como respaldo si no es una cadena. El registro permite hourly/daily, intervalos every*, expresión cron de cinco partes u hora diaria. Cadenas null/false/disabled/none/vacía y valores no string desactivan el registro. Sin configuración diferente, materializar limpieza ocurre a las **00:05**, no cada hora.

## Flujo de ejecución

1. Resolver horario y zona del entorno sin confundirlos con los valores predeterminados.
2. Scheduler dispara el trabajo o comando; el registro usa withoutOverlapping y onOneServer.
3. El Job/comando delega la operación y procesa candidatos todavía elegibles.
4. Registrar resultado/errores y notificar destinatarios según la implementación.
5. Ante fallo revisar estado persistido, cola y clave de la operación antes de reejecutar; no se garantiza idempotencia uniforme para todos los jobs.

## Seguimiento y notificaciones

Revisar tareas fallidas, destinatario/canal y recurso afectado. Una notificación enviada no prueba que el trabajo fue leído ni que la condición se resolvió. La limpieza de no confirmadas, no-show y avisos de salida son procesos distintos. El borrado de reportes expirados afecta temporales, no documentos fiscales.

## Ejecución manual y efectos

Los comandos manuales de routes/console.php pueden modificar reservas, activos, lotes o emitir notificaciones. Documentarlos no autoriza ejecutarlos contra la base operativa. En validación se utiliza almacenamiento y base aislados. La consulta de programación no sustituye verificar la ejecución del entorno.

## Auditoría y acciones manuales

[EjecutarJobManual](../../app/Interactors/Auditoria/EjecutarJobManual.php) delimita la ejecución solicitada desde administración; revisar permiso, tipo y resultado. [RegistrarAuditoriaReporte](../../app/Interactors/Reportes/RegistrarAuditoriaReporte.php) registra generación según su contrato, sin acreditar que todo intento fallido de todas las rutas sea auditado.

## Aceptación pendiente

Comprobar tarea habilitada/deshabilitada, zona horaria, dos disparos simultáneos, reintento, canal de notificación y registro de error en un entorno sintético. onOneServer depende del soporte de locks del cache compartido. No se ejecutaron tareas ni se cambió configuración en esta actualización.
