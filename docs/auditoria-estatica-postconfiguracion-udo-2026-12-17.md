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

## 4. Corrección técnica recomendada

Añadir una función de auditoría de estado final que se ejecute **después** de `umi_english_apply_quality_gates()`, o al final de esa función, y que falle de forma explícita si un valor esperado no coincide. No debe basarse en los resultados de los constructores ejecutados previamente.

La auditoría posterior debe consultar nuevamente desde la base de datos, para A1, A2, B1, B2, C1 y C2:

1. **Seis cuestionarios de unidad:** 12 preguntas cada uno, nota mínima 70/100 y finalización automática dependiente de la calificación aprobatoria.
2. **Seis Writing de unidad:** rúbrica activa, escala 0–16, nota mínima 11,2 y `completionsubmit = 0`; el envío no debe equivaler a aprobación.
3. **Examen de logro:** 15 preguntas, duración prevista del nivel, una sola oportunidad, nota mínima 75/100 y finalización basada en la nota.
4. **Writing final:** entrega de texto habilitada, rúbrica activa, escala 0–16 y nota mínima 11,2.
5. **Speaking final:** sin envío de archivo/texto como sustituto de la observación oral; rúbrica activa y calificación docente mínima de 11,2/16. La retroalimentación debe poder registrar identidad del evaluador, fecha, duración y evidencia observada.
6. **Autorización académica:** actividad separada del estudiante, disponible solo tras completar los requisitos y con control de rol/permisos para que solo el revisor autorizado pueda aprobarla.
7. **Finalización del curso:** agregación `ALL` y criterios de actividad correspondientes a todas las evidencias exigidas.
8. **Certificado:** actividad Custom Certificate presente, disponibilidad lógica que incluya todos los prerrequisitos y autorización académica, elementos de plantilla completos y verificación por código/QR. Debe mantenerse la declaración de que es una constancia institucional de finalización, no un título oficial ni una certificación externa MCER/IELTS/TOEFL.

El registro de arranque debe separar claramente dos resultados:
- `builder_integrity`: estructura creada por cada constructor;
- `post_gate_final_state`: valores leídos y confirmados después de aplicar todos los gates.

Solo el segundo debe considerarse evidencia de que la configuración final técnica está lista para pasar a las pruebas funcionales.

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
