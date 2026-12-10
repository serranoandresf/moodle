# Alojamiento local de la Universidad Masónica Virtual

**Estado:** alternativa preparada; todavía no desplegada ni migrada.  
**Objetivo:** disponer de una instalación autogestionada sin mensualidad de alojamiento.

## Qué incluye

- Moodle con la misma imagen y versión del repositorio.
- PostgreSQL 17 en un volumen persistente local.
- Directorio persistente de Moodle para archivos y datos.
- Un servicio auxiliar que espera a que Moodle termine su instalación, realiza un respaldo inmediatamente y después cada 24 horas.
- Copias locales con volcado de PostgreSQL, archivos de Moodle y checksum SHA-256. Se conservan las siete copias más recientes en `./backups`.

La base de datos no publica el puerto 5432. Moodle se enlaza por defecto a `127.0.0.1`, no a todas las interfaces de red.

## Requisitos

Un equipo propio que pueda permanecer encendido, con espacio de disco, Docker Engine y Docker Compose v2. En Windows se puede usar Docker Desktop con WSL2. También se necesita conexión estable a Internet para que el campus sea accesible fuera de la red local.

El alojamiento no tendría una factura de nube, pero no significa coste físico cero: el equipo consume electricidad y necesita Internet. Tampoco garantiza disponibilidad si se apaga, falla la conexión o se reinicia el router.

## Preparación inicial

1. Clona el repositorio en el equipo que alojaría la plataforma.
2. Copia `.env.local.example` como `.env`.
3. Sustituye `POSTGRES_PASSWORD` y `MOODLE_ADMIN_PASSWORD` por contraseñas largas, distintas y privadas.
4. Mantén `MOODLE_BIND_IP=127.0.0.1` para que el campus solo escuche localmente durante la prueba.
5. Inicia los servicios:

```bash
docker compose -f compose.local.yml --env-file .env up -d --build
```

Abre `http://localhost:8080` en ese mismo equipo. La primera instalación puede tardar unos minutos. Consulta el estado con:

```bash
docker compose -f compose.local.yml --env-file .env ps
docker compose -f compose.local.yml --env-file .env logs -f moodle
```

### Inicio guiado en Windows

Con Docker Desktop instalado y abierto, ejecuta PowerShell desde la carpeta del repositorio. La primera ejecución crea el archivo privado `.env` y lo abre en el Bloc de notas:

```powershell
Set-ExecutionPolicy -Scope Process -ExecutionPolicy Bypass
.\iniciar-umv-windows.ps1
```

Reemplaza las dos contraseñas de ejemplo por contraseñas largas, distintas (mínimo 16 caracteres), guarda `.env` y ejecuta el script otra vez. El script valida que Docker Compose funcione, que las contraseñas ya no sean valores de ejemplo y que el campus siga enlazado solo a `127.0.0.1`. Después valida la configuración y construye/inicia los servicios. No cambia la configuración de producción.

## Respaldos y restauración local

El servicio `backup` espera a que la instalación de Moodle esté completa. Después genera una copia inmediata y repite cada 24 horas. Los archivos y checksums se guardan en la carpeta `backups` junto al repositorio; esa carpeta no se versiona.

Para restaurar una copia concreta:

```bash
docker compose -f compose.local.yml --env-file .env exec moodle moodle-restore /backups/NOMBRE_DEL_ARCHIVO.tar.gz
```

La restauración reemplaza la base de datos y los datos actuales por el contenido de esa copia. Moodle coloca una página de mantenimiento mientras realiza el proceso. Antes de restaurar, conserva una copia adicional de la carpeta `backups` en otro disco.

## Importante: no es todavía la migración de producción

Este Compose crea una instalación nueva. **No copia ni modifica el Moodle que actualmente está en Railway.** No cambies el dominio ni retires Railway por iniciar esta alternativa.

La migración real requiere obtener una copia íntegra y legible de la producción, restaurarla aquí, verificar cursos, cuentas, matrículas, archivos, idioma, zona horaria y acceso, y solo entonces decidir el cambio. El despliegue local debe probarse primero sin usuarios reales.

## Acceso desde Internet

La configuración inicial escucha solo en `127.0.0.1`. No se debe cambiar a `0.0.0.0` ni abrir puertos del router sin configurar antes un proxy HTTPS, cortafuegos, actualizaciones y protección de la base de datos. Para el acceso público deberá elegirse una solución de red segura; algunas opciones requieren un dominio propio o dependen de condiciones del proveedor.

## Protección de secretos

- No publiques ni compartas `.env`.
- No pongas contraseñas en el repositorio.
- No abras el puerto de PostgreSQL al exterior.
- Mantén las copias en dos ubicaciones físicas distintas cuando el campus empiece a guardar información importante.
