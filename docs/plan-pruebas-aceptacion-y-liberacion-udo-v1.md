# Plan de pruebas de aceptación y liberación — UDO Moodle

**Versión:** 1.1  
**Fecha de corte de evidencia:** 17 de diciembre de 2026  
**Rama:** `qa/acceptance-closeout-2026-12-17`  
**Estado:** plan de QA; no es evidencia de ejecución ni autorización de publicación.

## 1. Propósito y reglas de seguridad

Este plan convierte los requisitos de cierre del campus en pruebas reproducibles. Se aplica primero en un entorno de prueba aislado. No se debe restaurar una copia encima de producción, crear cuentas reales de estudiantes para ensayos, emitir certificados de prueba con datos reales ni activar compras/planes/servicios sin autorización expresa.

La producción observada tiene Moodle y PostgreSQL en estado online, una réplica activa por servicio, volúmenes persistentes montados y cero alertas críticas o advertencias en el chequeo del 17/12/2026. El despliegue activo de Moodle corresponde al commit `95adba103ac3472f0f61ab65f1ef453712ff624e`. No había cambios pendientes en Railway.

## 2. Evidencia disponible y límites

| Área | Evidencia observada | Lo que todavía no demuestra |
|---|---|---|
| Ejecución | Moodle y PostgreSQL Online; 1/1 réplicas; sin fallos recientes ni alertas | Disponibilidad continua fuera de la ventana observada |
| Persistencia | `moodle-volume` en `/var/moodledata`; `postgres-volume` en `/var/lib/postgresql/data` | Restauración funcional a partir de copia |
| Backups de aplicación | Siete subidas al bucket `Backups`, del 11 al 17/12/2026, de 3,1 a 14 MB | Integridad del archivo descargado y restauración en entorno separado |
| Errores HTTP | Sin respuestas 5xx en la consulta de logs realizada anteriormente | Pruebas completas de navegación, autenticación y carga |
| Niveles de inglés | Scripts A1–C2 ejecutaron verificaciones de integridad en el último arranque del 15/12/2026 | Validación humana del currículo, medición MCER y aceptación por estudiantes/docentes |
| Certificados | Actividad Custom Certificate y gate de autorización académica configurados para seis niveles | Emisión/validación de extremo a extremo y autorización jurídica/académica |
| Acceso | Autorregistro público deshabilitado y acceso invitado oculto, según logs de configuración | Pruebas reales con cuenta estudiante/docente independiente |
| Costos | No se modificó el plan ni se compraron servicios en esta revisión | La consulta de uso/costos de Railway no estaba habilitada; no se ha certificado el costo facturado |

## 3. Pruebas críticas de aceptación

### QA-01 — Recuperación del progreso entre sesiones y dispositivos
**Prioridad:** bloqueante.

1. Crear una cuenta de prueba no privilegiada, con rol Estudiante, en un entorno aislado.
2. Matricularla en un curso de prueba y completar una actividad con evidencia persistida (por ejemplo, un cuestionario enviado y calificado).
3. Cerrar sesión; abrir una sesión limpia en otro navegador/dispositivo e iniciar sesión con la misma cuenta.
4. Confirmar que la actividad conserva estado, nota, intentos, fecha y porcentaje de finalización; no debe aparecer como pendiente ni exigir repetición.
5. Repetir con una tarea escrita enviada y calificada por un docente de prueba.
6. Repetir después de cerrar/abrir navegador y borrar datos locales del sitio. La fuente del estado debe ser Moodle/servidor, no el almacenamiento local del navegador.
7. Interrumpir un intento de cuestionario durante su ejecución y comprobar que las respuestas efectivamente guardadas se recuperan, sin inventar como confirmadas las respuestas que no llegaron al servidor.
8. Verificar que la fecha, intento y nota originales no se duplican ni se reinician al cambiar de dispositivo.

