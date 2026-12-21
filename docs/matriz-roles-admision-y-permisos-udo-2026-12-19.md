# Matriz de roles, admisión y permisos — Universidad del Oriente

**Fecha:** 19 de diciembre de 2026  
**Estado:** propuesta de diseño y pruebas; no equivale a aprobación institucional ni a configuración desplegada.  
**Ámbito:** Moodle 5.2.6 del campus UDO, nueve perfiles previstos y admisión privada.

## 1. Dictamen de situación

La configuración versionada del campus mantiene desactivados el autorregistro público y el acceso de invitado. Esto es coherente con un campus privado. En la auditoría estática del repositorio no se encontró un flujo automatizado de solicitud, verificación, aprobación/rechazo y matrícula, ni un mecanismo versionado que aprovisione la matriz completa de nueve roles UDO.

La falta de un constructor de roles en el repositorio no demuestra por sí sola qué roles existen hoy dentro de la base de datos de producción. La matriz real de la instancia requiere una inspección de solo lectura con la cuenta administradora. No se han creado ni modificado roles, cuentas, matrículas o permisos en producción como parte de esta revisión.

## 2. Principios obligatorios

1. **Mínimo privilegio:** cada usuario recibe únicamente las capacidades necesarias para su función y contexto.
2. **Separación de funciones:** quien crea contenidos no debe poder aprobar notas; quien revisa notas no debe poder cambiar el contenido evaluado; quien administra cuentas no debe poder autoasignarse privilegios de gobierno.
3. **Permisos por contexto:** Rectorado y Dirección Académica reciben acceso institucional delimitado; responsables de facultad, acceso solo a su categoría; docentes y revisores, acceso únicamente a los cursos encomendados.
4. **Sin privilegios implícitos:** cambiar la categoría de estudiante de “masón” a “familiar” no concede privilegios adicionales.
5. **Sin sistema de autorregistro:** la cuenta se activa después de aprobación humana, matrícula y entrega segura de credenciales iniciales.
6. **Trazabilidad:** toda aprobación, rechazo, matrícula, cambio de rol, asignación de evaluador y decisión académica debe dejar evidencia y autor identificable.
7. **No exposición de elegibilidad:** las categorías “masón” y “familiar” no deben convertirse en roles Moodle separados ni en atributos visibles para docentes, estudiantes o listas del curso.
8. **Datos mínimos:** no incluir pruebas de afiliación, parentesco ni documentos personales en nombres de usuario, grupos visibles, foros o materiales del curso. Mantener evidencia de elegibilidad separada y bajo acceso restringido.
9. **No divulgar motivos sensibles:** los mensajes de rechazo deben comunicar la decisión y el canal de reclamación sin exponer a otros usuarios ni revelar información innecesaria.

## 3. Matriz de los nueve roles previstos

Los nombres en español son las denominaciones institucionales propuestas. La lista contiene ocho roles institucionales que podrían configurarse como roles Moodle y el perfil de administrador del sitio, que corresponde al rol privilegiado especial de Moodle. Este último no debe crearse como un rol personalizado `udo_superadmin` ni asignarse en el contexto de un curso: se administra mediante la pantalla especial «Administradores del sitio». Los nombres cortos de los ocho roles personalizados son identificadores sugeridos y pueden ajustarse antes de crearlos.

