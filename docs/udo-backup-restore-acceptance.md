# UDO — Verificación de copias y restauración del campus Moodle

**Estado:** revisión de código en rama candidata; ninguna restauración fue ejecutada.  
**Producción:** sigue usando `main`; esta propuesta no se encuentra desplegada.  
**Objetivo:** mantener una ruta verificable de recuperación sin tocar los datos reales del alumnado.

## 1. Alcance de la copia

El script candidato `moodle-backup` agrupa:
- un volcado PostgreSQL en formato custom generado con `pg_dump -Fc`;
- el directorio `/var/moodledata`, excluyendo cachés, sesiones, temporales, papelera, locks y la página de mantenimiento;
- validación de catálogo PostgreSQL con `pg_restore --list`;
- validación gzip y estructura tar;
- un archivo lateral SHA-256 con el nombre del paquete. El hash comprueba que los bytes del archivo coincidan con ese manifiesto lateral; como ambos se almacenan en el mismo bucket, no es una firma independiente ni impide que alguien con permiso de escritura reemplace ambos.

El nombre de objeto utiliza el día de la semana y mantiene siete claves rotativas. Esta estrategia permite una copia diaria, pero no aporta por sí sola versionado, retención histórica larga ni protección contra la sobrescritura accidental de una de las siete claves.

## 2. Riesgo de consistencia entre base de datos y archivos

PostgreSQL y `moodledata` son dos recursos separados. El dump obtiene una instantánea consistente de PostgreSQL, pero el tar del directorio se realiza por separado. Si se cargan o eliminan archivos mientras se ejecuta el empaquetado, la copia podría capturar referencias de base de datos y ficheros en instantes distintos.

Por tanto, que el archivo pase `gzip -t`, `tar -tzf`, `pg_restore --list` y que SHA-256 coincida con su sidecar demuestra legibilidad estructural y correspondencia de bytes con ese sidecar, pero **no prueba autenticidad independiente ni consistencia transaccional entre la base de datos y los archivos**. Antes de declarar un respaldo apto para recuperación se debe ejecutar en una ventana controlada sin escrituras de usuarios (por ejemplo, mantenimiento coordinado), o demostrar otro mecanismo de snapshot consistente.

El script candidato no activa mantenimiento por sí mismo. No se debe dar por resuelto este punto hasta que exista procedimiento operativo comprobado.

## 3. Protección de la restauración

La restauración reemplaza el esquema público de la base de datos y el contenido de `moodledata`. El script candidato exige `MODO_RESTORE_CONFIRM=YES` para entrar en el modo destructivo, y realiza validaciones previas antes de poner el sitio en mantenimiento o borrar datos.

Se reforzó el manejo de copias antiguas sin archivo lateral:
- con SHA-256 disponible, la restauración verifica el hash y falla si no coincide;
- sin SHA-256, `--verify` puede comprobar únicamente gzip, estructura tar y catálogo PostgreSQL, dejando explícito que no hay verificación criptográfica;
- una restauración destructiva sin SHA-256 queda rechazada salvo que se proporcione **una segunda confirmación independiente** `MODO_ALLOW_UNVERIFIED_RESTORE=YES`, además de `MODO_RESTORE_CONFIRM=YES`;
- esa excepción solo es para recuperar un respaldo legado después de verificar su procedencia por un canal independiente. No convierte la copia en criptográficamente verificada.

Ejemplo para un archivo antiguo no acompañado por hash, únicamente después de comprobarlo manualmente:

```bash
MODO_ALLOW_UNVERIFIED_RESTORE=YES MODO_RESTORE_CONFIRM=YES moodle-restore Thu
```

Para las copias nuevas, la ruta ordinaria requiere únicamente la confirmación destructiva:

```bash
MODO_RESTORE_CONFIRM=YES moodle-restore Thu
```

Antes de ambas rutas se puede ejecutar una comprobación no destructiva:

```bash
moodle-restore --verify Thu
```

La verificación estructural sin hash no acredita integridad de bytes. Incluso con hash coincidente, el sidecar alojado junto al paquete no acredita autenticidad independiente ni protege frente a un actor que pueda sustituir ambos objetos. Para eso harían falta firma externa, separación de permisos o almacenamiento inmutable/versionado; no se han configurado servicios de pago para ello.

## 4. Pruebas de aceptación necesarias

