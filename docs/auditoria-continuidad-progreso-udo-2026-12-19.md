# Auditoría de continuidad del progreso — Universidad del Oriente

**Fecha:** 19 de diciembre de 2026  
**Alcance:** revisión estática de los seis constructores de Inglés A1–C2 y de la configuración Moodle en el repositorio. No se accedió a cuentas de estudiantes ni se modificó producción.

## 1. Dictamen

Moodle dispone de mecanismos nativos apropiados para conservar intentos de cuestionarios, entregas, archivos, calificaciones y finalización de actividades en el servidor. La configuración UDO aprovecha parte de ellos: los cuestionarios y tareas se configuran con notas/umbrales y la finalización del curso usa criterios de actividad.

Sin embargo, **todavía no está demostrada la recuperación real de progreso entre sesiones y dispositivos en la instalación UDO**: el protocolo TC-01–TC-11 sigue sin una ejecución documentada con un estudiante ordinario y un docente de prueba. No se debe declarar el requisito como superado hasta ejecutar esas pruebas y guardar evidencia.

Además, la revisión identificó dos límites importantes:

1. Los constructores A1–C2 configuran algunas actividades tipo Page con `COMPLETION_VIEWED`: abrir esa actividad puede marcarla como vista. Esto no demuestra que el alumno haya leído todo el contenido, comprendido la lección ni visto un video completo.
2. En los seis constructores consultados no aparece una implementación de reproducción de video con almacenamiento del punto de reproducción, heartbeat, reanudación entre dispositivos o sincronización del estado de video con Moodle. Tampoco aparecen referencias de paquetes SCORM/cmi5/H5P/xAPI en esos constructores. La búsqueda se limitó al código versionado; no prueba que no haya archivos subidos manualmente a Moodledata.

**Conclusión:** el progreso de cuestionarios y tareas tiene una base nativa razonable, pero el punto exacto de reproducción de video y la prueba integral de recuperación aún no están implementados/demostrados. Este es un bloqueo para afirmar que el campus ya cumple el requisito de “no repetir actividades completadas”.

## 2. Evidencia del repositorio

Se revisaron los siguientes constructores en la rama principal:

| Archivo | Hallazgo relevante |
|---|---|
| `udo-english-a1.php` | Incluye al menos una actividad Page con seguimiento `COMPLETION_VIEWED`; no hay código de video ni registro de posición. |
| `udo-english-a2.php` | Incluye actividades Page con `COMPLETION_VIEWED`; comprobaciones de algunas reglas de finalización por nota. |
| `udo-english-b1.php` | Páginas con `COMPLETION_VIEWED`; no hay seguimiento de posición de video. |
| `udo-english-b2.php` | Páginas con `COMPLETION_VIEWED`; no hay seguimiento de posición de video. |
| `udo-english-c1.php` | Páginas con `COMPLETION_VIEWED`; no hay seguimiento de posición de video. |
| `udo-english-c2.php` | Páginas con `COMPLETION_VIEWED`; no hay seguimiento de posición de video. |
| `udo-english-certification-quality.php` | Los cuestionarios y tareas abiertas usan finalización por nota aprobatoria; Writing/Speaking requieren calificación docente. |

También se revisó el manifiesto del contenedor y la carpeta de plugins. El código de la imagen incluye Moodle y el plugin Custom Certificate, pero no declara un plugin UDO de seguimiento de video ni un módulo SCORM/cmi5/H5P personalizado. Esto no significa que los módulos estándar de Moodle no estén disponibles; significa que los constructores UDO auditados no los están usando para el seguimiento de video.

## 3. Qué puede conservar Moodle actualmente

### Cuestionarios

Moodle registra los intentos y las respuestas de los cuestionarios. Su documentación indica que, si un estudiante interrumpe un intento, puede terminarlo y regresar para continuar con las respuestas guardadas. También permite ver intentos y resultados anteriores. La configuración de intentos, duración y comportamiento sigue siendo relevante: la continuidad del intento no debe confundirse con crear automáticamente un intento nuevo.

