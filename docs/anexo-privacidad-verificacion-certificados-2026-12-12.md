# Revisión de privacidad del verificador público de certificados

**Corte:** 12 de diciembre de 2026  
**Alcance:** lectura estática del constructor de certificados UDO, Dockerfile y versión exacta del plugin Custom Certificate fijado en la imagen. No se ha accedido al verificador público en producción con un certificado real ni se han cambiado sus ajustes.

## 1. Dictamen

**Bloqueo de privacidad previo a la liberación pública de certificados/QR.**

El constructor UDO fija explícitamente `verifyany = 1` al crear y actualizar la actividad Custom Certificate, habilitando la verificación por cualquier persona que tenga el enlace o QR, incluso sin iniciar sesión. No se ha probado qué muestra la instancia real con una visita anónima, pero el código fuente de la versión exacta del plugin instalada muestra que su resultado estándar expone:

- nombre completo de la persona titular del certificado;
- enlace a su perfil Moodle;
- nombre completo del curso;
- enlace al curso;
- denominación de la actividad/certificado;
- fecha de expedición;
- fecha de vencimiento, cuando el elemento de expiración está instalado/configurado.

La consulta pública usa el código único del certificado y no selecciona nota, puntaje, respuestas, entregas, correo electrónico ni intentos. Sin embargo, nombre completo + curso + fecha + URL a perfil/curso siguen siendo datos personales y revelan una relación educativa. El hecho de que no se muestre la nota no elimina el riesgo.

## 2. Evidencia exacta en el repositorio

El Dockerfile fija el plugin `mdjnelson/moodle-mod_customcert` en el commit:

`0bb261441e65cb020e2361aea234482f0850409e`

El `version.php` de ese commit identifica release **5.2.14** y requiere Moodle **5.2**. La revisión de privacidad usa ese commit fijado, no una versión flotante de la rama `main`.

En `udo-english-certificates.php`:
- `issueautomatically = 1`: la emisión está automatizada cuando se satisfacen los requisitos del curso y la aprobación académica manual;
- `verifyany = 1`: el enlace de verificación es público para cada certificado;
- se crea un elemento de código único y un elemento QR;
- el texto de la actividad anuncia que el PDF incluye nombre, nivel, fecha, código y QR;
- email de estudiantes/docentes está deshabilitado.

En el plugin fijado:
- `verify_certificate.php` no exige login cuando la verificación está permitida para invitados;
- con el código, consulta `customcert_issues`, `user`, `course` y `customcert`;
- `verify_certificate_result.php` prepara el nombre completo y las URL del perfil/curso, los nombres de curso y certificado, la fecha de emisión y expiración opcional;
- la plantilla `verify_certificate_result.mustache` muestra esos campos como resultado de validación;
- el generador de códigos tiene dos métodos configurables: `random_string(10)` (10 caracteres alfanuméricos) o 12 dígitos generados mediante `random_int`. El valor efectivo de `codegenerationmethod` en la instancia de producción no quedó confirmado en esta revisión;
- el manejador de verificación ejecuta una búsqueda por coincidencia exacta del código. No se observó en ese manejador un control de reintentos por IP o bloqueo progresivo; no se ha verificado si existe limitación equivalente en proxy, WAF o infraestructura externa;
- el configurador UDO `udo-configure.php` fuerza `customcert/verifyallcertificates=1` si no está en 1 y registra que la verificación pública por código está habilitada. Como cada certificado también se configura con `verifyany=1`, el generador de QR omite `contextid` y apunta al contexto del sitio. El verificador ejecuta entonces una búsqueda por código en todo el sitio, filtrando los certificados con `verifyany=1`. Esto no publica una lista de certificados, pero el alcance del endpoint sí es global.

## 3. Controles que faltan antes de liberar

