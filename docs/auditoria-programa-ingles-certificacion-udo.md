# Auditoría de preparación para certificación — Programa de Inglés UDO

**Fecha de revisión:** 11 de diciembre de 2026  
**Alcance:** revisión técnica del Moodle desplegado, materiales curriculares disponibles en la biblioteca del proyecto y requisitos oficiales colombianos consultados.  
**Naturaleza:** auditoría de preparación; no constituye concepto jurídico ni acredita a la institución o al programa.

## Dictamen ejecutivo

**NO APTO, por ahora, para emitir certificados de competencia lingüística ni certificados académicos con reconocimiento oficial.**

El campus está operativo y el piloto A1 permite estudiar contenidos y realizar práctica autocorregida. Eso no equivale a un programa integral evaluado en las cuatro habilidades, ni demuestra que el titular de la oferta esté autorizado para expedir un certificado reconocido.

No debe habilitarse ningún generador de certificados hasta superar los bloqueos institucionales, académicos, de evaluación y de seguridad descritos abajo.

## 1. Estado técnico comprobado en Moodle

En producción existe:

- Curso «Inglés A1 — Nivel inicial (piloto)», dentro de la ruta de Idiomas.
- Guía, seis páginas de unidad y una página de autoevaluación: ocho páginas en total.
- Seis cuestionarios de unidad con 12 preguntas autocorregibles cada uno (72 preguntas).
- Una prueba integradora con 20 preguntas autocorregibles.
- Umbral técnico configurado de 70% por unidad y 75% para la prueba integradora.
- Restricciones de disponibilidad que ordenan las unidades.
- Seguimiento de finalización por cuestionario y nota de aprobación.
- Cuenta `admin` matriculada en el curso; sigue siendo una cuenta con privilegios de administrador del sitio.

Los cuestionarios instalados son de selección múltiple. El código configura intentos ilimitados y muestra retroalimentación después de cada intento; son parámetros apropiados para práctica, no para una prueba de alto impacto que sustente por sí sola una certificación. La cuenta global `admin` no sustituye una prueba de experiencia con una cuenta estudiante normal.

El código configura seguimiento por actividad, pero no define un criterio global de finalización del curso que certifique que un estudiante ha completado todas las unidades y la evaluación integradora como un único resultado académico.

**No se encontró en los scripts del proyecto un flujo de emisión, firma, numeración, revocación o verificación pública de certificados.** El progreso de Moodle no se convierte automáticamente en una credencial reconocida.

El curso está marcado como piloto de autoestudio y no como programa certificado.

## 2. Diferencia entre currículo fuente y lo que está publicado

El manual maestro disponible contiene 36 unidades (A1–C2) y 1.050 actividades estructuradas de distintos tipos. Incluye tareas de listening, reading, writing y speaking, actividades abiertas y evaluaciones por nivel. También existen dos bancos GIFT A1 con 270 preguntas de práctica y 120 preguntas de evaluación.

La versión actual de Moodle no ha trasladado íntegramente ese material:

| Elemento | Material de origen | Publicación Moodle actual |
|---|---:|---:|
| Unidades curriculares | 36 (A1–C2) | 6 de A1 |
| Actividades estructuradas | 1.050 | No importadas como conjunto |
| Banco GIFT A1 práctica | 270 | No importado |
| Banco GIFT A1 evaluación | 120 | No importado |
| Cuestionarios instalados | Evaluaciones con distintos tipos de respuesta | 72 preguntas de unidad + 20 finales, todas de opción múltiple |
| Listening | Guiones y tareas asociados a audio | Sin archivos de audio reproducibles validados |
| Writing | Producciones abiertas y rúbricas | Sin flujo de entrega y calificación docente |
| Speaking | Producciones orales y rúbricas | Sin grabación/evidencia evaluada por examinador |

La prueba de logro A1 definida en el manual fuente dura 35 minutos y contempla cuatro secciones: listening, reading/grammar, writing y speaking. La implementación actual de Moodle la sustituyó por una prueba de 20 preguntas objetivas. Por tanto, **no es la misma evaluación ni mide las mismas competencias**.

El manual de preparación también contiene tareas de escritura y conversación con rúbricas. Estas deben convertirse en actividades de entrega y valoración, con criterios definidos, evidencia conservada y evaluadores preparados; no basta con mostrar una respuesta modelo al estudiante.

