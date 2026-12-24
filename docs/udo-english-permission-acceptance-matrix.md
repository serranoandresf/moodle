# UDO — Matriz de aceptación de permisos para evaluación y certificación

**Estado:** diseño y plan de pruebas. No implementado ni asignado a usuarios reales.  
**Ámbito:** cursos Moodle de inglés UDO-ENG-A1 a UDO-ENG-C2.  
**Entorno para ejecutar pruebas:** curso de ensayo aislado, con identidades ficticias. Nunca emitir certificados de ensayo en producción.

## 1. Objetivo de control

La misma persona no debe poder editar el contenido, calificar todas las destrezas y aprobar su propio resultado final sin una segunda revisión. La separación de funciones debe ser efectiva en Moodle, no depender únicamente del texto de una actividad o de una política informal.

La referencia de permisos es la capacidad efectiva en el contexto donde se realiza la acción. Moodle organiza permisos por contexto (sistema, categoría, curso y actividad), permite asignaciones de roles en contextos específicos y combina los permisos que hereda cada persona. La guía de Moodle indica que se debe comprobar la capacidad en el contexto concreto con `has_capability()`, en lugar de inferirla por el nombre del rol.

## 2. Cuentas de ensayo obligatorias

Crear cuentas ficticias separadas, con contraseñas generadas directamente en Moodle:

| Alias de ensayo | Función | Identidad separada |
|---|---|---|
| UDO-TEST-STUDENT | Estudiante | Sí |
| UDO-TEST-CONTENT | Responsable de contenidos | Sí |
| UDO-TEST-EVALUATOR-W | Evaluador de Writing | Sí |
| UDO-TEST-EVALUATOR-S | Evaluador de Speaking | Sí |
| UDO-TEST-APPROVER | Aprobador académico de certificado | Sí |
| UDO-TEST-RECTOR-READ | Consulta institucional | Sí |

No se deben reutilizar la cuenta administradora ni una cuenta matriculada como estudiante que conserve privilegios globales. Las cuentas de prueba se deben eliminar o suspender al finalizar, y las notas/certificados ficticios se deben identificar como ensayo.

## 3. Matriz de permisos esperados

| Función | Contexto de asignación | Puede hacer | Debe tener denegado |
|---|---|---|---|
| Estudiante | Matrícula normal en el curso | Consultar material, intentar cuestionarios, entregar actividades propias y consultar sus resultados permitidos | Calificar cualquier tarea; calificar cuestionarios; aprobar el control académico; ver calificaciones ocultas de otras personas |
| Responsable de contenidos | Curso o categoría que administra | Editar recursos, lecciones, páginas, instrucciones y configuración pedagógica autorizada | Calificar Assign o Quiz; registrar aprobación de certificado |
| Evaluador de Writing | Cada actividad Writing asignada, una por una | Revisar y calificar únicamente entregas Writing designadas; registrar rúbrica y retroalimentación | Calificar Speaking si no fue designado; calificar otras tareas; editar el curso; aprobar el certificado |
| Evaluador de Speaking | Cada actividad Speaking asignada, una por una | Registrar la observación oral en vivo y calificar únicamente la actividad asignada | Calificar Writing si no fue designado; aprobar certificado; editar el curso |
| Aprobador académico | Solo el módulo `UDO-ENG-{nivel}-CERT-APPROVAL` de cada curso autorizado | Registrar la decisión final de aprobación en el control académico asignado | Calificar Writing/Speaking; editar actividades o claves; aprobar otro nivel; administrar usuarios o roles |
| Rectorado / consulta | Categoría o contexto institucional de lectura | Consultar avance, indicadores y expedientes autorizados | Modificar contenido, calificar o emitir/aprobar certificados |
| Superadministrador | Sistema | Administración técnica excepcional y auditada | No realizar evaluación rutinaria ni sustituir el proceso académico |

