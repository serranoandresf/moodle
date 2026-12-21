# Auditoría de respaldos y restauración — Universidad del Oriente

**Fecha:** 19 de diciembre de 2026  
**Alcance:** lectura del código de respaldo/restauración y de los respaldos disponibles en el bucket. No se ejecutó ninguna restauración.

## Resultado observado en producción

- Se confirmaron siete archivos diarios, correspondientes a los últimos siete días disponibles en el bucket.
- Los archivos observados tienen un tamaño aproximado de 14 MB cada uno.
- El job nocturno genera un volcado PostgreSQL en formato custom y una copia del directorio `moodledata`, excluyendo cachés, sesiones, temporales y otros elementos regenerables.
- Los logs confirman que el job reporta la subida de cada archivo después de completar la generación y la transferencia.
- Esto prueba la existencia de copias subidas, no la posibilidad de restaurarlas correctamente.

## Hallazgo en el procedimiento anterior

El script anterior extraía el volcado de base de datos, escribía la página de mantenimiento y ejecutaba `DROP SCHEMA public CASCADE` antes de comprobar que `pg_restore` pudiera leer el archivo. La extracción de los archivos de Moodle ocurría después de la restauración de la base de datos. Un archivo truncado o inválido podía dejar el servicio sin una base restaurada.

## Corrección preparada en rama aislada

La rama `safety/restore-preflight-2026-12-19` modifica:

- `moodle-backup`: comprueba que `pg_dump` creó un archivo no vacío y añade un manifiesto SHA-256 del volcado.
- `moodle-restore`: lee la lista completa del tar, comprueba rutas permitidas, exige `database.dump` y `moodledata`, extrae el paquete a una carpeta temporal, verifica el checksum si existe y ejecuta `pg_restore --list` antes de activar mantenimiento o ejecutar el borrado.
- `README.md` y el registro de riesgos: explican el nuevo control y la limitación de que no equivale a una restauración completa.

El preflight acepta archivos anteriores sin manifiesto para conservar compatibilidad con los siete respaldos existentes. Su integridad queda sujeta a las comprobaciones estructurales y de legibilidad disponibles.

## Validación realizada en esta revisión

- Se comparó la rama de corrección con `main`.
- Se verificó estáticamente el orden: preflight antes de la página de mantenimiento y antes de `DROP SCHEMA`.
- Se ejecutó `bash -n` en ambos scripts modificados y la validación sintáctica pasó.
- No se ejecutó `pg_restore` contra una base real ni se restauró `moodledata`.
- No se accedió ni modificó la base de datos productiva y no se modificó el bucket.

## Límites y pruebas que faltan

1. Fusionar y desplegar la corrección solo tras revisión.
2. Probar la restauración de una copia en un entorno aislado sin conexión a producción.
3. Confirmar login, cursos, archivos, cuestionarios, intentos, notas, tareas, calificaciones y finalización.
4. Comprobar que una copia intencionalmente inválida falla antes de activar mantenimiento y antes de cualquier operación destructiva.
5. Documentar duración, versión Moodle/PostgreSQL, checksum y evidencias de la restauración.

**Estado:** respaldos diarios presentes; preflight reforzado preparado y con sintaxis shell validada; restauración real no probada. No declarar el sistema recuperable ante desastre hasta superar las pruebas aisladas.

### Prueba local del preflight

Se ejecutó un arnés aislado con volcados ficticios y comandos de infraestructura sustituidos por ejecutables de prueba:

- Un paquete con checksum incorrecto fue rechazado antes de llamar a `install` o `psql`.
- Un paquete con checksum correcto superó la validación del tar, la verificación SHA-256 y la lectura simulada de `pg_restore --list`; el arnés detuvo el script intencionalmente al llegar al primer límite de base de datos.
- No se ejecutó ningún `DROP SCHEMA`, no se escribió en `/var/moodledata` y no se conectó a PostgreSQL.

La prueba demuestra el orden de las validaciones y que un checksum incorrecto bloquea el procedimiento. No demuestra que un volcado ficticio pueda restaurarse ni sustituye la prueba con una copia real en staging.

### Validación local ampliada — 19 de diciembre de 2026

