# Plan maestro de ejecución — Universidad del Oriente

**Versión:** 1.0 · **Fecha:** 11 de diciembre de 2026  
**Estado:** plan operativo de trabajo. No es acto de aprobación institucional ni autorización de oferta académica.

## 1. Propósito

Convertir los avances técnicos y los materiales heredados en un proyecto educativo verificable, manteniendo separados:
- la preparación interna de documentos y plataforma;
- la aprobación por órganos institucionales;
- los actos de autorización o registro de la autoridad educativa;
- la liberación pública del programa;
- la emisión de certificados.

No se marca como cumplido un requisito solo porque se creó un archivo o una página en Moodle.

## 2. Reglas de ejecución

1. Trabajar con evidencia, versión, fecha y responsable para cada afirmación de cumplimiento.
2. Mantener los documentos originales de UMI como referencias heredadas hasta que UDO los adopte formalmente y tenga derechos suficientes sobre ellos.
3. No anunciar, matricular públicamente ni cobrar por programas ETDH mientras no exista licencia institucional y registro vigente del programa, según la ruta aplicable.
4. No habilitar certificados oficiales antes de comprobar el titular legal, la autorización, el registro y el cumplimiento académico del estudiante.
5. No contratar servicios, hacer recargas, introducir tarjetas ni activar planes pagos sin autorización expresa.
6. No presentar un requisito «no verificado» como incumplido ni como aprobado. Mantener el estado correcto.
7. El equipo técnico no puede sustituir la aprobación jurídica o académica.

## 3. Estados controlados

| Estado | Significado |
|---|---|
| No verificado | No se aportó evidencia suficiente. |
| No ejecutado | La prueba o trámite aún no se ha realizado. |
| En preparación | Hay trabajo documental o técnico en curso, sin aprobación final. |
| En revisión | La evidencia está preparada y espera revisión de autoridad competente. |
| Bloqueado | No debe avanzar hasta resolver una dependencia crítica. |
| Conforme | Criterio probado con evidencia identificada. |
| Aprobado | Autoridad competente aprobó por escrito. |
| Publicado | Está disponible en el entorno autorizado y existe evidencia de liberación. |

## 4. Matriz de ejecución

