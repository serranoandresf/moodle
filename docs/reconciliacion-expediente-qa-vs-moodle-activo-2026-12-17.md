# Reconciliación del expediente QA y el Moodle activo — Universidad del Oriente

**Fecha de corte:** 17 de diciembre de 2026  
**Rama de revisión:** `qa/acceptance-closeout-2026-12-17`  
**Producción:** `main`, commit `95adba103ac3472f0f61ab65f1ef453712ff624e`  
**Fuentes:** `UMI_Institutional_Quality_Assurance_A1-C2_v1.xlsx` (expediente de control fechado 7/12/2026), `UMI_Moodle_Piloto_Tracker.xlsx` (plantilla pre-piloto) y evidencia técnica del repositorio y de Railway revisada el 17/12/2026.

## 1. Propósito

Este documento distingue tres estados que no deben confundirse:

1. **Estructura Moodle construida:** cursos, páginas, cuestionarios, tareas y reglas creadas por los constructores UDO en la instancia activa.
2. **Material fuente migrado e incorporado:** paquetes curriculares completos, bancos GIFT, guías, recursos, audios, rúbricas y mapas de actividades importados y reconciliados con Moodle.
3. **Curso validado y liberado:** pruebas funcionales y académicas aprobadas con cuentas independientes, evidencias reproducibles, revisión docente, autorización institucional y decisión formal de salida.

La presencia de un curso Moodle no demuestra por sí sola que el paquete académico fuente esté íntegramente migrado ni que el curso esté aprobado para estudiantes externos.

## 2. Qué está realmente en la instancia activa

La evidencia operativa previa del despliegue activo y los constructores de Moodle confirma seis cursos piloto UDO:

| Nivel | ID Moodle | Estructura creada por los constructores | Estado prudente |
|---|---:|---|---|
| A1 | 3 | Seis páginas de unidad, seis cuestionarios formativos, repaso, evaluación objetiva de logro, seis tareas Writing, seis páginas Speaking y actividades finales | Piloto construido; cobertura fuente parcial |
| A2 | 4 | Seis páginas de unidad, seis cuestionarios, evaluación objetiva de logro, seis tareas Writing, páginas de práctica Speaking y tareas finales | Piloto construido; adopción e importación de paquete fuente no demostradas |
| B1 | 5 | Estructura equivalente de seis unidades, evaluaciones objetivas, Writing y práctica Speaking | Piloto construido; adopción e importación de paquete fuente no demostradas |
| B2 | 6 | Estructura equivalente con cuestionarios, Writing, Speaking y prueba objetiva; un correctivo de un ítem B2.4 condicionado a cero intentos | Piloto construido; crosswalk y aprobación curricular pendientes |
| C1 | 7 | Estructura equivalente de seis unidades y evaluaciones | Piloto construido; paquetes fuente no acreditados como importados |
| C2 | 8 | Estructura equivalente de seis unidades y evaluaciones | Piloto construido; paquetes fuente/audio no acreditados como importados |

Los constructores registraron sus comprobaciones internas durante el arranque del 15/12/2026 (A1 25/25; A2 91/91; B1 91/91; B2 93/93; C1 92/92; C2 92/92). Son verificaciones estructurales del código del constructor, no aceptación integral ni revisión semántica de todas las actividades.

## 3. Cómo interpretar el expediente QA del 7 de diciembre

El libro `UMI_Institutional_Quality_Assurance_A1-C2_v1.xlsx` se presenta como un marco de gobernanza y control de evidencias, con la nota expresa de que sus registros vacíos no equivalen a aprobaciones. En la hoja `Unit Register` figuran 36 unidades, 22,4 horas guiadas de contenido central y, al corte del libro, el campo `Moodle Import` aparece como `Not confirmed in live Moodle`, con QA `Not started` y liberación `Pending evidence`.

La hoja `Moodle QA` mantiene pendientes/no ejecutadas las pruebas LMS-01 a LMS-15: estructura de cursos, importación de bancos, gradebook, finalización de actividad y curso, restricciones de acceso, audio, entrega oral, accesibilidad, roles, restauración, analítica, incidentes, aceptación global y versionado.

Ese estado de 7/12 debe leerse como una fotografía anterior y como una falta de evidencia documental registrada en ese expediente; **no invalida los cursos piloto que después fueron construidos en Moodle**. Tampoco se debe sobrescribir el estado pendiente con “aprobado” por el mero hecho de que existan cursos, IDs y registros de arranque. Las pruebas end-to-end continúan sin ejecutarse.

