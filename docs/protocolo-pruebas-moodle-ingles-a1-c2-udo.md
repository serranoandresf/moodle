# Protocolo de aceptación end-to-end — Inglés UDO A1–C2

**Versión:** 1.0 · **Corte de configuración:** 12 de diciembre de 2026  
**Estado:** plan preparado; todos los casos end-to-end permanecen **Not run** hasta conservar evidencia de ejecución con cuentas ficticias y roles independientes.  
**Propósito:** comprobar la experiencia real de estudiante y docente, los controles académicos, las actividades abiertas y los certificados internos de los seis pilotos de Moodle. Este protocolo no acredita un nivel MCER, no reemplaza la validación psicométrica y no autoriza una oferta académica.

## 1. Alcance técnico observado

| Nivel | ID Moodle | Nombre corto | Unidades | Integridad de constructor |
|---|---:|---|---|---:|
| A1 | 3 | UDO-ENG-A1 | 1–6 | 25/25 |
| A2 | 4 | UDO-ENG-A2 | 7–12 | 91/91 |
| B1 | 5 | UDO-ENG-B1 | 13–18 | 91/91 |
| B2 | 6 | UDO-ENG-B2 | 19–24 | 93/93 |
| C1 | 7 | UDO-ENG-C1 | 25–30 | 92/92 |
| C2 | 8 | UDO-ENG-C2 | 31–36 | 92/92 |

Los constructores registran seis cuestionarios formativos de 12 preguntas por nivel, actividades Writing y Speaking, audios sintéticos y una evaluación objetiva final de 15 preguntas. A1 cuenta además con una prueba formativa de repaso de 20 preguntas. Cada nivel tiene tareas abiertas finales de Writing y Speaking; Writing requiere valoración humana y Speaking final requiere observación oral en vivo. Las páginas Speaking de práctica no reciben grabaciones.

Los controles técnicos actuales usan 70% para cuestionarios de unidad, 75% para la prueba objetiva de logro y 11,2/16 en tareas abiertas. Estos umbrales son provisionales y requieren aprobación formal. La finalización técnica usa agregación ALL. En la prueba final se configuró un intento y retroalimentación diferida. No se debe declarar ningún caso aprobado solo por el resultado del constructor.

## 2. Preparación segura de las cuentas

Crear usuarios exclusivamente ficticios y de privilegio mínimo:
- Estudiante A: matriculado en un curso piloto; sin rol global ni capacidad administrativa.
- Estudiante B: matriculado por separado para comprobar que el progreso y las notas no se mezclan.
- Docente: rol de profesor únicamente en el curso de prueba que le corresponda; sin acceso a variables ni credenciales de infraestructura.
- Revisor académico: permiso específico para revisar y registrar la aprobación manual; no debe ser una cuenta compartida.
- Administrador: se reserva para diagnóstico y configuración; nunca es evidencia de una experiencia ordinaria de estudiante.

No utilizar nombres, documentos, correos, entregas, voces ni datos de personas reales. Las contraseñas de prueba deben ser temporales y mantenerse fuera del repositorio y de los informes.

## 3. Casos de aceptación

| ID | Prueba | Criterio de aprobación | Estado inicial |
|---|---|---|---|
| E2E-01 | Acceso, primera visita y matrícula manual | Navegador anónimo presenta una instrucción de acceso comprensible; estudiante matriculado ve el curso; cuenta no matriculada no accede; invitados/autoregistro permanecen según política aprobada | Not run |
| E2E-02 | Mínimo privilegio | Estudiante no administra cursos, usuarios, categorías, bancos ni calificaciones ajenas | Not run |
| E2E-03 | Progresión por unidades | Cada unidad siguiente se habilita solo cuando se cumple el requisito anterior; abrir una página no basta | Not run |
| E2E-04 | Cuestionarios de unidad | 69% no aprueba; 70% sí completa según regla técnica; práctica respeta intentos ilimitados y feedback configurado | Not run |
| E2E-05 | Prueba objetiva final | 74% no alcanza el umbral; 75% sí; se respeta el intento único y la retroalimentación diferida | Not run |
| E2E-06 | Repaso formativo A1 | Los 20 ítems se identifican como repaso formativo y no se confunden con la evaluación objetiva de logro A1 de 15 ítems | Not run |
| E2E-07 | Writing de unidad | Estudiante entrega; docente independiente usa rúbrica; nota, comentario, fecha y evaluador quedan trazados; se prueba el umbral 11,2/16 | Not run |
| E2E-08 | Speaking de práctica | La página solo guía auto-práctica y no aparenta recibir/grabar entregas de voz | Not run |
| E2E-09 | Speaking final | Se agenda observación oral en vivo; se verifica identidad, consigna, rúbrica, evaluador y registro de calificación | Not run |
| E2E-10 | Agregación ALL | Una actividad obligatoria pendiente impide la finalización; entregar sin aprobar no cuenta como aprobación | Not run |
| E2E-11 | Aprobación académica | La marca manual oculta solo puede registrarla el revisor autorizado y no la puede conceder el estudiante | Not run |
| E2E-12 | Certificado interno | No se habilita antes de todos los requisitos y visto bueno; emisor, denominación, alcance, plantilla y leyenda coinciden con los actos/aprobaciones vigentes y no sugieren reconocimiento no acreditado | Not run |
| E2E-13 | Verificación pública y privacidad | Probar como anónimo código válido/inválido/revocado y QR; registrar todos los campos visibles y enlaces. La política aprobada debe minimizar la exposición de nombre completo, curso, fecha y perfil; no exponer listados, notas, entregas ni datos de terceros | Not run |
| E2E-14 | Accesibilidad y móvil | Teclado, foco, lector de pantalla, zoom 200%, formularios, audios y pantallas pequeñas se prueban y documentan | Not run |
| E2E-15 | Respaldo y restauración | Copia comprobable y restauración en entorno aislado, nunca sobre producción; se verifica integridad de cursos y archivos | Not run |

### 3.1 Variantes por nivel

Ejecutar E2E-01 a E2E-15 para cada uno de los cursos A1, A2, B1, B2, C1 y C2. No extrapolar el resultado de A1 a los otros niveles.

- A1: probar además el repaso de 20 preguntas y la evaluación objetiva de logro de 15 preguntas.
- A2–C2: comprobar por separado el examen objetivo final de 15 preguntas, la tarea final de Writing y la observación final de Speaking.
- B2: mantener documentada la corrección de B2.4 Q11 y comprobar ese reactivo en el contexto real del cuestionario.
- C1: revisar las ponderaciones del material fuente; no aplicar al libro de calificaciones las sumas 120/120/110 sin una decisión académica documentada.
- Todos los niveles: los audios sintéticos son recursos de práctica; no son prueba validada de Listening ni demuestran diversidad de acentos.

## 4. Umbrales y resultados de prueba

Los umbrales de origen configurados en Moodle (70%, 75% y 11,2/16) son parámetros provisionales. Para cada curso, registrar al menos:
1. Un intento deliberadamente por debajo del umbral.
2. Un intento en el umbral exacto.
3. Un intento por encima del umbral.
4. El resultado de finalización de actividad y de curso.
5. La vista de notas del estudiante y del docente.
6. Evidencia de que las respuestas correctas y los datos de evaluación no se exponen antes del momento autorizado.

Registrar resultados sin manipular notas de usuarios existentes. Usar cursos/usuarios ficticios o un entorno de pruebas aprobado.

## 5. Respaldo y recuperación

La presencia del bucket Backups y la existencia de scripts de respaldo en el repositorio no constituyen evidencia de una copia completa. Antes de aprobar E2E-15:
- confirmar que S3_BUCKET está configurado sin revelar secretos;
- localizar una copia real con fecha, tamaño y checksum;
- restaurarla en un entorno aislado;
- comprobar base de datos, moodledata, cursos, bancos, restricciones, archivos y registros ficticios;
- documentar quién ejecutó y verificó la restauración.

La lista de respaldos nativos de volúmenes de Railway estaba vacía al corte de esta revisión. No ejecutar una restauración sobre producción.

## 6. Hoja de evidencia por caso

| Campo | Registro |
|---|---|
| ID de prueba y nivel | |
| Curso Moodle / ID | |
| Versión Moodle / commit / deployment | |
| Entorno y fecha/hora | |
| Usuario ficticio y rol | |
| Precondiciones y datos de prueba | |
| Pasos ejecutados | |
| Resultado esperado | |
| Resultado observado | |
| Estado: Pass / Fail / Not run | |
| Captura, log o exportación | |
| Responsable y revisor | |
| Incidencia / acción correctiva / fecha | |

### E2E-16 — Correspondencia paquete fuente ↔ curso Moodle

1. Identificar el paquete fuente autorizado de cada unidad y verificar su SHA-256 contra el manifiesto.
2. Cotejar la guía de estudiante, la guía docente, el banco de práctica, el banco final, CSV de actividades, clave/rúbrica, README y medios.
3. Comparar cada reactivo fuente con el banco Moodle por ID, enunciado, alternativas, respuesta, retroalimentación y categoría.
4. Confirmar que el curso Moodle no contiene preguntas duplicadas ni pierde intentos, notas o finalizaciones.
5. Verificar que guías docentes, claves y rúbricas restringidas no sean visibles a estudiantes.
6. Comprobar audio reproducible, transcripción, accesibilidad y licencia; no marcar Listening como evaluado solo por una página con guion.
7. Documentar los ítems ausentes, adaptados o sustituidos y obtener revisión académica independiente.

**Aprobado cuando:** el curso tenga trazabilidad completa y aprobada respecto al paquete fuente; los bancos estén importados una sola vez; el contenido de estudiante y docente esté correctamente separado; y cada modificación tenga evidencia y aprobación.

**Estado de paquete actual:** el manual maestro integrado sí contiene las 36 unidades. La línea base del 7 de diciembre identifica 18/36 paquetes individuales de liberación completos (B2, C1 y C2) y 18/36 paquetes A1/A2/B1 no localizados en el espacio compartido. El despliegue de constructores del 12 de diciembre no demuestra importación literal de esos paquetes. E2E-16 permanece **Not run** para los seis niveles.

