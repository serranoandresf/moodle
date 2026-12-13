# Anexo de revisión operativa de producción — 12 de diciembre de 2026

**Proyecto:** UMI Campus / Universidad del Oriente (UDO)  
**Entorno:** Railway production  
**Alcance:** lecturas de estado, logs, métricas, código y documentación. No se realizaron cambios de configuración ni operaciones de pago.  
**Límite:** esta revisión de observabilidad no sustituye una prueba funcional interactiva con cuentas ordinarias de estudiante y docente.

## 1. Estado de los servicios

| Elemento | Estado observado |
|---|---|
| Proyecto Railway | UMI Campus |
| Entorno | production |
| Moodle | Online; 1 réplica activa de 1 |
| PostgreSQL | Online; 1 réplica activa de 1 |
| Despliegue Moodle activo | SUCCESS |
| Despliegue PostgreSQL activo | SUCCESS |
| Cambios pendientes de Railway | Ninguno |
| Volumen Moodle | live, 500 MB, montado en /var/moodledata |
| Volumen PostgreSQL | live, 500 MB, montado en /var/lib/postgresql/data |
| Bucket de objetos Backups | live |

El último despliegue de Moodle corresponde al commit 2143dd717b97f8b27a9efb0547eda691b498f944 (mensaje: Allow Moodle PostgreSQL SSL mode from environment). La aplicación anunció la URL de producción en los logs de arranque y el healthcheck /healthz respondió HTTP 200.

El estado de Railway mostró cero notificaciones críticas y cero advertencias activas para ambos servicios en la lectura realizada. Moodle conserva dos fallos de despliegue anteriores dentro de la ventana histórica consultada; no corresponden al despliegue activo que está SUCCESS.

## 2. Compilación y arranque

En los logs del despliegue activo se encontraron comprobaciones de sintaxis PHP exitosas para los 13 scripts personalizados UDO y también para config.php y la versión del plugin Custom Certificate.

Dos intentos de compilación anteriores fallaron por un error de sintaxis en el constructor de la evaluación final A1, reportado en la línea 263 del archivo dentro de la imagen de esos intentos. El código que quedó en el despliegue activo supera la comprobación PHP -l de ese archivo y de los demás constructores. Por tanto, el fallo histórico se considera corregido a nivel de sintaxis; no se debe ocultar su existencia en el historial.

Los logs del arranque activo confirman que los constructores A1–C2 se ejecutaron y registraron estas comprobaciones:
- A1: 25/25.
- A2: 91/91.
- B1: 91/91.
- B2: 93/93.
- C1: 92/92.
- C2: 92/92.

Los mismos registros documentan los controles de calificación, el criterio de finalización ALL, los requisitos previos de certificado y la verificación pública por código. Estos son resultados de configuración y comprobación estructural; no prueban la experiencia de usuario ni la validez académica de los instrumentos.

## 3. Señales de uso y respuestas HTTP

En la ventana de logs HTTP consultada se observaron 501 solicitudes, de las cuales 44 tuvieron un estado superior o igual a 400:
- 2 respuestas 404: una solicitud a /course/modedit.php y otra a /favicon.ico.
- 26 respuestas 499: el cliente cerró la solicitud antes de recibir respuesta.
- 16 respuestas 503 concentradas en un intervalo corto, entre 15:01:44 y 15:02:02 UTC.

En esa misma ventana existen numerosas solicitudes 200 a /login/index.php, recursos JavaScript/CSS, imágenes del tema y endpoints AJAX. Las respuestas 499 describen cierres por el cliente; no deben clasificarse automáticamente como fallos de Moodle. Las 404 y el breve grupo 503 quedan como observaciones para la siguiente prueba visual y de navegación; los logs consultados no permiten atribuirles una causa definitiva.

## 4. Uso de recursos observado en las últimas 24 horas

| Servicio / métrica | Actual | Promedio | Máximo observado |
|---|---:|---:|---:|
| Moodle CPU_USAGE | 0,0011 | 0,0125 | 0,7192 |
| Moodle memoria (GB) | 0,0612 | 0,1352 | 0,3796 |
| Moodle disco (GB) | 0,1035 | 0,0984 | 0,1118 |
| PostgreSQL CPU_USAGE | 0,00016 | 0,0107 | 0,2099 |
| PostgreSQL memoria (GB) | 0,1439 | 0,1380 | 0,1717 |
| PostgreSQL disco (GB) | 0,1843 | 0,1771 | 0,1843 |

