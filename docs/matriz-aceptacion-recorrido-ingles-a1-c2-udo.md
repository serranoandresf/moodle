# Matriz maestra de aceptación — Programa de Inglés UDO A1–C2

**Versión:** 1.0  
**Fecha:** 22 de diciembre de 2026  
**Base revisada:** rama `main`, commit `95adba103ac3472f0f61ab65f1ef453712ff624e`, más los protocolos de auditoría A1 y del programa de inglés.  
**Naturaleza:** especificación y auditoría estática del código. No es un acta de pruebas ejecutadas en producción ni una aprobación académica o legal.

## 1. Dictamen de esta revisión

**El recorrido A1–C2 todavía no puede declararse validado.** Hay seis cursos y constructores para los seis niveles; el código incluye controles de secuencia dentro de las unidades, cuestionarios, tareas de escritura, evaluación oral final y aprobación académica para los certificados internos. Sin embargo, la inspección descubre tres condiciones que impiden dar por válida la ruta completa:

1. **No se encontró un control técnico entre cursos** que impida a un estudiante abrir o matricularse en A2 sin haber aprobado A1, B1 sin A2, etc. Las restricciones que aparecen en los constructores son principalmente restricciones de actividades dentro de cada curso.
2. En **A2–C2**, las seis tareas de Writing por unidad completan por envío de la entrega (`completionsubmit=1`), no por demostrar una nota aprobatoria. Las rúbricas existen para retroalimentación, pero el envío no equivale a un PASS.
3. En **A2–C2**, la prueba objetiva final de 15 preguntas tiene finalización por intento (`completionminattempts=1`) y no por nota mínima (`completiongradeitemnumber=null`, `completionpassgrade=0`). Por tanto, el criterio técnico de actividad no demuestra por sí solo que se haya aprobado esa prueba. En cambio, el helper compartido sí establece 11,2/16 como nota mínima para las tareas finales de Writing y Speaking; falta validar este comportamiento con una cuenta estudiante y una cuenta docente en producción.

El certificado por nivel incluye un control de aprobación académica explícita, oculto al estudiante, con calificación administrativa 100/100 y peso cero. Esa salvaguarda es útil, pero no reemplaza reglas de aprobación objetivas y probadas en cada componente. El sistema tampoco acredita una certificación externa MCER/CEFR, IELTS o TOEFL.

**Límite de la evidencia:** los checks de integridad de los constructores y la lectura del código describen lo programado. No prueban la experiencia de un usuario estudiante ordinario, el comportamiento real de la instancia de producción, el guardado entre dispositivos ni la correcta emisión de certificados.

## 2. Identidad y estructura de la ruta

| Orden | Nivel | Código del curso | ID Moodle observado en auditoría | Unidades |
|---:|---|---|---:|---|
| 1 | A1 — Inicial | `UDO-ENG-A1` | 3 | 1–6 |
| 2 | A2 — Elemental | `UDO-ENG-A2` | 4 | 7–12 |
| 3 | B1 — Intermedio | `UDO-ENG-B1` | 5 | 13–18 |
| 4 | B2 — Intermedio alto | `UDO-ENG-B2` | 6 | 19–24 |
| 5 | C1 — Avanzado | `UDO-ENG-C1` | 7 | 25–30 |
| 6 | C2 — Dominio avanzado | `UDO-ENG-C2` | 8 | 31–36 |

Los IDs son los observados en la auditoría anterior y deben volver a consultarse en la instancia antes de cualquier operación. No deben usarse como constantes sin comprobar el `idnumber` del curso.

## 3. Estado encontrado en el código por nivel

Estados empleados:
- **Estructura en código:** el constructor define el elemento y sus verificaciones de integridad.
- **No probado en producción:** falta ejecutar el caso con roles reales y conservar evidencia.
- **Bloqueo académico/técnico:** la regla actualmente definida no demuestra aprobación suficiente para progresión.

