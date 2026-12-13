# Migración gratuita de Moodle UDO (preparación, no aplicada)

Estado de verificación: 12 de diciembre de 2026. Este documento es un runbook de preparación; no autoriza a cambiar la base de datos de producción, borrar volúmenes ni cambiar planes.

## Estado productivo verificado

- Proyecto Railway: `UMI Campus`, entorno `production`; Moodle 5.2.6 sobre PHP 8.4 y PostgreSQL 17.
- Moodle: `https://moodle-production-6d50f2ff.up.railway.app`; servicio `Moodle` ONLINE, una réplica.
- Último despliegue de Moodle: `2143dd717b97f8b27a9efb0547eda691b498f944`, SUCCESS el 12 dic 2026 a las 17:58 UTC; el log confirma que Moodle quedó operativo a las 17:59 UTC.
- El entorno tiene hoy dos volúmenes de 500 MB: `moodle-volume` en `/var/moodledata` y `postgres-volume` en `/var/lib/postgresql/data`. También tiene un bucket `Backups`.
- `moodledata` usa aprox. 0.103 GB. En las últimas 24 h Moodle promedió 0.136 GB de RAM, alcanzó 0.380 GB, promedió 0.0126 vCPU y llegó a 0.72 vCPU de pico. Estos datos no son una prueba de carga ni garantizan estabilidad bajo el límite gratuito de 0.5 GB RAM.
- La base PostgreSQL ocupa aprox. 72 MB; el volumen PostgreSQL usaba aprox. 183 MB en una medición anterior.
- La base incluye inducción (curso 2) y los seis niveles de inglés: A1 (3), A2 (4), B1 (5), B2 (6), C1 (7) y C2 (8).
- El bucket registró backups nocturnos satisfactorios, incluyendo `moodle-Sat.tar.gz`, 3.1 MB, el 12 dic 2026 a las 03:00 UTC.
- **Ese backup NO es suficientemente reciente para el corte**: el despliegue con cambios de cursos terminó el 12 dic a las 17:59 UTC, unas 15 horas después. Hay que generar y comprobar un backup nuevo tras esos cambios. La tarea del entrypoint vuelve a intentar el backup cada día a las 03:00 UTC. No se ha demostrado una restauración completa desde el bucket.
- No hay cambios pendientes en Railway production. Moodle y Postgres tienen último despliegue SUCCESS.

## Estado de Supabase

- Organización `Universidad del Oriente` en plan Free y proyecto `udo-moodle-db` ya creados por el usuario.
- La conexión copiada es la del **Shared Pooler / Session mode**: puerto 5432; usuario con forma `postgres.<project-ref>`; base `postgres`.
- Host copiado desde el proyecto: `aws-1-us-east-2.pooler.supabase.com`. La región indicada en el hostname es AWS us-east-2 (Ohio). No debe reemplazarse por una dirección deducida de la región de Railway; siempre se copia el host asignado por Supabase.
- Supabase documenta que Shared Pooler con puerto 5432 es Session mode y admite redes IPv4; el puerto 6543 es Transaction mode.
- El usuario dejó desactivada la Data API al crear el proyecto; eso es apropiado para Moodle, que hablará directamente con PostgreSQL. No activar la Data API para esta migración.
- Variables que necesitará Moodle: `PGHOST`, `PGPORT=5432`, `PGDATABASE=postgres`, `PGUSER=postgres.<project-ref>`, `PGPASSWORD` y `PGSSLMODE=require`. La contraseña solo se introduce como variable secreta en Railway; nunca va a Git ni al chat.

## Objetivo gratuito y límites

- Mantener un solo servicio Railway: Moodle, con el volumen actual de `/var/moodledata` de 0.5 GB y el bucket actual de copias.
- Trasladar PostgreSQL a Supabase Free (límite de 500 MB de base de datos) mediante Shared Pooler / Session mode.
- Railway Free (documentación consultada el 12 dic 2026) incluye US$5 de crédito de uso al mes, hasta 1 vCPU/0.5 GB RAM por servicio, un volumen persistente de hasta 0.5 GB, un bucket y hasta tres servicios. Los servicios duermen tras 5–10 minutos sin tráfico saliente y se despiertan con una petición. El Free plan no tiene cuota de suscripción ni requiere tarjeta, pero si se agota el crédito se detienen los servicios hasta el siguiente ciclo.
- El workspace está todavía en Trial, no se ha cambiado al plan Free. Al 12 dic 2026, la factura del período muestra US$0.44 de uso cubierto por los US$5 de créditos de Trial; proyección US$0.46 y factura actual/proyectada US$0. No se ha incurrido en un cargo facturado. El Trial es temporal y no equivale al Free permanente.
- El plan Free permite un solo volumen, por eso no caben simultáneamente los dos volúmenes Railway actuales. Tras verificar completamente la migración, habrá que retirar el servicio y el volumen PostgreSQL antiguo; conservar `moodle-volume`. **No eliminarlo ni liberar el volumen de Postgres antes de la verificación y una copia independiente reciente.**
- Moodle ejecuta cron cada minuto y consulta la base de datos. Una vez conecte a Supabase, ese tráfico puede impedir que Railway considere el servicio inactivo; hay que observar el consumo mensual real en vez de asumir que dormirá.
- Supabase Free incluye 500 MB de base de datos y 500 MB RAM en compute compartido, pero no backups automáticos descargables. Los proyectos con poca actividad pueden pausarse tras siete días. La actividad frecuente de Moodle podría evitar la pausa, pero no debe garantizarse.
- La arquitectura gratuita es una solución de piloto con límites operativos, no disponibilidad empresarial, backups administrados, SLA ni garantía de operación 24/7.