Los valores son muestras de uso, no límites contratados ni una prueba de capacidad para carga concurrente. La observación es favorable para la carga vista en esa ventana, pero no demuestra capacidad para cohortes grandes, sesiones simultáneas de Speaking ni picos de matrícula.

## 5. Backups: estado que sí está demostrado

Se confirmó:
- El bucket Railway llamado Backups existe y está live.
- El repositorio contiene la rutina moodle-backup para empaquetar un dump PostgreSQL y moodledata y subirlos al bucket S3.
- El entrypoint contempla ejecutar esa rutina diariamente a las 03:00 UTC únicamente cuando S3_BUCKET no esté vacío.
- La conexión de lectura solo expone nombres de variables; los valores están redactados.
- La lista de respaldos nativos de volúmenes Moodle y PostgreSQL está vacía y no hay programación nativa registrada.

No se obtuvo evidencia de un objeto real de backup en el bucket ni de una restauración completada. Tampoco se confirmó el valor efectivo de S3_BUCKET, porque la conexión lo redacta y la herramienta disponible no permite enumerar objetos del bucket.

**Estado correcto: respaldo automatizado diseñado y bucket presente; ejecución y restauración no verificadas.** No marcar recuperación ante desastre como conforme hasta encontrar un archivo real y restaurarlo en un entorno aislado.

No ejecutar la utilidad moodle-restore contra producción como parte de una prueba. Una restauración sobre producción reemplaza datos activos.

## 6. Pendientes de aceptación funcional

1. Crear cuentas ficticias separadas de estudiante y docente con privilegio mínimo.
2. Probar acceso, matrícula, visibilidad, permisos y aislamiento de notas.
3. Probar bloqueo y apertura de cada unidad mediante los umbrales de actividad.
4. Calificar Writing con una cuenta docente y comprobar las rúbricas y la trazabilidad.
5. Ejecutar una observación oral final en vivo y registrar la rúbrica.
6. Probar la evaluación objetiva final, los intentos y la retroalimentación.
7. Probar la agregación ALL y el visto bueno académico manual.
8. Probar certificado interno, código de verificación y minimización de datos.
9. Ejecutar accesibilidad, móvil y audio.
10. Verificar una copia real y restauración aislada.

El protocolo común para A1–C2 se registra en docs/protocolo-pruebas-moodle-ingles-a1-c2-udo.md; el protocolo detallado de A1 permanece en docs/protocolo-pruebas-moodle-ingles-a1-udo.md.

## 7. Conclusión de esta revisión

La infraestructura está en línea, el despliegue actual está SUCCESS, la sintaxis de los scripts personalizados es correcta y los constructores de los seis niveles pasaron sus comprobaciones de integridad. No hay cambios pendientes en el entorno.

No es correcto declarar la plataforma académicamente aceptada ni el proceso de respaldo probado: faltan las pruebas funcionales con estudiantes/docentes ordinarios, la comprobación de los objetos S3 y una restauración aislada. Las pruebas no ejecutadas deben permanecer como Not run; no se deben transformar en Pass por el solo hecho de que el sitio arranque.


## 8. Acceso inicial y matrícula del piloto — revisión del configurador

El código `udo-configure.php` es ejecutado por `railway-entrypoint.sh` al iniciar el servicio. La configuración deja la portada pública, pero desactiva el autorregistro (`registerauth=''`) y oculta el botón de login como invitado (`guestloginbutton=0`). La intención codificada es mantener bajo control institucional la creación de cuentas hasta que se apruebe el flujo de admisiones.

Los seis constructores hacen visibles los cursos y crean matrícula manual para incorporar la cuenta administradora con rol Estudiante. La existencia de esa matrícula no equivale a una prueba real de estudiante: la cuenta admin conserva sus privilegios globales. No se ha verificado una ruta pública de solicitud de cuenta ni un diagnóstico de ubicación para asignar nivel. El mecanismo operativo del piloto es alta manual, matrícula manual por nivel y revisión académica para progresar.