**Aprobación:** todas las evidencias siguen registradas y son coherentes en ambos dispositivos. Cualquier pérdida, duplicación de intento o regresión bloquea el lanzamiento.

### QA-02 — Reanudación multimedia y conectividad
**Prioridad:** alta.

1. Abrir una lección con audio/video de prueba y comprobar que el reproductor funciona en escritorio y móvil.
2. Registrar el comportamiento real de posición/reanudación; no asumir que una visita a la página equivale a completar la escucha o el video.
3. Interrumpir la conexión antes y después de enviar una actividad. Distinguir explícitamente contenido no guardado de evidencia confirmada por el servidor.
4. Volver a conectarse y comprobar que la actividad enviada no se repite y que la parte no enviada se identifica como pendiente.
5. Reproducir 45–60 segundos, salir y reingresar con la misma cuenta desde otro dispositivo; confirmar que Moodle recupera la última posición **confirmada en servidor**.
6. Cuando exista una posición previa, comprobar que se ofrece reanudar o empezar desde cero; elegir inicio y confirmar que el servidor actualiza la posición a cero.
7. Reproducir mientras la consulta inicial aún está pendiente; al llegar una respuesta con progreso previo, el reproductor debe pausar y presentar la elección, sin sobrescribir el registro anterior.
8. Fallar la consulta por falta de red, recuperar conexión y comprobar que la consulta se reintenta.
9. Pausar o buscar una posición mientras un guardado está en curso; el último cambio debe guardarse después sin sobrescribir una versión más reciente.
10. Adelantar manualmente el control hasta el final sin escuchar; comprobar que no se registra Listening completado por ese salto ni por abrir la página.
11. Cambiar la versión del archivo y comprobar que una posición antigua no se aplica fuera de rango.

**Aprobación:** una reproducción/visita no produce aprobación de examen; solo una evidencia válida y registrada completa la evaluación. La posición multimedia se recupera desde servidor y no depende exclusivamente de cookies o almacenamiento del navegador.

El prototipo `local_udo_mediaresume` existe en la rama QA, pero no está instalado. Antes de ejecutar estas pruebas debe pasar `plugins/local/udo_mediaresume/tests/lint.sh`, verificarse que el AMD de `amd/build` es el artefacto realmente compilado por Grunt (el actual es solo un espejo del fuente) y comprobarse su instalación en un Moodle 5.2.6 de pruebas. La validación de URL debe rechazar un archivo homónimo de otro `contextid`. El resultado de la prueba solo puede marcarse PASS con evidencia del navegador y del registro servidor; la presencia del código no cuenta como ejecución.

### QA-03 — Separación de roles y mínimo privilegio
**Prioridad:** bloqueante.

Probar al menos cuentas independientes de Superadministrador, Administrador, Docente/Revisor y Estudiante. El usuario administrador del sitio inscrito como estudiante en los pilotos sirve para vista previa, pero no sustituye una cuenta estudiante genuina porque el privilegio global puede alterar la experiencia.

La aprobación académica final es un permiso distinto de la calificación ordinaria. El revisor no debe usar la pantalla estándar de calificación de un Assignment condicionado por finalización, porque esa disponibilidad se resuelve para el propio revisor y no para el alumno objetivo.

**Diseño de prueba de permisos:** verificar la separación entre capacidades de calificación ordinaria y una capability propia del flujo de aprobación. Los overrides `PREVENT/ALLOW` en `mod/assign:grade` no son suficientes: el revisor puede necesitar `moodle/course:ignoreavailabilityrestrictions` para abrir el Assignment, lo que le permitiría acceder antes de que el alumno complete sus requisitos. La aprobación debe ejecutarse por una cola/acción independiente que compruebe cada actividad aprobada del alumno en el servidor y rechace cualquier sign-off prematuro. Probar una misma cuenta con varios roles y confirmar que no existe una ruta alternativa de aprobación directa desde Assign.

