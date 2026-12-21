# Plan técnico de privacidad, solicitudes y retención en Moodle — UDO

**Fecha:** 19 de diciembre de 2026  
**Estado:** diseño técnico para pruebas; no configurado ni activado en producción.  
**Base técnica:** Moodle 5.2.6 y su subsistema de privacidad.

## 1. Propósito y límite

Moodle incluye herramientas para describir datos personales, exportarlos y eliminarlos por componente/contexto, gestionar solicitudes y configurar períodos de conservación. Pueden apoyar la operación de la Ley 1581 de 2012 y, cuando aplique, de normas internacionales.

Estas funciones **no sustituyen** la identificación del Responsable del Tratamiento, la base jurídica, la política aprobada, los plazos colombianos, el análisis de transmisión internacional ni la respuesta humana. Configurar Moodle por sí solo no equivale a cumplir la ley.

La documentación Moodle 5.2 describe:
- rol Privacy Officer para gestionar solicitudes y el registro de datos;
- solicitudes de acceso/exportación y eliminación;
- registro de finalidades, categorías y períodos de retención por contexto;
- tarea programada que elimina datos de contextos vencidos después de su aprobación;
- registro de privacidad de plugins para detectar componentes sin proveedor de privacidad;
- interfaces que permiten a cada plugin declarar, exportar y eliminar sus datos personales.

