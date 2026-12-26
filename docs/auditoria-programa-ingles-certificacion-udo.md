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

La configuración técnica de progresión aplica 70% en cuestionarios de unidad y 70% en tareas abiertas calificadas por docente (11,2/16 en las rúbricas activas). La finalización de cada curso usa agregación ALL. **Hallazgo de implementación al corte:** A1 sí limita su prueba objetiva final a un intento y 75%; los constructores A2–C2 desplegados permiten intentos ilimitados y completan el cuestionario por presentación, sin exigir 75%. Por tanto, el umbral global descrito en el estándar académico no estaba aplicado de forma uniforme en producción. Se prepara una corrección aislada; no está desplegada. Los umbrales continúan pendientes de adopción formal por UDO.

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

## 13. Actualización normativa — Ley 2630 de 2026 — corte 13 de diciembre de 2026

Se incorpora la Ley 2630 de 2026, promulgada y vigente desde el 27 de agosto de 2026, que crea la Política Pública Nacional de Multilingüismo (PPNM).

### Efectos relevantes para el proyecto UDO

1. **Comisión Asesora nacional.** Los artículos 10 a 13 ordenan crear una comisión permanente adscrita al marco institucional de la PPNM, establecen su composición y le asignan, entre otras, la definición de parámetros técnicos de calidad y la creación de mecanismos de registro y acompañamiento de proyectos.
2. **Nueva norma técnica.** El artículo 14 dispone que la Comisión definirá parámetros de calidad y que ICONTEC los adoptará mediante una nueva Norma Técnica Colombiana. El parágrafo primero fija un plazo máximo de seis meses desde la entrada en vigor de la ley para formular, diseñar y aplicar la norma: fecha límite calculada, 27 de febrero de 2027. El parágrafo segundo dispone que la NTC 5580 pierde vigencia cuando se adopte la nueva norma; no establece que la NTC 5580 haya quedado derogada automáticamente el 27 de agosto de 2026.
3. **Registro de resultados e instituciones.** El artículo 21 ordena a la Comisión crear, en el Plan Quinquenal, mecanismos para registrar resultados de certificaciones y registrar instituciones particulares que tengan programas de formación en lenguas.
4. **Registro del proyecto de formación.** El artículo 23 dispone que todos los proyectos de formación en lenguas que se presenten en Colombia, públicos o privados, deben registrarse ante la Comisión Asesora y seguir los lineamientos de calidad legales, de la Comisión y del MEN. Este requisito debe incluirse como puerta jurídica previa a la oferta del proyecto.

### Comprobación de fuentes y límites de la revisión

- El texto oficial de la Ley 2630 de 2026 se consultó en el Gestor Normativo de Función Pública y en el sistema jurídico público de Bogotá.
- La página del MEN sobre el Sistema de Calidad ETDH, cuya fecha de actualización publicada es 29 de abril de 2025, todavía enumera NTC 5580. Esa página es anterior a la Ley 2630 y no demuestra por sí sola cuál será el régimen aplicable después de adoptarse la nueva norma.
- A 13 de diciembre de 2026, las búsquedas en las fuentes oficiales indexadas consultadas no permitieron localizar un acto posterior de instalación/conformación de la Comisión, un acta pública de inicio de funciones, un procedimiento operativo de registro de proyectos o la adopción de la nueva Norma Técnica. Esto es una **brecha de evidencia**, no prueba de inexistencia de dichos actos. Se requiere confirmación documental directa del MEN y de ICONTEC antes de cerrar este punto.

### Decisión de auditoría

**Estado: BLOQUEADO / PENDIENTE DE CONFIRMACIÓN OFICIAL.** No se presentará como cumplido el registro del proyecto UDO ante la Comisión ni la conformidad con la nueva Norma Técnica mientras no existan el procedimiento, la evidencia de registro y la norma adoptada aplicable. La NTC 5580 se conserva en el expediente únicamente como referencia normativa existente, condicionada a la adopción de la nueva norma y a la validación de la ruta jurídica concreta.

### Fuentes oficiales

- Ley 2630 de 2026, Gestor Normativo de Función Pública: https://www.funcionpublica.gov.co/eva/gestornormativo/norma.php?i=278556
- Ley 2630 de 2026, Sistema Jurídico de Bogotá: https://www.alcaldiabogota.gov.co/sisjur/normas/Norma1.jsp?i=194114
- MEN, Sistema de Calidad ETDH (página con actualización anterior a la Ley 2630): https://www.mineducacion.gov.co/portal/micrositios-superior/Educacion-para-el-Trabajo-y-el-Desarrollo-Humano/Sistema-de-Calidad/


