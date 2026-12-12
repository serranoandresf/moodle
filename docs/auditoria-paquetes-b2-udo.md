# Auditoría del paquete maestro B2.1–B2.10 — UDO

**Fecha de corte:** 12 de diciembre de 2026  
**Fuente principal:** UMI_B2_Paquete_Maestro.zip y los expedientes de cotejo curricular/decisión B2.  
**Estado:** auditoría documental, de integridad y estructura GIFT; no equivale a aprobación curricular, importación Moodle, pilotaje ni certificación CEFR.

## 1. Dictamen ejecutivo

El paquete maestro contiene diez módulos (B2.1–B2.10). Los seis primeros coinciden nominalmente y en secuencia con las unidades oficiales U19–U24, pero su mapeo 1:1 sigue condicionado a cotejo pedagógico final y aprobación del comité. B2.7–B2.9 están clasificados en los documentos fuente como extensiones nuevas de enriquecimiento, fuera del índice oficial de 36 unidades; B2.10 es un proyecto integrador suplementario y no sustituye la prueba oficial de logro B2.

El ZIP maestro supera la prueba CRC; sus 93 entradas del manifiesto SHA-256 pasan. Los diez manifiestos internos suman 76 entradas, todas verificadas. Los bancos consolidados contienen 390 preguntas de práctica, 180 evaluaciones objetivas por unidad y 60 preguntas acumulativas: 630 en total. Los tres bancos tienen IDs únicos y una marca de respuesta correcta por ítem.

Hay un bloqueo técnico importante: los 60 ítems individuales de B2.2 (40 práctica y 20 evaluación) usan cuatro grupos de llaves separados por pregunta, con una opción por grupo. Según la sintaxis GIFT de preguntas de espacios faltantes, varios grupos dentro del enunciado representan varios huecos, no las cuatro opciones de una única pregunta de selección múltiple. La misma estructura persiste en los bancos consolidados. Debe corregirse y probarse en staging antes de importar o calificar B2.2.

El cotejo académico también identifica dos brechas de alineación interna: en B2.1 el nombre/tipo de ensayo no coincide entre guía docente y guía de estudiante; en B2.3 hay una actividad Speaking en el CSV y un criterio genérico docente, pero falta en la guía del estudiante una consigna oral completa con instrucciones, tiempo, producto y criterios. Los seis módulos carecen de archivos de audio reales.

## 2. Clasificación curricular

| Bloque | Relación con el currículo oficial | Tratamiento recomendado en la fuente | Estado documental |
|---|---|---|---|
| B2.1 | Candidato a U19 — Environment and responsibility | Núcleo B2 | Correspondencia temática y secuencial; aprobación pendiente |
| B2.2 | Candidato a U20 — Work and careers | Núcleo B2 | Correspondencia temática y secuencial; aprobación pendiente |
| B2.3 | Candidato a U21 — Science and technology | Núcleo B2 | Correspondencia temática y secuencial; aprobación pendiente |
| B2.4 | Candidato a U22 — Health and lifestyle | Núcleo B2 | Correspondencia temática y secuencial; aprobación pendiente |
| B2.5 | Candidato a U23 — Society and education | Núcleo B2 | Correspondencia temática y secuencial; aprobación pendiente |
| B2.6 | Candidato a U24 — Travel, culture and globalisation | Núcleo B2 | Correspondencia temática y secuencial; aprobación pendiente |
| B2.7 | No pertenece al índice de 36 unidades | Extensión/optativa de enriquecimiento | Pendiente; 60 preguntas, 10 actividades |
| B2.8 | No pertenece al índice de 36 unidades | Extensión/optativa de enriquecimiento | Pendiente; 60 preguntas, 12 actividades |
| B2.9 | No pertenece al índice de 36 unidades | Extensión/optativa de enriquecimiento | Pendiente; 60 preguntas, 10 actividades |
| B2.10 | No pertenece al índice de 36 unidades | Proyecto integrado suplementario, informe y debate | Pendiente; 90 preguntas, 12 actividades |

Las recomendaciones de clasificación son propuestas para deliberación, no decisiones ya adoptadas. No sumar B2.7–B2.10 al núcleo oficial ni convertirlos en requisitos de progresión sin modificación curricular formal.

## 3. Inventario de bancos y mapas

| Módulo | Práctica | Evaluación de unidad / acumulativa | Filas del mapa Moodle |
|---|---:|---:|---:|
| B2.1 | 40 | 20 | 10 |
| B2.2 | 40 | 20 | 10 |
| B2.3 | 40 | 20 | 11 |
| B2.4 | 40 | 20 | 10 |
| B2.5 | 40 | 20 | 11 |
| B2.6 | 40 | 20 | 11 |
| **Núcleo B2.1–B2.6** | **240** | **120** | **63** |
| B2.7 | 40 | 20 | 10 |
| B2.8 | 40 | 20 | 12 |
| B2.9 | 40 | 20 | 10 |
| B2.10 | 30 | 60 acumulativas | 12 |
| **Extensiones/proyecto B2.7–B2.10** | **150** | **120** | **44** |
| **Total paquete maestro** | **390** | **180 por unidad + 60 acumulativas** | **107** |

