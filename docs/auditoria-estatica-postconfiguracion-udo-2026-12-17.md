# Auditoría estática de configuración final — Universidad del Oriente

**Fecha:** 17 de diciembre de 2026  
**Rama:** `qa/acceptance-closeout-2026-12-17`  
**Base de producción revisada:** `95adba103ac3472f0f61ab65f1ef453712ff624e`  
**Alcance:** lectura estática del código fuente; no ejecuta pruebas Moodle ni modifica producción.

## 1. Resultado ejecutivo

La revisión identifica una brecha verificable entre las comprobaciones de integridad que se ejecutan al construir los cursos y la configuración que queda aplicada al terminar el arranque. Los conteos internos del tipo `passed/total` de cada nivel se emiten antes de que se apliquen las reglas académicas finales de calificación y certificación. Por ello, dichos conteos sirven como evidencia de que el constructor creó una estructura inicial, pero **no son una auditoría del estado efectivo posterior a los gates**.

No se concluye que los parámetros finales sean incorrectos. De hecho, las modificaciones posteriores parecen intencionales: que Writing no se complete solo por enviar el texto, y que el examen objetivo final use una sola oportunidad y un umbral de aprobación. El problema es que el sistema no deja una comprobación final equivalente que demuestre que esos valores quedaron guardados.

**Clasificación:** hallazgo técnico de verificación, prioridad alta antes de utilizar los conteos de integridad como evidencia de liberación o de activar certificación real.

## 2. Evidencia de secuencia

En `udo-configure.php`, la secuencia efectiva es:

1. Carga `udo-english-a1.php`.
2. Carga y ejecuta `udo-english-certificates.php` mediante `umi_english_build_completion_certificates()`.
3. Carga y ejecuta `udo-english-certification-quality.php` mediante `umi_english_apply_quality_gates()`.

El archivo `udo-english-a1.php` construye también A2, B1, B2, C1 y C2. Cada constructor ejecuta sus propias comprobaciones y escribe su conteo de integridad antes de que el control vuelva a `udo-configure.php` y se ejecute `umi_english_apply_quality_gates()`.

Referencias de código revisadas:
- `udo-configure.php`, líneas 136–145: orden constructor → certificados → quality gates.
- `udo-english-a1.php`, líneas 730–781: carga sucesiva de los constructores A2–C2.
- `udo-english-certification-quality.php`, líneas 350–426: aplicación posterior de los gates y configuración final.

## 3. Diferencias concretas entre comprobaciones iniciales y gates posteriores

### 3.1 Actividades Writing de las unidades

Los constructores de A2, B1, B2, C1 y C2 comprueban que cada tarea Writing tiene `completionsubmit = 1`. Ejemplos:
- `udo-english-a2.php`, línea 715.
- `udo-english-b1.php`, línea 551.
- `udo-english-b2.php`, línea 650.
- `udo-english-c1.php`, línea 615.
- `udo-english-c2.php`, línea 608.

Posteriormente, `umi_english_quality_writing()` cambia ese campo a `0` para cada unidad de los seis niveles (`udo-english-certification-quality.php`, líneas 114–140). Esto parece alineado con la regla institucional prevista: enviar un texto no debe completar la tarea; se exige una calificación docente aprobatoria.

**Implicación:** los constructores validan una condición que después se reemplaza deliberadamente. El conteo inicial no prueba que el estado final de Writing sea el que se exige para certificar.

### 3.2 Examen objetivo de logro

Los constructores A2–C2 comprueban que el cuestionario final permite intentos ilimitados (`attempts = 0`) y que su finalización no depende de una nota aprobatoria. Referencias:
- `udo-english-a2.php`, líneas 741–748.
- `udo-english-b1.php`, líneas 573–575.
- `udo-english-b2.php`, líneas 672–674.
- `udo-english-c1.php`, líneas 637–639.
- `udo-english-c2.php`, líneas 628–632.

Después, `umi_english_quality_capstone_quiz()` cambia el examen a una sola oportunidad (`attempts = 1`) y establece la finalización por nota mínima del 75/100 (`udo-english-certification-quality.php`, líneas 148–184). El registro final del propio gate declara esa política: una oportunidad y umbral objetivo del 75%.

**Implicación:** las comprobaciones iniciales y los gates describen políticas distintas. La política definitiva parece ser la de una oportunidad y aprobación por nota, pero falta una aserción posterior que vuelva a leer y confirme esos valores en Moodle.

### 3.3 Qué sí vuelve a comprobar el gate

`umi_english_quality_set_grade_completion()` vuelve a consultar la calificación máxima, la nota mínima y los campos de finalización del módulo después de actualizarlos (`udo-english-certification-quality.php`, líneas 24–70). También se comprueba que existan rúbricas activas y que el campo de autorización académica esté oculto y excluido de la ponderación del estudiante.

Sin embargo, en el código revisado no encontré una comprobación posterior equivalente de:
- `assign.completionsubmit = 0` para las seis tareas Writing de cada nivel;
- `quiz.attempts = 1` en cada examen de logro;
- los parámetros de revisión/retroalimentación del cuestionario después de guardarlos;
- la lectura posterior de la agregación de finalización `ALL`;
- la coincidencia final entre la disponibilidad de cada certificado y todos sus prerrequisitos efectivos.

## 4. Corrección de verificación añadida en QA

Se añadió `umi_english_quality_audit_post_gate_final_state()` en `udo-english-certification-quality.php` y se invoca al final de `umi_english_apply_quality_gates()`, después de aplicar las reglas de evaluación, finalización, agregación y corrección B2.