Verificar que:

- el estudiante solo acceda a cursos matriculados y sus propias calificaciones/evidencias;
- no pueda editar cursos, ver bancos/llaves docentes, calificar ni aprobar certificados;
- el docente solo acceda a los cursos asignados y pueda calificar tareas autorizadas;
- el revisor/autoridad académica pueda registrar la aprobación final, con trazabilidad;
- las cuentas administrativas tengan MFA cuando esté disponible y no se usen para cursar ni calificar como prueba de aceptación.

**Aprobación:** ninguna cuenta obtiene funciones fuera de su matriz de permisos.

### QA-04 — Visibilidad, matrícula y admisiones
**Prioridad:** bloqueante antes de admitir estudiantes.

1. Revisar la visibilidad de los seis cursos A1–C2 y de sus categorías.
2. Probar una ventana privada sin sesión: no debe exponer recursos restringidos, bancos de preguntas, entregas, datos de alumnos ni documentos de personal.
3. Confirmar que el registro público/guest siga deshabilitado.
4. Simular creación, revisión, aprobación/rechazo y matrícula manual de una cuenta ficticia; verificar que solo el estado aprobado habilite la matrícula.
5. Verificar que A2–C2 se presenten como pilotos mientras la adopción de sus paquetes fuente siga pendiente.

**Aprobación:** los contenidos piloto no se anuncian como oferta académica aprobada; la admisión y matrícula quedan restringidas a cuentas autorizadas.

### QA-05 — Evaluaciones y calificaciones
**Prioridad:** bloqueante para certificación.

1. Confirmar que los cuestionarios de unidad requieren la nota mínima configurada.
2. Confirmar que enviar Writing no completa la actividad por sí solo: requiere rúbrica activa y calificación docente aprobatoria.
3. Confirmar que Speaking exige evidencia oral auténtica observada/evaluada; el texto-guion o la lectura de una transcripción no constituyen prueba.
4. Confirmar que el examen final tiene el número de intentos configurado, la calificación aprobatoria y opciones de revisión configuradas con los campos reales de Moodle 5.2: ninguna clave, corrección, nota ni retroalimentación se revela durante/después del intento; comprobar los valores persistidos `reviewattempt` y `review*`.
5. Comprobar la exclusión del ítem oculto de autorización académica de los totales visibles del estudiante.
6. Comprobar que la actividad de aprobación académica queda bloqueada hasta que todas las evidencias del estudiante estén completadas, y que el certificado exige todas esas actividades más el sign-off.
7. Tras ejecutar todas las reglas de calidad, revisar el resultado independiente `post-gate final-state audit`. Debe volver a leer la configuración persistida de los seis niveles y no limitarse a reutilizar los conteos de los constructores. Si existe un fallo, no liberar el nivel y conservar el detalle del registro.
8. Resolver discrepancias curriculares de GIFT, ponderaciones y criterios pendientes antes de etiquetar un nivel como listo.

**Aprobación:** cada decisión de progreso o promoción puede rastrearse a un resultado de evaluación válido, a una rúbrica y a un calificador autorizado.

### QA-06 — Certificados: bloqueo y verificación
**Prioridad:** bloqueante antes de activar emisión real.

1. Usar exclusivamente una cuenta y datos sintéticos en entorno de prueba.
2. Intentar abrir/emitir el certificado sin aprobar todos los requisitos: debe permanecer bloqueado.
3. Completar los requisitos con calificaciones aprobatorias; comprobar que Writing y Speaking tienen calificación humana válida.
4. Sin la autorización académica final de un revisor autorizado, el certificado debe seguir bloqueado.
5. Intentar aprobar desde el flujo del revisor cuando falte una evidencia del alumno: el servidor debe rechazar la solicitud aunque el revisor pueda ver la cola.
6. Confirmar que no exista una vía alternativa para registrar el 100/100 desde la pantalla Assignment estándar.
7. Con autorización válida, comprobar PDF, nombre, nivel, fecha, código único, QR y verificación pública del código.
8. Verificar que la actividad sea visible tras cumplir las condiciones y que la primera página del PDF tenga emisor, título, nombre del estudiante, nivel, fecha, código de verificación, QR y declaración de alcance institucional.
9. Verificar que no se divulguen listas de estudiantes ni datos de certificados ajenos.
10. Confirmar que el texto indique que acredita finalización institucional y no equivale a título oficial, acreditación MCER, IELTS o TOEFL.

