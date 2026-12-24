# UDO — Actualización controlada de Custom Certificate 5.2.14 → 5.2.16

**Fecha de revisión:** 24 de diciembre de 2026.  
**Estado:** candidato aislado para revisión; no desplegado ni aplicado a la base de datos productiva.

## 1. Hallazgo verificado

El Dockerfile de `main` fijaba Custom Certificate en el commit `0bb261441e65cb020e2361aea234482f0850409e`. El `version.php` de ese commit identifica la versión **5.2.14**, build `2026042019`, compatible con Moodle 5.2.

El proveedor publicó **Custom Certificate 5.2.16** el **23 de diciembre de 2026**, build `2026042024`, también para Moodle 5.2. El changelog oficial incluye una corrección de seguridad: aplicar la autorización a nivel de curso al servir imágenes de certificados. La etiqueta `v5.2.16` apunta al commit exacto `3b561713925124ef044917fc046ea0d5745adf9a`, ahora fijado en el Dockerfile de esta rama candidata.

El proyecto identifica Moodle 5.2.6 como código `2026042006`; el complemento 5.2.16 requiere `2026042000`. La compatibilidad declarada coincide, pero esto no sustituye una actualización de ensayo.

## 2. Por qué no conviene desplegar el cambio sin preparación

La actualización trae cambios de comportamiento que afectan directamente a la configuración UDO:

1. En 5.2.15 se corrigió la emisión automática para actividades sin destinatarios de correo. El constructor UDO configura `issueautomatically=1`, pero deja desactivados el correo a estudiantes, docentes y terceros. El cambio puede hacer que la emisión automática funcione aunque no se envíe correo.
2. En 5.2.16 se eliminó el antiguo período de ejecución de certificados. El procesamiento programado ya no excluye actividades históricas por fecha de finalización del curso o antigüedad de la última emisión; el proveedor advierte que podrían procesarse actividades históricas que antes quedaban fuera.
3. El constructor crea el control de aprobación académica visible y mantiene la actividad de certificado visible; la condición de disponibilidad bloquea el acceso hasta completar requisitos, pero no define por sí sola qué identidad puede aprobar ni garantiza la separación entre evaluador y aprobador.

Por estos motivos, **no se debe actualizar a 5.2.16 en producción mientras se conserve la emisión automática habilitada sin comprobar antes el historial, la elegibilidad de estudiantes y los permisos del módulo de aprobación**.

## 3. Cambios preparados en esta rama candidata

### 3.1 Pin de dependencia

El Dockerfile sustituye el pin 5.2.14 por el commit exacto de 5.2.16:

- Anterior: `0bb261441e65cb020e2361aea234482f0850409e` (5.2.14).
- Candidato: `3b561713925124ef044917fc046ea0d5745adf9a` (5.2.16).

Se compararon estáticamente las APIs usadas por `udo-english-certificates.php` entre ambos commits. Permanecen presentes `template::from_record`, `template_service::create/add_page`, `page_repository::list_by_template`, `element_factory::build_with_defaults`, `element_repository::create`, `element_layout::__construct` y las constantes de referencia de posición usadas por el diseño. Esto reduce un riesgo de incompatibilidad conocido, pero no prueba la instalación, migración de esquema ni renderizado PDF.

### 3.2 Interruptor de liberación de certificados

Se añadió `umi_english_certificate_release_enabled()`. La emisión queda **deshabilitada por defecto** y solo se activa cuando los tres ajustes de sitio valen exactamente `1`: `udo_certificate_release_enabled`, `udo_certificate_approval_roles_verified` y `udo_certificate_historical_issuance_verified`. Los dos últimos son reconocimientos separados que no deben marcarse hasta haber completado y documentado las pruebas correspondientes.

Cuando el ajuste no existe o no está en `1`, al volver a ejecutar el constructor:
- el módulo de aprobación académica queda oculto (`visible=0`, `visibleoncoursepage=0`);
- la actividad Custom Certificate queda oculta;
- `issueautomatically` se establece en `0`;
- la comunicación del curso y la guía informa que completar actividades en la fase piloto no emite un certificado;
- se conserva la verificación pública por código para los certificados que ya estuvieran emitidos.