### Aclaración crítica de E2E-13 — Custom Certificate

El Dockerfile fija Custom Certificate release 5.2.14 (Moodle 5.2). El constructor UDO establece `verifyany=1` y emite automáticamente una vez cumplidos los requisitos y el visto bueno académico. Además, `udo-configure.php` fuerza `customcert/verifyallcertificates=1` y el entrypoint ejecuta ese configurador al arrancar. Por ello, el QR se genera sin `contextid` y apunta al verificador de contexto del sitio: el sistema busca por el código entre los certificados que tienen `verifyany=1`; no muestra un listado, pero el alcance no queda limitado a la actividad que creó el QR.

En esa versión del plugin, la verificación anónima mediante enlace/código expone en la respuesta estándar el nombre completo, enlace a perfil Moodle, nombre y enlace del curso, denominación del certificado, fecha de expedición y, cuando exista, expiración. No expone notas, respuestas ni entregas en esa vista estándar. El método de código efectivo (`random_string(10)` alfanumérico o 12 dígitos aleatorios) no fue confirmado y el handler no evidencia un límite local por IP.

**Bloqueo de liberación:** no expedir credenciales a estudiantes reales ni publicar QR hasta probar la vista anónima real y el alcance global, aprobar la base jurídica/aviso de privacidad y decidir la minimización institucional. La recomendación de control es no mostrar nombre completo ni enlaces a perfiles/cursos si no son necesarios y añadir protección contra enumeración/abuso. No se han cambiado `verifyany` ni el ajuste global en producción; el riesgo y la prueba quedan pendientes. El detalle está en `docs/anexo-privacidad-verificacion-certificados-2026-12-12.md`.

### Nota de primera visita — observación preliminar

La URL de Moodle de producción es `https://moodle-production-6d50f2ff.up.railway.app`. Una extracción automatizada de solo lectura y sin sesión devolvió `login_required`; no se pudo distinguir si se trata de un requisito de login del sitio o de una restricción del extractor. **No es un Pass ni un Fail.** E2E-01 debe completarse con un navegador normal en sesión nueva, sin usuario administrador, registrando la pantalla que ve el estudiante y las instrucciones para iniciar sesión y acceder al curso asignado.

## 7. Puerta de aceptación

El curso solo puede marcarse técnicamente aceptado cuando todos los casos aplicables tengan evidencia reproducible, sin errores críticos y con revisión independiente. Una prueba técnica aprobada no demuestra por sí misma horas cursadas, competencia MCER, idoneidad docente, titularidad de contenidos, licencia institucional, registro de programa ni autorización para emitir certificados con reconocimiento oficial.

Los seis niveles continúan como pilotos técnicos. Mantener bloqueada la oferta pública y cualquier declaración de reconocimiento oficial mientras no se acrediten la ruta legal, la aprobación académica, la validación de cuatro destrezas y los registros aplicables.


**Estado:** Not run. Requiere cotejo de paquetes y bancos en staging; no importar paquetes sobre el banco del campus activo.

### E2E-17 — Umbrales de rúbrica y configuración final posterior al constructor

Ejecutar en entorno aislado por cada nivel A1, A2, B1, B2, C1 y C2, después de correr el proceso completo de configuración (constructores + capa de calidad), no solo después del constructor individual.

1. Confirmar que cada rúbrica Writing/Speaking contiene cuatro criterios, cada uno con los niveles y puntuaciones aprobados; registrar máximo, mínimo y fórmula de cálculo Moodle.
2. Con una actividad ficticia, asignar puntuaciones 11/16 y 12/16. Confirmar la nota que Moodle guarda, el estado de finalización de actividad, el criterio de finalización del curso y la nota que ve el estudiante.
3. Comparar el resultado con la instrucción visible. No aprobar mientras la nota, el porcentaje y el texto difieran o la rúbrica siga declarada formativa sin decisión formal.
4. Inspeccionar la prueba objetiva de logro después del configurador completo: 15 preguntas, tiempo límite propio del nivel, un intento, gradepass 75/100, sin mostrar respuestas/clave antes del momento aprobado, y finalización basada en nota.
5. Confirmar por lectura posterior que todos los campos permanecen así tras reiniciar/aplicar otra vez el configurador; el informe no debe reutilizar un log previo al endurecimiento.
6. Verificar los flujos de recuperación, apelación, segunda corrección, identidad y supervisión con el procedimiento institucional; Moodle no acredita por sí mismo que el examen esté supervisado.

**Aprobado cuando:** exista una política académica firmada que determine el carácter sumativo/formativo y el corte, el resultado de 11/16 y 12/16 coincida con la política y el texto visible, la capa final y sus verificadores concuerden en los seis niveles, y se conserve evidencia repetible de entorno aislado.

**Estado:** Not run. No utilizar notas ni cuentas de estudiantes reales.


### E2E-18 — Evidencia obligatoria de observación Speaking

Ejecutar en entorno aislado para A1, A2, B1, B2, C1 y C2 con cuenta estudiante ficticia y cuenta de evaluador de privilegio mínimo.

1. Abrir Speaking final y confirmar que es tarea offline, que no acepta archivos de voz y que muestra la instrucción de interacción oral en vivo.
2. Intentar registrar una nota aprobatoria sin comentario ni ficha de observación. Observar si Moodle permite completar la actividad, el curso y el gate de aprobación académica.
3. Registrar una observación ficticia completa: estudiante, fecha, duración, evaluador, modalidad, tarea/preguntas, rúbrica, puntuación por criterio, comentarios y decisión.
4. Confirmar que el registro queda ligado a la actividad correcta, que solo roles autorizados pueden editar la nota/ficha y que existe historial de cambios.
5. Comprobar que la actividad no puede aprobarse con campos obligatorios vacíos y que un registro completo permite la calificación prevista.
6. Comprobar moderación, segunda corrección en casos límite, recuperación y apelación. No recolectar audio real ni datos de personas reales.

**Aprobado cuando:** la política institucional defina el estándar de observación y el sistema o registro controlado obligue la evidencia antes de aceptar la calificación, el historial identifique evaluador/fecha y los permisos sean correctos en los seis niveles.

**Estado:** Not run. La configuración actual parece depender de la nota y de una instrucción textual; no se ha probado el flujo real de calificación.


**Aclaración sobre medios generados en el build:** los paquetes ZIP/GIFT fuente pueden carecer de MP3 y, a la vez, Moodle puede contener audio sintético generado localmente durante Docker build. Los seis scripts usan espeak-ng + ffmpeg y el Dockerfile comprueba los archivos generados; se identificaron 36 diálogos de unidad y 10 audios de Listening final. Esto no equivale a audio de hablantes reales ni a una prueba externamente estandarizada. En E2E-16 registrar la procedencia y hash del MP3 adjunto, comprobar reproducción con rol estudiante, transcripción/accesibilidad y correspondencia del guion con las preguntas.


### E2E-19 — Seguridad, exposición y equivalencia del examen objetivo

Ejecutar en entorno aislado para los seis niveles y comparar al menos dos cuentas de estudiante ficticias.

1. Exportar o inspeccionar la composición de cada examen final: IDs, categorías, contenido, orden y ponderación de los 15 reactivos.
2. Confirmar si dos estudiantes reciben la misma forma y el mismo orden; distinguir el barajado de opciones del barajado/selección de preguntas.
3. Comprobar que no se revelan respuestas, feedback específico ni claves antes/después del intento fuera de lo autorizado.
4. Verificar la administración supervisada e identidad del estudiante con el procedimiento institucional aprobado.
5. Cuando exista banco ampliado, comprobar selección aleatoria o formas paralelas con igual blueprint, ponderaciones, tiempo y dificultad; revisar que cada estudiante reciba una versión trazable.
6. Ejecutar revisión técnica y académica de los reactivos, distractores, claves, exposición histórica y análisis de dificultad/discriminación antes de usar la prueba como puerta de certificación.

**Aprobado cuando:** el comité apruebe blueprint y formas equivalentes, el mecanismo de entrega reduzca exposición, la supervisión quede registrada y la cobertura de destrezas/ponderaciones sea equivalente en A1–C2.

**Estado:** Not run. La implementación actual se basa en 15 reactivos fijos por nivel y barajado de respuestas; no se ha probado un banco aleatorio.


### E2E-20 — Integridad del backup y restauración aislada

1. Obtener un objeto real de respaldo y registrar fecha, tamaño, commit/app version y checksum SHA-256.
2. Comprobar que el proceso de captura coordina base de datos y moodledata; documentar cómo se impiden escrituras mientras se obtiene el conjunto consistente.
3. Antes de restaurar, comprobar checksum integral, listar el tar, leer/verificar todas las entradas y extraer a un directorio temporal de staging. No ejecutar todavía moodle-restore sobre datos activos.
4. Crear un entorno aislado con base de datos y volumen propios de pruebas. Restaurar allí, nunca sobre producción.
5. Comprobar Moodle upgrade, purga de cachés, inicio de sesión y consistencia de cursos, roles, matrículas ficticias, preguntas, notas de prueba, rúbricas, archivos, restricciones y certificados ficticios.
6. Simular una falla de lectura/extracción en un entorno desechable y confirmar que no reemplaza parcialmente el entorno de referencia o que existe un retorno documentado.
7. Registrar RPO/RTO observados, responsable, revisor, incidencias y evidencia reproducible.

**Aprobado cuando:** el archivo tiene checksum verificado, el par DB/moodledata corresponde a una captura coordinada, la restauración completa funciona en entorno aislado y se conservan evidencias de integridad y recuperación parcial.

**Estado:** Not run. No invocar moodle-restore en producción.


### E2E-21 — Revisión de controles de seguridad de Moodle

Ejecutar con cuenta administradora autorizada y conservar resultados redactando secretos y datos personales.

