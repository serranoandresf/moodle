# Auditoría de preparación para certificación — Programa de Inglés UDO

**Fecha de revisión:** 12 de diciembre de 2026  
**Alcance:** revisión técnica del Moodle desplegado, materiales curriculares disponibles en la biblioteca del proyecto y requisitos oficiales colombianos consultados.  
**Naturaleza:** auditoría de preparación; no constituye concepto jurídico ni acredita a la institución o al programa.

## Dictamen ejecutivo

**NO APTO, por ahora, para emitir certificados de competencia lingüística ni certificados académicos con reconocimiento oficial.**

El campus está operativo y el piloto A1 permite estudiar contenidos y realizar práctica autocorregida. Eso no equivale a un programa integral evaluado en las cuatro habilidades, ni demuestra que el titular de la oferta esté autorizado para expedir un certificado reconocido.

El certificado Custom Certificate configurado en Moodle solo debe utilizarse como credencial interna de finalización de curso, después de todas las actividades y del visto bueno académico manual. No debe presentarse como certificado oficial de competencia lingüística, acreditación universitaria ni equivalencia MCER/IELTS/TOEFL. La emisión con reconocimiento oficial permanece bloqueada por los requisitos jurídicos, académicos y de evaluación descritos abajo.

## 1. Estado técnico comprobado en Moodle — 12 de diciembre de 2026

La producción contiene seis cursos piloto independientes, uno por nivel A1–C2. Los constructores de los seis niveles se ejecutaron correctamente en el último despliegue:

| Nivel | ID del curso Moodle | Unidades | Integridad del constructor |
|---|---:|---:|---:|
| A1 | 3 | 1–6 | 25/25 en la evaluación de logro de cuatro destrezas |
| A2 | 4 | 7–12 | 91/91 |
| B1 | 5 | 13–18 | 91/91 |
| B2 | 6 | 19–24 | 93/93 |
| C1 | 7 | 25–30 | 92/92 |
| C2 | 8 | 31–36 | 92/92 |

Cada nivel dispone de seis páginas de unidad, seis cuestionarios formativos de 12 preguntas cada uno, seis actividades de Writing con rúbricas de retroalimentación docente y seis páginas de Speaking para práctica oral autónoma. Las páginas de práctica Speaking no reciben grabaciones de voz en Moodle. La evaluación oral final requiere observación en vivo y calificación docente; no se sustituye por transcripciones ni por una página vista.

Cada nivel tiene recursos de audio sintético para práctica auditiva. Son medios de entrenamiento y no una muestra validada externamente, no prueban diversidad de acentos y no bastan para declarar dominio de Listening. A1 incluye además una prueba de logro objetiva de 15 preguntas (Listening, Reading y uso del idioma), una prueba formativa de revisión de 20 preguntas y actividades finales separadas de Writing y Speaking. A2–C2 tienen una evaluación objetiva final de 15 preguntas, además de Writing final y Speaking final con revisión docente.

La configuración técnica guarda cortes nominales de 70% en los cuestionarios de unidad, 75% en la prueba objetiva final y 11,2/16 en las rúbricas de Writing/Speaking. La auditoría de granularidad detectó que esos porcentajes no son alcanzables con las escalas discretas actuales: el mínimo real equivale a 75% en quizzes de 12 reactivos, 80% en el examen de 15 reactivos y 75% en rúbricas de 16 puntos. La rúbrica, además, está descrita como piloto/formativa aunque opera como requisito de finalización. La finalización usa agregación ALL; las pruebas finales permiten un intento y feedback diferido. Ningún umbral se considera política académica ratificada.

Hay una actividad de certificado para cada nivel. La emisión queda condicionada por los requisitos del curso y por una aprobación académica manual oculta del informe de notas, con marca 100/100 y peso cero. La verificación pública por código único/QR está habilitada; el envío por correo está deshabilitado. No hay evidencia de certificados emitidos en el despliegue. La plantilla corresponde a una credencial interna de finalización, no a una certificación externa de competencia MCER.

El sitio mantiene el autorregistro y el acceso de invitado deshabilitados; la matrícula es manual. El usuario administrador figura matriculado con rol estudiante en los cursos, pero conserva privilegios globales de administrador. Por tanto, esa matrícula no equivale a una prueba de acceso con una cuenta estudiante ordinaria ni a una prueba docente independiente. No se han completado todavía los casos end-to-end con cuentas separadas de estudiante y profesor.

## 2. Diferencia entre el currículo fuente y lo que está publicado

El material de referencia contiene 36 unidades y un inventario amplio de actividades estructuradas, además de bancos GIFT A1. La producción ya tiene estructura técnica para las 36 unidades y los cuestionarios creados por los constructores Moodle; esto no demuestra que las 1.050 actividades fuente ni los bancos GIFT completos hayan sido importados, reconciliados y revisados íntegramente en la instancia.

| Elemento | Estado técnico actual en Moodle | Límite que permanece |
|---|---|---|
| Unidades curriculares | 36 páginas de unidad en seis cursos A1–C2 | Aprobación curricular formal y mapeo externo MCER pendientes |
| Cuestionarios de unidad | 36 cuestionarios; 12 preguntas por cuestionario | Revisión semántica independiente, análisis de dificultad y reconciliación de bancos fuente pendientes |
| Evaluación objetiva final | Una prueba por nivel; 15 preguntas en A2–C2; A1 añade un instrumento de logro de 15 preguntas y un repaso formativo de 20 | No sustituye por sí sola una evaluación válida de cuatro destrezas |
| Listening | Audios sintéticos de práctica asociados a las unidades y audios de preguntas cuando aplica | Validación de calidad, acentos, accesibilidad y validez de medición pendiente |
| Writing | Seis entregas por nivel y tarea final, con rúbricas y calificación docente | Calibración de evaluadores, moderación, apelación y pruebas con cuenta docente independiente pendientes |
| Speaking | Seis páginas de auto-práctica por nivel; evaluación final basada en observación oral en vivo por docente | No hay grabación de voz en las páginas de práctica; la operación real de sesiones, identidad, rúbrica y moderación aún debe probarse |

Los bancos GIFT consolidados y sus diferencias documentales siguen bajo la auditoría específica indicada al final de este documento. No deben importarse en bloque sin reconciliar los IDs, categorías, intentos existentes y preguntas ya creadas por los constructores Moodle.

## 3. Horas y alcance de aprendizaje

El tiempo guiado indicado en las páginas por unidad es una referencia didáctica y no acredita horas impartidas. El inventario fuente suma aproximadamente 22,4 horas de contenido central para las 36 unidades. Esa cifra no representa la intensidad completa necesaria para alcanzar C2 ni sustituye un plan de formación con tutorías, práctica independiente, participación verificable, retroalimentación y evaluación.

El expediente propone intensidades de 180, 180, 180, 200, 200 y 220 horas (1.160 en total), todas pendientes. La ruta anterior de 41 semanas, cinco días por semana y 30–60 minutos diarios representa aproximadamente 102,5–205 horas; no coincide con 1.160 horas. No debe anunciarse esa ruta como duración aprobada ni como garantía de progresión desde cero hasta C2.

## 4. Readiness de los seis niveles

- **A1:** piloto técnico desplegado con seis unidades, seis cuestionarios, tareas Writing, práctica oral y evaluación objetiva de logro complementada con Writing y Speaking finales. No se ha cerrado la prueba independiente de estudiante/docente ni la validación externa del instrumento.
- **A2 y B1:** cursos piloto técnicos desplegados con seis unidades, cuestionarios, audios de práctica, Writing, auto-práctica Speaking y evaluaciones finales. Los checks de integridad del constructor pasan; falta QA end-to-end y aprobación académica.
- **B2:** curso piloto técnico desplegado; la corrección de B2.4 Q11 consta en el log del constructor. Falta revisión académica externa y QA operativo.
- **C1 y C2:** cursos piloto técnicos desplegados con los mismos componentes de progresión. Los checks de integridad pasan; quedan validación externa, revisión académica y pruebas de operación.

Los seis cursos son una base funcional para continuar el trabajo didáctico y las pruebas controladas. Ninguno debe anunciarse como programa académico registrado, curso acreditado ni preparación que garantice un nivel MCER sin las aprobaciones y evidencias indicadas.

## 5. Requisitos colombianos que condicionan un certificado

La ruta depende de la naturaleza jurídica y educativa real del proveedor:

### A. Si se ofrece como programa de Educación para el Trabajo y el Desarrollo Humano (ETDH)

1. La institución debe tener licencia de funcionamiento expedida por la Secretaría de Educación competente.
2. El programa académico de idiomas debe estar estructurado y registrado ante esa Secretaría. La Resolución 015177 de 2022 recoge el mínimo de 160 horas para registrar un programa de formación académica ETDH.
3. La Ley 1651 de 2013 exige a las IETDH que ofrecen programas de idiomas certificación de gestión de calidad de la institución y del programa.
4. El MEN identifica como normas técnicas relevantes la NTC 5555 (sistema de gestión de calidad institucional) y la NTC 5580 (programas de idiomas), con verificación por un organismo de tercera parte.
5. La formación académica ETDH conduce, cuando se cumplen los requisitos y el programa está autorizado, a un **certificado de conocimientos académicos**; no es un título universitario ni un resultado IELTS/TOEFL.

Los cursos de educación informal de menos de 160 horas conducen únicamente a constancia de asistencia y no a certificado de aptitud ocupacional. No se debe anunciar una constancia informal como certificación de competencia.