| ID | Frente / tarea | Evidencia de salida | Responsable funcional propuesto | Dependencia | Estado inicial |
|---|---|---|---|---|---|
| LEG-01 | Identificar persona jurídica titular, nombre legal, NIT/RUT y representante | Certificado/acto vigente, RUT, poder o nombramiento | Representante legal / asesoría jurídica | Ninguna | No verificado |
| LEG-02 | Definir ruta IES o IETDH | Acto de reconocimiento SNIES o licencia ETDH vigente | Jurídica / órgano de gobierno | LEG-01 | Bloqueado |
| LEG-03 | Resolver compatibilidad de «Universidad del Oriente» con ruta jurídica | Concepto escrito y, cuando proceda, decisión de autoridad | Jurídica / autoridad competente | LEG-02 | Bloqueado |
| LEG-04 | Definir municipio, sede y Secretaría competente | Domicilio, sede, dirección y jurisdicción acreditados | Titular / Secretaría competente | LEG-01 | No verificado |
| LEG-05 | Verificar habilitación para ofertar idiomas y requisitos de calidad | Licencias, registros y certificados vigentes aplicables | Titular / Calidad | LEG-02 a LEG-04 | Bloqueado |
| GOV-01 | Adoptar identidad, gobierno y estructura de autoridad académica | Acta de aprobación, organigrama y delegaciones | Órgano de gobierno | LEG-01 | No verificado |
| GOV-02 | Designar Dirección Académica, Calidad, líderes de nivel y evaluación | Nombramientos, funciones y suplencias | Órgano de gobierno | GOV-01 | No verificado |
| GOV-03 | Aprobar reglamento estudiantil, evaluación, promoción, apelación y recuperación | Reglamentos versionados y acta de aprobación | Órgano de gobierno / Consejo Académico | GOV-01 | En preparación |
| GOV-04 | Aprobar políticas de privacidad, retención, seguridad y propiedad intelectual | Políticas, matriz de acceso y registro de aprobación | Titular / responsables de datos y TI | GOV-01 | En preparación |
| ACAD-01 | Adoptar/revisar materiales heredados y confirmar titularidad/derechos de uso | Inventario, licencias, autorización y acta de adopción | Dirección Académica / Jurídica | LEG-01, GOV-01 | Bloqueado |
| ACAD-02 | Reconciliar horas y duración de cada programa A1–C2 | Plan horario por actividad y cómputo sin duplicados | Líder curricular / Secretaría Académica | ACAD-01 | En preparación |
| ACAD-03 | Reescribir la ruta semanal compatible con horas aprobables | Calendario, horas docente, tutoría, práctica y autónomas | Diseño instruccional | ACAD-02 | Bloqueado |
| ACAD-04 | Mapear resultados por nivel a descriptores MCER | Matriz de alineación por destreza, unidad y evaluación | Líderes de nivel / evaluación | ACAD-01 | En preparación |
| ACAD-05 | Completar las 36 unidades con guías, tareas, fuentes y recursos | Expedientes versionados U01–U36 | Líderes de nivel | ACAD-01, ACAD-04 | En preparación |
| QA-01 | Aprobar blueprint de evaluación de unidad y nivel | Matriz de contenido, habilidad, dificultad y puntaje | Líder de evaluación | ACAD-04 | En preparación |
| QA-02 | Auditar bancos de preguntas y claves | Reporte de duplicados, ambigüedad, claves, dificultad y cobertura | Revisor independiente | QA-01 | En preparación |
| QA-03 | Producir y aprobar medios de Listening | Guion, audio final, transcripción, derechos, revisión y checksum | Producción multimedia / líder de evaluación | ACAD-05, QA-01 | Bloqueado |
| QA-04 | Implementar Writing y Speaking con evaluación auténtica | Tareas, rúbricas, evidencia, calibración y moderación | Evaluadores autorizados | GOV-02, QA-01 | Bloqueado |
| QA-05 | Diseñar recuperación y apelación con revisión independiente | Flujo, plazos, formatos, responsables y pruebas | Consejo Académico / Calidad | GOV-03, QA-04 | No verificado |
| TI-01 | Crear entorno de pruebas y copia restaurable | Registro de backup y restore probados | Administrador Moodle | Infraestructura disponible | No verificado |
| TI-02 | Crear cuentas de prueba por rol sin usar admin como estudiante | Matriz de roles y usuarios de prueba | Administrador Moodle | TI-01, GOV-04 | No ejecutado |
| TI-03 | Probar matrícula, acceso, secuencia, notas y finalización | Casos de prueba con capturas/logs; siete criterios globales ya configurados, comportamiento con estudiante aún no probado | QA técnico / docente de prueba | TI-02, QA-01 | No ejecutado |
| TI-04 | Probar accesibilidad, móvil, teclado, lector de pantalla y audio | Informe de accesibilidad y remediación | Accesibilidad / QA técnico | TI-01, ACAD-05 | No ejecutado |
| TI-05 | Acreditar portal, dominio e infraestructura según modalidad autorizada | Dominio y pruebas técnicas aceptadas | Titular / TI | LEG-05, infraestructura | Bloqueado |
| LIB-01 | Superar gates G0–G6 del manual de calidad por programa | Actas de diseño, contenido, evaluación, accesibilidad, staging y aprobación | Dirección Académica / Calidad | Todos los frentes anteriores | Bloqueado |
| REG-01 | Preparar y radicar licencia institucional si la ruta lo requiere | Radicado oficial y expediente completo | Titular / jurídica | LEG-01 a LEG-05 | Bloqueado |
| REG-02 | Preparar y radicar registro por cada programa | Radicado y expediente por nivel | Titular / Dirección Académica | ACAD-02 a ACAD-05, QA y LIB-01 | Bloqueado |
| REG-03 | Obtener acto de licencia/registro y atender condiciones | Actos administrativos vigentes | Autoridad competente / titular | REG-01, REG-02 | Bloqueado |
| REL-01 | Aprobar información pública y publicidad reglamentaria | Textos revisados, acto de registro citado y canales de atención | Jurídica / comunicaciones | REG-03 | Bloqueado |
| CER-01 | Diseñar formato y flujo de certificado con verificación y revocación | Especificación, muestra no oficial y pruebas de seguridad | Jurídica / TI / Calidad | REG-03, GOV-03, QA-04 | Bloqueado |
| CER-02 | Habilitar expedición solo a cohortes con evidencia completa | Acta de liberación, prueba end-to-end y matriz de autorizaciones | Autoridad competente del titular | CER-01 y todas las puertas | Bloqueado |