| Rol UDO | Nombre corto sugerido | Contexto Moodle | Funciones permitidas | Prohibiciones principales |
|---|---|---|---|---|
| Superadministrador | Rol especial nativo «Administrador del sitio» (no crear `udo_superadmin`) | Administración global, mediante la lista especial de administradores del sitio | Configuración completa, plugins, seguridad, integraciones, respaldos, restauración, roles y recuperación de incidentes. | No usar la cuenta para estudiar, impartir docencia ni calificar actividades ordinarias. No compartir credenciales; protegerla con MFA y acceso de emergencia controlado. |
| Administrador | `udo_admin` | Sistema, con capacidades seleccionadas | Alta/baja operativa de usuarios, activación de cuentas aprobadas, matrículas autorizadas, soporte y mantenimiento de registros operativos. | No asignar el rol especial de administrador del sitio ni elevar privilegios globales; no alterar notas, criterios curriculares o decisiones académicas; no emitir credenciales. |
| Rectorado | `udo_rectorado` | Sistema o categoría institucional, solo lectura | Consultar tableros institucionales, informes agregados, actividad y cumplimiento de hitos; acceder a expedientes individuales solo con finalidad y autorización documentadas. | No editar cursos, cambiar notas, administrar usuarios, exportar indiscriminadamente datos personales ni asignar roles. |
| Director académico | `udo_diracademico` | Categoría académica raíz o categorías autorizadas | Supervisar programas, estructura curricular, calendarios, matrícula académica, asignación de docentes/revisores y progreso académico; coordinar revisión y apelaciones. | No administrar infraestructura, contraseñas, plugins, variables o bases de datos; no autoemitir credenciales ni aprobar su propia evaluación. |
| Responsable de facultad | `udo_facultad` | Categoría de su facultad | Consultar cursos, actividad y progreso de su facultad; coordinar responsables de contenido y evaluadores; proponer correcciones y reportar incidencias. | No acceder a otras facultades; no administrar el sistema; no modificar notas ni políticas institucionales. |
| Responsable de contenido | `udo_contenido` | Curso o categoría explícitamente asignada | Crear y editar páginas, recursos, actividades, cuestionarios y versiones del contenido; organizar secciones y materiales. | No calificar, cambiar notas, ver claves de evaluación restringidas si no corresponde, matricular usuarios, cambiar roles ni aprobar la liberación institucional. |
| Revisor académico | `udo_revisor` | Curso o actividad asignada | Revisar Writing/Speaking y otras tareas abiertas; aplicar rúbricas; emitir retroalimentación; documentar moderación, incidencias y revisión de apelaciones asignadas. | No editar consignas, rúbricas ni bancos; no modificar criterios de aprobación; no calificar su propio trabajo ni alterar matrículas. |
| Estudiante masón | `student` (rol compartido) | Curso | Consultar contenidos autorizados, completar actividades, entregar trabajos, consultar sus propios intentos, notas, feedback y progreso. | No ver datos, entregas, intentos o calificaciones de otros; no acceder a claves docentes, administración o actividades ocultas. No asignar un rol que revele su condición. |
| Estudiante familiar | `student` (el mismo rol) | Curso | Las mismas capacidades académicas del estudiante masón. | Las mismas prohibiciones. No crear un rol, grupo, cohorte o etiqueta visible que revele la relación familiar o el vínculo con un miembro. |

### Regla para los dos perfiles estudiantiles

“Estudiante masón” y “Estudiante familiar” son dos categorías institucionales de elegibilidad, pero **no deben convertirse en dos roles técnicos distintos de Moodle**. Ambos reciben el rol nativo `student` (o un único rol común si una personalización estrictamente necesaria lo justifica), con las mismas capacidades. No crear roles separados, cohortes, grupos, campos de perfil, nombres de usuario ni etiquetas de curso que permitan inferir afiliación masónica o parentesco. La clasificación de admisión debe mantenerse fuera del LMS, con acceso separado y restringido; cuando se requieran reportes de gestión, utilizar agregados que no identifiquen la categoría individual. Si la institución necesita rutas diferentes, basarlas en la matrícula académica, no en el tipo de elegibilidad.

## 4. Recomendación de implementación Moodle

No crear roles a partir de una lista improvisada de capacidades. Primero mapear capacidades nativas por tarea y contexto, generar un preset de rol versionado y probarlo con cuentas ficticias.

