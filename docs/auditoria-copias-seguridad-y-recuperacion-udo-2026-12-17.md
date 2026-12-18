# Auditoría de copias de seguridad y recuperación — Universidad del Oriente

**Fecha:** 17 de diciembre de 2026  
**Rama:** `qa/acceptance-closeout-2026-12-17`  
**Base de producción auditada:** `95adba103ac3472f0f61ab65f1ef453712ff624e`  
**Alcance:** revisión estática de scripts de copia/restauración y prueba local sintética del verificador. No se descargaron copias reales ni se ejecutó una restauración.

## 1. Resultado ejecutivo

La automatización de copias está implementada: el arranque programa una copia diaria a las 03:00 UTC cuando existe `S3_BUCKET`; el script crea un dump PostgreSQL en formato custom y empaqueta `moodledata` excluyendo cachés y directorios temporales. En las comprobaciones operativas previas se observaron siete subidas consecutivas, del 11 al 17 de diciembre de 2026, con tamaños registrados entre 3,1 y 14 MB.

Eso demuestra que el proceso ha producido y subido objetos en esas fechas. **No demuestra que se puedan restaurar correctamente, que el contenido de la base y los archivos sea coherente entre sí ni que la aplicación vuelva a funcionar después de una recuperación.**

## 2. Hallazgos

### BK-01 — La recuperación es destructiva y no tiene prevalidación completa
**Prioridad:** crítica para ejecutar restauraciones; no es un fallo del proceso diario de copia.

El script `moodle-restore`:
1. Extrae `database.dump` del archivo.
2. Activa una página de mantenimiento.
3. Ejecuta `DROP SCHEMA public CASCADE` y crea un esquema nuevo.
4. Restaura la base con `pg_restore`.
5. Elimina el contenido actual de `/var/moodledata` (excepto la página de mantenimiento).
6. Extrae el `moodledata` del archivo y cambia sus propietarios.
7. Ejecuta la posible actualización de Moodle y limpia cachés.

Por tanto, no debe usarse como una prueba en producción. Si el contenido del archivo está incompleto o la extracción de `moodledata` falla después de borrar los datos existentes, la instancia podría quedar parcialmente restaurada y en mantenimiento. La revisión no ejecutó este script.

**Control:** realizar la restauración solo en un entorno aislado, con una base de datos y volumen de datos separados. No se debe improvisar un entorno de prueba de pago ni crear nuevos servicios sin autorización.

### BK-02 — El archivo se valida parcialmente antes de restaurar, pero no se hace una prevalidación integral
**Prioridad:** alta.

El script de restauración extrae el dump de base de datos antes de borrar el esquema, pero no lista/verifica íntegramente el archivo comprimido ni comprueba previamente que el archivo contenga la estructura esperada de `moodledata/filedir`. La integridad de la parte final del archivo puede descubrirse después de haber empezado las operaciones destructivas.

**Control implementado en esta rama:** nuevo comando `moodle-backup-verify`. Verifica el flujo completo gzip/tar, comprueba que existan `database.dump` y `moodledata/filedir`, extrae únicamente el dump a un directorio temporal privado y ejecuta `pg_restore --list` para confirmar que el índice/tabla de contenido del dump se puede leer. No ejecuta `pg_restore` contra una base de datos y no reemplaza archivos de Moodle.

La herramienta informa tamaño, cantidad de entradas y SHA-256 del archivo inspeccionado. El hash calculado permite registrar esa copia concreta; no es una validación de autenticidad frente a un hash de confianza almacenado por separado.

### BK-03 — La base y los archivos se empaquetan en momentos distintos
**Prioridad:** alta; riesgo de coherencia bajo escrituras concurrentes.

`moodle-backup` ejecuta primero `pg_dump` y después empaqueta `/var/moodledata`. No activa modo mantenimiento, no pausa las escrituras de Moodle y no utiliza una instantánea coordinada de la base de datos y del volumen. Si durante esa ventana un usuario sube, elimina o modifica archivos o actividades, la copia SQL y el árbol de archivos podrían representar instantes diferentes.

El riesgo se reduce cuando no hay actividad, pero no queda eliminado ni medido por el script actual.

**Control requerido para aceptación:** prueba aislada de recuperación y comparación entre registros de archivos, cursos, intentos y evidencias. Para mejorar la consistencia de futuras copias, diseñar una ventana de mantenimiento breve o un mecanismo de snapshot/backup coordinado, midiendo impacto y sin comprar recursos nuevos.

