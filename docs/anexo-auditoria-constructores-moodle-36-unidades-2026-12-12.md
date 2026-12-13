# Auditoría de constructores Moodle frente al índice curricular A1–C2

**Corte:** 12 de diciembre de 2026  
**Alcance:** lectura estática de los seis constructores PHP activos en `main`, el índice de 36 unidades y los registros del último despliegue. No se modificó código ni se ejecutó un constructor nuevo en producción.

## 1. Resultado

Los seis constructores contienen seis unidades cada uno y sus nombres/títulos siguen la secuencia del índice curricular maestro de 36 unidades. Esto acredita correspondencia estructural de títulos y orden; no es una comparación pedagógica de cada párrafo o reactivo.

| Curso | ID Moodle observado | Unidades en el constructor | Títulos en orden | Integridad del constructor en logs |
|---|---:|---:|---|---:|
| A1 | 3 | 6 | U1–U6 | 25/25 |
| A2 | 4 | 6 | U7–U12 | 91/91 |
| B1 | 5 | 6 | U13–U18 | 91/91 |
| B2 | 6 | 6 | U19–U24 | 93/93 |
| C1 | 7 | 6 | U25–U30 | 92/92 |
| C2 | 8 | 6 | U31–U36 | 92/92 |

### 1.1 Mapa de correspondencia observado

| Nivel | Código maestro | Títulos de las seis unidades que construye Moodle |
|---|---|---|
| A1 | A1.1–A1.6 | Hello! Nice to meet you; My family; My day; Food and shopping; Places and directions; I can… and my free time |
| A2 | A2.1–A2.6 | Last weekend; Plans and weather; Travel; Health; Work; Life experiences |
| B1 | B1.1–B1.6 | Studying and learning; Memories and childhood; Technology and trends; Problems and opinions; How things are made; News and society |
| B2 | B2.1–B2.6 | Environment and responsibility; Work and careers; Science and technology; Health and lifestyle; Society and education; Travel, culture and globalisation |
| C1 | C1.1–C1.6 | Cities and the built environment; Money, markets and business; Media, information and truth; Language, culture and identity; Science, ethics and the future; Law, governance and public policy |
| C2 | C2.1–C2.6 | Art, creativity and taste; Health, mind and society; History, memory and narrative; Education, persuasion and public speaking; Nature, travel and global change; Specialised texts and exam mastery |

## 2. Conjunto funcional que crea cada constructor

Los seis constructores implementan un diseño de varias actividades, no una única página monolítica. Los registros de ejecución describen páginas de unidad, seis cuestionarios formativos de 12 preguntas, Writing separado, Speaking de auto-práctica, audios sintéticos y una evaluación objetiva final de 15 preguntas por nivel. Los cierres también separan una entrega Writing y una evaluación oral observada por docente.

La distinción importa para la trazabilidad: la página de unidad puede ser un resumen web; el contenido que el estudiante realiza incluye además cuestionarios, entregas y recursos. Para validar cobertura se debe cotejar el curso completo por unidad (página + preguntas + tarea + audio + evidencia oral), no únicamente el HTML de la página.

## 3. Muestra de comparación de contenido: A2.1 / Unit 7

Se cotejó el manual maestro en `CURSO_COMPLETO_IELTS_TOEFL_A1-C2.md` con la definición PHP de Unit 7 y `udo_english_a2_question_sets()`.

**Elementos preservados en Moodle:** título y orden; objetivos de pasado simple; vocabulario y reglas de -ed; diálogo sobre el fin de semana; lectura de Sofia; y cuestionario de 12 preguntas sobre objetivos, vocabulario, gramática, escucha y lectura. El diálogo del cuestionario usa audio de práctica sintético.

**Cambios que requieren mapeo:** el reactivo fuente Q04 es de ordenar palabras; el builder convierte el objetivo en una pregunta de selección múltiple. El banco fuente y el builder reorganizan parte de los reactivos, y no todos los tipos originales se conservan 1:1. Este cambio puede ser pedagógicamente válido, pero debe registrarse en el mapa de ítems para conocer la equivalencia y evitar declarar una importación literal.

La comparación de longitud de los archivos no constituye una métrica académica; solo evidencia que el manual tiene una presentación extensa y que Moodle reparte su experiencia entre varios tipos de actividad. La revisión completa de las 36 unidades y de cada reactivo sigue pendiente.

## 4. Riesgos de interpretación que deben evitarse

- 25/25, 91/91, 93/93 y 92/92 son verificaciones estructurales reportadas por los constructores, no pruebas de que los objetivos, claves, rúbricas o ítems sean correctos.
- Que el título de una unidad coincida no prueba que el contenido completo del manual esté copiado, que los ejercicios sean equivalentes o que los paquetes ZIP/GIFT estén importados.
- Los seis cuestionarios de 12 preguntas por nivel tienen una relación parcial demostrable con el manual maestro; las versiones ampliadas B2/C1/C2 con bancos 40/20 requieren decisión de versión y mapeo antes de cualquier importación.
- Speaking de práctica no recoge respuesta oral calificable. La evidencia de logro se registra mediante actividad oral final y observación docente, la cual aún requiere prueba end-to-end.
- Los audios sintéticos de práctica no son voces de examen externo ni validan por sí solos la destreza Listening.
- La presencia de tareas y rúbricas en Moodle no demuestra calibración entre evaluadores ni política académica aprobada.

