# Registro unificado de aceptación y liberación — Universidad del Oriente

**Corte:** 17 de diciembre de 2026  
**Rama:** `qa/acceptance-closeout-2026-12-17`  
**Uso:** tablero textual de decisión; no reemplaza los registros de ejecución ni las aprobaciones institucionales.

## Estado ejecutivo

**Piloto técnico operativo; aceptación integral y certificación institucional: HOLD.**

El campus de producción se observó en línea; los seis cursos piloto están construidos. No hay evidencia suficiente para declarar migrados y aprobados todos los paquetes curriculares, ni para liberar estudiantes externos o emitir credenciales con reconocimiento académico.

## Registro de puertas de aceptación

| ID | Área | Estado | Evidencia existente | Condición para cerrar |
|---|---|---|---|---|
| INF-01 | Moodle y PostgreSQL | PASS operativo observado | Railway Online; 1/1 réplica por servicio; cero alertas/avisos/fallos recientes en consulta 17/12 | Mantener monitorización; no equivale a SLA ni prueba del recorrido académico |
| CRS-01 | Cursos A1–C2 | BUILT / no aceptado | IDs Moodle 3–8, constructores y logs de integridad | Pruebas de página, actividades, enrolamiento y roles en perfiles ordinarios |
| SRC-01 | Migración de materiales fuente | HOLD | Auditorías y expedientes por nivel; 36 páginas de unidad creadas | Inventario versionado por archivo/ID/hash y correspondencia fuente→Moodle |
| QBN-01 | Bancos de preguntas | HOLD | GIFT A1 270+120; bancos A2/B1/B2/C1/C2 y mapas fuente documentados | Importación en entorno aislado, categorías, respuestas, duplicados, revisión docente y validación por rol |
| GATE-01 | Configuración final tras gates | IMPLEMENTADO EN QA / no ejecutado | Rutina `umi_english_quality_audit_post_gate_final_state()` en rama QA | Ejecutar en staging y archivar resultado 100% sin excepciones para A1–C2 |
| ROLE-01 | Permiso del Revisor académico | BLOCKED / WORKFLOW REDESIGN | El Assignment sign-off depende de finalización por usuario y `assign::save_grade()` solo verifica `mod/assign:grade`; el revisor necesita sortear disponibilidad o queda sin acceso | Cola/acción independiente con capability propia, comprobación server-side de todos los prerequisitos del alumno objetivo y auditoría de aprobación; bloquear la calificación directa del Assignment |
| PRG-01 | Persistencia de progreso de actividades | NOT RUN | PostgreSQL y volumen Moodle persistentes; intentos, calificaciones y entregas usan actividades nativas | Quiz interrumpido, Writing guardado y finalización recuperados entre sesiones/dispositivos con cuentas independientes |
| MED-01 | Reanudación multimedia | SCAFFOLD IN QA / STATIC PRECHECK ONLY | Plugin local `local_udo_mediaresume` Alpha; `bash -n` del harness y parseo/estructura XMLDB preliminares superados; PHP/JS lint completo, AMD Grunt, instalación y runtime no ejecutados | Linter completo, instalación aislada, consulta/guardado, reanudación en otro dispositivo, conflicto de concurrencia y prueba de que no marca Listening ni nota |
| AUD-01 | Listening/Speaking | HOLD | Audios sintéticos locales de práctica; las páginas se completan por vista y no prueban escucha; tareas finales humanas configuradas | Audio autorizado y aprobado, tareas orales reales, rúbricas, privacidad y pruebas móviles |
| CERT-01 | Certificado interno | HOLD | Custom Certificate y condiciones por actividad/sign-off configurados | Pruebas sintéticas de bloqueo, aprobación, PDF, código/QR e historial |
| BAK-01 | Copias nocturnas | PASS de subida observada | Siete subidas 11–17/12 registradas | Verificación real de archivo y antigüedad automatizada |
| RST-01 | Restauración | NOT RUN / crítico | Script de restore identificado como destructivo; verificador parcial creado en QA | Simulacro aislado con DB/volumen separados y verificación de archivos, notas e intentos |
| SEC-01 | Acceso y privacidad | NOT RUN | Autorregistro y guest ocultos; enrolamiento manual | Prueba anónima/estudiante/docente, privacidad, retención y recuperación de cuenta |
| ACC-01 | Accesibilidad | NOT RUN | Política preliminar documentada | Auditoría teclado, lector de pantalla, contraste, subtítulos/transcripciones y móvil |
| GOV-01 | Política académica | PENDING APPROVAL | Umbrales fuente 70% unidad + abiertas; 75% nivel + abiertas | Actas sobre ponderaciones, retakes, apelaciones, moderación y autoridad de liberación |
| LEG-01 | Ruta institucional/legal | UNVERIFIED | Expedientes de riesgos y ruta jurídica | Documentación legal/registro/permiso de uso y wording certificado conforme a ruta real |

## Decisiones que no se deben tomar por inferencia

- No interpretar `91/91`, `92/92` u otros conteos de constructor como aprobación académica o como resultado de auditoría post-gate.
- No interpretar la existencia de un curso Moodle como importación íntegra de la guía, GIFT, mapas, rúbricas y recursos del paquete original.
- No interpretar una vista de página o reproducción de audio sintético como Listening/Speaking aprobado.
- No interpretar una nota oculta como restricción de quién puede calificar el sign-off.
- No interpretar una subida de backup como restauración demostrada.
- No interpretar una credencial Custom Certificate como título oficial, acreditación MCER, IELTS o TOEFL.
- No convertir ponderaciones propuestas 70/30, 40/30/30 o 60/20/20 en políticas vigentes sin aprobación.

## Orden de trabajo

1. Ejecutar y corregir la auditoría técnica post-gate en un entorno Moodle de prueba disponible y aislado.
2. Resolver el permiso exclusivo de Revisor académico y comprobar separación de funciones.
3. Diseñar e implementar el plugin local de reanudación multimedia; probar primero audio y después video.
4. Ejecutar QA-01 a QA-09 con cuentas sintéticas independientes, incluyendo recuperación entre dispositivos, bloqueo de certificados y reconciliación de fuentes.
5. Inspeccionar un backup real sin restaurar; preparar restauración aislada solo en infraestructura de prueba ya disponible y sin costo adicional.
6. Resolver documentación, políticas y decisiones legales antes de permitir certificación oficial.

## Protección de costos y producción

En esta ronda no se cambió `main`, no se desplegó Railway, no se tocó la DB ni los volúmenes de producción, no se creó infraestructura ni se consumieron cuotas de generación de voz de pago. El registro se guarda únicamente en esta rama de QA.
