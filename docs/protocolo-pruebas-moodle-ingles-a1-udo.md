# Protocolo de pruebas de aceptación Moodle — Inglés UDO A1

**Versión:** 1.0 · **Fecha:** 11 de diciembre de 2026  
**Estado:** plan de pruebas. Los casos no están marcados como superados hasta ejecutarlos y conservar evidencia.

## 1. Propósito

Comprobar el curso piloto A1 en Moodle con roles reales de estudiante y docente, sin utilizar la cuenta de administrador como única evidencia. Estas pruebas validan funcionamiento de Moodle y seguimiento del aprendizaje; no otorgan reconocimiento legal ni acreditan competencia MCER.

## 2. Alcance técnico actual

Curso Moodle: Inglés A1 — Nivel inicial (piloto)  
Shortname: UDO-ENG-A1  
ID observado: 3  
Secciones: guía, seis unidades y cierre.

Configuración observada en el despliegue del 12 de diciembre de 2026:
- Seis cuestionarios formativos de unidad, 12 preguntas cada uno y nota mínima configurada de 70%; los intentos de práctica son ilimitados.
- Un cuestionario de repaso formativo de 20 preguntas.
- Una evaluación objetiva de logro de 15 preguntas, con umbral técnico de 75%, un intento y retroalimentación diferida.
- Seis entregas de Writing por unidad y una tarea final de Writing; requieren calificación humana con rúbrica.
- Seis páginas Speaking de auto-práctica; no reciben grabaciones. La evaluación oral final requiere observación en vivo y valoración docente.
- Audios sintéticos para práctica auditiva; no están validados como instrumento estandarizado de Listening.
- Las reglas técnicas de finalización emplean agregación ALL y requieren los componentes de evaluación con nota y la aprobación académica manual. El cuestionario de repaso de 20 preguntas es formativo y no sustituye la evaluación objetiva de logro.
- La actividad Custom Certificate tiene requisitos previos y visto bueno académico manual. Su uso, en este estado, solo puede ser interno y no acredita oficialmente el nivel MCER.

Las notas de 70%, 75% y 11,2/16 son umbrales técnicos provisionales de la fuente curricular; no deben presentarse como política académica aprobada mientras no exista acta institucional.

## 3. Roles de prueba

| Rol | Uso | Evidencia esperada |
|---|---|---|
| Administrador | Configuración y diagnóstico | Puede gestionar; no se usa como sustituto de estudiante |
| Estudiante ordinario | Recorrido completo del curso | Solo ve sus cursos, tareas, notas y progreso |
| Docente | Calificación de entregas abiertas cuando estén implementadas | Accede a tareas de sus cursos, no a variables/credenciales |
| Revisor de evaluación | Revisión de rúbricas y bancos | Acceso restringido a claves y evidencia según delegación |

Los usuarios de prueba deben utilizar datos ficticios, contraseña temporal controlada y acceso limitado. No usar datos personales reales.

## 4. Casos de prueba

### TC-01 — Inicio de sesión y matrícula
1. Iniciar sesión con un usuario de estudiante ordinario.
2. Verificar que el curso aparece en Área personal cuando está matriculado.
3. Verificar que el estudiante no puede administrar categorías, cursos o usuarios.
4. Verificar que una cuenta no matriculada no puede abrir el contenido privado del curso.

**Aprobado cuando:** acceso y permisos coinciden con la matriz de roles y no hay acceso anónimo no autorizado.

### TC-02 — Orden de contenidos
1. Abrir la guía del curso.
2. Verificar acceso a Unidad 1.
3. Sin aprobar Evaluación 1, intentar abrir Unidad 2.
4. Aprobar Evaluación 1 y volver a probar.
5. Repetir la secuencia hasta Unidad 6.

**Aprobado cuando:** la unidad siguiente solo se habilita después de aprobar el cuestionario precedente; la condición no se satisface solo por abrir la página.

### TC-03 — Umbral de unidad
Para cada cuestionario:
1. Simular un resultado inferior al 70%.
2. Confirmar que el intento no marca la actividad como aprobada.
3. Simular o ejecutar resultado de 70% exacto.
4. Confirmar que la actividad pasa a estado de completada/aprobada.
5. Comprobar que el banco no muestra datos de respuestas correctas antes de entregar el intento.