Se descargó el contenido de los scripts de la rama y se ejecutó una comprobación local con herramientas sustituidas por stubs. Resultados:

| Caso | Resultado observado |
|---|---|
| Sintaxis de `moodle-backup` | `bash -n` aprobado. |
| Sintaxis de `moodle-restore` | `bash -n` aprobado. |
| Archivo con checksum incorrecto | Rechazado antes de ejecutar el comando simulado de mantenimiento o PostgreSQL. |
| Archivo con checksum correcto | Superó las validaciones de tar, SHA-256 y `pg_restore --list`; el arnés detuvo la ejecución al interceptar el primer comando de mantenimiento. |
| Archivo antiguo sin `SHA256SUMS` | Admitido hasta el límite simulado de mantenimiento, conservando compatibilidad con las copias actuales. |
| Archivo con ruta `../evil.txt` | Rechazado por la lista permitida antes de extraer el archivo. |
| Archivo sin directorio `moodledata` | Rechazado antes de mantenimiento o acceso a la base de datos. |

La prueba no se conectó a Railway/PostgreSQL, no escribió en `/var/moodledata`, no ejecutó `DROP SCHEMA` y no restauró una copia real.

### Limitación crítica que sigue abierta: no hay intercambio con rollback

El nuevo `pg_restore --single-transaction` hace que la importación de los objetos de base de datos se ejecute dentro de una transacción. **No hace atómica toda la restauración.** El script todavía ejecuta `DROP SCHEMA public CASCADE` antes de iniciar esa transacción. Si `pg_restore` falla después de que el esquema fue borrado, la transacción de importación se revierte, pero el esquema anterior ya no existe. Del mismo modo, el directorio activo de `moodledata` se elimina después de restaurar la base de datos y antes de copiar los archivos nuevos; un fallo durante la copia puede dejar el volumen incompleto.

Por esta razón, el preflight reduce la probabilidad de iniciar una restauración con un paquete obviamente dañado, pero no garantiza rollback ante fallos durante el cutover. **No ejecutar el script mejorado en producción como procedimiento de recuperación definitivo.**

Antes de declararlo seguro se requiere un segundo diseño y prueba que:
1. Restaure la base de datos en una base temporal separada y compruebe al menos las tablas/configuración Moodle y coherencia esencial.
2. Prepare y verifique el directorio de datos en una ubicación temporal del mismo volumen, sin borrar los datos activos.
3. Defina una ventana de mantenimiento que detenga tareas concurrentes y nuevas conexiones.
4. Realice el cambio de base de datos y de directorio de datos con una estrategia de reversión documentada.
5. Conserve la base de datos/directorio anteriores hasta confirmar login, cursos, archivos, intentos, notas y calificaciones.
6. Incluya un procedimiento para restaurar la versión anterior si falla el inicio después del cambio.

La posibilidad de almacenar temporalmente una segunda copia debe revisarse contra el espacio libre real del volumen en el momento de ejecutar el procedimiento. No aumentar el volumen ni cambiar el plan sin autorización.

**Estado actualizado:** preflight y sintaxis shell verificados localmente; restauración real y cutover reversible no probados. La recuperación ante desastre sigue sin estar demostrada.

### Validación adicional de tipos de archivo — 19 de diciembre de 2026

Se añadió una comprobación de tipo de entrada del tar antes de extraer el paquete a la carpeta temporal. El procedimiento acepta únicamente directorios y archivos regulares, y rechaza enlaces simbólicos, enlaces duros y archivos especiales.

Prueba local con archivos ficticios:
- Archivo tar normal con database.dump y archivos regulares de moodledata: aceptado.
- Archivo tar con un enlace simbólico moodledata/outside hacia /etc: rechazado antes de extracción.
- La sintaxis del fragmento Bash pasó.

Esta prueba cubre el control de tipo de entrada en un arnés aislado; no es una restauración completa ni modifica los límites de rollback descritos anteriormente.

### Matriz integrada de preflight — 19 de diciembre de 2026

Se ejecutó en un directorio temporal un arnés aislado que reproduce el bloque completo de preflight del script, con pg_restore sustituido por un stub que devuelve una lista de tablas para archivos de prueba. Resultado:

| Caso sintético | Resultado |
|---|---|
| Archivo normal con checksum correcto, database.dump y moodledata | Aceptado por el preflight. |
| Archivo legado sin manifiesto SHA256SUMS | Aceptado; conserva compatibilidad con copias existentes. |
| Checksum incorrecto | Rechazado. |
| database.dump vacío | Rechazado. |
| Volcado que el stub pg_restore no puede leer | Rechazado. |
| Falta moodledata | Rechazado. |
| Nombre con ruta padre insegura | Rechazado, o el tar no pudo ser creado con la herramienta de prueba. |
| Enlace simbólico dentro de moodledata | Rechazado por el filtro de tipos. |

El script completo del bloque de preflight se probó dentro del arnés; las herramientas de infraestructura fueron sustituidas y nunca se llamó a install, psql, DROP SCHEMA ni a la copia sobre el volumen activo. No se conectó a Railway ni a PostgreSQL. El resultado valida el flujo de control y las barreras locales, no la restaurabilidad de un dump real.


### Bloqueo fail-closed de la restauración — 20 de diciembre de 2026

La revisión decidió que advertir “no ejecutar” no era suficiente mientras el script aún contenía y ejecutaba el cutover destructivo. Por seguridad, la propuesta ahora elimina por completo la ruta que escribía la página de mantenimiento, ejecutaba `DROP SCHEMA`, importaba contra la base productiva y reemplazaba el directorio activo.

La versión propuesta de `moodle-restore` ahora hace únicamente:
- validación de la clave de día o archivo local;
- listado, allowlist de rutas y rechazo de enlaces/archivos especiales;
- extracción a un directorio temporal;
- validación de tamaño/checksum y legibilidad del dump mediante `pg_restore --list`;
- salida explícita con código 2 después del preflight, declarando que no hubo cambios en base de datos ni en `moodledata`.

Esto significa que **la función de restauración no está disponible en esta propuesta**. La mejora impide que se ejecute accidentalmente el cutover no reversible, pero no resuelve la recuperación ante desastre. No ejecutar el comando esperando que restaure datos; sirve para comprobar un archivo.

También se limita el argumento de descarga a las siete claves de día permitidas; las entradas arbitrarias no se interpolan en la ruta de descarga.

**Pruebas requeridas para esta revisión:** `bash -n`; archivo sintético válido que debe superar el preflight y terminar con código 2; checksum incorrecto, archivo sin `moodledata`, ruta no permitida, enlace y volcado ilegible que deben rechazarse antes de la salida; argumento remoto inválido que debe rechazarse sin ejecutar `curl`. No se debe invocar `psql`, `install`, `DROP SCHEMA`, `chown` ni escribir en `/var/moodledata` durante estas pruebas.


### Pruebas del modo preflight-only — 20 de diciembre de 2026

Se ejecutó un arnés local con un archivo tar sintético y un stub de `pg_restore`. Resultados observados:
- `bash -n` pasó para una copia aislada del script.
- Un argumento remoto que no corresponde a Mon–Sun se rechazó con código 2 antes de ejecutar `curl`.
- Un paquete sintético válido con `database.dump`, manifiesto SHA-256 y `moodledata` pasó el preflight; el proceso terminó deliberadamente con código 2 y mensajes que confirman que no se modificaron PostgreSQL ni el volumen.
- Un checksum alterado se rechazó con código 1.
- Un enlace simbólico dentro de `moodledata` se rechazó por tipo de entrada con código 1.

El arnés usó volcados ficticios y un stub; no utilizó credenciales, no conectó a Railway/PostgreSQL, no ejecutó `install`, `psql`, `DROP SCHEMA`, `chown` ni escribió en `/var/moodledata`.

**Resultado y limitación:** la propuesta ahora impide que el comando actual realice una restauración destructiva accidental, pero también significa que no existe una función de restauración operativa en esta rama. Solo comprueba que ciertos archivos superan el preflight. La recuperación ante desastre sigue sin demostrarse y requiere una herramienta de cutover reversible, una restauración aislada real y rollback probado.


### Endurecimiento del generador de respaldos — 21 de diciembre de 2026

La revisión estática del script `moodle-backup` detectó que el archivo local usaba una ruta fija por día UTC (`/tmp/moodle-Día.tar.gz`) y que el trap de salida eliminaba esa ruta compartida. Dos ejecuciones podían interferir y una podía borrar el archivo temporal de la otra.

