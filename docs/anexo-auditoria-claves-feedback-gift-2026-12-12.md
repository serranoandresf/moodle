# Auditoría semántica de respuestas cortas, claves y retroalimentación A1–C2

**Corte:** 12 de diciembre de 2026  
**Alcance:** lectura estática de los seis constructores de bancos unitarios, el exportador GIFT compartido y el examen final A1. Se parsearon los seis conjuntos de preguntas; no se ejecutaron intentos de alumnos ni se importaron bancos en producción.

## 1. Cobertura estructural examinada

Los constructores contienen 72 reactivos por nivel, seis conjuntos de 12 preguntas: 432 reactivos de unidad en total. Los seis archivos se pudieron parsear sin errores de sintaxis de las estructuras de preguntas. El examen objetivo A1 separado contiene 15 preguntas adicionales.

El exportador común `udo_english_a1_to_gift()` transforma los tipos MCQ, shortanswer y truefalse. En la rama `shortanswer` recorre todas las cadenas de `options` y antepone `=` a cada una, sin usar el índice `correct`. En GIFT el signo `=` marca una respuesta aceptada. Por ello, **todas las opciones incluidas en el array de una pregunta shortanswer se importan como correctas**, aunque el array contenga distractores y se haya definido un índice correcto.

## 2. Defectos confirmados

### 2.1 A2 U11 — distractores gramaticales tratados como respuestas correctas

En `udo-english-a2.php`, el conjunto 5 incluye:

`I ___ this week. I'm on holiday.`

Opciones: `am not working`, `don't working`, `not work`, `doesn't work`; índice previsto 0 y retroalimentación “Use am not working for a temporary situation.”

Como la pregunta está marcada `shortanswer`, el exportador genera las cuatro opciones con `=`. Moodle puede aceptar como correctas las cuatro expresiones, aunque tres son incorrectas en ese contexto. Esta pregunta evalúa justamente el contraste entre situación temporal y present simple; aceptar los distractores invalida esa medición.

### 2.2 A1 examen de logro Q02 — se acepta una variante sin artículo

En `udo-english-a1-final-assessment.php`, Q02 pregunta “Where is Café Sol?” y ofrece las respuestas cortas “next to the library” y “next to library”, con índice previsto 0. El exportador marca ambas como correctas. “Next to library” no es la forma estándar con el artículo definido que requiere esa construcción. No debe contarse como equivalente a la respuesta completa.

### 2.3 C1 U02 Q12 — dos opciones gramaticalmente válidas en pregunta de respuesta única

En `udo-english-c1.php`, el reactivo “Choose the correct cleft sentence.” ofrece, entre otras:

- “It was the shareholders that approved the merger.”
- “It was the shareholders who approved the merger yesterday.”

Ambas son construcciones it-cleft gramaticales y naturales. Sin embargo, el índice de clave selecciona solo la segunda. En un cuestionario de respuesta única, la primera puede ser marcada incorrecta aun cuando sea válida. Se debe eliminar la ambigüedad o rediseñar el reactivo con un criterio más específico; no basta con cambiar la clave sin revisión.

## 3. Opciones múltiples que sí son variantes válidas

No se deben eliminar todas las opciones adicionales de shortanswer sin revisión. En la misma base aparecen variantes que sí tienen sentido como respuestas aceptadas, por ejemplo:
- `9` / `nine`;
- `18` / `eighteen`;
- `isn't working` / `is not working`;
- `fourteenth` / `14th`;
- `it rained` / `because it rained`;
- `beach` / `shore`, según el pasaje y la consigna.

Por eso la solución correcta es distinguir en el modelo de datos las respuestas aceptadas (variantes) de los distractores, no marcar indiscriminadamente todas las opciones de una pregunta como válidas ni reducir todas las respuestas a una única cadena sin considerar equivalencias.

## 4. Hallazgos de retroalimentación de baja calidad

La revisión detectó algunos mensajes que requieren corrección editorial, por ejemplo:
- A2 U12: “They takes have + past participle.” La regla debería expresarse correctamente: “With they, use have + the past participle.”
- B1 U17: “Machine means machine.” No explica el significado en español ni ofrece una definición útil.

Son defectos de calidad de enseñanza y retroalimentación; no prueban por sí solos que la clave automática esté mal, pero disminuyen el valor formativo de la corrección.

## 5. Corrección técnica propuesta

1. Cambiar el contrato de datos de shortanswer para que enumere por separado `accepted_answers` y `distractors`; el índice correcto no puede ignorarse.
2. Mientras se migra el formato, revisar cada shortanswer actual y corregir explícitamente:
   - A2 U11: usar solo la respuesta prevista como shortanswer o convertir el ejercicio en MCQ con un único índice correcto.
   - A1 final Q02: retirar “next to library” como respuesta aceptada.
   - Conservar variantes legítimas solo en el campo explícito de respuestas aceptadas.
