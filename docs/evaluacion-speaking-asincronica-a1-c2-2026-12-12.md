# Evaluación final de Speaking asincrónica A1–C2

**Fecha:** 12 de diciembre de 2026  
**Estado:** cambio propuesto en rama de QA; no integrado ni desplegado en producción.

## Motivo

El diseño institucional del programa permite estudiar y completar las actividades sin depender de horarios ni clases en directo. La configuración anterior de Speaking final exigía observación oral síncrona del docente en los seis niveles, y deshabilitaba las entregas de audio. Eso hacía que el último requisito no pudiera completarse de forma totalmente asincrónica.

## Solución propuesta

La actividad final de Speaking pasa a recibir **un único archivo de audio** enviado desde Moodle, para que el docente lo escuche y califique después mediante la rúbrica analítica ya configurada.

- A1: 90–120 segundos; presentación y rutina diaria.
- A2: aproximadamente 2 minutos; relato de viaje/experiencia y preguntas de seguimiento.
- B1: aproximadamente 3 minutos; recuerdo personal, comunidad y voluntariado.
- B2: aproximadamente 4 minutos; destino, turismo y argumentos con matices.
- C1: 4–5 minutos; análisis crítico de un servicio público y una postura equilibrada.
- C2: aproximadamente 5 minutos; evaluación estructurada de un servicio público, contrapunto y conclusión matizada.

Formatos aceptados: MP3, M4A y OGG. Se configura una sola entrega de archivo por envío, sin texto ni video. El constructor selecciona la mayor opción válida del selector de Moodle que no supere 10 MiB (10.485.760 bytes); si el sitio no ofrece ninguna opción positiva dentro de ese límite, detiene la configuración. El estudiante puede usar la grabadora de su móvil o una herramienta local gratuita y exportar el audio a uno de esos formatos.

## Evaluación y finalización

La mera carga del archivo **no** aprueba Speaking ni completa el criterio. El docente debe escuchar la evidencia, aplicar la rúbrica y registrar calificación y retroalimentación en Moodle. Se mantiene la condición técnica propuesta de al menos 11,2/16 (70%) para completar la tarea final abierta. El control de calidad comprueba que la actividad acepte exactamente un archivo y limite sus tipos a los tres formatos de audio indicados.

También se adaptaron los descriptores de las rúbricas A2–C2: se retiraron criterios que solo pueden observarse en una conversación en vivo (interacción espontánea, turn-taking, respuesta a retos en tiempo real) y se reemplazaron por desarrollo de respuestas grabadas, cobertura de consignas, coherencia, argumentación, pronunciación, fluidez y control lingüístico. A1 ya evalúa inteligibilidad, fluidez, cumplimiento de la tarea y lenguaje básico, por lo que no dependía de interacción síncrona.

Las páginas de Speaking de práctica de las unidades permanecen como ejercicios personales sin calificación ni subida obligatoria de archivos. La nueva entrega se utiliza únicamente para la evaluación oral final del nivel.

## Privacidad y operación

El estudiante puede emplear nombres y datos ficticios y no debe incluir dirección, teléfono, identificadores ni información sensible. No se añade ningún proveedor externo, API de pago, almacenamiento de pago ni servicio de conversión/transcripción. El audio se entrega a Moodle para revisión docente. La política institucional de privacidad, conservación y eliminación de las grabaciones aún debe aprobarse antes de publicar el programa.

## Condiciones adicionales para el certificado

La imagen Docker instala localmente el complemento Moodle **Custom Certificate 5.2.14**, fijado a un commit concreto del repositorio del mantenedor. Su `version.php` declara requisito Moodle 5.2 (`2026042000`) y madurez estable. El complemento genera el PDF y la verificación QR dentro de Moodle; no requiere una plataforma SaaS de certificados ni una suscripción. La descarga del código y la compilación de la imagen aún deben verificarse en una construcción real.

La emisión exige que el estudiante haya abierto y completado con vista registrada las seis páginas de lección del nivel, además de los seis cuestionarios, las seis tareas Writing, la prueba objetiva final, el Writing final y el Speaking final. La actividad de aprobación académica interna queda oculta al estudiante, pero permanece visible para docentes autorizados en la vista del curso. Exige una calificación 100/100; esa marca está oculta y sus dos coeficientes de ponderación permanecen en cero, por lo que no se suma a la nota del curso.

La autorización debe registrarla una persona institucional habilitada y distinta del estudiante. La matriz de QA propone cuentas separadas para Editing teacher, Non-editing teacher/marker y Student, pero este repositorio no demuestra que esas cuentas estén ya provisionadas. El código oculta la actividad y excluye la marca de la agregación, pero no impone por sí solo que el calificador sea distinto del estudiante. Esa separación de funciones debe probarse con cuentas independientes antes de emitir certificados reales.

Las páginas de lección se incorporan ahora al conjunto formal de criterios de finalización de Moodle. La actividad de certificado depende de todas esas condiciones y de la aprobación interna. La verificación técnica también comprueba que el alumnado no vea la tarea, que el profesorado autorizado sí la pueda localizar en su curso y que el ítem quede excluido de la agregación de notas. Si un estudiante abrió alguna lección antes de activar el seguimiento por vista, debe volver a abrir esa página una vez aplicada la configuración nueva para que Moodle registre la finalización; no se presume que las visitas anteriores se conviertan retroactivamente en criterios completados.

## Límites y pruebas pendientes

Este cambio **no** convierte por sí mismo el curso en una certificación oficial MCER, IELTS o TOEFL, ni demuestra autorización ETDH o reconocimiento como institución de educación superior.

Antes de integrar a producción siguen pendientes:
1. PHP lint y compilación completa de la imagen Docker.
2. Verificar en Moodle que el plugin de entregas de archivo está habilitado y que el límite calculado no supera la opción seleccionada ni el máximo global del sitio.
3. Provisionar cuentas independientes de estudiante y calificador; entregar un audio como estudiante, verificar que se permita un solo archivo por envío y probar la reapertura manual por el docente, si la política la autoriza. Comprobar reproducción y descarga desde el rol docente.
4. Calificar mediante la rúbrica, comprobar retroalimentación y confirmar que la finalización solo se activa con 11,2/16 o más.
5. Probar formatos soportados y reproducción en escritorio y móvil.
6. Repetir todas las comprobaciones A1–C2 y las pruebas de flujo de certificado en un entorno controlado.

No se han realizado cambios en la base de datos ni en el sitio Moodle de producción.