## 3. Horas y alcance de aprendizaje

El manual asigna entre 35 y 40 minutos de contenido guiado por unidad. La suma de las 36 unidades es aproximadamente **22,4 horas** de contenido central. La ruta sugerida propone 41 semanas, cinco días por semana y 30–60 minutos diarios; eso representa aproximadamente 102,5–205 horas de dedicación total si se cumple íntegramente, pero el sistema aún no registra ni acredita esas horas de estudio.

Como referencia pedagógica (no como requisito legal), Cambridge English publica estas horas acumuladas orientativas desde principiante: A1 90–100; A2 180–200; B1 350–400; B2 500–600; C1 700–800; C2 1.000–1.200. La ruta actual de 41 semanas está muy por debajo del rango orientativo para alcanzar C2 y no debe promocionarse como garantía de llevar a una persona desde cero hasta C2 en ese plazo.

Antes de certificar se requiere un plan de horas por nivel, actividades guiadas y autónomas, evidencias de participación, tutorías, tareas y criterios de reconocimiento de horas. Las horas no se pueden inferir de haber abierto una página o de dejar una pestaña activa.

## 4. Readiness de los seis niveles

El propio catálogo de readiness del proyecto registra:

- **A1:** QA académico en curso; requiere cierre de contenidos, multimedia y aprobación formal.
- **A2 y B1:** preparación parcial; no publicar.
- **B2:** hold académico y multimedia; hay paquetes núcleo pero queda trabajo de correspondencia, rúbricas y audio.
- **C1 y C2:** validación documental y hold de publicación; quedan revisiones de ponderación, audio, aprobación e importación/probado real.

No debe crearse un certificado de nivel completo para A2–C2 hasta terminar y probar sus cursos, bancos, medios, evaluaciones y procesos.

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

## 7. Bloqueos para activar una certificación

| Bloqueo | Estado |
|---|---|
| Naturaleza jurídica y reconocimiento del titular de la oferta | No verificado |
| Licencia de funcionamiento IETDH o reconocimiento IES, según ruta | No aportado/verificado |
| Registro vigente del programa de idiomas | No aportado/verificado |
| Certificación de calidad institucional y del programa (cuando aplique ETDH) | No aportada/verificada |
| Denominación legal compatible con la ruta elegida | Pendiente de revisión |
| Plan de horas y evidencias suficiente | No cumple todavía |
| Contenido A1–C2 integrado y aprobado | Parcial |
| Audios validados y tareas de listening funcionales | Pendiente |
| Writing y speaking con valoración auténtica | Pendiente |
| Evaluaciones seguras y cubriendo todas las habilidades | No cumple todavía |
| Identidad, participación y trazabilidad para exámenes | Pendiente |
| Dominio institucional .edu.co y condiciones virtuales ETDH | No cumple actualmente |
| Flujo de emisión, verificación y revocación de certificados | No implementado |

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

### 9.5 Estado Moodle actualizado
El 11 de diciembre de 2026 se verificó en UDO el piloto A1 y seis cuestionarios de unidad más una prueba integradora de opción múltiple. No cierra la brecha de cuatro habilidades ni reemplaza audios, Writing/Speaking calificados o moderación.

### 9.6 Fuentes oficiales añadidas
- Decreto 923 de 2024: https://www.funcionpublica.gov.co/eva/gestornormativo/norma_pdf.php?i=245116
- Resolución MEN 015177 de 2022: https://sidn.ramajudicial.gov.co/SIDN/NORMATIVA/TEXTOS_COMPLETOS/8_RESOLUCIONES/RESOLUCIONES%202022/MEN%20Resolución%20015177%20de%202022%20(Programas%20del%20Servicio%20de%20Educacion%20para%20el%20Trabajo%20y%20el%20Desarrollo%20Humano).pdf
- MEN — creación ETDH: https://www.mineducacion.gov.co/portal/micrositios-superior/Educacion-para-el-Trabajo-y-el-Desarrollo-Humano/Educacion-para-el-Trabajo-y-el-Desarrollo-Humano/410733:Creacion-de-instituciones-y-programas
- MEN — Sistema de Calidad ETDH: https://www.mineducacion.gov.co/portal/micrositios-superior/Educacion-para-el-Trabajo-y-el-Desarrollo-Humano/Sistema-de-Calidad/
- MEN — Guía 29: https://www.mineducacion.gov.co/1621/articles-237704_Guia29.pdf
- Cambridge English — horas guiadas: https://support.cambridgeenglish.org/hc/es-419/articles/202838506-Horas-de-aprendizaje-guiado
- Secretaría de Educación de Medellín — registro ETDH: https://www.medellin.edu.co/wp-content/uploads/2025/06/REGISTRO-O-RENOVACION-DE-PROGRAMAS-EDUCACION-PARA-EL-TRABAJO-Y-EL-DESARROLLO-HUMANO.pdf


