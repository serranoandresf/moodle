# Auditoría de duplicación y correspondencia de reactivos con sus unidades

**Corte:** 12 de diciembre de 2026  
**Alcance:** comparación normalizada de los 432 reactivos de unidad de los seis niveles, cotejo de duplicados entre unidades y contraste de reactivos con el pasaje/audio específico. No se importaron bancos ni se ejecutaron intentos de estudiantes.

## 1. Resultado del análisis de duplicados exactos de enunciado

La comparación normalizada detectó seis grupos de enunciados repetidos. La mayoría son encabezados genéricos usados para estructuras distintas (por ejemplo, “Choose the correct sentence” o “Choose the correct question”) y no deben calificarse como duplicación de contenido solo por compartir la frase del enunciado.

Dos casos requieren distinción:

### 1.1 B1 U18 y B2 U23 — mismo reactivo de reported speech

Ambas unidades incluyen exactamente:
- Enunciado: “He ___ me that he was busy.”
- Opciones: said / spoke / talked / told.
- Clave: told.
- Feedback: “Tell is followed by a person.”

La reutilización puede ser una repetición deliberada de una colocación básica en espiral: B1 U18 introduce say/tell y relative clauses; B2 U23 también trabaja reported speech completo. Sin embargo, el reactivo es idéntico y no eleva la demanda en el nivel B2. Se recomienda conservarlo solo si está justificado como repaso de prerrequisito y acompañarlo de un reactivo B2 más complejo (reporting verbs, cambio de tiempo/deícticos o reporte de preguntas/instrucciones). No se clasifica como defecto automático sin decisión del comité curricular.

### 1.2 B2 U19 y C1 U25 — preguntas de mapa repetidas en contexto distinto

B2 U19 trabaja el mapa de Greenfield Eco-Park. Su audio de unidad dice explícitamente que el visitor centre está a la izquierda del camino y que el recycling workshop está opposite el visitor centre. La pregunta “What is opposite the visitor centre?” tiene sustento en ese audio y su respuesta “The recycling workshop” es correcta.

C1 U25, en cambio, trabaja “Cities and the built environment”. La página de C1 presenta el diálogo “Closing Harbour Street to traffic” y la lectura sobre la retirada de una autopista elevada en Corvane. Su guion MP3 de C1 U25 contiene únicamente el diálogo de Harbour Street. Ni la página, ni la lectura, ni el audio de C1 U25 mencionan Greenfield Eco-Park, un visitor centre ni un recycling workshop.

A pesar de ello, el cuestionario de C1 U25 contiene:
- **Q09:** “The visitor centre is on the left of the path.” (True)
- **Q10:** “What is opposite the visitor centre?”; opción correcta “The recycling workshop”.

La retroalimentación de Q09/Q10 también menciona el audio/guía del mapa, no el diálogo sobre Harbour Street. Estas preguntas no tienen base en los materiales de C1 U25; Q10 es además una copia exacta de B2 U19 Q06.

**Clasificación:** discrepancia de contenido confirmada para C1 U25 Q09 y Q10. No es una diferencia menor de redacción: el estudiante debe responder datos que no aparecen en el Listening/Reading de esa unidad. La corrección debe usar preguntas que evalúen el audio/pasaje C1 aprobados, sin trasladar preguntas B2 a C1 ni modificar claves sin evidencia.

## 2. Riesgo pedagógico

Una pregunta fuera de contexto penaliza al estudiante aunque comprenda correctamente todos los materiales asignados. Además:
- el feedback puede conducir al alumno a un audio que no escuchó;
- el banco pierde trazabilidad entre objetivo de unidad, medio, pregunta y clave;
- el nivel C1 puede estar evaluando recuerdo de un mapa B2 en una unidad de planificación urbana, en lugar de comprensión del diálogo sobre movilidad y consulta pública.

El mismo problema puede aparecer en otras unidades si se reutilizan arrays sin actualizar el medio o el texto de referencia. Se requiere una matriz pregunta→objetivo→pasaje/audio→clave para los 432 reactivos, no solo un cotejo por coincidencia de enunciados.

## 3. Corrección propuesta