## 5. Hitos de salida

### Hito 1 — Identidad y ruta legal
Se considera terminado solo cuando el titular, la naturaleza jurídica, la ruta IES/ETDH, el nombre legal y la Secretaría competente estén acreditados documentalmente.

### Hito 2 — Institución y gobierno
Se considera terminado cuando existan autoridad académica, responsables, PEI institucional, reglamentos, políticas de datos, propiedad intelectual y recursos aprobados.

### Hito 3 — Diseño registrable
Se considera terminado cuando cada programa tenga denominación, perfil de egreso, resultados, plan horario entero, metodología, evaluación, docentes, recursos, autoevaluación y documentos requeridos.

### Hito 4 — Calidad académica y evaluación
Se considera terminado cuando las 36 unidades y seis pruebas de logro superen revisión independiente, medios, derechos, cuatro habilidades y rúbricas.

### Hito 5 — Moodle probado
Se considera terminado cuando un estudiante de prueba y un docente de prueba completan los recorridos, restricciones, notas, tareas abiertas, retroalimentación, apelación y accesibilidad en un entorno restaurable.

### Hito 6 — Autorización y publicación
Se considera terminado solo al contar con actos administrativos vigentes y autorización documentada de liberación. La publicidad debe cumplir lo que ordene la autoridad.

### Hito 7 — Certificación
Se considera terminado solo después de probar identidad, evaluación, calificación, moderación, acta de resultado, emisión, verificación pública y revocación.

## 6. Revisión semanal y ciclo de calidad

- Actualizar estados solo cuando haya evidencia nueva.
- Registrar hallazgos y riesgos con identificador, causa, impacto, control, responsable y fecha de revisión.
- Mantener las acciones correctivas separadas de las decisiones institucionales.
- Realizar una revisión de gestión por cohorte y cuando se produzcan cambios de currículo, evaluación, personal o Moodle.
- No cerrar hallazgos hasta comprobar eficacia.

## 7. Fuentes rectoras y notas

- El manual interno UMI de aseguramiento de calidad A1–C2 describe gates G0–G6, separación de funciones, expedientes, moderación, pruebas Moodle, privacidad, CAPA y revisión de gestión. Es un documento de diseño no aprobado; requiere adopción formal de UDO.
- El índice maestro UMI describe 36 unidades, ruta 41 semanas y umbrales fuente de 70% por unidad y 75% por nivel; también indica que las ponderaciones 70/30, 40/30/30 y 60/20/20 son propuestas sujetas a aprobación.
- La Resolución MEN 015177 de 2022 establece, para ETDH a distancia con estrategia virtual, mínimo 80% del contenido virtual y requisitos institucionales y de programa. Su evaluación corresponde a la Secretaría de Educación territorial competente.
- El Decreto 923 de 2024 establece, para ETDH de formación académica, mínimo 160 horas por programa y denominarlo anteponiendo «Conocimientos Académicos en ...».

El plan es vivo. No reemplaza los actos y aprobaciones que corresponden al titular o a la autoridad educativa.


## 8. Actualización QA de bancos A1 — 12 de diciembre de 2026

| ID | Tarea | Evidencia de salida | Dependencia | Estado actualizado |
|---|---|---|---|---|
| QA-02A | Reconciliar los bancos GIFT individuales y consolidados A1 | 270 practice + 120 final; distribución por seis unidades; IDs únicos y conteos coincidentes | Derechos y adopción del material | Estructuralmente conforme; revisión académica pendiente |
| QA-02B | Revisar y resolver las 25 claves faltantes del banco A1.3 original | 25 marcas añadidas en el GIFT consolidado según explicaciones existentes; originales conservados | Revisor independiente | En revisión académica |
| QA-02C | Resolver mapa de asignación de práctica | Decisión para A15P36–A15P39, A16P29, A16P39, A16P40 y 21 referencias repetidas | QA-02A | No ejecutado |
| QA-02D | Reconciliar la evaluación A1.1 | Política aprobada para Parte A (20), Parte B (10) y Writing (12), con cortes por componente y recuperación | GOV-03, Consejo Académico | Bloqueado |
| TI-03A | Importar los GIFT consolidados una sola vez en staging y verificar categorías/respuestas | Capturas, registro de importación, conteos y pruebas por rol | QA-02A, TI-01 | No ejecutado |
| TI-03B | Comparar IDs de los bancos importados con los cuestionarios ya creados en producción | Crosswalk y decisión de migración sin pérdida de intentos/notas | TI-03A | No ejecutado |