La propuesta cambia el archivo de trabajo a un directorio exclusivo creado con `mktemp -d`, aplica `umask 077` y elimina únicamente ese directorio propio al terminar. Conserva el nombre remoto de siete ranuras semanales (`moodle-Mon.tar.gz` a `moodle-Sun.tar.gz`) para no crear objetos ilimitados en el bucket.

Controles añadidos:
- Rechaza variables requeridas de bucket/endpoint/credenciales vacías.
- Exige endpoint HTTPS con formato de host, sin ruta ni fragmento.
- Comprueba que `/var/moodledata` exista y no sea un enlace simbólico.
- Comprueba que el archivo tar se haya creado y que pueda listarse completo antes de subirlo.
- Verifica que el archivo incluya `database.dump`, `SHA256SUMS` y contenido de `moodledata`.
- Conserva la exclusión de cachés/sesiones regenerables y la rotación de siete claves remotas.

**Prueba local aislada:** `bash -n` pasó; dos ejecuciones simultáneas con `pg_dump` y `curl` sustituidos por stubs utilizaron rutas temporales distintas, validaron archivos tar sintéticos, excluyeron la caché, eliminaron sus archivos temporales y conservaron el nombre remoto del día UTC. La falta de credenciales y un endpoint HTTP se rechazaron. No se usaron credenciales reales, no se conectó al bucket y no se leyó ni escribió el almacenamiento productivo.

**Limitaciones que permanecen:** el programador automático existe en `railway-entrypoint.sh`: si `S3_BUCKET` está configurado, invoca el generador cada día a las 03:00 UTC. La configuración productiva contiene los nombres de las cinco variables S3 necesarias. La metadata del bucket muestra las siete claves semanales (`moodle-Mon.tar.gz` a `moodle-Sun.tar.gz`) actualizadas diariamente entre el 15 y el 21 de diciembre de 2026, entre 03:00:04 y 03:00:05 UTC. Esto confirma cargas recientes al bucket, no integridad del contenido ni restaurabilidad. Dos ejecuciones del mismo día siguen compartiendo deliberadamente la misma clave remota y la última subida correcta reemplaza la anterior. No hay alerta independiente documentada para una copia fallida o envejecida.


### Protección de credenciales de carga — 21 de diciembre de 2026

Se eliminó el paso de credenciales S3 mediante el argumento `-u` de la línea de comandos. El script prepara el campo `user` de la configuración de curl y lo entrega por entrada estándar (`--config -`); luego elimina del entorno del proceso las variables de clave antes de invocar el cliente. También rechaza saltos de línea en las claves para impedir inyección de directivas en esa configuración.

**Prueba local aislada:** un stub de `curl` comprobó que las credenciales de prueba llegan por su stdin de configuración, no aparecen en sus argumentos y no se heredan en su entorno. La sintaxis Bash, el empaquetado sintético, las exclusiones, el nombre de clave semanal y el rechazo de credenciales/endpoint inválidos también pasaron. No se probaron credenciales reales, endpoint remoto ni bucket.


**Comprobación adicional del parser curl:** el binario curl 8.10.1 local aceptó configuraciones recibidas por stdin con credenciales normales y con comillas/barra inversa escapadas, usando únicamente el protocolo local `file://`. No se abrió conexión de red ni se probaron claves reales.


**Endurecimiento adicional:** las variables secretas se desexportan inmediatamente al inicio del script, antes de llamar a `printenv`, `sed` o `tr`; luego se eliminan del shell antes de invocar curl. Un arnés con wrappers verificó que esos procesos auxiliares tampoco reciben `S3_ACCESS_KEY_ID` ni `S3_SECRET_ACCESS_KEY` en su entorno. Bash sintáctico, paquete sintético, stdin de curl y validaciones negativas pasaron. El test no conectó a Railway ni utilizó claves reales.


### Consistencia temporal entre base de datos y moodledata — 21 de diciembre de 2026

