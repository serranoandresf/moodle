# Runbook de respaldo coherente y restauración reversible — UDO

**Fecha:** 21 de diciembre de 2026  
**Estado:** diseño preventivo; no autorizado para ejecución en producción.  
**Regla:** no ejecutar `moodle-restore` del commit productivo actual.

## 1. Propósito y estado real

Este documento define las condiciones que deben cumplirse antes de afirmar que un respaldo del campus es íntegro y restaurable. No activa tareas, no cambia variables, no pone Moodle en mantenimiento y no realiza una restauración.

Estado observado en producción:
- El entrypoint del commit `95adba103ac3472f0f61ab65f1ef453712ff624e` programa `moodle-backup` todos los días a las 03:00 UTC si existe `S3_BUCKET`.
- El bucket `Backups` contiene las siete claves semanales, con cargas recientes del 15 al 21 de diciembre de 2026. El log del 21/12 a las 03:00:05.129 UTC informa `moodle-backup: uploaded moodle-Mon.tar.gz (14M)`.
- No se encontró ningún backup nativo ni calendario en los volúmenes de Moodle y PostgreSQL.
- El script productivo `moodle-restore` todavía ejecuta `DROP SCHEMA public CASCADE`, `pg_restore` y el borrado del contenido activo de `/var/moodledata`. No debe ejecutarse.
- La versión preflight-only de `moodle-restore` y los controles nuevos de `moodle-backup` están en una PR en borrador, sin fusionar ni desplegar.