## 14. Pruebas de humo públicas de producción — 13 de diciembre de 2026

Se ejecutaron solicitudes públicas de solo lectura al dominio Railway de Moodle, sin iniciar sesión, enviar formularios ni modificar datos:

| Prueba | Resultado observado | Interpretación |
|---|---|---|
| `/login/index.php` | La página se cargó; título «Entrar al sitio \| UDO», idioma español y formulario de acceso visibles | Aprobada como comprobación pública de disponibilidad y renderizado |
| `/healthz` | Respuesta de texto `ok` | Aprobada como health check de infraestructura |
| `/course/index.php` | El extractor público devolvió `login_required` | Acceso protegido; comportamiento esperado sin sesión |
| `/course/view.php?id=3` | El extractor público devolvió `login_required` | No demuestra fallo del curso; requiere cuenta autenticada para probarlo |
| `/lib/javascript.php/1797087714/lib/requirejs/require.min.js` | Se recibió el contenido JavaScript de RequireJS 2.3.7 | Recurso básico servido correctamente |

La página de acceso publica selector de idioma español/inglés y enlace a la página de resumen de privacidad. Los registros HTTP de Railway para las 24 horas anteriores a la consulta mostraron 367 solicitudes, 273 respuestas 2xx, 44 respuestas 3xx, 50 respuestas 4xx y **cero respuestas 5xx**. El uso máximo de memoria de Moodle en ese periodo fue aproximadamente 0,235 GB sobre un límite observado de 1 GB.

Los 404 vistos en registros corresponden a rutas de módulos JavaScript incompletas o inexistentes y a solicitudes a `/favicon.ico`; la URL de favicon anunciada por Moodle es una ruta de imagen de tema distinta. La prueba correcta del archivo RequireJS devuelve JavaScript. No hay base suficiente para clasificar esos 404 como un fallo funcional del curso.

**Limitación esencial:** estas comprobaciones no autentican a un usuario ni ejecutan matrícula, navegación de lecciones, reproducción de audio, envío de Writing, evaluación Speaking, cálculo de finalización o emisión de credencial. TC-01 a TC-11 del protocolo de aceptación siguen sin poder marcarse como ejecutados integralmente. Se necesita una cuenta de estudiante ordinaria y una de docente independientes; no se utilizó la cuenta global `admin` como sustituto de ellas.

Fuente de evidencia técnica: página pública de Moodle, solicitudes de solo lectura y métricas/registros de Railway consultados el 13-12-2026.


## 15. Discrepancia en las evaluaciones objetivas finales A2–C2 — 13 de diciembre de 2026

La comparación directa entre el estándar `docs/umi-assessment-certification-controls-v1.md`, el constructor A1 y los constructores A2, B1, B2, C1 y C2 detectó un desfase:

| Componente | A1 desplegado | A2–C2 desplegado al corte |
|---|---|---|
| Preguntas objetivas finales | 15 | 15 por nivel |
| Intentos | 1 | Ilimitados (`attempts=0`) |
| Nota mínima objetiva | 75/100 | Sin umbral de aprobación |
| Finalización del cuestionario | Por nota aprobatoria | Por presentación/realización |
| Retroalimentación | Diferida | Diferida |

La consecuencia es académicamente importante: en A2–C2, la actividad objetiva final no bloquea por sí sola la finalización por una nota insuficiente. Las rúbricas de Writing/Speaking y la aprobación académica manual siguen siendo puertas separadas, pero no sustituyen el componente objetivo que el estándar describe.

### Corrección preparada, aún no desplegada

La rama `fix/final-assessment-gates-a2-c2` modifica los cinco constructores para establecer nota mínima de 75/100, finalización por calificación aprobatoria y retroalimentación diferida. Para cursos sin intentos reales previos, aplica un único intento. **No elimina, reinicia ni reescribe intentos existentes:** si hay intentos no-preview, conserva la configuración de reintentos de ese curso y registra un aviso para una migración versionada posterior. Esto evita bloquear a estudiantes o alterar evidencia histórica.

### Condición obligatoria previa a desplegar

