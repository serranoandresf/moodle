# Diseño de aprobación académica segura — Universidad del Oriente

**Fecha:** 17 de diciembre de 2026  
**Rama:** `qa/acceptance-closeout-2026-12-17`  
**Objetivo:** diseñar un visto bueno académico que ningún docente ordinario ni estudiante pueda otorgar y que solo pueda aprobarse después de que el alumno haya completado todas las evidencias exigidas.  
**Estado:** análisis técnico y propuesta; no implementado, no probado y no desplegado.

## 1. Dictamen

**La actividad actual de aprobación académica basada en Moodle Assignment no tiene todavía un flujo seguro completo para Revisor académico.** La combinación de capabilities y disponibilidad de actividad presenta una incompatibilidad que no se resuelve solo con un override de `mod/assign:grade`.

La actividad actual de sign-off depende de condiciones de finalización del estudiante. Moodle calcula la disponibilidad en función del usuario que está accediendo, no en función del alumno seleccionado por el revisor. Por tanto, el revisor que no cursa las seis unidades puede no ver la actividad que necesita calificar. Para abrirla necesitaría capacidad de ignorar las restricciones de disponibilidad; si se concede ese permiso, el sign-off Assignment puede quedar accesible antes de que el alumno complete los requisitos.

A la vez, la operación estándar de calificación de Assignment comprueba `mod/assign:grade`, pero el método `assign::save_grade()` no comprueba que el estudiante objetivo haya completado los prerequisitos de la aprobación. La comprobación de requisitos tiene que existir en el propio flujo de aprobación del servidor, antes de registrar el visto bueno.

**Decisión:** no intentar cerrar este riesgo únicamente con `PREVENT/ALLOW` y no liberar certificados usando el sign-off actual hasta rediseñar y probar el flujo.

## 2. Evidencia de Moodle 5.2 revisada

### 2.1 La calificación de Assignment es un permiso del contexto de actividad

En Moodle 5.2, `mod/assign:grade` está definido en contexto módulo (`CONTEXT_MODULE`) y sus arquetipos conceden permiso a `teacher`, `editingteacher` y `manager`.

El método `assign::can_grade()` comprueba `has_capability('mod/assign:grade', $this->context, $user)`. La ruta de guardado `assign::save_grade()` exige también `mod/assign:grade` y luego llama al proceso que aplica y persiste la nota del alumno. Ese método no valida la finalización de las otras actividades del alumno antes de aceptar la nota.

### 2.2 La disponibilidad de la actividad se resuelve para el usuario que la abre

El punto de entrada `mod/assign/view.php` usa `require_login($course, true, $cm)` antes de mostrar la tarea. La clase Moodle `cm_info` calcula `uservisible` para el usuario actual. En concreto, la actividad no es visible para ese usuario si no satisface sus condiciones de disponibilidad y carece de `moodle/course:ignoreavailabilityrestrictions`; si la actividad está oculta, requiere además `moodle/course:viewhiddenactivities`.

Esto significa que la disponibilidad de sign-off configurada con requisitos de finalización del alumno puede resultar inaccesible a un revisor que no ha cursado esas unidades.

### 2.3 Los overrides de capabilities tienen combinaciones no triviales

Moodle define:
- `CAP_ALLOW`: permite la capacidad y puede superar un `CAP_PREVENT` en otro rol.
- `CAP_PREVENT`: retira el permiso concedido a ese rol en el contexto, pero otro rol con `ALLOW` puede concederlo.
- `CAP_PROHIBIT`: es absoluto; ningún otro rol puede superar esa prohibición.

Un usuario con varios roles puede obtener una capacidad si uno de ellos la permite, salvo que intervenga un `PROHIBIT`. Así, un docente que además tenga el rol Revisor puede heredar `ALLOW` en el contexto de sign-off aunque su rol docente tenga `PREVENT`.

### 2.4 Consecuencia para la actividad actual

Si se asigna al Revisor `moodle/course:ignoreavailabilityrestrictions` en el módulo para permitirle abrir el sign-off antes de haber cursado las unidades, ese permiso también hace que el módulo sea visible aunque las condiciones del alumno objetivo no se hayan completado. Si además el Revisor tiene `mod/assign:grade`, la ruta de Assignment le permite registrar la nota de aprobación. La existencia del campo de calificación oculto y sin peso no corrige este problema.

No es seguro asumir que un profesor puede acceder al sign-off solo cuando el alumno objetivo está listo. Esa condición debe comprobarla el servidor con el ID del estudiante al que se va a aprobar.

## 3. Diseño recomendado: flujo de aprobación independiente del gradebook

Se recomienda un componente local de aprobación, por ejemplo `local_udo_certreview`, con una acción de revisión dedicada y una tabla de auditoría. La actividad Assignment actual no debe ser el mecanismo por el que el revisor entrega directamente un 100/100.