**Aprobación:** no hay emisión prematura, no hay código duplicado y cada certificado puede verificarse sin exponer información innecesaria.

### QA-07 — Copia y restauración
**Prioridad:** bloqueante para continuidad.

1. Descargar una copia reciente desde el bucket a un entorno de prueba protegido.
2. Verificar que el archivo se puede listar/abrir, que contiene el dump PostgreSQL y `moodledata`, y que no está vacío o truncado.
3. Restaurar en un entorno aislado con base de datos y volumen separados; nunca sobre producción durante la aceptación.
4. Comprobar inicio de sesión de cuentas ficticias, cursos, actividades, archivos, notas, intentos y finalización.
5. Ejecutar las tareas de cron y revisar logs; documentar tiempo de recuperación y cualquier limitación.
6. Repetir una restauración con la copia anterior para probar un punto de recuperación alterno.

**Aprobación:** restauración exitosa, conteos y evidencias consistentes y acta de prueba archivada. La existencia de un archivo subido por sí sola no cumple esta prueba.

### QA-08 — Seguridad, privacidad y accesibilidad
**Prioridad:** alta/bloqueante según el hallazgo.

Revisar TLS, recuperación de contraseña, MFA, sesiones, límites de intentos, permisos de archivos, segregación de datos, exportación y eliminación, políticas de retención, tratamiento de datos sensibles, subtítulos/transcripciones, navegación por teclado, contraste, lector de pantalla y uso móvil.

**Aprobación:** hallazgos críticos resueltos y controles/documentos aprobados por el responsable competente.

### QA-09 — Migración de paquetes fuente y bancos de preguntas
**Prioridad:** bloqueante antes de declarar un nivel íntegramente migrado.

1. Fijar para cada una de las 36 unidades el paquete fuente aprobado, versión, responsable y hash de cada archivo.
2. Construir un crosswalk entre cada ID de actividad fuente y su recurso/actividad Moodle. Separar páginas, lecturas, tareas, rúbricas, cuestionarios, audios, visuales y anexos de docente.
3. Importar una copia de cada banco GIFT únicamente en un curso de prueba aislado; verificar conteos, IDs, categorías, codificación UTF-8, respuestas correctas, alternativas aceptadas, feedback y ausencia de duplicados.
4. Reconciliar por ID el banco fuente con las preguntas ya creadas por los constructores. No importar a ciegas un GIFT que duplique o reemplace preguntas que tengan intentos.
5. Resolver las discrepancias documentadas: A1.1/A1.3; umbrales alternativos en LEEME; estructura GIFT B2.2; consigna oral B2.3; discrepancias de etiquetas, IDs y ponderaciones B2; sumas `grade_or_weight` C1.1–C1.3; clasificación de B2.7–B2.10 como material suplementario u optativo.
6. Comprobar que los medios de Listening/Speaking tienen archivo reproducible, transcripción coincidente, derechos/licencia, checksum, revisión editorial, alojamiento autorizado y funcionamiento móvil/escritorio. Un guion de texto o audio sintético de práctica no completa este control.
7. Verificar que las claves de respuestas, rúbricas docentes, notas de profesor y material reservado no sean visibles desde una cuenta estudiante.