3. Revisar C1 U02 Q12 para que una sola opción sea claramente correcta o que el formato permita ambas con criterio académico definido.
4. Añadir pruebas automatizadas del generador GIFT:
   - MCQ: exactamente la opción indicada por `correct` queda como correcta.
   - shortanswer: solo `accepted_answers` queda con `=`; ningún distractor debe aparecer marcado.
   - truefalse: se conserva el valor esperado.
5. Importar los reactivos corregidos solo en staging, comparar los bancos antes/después y verificar que no existan intentos históricos modificados.
6. Corregir y revisar lingüísticamente todas las explicaciones en inglés/español; conservar versión del reactivo, clave, autor y revisor.

## 6. Pruebas de aceptación

Se añaden:
- **E2E-33:** corrección semántica de generación GIFT y validación del comportamiento de A2 U11, A1 final Q02, C1 U02 Q12 y variantes aceptadas.
- **E2E-34:** revisión editorial de las retroalimentaciones de los 432 reactivos, incluyendo claridad, precisión de la regla, consistencia con clave y explicación en idioma adecuado.

Ambas quedan **Not run** hasta ejecutarse en entorno aislado. No se recomienda cambiar el exportador o regenerar los bancos de producción sin prueba de regresión y revisión del contrato de respuestas.

## 7. Estado

- 432 preguntas de unidad identificadas: 72 por nivel.
- Exportador de shortanswer ignora el índice correcto: **confirmado estáticamente**.
- A2 U11: tres distractores gramaticalmente incorrectos pueden contarse como correctos: **defecto confirmado en generación GIFT**.
- A1 final Q02: variante sin artículo puede contarse como correcta: **defecto confirmado en generación GIFT**.
- C1 U02 Q12: dos respuestas gramaticalmente válidas con una sola clave: **ambigüedad confirmada por lectura experta de la estructura**.
- Retroalimentación A2 U12/B1 U17: requiere corrección editorial.
- No se importó ni modificó ningún cuestionario de producción.


## 8. Reactivos adicionales que requieren decisión de estilo académico

Además del caso confirmado C1 U02 Q12, se detectaron dos reactivos donde la opción distractora puede considerarse correcta en un contexto o registro reconocido. No se clasifican como error definitivo hasta que el responsable académico defina el registro esperado.

### 8.1 A2 U11 — “I am never late” frente a “I never am late”

La pregunta “Choose the correct sentence” presenta como opciones “I am never late.” (clave) y “I never am late.” (distractor). Cambridge English Grammar señala que los adverbios normalmente van después de be, pero añade una excepción para cláusulas enfáticas y ofrece “I never was a fan of hers” como ejemplo. Sin un contexto que excluya énfasis, la segunda oración puede ser gramatical en un uso enfático, aunque sea menos neutral. Se recomienda especificar “Choose the most natural word order in a neutral statement” o añadir un contexto que requiera el orden estándar.

### 8.2 C2 U01 — “absolutely unique” frente a “quite unique”

El reactivo “The painting is ___ unique” presenta “absolutely unique” como clave y “quite unique” como distractor. Cambridge Grammar explica que quite puede modificar adjetivos no graduables con sentido de “completamente”; Cambridge’s Guide to English Usage además reconoce que “quite unique” puede ser posible cuando quite se usa como intensificador, aunque la convención varía por dialecto y guía de estilo. Por ello, en una evaluación C2, el distractor no es inequívocamente incorrecto en todos los usos estándar. Se recomienda definir el registro/house style y sustituir el distractor por una forma claramente inválida, o formular la pregunta de modo que evalúe explícitamente el uso formal prescrito por la unidad.

### 8.3 Clasificación actual

| Reactivo | Tipo de evidencia | Estado |
|---|---|---|
| C1 U02 Q12, dos it-clefts | Dos opciones claramente gramaticales | Ambigüedad confirmada |
| A2 U11, posición de never con be | Segunda forma es posible en cláusula enfática, sin contexto de énfasis | Revisión de estilo requerida |
| C2 U01, quite unique | Puede ser intensificador de un adjetivo no graduable en un uso reconocido; depende del sentido/estilo | Revisión de estilo requerida |

Fuentes de criterio:
- Cambridge Grammar, posición de adverbios y excepción enfática: https://dictionary.cambridge.org/us/grammar/british-grammar/adverbs-and-adverb-phrases-position
- Cambridge Grammar, quite con adjetivos no graduables: https://dictionary.cambridge.org/grammar/british-grammar/quite
- Cambridge Guide to English Usage, nota sobre la posibilidad de “quite unique” como intensificador: https://content.fimsschools.com/ebooks/English%2001/The%20Cambridge%20Guide%20to%20English%20Usage.pdf

Se añade E2E-36 para la revisión de distractores y registro esperado de las preguntas de selección única.


## 9. Inventario completo de respuestas shortanswer — recuento por nivel