Fuentes: [Moodle 5.2 Data privacy](https://docs.moodle.org/502/en/admin/tool/dataprivacy/datarequests) y [Moodle 5.2 Privacy API](https://moodledev.io/docs/5.2/apis/subsystems/privacy).

## 2. Herramientas Moodle que deben inspeccionarse

Esta lista es una guía de inspección, no una afirmación de que la configuración esté activada hoy:

| Área Moodle | Qué verificar | Criterio de aceptación |
|---|---|---|
| Privacy Officer | Rol, capacidades y asignación | Solo responsable y suplente designados gestionan solicitudes y registro. |
| Policies | Aviso, política, versiones y aceptación | Identifica responsable real, finalidades, datos, derechos, encargados, transferencias y canales. Sin textos de ejemplo. |
| Data requests | Solicitudes de acceso y eliminación, estados y aprobaciones | Prueba sintética completa con acuse, fechas, decisión y respuesta sin exponer terceros. |
| Data registry | Categorías, finalidades, períodos y herencia por contexto | Los plazos coinciden con una matriz aprobada. |
| Data deletion | Contextos vencidos, aprobación y tarea programada | No ejecutar purgas reales antes de validar retención, expediente académico y backups. |
| Plugin privacy registry | Estado de privacidad de plugins | Todo plugin que almacene datos personales tiene proveedor compatible o justificación técnica revisada. |
| Scheduled tasks | Tarea de eliminación de contextos vencidos | Solo opera con calendario aprobado; errores quedan registrados. |
| Logs y auditoría | Acceso, exportaciones, borrados, descargas | Acceso restringido y justificado; no reconstruir datos ya eliminados. |

**No activar la expiración automática en producción** hasta aprobar la tabla de retención y probar eliminación en una instancia aislada con datos ficticios.

## 3. Rol Privacy Officer

Crear un rol limitado a las capacidades necesarias para gestionar solicitudes, administrar finalidades/categorías/retención, revisar exportaciones y aprobar borrados.

Separar esa función de:
- superadministración técnica;
- administración de infraestructura;
- admisión y verificación de afiliación;
- docencia, evaluación y moderación;
- decisiones legales y comunicaciones externas.

La persona de privacidad no necesita acceso rutinario a documentos de afiliación. La información de admisión debe mantenerse fuera del LMS y con permisos separados. La persona designada debe auditar el tratamiento y coordinar solicitudes, no acumular funciones de admisión, docencia y administración técnica.

## 4. Registro de finalidades y categorías propuesto

Los nombres siguientes son categorías de diseño; no configurarlas como definitivas hasta que el responsable legal apruebe finalidad y plazo.

| Categoría técnica | Datos posibles | Finalidad a validar | Acceso de referencia |
|---|---|---|---|
| Cuenta y autenticación | Usuario, correo, preferencias, eventos de sesión | Acceso, soporte y seguridad | Titular, administrador restringido, privacidad |
| Matrícula y participación | Cursos, matrículas, fechas, actividad y completitud | Operación académica | Estudiante propio, Secretaría, docente de su curso |
| Evaluación objetiva | Intentos, respuestas, marcas temporales y notas | Evaluación, revisión y apelación | Titular, docente/revisor asignado, Secretaría |
| Evaluación abierta | Writing, rúbricas, comentarios, notas y evaluador | Evidencia académica y moderación | Titular y revisor asignado |
| Audio/video | Entregas de voz/video y metadatos | Evaluación oral o tutoría informada | Titular y evaluadores asignados |
| Reproducción de medios | Posición, progreso, sesión y eventos | Recuperación de progreso y soporte | Estudiante propio; soporte restringido |
| Seguridad técnica | IP, fallos, acceso y alertas | Seguridad y respuesta a incidentes | Seguridad/privacidad con justificación |
| Soporte | Tickets y comunicaciones | Resolver solicitudes | Equipo de soporte asignado |
| Evidencia de admisión | No almacenar en Moodle durante el piloto | Verificación de elegibilidad separada | Oficial de admisión en sistema separado |

No crear una categoría Moodle llamada “masón”, “familiar”, “logia”, “grado” o “patrocinador”. Esas etiquetas pueden exponer datos sensibles. La admisión debe mantenerse fuera de perfiles y registros académicos ordinarios.

## 5. Retención por contexto, no por comodidad

Moodle permite establecer finalidades y períodos que pueden heredarse por categoría, curso, actividad o bloque. La herramienta no determina cuáles son los plazos legales adecuados para UDO.

El responsable debe aprobar:
1. Qué documentos forman parte del expediente académico y cuáles son temporales.
2. Cuánto tiempo se conservan intentos, calificaciones, rúbricas, actas y apelaciones.
3. Cuánto se conservan originales de Writing/Speaking, separados de la nota académica.
4. Cuándo se eliminan archivos de soporte, medios, logs y datos temporales.
5. Cuándo se eliminan cuentas inactivas y qué evidencia académica se conserva.
6. Qué datos deben bloquearse en vez de borrarse por obligación legal o defensa de reclamaciones.
7. Cómo vencen los datos en backups; borrarlos del sitio activo no los elimina instantáneamente de todas las copias.
8. Cómo se atiende supresión/revocatoria sin destruir datos de terceros ni registros que deban conservarse.

No asignar “indefinido” a todo el expediente ni “graduación + 12 meses” sin verificar compatibilidad normativa, finalidades y obligaciones académicas.

## 6. Control de plugins y Privacy API

La documentación Moodle 5.2 establece que plugins que guardan datos personales deben describir sus datos, detectar contextos, exportar datos del titular, eliminarlos cuando proceda y permitir expiración por contexto. Un plugin que almacena datos, IP, preferencias, archivos o envía datos a servicios externos no debe declararse como plugin que no guarda datos personales.

### Revisión necesaria para la instalación UDO

En el registro de privacidad real de Moodle se deben revisar:
- núcleo Moodle: usuarios, perfiles, registros y cursos;
- mod_assign: entregas, rúbricas, comentarios y calificaciones;
- mod_quiz y tipos de pregunta: intentos y respuestas;
- mod_customcert: emisiones, destinatarios y códigos mientras siga instalado, aunque la emisión esté bloqueada;
- cualquier plugin externo instalado que no aparezca en la carpeta plugins del repositorio;
- SCORM/H5P si se activan en la migración;
- cualquier plugin futuro de video, analítica, IA, soporte o almacenamiento.

Que un plugin no aparezca en el repositorio no demuestra que no esté instalado en la instancia. El inventario debe verificarse dentro de Moodle.

### Regla para mod_udo_video

Si se desarrolla un módulo de video propio:
- implementar classes/privacy/provider.php conforme a core_privacy;
- describir posición, tiempo, sesión, recurso, versión de archivo y eventos vinculados al usuario como datos personales;
- exportar esos datos en formato legible;
- eliminar solo los eventos/progreso del titular y contexto aprobados, sin afectar a otros usuarios;
- permitir expiración por contexto;
- automatizar pruebas de exportación y eliminación sin borrar datos ajenos;
- no almacenar voz, biometría ni IP adicional salvo necesidad y base jurídica aprobadas.

**No implementar el reproductor antes de definir retención y Privacy API.** Persistencia de progreso y privacidad deben diseñarse juntas.

## 7. Flujo de una solicitud en Moodle

1. La persona solicita acceso o eliminación por el canal aprobado.
2. Se verifica identidad y representación con medidas proporcionales.
3. Se registra un ID de caso opaco y el plazo legal en expediente restringido.
4. Privacy Officer crea/registra la solicitud de datos en Moodle sin copiar datos sensibles innecesarios al título.
5. Se aprueba la exportación o eliminación conforme a identidad, alcance, bases y retención.
6. Moodle genera exportación o programa borrado para componentes compatibles.
7. Una persona autorizada revisa que la exportación no contenga datos de terceros o que la eliminación no afecte a otros titulares.
8. Se responde por canal seguro dentro de los plazos colombianos.
9. Se conserva fecha, versión de política, resultado y comprobante.
10. Los datos de encargados y backups se procesan conforme a instrucciones contractuales y calendario aprobado.

Moodle puede facilitar las etapas técnicas; el responsable legal conserva la decisión sobre identidad, base, excepciones, plazos y respuesta final.

## 8. Pruebas de aceptación técnica

Ejecutar en una instancia de prueba limpia con cuentas ficticias y datos sintéticos. No usar producción como ambiente de ensayo.

| ID | Prueba | Condición de aprobado |
|---|---|---|
| MOODLE-PRIV-01 | Acceso al área de privacidad | Solo Privacy Officer y suplente gestionan; estudiantes no ven administración. |
| MOODLE-PRIV-02 | Registro de plugins | Se obtiene inventario de plugins y estado de proveedor de cada uno. |
| MOODLE-PRIV-03 | Exportación de un estudiante | Exporta usuario, matrículas, intentos, tareas, notas y archivos propios sin datos ajenos. |
| MOODLE-PRIV-04 | Eliminación de cuenta sintética | No borra datos de otros alumnos ni evidencia que deba conservarse. |
| MOODLE-PRIV-05 | Registro de retención | Finalidades, categorías y períodos coinciden con matriz aprobada. |
| MOODLE-PRIV-06 | Tarea programada de borrado | En staging elimina datos sintéticos vencidos; se verifica log y alcance. |
| MOODLE-PRIV-07 | Plugin sin API | Se bloquea su liberación hasta implementar proveedor o demostrar que no almacena datos. |
| MOODLE-PRIV-08 | mod_udo_video | Exportación/supresión afectan solo al titular, actividad y contexto aprobados. |
| MOODLE-PRIV-09 | Backups | La política explica la ventana de backups y evita contradicciones de purga. |
| MOODLE-PRIV-10 | Solicitud con datos sensibles | La evidencia de afiliación/parentesco no aparece en la exportación académica ni en vistas docentes. |

## 9. Estado actual y límites

No se ha verificado en la base de producción la configuración de Privacy Officer, Data Registry, Data Requests, Plugin Privacy Registry ni la tarea de eliminación de contextos vencidos. Tampoco se han ejecutado exportaciones o borrados de prueba en producción.

No activar la tarea automática, asignar un Privacy Officer en producción ni publicar formularios de derechos hasta aprobar política, designar responsables y superar pruebas aisladas de exportación/supresión.

## 10. Fuentes

- [Moodle 5.2 — Data privacy](https://docs.moodle.org/502/en/admin/tool/dataprivacy/datarequests): Privacy Officer, solicitudes, registro, finalidades/retención, tarea de borrado y registro de privacidad de plugins.
- [Moodle 5.2 — Privacy API](https://moodledev.io/docs/5.2/apis/subsystems/privacy): proveedores de metadatos, exportación, eliminación y expiración por contexto.
- [Moodle 5.2 — Privacy API FAQ](https://moodledev.io/docs/5.2/apis/subsystems/privacy/faq): datos procesados por subsistemas y cómo declararlos.
- Ley 1581 de 2012, artículos 14–16: plazos de consultas y reclamos; véase el procedimiento de derechos e incidentes de UDO.

**Estado:** herramienta técnica disponible para evaluación; configuración real y aceptación pendientes. No afirmar cumplimiento legal ni ejecutar purgas en producción.

### Hallazgo específico: Custom Certificate

Se inspeccionó el código del plugin Custom Certificate fijado en el Dockerfile. Su clase de privacidad incluye:
- proveedor de metadatos que describe la tabla customcert_issues y los campos usuario, actividad, código y fecha;
- detección de contextos con registros de emisión;
- exportación de las emisiones asociadas al titular;
- eliminación de registros por usuario, usuarios seleccionados y contexto;
- integración con el subsistema de archivos para los archivos relacionados.

Esto es evidencia positiva del soporte de privacidad en el código de esa versión, pero falta confirmar que la instancia productiva instaló y registra exactamente esa versión y que el Plugin privacy registry la presenta sin advertencias. Tampoco demuestra que se hayan eliminado o revocado emisiones históricas; eso requiere revisar los registros existentes y el alcance de los archivos PDF de la actividad.

Fuente de código fijado: [Custom Certificate — provider.php](https://github.com/mdjnelson/moodle-mod_customcert/blob/0bb261441e65cb020e2361aea234482f0850409e/classes/privacy/provider.php).
