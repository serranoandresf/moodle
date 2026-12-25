# UDO English A1–C2 — Persistencia de posición de medios y reanudación

**Estado:** existe una implementación alpha en la rama candidata y los reproductores de audio A1–C2 ya están integrados con identificador de archivo. El plugin no está instalado ni desplegado, y no se ha demostrado todavía la persistencia real entre dispositivos.  
**Prioridad:** bloqueo del requisito de reanudación multimedia, no de los intentos, entregas o calificaciones estándar de Moodle.  
**Alcance:** constructores de los seis niveles A1, A2, B1, B2, C1 y C2, más el auxiliar de audio A1.

## 1. Hallazgo verificable

Se leyeron los seis constructores UDO y `udo-english-a1-audio.php` antes de desarrollar el plugin. Los siguientes resultados documentan la línea base previa a la integración:

| Recurso/control | A1 | A2 | B1 | B2 | C1 | C2 |
|---|---:|---:|---:|---:|---:|---:|
| Etiqueta `<video>` | 0 | 0 | 0 | 0 | 0 | 0 |
| Etiqueta `<audio>` | A1 usa auxiliar | 2 | 2 | 2 | 2 | 2 |
| Listener `timeupdate` | 0 | 0 | 0 | 0 | 0 | 0 |
| Uso de `currentTime` | 0 | 0 | 0 | 0 | 0 | 0 |
| Guardado con `localStorage`/`sessionStorage` | 0 | 0 | 0 | 0 | 0 | 0 |
| xAPI / SCORM / H5P en esos constructores | 0 | 0 | 0 | 0 | 0 | 0 |

El auxiliar A1 incluye un reproductor `<audio controls>`. En A2–C2 los constructores generan reproductores HTML5 `<audio controls preload="none">` con archivos Moodle. No se encontró una función JavaScript de checkpoint, llamada AJAX de guardado, API local de progreso ni tabla propia que registre la posición reproducida. Tampoco se encontró implementación de grabación de voz del alumno mediante `getUserMedia`; las páginas Speaking son indicaciones de práctica y el cierre oral se describe como observación docente en vivo.

**Conclusión delimitada de la línea base:** antes de integrar el plugin no existía guardado de posición multimedia en el servidor. La incorporación alpha descrita en la sección 7 intenta resolver esa brecha para audio almacenado en actividades Page. No se ha demostrado todavía la reanudación desde otro dispositivo. Los constructores no crean actividades de vídeo; no se debe anunciar que el curso contiene lecciones en vídeo.

## 2. Qué sí está diseñado para quedar en Moodle

Los constructores configuran seguimiento de finalización del curso y de actividades. El endurecimiento académico usa, entre otros:
- finalización de cuestionarios basada en calificación aprobatoria;
- finalización de Writing/Speaking basada en nota docente y rúbrica;
- criterios de finalización de curso con agregación ALL;
- registros de actividades y criterios para el encadenamiento de niveles;
- aprobación académica separada antes de emitir certificado.

Estos son tipos de evidencia académica diferentes de la posición del reproductor. La visita de una página puede ser un requisito de navegación previo al cuestionario, pero no demuestra aprendizaje ni competencia lingüística. La posición multimedia tampoco debe poder convertir automáticamente un resultado académico en aprobado.

Esta es una revisión del diseño/código, no una lectura de los registros reales de producción ni una prueba de que cada intento o nota sobreviva ya a una restauración.

## 3. Diseño de guardado de posición en servidor

La rama candidata ya contiene el plugin local `local_udo_media_progress`, que escribe checkpoints autenticados en la base de datos Moodle mediante servicios AJAX y APIs Moodle. La base de datos es la fuente de verdad. El almacenamiento del navegador solo actúa como cola temporal cuando no hay conexión.

### Registro mínimo por estudiante y recurso

- usuario Moodle autenticado;
- curso y módulo de actividad (`courseid`, `cmid`);
- identificador estable del recurso/archivo o hash de contenido;
- posición actual reproducible en milisegundos;
- máximo segundo alcanzado, separado de la posición actual;
- duración conocida, cuando el archivo la exponga;
- última fecha de sincronización y número de secuencia del checkpoint;
- estado técnico de sincronización, nunca una nota ni una aprobación.

