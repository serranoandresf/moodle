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
