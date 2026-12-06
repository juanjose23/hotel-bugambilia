# Personas, usuarios, credenciales y roles: flujos operativos

Fecha de contraste con código: **2026-12-02**. Estado: **documentado por lectura de implementación; aceptación funcional pendiente de ejecución**.

[Índice general](../README.md) · [Contratos técnicos por caso de uso](../auditoria/trazabilidad-casos-uso.md) · [Reportes y descargas](../reportes/catalogo.md)

## Actores, acceso y precondiciones

**Actores:** Usuario; administrador autorizado; responsable de resolver conflictos de identidad.

**Acceso:** Policies de usuarios/roles y permisos de acción. Sincronizar permisos de un rol requiere autorización del punto de entrada; no asignar acceso por mostrar un botón.

**Precondiciones comunes:** Persona e identidad revisadas, correo/credenciales disponibles cuando se cree acceso.

**Controles e integración:** Una persona no equivale a un usuario ni a un cliente. No crear identidades duplicadas para resolver un conflicto; conservar trazabilidad de la decisión.

Un error de validación exige corregir la entrada; un error después de un envío exige consultar el resultado antes de repetirlo. No se garantiza idempotencia en operaciones que no la declaran en su contrato. Los eventos y validaciones indicados en el anexo técnico son locales al archivo, no un análisis transitivo completo.

## Recorridos documentados

### USUARIOS-01 — Registrar o actualizar cliente e identidad

**Responsable y acceso:** Usuario; administrador autorizado; responsable de resolver conflictos de identidad. Aplican los controles de acceso indicados arriba según la acción.

**Disparador y entradas:** Datos personales, documento y correo.

**Secuencia:**

1. Buscar coincidencias.
2. resolver identidad.
3. registrar/actualizar cliente.
4. vincular usuario cuando corresponda.

**Salida y efecto:** Persona/cliente/usuario relacionados según el resultado del proceso.

**Excepciones y recuperación:** Documento o correo coincidente con otra identidad; resolver conflicto antes de vincular.

**Aceptación por ejecutar:** comprobar la salida descrita con un caso válido; repetir con estado/entrada inválidos y con un actor sin permiso/propiedad cuando corresponda. En operaciones monetarias o físicas, comparar saldos y movimientos antes/después, incluidos reintentos sólo si existe garantía de idempotencia.

**Implementación:** [RegistrarCliente](../../app/Interactors/Usuarios/Clientes/RegistrarCliente.php); [RegistrarClienteNuevo](../../app/Interactors/Usuarios/Clientes/RegistrarClienteNuevo.php); [ActualizarCliente](../../app/Interactors/Usuarios/Clientes/ActualizarCliente.php); [ActualizarDatosPersona](../../app/Interactors/Usuarios/Identidad/ActualizarDatosPersona.php); [VincularPersonaAUser](../../app/Interactors/Usuarios/Identidad/VincularPersonaAUser.php); [VincularPersonaExistenteAUser](../../app/Interactors/Usuarios/Identidad/VincularPersonaExistenteAUser.php)

**Pruebas relacionadas por referencia de clase (no ejecutadas en esta actualización):** [RegistrarClienteTest](../../tests/Feature/Usuarios/RegistrarClienteTest.php)

### USUARIOS-02 — Resolver conflicto de identidad

**Responsable y acceso:** Usuario; administrador autorizado; responsable de resolver conflictos de identidad. Aplican los controles de acceso indicados arriba según la acción.

**Disparador y entradas:** Conflicto, evidencia y tipo de resolución admitido.

**Secuencia:**

1. Revisar coincidencias.
2. elegir resolución permitida.
3. confirmar.
4. consultar vínculos finales.

**Salida y efecto:** Conflicto resuelto con la decisión del responsable.

**Excepciones y recuperación:** No fusionar personas automáticamente sólo por nombre; revisar cédula, correo y relaciones.