**Aprobación:** 36 unidades con versión fuente y crosswalk completos; cada elemento requerido tiene estado aprobado/importado/probado o una excepción formal aprobada. Las discrepancias no resueltas mantienen la unidad en HOLD. Un conteo de archivos o un GIFT estructuralmente válido no demuestra calidad pedagógica ni adopción institucional.

### QA-10 — Instalación y aceptación del plugin de reanudación multimedia
**Prioridad:** bloqueante para declarar reanudación multimedia disponible.

1. Ejecutar `bash plugins/local/udo_mediaresume/tests/lint.sh` en un entorno de desarrollo con PHP, Node y Python.
2. Instalar el plugin en un Moodle 5.2.6 aislado; comprobar XMLDB, descubrimiento de servicios y carga del AMD compilado mediante Grunt.
3. Probar consulta/guardado con estudiante autenticado y denegación con invitado, usuario sin matrícula/acceso o actividad oculta.
4. Confirmar que un audio se reanuda en otro dispositivo desde la última confirmación y que un recurso con hash distinto no hereda una posición anterior.
5. Simular dos dispositivos con versión obsoleta: el servidor debe devolver conflicto y conservar la última versión confirmada.
6. Interrumpir la red durante la reproducción: la interfaz debe distinguir el último guardado confirmado de cualquier avance local no confirmado; recuperar conexión y probar el reintento.
7. Cuando exista un avance previo, elegir **Reanudar** y confirmar que usa la última posición. Elegir **Empezar desde el inicio** y comprobar que el servidor confirma la posición cero.
8. Probar un avance guardado dentro de los últimos 1,5 segundos del archivo: la interfaz debe ofrecer reproducir desde el inicio y no saltar a un final inmediato.
9. Pausar o buscar una posición mientras hay un guardado en curso; la última posición debe enviarse una vez termine la petición actual, sin bucle de reintentos ni sobrescritura de una versión más nueva.
10. Iniciar la reproducción mientras la consulta inicial de progreso sigue pendiente: si se encuentra un avance anterior, el reproductor debe pausar y presentar la elección sin sobrescribir el registro.
11. Adelantar el reproductor hasta el final sin escuchar: no debe generar calificación ni completar una actividad de Listening.
12. Exportar y borrar el progreso por Privacy API y verificar que no se borren calificaciones ni intentos nativos de Moodle.

**Aprobación:** instalación limpia, pruebas de seguridad/privacidad, conectividad y dos dispositivos superadas, con logs y evidencias archivadas. La creación del plugin o una prueba de sintaxis no constituye aceptación funcional. El plugin sigue en Alpha y no está instalado en producción.

### QA-11 — Flujo server-side de Revisor académico, marcador manual y revocación pública
**Prioridad:** bloqueante para emitir certificados.

El prototipo `local_udo_certreview` está en Alpha y solo en esta rama QA. No se considera instalado ni probado hasta ejecutar Moodle 5.2.6 aislado.