La nueva rutina vuelve a consultar los registros persistidos y verifica para A1–C2:

1. Seis cuestionarios de unidad por nivel: 12 preguntas, nota mínima 70/100, intentos ilimitados y finalización condicionada a la nota aprobatoria.
2. Seis tareas Writing por nivel: escala 0–16, nota mínima 11,2, rúbrica analítica activa y envío por sí solo no marca finalización.
3. Cuestionario de logro: 15 preguntas, umbral 75/100, una sola oportunidad y finalización basada en nota.
4. Writing y Speaking finales: umbral 11,2/16, rúbrica activa y configuración de envío acorde con la destreza evaluada.
5. Control de aprobación final: nota 100/100, sin entrega del estudiante, oculto en el libro de calificaciones, ponderación cero y criterio de finalización.
6. Agregación general del curso y agregación de actividades en modo `ALL`.
7. Certificado Custom Certificate: emisión automática, verificación por código y disponibilidad condicionada a todas las actividades requeridas y al control de aprobación.

La rutina emite un conteo propio `post-gate final-state audit`; si encuentra desviaciones registra cada fallo y lanza una excepción para impedir que se dé por correcta la configuración.

### Corrección adicional: opciones de revisión del examen final

La inspección de la API y el esquema de Moodle 5.2 confirmó que las opciones de revisión del cuestionario se almacenan como máscaras de bits en los campos `reviewattempt`, `reviewcorrectness`, `reviewmaxmarks`, `reviewmarks`, `reviewspecificfeedback`, `reviewgeneralfeedback`, `reviewrightanswer` y `reviewoverallfeedback`. El código anterior intentaba escribir propiedades independientes (`attemptduring`, `attemptimmediately`, etc.) que no son los campos persistidos de Moodle; por ello no garantizaba el cierre de la retroalimentación.

En la rama QA se corrigió a la representación de Moodle: `reviewattempt` conserva únicamente el bit `DURING` para mostrar al estudiante sus propias respuestas mientras realiza el examen; los campos de corrección, nota, respuesta correcta y retroalimentación quedan en cero durante la revisión posterior. El gate ahora vuelve a leer y comprobar esos campos, además de exigir `deferredfeedback`. Esto protege la clave y la retroalimentación posterior al intento, sin ocultar lo que el estudiante está contestando durante el examen.

También se añadió una comprobación de disponibilidad exacta de la actividad de aprobación académica: debe depender de toda la evidencia del estudiante y solo después habilitar el sign-off. La disponibilidad del certificado se comprueba contra esa misma lista más el propio sign-off. El control es lógico y técnico; no sustituye la restricción de permisos del Revisor académico, que sigue bloqueada y pendiente de pruebas. La auditoría también exige que la actividad del certificado esté visible y que la primera página del PDF conserve el emisor UDO, título, nombre del estudiante, nivel, fecha, código de verificación, QR y texto de alcance institucional.

**Validación:** las constantes y campos se contrastaron con el código y documentación de Moodle 5.2. La rutina PHP todavía no se ha ejecutado en una instancia Moodle de staging; no declarar el gate aprobado hasta esa ejecución.

**Límite:** esto verifica parámetros técnicos y relaciones registradas en la base. No verifica quién tiene permiso para otorgar la aprobación académica, no sustituye pruebas funcionales ni valida contenidos o decisiones académicas. El hallazgo de autorización del Revisor continúa abierto.

**Estado:** el código y el informe están en la rama de QA; no se ha ejecutado contra la base de producción. No presentar el nuevo conteo como aprobado hasta que se ejecute y supere en un entorno de prueba controlado.

## 5. Otras condiciones que continúan abiertas

- Los seis cursos tienen `visible = 1`. Que el autorregistro público esté deshabilitado y el acceso invitado oculto no demuestra por sí solo qué puede ver una persona anónima ni qué puede hacer un estudiante matriculado. Se mantiene QA-04 como bloqueante hasta probar ambos perfiles.
- Las cuentas administrativas inscritas como estudiantes son útiles para una vista previa, pero no sustituyen pruebas con cuentas independientes de estudiante, docente y revisor.
- La emisión automática está configurada en el plugin Custom Certificate, pero no se ha probado el bloqueo y la emisión de extremo a extremo con datos sintéticos en un entorno aislado.
- La restauración de una copia desde el bucket tampoco se ha probado en un entorno aislado.
- La revisión de código no valida la calidad lingüística, el alineamiento MCER, el licenciamiento de paquetes, la autorización legal ni la competencia de los evaluadores.

## 6. Qué no se hizo

- No se modificó `main`.
- No se publicó un despliegue en Railway.
- No se modificó la base de datos, archivos ni cursos de producción.
- No se cambió la visibilidad de los cursos ni la configuración de certificados.
- No se compraron servicios ni se activaron planes o recursos de pago.
- No se ejecutó código dentro del Moodle activo; por tanto, las diferencias descritas son hallazgos estáticos y la comprobación efectiva en la instancia sigue pendiente.

## 7. Decisión de QA

**Mantener la liberación bloqueada.** La secuencia de construcción y los parámetros de certificación están identificados, pero falta evidencia automatizada posterior a los gates y pruebas funcionales con cuentas y datos sintéticos en un entorno separado. No utilizar los conteos iniciales `passed/total` como prueba suficiente de aceptación final.