La lectura anónima automatizada de la URL pública devolvió `login_required`; no permite distinguir entre el comportamiento real del sitio y una restricción del extractor. No marcar la portada como aprobada o fallida hasta probarla en un navegador ordinario sin sesión. El caso E2E-01 permanece Not run.

El procedimiento operativo para crear cuentas ficticias, asignar roles y matricular por nivel está en `docs/procedimiento-acceso-estudiante-piloto-udo.md`. No se crearon cuentas ni se hicieron matrículas durante esta revisión.


## 9. Integridad del respaldo y límites del restaurador — auditoría estática

La revisión de moodle-backup y moodle-restore encontró dos controles que deben añadirse al procedimiento de recuperación:

- El backup hace pg_dump primero y comprime moodledata después, sin activar mantenimiento ni detener escrituras de usuarios/tareas durante la captura. Por ello, DB y archivos pueden representar momentos diferentes.
- El restore es destructivo: elimina schema public, lo recrea, restaura el dump, elimina los datos actuales de moodledata y extrae el backup. Usa una página de mantenimiento y flags de error SQL/extracción, pero no valida un checksum integral antes de reemplazar ni ofrece un rollback conjunto si la restauración falla a mitad.

El script conserva solo siete nombres diarios por día de semana, y el entrypoint intenta el backup a las 03:00 UTC cuando S3_BUCKET tiene valor. Un fallo del backup se ignora para que no detenga Moodle, de modo que debe comprobarse un objeto nuevo y un log de éxito; el cron configurado no prueba que el objeto se subió correctamente.

**Conclusión:** no hay evidencia de objeto real ni restauración completada. No se ejecutó backup/restore en esta revisión. E2E-20 añade checksum, validación integral, consistencia y restauración solo en entorno aislado. No ejecutar moodle-restore en producción.


## 10. Alcance del healthcheck y controles de seguridad no comprobados

El archivo /healthz se crea como texto estático “ok” y Apache lo sirve mediante un Alias. Por tanto, el HTTP 200 observado acredita que el servidor web puede entregar ese archivo, pero no demuestra por sí solo que Moodle responda a un usuario autenticado, que PostgreSQL esté disponible para la aplicación ni que cursos/archivos se puedan abrir. Para aceptación se requiere una comprobación funcional por separado.

En el código se observaron buenas separaciones: DocumentRoot apunta a moodle/public, config.php y CLI quedan fuera de la raíz pública, moodledata queda en volumen separado, y moodle.conf deniega rutas internas comunes. config.php declara sslproxy al usar MOODLE_URL https.

No obstante, no se obtuvo el valor efectivo del sitio para Secure cookies only, HTTPOnly/SameSite, política de contraseña, exposición de perfiles, roles/capacidades, restricciones cURL de hosts/puertos ni el reporte Security checks. La documentación Moodle recomienda cookies seguras en SSL y una revisión del informe Security checks; no se marcarán esos controles como Pass hasta capturar el estado del campus y una cabecera de sesión autenticada.

E2E-21 incorpora la verificación con privilegio mínimo. Estado: Not run.


## 11. Ciclo de vida de la versión desplegada

Dockerfile fija Moodle 5.2.6 con SHA-256 del paquete y Custom Certificate 5.2.14 en un commit concreto. La combinación está alineada con Moodle 5.2. Al corte del 12-dic-2026, 5.2.6 es el patch oficial más reciente de esa rama; el soporte general de 5.2 termina el 19-abr-2027 y el de seguridad el 4-oct-2027. Moodle 5.3 es la LTS vigente, con soporte de seguridad hasta el 1-oct-2029.

Custom Certificate 5.2.14 es la versión para Moodle 5.2; el directorio oficial ofrece la versión 5.3.5 para Moodle 5.3. La actualización mayor debe alinear ambos componentes y ensayar la API/código UDO y todas las plantillas PDF/QR en staging. No se recomienda hacer el salto mayor directamente sobre producción ni volver a una imagen anterior contra una base ya migrada.

E2E-22 documenta el ensayo de migración/rollback. No hay actualización ejecutada ni autorizada en esta revisión.