**Aceptación por ejecutar:** comprobar la salida descrita con un caso válido; repetir con estado/entrada inválidos y con un actor sin permiso/propiedad cuando corresponda. En operaciones monetarias o físicas, comparar saldos y movimientos antes/después, incluidos reintentos sólo si existe garantía de idempotencia.

**Implementación:** [ResolverConflictoIdentidad](../../app/Interactors/Usuarios/Identidad/ResolverConflictoIdentidad.php)

**Pruebas relacionadas por referencia de clase (no ejecutadas en esta actualización):** [ConflictoIdentidadTest](../../tests/Feature/Usuarios/ConflictoIdentidadTest.php)

### USUARIOS-03 — Credenciales, contraseña y Google

**Responsable y acceso:** Usuario; administrador autorizado; responsable de resolver conflictos de identidad. Aplican los controles de acceso indicados arriba según la acción.

**Disparador y entradas:** Usuario, credenciales o callback válido.

**Secuencia:**

1. Generar credenciales por proceso autorizado.
2. autenticar/cambiar contraseña.
3. procesar Google y resolver vínculo cuando aplique.

**Salida y efecto:** Acceso del usuario correspondiente; las operaciones de negocio siguen requiriendo permisos.

**Excepciones y recuperación:** Callback inválido, credenciales erróneas o identidad conflictiva; no exponer contraseñas en documentación/logs.

**Aceptación por ejecutar:** comprobar la salida descrita con un caso válido; repetir con estado/entrada inválidos y con un actor sin permiso/propiedad cuando corresponda. En operaciones monetarias o físicas, comparar saldos y movimientos antes/después, incluidos reintentos sólo si existe garantía de idempotencia.

**Implementación:** [GenerarCredencialesUsuario](../../app/Interactors/Usuarios/Credenciales/GenerarCredencialesUsuario.php); [CambiarContrasena](../../app/Interactors/Usuarios/Credenciales/CambiarContrasena.php); [ProcesarGoogleCallback](../../app/Interactors/Auth/ProcesarGoogleCallback.php)

**Pruebas relacionadas por referencia de clase (no ejecutadas en esta actualización):** Sin correspondencia nominal automática; aceptación de esta ficha pendiente. Esto no demuestra ausencia de otras pruebas.

### USUARIOS-04 — Roles y permisos

**Responsable y acceso:** Usuario; administrador autorizado; responsable de resolver conflictos de identidad. Aplican los controles de acceso indicados arriba según la acción.

**Disparador y entradas:** Rol y conjunto de permisos disponibles.

**Secuencia:**

1. Consultar permisos.
2. seleccionar alcance.
3. sincronizar.
4. comprobar acceso positivo y denegación por ruta directa.

**Salida y efecto:** Permisos persistidos; la verificación funcional exige pruebas por rol y acción.

**Excepciones y recuperación:** Permiso ausente, rol no autorizado o alcance incorrecto; ocultar menú no acredita protección del servidor.

**Aceptación por ejecutar:** comprobar la salida descrita con un caso válido; repetir con estado/entrada inválidos y con un actor sin permiso/propiedad cuando corresponda. En operaciones monetarias o físicas, comparar saldos y movimientos antes/después, incluidos reintentos sólo si existe garantía de idempotencia.

**Implementación:** [SincronizarPermisosRole](../../app/Interactors/Roles/SincronizarPermisosRole.php)

**Pruebas relacionadas por referencia de clase (no ejecutadas en esta actualización):** Sin correspondencia nominal automática; aceptación de esta ficha pendiente. Esto no demuestra ausencia de otras pruebas.

## Estados y puntos de entrada

Los estados se obtienen de los enums y modelos del dominio; los valores exactos y rutas están en los anexos enlazados. No todos los estados enumerados admiten transición directa entre sí.

## Requerimientos y documentación complementaria

[Requerimientos relacionados por ámbito (no equivalencia uno a uno)](../requerimientos/12_clientes_usuarios_seguridad.md)

[Matriz RF → documentación → evidencia pendiente](../auditoria/trazabilidad-requerimientos.md)
