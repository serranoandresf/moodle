# UDO — Diseño de autorización del control de aprobación académica

**Estado:** diseño técnico de mínimo privilegio; todavía no implementado ni probado en Moodle.  
**Ámbito:** actividades `UDO-ENG-{nivel}-CERT-APPROVAL` de A1, A2, B1, B2, C1 y C2.

## 1. Hallazgo en el código actual

El control académico se implementa como una actividad Assign sin entrega, con calificación de 100/100, nota oculta del gradebook y peso cero. Su disponibilidad depende de que estén completas las actividades obligatorias. Eso protege el orden de finalización, pero **no identifica por sí solo quién puede calificarla**.

Moodle 5.2 declara `mod/assign:grade` como permitida por defecto para los arquetipos `teacher`, `editingteacher` y `manager`. El constructor de certificado no crea por ahora un rol UDO de aprobación ni aplica overrides en el contexto del módulo. Por tanto, un usuario que herede `mod/assign:grade` por un rol estándar puede potencialmente registrar la aprobación cuando la actividad esté disponible.

La actividad oculta o la calificación oculta no sustituyen una restricción de capacidad. En la rama de seguridad actual, el módulo permanece oculto y la emisión automática deshabilitada; esa condición debe mantenerse mientras la autorización no esté probada.

## 2. Diseño objetivo

### Rol de aprobación

Crear un rol específico con identificador estable:
- nombre: `Revisor académico UDO — aprobación de certificado`;
- shortname: `udo_certificate_approver`;
- contexto permitido de asignación: solo `CONTEXT_MODULE`;
- capacidad de escritura: `mod/assign:grade` únicamente en el módulo `CERT-APPROVAL` al que el revisor esté expresamente asignado;
- sin `moodle/course:manageactivities`, `moodle/site:config`, `moodle/role:assign`, `mod/quiz:grade` ni permisos administrativos;
- la asignación se realiza por un administrador autorizado, con expediente y motivo, nunca mediante autoasignación del evaluador.

El rol que permite consultar el curso y revisar evidencias debe ser separado y de solo lectura. No se debe usar el arquetipo estándar `teacher` o `editingteacher` como atajo. Las capacidades mínimas para ver Writing, Speaking, intentos y resultados se determinarán en el curso de ensayo; se concederán por módulo y se comprobarán con `has_capability()`.

### Restricción efectiva por actividad

Moodle combina los permisos de todos los roles que tiene una persona. Según la documentación oficial de Moodle 5.2, `CAP_PREVENT` **no deniega** una capacidad cuando otra función asignada al mismo usuario la permite; en un conflicto entre `ALLOW` y `PREVENT`, gana `ALLOW`. `CAP_PROHIBIT` sí es una denegación absoluta y no puede ser superada por otra función. Por tanto, la propuesta anterior de usar `CAP_PREVENT` para bloquear a Teacher/Manager era incorrecta y queda expresamente retirada.

Para conservar la actividad Assign como control de aprobación, el diseño de ensayo debe ser cerrado por defecto:

1. Crear `udo_certificate_approver`, asignable exclusivamente en `CONTEXT_MODULE`, con `mod/assign:grade = CAP_ALLOW` solo en cada módulo `CERT-APPROVAL` expresamente autorizado.
2. Crear una función separada de lectura limitada, `udo_certificate_reviewer_read`, para consultar las evidencias autorizadas. No debe conceder `mod/assign:grade`, edición de curso, gestión de roles ni calificación de cuestionarios.
3. En el contexto de cada módulo `CERT-APPROVAL`, identificar todos los roles distintos del rol UDO que puedan conceder `mod/assign:grade`. Aplicar `CAP_PROHIBIT` a esos roles y comprobar la resolución efectiva. Incluir, como mínimo, `teacher`, `editingteacher`, `manager` y los roles UDO de evaluación que tengan capacidad de calificar Assign.
4. Asignar el rol de aprobación únicamente a una identidad institucional designada que tenga el rol de lectura limitado y que **no** tenga roles docentes, de evaluación, de edición o de administración que queden sujetos a `CAP_PROHIBIT`. Una persona que sea evaluadora de Writing/Speaking no puede también ser aprobadora de ese expediente.
5. Probar combinaciones reales de roles con `has_capability('mod/assign:grade', $context, $user)`, por la interfaz y mediante URL directa. La aceptación depende de la capacidad efectiva del usuario, no de que el rol aislado muestre `ALLOW`.
6. Volver a ejecutar la revisión de roles si cambia cualquier asignación, arquetipo, rol personalizado u override. El interruptor de emisión debe permanecer cerrado si aparece un rol no revisado o si la combinación efectiva difiere de la matriz aprobada.

**Regla de conflicto importante:** si una misma persona tiene `teacher` y `udo_certificate_approver`, el `CAP_PROHIBIT` del rol Teacher prevalece y la persona debe quedar bloqueada. No se debe retirar esa prohibición para “hacer funcionar” la cuenta. Se designa otra identidad separada o se sustituye el mecanismo Assign por una acción de aprobación propia de un plugin institucional que compruebe su capacidad específica y que el aprobador sea distinto de los evaluadores.

