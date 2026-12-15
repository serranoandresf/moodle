# Procedimiento de restauración Moodle — borrador técnico

**Estado:** diseño revisado en la rama de integración; no ejecutado en producción ni validado mediante una restauración real.

## Objetivo y límites

El script `moodle-restore` reemplaza la base PostgreSQL y el directorio `moodledata` a partir de un archivo producido por `moodle-backup`. Es una operación destructiva. La confirmación `MOODLE_RESTORE_CONFIRM=YES` es obligatoria.

El bloqueo con `flock` es local al contenedor Moodle. La implementación actual asume una sola réplica Moodle, como la que está configurada en producción durante esta revisión. No es un bloqueo distribuido y no debe considerarse suficiente si se escala el servicio a varias réplicas. El nombre de solicitud se reclama con `mkdir`, que evita que dos procesos restauradores pasen a la vez de la comprobación inicial. El bloqueo coordina cron y respaldos, no las solicitudes HTTP que ya estaban en curso; `MOODLE_RESTORE_DRAIN_SECONDS` es solo una espera de cortesía, no una prueba de que Apache haya quedado sin trabajadores activos. Antes de una restauración real debe implementarse y probarse un drenaje HTTP comprobable.

## Secuencia prevista

1. Rechazar la operación si ya existe una marca de recuperación incompleta o una solicitud concurrente.
2. Reclamar la solicitud de forma atómica creando el directorio `/tmp/moodle-restore-requested`; una segunda solicitud concurrente se rechaza. Adquirir después el bloqueo exclusivo `/tmp/moodle-operation.lock`. Cron usa el bloqueo compartido y las copias el exclusivo; las nuevas ejecuciones se omiten mientras exista la solicitud.
3. Escribir la marca persistente `moodledata/.moodle-restore-in-progress`. El punto de entrada la comprueba antes de ejecutar actualizaciones, cron o copias.
4. Validar el archivo completo, sus rutas, la presencia de `database.dump` y `moodledata/filedir`, y el índice del dump PostgreSQL. El listado detallado del TAR debe contener solo directorios y archivos regulares; se rechazan enlaces simbólicos, enlaces duros y entradas especiales, y se verifica que `moodledata/filedir` sea un directorio real. La misma validación se aplica a la copia local de reversión.
5. Activar el modo fuera de línea de Moodle mediante `moodledata/climaintenance.html`. El contenedor consulta `mod_status` por `127.0.0.1/server-status?auto`, valida `BusyWorkers` y solo avanza tras tres lecturas consecutivas con un único trabajador ocupado (la consulta misma). El VirtualHost restringe `/server-status` a `Require local`; el Dockerfile comprueba el módulo, la restricción local y la sintaxis de Apache. E2E-75 debe verificar también que el dominio público no expone el estado.
6. Comprobar espacio temporal disponible y crear una copia local previa de la base de datos y de `moodledata`. Se verifica el índice PostgreSQL y el manifiesto de archivos de la copia.
7. Restaurar el esquema PostgreSQL y cargar el dump en una transacción; reemplazar `moodledata`, ejecutar la actualización pendiente si corresponde y purgar cachés. El borrado y la extracción deben preservar las marcas persistentes `.moodle-restore-in-progress` y `.moodle-restore-failed`; no pueden venir sobrescritas desde el TAR. La restauración debe preextraer el árbol destino, medir su tamaño real, comprobar espacio de `/tmp` para snapshots y validar que el volumen montado admite el nuevo árbol antes de tocar la base.
8. Retirar la marca persistente y el mantenimiento añadido por la operación solo después de completar correctamente los pasos anteriores.

## Manejo de errores

- Si falla una comprobación antes de reemplazar los datos, el script cancela la operación y retira las marcas que él mismo haya creado.
- Si falla una operación después de iniciar el reemplazo, intenta restaurar la copia local previa de PostgreSQL y `moodledata`.
- Si la reversión no puede completarse, crea `moodledata/.moodle-restore-failed`, conserva mantenimiento y deja al punto de entrada en modo de recuperación: no ejecuta actualizaciones, cron ni nuevas copias.
- Si el contenedor se reinicia durante la operación, la marca persistente `.moodle-restore-in-progress` permanece en el volumen: las rutinas de limpieza/extracción la excluyen y el punto de entrada vuelve a poner el sitio fuera de línea antes de arrancar Apache. Requiere revisión manual.

**Importante:** las copias de reversión están en `/tmp`, por lo que no son persistentes ante todos los tipos de recreación o despliegue del contenedor. La marca persistente evita un arranque automático inseguro, pero no garantiza que la copia temporal siga disponible. Ante un reinicio durante la restauración, debe asumirse que puede ser necesaria una recuperación manual desde una copia externa válida.