**Nota:** el banco de 390 preguntas está estructuralmente preparado, pero no se considera importado ni aprobado. El piloto actual de Moodle mantiene 72 preguntas de unidad y 20 integradoras con IDs/selección propios del script de implementación. No declarar equivalencia hasta completar TI-03B.

Consulte `docs/auditoria-bancos-gift-a1-udo.md` para conteos, discrepancias y decisiones detalladas.

## 9. Actualización de preparación A2 — 12 de diciembre de 2026

| ID | Tarea | Evidencia de salida | Dependencia | Estado |
|---|---|---|---|---|
| ACAD-05A | Auditar paquetes fuente A2.1–A2.6 | Seis guías, seis claves, seis mapas y 12 bancos GIFT cotejados | ACAD-01, DEC-22 | Auditoría documental terminada; adopción/derechos pendientes |
| QA-02E | Reconciliar bancos GIFT A2 | 230 preguntas de práctica + 120 finales; IDs únicos, una clave marcada y guías docentes enlazadas | DEC-22 | Estructuralmente conforme; revisión académica pendiente |
| QA-03A | Diseñar evidencia de Listening/Speaking A2 | Audio licenciado, tareas de comprensión/producción, rúbricas, evaluación y moderación | DEC-24 | Bloqueado; no hay medios en paquetes fuente |
| QA-04A | Revisar diferencias de rúbricas A2 | Comparar A2.1–A2.4 (rúbrica 100 pts) y A2.5–A2.6 (15 pts/11 de referencia); decidir política | DEC-23 | No ejecutado |
| TI-03C | Normalizar/importar GIFT A2 en entorno staging | Categorías manuales en A2.4–A2.6, conteos, feedback, roles y prueba de restauración | TI-01, DEC-26 | No ejecutado |
| TI-03D | Construir actividades Moodle A2 a partir de mapas normalizados | 96 actividades descritas, IDs preservados, restricciones y finalización probadas | TI-03C, ACAD-05A | No ejecutado |

**Nota:** los paquetes A2 están documentados y estructuralmente comprobados, pero no están importados ni publicados en producción. No crear seis cursos visibles ni matricular estudiantes hasta resolver derechos, aprobación académica y cuatro destrezas.

Consulte `docs/auditoria-paquetes-a2-udo.md` para inventario, controles de integridad, rúbricas y límites.

## 10. Actualización de preparación B1 — 12 de diciembre de 2026

| ID | Tarea | Evidencia de salida | Dependencia | Estado |
|---|---|---|---|---|
| ACAD-05B | Auditar paquetes B1.1–B1.6 y paquete maestro | Seis unidades y evaluación acumulativa; 53/53 SHA256 y copias internas cotejadas | ACAD-01, DEC-27 | Auditoría documental terminada; adopción/derechos pendientes |
| QA-02F | Reconciliar bancos GIFT B1 | 240 práctica + 120 finales + 60 acumulativos; IDs únicos y claves marcadas | DEC-27 | Estructuralmente conforme; revisión académica pendiente |
| QA-03B | Diseñar evidencia de Listening/Speaking B1 | Audios licenciados, tareas orales, rúbricas, evaluadores y moderación | DEC-29 | Bloqueado; medios no presentes |
| QA-04B | Armonizar umbrales y rúbricas B1 | Política para B1.1–B1.6 y examen acumulativo, incluida recuperación | DEC-28 | No ejecutado |
| TI-03E | Importar bancos B1 en staging | Elegir categorías manuales en B1.4–B1.6 y acumulativa; pruebas de preguntas, feedback y roles | TI-01, DEC-30 | No ejecutado |
| TI-03F | Montar mapas B1 en un curso de pruebas | 81 actividades unitarias y cuatro actividades acumulativas, preservando IDs | TI-03E, ACAD-05B | No ejecutado |

