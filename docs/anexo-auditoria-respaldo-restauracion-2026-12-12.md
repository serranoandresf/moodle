# Auditoría de respaldo y restauración Moodle

**Corte:** 12 de diciembre de 2026  
**Alcance:** lectura estática de moodle-backup, moodle-restore, entrypoint y documentación operativa. No se ejecutó backup ni restore.

## 1. Ruta de respaldo identificada

El script moodle-backup:
- ejecuta pg_dump en formato custom y crea un archivo comprimido con ese dump y /var/moodledata;
- excluye subdirectorios regenerables como cache, localcache, sessions, temp, trashdir y lock;
- sube el archivo mediante curl con firma AWS SigV4 al endpoint S3 configurado;
- usa el día de la semana en el nombre del objeto, por lo que conserva una ventana nominal de siete respaldos diarios;
- borra el archivo temporal local al salir.

El entrypoint solo inicia el ciclo diario a las 03:00 UTC cuando S3_BUCKET no está vacío. La rutina falla sin detener el servicio principal porque el ciclo llama moodle-backup || true. Esto hace necesario revisar las tareas/logs de backup y no inferir que hubo copia exitosa solo por ver Moodle Online.

## 2. Riesgo de consistencia entre base de datos y moodledata

El script ejecuta pg_dump primero y empaqueta moodledata después. No activa modo mantenimiento ni suspende matrículas, entregas, evaluaciones, subida de archivos o tareas cron durante esa operación. Por tanto, ambas partes pueden representar momentos distintos si una operación escribe en la base de datos o en el directorio de datos entre el dump y el cierre del tar.

Una referencia de archivo podría quedar registrada en la base de datos pero no aparecer en el archivo de datos, o el archivo podría incorporarse sin que el estado correspondiente quede en el dump. Esto es un riesgo potencial de consistencia; no hay evidencia de que una copia existente esté corrupta, pues todavía no se localizó ni verificó un objeto real.

**Control propuesto:** para una copia de recuperación completa, usar una ventana de mantenimiento/quiescencia que impida escrituras relevantes durante la captura, o una estrategia de snapshot coordinado soportada y documentada. Registrar hora de inicio/fin, versión Moodle, commit de aplicación, dump y conjunto de archivos.

## 3. Riesgo del procedimiento de restauración

El script moodle-restore:
1. descarga el archivo de S3 si no se proporciona una ruta local;
2. extrae database.dump;
3. crea la página de mantenimiento;
4. elimina el esquema public de PostgreSQL y lo crea nuevamente;
5. ejecuta pg_restore;
6. elimina los contenidos existentes de moodledata excepto la página de mantenimiento;
7. extrae el directorio moodledata y cambia propietario;
8. aplica upgrade pendiente, purga cachés y retira la página de mantenimiento.

Es un procedimiento deliberadamente destructivo: reemplaza la base de datos y los datos existentes. Se observan estas defensas: usa ON_ERROR_STOP en psql, pg_restore --exit-on-error, conserva la página de mantenimiento mientras la operación no haya concluido y purga cachés al final.

No se encontró validación integral de checksum del archivo antes de iniciar la sustitución. Tampoco se encontró una restauración transaccional conjunta de PostgreSQL y moodledata, rollback automático a la versión anterior o prueba automática de que el archivo completo se puede leer antes de destruir el estado actual. Si la restauración de la base de datos funciona y la extracción de moodledata falla, el resultado puede quedar incompleto aunque la página de mantenimiento permanezca colocada.

La herramienta no debe ejecutarse contra producción para validar el procedimiento. Su propio comentario indica que reemplaza base de datos y directorio de datos activos.

## 4. Controles necesarios antes de declarar DR probado

1. Obtener un objeto real de backup con fecha, tamaño, versión, checksum y confirmación de la subida completa.
2. Validar la estructura del archivo y extraer/verificar todas sus entradas en almacenamiento temporal antes de reemplazar cualquier base de datos o archivo activo.
3. Incorporar checksum SHA-256 integral al terminar el backup y compararlo antes de restaurar.
4. Coordinar la consistencia entre base de datos y moodledata durante la captura.
5. Restaurar únicamente en un entorno aislado, con base de datos y volumen vacíos destinados a pruebas; nunca sobre producción.
6. Verificar que el restore contiene cursos, usuarios ficticios, bancos, entregas, rúbricas, archivos, restricciones, certificados de prueba y datos de configuración coherentes con el commit respaldado.
7. Medir RPO/RTO reales, documentar responsable, hora de inicio/fin, incidencias y evidencia.
8. Practicar la recuperación de fallo parcial y conservar un plan de retorno seguro antes de cualquier restore autorizado sobre un entorno que contenga datos importantes.

## 5. Prueba añadida

E2E-20 en el protocolo común exige validar consistencia, checksum, lectura integral del archivo y restauración aislada. Todos los resultados permanecen Not run.

## 6. Estado

- Bucket Backups presente y live: confirmado en la revisión de infraestructura anterior.
- Script y ciclo programado condicional a S3_BUCKET: confirmados por lectura estática.
- Objeto real, checksum, integridad de extremo a extremo y restore completado: no verificados.
- No se ha ejecutado backup/restore en esta revisión.
- No se ha eliminado ni reemplazado ningún dato de Moodle o Railway.