Cada mapa tiene IDs de actividad únicos y no vacíos dentro de su propio archivo. Los formatos de encabezado CSV varían entre módulos y deben normalizarse sin cambiar los IDs originales.

## 4. Integridad y controles estructurales

| Control | Resultado | Alcance |
|---|---|---|
| ZIP maestro | 94 entradas; CRC sin error | El ZIP maestro abre sin error CRC |
| Manifiesto maestro | 93/93 SHA-256 correctos | El manifiesto no se auto-incluye |
| Manifiestos internos | 76/76 SHA-256 correctos | Diez carpetas B2.1–B2.10 |
| GIFT práctica consolidado | 390 IDs únicos; 390 con una respuesta marcada | Incluye B2.1–B2.10 |
| GIFT evaluación por unidad | 180 IDs únicos; 180 con una respuesta marcada | B2.1–B2.9 |
| GIFT acumulativo | 60 IDs únicos; 60 con una respuesta marcada | B2.10 |
| Mapas Moodle | 107 actividades en total | IDs únicos y no vacíos dentro de cada mapa |
| Recursos visuales independientes | 5 PNG | B2.1, B2.3, B2.6, B2.7 y B2.10 |
| Audio MP3/WAV/video | 0 archivos localizados | Los guiones escritos no equivalen a grabaciones |

## 5. Hallazgo crítico GIFT — B2.2

En B2.2 cada pregunta de los bancos de práctica y evaluación contiene cuatro grupos de llaves separados. Ejemplo estructural observado: el enunciado termina seguido de un grupo con una opción incorrecta, otro grupo con la opción correcta y dos grupos adicionales con opciones incorrectas. Esto se repite en 40 preguntas de práctica y 20 preguntas de evaluación.

En GIFT, una pregunta de opción múltiple se codifica con un único grupo de respuestas que contiene las opciones incorrectas prefijadas con ~ y la correcta con =. Varios grupos de llaves colocados en el texto se utilizan para preguntas con varios espacios faltantes. Por ello, el B2.2 actual no debe tratarse como un cuestionario convencional de 4 opciones hasta corregir la estructura y probar la importación real.

El consolidado de práctica de 390 y el consolidado de evaluaciones por unidad de 180 conservan la estructura de cuatro grupos para los ítems B2.2; no corrigen este problema. La corrección debe realizarse en una rama controlada del material autorizado, conservando enunciados, distractores, respuesta y feedback, y después importarse en staging para confirmar que cada ítem se representa como una sola pregunta con cuatro opciones.

## 6. Identificadores repetidos en bancos individuales

Los archivos individuales de B2.5, B2.6 y B2.7 reutilizan las mismas etiquetas genéricas PRACTICE-01 a PRACTICE-40 en práctica y ASSESSMENT-01 a ASSESSMENT-20 en evaluación. En el conjunto individual esto produce 40 colisiones de IDs de práctica y 20 de evaluación entre esos tres módulos. El cotejo de contenido muestra que no son preguntas duplicadas: los enunciados y opciones son distintos.

Los bancos consolidados evitan la colisión al asignar identificadores con el prefijo del módulo (por ejemplo, B25_, B26_, B27_). Por esa razón, no importar juntos los GIFT individuales sin renombrar IDs; preferir una única estrategia de importación consolidada, una vez corregido B2.2. Tampoco importar el consolidado y las copias individuales al mismo banco.

## 7. Hallazgos de cotejo académico B2.1–B2.6

### B2.1 — Environment and responsibility
- La guía de estudiante define un Opinion Essay Task 2; la guía docente denomina la misma entrega Essay Task 1. Debe unificarse el tipo/nombre de la tarea, el texto de instrucciones y su rúbrica.
- No hay audio real ni herramienta de grabación/evaluación oral; la observación oral mencionada en la guía no sustituye una rúbrica analítica de Speaking.

### B2.2 — Work and careers
- Contiene una tarea oral de 1–2 minutos y rúbricas separadas para carta/escritura y Speaking.
- El guion de escucha Where is Daniel? está en texto, pero no hay archivo de audio. La guía prohíbe tratar la lectura silenciosa del transcript como evidencia de Listening.
- Además aplica el bloqueo de estructura GIFT descrito en la sección 5.

