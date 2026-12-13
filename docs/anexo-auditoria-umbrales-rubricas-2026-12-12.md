# Auditoría complementaria de umbrales, rúbricas y verificación final A1–C2

**Corte:** 12 de diciembre de 2026  
**Alcance:** lectura estática de los constructores Moodle, las definiciones de rúbrica y la capa de endurecimiento de finalización. No se modificaron reglas de calificación en producción ni se ejecutaron pruebas con estudiantes.

## 1. Hallazgo: el corte de 70% en rúbricas no es representable

El constructor compartido de rúbricas define, para Writing y Speaking en cada nivel A1–C2, cuatro criterios. Cada criterio ofrece cinco descriptores con puntuaciones discretas de 0, 1, 2, 3 o 4. La puntuación máxima es 16 y, con esa estructura, la suma bruta posible es un entero.

La capa udo-english-certification-quality.php configura los trabajos Writing y las evaluaciones finales Writing/Speaking con nota máxima 16 y nota de aprobación 11,2. Las instrucciones añadidas a las actividades describen ese corte como 11,2/16 (70%).

**Consecuencia matemática:** 11/16 = 68,75% no aprueba; 12/16 = 75% sí aprueba. Con los niveles actuales de rúbrica, 11,2 puntos no puede ser una puntuación bruta seleccionada. Por tanto, el primer resultado posible que completa la actividad es 12/16 (75%). El estudiante puede ver un umbral anunciado como 70% que en la práctica se comporta como 75%.

Esto no demuestra que los descriptores o la exigencia del 75% sean pedagógicamente incorrectos; demuestra que la configuración y la comunicación del corte no coinciden con la escala discreta definida.

## 2. Hallazgo: la rúbrica es denominada formativa, pero se utiliza como puerta obligatoria

La descripción de la rúbrica en udo-english-a1-open-assessments.php la llama explícitamente “Formative … pilot rubric”, declara que no es una evaluación MCER validada ni una decisión de certificación y exige que Coordinación Académica apruebe descriptores, ponderaciones y cualquier umbral antes de usarlos como regla formal de progresión o expedición.

En contraste, udo-english-certification-quality.php asigna gradepass=11.2 a los seis Writing de unidad y a Writing/Speaking finales, configura finalización automática dependiente de la nota y agrega esas actividades a los criterios de finalización del curso. El resultado técnico es que la rúbrica piloto sí actúa como puerta obligatoria de finalización, aunque el texto visible mantiene que su uso formal está pendiente de aprobación.

**Consecuencia:** existe contradicción entre el estado declarado del instrumento, la autoridad académica pendiente y la función efectiva que cumple Moodle. No se debe presentar la regla actual como política académica ratificada.

## 3. Hallazgo: los verificadores de construcción A2–C2 describen una configuración que después se sobrescribe

Los verificadores integrados de los constructores A2, B1, B2, C1 y C2 comprueban que la evaluación objetiva de logro tenga intentos ilimitados. También describen la finalización como basada en realizar el intento, sin un corte de nota de logro aplicado por ese constructor.

Después, la capa común de calidad cambia la evaluación objetiva final de cada nivel a un solo intento, un corte de 75/100, retroalimentación diferida y ocultación de respuestas/datos de evaluación. La capa común escribe esos valores, pero su verificación de salida no vuelve a afirmar de forma explícita todos esos campos finales. En A1, el constructor de la prueba final ya comprueba un solo intento y 75/100.

**Consecuencia:** los logs de integridad de los constructores A2–C2 reflejan una etapa anterior a la configuración final. No son, por sí solos, evidencia de la configuración efectiva del curso después de aplicar las puertas comunes. Esta diferencia debe quedar resuelta en los tests y logs para evitar una falsa lectura de “integridad final”.

La configuración de un solo intento y el umbral objetivo tampoco demuestran supervisión. El propio código reconoce que la verificación de identidad y supervisión dependen de la institución; Moodle no realiza proctoring en esta configuración.

## 4. Corrección propuesta, pendiente de aprobación

