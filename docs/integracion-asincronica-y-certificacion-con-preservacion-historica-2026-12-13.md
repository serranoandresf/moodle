# Integración A1–C2: Speaking asincrónico, preservación histórica y liberación de certificados

**Fecha:** 13 de diciembre de 2026  
**Rama:** `integration/assessment-async-safe-2026-12-13`  
**Base:** PR #43, rama `fix/english-assessment-release-gates-clean-2026-12-13`  
**Estado:** PR #47 abierta, en borrador y sin desplegar: https://github.com/serranoandresf/moodle/pull/47

## 1. Objetivo

Integrar las mejoras de audios locales, Speaking final asincrónico, control independiente de aprobación académica y emisión segura de certificados sin sobrescribir intentos, entregas, calificaciones, criterios ni finalizaciones históricas.

La integración toma como base las protecciones académicas de PR #43 y traslada de PR #40 los componentes compatibles. PR #45 no se integra como cambio paralelo porque se solapa con la protección de evaluación de #43. El cambio de restauración de PR #46 se incorpora de forma separada dentro de esta rama.

## 2. Cambios incluidos

### Speaking y rúbricas

- Los cursos nuevos A1–C2 pueden entregar un único audio final MP3, M4A u OGG, con un límite de Moodle no superior a 10 MiB.
- La entrega no completa ni aprueba Speaking por sí misma: el docente autorizado debe escuchar el archivo, evaluar la rúbrica y registrar al menos 11,2/16 (70%), umbral técnico curricular pendiente de ratificación institucional.
- Las rúbricas adaptadas valoran evidencia observable en una grabación. El control detecta términos de interacción en directo; C2 ya no puntúa espontaneidad conversacional en un monólogo.
- Si una actividad ya tiene entregas, notas, finalizaciones o instancias activas de rúbrica, se conserva su modalidad, instrucciones, escala, calificaciones y rúbrica. No se convierte retroactivamente la evidencia oral en un archivo grabado. La conciliación o versión nueva de esa cohorte queda como decisión académica separada.

### Preservación del historial académico

Los constructores distinguen entre actividades nuevas y actividades usadas. En términos generales se preservan:

En el constructor A1, la detección de historial también incluye filas de calificación del Gradebook, instancias de rúbrica y vistas registradas. La detección de evidencia a nivel de curso examina todas las actividades y la nota total del curso: un intento, una entrega, una nota de actividad, una rúbrica activa, una vista, una nota final manual del curso o una finalización impide añadir retrospectivamente criterios de curso o cambiar la agregación global. También preserva los ajustes de seguimiento de lecciones y del cuestionario de repaso A1 cuando el curso ya tiene actividad. Una Writing ya utilizada conserva `completionsubmit`, finalización, umbral, disponibilidad, visibilidad y rúbrica; las tareas de Speaking finales con evidencia conservan modalidad y rúbrica. Las restricciones de acceso de actividades usadas tampoco se reescriben.

Las seis actividades antiguas de Speaking que admitían archivos se archivan automáticamente solo cuando el curso completo no tiene evidencia histórica. Si cualquier actividad del curso ya fue usada, se preservan esas rutas heredadas íntegras y se registra `HOLD REVIEW`; no se desactivan sus archivos ni se eliminan criterios en el sitio. Mientras una de esas rutas antiguas siga aceptando archivos, la compuerta de calidad mantiene retenido el certificado A1 hasta una migración de cohorte revisada y versionada.
- intentos, límites de intentos y configuración de revisión de cuestionarios;
- entregas, calificaciones, escala, regla de finalización, instrucciones y rúbricas de Assignment;
- criterios y agregación de finalización del curso cuando ya hay registros históricos;
- aprobaciones académicas existentes y sus notas.

Cuando una discrepancia histórica no puede conciliarse sin cambiar una evidencia, se registra un **HOLD REVIEW** y se bloquea la emisión automática. Un hold no se resuelve recalculando notas ni borrando intentos.

### Lecciones obligatorias

Cada nivel tiene seis páginas de lección U01–U06. Para cursos nuevos la vista se registra automáticamente con seguimiento de finalización automática y condición de vista. Las seis páginas se agregan a los criterios del curso y a la disponibilidad del certificado.

Si falta el criterio de vista en una página nueva de un curso sin historial, el constructor de certificados lo crea antes de validar la emisión. Si ya existen intentos, entregas, notas, rúbricas activas, vistas o finalizaciones en cualquier actividad del curso, ningún constructor añade retrospectivamente criterios de actividad o aprobación, ni cambia la agregación global: conserva la configuración y deja el nivel retenido hasta una migración/versionado que coordinación apruebe. Una visita previa no se presume como evidencia registrada.

### Aprobación académica y separación de funciones

