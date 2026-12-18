# Prototipo local de reanudación multimedia — entrega QA

**Fecha:** 17 de diciembre de 2026  
**Rama:** `qa/acceptance-closeout-2026-12-17`  
**Plugin:** `local_udo_mediaresume` — versión Alpha 0.1.0  
**Ruta del repositorio:** `plugins/local/udo_mediaresume/`  
**Runtime Moodle objetivo:** 5.2.6  
**Estado:** código preparado en QA; no instalado, no ejecutado en Moodle y no desplegado.

## 1. Alcance del prototipo

Se creó un plugin local para guardar y recuperar la última posición multimedia confirmada por Moodle. Está diseñado para los audios actualmente insertados en actividades Page de UDO y contempla elementos de video HTML5 cuando exista una ruta institucional aprobada.

El plugin usa:
- un hook de salida de Moodle; el callback invoca `js_call_amd()` con un argumento objeto anidado (`[['cmid' => $cmid]]`), como requiere el API de Moodle 5.2 para cargar el módulo AMD solo dentro de actividades Page visibles;
- funciones Web Service/AJAX declaradas en `db/services.php`;
- la API `core/ajax` del navegador;
- una tabla propia en PostgreSQL;
- hashes de contenido para diferenciar versiones del mismo archivo;
- control de concurrencia por versión y bloqueo Moodle;
- la API de privacidad para describir, exportar y eliminar los datos.