| Nivel | Contenido y secuencia interna encontrada | Evaluación final y destrezas | Bloqueos relevantes |
|---|---|---|---|
| A1 | Seis cuestionarios de unidad; secuencia interna condiciona el siguiente bloque al cuestionario previo y a la entrega de Writing de la unidad anterior. | Prueba objetiva de logro de 15 preguntas con umbral técnico de 75%; Writing y Speaking finales con revisión docente y referencia de aprobación 11,2/16. Speaking de unidad es auto-práctica, no evaluación. | Los Writing de unidad registran recepción de la entrega, no aprobación. Falta prueba real con estudiante/docente. Los audios y la cobertura fuente requieren validación operativa y editorial. |
| A2 | Seis cuestionarios de 12 preguntas, referencia de 70%; páginas, cuestionarios y Writing se restringen en secuencia dentro del curso. | Prueba objetiva final de 15 preguntas; Writing y Speaking finales con rúbricas, calificación docente y umbral compartido configurado de 11,2/16 (70%). | Las tareas Writing de unidad completan por envío, no por PASS. La prueba objetiva final completa por intento, no por nota aprobatoria. Pruebas reales pendientes. |
| B1 | Seis cuestionarios de 12 preguntas, referencia de 70%; secuencia interna basada en cuestionario y entrega de Writing previos. | Prueba objetiva final de 15 preguntas; Writing y Speaking finales con rúbricas, calificación docente y umbral compartido configurado de 11,2/16 (70%). | Las tareas Writing de unidad completan por envío, no por PASS. La prueba objetiva final completa por intento, no por nota aprobatoria. Pruebas reales pendientes. |
| B2 | Seis cuestionarios de 12 preguntas, referencia de 70%; secuencia interna basada en cuestionario y entrega de Writing previos. | Prueba objetiva final de 15 preguntas; Writing y Speaking finales con rúbricas, calificación docente y umbral compartido configurado de 11,2/16 (70%). | Las tareas Writing de unidad completan por envío, no por PASS. La prueba objetiva final completa por intento, no por nota aprobatoria. Pruebas reales pendientes. |
| C1 | Seis cuestionarios de 12 preguntas, referencia de 70%; secuencia interna basada en cuestionario y entrega de Writing previos. | Prueba objetiva final de 15 preguntas; Writing y Speaking finales con rúbricas, calificación docente y umbral compartido configurado de 11,2/16 (70%). | Las tareas Writing de unidad completan por envío, no por PASS. La prueba objetiva final completa por intento, no por nota aprobatoria. Pruebas reales pendientes. |
| C2 | Seis cuestionarios de 12 preguntas, referencia de 70%; secuencia interna basada en cuestionario y entrega de Writing previos. | Prueba objetiva final de 15 preguntas; Writing y Speaking finales con rúbricas, calificación docente y umbral compartido configurado de 11,2/16 (70%). | Las tareas Writing de unidad completan por envío, no por PASS. La prueba objetiva final completa por intento, no por nota aprobatoria. Pruebas reales pendientes. |

### Interpretación de la secuencia interna

La restricción de “haber enviado Writing” se puede usar como requisito de participación o recepción de evidencia. **No debe llamarse aprobación de Writing**. Para que contribuya a promoción académica debe existir una calificación docente aprobatoria, con rúbrica, umbral autorizado, retroalimentación y registro verificable.

Las páginas de Speaking de práctica no recogen grabaciones ni tienen calificación. Esto es aceptable como práctica autónoma, pero nunca puede contarse como evidencia de dominio oral. La evaluación final oral debe realizarse y calificarse por un docente autorizado con una evidencia trazable.

## 4. Control de certificados por nivel

El constructor de certificados define seis credenciales internas, una por curso. Su lista de requisitos incluye, por nivel, los seis cuestionarios de unidad, las seis actividades de Writing de unidad, la prueba final objetiva, el Writing final y el Speaking final. A1 incluye además el cuestionario de repaso `Q-FINAL`. El helper compartido de evaluación final establece `gradepass=11.2` sobre 16 para Writing y Speaking finales y finalización basada en calificación; las validaciones de los constructores A2–C2 comprueban que haya rúbrica y finalización por calificación, pero no afirman en sus propias aserciones el valor del umbral. Este valor también requiere ratificación académica y prueba real.

También crea una actividad de aprobación académica interna:
- solo se debe registrar 100/100 cuando coordinación haya revisado las evidencias;
- el ítem se oculta al estudiante y tiene peso cero;
- el certificado queda disponible cuando sus actividades requeridas y la aprobación interna se completan;
- el documento se describe como constancia/certificado institucional de finalización, no como acreditación externa MCER/IELTS/TOEFL.

**Riesgo por corregir:** si una actividad requerida se completa por envío o por intento, el certificado depende en exceso de que el revisor detecte el incumplimiento al dar el visto bueno. La política debe exigir reglas automáticas de aprobado donde corresponda y conservar revisión humana para las destrezas abiertas. La aprobación administrativa no debe ser un reemplazo opaco de notas faltantes.

## 5. Requisito nuevo: cinco transiciones entre cursos

La ruta contiene **cinco transiciones**, no seis:

| ID de prueba | Transición | Condición para habilitar el siguiente curso |
|---|---|---|
| TR-01 | A1 → A2 | A1 aprobado por completo y aprobación académica registrada. |
| TR-02 | A2 → B1 | A2 aprobado por completo y aprobación académica registrada. |
| TR-03 | B1 → B2 | B1 aprobado por completo y aprobación académica registrada. |
| TR-04 | B2 → C1 | B2 aprobado por completo y aprobación académica registrada. |
| TR-05 | C1 → C2 | C1 aprobado por completo y aprobación académica registrada. |

### Diseño de control requerido

- Mantener matrícula privada/manual; no habilitar autorregistro ni acceso invitado para eludir la ruta.
- No matricular ni liberar el curso siguiente hasta verificar el curso anterior aprobado y su aprobación académica.
- La comprobación debe realizarse en servidor y asociarse al mismo usuario Moodle. No confiar en botones, enlaces ocultos, parámetros del navegador ni JavaScript.
- Un estudiante no matriculado en el siguiente nivel debe recibir denegación también al abrir directamente la URL del curso.
- El personal autorizado debe tener un procedimiento auditado de excepción, con motivo, responsable, fecha y registro; no debe existir bypass silencioso.
- Revisar las matrículas de prueba heredadas del administrador: la cuenta administradora matriculada como estudiante no sirve como prueba de control de acceso.
- El bloqueo debe preservar el historial del nivel previo y nunca reiniciar actividades ya aprobadas.

No se debe implementar un supuesto requisito de curso previo dentro de cada sección sin probarlo: los cursos actuales son entidades Moodle independientes. La solución debe hacer cumplir el control de matrícula/acceso entre cursos, además de las restricciones locales de actividad.

## 6. Reglas de aprobación que deben formalizarse antes de programarse

No inventar porcentajes nuevos ni afirmar equivalencia MCER por haber aprobado un cuestionario. Coordinación académica debe ratificar, para cada nivel:
1. nota mínima de cada cuestionario de unidad;
2. nota mínima de la prueba objetiva final;
3. rúbrica y nota mínima de Writing;
4. rúbrica y nota mínima de Speaking;
5. reglas de reintento, supervisión, identidad y revisión;
6. si Listening y Reading se informan por separado y cómo se evita que una habilidad compense la ausencia de otra.

Como regla técnica, después de la ratificación:
- la actividad que represente un requisito de aprobado debe usar finalización por calificación y `completionpassgrade=1`;
- un intento iniciado o enviado no puede convertirse automáticamente en PASS;
- Writing y Speaking deben conservar nota, rúbrica, evaluador, fecha y retroalimentación;
- la evidencia de escucha debe estar asociada a un audio reproducible validado; la visita a la página o la telemetría de posición no es prueba de comprensión;
- la suma global del curso debe requerir TODOS los componentes obligatorios aprobados, además de la aprobación académica final.

## 7. Plan de pruebas de aceptación

Todos los casos parten con estado **NOT RUN**. Se marcarán PASS solo al ejecutar la prueba en Moodle y guardar captura/log/exportación con usuario de prueba ficticio, fecha, versión y resultado.

### A. Identidad, rol y privacidad
- [ ] ST-01: estudiante ordinario entra solo en los cursos en los que está matriculado.
- [ ] ST-02: estudiante no puede gestionar cursos, notas ajenas, categorías ni usuarios.
- [ ] ST-03: cuenta no matriculada recibe denegación también con URL directa.
- [ ] ST-04: docente puede calificar solo cursos asignados y no puede alterar la política de certificación.
- [ ] ST-05: los intentos y entregas pertenecen al usuario correcto y no se mezclan entre cuentas.

### B. Seis niveles
Repetir en A1, A2, B1, B2, C1 y C2:
- [ ] LV-01: las seis unidades, recursos y actividades requeridas están visibles, completas y en el orden correcto.
- [ ] LV-02: no se abre la unidad siguiente sin aprobar los requisitos anteriores.
- [ ] LV-03: la nota inferior al umbral no completa el cuestionario.
- [ ] LV-04: la nota exactamente igual al umbral sí completa el cuestionario.
- [ ] LV-05: Writing enviado, pero no calificado, no se considera aprobado.
- [ ] LV-06: Writing con nota inferior al umbral no se considera aprobado.
- [ ] LV-07: Writing con nota aprobatoria y rúbrica queda trazado correctamente.
- [ ] LV-08: Speaking de práctica no se confunde con evaluación oral final.
- [ ] LV-09: Speaking final sin evaluación docente no completa el requisito.
- [ ] LV-10: Speaking final con nota inferior al umbral no se considera aprobado.
- [ ] LV-11: Listening se reproduce correctamente en escritorio y móvil; el cuestionario no deja expuesta la transcripción o clave docente antes de la respuesta.
- [ ] LV-12: el examen objetivo final no completa el nivel solo por haber sido iniciado o intentado.
- [ ] LV-13: curso incompleto con un requisito pendiente no puede emitir certificado.
- [ ] LV-14: aprobación académica final ausente o inferior a 100/100 mantiene el certificado bloqueado.
- [ ] LV-15: al cumplir todas las condiciones, el certificado interno muestra identidad, nivel, fecha y código verificable correctos.