### B. Si se pretende operar como institución de educación superior/universidad

La denominación «universidad» no nace de cambiar el nombre del sitio web. La Ley 30 de 1992 define las universidades dentro de las instituciones de educación superior reconocidas conforme a esa ley. Es necesario comprobar el reconocimiento y la inscripción que correspondan en SNIES antes de presentar a UDO como una universidad reconocida.

Además, la guía del MEN para creación de IETDH dice que el nombre propuesto para una institución ETDH no puede utilizar nombres o siglas de educación superior. Si la ruta elegida es ETDH, el nombre legal «Universidad del Oriente» debe revisarse antes de presentar una solicitud. No debe asumirse que el nombre de marca ya está autorizado como denominación legal de la institución.

### C. Requisitos adicionales para metodología virtual ETDH

La Resolución 015177 de 2022 permite metodología a distancia con estrategia virtual, pero impone condiciones adicionales, entre ellas:

- Al menos 80% del contenido del plan de estudios en modalidad virtual.
- Modelo pedagógico, ruta instruccional, tutorías y sesiones de trabajo en grupo.
- Docentes con perfil, idoneidad y competencia demostrables, con seguimiento de desempeño.
- Portal institucional propio en dominio `.edu.co`.
- Plataforma estable, interacción con docentes y entre estudiantes, y sin publicidad de terceros.
- Recursos digitales, biblioteca/repositorios, licencias de uso y actualización de contenidos.
- Verificación de identidad y participación del estudiante.
- Políticas de propiedad intelectual, seguridad de la información y protección de datos.
- Reglamento estudiantil y soporte técnico, académico y administrativo.
- Publicidad del programa solo después de obtener el registro, identificando la Secretaría que lo aprobó y el número del acto administrativo.

El dominio actual `up.railway.app` no satisface el requisito de portal institucional propio `.edu.co`. Tampoco están acreditados en el proyecto el PEI, la licencia, el registro del programa, las certificaciones NTC, el equipo docente, las tutorías, el sistema de verificación de identidad ni los apoyos exigidos.

## 6. Evaluación válida de competencia y seguridad

Para poder sustentar un nivel CEFR, el sistema debe evaluar de forma coherente y trazable, como mínimo:

- Comprensión auditiva con audios reales/validados, distintos acentos y controles de reproducción cuando corresponda.
- Comprensión lectora con textos, tareas y dificultad alineados a los descriptores del nivel.
- Escritura con tareas auténticas, rúbricas por nivel, muestras, calificación y moderación.
- Expresión oral e interacción con evidencia de audio/video o sesión oral, rúbrica, evaluador identificado y registro de la decisión.
- Criterios de promoción por habilidad y reglas para resultados desiguales; no solo una media que oculte una destreza insuficiente.
- Pruebas de ubicación, diagnóstico, formación, evaluaciones de unidad y prueba final independientes.
- Banco amplio y aleatorizado, versiones, seguridad de preguntas, intentos limitados para exámenes finales y retroalimentación no reveladora durante pruebas de alto impacto.
- Verificación de identidad, control de suplantación, auditoría de intentos, ajustes razonables, apelaciones y conservación de evidencias.
- Aprobación de rúbricas, consistencia entre calificadores y revisión periódica de validez y dificultad.

Los descriptores del MCER se actualizaron en el Companion Volume 2020 y abarcan más que gramática: recepción, producción, interacción, mediación e interacción en línea. La evaluación debe basarse en descriptores y evidencias, no solo en una equivalencia aproximada con puntajes de exámenes comerciales.

La preparación para IELTS/TOEFL no equivale a rendir ni aprobar esos exámenes. IELTS advierte que no existe correspondencia exacta uno a uno entre sus bandas y niveles MCER. ETS actualizó la escala TOEFL iBT a 1–6 para pruebas desde el 21 de enero de 2026; los materiales que usen la escala anterior deben revisarse antes de publicarse.

## 7. Bloqueos para activar una certificación con reconocimiento oficial

| Bloqueo | Estado al 12 de diciembre de 2026 |
|---|---|
| Naturaleza jurídica y reconocimiento del titular de la oferta | No verificado con documentos institucionales |
| Licencia IETDH, reconocimiento IES o ruta jurídica aplicable | No aportado/verificado |
| Registro vigente de cada programa ETDH, si esa es la ruta | No aportado/verificado |
| Certificaciones NTC 5555/5580, cuando sean exigibles | No aportadas/verificadas |
| Compatibilidad jurídica del nombre «Universidad del Oriente» con la ruta elegida | Pendiente de concepto/documentación |
| Adopción del currículo, descriptores MCER, reglas de evaluación y recuperación | Pendiente de acta institucional |
| Intensidad horaria y evidencias de horas reales | Las cifras de expediente son propuestas; no hay registro suficiente de horas impartidas |
| Contenido Moodle A1–C2 | 36 unidades y seis pilotos desplegados; revisión académica integral pendiente |
| Audios de Listening | Recursos sintéticos presentes; validación de contenido, calidad, accesibilidad y alineación pendiente |
| Writing | Actividades y rúbricas configuradas; calibración de calificadores y prueba independiente pendientes |
| Speaking | Auto-práctica sin carga de voz y evaluación final prevista con observación en vivo; prueba real con docente y estudiante pendiente |
| Validez externa MCER | No demostrada; no hay validación independiente de instrumentos ni evidencia de resultados |
| Identidad y participación en evaluaciones | No hay prueba de supervisión/identificación en un examen de estudiante ordinario |
| Docentes y evaluadores | Perfiles, autorizaciones y calibración no aportados |
| Dominio institucional .edu.co y requisitos de modalidad virtual ETDH | No acreditados en el expediente |
| Accesibilidad móvil/teclado y navegadores | Pruebas completas pendientes |
| Privacidad, conservación de datos y procedimiento de consentimiento | Aprobación institucional pendiente; las páginas de práctica Speaking no recogen voz |
| SMTP y notificaciones de certificados | Correo deshabilitado; descarga manual únicamente |
| Restauración real de respaldos | Hay respaldo automatizado configurado, pero no consta un simulacro de restauración aprobado |
| Prueba end-to-end con estudiantes y docentes independientes | Pendiente; el usuario admin matriculado con rol estudiante no sirve como cuenta de prueba ordinaria |


## 8. Condición de liberación

No se activará la emisión automática de certificados hasta que:

1. Se verifique formalmente la entidad titular y su ruta legal (IES o IETDH).
2. Se comprueben licencia/reconocimiento, registro del programa y certificación de calidad exigibles.
3. El plan de estudios, duración, personal, evaluación y modalidad virtual sean aprobados por la autoridad competente.
4. Los seis niveles estén completos, revisados y probados con las cuatro habilidades y evidencias calificadas.
5. Se pruebe el flujo completo de estudiante: ingreso, matrícula, diagnóstico, estudio, tutoría, evaluación, apelación, aprobación y cierre.
6. La credencial tenga identificador único, datos legales del proveedor y programa, nivel MCER realmente evaluado, intensidad horaria demostrable, fechas, firmante autorizado, QR/verificación pública y mecanismo de revocación.

Hasta entonces, Moodle puede servir para estudiar y practicar, pero el documento que genere no se presentará como certificado oficial, acreditación universitaria, certificación IELTS/TOEFL ni prueba externa de dominio.

## Fuentes oficiales y técnicas consultadas

