# Verificación de corrección del reactivo B2.4 Q11

**Corte:** 12 de diciembre de 2026  
**Alcance:** contraste de la función correctiva, el reactivo fuente y los logs de ejecución del servicio Moodle. No se abrió un intento con usuario estudiante real.

## 1. Defecto y corrección

El reactivo B2.4 Q11 evalúa la selección de una oración gramaticalmente correcta. La versión vigente del constructor contiene una sola opción correcta: “I enjoy cooking healthy meals.” Las otras alternativas se construyen como distractores con error de gerundio/infinitivo.

La función `umi_english_quality_fix_b2_ambiguous_item()` realiza una búsqueda segura por identificador y categoría, exige tipo multichoice, comprueba si el enunciado ya está corregido, consulta el número de intentos y **se niega a modificar** la pregunta si existe algún intento. También valida los registros enlazados de respuestas y termina comprobando que exista exactamente una respuesta correcta.

## 2. Evidencia de ejecución

La historia reciente de logs del servicio Moodle contiene esta secuencia:

- 12-dic-2026 16:45:09 UTC: `HOLD`, no tenía exactamente cuatro opciones; no se hizo edición.
- 12-dic-2026 16:47:21 UTC: `HOLD`, la consulta no encontró cuatro registros enlazados; no se hizo edición.
- 12-dic-2026 16:51:43 UTC: `corrected safely; linked answers=4; exactly one correct option; no question attempts existed.`
- 12-dic-2026 17:03:59, 17:24:37, 17:57:50 y 17:59:43 UTC: `already corrected.`

La secuencia indica que los intentos anteriores de autocorrección se detuvieron sin tocar la pregunta y que una ejecución posterior pudo localizar los cuatro registros, encontró cero intentos y corrigió el reactivo a una respuesta correcta. Las ejecuciones posteriores reconocieron el estado corregido.

## 3. Estado de la incidencia

<badge>Corrección estática aplicada en el servicio</badge>

El defecto puntual de ambigüedad en B2.4 Q11 puede marcarse como **corregido en el build actual** según el código y los logs anteriores. Esto no es todavía un E2E aprobado: falta abrir la pregunta en rol estudiante, comprobar que se muestra una única clave correcta y verificar la retroalimentación. El examen final y los otros 35 quizzes no quedan validados por esta corrección.

## 4. Prueba pendiente

E2E-32 comprueba desde el rol estudiante la visualización de B2.4 Q11, las cuatro opciones, la calificación de la única respuesta correcta y la retroalimentación. Debe confirmar que el cuestionario sigue conteniendo 12 preguntas y que el arreglo no ha alterado la progresión ni los registros históricos.

## 5. Límites

- El log confirma que la función detectó cero intentos antes de corregir; no se hizo una inspección directa de la tabla de intentos después del despliegue.
- No se probó la experiencia de estudiante ni una repetición de quiz.
- No se modificó manualmente la base de datos en esta revisión; se consultaron logs y código existentes.
