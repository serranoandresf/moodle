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

**Limitaciones que permanecen:** el script sigue siendo manual, no un programador nocturno; dos ejecuciones del mismo día seguirían apuntando deliberadamente a la misma ranura remota y la última subida correcta reemplaza la anterior. No se ha probado una descarga ni restauración real. La integridad y restaurabilidad de las siete copias sigue sin certificarse.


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