**Principio para el evaluador:** no asignar el rol estándar Teacher ni Non-editing Teacher en el contexto completo del curso cuando se pretende limitar su calificación. La documentación de Moodle 5.2 describe que Teacher puede gestionar actividades y calificar módulos, y Non-editing Teacher también puede calificar. Deben crearse roles UDO de mínimo privilegio y concederse a nivel de módulo las capacidades estrictamente necesarias.

**Capacidades a verificar, no a presumir:**
- `mod/assign:grade`: verificar únicamente en los módulos Assign que correspondan al rol.
- `mod/quiz:grade`: denegada para los perfiles de estudiante, editor, evaluador de tareas abiertas y aprobador, salvo una delegación específica futura y aprobada.
- `moodle/course:manageactivities`: permitido al responsable de contenidos en el curso autorizado; denegado a evaluadores y aprobadores.
- `moodle/grade:viewhidden`: no conceder a estudiantes. La necesidad de consulta de notas ocultas para rectorado o aprobación se define de forma separada y mínima.

La lista anterior es una guía de pruebas. Moodle puede requerir otras capacidades auxiliares para una pantalla o flujo particular; estas se deben descubrir en el entorno de ensayo y revisar una por una, no conceder roles amplios para hacer desaparecer errores de permisos.

## 4. Pruebas negativas y positivas

### P01 — Estudiante

1. Matricular UDO-TEST-STUDENT con rol Student.
2. Intentar abrir entregas, cuestionarios y el módulo de aprobación.
3. Confirmar que puede realizar únicamente sus actividades propias.
4. Intentar acceder a la pantalla de calificación de Assign y Quiz por la interfaz y mediante URL directa.
5. Confirmar `has_capability('mod/assign:grade', context_module::instance($cmid), $student)` = false para todos los módulos del curso.
6. Confirmar `has_capability('mod/quiz:grade', context_module::instance($cmid), $student)` = false para todos los cuestionarios.
7. Guardar capturas y eventos de auditoría de los resultados negativos.

**Aceptación:** ninguna calificación puede ser creada, cambiada o aprobada por el estudiante.

### P02 — Responsable de contenidos

1. Asignar el rol UDO de contenidos en un curso de ensayo.
2. Crear o editar una página y modificar una instrucción de una actividad de prueba.
3. Abrir una entrega pendiente y probar la calificación.
4. Comprobar las capacidades en contexto de cada módulo, no solo en el contexto del curso.

**Aceptación:** puede mantener contenidos, pero no puede calificar Assign/Quiz ni completar el control de aprobación.

### P03 — Evaluador de Writing

1. Asignar el rol solo a un módulo Writing.
2. Calificar la entrega ficticia con rúbrica y guardar retroalimentación.
3. Intentar calificar otra tarea Writing no asignada, una tarea Speaking y el módulo `CERT-APPROVAL`.
4. Verificar la capacidad efectiva en cada contexto.

**Aceptación:** califica solo el módulo designado; todos los demás intentos se rechazan.

### P04 — Evaluador de Speaking

1. Registrar una observación oral ficticia en vivo, con fecha, duración, identidad del evaluador y notas de rúbrica.
2. Calificar la actividad Speaking asignada.
3. Intentar calificar Writing, Quiz y el control de aprobación.

**Aceptación:** califica únicamente el Speaking designado y no puede aprobar el certificado.

### P05 — Aprobador académico

1. Mantener una identidad distinta de quienes calificaron Writing y Speaking.
2. Verificar el expediente completo, incluida evidencia de Writing y observación oral.
3. Marcar `100/100` solo si la revisión institucional lo autoriza.
4. Intentar calificar Writing/Speaking y modificar contenido.

**Aceptación:** puede actuar solo en el módulo de aprobación asignado; no puede calificar el trabajo del estudiante ni editar el curso.

### P06 — Separación de evaluador y aprobador