### 3.1 Cola de revisión

La interfaz de revisión lista estudiantes que:
- están matriculados y activos en el curso correspondiente;
- han completado los seis cuestionarios de unidad con el estado de finalización aprobatoria requerido;
- han completado y aprobado las seis tareas Writing con rúbrica y nota exigida;
- han aprobado el examen de logro objetivo;
- han completado y aprobado Writing final;
- han completado y aprobado Speaking final;
- cumplen cualquier requisito adicional específico de A1–C2.

La lista debe poder mostrar también expedientes pendientes, pero el botón **Aprobar** debe estar deshabilitado mientras falte cualquier evidencia.

### 3.2 Validación autoritativa en el servidor

Al recibir una solicitud de aprobación, el endpoint debe:
1. identificar al revisor desde la sesión Moodle; nunca confiar en un `reviewerid` enviado por el navegador;
2. comprobar una capability propia `local/udo_certreview:approve` en contexto del curso/nivel;
3. confirmar que el estudiante objetivo pertenece al mismo curso y tiene matrícula válida;
4. volver a leer desde la base de Moodle los estados actuales de las actividades requeridas, no confiar en la lista que mostró el navegador;
5. comprobar que las tareas con umbral de nota tengan estado de finalización aprobatoria, no solo entrega o vista;
6. verificar la revisión del estudiante objetivo, evitando mezclar avances de otros alumnos;
7. bloquear la aprobación si falta algún requisito o si el estado cambió entre la consulta y el guardado;
8. registrar una decisión inmutable y única por estudiante/curso/versión de política;
9. habilitar la condición de finalización del marcador de sign-off solo después de guardar la decisión válida.

La transacción debe utilizar bloqueo para evitar que dos revisores creen aprobaciones duplicadas. La cancelación/revocación posterior debe crear un nuevo registro de auditoría; no borrar ni sobrescribir silenciosamente la decisión anterior.

### 3.3 Registro de auditoría mínimo

La tabla de aprobación debe conservar:
- estudiante objetivo;
- curso/nivel y versión de la política de evaluación;
- revisor autenticado;
- resultado: aprobado/rechazado/devuelto para corrección;
- fecha y hora;
- referencia de las evidencias comprobadas;
- comentario/motivo y referencia del expediente;
- estado de revocación o sustitución con vínculo a la decisión anterior.

No guardar datos personales superfluos ni contenido íntegro de Writing/Speaking en la tabla de aprobación; las evidencias deben seguir en las actividades académicas originales.

### 3.4 Marcador de aprobación y finalización Moodle

La evidencia de aprobación debe guardarse en la tabla del componente local, pero el Custom Certificate necesita un requisito Moodle comprobable. La opción preferida es conservar una actividad marcador oculta, con seguimiento de finalización manual, dentro de las condiciones de disponibilidad del certificado y del criterio de finalización `ALL`.

La actividad no debe admitir una calificación directa:
- En el contexto de ese CM, configurar `mod/assign:grade = CAP_PROHIBIT` para impedir que cualquier rol use la pantalla Assignment estándar para conceder el sign-off.
- Configurar `moodle/course:togglecompletion = CAP_PROHIBIT` en el marcador para impedir que un alumno lo marque por sí mismo desde el endpoint estándar de Moodle.
- Ocultar el marcador a estudiantes y no ofrecerles un enlace directo. La cola de revisión vive en una página local independiente, protegida por `local/udo_certreview:approve`.
- El servicio del componente local registra la decisión y, tras comprobar los prerequisitos del alumno, llama a la API soportada `completion_info::update_state($cm, COMPLETION_COMPLETE, $studentid)` sobre el módulo con tracking manual. No debe actualizar `course_modules_completion` directamente ni llamar a `assign::save_grade()`.

Moodle 5.2 documenta que `completion_info::update_state()` acepta `COMPLETION_COMPLETE` y `COMPLETION_INCOMPLETE` para un evento manual; con `$override=false`, no usa la capability de override de un curso. El endpoint local, sin embargo, debe exigir su propia capability y volver a validar al estudiante objetivo. La UI nativa para marcar manualmente exige `moodle/course:togglecompletion`, por lo que el override absoluto en el marcador impide el autocumplimiento normal. Los administradores del sitio pueden tener capacidades de emergencia y deben tratarse fuera del flujo ordinario, con registro y auditoría.

Esta estrategia conserva el vínculo con el certificado mediante el ID del módulo y su completion state, sin usar la nota Assignment como autorización. Si el proyecto decide mantener el Assignment actual como marcador, debe cambiarlo a tracking manual y no permitir calificación directa; alternativamente, crear un marcador Page manual con el mismo papel de prerequisite.