### BK-04 — Los errores de la tarea nocturna no se convierten en una alarma de servicio
**Prioridad:** media.

El entrypoint ejecuta `moodle-backup || true` dentro del bucle programado. Un error de backup no detiene el servicio ni hace fallar el despliegue; esto evita que una copia fallida tire Moodle, pero también significa que la salud de Moodle puede permanecer verde aunque una copia falle. La salida de error puede aparecer en logs, pero no se observó un control de alerta específico que detecte una copia ausente.

**Control requerido:** monitorizar la fecha/hora del último objeto y registrar explícitamente resultado y duración de cada copia. No añadir servicios de monitorización de pago.

### BK-05 — Los objetos rotan por nombre de día de la semana
**Prioridad:** media.

El nombre `moodle-Mon.tar.gz` a `moodle-Sun.tar.gz` se reutiliza cada semana. Esto mantiene una rotación sencilla de siete objetos, pero el nombre no identifica por sí solo una fecha histórica ni conserva varias generaciones del mismo día. Antes de iniciar una restauración se debe confirmar la fecha real de creación del objeto en el bucket.

## 3. Verificador incorporado en esta rama

Se creó el ejecutable `moodle-backup-verify` y se añadió a la lista de archivos que el Dockerfile copiaría a la imagen. También se documentó su uso en el README de esta rama.

Ejemplo de uso una vez que el cambio se apruebe, integre y despliegue:
- `moodle-backup-verify Wed`: descarga e inspecciona el objeto del miércoles usando las variables S3 existentes.
- `moodle-backup-verify /ruta/moodle-Wed.tar.gz`: inspecciona un archivo local.

El verificador solo lee/descarga el archivo y crea archivos temporales locales que elimina al terminar. No escribe en PostgreSQL, no toca `/var/moodledata`, no cambia el objeto del bucket y no activa servicios nuevos.

**Limitación importante:** un resultado `PASS` confirma legibilidad del archivo y del índice del dump, no una restauración real, consistencia entre la base y los archivos, ni aceptación funcional de Moodle.

## 4. Pruebas realizadas aquí

- `bash -n` sobre el nuevo script: **PASS**.
- Prueba local sintética con un archivo tar.gz de muestra, un archivo real en la estructura content-addressed `moodledata/filedir/ab/<hash>` y un comando `pg_restore` simulado: **PASS**.
- Pruebas negativas: se rechazó una copia sin archivos reales en `filedir`, un dump PostgreSQL con tabla de contenido vacía, un archivo gzip/tar corrupto y una clave de día no válida: **PASS**.
- No se usó un archivo de producción, credenciales S3 ni la base de datos de la Universidad.
- No se ha ejecutado el verificador dentro del contenedor de producción; la herramienta solo está en esta rama.
- No se ha probado una restauración completa.

La prueba sintética valida el flujo, la comprobación de archivos reales en el filedir y el rechazo de un dump sin entradas PostgreSQL. No sustituye una ejecución con un respaldo real del bucket ni una restauración completa.

## 5. Acciones pendientes para aprobar recuperación

- [ ] Integrar el verificador solo después de revisión técnica y de un despliegue controlado autorizado.
- [ ] Inspeccionar una copia real del bucket sin restaurarla.
- [ ] Documentar tamaño, hash, número de archivos y contenido del dump de la copia seleccionada.
- [ ] Restaurar esa copia en un entorno aislado con base y volumen independientes.
- [ ] Verificar inicio de sesión de cuentas de prueba, cursos, actividades, calificaciones, intentos, entregas y archivos.
- [ ] Comparar los registros y evidencias antes y después de la restauración.
- [ ] Medir tiempo de recuperación y anotar pasos manuales.
- [ ] Definir control gratuito de antigüedad/resultado de backup sin exponer secretos.

## 6. Protección de producción y costos

No se ejecutó `moodle-restore`, no se descargó ningún objeto desde el bucket, no se leyó ni modificó la base activa, no se modificó `/var/moodledata`, no se desplegó la rama y no se contrataron servicios. El único cambio realizado fue añadir código y documentación en `qa/acceptance-closeout-2026-12-17`.

## 7. Decisión

La existencia de copias nocturnas está respaldada por logs previos; la recuperación funcional sigue **sin demostrar**. Mantener la restauración en estado HOLD hasta completar una prueba aislada. El comando de verificación está listo para revisión, no para considerarse ya incorporado a la instancia en producción.