Una carga subida no es una restauración demostrada. Moodle necesita conservar, como conjunto, la base de datos y los archivos subidos de `moodledata`; el código/plugins también debe corresponder a la versión restaurada. Véase [Moodle 5.2 — Site backup](https://docs.moodle.org/502/en/site_backup).

## 2. Reglas obligatorias

1. Nunca ejecutar el restaurador productivo mientras contenga `DROP SCHEMA` y `rm -rf /var/moodledata`.
2. No considerar el modo preflight-only como herramienta de recuperación: su salida 2 significa que valida y se detiene sin restaurar.
3. No realizar una captura de la base y de `moodledata` mientras continúen escrituras web no controladas.
4. No considerar suficiente el modo mantenimiento de Moodle por sí solo: Moodle documenta que los administradores pueden seguir accediendo. La ventana debe bloquear también los accesos administrativos y otras rutas de escritura. Véase [Moodle 5.2 — Moodle migration](https://docs.moodle.org/502/en/Moodle_migration).
5. No borrar, truncar ni reemplazar el backup anterior mientras no se haya verificado una restauración aislada y un rollback.
6. No habilitar funciones Railway Pro, snapshots ni servicios adicionales sin aprobación expresa del gasto. Las consultas actuales muestran cero backups nativos y cero calendarios en los dos volúmenes.

## 3. Preparación de una ventana autorizada

La siguiente secuencia solo se ejecutará después de que el responsable del campus apruebe por escrito fecha, duración, impacto y comunicación a estudiantes.

### Antes de la ventana

- Confirmar una persona responsable y otra revisora.
- Avisar que el campus estará temporalmente en solo lectura/no disponible; indicar la hora local de Colombia y UTC.
- Verificar que no haya cuestionarios de intento único en curso, entregas activas ni calificaciones pendientes de envío. Posponer la ventana si los hay.
- Comprobar espacio libre suficiente para el archivo temporal y la copia de `moodledata`.
- Confirmar que el backup se escribirá en una clave temporal nueva; no sobrescribir la última copia válida antes de aceptar la nueva.
- Verificar commit exacto de Moodle, Moodle versión 5.2.x, versión de plugins, variables de conexión sin mostrar secretos y configuración del volumen.
- Confirmar que existe una ruta para bloquear el tráfico HTTP, incluidos administradores y accesos directos, y para impedir nuevas sesiones durante la captura. Si esa ruta no puede garantizarse, cancelar la ventana.
- Confirmar que el bucle cron y las tareas ad hoc pueden quedar detenidos y que no hay tareas de mantenimiento de archivos en curso.

### Congelación de escrituras

1. Activar el modo mantenimiento mediante el mecanismo oficial Moodle.
2. Bloquear en el perímetro el acceso HTTP de usuarios y administradores a todas las rutas de escritura; mostrar una página estática de mantenimiento. No confiar únicamente en el aviso de Moodle porque los administradores pueden eludirlo.
3. Detener nuevas sesiones y esperar a que terminen o se cancelen de forma controlada las solicitudes, subidas, entregas y tareas en curso.
4. Detener cron y tareas ad hoc mientras dure la captura. La propuesta #52 incorpora un bloqueo exclusivo de backup y compartido de cron; ese cambio no está desplegado y solo coordina cron, no el tráfico HTTP.
5. Verificar por dos vías independientes que no existan escrituras web ni tareas en curso. Registrar hora UTC de congelación y responsable.

### Captura del par base de datos + archivos

1. Tomar el dump PostgreSQL y la copia completa de `moodledata` mientras se mantiene el mismo estado congelado.
2. Crear un manifiesto de la captura con hora UTC de inicio/fin, commit de Moodle, versión de Moodle/plugins, nombres de los dos componentes y hashes.
3. Validar que el dump es legible con `pg_restore --list`, que la lista del tar está completa y que no contiene rutas absolutas, rutas padre, enlaces ni archivos especiales.
4. Calcular y conservar el checksum del dump y un checksum externo del archivo comprimido completo. El checksum no prueba coherencia temporal; solo ayuda a detectar corrupción.
5. Cargar a una clave temporal del bucket, comprobar el objeto y su tamaño y conservar la copia anterior hasta aceptar la nueva.
6. Registrar resultados y responsables en la bitácora de la ventana.
7. Reactivar cron y solo después retirar el bloqueo HTTP y el mantenimiento, una vez comprobado que Moodle responde y que los archivos permanecen accesibles.

Si cualquier validación falla, no publicar el nuevo objeto como la copia vigente; conservar evidencia del error, mantener la copia anterior y abortar la aceptación. La decisión de reabrir el campus corresponde al responsable de la ventana.

## 4. Prueba aislada de restauración

La prueba utiliza una copia autorizada y un entorno aislado sin conexión a la base productiva ni al volumen activo.

- Ejecutar primero el modo preflight-only. La salida prevista es código 2 con mensaje de que no se modificaron base de datos ni `moodledata`.
- Restaurar el dump en una base temporal y extraer los archivos a un directorio/volumen separado.
- Usar la versión de código y plugins exactamente correspondiente al manifiesto. No apuntar el Moodle productivo a la base o archivos temporales.
- Arrancar una instancia aislada y ejecutar pruebas de lectura de cursos, archivos, cuentas ficticias, intentos, respuestas, entregas, calificaciones, rúbricas, finalización y acceso por roles.
- Comparar una muestra definida de filas/archivos entre los datos capturados y los datos restaurados. No exportar datos personales a reportes de prueba.
- Probar un fallo intencional durante la restauración aislada y confirmar que la copia de origen permanece intacta.
- Guardar logs, hashes, resultados y aprobación de dos revisores.

Una restauración real no se considera aprobada por el mero éxito de `pg_restore --list`: la aplicación debe arrancar y conservar datos académicos y archivos vinculados.

## 5. Condiciones para cualquier cutover futuro

No se autoriza un cutover hasta disponer de un mecanismo probado que:
- construya una base candidata y un directorio de datos candidato sin tocar los activos;
- congele escrituras durante el intercambio;
- cambie base de datos y `moodledata` como un par coherente;
- conserve la base y el volumen originales sin modificación;
- tenga un procedimiento de reversión probado si la aplicación falla;
- valide login, cursos, archivos, intentos, notas, entregas y finalización tras el cambio;
- documente tiempo de indisponibilidad, pérdida máxima de datos y quién autoriza volver a abrir.

Si no se puede demostrar un intercambio y rollback reversibles para ambos componentes, no hacer cutover.

## 6. Evidencia de aceptación

Cada ejecución debe registrar: ventana aprobada, responsables, commit/versiones, hora UTC de congelación, evidencia de bloqueo de tráfico HTTP, estado de cron/tareas, hashes, tamaños de los archivos, resultado de `pg_restore --list`, resultado de restore aislado, pruebas de Moodle, resultado de rollback y decisión de reapertura.

## 7. Situación actual

- Este runbook es diseño, no una orden de trabajo para producción.
- La automatización nocturna existente continúa ejecutando la versión antigua hasta que una PR aprobada se fusione y despliegue.
- Los bloqueos compartido/exclusivo de cron, la validación de archivos y el registro explícito de resultado están preparados en la PR #52; no se han desplegado.
- El bloqueo de escrituras HTTP y la captura temporalmente coherente todavía no están implementados.
- El restaurador productivo actual es destructivo y no debe ejecutarse.
- No se activó mantenimiento, no se hizo restauración, no se creó ninguna infraestructura ni se incurrió en gastos.