Se parsearon todas las líneas de pregunta de los constructores y se listaron todos los reactivos cuyo quinto campo es shortanswer:

| Fuente | Reactivos shortanswer |
|---|---:|
| A1 unidades | 0 |
| A1 examen objetivo | 4 |
| A2 unidades + final | 15 |
| B1 unidades + final | 11 |
| B2 unidades + final | 11 |
| C1 unidades + final | 10 |
| C2 unidades + final | 7 |
| **Total** | **58** |

De los 58 reactivos, **14 contienen más de una cadena en el array options**. El exportador convierte todas esas cadenas en respuestas GIFT válidas:
- variantes ortográficas/número-palabra que probablemente son legítimas: nine/9, eighteen/18, twelve/12, sixty/60, fourteenth/14th, 3/three, 8/eight, 40/forty;
- variantes fraseológicas con equivalencia probable que requieren revisar el contexto y la consigna: beach/shore, it rained/because it rained, isn't working/is not working;
- conjunto claramente defectuoso: am not working/don't working/not work/doesn't work en A2 U11;
- conjunto con una variante no estándar: next to the library/next to library en A1 final Q02.

El resultado confirma que el problema no consiste en que todas las respuestas múltiples sean incorrectas. El diseño actual mezcla variantes aceptadas con distractores bajo una sola propiedad llamada options y el exportador las interpreta todas como correctas. No es posible corregirlo con una regla universal de “aceptar la primera opción” porque eso rompería variantes legítimas. Se requiere un esquema explícito por reactivo.

**Control recomendado:** revisar individualmente los 58 shortanswer y clasificar cada cadena como accepted answer, distractor, alias de escritura o variante regional/contextual. En los casos sin respuesta múltiple, confirmar igualmente la normalización, espacios, mayúsculas/minúsculas y equivalencias numéricas. El inventario por fuente debe adjuntarse al acta de aprobación del banco.



## 10. Validación estructural de los seis exámenes objetivos finales

Se parsearon las seis funciones de preguntas finales A1–C2:
- A1: 15 reactivos (9 MCQ, 4 shortanswer, 2 true/false);
- A2: 15 (12 MCQ, 1 shortanswer, 2 true/false);
- B1: 15 (9 MCQ, 5 shortanswer, 1 true/false);
- B2: 15 (12 MCQ, 2 shortanswer, 1 true/false);
- C1: 15 (10 MCQ, 4 shortanswer, 1 true/false);
- C2: 15 (11 MCQ, 3 shortanswer, 1 true/false).

Las seis estructuras se parsearon sin errores; no se encontraron índices de respuesta fuera de rango, opciones insuficientes para una pregunta MCQ, respuestas shortanswer sin candidato ni stems/feedback vacíos.

**Cobertura estática conjunta:** 432 preguntas de unidad + 90 preguntas de exámenes finales = 522 preguntas objetivas estructuralmente legibles. Esto no valida que la respuesta sea semánticamente correcta, que el GIFT se importe sin alterar el contenido ni que Moodle muestre/califique cada pregunta igual al array fuente. E2E-33/E2E-34/E2E-42 continúan obligatorias.


## 11. Clasificación lingüística preliminar de las 14 preguntas con múltiples cadenas shortanswer

La lectura individual de las 14 preguntas con dos o más valores candidatos permite agruparlas así:

| Tipo de variante | Ejemplos | Evaluación |
|---|---|---|
| Numeral y palabra | 3/three, 9/nine, 18/eighteen, 12/twelve, 60/sixty, 40/forty, eight/8 | Equivalencias de escritura válidas si la consigna evalúa el dato y no la forma ortográfica |
| Forma contraída y completa | isn't working / is not working | Ambas formas son correctas |
| Respuesta breve y cláusula explicativa | it rained / because it rained | Ambas pueden responder correctamente “Why…?” |
| Sinónimos contextualizados | beach / shore | Requiere criterio editorial; ambas pueden ser naturales en contexto costero, pero la política debe definir si se aceptan equivalencias no literales |
| Fecha en palabra y ordinal abreviado | fourteenth / 14th | Variantes válidas de representación de la fecha |
| Distractores incorrectos mezclados con la clave | am not working / don't working / not work / doesn't work | Defecto confirmado: solo la primera forma es correcta para el contexto |
| Forma nominal incompleta | next to the library / next to library | Defecto probable y claramente no equivalente en inglés estándar; retirar la segunda salvo una decisión justificada de aceptar un fragmento telegráfico |

**Conclusión de clasificación:** no se debe reducir todas las preguntas a una única cadena. Las variantes numéricas y gramaticales equivalentes deben conservarse como respuestas aceptadas explícitas; el contrato del exportador debe impedir que un distractor se convierta en clave por estar dentro del mismo array. La lista de 58 reactivos se mantiene como inventario de revisión individual, pero los defectos claros encontrados hasta ahora son los dos grupos indicados.