| Control | Evidencia requerida | Estado |
|---|---|---|
| Visita anónima de prueba | Navegador sin sesión y certificado ficticio, registro de cada dato visible | Not run |
| Verificación positiva | Código válido corresponde al certificado de prueba correcto | Not run |
| Verificación negativa | Código inexistente/revocado responde sin datos ni filtración de registros | Not run |
| Exposición mínima | Decisión institucional sobre mostrar nombre completo, curso, fecha, perfil y enlace del curso | No aprobada |
| Acceso al perfil | El enlace no debe permitir ver datos privados sin autenticación/permiso | Not run |
| Alcance global / abuso | El configurador fuerza `customcert/verifyallcertificates=1`, por lo que el QR usa verificación a nivel del sitio; comprobar runtime y que no se expongan listados. Confirmar además `codegenerationmethod`, entropía, rate limiting por IP, intentos y registros | Configurado globalmente; E2E Not run |
| Indexación/caché | Confirmar que los resultados no se indexan ni se guardan en cachés públicas inadecuadas | Not run |
| Aviso y base jurídica | Aviso de privacidad y base/autorización aplicable para divulgación pública de la constancia | No aportada |
| Revocación/corrección | Procedimiento para revocar código erróneo, rectificar nombre/fecha y conservar trazabilidad | No aprobado |
| Retención | Política de conservación de expedientes, logs, códigos y certificados | No aprobada |

## 4. Diseño recomendado para decisión, no implementado

Antes de permitir certificados reales, la autoridad institucional y el responsable de datos deben elegir una política explícita:

1. **Verificación pública mínima:** devolver únicamente “válido/no válido”, denominación general de la credencial, emisor, fecha y estado; evitar nombre completo y enlaces de perfil/curso salvo justificación y autorización aplicable.
2. **Verificación con atributos:** mostrar solo atributos expresamente aprobados (por ejemplo, nombre abreviado o identificador de certificado), con aviso claro de privacidad y mecanismo de revocación.
3. **Verificación autenticada:** exigir inicio de sesión o un flujo seguro para consultar datos identificables, cuando la verificación pública no sea necesaria.

Cualquiera que sea la ruta, el código debe ser impredecible, no debe permitir enumeración de certificados, la consulta debe registrar eventos de abuso sin capturar datos excesivos y la interfaz no debe mostrar notas, resultados de exámenes ni datos de terceros.

**No se recomienda liberar códigos/QR de estudiantes reales con la configuración pública a nivel de sitio hasta cerrar esta decisión.** La revisión actual no modifica `verifyany`, no cambia la generación de certificados ni abre/cierra la verificación en producción. Es una condición documental y de aceptación, no una autorización de cambio técnico.

## 5. Prueba E2E necesaria

El caso E2E-13 del protocolo común A1–C2 debe ejecutarse con un certificado de estudiante ficticio:
- sin iniciar sesión, abrir la ruta de verificación;
- validar un código válido, código inválido y un código revocado;
- capturar exactamente los campos y enlaces visibles;
- probar que la URL de perfil y curso no evita permisos de Moodle;
- repetir con el QR;
- revisar indexación HTTP, caché, límite de solicitudes y registros;
- confirmar que el resultado coincide con la política institucional aprobada y el aviso entregado al estudiante.

**Estado actual:** E2E-13 permanece **Not run**. No hay evidencia de certificados reales emitidos en el despliegue revisado. Hasta que el conjunto E2E y el gobierno de datos estén aprobados, mantener la oferta como piloto interno y no expedir credenciales a estudiantes reales.


## 6. Referencia normativa colombiana para la revisión de datos

La Ley 1581 de 2012 define dato personal como información vinculada o asociable a una persona natural identificada o identificable; establece los principios de finalidad, libertad, transparencia y acceso/circulación restringida. Su artículo 4 exige una finalidad legítima informada al titular y establece que los datos personales no públicos no deben estar disponibles en internet u otros medios de divulgación masiva, salvo que exista acceso técnicamente controlable para limitarlo a los titulares o terceros autorizados conforme a la ley. El artículo 9 regula la autorización previa e informada, sin perjuicio de las excepciones legales.