1. Ejecutar Site administration > Reports > Security checks en la versión Moodle desplegada; exportar el resultado y clasificar cada advertencia como corregida, justificada o pendiente.
2. Comprobar cookies de sesión sobre HTTPS con una sesión de prueba: Secure, HttpOnly y SameSite según la configuración aprobada. Registrar la configuración efectiva cookiesecure y la confirmación de sslproxy.
3. Revisar password policy, salting, recuperación/cambio de correo, usuarios privilegiados y cuentas inactivas.
4. Revisar roles de administrador, manager, docente, estudiante, invitado, rol autenticado por defecto y rol de portada. Verificar que el estudiante no pueda ver claves, calificar ni administrar usuarios; y que el docente pueda ver solo los cursos y participantes autorizados.
5. Verificar capacidades de backup/restore de datos de usuario y administración de matrícula.
6. Revisar cURL blocked hosts/ports, incluyendo localhost, rangos privados y endpoint de metadatos de nube; justificar excepciones.
7. Verificar que config.php no sea escribible por www-data y que las rutas internas/dev no se sirven desde DocumentRoot.
8. Confirmar que /healthz responde de manera estática y no tratarlo como sustituto del test de login, DB, curso y actividades.
9. Ejecutar estas verificaciones tras un reinicio y registrar versión, deployment y hora, sin cambiar settings sin autorización.

**Aprobado cuando:** el reporte de seguridad no tenga riesgos críticos abiertos, cookies/roles/cURL estén acreditados en valores reales, la matriz de permisos cumpla mínimo privilegio y la disponibilidad Moodle se compruebe por una ruta funcional separada del healthcheck estático.

**Estado:** Not run. No cambiar permisos, roles, ajustes ni contraseñas durante esta prueba sin autorización expresa.


### E2E-22 — Compatibilidad de salto Moodle 5.2 a 5.3 LTS

1. Crear un clon aislado desde un backup real, verificado, de Moodle 5.2.6 y datos ficticios; no usar producción.
2. Registrar versión de PHP, PostgreSQL, Moodle, Custom Certificate 5.2.14, scripts UDO y hashes de la imagen inicial.
3. Preparar una imagen con Moodle 5.3 y la versión estable de Custom Certificate declarada compatible con Moodle 5.3 al momento del ensayo. No trasladar automáticamente el plugin 5.2.
4. Ejecutar las notas de actualización del core/plugin y comprobar avisos, esquema, tareas programadas y logs.
5. Verificar los seis cursos, rúbricas, preguntas, finalizaciones, reglas de disponibilidad, gradebook, PDF, plantillas, certificados ficticios, QR, restricciones de grupo y privacidad del verificador.
6. Comprobar API y compatibilidad del código UDO con Moodle 5.3; resolver deprecaciones y errores.
7. Medir tiempos, incidencias, integridad de archivos y RPO/RTO. Probar un rollback real desde una copia previa en entorno desechable; no revertir solo el contenedor contra una base migrada.
8. Emitir decisión firmada Go/No-Go con responsable técnico y académico.

**Aprobado cuando:** los tests funcionales y de seguridad pasan en todos los niveles, el plugin está en la rama mayor correcta, los certificados conservan trazabilidad y el plan de retorno se ha demostrado.

**Estado:** Not run. La plataforma activa permanece en Moodle 5.2.6.


### E2E-23 — Umbral objetivo real con 15 preguntas de igual peso

Ejecutar en copia aislada para cada nivel A1–C2 después de aplicar constructores + capa común de calidad.

1. Confirmar en el LMS 15 slots activos y recoger el maxmark de cada uno, sumgrades del cuestionario, grade máximo 100 y gradepass 75.
2. Revisar que no haya pesos, fracciones, penalties, preguntas aleatorias o escalas adicionales que cambien el cálculo.
3. Con estudiante ficticio y respuesta controlada, completar un intento con 11 aciertos de 15; registrar grade bruto, porcentaje, gradebook, finalización de actividad y finalización del curso. Resultado matemático esperado bajo pesos iguales: 73,33%, no aprobado.
4. Repetir con 12/15; resultado esperado: 80%, aprobado con el corte actual.
5. Comparar ambas experiencias con el texto de la evaluación y la política académica aprobada.
6. Si se decide conservar 75%, comprobar una escala/ponderación explícita y el blueprint por destreza; repetir pruebas con resultados inmediatamente debajo, en y encima del corte.
7. Verificar que la nota visible, el registro docente, la condición de finalización y el texto informativo coincidan exactamente.

**Aprobado cuando:** el comité define y firma el umbral real, el LMS y su información al estudiante coinciden, los seis niveles usan el blueprint y escala aprobados y se conserva evidencia de las pruebas 11/15 y 12/15 (o la escala alternativa).

**Estado:** Not run. No modificar notas ni cuestionarios del campus de producción.


### E2E-24 — Umbral efectivo y progresión de los cuestionarios de unidad

Ejecutar para cada una de las 36 actividades de quiz unitario A1–C2, después del configurador completo y en entorno aislado.

1. Confirmar 12 preguntas/slots activos, defaultmark/maxmark de cada slot, sumgrades=12, grade máximo 100 y gradepass 70.
2. Verificar ausencia de fracciones, pesos desiguales, penalizaciones u otros ajustes que alteren la conversión.
3. Con intento ficticio de 8/12, registrar nota del quiz, estado de aprobación, actividad completada y disponibilidad de la unidad siguiente. Resultado esperado: 66,67%, no aprobado; la unidad siguiente debe seguir bloqueada si ese quiz es requisito.
4. Con intento ficticio de 9/12, registrar nota, finalización y apertura de la unidad siguiente. Resultado esperado: 75%, aprobado.
5. Comparar ambos resultados con el texto de la instrucción visible y con la política académica aprobada.
6. Repetir la verificación en las 36 actividades; no extrapolar solo desde un curso.
7. Verificar por separado el repaso integrador A1 de 20 preguntas, cuyo código fija passmark=75: si cada reactivo vale 1, comprobar que 14/20 produce 70% (no aprobado) y 15/20 produce 75% (aprobado), conforme al texto visible.

**Aprobado cuando:** las reglas, las restricciones entre unidades y la nota visible coinciden con la política formal, las 36 pruebas quedan registradas y la equivalencia que se informa al estudiante es correcta.

**Estado:** Not run. No alterar notas ni restricciones en el campus de producción.


### E2E-25 — Orden y accesibilidad del Reading final C2

1. Abrir el examen C2 en entorno aislado con rol estudiante ficticio, en la misma vista y orden que recibe un alumno.
2. Confirmar que el pasaje sobre museos aparece antes del enunciado Q05 que depende de él, no después.
3. Confirmar que el texto indique exactamente las preguntas asociadas (Q05–Q07) y la tabla indique su uso en Q15.
4. Revisar continuidad de lectura y navegación en escritorio, pantalla móvil y lector de pantalla; comprobar que no se pierde respuesta al desplazarse entre pasaje, pregunta y tabla.
5. Confirmar que el cambio de presentación no altera las claves, ponderaciones, orden lógico ni el total de 15 preguntas.
6. Repetir el chequeo de texto y clave de Q05–Q07 y Q15 tras la corrección.

**Aprobado cuando:** el material de lectura se muestra antes de la primera pregunta dependiente, las instrucciones corresponden al contenido, la tabla es accesible y se conserva la validez funcional del cuestionario.

**Estado:** Not run. No editar la actividad activa ni cambiar su orden en producción.


### E2E-26 — Correspondencia de blueprint y rótulos de secciones C1/C2

1. Abrir el examen de C1 y C2 con un rol estudiante ficticio y registrar los encabezados visibles, los números de preguntas y el contenido asociado.
2. Confirmar que Q15 de C1 usa la tabla de visitas/préstamo en línea y que Q15 de C2 usa la tabla de visitantes por estación.
3. Comparar el material con los encabezados Language use: en el código actual incluyen Q15 (C1 Q09–Q15 y C2 Q08–Q15), aunque Q15 requiere interpretar un gráfico.
4. Revisar el blueprint aprobado y decidir si Q15 corresponde a Reading/Data interpretation o a una categoría distinta.
5. Corregir rótulos, ubicación y matriz de especificaciones en un clon aislado; comprobar que el estudiante puede distinguir Reading, Language use y Data interpretation.
6. Validar claves, ponderación, tiempo y cobertura por destreza tras el cambio.

**Aprobado cuando:** el blueprint, los encabezados visibles, los pasajes y las tareas evalúan y etiquetan la misma habilidad en ambos niveles, con decisión académica documentada.

**Estado:** Not run. No modificar los exámenes activos.


### E2E-27 — Consistencia de duración y distribución del examen de nivel

Ejecutar en entorno aislado con una cuenta de estudiante ficticia para cada nivel A1–C2.

1. Registrar duración en el blueprint, resumen del curso, intro de prueba objetiva, límite timelimit de Moodle, consigna Writing y tiempo de observación Speaking.
2. Confirmar matriz prevista: A1 20+10+5=35; A2 20+15+5–7=40–42; B1 25+25+5–7=55–57; B2 28+12+5=45; C1 28+12+5=45; C2 28+12+5=45.
3. En C2, comparar específicamente el resumen vigente (Listening 8, Writing 14) con el quiz (Listening10, Reading10, Language8; límite 28 min), Writing12 y Speaking5.
4. Verificar que los límites de tiempo se aplican en el cuestionario y que el texto no prometa un tiempo distinto.
5. Hacer un piloto cronometrado con usuarios representativos y registrar mediana/rango por sección, pausas, problemas de audio/lectura y duración oral real.
6. Revisar accesibilidad, tiempo adicional y fallas técnicas conforme a política; no aplicar ajustes que sustituyan la habilidad medida.
7. Si se modifica el resumen o las actividades, ejecutar una regresión visual y funcional de la prueba completa por nivel.

**Aprobado cuando:** la autoridad académica firma la tabla de tiempos, el contenido visible coincide con el temporizador y consignas, y el piloto demuestra factibilidad razonable en los seis niveles.

**Estado:** Not run. No cambiar temporizadores ni actividades en producción.


### E2E-28 — Sincronización de audio de práctica y transcripción accesible

Ejecutar para los 36 pares unidad/audio A1–C2 en una copia aislada o con revisión de artefactos de build.

