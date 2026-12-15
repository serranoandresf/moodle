# Anexo de bloqueo de aceptación — Inglés A1–C2

**Corte:** 13 de diciembre de 2026  
**Rama incorporada:** `integration/assessment-async-safe-2026-12-13` (PR #47), con aportes compatibles de PR #40.  
**Estado:** revisión documental/estática. Los casos E2E citados no se consideran aprobados por lectura de código; deben repetirse en una instancia Moodle aislada, con cuentas ficticias y evidencia conservada.

## 1. Dictamen

La integración #47 reúne la ampliación de audio local, la entrega asincrónica de Speaking y las barreras técnicas del certificado, tomando los componentes compatibles de #40. No convierte por sí sola el piloto en un programa académico validado ni resuelve las brechas de contenido, medición, privacidad, accesibilidad, seguridad y recuperación registradas en la auditoría global #36.

**No apto todavía para publicación como evaluación de alto impacto ni para emisión real de certificados.** La credencial debe seguir limitada a constancia interna de finalización, pendiente de autorización del titular legal y de la política institucional. No se ha aprobado equivalencia MCER, IELTS o TOEFL.

## 2. Discrepancias matemáticas de los umbrales

Los porcentajes escritos en Moodle no coinciden necesariamente con la primera puntuación alcanzable, porque los reactivos y la rúbrica usan puntos discretos e iguales.

| Componente | Configuración | Escala efectiva | Primer resultado aprobatorio |
|---|---:|---:|---:|
| Cuestionario de unidad (12 reactivos) | 70/100 | 12 puntos iguales | 9/12 = 75% |
| Examen objetivo final (15 reactivos) | 75/100 | 15 puntos iguales | 12/15 = 80% |
| Writing/Speaking (4 criterios × 0–4) | 11,2/16 | suma entera de 0 a 16 | 12/16 = 75% |

Consecuencias y decisiones necesarias:

- El umbral de 11,2/16 está anunciado como 70%, pero la escala bruta actual salta de 11/16 (68,75%) a 12/16 (75%). La rúbrica, descrita como piloto/formativa, se utiliza además como puerta obligatoria de finalización.
- El modelo de suma compensatoria permite que 4+4+4+0 = 12/16 complete el corte. Coordinación debe decidir si basta la compensación o si algún criterio esencial necesita mínimo propio.
- Los verificadores internos de A2–C2 describen un número de intentos diferente al que aplica después la capa común. La prueba de aceptación debe comprobar el estado final persistido, no solo los logs parciales del constructor.
- El corte y su redacción deben aprobarse formalmente. No cambiar unilateralmente las notas, los pesos o la política de intentos.

**Aceptación:** tabla de conversión estudiantil, umbrales ratificados, casos de frontera probados en Moodle y logs que reporten la configuración final efectiva.

## 3. Coherencia entre preguntas, fuentes y habilidades

La auditoría global #36 registró estos casos concretos. PR #40 no modifica los bancos principales de preguntas A2–C2; por tanto siguen abiertos hasta cotejar la versión exacta de la rama y corregirla con fuentes aprobadas:

| Caso | Hallazgo que se debe resolver |
|---|---|
| B1 U15 Q10 | Afirma una variación de propiedad de computadores de 55% a 45% entre 2010 y 2025, pero la lección revisada no presenta esa serie. |
| B1 U18 T/F/Not Given | “Mr Adams is retired” se marca Not Given, aunque el referente no aparece en la lectura. |
| C1 U25 Q09–Q10 | Pregunta por Greenfield Eco-Park, pero el audio/reading de esa unidad tratan otros contenidos; el material Greenfield corresponde a B2 U19. |
| B2 U24 Q10–Q11 | Requiere un aviso de piscina y una regla de recepción no localizados en la lección/audio revisados. |
| C2 U32 Q06–Q08 | Utiliza datos de una encuesta de alfabetización mediática asociada a C1 U27, no de la unidad C2 sobre bienestar y aislamiento. |
| C1/C2 examen final | Q15 interpreta una fuente de Reading/datos, pero aparece dentro del bloque rotulado Language use; el blueprint y la clasificación necesitan corrección y aprobación. |
| B2 examen final Q03 | El mapa espacial se presenta como tabla visual sin una descripción lineal accesible. |
| C1 U27 | El audio incluye una frase y fechas que no aparecen en la transcripción visible. |

También permanecen como controles de aceptación: revisar los 432 reactivos de unidad y 90 de examen final contra objetivo, fuente, clave, distractores y feedback; comprobar las variantes shortanswer y hacer exportación/importación GIFT de ida y vuelta con fixtures; confirmar la secuencia del texto de apoyo frente a las preguntas que dependen de él.

**Aceptación:** matriz pregunta→objetivo→fuente→clave→feedback, correspondencia exacta audio/transcripción y un solo bloque/habilidad por reactivo, con versión y aprobación académica registradas. No alterar intentos o bancos de producción para resolver hallazgos.

## 3A. Sincronización de bancos de preguntas existentes

La lectura del helper compartido de construcción de cuestionarios detecta que importa el GIFT únicamente cuando el banco/categoría de preguntas está vacío (`existingquestions === 0`). Cuando ya existe al menos una pregunta, el código reutiliza los registros persistidos y los agrega al cuestionario; no reconcilia cada pregunta con la definición actual del array PHP.

**Consecuencia:** corregir el array de preguntas de un constructor no garantiza que el cambio llegue a un curso Moodle ya creado. Incluso un nuevo build puede seguir usando preguntas antiguas. Una reparación de C1 U25, B2 U24, C2 U32 u otro banco necesita una migración versionada, no destructiva y específica por pregunta.

**Nueva barrera estática en esta rama:** el helper compartido construye la lista exacta de nombres esperados (`UDO-ENG-…-Q01`, etc.), busca solo esos nombres en el banco de la actividad y falla si falta alguno o hay duplicados; después comprueba la secuencia de slots y el número de referencias persistidas. La lectura de `question_references` reconoce correctamente `version = NULL` como la versión utilizable más reciente no borrador, que es el comportamiento de los cuestionarios creados por la API estándar de Moodle 5.2. Los bancos con versiones posteriores a la versión base requieren migración controlada y el constructor se detiene sin modificar slots históricos. Esto evita adjuntar silenciosamente preguntas ajenas o un banco incompleto. Sin embargo, todavía no compara texto, opciones, claves ni feedback contra el array fuente. Por tanto, un banco con nombres correctos y contenido antiguo puede pasar el control; la migración de contenido/versiones sigue bloqueada hasta E2E-57. Las rutinas de adjunto de Listening, Reading, mapas y encabezados ahora consultan intentos, calificaciones, completaciones y el historial del curso antes de tocar `question.questiontext` o el file area: si hay evidencia histórica, no editan la pregunta en sitio y registran un hold de revisión. El constructor también preserva el umbral del Gradebook, reglas de finalización, intentos/paginación y restricciones `availability` en actividades/cursos con evidencia. Estas protecciones son estáticas y todavía requieren staging.

**Distinción importante:** Moodle 5.2 core `quiz_add_quiz_question()` busca la entrada de banco (`question_bank_entry`) ya incluida en el quiz y devuelve `false` si esa misma entrada ya tiene slot. Por tanto, repetir la llamada para la misma pregunta no debería duplicar la ranura. El hueco real está antes: el constructor UDO solo importa GIFT cuando la categoría no contiene ninguna pregunta; si la categoría ya está poblada, las nuevas preguntas o correcciones del array no se importan automáticamente. Además, una nueva versión del banco necesita una decisión de actualización explícita para intentos futuros, preservando el historial.

### Correcciones de fuente aplicadas en esta rama (sin sincronización de banco todavía)

- **B1 U15:** la lección contiene ahora una tabla de tecnología de uso completamente ficticia, identificada expresamente como material de práctica. Computer ownership baja de 55% a 45% entre 2010 y 2025; también hay dos series adicionales para la tarea Writing.
- **B1 U18:** el reactivo Not Given se refiere al adolescente que sí aparece en la lectura y pregunta por un dato de residencia que el texto no revela.
- **C1 U25:** se añadió la tabla de transporte ficticia que ya pedía la consigna Writing (car 62→41%, public transport 24→27%, cycling 4→22%). Los dos reactivos que dependían de Greenfield Eco-Park se sustituyeron por evidencia del audio de Harbour Street.
- **B2 U24:** las dos preguntas que dependían de un aviso de piscina/recepción inexistente se sustituyeron por detalles presentes en la lectura sobre Valdora.
- **C2 U32:** las tres preguntas copiadas de una encuesta de alfabetización mediática se sustituyeron por preguntas sobre el grupo de apoyo, la limitación de las encuestas y el contacto digital, a partir del audio/lectura de bienestar.

Estas son correcciones de los arrays de construcción y del contenido de página, no pruebas de que un banco Moodle ya poblado se haya actualizado. El estado de persistencia permanece **Not run** hasta ejecutar E2E-57; no se deben declarar corregidos en producción solo por el cambio en Git.

### E2E-57 — Sincronización no destructiva de bancos preexistentes

1. Crear una copia descartable de cada curso afectado y registrar cantidad de intentos, cuestionarios, question-bank entries, versiones y slots.
2. Ejecutar el constructor dos veces sin cambios; confirmar que no duplica preguntas, slots, criterios ni archivos, y que las referencias `version = NULL` se resuelven a la última versión no borrador según Moodle 5.2.
3. Modificar en la rama una sola pregunta de prueba y volver a ejecutar el constructor; confirmar si el banco y el slot cambian o permanecen con la versión antigua.
4. Repetir con un curso que tenga intentos históricos ficticios. El proceso debe preservar intentos, notas, feedback, question usage, orden de slots, referencias fijadas y versión efectiva cuando la referencia sea `NULL`. También comprobar que Listening/Reading/mapa/encabezados no actualizan `question` ni sus file areas en sitio, y que se preservan umbrales, finalización, paginación y restricciones `availability` cuando existe evidencia.
5. Diseñar una estrategia explícita de versionado: conservar versión usada por intentos históricos, crear revisión nueva para intentos futuros y actualizar slots solo cuando la política de publicación lo autorice. No borrar preguntas ni resetear intentos.
6. Confirmar con query/API Moodle la correspondencia de cada número de ítem con el identificador, versión, stem, opciones, clave, feedback y fuente esperados.
7. Añadir controles de conteo y nombres exactos: un banco no debe importar preguntas ajenas ni permitir que un número superior al blueprint se agregue al quiz.
8. Documentar cómo se propaga una corrección en el futuro, quién la autoriza y qué sucede con estudiantes que ya iniciaron o completaron una evaluación.

**Aprobado cuando:** la definición del constructor y las versiones persistidas coinciden para nuevas sesiones, los intentos históricos permanecen íntegros, no hay preguntas duplicadas o ajenas y la migración se prueba dos veces sin efectos laterales.

**Estado:** Not run. No modificar bancos ni intentos de producción.

### Correcciones complementarias de esta rama que aún necesitan prueba

- **B2 mapa Northbridge:** el helper de mapa ahora incluye una descripción espacial lineal vinculada al diagrama por `aria-describedby`, sin asociar funciones a números de sala ni revelar respuestas. Esto mejora instalaciones limpias; el helper actual solo lo inserta cuando falta el marcador, por lo que una pregunta que ya tenga el mapa no recibe la descripción automáticamente. Requiere migración versionada y prueba con lector de pantalla.
- **C2 tareas finales:** la consigna final de Writing ahora exige síntesis crítica de dos posturas ficticias sobre biblioteca física/acceso digital; Speaking propone un dilema de asignación de presupuesto con intereses en conflicto. Se distingue así el estímulo C2 del C1. El tiempo de referencia y la longitud de Writing siguen sujetos a pilotaje; no se consideran validados.

### E2E-58 — Accesibilidad y versionado del mapa B2

1. Instalar el cuestionario B2 final en un Moodle de prueba y confirmar que el mapa conserva su geometría.
2. Confirmar que la descripción lineal está disponible mediante el texto asociado a `aria-describedby` y que el lector de pantalla anuncia entrada, corredor, habitaciones izquierda/derecha y habitación al final.
3. Verificar que la descripción no asigna funciones a habitaciones ni contiene pistas de respuestas del audio.
4. Probar teclado, zoom, móvil y ambos idiomas de interfaz; confirmar que la tabla visual y la descripción no se contradicen.
5. Repetir con pregunta existente que ya tenga el marcador del mapa. Si no contiene descripción accesible, diseñar una nueva versión de la pregunta y preservar la versión que usaron intentos históricos.

**Estado:** Not run. No editar preguntas de producción en el lugar.

### E2E-59 — Protección de consignas finales con evidencia histórica

1. En staging, crear una actividad final sin entregas y comprobar que una modificación autorizada de la consigna puede aplicarse.
2. Crear una segunda actividad con una entrega ficticia y una tercera con calificación ficticia; volver a ejecutar el constructor con texto cambiado.
3. Confirmar que el constructor se detiene ante registros en `assign_submission` o `assign_grades` y que el nombre, texto, formato, entrega y calificación existentes permanecen intactos.
4. Verificar que una consigna no modificada sigue siendo idempotente aunque tenga evidencia histórica.
5. Si hace falta modificar una tarea que ya recibió evidencia, crear una actividad versionada aprobada por coordinación; no sobrescribir, borrar ni reiniciar los registros antiguos.
6. Comparar la tarea C1/C2 visible, la rúbrica activa y muestras ancla; validar el tiempo, la longitud, la carga de síntesis y los ajustes razonables antes de aceptación.

**Estado:** Not run. Esta protección no sustituye la creación de una actividad versionada cuando ya existe evidencia.

### E2E-60 — Secuencia de lectura y clasificación de habilidades en finales C1/C2

1. En staging limpio, abrir el examen C1 como estudiante. Confirmar que la lectura y su tabla aparecen en la primera pregunta dependiente (Q06), antes de responder Q06–Q08 y Q15.
2. Abrir el examen C2 como estudiante. Confirmar que el pasaje y el gráfico aparecen antes de Q05, primera pregunta de Reading; las preguntas Q05–Q07 deben poder contestarse con el mismo texto mostrado arriba.
3. Verificar que el encabezado Language use cubre Q09–Q14 en C1 y Q08–Q14 en C2; Q15 debe tener su encabezado independiente de Reading/data interpretation.
4. Comparar el blueprint de 15 ítems con la clasificación efectiva de cada pregunta y confirmar que Q15 no se informa como Language use.
   - C1 en esta rama: Q01–Q05 Listening; Q06–Q08 Reading; Q09–Q14 Language use; Q15 Reading/data (5/4/6).
   - C2 en esta rama: Q01–Q04 Listening; Q05–Q07 Reading; Q08–Q14 Language use; Q15 Reading/data (4/4/7).
   - Estas distribuciones reflejan la clasificación de los reactivos, no una ponderación aprobada. Al ser reactivos de igual marca, también son los pesos efectivos aproximados; el comité debe ratificarlos o rediseñarlos.
5. Repetir con un banco Moodle que ya tenga la versión anterior, que insertaba el pasaje C2 en Q06 y mezclaba Q15 bajo el encabezado Language use. La corrección debe crear versiones nuevas y conservar intentos/uso de preguntas históricos; no actualizar directamente preguntas usadas.
6. Confirmar orden visual, foco, lector de pantalla y móvil: lectura primero, preguntas después, y referencias claras a la tabla en Q15.

**Estado:** Not run. La rama corrige la definición del constructor para instalaciones limpias; bancos previos necesitan migración versionada.

### E2E-61 — Integridad de los 24 audios suplementarios

1. En una instancia Moodle descartable, generar los 24 MP3 desde los scripts locales incluidos en la imagen y conservar el inventario de nombre, tamaño, duración y SHA-1 de cada archivo.
2. Ejecutar el configurador por primera vez. Confirmar que las 24 pistas se adjuntan a las páginas U01–U06 previstas, que cada reproductor usa el archivo correspondiente y que no hay pistas omitidas.
3. Ejecutar el configurador una segunda vez sin cambiar fuentes. Confirmar que todas las pistas quedan reconocidas como ya adjuntadas, no se crean duplicados de HTML o archivo y las páginas no reciben revisiones innecesarias.
4. En una copia descartable, sustituir deliberadamente un MP3 generado por un archivo distinto con el mismo nombre, manteniendo el archivo Moodle previamente adjuntado. Ejecutar de nuevo el helper y confirmar que compara el SHA-1 de la fuente con el `contenthash` del archivo almacenado, detecta la diferencia, registra el recurso omitido y no sobrescribe el archivo ni modifica el contenido de página.
5. Confirmar que el control de inicio aborta si `skipped > 0` o si el número de recursos adjuntados/ya adjuntados es distinto de 24.
6. Si el marcador de una pista ya existe, comprobar que el fragmento contenga el elemento `<audio>`, la ruta `@@PLUGINFILE@@` esperada, el enlace alternativo y el título esperado. Simular un marcador conservado con el reproductor eliminado o alterado; el helper debe marcarlo como omitido y el arranque debe abortar, sin asumir que el marcador por sí solo significa que el audio funciona.
7. Publicar cualquier audio revisado con un nombre versionado nuevo, actualizar el mapa de referencia y probar la sustitución en una nueva instancia o revisión de página; no sobrescribir medios históricos en el lugar.
8. Reproducir muestras en cada nivel y verificar con audición humana que el MP3 no está truncado, vacío, silencioso ni intercambiado entre unidades. La igualdad de hash valida integridad binaria, no calidad didáctica ni sincronización de transcripción.

**Aprobado cuando:** generación y adjuntos son 24/24; segunda ejecución idempotente; una discrepancia artificial es detectada y bloquea inicio sin sobrescribir datos; los audios versionados se reproducen y se verifican contra sus textos.

**Estado:** Not run. La rama añade detección de discrepancias SHA-1; no se ha ejecutado el build ni una instalación Moodle aislada.

### E2E-62 — Round-trip del serializador GIFT A1–C2

1. En staging con Moodle 5.2, generar un fixture de prueba que incluya en stem, respuesta y feedback cada carácter reservado: barra invertida, `#`, `=`, `~`, llaves, dos puntos, saltos de línea y retorno de carro.
2. Ejecutar el generador GIFT y revisar que cada carácter se escape según el importador oficial de Moodle; confirmar que no se crean accidentalmente respuestas, separadores de feedback o nombres de preguntas adicionales.
3. Importar el fixture con `qformat_gift` usando la misma configuración que los constructores UDO; confirmar la cantidad de preguntas, tipo, respuesta correcta, alternativas aceptadas y feedback.
4. Exportar las preguntas importadas nuevamente a GIFT y comparar semánticamente el resultado con el fixture original; ignorar únicamente normalizaciones permitidas de espacios/HTML.
5. Probar los cuatro tipos que usa el generador (multichoice, truefalse, shortanswer y los casos específicos definidos en bancos finales), incluidos shortanswer con dos variantes genuinamente equivalentes.
6. Confirmar que una alternativa shortanswer incorrecta no queda aceptada. En A1 final Q02 la rama ahora solo acepta “next to the library”; “next to library” se retiró.
7. Ejecutar los constructores dos veces en una copia descartable, verificar que no se duplican preguntas/slots y probar el caso con un banco ya poblado por separado (E2E-57).

**Aprobado cuando:** el round-trip conserva significado, claves, distractores y feedback en todos los fixtures; no se crean reactivos espurios y las variantes shortanswer son exactamente las aprobadas.

**Estado:** Not run. La rama incorpora escapes; no se ha ejecutado importación/exportación Moodle ni se han migrado bancos persistidos.

### E2E-63 — Unicidad de clave en reactivos de opción múltiple

1. En staging, revisar el reactivo C1 U26 sobre la oración hendida (cleft sentence) después de la corrección de esta rama.
2. Confirmar que la opción incorrecta usa una discordancia sujeto-verbo (“It were the shareholders…”) y que la opción con “It was the shareholders who approved…” es la única respuesta aceptada.
3. Aplicar el mismo criterio a cada pregunta de opción múltiple: leer todas las opciones en su contexto completo y comprobar que ningún distractor sea gramatical o semánticamente defendible bajo la consigna.
4. Registrar para cada respuesta candidata la razón lingüística de aceptación/rechazo; no asumir que la clave numérica demuestra unicidad.
5. Probar la pregunta importada en Moodle y verificar que solo la clave aprobada recibe fracción 100%; revisar feedback tras una respuesta correcta e incorrecta.
6. Repetir con cualquier reactivo modificado dentro de un banco ya existente mediante versión nueva, preservando los intentos que usaron la versión anterior.

**Estado:** Not run. La rama corrige C1 U26; no se ha ejecutado la revisión completa de los 432 reactivos de unidad y 90 finales ni una importación real.

### E2E-64 — Sincronización completa de la transcripción de Listening C1 U27

1. En staging, generar el MP3 de C1 U27 desde generate-c1-audio.sh y conservar el hash, duración y guion utilizado.
2. Abrir la lección C1 U27 con perfil de estudiante. Confirmar que la transcripción contiene los siete turnos del guion, en el mismo orden y sin omisiones: presentación del proyecto; pregunta “And what did you find?”; hallazgo del 70%; limitación de la muestra de primer año; registro de esa limitación; contraste entre titulares y fotografías; y propuesta de quiz con la fecha final 22, no 29.
3. Comparar palabra por palabra el texto de la página con los siete turnos del script, ignorando solo los rótulos A/B, las etiquetas HTML y los espacios. La rama ya incluye la transcripción V2 cuyo texto, sin esos rótulos, coincide con el guion fuente.
4. Abrir las preguntas de la unidad y comprobar que porcentaje, fecha límite y limitación de la muestra se pueden responder usando tanto el audio como la transcripción visible.
5. En una copia antigua del curso, confirmar que el migrador reemplaza el bloque anterior completo solo si coincide exactamente con la versión de main; preserva el resto de la página. Una segunda ejecución debe reconocer el marcador V2 y no crear otra revisión.
6. Simular una edición manual en el bloque antiguo antes de migrar. El constructor debe detenerse con revisión manual requerida, no sobrescribirla.
7. Inspeccionar el texto con teclado/lector de pantalla; la transcripción completa debe estar disponible incluso cuando el audio no se reproduce.

**Estado:** Not run. El texto V2 y el reemplazo versionado están en la rama; el MP3 no se reprodujo y la migración Moodle todavía no se ha ejecutado.

### E2E-65 — Backfill aditivo de fuentes B1 U15 y C1 U25 en páginas existentes

1. Crear una copia Moodle con páginas B1 U15 y C1 U25 anteriores a las nuevas tablas. Conservar copias de su HTML, revisión, timemodified y archivos embebidos.
2. Ejecutar los constructores. Confirmar que B1 U15 recibe el bloque ficticio de tecnología (55→45% de propiedad de computadores, smartphone y online study) y C1 U25 recibe la tabla de transporte de Corvane (car 62→41%, public transport 24→27%, cycling 4→22%).
3. Verificar que todo el contenido original permanece idéntico antes de los bloques nuevos y que los archivos/recursos existentes no cambian.
4. Ejecutar el constructor por segunda vez. Confirmar que cada marcador existe una sola vez y que la revisión de página no incrementa por un bloque ya válido.
5. Corromper deliberadamente un marcador conservando el comentario pero quitando uno de los datos requeridos. Confirmar que la función falla cerrada y no añade otra copia.
6. En una instalación limpia, comprobar que el HTML inicial ya contiene los marcadores y que el configurador no añade una segunda tabla.
7. Probar las tres tareas dependientes: B1 U15 Q10 y Writing; C1 U25 Writing; confirmar que las cifras visibles corresponden exactamente a las consignas y preguntas.
8. Registrar versiones y hashes de los fragmentos añadidos; cualquier cambio posterior debe usar un nuevo marcador/versionado y no sobrescribir el contenido histórico.

**Aprobado cuando:** el backfill es aditivo, idempotente, no destructivo y los reactivos y consignas utilizan exactamente los datos visibles.

**Estado:** Not run. El código de esta rama agrega bloques de contenido en páginas existentes sin sustituir el resto de la página.

### E2E-66 — Sincronización de transcripciones B1 U14/U16/U17/U18

1. En Moodle de prueba, regenerar los audios locales B1 U14, U16, U17 y U18 desde generate-b1-audio.sh; conservar hashes y guiones fuente.
2. Confirmar que las páginas muestran el texto exacto, incluyendo las frases añadidas:
   - U14: introducción “Today I'd like to tell you about my childhood in a small fishing village on the coast.”
   - U16: turno final “Let's use both ideas. We can start the talk with the bike lanes.”
   - U17: introducción “Today I'll explain how glass is recycled.” y cierre “This process can be repeated many times, and it saves a lot of energy.”
   - U18: pregunta “Who will use the centre?” y respuesta “Families and young people who live in the neighbourhood.”
3. Reproducir cada audio y seguir la transcripción; comprobar que no hay frases extra, omisiones o datos distintos.
4. En una copia antigua del curso, confirmar que el constructor reemplaza solo el bloque previo exacto y añade su marcador de versión. Preservar todo el resto del HTML de la página.
5. Cambiar manualmente una palabra del bloque antiguo antes de actualizar y volver a ejecutar el constructor. Debe detenerse con revisión manual requerida, sin reemplazar la página.
6. Ejecutar dos veces después de una migración correcta. La segunda pasada debe detectar el marcador y no crear otra revisión ni duplicar texto.
7. Comprobar que los cuestionarios/consignas dependientes conservan los datos del audio actualizado.

**Estado:** Not run. La rama contiene los cuatro reemplazos exactos con guarda de versión; no se ha ejecutado la migración Moodle ni se escucharon los MP3.

### E2E-67 — Sincronización de transcripciones B2 U20/U22/U23

1. En staging, generar localmente los MP3 de B2 U20, U22 y U23 y comparar su contenido hablado con la transcripción que ve el estudiante.
2. U20 debe incluir “Let's check his email” en el turno de A antes de “Look. He says…”.
3. U22 debe mostrar los turnos de A/B completos, incluida la elección entre doctor y nurse, “The nurse is easier to reach”, preparación de preguntas y la frase final sobre cerrar la ventana porque hace frío.
4. U23 debe incluir “How can I help?”, el deletreo “M E N D E S” y “How much is the course?”, con turnos A/B y todos los importes.
5. Verificar escucha, texto, teclas, lector de pantalla y reproducción en móvil/escritorio.
6. Migrar páginas antiguas solo si el bloque anterior completo coincide exactamente; preservar ediciones manuales desconocidas y detenerse si no coincide.
7. Ejecutar el constructor dos veces para verificar que los marcadores evitan duplicados y que el recuento de revisiones solo aumenta en la primera migración.

**Estado:** Not run. La rama actualiza las transcripciones conocidas con una guarda de reemplazo exacto.

### E2E-68 — Sincronización de transcripciones y evidencia C2 U31/U32

1. Regenerar los audios locales C2 U31 y U32 y comprobar que sus cinco turnos coinciden exactamente con las transcripciones nuevas, ignorando solo rótulos de hablante y HTML.
2. En U31 confirmar que la página ya no contiene frases no pronunciadas en el MP3 (“I expected the exhibition…”, “The first room was beautifully arranged” o “I would call the collection…”).
3. En U31 verificar que las preguntas usan solo evidencia audible. El reactivo True/False que antes afirmaba que el expositor encontró la muestra convencional se sustituyó por uno sobre la descripción audible de las pinturas como “sentimental rather than genuinely moving”; la clave esperada es True.
4. En U32 confirmar que la transcripción no introduce “Agreed. And” y termina con el turno exacto “The programme needs some give and take between students and staff.”
5. En un Moodle limpio, comprobar stem, tipo truefalse, clave y feedback tras importar el banco. En uno ya poblado, usar nueva versión de pregunta y preservar intentos históricos (E2E-57).
6. En páginas antiguas, comprobar que la migración actualiza solo los bloques anteriores exactos y se detiene ante cualquier edición manual; repetir el constructor para verificar idempotencia.
7. Escuchar ambos MP3 completos y comparar la transcripción palabra por palabra; no dar la prueba por aprobada solo por leer el script de síntesis.

**Estado:** Not run. La rama sincroniza ambas transcripciones y el reactivo de U31; no se han generado ni reproducido los MP3 ni migrado bancos persistidos.

### E2E-69 — Sincronización de transcripción C1 U28

1. Regenerar el audio C1 U28 con generate-c1-audio.sh y comparar cada turno con la transcripción V1.
2. Confirmar que la página incluye el turno inicial de B: “And researchers estimate that nearly half may disappear by the end of this century.”
3. Comprobar que los otros cuatro turnos permanecen exactos: número aproximado de idiomas, factores de pérdida, caso del galés y necesidad de oportunidades de uso cotidiano.
4. En una página antigua, comprobar que el constructor sustituye únicamente el bloque conocido que coincide exactamente con main y conserva el resto del contenido.
5. Cambiar una palabra manualmente antes de la migración y confirmar que el constructor se detiene, sin sobrescribir la edición.
6. Repetir después de una migración correcta; el marcador UDO_C1_U28_AUDIO_TRANSCRIPT_V1 debe impedir una segunda revisión.
7. Reproducir el MP3 y validar transcripción accesible en escritorio, móvil y lector de pantalla.

**Estado:** Not run. La definición fuente y el migrador versionado están en la rama; no se ha ejecutado la migración ni se ha reproducido el MP3.

### E2E-70 — Reconciliación textual completa de los 36 diálogos A1–C2

1. En staging, obtener los 36 guiones canónicos de audio (seis por nivel A1, A2, B1, B2, C1 y C2) y las 36 transcripciones de página que ve el estudiante, después de aplicar las migraciones aprobadas.
2. Para cada unidad, comparar el orden de las palabras del guion con el bloque de transcripción correspondiente. Se permite normalizar únicamente etiquetas A/B/C/Journalist/Volunteer, etiquetas HTML, espacios, puntuación y marcas diacríticas; no se permite omitir, resumir, añadir o cambiar palabras de contenido.
3. La revisión estática de esta rama ya obtuvo 36/36 pares coincidentes tras esa normalización. Repetir el cotejo sobre el contenido persistido de Moodle y guardar el informe por nivel/unidad.
4. Verificar que cada página apunta al MP3 del mismo nivel/unidad y que ninguna pista se intercambia, trunca o deja sin recurso alternativo.
5. Reproducir las 36 pistas en escritorio y móvil; revisar pronunciación, acento, velocidad, pausas, inteligibilidad, volumen, corte inicial/final y coherencia con la transcripción mediante revisión humana.
6. Probar con perfil estudiante y lector de pantalla que la transcripción está disponible y completa sin depender del audio.
7. Cuando una revisión cambie el guion, actualizar el texto mediante nuevo marcador/versionado, preservar historial y volver a ejecutar todo el cotejo. No sobrescribir una transcripción editada manualmente sin revisión.
8. Registrar cada MP3 final con nombre, tamaño, duración, hash, fecha de generación y nivel/unidad.

**Aprobado cuando:** las 36 parejas persistidas de guion/transcripción coinciden, las pistas se reproducen correctamente y la revisión humana confirma calidad de voz y contenido. La igualdad de texto no sustituye la escucha de los MP3.

**Estado:** La comparación estática de los 36 pares fuente de esta rama pasó 36/36. No se ha ejecutado la migración Moodle, regenerado/reproducido los 36 MP3 ni completado la revisión humana.

### E2E-71 — Separación técnica de funciones en aprobación de certificados

1. En un Moodle 5.2 de staging, instalar local_udogradeguard desde plugins/local/udogradeguard y ejecutar la actualización normal del sitio. Confirmar que el componente aparece instalado, que ambos observers quedan registrados y que la capability local/udogradeguard:approve existe en contexto de actividad.
2. Confirmar que Manager recibe la capability por arquetipo; Editing teacher y los demás roles no la reciben automáticamente. Crear además un usuario sin ese permiso. La cuenta de estudiante no debe recibir la capability. Solo conceder el permiso a otra persona coordinadora mediante asignación explícita aprobada y documentada; si se autoriza a una persona que no sea Manager, documentar su identidad institucional, aprobación de coordinación, asignación contextual de local/udogradeguard:approve y fecha de revisión/revocación.
3. Probar cada una de las seis actividades internas UDO-ENG-A1/A2/B1/B2/C1/C2-CERT-APPROVAL, no una tarea ordinaria.
4. Intentar autoaprobar como estudiante normal y como administrador inscrito como estudiante: introducir 100/100 desde la interfaz de calificación de Assignment. El observer debe rechazar la nota, limpiar assign_grades.grade y el valor del Gradebook, y dejar la actividad explícitamente incompleta.
5. Repetir el intento desde una modificación directa/override del Gradebook. El observer core user_graded debe producir el mismo resultado; el evento de limpieza con finalgrade null no debe crear recursión.
6. Hacer que una cuenta distinta, pero sin local/udogradeguard:approve, intente registrar 100/100. Debe rechazarse igual. El historial de Gradebook y el registro de evento deben conservar la trazabilidad del intento.
7. Con una cuenta distinta y autorizada (Manager por defecto, o una persona coordinadora a la que se haya concedido explícitamente la capability), registrar 100/100 en la actividad de aprobación. Debe conservarse en Assignment y Gradebook, y completar el criterio correspondiente.
8. Repetir correcciones y reintentos: una nota inválida no debe dejar una nota pass residual; una nota válida de revisor independiente debe poder completar el gate después de la revisión.
9. Comprobar que los eventos en tareas normales de Writing/Speaking, cuestionarios y actividades de otros cursos no son alterados por el plugin.
10. Bloquear temporalmente el item de aprobación en staging y repetir el caso de autoaprobación. Confirmar que el fallo se registra y la actividad permanece incompleta; no aceptar la release si un grade lock permite un certificado.
11. Ejecutar el cálculo de finalización del curso y la tarea de Custom certificate: una autoaprobación no debe emitir certificado ni generar QR verificable; una aprobación independiente válida, junto con los demás requisitos, debe emitir como máximo un certificado interno por alumno/nivel.
12. Repetir en escritorio/móvil y comprobar que el estudiante no puede ver ni acceder a la actividad oculta para autoaprobarse, sin ocultar el estado de finalización al personal académico.
13. En una instancia descartable de staging, asignar 100/100 con un revisor válido, cambiar temporalmente el `multfactor` del grade item Assignment (por ejemplo, 1.00 a 0.99) y ejecutar la recalificación para provocar `core\event\user_graded` con actor `USER_OTHER`; restaurar después el multiplicador. El recálculo debe conservar la nota solo si `assign_grades.grader` identifica un revisor distinto con permiso. Repetir con un registro ausente, nulo, autoasignado o sin permiso: debe anular la aprobación y dejar el gate incompleto. Confirmar también que un override manual se valida contra el actor real que lo ejecuta.

**Aprobado cuando:** self-approval y aprobación por actor no autorizado dejan módulo, Gradebook y completion incompletos; un revisor distinto con permiso sí puede aprobar; no hay falsos positivos en otras actividades ni emisión/duplicación indebida de certificados.

**Estado:** Not run. El plugin y sus observers se han añadido a esta rama y el Dockerfile incorpora PHP lint; no se ha instalado el plugin en staging ni ejecutado la batería E2E.

### E2E-72 — La emisión automática de CustomCert respeta la aprobación independiente

1. En staging, confirmar en cada uno de los seis CM CustomCert que su campo availability contiene una conjunción AND de todas las actividades obligatorias del nivel y de la actividad CERT-APPROVAL. El requisito interno debe usar completion=COMPLETE y estar oculto solo en el texto de disponibilidad (showc=false). Confirmar además que las seis páginas U01–U06 del nivel usan seguimiento automático y completionview=1, que cada una tiene su criterio de actividad en el curso y que abrir cada página registra la vista. En cursos con finalizaciones históricas, comprobar que el constructor conserva la configuración anterior y activa una retención hasta migración/versionado controlado; no recalcular ni invalidar finalizaciones existentes.
2. Confirmar que la condición de finalización de la actividad de aprobación está presente con completion=complete y que su entrada showc está establecida en false; el estudiante no debe ver el requisito interno de personal ni la actividad oculta.
3. Confirmar la política de emisión por nivel: solo un nivel sin bloqueos y con liberación institucional explícita puede quedar en issueautomatically=1; si existe una discrepancia histórica, debe quedar en 0. Emailstudents=0, emailteachers=0 y emailothers vacío en todos los casos. La consulta del scheduler debe incluir c.issueautomatically=1 como candidato aunque todos los canales de correo estén desactivados. El Docker build aplica el parche exacto y fail-closed a la consulta upstream fijada. Probar primero un nivel retenido: cron y descarga directa no deben crear un nuevo issue si CERT-APPROVAL está incompleta o issueautomatically=0. Ejecutar la tarea programada mod_customcert\task\issue_certificates_task.
4. Confirmar que la tarea no crea ningún registro en customcert_issues para ese usuario/nivel y que no aparece ningún PDF ni QR de verificación.
4A. Repetir el acceso a un certificado ya expedido por `view.php` y por `mobile/pluginfile.php`: ambos deben regenerar/entregar el PDF existente sin intentar crear una nueva fila ni exigir una nueva aprobación al titular. Confirmar que el servicio `certificate_issue_service` solo se ejecuta en la rama sin issue previo.

5. Como administrador del sitio, con cuenta que pueda ver/recibir CustomCert, abrir directamente view.php?id=CM&downloadown=1 para un estudiante que todavía no complete CERT-APPROVAL. Aunque require_login permite a los site admins saltarse el control visual del CM, el servicio central de emisión debe comprobar get_fast_modinfo(course, learnerid)->get_cm(cmid)->uservisible y available, rechazar con notavailable y no crear ningún registro en customcert_issues. Repetir sobre una actividad heredada cuyas restricciones de disponibilidad se hayan preservado: aunque el CM antiguo no tenga el prerequisito de aprobación, el servicio central también debe comprobar el estado `completionstate` de la actividad CERT-APPROVAL y rechazar la nueva expedición.
6. Registrar un intento de autoaprobación y confirmar que local_udogradeguard elimina la calificación, mantiene la finalización incompleta y la tarea CustomCert sigue sin emitir.
7. Con una cuenta revisora diferente y con local/udogradeguard:approve, registrar la aprobación 100/100. Confirmar que la actividad completa, que todas las actividades necesarias permanecen completas y que la tarea programada crea exactamente un issue para ese alumno/nivel, solo después de la liberación institucional del nivel.
8. Ejecutar otra vez la tarea: no debe crear un segundo issue. Comprobar que el PDF/QR contiene los datos del alumno autorizado y que el verificador público no expone datos adicionales a los aprobados institucionalmente. Confirmar que un hold manual en issueautomatically=0 permanece en 0 tras un nuevo redeploy, incluso si el gate técnico vuelve a pasar; solo una persona institucional puede liberarlo explícitamente.
9. Repetir la prueba con cada nivel A1–C2 y con un usuario Manager que no cumpla las actividades de aprendizaje: ni el privilegio de manager ni el enlace directo deben saltarse el filtro de disponibilidad del certificado.
10. Verificar el resultado desde la tarea programada real, no solo desde una llamada directa a la API; conservar Task logs y consulta de customcert_issues para evidencia. Confirmar que una segunda ejecución del patcher del build no duplica el SQL y que el patcher rechaza una versión inesperada del archivo upstream.
11. Probar la retención manual: con un hold en issueautomatically=0, volver a ejecutar udo-configure y confirmar que el valor permanece en 0 aunque el control técnico ya pase. La ruta directa debe rechazar nuevas emisiones para el CM UDO-ENG-{A1|A2|B1|B2|C1|C2}-CERT, mientras las expediciones existentes siguen siendo verificables/descargables. Solo una liberación institucional documentada podrá reactivar issueautomatically=1.

**Aprobado cuando:** ningún estudiante sin aprobación válida e independiente recibe un registro de emisión; tras la aprobación legítima y la liberación institucional explícita se emite un solo certificado interno; las ejecuciones posteriores son idempotentes y no borran los holds manuales.

**Estado:** Not run. El builder asigna disponibilidad AND con todos los prerrequisitos y la aprobación oculta. El parche de la versión CustomCert fijada incluye issueautomatically en la consulta programada, bloquea la creación nueva en el endpoint directo cuando una actividad UDO está retenida y comprueba la disponibilidad del estudiante incluso en llamadas iniciadas por site admins. El parche y el plugin local siguen pendientes de lint/build real e instalación en staging. No se ha ejecutado la tarea programada ni emisión real.

### E2E-74 — Inmutabilidad de páginas y audios de lección con historial

1. En Moodle 5.2 de staging, crear cursos nuevos A1–C2 sin completaciones. Ejecutar cada constructor dos veces y comprobar que se adjuntan una sola vez los seis MP3 por nivel, los marcadores de contenido y los archivos `mod_page` correctos.
2. Crear una segunda copia con `course_modules_completion` en una página ya vista, una tercera con `course_completions` del curso y una cuarta con solo un intento de quiz, una entrega/nota de Assignment o una fila de `course_modules_viewed` en otra actividad (sin `course_completions`). Ejecutar los constructores. En todos los casos el contenido, revisión, `timemodified` y file area de la página deben permanecer idénticos al snapshot previo, y no deben añadirse criterios ni cambiar la agregación global del curso. Confirmar también que el marcador, `source`, enlace de apertura y archivo físico coinciden con el nombre de pista esperado; una inconsistencia debe quedar en HOLD y nunca repararse en sitio.
3. Repetir con una página cuyo marcador de audio no exista. El constructor debe registrar HOLD REVIEW y omitir la carga; no debe completar el material en sitio ni reemplazar archivos.
4. En A1, crear una página existente con contenido legado y una completación registrada; ejecutar la migración de copy. El contenido y sus bloques manuales deben permanecer intactos.
5. En C1 y C2, hacer que la guía contenga el párrafo legado que el builder normalmente reemplaza; con historial de curso/módulo, confirmar que el builder no cambia el texto, formato, revisión ni fecha. Repetir con el aviso de certificado en la guía/resumen y con los avisos de Writing/Speaking de A1; el helper de copia debe omitir las escrituras históricas.
6. Repetir con las 24 pistas suplementarias de `udo-english-additional-audio.php`; en páginas históricas no debe subir archivos ni insertar HTML, y en cursos limpios las 24 pistas deben adjuntarse sin duplicados. Repetir también en un curso limpio con las guías/avisos: deben incorporarse y ser idempotentes. El resultado debe separar `held` (retención histórica legítima) de `skipped` (error real); la compuerta agregada acepta `attached + alreadyattached + held = 24` y solo falla ante errores o faltantes no explicados por historial.
7. Comparar antes/después el contenido normalizado, hash de archivos y registros de finalización. Confirmar que el builder registra cada omisión histórica para que coordinación pueda decidir una migración versionada.

**Aprobado cuando:** ninguna página vista/completada ni su file area cambia por una reconstrucción automática; las páginas nuevas reciben el material una sola vez; todo faltante en páginas históricas queda en HOLD sin sobrescritura.

**Estado:** Not run. La rama contiene una barrera estática basada en finalización del módulo o del curso para A1–C2; no se ha ejecutado el caso en staging ni comparado snapshots reales.
### E2E-73 — Aislamiento del interruptor de liberación y validación del gate de aprobación

1. En staging, crear en un curso de prueba la actividad oficial UDO CustomCert con ID `UDO-ENG-{nivel}-CERT` y una actividad CustomCert adicional independiente con `issueautomatically=1`.
2. Ejecutar la liberación con una actividad obligatoria faltante. Confirmar que solo la actividad UDO del nivel cambia a `issueautomatically=0`; la actividad CustomCert ajena debe conservar exactamente su valor anterior.
3. Repetir con la actividad UDO de aprobación ausente, con ID de módulo distinto de Assignment, criterio de finalización ausente, finalización que no sea automática/por nota, actividad visible al estudiante, nota máxima/umbral distinto de 100/100, peso distinto de cero, ítem no oculto o checklist documental incompleto. Cada caso debe dejar en HOLD el certificado UDO correspondiente.
4. Confirmar que el control de aprobación pertenece al mismo curso y tiene el ID exacto `UDO-ENG-{nivel}-CERT-APPROVAL`; un módulo con igual ID de otra tipología no debe satisfacer la compuerta.
5. Restaurar una compuerta válida y ejecutar de nuevo. El helper debe informar que el hold manual persiste; no debe cambiar `issueautomatically=0` a `1` solo porque los checks técnicos pasaron.
6. Comprobar que el endpoint directo y el cron no crean una nueva expedición para el certificado UDO retenido, mientras una actividad CustomCert no relacionada conserva su funcionamiento original.
7. Repetir en A1, A2, B1, B2, C1 y C2; conservar estado antes/después, logs, ID del módulo y consulta de `customcert.issueautomatically`.

**Aprobado cuando:** los controles de aprobación fallidos bloquean el certificado UDO exacto, no modifican actividades CustomCert ajenas, y ninguna comprobación técnica levanta un hold manual.

**Estado:** Not run. La comprobación se añadió al código y al plan de aceptación; falta ejecutarla en Moodle aislado.

### E2E-75 — Protección de actividades Speaking heredadas A1

1. En un curso A1 de staging completamente nuevo, crear una actividad legado `UDO-ENG-A1-U01-SPEAKING` sin entregas, notas, rúbrica activa, vistas ni finalizaciones. Ejecutar el constructor y confirmar que se archiva, cierra fechas, desactiva file submissions, la oculta y elimina solo su criterio de curso; repetir y comprobar idempotencia.
2. Crear clones independientes con una entrega ficticia, una nota de Gradebook, una instancia de rúbrica o solo una finalización/vista en la propia actividad legado. Ejecutar el constructor en cada clon: debe registrar HOLD y conservar nombre, instrucciones, fechas, plugin file, visibilidad, disponibilidad, criterio, rúbrica, grado y evidencia exactamente.
3. En la actividad con evidencia, confirmar que el archivo sigue siendo accesible solo conforme a sus permisos históricos; no se borra ni se modifica la entrega. Verificar que el constructor no crea una nueva tarea en el lugar ni la convierte a otra modalidad.
3A. En un quinto clon, dejar la actividad legado sin historial propio pero registrar un intento de quiz o una vista/nota en otra actividad del mismo curso. El detector curso-wide debe preservar también el legado sin modificar, no retirar criterios ni editar disponibilidades del curso.
4. Configurar una actividad heredada con `nosubmissions=0` y `assignsubmission_file.enabled=1`, y volver a ejecutar el verificador de calidad A1. Debe poner `issueautomatically=0` solo en `UDO-ENG-A1-CERT`, registrar una razón HOLD y no afectar otros CustomCert.
5. Desactivar las subidas solo mediante una migración/versionado académica aprobada y probada que preserve el historial; ejecutar de nuevo la compuerta. Aun cuando el gate técnico ya pase, el hold institucional manual debe seguir en 0 hasta su liberación explícita.
6. Comprobar además que la protección de historial de Writing mantiene `completionsubmit`, finalización por nota, escala/umbral, visibilidad, disponibilidad, rúbrica e instrucciones cuando existen entregas, notas, instancias de rúbrica, vistas o finalizaciones. No añadir criterio de curso retrospectivo.
7. Crear un curso con un intento de quiz, una calificación de otra actividad o una nota total manual en el ítem de curso, pero sin fila de finalización del curso ni `course_modules_completion` para la nueva tarea. Ejecutar la creación de criterios de Writing, del examen final y de CERT-APPROVAL. Debe detectarse el historial a nivel de curso, no añadir los criterios que falten ni cambiar la agregación; el nivel queda en HOLD para migración/versionado. Comprobar además que no cambian el seguimiento de vista de lecciones ni la política de intentos/intro del repaso A1.

**Aprobado cuando:** los Speaking heredados sin evidencia pueden archivarse de forma idempotente; los que contienen evidencia no cambian; ninguna ruta de subida antigua activa permite liberar el certificado A1; la migración mantiene todos los registros anteriores íntegros.

**Estado:** Not run. Es una barrera estática y debe probarse en staging antes de cualquier release.

## 4. Validez de evaluación y diferenciación A1–C2

- Los exámenes finales usan 15 reactivos fijos por nivel; barajar opciones no crea formas paralelas ni aleatoriza preguntas. Se necesitan blueprint, banco ampliado, equivalencia y decisión sobre exposición.
- La distribución de reactivos por habilidad no es uniforme en B2–C2. Al usar igual puntuación por reactivo, el número de ítems determina el peso real. Debe aprobarse qué representa la nota global y evitar afirmar resultados separados por habilidad que Moodle no calcula.
- La rúbrica compensatoria puede aprobar con cero en un criterio. Se requiere decisión sobre mínimos críticos.
- La auditoría #36 registró consignas Writing/Speaking finales C1/C2 idénticas; validar que cada tarea permita demostrar el desempeño que su nivel exige.
- B2 Writing solicita una producción de 120–150 palabras en 12 minutos, mientras el descriptor superior de su rúbrica exige desarrollo completo, equilibrio y persuasión. C1/C2 piden 200+ palabras en tiempo de referencia corto. Requiere pilotaje de carga, tiempo, dispositivos y ajustes razonables.
- No hay evidencia de calibración interevaluador: muestras ancla por nivel/destreza, doble calificación ciega, acuerdo por criterio/total, moderación y adjudicación.
- No se encontró una matriz completa de trazabilidad MCER Companion Volume 2020 → descriptor → tarea → evidencia → criterio → decisión. Las dimensiones de interacción, mediación, pragmática y sociolingüística no deben afirmarse como medidas si no tienen evidencia.
- Un intento final necesita una política de recuperación por fallo técnico, enfermedad o ajuste razonable, con autorización, forma equivalente, auditoría y apelación. No aumentar intentos globalmente sin decisión.

## 5. Privacidad del audio, certificado y roles

### Grabaciones Speaking
Antes de aceptar audios reales deben aprobarse aviso, finalidad/base jurídica, acceso, duración de conservación, borrado, atención de solicitudes y procedimiento de incidentes. Probar con grabaciones ficticias y cuentas separadas. No usar servicios externos de transcripción, voz o puntuación automática.

### Verificación QR pública
La configuración de Custom Certificate usa `verifyany=1`. La auditoría del código exacto del complemento identificó que la vista pública puede exponer nombre completo, perfil Moodle, curso, nombre del certificado y fecha. Antes de emisión debe probarse la ruta anónima con un certificado ficticio, minimizar campos, aprobar la divulgación, proteger frente a enumeración y definir revocación. El envío por correo está deshabilitado en el constructor.

### Separación de funciones
El plugin beta `local_udogradeguard` ahora aplica la separación: rechaza la autoaprobación y la calificación por cuentas sin `local/udogradeguard:approve`, y trata las recalificaciones de sistema solo cuando el registro Assignment acredita a un revisor distinto. Aún se requieren cuentas ficticias independientes de estudiante, docente/calificador, revisor académico y administrador, roles mínimos y pruebas en staging, incluyendo acceso directo. Verificar que el estudiante no pueda ver/editar el control interno y que el docente/revisor autorizado opere según la política aprobada.

## 6. Accesibilidad, navegación y experiencia real

- Marcar segmentos en inglés/español con etiquetas de idioma apropiadas; la configuración de idioma del sitio no marca automáticamente cada fragmento bilingüe.
- Probar teclado, lector de pantalla, foco, reproductor de audio, móvil/escritorio y compatibilidad de cada formato.
- Proporcionar una alternativa accesible al mapa espacial B2 sin revelar la clave del Listening.
- Definir si abrir la lección es requisito obligatorio antes del quiz o solo una recomendación; alinear texto y restricciones.
- Confirmar la ubicación/secuencia real de actividades existentes: los constructores idempotentes no necesariamente mueven actividades antiguas.
- Provisionar matrícula manual con criterios de ubicación por evidencia; no usar la cuenta administradora matriculada como prueba de experiencia estudiante. No hay prueba de ubicación/placement test automatizado entre A1 y C2.

## 7. Fuentes curriculares y carga horaria

La auditoría #36 señaló que la línea base localizada contenía 18/36 paquetes individuales completos y verificados (B2/C1/C2); A1/A2/B1 no estaban localizados en esa línea base. La creación de contenido en constructores no demuestra importación literal ni equivalencia con el paquete curricular fuente. Cotejar ítem por ítem y documentar decisiones de adaptación.

También se registró una discrepancia grande entre las horas guiadas calculadas en el manual (22,4 horas) y una propuesta separada de 1.160 horas. Falta un plan verificado por nivel con horas de contacto/estudio autónomo, actividades, evaluación y justificación. No publicar duración ni créditos hasta conciliarlos y aprobarlos.

### Expediciones de certificado y requisitos internos

Cuando `customcert_issues` ya contiene expediciones, el constructor conserva disponibilidad y plantilla del CustomCert heredado para permitir su re-descarga/verificación. Conserva también el interruptor de emisión anterior si el nivel ya había recibido liberación institucional; los bloqueos técnicos nuevos o un hold manual prevalecen y lo dejan en 0. Dado que la disponibilidad de una actividad antigua podría no incluir el nuevo requisito de sign-off, el servicio central de emisión comprueba `UDO-ENG-{nivel}-CERT-APPROVAL` y exige `completionstate=COMPLETE` antes de crear cada nueva expedición. La tarea programada omite usuarios aún no aprobados y continúa con el resto del lote. En actividades sin expediciones, se pueden aplicar los nuevos prerrequisitos y la plantilla UDO. El requisito de aprobación académica de la actividad CustomCert se aplica con `showc=false`: sigue siendo obligatorio, pero no revela el nombre ni los detalles del control interno en el texto de disponibilidad visible al estudiante. Los accesos de descarga normal y móvil deben demostrar que una expedición ya existente se puede regenerar/descargar sin llamar al servicio de creación; el control de aprobación se aplica solo cuando se necesita crear una nueva fila `customcert_issues`.

### Actividades A1 históricas y rutas antiguas de Speaking

El helper compartido de A1 considera intentos, entregas, notas de Gradebook, instancias activas de rúbrica, vistas registradas, finalizaciones de actividad y finalización del curso. Un segundo detector examina el curso completo y el ítem de nota total: cualquier intento/entrega/nota de actividad/rúbrica/vista/nota final manual del curso/finalización en cualquier módulo bloquea la incorporación de criterios nuevos o el cambio de agregación global, incluso cuando todavía no existe una fila de finalización del curso. En Writing/Speaking existentes, los constructores preservan configuración `completionsubmit`, regla de finalización, escala y umbral, visibilidad, disponibilidad, rúbrica e instrucciones cuando existe evidencia. No añaden criterios de curso ni nuevos prerrequisitos retrospectivos.

Las antiguas actividades `UDO-ENG-A1-U01..U06-SPEAKING` solo se archivan si el curso completo no tiene evidencia. Si cualquier actividad del curso ya fue usada, se conservan las rutas heredadas sin modificar y quedan en `HOLD REVIEW`. La nueva compuerta de calidad retiene el certificado A1 si alguna ruta heredada sigue permitiendo subidas de archivo. La liberación requiere migración/versionado de cohorte aprobados, no desactivar o eliminar evidencia antigua.

## 8. Continuidad, seguridad y restauración

- La auditoría del proceso de backup observó que `pg_dump` y `moodledata` se copian en momentos distintos mientras Moodle está activo; no demuestra consistencia temporal conjunta.
- El restaurador ahora valida manifiesto/rutas y tipos de entradas TAR, reclama solicitudes atómicamente, coordina cron/copias con `flock`, activa modo fuera de línea y genera snapshots locales temporales antes de modificar la base o `moodledata`; intenta una reversión conjunta y deja marcadores persistentes tras interrupción o rollback incompleto. Aun así, el bloqueo es local a una sola réplica y las snapshots viven en `/tmp`, por lo que un recreado del contenedor puede exigir recuperación externa. No hay prueba de restauración aislada confirmada.
- Ejecutar backup/restore solo en un entorno descartable con copia de prueba, validar integridad completa y documentar recuperación. Verificar coherencia entre PostgreSQL y archivos con cargas concurrentes: el backup serializa cron y otros backups, pero aún no bloquea solicitudes web. No ejecutar restauraciones sobre producción durante esta etapa.
- Releer ajustes efectivos de cookies seguras, HTTPOnly/SameSite, política de contraseñas, roles, perfiles públicos, cURL y registros. Un archivo estático `/healthz` no demuestra salud funcional de Moodle y PostgreSQL.
- La ejecución de sintaxis disponible para esta rama se documenta en la sección 10. Cada cambio posterior de PHP o shell debe volver a activar y superar el flujo antes de considerarse validado.

## 9. Condiciones de liberación

El estado de cada control comienza como **Not run** salvo evidencia verificable de ejecución. La revisión estática y los contadores del constructor no equivalen a Pass.

1. Ejecutar PHP lint de todos los archivos PHP modificados y `bash -n` de todos los scripts; completar construcción de imagen y smoke checks de eSpeak/FFmpeg.
2. Generar archivos en build local; validar conteo, tamaño, duración y metadatos; escuchar muestras de A1–C2 y A/B/C; cotejar cada MP3 con la transcripción.
3. Instalar/actualizar en Moodle aislado; ejecutar configuradores dos veces y demostrar idempotencia, 24/24 archivos adjuntos, páginas, criterios y ausencia de duplicados.
4. Ejecutar casos de frontera de umbrales y validar en la interfaz qué notas reales pasan y completan actividad.
5. Ejecutar todo el recorrido con cuentas ficticias independientes: matrícula, progresión, subida Speaking, reproducción docente, rúbrica, feedback, aprobación académica y desbloqueo/descarga del PDF.
6. Validar como visitante anónimo el QR/código, datos expuestos, revocación y controles aprobados.
7. Ejecutar la matriz pedagógica, accesibilidad, dispositivo y revisión humana en A1–C2; archivar evidencias, fallos, correcciones y aprobación.
8. Ejecutar restauración aislada desde un backup nuevo y coherente, verificar Moodle y archivos, y documentar rollback.
9. Adjuntar documentos legales/institucionales vigentes, registro/metodología aplicable, horas, plan curricular y política de evaluación antes de publicidad o credenciales oficiales.

**Regla de seguridad:** hasta completar estas condiciones, mantener la rama en borrador; no fusionar ni desplegar cambios en producción, no emitir certificados a estudiantes reales y no habilitar grabaciones reales. No se requieren proveedores pagos, APIs comerciales, mejoras de plan ni compras para los controles descritos en este anexo.


### E2E-75 — Reinicio abrupto y capacidad del volumen durante restauración

1. Preparar un Moodle descartable con base y `moodledata` de prueba; crear un respaldo válido, y registrar tamaño del dump, del árbol origen y del volumen.
2. Ejecutar el preflight de restauración con el volumen de destino deliberadamente insuficiente. Confirmar que aborta antes de `DROP SCHEMA`, limpieza de `moodledata` o modificación de cursos.
3. En el contenedor de staging, confirmar que `mod_status` está activo, que `/server-status` incluye `BusyWorkers`, y que su acceso está limitado a localhost. Desde la URL pública, una solicitud a `/server-status?auto` debe recibir denegación/404 y no revelar IPs, rutas ni contadores.
4. Abrir una petición HTTP de prueba de larga duración. Activar mantenimiento y ejecutar `moodle-restore`: debe seguir esperando mientras `BusyWorkers > 1` (la consulta local del status endpoint cuenta como un trabajador); al terminar la petición larga, debe observar `BusyWorkers <= 1` en tres lecturas consecutivas antes de tocar la base.
5. Ejecutar restauración válida y detener abruptamente el contenedor después de iniciar la sustitución de archivos, antes de terminar la extracción. No ejecutar el manejador `EXIT`.
6. Reiniciar el contenedor. Confirmar que `.moodle-restore-in-progress` permanece en el volumen, que `climaintenance.html` se recrea antes de Apache, que el navegador recibe mantenimiento y que el arranque no ejecuta upgrade, cron ni backup.
7. Inspeccionar ambas opciones de recuperación: terminar la restauración manualmente desde un backup válido o ejecutar una recuperación aprobada. No retirar marcadores hasta confirmar DB, `moodledata/filedir`, login, cursos y recursos.
8. Inducir un fallo de rollback. Confirmar que `.moodle-restore-failed` y la marca de proceso se conservan, y que un reinicio no quita mantenimiento ni reanuda tareas.
9. Repetir con una restauración fallida que sí pueda revertirse íntegramente. Confirmar que la reversión recupera DB y archivos originales y que solo entonces se retiran las marcas/maintenance.

**Aprobado cuando:** `/server-status` es local-only y no filtra datos por el dominio público; el contador drena peticiones web activas antes de la primera operación destructiva; la falta de espacio aborta sin cambios; un reinicio conserva marcadores; la reversión integral recupera datos y archivos; la revisión manual puede completar la recuperación de forma auditable.

**Estado:** Not run. La lógica de preflight y persistencia se revisó estáticamente; no se ha ejecutado contenedor Moodle ni restauración aislada.

### E2E-76 — Inmutabilidad de rúbricas Speaking con calificaciones históricas

1. En un Moodle 5.2 descartable, crear un curso A1 con la actividad final Speaking y la rúbrica heredada que contiene el descriptor histórico `No recording or no assessable spoken evidence.`.
2. Crear una entrega ficticia, aplicar la rúbrica, guardar una calificación y conservar un snapshot de la definición completa: nombre, descripción, IDs de criterios, IDs de niveles, descriptores, puntuaciones, orden y datos de la instancia calificada.
3. Ejecutar el constructor/configurador dos veces. El helper debe detectar `has_active_instances()`, registrar `HOLD REVIEW` y salir antes de cualquier `update_definition()`, incluida la migración textual especial de A1.
4. Comparar el snapshot con el estado posterior: no deben cambiar definiciones, IDs, descriptores, puntuaciones, orden, instancia de rúbrica, nota, feedback ni modalidad de la actividad. El certificado del nivel debe permanecer retenido.
5. Crear una segunda copia descartable sin entregas, calificaciones, vistas, completaciones ni instancias activas de rúbrica. Ejecutar el constructor y confirmar que la rúbrica nueva puede adoptar descriptores compatibles con respuestas de audio asincrónicas, conserva la escala 0–4 y no contiene criterios que requieran interacción en directo.
6. Repetir la segunda ejecución sobre esa copia limpia. Debe ser idempotente: no duplicar criterios/niveles ni volver a modificar marcas de tiempo o definiciones sin necesidad.
7. Repetir el primer caso con cada nivel que tenga una rúbrica Speaking activa. No usar datos personales ni ejecutar la prueba en producción.

**Aprobado cuando:** cualquier instancia activa conserva íntegramente su definición e historial; las rúbricas sin uso adoptan la modalidad asíncrona; no hay cambios retroactivos de notas ni desbloqueo del certificado por el mero pase técnico.

**Estado:** Not run. La rama incorpora la salida temprana antes de la migración de descriptores; falta ejecutar el caso en Moodle 5.2 aislado y guardar snapshots antes/después.


### E2E-77 — La emisión verifica la evidencia del revisor, no solo la finalización

1. En Moodle 5.2 descartable, completar las actividades de aprendizaje y configurar un CustomCert UDO de prueba con liberación técnica habilitada únicamente en ese entorno.
2. Crear una finalización `COMPLETION_COMPLETE` para `CERT-APPROVAL` sin nota en Assignment. Simularlo mediante un fixture controlado de staging, sin tocar producción. Intentar emisión directa y por tarea programada: ambos caminos deben rechazar `notavailable` y no crear filas en `customcert_issues`.
3. Repetir con nota 100/100 de Gradebook pero sin un registro válido en `assign_grades`, con nota Assignment inferior a 100, con registro duplicado de intentos, o con Gradebook `finalgrade` distinto de 100. Cada caso debe bloquear la emisión aunque la finalización se haya marcado completa.
4. Repetir con un `grader` igual al estudiante, inexistente, eliminado, o sin `local/udogradeguard:approve` en el contexto del módulo. Debe bloquear la emisión y no generar PDF, QR ni registro.
5. Confirmar además que el módulo identificado es realmente `assign`, pertenece al mismo curso y conserva `grademax=100` y `gradepass=100`. Un módulo ajeno con un `idnumber` parecido no debe satisfacer el control.
6. Con un revisor distinto autorizado, registrar 100/100 desde la actividad Assignment. Verificar coherencia simultánea de `assign_grades.grade`, `grade_grades.finalgrade`, `grader` y `completionstate`. Solo ese conjunto válido puede llegar a la ruta de emisión; el permiso del revisor debe estar presente en el contexto del módulo.
7. Repetir la ruta positiva por emisión directa y por cron. Confirmar un único `customcert_issues` por estudiante/nivel y que una segunda ejecución sea idempotente.
8. Ejecutar una variación positiva con una edición posterior de la nota de un revisor autorizado y una variación negativa tras revocar su permiso. La segunda debe fallar cerrada hasta que se realice una nueva revisión independiente válida.
9. Conservar logs, snapshots y consultas de staging. No simular ni alterar finalizaciones, notas o permisos de estudiantes reales.

**Aprobado cuando:** una finalización aislada, una nota de Gradebook sobrescrita, un registro de Assignment inconsistente o un revisor no autorizado nunca puede emitir un certificado; la emisión requiere evidencia concordante de Assignment + Gradebook + Completion y un revisor distinto con permiso.

**Estado:** Not run. La ruta central de emisión ahora comprueba de nuevo la actividad Assignment, una única nota 100/100 persistida, la nota final 100/100 del Gradebook y la capability del revisor. Falta ejecutar estos escenarios en Moodle 5.2 aislado.


### E2E-78 — Distinción real de perfiles de voz y acento en los audios sintéticos

1. Durante el build con la versión de eSpeak-NG fijada por Debian Trixie, ejecutar exactamente los tres probes de voz usados por cada nivel (`+f2`, `+m3`, `+f4`) con texto, velocidad, tono y volumen idénticos. Confirmar que los tres WAV son válidos y no son byte a byte idénticos.
2. En B2, C1 y C2, comprobar que la selección de la voz base genérica `en` aplica las variantes `+f2`, `+m3` y `+f4`; no sustituirla por `en-gb` si esa forma ignora las variantes en el motor instalado. La pronunciación final debe continuar siendo coherente con el inglés británico previsto para esos niveles.
3. Repetir la validación en A1, A2 y B1 con la voz base `en-us`; confirmar que sus perfiles siguen siendo diferentes y que la pronunciación estadounidense prevista no cambia.
4. Para cada nivel, generar una muestra de la misma frase con las tres voces y revisar auditivamente contraste de timbre, claridad, volumen, pronunciación y consistencia. Los hashes diferentes demuestran salidas diferentes, no demuestran por sí solos que la voz suene natural o que el género percibido sea correcto.
5. Reproducir muestras largas de interlocutores alternos en escritorio y móvil; comprobar que no se intercambian, cortan ni quedan superpuestos los turnos. Registrar versión de eSpeak-NG, voz base, variante, parámetros, nombre y hash.
6. Si una versión futura de eSpeak-NG vuelve a colapsar perfiles, el build debe permanecer bloqueado hasta identificar selectores válidos o rediseñar explícitamente el reparto; no eliminar la prueba para permitir una compilación aparentemente verde.

**Aprobado cuando:** los tres perfiles de cada acento tienen salidas distintas y válidas en la versión exacta del contenedor, la revisión humana confirma inteligibilidad y contraste, y B2/C1/C2 mantienen el acento británico esperado.

**Estado:** Not run con eSpeak-NG 1.52.0 de Debian Trixie. Una prueba preliminar con eSpeak 1.48.15 del contenedor de análisis reprodujo el defecto: `en-gb+f2`, `en-gb+m3` y `en-gb+f4` generaron el mismo WAV; `en+f2`, `en+m3` y `en+f4` sí generaron WAV distintos, mientras `en` y `en-gb` produjeron la misma muestra base. Se probaron localmente seis combinaciones de base/velocidad (`en-us` para A1–B1 y `en` para B2–C2) y las seis ternas f2/m3/f4 produjeron salidas distintas. Los tres generadores de B2/C1/C2 cambiaron a `BASE_VOICE=en`. Además, la lista oficial del paquete Trixie `espeak-ng-data` contiene el identificador moderno `en-GB-x-rp` y no el antiguo `en-uk-rp`; se actualizaron sus 24 usos en el generador de audios ampliados. El build completo debe confirmar ambos cambios con la versión exacta de Trixie y la audición humana sigue pendiente.

### Construcción integral de la imagen — 14 de diciembre de 2026 (hora Colombia; registros GitHub en UTC)

**Evidencia del primer intento:** https://github.com/serranoandresf/moodle/actions/runs/49434312473

| Control | Resultado | Hallazgo |
|---|---|---|
| PHP 8.4 lint | Pass | 22 archivos PHP |
| Bash syntax | Pass | 10 scripts |
| Docker image build (no push) | Fail | `generate-b2-audio.sh` detectó que `en-gb+f2`, `en-gb+m3` y `en-gb+f4` generaban el mismo WAV; el build se detuvo en Dockerfile, línea 119. |

**Corrección aplicada en la rama:** B2, C1 y C2 usan ahora `BASE_VOICE=en` al aplicar variantes `+f2/+m3/+f4`. También se sustituyeron 24 referencias heredadas `en-uk-rp` por el nombre BCP 47 de eSpeak-NG `en-gb-x-rp`, que sí figura en el paquete Trixie. La prueba preliminar del motor eSpeak 1.48.15 confirma que el selector genérico `en` aplica las variantes y produce tres salidas distintas, mientras el selector `en-gb` las ignoraba en esa versión. No se marca el problema como resuelto hasta que el build vuelva a pasar con el paquete real eSpeak-NG de Debian Trixie; la comprobación humana de acento/calidad sigue pendiente. La imagen no se publicó y no hubo despliegue.


### Construcción integral aprobada — 14 de diciembre de 2026 (hora Colombia)

**Evidencia:** https://github.com/serranoandresf/moodle/actions/runs/49434815771

| Control | Resultado | Evidencia |
|---|---|---|
| PHP 8.4 lint | Pass | 22 archivos PHP, incluidos los complementos y scripts CLI copiados a la imagen |
| Bash syntax | Pass | 10 scripts |
| Perfiles eSpeak-NG 1.52.0 | Pass | Las seis etapas de generación A1–C2 superaron las comparaciones f2/m3/f4; el fallo anterior de B2 desapareció al usar `BASE_VOICE=en` en B2/C1/C2 |
| Audio por nivel | Pass | A1–A2: seis diálogos y un audio de logro; B1–C2: seis diálogos y dos audios de logro por nivel |
| Audios complementarios | Pass | 24 pistas adicionales de práctica y capstone A1–C2; todos los archivos requeridos por el Dockerfile estaban presentes y no vacíos |
| Docker image build (no push) | Pass | 44/44 etapas, incluida exportación de la imagen al runner temporal |

**Alcance:** el build confirma que Docker puede descargar Moodle 5.2.6 y dependencias, instalar Composer, aplicar el parche de CustomCert, validar sintaxis de Moodle/plugins/scripts, sintetizar los MP3 y ensamblar la imagen. No demuestra que Moodle arranque y se instale contra Postgres, que los plugins funcionen en runtime, que un estudiante curse o que se emita/descargue un certificado. La imagen no se publicó y se eliminó con el runner efímero.

**Pendiente:** volver a construir la revisión más reciente, que actualizó el nombre de la voz Received Pronunciation y el workflow. La revisión auditiva humana de muestras sigue siendo una compuerta separada; los perfiles distintos y archivos generados no sustituyen evaluación de naturalidad, inteligibilidad ni validación pedagógica.


### E2E-79 — Instalación limpia y arranque real en entorno efímero

1. Construir la imagen Moodle con el Dockerfile de la revisión exacta; no publicarla en ningún registry.
2. Arrancar PostgreSQL dentro de una red Docker efímera, sin volumen, bucket, servicio administrado ni credenciales reales. Esperar `pg_isready` antes de arrancar Moodle.
3. Arrancar la imagen de Moodle con credenciales de prueba de un solo uso, `MOODLE_URL` local, un número reducido de workers y sin `S3_BUCKET`. Esperar el mensaje del entrypoint que confirma que terminó instalación, actualización y `udo-configure`; una respuesta estática `/healthz` no cuenta como readiness.
4. Consultar `login/index.php` desde el host del runner y confirmar HTTP satisfactorio y HTML servido por Moodle.
5. Consultar directamente la base efímera y verificar `rolesactive=1`, `shortname=UDO` en el curso de sitio, curso `UDO-ENG-A1`, curso `UDO-INDUCCION`, siete categorías académicas previstas y registro de módulo `customcert`.
6. Comprobar que `mdl_customcert_issues` está vacía después del primer arranque. La configuración inicial jamás debe expedir certificados por sí sola.
7. Al terminar, eliminar contenedores y red aunque la prueba falle. Los logs solo se conservan como salida de ejecución; no se conservan datos, volúmenes ni imágenes publicadas.
8. Si cualquier comprobación falla, bloquear la validación y conservar el error exacto para corregir la causa; no omitir la prueba ni marcar como correcto solo porque Apache responde.

**Aprobado cuando:** la base de datos se inicializa, Moodle finaliza el primer arranque, la página de inicio de sesión responde, el curso A1 y la inducción existen, las siete categorías están completas, CustomCert está instalado y no se ha emitido ningún certificado.

**Estado:** **Pass** en la ejecución `49436077747` sobre el HEAD `2977a7e7bb5944144290564960f0a101afeb0e8f` (14 de diciembre de 2026, hora Colombia). Evidencia: https://github.com/serranoandresf/moodle/actions/runs/49436077747.

**Resultados observados:**
- Imagen Docker completa construida; PHP 8.4 lint, Bash syntax y Docker build terminaron correctamente.
- PostgreSQL 17 efímero estuvo listo y Moodle completó `install_database`, `upgrade` y `udo-configure`.
- `GET /login/index.php` respondió HTTP 200 (24.615 bytes HTML); el entrypoint registró `Moodle is up`.
- Las siete aserciones SQL pasaron: `rolesactive=1`, nombre corto del sitio `UDO`, curso A1 (`UDO-ENG-A1`), inducción (`UDO-INDUCCION-001`), siete categorías, módulo CustomCert instalado y `mdl_customcert_issues=0`.
- El paquete español quedó instalado, zona horaria `America/Bogota`, autorregistro público desactivado y acceso invitado oculto.
- Se crearon 24 pistas complementarias y se adjuntaron a 24 páginas; el registro de arranque indicó cero errores al adjuntarlas y ninguna alteración de políticas de notas.
- Los seis niveles conservaron el bloqueo inicial: emisión automática desactivada, liberación manual institucional requerida y cero certificados expedidos.

**Bloqueos detectados y conservados:** al ejecutar la configuración, los constructores C1 y C2 se negaron a publicar esos pilotos por fallos explícitos de integridad: C1, cuestionario objetivo que revela audio sintético reproducible y estado provisional; C2, guía que revela banco objetivo provisional, ausencia de audio fuente y falta de alineación de la tarea final. Los errores quedaron registrados como fallos seguros; el primer arranque de Moodle continuó y no eliminó los bloqueos. C1/C2 no se consideran cursos aprobados ni certificables por este smoke test.

**Alcance:** este resultado prueba instalación limpia, configuración inicial y respuesta web básica en una base efímera. No prueba login como estudiante, roles/revisor, progreso persistente entre sesiones/dispositivos, finalización/evaluación, recuperación de backups ni emisión/descarga de PDF/QR. Esas compuertas E2E requieren sus propios escenarios con cuentas separadas.


### E2E-80 — Integridad de C1/C2: avisos reales y verificadores sincronizados

1. Ejecutar la instalación limpia de E2E-79 en PostgreSQL desechable y observar la salida completa de los constructores C1 y C2.
2. En C1, comprobar que la guía conserva el blueprint EX-C1-1 de 45 minutos, los dos requisitos de audio AU01/AU02 no satisfechos por los MP3 sintéticos, el requisito de Speaking docente y la aclaración de que una eventual credencial interna no es certificación oficial. Comprobar que el cuestionario objetivo se llama provisional, incluye el marcador `NO ES UNA ADMINISTRACIÓN ESTANDARIZADA DE EX-C1-1` y advierte que el reproductor permite repetición.
3. En C2, comprobar que la guía declara el examen fuente de 45 minutos (Listening 8, Reading 10, Language/data 8, Writing 14 y Speaking 5), identifica el banco GIFT incompleto, los audios AU01/AU02 ausentes, el material sintético no equivalente y que no acredita Listening ni nivel formal/oficial.
4. Comprobar por separado los ítems de C2: Writing final mantiene la tarea sobre resiliencia de jóvenes; Speaking final de la propuesta asincrónica de 5 minutos evalúa una decisión sobre asignación de presupuesto para servicios públicos, contrapunto y conclusión matizada (véase `docs/evaluacion-speaking-asincronica-a1-c2-2026-12-12.md`). La nota anterior que exige literalmente “adaptación a un cambio importante” debe reconciliarse con esta versión posterior: la coordinación académica debe ratificar y versionar la sustitución antes de afirmar equivalencia literal con el paquete fuente. La guía general no sustituye la evidencia de la actividad.
5. Mantener bloqueado C1/C2 para decisiones formales hasta reconciliar íntegramente el GIFT fuente, importar/grabar y aprobar los audios requeridos, obtener aceptación editorial/acústica y aprobación académica. Corregir una aserción de software no convierte el contenido provisional en evaluación válida.
6. Registrar para cada aserción verificada el valor real en Moodle y su estado. No aceptar comprobaciones que solo busquen una cadena antigua, ni relajar la detección de provisionalidad, el aviso de audio faltante o la separación entre práctica y examen.

**Aprobado cuando:** los constructores pasan sus validaciones estructurales porque los verificadores concuerdan con la información realmente visible; las advertencias sobre material provisional siguen intactas; las evaluaciones siguen bloqueadas para uso de alto impacto; ninguna política de intento, nota, finalización o certificado se flexibiliza.

**Estado:** dos falsos negativos de texto detectados y corregidos en los verificadores: C1 ahora comprueba la frase real `El reproductor permite repetición`; C2 ahora comprueba el esquema fuente real de 45 minutos y las advertencias actuales, no frases antiguas de 26 minutos o redacciones que ya no están en la guía. Pendiente repetir E2E-79 en Moodle 5.2 para demostrar que C1/C2 completan el constructor sin perder bloqueos.


### E2E-81 — Persistencia de progreso de estudiante entre sesiones independientes

1. En la base PostgreSQL efímera de E2E-79, crear mediante la API de Moodle una cuenta temporal de estudiante, inscribirla por matrícula manual en A1 y conservar el identificador del usuario de prueba. No habilitar autorregistro público.
2. Abrir el formulario de acceso por HTTP, obtener el `logintoken`, iniciar sesión y guardar la sesión en un primer cookie jar. Verificar que la cuenta autenticada alcanza el tablero y que puede abrir la página de la Unidad 1.
3. Abrir `UDO-ENG-A1-U01` con la primera sesión. Moodle debe devolver la página y registrar la visita. Consultar `course_modules_completion` y confirmar `completionstate=COMPLETE`; consultar por separado `course_modules_viewed` y confirmar la fila `(userid, coursemoduleid)`. Moodle 5.2 no tiene una columna `viewed` en `course_modules_completion`.
4. Cerrar la sesión HTTP eliminando el primer cookie jar; iniciar sesión de nuevo desde un segundo cookie jar independiente, sin reutilizar cookies ni datos de navegador de la primera sesión. Consultar el curso/tablero y volver a consultar ambas tablas en PostgreSQL: el mismo registro de finalización debe continuar completo y la evidencia de visita debe seguir presente para el mismo `userid` y `coursemoduleid`.
5. Confirmar que visitar una sola página no completa el curso: `course_completions.timecompleted` debe seguir nulo/0; las pruebas de unidad no deben tener intentos; las entregas Writing/Speaking deben seguir sin evidencia; la actividad final no debe tener calificación y `customcert_issues` debe seguir sin registros para ese usuario.
6. Comprobar que las siguientes actividades obligatorias siguen pendientes y que la agregación de finalización del curso sigue siendo `ALL`. Una página vista es evidencia de lectura/visita, no aprobación de un curso ni de un examen.
7. Verificar que los datos de progreso residen en las tablas de Moodle en PostgreSQL y sobreviven a sesiones HTTP independientes. No aceptar cookies o almacenamiento local como fuente autoritativa de finalización; no simular una calificación ni modificar manualmente registros de progreso.
8. Eliminar la cuenta y los contenedores/datos efímeros al terminar la prueba; conservar solo el resultado de QA sin datos personales reutilizables.

**Aprobado:** el mismo estudiante volvió a iniciar sesión desde una sesión HTTP independiente y Moodle recuperó desde PostgreSQL la actividad ya completada y la visita registrada; no marcó el curso completo como aprobado por una visita y no emitió certificado.

**Estado:** aprobado en `49448523686` (HEAD probado `fddd190739c67260588e1daf25f414662a9f1c38`). PHP 8.4, Bash, build Docker sin publicación, primer arranque Moodle 5.2.6 y los seis constructores pasaron; checks: A1 24/24, A2 92/92, B1 92/92, B2 94/94, C1/C2 96/96. Una cuenta temporal no-admin fue creada e inscrita manualmente en A1. Con el primer cookie jar inició sesión y abrió U01; PostgreSQL registró `completionstate=1` en `course_modules_completion` y la visita en `course_modules_viewed`. Tras cerrar esa sesión y volver a entrar con un segundo cookie jar, ambas evidencias siguieron presentes para el mismo `userid`/`coursemoduleid`. El curso siguió incompleto, sin intento de quiz ni emisión de certificado. La prueba solo cubre esta actividad y dos sesiones HTTP; no demuestra aún el restablecimiento tras pérdida de conexión, reinicio de servidor o recuperación de backup.


### E2E-82 — Ensayo aislado de backup/restauración y recuperación del progreso

1. Ejecutar E2E-81 para crear un estudiante temporal y completar la visualización de la primera lección A1. Confirmar el estado de actividad persistido.
2. Con Moodle sin solicitudes activas, tomar un lock exclusivo de `/tmp/moodle-operation.lock`; crear en el contenedor de prueba un `pg_dump -Fc`, empaquetar `database.dump` y `moodledata` con las exclusiones oficiales de caché/sesiones y validar el archivo con `pg_restore --list` y `tar -tzf`. No usar AWS/S3, credenciales externas ni bucket.
3. Liberar el lock, borrar únicamente la fila temporal de `course_modules_completion` y la fila correspondiente de `course_modules_viewed` para ese estudiante/lección en el PostgreSQL desechable; comprobar que dejó de figurar como completado y visitado.
4. Invocar `MOODLE_RESTORE_CONFIRM=YES moodle-restore /tmp/moodle-ci-restore.tar.gz` dentro del contenedor aislado. El ensayo debe atravesar el flujo real: lock exclusivo, mantenimiento, vaciado HTTP, validación de espacio, snapshot de reversión, restauración transaccional de PostgreSQL, recuperación de `moodledata`, upgrade preflight y purga de caché.
5. Tras la restauración, verificar que el servicio responde, los marcadores de restauración/fracaso no permanecen, el curso A1 sigue instalado, `course_modules_completion` recuperó `completionstate=COMPLETE` y `course_modules_viewed` recuperó la visita del mismo estudiante/actividad.
6. Confirmar que el curso sigue incompleto, no existe intento de quiz ni certificado emitido. La restauración del progreso no debe fabricar calificaciones o decisiones académicas.
7. Ejecutar una prueba negativa con un archivo inválido/corrupto antes de la fase destructiva y comprobar que el script aborta sin reemplazar la base ni `moodledata`; comprobar que la copia previa y el estado original siguen intactos.
8. Eliminar la red, contenedores, volúmenes efímeros y archivo local al terminar. La restauración nunca debe ejecutarse en producción ni contra un volumen persistente.

**Aprobado cuando:** la marca de progreso se pierde deliberadamente solo en la base de ensayo y reaparece tras restaurar el archivo; el sitio vuelve a responder; el curso no se completa ni emite certificado; los controles de rollback y rechazo de archivo inválido se mantienen.

**Estado:** mecanismo documentado; implementación de restore drill dentro del workflow pendiente. El script actual exige `MOODLE_RESTORE_CONFIRM=YES` y dispone de snapshots y rollback, pero no se considera probado hasta ejecutar este ensayo en contenedores desechables.


### E2E-83 — Lectura exacta de configuración de entrega Speaking en Moodle

1. Ejecutar Moodle 5.2.6 en PostgreSQL efímero y dejar que cada constructor A1–C2 cree su actividad final Speaking.
2. Para cada nivel, consultar `assign_plugin_config` por `assignment`, `subtype='assignsubmission'`, `plugin='onlinetext'|'file'` y el `name` específico. Verificar que el helper de lectura acepta el nombre del parámetro; no debe reutilizar siempre `name='enabled'` para `maxfilesubmissions`, `filetypeslist` o `maxsubmissionsizebytes`.
3. Confirmar, tanto en la API de Moodle como en la base, `nosubmissions=0`, `onlinetext.enabled=0`, `file.enabled=1`, `file.maxfilesubmissions=1`, `file.filetypeslist='.mp3,.m4a,.ogg'` y `file.maxsubmissionsizebytes` positivo y no superior a 10 MiB.
4. Abrir una sesión estudiante y confirmar que el formulario de entrega de Speaking permite adjuntar un único archivo de audio con los tres formatos definidos y respeta el límite almacenado. No aceptar solo que existan filas de configuración: comprobar el formulario real.
5. Comprobar que una entrega recibida queda pendiente de revisión docente y no obtiene PASS por el mero hecho de subir el archivo. Sin calificación humana, la finalización por nota de Speaking sigue incompleta.
6. Ejecutar el validador de cada curso y comprobar que informa el nombre y el valor real del parámetro discrepante; evitar cierres que ignoren argumentos extra o que sustituyan un parámetro por otro.
7. En cursos con evidencias históricas, verificar que la modalidad de entrega, configuraciones, rúbricas y calificaciones anteriores permanecen sin cambios.

**Aprobado cuando:** los seis constructores leen y confirman la configuración real de subida; un estudiante puede enviar un audio permitido; la entrega no aprueba automáticamente Speaking; y la evidencia histórica no se reescribe.

**Estado:** corrección implementada: en A2, B1, B2, C1 y C2, el helper `$pluginvalue` acepta ahora `name` como tercer argumento opcional (por defecto `enabled`) y filtra el parámetro solicitado. La comprobación B2 también se alineó con el texto real del aviso provisional (`no incluyen archivos de audio MP3/WAV`). Pendiente de repetir el smoke test; el nuevo workflow verifica los seis registros de Speaking desde SQL y exige éxito explícito de los seis constructores.


### E2E-84 — Coherencia de consignas Speaking asincrónicas C1/C2

1. En un curso nuevo C1, comprobar que la actividad final conserva el prompt asincrónico sobre un servicio público de la ciudad, impacto/evidencia y la pregunta fuente sobre el gasto público aunque aumenten los impuestos.
2. En C1, comprobar que la instrucción exige un único audio, que el docente escucha y califica después de la entrega, que no se requiere conexión en directo y que la entrega por sí sola no concede aprobación.
3. En C2, comprobar que la actividad final conserva el diseño asincrónico de aproximadamente 5 minutos descrito en `docs/evaluacion-speaking-asincronica-a1-c2-2026-12-12.md`: dilema de presupuesto de servicios públicos, comparación de efectos en distintos grupos, contrapunto y conclusión matizada. Registrar que la sustitución del estímulo original requiere ratificación académica explícita antes de su aprobación como evaluación final del paquete fuente.
4. En C2, comprobar que se exige un único audio y revisión docente posterior; no se acepta como prueba la antigua consigna de observación oral en vivo que fue reemplazada en nuevos cohortes.
5. Confirmar que las rúbricas y la calificación docente siguen siendo necesarias para finalizar Speaking y que `completionstate` no se marca completo por el simple envío.
6. Ejecutar de nuevo la integridad completa C1/C2. Los constructores deben comparar el texto que realmente publican, no consignas retiradas de una versión anterior.

**Aprobado cuando:** la consigna vigente, el modo de entrega asincrónico, la revisión humana y el bloqueo de aprobación automática concuerdan en el curso visible y en las reglas de finalización. Las evidencias históricas no se reescriben.

**Estado:** verificadores de C1/C2 actualizados para contrastar las consignas de Speaking asincrónico actuales y no las antiguas referencias en vivo. Pendiente repetir el smoke test completo.

## 10. Validación automatizada de sintaxis — 14 de diciembre de 2026

Se añadió `.github/workflows/static-syntax.yml` a la rama de integración. El flujo se ejecuta en GitHub Actions para las solicitudes de integración dirigidas a `main` y no realiza despliegues ni modifica Railway.

**Evidencia de ejecución:** <https://github.com/serranoandresf/moodle/actions/runs/49433243702>

| Control | Resultado | Alcance |
|---|---|---|
| PHP 8.4 lint | Pass | 21 archivos PHP del repositorio |
| Bash syntax | Pass | 10 scripts: entrypoint, backup, restore y siete generadores de audio |

La primera ejecución detectó un error real de sintaxis en `udo-english-c2.php`: una condición `str_contains()` quedó fuera de su llamada a `$assert()`, con paréntesis desbalanceados. Se corrigió en el commit `ade8c7bd48316a824940cc9977632919debe596e`; la segunda ejecución pasó ambos trabajos.

**Límite:** esta validación acredita sintaxis de los archivos fuente, no la instalación de Moodle 5.2, ejecución de configuradores, integridad de bancos persistidos, generación/reproducción de audios, emisión de CustomCert, construcción Docker completa ni restauración PostgreSQL + `moodledata`. Esos controles conservan su estado pendiente y no deben marcarse como Pass.

### Ejecución adicional — 14 de diciembre de 2026 (hora Colombia)

**Evidencia:** https://github.com/serranoandresf/moodle/actions/runs/49433968129

| Control | Resultado | Alcance |
|---|---|---|
| PHP 8.4 lint | Pass | 22 archivos PHP, incluido `scripts/patch-customcert-automatic-issuance.php` con la segunda validación de evidencia del revisor |
| Bash syntax | Pass | 10 scripts del repositorio |

Esta ejecución se disparó por el cambio de la ruta central de emisión. Ambos trabajos terminaron correctamente. La advertencia no bloqueante de GitHub sobre la transición del runtime de Node.js de `actions/checkout` no altera el resultado del lint; se conserva como tarea de mantenimiento del workflow.

**Alcance:** vuelve a acreditar sintaxis PHP y shell. No acredita que Moodle complete el recorrido, que el plugin pueda instalarse, que las tablas reales tengan los estados esperados ni que el servicio CustomCert funcione en runtime. E2E-71, E2E-72 y E2E-77 continúan **Not run** hasta ejecutar Moodle 5.2 en un entorno aislado.