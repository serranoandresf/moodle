# Auditoría estructural de bancos GIFT A1 — UDO

**Fecha de revisión:** 11 de diciembre de 2026  
**Estado:** auditoría técnica preliminar; no es aprobación académica ni autorización de importación.

## 1. Archivos analizados

- UMI_A1_Practica_270_Preguntas_GIFT_3.gift
- UMI_A1_Evaluacion_120_Preguntas_GIFT_3.gift
- Los seis paquetes UMI_A1.1 a UMI_A1.6_Paquete_Moodle_v1.zip y sus LEEME/CSV.
- INFORME_COTEJO_A1_PREMONTAJE.md.

Los archivos provienen de material de trabajo elaborado bajo la identidad UMI. UDO debe verificar titularidad, licencias y autorización de adaptación y publicación antes de incorporarlos a una oferta institucional.

## 2. Recuento y distribución verificados

| Unidad | Práctica MCQ | Práctica respuesta corta | Total práctica | Evaluación objetiva |
|---|---:|---:|---:|---:|
| A1.1 Hello! Nice to meet you | 40 | 10 | 50 | 20 |
| A1.2 My family | 50 | 10 | 60 | 20 |
| A1.3 My day | 25 | 5 | 30 | 20 |
| A1.4 Food and shopping | 40 | 10 | 50 | 20 |
| A1.5 Places and directions | 40 | 0 | 40 | 20 |
| A1.6 I can… and my free time | 40 | 0 | 40 | 20 |
| **Total** | **235** | **35** | **270** | **120** |

El banco final de 120 preguntas se divide en seis categorías con 20 preguntas objetivas por unidad. Estos 120 reactivos corresponden a seis evaluaciones objetivas de unidad; no constituyen por sí solos la prueba integradora de logro A1 descrita en el currículo maestro.

## 3. Comprobaciones estructurales realizadas

| Control | Banco de práctica | Banco final | Resultado técnico |
|---|---:|---:|---|
| Entradas de pregunta detectadas | 270 | 120 | Conteos coherentes con los archivos consolidados |
| IDs únicos dentro del banco | 270 | 120 | Sin duplicados internos |
| IDs únicos al combinar ambos bancos | 390 | 390 | Sin colisiones entre consolidados |
| Tipo de reactivo | 235 MCQ + 35 respuesta corta | 120 MCQ | Estructura reconocible en GIFT |
| MCQ con una sola opción marcada correcta | 235 | 120 | No se detectaron MCQ con cero o múltiples claves |
| Opciones por MCQ | 90 con 3; 145 con 4 | 40 con 3; 80 con 4 | Estructura consistente |

Las verificaciones se basaron en marcadores y bloques GIFT, IDs, categorías y respuestas configuradas. No se ejecutó una importación en Moodle ni una revisión semántica humana de los 390 reactivos. La comprobación estructural no equivale a validez pedagógica.

## 4. Discrepancias y decisiones pendientes

### 4.1 A1.1 — discrepancia del CSV

El archivo LEEME y el GIFT consolidado A1.1 contienen 40 preguntas de selección múltiple y 10 de respuesta corta, es decir, 50 preguntas de práctica. La fila del CSV estructural de A1.1 indica 40. El informe de cotejo anterior recomienda corregir la cifra de 40 a 50. La corrección debe aprobarse y versionarse antes de adoptarla por UDO.

### 4.2 A1.3 — actividad omitida en el mapa

El banco consolidado y el LEEME A1.3 indican 25 preguntas de selección múltiple y 5 de respuesta corta para práctica; el LEEME instruye crear un cuestionario de práctica. El CSV de estructura A1.3 tiene cuatro columnas y no contiene una fila explícita de actividad para dicho cuestionario. Debe añadirse una fila propuesta en el mapa normalizado, marcada como pendiente de aprobación.

### 4.3 Umbrales de aprobación no armonizados

Los LEEME de los paquetes A1 proponen 80% para las evaluaciones objetivas finales de unidad (16/20 cuando la prueba tiene 20 preguntas). El currículo maestro y el manual de calidad heredado establecen como criterio fuente al menos 70% en la parte cerrada de cada unidad y aprobación de las tareas abiertas. La prueba de logro de nivel tiene su propio umbral de 75% y tareas abiertas aprobadas.

Estos criterios se refieren a componentes diferentes y deben armonizarse formalmente antes de cambiar Moodle. No convertir el 80% de los LEEME en política institucional por defecto ni sustituir los umbrales fuente sin una decisión académica aprobada.

### 4.4 Pruebas de unidad vs. prueba de logro de nivel

Los 120 reactivos finales son seis evaluaciones objetivas de unidad (20 por unidad). El currículo maestro define además una prueba de logro A1 de 35 minutos con Listening, Reading/Grammar, Writing y Speaking. Son instrumentos distintos. No se deben etiquetar los 120 reactivos como el examen integral del nivel.

### 4.5 Listening, Speaking y medios

Los seis ZIP individuales contienen guías, bancos GIFT, CSV y LEEME, pero la inspección de sus listados no encontró archivos MP3, WAV, video ni archivos de imagen. Los propios LEEME indican que no se incluyen audios/videos y que la práctica oral de las versiones text-only no es evidencia certificada. Los ocho guiones de audio del currículo maestro siguen siendo guiones, no archivos reproducibles.

## 5. Resumen del contenido de los paquetes