## Límites del respaldo

El bloqueo exclusivo de copias evita dos copias simultáneas y evita que cron corra durante la captura, pero no detiene las solicitudes web. Por tanto, una escritura o carga de archivo de un estudiante durante el respaldo puede coincidir con el `pg_dump` o con el empaquetado de `moodledata`; la consistencia conjunta de base de datos y archivos debe comprobarse mediante un simulacro. Para exigir una captura totalmente quiescente haría falta activar temporalmente el modo fuera de línea durante el respaldo, aceptando la interrupción de acceso que eso supone.

## Validación del respaldo antes de subirlo

El script `moodle-backup` valida la copia antes de iniciar `curl`: exige un `database.dump` no vacío y un listado `pg_restore --list` no vacío; inspecciona el TAR final que se va a enviar, exige exactamente un `database.dump` en raíz y una carpeta real `moodledata/filedir`, rechaza rutas absolutas, rutas con `..`, miembros fuera de `moodledata`/`database.dump`, enlaces simbólicos, enlaces duros y entradas especiales. Calcula SHA-256 del archivo local y registra esa huella junto con el nombre y tamaño tras una subida satisfactoria.

Estas verificaciones son un preflight estático del archivo local: no prueban que la descarga remota sea idéntica, ni la capacidad de restauración, ni la coherencia temporal entre PostgreSQL y `moodledata`. El bloqueo sigue excluyendo cron y copias concurrentes, pero no las escrituras HTTP de estudiantes. No declarar una copia recuperable hasta completar una restauración aislada y comparar el contenido restaurado.

## Sustitución transaccional de PostgreSQL

La rutina `restore_database()` usa `pg_restore --clean --if-exists --no-owner --exit-on-error --single-transaction`. Los objetos contenidos en el archivo se eliminan y se recrean dentro de una única transacción; una falla debe revertir también los `DROP`. Se eliminó la etapa previa `DROP SCHEMA public` que estaba en una transacción separada y podía dejar la base vacía si la restauración posterior fallaba. La misma función se usa para la restauración solicitada y para la reversión a `pre-restore.dump`.

`--clean` y `--if-exists` permiten reemplazar los objetos existentes que aparecen en el archivo; `--single-transaction` agrupa las operaciones de eliminación y creación para que una falla no deje una restauración parcial. No se ha ejecutado el procedimiento en un Postgres aislado; validar además permisos reales del usuario de Railway, extensiones, roles, objetos no incluidos en el archivo y rollback inducido.

## Promoción de la copia validada

La carpeta `moodledata` de destino se descomprime antes del modo de mantenimiento con `--no-same-owner` y `--no-same-permissions`. Después del preflight, el proceso copia esa carpeta temporal validada al volumen activo; no vuelve a abrir el archivo TAR una vez que ha vaciado el árbol `moodledata`. Así se evita perder un archivo de origen que estuviera dentro del propio volumen. `cp` se comprueba como dependencia obligatoria antes de comenzar.

## Condiciones previas a una restauración real

- Ejecutar primero un simulacro completo en un entorno aislado con una copia de la base y del volumen; no usar la base de producción para la primera prueba.
- Confirmar que solo existe una réplica Moodle o sustituir el bloqueo local por coordinación distribuida antes de escalar.
- Confirmar que el archivo elegido corresponde a la fecha correcta y que su base y `moodledata/filedir` pertenecen al mismo respaldo.
- Verificar espacio suficiente en el sistema temporal; si el script no puede reservar el mínimo calculado, debe abortar sin reemplazar datos.
- Comprobar que el mantenimiento bloquea las solicitudes web nuevas y que cron/copias no continúan durante la operación. Probar una terminación abrupta/reinicio después del borrado de `moodledata` y antes de terminar la extracción; el marcador debe sobrevivir, Apache debe mostrar mantenimiento y cron/copias deben permanecer detenidos.
- Probar tanto una restauración exitosa como fallos inducidos de PostgreSQL, extracción de archivos y actualización Moodle; verificar que una reversión deja la base y los archivos consistentes.
- Inspeccionar el sitio, inicio de sesión, cursos, archivos subidos, finalización, tareas programadas y certificados antes de retirar cualquier marca de recuperación.

## Evidencia disponible

En la revisión de código se modificaron los scripts de restauración, copia y arranque para incorporar bloqueos y recuperación defensiva. El Dockerfile contiene comprobaciones `bash -n` para esos scripts. **No se ha ejecutado una compilación Docker, una prueba de restauración, una restauración de rollback ni una prueba Moodle de extremo a extremo.** No se han escrito datos en producción ni se ha creado una copia adicional en almacenamiento remoto durante esta revisión.
