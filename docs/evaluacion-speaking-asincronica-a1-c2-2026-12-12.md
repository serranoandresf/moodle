# Evaluación final de Speaking asincrónica A1–C2

**Fecha de inicio:** 12 de diciembre de 2026  
**Última actualización:** 13 de diciembre de 2026  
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

La autorización debe registrarla una persona institucional habilitada y distinta del estudiante. La rama de integración incorpora el complemento local `local_udogradeguard`, que observa los eventos de calificación de Assignment y del libro de calificaciones, rechaza la autoaprobación y revoca notas de usuarios sin la capacidad `local/udogradeguard:approve`. Esa capacidad se concede por defecto únicamente al arquetipo Manager; Editing teacher no la recibe automáticamente. La asignación de la capacidad a las personas concretas de coordinación y la provisión de cuentas independientes siguen pendientes de verificación en Moodle. Los casos de recálculo de sistema se aceptan solo cuando el registro de Assignment conserva un calificador distinto y autorizado.

Las seis páginas de lección de cada nivel se incorporan al conjunto formal de criterios de finalización de Moodle con seguimiento automático de vista (completion tracking automatic + completionview=1). Solo abrir la página después de activar ese seguimiento registra la vista; una visita anterior no se convierte retroactivamente en evidencia. Para cursos nuevos, las seis páginas se suman a la agregación ALL y a los prerrequisitos del certificado. Si Moodle ya registra finalizaciones de curso o actividad y la página conserva una política histórica distinta, el constructor no recalcula ni invalida ese estado: deja el nivel en HOLD REVIEW y bloquea la emisión automática hasta una migración/versionado controlado y validado por coordinación. La actividad de certificado depende de todas las condiciones y de la aprobación interna. La verificación técnica también comprueba que el alumnado no vea la tarea, que el personal autorizado pueda localizarla en el curso y que la marca quede excluida de la agregación de notas.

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

## Verificación normativa para Colombia — condición de publicación

La configuración técnica de Moodle no acredita por sí sola que la entidad o el programa estén autorizados para expedir un certificado oficial. Antes de publicitar u ofrecer este curso como programa formal, la institución debe definir y documentar la figura jurídica bajo la cual operará:

- **Educación informal:** los cursos de menos de 160 horas no requieren registro ETDH, pero solo dan lugar a una constancia de asistencia. La publicidad debe identificar claramente que es educación informal y que no conduce a título ni a certificado de aptitud ocupacional.
- **ETDH — formación académica:** el programa requiere una institución habilitada y el registro previo del programa ante la Secretaría de Educación competente. La duración mínima para registrar un programa académico es de 160 horas. El certificado de conocimientos académicos solo corresponde a la culminación satisfactoria de un programa académico debidamente registrado.
- **Idiomas y MCER:** los programas ETDH de idiomas deben referenciar los niveles del MCER. La finalización de las actividades de Moodle o una rúbrica interna no demuestra por sí sola dominio lingüístico certificado; no se debe presentar el PDF interno como equivalente a un examen estandarizado reconocido por el Ministerio.
- **Metodología a distancia con estrategia virtual:** requiere autorización de la metodología en el registro y evidencia de los requisitos institucionales y del programa. Entre ellos están un mínimo del 80% de contenido virtual, portal institucional propio bajo dominio .edu.co, medios y contenidos virtuales, interacción simultánea y no simultánea, acompañamiento docente, personal idóneo, verificación de identidad y participación, soporte y divulgación de los requisitos de conectividad. La publicidad de programas ETDH solo puede comenzar después del registro vigente y debe identificar la Secretaría que los aprobó y los puntos de acompañamiento.
- **Denominación institucional y del programa:** en la vía ETDH, el nombre institucional no puede inducir a confusión con una institución de educación superior. La denominación del programa académico debe anteponer “Conocimientos Académicos en…” y no puede utilizar términos como “intermedio” o “avanzado” como parte del nombre formal del programa. Los rótulos A1–C2 pueden mantenerse como referencias curriculares al MCER, pero no deben confundirse con la denominación legal registrada.

**Brecha detectada en el repositorio:** los seis cursos Moodle A1–C2 no documentan horas totales, distribución en horas/créditos, número de registro ETDH, resolución/licencia de la institución, autorización de la metodología virtual, dominio institucional .edu.co, identificación de Secretaría aprobadora ni los soportes institucionales indicados arriba. Tampoco se aporta evidencia de reconocimiento como institución de educación superior para sustentar el uso institucional de “Universidad del Oriente”. Esto no prueba que tales autorizaciones no existan fuera del repositorio; significa que no pueden verificarse desde el proyecto y deben aportarse antes de ofrecer el certificado como oficial.

**Condición de salida:** hasta que la institución confirme la figura legal aplicable y entregue los documentos vigentes, el producto debe limitarse a un certificado interno de finalización del curso, con alcance explícito y sin afirmar reconocimiento oficial, certificación MCER ni equivalencia con IELTS/TOEFL. Si se pretende la vía ETDH, el expediente debe ajustarse a la denominación, duración, plan de estudios, evaluación, metodología y demás condiciones aprobadas por la Secretaría competente.

Fuentes normativas consultadas (texto consolidado disponible a la fecha de revisión):
- Decreto 1075 de 2015, arts. 2.6.3.1–2.6.3.4, 2.6.4.1–2.6.4.8 y 2.6.6.8–2.6.6.10, con modificaciones del Decreto 923 de 2024: https://normograma.sena.edu.co/compilacion/docs/decreto_1075_2015_pr050.htm y https://normativa.colpensiones.gov.co/colpensiones/docs/decreto_1075_2015_pr047.htm
- Resolución 15177 de 2022 del Ministerio de Educación Nacional: https://normograma.sena.edu.co/compilacion/docs/resolucion_mineducacion_15177_2022.htm
- Ministerio de Educación Nacional, “Creación de instituciones y programas”: https://www.mineducacion.gov.co/portal/micrositios-superior/Educacion-para-el-Trabajo-y-el-Desarrollo-Humano/Educacion-para-el-Trabajo-y-el-Desarrollo-Humano/410733:Creacion-de-instituciones-y-programas

Esta verificación documental no sustituye el concepto de la Secretaría de Educación ni asesoría jurídica especializada.

