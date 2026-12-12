# Auditoría de robustez de escape y round-trip del generador GIFT

**Corte:** 12 de diciembre de 2026  
**Alcance:** lectura estática del exportador personalizado udo_english_a1_to_gift() y del importador Moodle 5.2. No se ejecutó una importación nueva en staging.

## 1. Comportamiento del exportador personalizado

La función compartida udo_english_a1_to_gift() construye manualmente el texto GIFT concatenando:
- ID/nombre del reactivo;
- enunciado;
- opciones MCQ o respuestas de shortanswer;
- retroalimentación de cada opción;
- llave de cierre.

La función no invoca una rutina de escape ni normaliza explícitamente los caracteres de control antes de colocarlos en GIFT. Inserta el texto fuente de stem, options y explanation directamente.

## 2. Reglas del formato y del importador Moodle

La documentación de Moodle GIFT identifica como caracteres de control: ~ = # { } :.
Para representarlos como texto literal, exige una barra inversa delante del carácter; también documenta que la barra inversa se usa para escapar esos signos.

El importador Moodle 5.2 qformat_gift tiene una fase escapedchar_pre() que convierte secuencias explícitamente escapadas (por ejemplo, \:, \#, \=, \{, \}, \~) en marcadores temporales antes del análisis; la restauración ocurre después de reconocer la estructura del reactivo. Por tanto, el exportador debe emitir las secuencias de escape correctas cuando un signo de control forme parte del contenido.

## 3. Ejemplos presentes en el contenido

La lectura estática detectó signos reservados en texto de reactivos/explicaciones, por ejemplo:
- tiempos en enunciados/opciones (8:30, 9:00, 9:20, 10:15);
- dos puntos editoriales en enunciados tipo Complete: o Read:;
- signo igual dentro de una explicación gramatical como Stop to do = stop one activity in order to do another.

La presencia de un signo reservado no prueba que cada reactivo actual falle. La posición importa: por ejemplo, el importador procesa el feedback después de delimitar la respuesta y un signo puede quedar como texto en ese contexto. Tampoco se observó aún una importación round-trip nueva que demuestre si el contenido se conserva, se altera o se interpreta de manera inesperada.

Por eso este hallazgo se clasifica como riesgo de robustez del generador y no como una tasa de preguntas mal importadas ya demostrada.

## 4. Riesgos técnicos

1. Una futura pregunta que contenga #, ~, llaves o igual en un enunciado/opción podría alterar el límite de retroalimentación, la detección del tipo de reactivo o la delimitación del bloque.
2. Un cambio de contenido aparentemente editorial puede modificar involuntariamente la estructura del GIFT, aunque el array PHP siga siendo sintácticamente válido.
3. Sin round-trip no se acredita que cada pregunta importada conserve exactamente enunciado, UTF-8, opciones, fracciones, respuestas aceptadas y feedback.
4. La corrección del defecto shortanswer (E2E-33) no sustituye la validación de escape sintáctico; son dos controles distintos.

## 5. Control recomendado

- Crear un helper único de escape GIFT para stems, opciones, feedback y nombres, con política explícita de backslash y caracteres de control.
- No escapar los marcadores GIFT estructurales generados por el propio exportador (=, ~, #, {, }); escapar únicamente el contenido que se inserta dentro de sus posiciones.
- Añadir fixtures con ~, =, #, {, }, :, backslash, tildes, apóstrofes y caracteres Unicode.
- Ejecutar export → import con Moodle 5.2 → volver a leer question bank y comparar contenido, claves, fracciones y feedback.
- Probar separadamente MCQ, shortanswer (respuestas aceptadas vs distractores), truefalse y feedback con caracteres reservados.
- Rechazar un build si el importador emite errores, el número de reactivos cambia o el contenido/clave difiere del origen.
- Mantener hashes de GIFT fuente, GIFT generado y versión del helper.

## 6. Prueba añadida

E2E-42 ejecuta un round-trip completo con fixtures de caracteres reservados y con los bancos de unidad/finales en staging. El caso sigue Not run.

## 7. Estado

- El exportador personalizado no tiene helper de escape GIFT: confirmado por lectura estática.
- Moodle GIFT especifica caracteres de control que requieren backslash: confirmado en documentación oficial.
- El contenido actual contiene signos reservados en algunos stems/opciones/explicaciones.
- Fallo de importación real, corrupción de contenido o alteración de claves por esos signos: no demostrado.
- Round-trip del conjunto de 432 reactivos y exámenes finales: no ejecutado.
- No se importó ni modificó ningún banco en producción.

## 8. Fuentes

- MoodleDocs, GIFT format (5.2): https://docs.moodle.org/502/en/GIFT_format
- Moodle 5.2 stable, qformat_gift::escapedchar_pre() y readquestion(): https://github.com/moodle/moodle/blob/MOODLE_502_STABLE/public/question/format/gift/format.php


## 9. Inventario de caracteres reservados en los reactivos actuales — 12 de diciembre de 2026

Se hizo una búsqueda por campo sobre los 432 reactivos de unidad y las preguntas finales disponibles en los seis constructores. En los campos stem/options/feedback se detectaron 141 coincidencias con caracteres que el formato GIFT trata especialmente, distribuidas así:
- 63 enunciados con dos puntos;
- 36 opciones con dos puntos (sobre todo horas como 6:30, 9:00, 10:15);
- 39 explicaciones con dos puntos (por ejemplo, “Use am with I: I am.”);
- 3 explicaciones con signo igual (reglas de estructura como “Stop to do = …” y “Remember to do = …”).

En esta inspección no se encontraron signos ~, #, llaves { }, ni barras inversas dentro de los campos de pregunta/feedback. La mayor parte de las coincidencias actuales son dos puntos en enunciados pedagógicos y horas. Esto acota el riesgo: no hay evidencia de que los reactivos actuales estén rompiendo el parser, pero el exportador aún no aplica la rutina de escape oficial y los campos contienen caracteres de control que deben pasar una prueba de round-trip. Los tres signos igual aparecen en feedback; la importación debe confirmar que se conservan como texto y no afectan la fracción/respuesta.

La conclusión sigue siendo “riesgo de robustez pendiente”, no “banco corrupto”. E2E-42 debe comparar exactamente los 141 campos detectados además de sus fixtures.
