# Auditoría de versiones Moodle, plugin y ciclo de soporte

**Corte de referencia:** 12 de diciembre de 2026  
**Alcance:** cotejo del Dockerfile y del plugin fijado frente a los calendarios y versiones oficiales publicados por Moodle. No se cambió la versión del campus ni se hizo una actualización.

## 1. Estado de la pila desplegada

- Dockerfile fija Moodle en **5.2.6** y verifica SHA-256 del paquete oficial antes de extraerlo.
- Dockerfile fija Custom Certificate en el commit que declara la versión **5.2.14**, compatible con Moodle 5.2.
- La combinación core/plugin corresponde a la misma rama mayor de Moodle. El plugin 5.2.14 es una versión estable para Moodle 5.2 y el historial de 5.2.14 incluye una corrección de seguridad para la descarga de PDF que no debía eludir las restricciones de visibilidad de grupo.

## 2. Estado oficial al 12 de diciembre de 2026

El calendario oficial de Moodle muestra:
- Moodle 5.2.6 publicado el 7 de diciembre de 2026, con soporte general hasta el 19 de abril de 2027 y soporte de seguridad hasta el 4 de octubre de 2027.
- Moodle 5.3 LTS publicado el 5 de octubre de 2026; la versión 5.3.2 aparece publicada el 7 de diciembre de 2026. El soporte general de 5.3 termina el 4 de octubre de 2027 y el soporte de seguridad el 1 de octubre de 2029.

Por tanto, Moodle 5.2.6 no está fuera de soporte ni es un despliegue obsoleto a la fecha de corte. Es la versión publicada más reciente de la rama 5.2 en esa fecha. No obstante, 5.2 no es LTS y tiene una ventana de mantenimiento más corta que 5.3 LTS.

## 3. Compatibilidad del plugin al planificar 5.3

El directorio oficial de plugins indica Custom Certificate 5.2.14 para Moodle 5.2 y Custom Certificate 5.3.5 para Moodle 5.3. El changelog de la rama 5.3 registra correcciones de seguridad y compatibilidad específicas. Por tanto:

- No actualizar Moodle a 5.3 conservando de forma automática el plugin fijado para 5.2.
- No reemplazar el plugin 5.2.14 por la rama 5.3.5 en producción sin ensayar migración de datos, plantillas, elementos PDF, emisión automática y verificador QR.
- No asumir que plantillas de certificados ya guardadas se renderizan idénticamente entre versiones mayores.
- El código de UDO que consulta o modifica las APIs del plugin también debe pasar revisión de compatibilidad antes del salto mayor.

## 4. Política recomendada de mantenimiento

1. Mantener el pin exacto del core y checksum como mecanismo de reproducibilidad, junto a un calendario formal de vigilancia de versiones y avisos de seguridad.
2. Revisar cada nuevo patch de Moodle 5.2 y Custom Certificate 5.2, registrar incidencias corregidas y probarlo antes de incorporarlo.
3. Planificar la transición a Moodle 5.3 LTS antes de que termine el soporte de seguridad de 5.2, con staging, backup verificable, comparación de esquema, compatibilidad PHP/PostgreSQL y revisión del plugin.
4. Para la transición, alinear Moodle 5.3 con Custom Certificate 5.3.5 o la versión 5.3 estable vigente en el momento de la ventana, y revisar todos los elementos PDF y extensiones personalizadas.
5. Capturar pruebas de creación, emisión, descarga, código QR anónimo, grupos/restricciones, caducidad, revocación y restauración de certificados de prueba.
6. Mantener un rollback real y probado, no solo la posibilidad de volver a desplegar una imagen antigua sobre una base de datos ya migrada.
7. Automatizar la revisión de avisos y builds en un entorno no productivo; no hacer auto-upgrade de versión mayor ni ejecutar migraciones sobre la plataforma de estudiantes sin autorización.

## 5. Prueba añadida

E2E-22 exige simular el salto 5.2.6 → 5.3 LTS en entorno aislado con el plugin compatible, comprobar migración/rollback y revalidar elementos Custom Certificate y constructores UDO. Estado: Not run.

## 6. Estado

- Core Moodle 5.2.6 + Custom Certificate 5.2.14: alineación de rama confirmada estáticamente.
- Patch Moodle 5.2.6: versión oficial actual de la rama 5.2 al corte.
- Fin del soporte de seguridad Moodle 5.2: 4 de octubre de 2027.
- Moodle 5.3 LTS como ruta de evolución: recomendación de planificación, no una actualización aprobada.
- Compatibilidad real de cada función UDO tras migración 5.3: no probada.
- No se desplegó ni cambió ninguna versión.
