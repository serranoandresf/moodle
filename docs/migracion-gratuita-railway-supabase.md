# Migración gratuita de Moodle UDO (preparación, no aplicada)

Estado de producción: 2026-12-12. Este documento describe una ruta de migración y NO autoriza a borrar volúmenes, cambiar el servidor de base de datos ni cambiar el plan.

## Estado comprobado

- Moodle 5.2.6 y PostgreSQL 17 están en Railway, proyecto `UMI Campus`, entorno `production`.
- Dominio de Moodle: `https://moodle-production-6d50f2ff.up.railway.app`.
- Último despliegue productivo verificado: `2143dd717b97f8b27a9efb0547eda691b498f944`, SUCCESS, servicio Moodle ONLINE.
- El volumen de moodledata ocupa aproximadamente 0.103 GB de 0.5 GB.
- La base de datos ocupa aproximadamente 72 MB; el volumen PostgreSQL usa aproximadamente 183 MB de 0.5 GB.
- La base contiene el curso Moodle 3 (A1), 4 (A2), 5 (B1), 6 (B2), 7 (C1) y 8 (C2), además de los objetos de evaluación y certificados.
- Se comprobó un bucket existente `Backups`. Los registros confirman subidas correctas `moodle-Wed.tar.gz`, `moodle-Thu.tar.gz`, `moodle-Fri.tar.gz` y `moodle-Sat.tar.gz` (la del 12 de diciembre fue de 3.1 MB). `moodle-backup` guarda un dump de PostgreSQL y moodledata sin cachés.
- El último backup (12 dic, 03:00 UTC) antecede a cambios posteriores de configuración/contenido A1. Al restaurarlo, el entrypoint ejecuta `moodle udo-configure`, que aplica los constructores idempotentes del campus. Aun así, no se ha probado una restauración completa.
- Métricas de Moodle después del último despliegue: promedio RAM aprox. 0.185 GB, máximo aprox. 0.380 GB en la última hora; CPU media aprox. 0.014 vCPU; moodledata aprox. 0.103 GB. No son una prueba de carga ni garantizan el comportamiento bajo 512 MB.

## Objetivo gratuito propuesto

- Mantener la aplicación Moodle en Railway Free.
- Mantener un volumen Railway de 0.5 GB para `/var/moodledata`.
- Mantener el bucket existente para los respaldos si continúa dentro de los límites Free.
- Trasladar PostgreSQL a Supabase Free (500 MB) y conectarlo mediante el shared pooler en modo **session**, IPv4, puerto 5432. Moodle debe usar SSL obligatorio.
- La base actual ocupa aprox. 72 MB; por ahora cabe holgadamente en 500 MB, pero el límite debe revisarse al crecer la matrícula.

Referencias oficiales consultadas:
- Railway Free: https://docs.railway.com/pricing/free-plan
- Supabase PostgreSQL connections: https://supabase.com/docs/guides/database/connecting-to-postgres
- Supabase inactivity pausing: https://supabase.com/docs/guides/platform/free-project-pausing
- Moodle 5.2 server requirements: https://moodledev.io/general/releases/5.2

## Cambios de preparación

En `main` ya están desplegados dos cambios inocuos:
1. `railway-entrypoint.sh` calcula un solo worker Apache cuando el límite de memoria es 512 MiB (evita forzar cuatro workers).
2. `config.php` acepta `PGSSLMODE` y lo traduce a la opción SSL nativa de Moodle; sin variable, conserva el comportamiento actual. Esto no cambia todavía el host ni las credenciales de PostgreSQL.

Esta rama `free-tier-migration-prep` añade una restauración opcional y protegida:
- Solo se activa al definir `MOODLE_RESTORE_BACKUP` (por ejemplo `Sat`).
- Solo corre si `mdl_config` todavía NO existe en la base destino.
- Después de restaurar crea `/var/moodledata/.udo-restore-complete` y no repite la operación en reinicios posteriores.
- Rechaza expresamente sobrescribir una base que ya tenga Moodle.
- Usa el script existente `moodle-restore`, que descarga el archivo del bucket, restaura el dump y moodledata.
- Esta rama no está desplegada en producción y no debe fusionarse hasta preparar y verificar el destino.

## Secuencia de migración obligatoria

1. Crear un proyecto Supabase en el plan Free (sin contratar Pro) y confirmar PostgreSQL compatible con Moodle 5.2 (PostgreSQL 16 o superior).
2. Obtener la conexión **Session pooler**: host asignado por Supabase, puerto 5432, base `postgres`, usuario `postgres.<project-ref>`; no inventar el host ni escribir contraseñas en Git.
3. Configurar en Railway Variables `PGHOST`, `PGPORT=5432`, `PGDATABASE=postgres`, `PGUSER`, `PGPASSWORD` y `PGSSLMODE=require`. La contraseña debe introducirse como variable secreta, nunca en Git o en el chat.
4. Verificar que la conexión al destino sea válida y que el esquema esté vacío.
5. Preparar Railway Free: el plan permite un solo volumen de 0.5 GB por workspace/proyecto (según documentación vigente). En la transición no deben coexistir los dos volúmenes actuales; el volumen nuevo debe ser creado cuando el workspace esté en Free.
6. Antes de retirar el volumen viejo, confirmar de nuevo la copia del bucket y su nombre exacto. En la primera restauración usar `MOODLE_RESTORE_BACKUP=Sat` sobre el destino vacío y el volumen nuevo.
7. Desplegar únicamente la rama de migración aprobada y esperar que el arranque termine. El guard de restauración impide ejecutar un dump sobre una base Moodle existente.
8. Verificar navegación, inicio de sesión, seis cursos, seis unidades por curso, bancos de preguntas, intentos, tareas, archivos, rúbricas, seguimiento de finalización y actividad de certificados; revisar registros de Moodle y PostgreSQL.
9. Solo tras esas comprobaciones, retirar el servicio/volumen PostgreSQL de Railway y dejar Moodle en el plan Free. No contratar Hobby/Pro ni activar funciones pagas.

## Riesgos y límites

- Railway Free cuesta US$0 e incluye US$5 mensuales de consumo; cuando se agota, los servicios se detienen hasta el siguiente ciclo. Las aplicaciones pueden dormir tras 5–10 minutos sin tráfico saliente. El cron continuo actual mantiene actividad saliente y puede consumir parte del crédito mensual.
- Railway Free limita cada servicio a 0.5 GB RAM y el proyecto a un volumen persistente de 0.5 GB y un bucket de 10 GB. Debe vigilarse RAM, almacenamiento, egreso y consumo mensual.
- Railway advierte que los volúmenes creados durante Trial se eliminan 30 días después de expirar los créditos. Si los créditos se agotan antes de los 30 días, el calendario puede adelantarse.
- Supabase Free permite 500 MB, no incluye backups automáticos descargables y pausa proyectos con poca actividad durante una ventana de 7 días. La actividad regular de Moodle puede ayudar, pero no se debe asumir que evita siempre la pausa.
- La copia de seguridad se ha visto subir correctamente, pero no se ha validado aún una restauración completa a un servidor independiente.
- Esta arquitectura gratuita es adecuada para una fase piloto con volumen pequeño; no equivale a disponibilidad empresarial, respaldo administrado ni SLA de producción.

## Regla de seguridad

No borrar los datos actuales, cambiar el host de producción a Supabase ni establecer `MOODLE_RESTORE_BACKUP` en producción hasta que exista el proyecto Supabase Free conectado y la migración completa esté lista para comprobarse. No usar herramientas de navegación pagadas ni planes pagos.