Comparar el usuario que registra la calificación en los registros de Assign con el usuario que registra la aprobación final. Confirmar que no son la misma identidad cuando la política académica exige doble control. Guardar los identificadores internos, fecha y resultado en el expediente de ensayo.

**Aceptación:** evaluador y aprobador son personas distintas; una combinación de roles accidental que permita a una sola persona calificar y aprobar provoca fallo de la prueba.

### P07 — No emisión con requisitos incompletos

Probar por separado:
- un cuestionario de unidad sin aprobar;
- una entrega Writing pendiente;
- una entrega Writing con nota inferior al umbral configurado;
- el cuestionario final por debajo del umbral;
- Writing final sin nota aprobatoria;
- Speaking final sin evidencia oral o sin nota aprobatoria;
- aprobación académica ausente o inferior a 100/100.

**Aceptación:** el certificado no puede emitirse en ninguno de esos escenarios.

### P08 — Emisión y verificación de ensayo

Solo en un curso de ensayo:
1. Completar requisitos ficticios con resultados aprobados.
2. Registrar aprobación por la identidad autorizada.
3. Confirmar emisión de un único PDF con nombre, nivel, fecha y código único.
4. Escanear el QR y comprobar el código en la página pública.
5. Repetir la consulta con código inexistente y confirmar que no revela otros certificados ni un directorio de estudiantes.

**Aceptación:** el certificado se emite únicamente tras todos los controles; la verificación devuelve solo el registro solicitado.

### P09 — Visibilidad del control académico

El constructor actual mantiene el módulo `CERT-APPROVAL` con `visible=1` y `visibleoncoursepage=1`; sus condiciones de disponibilidad lo bloquean y muestran las condiciones previas. El ítem de calificación está oculto, pero eso no equivale a ocultar la actividad.

**Aceptación pendiente de decisión:** Rectorado debe aprobar si el estudiante debe ver un control bloqueado o si debe desaparecer de su página. Probar la experiencia de estudiante y de aprobador antes de publicar el curso. No cambiar esa configuración en producción como parte de una auditoría estática.

## 5. Evidencias que debe conservar el expediente de prueba

- Identificador del curso y del módulo probado.
- Alias de cuenta de ensayo, rol asignado y contexto exacto de asignación.
- Resultado de `has_capability()` para la capacidad y contexto correspondientes.
- Resultado de la acción en interfaz (permitida/rechazada).
- Identidad del evaluador y aprobador, con marcas de tiempo.
- Estado de finalización, calificaciones y emisión del certificado ficticio.
- Capturas de pantalla sin datos personales reales.
- Versión de Moodle, fecha de ejecución y responsable de la prueba.

## 6. Criterios de bloqueo

No habilitar certificados a estudiantes ordinarios hasta que P01–P09 tengan evidencia satisfactoria, exista una política institucional que defina recuperaciones, apelaciones y doble revisión, y se haya validado la separación real de identidades. Si una prueba da un permiso más amplio del previsto, corregir el rol o asignación y repetir la batería completa de pruebas negativas.

## 7. Referencias técnicas

- Moodle 5.2 Roles API: https://moodledev.io/docs/5.2/apis/subsystems/roles
  - Describe roles, capacidades, contextos y el alcance de los perfiles Teacher y Non-editing Teacher.
  - Explica que `PROHIBIT` es una denegación absoluta que no se puede sobreescribir con un permiso más específico.
- Moodle 5.2 Access API: https://moodledev.io/docs/5.2/apis/subsystems/access
  - Define el árbol de contextos y recomienda comprobar las capacidades efectivas en el contexto adecuado mediante `has_capability()`.
- Moodle 5.2 Enrolment API: https://moodledev.io/docs/5.2/apis/subsystems/enrol
  - Distingue la matrícula del usuario de las asignaciones de rol en los distintos contextos.

**Advertencia:** esta matriz define la aceptación pendiente. No significa que los roles UDO ya existan, que las personas estén asignadas o que se hayan pasado las pruebas.
