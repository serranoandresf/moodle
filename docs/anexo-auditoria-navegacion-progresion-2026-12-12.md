# Auditoría de navegación, disponibilidad y progresión del estudiante A1–C2

**Corte:** 12 de diciembre de 2026  
**Alcance:** lectura estática de los seis constructores, la capa común de calidad y la actividad de Speaking autónomo. No se inició sesión con un estudiante ordinario ni se abrieron actividades en un navegador real.

## 1. Resultado favorable: la progresión de las seis unidades está encadenada

Los constructores y verificadores establecen, para A1–C2, esta secuencia:

1. La página/guía de la unidad inicial está disponible.
2. La unidad siguiente (página de lección y cuestionario) requiere la finalización de los dos componentes anteriores: cuestionario de unidad y Writing de unidad.
3. La actividad Writing de una unidad se habilita después de completar el cuestionario de esa misma unidad.
4. La capa común de calidad cambia la finalización de Writing a calificación docente, no mera entrega: grade máximo 16, gradepass 11,2, completion basada en nota y no en submission. El corte real y la validez académica siguen sujetos a los hallazgos R-44/R-45.
5. La finalización global del curso usa agregación ALL para los criterios de actividad.
6. Los finales también están condicionados a evidencia anterior y se ordenan como evaluación objetiva → Writing final → Speaking final → aprobación académica/certificado.

### 1.1 Particularidad A1

A1 tiene un repaso integrador separado de 20 preguntas y un examen objetivo de logro de 15 preguntas. El examen objetivo de logro se condiciona además a la finalización del repaso integrador, los seis cuestionarios de unidad y las seis tareas Writing. El Writing final se habilita después de la prueba objetiva y el Speaking final después de Writing final. Este requisito extra del repaso de 20 preguntas no se replica en A2–C2.

### 1.2 A2–C2

Los constructores A2, B1, B2, C1 y C2 comprueban por cada unidad que:
- la página de la unidad siguiente requiera quiz y Writing de la unidad previa;
- el quiz siguiente requiera los mismos dos componentes previos;
- el Writing actual requiera la finalización del quiz actual;
- la prueba objetiva final espere los seis quizzes y las seis tareas Writing;
- la tarea Writing final espere el examen objetivo; y
- Speaking final espere la evaluación escrita final.

Las aserciones están implementadas en los verificadores de los constructores y reflejan la configuración que se pretende al aplicar el proceso completo. Los logs de integridad prueban checks estructurales de constructor, no una experiencia visual de un alumno.

## 2. Páginas de Speaking autónomo: práctica no calificada y no bloqueante

Los seis Speaking de práctica por nivel se crean como páginas (Page), no como tarea evaluada. Los constructores confirman que:
- no tienen calificación;
- no solicitan carga de audio;
- presentan una consigna para hablar en voz alta;
- no forman parte de los criterios de finalización ALL.

Tampoco se les aplica explícitamente el mismo requisito de disponibilidad que a la página de lección, quiz y Writing. En consecuencia, el estudiante puede potencialmente abrir una página de Speaking de una unidad futura antes de desbloquear la lección correspondiente. Esto puede ser intencional como práctica libre; pero no coincide con una navegación estrictamente secuencial.

**Decisión necesaria:** etiquetar esas páginas como “práctica autónoma opcional” y mantenerlas abiertas, o aplicarles la misma restricción de disponibilidad de la unidad. No se debe hacer obligatoria la práctica oral autónoma sin definir evidencia observable, accesibilidad y propósito; una página vista no acredita Speaking.

## 3. Riesgos que la secuencia no resuelve por sí sola

- Los porcentajes efectivos de aprobación no coinciden con los informados: quiz 12 reactivos exige de hecho 9/12 (75%) pese a gradepass 70; Writing exige 12/16 (75%) pese a 11,2/16; véase la auditoría de umbrales.
- La progresión de Writing se cumple técnicamente con la nota, pero la rúbrica sigue descrita como piloto/formativa y aún no tiene ratificación académica.
- La disponibilidad condicionada muestra estados y requisitos que deben revisarse en la vista del alumno; una configuración correcta no prueba que los mensajes visibles sean comprensibles o que la navegación no oculte recursos necesarios.
- Speaking de práctica es un recurso de aprendizaje, no una evidencia evaluable; el Speaking final sigue dependiendo de observación docente.
- La cuenta administrador inscrita como Student no sirve para probar esta navegación como alumno, porque conserva privilegios de sitio.

## 4. Prueba de aceptación añadida

E2E-35 prueba las seis rutas con cuenta estudiante ficticia: bloqueos iniciales, desbloqueo al completar quiz y Writing, notas insuficientes, mensajes visibles, Speaking autónomo y etapas finales. Se debe probar tanto la finalización de actividad como la restricción de disponibilidad, porque son mecanismos distintos.

