# Auditoría del blueprint y la división Reading/Language Use de exámenes finales A1–C2

**Corte:** 12 de diciembre de 2026  
**Alcance:** lectura de arrays de los seis exámenes de logro, fuentes anexas y encabezados insertados por los constructores. No se ejecutaron intentos reales ni se alteraron quizzes.

## 1. Distribución observada

| Nivel | Listening | Reading | Language use | Fuente/encabezado |
|---|---|---|---|---|
| A1 | Q1–Q5 | Q6–Q10 | Q11–Q15 | Encabezados y fuentes coinciden |
| A2 | Q1–Q5 | Q6–Q10 | Q11–Q15 | Encabezados y fuentes coinciden |
| B1 | Q1–Q5 | Q6–Q10 | Q11–Q15 | Encabezados y fuentes coinciden |
| B2 | Q1–Q5 | Q6–Q8 | Q9–Q15 | Reading attach dice Q6–Q8 y Language use Q9–Q15; coherente, pero la cantidad no es 5/5/5 |
| C1 | Q1–Q5 | Q6–Q8 y Q15 | Q9–Q15 según encabezado | **Q15 se cuenta como Reading y Language use** |
| C2 | Q1–Q4 | Q5–Q7 y Q15 | Q8–Q15 según encabezado | **Q15 se cuenta como Reading y Language use** |

No se recomienda asumir que cada examen debe tener obligatoriamente 5/5/5, salvo que ese sea el blueprint aprobado. Sí se exige que cada reactivo tenga una sola clasificación de habilidad y que la información visible al estudiante coincida con ella.

## 2. Defecto confirmado en C1

La función `udo_english_c1_attach_final_reading()` inserta en Q06:
- el pasaje “Public libraries: closing or reinventing?”;
- una tabla ficticia de visitas a bibliotecas y préstamos en línea;
- una instrucción explícita de que el pasaje sirve para Q6–Q8 **y Q15**.

La Q15 pregunta “Which is the best overview of the library data?” y compara las tendencias de visitas y préstamos en línea; por contenido es una pregunta de interpretación de Reading/data.

Sin embargo, `udo_english_c1_attach_final_language_heading()` inserta en Q09 “Language use — Grammar and everyday English” y ordena responder Q9–15. Por tanto, el mismo reactivo Q15 está incluido en dos bloques de habilidad incompatibles.

**Corrección propuesta:** cambiar el encabezado de Language use a “Answer questions 9–14” y presentar Q15 como “Reading data question — return to the library chart in Q06”; alternativamente, reescribir Q15 para que mida explícitamente un objetivo de Language use, no la interpretación de la tabla. La alternativa elegida debe quedar documentada en el blueprint.

## 3. Defecto confirmado en C2

La función `udo_english_c2_attach_final_reading()` inserta en Q06:
- el pasaje “Reconsidering access to museum collections”;
- una tabla de visitantes por temporada;
- instrucción explícita de que el pasaje sirve para Q5–Q7 y que la tabla se usa para Q15.

La Q15 pregunta por el mejor resumen de la distribución estacional de visitantes; es una pregunta de Reading/data interpretation.

Sin embargo, `udo_english_c2_attach_final_language_heading()` inserta en Q08 el encabezado Language use y señala “Answer questions 8–15”. Así el reactivo Q15 vuelve a quedar duplicado en dos categorías de habilidad. Q08, en cambio, es una pregunta de collocation y sí pertenece a Language use.

**Corrección propuesta:** cambiar el encabezado a “Answer questions 8–14” y marcar Q15 como pregunta de datos de Reading que requiere volver al gráfico incluido en Q06; alternativamente, reescribir Q15 como pregunta de uso del idioma sin depender del gráfico. No etiquetar Q15 simultáneamente como Language use y Reading.

## 4. Consideraciones sobre B2

B2 declara Reading Q6–Q8 y Language use Q9–Q15, consistente con el contenido añadido y los encabezados. La cantidad de reactivos por habilidad es desigual (5/3/7), lo que puede ser aceptable si así lo define el blueprint; no se puede dar por hecho que sea 5/5/5. La autoridad académica debe decidir si ese peso relativo refleja la finalidad del examen y la precisión que se desea obtener por componente.

