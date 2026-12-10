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

Un equipo propio dedicado que pueda permanecer encendido, con almacenamiento SSD, al menos 8 GB de RAM recomendados para comenzar, conexión estable a Internet y Ubuntu Server 24.04 LTS (o 22.04 LTS). Para evitar licencias de escritorio, la ruta institucional propuesta usa Docker Engine directamente en Linux y el complemento oficial Docker Compose; no requiere Docker Desktop. Docker Engine es un proyecto de código abierto bajo Apache 2.0. La documentación oficial contempla ambas versiones de Ubuntu indicadas.

El alojamiento no tendría una factura de nube, pero no significa coste físico cero: el equipo consume electricidad y necesita Internet. Tampoco garantiza disponibilidad si se apaga, falla la conexión o se reinicia el router.

## Preparación inicial en Ubuntu Server

1. Instala Ubuntu Server 24.04 LTS en el equipo dedicado. No selecciones ni formatees un disco con información que necesites conservar.
2. Clona este repositorio en el servidor y entra en la carpeta del proyecto.
3. Instala Docker Engine y el complemento Compose desde el repositorio oficial:

```bash
bash scripts/install-docker-engine-ubuntu.sh
```

4. Ejecuta el iniciador local. En la primera ejecución crea `.env` y se detiene para que completes las contraseñas:

```bash
bash scripts/start-umv-local.sh
```

5. Edita `.env`, reemplaza las dos contraseñas de ejemplo por valores largos, diferentes y privados (mínimo 16 caracteres; letras, números, punto, guion o guion bajo). Mantén `MOODLE_BIND_IP=127.0.0.1`.
6. Ejecuta de nuevo `bash scripts/start-umv-local.sh`.

Abre `http://localhost:8080` desde el propio equipo. La primera instalación puede tardar unos minutos. Consulta el estado con:

```bash
sudo docker compose -f compose.local.yml --env-file .env ps
sudo docker compose -f compose.local.yml --env-file .env logs -f moodle
```

El campus queda enlazado solo a la interfaz local. Todavía no admite conexiones externas; no abras el puerto 8080 del router.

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
sudo docker compose -f compose.local.yml --env-file .env exec moodle moodle-restore /backups/NOMBRE_DEL_ARCHIVO.tar.gz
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
