# Universidad del Oriente (UDO) — Controles técnicos de evaluación y finalización A1–C2

**Versión:** 1.4 · 18 de diciembre de 2026  
**Identidad institucional:** Universidad del Oriente (UDO).  
**Estado:** controles técnicos desplegables; no constituye aprobación académica, licencia, registro ETDH ni validación externa del MCER.

## Reglas que se configuran en Moodle

- Unidades: mínimo 70/100 en el cuestionario objetivo y mínimo 11,2/16 (70%) en la tarea de Writing asociada, calificada por docente con la rúbrica activa.
- Evaluación de logro del nivel: mínimo 75/100 en el cuestionario objetivo y mínimo 11,2/16 (70%) tanto en Writing final como en Speaking final.
- La tarea de escritura no se considera completa por el mero envío. Requiere calificación docente aprobatoria.
- Speaking final requiere interacción oral observada en vivo por docente. Una transcripción o una página consultada no es evidencia oral. El evaluador debe registrar fecha, duración, identidad y notas justificadas.
- El examen objetivo final se limita a un intento, usa retroalimentación diferida y no muestra respuestas correctas ni retroalimentación por reactivo. El acceso debe supervisarse fuera de Moodle; esta configuración no verifica identidad ni impide por sí sola conductas deshonestas.
- Los cuestionarios de unidad permanecen como práctica con intentos ilimitados y retroalimentación.
- La finalización global exige todos los componentes establecidos (ALL) y una aprobación académica manual separada. La marca de aprobación se oculta del informe de calificaciones y tiene peso cero.

## Auditoría de la configuración académica efectiva

Los constructores de cursos ejecutan sus controles de integridad al crear cada curso, antes de que el configurador común aplique la política institucional final. Por esa razón, el informe de esos constructores refleja el estado formativo inicial, no necesariamente los valores finales.

La nueva verificación posterior a `umi_english_apply_quality_gates()` vuelve a leer los registros de Moodle después de aplicar todos los cambios. Comprueba, para A1–C2:

- Los seis cuestionarios de unidad mantienen intentos ilimitados, umbral de 70/100 y finalización solo por nota aprobatoria.
- Las seis tareas Writing por nivel mantienen rúbricas activas, umbral docente 11,2/16 y no se completan por el mero envío.
- El examen objetivo final queda con un intento, umbral de 75/100, retroalimentación diferida y las ocho máscaras de revisión de Moodle 5.2 a cero: `reviewattempt`, `reviewcorrectness`, `reviewmaxmarks`, `reviewmarks`, `reviewspecificfeedback`, `reviewgeneralfeedback`, `reviewrightanswer` y `reviewoverallfeedback`. Moodle representa los cuatro periodos de revisión como bits dentro de esos campos, no como columnas separadas.
- Writing y Speaking finales necesitan calificación docente mínima de 11,2/16 mediante rúbrica; Speaking es una evaluación observada por docente y no una entrega de archivo.
- La aprobación académica manual permanece oculta, con peso cero, y tiene su propio criterio de finalización.
- Los criterios de actividades y del curso usan agregación ALL.

Si cualquiera de estas condiciones no coincide con los valores guardados en la base de datos, la verificación lanza un error y detiene el configurador en lugar de declarar los controles aprobados. El registro de auditoría posterior a las reglas comunes es el que representa la configuración efectiva.

**Estado de validación:** la integración de GitHub Actions #18 terminó correctamente en una instalación limpia de Moodle 5.2.6 con PostgreSQL 17 temporal. El flujo construyó los seis cursos, ejecutó la auditoría posterior de cada nivel (A1: 87/87; A2–C2: 83/83 por nivel), leyó los registros almacenados en la base y comprobó las ocho máscaras de revisión, los criterios ALL y los umbrales finales. También comprobó 12 reactivos por cada cuestionario de unidad y 15 por examen objetivo final.

La misma integración verificó los 36 audios adjuntos con su texto, las seis condiciones de emisión de certificados y la ausencia de emisiones prematuras. Se ejecutó una segunda vez el configurador y la comparación de recursos confirmó que no se duplicaron módulos, notas, preguntas, rúbricas, archivos ni plantillas.

**Estado de liberación:** estos resultados corresponden a una base de datos desechable de integración; la propuesta permanece en una rama draft y no está desplegada en producción. Aún se requieren pruebas autenticadas de aceptación con estudiantes y docentes en navegadores/dispositivos reales, revisión editorial y pedagógica humana, accesibilidad, restauración de respaldos y aprobación de liberación.

## Límites y dependencias

Los umbrales 70% por unidad, 75% por nivel y aprobación de las tareas abiertas proceden del currículo fuente. Su configuración técnica no equivale a su adopción formal por una autoridad académica. Tampoco se configura una ponderación global 70/30, porque esa ponderación permanece como propuesta sin aprobación.

El certificado Custom Certificate sigue siendo una **credencial institucional interna de finalización de curso** con código/QR de verificación. No afirma acreditar oficialmente un nivel MCER, ni equivale a IELTS, TOEFL o Cambridge. La emisión sigue bloqueada por el visto bueno académico manual.

## Verificación de una corrección B2

La pregunta B2.4 Q11 indicaba «Choose TWO correct sentences» en una pregunta de selección única y contenía dos oraciones correctas. El control la convierte en una pregunta de una sola respuesta inequívoca. Solo modifica la pregunta guardada cuando no existen intentos; nunca reescribe evidencia de intentos históricos. Cuando hay intentos, registra HOLD para una migración con nueva versión.

## Condiciones que el código no puede aprobar

1. Identidad y habilitación legal de la entidad emisora; licencia y registro de cada programa ETDH, o reconocimiento IES aplicable.
2. Horas aprobadas e impartidas, registros de participación y coherencia de la duración total.
3. Adopción del currículo, descriptores MCER, rúbricas, recuperación, apelación, moderación y reglas de evaluación.
4. Revisión editorial y accesibilidad de todos los audios; autenticidad y cobertura de Listening/Speaking.
5. Importación y reconciliación de los bancos fuente con los cursos activos; revisión semántica independiente y análisis de resultados.
6. Docentes y evaluadores idóneos/autorizados, con calibración y separación de funciones.
7. Pruebas end-to-end con cuentas independientes de estudiante y docente, accesibilidad móvil/teclado, restauración comprobada de respaldos y aprobación de liberación.

**Regla de publicación:** no anunciar el programa como titulado, acreditado o certificado oficialmente hasta tener los actos y aprobaciones de la ruta jurídica aplicable y evidencia suficiente de evaluación de las cuatro destrezas.
