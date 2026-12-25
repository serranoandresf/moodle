# Verificación de producción UDO — 22 de diciembre de 2026

**Alcance:** comprobación de solo lectura de Railway, Moodle, PostgreSQL, respaldos y repositorio.
**Entorno:** `production`.
**Resultado:** infraestructura operativa; ruta de inglés desplegada como seis pilotos separados; liberación académica integral y pruebas end-to-end aún pendientes.
**Cambio productivo realizado durante esta revisión:** ninguno.

## 1. Infraestructura observada

- Servicio Moodle: estado `live`; última implementación `SUCCESS` del 15 de diciembre de 2026, a las 03:20 UTC.
- Commit desplegado: `95adba103ac3472f0f61ab65f1ef453712ff624e`, rama `main`; coincide con el commit más reciente observado en `main` durante esta revisión.
- Moodle: una réplica activa en la región IAD; volumen `moodle-volume` de 500 MB.
- PostgreSQL 17: servicio `live`; volumen `postgres-volume` de 500 MB; aproximadamente 206,1 MB usados al momento de la consulta.
- Moodle volume: aproximadamente 107,3 MB usados de 500 MB.
- PostgreSQL: 2 conexiones de 100; 100% de cache hit reportado; cero deadlocks; sin consultas bloqueadas en la lectura puntual.
- En los registros consultados para las últimas 24 horas no aparecieron errores de aplicación Moodle ni respuestas HTTP 5xx. La búsqueda de mensajes PostgreSQL `ERROR:` y `FATAL:` tampoco devolvió filas; los mensajes periódicos de checkpoint no se clasificaron como fallos.

**Reconsulta de estado al cierre de esta revisión (22-12-2026, 15:00 COT):** Moodle y PostgreSQL continúan `online`, con una réplica activa cada uno; Railway reporta cero fallos recientes en la ventana de 24 horas, cero alertas críticas o preventivas y ningún cambio pendiente en producción.

Estas comprobaciones son una observación puntual de producción, no una prueba de carga ni una garantía de disponibilidad futura.

## 2. Respaldos y recuperación

El job `moodle-backup` registra cargas diarias a las 03:00 UTC. El bucket `Backups` contiene los siete archivos esperados, del 16 al 22 de diciembre de 2026; el archivo más reciente es `moodle-Tue.tar.gz`, de aproximadamente 13,65 MB.

El script de respaldo incluye un `pg_dump` y `moodledata`, excluyendo cachés y directorios temporales. El script de restauración reemplaza el esquema público de PostgreSQL y el directorio `moodledata`; por eso solo debe ejecutarse en un entorno aislado y con un punto de recuperación confirmado.

**Pendiente crítico:** no se ha ejecutado ni documentado una restauración completa de uno de estos archivos. Además, PostgreSQL no tiene PITR habilitado y no reporta un calendario nativo de respaldos del volumen. La copia diaria al bucket es una protección existente, pero no equivale a una restauración probada.

## 3. Programa de inglés desplegado

El repositorio contiene constructores Moodle independientes para A1, A2, B1, B2, C1 y C2. La configuración los invoca desde `udo-configure.php`. Cada curso tiene un identificador `UDO-ENG-A1` a `UDO-ENG-C2` y se ubica en su propia categoría.

Los expedientes del proyecto registran como estructura prevista/desplegada:

- Seis unidades por nivel: 36 unidades en total.
- Seis cuestionarios formativos por nivel, 12 preguntas por cuestionario.
- Unidades con páginas de lección, vocabulario, gramática, lecturas, ejemplos y ejercicios.
- Audios MP3 sintéticos insertados como archivos de curso.
- Seis actividades de Writing por nivel con rúbricas y entrega de texto en Moodle.
- Seis páginas de Speaking para auto-práctica por nivel.
- Pruebas objetivas finales y actividades finales separadas de Writing y Speaking con revisión docente.
- Seguimiento de finalización por criterios y agregación `ALL`.
- Actividad de certificado interno con requisitos de actividades y aprobación académica manual.

Los expedientes de auditoría registran verificaciones estructurales de los constructores: A1 25/25; A2 91/91; B1 91/91; B2 93/93; C1 92/92 y C2 92/92. Son controles de integridad del constructor, no pruebas de dominio lingüístico ni pruebas end-to-end con estudiantes ordinarios.

## 3.1. Tiempo guiado que declaran las unidades

Se contaron los tiempos de referencia escritos en las seis páginas de unidad de cada nivel:

| Nivel | Tiempo guiado de las seis unidades |
|---|---:|
| A1 | 210 min (3 h 30 min) |
| A2 | 215 min (3 h 35 min) |
| B1 | 215 min (3 h 35 min) |
| B2 | 225 min (3 h 45 min) |
| C1 | 240 min (4 h) |
| C2 | 245 min (4 h 5 min) |
| **Total** | **1.350 min (22 h 30 min)** |

Este recuento suma solo los tiempos de referencia de las páginas de lección. No incluye automáticamente estudio autónomo, tutorías, repaso, evaluaciones, tareas, práctica adicional ni tiempo docente. Tampoco demuestra horas efectivamente cursadas. La propuesta académica heredada de 1.160 horas para los seis programas sigue pendiente de aprobación y de un plan horario verificable; no debe confundirse con las 22 h 30 min publicadas como tiempos guiados de unidad ni presentarse como horas ya impartidas.

## 4. Persistencia del progreso

La configuración activa la finalización de curso de Moodle y usa cuestionarios, tareas calificadas y criterios de actividad. Moodle está conectado a PostgreSQL persistente; los intentos de cuestionario, notas y finalización no dependen exclusivamente de cookies ni del almacenamiento local del navegador.

Los constructores están diseñados para reutilizar actividades existentes mediante identificadores estables. En Moodle 5.2.6, `quiz_add_quiz_question()` detecta una pregunta ya vinculada al cuestionario y no la vuelve a insertar.

**Pendiente crítico:** falta una prueba con usuario estudiante ordinario que demuestre, con evidencia, que un intento, una entrega, una nota y el porcentaje de finalización sobreviven a cierre de sesión, cambio de dispositivo y reinicio. La cuenta admin matriculada con rol estudiante no es una prueba independiente porque conserva privilegios administrativos.

## 5. Hallazgos curriculares y de experiencia de aprendizaje

1. **No hay un bloqueo A1 → A2 → B1 → B2 → C1 → C2.** Los seis cursos son independientes y la matrícula es manual. No se encontró una regla que exija completar un nivel antes de matricularse en el siguiente.
   Dentro de cada curso, el código sí configura desbloqueo por unidad: la unidad siguiente depende del cuestionario y la entrega Writing de la unidad anterior; los controles de calidad posteriores exigen aprobación docente para Writing. Sin embargo, no se encontró un requisito de completar la página de lección actual antes de abrir su propio cuestionario. Conviene hacer que la lección forme parte del flujo obligatorio, si esa es la política didáctica aprobada, y probar la secuencia con estudiante ordinario.
2. **No hay clases en vídeo en los constructores revisados.** Los recursos multimedia propios de estos cursos son audios MP3; no se encontró código de vídeo ni persistencia de posición de reproducción. No se debe afirmar que existe reanudación de vídeo.
3. **Los audios usan síntesis local eSpeak NG.** A1–B1 usan una voz base en-US y B2–C2 una en-GB. Los interlocutores se diferencian principalmente por pitch; los turnos B y C pueden compartir perfil. No equivale a diversidad real de voces/acento.
4. **Los paquetes fuente no están reconciliados/importados de forma demostrada.** Los cursos activos se construyen desde los archivos PHP del repositorio. Las auditorías de paquetes de A1, A2, B1, B2 y C1 advierten que sus bancos GIFT originales no se han demostrado como importados a producción. B2.2 contiene un problema GIFT que debe corregirse y probarse en staging antes de importación.
5. **La evaluación oral final requiere observación docente.** Las páginas Speaking de práctica no reciben grabaciones; abrirlas no cuenta como evidencia de competencia oral.
6. **Los niveles siguen siendo pilotos formativos.** Los umbrales configurados y las rúbricas están pendientes de adopción institucional; las pruebas de selección múltiple no certifican por sí solas Listening, Reading, Writing y Speaking.
7. **Los certificados son credenciales internas de finalización**, no certificados oficiales de competencia MCER/CEFR, IELTS, TOEFL o Cambridge. La autorización académica manual está configurada; el envío de correo de certificados está deshabilitado.


## 5.1. Revisión específica del control de certificación y separación de funciones

La lectura estática de `udo-english-certification-quality.php`, `udo-english-certificates.php` y los constructores de evaluación confirma estas reglas configuradas:

- Cada cuestionario de unidad requiere 70/100; cada tarea de Writing por unidad requiere 11,2/16 (70%) y nota docente; la evaluación objetiva final requiere 75/100; Writing y Speaking finales requieren 11,2/16 (70%) con rúbrica activa.
- Las rúbricas construidas para los seis niveles tienen cuatro criterios con descriptores de 0 a 4 (máximo 16 puntos). El constructor falla si no encuentra una rúbrica activa para las tareas de calificación.
- La actividad de certificado exige todas las actividades previas, incluida la autorización académica final. Esta última usa una marca de 100/100, tiene peso cero en el promedio y está oculta en el libro de calificaciones. La emisión automática del PDF y la verificación pública por código/QR están configuradas; el envío automático por correo está desactivado.

**Límites que todavía deben resolverse o probarse:**

1. El código no crea una capacidad exclusiva de “aprobador académico” ni asigna el acto final a un usuario/rol nominal. La autorización es una tarea de calificación manual; quien tenga permiso Moodle para calificar esa tarea podría registrar la marca. Por tanto, “solo coordinación académica” aparece como instrucción de proceso, pero no como restricción técnica de rol implementada y probada.
2. La actividad de autorización final tiene `visible=1` y `visibleoncoursepage=1`; la propiedad `hidden` corresponde al elemento del libro de calificaciones, no a la visibilidad de la actividad. Sus condiciones de disponibilidad la mantienen bloqueada hasta completar los requisitos, pero no se ha probado qué ve un estudiante ordinario.
3. Speaking final está configurado como actividad sin entrega (`nosubmissions=1`) y con calificación docente. La consigna pide registrar fecha, duración, identidad del evaluador y notas en la retroalimentación, pero no existen campos estructurados obligatorios ni un control automático que rechace una nota aprobatoria sin esos datos o sin evidencia de observación en vivo.
4. La presencia de una rúbrica activa y de una nota registrada no demuestra calibración entre evaluadores, moderación, identidad supervisada del examinado ni validez externa del instrumento.
5. Los constructores matriculan la cuenta administrativa con rol estudiante para facilitar una vista previa. Esa cuenta conserva privilegios administrativos del sitio y no es evidencia de una prueba independiente. En los constructores revisados no se crea una cuenta ordinaria de estudiante ni una cuenta de docente para pruebas end-to-end.


