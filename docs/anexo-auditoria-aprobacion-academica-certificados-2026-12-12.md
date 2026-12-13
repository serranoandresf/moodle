# Auditoría del control de aprobación académica del certificado

**Corte:** 12 de diciembre de 2026  
**Alcance:** lectura estática de la función que crea la aprobación académica, la capa común de calidad y la documentación de permisos Moodle. No se ha probado la matriz real de roles en el campus.

## 1. Configuración técnica que sí existe

La función `umi_english_certificate_ensure_academic_approval()` crea una tarea Assignment por nivel, con:
- código `UDO-ENG-{nivel}-CERT-APPROVAL`;
- sin entrega de estudiante ni adjuntos;
- nota máxima 100 y criterio de aprobación 100;
- disponibilidad condicionada a completar antes todas las actividades obligatorias;
- nota oculta en el gradebook del estudiante;
- peso de agregación cero y `weightoverride=1`;
- finalización automática solo si se registra nota aprobatoria;
- instrucción visible “Control interno del equipo académico” que indica que Coordinación Académica debe revisar evidencias y registrar 100/100 — APROBADO.

La capa `udo-english-certification-quality.php` vuelve a comprobar que el grade item tenga gradepass=100, agregación cero, ponderación fijada y hidden=1, y lo mantiene como requisito de finalización total del curso. Esto sí protege la nota de aprobación frente a la agregación académica del alumno y bloquea la emisión sin la marca.

## 2. Falta de restricción de quién puede aprobar

Aunque el comentario del código y la instrucción hablan de “revisor académico autorizado”/“Coordinación Académica”, la función:
- no crea un rol de revisor ni asigna usuarios a uno;
- no asigna ni revoca la capacidad `mod/assign:grade` en el contexto de esa actividad;
- no aplica un override de capacidades para permitir exclusivamente a un rol/usuario designado;
- no verifica que el calificador sea distinto del docente que calificó Writing/Speaking;
- no conserva en una política configurable el nombre/ID del aprobador que debe actuar para cada nivel.

La actividad usa permisos estándar de Moodle. La documentación de Moodle indica que `mod/assign:grade` permite ver entregas, comentar y calificar, y está permitido por defecto para Manager, Teacher y Non-editing teacher. Por tanto, en una configuración estándar, “solo revisor autorizado” es una instrucción organizativa, no una restricción técnica implementada por este constructor. Hay que inspeccionar además los overrides y roles efectivos del campus antes de asegurar exactamente quién puede aprobar.

**Consecuencia:** un usuario con capacidad de calificar la tarea puede potencialmente registrar el 100/100 y liberar el requisito del certificado, aunque no pertenezca a una instancia separada de Coordinación Académica. El código no impone separación de funciones entre calificación docente y aprobación institucional.

## 3. Visibilidad de la actividad interna

La actividad de aprobación se crea/actualiza con `visible=1` y `visibleoncoursepage=1`, con la disponibilidad de requisitos previos mostrada al estudiante. La nota del grade item está oculta, pero la actividad en el curso no está escondida. El estudiante puede ver el nombre “Aprobación académica final” y la instrucción de control interno (potencialmente en estado restringido), que no es una tarea que deba completar.

**Consecuencia:** no es una exposición de la nota administrativa, pero sí puede confundir al alumno y presentar en la secuencia de aprendizaje un proceso interno. La institución debe decidir si debe estar oculta para estudiantes y administradores de curso no autorizados, manteniendo el acceso del revisor para registrar la calificación.

## 4. Trazabilidad de la decisión

Moodle dispone de un informe Grade history que puede mostrar calificaciones revisadas, filtro de calificador y rango de fechas. Sin embargo, la propia documentación indica que el historial puede deshabilitarse o conservarse solo durante un periodo definido. El código UDO no fija ni comprueba el estado efectivo de ese historial ni la retención. Por tanto, no está acreditado que la decisión y cada rectificación permanezcan trazables durante el periodo que la institución necesita.

La evidencia mínima debe conservar: identidad del aprobador, fecha/hora, nivel/estudiante, motivo, versión del expediente, decisión, historial de cambios, persona que calificó Writing/Speaking y cualquier segundo revisor o apelación.

## 5. Controles requeridos antes de emitir certificados

1. Definir por política quién ejerce la aprobación: rol institucional de Coordinación Académica, persona nominada o comité con suplencia y delegación documentada.
2. Aplicar permisos por mínimo privilegio sobre la actividad; solo el rol/usuario aprobado debe tener `mod/assign:grade` para esa aprobación. Probar Manager, Teacher, Non-editing teacher, Student y administrador según los contextos reales; no asumir que ocultar la nota restringe la capacidad de calificar.
3. Definir separación de funciones: al menos decidir si el docente que calificó Writing/Speaking puede aprobar también el certificado o si se exige segundo revisor.
4. Decidir y comprobar si la actividad interna debe estar oculta para estudiantes; la nota administrativa debe seguir oculta y no ponderar la nota final.
5. Revisar Grade history, logs del curso, capacidad de consultar/exportar el historial, periodo de retención, responsable de custodia y respaldos.
6. Hacer pruebas con cuentas ficticias en staging: intento de aprobación por un docente ordinario, un no-editing teacher, un manager y el revisor designado; revisar estado del certificado y audit log tras cada acción.
7. Comprobar que el aprobador solo puede actuar cuando todos los requisitos previos están satisfechos y que un cambio/rectificación no deja el certificado sin trazabilidad.

## 6. Prueba de aceptación

Se añade E2E-31 para validar permisos reales de la aprobación institucional, visibilidad al alumno, separación de funciones y trazabilidad. E2E-21 mantiene la revisión más amplia de roles/capacidades. Estado: **Not run**.

## 7. Fuentes técnicas

- MoodleDocs 5.1, `mod/assign:grade`: permite comentar y calificar tareas; se concede por defecto a Manager, Teacher y Non-editing teacher: https://docs.moodle.org/501/en/Capabilities/mod/assign%3Agrade
- MoodleDocs 5.2, Grade history: el informe permite filtrar por estudiante, grade item, grader y fechas; puede deshabilitarse o limitarse su retención: https://docs.moodle.org/502/en/grade/report/history/index

Estas referencias documentan el comportamiento estándar del producto; la capacidad efectiva del campus solo puede establecerse con la matriz de permisos y ajustes de producción.

## 8. Estado

- Marca 100/100 oculta, sin peso y condicionada a requisitos: **confirmado en el código**.
- Restricción técnica a un revisor académico designado: **no implementada en código**.
- Separación de funciones: **no implementada ni ratificada**.
- Actividad interna visible en página del curso: **confirmado en el código**.
- Historial Grade history y retención efectiva: **No verificado**.
- No se emitieron certificados, ni se modificaron roles/permisos/grades/actividades del campus.