| Paquete | Archivos principales | Nota de control |
|---|---|---|
| A1.1 | Guía DOCX, GIFT práctica/final, CSV, LEEME | CSV dice 40 para práctica; README/GIFT confirman 50 |
| A1.2 | Guía DOCX, GIFT práctica/final, CSV, LEEME y revisión QA A1.1/A1.2 | 60 de práctica: 50 MCQ + 10 respuesta corta |
| A1.3 | Guía DOCX, GIFT práctica/final, CSV, LEEME | 30 de práctica; CSV no lista cuestionario de práctica de manera explícita |
| A1.4 | Guía DOCX, GIFT práctica/final, CSV, LEEME | 50 de práctica; evaluación final y tarea escrita se proponen como actividades separadas |
| A1.5 | Guía DOCX, GIFT práctica/final, CSV, LEEME | 40 de práctica, 20 de evaluación objetiva; escritura y speaking separados |
| A1.6 | Guía DOCX, GIFT práctica/final, CSV, LEEME | 40 de práctica, 20 de evaluación objetiva; escritura y speaking separados |

La estructura de los CSV cambia entre paquetes: A1.1/A1.2 usan cinco columnas en español; A1.3 usa cuatro columnas; A1.4–A1.6 usan siete columnas en inglés. Se debe mantener un crosswalk normalizado sin sobrescribir originales ni perder IDs estables.

## 6. Reglas para una importación futura

1. Usar el banco consolidado de práctica de 270 y el consolidado final de 120 una sola vez, en categorías separadas.
2. No importar además los GIFT individuales de los ZIP, pues duplicarían preguntas.
3. Mantener práctica formativa (intentos/feedback) separada de las evaluaciones de unidad y de la prueba integradora A1.
4. Corregir y aprobar el CSV A1.1 y completar la actividad de práctica A1.3 en el mapa maestro.
5. Armonizar formalmente el 80% de los LEEME frente al criterio fuente de 70% más tareas abiertas.
6. Crear actividades Writing/Speaking como tareas separadas con rúbricas, evidencia auténtica y evaluadores; un guion o un ejemplo no es calificación.
7. No activar Listening evaluado hasta tener audio con derechos, revisión editorial y reproducción verificada.
8. Importar primero en sandbox, comprobar número y categorías de preguntas, opciones, claves, retroalimentación, UTF-8, intentos, calificaciones, finalización, backup y restore.
9. Ejecutar pruebas con cuentas ordinarias de estudiante y docente, no solo con admin.
10. Registrar cada importación con fecha, commit, hash, versión y evidencia.

## 7. Estado en Moodle UDO

Los bancos consolidados de 270 y 120 no están verificados como importados en el Moodle actual. El curso de producción contiene seis cuestionarios generados aparte con 12 preguntas cada uno y un cuestionario integrador de 20 preguntas; no se ha comprobado equivalencia ID por ID con los bancos GIFT. Los intentos y finalización global configurados para esos cuestionarios son controles del piloto y no convierten esos tests en instrumentos de certificación.

## 8. Huellas de archivo analizadas

| Archivo | Bytes | SHA-256 |
|---|---:|---|
| UMI_A1_Practica_270_Preguntas_GIFT_3.gift | 47.842 | ffd5f0d33afa56bad57280295e079393df67bd69be8ebb3ec48ce39abfe78364 |
| UMI_A1_Evaluacion_120_Preguntas_GIFT_3.gift | 22.891 | af1fed9ca4476f5a6a4fbf54d5744c285f1fb22830a16db8ce472aeb7068d0cc |

Los ZIP de los seis paquetes se conservaron y se calcularon sus hashes en la auditoría local. No se modificó ninguno de los archivos fuente.

## 9. Dictamen

**Estructura GIFT: conforme en conteo, unicidad de IDs y existencia de una sola opción correcta por reactivo MCQ. Validación académica: pendiente. Importación en Moodle: no verificada. Certificación: no apta.** El siguiente paso legítimo es conciliar mapas, umbrales y tareas abiertas, obtener autorización de uso del material y después ejecutar una importación de prueba en un curso aislado.
## 10. Validación de bloques GIFT multilínea y categorías

Se ejecutó una segunda lectura consciente de GIFT multilínea, de forma que una pregunta pueda abarcar varias líneas y el bloque se cierre en una línea posterior. Resultado:

| Control adicional | Práctica | Evaluación final |
|---|---:|---:|
| Bloques completos detectados | 270 | 120 |
| IDs repetidos | 0 | 0 |
| Bloques con apertura/cierre de llaves anómalo | 0 | 0 |
| Categorías A1.1 | 50 | 20 |
| Categorías A1.2 | 60 | 20 |
| Categorías A1.3 | 30 | 20 |
| Categorías A1.4 | 50 | 20 |
| Categorías A1.5 | 40 | 20 |
| Categorías A1.6 | 40 | 20 |

Esto confirma que las preguntas A1.3 son multilínea y no deben clasificarse como registros dañados por un analizador que espere una sola línea por reactivo.

Una cuenta bruta de caracteres '=' puede contar signos que aparecen en el feedback explicativo o varias respuestas aceptadas de una pregunta corta (por ejemplo, variantes ortográficas de una contracción). Por ello no debe interpretarse como número de opciones correctas de una pregunta MCQ. El examen estructural de opciones identifica un solo marcador de respuesta correcta en los reactivos de selección múltiple; una revisión semántica humana de sus claves sigue pendiente.

El GIFT consolida exactamente las seis categorías de práctica y las seis de evaluación final descritas en la tabla de recuento. No se encontró pérdida de la categoría A1.3 ni del resto de las preguntas.