**Nota:** los paquetes B1 están estructuralmente preparados y cotejados, pero no importados ni publicados en Moodle producción. No ofrecer el nivel B1 ni emitir credenciales con base en este paquete escrito.

Consulte `docs/auditoria-paquetes-b1-udo.md` para el inventario, controles y límites.

## 11. Actualización de preparación B2 — 12 de diciembre de 2026

| ID | Tarea | Evidencia de salida | Dependencia | Estado |
|---|---|---|---|---|
| ACAD-05C | Deliberar la correspondencia B2.1–B2.6 ↔ U19–U24 | Matriz completa de resultados, temas, tareas, evaluaciones, rúbricas y versiones; acta del comité | DEC-31 | Cotejo temático inicial realizado; aprobación condicionada pendiente |
| ACAD-05D | Resolver clasificación B2.7–B2.10 | Acta que mantenga o modifique las extensiones y proyecto suplementario | DEC-32, DEC-36 | No aprobado |
| QA-02G | Corregir y validar bancos GIFT B2 | Resolver 60 ítems B2.2 con cuatro grupos; normalizar IDs repetidos B2.5–B2.7; verificar 630 preguntas y claves | DEC-33, DEC-35 | Bloqueado por B2.2 |
| QA-03C | Completar evidencias de cuatro destrezas B2 | Seis audios, transcripciones, pruebas Listening; completar Speaking B2.1 y B2.3, rúbricas, evaluadores y moderación | DEC-34 | Bloqueado; audios no existen y faltan evidencias orales |
| QA-04C | Alinear guías, tareas y mapas B2.1/B2.3 | Nombre único de ensayo en B2.1; consigna Speaking completa B2.3 y rúbrica vinculada a B23-09 | DEC-34 | No ejecutado |
| QA-04D | Calibrar evaluación B2.10 | Pilotaje de prueba acumulativa, análisis de ítems y rúbricas de fuentes, informe, debate y reflexión | DEC-36 | No ejecutado |
| TI-03G | Importar bancos B2 en staging | Una sola ruta consolidada, corregir B2.2, conservar IDs normalizados y categorías por módulo; capturas y conteos | QA-02G, TI-01 | No ejecutado |
| TI-03H | Montar cursos y mapas B2 en staging | 63 actividades del núcleo B2.1–B2.6; mantener por separado las 44 actividades B2.7–B2.10 | ACAD-05C, DEC-32, TI-03G | No ejecutado |

**Nota de alcance:** el núcleo B2 candidato contiene seis unidades, 240 preguntas de práctica, 120 objetivas y 63 actividades mapeadas. B2.7–B2.9 son extensiones nuevas y B2.10 un proyecto integrado suplementario; no incorporarlos al núcleo ni exigirlos para progresión sin resolución.

**Nota de producción:** ninguno de los bancos GIFT B2 se ha demostrado importado en Moodle producción UDO. No publicar ni abrir matrículas B2 con el paquete actual.

Consulte `docs/auditoria-paquetes-b2-udo.md` para los hallazgos y la matriz por módulo.

## 12. Actualización de preparación C1 — 12 de diciembre de 2026