1. Recuperar el texto canónico de cada diálogo, la transcripción visible y el archivo MP3 final, vinculados por ID estable.
2. Normalizar únicamente espacios, puntuación y etiquetas de hablante; no eliminar ni ignorar palabras.
3. Comparar los 36 pares página/script. Registrar diferencias, líneas omitidas, líneas añadidas y datos cambiados.
4. Aprobar la versión textual canónica con revisión pedagógica. Actualizar guion o transcripción para que coincidan exactamente y regenerar el MP3 si procede.
5. Verificar hash, tamaño, duración, tasa de muestreo y que el audio realmente se escucha completo; revisión de inteligibilidad, acento, pausas y velocidad por nivel.
6. Abrir cada recurso desde rol estudiante en escritorio y móvil. Verificar controles accesibles, transcripción navegable y que el guion no se exponga durante una evaluación sumativa de Listening, salvo decisión de ajuste razonable.
7. Revisar y ajustar los ejercicios asociados cuando una frase añadida/omitida pueda afectar una respuesta o información que se espera recordar.

**Aprobado cuando:** los 36 pares están versionados y sincronizados, la reproducción es correcta, las transcripciones son equivalentes al MP3 aprobado, y la correspondencia con tareas/feedback no presenta contradicciones.

**Estado:** Not run. No regenerar ni reemplazar medios del campus activo sin autorización.


### E2E-29 — Suficiencia, equidad y tiempo de Writing final

Ejecutar un piloto de baja consecuencia con participantes autorizados y sin usar sus resultados como decisión de certificación.

1. Registrar la consigna, el tiempo disponible y la extensión esperada en A1–C2.
2. Medir el tiempo de lectura, planificación, redacción y revisión en cada nivel.
3. Registrar palabras finales, calidad de respuesta, cumplimiento de tarea, gramática/vocabulario, organización, abandonos y errores causados por teclado/dispositivo.
4. Obtener mediana, rango y distribución; revisar si la mayoría puede terminar con tiempo razonable para revisar, sin convertir velocidad pura en resultado oculto.
5. En B2/C1/C2 comprobar especialmente 120–150 palabras/12 min y 200+ palabras/12 min, respectivamente.
6. Revisar resultados con evaluadores calibrados y verificar si las rúbricas distinguen competencia de velocidad de escritura.
7. Probar accesibilidad, tiempo adicional aprobado, conexión y dispositivos móviles; documentar cualquier ajuste.
8. Adoptar formalmente tiempo/longitud o rediseñar la tarea antes de activar su efecto de aprobación.

**Aprobado cuando:** la autoridad académica acepta un estándar apoyado por piloto, con evidencia de terminación, calidad, justicia y consistencia de evaluación por nivel.

**Estado:** Not run. No modificar tareas/tiempos activos.


### E2E-30 — Cronometrado real frente a tiempos de referencia de Writing/Speaking

1. Revisar cada nivel A1–C2 en entorno aislado y registrar los límites del quiz objetivo y los campos de asignación Writing (allowsubmissionsfromdate, duedate, cutoffdate, maxattempts y workflow).
2. Confirmar que Writing no implementa un temporizador cuando las fechas están en cero y que el texto la denomina duración de referencia.
3. Confirmar que Speaking es tarea offline, sin envío de archivo y sin cronómetro Moodle; registrar cómo se agenda y observa la sesión docente.
4. Comparar el total publicado con el comportamiento real; distinguir la duración del quiz de los tiempos sugeridos de tareas por etapas.
5. Definir y documentar una de dos modalidades: examen integrado en etapas con duración recomendada, o evaluación supervisada con ventanas temporales verificables para cada parte.
6. Si se opta por supervisión/ventanas, registrar hora de inicio/cierre, interrupciones, identidad del evaluador y ajustes razonables de acceso; asegurar que la técnica no penalice discapacidad o conectividad.
7. Verificar consistencia entre política, texto visible y comportamiento para los seis niveles.

**Aprobado cuando:** el modelo por etapas o cronometrado quede firmado, la comunicación sea precisa y el procedimiento sea reproducible y accesible.

**Estado:** Not run. No activar límites de tiempo ni fechas de cierre en producción.


### E2E-31 — Permisos, independencia y trazabilidad de aprobación del certificado

Ejecutar solo en staging con cuentas ficticias: estudiante, teacher, non-editing teacher, manager y revisor académico designado. No emitir certificados reales.

1. Confirmar que el control UDO-ENG-{nivel}-CERT-APPROVAL no permite entregas/archivos del alumno, exige nota 100/100 y su grade item permanece hidden, aggregationcoef=0 y weightoverride=1.
2. Comprobar qué roles y cuentas tienen `mod/assign:grade` sobre esta tarea. Intentar calificarla con teacher, non-editing teacher, manager, administrador y revisor designado, registrando qué acciones permite cada rol.
3. Verificar que solo el aprobador/órgano definido por política pueda registrar 100/100 y que el docente que calificó Writing/Speaking no pueda autoaprobar si se adoptó separación de funciones.
4. Comprobar que un rol no autorizado no puede modificar nota, feedback, disponibilidad ni completitud del gate; registrar evidencia de rechazo.
5. Verificar la visibilidad real de la actividad para estudiante, docente y revisor: actualmente el código establece visible=1 y visibleoncoursepage=1. Confirmar si se debe ocultar al alumno manteniendo acceso de revisión al personal autorizado.
6. Revisar Grade history y logs: actor, fecha/hora, nota anterior/nueva, comentarios, exportación y capacidad de recuperación. Comprobar si el historial está habilitado y su periodo de retención; no asumir que lo está.
7. Simular rectificación/revocación de aprobación y confirmar que queda motivo, actor, fecha y efecto sobre finalización/certificado.
8. Confirmar que el gate solo se desbloquea después de todos los requisitos y que la aprobación no afecta la nota académica agregada del estudiante.
9. Revisar el flujo completo de aprobación y su efecto sobre emisión/verificación de certificado exclusivamente con estudiante y certificado ficticios.

**Aprobado cuando:** la autoridad académica está designada, las capacidades están restringidas a mínimo privilegio, se aplica la separación de funciones aprobada, la actividad está presentada correctamente y cada decisión es auditable y retenida según la política.

**Estado:** Not run. No modificar capacidades, roles, visibilidad ni notas en producción sin autorización expresa.


### E2E-32 — Verificación de B2.4 Q11 corregido

1. Abrir B2.4 con cuenta estudiante ficticia en staging.
2. Confirmar que Q11 tiene cuatro opciones y que solo “I enjoy cooking healthy meals.” está marcada como correcta por la clave docente.
3. Probar una respuesta correcta y un distractor; comprobar calificación y retroalimentación diferida/configurada.
4. Confirmar que la explicación de gerundios/infinitivos coincide con el enunciado y con los distractores.
5. Comprobar que el quiz de unidad sigue con 12 preguntas, mantiene su umbral y no altera restricciones de progresión.
6. Revisar el historial de notas/intentoss de prueba para asegurarse de que no se ha modificado retroactivamente ningún intento histórico.

**Aprobado cuando:** la vista estudiante tiene cuatro opciones, una sola clave correcta, feedback coherente, puntuación correcta y no hay efectos secundarios sobre progresión ni intentos históricos.

**Estado:** Not run. La función correctiva y logs del servicio indican corrección aplicada antes de cualquier intento; la confirmación UI/estudiante sigue pendiente.


### E2E-33 — Generación correcta de claves GIFT y variantes shortanswer

Ejecutar en staging con una importación nueva de prueba; no reutilizar bancos con intentos reales.

1. Inventariar los **58 reactivos shortanswer** del código (A1 unidades 0; A1 final 4; A2 15; B1 11; B2 11; C1 10; C2 7) y marcar cada cadena como respuesta aceptada, variante ortográfica/numérica, alias regional/contextual o distractor.
2. Inspeccionar el array original y el GIFT resultante para los reactivos A2 U11, A1 final Q02 y los 12 reactivos de respuesta corta restantes que contienen más de una variante.
3. Para A2 U11, comprobar que “am not working” es respuesta aceptada y que “don't working”, “not work” y “doesn't work” no se aceptan como correctas.
4. Para A1 final Q02, comprobar que “next to the library” se acepta y que “next to library” no se puntúa como respuesta correcta salvo que la política lingüística justifique explícitamente aceptar el fragmento.
5. Comprobar explícitamente variantes legítimas: nine/9, eighteen/18, twelve/12, sixty/60, fourteenth/14th, 3/three, eight/8, forty/40, isn't/is not working, y los casos de equivalencia fraseológica que la revisión académica apruebe.
6. Reescribir C1 U02 Q12 para que exista una sola respuesta claramente correcta, importar la nueva versión y comprobar la clave en revisión y en intento ficticio.
7. Ejecutar pruebas unitarias a todo el exportador: MCQ respeta el índice, shortanswer solo admite accepted_answers explícitos y truefalse conserva el valor correcto.
8. Comparar los 432 reactivos de unidad y los 90 reactivos objetivos finales antes/después; mantener IDs/versiones estables y verificar que no se cambian intentos ni calificaciones históricos.

**Aprobado cuando:** el contrato de respuestas separa variantes/distractores, los 58 reactivos han sido clasificados, el GIFT contiene únicamente respuestas aprobadas, las preguntas ambiguas están reescritas y las pruebas unitarias pasan.

**Estado:** Not run. No regenerar ni importar bancos en producción.
### E2E-34 — Revisión editorial de retroalimentación de los 432 reactivos

1. Exportar texto, clave y feedback de los 432 reactivos de unidad A1–C2 y los 15 reactivos de logro final de cada nivel.
2. Revisar que cada explicación enseñe una regla o justifique la respuesta, sin errores gramaticales, traducciones circulares ni información contradictoria.
3. Validar correspondencia entre enunciado, opción correcta, distractores y feedback; anotar nivel/unidad/ID y versión.
4. Corregir ejemplos evidentes: A2 U12 “They takes…” y B1 U17 “Machine means machine”.
5. Hacer revisión por un segundo lector bilingüe de nivel adecuado y registrar fecha, versión y responsable.
6. Importar la revisión en staging y comprobar que la retroalimentación se presenta al estudiante en el momento previsto (después del intento formativo o tras el examen, según política).