Referencia: [Moodle 5.2 — Guardar preguntas y volver a un cuestionario](https://docs.moodle.org/502/en/Quiz_preview).

### Tareas y entregas

La actividad Assignment conserva los borradores/entregas guardadas, el estado de la presentación, la fecha de modificación y las calificaciones/retroalimentación que registre el docente. Deben distinguirse los estados “borrador” y “enviado para calificar”; una carga de archivo guardada no siempre equivale a una entrega final.

Referencias: [Moodle 5.2 — Using Assignment](https://docs.moodle.org/502/en/mod/assign/view) y [Assignment submissions](https://docs.moodle.org/502/en/Assignment_submissions).

### Finalización de actividad y curso

Moodle permite criterios diferentes por tipo de actividad: abrir una página, obtener una nota, alcanzar una nota mínima o cumplir otros criterios. La finalización del curso agrega estos criterios. En UDO, los umbrales de cuestionarios y de tareas abiertas forman parte de las reglas configuradas, pero su comportamiento con cuentas ordinarias sigue pendiente de aceptación real.

Referencias: [Moodle 5.2 — Activity completion](https://docs.moodle.org/502/en/Activity_completion) y [Activity completion settings](https://docs.moodle.org/502/en/activity_completion_settings).

## 4. Qué NO debe darse por cumplido

- Abrir una actividad Page con criterio “view” no equivale a terminar de leerla.
- Visitar una página que contiene un enlace a video no prueba que el video se haya reproducido.
- El porcentaje de un reproductor, por sí solo, no es una evaluación del aprendizaje.
- Una actividad H5P puede mostrar intentos y un estado de finalización propio, pero su informe no se conecta automáticamente con el ajuste “Grade to pass” ni con la finalización estándar de Moodle. No debe utilizarse ese dato aislado como aprobación académica de alto impacto.
- Un paquete SCORM puede registrar datos detallados, pero el contenido realmente guardado depende de cómo se haya programado el paquete; Moodle documenta que muchos paquetes utilizan `suspend_data` para guardar información de reanudación. Importar cualquier SCORM sin comprobar ese comportamiento no garantiza recuperación.
- Que el servidor almacene una nota o un intento no demuestra, sin una prueba, que la interfaz del estudiante reanude en la página/posición esperada después de cerrar el navegador, perder conexión o usar otro dispositivo.

Referencias: [Moodle 5.2 — H5P activity](https://docs.moodle.org/502/en/H5P_activity), [Using SCORM](https://docs.moodle.org/502/en/Viewing_a_SCORM) y [SCORM settings](https://docs.moodle.org/502/en/SCORM_settings).

## 5. Estándar funcional requerido para video

Antes de elegir una herramienta, todo reproductor que se use como parte del aprendizaje debe cumplir, como mínimo:

1. Guardar en el servidor, asociado al usuario y al recurso, la posición confirmada y la duración.
2. Enviar actualizaciones periódicas y también al pausar, cerrar o abandonar el recurso; el servidor debe confirmar que guardó el dato.
3. Recuperar la última posición confirmada desde otro navegador/dispositivo con la misma cuenta.
4. No sobrescribir una posición más reciente con datos antiguos de un dispositivo que quedó suspendido.
5. Si se pierde la conexión, informar claramente que el último punto todavía no ha llegado al servidor y sincronizar los datos pendientes al reconectar, sin duplicar eventos.
6. Mantener separados “video abierto”, “video visto”, “recurso completado” y “evaluación aprobada”.
7. No conceder una aprobación académica únicamente porque el reproductor haya alcanzado un porcentaje de tiempo; la aprobación debe depender de una evaluación válida cuando así lo exija el curso.
8. Mantener protección de archivos, autenticación y permisos para que una URL de video privada no se convierta en un enlace público reutilizable.

Una solución gratuita posible para evaluar más adelante es un pequeño módulo/plugin Moodle propio que registre la posición confirmada en la base de datos y use las bibliotecas de reproducción ya disponibles. Otra opción es migrar contenido SCORM heredado cuando el exportador de la plataforma anterior lo entregue y el paquete haya sido probado. No se recomienda comprar un plugin ni contratar streaming/almacenamiento adicional: el proyecto debe mantenerse dentro de la restricción de coste cero. El desarrollo propio tampoco debe desplegarse sin pruebas aisladas.

## 6. Casos de aceptación que faltan

Todos los casos siguientes están **pendientes / no ejecutados**, no aprobados.

| ID | Caso | Condición de aprobado |
|---|---|---|
| PROG-01 | Cuestionario interrumpido | El estudiante vuelve a entrar con la misma cuenta y el intento en curso recupera sus respuestas guardadas sin crear otro intento. |
| PROG-02 | Cambio de dispositivo | El estudiante abre el mismo intento en otro dispositivo y continúa con el estado del servidor. |
| PROG-03 | Borrador de tarea | El texto/archivo guardado como borrador aparece al cerrar sesión, iniciar sesión otra vez y abrirlo en otro dispositivo. |
| PROG-04 | Entrega y nota | La entrega, estado, fecha, calificación, evaluador y retroalimentación permanecen disponibles después de una nueva sesión. |
| PROG-05 | Pérdida de conexión | Un intento o borrador no se declara guardado si el servidor no confirmó el registro; al reconectar no se duplica ni se pierde lo previamente confirmado. |
| PROG-06 | Finalización | La página visitada no marca una evaluación como aprobada; el curso solo completa cuando se cumplen todos los criterios válidos. |
| VIDEO-01 | Reanudar video | Al pausar/cerrar el primer dispositivo y abrir el segundo, vuelve a la última posición confirmada por el servidor. |
| VIDEO-02 | Caída de red | Se conserva el último punto confirmado; cualquier avance no confirmado se identifica como pendiente y no se presenta como guardado. |
| VIDEO-03 | Revisión de historial | El equipo autorizado puede verificar recurso, usuario, posición máxima, tiempo, sesiones y cambios sin exponer el historial a otros estudiantes. |
| VIDEO-04 | No falsificar finalización | Saltar el video al final o abrir la página no da por aprobado el aprendizaje ni el examen asociado. |

### Evidencia que se debe conservar

Para cada caso: identificador ficticio del usuario, versión y commit de Moodle, hora y zona horaria, dispositivo/navegador, pasos, resultado esperado y observado, logs/capturas y firma de quien ejecutó y revisó. No usar datos reales de estudiantes para las pruebas iniciales.

## 7. Próxima secuencia segura

1. Mantener el seguimiento actual de cuestionarios/tareas sin afirmar que la aceptación está completa.
2. Confirmar si la plataforma anterior exporta SCORM 1.2/2004, Common Cartridge, H5P u otro formato; no asumir que el contenido es exportable.
3. Inventariar los videos y sus derechos, tamaños y ubicación antes de elegir alojamiento.
4. Definir el mecanismo de seguimiento y reanudación de video, preferentemente sin coste recurrente.
5. Probar primero con cuenta estudiante/docente ficticia en un entorno aislado y restaurable; no usar el administrador como estudiante.
6. Solo después trasladar la versión probada a producción, con copia previa y evidencia de reversión.

## 8. Fuentes y alcance

Documentación oficial consultada de Moodle 5.2: Activity completion, Activity completion settings, Quiz preview, Using Assignment, Assignment submissions, H5P activity, Using SCORM y SCORM settings (enlaces incluidos arriba).

La revisión de código cubre los constructores versionados A1–C2 y la configuración del contenedor en el repositorio consultado. No incluye inspección autenticada de todas las cuentas, de archivos cargados manualmente en `moodledata`, ni una prueba de comportamiento real con dos dispositivos.

## 9. Selección de arquitectura para reanudación de video

No implementar aún un reproductor personalizado hasta completar el inventario de los archivos y exportaciones de la plataforma anterior. La elección depende del formato real:

| Situación encontrada en la migración | Primera opción a evaluar | Condición para aceptarla |
|---|---|---|
| Existe un paquete SCORM 1.2 con video y estado de reanudación | Actividad SCORM nativa de Moodle | El paquete guarda la posición necesaria en `cmi.suspend_data`, respeta el límite activo de almacenamiento y supera VIDEO-01 a VIDEO-04 con dos sesiones/dispositivos. |
| Existe contenido H5P Interactive Video con bibliotecas y contenido exportable | Actividad H5P nativa de Moodle | Informes y estado disponibles para el estudiante; conexión verificable con la finalización exigida; no depender solo de eventos H5P para aprobar una evaluación de alto impacto. |
| Existe un paquete SCORM 2004 | No aceptarlo como compatible nativo del MVP; evaluar conversión a SCORM 1.2 o una alternativa sin coste recurrente | Moodle 5.2 no ofrece soporte SCORM 2004 completo; cualquier alternativa debe superar todos los casos VIDEO antes de migrarse. |
| Hay MP4/WebM o URL de video sueltos sin paquete de seguimiento | Evaluar una actividad Moodle específica `mod_udo_video` | Guardado en servidor, recuperación por usuario/actividad/versión y pruebas de red/dispositivo aprobadas. |
| El video solo acompaña a una lectura y no necesita reanudación | Página/URL nativa de Moodle | Dejar explícito que la finalización registra el recurso/página, no el consumo exacto del video. |

**Compatibilidad SCORM en Moodle 5.2:** la FAQ oficial de Moodle declara compatible SCORM 1.2 y no compatible SCORM 2004 de forma nativa; solo se implementaron partes básicas de su API y el desarrollo nativo está detenido. En modo estándar, la configuración SCORM 1.2 aplica el límite de 4.096 caracteres de `cmi.suspend_data`; Moodle permite ampliar algunos límites a 64.000 al desactivar el modo estricto, pero eso no convierte al reproductor en compatible con SCORM 2004. Para el MVP no se debe desactivar ese modo ni aceptar paquetes sobredimensionados sin una prueba explícita de interoperabilidad y persistencia. Fuentes: [Moodle 5.2 — SCORM FAQ](https://docs.moodle.org/502/en/SCORM_FAQ) y [Moodle 5.2 — SCORM settings](https://docs.moodle.org/502/en/SCORM_settings).

### Recomendación técnica

Si los videos actuales son archivos MP4/WebM sin SCORM ni H5P, la solución más coherente para una actividad evaluable que necesita seguimiento propio es un módulo estándar de actividad Moodle (`mod_udo_video`), no un parche al núcleo ni un simple reproductor incrustado. Moodle recomienda utilizar un tipo estándar de plugin cuando encaja con la funcionalidad; `local` se reserva para funciones del sistema que no se ajustan a un tipo estándar. Véase [Moodle Developer — Local plugins](https://moodledev.io/docs/5.2/apis/plugintypes/local) y [Activity modules](https://moodledev.io/docs/5.2/apis/plugintypes/mod).

El diseño funcional mínimo del módulo debe contemplar:

- **Identidad de recurso:** curso, actividad, usuario autenticado y versión/hash del archivo; el navegador nunca decide qué usuario recibe el registro.
- **Registro de servidor:** última posición confirmada, punto máximo alcanzado, duración conocida, tiempo acumulado aproximado, última confirmación y revisión/versionado del registro.
- **Guardado periódico:** heartbeat mientras se reproduce y guardado al pausar, terminar o navegar fuera. Una posición solo se presenta como “guardada” después de recibir confirmación del servidor.
- **Concurrencia:** cada reproducción tiene identificador de sesión y número de secuencia; una sesión antigua no puede sobrescribir un dato de servidor más nuevo. El punto máximo alcanzado se conserva como evidencia de avance, pero la posición de reanudación se actualiza mediante una regla explícita de conflicto.
- **Cambio de dispositivo:** al abrir el recurso, leer la última posición confirmada desde la base de datos Moodle y reanudar en esa posición si coincide la versión del archivo.
- **Pérdida de red:** mantener visible el último punto confirmado. El avance que no llegó al servidor aparece como pendiente, no como progreso guardado. Al reconectar, sincronizar de forma idempotente y resolver conflictos sin perder el punto confirmado previamente.
- **Completitud separada:** distinguir abierto, iniciado, posición guardada, visionado suficiente y aprobado. Ningún porcentaje de reproducción concede por sí solo una nota aprobatoria.
- **Permisos y privacidad:** las capacidades deben limitar ver, editar, consultar informes y calificar; estudiantes solo pueden leer/escribir su propio progreso; docentes/revisores solo ven los cursos asignados.
- **Uso eficiente:** heartbeat cada 10–15 segundos como punto inicial de pilotaje, ajustado tras medir solicitudes y consumo; nunca enviar un evento por cada frame.

### Modelo de datos inicial propuesto

Una tabla propia de actividad, con clave única por usuario, módulo de curso y versión de contenido, debería almacenar al menos:

| Campo lógico | Propósito |
|---|---|
| `userid`, `coursemoduleid` | Vincular el estado a la persona y la actividad Moodle. |
| `mediarevision` | Impedir que una posición antigua se aplique a un video sustituido. |
| `lastpositionms` | Posición confirmada para reanudar. |
| `furthestpositionms` | Mayor posición observada/confirmada, no equivalencia de aprendizaje. |
| `durationms` | Duración reportada por el reproductor y validada de forma razonable. |
| `watchtimems` | Tiempo aproximado de reproducción activa, no medido como atención humana. |
| `sessionid`, `sequence`, `serverrevision` | Resolver duplicados, orden y escrituras concurrentes. |
| `timecreated`, `timemodified` | Auditoría de los eventos persistidos. |

La tabla y sus índices se deben definir mediante XMLDB y las API de Moodle, no con SQL manual en la base de datos administrada. Los identificadores de sesión deben ser opacos; no almacenar huellas de dispositivo ni más telemetría personal de la necesaria.

### Regla de aprobación

- El video puede marcarse como recurso consumido cuando se cumple la regla aprobada de reproducción y el servidor ha persistido ese estado.
- El cuestionario asociado o una tarea auténtica separada determina la aprobación cuando el diseño del curso así lo exige.
- Saltar al final, cambiar manualmente `currentTime` o abrir la URL no concede aprobación.
- Los docentes y revisores deben poder distinguir entre avance de reproducción y resultado evaluativo.

Esta arquitectura solo debe implementarse después de conocer el volumen y formato de los videos, los derechos y la ubicación de almacenamiento. No se recomienda contratar streaming, CDN o almacenamiento nuevo mientras la restricción del proyecto sea coste cero.

## 10. Privacidad y exportación del futuro módulo de video

La reanudación de video introduce datos personales nuevos: posición, sesiones, eventos, duración, último acceso, versión del medio y posiblemente IP u otros metadatos. Todo dato vinculado con un usuario debe tratarse como parte de su expediente de actividad, aunque parezca telemetría técnica.

La documentación Moodle 5.2 Privacy API establece que un plugin que almacena datos personales debe declarar sus campos y finalidades, detectar los contextos donde almacena datos, exportar los datos del titular y permitir la eliminación aprobada por usuario/contexto y por expiración. Los plugins también deben describir los datos que pasan a subsistemas Moodle o servicios externos.

Por eso, si se adopta `mod_udo_video`, el diseño de la primera versión debe incluir:
- proveedor de metadatos en `classes/privacy/provider.php`;
- exportación de posición, sesiones, eventos y versión de medios vinculados al titular;
- eliminación de progreso de la persona sin borrar registros de otros estudiantes;
- expiración por contexto/curso de acuerdo con la política aprobada;
- una prueba automatizada de exportación y eliminación para datos sintéticos;
- no almacenar reconocimiento de voz, plantillas biométricas ni telemetría adicional por defecto.

El plugin debe aparecer sin advertencias en el Plugin privacy registry de Moodle antes de su liberación. Un reproductor que guarda progreso en la base de datos pero no permite exportar/eliminar esa información según la Privacy API no cumple el criterio de liberación técnica.

Fuente: [Moodle 5.2 Privacy API](https://moodledev.io/docs/5.2/apis/subsystems/privacy) y [Moodle 5.2 Data privacy](https://docs.moodle.org/502/en/admin/tool/dataprivacy/datarequests).


## 11. Verificación de la configuración final de evaluaciones — 21 de diciembre de 2026

La revisión se amplió desde los constructores individuales hasta el orden real de arranque. `udo-configure.php` construye los cursos, ejecuta `umi_english_build_completion_certificates()` y, después, ejecuta `umi_english_apply_quality_gates()`. Por tanto, el estado definitivo de un examen no debe deducirse solo de lo que dejó configurado el constructor A1–C2: el control global posterior vuelve a modificar varios ajustes.

### Estado que define el control global

| Componente | Configuración que aplica el control global | Qué debe demostrar la prueba |
|---|---|---|
| Cuestionarios de práctica de unidad | 6 por nivel; intentos ilimitados; nota mínima 70/100; finalización por nota aprobatoria | Un intento aprobado deja el requisito completado y sigue registrado aunque el estudiante cierre sesión o use otro dispositivo. Los intentos posteriores no deben borrar el aprobado anterior. |
| Writing por unidad | Tarea con rúbrica analítica; nota máxima 16; aprobación mínima 11,2/16; `completionsubmit=0` | El texto guardado o enviado no completa por sí solo el requisito; la calificación y la rúbrica docente deben persistir y ser aprobatorias. |
| Examen objetivo final | El control global establece un solo intento, método de calificación más alta, comportamiento `deferredfeedback`, umbral de 75/100 y finalización por nota aprobatoria | El estudiante debe poder continuar el mismo intento después de una interrupción permitida, sin que se cree otro intento ni se pierdan respuestas confirmadas. |
| Final Writing | Tarea de texto con rúbrica; nota mínima 11,2/16; finalización por calificación, no por simple envío | La entrega, rúbrica, nota, evaluador y retroalimentación deben seguir vinculados al mismo expediente tras una nueva sesión. |
| Final Speaking | Tarea sin entrega de archivo/texto (`nosubmissions=1)); evaluación por rúbrica y nota docente mínima 11,2/16 | Un docente autorizado debe poder registrar la calificación de una observación oral en vivo aunque el estudiante no haya cargado un archivo. La finalización solo se produce al aprobar. |
| Cierre académico interno | Tarea oculta, marca 100/100 y peso cero en la nota agregada del estudiante | El estudiante no debe verla ni poder marcarla; el revisor autorizado debe poder registrarla sin alterar el promedio académico. |

Los tiempos que los constructores versionados especifican para el examen objetivo final son 20 minutos en A1 y A2, 25 en B1 y 28 en B2, C1 y C2. El constructor de la evaluación final A1 ya comprueba explícitamente 20 minutos, un intento y umbral de 75/100. La configuración A2–C2 también define esos tiempos, pero sus comprobaciones internas de construcción describen valores previos al control global y deben repetirse después del arranque completo.

### Hallazgo de coherencia entre constructores y control global

En A2–C2, las funciones de integridad propias de los constructores comprueban inicialmente que el examen final tenga intentos ilimitados, que su finalización dependa de un intento y que Writing marque finalización al enviar (`completionsubmit=1`). El control global ejecutado después cambia el examen final a un intento, configura el umbral de 75/100 y cambia Writing a finalización por nota (`completionsubmit=0`). Por tanto, esas comprobaciones de los constructores no representan el estado final del campus y no pueden considerarse pruebas de aceptación posteriores al arranque. A1 es distinto: `udo-english-a1-final-assessment.php` ya comprueba 20 minutos, un intento y 75/100 en su propio constructor; el control global vuelve a aplicar la configuración de un intento.

El control global verifica algunos campos de nota y finalización mediante `umi_english_quality_set_grade_completion()`, pero no existe evidencia de una prueba integrada posterior que vuelva a comprobar todos los ajustes finales de A1–C2, el límite de intentos, los tiempos, el método de calificación, la retroalimentación diferida, el acceso del revisor a Speaking y el comportamiento de reanudación. Debe incorporarse una validación post-configuración o una batería de integración que se ejecute después de todos los constructores y controles globales.

### Riesgo de oportunidad única

Un examen final con un solo intento puede ser una decisión válida para una evaluación controlada, pero sin un procedimiento de contingencia deja un riesgo académico importante: una falla de red, un cierre accidental, el vencimiento del tiempo o una entrega involuntaria podrían consumir la única oportunidad sin que exista una vía clara y auditada de recuperación.

La documentación oficial de Moodle 5.2 aporta dos detalles operativos que vuelven obligatoria esta prueba:
- El autosave de cuestionarios está habilitado por defecto y su intervalo predeterminado es de dos minutos; el sitio puede cambiarlo o deshabilitarlo. Si Moodle detecta que se perdió la conexión, muestra una advertencia para que el estudiante anote las respuestas recientes. Al usar «Finish attempt», los cambios guardados quedan disponibles al volver, y Moodle recuerda la página en que estaba.
- Cuando un cuestionario cronometrado llega a cero mientras el estudiante sigue trabajando, Moodle envía el intento automáticamente con las respuestas que haya recibido. Si el estudiante inició el intento y luego lo dejó, el ajuste «When time expires» controla el tratamiento. La FAQ de Moodle indica que un intento que queda en estado «Never submitted» no puede devolverse directamente al estado «In progress».

No se encontró en el código versionado una configuración explícita de `quizautosaveperiod`, `overduehandling` o `graceperiod`. Esto no demuestra que el sitio use los valores predeterminados: la configuración efectiva de administración debe comprobarse en la base de datos de prueba y en la instalación real antes de publicar el examen.

La solución no es aumentar automáticamente el número de intentos ni borrar intentos fallidos. Antes de una oferta con consecuencias académicas deben aprobarse:
- qué situaciones justifican reabrir una oportunidad;
- qué autoridad puede hacerlo y con qué evidencia;
- cómo se conserva el intento original y su historial;
- cómo se registra la razón, fecha y aprobador;
- cómo se evita que la recuperación se convierta en un segundo intento libre no autorizado.

El examen aprobado tampoco debe obligar al estudiante a repetir actividades previas ya completadas. La política de reintento de un examen no debe confundirse con borrar o reiniciar el progreso histórico.

Fuentes oficiales Moodle 5.2: [Using Quiz — Autosave and returning to an attempt](https://docs.moodle.org/502/en/Viewing_a_quiz), [Quiz settings — Time limit and When time expires](https://docs.moodle.org/502/en/Quiz_settings), [Quiz FAQ — Never submitted attempts](https://docs.moodle.org/502/en/Quiz_FAQ).

## 12. Casos de aceptación ampliados

Los siguientes casos se añaden a PROG-01–PROG-06 y VIDEO-01–VIDEO-04. Todos permanecen **pendientes / no ejecutados**. Requieren cuentas ficticias de estudiante, docente y revisor, y deben probarse en un entorno aislado antes de acceder a producción.

| ID | Caso | Condición de aprobado |
|---|---|---|
| PROG-07 | Interrupción del examen final de un intento | Medir el intervalo efectivo de autosave. Cortar Internet antes y después de un ciclo de guardado; confirmar qué respuestas se guardaron en el servidor, que la advertencia al estudiante aparece y que se reanuda el mismo intento al volver, con el temporizador/estado que Moodle permita. Repetir con cierre de navegador y segundo dispositivo. |
| PROG-08 | Examen final vencido, envío accidental o intento «Never submitted» | Probar el comportamiento real de `When time expires` al dejar un intento abierto y al permanecer activo cuando llega a cero; registrar si Moodle lo autoenvía, permite gracia o lo deja «Never submitted». Verificar qué puede recuperar/revisar el docente. Probar el procedimiento autorizado de incidencia/reapertura sobre un usuario ficticio, conservando intacto el intento original, el registro de auditoría y la identidad de quien autorizó la acción. No borrar ni reiniciar intentos para “hacer pasar” la prueba. |
| PROG-09 | Ajustes finales tras el arranque completo | Después de ejecutar los constructores y el control global, comprobar en los seis cursos el número de intentos de cada cuestionario, nota de aprobación, finalización por nota, configuración de Writing, Final Writing, Speaking, tiempo y método de examen, retroalimentación diferida, criterios y agregación ALL. Comparar con una matriz de valores esperados aprobada. |
| PROG-10 | Calificación docente de Speaking sin entrega | Confirmar que la persona docente/revisora autorizada puede abrir la interfaz de calificación, aplicar la rúbrica y registrar 11,2/16 o más en la tarea `nosubmissions=1`; verificar que la tarea no se completa antes de la nota y sí después de una nota aprobatoria. |
| PROG-11 | Criterios de finalización heredados o no previstos | Inventariar todos los criterios de finalización de cada curso A1–C2 después de la configuración. Ninguna actividad retirada, duplicada, de prueba o no aprobada debe bloquear la finalización global ALL. Conservar el inventario sin datos identificables de estudiantes. |
| PROG-12 | Persistencia de calificación y retroalimentación | Tras calificar una tarea, cerrar sesión y volver a entrar desde otro dispositivo como estudiante; comprobar que entrega, calificación, rúbrica, estado de finalización y retroalimentación coinciden con el registro del servidor. Verificar por separado el acceso del docente y del estudiante. |

### Evidencia requerida para la ejecución

Además de los datos definidos en la sección 6, guardar el identificador del intento de cuestionario (sin exponer datos personales), estado antes/después, inicio/fin del temporizador, cantidad de intentos, resultado de nota, CMID de la actividad, regla de finalización, usuario/rol ejecutor y logs del servidor. Para una recuperación autorizada, guardar la decisión de revisión y la referencia del intento original. No usar capturas aisladas del navegador como única evidencia de persistencia: deben cotejarse con el registro del servidor.

## 13. Estado de la implementación

La persistencia nativa de cuestionarios, tareas y calificaciones sigue siendo la base recomendada para el MVP. No se ha añadido un módulo de video ni se ha modificado el núcleo de Moodle. La propuesta actual actualiza criterios, riesgos y pruebas pendientes; no demuestra todavía la aceptación del campus real.

**Bloqueos vigentes:** reanudación real de intentos entre sesiones/dispositivos; contingencia aprobada del examen de intento único; validación post-configuración de A1–C2; acceso real de docentes a Speaking y cierre interno; inventario de criterios de finalización; implementación y privacidad del seguimiento de video.
