# Auditoría de persistencia y reanudación del progreso — Universidad del Oriente

**Fecha:** 17 de diciembre de 2026  
**Rama:** `qa/acceptance-closeout-2026-12-17`  
**Producción revisada:** Moodle 5.2.6, commit `95adba103ac3472f0f61ab65f1ef453712ff624e`  
**Alcance:** revisión estática de configuración, constructores de cursos y recursos multimedia. No se inició sesión como alumno ni se hizo una prueba real entre dispositivos.

## 1. Dictamen

**La base de progreso de Moodle es persistente, pero la reanudación exacta de multimedia no está implementada ni demostrada.**

La configuración conecta Moodle a PostgreSQL mediante variables del servicio y mantiene `$CFG->dataroot = '/var/moodledata'`. En Railway hay un volumen persistente montado en `/var/moodledata` y un servicio PostgreSQL con su propio volumen. Por lo tanto, el proyecto tiene almacenamiento persistente en servidor para los registros Moodle y archivos.

Sin embargo, una actividad puede aparecer completada sin que el sistema haya registrado un consumo significativo del audio. Las actividades actuales usan páginas Moodle con reproducción HTML5 y finalización basada en vista; no se encontró código que capture posición, tiempo reproducido o progreso del reproductor y lo sincronice con Moodle.

No se debe afirmar que un estudiante puede reanudar un audio o video exactamente donde quedó al cambiar de navegador/dispositivo hasta implementar y probar ese mecanismo.

## 2. Lo que sí queda persistido por Moodle

| Tipo de evidencia | Almacenamiento esperado | Estado de configuración/código |
|---|---|---|
| Intentos y respuestas de cuestionarios | Base PostgreSQL de Moodle | Actividades Quiz nativas; intentos se administran en Moodle. Prueba de interrupción y recuperación pendiente |
| Calificaciones | Libro de calificaciones en PostgreSQL | Gates de nota y rúbricas configurados; auditoría post-gate en QA, todavía sin ejecución en staging |
| Entregas Writing | Registros de tareas, texto y área de archivos Moodle | Entrega nativa Moodle y corrección humana; prueba de borrador/entrega y reingreso pendiente |
| Finalización de actividades/curso | Registros de finalización Moodle en PostgreSQL | Seguimiento activado; agregación ALL configurada |
| Archivos cargados por usuarios y recursos del curso | `/var/moodledata` en volumen persistente | Volumen persistente presente; restauración real pendiente |
| Sesión web | Sesiones Moodle, separadas de la evidencia académica | La configuración deja el manejador por defecto; no usar una sesión activa como prueba de progreso académico |

La persistencia de estos datos está respaldada por la arquitectura y la configuración; no sustituye una prueba de pérdida de conexión, cierre del navegador, cambio de dispositivo o restauración.

## 3. Hallazgo MED-01 — los reproductores de audio no guardan posición en servidor

Los seis constructores A1–C2 insertan audio con HTML5 nativo, usando `<audio controls preload="none">` y archivos Moodle protegidos en `@@PLUGINFILE@@`. Los textos instruyen escuchar y repetir, pero en los constructores revisados no encontré:

- eventos `timeupdate`, `pause`, `ended` o `seeking` conectados a una llamada de Moodle;
- uso de `currentTime` para recuperar la posición;
- un endpoint autenticado que guarde el progreso multimedia en PostgreSQL;
- una tabla de progreso multimedia por estudiante/actividad/recurso;
- un mecanismo de sincronización para reanudar en otro navegador o dispositivo.

Tampoco se encontraron etiquetas `<video>`, reproductores de video personalizados ni un componente de streaming con persistencia de posición en los constructores de los seis niveles. El curso actual no ofrece todavía una ruta de video con reanudación demostrada.

### 3.1 Finalización actual por vista

Los constructores crean páginas de Moodle con `completion = COMPLETION_VIEWED` y `completionview = 1`. En consecuencia, la página puede quedar marcada como vista al abrirse, aunque el alumno no reproduzca el audio hasta el final.

Esto no debe interpretarse como:
- que el audio fue escuchado;
- que se completó una actividad de Listening evaluada;
- que el estudiante alcanzó una destreza;
- que una respuesta o calificación fue aprobada.