| Rol UDO | Arquetipo inicial a estudiar | Personalización necesaria |
|---|---|---|
| Superadministrador | Administrador del sitio nativo (rol especial, no arquetipo ni rol personalizado) | No crear `udo_superadmin` en «Definir roles». Gestionar la pertenencia solo en la pantalla especial de administradores del sitio, con pocas cuentas privilegiadas y controles reforzados. |
| Administrador | Manager | Restringir creación/gestión de roles y capacidades académicas sensibles; mantener permisos de soporte operativo. |
| Rectorado | Sin arquetipo / rol de informes | Solo lectura; no permitir edición, matrícula, asignación de roles ni acceso masivo a datos de identificación. |
| Director académico | Manager, limitado por categorías | Permisos académicos y de gestión en categorías autorizadas; no permisos del sistema para seguridad, plugins o infraestructura. |
| Responsable de facultad | Manager, limitado a su categoría | Gestionar únicamente los cursos/categorías de su facultad; bloquear otras facultades. |
| Responsable de contenido | Editing teacher como punto de partida | Retirar permisos de calificación, edición de notas, matrícula, administración de usuarios, asignación de roles y publicación final. |
| Revisor académico | Non-editing teacher como punto de partida | Permitir calificación de las actividades asignadas; bloquear edición de curso, cuestionarios, preguntas, rúbricas y matrículas. |
| Estudiantes de ambas categorías | Student nativo compartido | Un único rol para ambos; no utilizar cohortes, grupos o campos visibles para exponer la categoría de elegibilidad. |

**Advertencia técnica:** un arquetipo es una plantilla que puede influir en los permisos predeterminados que Moodle añade durante actualizaciones. El resultado debe probarse con la versión exacta del sitio y después de cada actualización. Un rol sin arquetipo no recibe automáticamente nuevas capacidades, lo que también exige mantenerlo y auditarlo explícitamente.

La asignación de roles y la matriz de quién puede asignar, anular o cambiar a otros roles deben limitarse por separado. Ningún rol académico debe poder asignar `udo_admin` ni roles de gobierno. La administración del sitio no debe delegarse mediante un rol Manager ordinario: la asignación de administradores del sitio se gestiona por la pantalla especial y debe limitarse a una o dos cuentas privilegiadas, con MFA y registro de intervenciones.

## 5. Separación entre edición de contenido y evaluación

Para reducir conflictos de interés:

- El Responsable de contenido prepara y mantiene los materiales, pero no concede notas.
- El Revisor académico califica actividades ya publicadas, pero no modifica la actividad, su rúbrica ni la clave de respuestas.
- El Director académico puede aprobar la versión de contenido y la asignación de evaluadores, pero la revisión de una entrega particular debe quedar a cargo de una persona distinta cuando haya conflicto.
- La nota registrada, rúbrica aplicada, retroalimentación, identidad del revisor y fecha deben quedar asociadas a la entrega.
- Toda modificación excepcional de una nota debe exigir motivo, actor autorizado, valor previo, valor nuevo y una segunda revisión cuando el reglamento lo exija.

El rol “Rectorado” no debe utilizarse como cuenta técnica de administración ni como sustituto de un revisor académico.

## 6. Flujo de admisión propuesto

| Etapa | Responsable | Acción / evidencia | Estado |
|---|---|---|---|
| 1. Solicitud privada | Solicitante / admisiones | Recibir datos mínimos de contacto e identidad por canal institucional autorizado. | Pendiente |
| 2. Validación de identidad | Admisiones autorizado | Verificar que la persona corresponde a la solicitud; evitar duplicados. | Pendiente |
| 3. Elegibilidad | Revisor de admisión autorizado | Confirmar afiliación o relación familiar mediante la evidencia estrictamente necesaria. | Pendiente |
| 4. Revisión de casos especiales | Responsable designado | Resolver documentación faltante, mayoría de edad/tutela cuando aplique y solicitudes de corrección. | Pendiente |
| 5. Decisión | Autoridad de admisión | Aprobar o rechazar con motivo codificado y fecha; mantener registro de quién decidió. | Pendiente |
| 6. Creación de cuenta | Administrador | Crear usuario solo tras aprobación; asignar el rol nativo `student` compartido para ambas categorías. | Pendiente |
| 7. Matrícula | Administrador / Secretaría Académica | Matricular en los cursos permitidos según programa, cohorte y prerrequisitos aprobados. | Pendiente |
| 8. Activación | Administrador | Entregar credenciales iniciales por canal seguro y exigir cambio de contraseña al entrar. | Pendiente |
| 9. Seguimiento | Secretaría / soporte | Registrar fecha de activación, incidencias y cambios de condición. | Pendiente |