Fuentes oficiales:
- Railway Free: https://railway.com/pricing
- Railway planes y límites: https://docs.railway.com/pricing/plans
- Railway FAQ Trial: https://docs.railway.com/pricing/free-plan
- Supabase conexiones PostgreSQL: https://supabase.com/docs/guides/database/connecting-to-postgres
- Supabase pausa de proyectos Free: https://supabase.com/docs/guides/platform/free-project-pausing
- Supabase precios: https://supabase.com/pricing
- Moodle configuración de base de datos: https://github.com/moodle/moodle/blob/MOODLE_502_STABLE/config-dist.php

## Código preparado, todavía no desplegado

En `main` ya están desplegados:
1. Ajuste de workers Apache para que un servicio con 512 MiB nunca fuerce cuatro workers.
2. `config.php` admite `PGSSLMODE` y lo aplica a `$CFG->dboptions['ssl']`; Moodle acepta `require` para PostgreSQL. Si la variable no existe, la conexión actual mantiene su comportamiento.

La rama `free-tier-migration-prep` contiene la preparación de restauración, no desplegada en production:
- El restore opcional requiere `MOODLE_RESTORE_BACKUP`.
- Para la migración solo acepta el host del Shared Pooler de Supabase, puerto 5432 y `PGSSLMODE=require`.
- Comprueba que la base destino y el esquema public estén vacíos antes de restaurar.
- Comprueba el archivo comprimido y el dump PostgreSQL antes de tocar datos.
- Restaura sin ownership ni ACL de origen y en una transacción PostgreSQL.
- Comprueba tablas esenciales de Moodle, `rolesactive=1` y `moodledata/filedir` antes de marcar la restauración como completa.
- Si existe el marcador pero la base remota falta o está incompleta, el arranque falla en modo seguro; no reinstala ni borra automáticamente el campus.
- La rama contiene cambios de preparación por delante de `main`; no está fusionada ni desplegada. No se encontró una ejecución de CI para validar automáticamente estos cambios; deben revisarse y probarse antes de desplegar.

## Secuencia obligatoria antes del corte

1. Generar un backup nuevo después de las actualizaciones de producción del 12 dic 17:59 UTC y comprobar que se subió íntegro al bucket. El archivo `moodle-Sat.tar.gz` de las 03:00 UTC no sirve como backup final de esos cambios.
2. Confirmar que el proyecto Supabase Free está activo y vacío. No introducir todavía variables Supabase en producción mientras la base destino no esté lista.
3. Introducir las cinco variables no secretas y la contraseña mediante el panel seguro de Railway; no compartir `PGPASSWORD` en la conversación.
4. Comprobar conexión PostgreSQL con SSL y que el usuario del pooler tenga acceso al destino.
5. Asegurar que el volumen `moodle-volume` actual se conserva. El backup de moodledata se restaura en ese volumen solo durante una ventana de mantenimiento; verificar espacio libre suficiente antes.
6. Habilitar el restore de una sola vez con el backup recién generado, únicamente con el destino vacío y la rama revisada.
7. Desplegar la migración y comprobar que el log muestra restore completo, `rolesactive`, tablas `mdl_config`, `mdl_user`, `mdl_course`, `moodledata/filedir` y Moodle operativo.
8. Probar login, inducción, seis cursos, bancos de preguntas, intentos, tareas, archivos, rúbricas, finalización y certificados; comparar recuentos y revisar logs.
9. Confirmar que el Moodle real está apuntando a Supabase y funciona antes de eliminar el PostgreSQL Railway antiguo.
10. Solo entonces retirar el servicio Postgres y su volumen de 500 MB, dejando el volumen Moodle y el bucket. Hacer el cambio de Trial a Free sin elegir Hobby/Pro, y verificar que el workspace quede realmente en US$0/mes con créditos gratuitos.
11. Vigilar de cerca RAM, uso mensual, base (500 MB), egress y pausa por inactividad de Supabase. No activar servicios adicionales de pago.

## Bloqueadores y reglas de seguridad actuales

- El conector Railway OAuth permite leer estado/logs y variables por nombre, pero los valores están redactados; no puedo leer ni introducir la contraseña Supabase desde la conexión actual.
- El canal de ejecución disponible no permite abrir una consola de producción ni ejecutar `moodle-backup` manualmente dentro del contenedor. Se confirmó el backup automático de las 03:00 UTC, pero falta una copia posterior al último despliegue.
- El bucket tiene registros de subida, pero no se ha comprobado una restauración integral. No declarar la migración lista hasta que pase una restauración real.
- No borrar los datos actuales, no cambiar el host de producción, no activar `MOODLE_RESTORE_BACKUP` ni borrar el servicio/volumen PostgreSQL hasta superar todas las verificaciones.
- No utilizar Railway Hobby/Pro, Supabase Pro, créditos comprados, automatizaciones de pago ni herramientas de navegación de pago.