- MEN — [Creación de instituciones y programas ETDH](https://www.mineducacion.gov.co/portal/micrositios-superior/Educacion-para-el-Trabajo-y-el-Desarrollo-Humano/Educacion-para-el-Trabajo-y-el-Desarrollo-Humano/410733:Creacion-de-instituciones-y-programas).
- MEN — [Resolución 015177 de 2022, metodología a distancia/virtual ETDH](https://www.mineducacion.gov.co/1780/articles-411575_pdf.pdf).
- MEN — [Sistema de Calidad ETDH y normas NTC 5555/5580](https://www.mineducacion.gov.co/portal/micrositios-superior/Educacion-para-el-Trabajo-y-el-Desarrollo-Humano/Sistema-de-Calidad/).
- Función Pública — [Ley 1651 de 2013, artículo 6](https://www.funcionpublica.gov.co/eva/gestornormativo/norma_pdf.php?i=53770).
- Función Pública — [Ley 30 de 1992](https://www.funcionpublica.gov.co/eva/gestornormativo/norma.php?i=253).
- MEN — [SNIES, consulta de instituciones de educación superior](https://hecaa.mineducacion.gov.co/consultaspublicas/ies).
- MEN — [SIET, consulta de instituciones ETDH](https://siet.mineducacion.gov.co/consultasiet/institucion/index.jsp).
- Cambridge English — [Horas de aprendizaje guiado (actualización 9 de diciembre de 2026)](https://support.cambridgeenglish.org/hc/es-419/articles/202838506-Horas-de-aprendizaje-guiado).
- Council of Europe — [CEFR descriptors and Companion Volume](https://www.coe.int/en/web/common-european-framework-reference-languages/cefr-descriptors).
- IELTS — [IELTS and the CEFR](https://ielts.org/organisations/ielts-for-organisations/compare-ielts/ielts-and-the-cefr).
- ETS — [TOEFL iBT score scale 1–6](https://www.ets.org/toefl/institutions/ibt/score-scale-update.html.html).


## 9. Actualización jurídica y curricular — 11 de diciembre de 2026

Esta sección complementa la revisión previa con el Decreto 923 de 2024, la Resolución MEN 015177 de 2022 y fuentes oficiales adicionales.

### 9.1 Denominación, registro y certificado
- Para programas ETDH de formación académica, el Decreto 923 de 2024 fija una duración mínima de 160 horas por cada programa que se registre.
- La denominación debe anteponer «Conocimientos Académicos en ...».
- La Guía 29 identifica el Certificado de Conocimientos Académicos como el que se otorga al culminar satisfactoriamente un programa de formación académica debidamente registrado.
- El certificado no es título universitario ni resultado IELTS, TOEFL o Cambridge.

### 9.2 Seis programas independientes propuestos
La matriz previa UMI_Matriz_Intensidad_ETDH_v1.csv propone ENG-A1 a ENG-C2 como programas independientes de 180, 180, 180, 200, 200 y 220 horas, todos PENDIENTES. La suma es 1.160 horas. Es una propuesta, no aprobación, licencia o registro.

Si se adopta ETDH a distancia con estrategia virtual, 80% de esas intensidades equivaldría aritméticamente a 144, 144, 144, 160, 160 y 176 horas virtuales. No prueba que se impartieran ni que la Secretaría acepte el plan.

### 9.3 Incompatibilidad temporal
La ruta fuente de 41 semanas, cinco días por semana y 30–60 minutos diarios equivale a 102,5–205 horas. No es compatible con 1.160 horas en 41 semanas: se requerirían unas 28,3 horas por semana. Debe recalcularse la duración y la distribución.

Cambridge English publica horas acumuladas orientativas desde principiante: A1 90–100, A2 180–200, B1 350–400, B2 500–600, C1 700–800 y C2 1.000–1.200. Son referencias pedagógicas, no mínimos legales.

### 9.4 Nombre institucional y ruta IES/ETDH
El MEN establece que el nombre propuesto para una IETDH no puede usar nombres o siglas de educación superior. «Universidad del Oriente» requiere verificación jurídica antes de escoger la ruta ETDH. Si el titular ya es una IES reconocida, debe acreditarse con código SNIES, acto de reconocimiento y estatutos. El Decreto 923 permite a las IES ofrecer ETDH conforme a sus estatutos, con registro previo de cada programa.

No se ha aportado esa documentación al expediente; el reconocimiento o licencia sigue No verificado. Tampoco se concluye que no exista por falta de documentos en el repositorio.

### 9.5 Estado Moodle actualizado — 12 de diciembre de 2026
La producción ya contiene seis cursos piloto técnicos A1–C2 y 36 unidades. Cada nivel dispone de cuestionarios de unidad, tareas Writing revisables, páginas Speaking de práctica oral sin carga de voz y una evaluación final con tareas abiertas sujetas a revisión docente. Los registros más recientes de Railway muestran los constructores de los seis cursos ejecutados y sus checks de integridad aprobados.

Este despliegue amplía el piloto A1 descrito en la primera revisión, pero no acredita que estén importadas todas las 1.050 actividades fuente ni que las pruebas hayan sido validadas externamente. Tampoco reemplaza la aprobación curricular, los docentes idóneos, el QA con cuentas ordinarias ni el registro legal de los programas.

### 9.6 Fuentes oficiales añadidas
- Decreto 923 de 2024: https://www.funcionpublica.gov.co/eva/gestornormativo/norma_pdf.php?i=245116
- Resolución MEN 015177 de 2022: https://sidn.ramajudicial.gov.co/SIDN/NORMATIVA/TEXTOS_COMPLETOS/8_RESOLUCIONES/RESOLUCIONES%202022/MEN%20Resolución%20015177%20de%202022%20(Programas%20del%20Servicio%20de%20Educacion%20para%20el%20Trabajo%20y%20el%20Desarrollo%20Humano).pdf
- MEN — creación ETDH: https://www.mineducacion.gov.co/portal/micrositios-superior/Educacion-para-el-Trabajo-y-el-Desarrollo-Humano/Educacion-para-el-Trabajo-y-el-Desarrollo-Humano/410733:Creacion-de-instituciones-y-programas
- MEN — Sistema de Calidad ETDH: https://www.mineducacion.gov.co/portal/micrositios-superior/Educacion-para-el-Trabajo-y-el-Desarrollo-Humano/Sistema-de-Calidad/
- MEN — Guía 29: https://www.mineducacion.gov.co/1621/articles-237704_Guia29.pdf
- Cambridge English — horas guiadas: https://support.cambridgeenglish.org/hc/es-419/articles/202838506-Horas-de-aprendizaje-guiado
- Secretaría de Educación de Medellín — registro ETDH: https://www.medellin.edu.co/wp-content/uploads/2025/06/REGISTRO-O-RENOVACION-DE-PROGRAMAS-EDUCACION-PARA-EL-TRABAJO-Y-EL-DESARROLLO-HUMANO.pdf


## 10. Verificación técnica de producción — 12 de diciembre de 2026, 17:03 UTC

El commit desplegado en producción es `f45f88f1d277e8c5862cf8f4ba2d195f59f7e017`, con despliegue Railway `f99c2297-32bd-48d8-8027-cfae7b2b0feb` en estado SUCCESS. Moodle y PostgreSQL aparecen online, sin advertencias ni alertas críticas activas y sin trabajo pendiente de despliegue. Railway conserva dos intentos de construcción fallidos anteriores en la ventana reciente; el despliegue activo es el exitoso posterior.

Los registros de arranque confirman:
- A1: seis cuestionarios de unidad de 12 preguntas, repaso formativo de 20 preguntas y evaluación de logro de 15 preguntas; Writing final CMID 103 y Speaking observado CMID 104; integridad de la evaluación de logro 25/25.
- A2: seis cuestionarios de unidad, examen objetivo final de 15 preguntas, Writing final CMID 132 y Speaking final CMID 133; integridad 91/91.
- B1: seis cuestionarios de unidad, examen objetivo final de 15 preguntas, Writing final CMID 161 y Speaking final CMID 162; integridad 91/91.
- B2: seis cuestionarios de unidad, examen objetivo final de 15 preguntas, Writing final CMID 190 y Speaking final CMID 191; integridad 93/93.
- C1: integridad 92/92 y actividades finales configuradas.
- C2: integridad 92/92 y actividades finales configuradas.
- Los seis niveles tienen actividad de certificado y aprobación académica manual. Los CMID de aprobación son A1 256, A2 257, B1 258, B2 259, C1 260 y C2 261. Los registros muestran verificación pública habilitada y correo deshabilitado.
- Los controles de progresión están aplicados a los seis niveles: ALL para finalización, cuestionarios de unidad 70%, examen objetivo de nivel 75%, tareas abiertas 11,2/16 y un intento para el examen final.

Los valores «creados = 0» en algunos constructores indican que los objetos ya existían y se conservaron de forma idempotente; no significan que los cursos estén vacíos. Los registros de arranque no sustituyen una prueba visual y funcional con una cuenta independiente de estudiante y otra de docente. El certificado no debe considerarse emitido, oficial ni equivalente a una certificación externa.

Fuente de evidencia: estado de Railway, registro de arranque del despliegue indicado, constructores `udo-english-a1.php` a `udo-english-c2.php`, `udo-english-certification-quality.php` y `udo-english-certificates.php`.

## 11. Resultado de auditoría estructural de los bancos GIFT A1 — 11 de diciembre de 2026

Se analizaron los GIFT consolidados: práctica 270 (235 MCQ y 35 respuestas cortas) y evaluación objetiva 120 (20 por unidad). Se identificaron 390 IDs únicos, sin colisiones entre bancos. Las 235 preguntas MCQ de práctica y las 120 del banco final tienen exactamente una opción marcada como correcta. Esto es una comprobación estructural, no una revisión semántica ni importación de Moodle.

Se hallaron dos discrepancias de paquete: A1.1 CSV indica 40 mientras LEEME/GIFT confirman 50; A1.3 LEEME pide un cuestionario de práctica de 30 preguntas pero el CSV no incluye actividad explícita. Los LEEME sugieren 80% para algunos objetivos de unidad, mientras que la fuente curricular/QA tiene 70% cerrado + tareas abiertas; requiere conciliación académica. Los 120 reactivos finales son pruebas objetivas por unidad, no el examen de logro A1 de cuatro destrezas. Los ZIP individuales no contienen MP3/WAV/video/imagen. El banco consolidado debe importarse una sola vez; no junto con los GIFT individuales.

El informe detallado está en `docs/auditoria-bancos-gift-a1-udo.md`; las solicitudes de corrección están en `docs/solicitudes-correccion-paquetes-a1-udo.csv`. Los bancos no se modificaron ni importaron a producción.
## 12. Validación GIFT multilínea y categorías A1 — 11 de diciembre de 2026

Una segunda lectura de los bancos GIFT comprobó los bloques completos en formato multilínea: 270 de práctica y 120 de evaluación; cero IDs duplicados y cero anomalías en apertura/cierre de llaves. Se verificó que las 12 categorías existen y contienen las cantidades por unidad esperadas: práctica 50/60/30/50/40/40 y evaluación final 20 por cada unidad.

Un recuento bruto del carácter '=' no es equivalente a contar respuestas correctas, ya que GIFT permite alternativas aceptadas en preguntas cortas y el texto de retroalimentación puede incluir ese signo. Los reactivos MCQ presentan un único marcador de respuesta correcta en la estructura revisada. La revisión semántica humana y la importación real siguen pendientes.

Informe técnico: `docs/auditoria-bancos-gift-a1-udo.md`.

## 13. Comprobación operativa adicional — 12 de diciembre de 2026

La revisión de observabilidad y del despliegue activo se documenta en `docs/anexo-revision-operativa-produccion-2026-12-12.md`.

Hallazgos:
- Moodle y PostgreSQL están Online, con una réplica activa cada uno y sin advertencias ni notificaciones críticas activas en la lectura de Railway.
- El despliegue Moodle activo está SUCCESS y no tiene cambios pendientes.
- La comprobación de sintaxis PHP del despliegue activo pasó para los 13 scripts UDO personalizados, config.php y la versión del plugin Custom Certificate.
- Los controles de integridad de los seis constructores siguen registrados como aprobados; no sustituyen las pruebas con usuarios ordinarios.
- Las métricas de las últimas 24 horas no muestran presión de memoria o disco en la carga observada; no demuestran capacidad para alta concurrencia.
- En logs HTTP existen respuestas 404, 499 y un grupo breve de 503 en el periodo consultado. No se atribuye una causa sin una reproducción funcional.
- El bucket Backups está live y el código incluye una rutina de respaldo nocturno a S3. Los valores de S3_BUCKET y credenciales están redactados; no se encontró evidencia de un objeto de backup ni de una restauración completada. Los backups nativos de los volúmenes Railway aparecen vacíos.

**Conclusión operativa:** infraestructura activa y construcción técnica comprobada; respaldo real y recuperación siguen No verificados; pruebas end-to-end con estudiante/docente permanecen Not run.

## 14. Revisión de requisitos oficiales y consecuencia para UDO — 12 de diciembre de 2026

La consulta de fuentes oficiales colombianas confirma estos puntos para la ruta ETDH, si esa llega a ser la ruta institucional aplicable:

1. El Decreto 923 de 2024 establece una duración mínima de 160 horas para cada programa de formación académica que se registre y exige anteponer a su denominación la expresión «Conocimientos Académicos en ...». Las intensidades heredadas A1–C2 (180–220 horas) superan ese mínimo solo en el cálculo; siguen siendo propuestas sin aprobación institucional ni evidencia de horas impartidas.
2. El MEN señala que el nombre propuesto para una institución ETDH no puede utilizar nombres o siglas de educación superior. Por tanto, la denominación «Universidad del Oriente» representa un riesgo de compatibilidad si la ruta escogida fuera crear una IETDH. No cambiar el nombre legal ni afirmar que es admisible sin resolver primero si existe una IES reconocida o cuál será el titular legal de la oferta.
3. La Resolución MEN 015177 de 2022 exige, para ETDH a distancia con estrategia de educación virtual, un mínimo de 80% de contenido virtual en el plan de estudios. La metodología presupone trabajo autónomo acompañado de sesiones grupales y tutorías con horas docentes; no se cumple simplemente por alojar archivos en Moodle.
4. Para esa modalidad, la Resolución 015177 exige portal institucional propio bajo dominio .edu.co, infraestructura y plataformas sin publicidad de terceros, docentes idóneos, evaluación y verificación de identidad y participación, contenidos/licencias adecuados y soporte técnico, académico y administrativo. El dominio actual de Railway (*.up.railway.app) no acredita ese requisito.
5. El artículo 7 de la Resolución 015177 dispone que la institución ETDH solo puede publicitar y ofrecer programas una vez obtenga su registro vigente. Por ello, los cursos actuales deben mantenerse como pilotos internos mientras no exista el acto aplicable.
6. El artículo 6 de la Ley 1651 de 2013 dispone que las instituciones ETDH que decidan ofrecer programas de idiomas deben obtener certificación de gestión de calidad de la institución y del programa. El MEN identifica NTC 5555 para sistemas de gestión de instituciones de formación para el trabajo y NTC 5580 para programas de idiomas. La ruta, el alcance y los organismos certificadores deben confirmarse con la autoridad y organismo competente.

Fuentes oficiales consultadas:
- Función Pública, Decreto 923 de 2024: https://www.funcionpublica.gov.co/eva/gestornormativo/norma.php?i=245116
- MEN, Creación de instituciones y programas ETDH: https://www.mineducacion.gov.co/portal/micrositios-superior/Educacion-para-el-Trabajo-y-el-Desarrollo-Humano/Educacion-para-el-Trabajo-y-el-Desarrollo-Humano/410733:Creacion-de-instituciones-y-programas
- MEN, Resolución 015177 de 2022: https://www.mineducacion.gov.co/1780/articles-411575_pdf.pdf
- Función Pública, Ley 1651 de 2013: https://www.funcionpublica.gov.co/eva/gestornormativo/norma_pdf.php?i=53770
- MEN, Sistema de Calidad ETDH: https://www.mineducacion.gov.co/portal/micrositios-superior/Educacion-para-el-Trabajo-y-el-Desarrollo-Humano/Sistema-de-Calidad/

Esta revisión documental no reemplaza concepto jurídico ni confirma que UDO sea una IES o IETDH. La ruta A (IES reconocida) y la ruta B (IETDH) siguen separadas y requieren documentos del titular legal. No se debe presentar como hecho el reconocimiento de la institución, el registro de programa o una certificación de calidad no aportada.


## 15. Cotejo del currículo fuente y los paquetes Moodle — 12 de diciembre de 2026

El manual maestro integrado `CURSO_COMPLETO_IELTS_TOEFL_A1-C2.md` sí contiene los seis niveles y las 36 unidades. El expediente de trazabilidad (línea base del 7 de diciembre; espacio compartido consultado) identifica 18 paquetes individuales de liberación completos y hash-verificados: B2.1–B2.6, C1.1–C1.6 y C2.1–C2.6. Los 18 paquetes individuales A1/A2/B1 no estaban localizados en ese espacio, aunque algunos README de A1 sí aparecen sueltos. El hallazgo es ausencia de paquetes/manifestaciones de liberación por unidad, no ausencia del currículo textual base.

La línea base registra 189 comprobaciones SHA-256 aprobadas sin mismatch, pero cero importaciones Moodle de paquetes fuente confirmadas en esa fecha. La revisión Railway del 12 de diciembre confirma que los constructores personalizados sí crearon los seis cursos piloto; no demuestra que se hayan importado los recursos, cuestionarios, guías y rúbricas originales. La documentación de implementación indica que GIFT solo carga preguntas y no crea tareas, cuestionarios, rúbricas, secciones, restricciones ni libro de calificaciones.

Hay distintas capas de fuente: el manual maestro integrado contiene ejercicios por unidad; por ejemplo, A2.1 incluye 12 reactivos de práctica y el builder de A2 crea 12, aunque cambia formatos y la selección de algunos ítems. Los paquetes de distribución ampliados B2/C1/C2 suelen incluir bancos de 40 preguntas de práctica y pruebas de 20 por unidad. La diferencia debe resolverse mediante control de versiones y mapeo de reactivos, no interpretarse automáticamente como que el piloto omite todo el banco. La evaluación final desplegada de 15 preguntas por nivel es otro instrumento que debe cotejarse con la prueba de logro de fuente.

El mapeo candidato B2.1–B2.6 con U19–U24 requiere firma académica. B2.7–B2.10 están fuera de las 36 unidades numeradas y requieren clasificación. La matriz de audio C2 registra solo un MP3 final confirmado; cinco solicitudes sin resultado individual y 17 pistas no enviadas. El audio sintético de práctica actualmente presente no acredita que las pistas originales estén completas ni valida una evaluación de Listening.

El manual completo estima 22,4 horas de contenido guiado para 36 unidades. No debe confundirse con las 1.160 horas que proponen los expedientes de intensidad por nivel: estas últimas no están aprobadas ni acreditadas como horas impartidas. El anexo con detalle y secuencia segura de reconciliación es `docs/anexo-cotejo-curriculo-paquetes-36-unidades-2026-12-12.md`.


## 16. Jurisdicción territorial y trámites locales si la sede será Medellín — verificación 12 de diciembre de 2026

**No aplicar por defecto la circular departamental de Antioquia a una sede en Medellín.** La Circular K 2026090000265 de la Secretaría de Educación de Antioquia, fechada 9 de noviembre de 2026, está dirigida expresamente a los municipios NO certificados del departamento. Medellín es entidad territorial certificada en educación y cuenta con su propia Secretaría de Educación y procedimientos locales. La circular departamental puede servir como referencia de expedientes para los municipios no certificados, pero no se debe tratar como la autoridad de trámite de una sede situada en Medellín.

Si el titular y la sede principal de la institución ETDH se ubicarán en Medellín, las páginas oficiales vigentes de la Alcaldía identifican dos trámites separados:
- licencia de funcionamiento para instituciones privadas ETDH (publica tiempo estimado de 90 días hábiles y un conjunto de soportes institucionales, jurídicos y de inmueble);
- registro o renovación de cada programa ETDH (publica tiempo estimado de 30 días hábiles, prorrogables por el doble, y exige licencia vigente, PEI y visita de verificación, entre otros requisitos).

La página local de licencia enumera carta de solicitud, PEI, soporte de construcción/reconocimiento, uso del suelo educativo, identificación del representante legal, concepto sanitario, cumplimiento de seguridad, paz y salvo municipal y constitución/representación legal ante Cámara de Comercio. La página local del registro de programa pide carta, PEI y visita; estos requisitos publicados deben contrastarse con el Decreto 1075 de 2015, modificado por el Decreto 923 de 2024, y con la Resolución 015177 de 2022 para modalidad virtual.

**Control de actualización normativa:** el portal de trámites de Medellín todavía cita en algunos apartados el Decreto 4904 de 2009. No usar esas referencias aisladas como sustituto de la regulación nacional vigente. Solicitar a la Secretaría de Educación Distrital el formato/guía actualizado de PEI, denominación e intensidad para idiomas, y confirmar por escrito el checklist que están aplicando tras el Decreto 923 de 2024.

La Circular K 2026090000265 de Antioquia incluye modelos de registro por programa, denominación y proyección de horas para los municipios no certificados. Su fecha reciente no amplía su ámbito territorial. Si se prevé una sede en otro municipio de Antioquia, debe verificarse si el municipio está certificado: la autoridad competente puede ser la secretaría municipal certificada o la Secretaría de Educación de Antioquia según corresponda.

**Fuentes oficiales locales y nacionales:**
- MEN, relación de Entidades Territoriales Certificadas (incluye Medellín): https://www.mineducacion.gov.co/1780/articles-397374_recurso_6.pdf
- Alcaldía de Medellín, licencia ETDH: https://www.medellin.gov.co/es/tramites-y-servicios/licencia-de-funcionamiento-para-las-instituciones-particulares-que-ofrezcan-servicio-educativo-para-el-trabajo-y-el-desarrollo-humano/
- Alcaldía de Medellín, registro/renovación de programas ETDH: https://www.medellin.gov.co/es/tramites-y-servicios/registro-o-renovacion-de-programas-de-las-instituciones-promovidas-por-particulares-que-ofrezcan-el-servicio-educativo-para-el-trabajo-y-el-desarrollo-humano/
- Gobernación de Antioquia, Circular K 2026090000265 (9 de noviembre de 2026; municipios no certificados): https://www.seduca.gov.co/wp-content/uploads/2026/11/Circular-K2026090000265-orientaciones-y-procedimiento-para-la-obtencion-o-modificacion-de-la-licencia-de-funcionamiento-de-las-instituciones-de-educacion-para-el-trabajo-1.pdf
- Decreto 923 de 2024: https://www.funcionpublica.gov.co/eva/gestornormativo/norma.php?i=245116
- Resolución 015177 de 2022: https://www.mineducacion.gov.co/1780/articles-422777_recurso_1.pdf

La sede jurídica y académica exacta del titular aún no está acreditada en el expediente. Esta sección es condicional a que la sede principal se ubique en Medellín; no constituye concepto jurídico ni confirma elegibilidad de la persona jurídica.


## 17. Privacidad de la verificación pública de certificados — 12 de diciembre de 2026

La revisión del Dockerfile confirma que el plugin Custom Certificate está fijado al commit `0bb261441e65cb020e2361aea234482f0850409e`, cuyo `version.php` declara release 5.2.14 y requisito Moodle 5.2. El constructor UDO establece `verifyany=1` y `issueautomatically=1`; además, `udo-configure.php` fuerza `customcert/verifyallcertificates=1`. Por ello, los QR apuntan al verificador de contexto del sitio y cualquier persona que tenga un código válido puede consultar una coincidencia entre los certificados marcados para verificación, sin autenticarse.

El resultado estándar del plugin incluye nombre completo, enlace al perfil Moodle, nombre del curso y enlace al curso, nombre del certificado y fecha de expedición; si existe un elemento de expiración, también muestra esa fecha. La consulta no incluye nota, respuestas ni entregas en la vista estándar. Aun así, la salida vincula a una persona identificable con un curso y una fecha, por lo que la liberación pública exige una decisión formal de minimización, aviso de privacidad, base/autorización aplicable, controles contra enumeración y abuso, y procedimiento de revocación/corrección.

**Bloqueo:** no liberar QR ni expedir certificados a estudiantes reales con la política actual hasta que E2E-13 se ejecute en un navegador anónimo con datos ficticios y la autoridad institucional apruebe qué atributos deben exponerse. No se ha cambiado `verifyany` ni ningún ajuste del certificado en producción. Véase `docs/anexo-privacidad-verificacion-certificados-2026-12-12.md`.


## 18. Auditoría ampliada de calificación, controles de certificado y medios — 12 de diciembre de 2026

La revisión estática de los constructores, el código de aprobación y los scripts de medios, más una lectura de logs Railway del despliegue, añadió los siguientes hallazgos que deben leerse junto con las secciones anteriores:

### 18.1 Umbrales efectivos distintos de los anunciados

| Instrumento | Configuración nominal | Escala Moodle observada en código | Resultado efectivo |
|---|---:|---|---:|
| Quiz de unidad (36) | 70/100 | 12 preguntas de igual peso | Necesita 9/12 = 75% |
| Examen objetivo final (A1–C2) | 75/100 | 15 preguntas de igual peso | Necesita 12/15 = 80% |
| Writing/Speaking por rúbrica | 11,2/16 = 70% | 4 criterios, cada uno 0–4; total entero | Necesita 12/16 = 75% |

La conversión exacta debe confirmarse por E2E-17, E2E-23 y E2E-24 en un entorno aislado, pero la estructura del constructor y las escalas hacen que esos sean los primeros resultados posibles que superan los cortes actuales. Es obligatorio armonizar política, instrucciones y reglas Moodle antes de usar las actividades para aprobar estudiantes.

Las rúbricas están declaradas como piloto/formativas pendientes de ratificación, mientras la capa común las usa como barrera obligatoria para completar el curso. Se necesita una decisión académica formal que defina su carácter, descriptores, corte, calibración y apelación.

### 18.2 Evaluación y autorización de certificado

- Speaking final es una tarea offline y el requisito Moodle se satisface con la nota. La instrucción pide registro de fecha, duración, evaluador y rúbrica, pero el configurador no valida que el comentario/ficha exista ni que esos campos estén completos (E2E-18).
- La marca administrativa de aprobación del certificado 100/100 está oculta, con peso cero y condicionada a todos los requisitos. Sin embargo, el código no crea un rol revisor ni restringe `mod/assign:grade` al aprobador institucional; el permiso estándar de Moodle se concede por defecto a Manager, Teacher y Non-editing teacher. La actividad de control se crea visible en la página del curso, aunque el grade item esté oculto. Se requiere mínimo privilegio, separación de funciones y E2E-31.
- Moodle tiene informe Grade history, pero puede deshabilitarse o conservarse solo por un periodo limitado; la configuración efectiva y retención del campus no están verificadas. No se debe presumir auditoría suficiente de aprobaciones/revocaciones.
- El configurador refresca el resumen y la guía de cada nivel para indicar certificado interno de finalización, sin equivalencia MCER/IELTS/TOEFL. La lectura visual de ese texto como alumno aún está pendiente.

### 18.3 Seguridad y validez de la evaluación

- Los exámenes objetivos finales tienen 15 reactivos fijos por nivel y barajan opciones, pero no preguntas ni formas paralelas. Se requiere banco, blueprint, equivalencia y control de exposición (E2E-19).
- C1 y C2 etiquetan Q15 (interpretación de tablas/gráficos) como Language use, aunque depende del material de Reading; Q15 debe clasificarse en blueprint/rotulación de forma coherente (E2E-26).
- En C2 el pasaje de Reading se inserta en Q06 aunque Q05 ya pregunta “According to the reading”; el material está en la misma página, pero el orden debe corregirse (E2E-25).
- Los quizzes de unidad tienen corte nominal 70/100, pero su primer resultado aprobatorio bajo 12 pesos iguales es 9/12 = 75%; el examen final 75/100 se comporta como 80% bajo 15 pesos iguales. Esto puede sorprender al alumno y no debe ocultarse en la política.
- Writing y Speaking finales son evaluación por etapas: el quiz objetivo sí tiene `timelimit`; Writing tiene fechas/ventanas en cero y Speaking es offline. Las duraciones de Writing/Speaking son orientativas, no cronómetros técnicos. Debe decidirse entre comunicarlo como proceso en etapas o definir ventanas supervisadas accesibles (E2E-30).
- El Writing C1/C2 pide 200+ palabras en 12 minutos y B2 120–150 en 12 minutos. Se necesita piloto de factibilidad y equidad antes de ratificar (E2E-29).

### 18.4 Medios y correspondencia con fuentes

- Los seis scripts locales producen 36 MP3 de unidad más 10 de Listening final con `espeak-ng` y `ffmpeg`, sin API comercial detectada. Son voces sintéticas, no grabaciones externas ni acreditación de variedad de acentos.
- A1 coincide en texto visible/guion de audio 6/6; A2 coincide en contenido salvo etiquetas de turno. Hay discrepancias de transcripción frente al guion MP3 en B1 U14/U16/U17/U18, B2 U20/U22/U23, C1 U27 y C2 U31. Se requiere una versión canónica por unidad y sincronización palabra por palabra para accesibilidad (E2E-28).
- El cotejo estático de los diez guiones finales de Listening y las claves revisadas no detectó discordancias; esto no acredita reproducción, calidad acústica o experiencia real desde rol estudiante (E2E-16).

### 18.5 Corrección puntual con evidencia de logs

B2.4 Q11 tenía riesgo de respuesta ambigua. La historia de logs registra dos intentos correctivos detenidos con HOLD sin editar, una ejecución posterior que informa cuatro respuestas enlazadas, exactamente una correcta y cero intentos existentes, y cuatro ejecuciones posteriores que la reconocen como “already corrected”. El defecto puntual está **corregido en el build actual**, pendiente confirmar la vista/calificación del estudiante con E2E-32. No valida los otros reactivos B2.

### 18.6 Infraestructura, seguridad y recuperación

- `/healthz` es un archivo estático servido por Apache; su HTTP 200 no comprueba PHP/Moodle, PostgreSQL, sesión ni apertura de cursos.
- HTTPS/proxy y separación de DocumentRoot/config/moodledata se observan en configuración. Cookies seguras, HTTPOnly/SameSite, política de contraseñas, roles/capacidades, cURL denylist y el reporte Security checks siguen sin lectura efectiva (E2E-21).
- El backup toma primero PostgreSQL y después moodledata mientras Moodle puede seguir escribiendo; no se acredita una captura consistente. El restaurador reemplaza el esquema y los datos, sin checksum integral previo ni rollback conjunto. Bucket presente no equivale a copia/restauración válida (E2E-20).
- Moodle 5.2.6 sigue dentro de soporte al corte y es el patch 5.2 más reciente; Moodle 5.3 LTS ofrece una ventana de seguridad más larga. No se actualizará a 5.3 sin staging, plugin Custom Certificate de la rama correspondiente, prueba de plantillas/QR y rollback real (E2E-22).

### 18.7 Expediente de aceptación

El protocolo consolidado contiene **32 pruebas E2E consecutivas (E2E-01 a E2E-32)**. Los casos no ejecutados en entorno aislado con estudiantes/docentes ficticios permanecen **Not run**; no se convierten en Pass por la existencia de logs del constructor o por la disponibilidad de Moodle. Los anexos individuales y riesgos/decisiones en la PR #36 registran los criterios y controles.

**Dictamen no cambia:** el piloto es técnicamente más completo y el despliegue está operativo, pero no está listo para abrir como programa certificado ni expedir credenciales a estudiantes reales. Las puertas legal, académica, privacidad, permisos, equivalencia de evaluación, reconciliación curricular y aceptación end-to-end continúan abiertas.


## 19. Claves automáticas y retroalimentación — 12 de diciembre de 2026

La lectura del exportador GIFT compartido encontró que el tipo shortanswer marca como correctas todas las entradas de options e ignora el índice correct. Esto produce al menos un defecto claro: A2 U11 “I ___ this week. I'm on holiday.” declara am not working como clave, pero también puede aceptar distractores incorrectos (don't working, not work, doesn't work). A1 final Q02 puede aceptar la variante sin artículo “next to library”. Se encontró además una ambigüedad de pregunta de respuesta única en C1 U02 Q12: tanto “It was the shareholders that approved the merger” como “It was the shareholders who approved the merger yesterday” son it-clefts gramaticales. Se requiere distinguir respuestas aceptadas de distractores en el modelo de datos y revisar el reactivo C1. También hay feedback editorial deficiente (“They takes…” A2 U12 y “Machine means machine” B1 U17). Los anexos E2E-33/E2E-34 definen las pruebas en staging. Ningún banco se modificó en producción.


## 20. Navegación y desbloqueo de unidades — 12 de diciembre de 2026

El cotejo estático de los seis constructores confirma que la página y el quiz de cada unidad posterior requieren completar el quiz y Writing de la unidad anterior; el Writing de la unidad actual se desbloquea después de su quiz. La capa común establece finalización de Writing por calificación docente, no por mera entrega, y agregación ALL para terminar el curso. A1 añade su repaso formativo de 20 preguntas como prerrequisito del examen objetivo final; A2–C2 esperan los seis quizzes y las seis tareas Writing. Las páginas Speaking autónomo son Page no calificadas, sin carga de voz, fuera de ALL y sin la misma restricción secuencial; deben etiquetarse como práctica opcional o restringirse conforme a decisión institucional. La navegación real con cuenta estudiante ordinaria continúa Not run; E2E-35 define esa prueba.


## 21. Ambigüedad adicional en distractores y variantes de inglés — 12 de diciembre de 2026

La auditoría del lenguaje de los reactivos confirmó un defecto de respuesta corta y una ambigüedad clara de selección única:
- El exportador GIFT marca todas las opciones de shortanswer como correctas e ignora el índice de respuesta. A2 U11 puede aceptar tres distractores gramaticalmente incorrectos; A1 final Q02 puede aceptar “next to library” sin el artículo esperado.
- C1 U02 Q12 tiene dos opciones it-cleft gramaticalmente correctas aunque la pregunta exige una sola.
- La segunda pasada detectó dos casos dependientes de registro: A2 U11 de nuevo “I never am late” puede funcionar enfáticamente, aunque el orden neutral sea “I am never late”; C2 U01 “quite unique” puede funcionar como intensificador de un no-graduable en ciertos usos/guías. No se marcan como defectos definitivos sin una política editorial de registro.
- Hay feedback con errores de redacción: A2 U12 “They takes have…” y B1 U17 “Machine means machine”.

Se añadieron R-66 a R-71, DEC-64 a DEC-68 y E2E-33/E2E-34/E2E-36 al protocolo. El nuevo E2E-36 debe revisar los distractores de selección única bajo el registro objetivo, además de los casos concretos mencionados. No se cambiaron bancos ni cuestionarios en producción.


## 22. Validez de rúbrica y diferenciación C1/C2 — 12 de diciembre de 2026

La lectura de las seis rúbricas confirmó cuatro criterios con puntuaciones 0–4 y un gradepass total nominal de 11,2/16. No existen mínimos por criterio. En consecuencia, el perfil 4+4+4+0 totaliza 12/16 y puede completar el gate aunque un criterio esencial tenga puntuación cero. La institución debe decidir si desea un modelo compensatorio o mínimos por criterio/destreza; no se debe imponer un valor mínimo sin aprobación académica. E2E-37 probará perfiles de frontera.

También se compararon las tareas abiertas finales C1 y C2: ambas usan la misma consigna de Writing (bibliotecas públicas, mínimo 200 palabras, hedging, nominalización y cleft/inversión) y la misma consigna de Speaking (describir un servicio público local y discutir gasto/impuestos). Las rúbricas C1/C2 son distintas, pero las tareas visibles no exigen explícitamente una demanda adicional C2 de síntesis, matiz, interpretación de ambigüedad o respuesta a desafíos complejos. Puede ser un estímulo ancla intencional, pero la institución debe justificarlo y demostrar cómo el procedimiento permite discriminar ambos niveles. Se añaden R-72/R-73, DEC-69/DEC-70 y E2E-37/E2E-38.

No se cambió ninguna rúbrica, tarea, umbral, calificación o actividad de producción. La aceptación de estas decisiones sigue pendiente de Coordinación Académica y pilotaje.


## 23. Calibración de evaluadores — 12 de diciembre de 2026

Las rúbricas Writing/Speaking A1–C2 están definidas con cuatro criterios ordinales (0–4) y descriptores diferenciados por nivel. Sin embargo, el repositorio no contiene muestras ancla aprobadas, protocolo de doble calificación, medición de acuerdo entre evaluadores ni registro de moderación. Como esas rúbricas se utilizan en requisitos de progresión y certificado, la calibración no puede dejarse como una recomendación editorial. Se añade DEC-71/R-74 y E2E-39: muestras ancla por nivel/destreza, doble evaluación ciega, análisis del acuerdo por criterio/decisión y adjudicación de discrepancias. Estado: Not run.


## 24. Trazabilidad a descriptores oficiales MCER — 12 de diciembre de 2026

El Consejo de Europa mantiene descriptores ilustrativos por nivel y actividad; el Companion Volume 2020 amplía las escalas e incorpora descriptores nuevos de mediación e interacción en línea, además de actualizar competencias fonológicas y enriquecer niveles C. Las seis rúbricas UDO cubren partes de producción, pronunciación, fluidez/coherencia y rango lingüístico, pero no se encontró una matriz que relacione los descriptores oficiales seleccionados con cada tarea, evidencia, criterio de rúbrica y decisión A1–C2. Tampoco queda demostrado de forma sistemática cómo se evalúan adecuación sociolingüística, turn-taking, flexibilidad, reparación, mediación e interacción en línea. No es necesario ponderar todas las escalas por igual; sí se debe definir cuáles forman parte del perfil de egreso y demostrar que las declaradas tienen evidencia de evaluación. Se añaden DEC-72/R-75 y E2E-40; la alineación oficial/externa MCER permanece no demostrada.


## 25. Compensación entre bloques de Listening/Reading/Language use — 12 de diciembre de 2026

El examen objetivo de logro tiene 15 preguntas, pero la capa común de calidad configura una única nota total 0–100 y un único corte 75; no hay grade item ni mínimo por sección. Con preguntas iguales, 12/15=80% es el primer total aprobatorio. En los exámenes de tres bloques de cinco preguntas, el perfil 2/5 + 5/5 + 5/5 suma 12/15 y supera el gate actual, aunque una dimensión quede en 40%. La institución debe decidir si acepta esta compensación o define mínimos por bloque; el expediente no debe presentar un aprobado global como evidencia de dominio mínimo en cada componente sin esa política. E2E-41 añade los perfiles de frontera y la verificación del mapa de preguntas.


## 26. Robustez del exportador GIFT — 12 de diciembre de 2026

La lectura del exportador personalizado confirma que construye GIFT mediante concatenación directa y no escapa explícitamente el contenido de stems, opciones ni feedback. Moodle documenta que ~ = # { } : son caracteres de control del formato y que el contenido literal debe escaparse con barra inversa; el código core Moodle 5.2 hace una pre-sustitución de las secuencias que llegan escapadas. Algunos reactivos incluyen horas y signos en texto. No se ha demostrado que haya preguntas ya dañadas, porque el efecto depende de la posición y falta un round-trip real. Se añade R-77/DEC-74 y E2E-42 para probar fixtures, importación y comparación completa en staging. No se importaron bancos en producción.


### Inventario completo de respuestas cortas — 12 de diciembre de 2026

Se listaron 58 reactivos shortanswer: A1 unidades 0, A1 final 4, A2 15, B1 11, B2 11, C1 10 y C2 7. De ellos, 14 contienen múltiples cadenas en options. Varias son variantes válidas (nine/9, eighteen/18, twelve/12, sixty/60, fourteenth/14th, 3/three, 8/eight, 40/forty e isn't/is not); otras requieren evaluación de contexto. Dos grupos están claramente mal especificados: A2 U11 mezcla la clave “am not working” con tres distractores gramaticalmente incorrectos y A1 final Q02 incluye “next to library” como respuesta válida. El exportador GIFT marca cada entrada como correcta. E2E-33 se actualiza para inventariar y clasificar los 58 reactivos uno por uno, conservando equivalencias legítimas y retirando distractores.


## 27. Diagnóstico de entrada y progresión entre cursos — 12 de diciembre de 2026

El código mantiene matrícula manual, autorregistro deshabilitado y seis cursos visibles; no se encontró un placement test ni restricciones técnicas que encadenen la matrícula A1→A2→B1→B2→C1→C2. El procedimiento piloto sí indica que A1 es recomendado para principiantes y que la matrícula A2–C2 requiere decisión académica basada en evidencia del nivel previo. Ese procedimiento aún requiere aprobación institucional y no está validado con roles reales. E2E-43 comprobará diagnóstico/ubicación, evidencia, responsable, registro de decisión y ausencia de saltos arbitrarios. La matrícula del administrador en rol estudiante no constituye prueba de este flujo.


## 28. Desalineación de preguntas C1 U25 y duplicación B1/B2 — 12 de diciembre de 2026

La comparación de 432 reactivos detectó seis grupos de stem repetidos. La mayoría son plantillas genéricas con contenidos distintos. Se confirmó un desajuste de fuente: C1 U25 Q09/Q10 pregunta por visitor centre y recycling workshop de Greenfield Eco-Park, pero el material de la unidad C1 es el diálogo sobre cerrar Harbour Street y la lectura sobre la autopista de Corvane. El guion C1 U25 no menciona el mapa ni esos lugares. Las preguntas Q09/Q10 parecen copiadas de B2 U19, donde sí existe el audio Greenfield. Esto puede penalizar al estudiante por información ajena al material asignado; se añade DEC-76/R-79 y E2E-44.

También hay una pregunta idéntica sobre el uso de told en B1 U18 y B2 U23. Podría ser refuerzo espiral, pero requiere justificar la repetición o añadir demanda más avanzada en B2. Se añade DEC-77/R-80. La matriz pregunta→objetivo→fuente→clave→feedback debe completarse para las 36 unidades. No se corrigió el banco activo.


### Desajuste adicional B1 U15 Q10

El reactivo True/False B1 U15 Q10 afirma que la propiedad de computadores cayó de 2010 a 2025; la clave es True y el feedback indica 55%→45%. La página solo tiene ejemplos genéricos de tendencia y no presenta esa serie numérica; el diálogo de Listening trata de un teléfono. El alumno no puede comprobar el periodo/valores que justifican la explicación. Se añade DEC-78/R-81 a E2E-44: restaurar la tabla/gráfico si existe en la fuente aprobada o reescribir el reactivo con datos visibles.


## 29. La lección de la unidad no está aplicada como prerrequisito del quiz — 12 de diciembre de 2026

Los constructores crean las páginas de unidad con finalización “vista”, y la guía del alumno indica leer objetivos/gramática y escuchar/leer el material antes del quiz. Sin embargo, el helper de creación de cuestionarios no añade una condición de disponibilidad que exija haber visto la página de la misma unidad. Por tanto, un alumno puede abrir el quiz directamente; la página no cuenta como requisito en ALL. La institución debe decidir si el contenido es obligatorio o una ruta recomendada y alinear guía/controles. Se añade DEC-79/R-82 y E2E-45.


## 30. Intento único y recuperación extraordinaria — 12 de diciembre de 2026

La capa común de calidad fija un solo intento para el examen objetivo final de A1–C2, oculta feedback y claves hasta el momento definido y no configura un flujo de recuperación o reintento justificado. Moodle puede ofrecer herramientas administrativas de override según roles/capacidades, pero los constructores no definen quién autoriza, las causales, una forma equivalente o la trazabilidad de la excepción. Se requiere política institucional para fallos técnicos, enfermedad, ajustes razonables, apelación y reintentos extraordinarios antes de usar el examen como bloqueo de progresión/certificado. Se añade DEC-80/R-83 y E2E-46.


## 31. Resultado estructural de los 522 reactivos — 12 de diciembre de 2026

El análisis estático parseó los 432 reactivos de unidad y los 90 reactivos objetivos finales de A1–C2. No se encontraron errores sintácticos de arrays, índices de clave fuera de rango, stems vacíos ni explicaciones vacías. Los tipos MCQ/shortanswer/truefalse presentan estructuras compatibles con los constructores. Este resultado es favorable a la integridad del código, pero no valida la calidad semántica: continúan defectos de shortanswer, ambigüedad C1, preguntas fuera de contexto C1/B1 y la falta de importación round-trip. E2E-33/E2E-34/E2E-42 siguen Not run.


### Clasificación preliminar de los 58 shortanswer

La revisión individual de las variantes múltiples confirma que muchas son legítimas: numerales en cifra/palabra, forma contraída/no contraída, respuesta breve/cláusula causal y ordinal escrito/abreviado. La variante beach/shore necesita decisión editorial por equivalencia contextual. Dos casos requieren corrección: A1 final Q02 acepta “next to library” sin artículo y A2 U11 marca tres distractores gramaticalmente incorrectos como respuestas. No se deben eliminar las variantes legítimas al reparar el exportador; E2E-33 exige clasificar los 58 reactivos y separar accepted_answers de distractors.


### Desajuste C2 U32 Q06–Q08

El cuestionario C2 U32 (Health, mind and society) incluye tres preguntas sobre una encuesta de alfabetización mediática que pertenece a C1 U27: confianza en historias compartidas, más del 70% que no busca la fuente original y muestra compuesta solo por estudiantes de primer año. La página C2 U32 trata de bienestar, apoyo entre pares y aislamiento social; sus recursos no contienen esos datos. Se añaden DEC-81/R-84 a E2E-44; las tres preguntas deben sustituirse o justificarse con una fuente C2 aprobada.


### Resultado de comparación de feedback/duplicación

La búsqueda exacta de feedback en los 432 reactivos encontró cuatro grupos repetidos: A1 regla de “an” (repaso), A2 present continuous (repaso), B1/B2 reported speech (duplicado exacto pendiente de decisión) y B2/C1 Greenfield visitor centre (desalineación confirmada). C2 U32 Q06–Q08 no comparte siempre el mismo texto literal, pero reproduce el contenido de encuesta de C1 U27 en una unidad de bienestar. No se detectó un gran bloque de feedback duplicado en todo el banco.


## 32. Ubicación de Writing por unidad y objetos preexistentes — 12 de diciembre de 2026

El código coloca las tareas Writing nuevas en las secciones 1–6: A1 usa la sección declarada en cada unitdata; A2–C2 pasan la clave de unidad 1–6 como sección al helper compartido. El helper usa `moduleinfo->section` en `add_moduleinfo()`. Las tareas finales se crean en sección 7. Sin embargo, cuando encuentra una tarea existente por idnumber no actualiza section/sequence; no hay prueba en esta auditoría que confirme la sección real de todas las actividades ya presentes en producción. E2E-47 exige un mapa CMID/idnumber/section/sequence por los seis cursos y comprobación visual con estudiante. No se movió ninguna actividad.


### Aclaración de ubicación de actividades

La inspección adicional de los helpers Speaking confirma la misma intención de ubicación: las prácticas Speaking A1–C2 se crean en la sección 1–6 de su unidad; las evaluaciones finales Writing/Speaking se crean en sección 7. No obstante, los helpers idempotentes no mueven una actividad preexistente cuando encuentran su idnumber, por lo que la ubicación real de los objetos históricos sigue pendiente de inspección CMID/section/sequence. E2E-47 cubre también Speaking práctica y evaluaciones finales. No se ha movido actividad alguna.


### Impacto adicional en Writing B1 U15

La entrega Writing B1 U15 ordena describir “fictional trend data from the lesson” con tres cifras exactas, pero la página no ofrece la serie numérica asociada. El desajuste de fuente afecta por tanto tanto Q10 como la tarea de producción escrita; se debe restaurar un conjunto de datos común y accesible para lesson/quiz/Writing. Se mantiene E2E-44.


### Fuente de datos ausente en Writing C1 U25

La tarea Writing de C1 U25 aporta los porcentajes car use 62→41%, public transport 24→27% y cycling 4→22% entre 2000 y 2025, pero una búsqueda del archivo completo del constructor solo encuentra estas cifras dentro del prompt de Writing. La página de la unidad, el diálogo sobre Harbour Street y la lectura de Corvane no presentan la tabla/gráfico. El estudiante puede repetir los valores escritos en la consigna, pero no analizar el gráfico visual ni la fuente anunciada. Se añaden DEC-83/R-86 a E2E-44: restaurar gráfico/tabla accesible o rediseñar el estímulo para incluir la fuente completa.


## 33. Marcado del inglés dentro de páginas con idioma predeterminado español — 12 de diciembre de 2026

El configurador fija el idioma predeterminado del campus en español (lang=es). Los seis constructores generan contenido bilingüe, pero la búsqueda estática no encontró atributos lang="en" en los diálogos, lecturas, ejemplos, tablas, preguntas/opciones/feedback, transcripciones ni tareas. Esto puede provocar que tecnologías de asistencia apliquen reglas de pronunciación españolas a fragmentos ingleses. WCAG 2.2 Success Criterion 3.1.2 (AA) exige que el idioma de cada pasaje/frase pueda determinarse programáticamente, salvo excepciones previstas. Se añade DEC-84/R-87 y E2E-48 para marcar fragmentos y verificar HTML servido/lector de pantalla. Estado: Not run; no se modificó el idioma ni el contenido del campus.


## 34. Ajustes razonables para Listening final — 12 de diciembre de 2026

Los cuestionarios finales A1–C2 incluyen audio pregrabado sin transcripción visible durante el intento. No se recomienda liberar la transcripción dentro del examen porque revelaría la información necesaria para medir Listening. W3C contempla que ciertas pruebas deben conservar una modalidad sensorial y que una alternativa no debe incluir las respuestas; aun así, el campus no contiene una política de ajuste razonable o alternativa equivalente para estudiantes con barreras auditivas/técnicas. Se añade DEC-85/R-88 y E2E-49 para definir una vía accesible, registrar solicitudes minimizando datos sensibles y permitir incidencias sin consumir injustamente el intento único.


El configurador activa también el selector de idioma (langmenu=1), por lo que el usuario puede tener interfaz inglesa. El marcado de idioma ausente afecta a las dos direcciones: inglés no marcado bajo contexto español y español no marcado bajo contexto inglés. La solución debe etiquetar ambas partes y probar perfiles es/en.


## 35. Accesibilidad del mapa de Listening B2 — 12 de diciembre de 2026

La pregunta Q03 del examen B2 utiliza un mapa espacial Northbridge insertado como tabla HTML con celdas td y posiciones visuales, sin encabezados, caption o descripción lineal. El audio aporta las funciones de cada habitación; el mapa aporta su ubicación. No se encontró una alternativa textual que exponga la geometría. Se recomienda describir solo la posición de Room 1–Room 5 y la entrada, sin indicar qué función corresponde a cada número; así se conserva el propósito del Listening. Se añade DEC-86/R-89 y E2E-50 para validar lector de pantalla, teclado y ausencia de revelación de respuestas.


### Resultado favorable de jerarquía y enlaces en HTML fuente

La lectura estática de los seis constructores encuentra H2/H3 sin saltos de jerarquía, ningún elemento `img` incrustado y ningún enlace vacío o genérico de “haz clic aquí”. El HTML final del tema y plugins, las etiquetas accesibles y el orden de foco de teclado siguen pendientes de E2E-48.


## 29. Desajustes adicionales de fuente B2 U24 y C2 U32 — 12 de diciembre de 2026

La segunda pasada confirmó dos problemas más:
- B2 U24 Q10/Q11 requieren un aviso de piscina y una política de recepción (cierre lunes 9–1 y hora límite 11 a.m.), pero la página incluye el recorrido por el puerto, un reading sobre turismo en Valdora y una tabla; el audio solo cubre el Old Harbour Heritage Walk. La unidad declara como objetivo leer un aviso cotidiano, pero el aviso requerido no está publicado en el contenido inspeccionado.
- C2 U32 Q06–Q08 preguntan por una encuesta sobre confianza en noticias compartidas, más de 70% que no consulta la fuente original y muestra limitada a estudiantes de primer año. Esos datos están en C1 U27 (media literacy), no en la unidad C2 U32 sobre bienestar y aislamiento. Los reactivos aparentan haber sido copiados sin actualizar su fuente.

Se registran DEC-78/R-81 y DEC-79/R-82, con E2E-52. Junto con C1 U25 Q09/Q10, quedan tres desajustes confirmados por cotejo con fuente; E2E-44/45 exigen matriz completa de pregunta→objetivo→fuente→clave→feedback para los 432 reactivos antes del release. No se ha modificado ningún banco en Moodle activo.


## 30. Calidad de True/False/Not Given — 12 de diciembre de 2026

La revisión dirigida de preguntas True/False/Not Given encontró que la mayoría de claves y feedback tienen respaldo directo en los pasajes o guiones. No se detectaron nuevas claves invertidas fuera de los desajustes de fuente ya registrados C1 U25/C2 U32. Se identificó un reactivo editorialmente débil en B1 U18: “Mr Adams is retired” se marca Not Given, pero Mr Adams no aparece en la lectura. Aunque la clasificación literal es Not Given, la pregunta se resuelve por detectar un personaje ajeno, no por distinguir información omitida sobre una persona presentada. Se añade DEC-80/R-83 y E2E-53 para exigir que los reactivos Not Given utilicen un referente del texto y que la afirmación no esté confirmada ni contradicha.


## 31. Clasificación de habilidades en los exámenes finales C1/C2 — 12 de diciembre de 2026

Se confirmó una contradicción de blueprint: en C1 el reading/tabla anexado en Q06 dice que sirve a Q6–Q8 y Q15; Q15 interpreta la tabla de biblioteca. No obstante el encabezado Language use insertado en Q09 pide responder Q9–Q15. En C2 la lectura/gráfico anexado en Q06 sirve a Q5–Q7 y Q15; Q15 interpreta la tabla estacional, pero el encabezado Language use desde Q08 pide responder Q8–Q15. Ambos Q15 son claramente Reading/data por contenido y fuente, por lo que están doblemente clasificados. Se añade DEC-81/R-84 y E2E-54. B2 tiene división consistente Q1–5/Q6–8/Q9–15 (5/3/7), distinta de la distribución 5/5/5 de A1/A2/B1; el blueprint académico debe ratificar ese peso relativo. El scoring sigue siendo un total global sin subnotas por habilidad (DEC-73/R-76).


## 32. Ponderación efectiva de los exámenes objetivos por habilidad — 12 de diciembre de 2026

Moodle GIFT asigna defaultmark=1 y el constructor UDO agrega cada pregunta con `quiz_add_quiz_question(..., 0)`, dejando el mark por defecto; luego recalcula sumgrades y asigna un solo grade item global 0–100/gradepass 75. En consecuencia, el número de preguntas por bloque define el peso: A1–B1 5/5/5 (33,3% cada uno); B2 5/3/7 (33,3/20/46,7%); C1 5/4/6 (33,3/26,7/40); C2 4/4/7 (26,7/26,7/46,7). En C1/C2 Q15 se clasifica por fuente como Reading, aunque las instrucciones Language use actuales también lo incluyen. No hay subnotas por habilidad. Los pesos desiguales no son por sí solos inválidos, pero no se encontró aprobación académica/blueprint que los justifique. Se añade DEC-82/R-85 y E2E-55.


## 33. Correspondencia de consignas finales y rúbricas — 12 de diciembre de 2026

La revisión estática de Writing/Speaking final muestra buena correspondencia general A1–B1. En B2, sin embargo, la consigna Writing pide solo introducción y un párrafo central de 120–150 palabras en 12 minutos, mientras la rúbrica B2 superior exige respuesta plenamente desarrollada, balanceada y persuasiva. El alumno no está obligado a presentar conclusión ni un segundo argumento, por lo que el descriptor superior puede requerir más de lo solicitado. Se añade DEC-83/R-86 y E2E-56 para probar muestras ancla y decidir entre ampliar la consigna/tiempo o adaptar el descriptor al producto parcial.

C1/C2 mantienen consignas finales idénticas; se conserva el hallazgo R-73/DEC-70/E2E-38. A1–B1 presentan correspondencia textual razonable. No se modificaron rúbricas, tareas ni calificaciones.


## 34. Diferenciación de voces e interlocutores en audio sintético — 12 de diciembre de 2026

La revisión de los seis scripts locales confirma que A1–B1 utilizan voz base en-US y B2–C2 en-GB. Los interlocutores se sintetizan con una sola voz base por nivel y A/B se distinguen principalmente por pitch; cualquier turno distinto de A recibe el mismo pitch alternativo. En diálogos de tres hablantes, B y C pueden sonar con el mismo perfil. Esto limita la simulación de interacción entre voces distintas, aunque los audios aún pueden servir como práctica de ritmo, vocabulario y comprensión. No se escucharon ni probaron todos los MP3 con estudiantes; no se invalida la práctica por lectura estática. El anexo de voces sintéticas se incorpora al expediente y E2E-51 exige comprobar distinción de hablantes, consistencia, inteligibilidad y comprensión en staging, manteniendo la solución local sin servicios de pago.