**Aprobado cuando:** el umbral configurado se aplica sin redondeos sorpresivos ni errores de agregación. Documentar el comportamiento con puntuaciones enteras y decimales.

### TC-04 — Intentos y retroalimentación
1. Verificar el límite de intentos configurado.
2. Verificar en qué momento se muestran nota, respuesta correcta y retroalimentación.
3. Confirmar que el cuestionario está identificado como práctica formativa mientras siga con intentos ilimitados y feedback inmediato.
4. Verificar que las decisiones sobre intentos y revisión de prueba final están aprobadas antes de cualquier evaluación de alto impacto.

**Aprobado cuando:** la experiencia corresponde a la política académica vigente. Si aún no hay política aprobada, registrar como pendiente, no como conforme.

### TC-05 — Prueba integradora
1. Confirmar que la prueba está bloqueada hasta aprobar las seis evaluaciones de unidad.
2. Confirmar que el 74% no completa la actividad.
3. Confirmar que el 75% sí completa la actividad.
4. Verificar su nota, retroalimentación y registro en calificaciones.

**Aprobado cuando:** el umbral de 75% se aplica correctamente y la evaluación permanece descrita como formativa, no certificadora.

### TC-06 — Finalización global del curso
1. Utilizar un estudiante ficticio sin intentos previos.
2. Completar todos los componentes salvo uno de los requisitos calificados obligatorios.
3. Confirmar que el curso NO aparece globalmente completado.
4. Completar y aprobar el requisito que faltaba.
5. Confirmar que la agregación ALL solo permite completar el curso cuando se cumplen todos los criterios configurados, incluida la aprobación académica manual que corresponda.
6. Repetir con una segunda cuenta ficticia para comprobar que las notas y el progreso no se comparten.

**Aprobado cuando:** una sola actividad obligatoria pendiente impide la finalización y el curso no se completa por abrir páginas, por entregar sin aprobar o por usar una cuenta administradora.

### TC-07 — Calificaciones y trazabilidad
1. Revisar el informe de calificaciones del estudiante.
2. Confirmar las seis notas de unidad y la nota integradora.
3. Verificar intentos, fechas, usuario, actividad y calificación final.
4. Confirmar que las notas no se pueden modificar por el estudiante.
5. Revisar exportación a CSV en rol autorizado y comprobar minimización de datos.

**Aprobado cuando:** las notas son consistentes con los intentos y la exportación respeta permisos y privacidad.

### TC-08 — Writing y Speaking
1. Entregar una tarea Writing de unidad como estudiante ficticio.
2. Abrirla y calificarla como docente independiente usando la rúbrica activa.
3. Comprobar que la nota, retroalimentación, evaluador y fecha quedan registrados; verificar el umbral configurado de 11,2/16.
4. Confirmar que la página Speaking de práctica es de auto-práctica y no permite cargar una grabación en este piloto.
5. Para la evaluación oral final, programar una observación en vivo con identidad del estudiante y del evaluador, rúbrica, criterios publicados y calificación en Moodle.
6. Intentar acceder como estudiante a claves, rúbricas de uso interno o datos de otros estudiantes.

**Aprobado cuando:** Writing tiene evaluación y retroalimentación trazables; Speaking final tiene evidencia real de observación y valoración docente. Una página visitada o una grabación privada no cuenta como evaluación oral completada.

### TC-09 — Listening
**Estado actual:** existen audios sintéticos de práctica asociados a las unidades; su presencia no demuestra calidad, diversidad de acentos ni validez de medición.

1. Probar reproducción en escritorio y en dispositivos móviles.
2. Verificar volumen, duración, velocidad, repetición, estabilidad de URL y controles de teclado.
3. Revisar guion, voz/acento, versión, derechos y transcripción accesible de cada audio.
4. Confirmar que los reactivos que dicen medir Listening dependen del audio y no de una transcripción visible durante el intento.
5. Verificar que la clave docente no se expone antes de entregar.