Usar una clave única por usuario, módulo y versión del contenido. Si el audio se sustituye por una nueva versión, la posición antigua no debe aplicarse silenciosamente a un archivo distinto. El tiempo máximo alcanzado sirve para analítica; la posición actual sirve para reanudar. Retroceder para repetir una frase no debe borrar el máximo histórico.

### Flujo del reproductor

1. El usuario autenticado abre una actividad con audio/video.
2. Moodle solicita al servidor el último checkpoint de ese usuario y recurso.
3. El reproductor propone reanudar desde el último punto sincronizado, mostrando claramente la opción de empezar de nuevo.
4. El cliente envía checkpoints al avanzar y al pausar, buscar una posición, finalizar o abandonar la página; frecuencia objetivo cada 10 segundos mientras se reproduce.
5. Si se pierde internet, una cola local temporal conserva los checkpoints pendientes y los envía cuando regrese la conexión. Esa cola no se usa como prueba definitiva hasta que el servidor confirme la escritura.
6. El servidor valida sesión, usuario, matrícula, contexto del módulo, recurso real y permisos antes de guardar. Cada escritura es idempotente y los eventos atrasados no deben sustituir un checkpoint más reciente.
7. Al entrar desde un segundo dispositivo, el servidor devuelve la última posición confirmada, independientemente de las cookies o caché del dispositivo anterior.

### Seguridad y separación académica

- El endpoint solo permite leer/escribir el progreso del usuario autenticado; no acepta un `userid` arbitrario enviado por el navegador.
- Validar `sesskey`, sesión Moodle, matrícula y contexto del módulo.
- Un checkpoint no puede modificar intentos de Quiz, calificaciones, entregas, finalización ni certificados.
- No guardar transcripciones, grabaciones ni datos de voz si el recurso no los necesita.
- El docente consulta únicamente los indicadores que apruebe la política institucional; la posición individual no debe exponerse en listados públicos.
- El registro de medios puede demostrar continuidad de reproducción, pero **nunca** constituye por sí solo evidencia de Listening aprobado, Speaking, lectura completa o competencia MCER.

## 4. Pruebas de aceptación antes de liberar

| ID | Prueba | Resultado obligatorio |
|---|---|---|
| MED-01 | Reproducir audio hasta un punto, esperar sincronización y cerrar sesión | El servidor conserva la última posición confirmada. |
| MED-02 | Iniciar sesión con el mismo usuario en otro navegador/dispositivo | Se ofrece reanudar desde el último checkpoint del servidor. |
| MED-03 | Borrar caché y almacenamiento local del navegador | El checkpoint del servidor permanece y se recupera. |
| MED-04 | Desconectar internet durante la reproducción y reconectar | La cola temporal se sincroniza; el servidor confirma la última posición válida. |
| MED-05 | Abrir dos dispositivos y enviar checkpoints fuera de orden | Un mensaje atrasado no sobrescribe un checkpoint más nuevo. |
| MED-06 | Retroceder para repetir un fragmento | La posición de reanudación se actualiza; el máximo alcanzado no disminuye. |
| MED-07 | Sustituir el archivo del recurso | No se usa una posición asociada a otro hash/versión de contenido. |
| MED-08 | Manipular `userid`, `cmid` o hash desde el cliente | El servidor rechaza registros ajenos o recursos no autorizados. |
| MED-09 | Completar el 100% del audio sin aprobar cuestionario/tarea | No se otorga aprobación académica ni certificado. |
| MED-10 | Visitar la página sin reproducir el audio | No se registra como audio escuchado ni como evaluación aprobada. |
| MED-11 | Restaurar el respaldo en un entorno aislado | Los checkpoints se recuperan junto con intentos, notas, entregas y archivos. |
| MED-12 | Verificar contenido audiovisual publicado | Solo se anuncia vídeo cuando existen activos de vídeo reales, subtítulos/transcripción y prueba de reproducción/resume. |

## 5. Criterio de no repetición

El criterio institucional se mantiene: ningún alumno debe repetir una actividad que Moodle ya haya registrado correctamente como completada. Para cuestionarios, entregas, calificaciones y finalización se exige verificar los registros de actividad y el libro de calificaciones; para medios se exige la tabla propia de checkpoints confirmados.

No se debe convertir una posición de reproducción, una página visitada o un indicador visual del navegador en un certificado o nota aprobatoria. El checkpoint de medios complementa el progreso académico; no sustituye la evaluación.

## 6. Estado y decisión