El uso de `CAP_PROHIBIT` puede restringir también a un Manager o a una cuenta privilegiada en ese módulo. La cuenta de superadministrador y cualquier excepción administrativa deben probarse expresamente; no se consideran prueba positiva de que el rol ordinario de aprobación funcione. Si el bypass administrativo impide garantizar el control, el visto bueno debe pasar a un flujo específico con auditoría, no a la calificación normal de Assign.

Las APIs Moodle 5.2 revisadas incluyen `create_role()`, `set_role_contextlevels()`, `assign_capability()`, `role_change_permission()`, `get_roles_with_cap_in_context()` y `role_assign()`. Su uso no se ha implementado ni probado en Moodle real. Referencias: [Moodle 5.2 Override permissions](https://docs.moodle.org/502/en/admin/roles/override), [Roles API](https://moodledev.io/docs/5.2/apis/subsystems/roles) y [Access API](https://moodledev.io/docs/5.2/apis/subsystems/access).

## 3. Separación de responsabilidades

- Evaluador Writing: puede calificar solamente las actividades Writing asignadas.
- Evaluador Speaking: puede calificar solamente la actividad Speaking asignada y documentar observación oral en vivo.
- Revisor académico: consulta el expediente y registra únicamente el visto bueno 100/100 en el módulo de aprobación.
- Responsable de contenidos: puede mantener recursos, pero no calificar ni aprobar.
- Rectorado: consulta autorizada; no sustituye al evaluador ni al aprobador.
- Superadministrador: conserva el acceso técnico de emergencia de Moodle. La capacidad global `moodle/site:doanything` puede permitir eludir controles de módulo; debe tratarse como excepción de break-glass, registrar los accesos y no usarse para evaluación rutinaria.

El evaluador final de Writing/Speaking y el aprobador no deben ser la misma persona cuando la política institucional exija doble control. Moodle no garantiza esa separación solo por crear dos roles: el registro debe auditar las identidades que guardaron las calificaciones.

## 4. Pruebas de aceptación ampliadas

Ejecutar en seis cursos de ensayo o en un banco de pruebas reproducible:

| Caso | Identidades/permisos | Resultado esperado |
|---|---|---|
| AP-01 | Estudiante ordinario | No puede calificar ni abrir el formulario de aprobación. |
| AP-02 | Responsable de contenidos | Puede editar contenido autorizado, no calificar ni aprobar. |
| AP-03 | Teacher a nivel de curso, sin rol UDO de aprobación | Puede calificar únicamente las tareas para las que fue designado; no el control académico. |
| AP-04 | Editing teacher o Manager, sin rol UDO de aprobación | No puede calificar el control académico por herencia estándar. |
| AP-05 | Revisor académico con acceso de solo lectura al curso, sin rol de aprobación | Puede consultar la evidencia permitida, no aprobar. |
| AP-06 | Revisor académico con rol UDO asignado a un único módulo de aprobación | Puede calificar ese módulo y ningún otro Assign/Quiz. |
| AP-07 | Mismo usuario con rol Teacher/Editing teacher/Manager más rol UDO de aprobación | Debe quedar bloqueado por `CAP_PROHIBIT`; no se retira la prohibición para habilitar esa cuenta. |
| AP-08 | Evaluador Writing/Speaking con rol UDO de aprobación añadido | Debe quedar bloqueado por la prohibición en el módulo de aprobación; el expediente se asigna a otra identidad. |
| AP-09 | Usuario con `moodle/site:doanything` | Se documenta la excepción administrativa; no se interpreta como prueba positiva del rol UDO. |
| AP-10 | Reejecución idempotente del constructor | No duplica roles, overrides ni asignaciones; no elimina asignaciones administrativas legítimas. |
| AP-11 | Actividad escondida por el interruptor de liberación | No emite automáticamente ni aparece a estudiantes; al habilitarse para la prueba, los permisos del módulo siguen siendo efectivos. |
| AP-12 | Intento directo por URL y acción desde interfaz | El acceso y la calificación obedecen exactamente a las mismas capacidades. |

**Aceptación de liberación:** AP-01 a AP-12 deben quedar documentadas con identidades ficticias. La prueba positiva corresponde solo a una identidad de aprobación separada, con lectura limitada y sin roles docentes/de evaluación/administrativos prohibidos. Cualquier identidad protegida que logre calificar —incluso si también recibe `udo_certificate_approver`— hace fallar el control y mantiene deshabilitada la emisión.

## 5. Límites y decisiones institucionales

- No se asigna el rol a personas reales en esta revisión.
- No se crea una lista de aprobadores sin designación formal del Rectorado.
- Las capacidades de consulta de rúbricas, evidencias y notas por parte de Rectorado/revisión deben aprobarse antes de concederlas.
- No se cambian roles globales ni permisos de producción durante la auditoría.
- No se permite que el mismo usuario acumule una función protegida por `CAP_PROHIBIT` y el rol de aprobación. La identidad aprobadora debe ser independiente del equipo que califica y administra.
- Los tres ajustes `udo_certificate_release_enabled`, `udo_certificate_approval_roles_verified` y `udo_certificate_historical_issuance_verified` deben permanecer ausentes o distintos de `1` hasta concluir AP-01–AP-12, las pruebas de emisión histórica y la restauración de respaldo. La aplicación debe establecer los dos reconocimientos antes del interruptor principal.