**Aprobado cuando:** cada reactivo tiene feedback claro, correcto, pedagógicamente útil y consistente con su clave, con doble revisión documentada.

**Estado:** Not run. No reescribir feedback de bancos en producción.


### E2E-35 — Navegación secuencial y desbloqueo del curso A1–C2

Ejecutar en staging con una cuenta estudiante ordinaria independiente por nivel; no utilizar la cuenta global admin inscrita como Student.

1. Iniciar con el curso recién matriculado y confirmar que solo está disponible la unidad inicial, los mensajes explican cómo avanzar y no aparecen enlaces engañosos a tareas internas.
2. Intentar abrir directamente la página y el quiz de la unidad 2 sin completar el quiz y Writing de unidad 1; confirmar bloqueo y mensaje visible.
3. Completar el quiz de la unidad 1, pero dejar Writing sin calificar; confirmar que la unidad 2 sigue bloqueada.
4. Entregar Writing sin calificación/aprobación; confirmar que sigue bloqueada.
5. Calificar Writing con resultado por debajo del umbral efectivo y confirmar que sigue bloqueada; repetir con nota aprobatoria conforme a política ratificada y comprobar desbloqueo.
6. Repetir el ciclo en las seis unidades, verificando que las páginas, quizzes y Writing se desbloqueen en el orden previsto y que no se pueda saltar una condición.
7. Comprobar las páginas Speaking autónomo: están sin nota, no aceptan carga de audio, no forman parte de ALL y actualmente no están atadas a los mismos prerequisitos. Confirmar con la institución si deben permanecer abiertas como práctica opcional o seguir la secuencia.
8. A1: verificar que el repaso integrador de 20 preguntas sea prerrequisito del examen objetivo final además de los seis quizzes y seis Writing.
9. A2–C2: verificar que los seis quizzes y seis Writing sean prerrequisito de la prueba objetiva final.
10. Comprobar orden de Writing final y Speaking final, más el control académico interno/certificado; revisar que el alumno no pueda calificar ni completar procesos internos.
11. Inspeccionar la vista móvil, accesibilidad de controles, mensajes de restricción y progreso del curso; comprobar la página de calificaciones y que el control académico permanezca oculto.
12. Concluir un nivel ficticio para confirmar finalización ALL, sin emitir certificado real; el certificado de prueba debe permanecer bloqueado hasta la autorización de un revisor designado.

**Aprobado cuando:** las seis rutas funcionan en cuentas de estudiante ordinarias, no hay saltos indebidos, los mensajes son claros, la práctica Speaking tiene estado institucional definido y el final se libera solo después de todas las condiciones.

**Estado:** Not run. No alterar restricciones, matrículas o calificaciones en producción.


### E2E-36 — Revisión de distractores gramaticalmente discutibles y registro

1. Revisar C1 U02 Q12 y confirmar que exista exactamente una alternativa gramaticalmente válida en el registro objetivo; reescribir si persiste otra it-cleft aceptable.
2. Revisar A2 U11 “I am never late” / “I never am late”. Definir si se evalúa orden neutral o si se admiten cláusulas enfáticas; ajustar el enunciado para eliminar dependencia del contexto.
3. Revisar C2 U01 “absolutely unique” / “quite unique”. Definir el registro/estilo prescrito y asegurar que el distractor no pueda defenderse como forma correcta en el uso seleccionado.
4. Para cada reactivo, solicitar doble lectura por profesionales competentes en el nivel y registrar la justificación gramatical de cada distractor.
5. Probar la clave y el feedback en un quiz importado en staging, incluyendo explicación a estudiante que seleccione cada alternativa.
6. Buscar en todos los reactivos de selección única patrones similares: alternativas de sintaxis gramaticalmente válidas, variaciones de orden enfático, intensificadores, variantes de inglés británico/estadounidense y usos de registro.
7. Mantener una sola clave salvo que el formato y la política permitan explícitamente respuestas múltiples.

**Aprobado cuando:** cada reactivo de respuesta única tiene una alternativa correcta inequívoca dentro del registro indicado y los distractores pueden justificarse como incorrectos con referencia a la regla enseñada.

**Estado:** Not run. No editar bancos de producción.


### E2E-37 — Perfil compensatorio y mínimos por criterio en rúbricas

Ejecutar en staging por cada nivel A1–C2, con docentes/evaluadores ficticios.

1. Confirmar cuatro criterios, escala 0–4, máximo 16, corte nominal 11,2 y primer total aprobatorio 12.
2. Introducir perfiles de prueba: 4+4+4+0 (12), 4+4+3+1 (12), 4+3+3+2 (12) y 3+3+3+3 (12).
3. Confirmar qué combinaciones aprueban bajo la regla actual y documentar especialmente si un criterio con cero/no evidencia permite completar el curso.
4. Obtener la decisión académica firmada sobre modelo compensatorio o mínimo por criterio. No inventar un piso uniforme para A1–C2.
5. Si hay mínimos, verificar que la actividad/criterio y el curso no se completen cuando una dimensión esencial queda por debajo del mínimo, aunque el total exceda 12.
6. Probar Writing y Speaking por separado, incluidos “sin evidencia”, no presentación, fallo técnico y recuperación.
7. Confirmar cómo se reflejan los resultados por criterio en el reporte del alumno, gradebook, feedback y decisión final.

**Aprobado cuando:** la política define la compensación y/o mínimos por criterio, la configuración Moodle aplica fielmente la decisión en seis niveles, y perfiles de frontera producen resultado explicable y consistente.

**Estado:** Not run. No cambiar rúbricas ni notas en producción.

### E2E-38 — Diferenciación de Writing/Speaking final C1 y C2

1. Comparar los estímulos, consignas, preguntas de seguimiento, tiempo y rúbricas de C1 y C2.
2. Confirmar que Writing final y Speaking final actuales comparten la misma redacción base, aunque las rúbricas tengan descriptores distintos.
3. Revisar el blueprint y definir si el estímulo común es una pregunta ancla intencional o si hacen falta tareas separadas por nivel.
4. Para C2, comprobar que las tareas y seguimientos elicitan de manera observable síntesis de perspectivas, evaluación crítica, matices/connotación, inferencia, manejo de ambigüedad y respuesta espontánea a objeciones.
5. Para C1, comprobar que el estándar exige argumentos complejos, evidencia, hedging, registro, nominalización y respuesta flexible, pero sin convertirlo en una réplica de C2.
6. Crear muestras ficticias de respuesta C1 y C2 en distintos rangos; pedir doble calificación ciega y medir acuerdo entre evaluadores.
7. Verificar que un alumno C1 competente no recibe automáticamente la misma decisión que uno C2 por la misma respuesta y que las consignas realmente permiten distinguirlos.
8. Registrar decisión de política, versión de estímulo, rúbrica, banco de preguntas y guion de entrevista; probar en escritorio y móvil.

**Aprobado cuando:** existe blueprint y procedimiento diferenciado o estímulo ancla validado, los jueces reconocen y califican la diferencia con consistencia y las evidencias justifican decisiones C1/C2 distintas.

**Estado:** Not run. No modificar consignas de producción sin aprobación y pilotaje.


### E2E-39 — Calibración interevaluador de rúbricas A1–C2

Ejecutar antes de utilizar notas de Writing/Speaking como gate de progresión o certificado.

1. Seleccionar muestras ancla ficticias o autorizadas de Writing y Speaking representativas de resultados por debajo, en y por encima del umbral de cada nivel A1–C2. No usar datos personales innecesarios.
2. Preparar una guía de aplicación que explique cada criterio 0–4 con evidencias observables, y definir por adelantado cómo se decide “no evidence/no assessable”.
3. Asignar cada muestra a por lo menos dos evaluadores que no vean la calificación del otro.
4. Registrar puntuación de cada criterio, puntuación total, feedback, recomendación de progreso y discrepancias.
5. Calcular acuerdo exacto y acuerdo dentro de un punto por criterio; examinar acuerdo de aprobación/rechazo y el tipo de desacuerdo. Aplicar un estadístico apropiado de concordancia/acuerdo para la escala y diseño elegidos, definido en el plan metodológico.
6. Cuando haya discrepancias superiores a la tolerancia que apruebe la institución, hacer moderación/adjudicación, registrar motivos, ajustar descriptores y repetir la calibración.
7. Repetir para Speaking con muestras orales/evidencia en vivo, asegurando consistencia de observación, interacción y pronunciación sin imponer un único acento modelo.
8. Documentar formación inicial, autorización del evaluador, revisiones periódicas y plan de reentrenamiento.

**Aprobado cuando:** hay un protocolo aprobado, muestras ancla y registros de doble calificación; los niveles de acuerdo cumplen los criterios previamente definidos por la institución y los desacuerdos críticos son adjudicados con trazabilidad.

**Estado:** Not run. No calificar alumnos reales ni cambiar gates de producción durante el piloto.


### E2E-40 — Trazabilidad de rúbricas y tareas al MCER Companion Volume

1. Identificar la edición exacta de los descriptores del Consejo de Europa que adopta la institución (Companion Volume 2020 u otra edición formalmente justificada).
2. Crear matriz por nivel A1–C2 y por destreza/escala: descriptor oficial, actividad, evidencia observable, pregunta/consigna, criterio 0–4, responsable, decisión y regla de interpretación.
3. Comprobar que Listening/Reading evalúan recepción e inferencia; Writing/Speaking evalúan producción; Speaking incluye interacción real y no se basa en ver una página o leer una transcripción.
4. Revisar las escalas de adecuación sociolingüística, competencia pragmática, flexibilidad, turn-taking, desarrollo temático, precisión proposicional, fluidez y control fonológico/ortográfico.
5. Decidir si mediación e interacción en línea son resultados de aprendizaje declarados; si no, documentar su exclusión del perfil de egreso. Si sí, crear tareas y criterios que generen evidencia evaluable.
6. Asegurar que los descriptores sean apropiados para cada nivel y no sean simples adjetivos (“excellent”, “sophisticated”, “natural”) sin ejemplos/muestras que definan el comportamiento observable.
7. Vincular muestras ancla de estudiantes ficticios/autorizados con la escala, calibración E2E-39 y reglas de aprobación por habilidad.
8. Obtener revisión académica independiente de la matriz y documentar las brechas; no emitir resultados MCER certificados hasta cerrar la decisión y la validación.

