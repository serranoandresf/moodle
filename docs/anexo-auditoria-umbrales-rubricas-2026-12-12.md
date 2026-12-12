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
