# Especificación preliminar de credenciales — UDO

**Versión:** 0.1 · **Estado:** diseño conceptual bloqueado.  
**No se debe instalar ni activar un emisor de certificados en producción con esta especificación.**

## Estado técnico y regla de bloqueo — 19 de diciembre de 2026

La auditoría del código de producción confirmó que el módulo Moodle `mod_customcert` está incluido en la imagen y que la rama principal actualmente configura actividades de certificado con `issueautomatically = 1`, `verifyany = 1` y verificación global pública habilitada. Esto contradice esta especificación y constituye un bloqueo de liberación, aunque exista una aprobación académica manual como requisito técnico.

**Regla operativa obligatoria mientras no exista autorización escrita:**
- No crear actividades de credenciales nuevas.
- Mantener las actividades heredadas ocultas para estudiantes.
- Mantener una única actividad interna de cierre académico, oculta para estudiantes, con su criterio de finalización y nota reservados para revisión humana autorizada; no debe prometer ni emitir certificados.
- Mantener `issueautomatically = 0`, `verifyany = 0` y `verifyallcertificates = 0`.
- Mantener desactivadas las notificaciones de emisión.
- Informar expresamente que la finalización Moodle solo registra progreso técnico/formativo y no genera certificado ni constancia.

La corrección técnica se preparó en la rama aislada `safety/disable-certificate-issuance-2026-12-19`. A la fecha de esta anotación, **esa corrección todavía no está desplegada en producción**; hasta su revisión, aprobación y despliegue controlado, no se debe afirmar que el emisor productivo ya está desactivado.

El módulo está instalado en la imagen técnica actual. Esta corrección lo mantiene inactivo y no visible; no intenta desinstalarlo ni eliminar registros históricos de la base de datos. La desinstalación requerirá una prueba separada de compatibilidad y restauración antes de realizarse.


## 1. Propósito

Describir controles mínimos para una credencial verificable cuando exista autorización legal, registro del programa, evaluación aprobada y política académica vigente. La especificación no habilita a UDO a emitir certificados actualmente.

## 2. Tipo de documento según ruta

- Para formación académica ETDH debidamente autorizada y registrada, se debe usar la denominación del certificado que corresponda al acto de registro y a la norma vigente (por ejemplo, Certificado de Conocimientos Académicos). El formato debe coincidir con la denominación del programa autorizado.
- Si la ruta es IES, el tipo de documento dependerá de la naturaleza del programa y de los actos de autorización que correspondan.
- No llamar a la credencial título universitario, licencia profesional, certificado IELTS/TOEFL/Cambridge ni certificación internacional si no lo es.
- No poner el nivel A1–C2 en el certificado si ese nivel no fue evaluado de forma válida y explícita.

## 3. Condiciones de elegibilidad

La plataforma solo debería permitir crear una propuesta de credencial cuando se verifiquen todos los siguientes puntos:

1. Identidad del estudiante verificada para la evaluación final.
2. Matrícula válida en el programa registrado.
3. Requisitos de asistencia, participación y horas demostrados según el plan aprobado.
4. Todas las unidades obligatorias y actividades aprobadas.
5. Cuatro habilidades evaluadas con evidencia auténtica.
6. Writing/Speaking calificados por personas autorizadas y moderados conforme a la política.
7. Prueba final de nivel superada, incluido cada umbral por habilidad que haya aprobado la institución.
8. Apelaciones o reclamaciones cerradas o resueltas según el reglamento.
9. Revisión de expediente por una segunda persona autorizada.
10. Autorización final del firmante competente.
11. Programa y registro vigentes para la cohorte y fechas pertinentes.

La finalización técnica de Moodle no puede cumplir por sí sola estas condiciones.

## 4. Datos mínimos de la credencial

- Identificador único, no reutilizable.
- Nombre legal del titular autorizado.
- Nombre del estudiante conforme al sistema de identidad.
- Denominación exacta del programa y código.
- Nivel realmente alcanzado, con referencia MCER cuando proceda y su alcance.
- Intensidad horaria registrada y horas efectivamente acreditadas según expediente.
- Modalidad y sede autorizadas.
- Fecha de inicio y terminación.
- Resultado académico, si la política permite reportarlo.
- Número y fecha del acto de registro del programa y autoridad competente, cuando aplique.
- Nombre, cargo y firma del funcionario autorizado.
- QR o URL de verificación pública.
- Versión del formato y hash/registro de emisión.