Antes de aprobar e incorporar el cambio a producción, debe confirmarse el número de intentos no-preview por cuestionario final A2–C2 y decidirse una migración académica/versionada para cualquier curso con evidencia histórica. No se debe borrar intentos, bajar notas ni cambiar versiones de preguntas que tengan intentos asociados. La rama de corrección no está fusionada ni desplegada y no ha modificado la base de datos de producción.

El Dockerfile contiene comprobaciones `php -l` de los cinco constructores; la inspección de código confirma que los nuevos controles de integridad exigen 75/100 y la finalización por nota, pero no se ejecutó una nueva construcción de Railway para esta rama. La validación funcional con cuentas independientes de estudiante y docente sigue pendiente.

## 16. Auditoría estática de emisión y verificación pública del certificado — 13 de diciembre de 2026

Se revisó el constructor institucional, el arranque de Railway y el código exacto del plugin Custom Certificate incluido en el Dockerfile.

### Configuración y compatibilidad verificadas en el código

- El Dockerfile fija el plugin `mdjnelson/moodle-mod_customcert` en el commit `0bb261441e65cb020e2361aea234482f0850409e`; su `version.php` identifica la versión **5.2.14**, compatible con Moodle 5.2.
- El constructor de certificados configura `issueautomatically=1`, `verifyany=1`, envíos por correo desactivados y restricciones de disponibilidad que exigen las actividades requeridas, incluidas las calificaciones de Writing/Speaking y la marca interna de aprobación académica.
- El entrypoint de producción ejecuta `moodle cron` en un ciclo de 60 segundos. El servicio de emisión del plugin contempla expresamente la opción `issueautomatically` incluso cuando no se habilita el envío al estudiante; filtra matrículas, permisos y disponibilidad antes de crear el registro de expedición.
- El changelog de la rama del plugin fija que la versión 5.2.11 corrigió un bloqueo de emisión automática causado por las condiciones de finalización de la propia actividad. La versión incluida 5.2.14 es posterior a esa corrección.

Esto valida la coherencia estática de la configuración y de la ruta de ejecución. **No demuestra que la tarea haya emitido ya un certificado en producción ni que un PDF real se haya descargado o verificado.**

### Qué comprueba el QR y qué datos revela

El elemento QR del plugin construye una URL de `verify_certificate.php` que incluye el código único de emisión y el contexto de la actividad. Como cada actividad UDO se configura con `verifyany=1`, esa ruta específica permite la verificación anónima, sin iniciar sesión.

La respuesta pública del plugin muestra el nombre completo de la persona, el curso, el nombre de la credencial y la fecha de emisión; además, incluye un enlace al perfil Moodle de la persona. Por tanto, escanear el QR supone publicar esos datos a cualquier tercero que obtenga el documento o el enlace. Antes de emitir credenciales reales, UDO debe aprobar el aviso de privacidad, la base jurídica/autorización aplicable, la minimización de los datos mostrados y el procedimiento para revocar o corregir una emisión errónea.

### Limitación de la consulta manual por código

La configuración global `customcert/verifyallcertificates` del plugin tiene valor predeterminado `0` y no se establece en el constructor UDO. En consecuencia, la ruta genérica del sitio para consultar cualquier certificado no queda habilitada anónimamente. El QR sí lleva al contexto específico del certificado y permite la validación; sin embargo, el código impreso aislado no ofrece al tercero una ruta general de consulta si no conoce la URL/contexto de la actividad. La frase de la plantilla que promete verificación «mediante el código o el código QR» requiere una prueba de uso y, si procede, una aclaración del canal manual antes de publicar el PDF.

### Pruebas pendientes para cerrar el control

1. En entorno aislado y sin datos personales reales, completar el recorrido con un usuario estudiante ordinario: todas las evidencias, calificaciones docentes y aprobación autorizada.
2. Ejecutar/esperar la tarea programada y comprobar que se crea exactamente un registro de emisión y que el PDF contiene código y QR válidos.
3. Escanear el QR desde una sesión anónima y verificar resultado positivo; probar un código alterado y uno inexistente, ambos con resultado negativo.
4. Probar por separado la consulta manual del código y ajustar el texto/URL del certificado para que no prometa un flujo que no esté disponible al tercero.
5. Confirmar qué campos personales ve el público y aprobar formalmente su divulgación antes de una emisión real.