## 4. Qué no prueba el hecho de que existan seis cursos

La presencia de seis cursos y sus actividades generadas no prueba:

- que los bancos GIFT fuente se hayan importado íntegramente en el banco de preguntas de Moodle;
- que cada pregunta del currículo original se haya cotejado por ID, categoría, clave y retroalimentación con la actividad Moodle correspondiente;
- que todos los elementos de los mapas de 11, 66 u otras actividades de cada paquete se hayan construido en la instancia;
- que guías docentes, claves, rúbricas, visuales y lecturas se hayan transferido y estén protegidos frente a estudiantes;
- que los archivos originales de audio/video existan, tengan derechos de uso, sean definitivos, estén alojados de forma institucional y funcionen en la plataforma;
- que las actividades de Listening y Speaking hayan sido evaluadas auténticamente en todos los niveles;
- que los pesos, umbrales y reglas propuestos hayan sido aprobados por una autoridad académica;
- que un estudiante ordinario, docente ordinario y Revisor académico puedan ejecutar el flujo con permisos correctos;
- que el certificado esté bloqueado, autorizado y emitido correctamente de extremo a extremo;
- que la copia de seguridad pueda restaurarse de manera completa y consistente.

## 5. Estado de materiales por nivel y riesgos de interpretación

### A1
El código de Moodle creó un piloto funcional de autoestudio y evaluación estructurada, pero la auditoría de cobertura de A1 muestra que el contenido publicado es parcial frente al currículo maestro. El currículo de origen contempla inventarios más amplios, guiones de escucha y tareas abiertas. Los bancos consolidados contienen 270 preguntas de práctica y 120 finales, pero no están verificados como importados a producción ni cotejados ID por ID. Se mantienen discrepancias de paquete A1.1/A1.3 y la diferencia entre pruebas objetivas de unidad y examen integral de cuatro destrezas.

### A2 y B1
El repositorio contiene constructores Moodle y auditorías de paquetes fuente. Las auditorías de origen describen 230 práctica + 120 final para A2 y 420 reactivos en el conjunto B1, pero los paquetes están definidos como material para montaje/pilotaje y no hay evidencia de que los bancos fuente completos estén importados en la instancia. Los ZIP A2/B1 localizados en los expedientes de control no incluyen audio real; los guiones escritos no deben calificarse como Listening.

### B2
Hay seis paquetes base B2.1–B2.6 con correspondencia temática directa propuesta a U19–U24, pero el crosswalk requiere firma/aprobación. B2.7–B2.10 son bloques adicionales y no pertenecen automáticamente a las 36 unidades nucleares. Se mantienen hallazgos GIFT, ID, redacción y consigna oral en las auditorías de paquete. No importar el banco global sin clasificar esas extensiones y resolver el formato de B2.2.

### C1
Los seis paquetes C1.1–C1.6 están documentados con 240 preguntas de práctica, 120 finales, 66 filas de actividad en mapas y verificación de integridad de archivos 48/48 SHA-256. La auditoría también identifica ausencia de MP3/WAV/video en esos paquetes y diferencias no explicadas en las sumas de `grade_or_weight` (120, 120, 110, 100, 100, 100). Estos documentos no son copias de curso Moodle importables; las preguntas y actividades requieren montaje y QA separados.

### C2
El tracker de pilotaje describe 66 actividades para C2, distribuidas en seis unidades y una evaluación de logro más una ruta diagnóstica opcional. Algunas actividades se declaran expresamente como “Audio when produced” o requieren grabación/interacción oral auténtica. El registro de 23 pistas del expediente de calidad indica una pista con MP3 generada y otras sin resultado utilizable/pendientes; el archivo generado está en un enlace externo y no demuestra almacenamiento institucional, revisión editorial ni integración en Moodle. Las cuotas de servicios de voz no se deben ampliar ni activar para completar esta lista; el trabajo de audio seguirá bloqueado hasta que existan materiales autorizados y recursos sin coste adicional.

## 6. Reglas de evaluación y gobernanza

El expediente de calidad conserva como reglas de origen del currículo:
- por unidad: mínimo 70% en preguntas cerradas **y** aprobación de todas las tareas abiertas pertinentes;
- por nivel: mínimo 75% en la evaluación de logro **y** aprobación de las tareas abiertas pertinentes.