1. Poner en cuarentena C1 U25 Q09/Q10 para la siguiente versión de release; no eliminar ni alterar intentos existentes.
2. Preparar dos reactivos sustitutos basados exclusivamente en el diálogo Harbour Street y/o en la lectura de Corvane, con evidencia literal suficiente para que la clave sea verificable.
3. Comprobar que Q09 y Q10 de C1 tengan nuevo ID/versionado, feedback alineado y no se reutilice el feedback de Greenfield.
4. Conservar B2 U19 Q06/Q09 si se verifica que coinciden con su audio Greenfield; no alterar ese contenido válido al corregir C1.
5. Revisar B1 U18/B2 U23 “He ___ me...” y documentar si se mantiene como refuerzo espiral; si sí, añadir al B2 un reactivo de mayor complejidad que demuestre progreso.
6. Ejecutar una matriz automatizada/semiautomática para las 36 unidades: cada pregunta debe apuntar a fuente específica (gramática, reading, listening o vocabulario) y a su respuesta justificable.
7. Actualizar GIFT solo después de corregir el esquema shortanswer (E2E-33) y validar el escape del formato (E2E-42).

## 4. Prueba añadida

**E2E-44** comprueba C1 U25 Q09/Q10 contra el material fuente, prueba las preguntas sustitutas en staging, confirma que B2 U19 se conserva y revisa la reutilización B1/B2. También exige una matriz pregunta→objetivo→medio/pasaje→clave en las 36 unidades.

## 5. Estado

- 432 reactivos unitarios parseados y comparados.
- Seis grupos de enunciados repetidos: la mayoría son estructuras genéricas con contenido distinto.
- B1 U18/B2 U23 “He ___ me that he was busy”: duplicado exacto; posible refuerzo espiral, pendiente de aprobación.
- B2 U19 Q06 mapa Greenfield: coincide con su audio; correcto según texto fuente.
- C1 U25 Q09/Q10 mapa Greenfield: no corresponde al diálogo ni a la lectura C1 U25; defecto de correspondencia confirmado.
- No se modificó el banco de preguntas ni el curso en producción.


## 2. Desajuste adicional: B1 U15 Q10 afirma datos no proporcionados

El cuestionario B1 U15 (Technology and trends) incluye:
- Enunciado: “Computer ownership fell overall from 2010 to 2025.”
- Tipo: True/False.
- Clave prevista: True.
- Feedback: “It fell from 55% to 45%.”

La página de la unidad presenta un bloque “Describing trends” con ejemplos lingüísticos: “Smartphone ownership rose sharply”, “Computer ownership fell gradually”, “The figure remained stable” y “The number doubled in five years”. No proporciona una serie de años 2010–2025 ni valores de 55%/45%. El audio de la unidad trata de una avería del teléfono y tampoco aporta esas cifras.

Por tanto, el alumno puede inferir la dirección general (computer ownership fell) del ejemplo de vocabulario, pero no puede verificar el periodo 2010–2025 ni el cambio exacto 55%→45% que el feedback usa como explicación. El reactivo mezcla una tabla ilustrativa de expresiones con datos que no aparecen en el material entregado.

**Corrección:** incluir una tabla/gráfico con los dos valores y años en el recurso que acompaña al quiz, o reescribir la pregunta para que utilice solo la información que sí se presenta. Si el gráfico forma parte de la versión de contenido original, restaurarlo y enlazarlo explícitamente desde el quiz. No cambiar únicamente la clave.



## 3. Desajuste adicional: C2 U32 Q06–Q08 procede de C1 U27 y no corresponde a la unidad

La unidad C2 U32 se titula “Health, mind and society”. Sus recursos son:
- Listening: diálogo sobre una encuesta de bienestar, apoyo en pares, contacto en línea, comparación social y participación en el programa.
- Reading: aislamiento social, salud pública, centros comunitarios, apoyo entre pares y contacto digital.
- Vocabulario: idioms/binomials como “tip of the iceberg”, “double-edged sword”, “under the weather”, “trial and error”, “give and take”.

Sin embargo, el cuestionario C2 U32 contiene:
- **Q06:** “What was the main finding of the survey?” con clave “Most students trusted a story shared by friends.”
- **Q07:** “What proportion rarely look for the original source?” con clave “More than 70 per cent.”
- **Q08:** “The survey included students from every year at the university.” con clave False y feedback “It surveyed first-year students only.”

Estos tres reactivos coinciden con datos del audio C1 U27 “A media literacy project”, que pregunta cómo estudiantes verifican noticias, confianza en historias compartidas y porcentaje que no consulta la fuente original. Ni el audio ni la lectura C2 U32 proporcionan esos datos específicos. La mención de encuestas generales y apoyo social en C2 no justifica las cifras, la confianza en noticias ni que la muestra fuera solo de primer año.

