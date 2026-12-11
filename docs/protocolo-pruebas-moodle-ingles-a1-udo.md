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
Cuestionarios de unidad: 6 × 12 preguntas, umbral configurado 70%.  
Prueba integradora: 20 preguntas de opción múltiple, umbral configurado 75%.  
La configuración de finalización global requiere las siete actividades calificadas aprobadas, usando agregación ALL. Esta finalización es un registro de progreso del piloto y no implica que Listening, Writing y Speaking hayan sido evaluados de forma completa.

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
1. Comenzar con un estudiante de prueba sin intentos.
2. Aprobar cinco de los seis cuestionarios de unidad.
3. Confirmar que el curso NO aparece globalmente completado.
4. Aprobar el sexto cuestionario.
5. Confirmar que la prueba integradora sigue siendo requisito.
6. Aprobar la prueba integradora.
7. Confirmar que el curso aparece completado.
8. Repetir con un estudiante distinto para comprobar que los datos no se comparten entre usuarios.

**Aprobado cuando:** el curso solo se completa tras aprobar las siete actividades; no hay finalización por abrir páginas o por rol de administrador.

### TC-07 — Calificaciones y trazabilidad
1. Revisar el informe de calificaciones del estudiante.
2. Confirmar las seis notas de unidad y la nota integradora.
3. Verificar intentos, fechas, usuario, actividad y calificación final.
4. Confirmar que las notas no se pueden modificar por el estudiante.
5. Revisar exportación a CSV en rol autorizado y comprobar minimización de datos.

**Aprobado cuando:** las notas son consistentes con los intentos y la exportación respeta permisos y privacidad.

### TC-08 — Writing y Speaking
**Estado inicial:** no ejecutable aún; no hay tareas abiertas calificadas completas en producción.
Cuando se implementen:
1. Entregar una tarea Writing en rol estudiante.
2. Calificarla con rúbrica en rol docente.
3. Comprobar retroalimentación, fecha, evaluador y nota.
4. Subir/grabar evidencia Speaking y comprobar acceso restringido al archivo.
5. Calificar con rúbrica, registrar duración/identidad y hacer moderación de una muestra.
6. Intentar acceder a la clave docente desde el rol estudiante.

**Aprobado cuando:** hay evidencia auténtica, rúbrica y trazabilidad; no basta un guion de conversación ni una respuesta modelo.

### TC-09 — Listening
**Estado inicial:** no ejecutable aún; audios reproducibles validados pendientes.
Cuando se publiquen:
1. Probar reproducción en escritorio, Android e iOS.
2. Verificar volumen, duración, velocidad, repetición y estabilidad de URL.
3. Verificar transcripción, derechos, checksum y versión.
4. Comprobar que preguntas se responden escuchando el audio y no leyendo una copia visible.
5. Confirmar que la clave docente no se expone antes de la entrega.

### TC-10 — Accesibilidad
- Navegación solo con teclado.
- Orden lógico de foco y nombres accesibles.
- Contraste y zoom.
- Lector de pantalla para formularios, tablas y controles.
- Subtítulos/transcripciones y alternativas aprobadas.
- Compatibilidad con pantallas pequeñas y conexiones de baja velocidad.

Registrar cada barrera y la corrección aplicada.

### TC-11 — Respaldo y restauración
1. Generar copia de seguridad del curso sin datos innecesarios.
2. Restaurar a un entorno aislado.
3. Comprobar páginas, preguntas, categorías, restricciones, intentos de prueba ficticios y archivos.
4. Documentar versión de Moodle, fecha, resultado y checksum.

**Aprobado cuando:** la restauración está probada y se documenta la integridad. Una copia creada sin restauración comprobada no se considera prueba completa.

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


## 8. Estado de implementación registrado — 11 de diciembre de 2026

La última ejecución de configuración en Railway registró:
- seis evaluaciones de unidad disponibles, con 12 preguntas y 70% de nota mínima cada una;
- prueba integradora disponible, con 20 preguntas y 75% de nota mínima;
- siete criterios de finalización global creados (seis evaluaciones de unidad y evaluación integradora);
- agregación global configurada como ALL;
- despliegue Moodle con estado SUCCESS y healthcheck HTTP correcto.

**Esto confirma configuración y arranque, pero no ejecución de los casos TC-01 a TC-11.** En particular, todavía no se ha aportado una sesión probada con usuario estudiante ordinario que demuestre que el curso no termina con seis de siete actividades y sí termina cuando se aprueban las siete. Ese caso sigue en estado Not run.

La cuenta admin matriculada conserva privilegios de administración; no sustituye al usuario de prueba estudiante. No usar el estado de finalización global como certificado ni como prueba de dominio MCER.
