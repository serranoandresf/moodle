# Auditoría de evidencia y trazabilidad de Speaking final A1–C2

**Corte:** 12 de diciembre de 2026  
**Alcance:** lectura estática de la construcción de la actividad Speaking final, de su rúbrica y de las reglas comunes de finalización. No se crearon usuarios ni se alteró producción.

## 1. Comportamiento confirmado en el código

La actividad final de Speaking se crea como tarea offline de Moodle: no acepta entrega online ni archivos del estudiante (nosubmissions=1). Se habilita el complemento de comentarios del docente. La capa de calidad exige una rúbrica activa, asigna nota máxima 16 y configura finalización con nota docente aprobatoria.

La instrucción añadida a la actividad pide que el docente realice una interacción oral en vivo y registre fecha, duración, identidad del evaluador y notas de la rúbrica en la retroalimentación de Moodle. También indica que no debe aprobar sin observar al estudiante hablando y respondiendo.

Sin embargo, el control técnico de finalización consulta el resultado numérico de la tarea. La revisión estática no encontró un validador que compruebe que el comentario exista, que incluya esos campos o que contenga una evidencia de observación antes de aceptar la nota aprobatoria. Los comentarios del docente están habilitados, pero el código no los configura como un requisito obligatorio. Tampoco se captura automáticamente el audio, lo cual es coherente con la decisión de no recolectar archivos de voz del estudiante durante el piloto.

## 2. Riesgo práctico

Una calificación aprobatoria puede satisfacer el criterio de Moodle por sí sola. Si el docente registra una nota sin diligenciar los datos de observación, la actividad podría contarse como completada aunque no exista en el LMS un registro suficientemente trazable de la evaluación oral.

Esto no prueba que los docentes hayan omitido la observación. Significa que el sistema se apoya en la aplicación manual de la instrucción y no demuestra técnicamente que el expediente de cada estudiante contenga todos los campos necesarios.

La nota del docente es importante, pero no sustituye un registro reproducible que identifique cuándo ocurrió la interacción, quién observó, qué tarea se realizó y cómo se sustentó la decisión.

## 3. Control recomendado

Antes de usar Speaking como requisito de certificación:

1. Definir una ficha o flujo institucional de observación con campos obligatorios: estudiante, curso/nivel, fecha, duración, evaluador identificado, modalidad de interacción, tarea/preguntas utilizadas, rúbrica aplicada, resultado por criterio, comentarios y decisión.
2. Hacer que el guardado o aprobación de la calificación requiera esa ficha completa, o mantener un registro de observación controlado y enlazado de forma inequívoca a la actividad del estudiante.
3. Limitar la capacidad de calificar a docentes/evaluadores autorizados y conservar historial de cambios, fecha, responsable y correcciones.
4. Definir moderación de muestras, doble calificación en casos límite, recuperación y apelación.
5. Evitar exigir grabación de voz como solución automática. La observación en vivo con registro estructurado puede ser suficiente según la política institucional y permite minimizar datos personales; cualquier grabación requeriría finalidad, aviso, retención, acceso y base jurídica documentados.
6. Probar en un entorno aislado que una tarea sin evidencia no pueda completar Speaking ni habilitar la aprobación académica final, y que un registro completo sí pueda hacerlo.

## 4. Prueba de aceptación

Se añade E2E-18 al protocolo común para comprobar, en cada nivel, la diferencia entre nota ingresada y evidencia de observación completa. El caso debe incluir un intento de calificación sin datos de observación, otro con ficha completa y la revisión de permisos/historial.

## 5. Estado

- Estado: **abierto; control de evidencia pendiente**.
- No se crearon cuentas de docente/estudiante ni se alteró ninguna nota.
- No se habilitaron cargas de audio ni se modificó el estado de las antiguas actividades de voz en producción.
- E2E-18 permanece **Not run**.