1. Instalar el plugin y comprobar XMLDB, capability `local/udo_certreview:approve`, observadores de eventos y tarea programada.
2. Crear una cuenta estudiante, una cuenta docente y una cuenta Revisor académico independientes. Asignar la capability únicamente al Revisor en el curso correspondiente; comprobar que docente ordinario y estudiante no ven ni invocan la acción.
3. Verificar que el marcador `UDO-ENG-[nivel]-CERT-APPROVAL` es un Page oculto, sin nota, con finalización manual y criterio de curso; el botón nativo de finalización debe estar prohibido para todos los roles actuales.
4. Crear un rol Moodle adicional después de configurar el marcador. La inspección debe fallar cerrada hasta que el gate aplique `moodle/course:togglecompletion = PROHIBIT` a ese nuevo rol.
5. Intentar aprobar sin una actividad, intento real de Quiz, calificación aprobatoria, entrega escrita, rúbrica activa/completa, comentario estructurado de Speaking, disponibilidad o criterio de finalización. El servidor debe rechazar cada caso.
6. En Writing, modificar el texto después de calificar y comprobar que una nota/rúbrica de un intento anterior no aprueba la entrega actual. Confirmar que la nota guardada coincide con el cálculo de Moodle de la rúbrica activa y que el texto/entrega no fue editado después de la calificación o rúbrica.
7. En Speaking, usar un evaluador incorrecto, fecha futura, duración inválida o comentario vacío; todos deben bloquear la aprobación. Con observación válida, el evaluador indicado debe coincidir con el grader autenticado.
8. Intentar autoaprobar y certificar una cuenta que posea la capability de Revisor o de calificación ordinaria. Debe rechazarse como estudiante candidato.
9. Manipular el POST, invocar directamente la URL y repetir dos aprobaciones en paralelo. Sin capability, sesskey, evidencia server-side y lock, no debe producirse un sign-off.
10. Completar todas las evidencias y registrar una aprobación válida. Confirmar la identidad/fecha/decisión/política, secuencia, huella SHA-256, referencia a la decisión anterior y actualización del marcador mediante `completion_info::update_state()`.
11. Cambiar una nota, entrega, intento, rúbrica o disponibilidad después de aprobar. Los eventos Moodle deben invalidar el marcador y registrar una revocación; el cron de 15 minutos debe reconciliar los cambios no cubiertos por evento.
12. Intentar emitir un Custom Certificate sin aprobación vigente o después de una revocación. El observador `issue_created` debe eliminar el registro de emisión no autorizado.
13. Revocar una constancia ya emitida: comprobar que el repositorio oficial `issue_repository` elimina su fila `customcert_issues`, dispara el evento de borrado en revocación manual y que el verificador público rechaza el código antiguo. Una copia PDF ya descargada no puede retirarse físicamente.
14. Si el marcador reaparece completado tras una revocación, el cron debe devolverlo a incompleto incluso cuando no exista una fila residual de certificado.
15. Ejecutar exportación y eliminación de datos personales. Borrar como estudiante debe retirar el código público y el expediente del estudiante; borrar como revisor no debe borrar expedientes de otros alumnos.
16. Simular dos revisores concurrentes, un evento de emisión concurrente y un cambio simultáneo de nota. No debe quedar ningún código público válido para una decisión revocada.

**Aprobación:** ningún usuario puede conceder el sign-off desde una calificación estándar o un toggle manual. Solo la acción local de Revisor, validada en servidor y con evidencias actuales, puede completar el marcador. Los cambios posteriores deben revocar el código público. Pruebas completas en Moodle 5.2.6 aislado, con logs y evidencia del verificador.

## 4. Gate de liberación

No declarar el campus listo para estudiantes externos ni habilitar una certificación real hasta que estén aprobados y evidenciados todos los siguientes puntos:

- [ ] QA-01 — recuperación del progreso en dos dispositivos.
- [ ] QA-02 — reanudación multimedia y conectividad.
- [ ] Progreso de audio/video guardado en servidor y reanudado en otro dispositivo; apertura de página no equivale a Listening completado.
- [ ] QA-03 — permisos con cuentas independientes.
- [ ] QA-04 — visibilidad, admisión y matrícula.
- [ ] QA-05 — evaluación y calificación trazables.
- [ ] Auditoría `post-gate final-state audit` ejecutada y aprobada para A1–C2.
- [ ] El permiso de aprobación final está limitado al Revisor académico autorizado; el docente ordinario no puede otorgar el sign-off.
- [ ] QA-06 — bloqueo y verificación de certificados.
- [ ] QA-07 — restauración aislada desde copia real.
- [ ] QA-08 — seguridad, privacidad y accesibilidad.
- [ ] QA-09 — paquetes fuente, crosswalk, bancos GIFT y medios reconciliados para las 36 unidades.
- [ ] QA-10 — plugin de reanudación multimedia instalado y probado en Moodle aislado.
- [ ] QA-11 — flujo de Revisor académico server-side, marcador manual, invalidación automática de evidencias y revocación del código público probados en Moodle aislado.
- [ ] Los códigos de Custom Certificate de una decisión revocada o de una emisión sin aprobación no verifican públicamente; las copias PDF descargadas quedan fuera del alcance de revocación física.
- [ ] Adopción formal de cada paquete curricular y verificación de derechos de uso.
- [ ] Aprobación de reglas de evaluación, rúbricas, ponderaciones, apelación y personal evaluador.
- [ ] Verificación jurídica de titular, ruta educativa y alcance de las constancias/certificados.
- [ ] Aprobación escrita de cualquier gasto o compromiso financiero; por defecto, no contratar ni cambiar planes.