## 5. Pruebas necesarias para cerrar la trazabilidad

Para cada una de las 36 unidades:
1. Identificar versión normativa del manual/paquete, responsable y hash.
2. Mapear objetivo por objetivo y recurso por recurso a la página Moodle.
3. Comparar cada pregunta con el origen: código/ID, enunciado, opciones, respuesta, feedback, tipo, destreza y peso.
4. Trazar cada tarea Writing a consigna y rúbrica; verificar entrega, evaluación, feedback y re-evaluación.
5. Trazar Speaking a la pauta y evidencia oral observada, identificando evaluador y fecha.
6. Verificar audio, versión, licencia, transcripción, accesibilidad y reproducción.
7. Registrar cualquier adaptación, sustitución, reactivo ausente o duplicado; obtener revisión académica independiente.
8. Ejecutar los casos de aceptación con cuentas ficticias y de privilegio mínimo, sin usar la cuenta administrativa como estudiante de prueba.

El protocolo común incluye E2E-16 para esta reconciliación. Todos los casos de usuario final permanecen **Not run** hasta la ejecución y conservación de evidencias.

## 6. Conclusión

La arquitectura y la secuencia A1–C2 están representadas en seis cursos piloto técnicos y los constructores pasaron sus controles estructurales. El diseño distribuye el aprendizaje entre varias actividades funcionales. Aún no existe una aceptación independiente de la equivalencia de los 36 cursos con la fuente académica controlada ni evidencia de finalización end-to-end por estudiantes y docentes. Se mantiene el estado de piloto y no se recomienda declarar el expediente de certificación como cerrado.


## 7. Verificación adicional de rúbricas y configuración posterior a construcción

La lectura estática de los constructores, la fábrica de rúbricas y la capa común de calidad identificó tres desajustes que no quedan cubiertos por los contadores de integridad anteriores:

- **Corte discreto:** las rúbricas Writing/Speaking A1–C2 tienen cuatro criterios con niveles de 0 a 4 (máximo 16). El corte de 11,2/16 anunciado como 70% no es un puntaje bruto representable; 11/16 no aprueba y 12/16 (75%) es el primer puntaje que lo supera.
- **Uso formal vs. formativo:** la descripción técnica de cada rúbrica la denomina piloto/formativa y exige aprobación antes de usar cualquier corte como regla de progresión, mientras el configurador común asigna gradepass=11,2 y usa las notas como requisitos obligatorios del curso.
- **Verificador previo al endurecimiento:** los verificadores de los constructores A2–C2 afirman intentos ilimitados para la prueba objetiva final; el configurador común los cambia después a un intento y 75/100. Los logs del constructor no son un registro completo del estado final por sí solos.

Estos hallazgos no permiten concluir que las notas reales estén incorrectas ni que ya se haya emitido una credencial inválida; identifican una discrepancia de configuración y gobernanza que debe ser resuelta antes de aceptar el sistema. La corrección propuesta y las pruebas están en docs/anexo-auditoria-umbrales-rubricas-2026-12-12.md y E2E-17 del protocolo común. No se modificaron umbrales ni actividades en producción.


## 8. Evidencia de Speaking final

La actividad final Speaking A1–C2 es una tarea offline (sin entrega del estudiante), con comentarios docentes habilitados y calificación mediante rúbrica. La descripción ordena observar una interacción oral en vivo y registrar fecha, duración, evaluador y notas en la retroalimentación. Sin embargo, el código de finalización exige la nota, no comprueba que la retroalimentación exista ni valida campos de evidencia. El sistema, por tanto, no impide que una nota aprobatoria cierre Speaking sin una ficha completa registrada. No se afirma que eso haya ocurrido; es un límite de control que debe verificarse y corregirse.

El control propuesto y E2E-18 están en docs/anexo-auditoria-evidencia-speaking-2026-12-12.md y en el protocolo común. No se habilita grabación de voz ni se cambian las actividades existentes.


## 9. Procedencia y cobertura técnica de los audios sintéticos

La lectura de los seis scripts de audio y del Dockerfile aclara la diferencia entre los paquetes fuente y el despliegue Moodle:

- Los seis scripts generan localmente **46 MP3**: seis diálogos de práctica por nivel (36) y diez audios de Listening para las pruebas objetivas finales (A1: 1; A2: 1; B1–C2: 2 por nivel).
- La síntesis usa espeak-ng y la conversión usa ffmpeg. Los scripts no contienen llamadas curl/wget ni referencias a claves de API comerciales. Docker instala las herramientas para la etapa de generación, produce los MP3 y las elimina después; los MP3 quedan dentro de la imagen.
- El Dockerfile ejecuta comprobaciones de archivo no vacío para cada grupo de audios. Los constructores A2–C2 además comprueban que los MP3 de unidad y de Listening final existan adjuntos en Moodle; A1 verifica el audio en su examen objetivo y el helper de A1 adjunta los seis audios de unidad.
- Los perfiles de voz de los scripts son en-US para A1–B1 y en-GB para B2–C2. Son voces sintéticas generadas localmente; no se deben describir como grabaciones de hablantes nativos, diversidad amplia de acentos ni material externo estandarizado.
- La ausencia de audios en determinados ZIP/GIFT de los paquetes fuente sigue siendo una observación válida sobre esos archivos originales; no significa que la imagen Moodle carezca de medios, porque los genera por otra vía durante el build.

**Conclusión:** existe una ruta técnica reproducible y sin API comercial para fabricar y adjuntar audios de práctica y evaluación interna. Esto no sustituye la prueba del reproductor desde el rol estudiante, la transcripción accesible, los derechos/versiones de los guiones ni la validación pedagógica de inteligibilidad, ritmo, pronunciación, variedad de voces y dificultad por nivel. E2E-16 debe probar cada audio real dentro de Moodle; su estado continúa Not run para la aceptación independiente.


## 10. Correspondencia estática de guiones y reactivos

Se cotejaron los diez guiones de Listening final con las preguntas y claves asociadas de A1–C2. No se detectó discordancia en el texto y respuesta esperada de los reactivos revisados. Se cotejaron también pasajes y claves Reading. Hallazgo visual C2: la pregunta Q05 pregunta por la lectura, pero el pasaje se inserta en Q06 e indica que responde Q05–Q07. Como questionsperpage=0, el material sigue accesible en la misma página al desplazarse, pero debe ubicarse antes de Q05 para no presentar pregunta antes del pasaje. E2E-25 documenta la prueba de presentación y accesibilidad. Detalle: docs/anexo-auditoria-correspondencia-medios-reactivos-2026-12-12.md.


## 11. Sincronización de transcripciones y MP3

La comparación estática de los 36 pares página/script indica coincidencia textual 6/6 en A1; A2 coincide en contenido salvo rótulos de turno; se detectaron diferencias de contenido en B1 U14/U16/U17/U18, B2 U20/U22/U23, C1 U27 y C2 U31. En B2 U19/U24 hay normalizaciones de café/cafe; otras diferencias menores de turno requieren revisión. La desincronización afecta transcripción accesible y aprendizaje. E2E-28 documenta el cotejo word-by-word, sincronización y reproducción desde rol estudiante. Detalle: docs/anexo-auditoria-sincronizacion-audio-transcripciones-2026-12-12.md.


## 12. Resolución localizada de B2.4 Q11

El reactivo de selección de oración gramaticalmente correcta tenía un riesgo de ambigüedad. La versión vigente del constructor tiene una única opción correcta (“I enjoy cooking healthy meals.”). El fixer comprueba la cantidad de intentos y no edita la pregunta si detecta alguno; después valida que queden cuatro opciones enlazadas y exactamente una clave correcta.

La historia reciente de logs de Moodle muestra dos intentos iniciales de corrección detenidos con HOLD y sin edición (16:45:09 y 16:47:21 UTC), una ejecución correcta a las 16:51:43 UTC que informa cuatro respuestas enlazadas, exactamente una correcta y cero intentos; las ejecuciones siguientes (17:03:59, 17:24:37, 17:57:50 y 17:59:43 UTC) la reconocen como “already corrected”.

**Estado:** el defecto de construcción de B2.4 Q11 se considera **corregido en el build actual**. E2E-32 sigue pendiente para validar la vista del alumno, feedback y puntuación. No se ha validado todo el quiz ni el examen B2 mediante esta corrección. Detalle: docs/anexo-correccion-reactivo-b2-4-2026-12-12.md.


## 13. Integridad estructural ampliada de bancos y pruebas finales

La lectura programática de los arrays de preguntas unitarias y las seis funciones de examen final confirma:
- 432 preguntas de unidad: 72 por curso A1–C2, seis conjuntos de 12.
- 90 preguntas objetivas finales: 15 por cada nivel A1–C2.
- Los 522 reactivos se pudieron parsear sin errores; no se detectaron claves con índice fuera de rango, preguntas sin enunciado ni feedback vacío en las estructuras examinadas.
- Los tipos y tamaños de opción son consistentes con el modelo del constructor: MCQ de dos o más opciones, shortanswer con al menos una respuesta candidata y truefalse con índice 0/1 y sin lista de opciones.

Esta comprobación es estructural; no aprueba las claves/semántica, las variantes shortanswer, la correspondencia con la fuente de la unidad ni el round-trip GIFT. Los defectos semánticos R-66, R-67, R-79 y R-81 permanecen abiertos, y E2E-33/E2E-42 siguen Not run.