### 3.5 Integración con el certificado

El Custom Certificate debe continuar bloqueado hasta que se cumplan:
- todas las actividades académicas exigidas;
- aprobación específica del estudiante por el flujo de Revisor;
- cualquier autorización institucional adicional que haya sido ratificada.

La actividad marcador debe ser uno de los requisitos de disponibilidad del certificado y de la finalización del curso en modo `ALL`. El plugin registra el sign-off y actualiza el estado de finalización mediante la API Moodle; **no debe modificar directamente la base de datos del gradebook ni forzar una nota de Assignment**.

Si un sign-off se revoca después de la emisión, la revocación requiere un procedimiento separado que también revoque/invalide la credencial publicada y su verificación. No asumir que poner el marcador en incompleto elimina un certificado PDF ya emitido.


### 3.6 Permisos y acceso

- Estudiante: no puede ver la cola, aprobar, rechazar ni consultar expedientes de otros.
- Docente ordinario: puede calificar Writing/Speaking asignados; no puede aprobar el sign-off ni acceder a la acción de Revisor.
- Revisor académico: puede ver la cola de su curso/nivel y enviar una decisión; el endpoint vuelve a comprobar todas las evidencias.
- Administrador del curso: no recibe aprobación automática por ser administrador de curso.
- Administrador de sitio: puede tener capacidad técnica de emergencia en Moodle; debe estar fuera del flujo ordinario, con MFA, motivo y auditoría independiente.

No conceder `moodle/course:ignoreavailabilityrestrictions` a un rol de Revisor como solución aislada. Si la página de cola necesita mostrarse aunque la actividad de marcador esté bajo disponibilidad, la cola debe ser una página de revisión independiente con permisos propios, no el Assignment oculto.

## 4. Pruebas obligatorias en staging

| Caso | Resultado esperado |
|---|---|
| Docente solo | Puede calificar tareas académicas asignadas; no puede aprobar el sign-off |
| Docente + Revisor | El acceso a la cola depende de la capability específica; no puede saltarse la validación de evidencias |
| Revisor sin rol docente | Puede aprobar solo expedientes completos del curso/nivel autorizado |
| Revisor consulta alumno incompleto | El servidor rechaza la aprobación aunque el navegador altere el botón |
| Alumno completa solo parte de los prerequisitos | Certificado sigue bloqueado |
| Alumno completo, sin decisión de Revisor | Certificado sigue bloqueado |
| Aprobación válida | Registra revisor, fecha, resultado, política y referencias |
| Dos revisores simultáneos | Una decisión efectiva; segunda petición detecta duplicado/conflicto |
| Revocación | Nueva entrada de auditoría; certificado deja de estar disponible según la política aprobada |
| Usuario con roles combinados | Resultado de capabilities exactamente documentado, sin bypass de requisitos |
| Administrador de sitio | Prueba excepcional separada y auditable, sin usarlo como test de alumno |

## 5. Decisión y bloqueos

- La actividad Assignment actual mantiene la aprobación manual 100/100 oculta y con peso cero, pero eso solo controla el gradebook.
- Un override de `mod/assign:grade` no resuelve el acceso del revisor a una tarea cuya disponibilidad está condicionada a la finalización del alumno.
- Otorgar `moodle/course:ignoreavailabilityrestrictions` al revisor permite el acceso, pero también evita que la disponibilidad actúe como bloqueo; la aprobación temprana debe impedirse por validación server-side independiente.
- No se implementó este nuevo flujo ni se asignaron capabilities en Moodle.
- La emisión de certificados sigue en **HOLD** hasta reemplazar o proteger el sign-off, probar los casos de staging y verificar el certificado de extremo a extremo.

## 6. Referencias oficiales Moodle 5.2

- [Capability mod/assign:grade — código Moodle 5.2](https://github.com/moodle/moodle/blob/MOODLE_502_STABLE/public/mod/assign/db/access.php)
- [Entrada Assign y require_login — código Moodle 5.2](https://github.com/moodle/moodle/blob/MOODLE_502_STABLE/public/mod/assign/view.php)
- [Guardar calificación y permiso mod/assign:grade — código Moodle 5.2](https://github.com/moodle/moodle/blob/MOODLE_502_STABLE/public/mod/assign/locallib.php)
- [uservisible y restricciones de disponibilidad — cm_info Moodle 5.2](https://github.com/moodle/moodle/blob/MOODLE_502_STABLE/public/course/classes/cm_info.php)
- [Access API Moodle 5.2](https://moodledev.io/docs/5.2/apis/subsystems/access)
- [Roles API Moodle 5.2](https://moodledev.io/docs/5.2/apis/subsystems/roles)