### B2.3 — Science and technology
- El mapa Moodle incluye B23-09 Speaking: technology and work y la guía docente presenta un criterio genérico de Speaking.
- La guía de estudiante no contiene una consigna oral correspondiente con instrucciones, tiempo, producto y criterios; debe añadirse una tarea completa y alinearla con el mapa y la rúbrica.
- El guion de Listening no tiene grabación.

### B2.4 — Health and lifestyle
- Incluye rúbricas separadas de Speaking Part 3 y Writing Task 2.
- El diálogo de Listening está escrito, no grabado. Los umbrales de rúbrica son propuestas de pilotaje, no cortes CEFR validados.

### B2.5 — Society and education
- La guía de estudiante presenta Writing y Speaking y la guía docente aporta rúbricas específicas.
- El guion de matrícula no está acompañado de una grabación; una lectura por facilitador sirve como práctica guiada, pero no como escucha estandarizada.

### B2.6 — Travel, culture and globalisation
- Incluye datos ficticios de Beachland, Mountainia e Islandia; el gráfico y las guías coinciden en las tres series.
- La tarea oral tiene rúbrica, pero el guion turístico está escrito y no grabado.

## 8. Evaluación y umbrales

La regla curricular descrita en la fuente establece 70% mínimo en preguntas cerradas y aprobación de las tareas abiertas para cada unidad; para el logro de nivel, 75% mínimo más aprobación de las tareas abiertas. Los expedientes internos también contienen rúbricas y umbrales sugeridos en pilotaje.

En B2.10 la guía maestra propone 70% por componente: prueba objetiva 42/60; análisis de fuentes 14/20; informe 42/60; debate 21/30; reflexión 7/10. Total de referencia: 126/180, con mínimos por componente. Estos valores son propuestas, requieren revisión de especialista, pilotaje, análisis de dificultad/discriminación y calibración entre evaluadores.

No presentar propuestas de ponderación como políticas aprobadas ni usar el cuestionario GIFT como sustituto de informe, debate, entrevista, exposición oral o comprensión auditiva por audio auténtico.

## 9. Estrategia de importación y publicación

Los bancos consolidados tienen categorías explícitas para B2.1–B2.10. Algunos bancos GIFT individuales no incluyen categorías y exigen que el administrador seleccione manualmente el destino. Los GIFT importan preguntas al banco; no crean cursos, secciones, páginas, tareas, rúbricas, cuestionarios ni reglas de finalización.

El informe de validación del propio paquete declara que los GIFT no se han importado en una instalación Moodle real. No existe evidencia de que B2.1–B2.10 estén en Moodle producción UDO; el campus de producción mantiene el piloto A1.

## 10. Acciones antes de avanzar

1. Resolver en primer lugar la estructura de los 60 GIFT de B2.2: una única pregunta de selección con cuatro opciones; validar en Moodle staging.
2. Congelar una sola ruta de importación (consolidados o individuales), con IDs únicos, y no duplicar ambos formatos.
3. Armonizar el nombre/tipo de ensayo B2.1 entre guía de estudiante, guía docente, CSV y rúbrica.
4. Completar la tarea Speaking B2.3 en la guía de estudiante y vincularla con B23-09 y su rúbrica.
5. Producir y validar seis audios B2 con derechos/licencias, revisión editorial, transcripción y prueba de reproducción; no tratar los guiones como audio.
6. Pilotear y calibrar rúbricas y propuestas de umbral antes de activarlas.
7. Deliberar formalmente el mapeo B2.1–B2.6 a U19–U24 y el tratamiento optativo/suplementario de B2.7–B2.10.
8. Montar los 63 recursos/actividades del núcleo B2 en staging; mantener los 44 recursos suplementarios separados hasta aprobación curricular expresa.
9. Ejecutar pruebas por rol, accesibilidad, calificaciones, finalización, apelación, backup y restauración antes de cualquier liberación.

## 11. Fuentes cotejadas

- UMI_B2_Paquete_Maestro.zip: informe de validación, LEEME, GIFT consolidados, mapas, guías, claves y manifiestos.
- UMI_Matriz_Decision_Curricular_B2_v1.xlsx: correspondencias B2.1–B2.6 ↔ U19–U24, extensión B2.7–B2.9 y proyecto B2.10.
- UMI_Informe_Cotejo_Academico_B2_1_a_B2_6_v1.docx: hallazgos B2.1 y B2.3 y ausencia de audios.
- UMI_Expediente_Deliberacion_Decision_Curricular_B2_v1.docx: propuestas B2-D01–B2-D10 y estado pendiente.

## Referencias técnicas GIFT

- MoodleDocs, GIFT format: https://docs.moodle.org/500/en/GIFT
- MoodleDocs, GIFT missing-word notation: https://docs.moodle.org/401/en/GIFT_format