**Aprobado cuando:** cada audio funciona y tiene derechos, versión, transcripción y revisión académica documentados. La validación de calidad no debe confundirse con validación psicométrica del examen.

### TC-10 — Accesibilidad
- Navegación solo con teclado.
- Orden lógico de foco y nombres accesibles.
- Contraste y zoom.
- Lector de pantalla para formularios, tablas y controles.
- Subtítulos/transcripciones y alternativas aprobadas.
- Compatibilidad con pantallas pequeñas y conexiones de baja velocidad.

Registrar cada barrera y la corrección aplicada.

### TC-11 — Respaldo y restauración
1. Confirmar si el respaldo nocturno al bucket S3 está realmente configurado: el nombre de la variable S3_BUCKET existe, pero el valor está oculto en la conexión de solo lectura.
2. Conservar evidencia de un archivo de respaldo generado y su fecha, tamaño e integridad.
3. Realizar la restauración únicamente en un entorno aislado; nunca sobre producción para una prueba.
4. Comprobar cursos, cuestionarios, categorías, restricciones, intentos ficticios, archivos y calificaciones restauradas.
5. Documentar versión Moodle, fecha, responsable, resultado y checksum.

**Estado actual:** el bucket Backups existe; la lista de copias nativas de volúmenes de Railway está vacía y no hay programación nativa registrada. El repositorio incluye una rutina de respaldo nocturno hacia S3, pero todavía no se ha podido confirmar la existencia de objetos de respaldo ni una restauración real. No marcar como aprobado hasta conservar esas evidencias.

## 5. Hoja de evidencia por caso

| Campo | Registro |
|---|---|
| ID de caso | |
| Versión Moodle / commit | |
| Entorno y fecha | |
| Rol/usuario ficticio | |
| Precondiciones | |
| Pasos ejecutados | |
| Resultado esperado | |
| Resultado observado | |
| Estado: Pass / Fail / Not run | |
| Captura, log o exportación | |
| Responsable y revisor | |
| Acción correctiva / fecha | |

## 6. Puerta de aprobación

El curso A1 no se podrá considerar «certificable» por superar estos casos técnicos. Para esa decisión también se necesitan contenidos y evaluaciones de cuatro habilidades aprobados, personal autorizado, registro legal del programa y los demás requisitos institucionales aplicables.

## 7. Base técnica consultada

La estructura usa los mecanismos de finalización de Moodle 5.2: finalización automática por nota, criterios de actividad y agregación ALL. La implementación debe probarse en una cuenta estudiante normal y conservar evidencia de aceptación. Los intentos y la retroalimentación actuales mantienen el curso en uso formativo.


## 8. Estado de implementación registrado — 12 de diciembre de 2026

La producción actual tiene el curso A1 (ID 3) en el despliegue activo 6d818597-506b-4049-836d-cbb225f72e81, commit 2143dd717b97f8b27a9efb0547eda691b498f944, con estado Railway SUCCESS. El último arranque registra los seis cuestionarios de unidad (12 preguntas cada uno), la prueba de repaso formativo de 20 preguntas, la evaluación objetiva A1 de 15 preguntas, las tareas Writing y Speaking finales y los controles técnicos de calificación y finalización.

El constructor registró 25/25 comprobaciones de integridad para la evaluación A1 de cuatro destrezas. Este resultado es una comprobación estructural, no ejecución de casos de aceptación ni validación externa del instrumento.

**Los casos TC-01 a TC-11 permanecen Not run hasta que se ejecuten con cuentas ficticias e independientes de estudiante y docente y se guarde evidencia reproducible.** Los logs de Railway no demuestran por sí solos que un estudiante ordinario pueda recorrer todas las unidades, aprobar los umbrales, entregar Writing, completar una observación oral, finalizar el curso ni obtener una constancia de forma correcta.

La cuenta admin matriculada conserva privilegios de administración; no sustituye al usuario de prueba estudiante ni al docente independiente. La prueba de restauración también permanece Not run: un bucket creado o una rutina de backup en el repositorio no equivalen a una copia verificada ni a una restauración probada.