| Caso | Acción | Evidencia requerida |
|---|---|---|
| BAK-01 | Generar una copia nueva en entorno de prueba | Dump legible, tar íntegro, SHA-256 lateral y tamaños registrados. |
| BAK-02 | Modificar un byte del archivo con SHA-256 | `--verify` y restore deben fallar antes de cualquier operación destructiva. |
| BAK-03 | Verificar una copia sin SHA-256 | `--verify` informa claramente que solo validó estructura y catálogo, no el hash. |
| BAK-04 | Intentar restauración destructiva sin SHA-256 y sin segunda confirmación | El script rechaza la operación antes de mantenimiento, DROP de esquema o borrado de archivos. |
| BAK-05 | Usar una copia nueva con hash correcto | El preflight termina antes de toda operación destructiva; el hash se marca como verificado. |
| BAK-06 | Restaurar en un entorno aislado | Comparar cursos, usuarios ficticios, matrículas, intentos, notas, entregas, finalización, archivos y certificados de muestra. |
| BAK-07 | Comparar el estado restaurado con el origen de la copia | Registrar diferencias y confirmar que no faltan archivos referenciados ni aparecen datos incoherentes. |
| BAK-08 | Interrumpir el restore durante una fase posterior al DROP | El sitio permanece en mantenimiento; el procedimiento de recuperación está documentado y ensayado. |
| BAK-09 | Comprobar retención diaria y rotación de siete claves | Confirmar qué objeto se sobrescribe, fechas, tamaños y existencia del hash correspondiente. |
| BAK-10 | Ejecutar una copia durante una carga de archivo | Probar que el procedimiento de consistencia evita referencias rotas entre PostgreSQL y `moodledata`. |
| BAK-11 | Reemplazar tanto el archivo como el sidecar por un par nuevo | Confirmar que SHA-256 por sí solo no demuestra autenticidad; documentar la separación de permisos o el control externo requerido. |

## 5. Estado de ejecución

No se ha ejecutado `moodle-backup` en producción desde este análisis, no se ha descargado ni validado el hash de las copias existentes, no se ha ejecutado `moodle-restore --verify` sobre un objeto real y no se ha restaurado ningún respaldo. Sí se ejecutó localmente la batería aislada `scripts/udo-backup-restore-test.py`: 5/5 casos pasaron con archivos sintéticos y `pg_restore` simulado. Los archivos usados coincidieron exactamente con los Git blob SHA de la rama candidata. Esta prueba valida las barreras del script, no el contenido de las siete copias reales ni un restore completo de Moodle. La existencia de un objeto en el bucket y su tamaño no equivalen a una prueba de restauración.

El script antiguo que permanece en `main` no incluye el hash lateral ni todas las verificaciones presentes en la rama candidata. Por eso las copias ya creadas pueden ser archivos legados sin SHA-256; la doble confirmación mantiene una vía explícita de compatibilidad sin tratarlos como verificados.

## 6. Inventario observado en producción — 25 de diciembre de 2026

La lectura del bucket Railway `Backups` (solo listado de nombres, tamaños y fechas; no se descargó ni restauró ningún objeto) devolvió exactamente siete archivos en la raíz:

| Objeto | Última modificación UTC | Tamaño |
|---|---|---:|
| `moodle-Sat.tar.gz` | 19 dic 2026, 03:00:04 | 13.645.025 bytes |
| `moodle-Sun.tar.gz` | 20 dic 2026, 03:00:05 | 13.646.189 bytes |
| `moodle-Mon.tar.gz` | 21 dic 2026, 03:00:05 | 13.644.490 bytes |
| `moodle-Tue.tar.gz` | 22 dic 2026, 03:00:04 | 13.647.366 bytes |
| `moodle-Wed.tar.gz` | 23 dic 2026, 03:00:05 | 13.648.715 bytes |
| `moodle-Thu.tar.gz` | 24 dic 2026, 03:00:05 | 13.652.378 bytes |
| `moodle-Fri.tar.gz` | 25 dic 2026, 03:00:05 | 13.659.833 bytes |

No apareció ningún archivo `.sha256` en el bucket. Por tanto, las siete copias observadas son **legadas sin sidecar**: su existencia, tamaño y hora no permiten afirmar que hayan pasado `gzip -t`, `pg_restore --list`, comparación SHA-256 ni restauración.

La configuración efectiva del servicio Moodle monta un volumen de 500 MB en `/var/moodledata` y utiliza `railway-entrypoint.sh` desde `main`. Ese punto de entrada ejecuta `moodle cron` en un ciclo de 60 segundos y programa `moodle-backup` para las 03:00 UTC mediante el cálculo basado en `97200` segundos (03:00 del día UTC). Las siete marcas de tiempo observadas son coherentes con ese horario. Esta verificación identifica el mecanismo configurado, pero no demuestra el contenido de cada volcado.

**Compatibilidad de restauración:** si fuera imprescindible recuperar uno de estos siete objetos con el script candidato, la ruta exigiría `MODO_RESTORE_CONFIRM=YES` y, al no existir sidecar, también `MODO_ALLOW_UNVERIFIED_RESTORE=YES`. Antes se debe ejecutar `moodle-restore --verify` y comprobar por un canal independiente la procedencia del objeto. No se debe practicar en producción.

## 7. Bloqueo de liberación

No desplegar este cambio de restauración ni iniciar una restauración real durante la auditoría. No declarar el plan de recuperación como probado hasta que BAK-01–BAK-10 tengan evidencia en un entorno aislado, sin alterar datos reales de estudiantes.

Toda restauración de producción requiere autorización expresa, identificación exacta de la copia, verificación previa y aceptación del efecto de reemplazar la base de datos y `moodledata`.
