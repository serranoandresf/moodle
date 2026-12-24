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

### Overrides por actividad

Para cada módulo de aprobación:
1. Identificar, mediante `get_roles_with_cap_in_context()`, los roles que efectivamente heredarían `mod/assign:grade` en ese módulo.
2. Aplicar `CAP_PREVENT` a cada rol estándar o heredado distinto del rol UDO de aprobación, en el contexto específico del módulo.
3. Aplicar `CAP_ALLOW` a `udo_certificate_approver` solo en ese módulo.
4. Volver a calcular permisos efectivos y comprobar que los roles no autorizados no pueden calificar, y que el rol UDO sí puede.
5. No usar `CAP_PROHIBIT` para esta barrera: es una denegación absoluta que no puede ser superada por el rol de aprobación. `CAP_PREVENT` afecta al rol concreto, mientras que `CAP_ALLOW` del rol autorizado puede habilitar la acción en el mismo contexto cuando la combinación de roles lo permite.

Las APIs Moodle 5.2 revisadas incluyen `create_role()`, `set_role_contextlevels()`, `assign_capability()`, `role_change_permission()`, `get_roles_with_cap_in_context()` y `role_assign()`. Sus efectos se deben probar en Moodle real antes de invocar el helper desde `udo-configure.php`.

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
| AP-07 | Mismo usuario con rol estándar Teacher más rol UDO de aprobación en el módulo | Puede aprobar solo el módulo autorizado; comprobar el resultado real del conflicto ALLOW/PREVENT. |
| AP-08 | Evaluador Writing/Speaking además de usuario con curso | No puede aprobar su propio expediente; el sistema registra identidad y hora de cada operación. |
| AP-09 | Usuario con `moodle/site:doanything` | Se documenta la excepción administrativa; no se interpreta como prueba positiva del rol UDO. |
| AP-10 | Reejecución idempotente del constructor | No duplica roles, overrides ni asignaciones; no elimina asignaciones administrativas legítimas. |
| AP-11 | Actividad escondida por el interruptor de liberación | No emite automáticamente ni aparece a estudiantes; al habilitarse para la prueba, los permisos del módulo siguen siendo efectivos. |
| AP-12 | Intento directo por URL y acción desde interfaz | El acceso y la calificación obedecen exactamente a las mismas capacidades. |

**Aceptación de liberación:** AP-01 a AP-12 deben quedar documentadas con identidades ficticias. Si un usuario con Teacher/Manager puede calificar la aprobación sin el rol UDO, el control falla y la emisión sigue deshabilitada.

## 5. Límites y decisiones institucionales

- No se asigna el rol a personas reales en esta revisión.
- No se crea una lista de aprobadores sin designación formal del Rectorado.
- Las capacidades de consulta de rúbricas, evidencias y notas por parte de Rectorado/revisión deben aprobarse antes de concederlas.
- No se cambian roles globales ni permisos de producción durante la auditoría.
- Los tres ajustes `udo_certificate_release_enabled`, `udo_certificate_approval_roles_verified` y `udo_certificate_historical_issuance_verified` deben permanecer ausentes o distintos de `1` hasta concluir AP-01–AP-12, las pruebas de emisión histórica y la restauración de respaldo. La aplicación debe establecer los dos reconocimientos antes del interruptor principal.