**Aprobado cuando:** cada resultado del perfil de egreso está vinculado a un descriptor, tarea, evidencia, criterio y decisión; las escalas incluidas/excluidas están aprobadas y existe evidencia de validez/concordancia apropiada al uso previsto.

**Estado:** Not run. No modificar el perfil público ni emitir etiquetas MCER con base en la matriz aún no aprobada.


### E2E-41 — Puntuación agregada y mínimos por bloque de examen final

Ejecutar en staging para los seis niveles tras formalizar la política académica.

1. Confirmar los 15 slots del cuestionario, defaultmark/maxmark por reactivo, nota máxima 100 y único gradepass 75; comprobar que solo se emite una nota global.
2. Crear mapeo válido de cada pregunta a su bloque/habilidad (Listening, Reading, Language use). Resolver antes la clasificación de C1/C2 Q15.
3. En los instrumentos de bloques de cinco preguntas, simular perfiles: 2/5+5/5+5/5, 5/5+2/5+5/5 y 5/5+5/5+2/5; confirmar que el total de 12/15 (80%) supera el corte global actual.
4. Simular 11/15 (73,33%) y 12/15 (80%) y comparar gradebook, completion, restricción de Writing/Speaking y texto del alumno.
5. Obtener la decisión institucional sobre compensación o mínimos por bloque. Si se aprueban mínimos, probar resultados inmediatamente debajo/encima de cada umbral y la combinación con el corte global.
6. Comprobar que las subnotas, si se añaden, tienen suficientes reactivos y precisión para interpretarse y no se anuncian como dominio independiente sin validación.
7. Revisar la política de recuperación para estudiantes que superan el total pero no un mínimo por sección; documentar cómo se informa el resultado.

**Aprobado cuando:** la política determina la relación entre nota global y bloques/habilidades, Moodle aplica la regla exacta, cada nivel tiene mapeo validado y los perfiles límite producen decisiones consistentes e informadas.

**Estado:** Not run. No cambiar cortes, notas ni cuestionarios de producción.


### E2E-42 — Escape de caracteres GIFT y round-trip de importación

Ejecutar exclusivamente en staging con una categoría desechable y fixtures controlados.

1. Crear fixtures MCQ, shortanswer, truefalse y feedback con signos literales ~, =, #, {, }, :, barra inversa, apóstrofes, tildes y Unicode.
2. Pasar los fixtures por el helper de exportación y comprobar que el contenido literal esté escapado sin escapar los operadores GIFT que generan la clave o los distractores.
3. Importar el GIFT mediante el importador real de Moodle 5.2; registrar errores, advertencias y número de preguntas.
4. Leer de vuelta la pregunta creada y comparar enunciado, opciones, claves, fracciones, respuestas shortanswer aceptadas, feedback y formato/Unicode con el objeto fuente.
5. Probar enunciados con horas (8:30), etiquetas “Complete:”, signos iguales en feedback y cualquier control real del banco.
6. Ejecutar round-trip del banco completo de 432 preguntas de unidad y de los seis exámenes finales, tras separar las respuestas válidas de distractores en shortanswer (E2E-33).
7. Comprobar hashes y estabilidad de IDs/versiones; confirmar que el import no duplica preguntas ni altera preguntas usadas.
8. Si existe discrepancia, detener el release, localizar el reactivo y corregir el helper/fixture antes de generar o importar el banco final.

**Aprobado cuando:** el helper escapa correctamente caracteres reservados, el round-trip conserva el contenido y las claves, el número de preguntas es el esperado y no quedan errores de importación ni duplicados.

**Estado:** Not run. No ejecutar importaciones de prueba en el banco de producción.


### E2E-43 — Diagnóstico inicial, asignación de nivel y progresión entre cursos

Ejecutar en staging con cuentas ficticias de admisiones, estudiante, docente y coordinación académica.

1. Confirmar autorregistro deshabilitado, guest oculto y matrícula manual activa en los seis cursos.
2. Revisar que no existe actualmente placement test ni dependencia técnica entre cursos; documentar la condición inicial.
3. Simular estudiante sin evidencia previa: verificar que se asigna a A1 conforme a política, no a un nivel superior por simple solicitud.
4. Simular estudiante que solicita A2, B1, B2, C1 o C2: exigir la evidencia permitida por la política (diagnóstico, prueba, entrevista o certificado previo) y conservar su resultado.
5. Comprobar que una cuenta administradora/operativa puede matricular solo después de una decisión del responsable académico y que la separación de funciones queda registrada.
6. Probar resultado desigual por habilidad y confirmar que la decisión utiliza reglas aprobadas, no una media improvisada.
7. Simular finalización de un nivel; verificar que el paso al siguiente requiere aprobación/progresión formal y que la decisión conserva responsable, fecha, nivel y evidencia.
8. Probar recuperación/apelación cuando el nivel recomendado no coincida con la solicitud del candidato.
9. Comprobar que no se matricula automáticamente en A1–C2 de forma indiscriminada.

**Aprobado cuando:** existe política formal de ubicación/progresión, cada asignación tiene evidencia y autorizador, no hay saltos no justificados y la matrícula real respeta el procedimiento.

**Estado:** Not run. No crear usuarios ni hacer matrículas en producción.


### E2E-44 — Correspondencia pregunta, fuente y nivel de unidad (C1 U25 / B1 U15 / banco completo)

1. Abrir C1 U25 en staging y registrar la página, texto de Reading y guion/MP3 de Listening.
2. Confirmar que C1 U25 no contiene Greenfield Eco-Park, visitor centre ni recycling workshop, mientras Q09/Q10 sí preguntan por esos datos.
3. Comparar con B2 U19: confirmar que el diálogo Greenfield sí contiene esos datos y que B2 U19 Q06 corresponde a su fuente original.
4. En C1 U25, retirar Q09/Q10 de la versión de prueba y sustituir por preguntas basadas en el diálogo Harbour Street y/o lectura Corvane, con evidencia explícita y feedback alineado.
5. Verificar que las preguntas nuevas miden los objetivos C1 U25 (inversión, condicionales invertidos, planificación urbana y comprensión de opiniones) y que mantienen la cantidad/ponderación aprobadas.
6. Comparar el duplicado B1 U18/B2 U23 “He ___ me that he was busy.”, decidir si es refuerzo espiral y comprobar que B2 incluye evidencia adicional de mayor demanda en reported speech.
7. Completar una matriz para los 432 reactivos: ID/nivel/unidad, objetivo, tipo de fuente, texto/medio exacto, clave, justificación y feedback.
8. Revisar que ninguna pregunta dependa de un audio/texto de otra unidad/nivel; probar el quiz con cuenta estudiante ficticia y verificar las claves en revisión.
9. Añadir B1 U15 Q10: confirmar que el banco declara True y feedback 55%→45%, pero la unidad solo muestra ejemplos genéricos de tendencia sin años ni valores; incluir la serie si existe en la fuente aprobada o reescribir el reactivo con datos visibles. No dejar el dato del feedback sin respaldo.
10. Añadir la tarea Writing C1 U25: la consigna solicita describir los porcentajes de car use 62→41%, public transport 24→27% y cycling 4→22% entre 2000–2025, pero esos datos no aparecen en la página, reading ni listening C1 U25. Entregar el gráfico/tabla con los valores y años (con alternativa tabular y texto alternativo) o rediseñar la tarea para que la fuente esté completa dentro de la consigna.
11. Añadir también la tarea Writing B1 U15: la consigna pide describir datos ficticios de la lección y usar tres cifras, pero la página no presenta la serie 2010–2025/55%→45%. Verificar que el alumno recibe la tabla/gráfico correspondiente o proporcionar un dataset dentro de la tarea.
12. Añadir C2 U32 Q06–Q08: comprobar que “Most students trusted a story shared by friends”, “More than 70 per cent rarely look for the original source” y “first-year students only” son datos del audio C1 U27, no del audio/reading C2 U32 sobre bienestar e aislamiento. Retirar o reescribir las tres preguntas para usar evidencia del contenido C2 aprobado.
13. Ejecutar tras E2E-33 y E2E-42 para evitar confundir una discrepancia de contenido con errores de importación/escape GIFT.

**Aprobado cuando:** cada pregunta está vinculada a un objetivo y fuente presentes en su unidad, la clave/feedback son verificables, no hay reactivos huérfanos o copiados de otro nivel sin justificación y las 36 unidades tienen matriz completa.

**Estado:** Not run. No modificar cuestionarios ni bancos del campus activo.


### E2E-45 — Requisito de lectura de la lección antes del quiz unitario

Ejecutar con cuentas estudiante ficticias en staging para los seis niveles y las seis unidades.

1. Abrir un curso nuevo sin completar la página de la unidad 1; intentar abrir directamente el quiz 1.
2. Confirmar el comportamiento actual: la página tiene completion=viewed, pero el quiz no exige ese estado como availability prerequisite.
3. Obtener decisión institucional: contenido obligatorio o recurso recomendado de estudio flexible.
4. Si se decide obligatorio, aplicar en staging la condición page-completed → quiz-available; probar que un alumno no puede abrir directamente el quiz, que el progreso se actualiza tras ver la página y que existen excepciones/test-out autorizados para estudiantes con evidencia previa.
5. Si se decide recomendado, mantener el acceso libre pero corregir la guía para explicar que leer/escuchar es una ruta sugerida, no un prerrequisito técnico, y revisar si se debe incluir la finalización de página en el informe de aprendizaje.
6. Repetir en las 36 unidades; confirmar que no se bloquea la progresión entre unidades ni el acceso a ajustes razonables.
7. Revisar que la decisión no permita saltar el cuestionario ni Writing de unidad anterior ni altere los gates ya definidos.