- La actividad `UDO-ENG-{nivel}-CERT-APPROVAL` permanece oculta al estudiante y visible en la página del curso para el personal institucional.
- La marca de aprobación debe ser 100/100, no se suma a la nota del estudiante y solo autoriza el cierre institucional.
- El plugin local `local_udogradeguard` rechaza la autoaprobación, exige `local/udogradeguard:approve` y revoca calificaciones no autorizadas tanto desde Assignment como desde cambios del libro de calificaciones.
- Por defecto, la capability se concede al arquetipo **Manager**. Editing teacher no la recibe automáticamente. La concesión a otra persona requiere autorización institucional explícita y registro.
- Las recalificaciones de sistema solo mantienen la nota si la entrega identifica a un revisor independiente y autorizado.

### Emisión y verificación de certificados

- Se fija Custom Certificate 5.2.14 en un commit concreto. El patcher añade `issueautomatically` a la consulta del scheduler aun con todos los canales de correo apagados.
- La emisión directa verifica disponibilidad para el estudiante destinatario, no para el administrador que opera la sesión.
- El mecanismo de liberación por nivel comprueba criterios, lecciones, notas mínimas, intentos, rúbricas y requisitos de Speaking.
- Si cualquier control falla, los certificados UDO del nivel pasan a `issueautomatically=0`. El endpoint directo también bloquea la creación de una nueva expedición. Los registros emitidos previamente permanecen consultables.
- La primera ejecución aplica una retención institucional inicial a los seis niveles; también crea certificados nuevos con `issueautomatically=0`. Un pase técnico no reactiva un hold manual. El constructor conserva `issueautomatically=0` entre redeploys; solo una liberación institucional explícita por nivel puede volverlo a `1`.
- La verificación QR pública expone datos del titular y del curso. La publicación real requiere aprobar privacidad, minimización de datos, revocación y base jurídica aplicable.
- Si un CustomCert ya tiene expediciones en `customcert_issues`, se conserva su disponibilidad y plantilla PDF para que las personas titulares puedan seguir descargando/verificando los documentos históricos. También se conserva el interruptor `issueautomatically`: una liberación institucional previa sigue habilitando nuevas emisiones a estudiantes elegibles, mientras un hold existente o un nuevo bloqueo técnico lo mantiene en 0. Como la disponibilidad histórica quizá no incluya la aprobación nueva, el servicio central de emisión comprueba independientemente que `UDO-ENG-{nivel}-CERT-APPROVAL` esté completada antes de crear cada expedición nueva. La tarea programada omite al estudiante no autorizado sin abortar el lote. En actividades sin expediciones, sí se pueden aplicar los nuevos prerrequisitos y la plantilla UDO.
- El requisito de aprobación interna se aplica al certificado con `showc=false`, de modo que continúa siendo obligatorio sin revelar al estudiante el nombre ni los detalles del control reservado al personal.

### Audios y restauración

- Los 24 nombres de audio suplementario solicitados por Moodle tienen su correspondiente generador local. Son pistas sintéticas de práctica, no grabaciones humanas ni material de examen estandarizado.
- Se integra una restauración protegida: confirmación `MOODLE_RESTORE_CONFIRM=YES`, reclamación atómica de solicitud, bloqueo exclusivo frente a cron/copias, modo fuera de línea Moodle, verificación de rutas y tipos de entradas TAR, `moodledata/filedir` real, e índice PostgreSQL antes de reemplazar datos.
- Antes de modificar el objetivo se generan copias locales temporales de PostgreSQL y `moodledata`; si hay fallo se intenta reversión conjunta. El árbol de destino se promueve desde el staging ya validado, sin volver a leer el TAR después de vaciar el volumen. Marcas persistentes fuerzan revisión manual después de una interrupción o reversión incompleta.
- El Dockerfile ejecuta `bash -n` sobre restauración, backup y arranque, y comprueba que `flock` está instalado. El build no se ha ejecutado y no existe una prueba real de restauración.
- El bloqueo es local al contenedor y presupone una sola réplica; no sirve como coordinación distribuida. Las copias de reversión viven en `/tmp` y pueden perderse si Railway recrea el contenedor. Las copias nocturnas siguen permitiendo solicitudes web concurrentes, por lo que todavía no se ha demostrado coherencia temporal exacta entre dump y archivos.

## 3. Compuertas de salida

Antes de considerar esta rama lista para producción deben superarse todas estas pruebas, con copias y cuentas de prueba:

1. PHP lint de todos los constructores, plugins y patcher, y construcción completa de la imagen Docker.
2. Instalación/upgrade de `local_udogradeguard` y pruebas de autoaprobación, permiso ausente, Manager autorizado, override de Gradebook, recálculo `USER_OTHER`, grade lock y no regresión en tareas ordinarias.
3. Prueba estudiante–docente de Speaking asincrónico A1–C2: un archivo, formatos autorizados, reproducción escritorio/móvil, rúbrica y finalización solo tras calificación aprobatoria.
4. Prueba de vistas U01–U06 y finalización automática en cada nivel nuevo. En cursos históricos, comprobar que el constructor no altera estados/criterios existentes y que la emisión queda retenida cuando corresponde.
5. Prueba de CustomCert con correo apagado: no emitir antes de aprobación, no crear duplicados, verificar PDF/QR anónimo con código válido, inválido y alterado, y comprobar que la retención `issueautomatically=0` persiste tras un redeploy.
6. Aprobar la divulgación de datos personales del QR y la política de conservación/eliminación de audios.
7. Restauración completa de un backup en un entorno aislado: PostgreSQL, `moodledata/filedir`, cursos, intentos, entregas, notas, usuarios y recursos; fallos inducidos, reversión conjunta, interrupción/reinicio, rechazo de symlinks y capacidad de recuperar desde almacenamiento fuera del contenedor.
8. Validación curricular por especialistas: bancos fuente, audios reales aprobados, ponderación/blueprints por nivel, calibración interevaluador y decisión formal sobre rúbricas/umbrales.

## 4. Límites y estado de ejecución

- **No se hizo merge a `main`.**
- **No hubo despliegue, reinicio ni cambio en la base de datos de producción.**
- No se emitieron certificados.
- No se habilitó correo ni proveedor externo, suscripción o recurso de pago.
- La comparación 24/24 de nombres de audio y los análisis de código son verificaciones estáticas. No se ha ejecutado una nueva imagen Docker ni el flujo de usuario final.
- Las pruebas de restauración completas, Speaking real, QR y emisión automática están **Not run**.
- Los certificados generados por Moodle son credenciales internas de finalización. Esta integración no demuestra registro ETDH, reconocimiento de institución de educación superior ni certificación oficial MCER/CEFR, IELTS o TOEFL.

## 5. Bloqueo jurídico e institucional de la certificación oficial

Esta integración es exclusivamente técnica y pedagógica. La credencial Moodle configurada aquí es un certificado interno de finalización; no convierte a UDO en una IES reconocida, IETDH licenciada ni programa ETDH registrado, y no acredita oficialmente un nivel MCER/CEFR.

La ruta jurídica de UDO permanece **BLOQUEADA / PENDIENTE DE EVIDENCIA** hasta identificar al titular legal y probar documentalmente la vía aplicable (IES reconocida o IETDH), la jurisdicción, la licencia o reconocimiento, los registros de programa y las certificaciones de calidad exigibles. Si se opta por ETDH, cada programa de formación académica debe documentar la intensidad mínima aplicable (160 horas), y la oferta virtual requiere demostrar los requisitos de la Resolución MEN 015177 de 2022, entre ellos estrategia virtual, tutorías, identidad/participación, personal idóneo y portal institucional propio .edu.co. No se debe anunciar la oferta como registrada ni emitir un Certificado de Conocimientos Académicos sin los actos y evidencias correspondientes.

Además, la Ley 2630 de 2026 (vigente desde el 27 de agosto de 2026) establece el registro de los proyectos de formación en lenguas ante la Comisión Asesora de la Política Pública Nacional de Multilingüismo (art. 23) y prevé una nueva Norma Técnica Colombiana en el plazo máximo legal de seis meses (art. 14). La NTC 5580 conserva vigencia hasta la adopción de la nueva norma; la ley no la deroga automáticamente el día de su promulgación. Al corte de esta auditoría, la instalación/procedimiento operativo de registro y la adopción de la nueva norma requieren confirmación documental directa. La fecha límite legal calculada para el plazo de seis meses es el **27 de febrero de 2027**.

El expediente documental y las puertas L0–L9/PPNM-1 a PPNM-5 están desarrollados en la [PR #44 — auditoría normativa y ruta jurídica](https://github.com/serranoandresf/moodle/pull/44). Esa PR también está en borrador y no equivale a radicación, licencia, registro ni autorización. No se ha presentado solicitud ni se ha realizado pago alguno.

**Regla de liberación:** ningún pase de Docker, Moodle, rúbricas, audio, cron o QR puede levantar estas condiciones legales. La emisión y la publicidad como programa reconocido deben permanecer bloqueadas hasta contar con pruebas oficiales y aprobación institucional documentada.

## 6. Comprobaciones posteriores a este expediente

Se añadió una revisión fail-closed del control de liberación: además de las actividades académicas, ahora exige que la compuerta UDO-ENG-{nivel}-CERT-APPROVAL exista, conserve su rúbrica documental de aprobación, criterio de finalización y marca 100/100 oculta y sin ponderación; el interruptor issueautomatically se limita al UDO-ENG-{nivel}-CERT exacto y no afecta otras actividades CustomCert que pudieran existir en el curso. Esta verificación es por inspección de código; requiere PHP lint y pruebas Moodle aisladas antes de aceptarse.

## 7. Referencias de propuestas

- PR #40: audios locales y Speaking asincrónico.
- PR #43: protección de evaluación y evidencia histórica; base de esta integración.
- PR #46: restauración con confirmación y prevalidación.
- PR #44: expediente jurídico y auditoría técnica.
- PR #45: cambio de umbral final A2–C2; solapado por las protecciones de #43 y no incorporado por separado.