### C. Cinco transiciones
Para TR-01 a TR-05, con cuenta ordinaria separada:
- [ ] TR-A: usuario no iniciado en el nivel anterior no tiene acceso al siguiente.
- [ ] TR-B: usuario con actividades parciales o curso anterior incompleto no tiene acceso al siguiente.
- [ ] TR-C: usuario con cuestionarios aprobados, pero Writing/Speaking pendiente, no tiene acceso al siguiente.
- [ ] TR-D: usuario con curso finalizado pero sin aprobación académica final no tiene acceso al siguiente.
- [ ] TR-E: usuario con nivel anterior aprobado y aprobación académica registrada sí obtiene matrícula/acceso.
- [ ] TR-F: al retirar una matrícula no se borran notas, intentos, entregas ni historial del curso previo.
- [ ] TR-G: el acceso directo por URL no evade el control.
- [ ] TR-H: toda excepción queda registrada y solo la concede un rol autorizado.

### D. Continuidad y recuperación
- [ ] RC-01: salir de Moodle y volver a entrar conserva intento, nota, entrega y estado de finalización.
- [ ] RC-02: retomar en otro navegador y otro dispositivo conserva el progreso de servidor.
- [ ] RC-03: interrupción de red durante práctica no crea una falsa aprobación ni borra un resultado ya confirmado.
- [ ] RC-04: dos dispositivos no pueden sobrescribir con datos antiguos un progreso más reciente.
- [ ] RC-05: se realiza restauración en entorno aislado y se verifican cursos, archivos, preguntas, intentos, entregas, notas y certificados.
- [ ] RC-06: el informe de auditoría permite identificar usuario, actividad, intento, nota, fecha y evaluador.

## 8. Puertas para liberar el recorrido completo

El recorrido solo se declara **APTO PARA ESTUDIO COMPLETO CON PROGRESIÓN** cuando:
- los seis niveles pasan sus pruebas LV;
- las cinco transiciones pasan TR;
- el alumno real de prueba tiene rol estudiante ordinario, y el evaluador tiene rol docente independiente;
- todos los componentes obligatorios de las cuatro destrezas tienen evidencia adecuada;
- las reglas de aprobación están aprobadas formalmente y aplicadas en Moodle;
- las pruebas de continuidad y restauración pasan;
- no existe un camino de acceso directo que evada el nivel anterior.

Se declara **APTO PARA EMITIR CONSTANCIAS INTERNAS POR NIVEL** solo cuando, además, pasan las pruebas de certificados y el procedimiento académico de aprobación está aprobado. No equivale a autorización para anunciar un título universitario ni una certificación oficial de idioma.

## 9. Orden de remediación recomendado

1. Ratificar los umbrales académicos y las reglas de intentos por nivel.
2. Corregir A2–C2 para que la finalización de pruebas finales dependa de aprobar, no de intentar.
3. Separar las entregas formativas de Writing de las evidencias que cuentan para promoción; donde cuenten, exigir calificación aprobatoria, no solo envío.
4. Verificar que las actividades finales de Writing y Speaking tengan umbral de aprobado aplicado, no únicamente una nota registrada.
5. Implementar el control de servidor de las cinco transiciones entre cursos y crear pruebas de bypass por URL.
6. Reconciliar recursos, audios, transcripciones, bancos de preguntas y lecturas de cada nivel contra sus fuentes autorizadas.
7. Ejecutar pruebas reales con cuentas de estudiante/docente ficticias, incluidas continuidad, respaldo y restauración.
8. Solo entonces liberar la ruta completa al estudiante y activar los certificados internos por nivel.

## 10. Seguridad del cambio

Este documento no modifica cursos, usuarios, matrículas, calificaciones, archivos, base de datos ni despliegues de producción. Cualquier ajuste de reglas de finalización o acceso deberá desarrollarse en una rama de revisión, probarse en un entorno aislado y pasar los casos de aceptación antes de proponer despliegue. No se requieren servicios de pago ni gasto nuevo para esta fase de documentación y especificación.