**Clasificación:** tres preguntas fuera de contexto confirmadas. Deben sustituirse por reactivos basados en el diálogo de bienestar y la lectura de aislamiento social, o restaurar una fuente de C2 U32 si existe y forma parte de la versión curricular aprobada. No se deben conservar las claves actuales por la única razón de que provengan de otra unidad.



## 4. Comparación adicional de feedback entre los 432 reactivos

La normalización de las cadenas de retroalimentación encontró cuatro grupos exactos reutilizados:
1. “Use an before a vowel sound.” en A1 U2 y A1 U4. Esto funciona como práctica espiral del mismo punto gramatical, con ejemplos diferentes.
2. “Present continuous describes what is happening now.” en A2 U2 y A2 U5. También es repetición pedagógica de una regla común con oraciones distintas.
3. “Tell is followed by a person.” en B1 U18 y B2 U23. Coincide con el reactivo repetido “He ___ me that he was busy.” y requiere ratificar si es refuerzo espiral o reemplazarlo por un ítem de mayor demanda B2.
4. “The workshop is opposite the visitor centre.” en B2 U19 y C1 U25. B2 U19 está correctamente anclada en el audio Greenfield; C1 U25 no tiene ese material y se trata de la misma copia fuera de contexto descrita en la sección 2.2.

No se detectó un bloque amplio de feedback copiado en todo el banco: los grupos están localizados, y dos son repeticiones didácticas razonables. El cotejo semántico de C2 U32 Q06–Q08 no aparece como feedback literalmente idéntico, pero sí replica tres hechos de la encuesta de C1 U27 en un curso de otra temática, según se describe en la sección 3.


### Impacto en la entrega Writing B1 U15

El mismo faltante de fuente afecta la tarea Writing B1 U15. La consigna solicita “Describe the fictional trend data from the lesson” e indica incluir tres cifras exactas. En el contenido de unidad no se localizó la serie 2010–2025 ni el conjunto de datos 55%→45%; solo hay ejemplos lingüísticos genéricos para describir tendencias. Por tanto, el alumno recibe una tarea de Writing que presupone un gráfico/serie que no aparece en el material de aprendizaje. La corrección debe restaurar una fuente de datos coherente y enlazarla a lección, quiz y Writing, o cambiar la tarea para que use un conjunto de datos proporcionado dentro de la propia consigna.


## 5. Desajuste adicional: la tarea Writing C1 U25 menciona un gráfico de transporte que no se entrega

El prompt de Writing C1 U25 (Urban development report) pide describir “fictional transport data from the lesson” y aporta dentro de la propia consigna estos porcentajes:
- car use: 62% → 41%;
- public transport: 24% → 27%;
- cycling: 4% → 22%;
- periodo: 2000–2025.

Una búsqueda del archivo completo del constructor C1 encontró esas cifras únicamente en la definición de la propia tarea Writing. La página de C1 U25 describe vocabulario, inversión, condicionales, un diálogo sobre cerrar Harbour Street y una lectura sobre la retirada de una autopista elevada en Corvane; no presenta esa tabla/gráfico ni las seis cifras. El diálogo tampoco menciona porcentajes o reparto modal.

El estudiante puede leer los valores dentro de la consigna y escribir algo con ellos, pero no dispone del gráfico fuente que la tarea dice resumir ni de la representación visual cuya comparación pretende medir en una tarea tipo IELTS Academic Task 1. La actividad termina midiendo la transformación de datos que aparecen ya transcritos en el enunciado, no la interpretación de un gráfico recibido.

**Corrección:** adjuntar un gráfico/tabla accesible con todos los valores y años, enlazarlo desde la página de la unidad y desde la tarea Writing, incluir texto alternativo y una tabla de datos equivalente; o rediseñar la tarea para que la fuente esté dentro de la consigna y dejar de afirmar que proviene de la lección. Mantener los valores consistentes en el enunciado, rúbrica y recursos.


## 7. Dos desajustes adicionales de fuente detectados en la segunda pasada

### 7.1 B2 U24 Q10/Q11 — falta el aviso cotidiano que las preguntas presuponen

B2 U24 se titula “Travel, culture and globalisation”. La página contiene:
- práctica de paráfrasis y collocations;
- audio “The Old Harbour Heritage Walk”;
- lectura “The price of popularity” (turismo en Valdora);
- tabla de visitantes internacionales.