6. La actividad de aprobación académica se crea con `visible=1` y `visibleoncoursepage=1`. Aunque sus requisitos de disponibilidad evitan que se alcance antes de completar las actividades previas y su nota está oculta del libro de calificaciones, el código no demuestra que la tarea administrativa sea invisible para el estudiante. Antes de habilitar certificados, se debe decidir si el control debe ocultarse del área de curso a estudiantes y comprobar que la coordinación autorizada pueda abrirlo y calificarlo sin conceder permisos innecesarios. No basta con que el ítem de calificación esté oculto: la visibilidad del módulo es un control distinto.

**Prueba necesaria antes de habilitar certificados a estudiantes:** con una cuenta ordinaria de estudiante, verificar que no puede calificar ni aprobar la autorización; con una cuenta de evaluador autorizada, verificar Writing/Speaking y guardar la evidencia requerida; con una cuenta que tenga permisos de coordinación, emitir un único certificado de prueba después de revisar todos los requisitos; comprobar el código/QR público y repetir la prueba con un requisito faltante para confirmar que no se emite. Esta prueba debe hacerse con datos ficticios en un curso/entorno aislado.


## 5.2. Modelo objetivo de permisos para evaluación y certificación

La documentación actual de Moodle 5.2 confirma que los roles se asignan por contexto (sistema, categoría, curso y actividad). Los roles Teacher y Non-editing Teacher estándar pueden calificar actividades de sus cursos; por eso, asignarlos al contexto completo del curso no satisface el objetivo de reservar la aprobación de certificado a una persona distinta. Moodle permite asignar distintos roles al mismo usuario en contextos diferentes y comprobar capacidades efectivas por contexto.

**Diseño recomendado, aún no implementado ni activado:**

| Función UDO | Contexto recomendado | Principio de acceso |
|---|---|---|
| Superadministrador | Sistema | Lista de administradores del sitio; acceso global excepcional. No usarlo para tareas académicas rutinarias. |
| Administrador operativo | Categorías/funciones asignadas | Gestión limitada; no requiere administración global del sitio. |
| Rectorado | Contexto institucional de lectura y reportes | Supervisión y consulta; reservar cambios operativos a delegaciones explícitas. |
| Director académico | Categorías académicas autorizadas | Supervisión de programas y responsables; sin calificación rutinaria. |
| Responsable de facultad | Categoría de facultad | Gestión de sus cursos y responsables; sin administración global. |
| Responsable de contenidos | Curso | Rol UDO propio derivado de Teacher, con edición de contenidos, pero sin permiso para calificar ni aprobar. |
| Revisor/evaluador académico | Actividad de entrega concreta | Rol separado con capacidad de calificación solo en las tareas asignadas. |
| Aprobador académico de certificado | Actividad UDO-ENG-{nivel}-CERT-APPROVAL | Rol distinto del evaluador, asignado solamente en esa actividad. |
| Estudiante masón / estudiante familiar | Curso matriculado | Mismo rol Student; la categoría de admisión se guarda como dato privado de admisión, no como privilegio Moodle diferente. |


La distinción entre estudiante masón y estudiante familiar no debe generar permisos académicos diferentes por defecto: ambos reciben el rol Student. La condición de admisión y su verificación deben almacenarse separadas del rol, con acceso restringido al personal autorizado y sin mostrarlas en perfiles públicos. Solo una diferencia de acceso académico justificada y aprobada debería traducirse en roles distintos.

Reglas técnicas para llevarlo a la práctica:

1. No asignar Teacher ni Non-editing Teacher estándar en el contexto del curso si se exige que el docente no apruebe el certificado; ambas plantillas incluyen capacidad de calificación.
2. Crear roles UDO de mínimo privilegio: uno de edición de contenidos sin mod/assign:grade ni mod/quiz:grade, uno de evaluador con mod/assign:grade solo en los módulos Writing/Speaking que le correspondan, y uno de aprobador con mod/assign:grade únicamente en la actividad de aprobación académica.
3. Asignar cada rol de evaluación a nivel del módulo, no de curso. La capacidad concedida en el contexto de una actividad no se propaga lateralmente a otras actividades.
4. En cada módulo CERT-APPROVAL, usar CAP_PROHIBIT para los roles docentes, de evaluación, edición o administración no aprobadores que puedan conceder mod/assign:grade; reservar CAP_ALLOW al rol UDO de aprobación. No confiar en CAP_PREVENT para bloquear una capacidad si otra función asignada al usuario tiene ALLOW: Moodle documenta que ALLOW puede ganar ese conflicto. Comprobar la resolución efectiva mediante has_capability() con cuentas de ensayo y combinaciones de roles.
5. Antes de emitir certificados, ejecutar la matriz negativa: estudiante no puede calificar; responsable de contenidos no puede calificar; evaluador puede calificar Writing/Speaking pero no la aprobación; aprobador puede marcar aprobación, pero no modificar cuestionarios ni calificar sus propias tareas; administrador técnico queda auditado como excepción privilegiada.

Este modelo requiere identificar a las personas autorizadas y ratificar la delegación de funciones. Los constructores actuales matriculan al usuario administrador como estudiante para vista previa, pero no crean ni designan cuentas ordinarias de docente/evaluador/certificador. Las asignaciones actuales de usuarios reales no pueden confirmarse mediante el repositorio; requieren consulta autenticada de Moodle y prueba de permisos efectivos.

Referencia técnica: Moodle 5.2 Roles API — https://moodledev.io/docs/5.2/apis/subsystems/roles y Access API — https://moodledev.io/docs/5.2/apis/subsystems/access.

## 5.3. Revalidación de PostgreSQL y respaldos — 23 de diciembre de 2026

La lectura de Railway al cierre de esta revisión encontró:

- PostgreSQL 17 online; volumen de 500 MB con aproximadamente 206,6 MB usados; base de datos de aproximadamente 79,1 MB.
- Una conexión activa de 100 posibles, 96 disponibles, 100% de cache hit, cero deadlocks y ninguna consulta bloqueada en la observación.
- La auditoría automática de base de datos no devolvió hallazgos warning ni critical; solo observaciones informativas sobre parámetros por defecto y estadísticas acumuladas de consultas. No se modificaron parámetros PostgreSQL.
- PITR sigue desactivado y el volumen PostgreSQL no tiene calendario nativo de respaldos. La lista de respaldos de volumen de Railway para Postgres y Moodle devolvió cero copias y cero calendarios.
- El bucket personalizado Backups contiene el respaldo nocturno más reciente moodle-Wed.tar.gz, del 23 de diciembre de 2026 a las 03:00:05 UTC, de 13.648.715 bytes. También aparecen los seis archivos de los seis días anteriores.

**Alcance real:** se comprobó la presencia y fecha del archivo, no su integridad mediante lectura de gzip/tar ni una restauración completa. La recuperación sigue sin estar probada. No se habilitó PITR ni un calendario nativo de backups porque implicaría cambios de infraestructura/costos que no están autorizados.


## 5.4. Corte operativo adicional — 24 de diciembre de 2026

La consulta de Railway realizada el 24 de diciembre de 2026 a las 14:42 (hora de Colombia) encontró Moodle y PostgreSQL online, una réplica activa por servicio, cero fallos recientes en 24 horas, cero alertas warning/critical y ningún cambio pendiente de despliegue.

El bucket personalizado presenta siete archivos. El más reciente es `moodle-Thu.tar.gz`, modificado el 24 de diciembre de 2026 a las 03:00:05 UTC, con 13.652.378 bytes. Esta lectura confirma existencia, tamaño y fecha del objeto, no su integridad criptográfica ni la restauración de su base de datos y archivos.

La lectura detallada de la auditoría Postgres confirmó una conexión activa de 100 disponibles, 100% de cache hit, cero deadlocks, sin consultas bloqueadas y cero tablas que requieran vacuum en el momento de la consulta. Los hallazgos de la auditoría automática fueron solo informativos; no se cambió ninguna configuración.

**Conclusión:** buen estado operativo puntual; recuperación y pruebas de usuario siguen sin validarse.


## 5.5. Mejora del procedimiento de copia y verificación — propuesta en rama de auditoría

Se prepararon cambios en `moodle-backup` y `moodle-restore`, únicamente en esta rama, sin desplegarlos:

- Antes de subir, el respaldo comprueba que el dump PostgreSQL exista y que `pg_restore --list` pueda leer su catálogo.
- Después de empaquetar, ejecuta `gzip -t`, lista el tar y exige que incluya `database.dump` y `moodledata`.
- Calcula SHA-256 y sube un archivo lateral `.sha256` con el nombre del respaldo.
- `moodle-restore --verify DIA` o `moodle-restore --verify /ruta/archivo` permite validar checksum cuando existe, estructura gzip/tar y catálogo PostgreSQL sin activar mantenimiento, eliminar tablas, modificar archivos Moodle ni restaurar datos.
- El procedimiento de restauración destructiva ahora ejecuta las mismas comprobaciones antes de activar mantenimiento o reemplazar el esquema público y `moodledata`. Si hay un SHA-256 y no coincide, se detiene antes de las operaciones destructivas.
- Para respaldos heredados sin sidecar, la verificación avisa y realiza las comprobaciones estructurales. No afirma que tengan integridad criptográfica verificada.

**Pruebas locales simuladas:** `bash -n` pasó para el script de copia y el preflight de restauración; una simulación con dump PostgreSQL ficticio verificó que el tar contiene los datos necesarios, excluye cachés y que el SHA-256 coincide; una simulación de `--verify` pasó con sidecar y también comprobó el modo heredado sin sidecar.

**Límite:** estas pruebas usaron archivos y comandos simulados, no la base de datos de producción ni una restauración real. Los archivos modificados en esta rama no han sido desplegados, por lo que la copia de 24 de diciembre y las copias existentes siguen sin disponer de SHA-256 lateral creado por esta versión. Tampoco se debe ejecutar aún la restauración destructiva en producción.

## 5.6. Endurecimiento adicional de los scripts — 24 de diciembre de 2026

Se realizó una segunda revisión de los scripts completos y se añadieron protecciones adicionales en esta misma rama, sin despliegue:

- `moodle-backup` ahora crea el archivo dentro de un directorio temporal único (`mktemp`) con permisos restringidos por `umask 077). Evita reutilizar o borrar accidentalmente un archivo preexistente con el mismo nombre bajo `/tmp`.
- El script de copia valida las variables obligatorias del bucket y comprueba que `/var/moodledata` exista antes de empezar.
- `moodle-restore` solo acepta un archivo local que exista o un nombre exacto de día (`Mon` a `Sun`); una ruta escrita incorrectamente deja de convertirse en una consulta remota al bucket.
- Toda restauración destructiva requiere la variable de confirmación de una sola ejecución `MODO_RESTORE_CONFIRM=YES`. El modo `--verify` no la requiere y sigue siendo no destructivo.
- Antes de poner Moodle en mantenimiento o modificar datos, la restauración comprueba que el directorio de datos y la plantilla de mantenimiento existan, exige `PGDATABASE` y prueba la conexión a PostgreSQL con `SELECT 1`.
- Se mantiene la verificación del checksum, gzip, estructura tar y catálogo del dump PostgreSQL antes de cualquier operación destructiva.

**Pruebas reproducibles ejecutadas en entorno local simulado:**

| Prueba | Resultado |
|---|---|
| Sintaxis Bash de ambos scripts (`bash -n`) | Correcta |
| Empaquetado de dump simulado + `moodledata` | Correcto |
| Exclusión de cachés | Correcta |
| Generación y verificación de SHA-256 | Correcta |
| `moodle-restore --verify` con archivo local y sidecar | Correcto, sin cambios de datos |
| Restauración sin confirmación explícita | Rechazada con código 2 |
| Ruta local inexistente / nombre no permitido | Rechazado con código 2 |
| SHA-256 con formato válido pero valor incorrecto | Rechazado con código 1 |

Los comandos `pg_dump`, `pg_restore` y `curl` se sustituyeron por simulaciones para estas pruebas; el archivo de datos usado fue ficticio. No se verificó acceso real a Railway Object Storage, no se abrió una sesión contra PostgreSQL de producción y no se ejecutó una restauración. Los resultados prueban el comportamiento del flujo local, no la recuperación de un backup real.

**Comando de restauración protegido (solo para un futuro entorno aislado):** `MODO_RESTORE_CONFIRM=YES moodle-restore DIA`. La opción explícita no autoriza por sí sola a restaurar producción; antes debe existir un destino aislado, una copia verificada y una autorización operativa independiente. Para una inspección sin cambios se usa `moodle-restore --verify DIA`.

Cambios versionados en esta rama:
- `moodle-backup`: commit `ca92d9581447bc21efb79b3c7b38c717affe0dca`.
- `moodle-restore`: commit `9b5018cdeb89da55638555dddee53c1f15ea28a4`.

La versión productiva no cambia: estos commits no se han integrado en `main` ni desplegado en Railway.

**Comprobación de separación de producción:** la comparación GitHub `main...audit/udo-production-verification-2026-12-22` confirma que la rama está 15 commits por delante y 0 por detrás de `main`. La comparación enumera solo tres archivos: este informe, `moodle-backup` y `moodle-restore`. El commit base de `main` continúa siendo `95adba103ac3472f0f61ab65f1ef453712ff624e`; los blobs de los dos scripts en `main` siguen siendo los originales que se compararon antes de estos cambios. No se abrió un pull request, no se hizo merge y no se solicitó ni inició un despliegue.

## 5.7. Lectura de la copia productiva — 24 de diciembre de 2026

Se volvió a consultar el objeto real `moodle-Thu.tar.gz` mediante la lectura de archivos del bucket: la API confirma `13.652.378` bytes y fecha `2026-12-24T03:00:05Z`. El objeto es binario y el conector entregó un enlace temporal de descarga, no el contenido. El entorno de trabajo no pudo descargarlo (la descarga del contenedor no aceptó el enlace firmado y la resolución DNS directa del contenedor falló).

**Conclusión estricta:** se verificaron existencia, tamaño y fecha; no se verificaron los bytes del respaldo real con `gzip -t`, `tar -tzf`, `sha256sum` ni `pg_restore --list`. La simulación local de la sección 5.6 no sustituye esta verificación. La recuperación real continúa pendiente y no se debe declarar el respaldo restaurable hasta probarlo en un entorno aislado.

## 5.8. Fallos a mitad de restauración y protección del modo mantenimiento — 24 de diciembre de 2026

La comparación del restaurador con `railway-entrypoint.sh` mostró dos casos que podían dejar un resultado inseguro:

1. El restaurador no distinguía un fallo inesperado de `moodle upgrade --is-pending` de los estados esperados (código 0 = sin actualización pendiente; código 2 = actualización pendiente, según el contrato documentado en el entrypoint). En un estado distinto de 0 o 2 podía continuar hacia `purge_caches` y retirar el archivo de mantenimiento. Ahora trata cualquier otro código como error, detiene la restauración y deja el mantenimiento activo.
2. El entrypoint protege la página de mantenimiento propia del administrador: reconoce su plantilla exacta y no elimina páginas personalizadas. El restaurador podía sobrescribir una página personalizada y eliminarla al final. Ahora aborta antes de la restauración cuando existe una página de mantenimiento distinta de la plantilla de Railway; si la página existente coincide con la plantilla, la conserva durante el proceso y la retira solo tras completar correctamente la restauración.

**Pruebas del flujo de control en entorno local:**
- Sintaxis Bash del flujo de restauración reconstruido para la prueba: correcta.
- Código de retorno 0: aceptado como “no hay actualización pendiente”.
- Código de retorno 2: aceptado como “actualización pendiente”.
- Código inesperado 7: rechazado y conservado como código de salida.
- Página de mantenimiento personalizada: restauración rechazada.
- Plantilla exacta de Railway: reconocida como página de inicio del servicio.

Estas pruebas validan las ramas lógicas y el manejo de estados; no ejecutan PostgreSQL, no borran datos de Moodle ni prueban un backup productivo. La restauración real continúa pendiente de staging aislado.

Cambio en rama: `moodle-restore`, commit `177a6e39bac1883b7daf03b9837538cfb53b2253`.

## 5.9. Precisión de la compuerta de aprobación académica

Se volvió a comprobar la función `umi_english_certificate_ensure_academic_approval()` y la validación posterior en `udo-english-certification-quality.php`. El hallazgo es más preciso que la frase “actividad oculta” usada en comentarios anteriores:

- El elemento de calificación de la aprobación sí se marca como oculto (`grade_item.hidden=1`) y se excluye de la agregación (`aggregationcoef=0`).
- El módulo de actividad, en cambio, se construye y mantiene con `visible=1` y `visibleoncoursepage=1`.
- Las condiciones de disponibilidad lo bloquean hasta que se completen los prerrequisitos y muestran esas condiciones (`showc=true`). No se ha demostrado que la actividad sea invisible para el estudiante.
- Ningún rol exclusivo de aprobador académico se crea ni se asigna automáticamente desde estos constructores. La instrucción dirigida a coordinación académica no equivale a una restricción técnica de permisos.

Se corrigieron comentarios y el mensaje de diagnóstico para diferenciar “elemento de calificación oculto” de “actividad visible y condicionada”. No se modificó la política de visibilidad ni las notas. El módulo sigue siendo visible de forma condicionada, deliberadamente sin afirmar que esa presentación ya fue aprobada. Antes de activar certificados deben ejecutarse pruebas en curso aislado que demuestren: qué ve una cuenta estudiante ordinaria; qué puede calificar cada rol; y que solo una persona autorizada, separada del evaluador, puede aprobar el módulo de certificación.

Cambios en rama:
- `udo-english-certificates.php`, commit `e3ab70c1006c6c91d93d0fe0dc0616450f966e17`.
- `udo-english-certification-quality.php`, commit `4b81af4c4c05b21641451d8805a7162d65f5f774`.

## 5.10. Revalidación operativa y estado de copias — 24 de diciembre de 2026

Una lectura nueva de Railway volvió a encontrar:

- Moodle: `online`, una réplica activa, despliegue vigente `c0de8be3-e43e-4c7a-aabd-d26e9806130e` en estado SUCCESS.
- PostgreSQL 17: `online`, una réplica activa, despliegue vigente en SUCCESS.
- En la ventana consultada de 24 horas: cero despliegues fallidos, cero alertas warning/critical y ninguna operación pendiente.
- PostgreSQL: volumen de 500 MB con 206,97 MB usados; base de datos de aproximadamente 79,7 MB; dos conexiones observadas (una activa y una inactiva, incluyendo la sesión de auditoría); 100% de cache hit, cero deadlocks y ninguna consulta bloqueada.
- PITR desactivado; calendarios de respaldo nativos de la base de datos vacíos.
- El bucket Backups vuelve a listar exactamente siete archivos diarios, del 18 al 24 de diciembre. El último continúa siendo `moodle-Thu.tar.gz`, 13.652.378 bytes, modificado `2026-12-24T03:00:05Z`.
- La lista completa del bucket no contiene objetos `.sha256`; las copias productivas existentes no tienen los manifiestos de checksum que generaría la versión revisada de `moodle-backup`.

No se modificó producción, no se rotaron credenciales y no se creó ningún respaldo manual de pago.

## 5.11. Matriz verificable de separación de funciones

Se creó `docs/udo-english-permission-acceptance-matrix.md` en esta rama. Define cuentas ficticias separadas y nueve pruebas positivas/negativas para estudiante, responsable de contenidos, evaluadores de Writing/Speaking y aprobador académico. Las pruebas comparan la capacidad efectiva en el contexto del módulo y verifican la identidad del evaluador y del aprobador, los controles de certificado y la experiencia de visibilidad.

La matriz está basada en las APIs de Moodle 5.2: la asignación de rol puede hacerse en contextos de categoría, curso o actividad; los permisos se combinan; Moodle recomienda preguntar por la capacidad efectiva mediante `has_capability()` en el contexto concreto y no decidir por el nombre del rol. Además, la documentación describe que Teacher y Non-editing Teacher estándar pueden calificar, de modo que no deben usarse como roles de curso generales para evaluadores restringidos.

**Estado:** documento y plan de aceptación únicamente. No se crearon cuentas, roles ni asignaciones; no se ejecutaron pruebas en Moodle autenticado. La matriz no autoriza activar certificados.

## 5.12. Arranque fail-closed ante errores de actualización — 24 de diciembre de 2026

La revisión de `railway-entrypoint.sh` encontró que la comprobación `moodle upgrade --is-pending` trataba el código 2 como “actualización pendiente”, pero cualquier otro código distinto de 2 seguía hacia la configuración institucional y el levantamiento de la página de mantenimiento. Un error inesperado (por ejemplo, código 7) podía interpretarse como “no hay actualización pendiente”.

Se cambió la rama de auditoría para aceptar explícitamente:
- código 0: Moodle y plugins están al día; continúa el arranque;
- código 2: ejecuta la actualización; si falla, `set -euo pipefail` impide continuar;
- cualquier otro código: aborta el arranque y deja el sitio en estado de inicio/mantenimiento.

**Prueba local del bloque de control:** `bash -n` pasó; las simulaciones devolvieron 0 para precheck 0, 0 para precheck 2 (la rama requiere actualización) y 7 para precheck 7 (error que debe detener). No se ejecutó el arranque de Moodle ni se reinició el servicio.

Cambio en rama: `railway-entrypoint.sh`, commit `0e2cb79c61815887cd70ba570492d551f20ffb3d`.

**Advertencia:** es una mejora de seguridad operativa propuesta. No está en la imagen Docker ni en producción hasta una futura integración y despliegue autorizado.

## 5.13. Ampliación didáctica: mediación lingüística A1–C2 — 24 de diciembre de 2026

Se añadió una capa didáctica original de mediación a las 36 unidades existentes: seis ejercicios para cada uno de los niveles A1, A2, B1, B2, C1 y C2. El diseño toma como referencia las escalas de mediación del Companion Volume del Consejo de Europa: transmitir información simple y predecible en A1; comunicar puntos principales de textos cotidianos en A2; trasladar información estructurada en B1; conservar argumentos y matices en B2; explicar textos complejos en C1; y preservar evaluación, implicaciones socioculturales y matices de estilo en C2.

Los ejercicios conectan la fuente en español con un destinatario angloparlante y exigen reformular significado, no traducir palabra por palabra. Cada uno contiene foco comunicativo, situación, fuente, producto en inglés, apoyo lingüístico graduado y autoevaluación. El mapa completo de los 36 ejercicios está descrito en `docs/udo-english-mediation-framework.md`.

**Integración técnica en la rama:**
- Nuevo archivo `udo-english-mediation.php`, con seis tareas por nivel.
- Validación de la estructura completa de 36 tareas antes de cualquier escritura en base de datos.
- Inserción append-only en la página Moodle de cada unidad mediante identificadores estables `UDO-ENG-{level}-U01…U06`.
- Marcadores únicos para hacer la operación idempotente y evitar duplicaciones en arranques sucesivos.
- Se conserva el contenido previo: el integrador no reemplaza la lección, los cuestionarios, las tareas, las notas ni los criterios de finalización.
- `udo-configure.php` ejecuta la integración después de los constructores de los seis cursos y las compuertas de calidad.
- `Dockerfile` incluye el nuevo archivo en la imagen y en la lista de comprobación sintáctica PHP.
- Se añadió `.github/workflows/udo-english-quality.yml` para verificar sintaxis PHP 8.4 y Bash en futuros pushes/pull requests.

**Alcance pedagógico y límites:** las tareas se incorporan como práctica formativa en la página existente. No crean una nota, entrega, intento de cuestionario ni criterio de aprobación adicional. Ver una página no prueba que el ejercicio se haya realizado ni demuestra el nivel MCER. La política de evaluación institucional todavía debe decidir cómo recopilar y moderar evidencia real de mediación.

**Verificación:** un análisis estructural del código encontró exactamente seis tareas por cada uno de los seis niveles (36 en total), que Dockerfile incluye el helper y la configuración lo invoca tras construir los cursos. El validador integrado exige seis unidades ordenadas y los seis campos requeridos antes de cambiar páginas. GitHub no devolvió una ejecución de workflow ni estados de commit para los commits consultados, por lo cual no se declara aprobado el `php -l`; falta ejecutar la comprobación sintáctica y comprobar la aplicación real en un curso de ensayo. No se ha desplegado ni aplicado ningún cambio en Moodle de producción.

## 5.14. Secuencia obligatoria entre lección y cuestionario de unidad — 24 de diciembre de 2026

Se añadió una condición de disponibilidad a los cuestionarios de unidad A1–C2: el estudiante debe haber completado la visualización de la página de la misma unidad antes de abrir su cuestionario. La función nueva `umi_english_quality_require_lesson_view_before_quiz()` se ejecuta dentro del ciclo de calidad para los seis cursos y las seis unidades por nivel.

La función:
- verifica la existencia de la página y el cuestionario por identificador estable;
- exige que la lección use finalización automática por visualización;
- conserva todas las condiciones de disponibilidad ya existentes y agrega una condición AND a la visita de la lección;
- rechaza una estructura de condiciones que no sea AND en vez de arriesgarse a debilitar restricciones anteriores;
- relee el JSON guardado y comprueba que la condición de la lección persiste.

**Flujo previsto:** lección de la unidad → cuestionario con nota de aprobación → Writing con evaluación docente → desbloqueo de la unidad siguiente. La condición de vista no es una nota ni evidencia de comprensión. A2–C2 conservan las dependencias previas de cuestionario y Writing; A1 conserva su estructura de progresión existente y recibe el mismo bloqueo de la lección propia antes del cuestionario.

Se creó `docs/udo-english-progression-acceptance-tests.md` con 12 pruebas de aceptación: comenzar sin visitar la lección, aprobar o no aprobar el quiz, esperar calificación de Writing, desbloquear la siguiente unidad, repetir en las seis unidades y comprobar persistencia tras cerrar sesión/cambiar dispositivo.

**Estado:** cambio estático en rama, todavía sin ejecutar en Moodle. No se ha demostrado el resultado con una cuenta ordinaria, ni se ha probado que las finalizaciones antiguas se conserven al aplicar este cambio. Antes de liberar, ejecutar las pruebas G01–G12 en un curso de ensayo con una cuenta estudiante y una cuenta docente independientes.

## 5.15. Cadena automática entre niveles A1–C2 — 24 de diciembre de 2026

Se incorporó una propuesta de matrícula automática secuencial usando `enrol_coursecompleted`, complemento GPLv3 de código abierto, fijado en el commit upstream `0d435de0ec1fed7553ff0cc9890f282bd4bee3c8` (versión v5.4.1). La versión declara compatibilidad Moodle 5.2/5.3 y requiere Moodle code 2026042000; el Moodle 5.2.6 del proyecto corresponde al código 2026042006. El Marketplace lo cataloga como gratuito y compatible con Moodle 5.2–5.3. 

La integración propuesta configura:
- A1 completado → matrícula automática como Student en A2.
- A2 completado → matrícula automática en B1.
- B1 completado → matrícula automática en B2.
- B2 completado → matrícula automática en C1.
- C1 completado → matrícula automática en C2.

El Dockerfile descarga el complemento desde un commit fijo al directorio `public/enrol/coursecompleted` y lo incluye en el proceso de instalación/actualización de Moodle. Su `db/install.php` incorpora el método a la lista de métodos de matrícula habilitados. El helper `udo-english-pathway.php` crea cinco instancias idempotentes en los cursos destino y verifica el curso origen, el rol Student, estado activo, duración ilimitada, correo de bienvenida desactivado y que el estudiante no sea desmatriculado del nivel anterior. El helper se invoca desde `udo-configure.php` después de que los constructores, rúbricas, criterios de finalización y compuertas de certificación han configurado los seis cursos.

**Condición esencial:** la matrícula automática depende de que Moodle registre el curso anterior como completado. Los constructores configuran finalización con agregación ALL y criterios que incluyen los cuestionarios, Writing, tareas finales y aprobación académica. Moodle actualiza finalizaciones automáticas mediante cron; el entrypoint ejecuta cron cada minuto. Por eso la matrícula siguiente puede producirse al procesarse el evento de finalización, no necesariamente en el mismo segundo de la última acción del estudiante.

**Limitaciones que se documentan de forma explícita:**
1. La matrícula manual del personal sigue siendo una excepción posible. El complemento no quita una matrícula manual ya existente ni impide que un administrador matricule anticipadamente en un nivel superior. La admisión normal debe matricular al estudiante solo en A1; los saltos de nivel requieren excepción académica documentada.
2. El complemento no garantiza matricular automáticamente a usuarios que ya completaron el curso de origen antes de instalar/configurar la instancia. El documento de aceptación exige reconciliar a esos estudiantes mediante el procedimiento administrativo del complemento, sin inventar ni resetear progreso histórico.
3. La matrícula automática no es una prueba de competencia lingüística ni una validación externa MCER.
4. La configuración rechaza instancias existentes con un estado o ajustes distintos de los aprobados; no reactiva silenciosamente una instancia deshabilitada por el administrador.

Se creó `docs/udo-english-pathway-enrolment-acceptance.md` con 13 pruebas PTH-01–PTH-13 para instalación, elegibilidad, ausencia de matrícula con requisitos incompletos, matrícula posterior a la finalización, conservación del curso anterior, ausencia de correo, los cinco saltos, idempotencia, desactivación manual, estudiantes históricos y excepciones administrativas.

**Estado:** diseño/código en la rama de auditoría; no ha sido desplegado ni ejecutado en Moodle. No se han creado instancias de matrícula reales en producción, no se han matriculado estudiantes y no se han modificado sus registros. La cadena A1–C2 no debe declararse operativa hasta que las pruebas PTH-01–PTH-13 se ejecuten con cuentas ordinarias y un evaluador independiente.

## 5.16. Estado de la evaluación C1 y banco ampliado alternativo — 24 de diciembre de 2026

La revisión cruzada de `udo-english-c1.php`, `audio-scripts/generate-c1-audio.sh` y `Dockerfile` corrige una conclusión anterior: **el curso Moodle ya tiene una prueba de logro C1 definida en código**. El constructor crea `UDO-ENG-C1-Q-ACHIEVEMENT`, verifica que tenga 15 preguntas y configura un cuestionario de Listening, Reading y Language. Los elementos Listening Q01 y Q04 reciben los MP3 `udo_c1_achievement_garden.mp3` y `udo_c1_achievement_tax.mp3`. El Dockerfile genera esos archivos y seis audios de unidad mediante eSpeak NG + FFmpeg. Además, el constructor crea Writing y Speaking finales en actividades Assign separadas, con rúbrica y revisión humana.

**Calificación técnica del material existente:** los dos audios de logro son voces sintéticas generadas desde guiones escritos, no grabaciones humanas ni pruebas auditivas estandarizadas. El código confirma su generación y asociación a las dos preguntas, pero no demuestra calibración externa, diversidad de voces ni validación del nivel C1. Tampoco se puede deducir que dos ítems de Listening demuestren por sí solos la competencia auditiva completa. Las tareas finales Writing/Speaking exigen evaluación humana; deben probarse con cuentas ordinarias y evaluadores separados.

La Biblioteca revisada contiene los seis bancos finales por unidad C1, pero no un cuadernillo acumulativo independiente de logro C1. Para disponer de un conjunto de práctica más amplio se creó, después, un **banco alternativo extendido de 60 preguntas** (10 por cada tema C1.1–C1.6) con IDs `C1_EXT_001`–`C1_EXT_060`, una consigna alternativa de Writing (policy briefing de 250–300 palabras) y una consigna alternativa de Speaking (presentación de 3–4 minutos y discusión de 4–5 minutos). Este material se etiqueta expresamente **DRAFT / HOLD**.

**No es una sustitución del examen existente.** No se debe fusionar el banco de 60 ítems con `UDO-ENG-C1-Q-ACHIEVEMENT`, reemplazarlo, ni alterar intentos, calificaciones o criterios de finalización. La autoridad académica debe decidir si el banco extendido queda como práctica no ponderada en un quiz separado o si se desarrolla como instrumento alternativo. En cualquiera de los dos casos hacen falta dos revisores C1, importación de ensayo, revisión de colisiones de ID, análisis de ítems y piloto.

**Controles locales del banco alternativo:** 60 IDs únicos (`C1_EXT_001`–`C1_EXT_060`), cuatro opciones, una respuesta correcta marcada por ítem, diez preguntas por tema y llaves GIFT equilibradas. La distribución de respuestas correctas quedó equilibrada en 15 por cada posición A/B/C/D; los distractores se reordenan de manera determinista para que el banco pueda reconstruirse de forma reproducible. Se corrigió la inversión condicional en una pregunta. El cuadernillo alternativo del estudiante quedó en tres páginas y la clave docente restringida en ocho páginas, ambas renderizadas e inspeccionadas visualmente. Estos controles no equivalen a importación mediante el parser GIFT de Moodle, moderación o análisis psicométrico.

**Tratamiento de materiales:** no se añadieron GIFT, answer keys ni guías docentes al repositorio público. El banco de 60 preguntas, su clave y su rúbrica permanecen dentro del paquete privado restringido `05_DRAFT_PENDING_APPROVAL/C1/`. El paquete de estudiante contiene solo el cuadernillo alternativo marcado DRAFT, sin claves ni bancos GIFT.

El cambio no modifica Moodle ni producción; no altera intentos, notas o finalizaciones, no reemplaza el cuestionario actual de 15 preguntas, no crea un quiz nuevo, no emite certificados y no realiza despliegue. La revisión/documentación está limitada al código y a los archivos privados empaquetados.

## 5.16. Conciliación de paquetes fuente A1–C2 y separación de entregables — 24 de diciembre de 2026

La búsqueda ampliada en la Biblioteca permitió localizar los paquetes que una auditoría anterior del espacio de trabajo había marcado como no localizados para A1, A2 y B1. Por tanto, ese estado anterior no debe interpretarse como ausencia definitiva de los materiales. Se verificaron 16 archivos ZIP fuente: todos superaron la prueba CRC y se comprobaron 439 entradas de manifiesto SHA-256, sin faltantes ni discrepancias.

**Inventario docente de bancos GIFT (recuento estructural):**
- 75 archivos en la carpeta núcleo de importación, 2.340 preguntas en total.
- 1.460 preguntas de práctica, 720 preguntas finales de unidad y 160 preguntas de logro acumulativo A1–A2–B1.
- Tres GIFT separados del núcleo suman 131 reactivos adicionales: banco opcional B2.10 (60), C2 EX-C2-1 Reading/Language (11) y banco alternativo C1_EXT (60). El archivo restringido contiene 78 GIFT/2.471 reactivos brutos, pero estos tres bancos separados están HOLD/DRAFT y no se consideran parte del núcleo.
- No existe dentro del núcleo GIFT una prueba acumulativa de nivel equivalente para B2, C1 y C2. C1 sí tiene seis bancos finales fuente de 20 preguntas cada uno (120 en total); además, el constructor Moodle define un examen de logro separado de 15 preguntas. No se ha confirmado la importación de los seis GIFT fuente C1.
- La XML C2 Listening de 81 preguntas continúa en HOLD hasta asociar medios sonoros aprobados.

**Revisión C1:** 120 preguntas fuente, 98 de opción múltiple, 12 de respuesta corta y 10 de verdadero/falso, con 120 identificadores únicos. Se preparó una propuesta de selección acumulativa de 60 preguntas (10 aleatorias por cada categoría C1.1–C1.6), documentada fuera del contenido público. No está importada ni configurada. No reemplaza el cuestionario de logro C1 existente de 15 preguntas ni la evaluación docente de Writing/Speaking.

**Entregables y seguridad:** se generaron paquetes separados de materiales de estudiante, material docente/restringido y reporte de auditoría. El paquete de estudiante contiene 36 cuadernos DOCX de unidad y 36 versiones HTML, cuatro cuadernos de logro localizados (A1, A2, B1, EX-C2-1) y una extensión B2.10 identificada como suplementaria. No contiene GIFT, claves, guías docentes, rúbricas internas ni el borrador alternativo C1. El paquete restringido conserva 75 GIFT del núcleo, materiales de personal y los bancos HOLD/DRAFT separados. Los archivos privados no se copiaron a este repositorio GitHub público.

**Límites:** el recuento de preguntas y la verificación GIFT realizada son controles estructurales; no sustituyen el parser de Moodle, una importación en curso de ensayo, revisión académica por dos evaluadores, ni evidencias de audio, Speaking o evaluación real. Los 16 ZIP y sus hashes no demuestran que el material esté publicado en Moodle. No se modificó producción, no se importaron preguntas, no se tocaron intentos o notas y no se desplegó nada.

## 5.17. Conciliación del cierre C2 EX-C2-1 — 24 de diciembre de 2026

Se revisaron los seis paquetes C2.1–C2.6 y el cierre EX-C2-1/EX-C2-2. Cada unidad contiene un GIFT de práctica de 40 reactivos y un GIFT final de 20, con identificadores únicos dentro de cada banco y ZIP con CRC PASS. Total: 240 reactivos de práctica y 120 reactivos de evaluación final de unidad.

**Estructura fuente EX-C2-1:** cuadernillo y guía docente definen 45 minutos y 17 puntos: Q01–Q04 Listening, Q05–Q07 Reading, Q08–Q15 Language/Data, Q16 Writing y Q17 Speaking. Los 15 reactivos objetivos están repartidos entre una XML (cuatro preguntas Listening EX_C2_Q01–Q04) y una GIFT separada de Reading/Language (once preguntas EX_C2_Q05–Q15). Los dos desempeños abiertos se documentan con rúbricas en material restringido. La meta de aprobación indicada en fuente es 75% (12.75/17); la regla de redondeo debe ratificarse antes de administrar.

**Hallazgo de alineación:** el constructor actual `udo-english-c2.php` declara que el cuestionario se basa en EX-C2-1, pero el examen que genera es una variante propia de 15 preguntas. La revisión estática encontró diferencias en los escenarios de Listening, el pasaje de Reading, la pregunta de datos/gráfico y las consignas de Writing y Speaking. El código adjunta dos pistas sintéticas que no son los guiones AU01/AU02 del instrumento fuente. Por tanto, la implementación actual no es una copia verificable del EX-C2-1 documental y no debe anunciarse como tal hasta armonizarla.

**Audio y validez:** el material docente identifica AU01 y AU02 como guiones escritos, no grabaciones. Exige audio reproducible y accesible para puntuar Listening; leer una transcripción no es equivalente. La XML global contiene 81 preguntas no categóricas (77 para unidades U31–U36 y cuatro para EX-C2-1) y 19 nodos de categoría, pero no contiene MP3/WAV/M4A/OGG ni referencias a medios. Los ítems orales Q17 requieren evidencia real de desempeño del estudiante.

**Timing y puntuación:** el cuadernillo fuente divide los 45 minutos en 8+10+8+14+5. El Moodle actual configura 28 minutos para el cuestionario, 12 para Writing y 5 para Speaking. El total coincide, pero la distribución difiere. La política Moodle de 75/100 en el componente objetivo y aprobación separada de Writing/Speaking no es la escala fuente única de 17 puntos. Se requiere decisión académica escrita sobre la escala, redondeo, recuperación y tratamiento de Listening no administrado.

**EX-C2-2:** IELTS Academic, IELTS General y TOEFL son rutas de práctica opcionales y separadas; no constituyen exámenes oficiales ni deben mezclarse con el cierre acumulativo EX-C2-1.

Se añadió al paquete restringido la carpeta `08_C2_Source_Closure_Review_RESTRICTED` con el inventario por unidad, crosswalk fuente/Moodle, resumen de QA, guía docente con claves y mapa de rutas. En el informe público no se incluyeron preguntas ni respuestas.

**Estado:** auditoría estática y documental; no se importó nada en Moodle, no se modificaron intentos, notas ni completitud, no se desplegó código y no se realizó una administración real con candidatos. Mantener el examen Moodle existente y sus registros como están mientras se prepara una versión alineada en curso de prueba.

## 5.18. Conciliación de evaluaciones acumulativas fuente A1–B1 — 24 de diciembre de 2026

Se cotejaron los bancos GIFT de logro A1/A2/B1 y las respectivas estructuras de evaluación contra los constructores `udo-english-a1-final-assessment.php`, `udo-english-a2.php` y `udo-english-b1.php`. Los constructores no consumen automáticamente los GIFT acumulativos fuente; definen cuestionarios propios de 15 preguntas.

| Nivel | Instrumento fuente | Implementación definida por Moodle |
|---|---|---|
| A1 | 40 preguntas objetivas + dos tareas escritas (10 puntos cada una); Listening y Speaking quedan pendientes de evidencia apropiada. | 15 preguntas (5 Listening, 5 Reading, 5 Language), audio sintético, una tarea Writing y una actividad Speaking observada por docente. |
| A2 | 60 preguntas (10 por unidad) + dos tareas escritas de 20 puntos; Listening/Speaking se reservan para una fase posterior. | 15 preguntas (5 Listening, 5 Reading, 5 Language), audio sintético, una tarea Writing y una actividad Speaking docente. |
| B1 | 60 preguntas (10 por unidad) + dos tareas escritas de 20 puntos; el paquete fuente no presenta evidencia válida de Listening/Speaking. | 15 preguntas (5 Listening con dos pistas sintéticas, 5 Reading con texto/gráfico, 5 Language), una tarea Writing y una actividad Speaking docente. |

**QA estructural de los GIFT:** A1 tiene 40 IDs únicos, cuatro opciones y un marcador correcto por ítem; A2 tiene 60 con la misma estructura; B1 tiene 60 IDs únicos, pero dos reactivos (posiciones 22 y 23) presentan cinco opciones y dos marcadores correctos y quedan HOLD. Si se conserva el orden del banco, las posiciones de clave A1 son 7/18/15/0 y A2 8/34/17/1 (opciones 1/2/3/4); los 58 ítems B1 estándar se distribuyen 14/15/15/14. Se requiere revisión independiente de sesgos de posición y anomalías antes del pilotaje. Los hashes y el crosswalk completo constan en `docs/udo-a1-a2-b1-assessment-reconciliation-2026-12-24.md`; el auxiliar reproducible es `scripts/udo-gift-bank-audit.py`.

**Decisión:** tratar las evaluaciones Moodle actuales como **pilotos paralelos**, no como importaciones fieles de los exámenes fuente. No sustituir actividades ni alterar intentos, calificaciones, entregas, rúbricas o finalizaciones. La eventual alineación debe implementarse con nuevos identificadores/versiones dentro de un curso de ensayo, importación real mediante Moodle y validación con cuentas separadas. No puntuar Listening/Speaking sin medios auténticos revisados y evidencia verificable.

**Estado:** revisión estática/documental en rama. No se importaron bancos, no se añadieron actividades Moodle, no se modificó producción ni se desplegó código.

## 5.19. Seguridad y emisión de Custom Certificate 5.2.16 — 24 de diciembre de 2026

La revisión del Dockerfile de `main` encontró que Custom Certificate está fijado en el commit `0bb261441e65cb020e2361aea234482f0850409e`, cuyo `version.php` declara **5.2.14** (build `2026042019`). El proveedor publicó **5.2.16** el 23 de diciembre de 2026 (build `2026042024`), compatible en declaración con Moodle 5.2 y con corrección de seguridad para aplicar autorización a nivel de curso al servir imágenes de certificados.

**Cambio de comportamiento relevante:** 5.2.15 corrige la emisión automática sin destinatarios de correo; 5.2.16 elimina el período de ejecución de certificados, por lo que el procesamiento programado puede incluir actividades históricas antes excluidas. El constructor UDO actual establece `issueautomatically=1` y desactiva todos los destinatarios de correo. Por tanto, actualizar sin preauditar la elegibilidad histórica y las condiciones de aprobación puede producir nuevas emisiones no previstas. No se debe actualizar en producción sin un ensayo de cron, historial y emisión.

Se creó la rama candidata `security/customcert-5.2.16-readiness-2026-12-24`, con el commit upstream exacto `3b561713925124ef044917fc046ea0d5745adf9a`. Se compararon estáticamente las interfaces de plantilla y repositorios llamadas por el constructor UDO; los métodos usados siguen presentes. Esa comparación no demuestra que el plugin actualice la base de datos ni que los PDF/QR funcionen tras la migración.

**Salvaguarda añadida en la rama candidata:** los tres ajustes de sitio `udo_certificate_release_enabled`, `udo_certificate_approval_roles_verified` y `udo_certificate_historical_issuance_verified` deben valer exactamente `1` para mostrar el control de aprobación y la actividad de certificado y habilitar `issueautomatically`. Si falta o no vale `1` cualquiera de ellos, ambos módulos quedan ocultos, la emisión automática queda en cero y el texto del curso informa que esta fase piloto no emite certificados. La verificación pública por código se conserva. Los registros históricos no se eliminan; la ruta para que sus titulares descarguen certificados existentes debe probarse antes de desplegar este cambio. El ajuste es un bloqueo de liberación, **no** una implementación automática de los roles de mínimo privilegio ni una prueba de separación entre evaluador y aprobador.

La etiqueta upstream `v5.2.16` apunta al commit citado. El tag está sin firma verificada; el Dockerfile fija el commit SHA del contenido, no un nombre de rama móvil.

**Estado:** documentación y código candidato en rama aislada. No se realizó build de Docker, lint de la imagen candidata, upgrade Moodle, migración de DB, ejecución de cron, prueba de autorización, emisión, restore ni despliegue. No hay pruebas ni estados de GitHub Actions reportados para el último commit consultado. Producción permanece en `main` y no se modificó.

## 5.20. Cobertura automática del bloqueo de certificados y pruebas de acceso a imágenes — 24 de diciembre de 2026

La rama candidata exige tres ajustes core de liberación (`udo_certificate_release_enabled`, `udo_certificate_approval_roles_verified` y `udo_certificate_historical_issuance_verified`), cada uno con valor exacto `1`. Se reforzó el constructor para que la visibilidad del control académico y de la actividad Custom Certificate, incluida `visibleoncoursepage`, siga el resultado conjunto. La emisión automática también depende de las tres verificaciones tanto al crear como al actualizar una actividad existente.

Se añadió `scripts/udo-certificate-release-check.py` y se incorporó al workflow `.github/workflows/udo-english-quality.yml`. El control estático comprueba la lectura estricta del ajuste, los valores por defecto cerrados, visibilidad, emisión automática, texto informativo y ausencia de correos automáticos. Se corrigió el filtro de rutas para que los cambios `scripts/**` disparen el workflow y el workflow cubre ramas `security/**`.

**Sin ejecución confirmada:** GitHub no devolvió ejecuciones de Actions ni estados combinados para los commits consultados; por tanto no se declara aprobado el script ni el lint PHP de la rama.

La revisión del proveedor Custom Certificate 5.2.16 encontró el archivo `tests/pluginfile_image_access_test.php`, con once pruebas para acceso a imágenes en contextos de curso, módulo y sistema, rechazo de usuarios no autenticados/no matriculados, rechazo de contextos de usuario/categoría y exigencia de `mod/customcert:manage` en contexto sistema. El código 5.2.16 aplica `require_login($course, false, $cm)` para contexto módulo, `require_login($course, false)` para curso, y autorización de gestión para sistema; otros contextos se rechazan. El código 5.2.14 no aplicaba el mismo control al contexto curso.

Se documentó también la operación futura de los tres ajustes mediante el CLI oficial de Moodle. La consulta, el cierre y la habilitación se hacen de forma independiente; las dos verificaciones deben establecerse primero y el interruptor principal al final. Ninguno de los ajustes se ha establecido.

El último comando no se ejecutó ni se debe ejecutar durante esta fase. Estos comandos son una ruta operativa documentada, no una liberación autorizada.

**Estado:** los cambios siguen en `security/customcert-5.2.16-readiness-2026-12-24`, sin merge ni despliegue. No se construyó una imagen Docker, no se ejecutaron PHPUnit ni CI, no se realizó upgrade de base de datos, ni cron, ni emisión, ni descarga. La prueba de elegibilidad histórica y la restauración continúan pendientes. Producción no fue modificada.

## 5.21. Verificación del comportamiento del cron de certificados — 24 de diciembre de 2026

Se inspeccionó `classes/service/certificate_issuer_service.php` de Custom Certificate 5.2.16 para confirmar el efecto de las salvaguardas candidatas:
- la tarea programada omite la actividad si el módulo está oculto (`$cm->visible=false`);
- la emisión automática se activa si `emailstudents` está habilitado o `issueautomatically` es verdadero;
- los destinatarios potenciales deben estar matriculados y contar con `mod/customcert:receiveissue` y `mod/customcert:view`;
- después se filtra por disponibilidad real de la actividad para cada usuario;
- la existencia de destinatarios de correo afecta el envío, pero en 5.2.16 no impide una emisión automática configurada sin correo.

Esto confirma que la rama candidata utiliza dos barreras en fase cerrada: `issueautomatically=0` y `visible=0`. La segunda hace que el cron omita la actividad; `visibleoncoursepage=0` es la barrera de presentación para que el módulo no aparezca en la página del curso, no reemplaza la primera/segunda barrera operativa.

La habilitación futura sincroniza `visible`, `visibleoncoursepage` e `issueautomatically` con los tres ajustes explícitos. Antes de activarla, aún deben verificarse los registros históricos, los usuarios elegibles, los estados de emisión, las identidades de evaluador/aprobador y la ruta de descarga de certificados ya emitidos.

**Alcance:** lectura estática del código upstream 5.2.16 y cotejo con el constructor UDO de la rama candidata. No se ejecutó cron ni se generó ningún certificado; no se cambió producción.
 
## 5.22. Corrección del diseño de autorización del visto bueno académico — 24 de diciembre de 2026

La revisión de `mod/assign:grade` en Moodle 5.2 confirma que los arquetipos `teacher`, `editingteacher` y `manager` tienen la capacidad permitida por defecto. La actividad UDO `CERT-APPROVAL` se crea como Assign y el constructor no aplica todavía un rol exclusivo ni overrides en el contexto de esa actividad. Por ello el requisito escrito de “aprobador autorizado” aún no está técnicamente garantizado.

**Corrección de una recomendación anterior:** se había propuesto aplicar `CAP_PREVENT` a los roles heredados y `CAP_ALLOW` al rol de aprobación. La documentación oficial de Moodle 5.2 establece que `PREVENT` no deniega la capacidad cuando otro rol asignado al usuario la permite; en un conflicto `ALLOW`/ `PREVENT`, gana `ALLOW`. Por tanto, esa combinación no constituye una barrera de autorización segura y se retira expresamente.

La documentación de Moodle define `CAP_PROHIBIT` como denegación que no puede ser superada por otro rol. El diseño corregido para ensayar Assign como puerta de aprobación exige:
- aplicar `CAP_PROHIBIT` a todos los roles no aprobadores que puedan conceder `mod/assign:grade` en el módulo, incluidos Teacher, Editing Teacher, Manager y los perfiles UDO de evaluación;
- conceder `CAP_ALLOW` únicamente a `udo_certificate_approver` en el módulo de aprobación específico;
- asignar el rol aprobador a una identidad independiente, con acceso de lectura limitado y sin roles protegidos por la prohibición;
- confirmar que cualquier usuario con Teacher/Manager/evaluador más el rol aprobador sigue bloqueado;
- probar por interfaz, URL directa y `has_capability()` las identidades ordinarias y privilegiadas.

Si la institución necesita que una misma persona acumule docencia/evaluación y aprobación, no se debe retirar la prohibición ni confiar en la combinación de roles. Se deberá sustituir la puerta Assign por un flujo de aprobación de un plugin institucional con capacidad propia, validación de que evaluador y aprobador sean usuarios distintos y registro de auditoría.

La documentación de referencia es [Moodle 5.2 Override permissions](https://docs.moodle.org/502/en/admin/roles/override) y [Moodle 5.2 Access API](https://moodledev.io/docs/5.2/apis/subsystems/access). Esta corrección es documental: no se ha creado ningún rol, aplicado override ni modificado una cuenta.

No se ha creado el rol ni aplicado overrides. Faltan la aprobación institucional de quién puede revisar y qué evidencias puede ver, y la ejecución del conjunto AP-01–AP-12 en un Moodle de ensayo. No se debe habilitar la liberación de certificados mientras esta separación no esté implementada y demostrada.

## 5.23. Salvaguardas de copias y restauración — 24 de diciembre de 2026

Se comparó el script de copias de la rama candidata con el que permanece en `main`. La versión candidata añade validación del dump PostgreSQL con `pg_restore --list`, validación del paquete gzip/tar y un archivo lateral SHA-256. Ese hash solo compara los bytes del paquete con el sidecar alojado junto a él; no es una firma independiente ni protege contra quien pueda sustituir ambos objetos. La versión que sigue en producción no contiene esas nuevas validaciones ni el hash lateral; por ello no se debe asumir que las copias ya existentes cuentan con verificación criptográfica.

**Hallazgo de seguridad:** la restauración destructiva ya exigía `MODO_RESTORE_CONFIRM=YES`, pero permitía continuar con una copia legada sin SHA-256 después de mostrar una advertencia. Se añadió una segunda barrera: si no se encuentra un hash verificable, el modo destructivo se rechaza salvo que se proporcione `MODO_ALLOW_UNVERIFIED_RESTORE=YES` además de la confirmación destructiva. La opción `--verify` no requiere esos consentimientos y distingue expresamente entre verificación estructural y verificación criptográfica. Un hash ausente no se presenta como hash válido.

La restauración de una copia con SHA-256 incorrecto falla durante el preflight, antes de activar mantenimiento, borrar el esquema PostgreSQL o reemplazar `moodledata`. La ruta de recuperación de respaldos antiguos sigue siendo posible, pero solo mediante una doble confirmación consciente y tras comprobar la procedencia por un medio independiente.

**Límite adicional:** el dump de PostgreSQL y el tar de `moodledata` se generan como operaciones separadas. Aun cuando ambos archivos sean legibles y el SHA-256 coincida con el sidecar, eso no demuestra autenticidad independiente ni que la base de datos y los archivos representen el mismo instante si hubo escrituras durante el empaquetado. La documentación nueva `docs/udo-backup-restore-acceptance.md` especifica pruebas para consistencia, archivos referenciados, restauración aislada, fallos intermedios y retención de las siete claves diarias.

**Pruebas pendientes:** no se ha ejecutado el nuevo backup en producción, no se ha descargado ni calculado un hash de los objetos existentes, no se ha ejecutado `moodle-restore --verify` contra una copia real y no se ha restaurado nada en un entorno aislado. El script de comprobación estática se amplió, pero GitHub Actions todavía no devolvió una ejecución para el último commit. No se declara probado el proceso de recuperación.

**Estado:** cambios solo en `security/customcert-5.2.16-readiness-2026-12-24`; sin merge, sin despliegue, sin cambios de base de datos o `moodledata`, sin costo adicional. Producción permanece en `main`. No ejecutar `moodle-restore` en producción durante esta fase.


## 5.23. Salvaguardas de copias y restauración — 24 de diciembre de 2026

Se comparó el script de copias de la rama candidata con el que permanece en `main`. La versión candidata añade validación del dump PostgreSQL con `pg_restore --list`, validación del paquete gzip/tar y un archivo lateral SHA-256. Ese hash solo compara los bytes del paquete con el sidecar alojado junto a él; no es una firma independiente ni protege contra quien pueda sustituir ambos objetos. La versión que sigue en producción no contiene esas nuevas validaciones ni el hash lateral; por ello no se debe asumir que las copias ya existentes cuentan con verificación criptográfica.

**Hallazgo de seguridad:** la restauración destructiva ya exigía `MODO_RESTORE_CONFIRM=YES`, pero permitía continuar con una copia legada sin SHA-256 después de mostrar una advertencia. Se añadió una segunda barrera: si no se encuentra un hash verificable, el modo destructivo se rechaza salvo que se proporcione `MODO_ALLOW_UNVERIFIED_RESTORE=YES` además de la confirmación destructiva. La opción `--verify` no requiere esos consentimientos y distingue expresamente entre verificación estructural y verificación criptográfica. Un hash ausente no se presenta como hash válido.

La restauración de una copia con SHA-256 incorrecto falla durante el preflight, antes de activar mantenimiento, borrar el esquema PostgreSQL o reemplazar `moodledata`. La ruta de recuperación de respaldos antiguos sigue siendo posible, pero solo mediante una doble confirmación consciente y tras comprobar la procedencia por un medio independiente.

**Límite adicional:** el dump de PostgreSQL y el tar de `moodledata` se generan como operaciones separadas. Aun cuando ambos archivos sean legibles y el SHA-256 coincida con el sidecar, eso no demuestra autenticidad independiente ni que la base de datos y los archivos representen el mismo instante si hubo escrituras durante el empaquetado. La documentación nueva `docs/udo-backup-restore-acceptance.md` especifica pruebas para consistencia, archivos referenciados, restauración aislada, fallos intermedios y retención de las siete claves diarias.

**Pruebas pendientes:** no se ha ejecutado el nuevo backup en producción, no se ha descargado ni calculado un hash de los objetos existentes, no se ha ejecutado `moodle-restore --verify` contra una copia real y no se ha restaurado nada en un entorno aislado. El script de comprobación estática se amplió, pero GitHub Actions todavía no devolvió una ejecución para el último commit. No se declara probado el proceso de recuperación.

**Estado:** cambios solo en `security/customcert-5.2.16-readiness-2026-12-24`; sin merge, sin despliegue, sin cambios de base de datos o `moodledata`, sin costo adicional. Producción permanece en `main`. No ejecutar `moodle-restore` en producción durante esta fase.


## 5.24. Revisión cruzada del control estático — 24 de diciembre de 2026

Se amplió `scripts/udo-certificate-release-check.py` para comprobar no solo la liberación de certificados, sino también la semántica de roles en la documentación, los límites de la matrícula automática A1–C2 y las barreras de respaldo/restauración.

La primera lectura cruzada encontró una aserción mal ubicada: buscaba los prerrequisitos finales Writing y Speaking en el constructor de certificados como si fueran agregados por una variable `$requiredids`. El código real los define en `umi_english_certificate_required_activity_ids()` mediante `$required[]`. Se corrigió el test para inspeccionar esa función auxiliar, que es la fuente real del conjunto de actividades obligatorias.

Después de la corrección, se cotejaron mediante lectura de los archivos exactos de la rama **50 condiciones de código y documentación; las 50 coincidieron**. Este resultado es una comprobación cruzada de contenido desde el conector, no una ejecución del script Python ni de PHPUnit. El acceso de red del entorno de trabajo no permitió descargar el código desde GitHub para ejecutar la prueba local; GitHub Actions sigue devolviendo cero ejecuciones para el último commit consultado. Por tanto, no se declara aprobada la ejecución automatizada, el lint PHP, el build Docker ni las pruebas Moodle.

**Estado:** revisión estática de contenido 50/50; ejecución real pendiente. Sin merge, despliegue ni cambios en Moodle de producción.

## 5.25. Inventario real del bucket y horario del respaldo — 25 de diciembre de 2026

Se consultó directamente el listado del bucket de producción Backups, sin descargar objetos ni modificar contenido. La raíz contiene siete objetos: moodle-Sat.tar.gz, moodle-Sun.tar.gz, moodle-Mon.tar.gz, moodle-Tue.tar.gz, moodle-Wed.tar.gz, moodle-Thu.tar.gz y moodle-Fri.tar.gz. Sus marcas UTC son diarias a las 03:00:04–03:00:05 desde el 19 hasta el 25 de diciembre de 2026. El objeto más reciente es moodle-Fri.tar.gz, actualizado el 25 de diciembre de 2026 a las 03:00:05 UTC, con 13.659.833 bytes.

No aparece ningún objeto .sha256 en el bucket. Las siete copias son por tanto legadas sin sidecar. Se comprueba que existen y tienen tamaños aproximados de 13,64 MB; no se ha comprobado todavía la legibilidad del gzip, la estructura tar, el catálogo PostgreSQL ni la restauración de ninguna. No se debe afirmar que estas copias actuales están verificadas criptográficamente.

La configuración efectiva de Railway mantiene el servicio Moodle en main, con el despliegue exitoso c0de8be3-e43e-4c7a-aabd-d26e9806130e (15 de diciembre de 2026), PostgreSQL operativo y un volumen de 500 MB montado en /var/moodledata. La rama main ejecuta desde railway-entrypoint.sh un ciclo de moodle cron cada 60 segundos y un bucle diario que llama moodle-backup a las 03:00 UTC. Las fechas observadas en el bucket coinciden con ese mecanismo. El encabezado del script candidato moodle-backup se corrigió para describir el uso diario del entrypoint además de la ejecución manual previa a cambios de riesgo.

**Nueva prueba añadida:** scripts/udo-backup-restore-test.py crea archivos tar.gz temporales, usa un ejecutable falso de pg_restore y prueba cinco casos sin conectarse a PostgreSQL ni acceder a /var/moodledata: verificación estructural sin sidecar, hash válido, hash alterado, rechazo de restauración legado sin doble autorización y rechazo sin confirmación principal. El workflow incorpora esa batería; aún no hay ejecución de GitHub Actions para el último commit, por lo que los casos están escritos, no certificados como pasados.

**Estado:** solo lectura del inventario de producción y cambios en la rama candidata; ningún objeto se descargó o modificó, no se ejecutó restore ni --verify sobre datos reales, no se desplegó ni se generó costo adicional.

## 5.26. Persistencia de posición multimedia — 25 de diciembre de 2026

Se realizó una revisión estática de los seis constructores de Inglés A1–C2 y del auxiliar de audio A1. No se encontró ninguna etiqueta `<video>` en esos constructores. Los cursos A2–C2 generan reproductores HTML5 `<audio controls preload="none">`; el audio A1 se incorpora mediante un auxiliar separado. No se encontró un listener `timeupdate`, lectura/escritura de `currentTime`, uso de `localStorage`/`sessionStorage` como cola de reproducción, llamadas xAPI/SCORM/H5P, ni endpoint UDO para guardar checkpoints de audio. Tampoco se encontró captura de grabación de voz del estudiante mediante `getUserMedia` en esos archivos.

Los constructores y el endurecimiento académico sí configuran seguimiento Moodle de páginas, cuestionarios, tareas, calificaciones, criterios de finalización y agregación ALL. Esto corresponde a registros de actividad, no a la posición del reproductor. La visita de una página puede habilitar el cuestionario como requisito de navegación, pero no demuestra comprensión ni aprobación. La reproducción de audio tampoco debe conceder un PASS ni emitir certificado.

**Brecha confirmada en código:** el campus no demuestra actualmente que un estudiante pueda reanudar el audio desde el último segundo en otro dispositivo. Los constructores tampoco incluyen vídeos. No se debe presentar la ruta A1–C2 como una plataforma con vídeo o con reanudación exacta de medios hasta desarrollar y probar ese comportamiento.

Se creó `docs/udo-media-progress-persistence-gap.md` con diseño de un plugin local `local_udo_media_progress`: guardar checkpoints del usuario autenticado en PostgreSQL, identificar contenido por versión/hash, sincronizar cada 10 segundos y al pausar/buscar/salir, usar el almacenamiento del navegador solo como cola offline temporal y no como fuente de verdad. Se añadieron doce pruebas MED-01–MED-12 para segundo dispositivo, caché borrada, desconexión, sesiones simultáneas, contenido cambiado, seguridad de usuario/recurso, y separación entre reproducción y calificación.

**Estado:** solo documentación/diseño y un guard estático en la rama candidata. No se implementó el plugin, no se modificó el reproductor, no se añadieron vídeos ni grabaciones, no se probaron sesiones de alumnos reales ni la persistencia cross-device. Mantener el bloqueo de publicación de esta capacidad hasta aprobar y completar MED-01–MED-12.

## 6. Pruebas pendientes para liberar el curso

- Crear o designar una cuenta de prueba de estudiante ordinario y una cuenta de docente con permisos separados.
- Probar matrícula, permisos, visibilidad y secuencia interna de cada unidad.
- Registrar intentos fallidos y aprobados, entregar Writing, calificar con rúbrica, completar Speaking oral con evaluador y comprobar el registro.
- Cerrar sesión y repetir la consulta desde otro navegador/dispositivo; verificar que intentos, entregas, notas, finalización y última actividad permanecen.
- Verificar que el estudiante no pueda alterar notas ni acceder a claves docentes.
- Restaurar una copia diaria en un entorno aislado y comparar cursos, usuarios ficticios, intentos, calificaciones, archivos y finalización.
- Probar accesibilidad, móvil, audio, teclado, transcripciones y conexiones lentas.
- Definir formalmente el prerequisito entre niveles y el procedimiento de recuperación/reintento para pruebas finales.
- Conciliar los bancos y paquetes fuente con las actividades Moodle, respetando derechos, IDs y versiones.
- Completar las aprobaciones académicas y jurídicas antes de cualquier afirmación de certificación oficial.

## 7. Decisión de esta revisión

**Mantener producción sin cambios.** La infraestructura y los respaldos diarios observados están operativos. No liberar aún la ruta A1–C2 como programa terminado o certificador: faltan la prueba independiente de progreso, la restauración, el prerequisito entre niveles, los medios audiovisuales previstos y la aprobación académica/legal correspondiente.

Esta nota se registra en una rama de auditoría; no modifica `main`, no activa un despliegue y no cambia cursos ni calificaciones de producción.

## 5.23. Salvaguardas de copias y restauración — 24 de diciembre de 2026

Se comparó el script de copias de la rama candidata con el que permanece en `main`. La versión candidata añade validación del dump PostgreSQL con `pg_restore --list`, validación del paquete gzip/tar y un archivo lateral SHA-256. La versión que sigue en producción no contiene esas nuevas validaciones ni el hash lateral; por ello no se debe asumir que las copias ya existentes cuentan con verificación criptográfica.

**Hallazgo de seguridad:** la restauración destructiva ya exigía `MODO_RESTORE_CONFIRM=YES`, pero permitía continuar con una copia legada sin SHA-256 después de mostrar una advertencia. Se añadió una segunda barrera: si no se encuentra un hash verificable, el modo destructivo se rechaza salvo que se proporcione `MODO_ALLOW_UNVERIFIED_RESTORE=YES` además de la confirmación destructiva. La opción `--verify` no requiere esos consentimientos y distingue expresamente entre verificación estructural y verificación criptográfica. Un hash ausente no se presenta como hash válido.

La restauración de una copia con SHA-256 incorrecto falla durante el preflight, antes de activar mantenimiento, borrar el esquema PostgreSQL o reemplazar `moodledata`. La ruta de recuperación de respaldos antiguos sigue siendo posible, pero solo mediante una doble confirmación consciente y tras comprobar la procedencia por un medio independiente.

**Límite adicional:** el dump de PostgreSQL y el tar de `moodledata` se generan como operaciones separadas. Aun cuando ambos archivos sean legibles y el SHA-256 coincida, eso no demuestra que la base de datos y los archivos representen el mismo instante si hubo escrituras durante el empaquetado. La documentación nueva `docs/udo-backup-restore-acceptance.md` especifica pruebas para consistencia, archivos referenciados, restauración aislada, fallos intermedios y retención de las siete claves diarias.

**Pruebas pendientes:** no se ha ejecutado el nuevo backup en producción, no se ha descargado ni calculado un hash de los objetos existentes, no se ha ejecutado `moodle-restore --verify` contra una copia real y no se ha restaurado nada en un entorno aislado. El script de comprobación estática se amplió, pero GitHub Actions todavía no devolvió una ejecución para el último commit. No se declara probado el proceso de recuperación.

**Estado:** cambios solo en `security/customcert-5.2.16-readiness-2026-12-24`; sin merge, sin despliegue, sin cambios de base de datos o `moodledata`, sin costo adicional. Producción permanece en `main`. No ejecutar `moodle-restore` en producción durante esta fase.


## 5.24. Revisión cruzada del control estático — 24 de diciembre de 2026

Se amplió `scripts/udo-certificate-release-check.py` para comprobar no solo la liberación de certificados, sino también la semántica de roles en la documentación, los límites de la matrícula automática A1–C2 y las barreras de respaldo/restauración.

La primera lectura cruzada encontró una aserción mal ubicada: buscaba los prerrequisitos finales Writing y Speaking en el constructor de certificados como si fueran agregados por una variable `$requiredids`. El código real los define en `umi_english_certificate_required_activity_ids()` mediante `$required[]`. Se corrigió el test para inspeccionar esa función auxiliar, que es la fuente real del conjunto de actividades obligatorias.

Después de la corrección, se cotejaron mediante lectura de los archivos exactos de la rama **50 condiciones de código y documentación; las 50 coincidieron**. Además, se ejecutó localmente la batería `scripts/udo-backup-restore-test.py`: **5/5 pruebas pasaron** usando archivos tar.gz temporales y un `pg_restore` simulado. Se verificó que el archivo local de la prueba y el script `moodle-restore` tenían exactamente los mismos Git blob SHA que los archivos consultados en GitHub. También pasaron `python3 -m py_compile` y `bash -n` para esos dos archivos. No se accedió a PostgreSQL, `/var/moodledata` ni a respaldos reales. GitHub Actions sigue sin registrar ejecuciones para la rama; no se declara aprobado el lint de todos los PHP, el build Docker, PHPUnit ni una prueba funcional Moodle.

**Estado:** lectura estática 50/50 y batería local aislada 5/5; CI de GitHub y pruebas de Moodle completo pendientes. Sin merge, despliegue ni cambios en Moodle de producción.



## 5.25. Inventario real del bucket y horario del respaldo — 25 de diciembre de 2026

Se consultó directamente el listado del bucket de producción Backups, sin descargar objetos ni modificar contenido. La raíz contiene siete objetos: moodle-Sat.tar.gz, moodle-Sun.tar.gz, moodle-Mon.tar.gz, moodle-Tue.tar.gz, moodle-Wed.tar.gz, moodle-Thu.tar.gz y moodle-Fri.tar.gz. Sus marcas UTC son diarias a las 03:00:04–03:00:05 desde el 19 hasta el 25 de diciembre de 2026. El objeto más reciente es moodle-Fri.tar.gz, actualizado el 25 de diciembre de 2026 a las 03:00:05 UTC, con 13.659.833 bytes.

No aparece ningún objeto .sha256 en el bucket. Las siete copias son por tanto legadas sin sidecar. Se comprueba que existen y tienen tamaños aproximados de 13,64 MB; no se ha comprobado todavía la legibilidad del gzip, la estructura tar, el catálogo PostgreSQL ni la restauración de ninguna. No se debe afirmar que estas copias actuales están verificadas criptográficamente.

La configuración efectiva de Railway mantiene el servicio Moodle en main, con el despliegue exitoso c0de8be3-e43e-4c7a-aabd-d26e9806130e (15 de diciembre de 2026), PostgreSQL operativo y un volumen de 500 MB montado en /var/moodledata. La rama main ejecuta desde railway-entrypoint.sh un ciclo de moodle cron cada 60 segundos y un bucle diario que llama moodle-backup a las 03:00 UTC. Las fechas observadas en el bucket coinciden con ese mecanismo. El encabezado del script candidato moodle-backup se corrigió para describir el uso diario del entrypoint además de la ejecución manual previa a cambios de riesgo.

**Nueva prueba añadida y ejecutada localmente:** scripts/udo-backup-restore-test.py crea archivos tar.gz temporales, usa un ejecutable falso de pg_restore y prueba cinco casos sin conectarse a PostgreSQL ni acceder a /var/moodledata: verificación estructural sin sidecar, hash válido, hash alterado, rechazo de restauración legado sin doble autorización y rechazo sin confirmación principal. Las cinco pruebas pasaron en un entorno temporal, y se comprobó la identidad exacta de ambos archivos fuente mediante sus Git blob SHA. El workflow también incluye la batería, pero GitHub Actions todavía no ha registrado una ejecución para el último commit.

**Estado:** solo lectura del inventario de producción y cambios en la rama candidata; ningún objeto se descargó o modificó, no se ejecutó restore ni --verify sobre datos reales, no se desplegó ni se generó costo adicional.



## 5.26. Persistencia de posición multimedia — 25 de diciembre de 2026

Se realizó una revisión estática de los seis constructores de Inglés A1–C2 y del auxiliar de audio A1. No se encontró ninguna etiqueta `<video>` en esos constructores. Los cursos A2–C2 generan reproductores HTML5 `<audio controls preload="none">`; el audio A1 se incorpora mediante un auxiliar separado. No se encontró un listener `timeupdate`, lectura/escritura de `currentTime`, uso de `localStorage`/`sessionStorage` como cola de reproducción, llamadas xAPI/SCORM/H5P, ni endpoint UDO para guardar checkpoints de audio. Tampoco se encontró captura de grabación de voz del estudiante mediante `getUserMedia` en esos archivos.

Los constructores y el endurecimiento académico sí configuran seguimiento Moodle de páginas, cuestionarios, tareas, calificaciones, criterios de finalización y agregación ALL. Esto corresponde a registros de actividad, no a la posición del reproductor. La visita de una página puede habilitar el cuestionario como requisito de navegación, pero no demuestra comprensión ni aprobación. La reproducción de audio tampoco debe conceder un PASS ni emitir certificado.

**Brecha confirmada en código:** el campus no demuestra actualmente que un estudiante pueda reanudar el audio desde el último segundo en otro dispositivo. Los constructores tampoco incluyen vídeos. No se debe presentar la ruta A1–C2 como una plataforma con vídeo o con reanudación exacta de medios hasta desarrollar y probar ese comportamiento.

Se creó `docs/udo-media-progress-persistence-gap.md` con diseño de un plugin local `local_udo_media_progress`: guardar checkpoints del usuario autenticado en PostgreSQL, identificar contenido por versión/hash, sincronizar cada 10 segundos y al pausar/buscar/salir, usar el almacenamiento del navegador solo como cola offline temporal y no como fuente de verdad. Se añadieron doce pruebas MED-01–MED-12 para segundo dispositivo, caché borrada, desconexión, sesiones simultáneas, contenido cambiado, seguridad de usuario/recurso, y separación entre reproducción y calificación.

**Estado:** solo documentación/diseño y un guard estático en la rama candidata. No se implementó el plugin, no se modificó el reproductor, no se añadieron vídeos ni grabaciones, no se probaron sesiones de alumnos reales ni la persistencia cross-device. Mantener el bloqueo de publicación de esta capacidad hasta aprobar y completar MED-01–MED-12.



## 6. Pruebas pendientes para liberar el curso

- Crear o designar una cuenta de prueba de estudiante ordinario y una cuenta de docente con permisos separados.
- Probar matrícula, permisos, visibilidad y secuencia interna de cada unidad.
- Registrar intentos fallidos y aprobados, entregar Writing, calificar con rúbrica, completar Speaking oral con evaluador y comprobar el registro.
- Cerrar sesión y repetir la consulta desde otro navegador/dispositivo; verificar que intentos, entregas, notas, finalización y última actividad permanecen.
- Verificar que el estudiante no pueda alterar notas ni acceder a claves docentes.
- Restaurar una copia diaria en un entorno aislado y comparar cursos, usuarios ficticios, intentos, calificaciones, archivos y finalización.
- Probar accesibilidad, móvil, audio, teclado, transcripciones y conexiones lentas.
- Definir formalmente el prerequisito entre niveles y el procedimiento de recuperación/reintento para pruebas finales.
- Conciliar los bancos y paquetes fuente con las actividades Moodle, respetando derechos, IDs y versiones.
- Completar las aprobaciones académicas y jurídicas antes de cualquier afirmación de certificación oficial.