No recopilar ni imprimir datos sensibles, domicilio, teléfono, documento completo u otros datos que no sean necesarios.

## 5. Servicio público de verificación

La página de verificación debe permitir consultar únicamente datos mínimos:
- válido / revocado / sustituido;
- identificador;
- nombre del titular o parte enmascarada según política;
- programa, nivel, fechas y autoridad emisora;
- fecha de emisión y última actualización.

No debe revelar notas, tareas, documentos personales ni grabaciones del estudiante.

## 6. Revocación y corrección

Debe existir procedimiento para:
- suspender una credencial ante sospecha fundada;
- revocar cuando haya fraude, error material o decisión competente;
- reemplazar una credencial corregida manteniendo la trazabilidad;
- registrar el motivo, fecha, autor y aprobador;
- conservar una bitácora inalterable y limitar quién puede cambiar el estado.

## 7. Controles técnicos y de seguridad

- Permisos separados para solicitar, revisar, aprobar, firmar y revocar.
- Doble aprobación en la emisión.
- Identificador criptográficamente impredecible o secuencia con control contra enumeración.
- Firma digital o mecanismo de autenticidad definido por la institución y revisado jurídicamente.
- Log de auditoría, backups y prueba de restauración.
- Endpoint público con tasa limitada y sin datos sensibles.
- Pruebas para QR falsos, certificados duplicados, documentos revocados y manipulación de PDF.
- Conservación y retención alineadas con la política institucional de datos.

## 8. Bloqueo de liberación

No instalar un plugin de certificados ni publicar un botón de «Descargar certificado» hasta que:
- la ruta institucional y tipo de certificado estén validados;
- el acto de licencia/registro esté vigente;
- el formato coincida con la denominación aprobada;
- el modelo de evaluación de cuatro destrezas se haya validado;
- el personal y autoridades firmantes estén designados;
- el registro de evidencia, verificación y revocación haya superado pruebas;
- exista autorización escrita de liberación.

Mientras tanto, Moodle puede mantener un registro interno de finalización del piloto A1, descrito de forma explícita como progreso formativo sin reconocimiento oficial.

## 9. Registros de emisión anteriores — control separado

Desactivar la emisión automática o la verificación pública no elimina las filas históricas de emisión almacenadas por Moodle Custom Certificate, ni elimina por sí solo los PDF que se hayan conservado o descargado. La versión del plugin incluida en la imagen implementa dos controles distintos:

- La verificación general del sitio (`verifyallcertificates`) permite a una persona verificar cualquier código sin acceder a una actividad concreta.
- La verificación de una actividad (`verifyany`) permite verificar por enlace de QR/código sin iniciar sesión. Cuando está desactivada, Moodle exige inicio de sesión y la capacidad de verificación correspondiente para esa actividad.

En la propuesta de cierre preventivo ambas opciones quedan deshabilitadas. Esto restringe el acceso público, pero **no revoca ni elimina automáticamente los registros existentes**.

Antes de aprobar la liberación:
1. Realizar un inventario de solo lectura de **todas** las actividades `mod_customcert` dentro del ámbito UDO, no únicamente de las seis actividades A1–C2 conocidas. Cotejar curso, identificador de actividad y flags de emisión/verificación/correo; no extraer nombres de estudiantes, códigos ni documentos.
2. Comparar el inventario con las seis actividades esperadas. Toda actividad desconocida, creada manualmente o fuera de A1–C2 debe quedar identificada y con su alcance/responsable aclarado antes de liberar; no ocultarla ni modificarla automáticamente sin confirmar que pertenece al campus UDO.
3. Realizar una consulta de solo lectura para contar los registros existentes en la tabla de emisiones de Custom Certificate, sin exportar nombres, documentos, códigos ni PDFs.
4. Si el conteo es mayor que cero, identificar con el responsable legal y académico qué estado corresponde a esos documentos; no borrarlos ni marcarlos como inválidos automáticamente.
5. Verificar las opciones global e individuales y probar en ventana anónima que no sea posible verificar ningún código por la ruta general ni por un QR individual.
6. Probar con una cuenta autenticada sin la capacidad correspondiente y con una cuenta autorizada; conservar evidencia de ambas decisiones de acceso.
7. Inventariar si se conservaron PDFs localmente o si el estudiante pudo descargarlos previamente; desactivar una ruta web no permite retirar copias ya descargadas.
8. No declarar que “no se emitieron certificados” hasta haber verificado el inventario completo, el conteo y la evidencia histórica.