**Estado:** configuración de emisión y QR coherente por inspección estática; privacidad y claridad del canal manual requieren decisión institucional; emisión real, descarga PDF y comprobación anónima permanecen **Not run**. No se cambió producción, no se emitieron certificados, no se activó correo y no se habilitó ningún servicio de pago.

Fuentes técnicas contrastadas:
- Dockerfile y `udo-english-certificates.php` del repositorio UDO.
- Entry point `railway-entrypoint.sh`, que ejecuta cron cada 60 segundos.
- Plugin Custom Certificate, commit fijado en el Dockerfile: [version.php](https://github.com/mdjnelson/moodle-mod_customcert/blob/0bb261441e65cb020e2361aea234482f0850409e/version.php), [verify_certificate.php](https://github.com/mdjnelson/moodle-mod_customcert/blob/0bb261441e65cb020e2361aea234482f0850409e/verify_certificate.php), [QR element](https://github.com/mdjnelson/moodle-mod_customcert/blob/0bb261441e65cb020e2361aea234482f0850409e/element/qrcode/classes/element.php) y [changelog](https://github.com/mdjnelson/moodle-mod_customcert/blob/0bb261441e65cb020e2361aea234482f0850409e/CHANGES.md).

## 17. Bloqueo de emisión automática y revisión de integración de propuestas — 13 de diciembre de 2026

### Hallazgo confirmado en el plugin fijado

La inspección del commit exacto de Custom Certificate 5.2.14 usado por el Dockerfile revela una diferencia entre el servicio de emisión y su consulta de selección:

- El servicio `certificate_issuer_service` sabe crear una emisión cuando `issueautomatically=1`.
- Sin embargo, `certificate_repository::list_for_issuance_run()` selecciona las actividades programadas solo cuando hay correo a estudiantes, correo a docentes o destinatarios externos. Su `WHERE` no incluye `c.issueautomatically`.
- UDO desactiva todos los envíos de correo. Por ello, el valor `issueautomatically=1` por sí solo **no garantiza que la actividad entre en el lote de emisión automática**.

La rama de integración de audio/Speaking (#40) incluye `scripts/patch-customcert-automatic-issuance.php`, que modifica la consulta para incluir `c.issueautomatically = :issueautomatically` y añade el parámetro correspondiente. También añade en el servicio de emisión directa una comprobación de `uservisible` y `available` calculada para el estudiante destinatario, no para el administrador que pueda estar operando la sesión. El parche valida los patrones upstream esperados, admite la forma ya parcheada y falla de forma cerrada si el código fijado cambia. El Dockerfile ejecuta PHP lint sobre el script y los dos servicios modificados.

**Estado:** corrección de código preparada, pero no ejecutada ni probada en una construcción/instancia Moodle. Hasta demostrar una emisión real sin correo, no marcar la emisión automática como aceptada.

### Protección de la aprobación académica

La misma rama #40 incorpora `local_udogradeguard`, un complemento local que observa los eventos de calificación de Assignment y del libro de calificaciones. Para los seis identificadores de aprobación UDO:

- exige un calificador distinto del estudiante;
- exige la capacidad `local/udogradeguard:approve`;
- comprueba las recalificaciones de sistema contra el registro del calificador original;
- retira la nota inválida del Assignment y del libro de calificaciones y deja incompleta la actividad de aprobación.

La capacidad se concede por defecto a los arquetipos **Manager** y **Editing teacher**. Esto separa las cuentas y evita la autoaprobación, pero no restringe la autorización a una persona o grupo de coordinación específicamente nombrado. Si la política institucional exige solo coordinación académica, habrá que limitar y asignar explícitamente esa capacidad. El complemento no almacena datos de perfil adicionales; sí modifica notas inválidas y requiere pruebas de eventos, calificaciones bloqueadas, recálculos y finalización. El README de la propia rama exige esas pruebas y no se encontró un conjunto específico de pruebas automatizadas del complemento en los archivos revisados.

### Comparación y decisión de integración

| Propuesta | Aporte que se conserva | Riesgo o pendiente |
|---|---|---|
| PR #43 — [evaluación y evidencia histórica](https://github.com/serranoandresf/moodle/pull/43) | Protege intentos, notas, escalas, configuración de finalización y textos de tareas ya usados; identifica cuestionarios que no coinciden con bancos fuente y los etiqueta como práctica provisional; incluye aprobación académica oculta. | No incorpora por sí sola Speaking final asincrónico ni el parche del programador de Custom Certificate. |
| PR #40 — [audio local y Speaking asincrónico](https://github.com/serranoandresf/moodle/pull/40) | Agrega audio local, entrega de un único archivo Speaking, compuerta de separación de funciones y los dos arreglos del plugin de certificados descritos arriba. | Su controlador central modifica escalas, condiciones y configuración de actividades sin la protección histórica completa de #43; necesita integrar esa protección antes de aceptar una actualización sobre cursos usados. |
| PR #45 — [solo umbral objetivo A2–C2](https://github.com/serranoandresf/moodle/pull/45) | Corrige 75/100 en los cinco exámenes objetivos finales. | Se solapa con #43 y es menos amplio; no debe incorporarse separadamente sin resolver la política histórica de #43. |
| PR #38 — [ocultar compuerta interna](https://github.com/serranoandresf/moodle/pull/38) | Corrige la visibilidad de la aprobación académica. | Su finalidad ya aparece cubierta en #40 y #43; evitar integrar el mismo cambio dos veces. |

**Ruta de revisión recomendada:** utilizar #43 como referencia de preservación de evidencia académica; trasladar desde #40 únicamente el Speaking asincrónico, los audios suplementarios locales, la restricción de emisión directa del certificado y el filtro `issueautomatically`, preservando las salvaguardas históricas y el control de aprobación. La política de permisos de coordinación deberá aprobarse y probarse por separado. No integrar PR #45 ni #38 como cambios paralelos si el contenido ya está contemplado en la rama resultante.

### Condiciones antes de aceptar o desplegar

1. Resolver conflictos de los constructores y el controlador central sin reescribir entregas, intentos, notas ni umbrales de cursos con evidencia histórica.
2. Ejecutar PHP lint y construcción completa de imagen en un entorno gratuito/aislado; el Dockerfile revisado declara esas comprobaciones, pero no se han ejecutado para esta integración.
3. Probar con cuentas distintas la aprobación propia, la aprobación por docente autorizado, la edición directa desde el libro de calificaciones, la recalificación de sistema y la calificación bloqueada.
4. Probar emisión automática con todos los correos desactivados; comprobar que se crea una sola emisión por estudiante elegible y que la actividad no se puede emitir antes de las condiciones de disponibilidad.
5. Probar Speaking asincrónico desde escritorio y móvil; comprobar que la entrega del archivo no completa la actividad hasta recibir nota docente aprobatoria.
6. Revisar privacidad y retención de archivos de voz, así como los datos personales que expone la verificación pública QR (sección 16).

**Estado de liberación:** no hay fusión, despliegue, cambio de base de datos, emisión real de certificado ni gasto nuevo asociados a esta revisión. Las cuatro propuestas relacionadas permanecen en borrador y main/producción no se modificaron.

## 18. Cotejo estático de los 24 audios suplementarios — 13 de diciembre de 2026

Se cotejaron los nombres de archivo declarados por `udo-english-additional-audio.php` contra las llamadas `make_dialogue` de `audio-scripts/generate-expanded-audio.sh`:

| Comprobación | Resultado |
|---|---:|
| Archivos MP3 solicitados por el adjuntador Moodle | 24 |
| Archivos producidos por las llamadas del generador | 24 |
| Nombres no encontrados en el generador | 0 |
| Nombres generados sin destino de adjunto | 0 |

Cada llamada del generador escribe el MP3 en `/usr/local/share/udo-audio` y ejecuta `test -s` sobre el resultado. El Dockerfile ejecuta dicho generador ampliado junto con los seis generadores de nivel durante la construcción de imagen y después desinstala los binarios `espeak-ng` y `ffmpeg` para no incorporarlos como dependencias del runtime final.

El constructor `udo-english-a1.php` ejecuta secuencialmente los constructores A1–C2, luego carga `udo-english-additional-audio.php` y llama a `umi_english_attach_supplemental_audio()`. El adjuntador identifica cursos, unidades y páginas por identificadores estables; usa marcadores HTML por pista, conserva el contenido ya escrito y no sustituye un archivo almacenado cuyo hash sea diferente. En ese caso registra el recurso como omitido y exige una nueva versión de archivo para evitar reescrituras silenciosas.

Los 24 audios se presentan expresamente como **práctica complementaria generada por síntesis local**. No son voces humanas, grabaciones fuente validadas, ni pueden utilizarse para declarar aprobado Listening/Speaking estandarizado. Se conservan como apoyo didáctico únicamente, en tanto no exista aprobación acústica/editorial externa.

**Estado:** correspondencia estática 24/24; secuencia de llamada y política de no sobrescritura verificadas en código. La generación real, carga a Moodle, reproducción en escritorio/móvil y revisión pedagógica aún no se han ejecutado en una nueva imagen ni en sesiones de usuario.

No se añadió ningún proveedor de voz, API externa, servicio de transcripción ni suscripción. No se ejecutó una construcción ni un despliegue en esta revisión.

## 19. QA pedagógica de rúbricas para Speaking asincrónico — 13 de diciembre de 2026

La propuesta #40 contiene una verificación central de las rúbricas de Speaking: normaliza el texto y rechaza los términos `interaction`, `turn-taking`, `spontaneous` y `discussion`, además de exigir un criterio de cumplimiento de tarea. La revisión de los descriptores detectó que C2 todavía incluía “spontaneity” en el criterio de fluidez, una cualidad asociada a interacción inmediata y no directamente observable en el monólogo grabado. La comprobación anterior buscaba “spontaneous” y no detectaba esa variante nominal.

Se corrigió la rama #40 (no producción) en el commit `3f70e4f98139ca982bb78c419bd6c15fce7fcefc`:
- El descriptor ahora valora transiciones, ritmo y énfasis en lugar de espontaneidad.
- El control busca la raíz `spontane`, por lo que detecta tanto “spontaneous” como “spontaneity”.
- La verificación estática posterior confirmó que el descriptor antiguo desapareció y que el control nuevo está presente.

### Precaución histórica pendiente

La rutina de actualización de rúbrica asincrónica conserva identificadores de criterios y niveles, pero si Moodle detecta instancias de calificación ya existentes y es necesario cambiar la definición, actualmente lanza una excepción para no reescribir esas calificaciones. La protección contra regraduación es correcta; sin embargo, una excepción no gestionada durante `moodle udo-configure` puede interrumpir la configuración del arranque. Antes de integrar #40 se debe transformar ese caso en una ruta explícita de preservación: mantener el Speaking histórico y su rúbrica actuales, registrar el bloqueo de migración y reservar la configuración asincrónica para cohortes/actividades sin evidencia previa. El controlador central debe respetar exactamente esa excepción, como condición de preservación señalada en #43.

**Estado:** corrección textual y del verificador en rama #40; verificación por inspección estática. No se ejecutó PHP lint ni el flujo de rúbricas en Moodle. La integración con preservación histórica sigue pendiente.

## 20. Alcance de los filtros del programador de Custom Certificate

Se revisó también el método de selección de estudiantes de Custom Certificate 5.2.14. Antes de crear una emisión automática, el servicio de la versión fijada ya:
- limita los candidatos a personas activamente matriculadas (fuera de la página principal del sitio);
- exige las capacidades `mod/customcert:receiveissue` y `mod/customcert:view`;
- aplica los filtros de disponibilidad de Moodle al estudiante;
- verifica que el certificado y la plantilla tengan elementos y que el estudiante no esté suspendido.

Por tanto, el parche de #40 a `certificate_repository` no sustituye esos controles: hace que las actividades con emisión automática y correo desactivado lleguen a procesarse. El segundo cambio en `certificate_issue_service` extiende el control de disponibilidad a la ruta de emisión directa, especialmente importante cuando el actor que pulsa el enlace es un administrador y el destinatario del certificado es ese mismo usuario.

Cuando no hay destinatarios de correo configurados, el servicio de email no invoca `email_to_user` para estudiantes, docentes ni terceros. La ruta de proceso aun así genera y marca como procesado el registro de emisión; el PDF se obtiene por la funcionalidad de descarga del certificado. Esto no requiere un servicio externo de correo ni una plataforma SaaS de certificación.

**Implicación operativa:** la prueba de aceptación debe confirmar los dos caminos por separado: (a) cron crea una única emisión elegible sin enviar correos; y (b) el endpoint manual/directo rechaza a un usuario que aún no satisface la disponibilidad del certificado, incluso cuando accede con privilegios de administración. La inspección estática no sustituye esas pruebas.

## 21. Auditoría de respaldo y restauración — 13 de diciembre de 2026

### Cobertura del respaldo

El script `moodle-backup` produce un archivo por día de la semana con:
- un volcado PostgreSQL en formato custom (`pg_dump -Fc`);
- el directorio `/var/moodledata`, incluidos los archivos del curso y entregas;
- exclusión de cachés, sesiones, temporales, papelera, bloqueos y archivo temporal de mantenimiento.

El objeto se sube al bucket S3/Railway ya configurado. La clave por día de semana limita el histórico a las últimas siete ejecuciones exitosas de cada ciclo semanal; no se ha propuesto ampliar la retención para evitar costos adicionales. El entrypoint programa el respaldo diario a las 03:00 UTC cuando están disponibles las variables S3. Una falla se registra y no detiene Moodle, pero el script no genera una alerta externa.

### Riesgo detectado en la restauración

El script `moodle-restore` reemplaza la base de datos y los archivos del sitio. Antes de hacerlo:
1. extrae `database.dump`, pero no verifica previamente la integridad completa del archivo tar ni que el árbol `moodledata/filedir` esté incluido;
2. no ejecuta `pg_restore --list` para validar el volcado antes de borrar el esquema público;
3. no exige una variable de confirmación explícita para una operación destructiva.

Después ejecuta `DROP SCHEMA public CASCADE`, restaura el dump, elimina el contenido existente de `/var/moodledata` y extrae el directorio respaldado. Un archivo incompleto o dañado puede, por tanto, fallar después de que el destino haya sido borrado.

**No ejecutar `moodle-restore` sobre producción como prueba.** La rutina es destructiva y no se ha llevado a cabo ninguna restauración controlada.

### Controles propuestos antes de declarar recuperabilidad

- Añadir prevalidación íntegra de `tar -tzf`, contenido `database.dump`, directorio `moodledata/filedir` y `pg_restore --list`, todo antes de escribir la página de mantenimiento o modificar datos.
- Exigir una confirmación por ejecución, por ejemplo `MOODLE_RESTORE_CONFIRM=YES`, además del nombre/día de backup.
- Probar una restauración aislada, con la misma versión de Moodle/código, validando login, cursos, actividades, entregas, intentos y archivos.
- Registrar fecha, hash del archivo, versión de código y resultado de restauración en un informe de recuperación.
- Mantener el bucket y la retención actuales; no añadir un servicio, almacenamiento ni una ampliación paga como parte de esta mejora.

**Estado:** respaldo lógico y de archivos preparado y subida nocturna confirmada previamente; alcance revisado estáticamente. Integridad de una copia descargada, prevalidación mejorada y restauración de ensayo permanecen **Not run**. No se modificó el bucket, el volumen, la base de datos ni la configuración de Railway.

## 22. Propuesta de endurecimiento de restauración

Se abrió [PR #46 — Hardеn Moodle restore with explicit confirmation and preflight validation](https://github.com/serranoandresf/moodle/pull/46), en la rama `fix/restore-preflight-safety`, como cambio separado del código académico.

La propuesta requiere confirmación explícita por ejecución, valida el manifiesto gzip/tar, limita las rutas permitidas, exige un dump raíz y el árbol `moodledata/filedir`, verifica que el volcado PostgreSQL se pueda listar antes de la sección destructiva y agrega `bash -n` al build.

Pruebas locales de la rutina de prevalidación:
- Bash syntax: PASS.
- Manifiesto válido: PASS.
- Rechazo de recorrido `..`: PASS.
- Rechazo de rutas superiores no esperadas: PASS.
- Rechazo por ausencia de `moodledata/filedir`: PASS.

La propuesta sigue en borrador; no se ejecutó la restauración, no se probó la restauración PostgreSQL completa, no se construyó la imagen y no se modificó producción. Un ensayo aislado de recuperación sigue siendo obligatorio para demostrar recuperabilidad.
La revisión final también restringe la fuente remota a los nombres de día de tres letras usados por el respaldo semanal (`Mon`–`Sun`); los demás valores se rechazan antes de descargar o restaurar. Se añadieron pruebas locales de aceptación de los siete días y rechazo de valores inválidos.
También se generó un archivo de prueba con el mismo orden de miembros que produce el comando de `moodle-backup`; su manifiesto fue aceptado. Un archivo deliberadamente truncado fue rechazado por `tar -tzf`. La rama #46 permanece separada de producción.