**Aprobado cuando:** política y configuración coinciden, la vista alumno informa exactamente los requisitos, y el recorrido funciona en los seis niveles y 36 unidades.

**Estado:** Not run. No modificar availability ni finalización de producción.


### E2E-46 — Intento único y recuperación extraordinaria del examen

Ejecutar en staging con estudiante, docente, soporte y coordinador académicos ficticios.

1. Confirmar que el examen objetivo final tiene un solo intento, nota máxima 100, corte 75/100 y feedback diferido sin mostrar respuestas/claves.
2. Completar un primer intento ficticio y comprobar que el estudiante no puede iniciar un segundo intento ordinario.
3. Simular una incidencia autorizada (interrupción de plataforma/conectividad o ajuste razonable) y presentar el reporte conforme al procedimiento.
4. Confirmar qué roles/capacidades pueden conceder un override o extensión; comprobar que solo el responsable designado puede autorizar la excepción.
5. Registrar causa, evidencia, persona que reporta, aprobador, fecha/hora, versión/forma del examen y tratamiento del intento anterior.
6. Conceder el reintento extraordinario autorizado en staging y comprobar que queda trazable, que usa una forma equivalente/segura y que la calificación/finalización se actualizan de acuerdo con la política.
7. Intentar el mismo override con roles no autorizados y comprobar rechazo.
8. Comprobar el tratamiento de apelación por calificación y que no se confunde con reintento.
9. Revisar que el mensaje al estudiante informe previamente del intento único y del proceso de contingencia.

**Aprobado cuando:** existe política firmada, el único intento se mantiene como regla general, las excepciones tienen autoridad/motivo/registro, los permisos se limitan y el resultado afecta al gradebook y progresión de forma reproducible.

**Estado:** Not run. No conceder overrides ni cambiar el número de intentos en producción.


### E2E-47 — Ubicación y orden real de las actividades dentro de cada curso

Ejecutar en staging con cuenta de estudiante ficticia para A1, A2, B1, B2, C1 y C2; además conservar inventario de CMID/section en la base de datos de pruebas.

1. Para cada curso, exportar el mapa de actividades con CMID, idnumber, nombre, section ID, sequence/orden y visibilidad.
2. Confirmar que la guía está en sección 0; lecciones, quizzes, Writing y Speaking de las unidades 1–6 están en las secciones 1–6 respectivas; los exámenes finales Writing/Speaking y demás evaluación final están en la sección 7 prevista.
3. Verificar específicamente la sección de cada una de las 36 tareas Writing y de las 36 páginas Speaking, no extrapolar desde un nivel.
4. Abrir el curso como estudiante y comprobar que cada tarea aparece visualmente junto a la unidad correspondiente y que su etiqueta/título coincide con la unidad.
5. Confirmar que el Writing de una unidad no queda agrupado al final del curso por su idnumber o por una ubicación previa.
6. Comparar sección/posición de los objetos existentes con el código actual. Recordar que el helper idempotente no mueve una actividad existente a una nueva sección; no asumir que un parámetro section normaliza registros viejos.
7. Si hay posiciones incorrectas, probar primero el traslado en staging, preservar CMID, entregas, rúbricas, feedback y finalización, y ejecutar una regresión de restricciones antes de corregir.
8. Verificar en escritorio y móvil que las secciones no estén colapsadas u ocultas de forma que el alumno no encuentre Writing o las páginas de práctica.
9. Confirmar que las tareas finales están claramente separadas de las seis tareas unitarias y que el alumno puede distinguir el final de nivel.

**Aprobado cuando:** los seis cursos muestran las 36 tareas Writing y las 36 páginas Speaking junto a su unidad, las evaluaciones finales están separadas en la sección prevista, y CMID/sección/sequence coinciden con el mapa esperado sin pérdida de entregas ni restricciones.

**Estado:** Not run. No mover actividades ni reordenar secciones en producción durante esta prueba.


### E2E-48 — Idioma de partes, transcripciones y lectura asistida

Ejecutar en staging para A1–C2 con HTML final servido por Moodle, no solo el PHP de origen.

1. Confirmar el idioma predeterminado del documento y del curso (actualmente el configurador establece es).
2. Inspeccionar páginas, secciones, tablas, vocabulario, ejemplos, diálogos/lecturas, audio transcripts, preguntas, opciones, feedback, Writing y Speaking.
3. Verificar que cada bloque/frase inglesa tenga lang="en" (o variante de idioma aprobada, por ejemplo en-GB/en-US solo si se distingue intencionalmente), mientras las instrucciones españolas conservan lang="es" heredado.
4. En tablas bilingües comprobar el marcado a nivel de celda/cabecera para no marcar erróneamente como inglés las traducciones en español.
5. Verificar que los atributos sobreviven a los filtros Moodle, formato HTML/GIFT, edición, plugin, sanitización y tema.
6. Probar con lector de pantalla en al menos un navegador/plataforma soportados: los diálogos ingleses deben usar pronunciación inglesa y las instrucciones volver a español al terminar el fragmento.
7. Repetir en una actividad Quiz (stem, opciones, feedback), una Page, una Assign y la actividad final para comprobar que los cuatro contextos preservan el idioma.
8. Revisar etiquetas/controles del reproductor de audio y que la transcripción visible está correctamente marcada como inglés; el marcado lang no reemplaza la transcripción.
9. Ejecutar un escaneo automatizado del HTML final y una revisión manual de ejemplos mixtos.
10. Revisar la jerarquía de encabezados en el HTML servido (sin saltos de nivel), nombres accesibles de enlaces/controles y orden lógico de foco al recorrer teclado; comprobar que el tema Moodle no reordena ni oculta elementos.

**Aprobado cuando:** las partes inglesas se identifican programáticamente en todo el contenido y un lector de pantalla cambia las reglas de pronunciación correctamente, sin alterar el idioma de la interfaz española.

**Estado:** Not run. No cambiar el idioma predeterminado ni editar contenido de producción.


### E2E-49 — Ajustes razonables y acceso a Listening de alto impacto

Ejecutar en staging con cuentas ficticias/escenarios autorizados y revisión de accesibilidad; no usar expedientes médicos ni datos sensibles reales.

1. Documentar el propósito exacto del Listening final y qué competencia pretende medir.
2. Confirmar que el audio se reproduce con controles operables por teclado/lector de pantalla, que existe descripción clara del propósito y que el alumno puede reportar fallo técnico antes de consumir su intento.
3. Verificar que no se muestra una transcripción con respuestas durante el intento ordinario; no invalidar el examen publicando el diálogo.
4. Revisar con especialistas de accesibilidad y autoridad académica una vía equivalente para personas que no pueden percibir audio o necesitan ajuste razonable; definir si corresponde prueba alternativa, ajuste de presentación/tiempo, reprogramación, exclusión justificada o mecanismo externo equivalente.
5. Asegurar que la alternativa conserva la intención de evaluación cuando sea posible y no expone la clave ni regala el contenido. Documentar qué competencia se mide y cómo se interpreta el resultado.
6. Probar el proceso de solicitud y decisión sin registrar diagnóstico de salud innecesario: quién recibe, quién aprueba, plazo, confidencialidad, comunicación y apelación.
7. Comprobar incidentes técnicos: si el audio no carga o se interrumpe, el alumno debe poder reportarlo y solicitar la respuesta institucional antes de agotar/invalidar el único intento.
8. Verificar que el procedimiento aplica por igual a A1–C2 y no penaliza conectividad/equipo que no forman parte de la habilidad auditiva.

**Aprobado cuando:** existe política de acceso y ajuste razonable firmada, el audio es operable, las contingencias preservan el intento y existe una alternativa válida aprobada sin revelar el contenido evaluado.

**Estado:** Not run. No cambiar el examen ni registrar datos sensibles reales.


**Extensión E2E-48:** repetir el recorrido con dos perfiles ficticios (preferencia de interfaz es y en). Comprobar que el HTML conserva el idioma de cada fragmento independientemente del idioma de la interfaz: instrucciones y traducciones en lang=es; diálogos, lecturas, opciones y ejemplos en lang=en. El cambio de idioma de interfaz no debe alterar el idioma programático de los contenidos.


### E2E-50 — Accesibilidad del mapa espacial del Listening final B2

Ejecutar en staging con estudiante ficticio, lector de pantalla y teclado.

1. Abrir el examen B2 y confirmar que el audio Northbridge está en Q01 y el mapa espacial en Q03.
2. Comprobar que el mapa visual se presenta correctamente y que el texto/árbol accesible identifica el recurso como mapa del nivel de entrada y corredor.
3. Comprobar que existe una descripción lineal de la geometría: entrance bottom-centre; Room 1 bottom-left; Room 2 bottom-right; Room 4 halfway-left; Room 5 halfway-right; Room 3 at the far end facing the entrance.
4. Confirmar que la descripción textual no informa qué función corresponde a cada habitación (Reception, Cafeteria, Library, Computer Room, Quiet Study Room); estas asociaciones deben provenir del audio.
5. Recorrer el audio y mapa mediante teclado/lector de pantalla, verificando orden y orientación sin necesidad de inspeccionar visualmente las celdas vacías.
6. Probar que un estudiante puede combinar la descripción espacial accesible con el audio para responder Q03; comprobar que la alternativa no regala la respuesta.
7. Confirmar que la descripción tiene encabezado, relación programática con el mapa y lectura en el orden correcto; comprobar escritorio/móvil.
8. Verificar que la versión accesible conserva el mismo nivel de dificultad y no altera las claves ni el resto de los reactivos.

**Aprobado cuando:** la geometría del mapa se percibe de manera equivalente por vía visual y textual, la descripción no revela las correspondencias del audio y el alumno puede completar la tarea con teclado/lector de pantalla.

**Estado:** Not run. No editar el cuestionario activo.


### E2E-52 — Correspondencia de fuentes B2 U24 y C2 U32