## 5. Hallazgo a resolver antes de la siguiente prueba

Los seis cursos A1–C2 aparecen configurados con `visible=1`. El autorregistro público está deshabilitado y el acceso invitado oculto, pero eso no sustituye la prueba de acceso con sesión anónima y con cuenta de estudiante. A2–C2 están descritos en los expedientes internos como pilotos con adopción curricular pendiente. Se debe verificar la exposición pública y la matrícula restringida antes de convocar estudiantes.

## 6. Registro de ejecución

| ID de prueba | Ejecutor | Entorno | Fecha | Evidencia (captura/log/exportación) | Resultado | Incidencias |
|---|---|---|---|---|---|---|
| QA-01 | Pendiente | Staging aislado | Pendiente | Pendiente | No ejecutada | — |
| QA-02 | Prototipo `local_udo_mediaresume` en QA; ejecución pendiente | Staging aislado | Pendiente | Pendiente | No ejecutada | No instalado; AMD build aún no compilado; audio de Quiz fuera del alcance de v1 |
| QA-03 | Pendiente | Staging aislado | Pendiente | Pendiente | No ejecutada | — |
| QA-04 | Pendiente | Staging aislado | Pendiente | Pendiente | No ejecutada | — |
| QA-05 | Pendiente | Staging aislado | Pendiente | Pendiente | No ejecutada | — |
| QA-06 | Pendiente | Staging aislado | Pendiente | Pendiente | No ejecutada | — |
| QA-07 | Pendiente | Staging aislado | Pendiente | Pendiente | No ejecutada | — |
| QA-08 | Pendiente | Staging aislado | Pendiente | Pendiente | No ejecutada | — |
| QA-10 | Prototipo en QA; ejecución pendiente | Moodle 5.2.6 aislado | Pendiente | Pendiente | No ejecutada | El código no está instalado ni validado en runtime |

## 7. Fuentes internas revisadas

- `README.md`: arquitectura, cron, backups, restore y operación.
- `Dockerfile`, `config.php`, `railway-entrypoint.sh`: runtime y arranque.
- `moodle-backup`, `moodle-restore`: copia y restauración de la base de datos y `moodledata`.
- `udo-configure.php`: identidad UDO, ajustes generales, categorías y orquestación de cursos.
- `udo-english-a1.php` y `udo-english-a2.php` a `udo-english-c2.php`: construcción y comprobaciones de los niveles.
- `udo-english-certification-quality.php`: umbrales y finalización basada en calificaciones.
- `udo-english-certificates.php`: requisitos de finalización y autorización académica.
- `docs/registro-riesgos-decisiones-udo.md`: decisiones y riesgos pendientes.
- `docs/auditoria-persistencia-y-reanudacion-progreso-udo-2026-12-17.md`: persistencia nativa y brecha de reanudación multimedia.
- `docs/auditoria-paquetes-b2-udo.md`, `docs/auditoria-paquetes-c1-udo.md` y matrices de trazabilidad: bloqueos curriculares y de importación.

**Nota:** este plan se añade en una rama separada para revisión. No cambia `main`, no actualiza Railway y no modifica la base de datos de producción.