La revisión del generador identificó un bloqueo que no se corrige únicamente con temporales únicos o checksums: `pg_dump` obtiene una instantánea transaccional de PostgreSQL y, después, `tar` recorre `/var/moodledata`. El script no activa ni verifica el modo mantenimiento y no toma una instantánea coordinada del volumen. Si el campus recibe entregas, archivos u otros cambios mientras ambas operaciones se ejecutan, el volcado y los archivos pueden representar momentos distintos.

Esto puede dejar:
- filas de la base que referencian un archivo que no quedó dentro del tar;
- archivos dentro del tar cuya metadata todavía no aparece en el volcado;
- una mezcla de versiones de archivos modificados durante la copia.

Moodle considera esenciales tanto la base de datos como los archivos subidos de `moodledata` y recomienda evitar cambios durante la copia. Su guía de migración ordena activar mantenimiento para impedir nuevas adiciones durante el procedimiento. Fuentes oficiales: [Moodle 5.2 — Site backup](https://docs.moodle.org/502/en/site_backup) y [Moodle 5.2 — Moodle migration](https://docs.moodle.org/502/en/Moodle_migration).

**Bloqueo operativo:** hasta que se implemente y pruebe un mecanismo coordinado, no debe afirmarse que el archivo es una copia coherente del campus ni ejecutarse el generador en plena actividad estudiantil. Las opciones sin servicio adicional son:
1. ventana de mantenimiento aprobada y verificada, deteniendo las escrituras de Moodle y tareas que cambien archivos durante la captura;
2. instantáneas coordinadas de base de datos y volumen, si la plataforma existente permite demostrar su coherencia temporal.

No se activó mantenimiento, no se interrumpieron usuarios ni se modificó el script para hacerlo automáticamente. La captura coordinada permanece pendiente de diseño y prueba; cualquier ventana de mantenimiento debe contar con autorización operativa explícita.

### Confirmación de programación nocturna en producción — 21 de diciembre de 2026

Se contrastó el commit que ejecuta producción (`95adba103ac3472f0f61ab65f1ef453712ff624e`) con `railway-entrypoint.sh`: cuando `S3_BUCKET` está configurado, la imagen inicia un bucle que llama a `moodle-backup` cada día a las 03:00 UTC. La consulta de solo lectura de variables confirmó que existen los nombres `S3_BUCKET`, `S3_ENDPOINT`, `S3_ACCESS_KEY_ID`, `S3_SECRET_ACCESS_KEY` y `S3_REGION`; los valores permanecieron ocultos.

La lista de solo lectura del bucket productivo mostró los siete objetos semanales con estas marcas de última modificación:

| Clave | Última modificación (UTC) | Tamaño |
|---|---|---:|
| `moodle-Tue.tar.gz` | 15 dic 2026, 03:00:05 | 13.606.122 bytes |
| `moodle-Wed.tar.gz` | 16 dic 2026, 03:00:05 | 13.625.673 bytes |
| `moodle-Thu.tar.gz` | 17 dic 2026, 03:00:05 | 13.632.598 bytes |
| `moodle-Fri.tar.gz` | 18 dic 2026, 03:00:05 | 13.636.955 bytes |
| `moodle-Sat.tar.gz` | 19 dic 2026, 03:00:04 | 13.645.025 bytes |
| `moodle-Sun.tar.gz` | 20 dic 2026, 03:00:05 | 13.646.189 bytes |
| `moodle-Mon.tar.gz` | 21 dic 2026, 03:00:05 | 13.644.490 bytes |

**Corrección de conclusión anterior:** el respaldo sí tiene programación automática y las siete ranuras están recibiendo objetos. La revisión no debe afirmar que el proceso sea manual o que no haya programación. Sin embargo, el generador desplegado en `main` es la versión antigua: usa un único archivo local fijo por día, no incluye manifiesto SHA-256, pasa credenciales como opción `curl -u` y no realiza preflight de tipos del tar. Los controles mejorados en esta PR aún no están desplegados.

### Exclusión mutua entre cron y generador de respaldos — propuesta

El mismo `railway-entrypoint.sh` ejecuta `moodle cron` en un bucle cada 60 segundos. Por tanto, la captura de base y `moodledata` podía coincidir con tareas programadas o tareas ad hoc.

La rama #52 ahora propone:
- cron adquiere un bloqueo compartido en `/run/moodle-task-processing.lock` durante cada ejecución;
- `moodle-backup` adquiere un bloqueo exclusivo y espera hasta 300 segundos;
- si no puede esperar a que termine cron, aborta antes de `pg_dump` y no sube una copia parcial;
- la validación previa a la carga revisa también las rutas permitidas y los tipos de archivo. Solo acepta directorios y archivos regulares, igual que el preflight de restauración; los enlaces simbólicos, enlaces duros y archivos especiales hacen que la carga se cancele.

**Pruebas locales aisladas:** el archivo sintético regular superó la validación y un archivo sintético con symlink fue rechazado; la sintaxis de los fragmentos Bash pasó. Un ensayo con el usuario `www-data` sostuvo un bloqueo compartido durante una tarea simulada y verificó que el bloqueo exclusivo de respaldo esperó hasta que aquella terminó. No se consultó ni bloqueó cron en producción.

**Límite que persiste:** la coordinación de cron no bloquea solicitudes HTTP en curso ni nuevas operaciones de usuarios. El script no activa mantenimiento por sí mismo porque hacerlo a las 03:00 UTC interrumpiría el campus y no existe una ventana aprobada. La guía de migración Moodle recomienda mantenimiento para impedir nuevas incorporaciones y advierte que los administradores no quedan necesariamente bloqueados por esa opción. Por ello R-82 sigue abierto: los bloqueos de cron reducen concurrencia de tareas de fondo, pero todavía no demuestran una instantánea coherente entre PostgreSQL y el volumen. Fuentes: [Moodle 5.2 — Moodle migration](https://docs.moodle.org/502/en/Moodle_migration), [Administration via command line](https://docs.moodle.org/502/en/Administration_via_command_line), [Scheduled tasks](https://docs.moodle.org/502/en/admin/tasklogs).
### Endurecimiento del flujo de lectura del respaldo — 21 de diciembre de 2026

El validador `moodle-restore` también descargaba los objetos de S3 pasando `-u access:secret` como argumento de `curl`. Se cambió para leer las claves al inicio, desexportarlas, validar HTTPS/host y saltos de línea, enviar el campo `user` mediante `curl --config -` por stdin y eliminar las claves del shell antes de ejecutar el cliente.

**Prueba local aislada:** un archivo sintético local superó el preflight y el comando terminó deliberadamente con código 2; una descarga simulada por stub de curl recibió credenciales solo por stdin (sin credenciales en argv/env), el archivo descargado superó el preflight y el comando terminó con código 2; un archivo con symlink fue rechazado con código 1. `bash -n` pasó. No hubo descargas reales del bucket, conexión de red, importación de base de datos ni escrituras en moodledata.

### Dependencia de bloqueo en la imagen — 21 de diciembre de 2026

Se añadió `util-linux` a las dependencias de ejecución de la imagen y una comprobación `command -v flock` durante el build, porque el mecanismo compartido/exclusivo de coordinación depende de esa utilidad. La comprobación en el entorno local encontró `/usr/bin/flock`; no se ha construido ni desplegado una nueva imagen para Railway.
### Resultado explícito del job automático — 21 de diciembre de 2026

El bucle de respaldo propuesto en `railway-entrypoint.sh` ahora escribe un marcador de inicio y uno de resultado (`SUCCEEDED` o `ERROR ... FAILED; exit=...`) con hora UTC en el log de la aplicación. El servicio continúa funcionando aunque el respaldo falle; el fallo queda más fácil de localizar en los registros existentes, pero no se genera una alerta externa ni se modifica la configuración de monitorización de Railway.

Prueba de flujo local: el bloque Bash se comprobó con una ejecución simulada exitosa y otra fallida (código 17); ambos caminos escribieron el marcador esperado y el segundo no detuvo el proceso contenedor. No se ejecutó el programador de producción.
### Matriz adicional de ejecución sintética — 21 de diciembre de 2026

Se probó en el contenedor aislado una copia temporal del flujo del nuevo generador y del preflight; no se ejecutó el comando contra producción:

| Prueba | Resultado |
|---|---|
| Generador: `bash -n` | Aprobado. |
| Archivo regular sintético | Se empaquetó y superó las comprobaciones de rutas/tipos. |
| Exclusión de `moodledata/cache` | Confirmada en el archivo generado. |
| Credenciales S3 simuladas | El stub de curl recibió `user` por stdin; las claves no aparecieron en argv ni en el entorno del proceso hijo. |
| Enlace simbólico dentro de `moodledata` | Rechazado antes de ejecutar la carga. |
| Validador: archivo sintético local con checksum | Superó preflight y se detuvo deliberadamente con código 2. |
| Validador: descarga por curl stub de una clave de día | Credenciales por stdin, sin fuga a argv/env; superó preflight y se detuvo con código 2. |
| Validador: enlace simbólico | Rechazado con código 1 antes de extracción. |
| Exclusión mutua cron/backup | Un bloqueo compartido mantenido a través de `runuser -u www-data` hizo esperar al bloqueo exclusivo hasta terminar la tarea simulada. |
| Registro de resultado programado | El camino sintético exitoso y el fallido (exit 17) escribieron el marcador correspondiente y el loop siguió vivo. |

Los stubs reemplazaron `pg_dump`, `curl` y `pg_restore`; no se usaron claves reales ni el bucket, no se descargó ningún respaldo real, no se ejecutó una importación de base de datos ni se escribieron datos productivos. El Dockerfile no se construyó en Railway y los fragmentos aún requieren CI/build integral.
### Estado del restaurador que sigue desplegado — 21 de diciembre de 2026

Se comparó el código del despliegue productivo (`main` en el commit `95adba103ac3472f0f61ab65f1ef453712ff624e`) con la propuesta. El archivo productivo `moodle-restore` (blob `a5e46e83165bb969b57b3cfa35621e52dcbbaeaa`) aún contiene la secuencia destructiva: crea `climaintenance.html`, ejecuta `DROP SCHEMA public CASCADE`, importa con `pg_restore`, elimina los elementos activos de `/var/moodledata` con `rm -rf` y después extrae los archivos.

**Advertencia operativa:** no ejecutar el restaurador de producción ni asumir que está en modo preflight. Ese procedimiento puede destruir datos si la importación o la extracción falla. La versión segura de esta PR reemplaza esas operaciones por validación de archivos y salida deliberada con código 2, pero sigue sin estar fusionada ni desplegada.

El despliegue activo no se modificó. No se ejecutó ningún comando de restauración, SQL destructivo, mantenimiento ni borrado de archivos.
### Inventario de respaldos nativos de volúmenes Railway — 21 de diciembre de 2026

Se consultó el inventario de solo lectura de respaldos y calendarios nativos de Railway para los dos servicios con volumen:

| Servicio | Copias nativas encontradas | Calendarios configurados |
|---|---:|---|
| Moodle (`/var/moodledata`) | 0 | Ninguno |
| PostgreSQL (`/var/lib/postgresql/data`) | 0 | Ninguno |

La función Railway de backup de volúmenes permite crear copias manuales y calendarios diarios/semanales/mensuales, pero las herramientas de Railway la identifican como una función del plan Pro. Por la restricción de coste cero, no se creó ninguna copia, no se configuró ningún calendario y no se cambió el plan. La existencia de los siete archivos del bucket S3 no equivale a contar con un snapshot nativo del volumen; son mecanismos diferentes.

R-83 se incorpora al registro maestro: hoy la capa de recuperación verificada consiste en los archivos del bucket S3 producidos por el script nocturno; no hay segunda capa nativa de volumen. Antes de considerar suficiente la estrategia debe probarse la restauración real del archivo combinado DB + moodledata en aislamiento.
### Confirmación por log del último respaldo nocturno — 21 de diciembre de 2026

Una consulta de solo lectura de los logs de Railway para el servicio Moodle, entre 00:00 y 23:59 UTC del 21/12, devolvió una línea de nivel `info` a las **03:00:05.129 UTC**: `moodle-backup: uploaded moodle-Mon.tar.gz (14M)`. Coincide con la metadata del objeto `moodle-Mon.tar.gz` del bucket (`03:00:05 UTC`, 13.644.490 bytes). Esto verifica que el script productivo terminó y reportó la carga del objeto ese día; no demuestra que el contenido sea consistente, que el dump sea restaurable ni que el volumen tenga un snapshot nativo.