- **Configurado en los cursos:** seguimiento Moodle de páginas, cuestionarios, tareas, calificaciones, criterios de finalización y agregación ALL.
- **Implementado en rama candidata alpha:** plugin `local_udo_media_progress`; tabla XMLDB; servicios AJAX para el usuario autenticado; validación de matrícula, módulo Page visible, permiso `mod/page:view` y archivo audio/video de la misma actividad; control de concurrencia por revisión; cola offline temporal con revisión original; conflicto multi-dispositivo con elección explícita del punto del servidor; proveedor de privacidad para exportar y eliminar checkpoints.
- **Integrado en los seis niveles:** los constructores A1–C2 añaden al reproductor un idnumber estable y el hash Moodle del archivo. El constructor actualiza actividades Page existentes sin recrearlas ni borrar su contenido.
- **No demostrado en runtime:** instalación de plugin, que Moodle conserve atributos `data-*` al filtrar el HTML, petición AJAX real, sincronización offline, continuidad entre dispositivos, backup/restore de los checkpoints.
- **No incluido:** vídeos educativos integrados; audios de preguntas Quiz; grabación de Speaking del alumno; xAPI/SCORM/H5P; proveedor externo.
- **Pendiente de prueba:** PHP lint, XMLDB, PHPUnit, compilación AMD oficial Moodle Grunt, instalación/upgrade aislado, MED-01–MED-12 y revisión de privacidad.

No desplegar el plugin en producción sin un Moodle de ensayo funcional y sin pasar las pruebas correspondientes. No activar servicios de pago. Una visita, una posición de reproducción o un checkpoint no equivalen a aprobación académica; los certificados siguen bloqueados hasta completar todos los requisitos de seguridad y evaluación.


## 7. Implementación alpha incorporada — 25 de diciembre de 2026

El plugin se ubica en `plugins/local/udo_media_progress`, la estructura del repositorio que Docker copia a Moodle como `public/local/udo_media_progress`. Contiene:

- `db/install.xml`: tabla con usuario, curso, módulo, idnumber de recurso, hash de contenido, posición actual, posición máxima, duración, revisión y UUID del último checkpoint.
- `db/services.php`: funciones AJAX de lectura y guardado.
- `classes/local/media_access.php`: exige sesión autenticada, matrícula activa, Page visible, permiso de lectura y archivo audio/video almacenado dentro del mismo módulo.
- `classes/local/progress_repository.php`: guardado por revisión compare-and-set, idempotencia de UUID y conservación del máximo alcanzado.
- `amd/src/player.js`: checkpoint periódico, al pausar/buscar/finalizar/salir, reanudación explícita, reinicio explícito y resolución de conflicto multi-dispositivo.
- `classes/privacy/provider.php`: metadatos, exportación y borrado de datos personales.

Los constructores de audio de A1–C2 ahora agregan al reproductor los atributos `data-udo-media-progress`, `data-udo-media-resource` y `data-udo-media-contenthash`. La clave del recurso coincide con el idnumber de la actividad Moodle Page; el hash cambia cuando se sustituye el archivo y evita mezclar un progreso antiguo con un medio distinto.

La cola offline conserva la revisión que se leyó originalmente del servidor. No se eleva la revisión al reconectar: si otro dispositivo ya guardó una versión más reciente, el servidor rechaza la escritura obsoleta y el reproductor pausa para ofrecer reanudar desde el checkpoint confirmado. Los checkpoints nunca cambian notas, intentos, entregas, finalización ni certificados.

Se añadieron cuatro pruebas PHPUnit en `tests/progress_repository_test.php`: creación/lectura, rechazo de revisión atrasada, retroceso con máximo preservado e idempotencia. También se añadieron controles de construcción y de lectura estática. El archivo `amd/build/player.min.js` contiene el mismo fuente funcional que `amd/src/player.js` y todavía no se ha generado con Moodle Grunt; no se considera un build oficial.

**No instalado ni probado en un Moodle real.** Faltan PHP lint, validación XMLDB, Moodle Grunt, ejecución PHPUnit, upgrade aislado, comprobación de filtrado HTML `data-*`, llamadas AJAX de usuario real, segundo dispositivo, pérdida/reconexión, exportación/borrado de privacidad y restauración de un backup con checkpoints. MED-01–MED-12 continúan como criterios obligatorios de liberación.