Los formularios de solicitud y la retención de pruebas deben permanecer en fase de diseño hasta aprobar política de privacidad, base jurídica, aviso de tratamiento, plazos de retención, canal de reclamación y responsable de datos. No almacenar documentos probatorios en la descripción del curso ni en archivos visibles para otros participantes.

### Estados recomendados para admisión

`RECIBIDA` → `EN_REVISION` → `PENDIENTE_DOCUMENTO` → `APROBADA` / `RECHAZADA` → `CUENTA_CREADA` → `MATRICULADA` → `ACTIVA` / `SUSPENDIDA` / `RETIRADA`.

Una solicitud rechazada no debe generar matrícula. Si se conserva evidencia de una solicitud rechazada, debe existir un plazo y una finalidad de retención aprobados.

## 7. Recuperación de contraseña y activación sin gasto

El enlace de “¿Olvidó su contraseña?” solo es funcional si Moodle puede enviar el correo de recuperación. La documentación del repositorio indica que Trial/Hobby no dispone de salida SMTP en Railway y que Moodle requiere un servidor de correo para enviar mensajes del sistema. Como no se autoriza gasto:

- No contratar un proveedor de correo ni activar una función de pago.
- No mostrar el restablecimiento por correo como disponible hasta ejecutar una prueba real de entrega.
- Mantener un procedimiento manual controlado: verificar identidad por el canal institucional aprobado, emitir una contraseña temporal o enlace seguro cuando esté soportado, forzar el cambio al entrar y registrar la intervención.
- Nunca pedir la contraseña actual al usuario ni enviar contraseñas reutilizables por un mensaje de texto sin protección.
- Probar que el usuario pueda recuperar el acceso sin que el administrador conozca su nueva contraseña.

La opción de recuperación por correo debe probarse con un buzón real de prueba; la existencia del enlace en la pantalla de login no demuestra entrega SMTP.

## 8. Pruebas de aceptación de permisos

Todas están **pendientes de ejecutar** con usuarios ficticios. “Cambiar rol” en la vista del administrador no reemplaza una prueba con una cuenta separada.

| ID | Prueba negativa | Resultado esperado |
|---|---|---|
| ROLE-01 | Responsable de facultad intenta abrir un curso de otra facultad | Acceso denegado. |
| ROLE-02 | Responsable de contenido intenta calificar una tarea | No puede asignar ni modificar notas. |
| ROLE-03 | Revisor intenta editar la consigna, rúbrica o clave de un cuestionario | Acceso denegado. |
| ROLE-04 | Revisor intenta calificar un curso no asignado | Acceso denegado. |
| ROLE-05 | Rectorado intenta modificar contenido, matrícula o nota | Acceso denegado. |
| ROLE-06 | Director académico intenta acceder a variables, plugins o configuración de infraestructura | Acceso denegado. |
| ROLE-07 | Usuario con `udo_admin` intenta incorporarse a sí mismo o a otra persona a la lista especial de Administradores del sitio | Acceso denegado; solo una cuenta que ya sea administrador del sitio puede gestionar esa lista por la pantalla especial. |
| ROLE-08 | Estudiante familiar busca participantes, perfiles o notas de terceros | Solo ve información propia y pública del curso. |
| ROLE-09 | Estudiante intenta abrir una actividad oculta o la aprobación académica interna por URL directa | Acceso denegado. |
| ROLE-10 | Estudiante intenta acceder a clave docente, rúbrica restringida o informe de otro alumno | Acceso denegado. |
| ROLE-11 | Usuario no matriculado intenta acceder a curso privado | Acceso denegado. |
| ADM-01 | Solicitud no aprobada intenta obtener una cuenta | No se crea cuenta ni matrícula. |
| ADM-02 | Dos solicitudes tienen la misma identidad | Se detecta duplicado; no se crean cuentas paralelas sin revisión. |
| ADM-03 | Solicitud familiar intenta ver el expediente de la persona vinculada | Acceso denegado. |
| ADM-04 | Rechazo de admisión | La persona recibe un aviso privado y no se revelan datos de terceros. |
| ADM-05 | Cuenta recién creada inicia sesión por primera vez | Se exige cambio de contraseña; no queda activa con una clave temporal compartida. |
| ADM-06 | Usuario solicita recuperar contraseña por correo | El flujo solo se considera funcional si el correo de prueba llega y el enlace se utiliza correctamente. |
| ADM-07 | Administrador modifica un rol o matrícula | Quedan actor, fecha, cambio y motivo registrados. |