## 5. Riesgo sobre puntuación por destreza

El gradebook solo contiene una nota total del quiz y un gradepass global. Incluso después de corregir los encabezados, Moodle no calcula una nota independiente de Listening, Reading y Language use. La institución debe aprobar el modelo de puntuación global/compensatorio o establecer subescalas y cortes si quiere interpretar las destrezas por separado (DEC-73/R-76).

## 6. Prueba añadida

E2E-54 verifica la división entre habilidad, encabezados y fuente de cada pregunta final; incluye expresamente C1/C2 Q15, consistencia de la cantidad de preguntas por bloque, lectura en Q06 y el retorno al gráfico.

## 7. Estado

- A1/A2/B1: distribución 5/5/5 y encabezados consistentes.
- B2: división Q1–5/Q6–8/Q9–15 consistente con fuentes y encabezados; distribución desigual debe ser ratificada según blueprint.
- C1 Q15: Reading por contenido y por fuente; Language heading lo incluye incorrectamente.
- C2 Q15: Reading por contenido y por fuente; Language heading lo incluye incorrectamente.
- Scoring independiente por habilidad: no configurado.
- No se modificaron encabezados ni quizzes de producción.


## 8. Pesos efectivos por habilidad: efecto de la distribución de reactivos

Se confirmó en el código que:
- Moodle GIFT importa cada pregunta con `defaultmark = 1` por defecto (Moodle 5.2 `qformat_default::defaultquestion()`).
- El constructor común llama `quiz_add_quiz_question($questionid, $quiz, 0)` sin cuarto parámetro `$maxmark`; Moodle usa entonces el `defaultmark` de la pregunta.
- El constructor recalcula la suma de marks y establece un único grade item de quiz con nota máxima 100 y gradepass global 75.
- No se crean grade items/subnotas independientes para Listening, Reading y Language use.

Por tanto, el número de reactivos de cada bloque determina su peso efectivo en la nota agregada:

| Nivel | Preguntas Listening | Peso | Preguntas Reading | Peso | Preguntas Language use | Peso |
|---|---:|---:|---:|---:|---:|---:|
| A1 | 5 | 33,3% | 5 | 33,3% | 5 | 33,3% |
| A2 | 5 | 33,3% | 5 | 33,3% | 5 | 33,3% |
| B1 | 5 | 33,3% | 5 | 33,3% | 5 | 33,3% |
| B2 | 5 | 33,3% | 3 | 20,0% | 7 | 46,7% |
| C1 | 5 | 33,3% | 4 | 26,7% | 6 | 40,0% |
| C2 | 4 | 26,7% | 4 | 26,7% | 7 | 46,7% |

**C1:** Q15 es Reading/data (la tabla está en el pasaje Q06), por tanto el conteo único correcto es Listening 5, Reading 4, Language use 6. La instrucción Language use actual incluye Q15 indebidamente.

**C2:** Q15 es Reading/data (tabla en el pasaje Q06), por tanto el conteo único correcto es Listening 4, Reading 4, Language use 7. La instrucción Language use actual incluye Q15 indebidamente.

Los porcentajes son consecuencia matemática de reactivos con marca 1 y un solo total de 15 puntos escalado a 100. No son subnotas visibles en el gradebook. La institución puede aprobar estas ponderaciones desiguales si el blueprint lo justifica; no se debe presentar el examen como una medición equilibrada de tres habilidades sin documentar cómo se eligió el reparto.

## 9. Decisión pendiente sobre pesos

El Comité Académico debe:
1. aprobar el número de reactivos y peso de cada componente por nivel;
2. justificar la diferencia entre A1–B1 (tercios iguales) y B2–C2 (mayor peso de Language use, menor proporción de Reading);
3. definir si los pesos iguales por pregunta son deliberados o si se necesitan pesos distintos por reactivo;
4. decidir si se requieren subnotas/minimos por habilidad, atendiendo también a DEC-73/R-76;
5. aprobar el blueprint antes de utilizar la nota global como evidencia de logro.

No se fija un reparto uniforme obligatorio ni se altera la nota de producción sin ratificación académica.