## 5. Estado

- Restricciones de secuencia de unidades A1–C2: **confirmadas estáticamente en los constructores**.
- Writing como requisito de progresión: **confirmado estáticamente; depende de calificación docente tras la capa de calidad**.
- Speaking autónomo: **no calificado, sin carga de voz, no bloqueante y no incluido en ALL**.
- Experiencia de disponibilidad con estudiante ordinario: **Not run**.
- Mensajes/indicadores de desbloqueo y curso completo: **Not run**.
- No se modificaron restricciones ni actividades en producción.


## 6. Hallazgo adicional: la página de lección no es prerrequisito del quiz de la misma unidad

Los constructores crean cada lección como Page con finalización “vista” (COMPLETION_VIEWED), pero el helper que crea los quizzes de unidad no aplica una condición de disponibilidad basada en esa finalización. La restricción común `udo_english_a1_apply_completion_restriction()` se usa para el avance entre unidades y para liberar Writing después del quiz, pero no se aplica a un quiz para exigir la página de lección de esa misma unidad.

La guía de curso pide leer objetivos, vocabulario y gramática, escuchar el diálogo y leer el texto antes de resolver el cuestionario. Sin embargo, en la configuración actual, el estudiante puede abrir el quiz de la unidad inicial sin haber marcado la página de contenido como vista. La página registra su finalización de visualización, pero no es prerrequisito del quiz ni parte del criterio ALL del curso.

**Decisión:** la institución debe confirmar si las lecciones son recursos recomendados de autoestudio (en cuyo caso se debe comunicar que no son obligatorias) o si son componentes requeridos (en cuyo caso se debe aplicar una restricción de disponibilidad y prueba). No se debe bloquear a estudiantes que ya dominan el contenido sin una razón pedagógica y una política de excepción/ajuste; una alternativa es permitir diagnóstico/“test out” documentado.

Se añade DEC-79/R-82 y E2E-45.


## 7. Ubicación de Writing por sección y límite de los constructores idempotentes

La lectura de los seis constructores y del helper compartido muestra que **cuando la actividad Writing se crea por primera vez**, se envía a la sección correspondiente a su unidad:
- A1 utiliza `unitdata['section']`, definido explícitamente de 1 a 6.
- A2, B1, B2, C1 y C2 iteran sus arreglos de tareas con claves 1 a 6 y pasan `$unit` como el argumento `$section` a `udo_english_a1_ensure_open_assignment()`.
- El helper coloca ese valor en `moduleinfo->section` al llamar `add_moduleinfo()`.
- Las lecciones y quizzes unitarios también se crean con secciones 1–6. Las tareas finales Writing/Speaking se pasan con sección 7.

**Salvedad importante:** cuando el helper encuentra una tarea Writing existente por su `idnumber`, no vuelve a asignar su campo de sección ni usa `moveto_module()`. Solo asegura finalización, calificación y rúbrica. Por tanto, el código actual garantiza la sección correcta para una actividad nueva, pero **no demuestra ni corrige automáticamente** una ubicación histórica incorrecta de tareas que ya existían antes de este constructor.

No se encontró aún una lectura de base de datos que confirme el CMID, sección y posición real de las 36 tareas Writing y las 12 tareas finales en cada curso. La navegación del estudiante debe verificarlo; no basta con inferir la colocación desde el parámetro pasado en el código.

**Resultado estático:** el diseño deseado es consistente (Writing U1–U6 en secciones 1–6; finales en sección 7), con riesgo de residuos de posición en objetos preexistentes. Se añade E2E-47.


### 7.1 Speaking de práctica y evaluaciones finales

La lectura complementaria confirma que las páginas Speaking de práctica nuevas también se crean en la sección correspondiente a su unidad:
- A1 usa `unitdata['section']` (1–6).
- A2–C2 pasan `$unit` (1–6) a los helpers de Page; estos asignan `moduleinfo->section = $unit`.
- Las tareas finales Writing/Speaking usan el argumento de sección 7.

La limitación de idempotencia es la misma: los helpers de Speaking práctica retornan cuando encuentran el `idnumber` existente y no actualizan su sección; el helper de tareas finales tampoco vuelve a pasar por `add_moduleinfo()` si encuentra una tarea existente. Por tanto, la posición correcta está demostrada para la ruta de creación nueva, no para todos los registros activos que podrían existir desde versiones anteriores.

**Conclusión de código:** la intención de orden es correcta para nuevos objetos (lección/quiz/Writing/Speaking en sección de unidad, finales en sección 7). Se mantiene E2E-47 para verificar y, si hace falta, normalizar posiciones existentes en staging.