## 9. Evidencias para cerrar el trabajo

- Exportación de roles Moodle y capacidades, con versión y fecha.
- Matriz de asignación, anulación y cambio de roles.
- Cuentas de prueba ficticias separadas por cada rol.
- Capturas y registro de cada caso ROLE-01–ROLE-11 y ADM-01–ADM-07.
- Procedimiento de admisión aprobado, responsables designados y plantillas de decisión.
- Política de datos y conservación aprobada por la entidad responsable.
- Prueba de activación y recuperación de cuenta.
- Informe de revisión independiente de permisos y accesos indebidos.

## 10. Referencias técnicas oficiales

- [Moodle 5.2 — Creating custom roles](https://docs.moodle.org/502/en/Creating_custom_roles): alta de roles, contextos, arquetipos y consideraciones de actualización.
- [Moodle 5.2 — Managing roles](https://docs.moodle.org/502/en/Managing_roles): capacidades y matrices separadas de asignación, anulaciones y cambios de rol.
- [Moodle 5.2 — Enrollment FAQ](https://docs.moodle.org/502/en/Enrollment_FAQ): asignación de rol estudiante en el contexto de curso y errores por rol global.
- [Moodle 5.2 — Mail configuration](https://docs.moodle.org/502/en/Mail_configuration): requisitos del servidor de correo saliente.
- [Moodle Developer — Local plugins](https://moodledev.io/docs/5.2/apis/plugintypes/local): cuándo utilizar un plugin local y sus diferencias.
- [Moodle Developer — AJAX](https://moodledev.io/docs/5.2/guides/javascript/ajax): patrón recomendado para funciones AJAX seguras mediante servicios Moodle.

Los permisos de Moodle dependen del contexto y de la agregación de capacidades. Esta matriz es un diseño inicial, no una configuración técnica autorizada ni un concepto jurídico de admisión.

## 11. Alineación con la evaluación de privacidad — 19 de diciembre de 2026

La revisión de privacidad posterior identificó que la condición de miembro de una organización masónica o la admisión basada en esa condición puede revelar convicciones filosóficas o pertenencia a una organización social. Por ello se corrige el diseño original de dos roles estudiantiles.

- “Estudiante masón” y “Estudiante familiar” siguen siendo categorías de elegibilidad/admisión en el modelo institucional, no roles de autorización en Moodle.
- Ambos reciben el mismo rol técnico `student`; no aprovisionar roles técnicos separados para distinguir afiliación o parentesco.
- No usar cohortes, grupos, campos de perfil, nombre de usuario, insignias, certificados, etiquetas visibles o informes nominales que permitan deducir la categoría.
- La verificación de admisión permanece fuera del LMS y bajo el acceso limitado del oficial de admisiones; el docente solo necesita conocer la matrícula autorizada y la información académica estrictamente necesaria.
- La separación se aplica también a familiares: Moodle no debe mostrar al familiar el expediente de la persona vinculada ni permitir inferir quién lo patrocinó.

Esta alineación modifica la recomendación técnica de la versión inicial, pero no cambia las capacidades académicas de los estudiantes. El detalle legal y contractual de la categoría sensible está en `docs/evaluacion-impacto-privacidad-y-controles-udo-2026-12-19.md` de la propuesta de privacidad.