Cuando el ajuste vale `1`, el constructor vuelve a habilitar visibilidad y emisión automática. **Los tres ajustes no sustituyen los roles de mínimo privilegio ni la prueba de que evaluador y aprobador sean identidades diferentes. El segundo ajuste solo se debe marcar tras implementar y ejecutar AP-01–AP-12; el tercero solo tras verificar el historial de certificados, la elegibilidad y el cron en un entorno restaurado. Ninguno se ha marcado.**

No se eliminan registros históricos de emisión. Sin embargo, ocultar la actividad puede afectar la ruta de descarga de certificados ya existentes; debe probarse expresamente antes de desplegar esta rama.

## 4. Plan de actualización en entorno aislado

Antes de cualquier despliegue productivo:

1. Crear una restauración de ensayo de la producción y verificar que el respaldo restaura cursos, usuarios de prueba, archivos, intentos, calificaciones, finalizaciones y registros de certificados.
2. Registrar, mediante consultas de solo lectura, versión instalada del plugin, actividades Custom Certificate, valores actuales de `issueautomatically`, visibilidad, destinatarios de correo, códigos emitidos y usuarios elegibles por finalización.
3. En el ensayo, instalar el commit 5.2.16 y ejecutar la actualización Moodle; conservar logs y revisar las tablas/versiones actualizadas.
4. Ejecutar el constructor UDO con `udo_certificate_release_enabled` ausente. Verificar seis niveles: módulo de aprobación oculto, módulo de certificado oculto, `issueautomatically=0`, sin correos y sin nuevas emisiones por cron.
5. Probar acceso a imágenes de certificado: usuario autorizado del curso, usuario matriculado en otro curso, usuario no matriculado y visitante no autenticado. Ninguna identidad ajena debe recuperar imágenes protegidas.
6. Comprobar que cada certificado histórico sigue apareciendo y puede descargarse desde las rutas autorizadas; verificar código/QR sin exponer un listado de estudiantes.
7. Usar cuentas ficticias separadas de estudiante, evaluador Writing, evaluador Speaking y aprobador; probar permisos en contexto de cada módulo, URL directa, edición de calificaciones y doble control.
8. Con emisión aún desactivada, procesar cron y confirmar que no existe backfill ni certificado nuevo.
9. Solo en el ensayo, activar el ajuste explícito. Probar un expediente completo ficticio y otro histórico elegible; revisar exactamente cuándo se emite, quién figura como emisor, si se crean duplicados y si se envían notificaciones/correos.
10. Ejecutar pruebas de regresión del PDF, QR, verificación externa, descarga móvil, visibilidad, idempotencia, backup/restore y curso-completion.
11. Si cualquiera falla, mantener desactivada la emisión y no desplegar.

El interruptor no debe activarse en producción por el solo hecho de terminar la actualización. Se requiere aprobación institucional escrita y revisión independiente de permisos, emisión histórica y acceso.

### Comprobación adicional de la tarea programada de emisión

Se inspeccionó `classes/service/certificate_issuer_service.php` en 5.2.16. El procesador de emisión:
- omite una actividad si `$cm->visible` es falso;
- define la emisión automática cuando `emailstudents` está activado o `issueautomatically` vale verdadero;
- calcula candidatos a partir de usuarios matriculados y con las capacidades `mod/customcert:receiveissue` y `mod/customcert:view`;
- filtra por la disponibilidad real de la actividad para cada usuario;
- separa el envío de correos de la emisión del registro/certificado.

Esto confirma por qué las dos barreras de la propuesta son complementarias: `issueautomatically=0` impide la emisión automática por configuración, mientras `visible=0` hace que la tarea programada omita por completo la actividad durante la fase de bloqueo. `visibleoncoursepage=0` solo controla que no aparezca en la página del curso; el bloqueo efectivo de la tarea es `visible=0`. La futura liberación requiere ambas banderas sincronizadas.

## 4.1. Control operativo del interruptor

El interruptor se almacena como configuración core de Moodle `udo_certificate_release_enabled`. La lectura utiliza exactamente el valor de texto `1`; cualquier otro valor o la ausencia del ajuste mantiene la emisión desactivada.

Comandos documentados para una futura operación **solo después de aprobación institucional, pruebas completas y autorización explícita**:

```bash
# Consultar cada ajuste (si nunca fue creado, Moodle devuelve "no such config variable").
php admin/cli/cfg.php --name=udo_certificate_release_enabled
php admin/cli/cfg.php --name=udo_certificate_approval_roles_verified
php admin/cli/cfg.php --name=udo_certificate_historical_issuance_verified

# Deshabilitar / volver al comportamiento cerrado por defecto.
php admin/cli/cfg.php --name=udo_certificate_release_enabled --unset
php admin/cli/cfg.php --name=udo_certificate_approval_roles_verified --unset
php admin/cli/cfg.php --name=udo_certificate_historical_issuance_verified --unset

# Solo después de completar cada batería: primero las dos verificaciones y al final el interruptor principal.
php admin/cli/cfg.php --name=udo_certificate_approval_roles_verified --set=1
php admin/cli/cfg.php --name=udo_certificate_historical_issuance_verified --set=1
php admin/cli/cfg.php --name=udo_certificate_release_enabled --set=1
```

El orden final es deliberado: el interruptor principal se establece al final, cuando ambas verificaciones ya constan. Los tres comandos de habilitación se documentan para que exista una ruta operativa inequívoca; **ninguno se ha ejecutado y no debe ejecutarse** en esta fase. Moodle registra las modificaciones de configuración en su bitácora de configuración cuando se usa el CLI oficial.

## 4.2. Pruebas del proveedor que acompañan a la corrección de seguridad

La versión 5.2.16 incluye `tests/pluginfile_image_access_test.php`, con once casos PHPUnit:
- contexto de curso: rechaza anónimo y usuario no matriculado; permite matriculado;
- contexto de actividad: rechaza anónimo y usuario no matriculado; permite matriculado;
- contexto de sistema: rechaza anónimo y usuario sin `mod/customcert:manage`; permite usuario con esa capacidad;
- rechaza contextos de usuario y categoría.

La función `customcert_pluginfile()` ahora procesa explícitamente los contextos módulo, curso y sistema; los restantes devuelven `false`. En módulo exige `require_login($course, false, $cm)`; en curso exige `require_login($course, false)`; en sistema exige `mod/customcert:manage`. Esto protege también las imágenes de plantillas asociadas al contexto de curso, que el código 5.2.14 no protegía con el mismo control de acceso.

Las pruebas PHPUnit anteriores son pruebas del proveedor incluidas en el código fuente 5.2.16; no se han ejecutado sobre la instalación UDO ni en una imagen local.

## 5. Evidencia y límites de esta revisión

Comprobaciones realizadas:
- diff de `customcert_pluginfile()` entre 5.2.14 y 5.2.16, y lectura de los 11 casos del test upstream `pluginfile_image_access_test.php`;
- comprobación de la sintaxis documental de los comandos `admin/cli/cfg.php` contra el CLI oficial de Moodle 5.2;
- auxiliar `scripts/udo-certificate-release-check.py` añadido al workflow estático para proteger el bloqueo de liberación;
- versión instalada en el pin actual: 5.2.14;
- versión publicada para Moodle 5.2: 5.2.16;
- commit exacto del tag: `3b561713925124ef044917fc046ea0d5745adf9a`;
- APIs principales usadas por la plantilla comparadas estáticamente;
- cambios de liberación por defecto desactivada preparados en esta rama.

No realizados:
- ejecución de `scripts/udo-certificate-release-check.py` ni del workflow GitHub Actions; el repositorio no devolvió runs ni estados para los commits consultados;
- ejecución de los 11 tests PHPUnit upstream en una instalación de Moodle;
- build de Docker/Railway con el nuevo complemento;
- `php -l` sobre la imagen candidata;
- upgrade de Moodle o migración de base de datos;
- ejecución del cron tras actualizar;
- prueba de autorización a imágenes/certificados;
- prueba de restauración;
- emisión o descarga de certificados de ensayo;
- despliegue o modificación de producción.

## 6. Decisión

Mantener `main` y producción sin cambios mientras se valida la rama candidata. Priorizar la actualización de seguridad del complemento en entorno aislado, con emisión automática desactivada, antes de cualquier activación o backfill histórico. No cambiar registros de calificación, intentos, matrículas o certificados de producción durante esta revisión.