1. Abrir B2 U24 en staging y cotejar página, audio, reading, chart y 12 reactivos.
2. Confirmar que Q10/Q11 dependen de un aviso de piscina y una política de recepción que no aparecen en la página o audio.
3. Decidir si se incorpora un aviso accesible en texto, con los datos exactos (horario de piscina y límite de salida), o si se sustituyen ambos reactivos por preguntas basadas en las fuentes presentes.
4. Abrir C2 U32 y cotejar audio y reading de bienestar/aislamiento con Q06–Q08.
5. Confirmar que la encuesta de confianza en noticias y porcentaje de consulta de fuentes aparece en C1 U27, no en C2 U32.
6. Reemplazar Q06–Q08 de C2 U32 por reactivos basados en el audio/reading de bienestar, o incorporar un estímulo C2 específico aprobado; no utilizar la encuesta de C1 sin una decisión curricular expresa.
7. Revisar el número total de reactivos, distribución de objetivos, claves, feedback y correspondencia con nivel.
8. Completar la matriz de 432 preguntas con ID, unidad, objetivo, fuente exacta, respuesta justificable y feedback.
9. Comparar las preguntas después de importar a staging; probar que cada respuesta pueda derivarse del recurso que ve/escucha el estudiante.
10. Confirmar que B2 U19 y C1 U27 conservan sus reactivos válidos de origen tras corregir sus unidades desplazadas.

**Aprobado cuando:** no hay reactivos que dependan de un aviso/audio/reading ausente o perteneciente a otra unidad, la fuente está accesible, y la matriz completa está revisada y firmada.

**Estado:** Not run. No modificar bancos del campus activo.


### E2E-53 — Validez de preguntas True/False/Not Given y calidad de Not Given

1. Inventariar todos los reactivos True/False/Not Given de A1–C2 y registrar nivel, unidad, pregunta, clave y fuente.
2. Para cada True, citar la frase/dato que confirma la afirmación; para cada False, citar el dato que la contradice.
3. Para cada Not Given, comprobar que el referente sí aparezca en el texto y que el texto ni confirme ni contradiga la afirmación.
4. Reemplazar B1 U18 “Mr Adams is retired” por una afirmación sobre un personaje que sí aparezca en el reading, cuyo dato no esté indicado.
5. Revisar que el feedback explique la relación entre la afirmación y el texto, sin revelar o sugerir una inferencia externa.
6. Probar el formato real en Moodle: opciones seleccionables, calificación, feedback, puntos, barajado y registro de intento.
7. Asegurar que preguntas con fuente desplazada ya registradas (C1 U25/C2 U32) no se interpreten como defectos de T/F aislados sin reparar el contenido de la unidad.
8. Registrar matriz item→evidencia textual→respuesta→explicación y solicitar revisión de segundo lector.

**Aprobado cuando:** cada afirmación está clasificada correctamente; Not Given utiliza un referente conocido y no requiere conocimiento externo; el alumno puede seleccionar el estado y recibe feedback justificable.

**Estado:** Not run. No cambiar bancos de producción.


### E2E-54 — Blueprint, sección y clasificación de preguntas finales

1. Para A1–C2 registrar para las 15 preguntas de cada examen una clasificación única: Listening, Reading (incluye gráficos) o Language use.
2. Confirmar A1/A2/B1: Q1–5 Listening, Q6–10 Reading, Q11–15 Language use.
3. Confirmar B2: Q1–5 Listening, Q6–8 Reading, Q9–15 Language use; solicitar ratificación del reparto 5/3/7 si no existe blueprint aprobado.
4. C1: revisar Q6–Q8 sobre el pasaje y Q15 sobre tabla de visitas/online borrowing. Q15 debe clasificarse como Reading/data o reescribirse; no puede quedar dentro del encabezado Language use Q9–15.
5. C2: revisar Q5–Q7 sobre pasaje y Q15 sobre gráfico estacional. Q15 debe clasificarse como Reading/data o reescribirse; no puede quedar dentro del encabezado Language use Q8–15.
6. Comprobar que los encabezados visibles, instrucciones de prueba, banco, blueprint, feedback y reportes usan la misma clasificación por ítem.
7. Confirmar que el pasaje/tabla aparece antes de la pregunta que depende de ella o que se ofrece una instrucción clara de volver al material.
8. Probar con un estudiante ficticio en staging la experiencia completa, incluidos dispositivos móviles, y comprobar que no hay solapamiento ni instrucciones contradictorias.
9. Aprobar un blueprint que declare cantidad, peso y propósito de los ítems por habilidad; no inferir un reparto 5/5/5 sin acta.

**Aprobado cuando:** cada pregunta tiene una sola habilidad asignada, los encabezados cubren exactamente los números definidos, las fuentes son visibles y el reparto corresponde al blueprint aprobado.

**Estado:** Not run. No editar encabezados o quizzes de producción.


### E2E-55 — Ponderación efectiva por habilidad en exámenes A1–C2

1. Leer la pregunta importada de cada examen y confirmar defaultmark=1 para los 15 reactivos; revisar que el constructor no asigna ponderación individual distinta.
2. Calcular la distribución de reactivos por bloque tras corregir las clasificaciones de Q15 en C1/C2:
   - A1/A2/B1: 5 Listening, 5 Reading, 5 Language use.
   - B2: 5 Listening, 3 Reading, 7 Language use.
   - C1: 5 Listening, 4 Reading, 6 Language use.
   - C2: 4 Listening, 4 Reading, 7 Language use.
3. Confirmar que la nota se escala desde una suma máxima de 15 marcas y un único gradepass global de 75/100.
4. Confirmar que no existen grade items/subnotas automáticas separadas por habilidad.
5. Obtener el acta académica que aprueba conteos, ponderación efectiva y finalidad de cada habilidad por nivel.
6. Si el comité decide ponderaciones distintas, comprobar que Moodle aplica la regla prevista, las preguntas quedan clasificadas correctamente y la suma máxima/grado de aprobación se actualiza sin errores.
7. Si decide subnotas o mínimos por habilidad, probar perfiles frontera y su interacción con el corte global (ver E2E-41).
8. Comprobar que los informes a estudiantes/docentes no afirman equivalencia de dominio por habilidad que el instrumento no calcula.
9. Documentar el blueprint aprobado, versión, número de reactivos, defaultmark, pesos y regla de recuperación.

**Aprobado cuando:** el blueprint formal y la ponderación efectiva coinciden, cada pregunta tiene una única habilidad, Moodle reproduce la regla y el informe al alumno describe exactamente lo que se ha medido.

**Estado:** Not run. No cambiar pesos, gradepass ni exámenes de producción.


### E2E-56 — Correspondencia de Writing final B2 con la rúbrica

1. Cargar en staging la consigna final B2 tal como la ve el estudiante: introducción + un párrafo central, 120–150 palabras, 12 minutos.
2. Confirmar que la rúbrica activa tiene cuatro criterios B2 y que el descriptor superior de Task response exige una respuesta plenamente desarrollada, balanceada y persuasiva.
3. Preparar muestras ancla que cumplan exactamente la consigna (sin conclusión ni segundo párrafo) y calificarlas con la rúbrica actual por dos docentes.
4. Comprobar si un estudiante que cumple cada instrucción puede alcanzar una puntuación alta en task response/organisation sin añadir elementos que no se solicitaron.
5. Simular la alternativa de ensayo completo (introducción, dos argumentos/desarrollo y conclusión) con longitud/tiempo ratificados; verificar que el producto permita demostrar el descriptor superior.
6. Obtener decisión escrita del Comité Académico: tarea parcial con descriptor adaptado o ensayo completo con tiempo suficiente.
7. Probar la nueva versión en staging con doble calificación ciega y comparar acuerdo, tiempo, calidad, abandono y equidad.
8. Confirmar que feedback y criterios explican al estudiante qué contenido se evalúa y que no se penaliza omitir partes no exigidas.

**Aprobado cuando:** la tarea y el descriptor superior describen el mismo producto, las muestras ancla demuestran la posibilidad de evidenciar el máximo criterio y la regla ha sido aprobada y pilotada.

**Estado:** Not run. No modificar la tarea o rúbrica B2 de producción sin aprobación.



### E2E-51 — Diferenciación de interlocutores y consistencia de voces sintéticas

Ejecutar en staging sobre los 46 MP3 de práctica existentes; no se requiere API ni servicio de pago.

1. Revisar los seis scripts locales de audio y registrar voz base, dialecto, pitch, velocidad, amplitud y regla de asignación por hablante.
2. Confirmar que A1–B1 usan en-us y B2–C2 en-gb, y que cada guion conserva una identidad estable para los personajes durante el diálogo.
3. Confirmar si los hablantes A/B/C son distinguibles más allá del pitch; en los guiones con tres hablantes, comprobar especialmente que B y C no reciban el mismo perfil.
4. Escuchar muestras de los MP3 renderizados en escritorio y móvil para evaluar inteligibilidad, naturalidad, ritmo, pausas, artefactos y consistencia entre turnos.
5. Probar con un grupo piloto ficticio si un estudiante puede identificar correctamente quién habla y seguir turnos de 2 y 3 interlocutores sin leer la transcripción.
6. Mantener explícito que las voces son sintéticas, no grabaciones humanas ni muestra de diversidad auténtica de acentos.
7. Explorar en staging perfiles locales alternativos disponibles, solo si existen en el entorno; asignar perfil estable por hablante sin hacer depender la mejora de un proveedor comercial.
8. Comprobar que la transcripción coincide con el MP3 final y que cada voz diferenciada se presenta con el mismo orden de líneas en la transcripción accesible.
9. Documentar los perfiles por nivel, los guiones probados, la comprensión observada y las limitaciones del método.

**Aprobado cuando:** cada interlocutor dentro de un diálogo es distinguible de forma consistente, los turnos se comprenden sin apoyo obligatorio de la transcripción, el audio sigue siendo inteligible al nivel indicado y la limitación de voz sintética queda descrita correctamente.

**Estado:** Not run. No añadir servicios pagos ni cambiar MP3 de producción sin aprobación.
