# UDO English A1–C2 — Persistencia de posición de medios y reanudación

**Estado:** brecha confirmada en lectura estática de la rama candidata. No hay código de checkpoint de audio/video implementado ni prueba real entre dispositivos.  
**Prioridad:** bloqueo del requisito de reanudación multimedia, no de los intentos, entregas o calificaciones estándar de Moodle.  
**Alcance:** constructores de los seis niveles A1, A2, B1, B2, C1 y C2, más el auxiliar de audio A1.

## 1. Hallazgo verificable

Se leyeron los seis constructores UDO y `udo-english-a1-audio.php`. Los resultados de búsqueda en esos archivos fueron:

| Recurso/control | A1 | A2 | B1 | B2 | C1 | C2 |
|---|---:|---:|---:|---:|---:|---:|
| Etiqueta `<video>` | 0 | 0 | 0 | 0 | 0 | 0 |
| Etiqueta `<audio>` | A1 usa auxiliar | 2 | 2 | 2 | 2 | 2 |
| Listener `timeupdate` | 0 | 0 | 0 | 0 | 0 | 0 |
| Uso de `currentTime` | 0 | 0 | 0 | 0 | 0 | 0 |
| Guardado con `localStorage`/`sessionStorage` | 0 | 0 | 0 | 0 | 0 | 0 |
| xAPI / SCORM / H5P en esos constructores | 0 | 0 | 0 | 0 | 0 | 0 |

El auxiliar A1 incluye un reproductor `<audio controls>`. En A2–C2 los constructores generan reproductores HTML5 `<audio controls preload="none">` con archivos Moodle. No se encontró una función JavaScript de checkpoint, llamada AJAX de guardado, API local de progreso ni tabla propia que registre la posición reproducida. Tampoco se encontró implementación de grabación de voz del alumno mediante `getUserMedia`; las páginas Speaking son indicaciones de práctica y el cierre oral se describe como observación docente en vivo.

**Conclusión delimitada:** no se ha encontrado en el código de los cursos una garantía de persistencia de la posición multimedia en el servidor. El navegador puede mantener un estado de reproducción durante una sesión determinada, pero eso no equivale a un registro Moodle recuperable desde otro dispositivo. Los constructores tampoco crean actividades de vídeo. No se debe anunciar que el curso permite reanudar audio/video desde el segundo exacto o que contiene lecciones en vídeo hasta implementar y probar esa capacidad.

## 2. Qué sí está diseñado para quedar en Moodle

Los constructores configuran seguimiento de finalización del curso y de actividades. El endurecimiento académico usa, entre otros:
- finalización de cuestionarios basada en calificación aprobatoria;
- finalización de Writing/Speaking basada en nota docente y rúbrica;
- criterios de finalización de curso con agregación ALL;
- registros de actividades y criterios para el encadenamiento de niveles;
- aprobación académica separada antes de emitir certificado.

Estos son tipos de evidencia académica diferentes de la posición del reproductor. La visita de una página puede ser un requisito de navegación previo al cuestionario, pero no demuestra aprendizaje ni competencia lingüística. La posición multimedia tampoco debe poder convertir automáticamente un resultado académico en aprobado.

Esta es una revisión del diseño/código, no una lectura de los registros reales de producción ni una prueba de que cada intento o nota sobreviva ya a una restauración.

## 3. Diseño propuesto de guardado de posición en servidor

Añadir un plugin local pequeño, por ejemplo `local_udo_media_progress`, que escriba checkpoints autenticados en PostgreSQL mediante las APIs Moodle. La base de datos es la fuente de verdad. Un almacenamiento del navegador solo puede actuar como cola temporal cuando no haya conexión.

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

- **Configurado:** seguimiento estándar de actividades y criterios de calificación/finalización en los constructores.
- **No demostrado en runtime:** persistencia entre dispositivos de intentos, entregas, notas, finalización y recuperación desde una copia.
- **Ausente en el código del curso:** checkpoint servidor de audio/video, reanudación cross-device del reproductor y páginas de vídeo.
- **Pendiente de desarrollo:** plugin local de checkpoints, migración/versionado de contenido, política de privacidad, sincronización offline y las pruebas MED-01–MED-12.

No implementar el plugin en producción sin un Moodle de ensayo funcional. No desplegar ni habilitar servicios de pago para este trabajo. Mantener los controles actuales: una visita a página o reproducción no equivale a aprobación y los certificados siguen bloqueados hasta completar todos los requisitos de seguridad y evaluación.
