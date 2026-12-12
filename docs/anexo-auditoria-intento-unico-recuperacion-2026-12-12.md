# Auditoría de intento único y recuperación del examen objetivo final

**Corte:** 12 de diciembre de 2026  
**Alcance:** lectura estática de la capa común de calidad y de la configuración final del cuestionario de logro. No se inició un intento de examen ni se modificaron usuarios/overrides.

## 1. Configuración implementada

La función `umi_english_quality_capstone_quiz()`:
- fija `quiz.attempts = 1` para el cuestionario final de cada nivel A1–C2;
- fija `grademethod = QUIZ_GRADEHIGHEST`;
- configura feedback diferido y desactiva la revisión de respuestas y claves en todas las ventanas;
- establece el corte global 75/100;
- no configura un mecanismo automático de segundo intento, recuperación o ventana extraordinaria en los constructores revisados.

El comentario del código reconoce que la identidad/supervisión debe resolverla la institución, porque Moodle no implementa proctoring en esta configuración.

## 2. Diferencia entre capacidad administrativa y política de recuperación

Moodle puede permitir a personal autorizado conceder extensiones/overrides o gestionar intentos según la configuración y capacidades reales del curso. Sin embargo, la presencia de una capacidad administrativa no constituye una política de recuperación aprobada.

En los constructores UDO no se encontró una regla para:
- decidir cuándo procede un reintento por fallo técnico, interrupción de conectividad, enfermedad o causa justificada;
- designar quién autoriza el segundo intento;
- establecer plazo, número máximo de reintentos, versión de forma/examen y medidas contra filtración;
- conservar motivo, evidencias, actor, fecha y decisión;
- distinguir una recuperación de una repetición por insatisfacción con la nota;
- permitir apelación/revisión de calificación sin consumir el único intento.

Por tanto, el límite general de un intento puede dejar a un estudiante sin vía formal de recuperación cuando existe un incidente justificado, si no se establece un procedimiento académico separado y técnicamente controlado.

## 3. Decisión institucional necesaria

Antes de usar el examen para bloquear un nivel/certificado, aprobar:
1. Causales objetivas de reintento (fallo de plataforma, caída de conexión documentada, emergencia, ajuste razonable, anulación por incidencia).
2. Autoridad que aprueba/ejecuta el override y separación frente al docente que calificó otras destrezas.
3. Plazo y máximo de intentos extraordinarios, forma equivalente y tratamiento de preguntas expuestas.
4. Registro obligatorio de ticket/incidente, evidencia mínima, versión del examen, fechas, identidad del autorizador y resultado.
5. Reglas para apelación académica por error de calificación, sin confundirla con reintento.
6. Procedimiento de cierre y retención de evidencia.
7. Mensaje al alumno antes del examen: límite general, reglas de contingencia y cómo reportar un fallo.

No se recomienda aumentar intentos globales de producción sin estudiar el riesgo de exposición de la forma fija de 15 preguntas.

## 4. Prueba añadida

E2E-46 valida el límite general de un intento y el flujo de reintento excepcional por override con roles ficticios, motivos documentados y evidencia de auditoría. Estado: Not run.

## 5. Estado

- Un intento en el examen objetivo: confirmado en el código.
- Feedback diferido/clave oculta: confirmado en el código.
- Política institucional de recuperación/reintento: no aportada/ratificada.
- Rol autorizado para el override y trazabilidad de la excepción: no verificado.
- No se modificaron intentos, preguntas, overrides ni calificaciones de producción.