| ID | Tarea | Evidencia de salida | Dependencia | Estado |
|---|---|---|---|---|
| ACAD-05E | Auditar paquetes C1.1–C1.6 | Seis ZIP; 48/48 hashes; 360 GIFT y 66 actividades; claves docentes cotejadas | ACAD-01, DEC-37 | Auditoría documental terminada; derechos/adopción pendientes |
| QA-02I | Reconciliar bancos GIFT C1 | 240 práctica +120 finales; IDs únicos, un bloque por pregunta, 360 claves concordantes | DEC-37 | Estructuralmente conforme; revisión académica y pilotaje pendientes |
| QA-03D | Completar medios y evaluación oral/auditiva C1 | Seis audios licenciados y reproducibles, transcripción accesible, tareas Speaking, rúbricas y moderación | DEC-39 | Bloqueado; no hay archivos sonoros |
| QA-04E | Reconciliar ponderaciones de mapas C1 | Definir y justificar sumas C1.1=120, C1.2=120, C1.3=110 frente a C1.4–C1.6=100; aprobación académica | DEC-38 | Bloqueado |
| QA-04F | Aprobar umbral de pruebas objetivas C1 | Pilotaje de propuesta 14/20 y separación de prueba de unidad frente a logro de nivel C1 | DEC-40 | No aprobado |
| TI-03I | Importar C1 en staging | Importar los 12 GIFT con categorías embebidas; verificar 240/120 preguntas, acentos, feedback, respuestas y roles | TI-01, QA-02I | No ejecutado |
| TI-03J | Montar 66 actividades C1 en staging | Conservar IDs C1.1-00..10 a C1.6-00..10; restringir claves y mantener audio-dependent tasks bloqueadas | TI-03I, QA-03D, QA-04E | No ejecutado |

**Nota:** el nivel C1 tiene seis paquetes completos y estructuralmente coherentes, pero no está importado en producción. Las pruebas finales de 20 reactivos y umbral orientativo 14/20 son propuestas por unidad; no son un examen oficial de logro integral ni certificación MCER.

Consulte `docs/auditoria-paquetes-c1-udo.md` antes de cualquier montaje.

## 13. Actualización de preparación C2 Audio/Speaking — 12 de diciembre de 2026

| ID | Tarea | Evidencia de salida | Dependencia | Estado |
|---|---|---|---|---|
| QA-03E | Normalizar inventario de 23 pistas C2 | Separar generación reportada, resultado no verificado, no enviado, archivo recibido, QA aceptado y cargado en Moodle; conservar historial v1/v3 | DEC-41 | Matriz preparada; archivo/QA pendientes |
| QA-03F | Verificar U31-AU01 | Archivo MP3 accesible, reproducción completa, metadatos cotejados y checklist A01–A15 con evidencia | DEC-42 | Bloqueado: no hay bytes reproducibles verificados |
| QA-03G | Resolver cinco solicitudes no verificadas y 17 pendientes | Evidencia individual por audio_id sin reintentar/recargar; solo usar cuota gratuita si vuelve a estar disponible sin gasto | DEC-41 | 5 no verificadas; 17 no enviadas |
| QA-04G | Resolver las 19 tareas Speaking/Repeat y sus pesos | Acta para U31-Q28; U32-Q32; U36-Q34; U33-Q28/Q30; EX-C2-Q17/Q24/Q25; mapear rúbrica y evidencia | DEC-43 | Bloqueado |
| QA-04H | Aprobar y calibrar rúbrica C2 Speaking | Cuatro criterios, escala 0–4, ejemplos ancla, calibración, moderación y PASS aprobado | DEC-44, GOV-03 | No aprobado |
| GOV-05A | Aprobar tratamiento de grabaciones C2 | Aviso/consentimiento, finalidad, acceso, retención, borrado, seguridad y evidencia de evaluación | DEC-44, DEC-45 | No ejecutado |
| ACAD-05F | Definir finalización global y prueba de logro C2 | Acta que separe puertas 70%+tareas abiertas por unidad y 75% prueba de nivel; determinar rol de EX-C2 y sin promedio no aprobado | DEC-45 | No aprobado |
| TI-03K | Implementar Listening/Speaking en staging C2 | Quiz con audio, Assignment con grabación/observación, rúbrica aprobada, transcript post-attempt y pruebas móvil/teclado/HTTPS | QA-03F/G, QA-04H, GOV-05A | No ejecutado |

**Nota de presupuesto:** el registro v3 reporta error de cuota mensual gratuita (HTTP 402) en cinco solicitudes y no indica fecha de reinicio. No hacer reintentos automáticos, compras ni recargas. No se ha pagado ningún servicio.

**Nota de producción:** no hay audio C2 aceptado ni tareas C2 Speaking calificadas en Moodle producción. Mantener Listening/Speaking y la finalización global C2 bloqueados hasta aceptación y decisión institucional.

Consulte `docs/auditoria-audio-speaking-c2-udo.md` para estados por pista y excepciones.