Los cuestionarios y tareas calificadas son gates separados. Las actividades de audio actuales son práctica de apoyo; no deben convertirse en evidencia de certificación por el mero hecho de abrir una página.

**Severidad:** alta para el requisito de reanudación multimedia; no constituye por sí sola una falla de la nota o del certificado actual, ya que la disponibilidad del certificado se basa en actividades de evaluación separadas y sign-off.

## 4. Solución recomendada sin servicios externos de pago

Implementar un pequeño plugin local Moodle, por ejemplo `local_udo_mediaresume`, en el propio repositorio e imagen. No necesita una API de video comercial ni almacenamiento de terceros.

### 4.1 Diseño

1. **Identidad del recurso:** cada audio/video tendrá un identificador estable y una huella del archivo (hash/versionado). Si cambia el contenido, la posición anterior se marca como obsoleta y se reinicia de forma explícita.
2. **Registro servidor:** tabla propia `local_udo_media_progress` con `userid`, `courseid`, `cmid`, identificador/hash del recurso, `position_ms`, `duration_ms`, segundos reproducidos acumulados, estado, `timemodified` y versión del recurso. Índice único para usuario + actividad + recurso.
3. **Consulta de reanudación:** función externa autenticada que devuelve la última posición y versión para el usuario y recurso actuales.
4. **Guardado periódico:** eventos HTML5 `timeupdate`, `pause`, `seeked` y `ended` llaman a un endpoint Moodle autenticado con token/sesión válida. Guardar cada intervalo razonable y al pausar, sin enviar peticiones por cada milisegundo.
5. **Recuperación:** al cargar la página, consultar al servidor y continuar desde la posición guardada; ofrecer “Reanudar” o “Volver al inicio”. La fuente de verdad es el servidor, no `localStorage` o cookies.
6. **Conectividad:** si se pierde conexión, informar que la posición no está confirmada por el servidor y reintentar la consulta inicial al recuperar conexión.
7. **Conflictos y decisión de reanudación:** con un avance anterior, el alumno elige reanudar o empezar desde cero. Si una actualización está en curso, los eventos forzados de pausa/búsqueda dejan una última posición pendiente y se vacían al terminar la petición, sin bucle de reintentos ni sobrescritura del conflicto. Se puede encolar temporalmente una actualización local, pero solo queda confirmada cuando Moodle responde y la guarda.
8. **Finalización pedagógica:** no marcar completado por abrir el recurso ni por adelantar el control al final. Registrar por separado último punto, tiempo reproducido y finalización de práctica. La regla de finalización debe aprobarse por nivel y no equivale a calificación o dominio MCER.
9. **Privacidad:** guardar solo usuario, actividad, recurso y métricas mínimas; no registrar hábitos adicionales ni telemetría de terceros. Aplicar permisos, borrado/retención y auditoría.

### 4.2 Qué no debe hacer el plugin

- No confiar en cookies o almacenamiento local como única copia.
- No permitir que un salto directo al final se convierta en prueba de escucha.
- No otorgar nota aprobatoria por minutos reproducidos.
- No reemplazar los intentos Quiz, la rúbrica Writing ni la observación oral.
- No almacenar audio/video en la base de datos; los archivos permanecen en el área Moodle/volumen y la base guarda únicamente referencias y progreso.

## 5. Prototipo local creado en QA — 17 de diciembre de 2026

Se preparó el plugin Alpha `local_udo_mediaresume` bajo `plugins/local/udo_mediaresume/` en la rama de QA. El prototipo implementa:
- `db/install.xml`: tabla propia para usuario, actividad, nombre/hash del archivo, posición, duración, versión y fecha.
- `db/services.php` y clases `external`: consulta/guardado usando servicios AJAX autenticados de Moodle.
- Validación del usuario actual, permiso `mod/page:view`, visibilidad de la actividad, pertenencia del archivo al área Page y hash actual del recurso.
- Versionado optimista y bloqueo Moodle para que una actualización antigua no sobrescriba silenciosamente la posición confirmada desde otro dispositivo.
- AMD JS con pausa, progreso periódico, reanudación iniciada por el alumno y avisos de guardado/conflicto/no confirmación.
- Privacy API con metadatos, exportación y borrado.
- Artefacto AMD en `amd/build`, README y `tests/lint.sh`.

También se añadió al Dockerfile de la rama un paso para ejecutar `php -l` sobre los PHP del plugin en una futura construcción.