1. **Aprobar una escala y un corte coherentes.** La institución debe decidir entre declarar un corte efectivo de 12/16 (75%) para las rúbricas actuales, o rediseñar la rúbrica con puntuación más granular para que un 70% sea alcanzable. No cambiar el corte silenciosamente ni dar por aprobada una alternativa sin acta.
2. **Resolver el carácter de la rúbrica.** Si seguirá siendo formativa, retirar su efecto de requisito para progresión/certificado hasta que exista una política aprobada. Si se adopta como sumativa, aprobar formalmente criterios, descriptores, puntuación, corte, recuperación, apelación, segunda corrección y calibración docente; después, alinear la descripción que ve el estudiante.
3. **Unificar los verificadores.** Los constructores y la capa de calidad deben comprobar la misma configuración final A1–C2. Añadir verificación posterior a la capa de calidad para intentos, nota de aprobación, revisión de respuestas, escala de rúbrica, criterios de finalización y agregación de curso.
4. **Probar en entorno aislado.** Con usuarios ficticios, probar resultados 11/16 y 12/16, intento objetivo justo debajo/dentro/encima del corte, finalización de actividad y curso, informe del estudiante, vista docente y estados después de aplicar el configurador completo. No manipular notas de estudiantes reales.
5. **Documentar supervisión.** Definir quién confirma identidad, cómo se supervisa el examen, quién observa Speaking, cómo registra evidencias y cómo se tramitan incidentes y apelaciones.

## 5. Pruebas de aceptación añadidas

Se añade E2E-17 al protocolo común: probar en ambiente aislado los cortes discretos de rúbrica, la equivalencia entre texto visible y comportamiento real, y la configuración efectiva posterior al endurecimiento. Se mantiene Not run hasta conservar resultados reproducibles por cada uno de los seis niveles.

## 6. Estado de este hallazgo

- Estado: **abierto; bloquea la aprobación académica y la aceptación final**.
- No se alteraron calificaciones, rúbricas, intentos, configuración de Moodle, despliegues ni usuarios en producción.
- No se ejecutaron pruebas con estudiantes ni se emitió certificado alguno.
- La decisión debe ser tomada por la autoridad académica institucional y validada después en un entorno de pruebas.


## 7. Seguridad y equivalencia de la prueba objetiva final

Los seis constructores generan una lista fija de 15 reactivos para la evaluación objetiva final de cada nivel y verifican que el cuestionario contenga esos 15 ítems. La capa común activa el barajado de respuestas y limita la prueba a un intento; la lectura estática no encontró selección aleatoria de preguntas desde un banco mayor ni barajado del orden de preguntas. La prueba A1 también se construye con IDs fijos y 15 espacios; los constructores A2–C2 verifican asimismo 15 reactivos concretos.

**Consecuencia:** cada estudiante recibe esencialmente la misma forma de examen. Barajar las opciones no evita que se compartan los reactivos o una secuencia de respuestas. Este hecho no invalida por sí solo un examen administrado bajo supervisión, pero es un riesgo para la seguridad de una evaluación de alto impacto, especialmente si se usa una sola forma durante varias cohortes.

**Control propuesto:** aprobar un blueprint de contenidos/destrezas y crear un banco mayor de reactivos por objetivo con dificultad revisada, al menos dos formas paralelas o selección aleatoria por categoría, distractores revisados y análisis de ítems. Conservar mecanismos de supervisión, retroalimentación diferida, rotación/versionado de reactivos y revisión de exposición. La selección aleatoria solo debe implantarse después de verificar que Moodle mantiene iguales ponderaciones y cobertura de cada blueprint.

Este control se prueba mediante E2E-19. El estado actual permanece Not run y no se alteraron bancos ni cuestionarios en producción.


## 8. Hallazgo adicional: umbral objetivo 75/100 no coincide con la escala de 15 reactivos

La evaluación final de cada nivel A1–C2 se construye con exactamente 15 preguntas. El helper común udo_english_a1_build_one_quiz():
- importa los ítems mediante GIFT;
- no asigna defaultmark personalizado ni fracciones/pesos a los reactivos;
- añade cada pregunta mediante quiz_add_quiz_question($questionrecord->id, $quiz, 0), sin un cuarto argumento de ponderación;
- recalcula sumgrades y define el valor total del cuestionario en 100.

En Moodle 5.2, el importador base asigna defaultmark = 1 a una pregunta cuando el formato no define otro valor. quiz_add_quiz_question() usa por defecto ese question.defaultmark como maxmark de la casilla cuando no se indica un peso explícito. Por tanto, con los 15 reactivos actuales el máximo bruto es 15 y cada acierto vale lo mismo; después Moodle escala la nota del cuestionario a 100.