## 10. Actualización técnica Moodle — 11 de diciembre de 2026, 10:47 UTC

Se ajustó la configuración de finalización global del curso piloto Inglés A1. Los registros del despliegue con ID `b42298f8-5d20-4446-ba67-94995d4a1b70` informaron que Moodle creó siete criterios de actividad calificada y guardó agregación ALL: las seis evaluaciones de unidad y la prueba integradora. El despliegue terminó SUCCESS y el healthcheck /healthz pasó.

Esta evidencia acredita que la configuración fue guardada y que Moodle arrancó. **No acredita que la conducta haya sido probada con un estudiante ordinario**. Los casos de prueba TC-01 a TC-11 permanecen sin ejecutar hasta generar evidencia reproducible con cuentas de prueba de rol estudiante y docente. La cuenta admin matriculada continúa siendo administradora del sitio.

La finalización global es un control técnico de progreso del piloto. No mide por sí sola las cuatro destrezas, no sustituye Writing/Speaking calificados, ni habilita certificado o acreditación.

Fuente de evidencia: registros del despliegue Railway y scripts `udo-english-a1-assessments.php` / `udo-english-a1.php` en la rama principal.


## 11. Resultado de auditoría estructural de los bancos GIFT A1 — 11 de diciembre de 2026

Se analizaron los GIFT consolidados: práctica 270 (235 MCQ y 35 respuestas cortas) y evaluación objetiva 120 (20 por unidad). Se identificaron 390 IDs únicos, sin colisiones entre bancos. Las 235 preguntas MCQ de práctica y las 120 del banco final tienen exactamente una opción marcada como correcta. Esto es una comprobación estructural, no una revisión semántica ni importación de Moodle.

Se hallaron dos discrepancias de paquete: A1.1 CSV indica 40 mientras LEEME/GIFT confirman 50; A1.3 LEEME pide un cuestionario de práctica de 30 preguntas pero el CSV no incluye actividad explícita. Los LEEME sugieren 80% para algunos objetivos de unidad, mientras que la fuente curricular/QA tiene 70% cerrado + tareas abiertas; requiere conciliación académica. Los 120 reactivos finales son pruebas objetivas por unidad, no el examen de logro A1 de cuatro destrezas. Los ZIP individuales no contienen MP3/WAV/video/imagen. El banco consolidado debe importarse una sola vez; no junto con los GIFT individuales.

El informe detallado está en `docs/auditoria-bancos-gift-a1-udo.md`; las solicitudes de corrección están en `docs/solicitudes-correccion-paquetes-a1-udo.csv`. Los bancos no se modificaron ni importaron a producción.
## 12. Validación GIFT multilínea y categorías A1 — 11 de diciembre de 2026

Una segunda lectura de los bancos GIFT comprobó los bloques completos en formato multilínea: 270 de práctica y 120 de evaluación; cero IDs duplicados y cero anomalías en apertura/cierre de llaves. Se verificó que las 12 categorías existen y contienen las cantidades por unidad esperadas: práctica 50/60/30/50/40/40 y evaluación final 20 por cada unidad.

Un recuento bruto del carácter '=' no es equivalente a contar respuestas correctas, ya que GIFT permite alternativas aceptadas en preguntas cortas y el texto de retroalimentación puede incluir ese signo. Los reactivos MCQ presentan un único marcador de respuesta correcta en la estructura revisada. La revisión semántica humana y la importación real siguen pendientes.

Informe técnico: `docs/auditoria-bancos-gift-a1-udo.md`.