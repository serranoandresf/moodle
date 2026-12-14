# Procedimiento de restauración Moodle — borrador técnico

**Estado:** diseño revisado en la rama de integración; no ejecutado en producción ni validado mediante una restauración real.

## Objetivo y límites

El script `moodle-restore` reemplaza la base PostgreSQL y el directorio `moodledata` a partir de un archivo producido por `moodle-backup`. Es una operación destructiva. La confirmación `MOODLE_RESTORE_CONFIRM=YES` es obligatoria.

El bloqueo con `flock` es local al contenedor Moodle. La implementación actual asume una sola réplica Moodle, como la que está configurada en producción durante esta revisión. No es un bloqueo distribuido y no debe considerarse suficiente si se escala el servicio a varias réplicas.

## Secuencia prevista

1. Rechazar la operación si ya existe una marca de recuperación incompleta o una solicitud concurrente.
2. Crear una solicitud de restauración y adquirir el bloqueo exclusivo `/tmp/moodle-operation.lock`. Cron y copias usan el mismo bloqueo en modo compartido; las nuevas ejecuciones se omiten mientras exista la solicitud.
3. Escribir la marca persistente `moodledata/.moodle-restore-in-progress`. El punto de entrada la comprueba antes de ejecutar actualizaciones, cron o copias.
4. Validar el archivo completo, sus rutas, la presencia de `database.dump` y `moodledata/filedir`, y el índice del dump PostgreSQL.
5. Activar el archivo estándar de mantenimiento de Moodle y esperar el intervalo de drenaje configurado.
6. Comprobar espacio temporal disponible y crear una copia local previa de la base de datos y de `moodledata`. Se verifica el índice PostgreSQL y el manifiesto de archivos de la copia.
7. Restaurar el esquema PostgreSQL y cargar el dump en una transacción; reemplazar `moodledata`, ejecutar la actualización pendiente si corresponde y purgar cachés.
8. Retirar la marca persistente y el mantenimiento añadido por la operación solo después de completar correctamente los pasos anteriores.

## Manejo de errores

- Si falla una comprobación antes de reemplazar los datos, el script cancela la operación y retira las marcas que él mismo haya creado.
- Si falla una operación después de iniciar el reemplazo, intenta restaurar la copia local previa de PostgreSQL y `moodledata`.
- Si la reversión no puede completarse, crea `moodledata/.moodle-restore-failed`, conserva mantenimiento y deja al punto de entrada en modo de recuperación: no ejecuta actualizaciones, cron ni nuevas copias.
- Si el contenedor se reinicia durante la operación, la marca persistente `.moodle-restore-in-progress` evita que el punto de entrada trate el sitio como una instalación normal. Requiere revisión manual.

**Importante:** las copias de reversión están en `/tmp`, por lo que no son persistentes ante todos los tipos de recreación o despliegue del contenedor. La marca persistente evita un arranque automático inseguro, pero no garantiza que la copia temporal siga disponible. Ante un reinicio durante la restauración, debe asumirse que puede ser necesaria una recuperación manual desde una copia externa válida.

## Condiciones previas a una restauración real

- Ejecutar primero un simulacro completo en un entorno aislado con una copia de la base y del volumen; no usar la base de producción para la primera prueba.
- Confirmar que solo existe una réplica Moodle o sustituir el bloqueo local por coordinación distribuida antes de escalar.
- Confirmar que el archivo elegido corresponde a la fecha correcta y que su base y `moodledata/filedir` pertenecen al mismo respaldo.
- Verificar espacio suficiente en el sistema temporal; si el script no puede reservar el mínimo calculado, debe abortar sin reemplazar datos.
- Comprobar que el mantenimiento bloquea las solicitudes web nuevas y que cron/copias no continúan durante la operación.
- Probar tanto una restauración exitosa como fallos inducidos de PostgreSQL, extracción de archivos y actualización Moodle; verificar que una reversión deja la base y los archivos consistentes.
- Inspeccionar el sitio, inicio de sesión, cursos, archivos subidos, finalización, tareas programadas y certificados antes de retirar cualquier marca de recuperación.

## Evidencia disponible

En la revisión de código se modificaron los scripts de restauración, copia y arranque para incorporar bloqueos y recuperación defensiva. El Dockerfile contiene comprobaciones `bash -n` para esos scripts. **No se ha ejecutado una compilación Docker, una prueba de restauración, una restauración de rollback ni una prueba Moodle de extremo a extremo.** No se han escrito datos en producción ni se ha creado una copia adicional en almacenamiento remoto durante esta revisión.