**Consecuencia matemática:** el corte configurado de 75/100 está entre dos resultados alcanzables.
- 11/15 = 73,33/100: no aprueba.
- 12/15 = 80/100: aprueba.

El primer resultado aprobatorio real es **80 %**, aunque la instrucción de la prueba afirma 75 %. Esta conclusión se deriva de la estructura fija, el importador GIFT, la ausencia de pesos personalizados y la API Moodle 5.2; aún se debe confirmar con una ejecución de frontera en una copia aislada del campus.

### Opciones de resolución sujetas a aprobación

1. Mantener 15 reactivos iguales y declarar el corte efectivo como 12/15 = 80 %, aprobando la política y actualizando toda comunicación estudiantil.
2. Mantener un corte de 75/100 mediante ponderaciones explícitas o un diseño con mayor granularidad, documentando el blueprint, la proporción por destreza y los pesos por reactivo. Después verificar que todos los niveles conserven el mismo estándar y que el resultado no introduzca sesgo.
3. Rediseñar la escala o número de preguntas para que el corte sea representable y psicométricamente defendible.

No se debe cambiar en silencio la nota ni interpretar que el estudiante “sacó 75” cuando el LMS solo permite obtener 73,33 o 80 con el conjunto actual.

### Fuentes técnicas

- Moodle 5.2 stable, importador base: public/question/format.php, defaultquestion() define defaultmark = 1: https://github.com/moodle/moodle/blob/MOODLE_502_STABLE/public/question/format.php
- Moodle, quiz_add_quiz_question(): la ponderación máxima es opcional y, si no se pasa, toma question.defaultmark: https://github.com/moodle/moodle/blob/main/public/mod/quiz/locallib.php
- Repositorio UDO, udo-english-a1-assessments.php: genera GIFT sin pesos por pregunta y añade slots sin cuarto argumento; udo-english-certification-quality.php: gradepass=75 y grademax=100.

Se añade DEC-54/R-55 y E2E-23. Estado: **abierto; bloqueo de aceptación de la evaluación objetiva de los seis niveles**.


## 9. Hallazgo adicional: umbral 70/100 de los cuestionarios de unidad tampoco es representable con 12 preguntas

Los 36 cuestionarios formativos de unidad tienen 12 reactivos por cuestionario. El constructor compartido importa sus preguntas en GIFT, no asigna pesos individuales y agrega cada slot con el peso por defecto. Moodle 5.2 asigna un punto por pregunta en esta ruta. La capa común establece grade máximo 100 y gradepass 70 para cada quiz de unidad; sus instrucciones indican que 70/100 permite progresar.

**Consecuencia matemática bajo el diseño actual de 12 preguntas iguales:**
- 8/12 = 66,67/100: no aprueba.
- 9/12 = 75/100: aprueba.
- No hay resultado entre esos valores; el primer resultado aprobatorio es 75 %, aunque el texto visible anuncie 70 %.

El efecto es más amplio que el de los exámenes finales, porque estos cuestionarios son requisitos de avance y sus actividades también intervienen en la finalización ALL. El sistema puede exigir en la práctica 75 % para pasar de unidad sin que el estudiante reciba esa información.

El cuestionario integrador/repaso A1 de 20 preguntas está configurado separadamente con passmark 75 y texto visible de 75%. Con 20 reactivos de un punto, 15/20 corresponde exactamente a 75%; 14/20 equivale a 70% y no alcanzaría el corte. Por tanto, no presenta la misma discrepancia de representabilidad que los quizzes de 12 preguntas, sin perjuicio de confirmar el estado final en E2E.

### Resolución pendiente

Aprobar formalmente si la institución desea:
1. mantener 12 preguntas de igual peso y declarar un corte operativo de 9/12 (75%);
2. ajustar la ponderación/escala para que 70% sea alcanzable sin alterar injustificadamente la cobertura del blueprint; o
3. ampliar el banco, longitud de prueba y blueprint de evaluación por unidad.

No cambiar la nota ni los textos de forma unilateral. Añadir una tabla de conversión visible para el estudiante y probar el comportamiento de finalización/restricciones en entorno aislado.

Se registra DEC-55/R-56 y E2E-24. Estado: **abierto; afecta la progresión de las 36 unidades**.