Las ponderaciones globales 70/30, 40/30/30 y 60/20/20 aparecen como propuestas, no como políticas aprobadas. El registro de decisiones también deja pendientes las reglas de recuperación, apelaciones, moderación, accesibilidad, retención de datos, vigencia de autorización del personal, wording permitido para IELTS/TOEFL y autoridad de liberación.

El código Moodle configura controles técnicos de 70%, 75% y 11,2/16 para Writing/Speaking; eso no significa que la UDO haya ratificado las reglas como política institucional. No activar ni comunicar ponderaciones globales sin acta de aprobación.

## 7. Audio y voz: tres inventarios distintos

No fusionar estos elementos en un mismo estado:

1. **Audio sintético local en Moodle:** MP3 generados localmente para práctica en la imagen/container Moodle; son recursos sintéticos de autoestudio, no pruebas estandarizadas ni prueba de importación del audio de cada paquete fuente.
2. **Audios del paquete fuente:** varios paquetes A1/A2/B1/C1/B2 no incluyen archivos MP3/WAV/video; los guiones son texto y no deben convertirse en nota de Listening.
3. **Registro de producción C2 de 23 pistas:** un registro de producción externo con resultados parciales/no verificados; no se debe asumir que esté alojado en Moodle ni incorporado a la versión académica aprobada.

La futura liberación de Listening/Speaking exige cotejo de guion y audio, derechos/licencias, accesibilidad, variedad y consistencia de voces, transcripción sincronizada, reproducción en escritorio/móvil, respuesta auténtica, rúbrica y registro de evaluador.

## 8. Estado de aceptación unificado al 17 de diciembre

| Componente | Estado actual | Evidencia suficiente para marcar PASS |
|---|---|---|
| Infraestructura Moodle/PostgreSQL | Operativa en la consulta del 17/12 | Estado Railway online y sin alertas en la ventana comprobada; no equivale a SLA |
| Seis cursos piloto | Construidos en producción | IDs, constructores y logs; todavía no aceptación integral |
| Material fuente A1–C2 | Parcial / no conciliado íntegramente | Inventario por archivo, hash, ID, recurso y correspondencia con Moodle |
| Bancos GIFT fuente | No confirmados como importados | Importación aislada, conteo/categorías, revisión de claves y pruebas por rol |
| Reglas post-gate | Rutina de auditoría añadida en QA | Ejecución real en staging con todas las comprobaciones aprobadas |
| Roles y Revisor académico | HOLD | Pruebas con cuentas independientes y permiso exclusivo verificado |
| Persistencia del progreso | Pendiente de aceptación E2E | Cierre de sesión, segundo navegador/dispositivo, evidencia y nota intactas |
| Listening/Speaking | Parcial / HOLD para certificación | Recursos y evaluación auténtica, derechos y QA por habilidad |
| Certificados | HOLD | Pruebas bloqueado/emitido/QR, firma autorizada e historial verificable |
| Backups y restauración | Copias subidas; restore no probado | Inspección real y simulacro de restauración aislado exitoso |
| Política académica y legal | Pendiente | Decisiones firmadas, documentación jurídica y autoridad competente |
| Accesibilidad/privacidad | No verificado completamente | Auditoría documentada, controles y políticas aprobadas |

## 9. Decisiones operativas

- Mantener `main` y la instancia de Railway sin cambios durante esta ronda de auditoría.
- Mantener la rama QA separada; la función post-gate y el verificador de backups no están instalados en producción.
- No importar GIFT o cursos completos en producción hasta reconciliar IDs y recibir aprobación curricular.
- Mantener ocultos o limitados a cohortes internas de prueba los contenidos que no hayan pasado QA, previa verificación de la configuración real; no cambiar visibilidad por conjetura.
- No habilitar la emisión de certificados hasta resolver los permisos del Revisor académico y ejecutar pruebas sintéticas.
- No contratar servicios, aumentar cuotas, cambiar planes ni crear un segundo entorno pagado. Toda prueba que requiera infraestructura adicional queda en espera de una opción gratuita existente o de autorización explícita.

## 10. Conclusión

La UDO tiene una base Moodle operativa y seis cursos piloto construidos. Esto representa avance técnico real. La migración completa de los paquetes originales, la validez académica de sus evaluaciones, la aceptación funcional con cuentas independientes, la autorización de revisores y la recuperación desde respaldos todavía no están demostradas.

**Estado global: piloto técnico operativo; aceptación integral y certificación institucional en HOLD.** No se deben sumar cursos construidos como si fueran cursos fuente íntegramente migrados ni presentar los registros del constructor como aprobaciones académicas.