El nombre completo, fecha de expedición, nombre del curso y enlace de perfil que devuelve el verificador son datos vinculables a una persona y revelan una relación educativa. Esto requiere que el titular legal de UDO y su responsable de datos definan y documenten la finalidad, la base jurídica aplicable, el aviso, los atributos mínimos y el control de acceso. Esta revisión no declara que el plugin o el flujo sean ilegales: identifica una cuestión de cumplimiento que debe resolver la persona responsable y asesoría competente antes de la liberación.

Fuente oficial:
- Función Pública, Ley 1581 de 2012: https://www.funcionpublica.gov.co/eva/gestornormativo/norma.php?i=49981


## 7. Denominación y alcance de la credencial del PDF

La plantilla configurada por el constructor también debe pasar revisión jurídico-académica antes de usarse con estudiantes reales. El PDF se titula **“CERTIFICADO DE FINALIZACIÓN”**, muestra como emisor **“UNIVERSIDAD DEL ORIENTE”** y dice “La Universidad del Oriente hace constar que” y “Este documento acredita la finalización del curso en la Universidad del Oriente”. Incluye un descargo que aclara que no equivale a una acreditación externa ni a certificación oficial MCER/CEFR, IELTS o TOEFL.

El descargo evita una equivalencia externa explícita, pero no resuelve por sí solo:
- la identidad y habilitación legal del emisor;
- si la denominación legal y la marca son admisibles para la ruta IES o IETDH elegida;
- si el programa puede publicitarse/ofrecerse y emitir el tipo de certificado indicado;
- si la credencial debe llamarse “constancia interna de finalización del piloto” mientras el programa no tenga registro aplicable.

**Estado:** plantilla configurada, contenido legal del documento no aprobado. No modificar ni publicar el PDF con estudiantes reales hasta que el titular legal y la autoridad/asesoría competente aprueben emisor, nombre, alcance y leyenda. La identidad de UDO y su ruta IES/IETDH siguen sin estar acreditadas en el expediente.


## Verificación complementaria de mensajes al estudiante — 12 de diciembre de 2026

Se comprobó la secuencia del configurador en udo-configure.php: los constructores A1–C2 crean las guías; luego udo-english-certificates.php ejecuta umi_english_build_completion_certificates(); el constructor de certificados llama umi_english_certificate_refresh_course_copy() y reescribe las frases heredadas que decían “no emite certificados”. En su lugar inserta en el resumen del curso y en la guía una nota explícita: Moodle emitirá un certificado institucional de finalización cuando se cumplan las actividades obligatorias, la revisión docente y la aprobación académica; no equivale a MCER/CEFR, IELTS ni TOEFL.

Por tanto, la discrepancia detectada en cadenas antiguas de los constructores/comentarios no basta para concluir que el texto final del alumno diga que no recibe certificado. El propio proceso de configuración intenta armonizar esa comunicación en resumen y guía. Falta verificar el resultado real en los seis cursos con rol estudiante, confirmar que la nota se ve antes de matricularse/inscribirse y que la actividad de certificado mantiene las restricciones y el control de aprobación. Se mantiene E2E-13 Not run.


## Aprobación de certificado: permisos y trazabilidad — 12 de diciembre de 2026

La revisión del código de aprobación detectó que la marca oculta de 100/100 y peso cero sí está configurada, pero el constructor no restringe la capacidad mod/assign:grade a un revisor/rol institucional separado. La tarea se crea con visible=1 y visibleoncoursepage=1, de modo que el control interno puede aparecer al alumno cuando se cumplen los requisitos; grade item está oculto, pero no la actividad. Grade history existe como función Moodle, aunque puede desactivarse o conservarse por tiempo limitado; el código UDO no comprueba sus parámetros efectivos. Añadidos R-63–R-65, DEC-62/63 y E2E-31 en el protocolo. No se modificaron permisos ni se emitió ningún certificado. Detalle: docs/anexo-auditoria-aprobacion-academica-certificados-2026-12-12.md.