Los 12 reactivos incluyen dos preguntas que exigen un aviso no localizado en la página ni en el guion de audio:
- Q10: “What does the notice say about the swimming pool?” (clave: cerrado el lunes de 9 a 1 por limpieza).
- Q11: “Guests should inform reception before ______ on the day of departure to extend their stay.” (clave: 11 a.m.).

El objetivo de la guía incluye “leer un aviso cotidiano”, pero no aparece un aviso de piscina ni una política de recepción para huéspedes. Por eso el problema se clasifica como **recurso fuente ausente**, no simplemente como dos preguntas temáticamente distintas: la intención didáctica podría ser válida, pero el estímulo que permite contestarlas no está disponible en la unidad examinada.

**Corrección:** incluir en B2 U24 un aviso auténtico/ficticio claramente identificado (por ejemplo, aviso del hotel y aviso de piscina) con versión accesible en texto, o sustituir Q10/Q11 por reactivos sustentados por el contenido actualmente publicado.

### 7.2 C2 U32 Q06–Q08 — preguntas copiadas de la unidad de medios C1 U27

C2 U32 (“Health, mind and society”) enseña idioms/binomials, con audio sobre apoyo en línea, bienestar y grupos de apoyo, y lectura sobre el coste social del aislamiento. No menciona:
- estudiantes que confían en una noticia compartida por amigos;
- porcentaje de alumnos que no buscan la fuente original;
- una encuesta limitada a estudiantes de primer año.

Sin embargo, C2 U32 Q06–Q08 preguntan exactamente por esos elementos:
- Q06: qué encontró la encuesta sobre confiar en historias compartidas;
- Q07: qué proporción no consulta la fuente original (más de 70%);
- Q08: si la encuesta incluyó todos los años universitarios (clave False; solo primer año).

Esos detalles están explícitamente en C1 U27 (“Media, information and truth”), tanto en el audio de alfabetización mediática como en las preguntas de esa unidad. El conjunto C2 U32 parece haber heredado tres preguntas de C1 U27 sin sustituir el texto de origen.

**Clasificación:** discrepancia de fuente confirmada. El alumno de C2 U32 debe responder datos no presentados en su página, audio ni reading. Además, la repetición exacta de datos de C1 reduce la independencia de los dos bancos.

**Corrección:** reescribir Q06–Q08 utilizando el audio y reading de C2 U32 (bienestar, apoyo entre pares, aislamiento y límites del contacto digital), o añadir un estímulo C2 específico que contenga los datos preguntados. No trasladar un banco de nivel sin trasladar y aprobar su fuente.

## 8. Matriz consolidada de desajustes confirmados

| Nivel/unidad | Reactivos | Evidencia de la unidad | Evidencia preguntada | Diagnóstico |
|---|---|---|---|---|
| B2 U24 | Q10–Q11 | Audio de recorrido por el puerto; reading de turismo en Valdora; tabla de visitantes | Aviso de piscina y recepción/hora límite de huéspedes | Falta el aviso fuente que la guía promete |
| C1 U25 | Q09–Q10 | Audio de cierre de Harbour Street; reading de la autopista en Corvane | Mapa Greenfield: visitor centre y recycling workshop | Reactivos pertenecen a B2 U19, no a C1 U25 |
| C2 U32 | Q06–Q08 | Audio/reading de bienestar y aislamiento | Encuesta de confianza en noticias/fuentes de C1 U27 | Tres reactivos trasladados desde C1 U27 sin cambiar fuente |

Estos casos justifican tratar el cotejo de 432 preguntas como una condición de liberación, no limitarse a revisar duplicados por texto. Un banco puede tener 12 preguntas y pasar los checks estructurales del constructor aunque una o varias dependan de información ausente.



## 9. Revisión True/False/Not Given

La pasada dirigida de T/F/NG no encontró nuevas claves invertidas, aparte de los desajustes de fuente ya descritos. Se detectó B1 U18 “Mr Adams is retired” como Not Given técnicamente correcto pero editorialmente pobre: el personaje no aparece en la lectura. El anexo `docs/anexo-auditoria-truefalse-notgiven-2026-12-12.md` establece el estándar para referirse a personas/objetos que sí aparecen en el texto y exigir evidencia de ausencia, no un referente ajeno.