Moodle recomienda `core/ajax` para interacciones nuevas y exige declarar servicios disponibles para AJAX en `db/services.php`. El hook de salida permite a un plugin añadir recursos a la página. La API de privacidad obliga a documentar y exportar/eliminar los datos personales almacenados por los plugins. [AJAX de Moodle 5.2](https://moodledev.io/docs/5.2/guides/javascript/ajax), [hook de salida de Moodle](https://github.com/moodle/moodle/blob/MOODLE_502_STABLE/public/lib/classes/hook/output/before_standard_top_of_body_html_generation.php) y [API de privacidad de Moodle 5.2](https://moodledev.io/docs/5.2/apis/subsystems/privacy).

## 2. Archivos añadidos

| Archivo | Función |
|---|---|
| `version.php` | Identidad del plugin y versión objetivo Moodle 5.2.6 |
| `db/install.xml` | Tabla de progreso multimedia |
| `db/services.php` | Servicios de lectura/guardado, solo AJAX autenticado |
| `db/hooks.php` | Hook de salida de Moodle |
| `classes/hook_callbacks.php` | Carga condicional del módulo AMD |
| `classes/external/media_base.php` | Validación de acceso, módulo Page, archivo y tipo |
| `classes/external/get_progress.php` | Consulta del último avance del usuario autenticado |
| `classes/external/save_progress.php` | Guardado con versionado y bloqueo |
| `classes/privacy/provider.php` | Metadatos, exportación y borrado de datos personales |
| `amd/src/mediaresume.js` | Control del reproductor y sincronización |
| `amd/build/mediaresume.min.js` | Artefacto AMD requerido por el cargador de Moodle |
| `lang/es`, `lang/en` | Mensajes en español e inglés |
| `README.md` | Instalación prevista, límites y QA manual |
| `tests/lint.sh` | Comprobaciones estáticas de PHP, XML y JavaScript |

## 3. Datos almacenados

La tabla `local_udo_mediaresume` conserva únicamente:
- ID de usuario autenticado;
- ID de actividad Moodle;
- nombre del archivo;
- hash del contenido multimedia;
- última posición confirmada y duración reportada en milisegundos;
- número de versión para resolver conflictos;
- fecha/hora del último guardado.

La clave única relaciona usuario, actividad, nombre y hash del archivo. Un archivo modificado obtiene una huella diferente y no hereda automáticamente una posición incompatible. El audio/video no se almacena en la base de datos.

## 4. Comportamiento previsto

1. Al abrir una actividad Page visible, el plugin detecta audio/video servido desde el área protegida de archivos Moodle.
2. Consulta al servidor la posición más reciente del usuario.
3. Si existe un avance suficiente, pausa la reproducción si ya había comenzado y ofrece elegir entre reanudar desde ese punto o empezar desde cero. Si el marcador está dentro de los últimos 1,5 segundos del archivo, la interfaz ofrece reproducir desde el inicio en lugar de saltar a un final inmediato.
4. Durante la reproducción guarda cada 15 segundos y al pausar, al mover intencionalmente la posición tras haber iniciado la reproducción y al finalizar.
5. Si otro dispositivo guardó una versión más reciente, el servicio devuelve un conflicto en vez de sobrescribirlo silenciosamente.
6. Si la llamada falla, muestra que el progreso no está confirmado y vuelve a intentar la consulta al recuperar conectividad o al iniciar de nuevo la reproducción. La interfaz no convierte esa reproducción en una nota ni en finalización académica.

**Limitación inevitable:** un cierre abrupto puede perder hasta el intervalo de 15 segundos que aún no haya sido confirmado por el servidor. El sistema solo anuncia como guardado aquello que respondió con confirmación.

## 5. Controles de seguridad y privacidad

- El cliente no envía un `userid`; Moodle usa la identidad de la sesión autenticada.
- No se permite guardar progreso de invitados.
- Se exige permiso `mod/page:view` y visibilidad efectiva del recurso.
- El servidor comprueba que la actividad sea Page y que el archivo esté referenciado por su contenido.
- Solo permite archivos multimedia de extensiones admitidas y ubicados en la raíz del área actual de archivos Page.
- El hash enviado por el navegador debe coincidir con el archivo real almacenado por Moodle.
- Las longitudes se limitan a 12 horas y la posición no puede superar la duración reportada.
- El bloqueo y número de versión evitan que un dispositivo antiguo reemplace el avance más reciente.
- Los datos se exportan y eliminan por la API Privacy de Moodle.

Estos controles no sustituyen una auditoría de seguridad ni la política institucional de retención, que continúa pendiente de aprobación.

## 6. Pruebas

Se incluyó `tests/lint.sh` para ejecutar en un entorno de desarrollo que tenga PHP, Node y Python:
- `php -l` en todos los PHP del plugin;
- parseo de `install.xml`;
- `node --check` del AMD fuente y artefacto;
- comprobación de existencia y sintaxis de los archivos AMD fuente y artefacto;
- comprobación de que se declaren los dos servicios AJAX y de que el código no depende de `localStorage` o `sessionStorage`.

Comprobaciones preliminares realizadas el 17/12/2026 sobre copias exactas recuperadas de la rama: `bash -n` del script de lint: **PASS**; parseo XML y comprobación estructural del archivo `install.xml` (tabla, campos requeridos y clave única): **PASS**. Estas pruebas no ejecutaron los comandos internos del lint ni validaron el esquema contra Moodle Core.

**No se afirma que el script ya haya pasado**: el plugin está guardado en el repositorio, pero esta sesión no tiene una copia local del repositorio para ejecutarlo y no se ha instalado en Moodle. El archivo de `amd/build` es provisional y debe regenerarse con Grunt en el repositorio Moodle antes de cualquier uso en producción. El Dockerfile QA incorpora una comprobación `php -l` de todos los PHP del plugin para una construcción futura, aún no ejecutada.

Pruebas pendientes y obligatorias antes de liberar (aún no ejecutadas):
- dos navegadores y dos dispositivos con el mismo usuario;
- URL de archivo tanto en formato slash-arguments como `?file=`;
- interrupción de red y pérdida de conexión;
- búsqueda manual de posición mientras está pausado, sin convertirla en evidencia de Listening;
- conflicto de dos dispositivos;
- consulta inicial fallida y recuperación con evento online;
- elección explícita de reanudar o empezar de nuevo y confirmación de reinicio en servidor;
- cambio de hash del archivo;
- archivo no autorizado o usuario sin acceso;
- exportación y borrado por Privacy API;
- no generar nota ni finalización al adelantar al final;
- no romper Quiz, Writing o Speaking.

## 7. Decisión

El plugin existe ahora como **prototipo Alpha en QA**. La brecha ya tiene una propuesta implementable y archivos de código, pero el requisito del proyecto sigue **sin aprobar** hasta instalarlo en un Moodle de staging gratuito/disponible, pasar el linter, ejecutar pruebas con usuarios ficticios y comprobar reanudación entre dispositivos. No integrar en `main` ni desplegar mientras no exista esa evidencia.

No se crearon servicios externos, no se contrataron cuotas, no se alteró producción ni se activó infraestructura de pago.