**Estado real:** prototipo de código en QA; no está instalado, no ha pasado por una construcción completa, no se ejecutó `tests/lint.sh`, no se llamó a los servicios AJAX desde Moodle y no hay prueba real entre dispositivos. Por lo tanto, MED-01 sigue sin aprobarse y no debe afirmarse que la reanudación esté ya disponible para estudiantes.

El prototipo guarda únicamente el último punto confirmado por el servidor. No usa `localStorage` como fuente de verdad, no marca el curso ni la actividad como completados, y no genera nota Listening. Si el navegador se cierra antes de que el servidor confirme el último intervalo, ese intervalo puede perderse; la interfaz debe mostrar solo confirmaciones reales.

[Ver el prototipo y la especificación técnica](https://github.com/serranoandresf/moodle/tree/qa/acceptance-closeout-2026-12-17/plugins/local/udo_mediaresume).

## 6. Pruebas de aceptación requeridas

| ID | Caso | Resultado esperado |
|---|---|---|
| MED-01 | Reproducir 45–60 s y salir de la página | Moodle guarda posición en servidor después de confirmar la respuesta |
| MED-02 | Cerrar sesión y volver con la misma cuenta en otro navegador | La posición se recupera desde PostgreSQL |
| MED-03 | Reanudar en un segundo dispositivo | El reproductor muestra la última posición confirmada, no una posición local del primer dispositivo |
| MED-04 | Interrumpir internet durante la reproducción | Se informa que el último guardado no está confirmado; no se inventa progreso |
| MED-05 | Volver a conectar | El guardado pendiente se sincroniza con control de versión y sin retroceder una posición más reciente |
| MED-06 | Adelantar el control al 100% sin escuchar | No se marca completado únicamente por el salto |
| MED-07 | Cambiar el archivo multimedia | La huella detecta nueva versión y no aplica una posición fuera de rango |
| MED-08 | Abrir una página sin reproducir su audio | Puede registrarse como página vista, pero no como Listening completado |
| MED-09 | Dos dispositivos reproducen el mismo recurso | Conflicto resuelto por marca de tiempo/versión; no se pisa silenciosamente el último avance confirmado |
| MED-10 | Administrador consulta una muestra | Solo ve progreso dentro de sus permisos; estudiante solo ve el suyo |
| MED-11 | Restaurar backup en entorno aislado | Se recuperan tanto los registros de progreso como los recursos referenciados |
| MED-12 | Reproducir con móvil/teclado/lector | Controles accesibles y posición sincronizada sin romper la reproducción |

## 7. Pruebas de recuperación de actividades nativas

Además de la prueba multimedia, ejecutar con cuentas ficticias:
- iniciar un Quiz, responder varias preguntas, cerrar el navegador y volver a abrir el intento;
- interrumpir una conexión y comprobar qué respuestas llegaron efectivamente al servidor;
- guardar un borrador Writing, cerrar sesión y recuperarlo;
- enviar Writing, comprobar fecha/autor/archivo y confirmar que la evaluación docente permanece pendiente hasta calificar;
- verificar el estado de finalización, notas e intentos en otro navegador y dispositivo;
- confirmar que un envío fallido no se presenta como recibido y no obliga a repetir una entrega que sí quedó registrada.

## 8. Decisión y estado de liberación

- **Base de datos y volumen persistentes:** presentes por configuración.
- **Quiz/entrega/calificación en servidor:** mecanismos nativos configurados, pruebas de aceptación pendientes.
- **Audio:** reproducible dentro de páginas Moodle, sin posición sincronizada.
- **Video:** no hay evidencia de un reproductor integrado ni de reanudación en los constructores revisados.
- **Reanudación entre dispositivos:** no demostrada.
- **No repetir actividades registradas:** objetivo aún no aprobado hasta ejecutar pruebas E2E con cuentas independientes.
- **Certificación:** la vista de página o la reproducción del audio no pueden ser evidencia de Listening aprobado.

**Decisión:** mantener MED-01–MED-12 y las pruebas nativas como bloqueantes para declarar cumplido el requisito de continuidad del progreso. El prototipo local ya está en la rama QA; debe pasar el linter, instalación en Moodle aislado y pruebas funcionales antes de cualquier integración o despliegue. No contratar servicios de video, voz, almacenamiento o analítica de pago.
