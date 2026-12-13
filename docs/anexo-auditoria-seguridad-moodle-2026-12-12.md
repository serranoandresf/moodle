# Auditoría de configuración de seguridad Moodle y HTTPS

**Corte:** 12 de diciembre de 2026  
**Alcance:** revisión estática de config.php, Dockerfile, moodle.conf, entrypoint y configurador. No se consultaron los valores efectivos de todos los ajustes almacenados en la base de datos y no se ejecutó el reporte de seguridad autenticado.

## 1. Controles favorables observados en el código

- config.php define wwwroot desde MOODLE_URL y activa sslproxy cuando la URL pública empieza por https://. Esto es necesario para que Moodle reconozca TLS terminado en el proxy.
- El DocumentRoot de Apache es /var/www/moodle/public. config.php, CLI y moodledata están fuera de esa raíz pública.
- moodle.conf bloquea rutas internas y archivos de desarrollo/documentación como vendor, node_modules, archivos ocultos, composer manifests/locks, environment.xml, install.xml, PHPUnit/Behat y fixtures.
- Docker copia config.php y scripts de aplicación en la imagen; la documentación del Dockerfile declara que el código de Moodle se mantiene en la imagen y que el volumen persistente se limita a moodledata.
- El entrypoint arranca Moodle por CLI y mantiene la página de mantenimiento durante instalación/actualización, en lugar de exponer el instalador web.
- El configurador desactiva el autorregistro y oculta el botón de acceso invitado.

Estos hallazgos son evidencia de diseño y no sustituyen una verificación HTTP real ni el reporte de seguridad del sitio.

## 2. Configuraciones efectivas pendientes de comprobación

La lectura de config.php y udo-configure.php no acredita el estado de los ajustes de seguridad que pueden almacenarse en la base de datos. Se deben comprobar directamente en Moodle, con una cuenta administradora autorizada:

1. **Cookies seguras:** confirmar que el ajuste “Secure cookies only” está habilitado y que las cookies de sesión reales se emiten con atributo Secure sobre HTTPS. El proxy SSL está configurado, pero eso por sí solo no confirma el valor de cookiesecure almacenado en el sitio. Moodle documenta que la bandera Secure depende del ajuste cookiesecure y de reconocer HTTPS o sslproxy.
2. **HTTPOnly y SameSite:** verificar los atributos reales de las cookies de sesión en una respuesta autenticada; no inferirlos por el nombre de la opción.
3. **Política de contraseña:** confirmar longitud, complejidad y controles de contraseñas débiles adecuados al tipo de población; comprobar que contraseñas de administrador y docentes son robustas y únicas.
4. **Perfiles y exposición:** confirmar que los perfiles de usuarios y el contenido de cursos no se abren al web/Google más allá de lo aprobado.
5. **Roles y permisos:** revisar capacidades de administrador, manager, docente, estudiante, invitado, rol de portada y rol autenticado por defecto; comprobar específicamente backup/restore de datos de usuario, edición/calificación, cambios de matrícula y administración de usuarios.
6. **Cuentas privilegiadas:** revisar las cuentas administradoras activas, el correo institucional de recuperación, segundo factor si está disponible/aprobado, usuarios inactivos y procedimientos de baja.
7. **cURL y SSRF:** inspeccionar la lista efectiva de hosts bloqueados y puertos permitidos en las funciones cURL de Moodle. La documentación de Moodle recomienda bloquear localhost, rangos privados y endpoints de metadatos, y restringir destinos/puertos según la necesidad operativa.
8. **Rutas ejecutables y config:** verificar que no se permita configurar rutas ejecutables arbitrarias desde la interfaz y que config.php no sea escribible por www-data.
9. **Seguridad general:** ejecutar el reporte de Site administration > Reports > Security checks y corregir o justificar cada advertencia con evidencia, sin desactivar controles por comodidad.

No se encontró evidencia estática suficiente para clasificar estos ajustes como configurados incorrectamente; su estado es **No verificado** hasta inspeccionar valores reales.

## 3. Healthcheck: alcance de /healthz

Docker crea /usr/local/share/railway/healthz con el contenido estático “ok” y Apache lo publica mediante Alias /healthz. Este endpoint confirma que Apache puede servir ese archivo; no consulta PHP/Moodle, PostgreSQL, sesión ni disponibilidad de curso. Debe considerarse una señal básica de vida del servidor web, no prueba de readiness de la plataforma académica.

La aceptación deberá comprobar por separado:
- acceso autenticado a Moodle;
- consulta de base de datos y navegación real;
- disponibilidad de actividades y archivos;
- acceso de estudiante y docente con privilegio mínimo;
- healthcheck tras reinicios y durante actualizaciones.

## 4. Prueba de aceptación añadida

E2E-21 requiere exportar el reporte de Security checks, registrar valores de cookies y revisar roles/permisos, cURL blocked hosts/ports, cuentas privilegiadas y separación de rutas internas. Se mantiene Not run hasta disponer de evidencia del entorno real.

## 5. Referencias técnicas

- MoodleDocs, HTTP security: https://docs.moodle.org/501/en/HTTP_security
- MoodleDocs, Security checks: https://docs.moodle.org/503/en/Security_checks
- Moodle core, sessionlib.php, función is_moodle_cookie_secure(): https://github.com/moodle/moodle/blob/main/public/lib/sessionlib.php

Las referencias describen controles del producto; el resultado aplicable a este campus debe comprobarse en la versión 5.2.6 desplegada y en sus valores de sitio.

## 6. Estado

- HTTPS vía proxy: declarado en config.php.
- Código y moodledata separados de DocumentRoot: confirmado estáticamente.
- Cookies seguras/HTTPOnly/SameSite, políticas de contraseña, cURL host/port denylist, roles completos y reporte Security checks: no verificados.
- /healthz: endpoint estático, no prueba disponibilidad funcional de Moodle/PostgreSQL.
- E2E-21: Not run.