En la revisión actual no se ha podido ejecutar una consulta SQL de solo lectura a la base productiva para confirmar el número de emisiones anteriores. Por tanto, el conteo permanece **no verificado**. No se modificó ninguna fila ni se eliminó archivo alguno.

### Confirmación de rutas del Custom Certificate fijado

Se revisó el código del plugin exacto que fija el Dockerfile (`mdjnelson/moodle-mod_customcert@0bb261441e65cb020e2361aea234482f0850409e`):

- En la ruta de verificación por actividad, cuando `verifyany=0`, el controlador exige inicio de sesión y la capacidad `mod/customcert:verifycertificate`.
- En la ruta general del sitio, cuando `verifyallcertificates=0`, una persona sin la capacidad de verificación global recibe el mensaje de que no puede verificar todas las credenciales.
- El generador QR añade el contexto de la actividad cuando la verificación global o individual está desactivada, por lo que la ruta vuelve a exigir autenticación y permiso.
- La tarea programada de emisión/correo utiliza una selección de actividades y estados de configuración; las actividades UDO ocultas y con emisión y notificaciones apagadas no deben permanecer como candidatas de emisión.

El plugin contiene la tabla `customcert_issues` con el código, usuario, certificado, marcas de correo y fecha de emisión. Su proveedor Moodle Privacy API describe, exporta y permite eliminar datos por usuario/contexto. Esto facilita atender solicitudes de datos, pero no decide la validez jurídica o académica de un documento ya emitido.

**Estado pendiente:** no se ha contado la tabla productiva ni revisado si existen PDFs guardados o descargados. La propuesta no elimina ni revoca registros históricos. El conteo de solo lectura y la revisión de copias/documentos deben realizarse antes de declarar que no existen credenciales previas.


## Guardas de tipo de actividad — 21 de diciembre de 2026

La revisión estática añadió comprobaciones del tipo real de módulo Moodle antes de operar sobre identificadores internos:

- El bloqueo preventivo solo oculta y modifica una instancia cuyo módulo corresponde realmente a `customcert`; un `idnumber` coincidente en otro tipo de actividad se registra y se omite.
- Los prerrequisitos `Q-*` deben corresponder a cuestionarios (`quiz`) y los de escritura/finales deben corresponder a tareas (`assign`). Si el tipo no coincide, el constructor se detiene en vez de aceptar evidencia de otro módulo.
- La actividad de aprobación académica debe ser una tarea (`assign`).
- La página guía solo se modifica si el módulo identificado es realmente `page`.
- La ruta futura de creación/emisión también detiene el proceso si un identificador de certificado ya pertenece a otro tipo de módulo.

Estas guardas evitan que una colisión o reutilización accidental de `idnumber` haga que el constructor oculte o edite una actividad ajena. No sustituyen el inventario completo de instancias `mod_customcert`, las pruebas con una base Moodle limpia, ni la verificación de permisos y flujos reales. El lint PHP integral y la prueba de integración siguen pendientes; no se ha ejecutado este código en producción.


El mensaje de arranque también distingue el alcance: se bloquean las actividades conocidas A1–C2 y la ruta global de verificación general; otras instancias Custom Certificate no se presentan como bloqueadas hasta que el inventario de solo lectura las identifique y se decida su tratamiento. Una actividad individual desconocida con `verifyany=1` puede requerir una acción separada; esta limitación impide declarar el bloqueo global completo antes de ese inventario.
