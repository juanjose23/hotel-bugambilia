# Hotel Bugambilias — Documentación del sistema

Actualización integral de flujos: **2026-12-02**.

La documentación distingue **descripción contrastada con código**, **implementación observada** y **aceptación funcional ejecutada**. Esta actualización amplía y corrige las dos primeras; no acredita que todo el sistema esté probado ni elimina diferencias con los requerimientos.

## Flujos operativos por módulo

| Área                                     | Guía vigente                                                                                               | Estado de aceptación                                          |
| ---------------------------------------- | ---------------------------------------------------------------------------------------------------------- | ------------------------------------------------------------- |
| Sitio público, contacto y consulta       | [Recorridos, controles y excepciones](publico/operacion.md)                                                | Pendiente de ejecución/aceptación integral                    |
| Catálogos, monedas, precios y políticas  | [Recorridos, controles y excepciones](catalogos/operacion.md)                                              | Pendiente de ejecución/aceptación integral                    |
| Servicios y aforo                        | [Recorridos, controles y excepciones](servicios/operacion.md)                                              | Pendiente de ejecución/aceptación integral                    |
| Habitaciones y espacios                  | [Recorridos, controles y excepciones](habitaciones/operacion.md)                                           | Pendiente de ejecución/aceptación integral                    |
| Reservas, recepción y estancias          | [Recorridos, controles y excepciones](reservas/operacion.md)                                               | Pendiente de ejecución/aceptación integral                    |
| Clientes y portal                        | [Recorridos, controles y excepciones](clientes/operacion.md)                                               | Pendiente de ejecución/aceptación integral                    |
| Personas, usuarios, credenciales y roles | [Recorridos, controles y excepciones](usuarios/operacion.md)                                               | Pendiente de ejecución/aceptación integral                    |
| Promociones y paquetes                   | [Recorridos, controles y excepciones](promociones/operacion.md)                                            | Pendiente de ejecución/aceptación integral                    |
| Cuentas, cargos, cobros y cierre         | [Recorridos, controles y excepciones](cuentas/operacion.md)                                                | Pendiente de ejecución/aceptación integral                    |
| Caja, bancos, comprobantes y tesorería   | [Recorridos, controles y excepciones](tesoreria/operacion.md)                                              | Pendiente de ejecución/aceptación integral                    |
| Facturación fiscal y pasarelas           | [Recorridos, controles y excepciones](facturacion/operacion.md)                                            | Pendiente de ejecución/aceptación integral                    |
| Ventas directas y anulaciones            | [Recorridos, controles y excepciones](ventas/operacion.md)                                                 | Pendiente de ejecución/aceptación integral                    |
| Restaurante, mesas, pedidos y entrega    | [Recorridos, controles y excepciones](restaurante/operacion.md)                                            | Pendiente de ejecución/aceptación integral                    |
| Cocina, materias primas y buffet         | [Recorridos, controles y excepciones](cocina/operacion.md)                                                 | Pendiente de ejecución/aceptación integral                    |
| Inventario, lotes y almacenes            | [Recorridos, controles y excepciones](inventario/operacion.md)                                             | Pendiente de ejecución/aceptación integral                    |
| Compras y proveedores                    | [Recorridos, controles y excepciones](compras/operacion.md)                                                | Pendiente de ejecución/aceptación integral                    |
| Activos fijos y mantenimiento            | [Recorridos, controles y excepciones](activos/operacion.md)                                                | Pendiente de ejecución/aceptación integral                    |
| Limpieza, carritos y lavandería          | [Recorridos, controles y excepciones](limpieza/operacion.md)                                               | Pendiente de ejecución/aceptación integral                    |
| Colaboradores y datos laborales          | [Recorridos, controles y excepciones](colaboradores/operacion.md)                                          | Pendiente de ejecución/aceptación integral                    |
| Reportes, documentos y BI                | [Operación](reportes/operacion.md) · [Catálogo](reportes/catalogo.md) · [Contratos](reportes/contratos.md) | Cifras, formatos y permisos pendientes de aceptación integral |
| Jobs, notificaciones y auditoría         | [Operación y las 12 tareas](jobs/operacion.md) · [Guía técnica](jobs/README.md)                            | Programación contrastada; ejecución del entorno no acreditada |

## Trazabilidad y validación

- [Implementación de las cuatro prioridades altas](auditoria/implementacion-prioridades-altas-2026-12-02.md): nota de crédito, permisos, resumen por moneda y saldos sin duplicidad.

- [Contratos de los casos de uso](auditoria/trazabilidad-casos-uso.md): firmas, entradas/salidas, dependencias, errores, controles locales y referencias de pruebas.
- [RF y evidencia pendiente](auditoria/trazabilidad-requerimientos.md): requerimientos vinculados por ámbito sin declararlos satisfechos.
- [Estados y rutas](auditoria/estados-y-rutas.md): valores de enum y responsables de rutas, incluidas consultas y descargas.
- [Permisos y propiedad](auditoria/permisos-operativos.md): controles por operación y verificaciones negativas.
- [Alcance, brechas y plan de aceptación](auditoria/validacion-documental-2026-12-02.md).
- [Requerimientos funcionales y no funcionales](requerimientos/README.md).

## Guías y fichas complementarias conservadas

- [Portal del cliente](../docs/operacion-portal-cliente.md).
- [Reservas, mesas, pedidos y promociones](../docs/operacion-reservas-mesas-pedidos-promociones.md).
- [Manual de procesos y subprocesos](auditoria/manual-procesos-subprocesos.md).
- [Matriz detallada de Habitaciones/Espacios/Activos](auditoria/matriz-cobertura-bloque-1.md).
- [Imágenes y galerías](anexos/imagenes.md).
- [Validaciones críticas históricas](auditoria/validacion-criticos.md): conservar fecha y alcance; no extrapolar a todos los flujos actuales.
- [Revisión de cocina](auditoria/revision-submodulo-cocina.md) y [correcciones de cocina/buffet](auditoria/correcciones-cocina-implementadas.md).
- [Plan de carga k6](../tests/k6/README.md): una guía de carga no acredita rendimiento de producción.

## Convenciones

Cada módulo se organiza bajo `Documentacion/<modulo>/`. `operacion.md` describe actores, acceso, precondiciones, entradas, pasos, estados/efectos, errores y aceptación. Los `flujos.md` existentes conservan el detalle técnico previo y enlazan la guía operativa. Las matrices técnicas permiten profundizar sin mezclar nombres de implementación con los pasos que necesita ejecutar el operador.

No marcar «Completo» sólo por tener clases/rutas o archivos exportados. Registrar por separado cobertura documental, versión implementada y resultado de aceptación. Las futuras modificaciones deben actualizar la ficha, el contrato y el reporte afectado.
