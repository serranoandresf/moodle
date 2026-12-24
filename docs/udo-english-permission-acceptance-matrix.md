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

### P05 — Revisor académico

1. Matricular la cuenta de ensayo con un perfil UDO de lectura limitada; no usar Teacher ni Editing Teacher como atajo.
2. Comprobar que puede consultar únicamente las evidencias aprobadas para revisión.
3. Sin el rol específico `udo_certificate_approver`, intentar aprobar el módulo `CERT-APPROVAL`.
4. Asignar el rol únicamente en un módulo de aprobación ficticio y repetir la prueba.
5. Intentar calificar Writing, Speaking y Quiz de otros módulos.

**Aceptación:** sin el rol UDO no puede aprobar; con el rol solo puede calificar el módulo de aprobación expresamente asignado y no puede editar contenido ni calificar otras actividades.

### P06 — Separación de evaluador y aprobador

Comparar el usuario que registra las calificaciones finales de Writing/Speaking con el usuario que registra la aprobación. Revisar los registros de Assign, usuario modificador y marcas de tiempo. Repetir con un usuario que tenga más de un rol y con un usuario que sea Manager.

**Aceptación:** el evaluador y el aprobador son identidades distintas cuando la política exige doble control; una combinación de roles que permita a una sola persona evaluar y aprobar provoca fallo.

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

En la rama de seguridad candidata, `CERT-APPROVAL` y la actividad Custom Certificate permanecen con `visible=0` y `visibleoncoursepage=0` mientras cualquiera de los tres ajustes (`udo_certificate_release_enabled`, `udo_certificate_approval_roles_verified` y `udo_certificate_historical_issuance_verified`) no valga exactamente `1`. La emisión automática queda en cero. La actividad no se debe mostrar al estudiante ni emitir certificados durante esta fase.

**Aceptación pendiente:** en un curso de ensayo, confirmar que el estudiante no ve el módulo, que el personal de prueba puede revisar el módulo cuando la liberación de ensayo está activada y que las capacidades efectivas siguen protegidas. Los tres ajustes no se deben habilitar en producción antes de AP-01–AP-12 y de la verificación de emisión histórica.

## 4.1. Control técnico del rol de aprobación

El código actual no aplica todavía un rol dedicado ni overrides de `mod/assign:grade` en el módulo de aprobación. Moodle 5.2 concede por arquetipo esa capacidad a `teacher`, `editingteacher` y `manager`. Por ello no se debe tratar el texto de la actividad, su disponibilidad o la nota oculta como autorización real.

El diseño objetivo se describe en [udo-academic-approval-role-enforcement-design.md](udo-academic-approval-role-enforcement-design.md). La propuesta anterior de `CAP_PREVENT` queda retirada: Moodle 5.2 especifica que `PREVENT` no bloquea cuando otra función asignada al mismo usuario concede `ALLOW`. Para conservar Assign como puerta de aprobación, el ensayo debe aplicar `CAP_PROHIBIT` a los roles docentes, de evaluación y de administración que puedan calificar ese módulo, y permitir `CAP_ALLOW` únicamente al rol dedicado `udo_certificate_approver`. La identidad aprobadora debe tener acceso de lectura limitado y no acumular ninguno de los roles sujetos a prohibición. Una identidad con Teacher/Manager y rol UDO de aprobación debe seguir bloqueada. Si la institución necesita que una misma persona acumule esas funciones, se requiere un flujo de aprobación específico (por ejemplo, plugin local con capacidad propia y validación de identidad), no una excepción a la prohibición de Assign.

La documentación oficial: [Override permissions de Moodle 5.2](https://docs.moodle.org/502/en/admin/roles/override) y [Access API 5.2](https://moodledev.io/docs/5.2/apis/subsystems/access).

El superadministrador con `moodle/site:doanything` conserva capacidad de emergencia. Ningún override de módulo sustituye el control de esa identidad privilegiada; su uso debe ser excepcional y auditado.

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
