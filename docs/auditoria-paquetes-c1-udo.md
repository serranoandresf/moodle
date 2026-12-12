# Auditoría de paquetes C1.1–C1.6 — UDO

**Fecha de corte:** 12 de diciembre de 2026  
**Alcance:** seis paquetes completos de inglés C1.1–C1.6 localizados en la Biblioteca.  
**Estado:** auditoría documental, de integridad y bancos GIFT; no equivale a aprobación académica, importación Moodle, pilotaje ni certificación MCER.

## 1. Resultado ejecutivo

Se localizaron seis paquetes completos C1.1–C1.6. Cada ZIP contiene nueve archivos: guía del estudiante, guía docente, instrucciones LEEME, manifiesto SHA-256, banco GIFT de práctica, banco GIFT final, clave/rúbricas, CSV de estructura Moodle y un gráfico/visual de datos ficticios.

Los seis ZIP superan CRC y los seis manifiestos verifican ocho archivos cada uno: **48/48 entradas SHA-256 correctas**. Cada mapa Moodle tiene 11 actividades con IDs únicos: 66 filas/IDs en total.

Los bancos contienen **240 preguntas de práctica y 120 preguntas objetivas finales (360 en total)**. Los 360 IDs son únicos; todos los ítems tienen exactamente un bloque de respuesta GIFT y una respuesta correcta: 320 reactivos de opción múltiple y 40 de verdadero/falso. La revisión automatizada cotejó las 360 respuestas con las entradas numeradas de las claves docentes y no encontró discrepancias.

Los seis paquetes declaran que las evaluaciones y umbrales son propuestas no validadas para pilotaje. Los guiones de Listening aparecen como texto, no como archivos de audio. No se encontraron MP3, WAV ni video en ninguno de los seis ZIP. Las guías prohíben calificar Listening o Speaking sin audio reproducible o evidencia oral auténtica.

Se detectó una diferencia en los valores numéricos del campo `grade_or_weight` de los mapas: C1.1 y C1.2 suman 120; C1.3 suma 110; C1.4, C1.5 y C1.6 suman 100. Los documentos no aclaran si los tres primeros valores son puntos brutos o ponderaciones porcentuales. No se deben normalizar ni cargar al gradebook sin decisión académica expresa.

## 2. Inventario por unidad

| Unidad | Tema | Banco práctica | Banco final | Actividades Moodle | Recursos visuales |
|---|---|---:|---:|---:|---:|
| C1.1 | Cities and the built environment | 40 | 20 | 11 | Gráfico Brindle |
| C1.2 | Money, markets and business | 40 | 20 | 11 | Gráfico Northbridge |
| C1.3 | Media, information and truth | 40 | 20 | 11 | Gráfico Media Literacy |
| C1.4 | Language, culture and identity | 40 | 20 | 11 | Gráfico Heritage Language Use |
| C1.5 | Science, ethics and the future | 40 | 20 | 11 | Gráfico Science Communication |
| C1.6 | Law, governance and public policy | 40 | 20 | 11 | Gráfico Voter Turnout |
| **Total** | **6 unidades** | **240** | **120** | **66** | **6** |

Cada mapa contiene actividades de introducción, vocabulario, gramática, habilidades de datos, lectura, escritura, práctica/ensayo de Listening, práctica oral, proyecto integrado, banco de práctica y evaluación objetiva final. Los mapas son especificaciones de montaje, no cursos MBZ.

## 3. Integridad de archivos y estructura

| Control | Resultado |
|---|---|
| ZIP/CRC | 6 de 6 ZIP sin error CRC |
| Manifiestos | 6 manifiestos, 8/8 archivos verificados por unidad |
| Integridad total | 48/48 SHA-256 correctos |
| GIFT práctica | 240 preguntas, 240 IDs únicos |
| GIFT final | 120 preguntas, 120 IDs únicos |
| IDs combinados | 360/360 únicos, sin colisiones entre unidades |
| Estructura GIFT | 360 preguntas con un solo bloque de respuesta; sin preguntas sin respuesta marcada |
| Tipos de pregunta | 320 opción múltiple; 14 TRUE y 26 FALSE |
| Claves docentes | 60 respuestas por unidad; 360/360 coinciden con el valor GIFT correcto en el cotejo automatizado |
| Mapas Moodle | 66 filas; 66 IDs únicos y no vacíos |
| Categorías GIFT | Las 12 rutas (Practice y Final por unidad) están incluidas en `$CATEGORY` |
| Recursos visuales | 6 PNG, uno por unidad |
| Audio/video | 0 archivos MP3/WAV/video localizados |

El control automatizado confirma integridad, IDs y concordancia entre la clave textual y la opción correcta del GIFT. No demuestra que los reactivos midan adecuadamente el nivel C1 ni reemplaza la revisión por especialista.

## 4. Tipos de reactivo

| Unidad | Práctica MCQ | Práctica TRUE | Práctica FALSE | Final MCQ | Final TRUE | Final FALSE |
|---|---:|---:|---:|---:|---:|---:|
| C1.1 | 40 | 0 | 0 | 20 | 0 | 0 |
| C1.2 | 36 | 1 | 3 | 20 | 0 | 0 |
| C1.3 | 30 | 4 | 6 | 16 | 2 | 2 |
| C1.4 | 32 | 3 | 5 | 16 | 1 | 3 |
| C1.5 | 36 | 1 | 3 | 18 | 1 | 1 |
| C1.6 | 36 | 1 | 3 | 20 | 0 | 0 |
| **Total** | **210** | **10** | **20** | **110** | **4** | **6** |

Las preguntas TRUE/FALSE tienen su respuesta marcada con el literal correspondiente, no con el operador `=` usado por opción múltiple. No son claves ausentes.

## 5. Umbrales y naturaleza de la evaluación

Los README de los seis paquetes describen una prueba objetiva final de 20 reactivos con umbral orientativo **14/20 (70%)** y bancos de práctica de 40 reactivos. Los documentos señalan expresamente que los umbrales están sujetos a pilotaje y revisión académica.

Este 14/20 se refiere a las pruebas objetivas por unidad de los paquetes C1.1–C1.6. No equivale a una prueba de logro C1 integral ni sustituye la regla curricular general de logro de nivel (75% más aprobación de tareas abiertas). Tampoco es un examen IELTS/TOEFL oficial ni una certificación MCER.

Los productos escritos (informes, cartas, policy briefs, ensayos y proyectos) aparecen asociados a rúbricas y evidencias separadas. Los desempeños orales requieren una grabación o interacción observada, una rúbrica adecuada y evaluación humana; no se pueden aprobar leyendo el guion o transcripción.

## 6. Hallazgo de ponderación — discrepancia entre mapas

| Unidad | Suma de valores numéricos en `grade_or_weight` | Estado |
|---|---:|---|
| C1.1 | 120 | Reconciliar antes de configurar gradebook |
| C1.2 | 120 | Reconciliar antes de configurar gradebook |
| C1.3 | 110 | Reconciliar antes de configurar gradebook |
| C1.4 | 100 | Suma aritmética 100; ponderación aún requiere aprobación |
| C1.5 | 100 | Suma aritmética 100; ponderación aún requiere aprobación |
| C1.6 | 100 | Suma aritmética 100; ponderación aún requiere aprobación |

El encabezado de los CSV es `grade_or_weight`; los paquetes no explican de forma suficiente por qué los tres primeros mapas suman 110–120 mientras los tres últimos suman 100. No se puede asumir que se trate de puntos brutos, porcentajes o error tipográfico. Debe definirse el denominador, la relación entre cuestionario objetivo y tareas abiertas, y el tratamiento de actividades formativas antes de trasladarlo a Moodle.

## 7. Audio y evidencia oral

En cada unidad aparecen actividades `Page / Audio (when produced)` o equivalentes, con guiones de escucha y tareas de interacción. Esos guiones no son grabaciones. Los README de todos los paquetes dicen:
- no calificar Listening sin audio reproducible y condiciones de escucha documentadas;
- no calificar Speaking sin archivo oral o interacción observada;
- no convertir un guion o transcripción en una nota oral.

Los mapas ocultan expresamente algunas actividades de Speaking hasta habilitar audio: C1.1-07, C1.2-07, C1.3-07 y C1.4-08. C1.5/C1.6 contienen actividades de escucha/voz que también dependen de audio futuro, aunque sus filas del mapa se mantienen visibles como práctica o placeholder. No se encontró recurso sonoro final en los seis ZIP.

## 8. Medios visuales y datos ficticios

Cada unidad contiene un gráfico PNG asociado con el aprendizaje de descripción y análisis de datos. Los README advierten que las cifras o escenarios son ficticios (Brindle/Corvane, Northbridge, panel de hábitos informativos, Riverside, Science Communication y Voter Turnout). No deben citarse como estadísticas o lugares reales. Al adaptar para UDO deben conservarse avisos de datos sintéticos y texto alternativo accesible.

## 9. Estado respecto a Moodle UDO

Los seis ZIP recomiendan trabajar primero en un curso de pruebas, importar GIFT por separado a Practice y Final, crear las actividades manualmente con el CSV, proteger claves y probar caracteres/feedback/gradebook. Los documentos dejan claro que GIFT importa preguntas, pero no crea automáticamente cuestionarios, tareas, rúbricas, restricciones, calificaciones ni finalización.

No existe evidencia de importación o publicación de C1.1–C1.6 en Moodle producción. El campus actual continúa con el piloto A1. No se debe afirmar que C1 ya está activo o disponible al estudiante.

## 10. Acciones antes de importar

1. Verificar derechos de uso/adaptación y adopción formal de las unidades UMI por la persona jurídica titular de UDO.
2. Reconciliar el significado de los valores `grade_or_weight` en C1.1–C1.3 y aprobar una política coherente para los seis mapas.
3. Mantener 14/20 como propuesta de pilotaje para cuestionario de unidad, no como política vigente ni examen de logro C1.
4. Producir, licenciar, revisar y probar seis recursos de audio; conservar transcripciones y checksum.
5. Completar tareas auténticas de Speaking con prompts, grabación/interacción, rúbrica y moderación; conservar ocultas las actividades marcadas como dependientes de audio.
6. Importar cada GIFT una sola vez a staging, revisar categorías, caracteres, feedback y claves por rol docente/estudiante.
7. Montar 66 actividades conservando IDs, pero no cargar pesos al gradebook hasta resolver las sumas y obtener aprobación.
8. Ejecutar las pruebas de aceptación, accesibilidad y restauración antes de cualquier liberación.

## 11. Fuentes cotejadas

- UMI_C1.1_Paquete_Completo_v1.zip.
- UMI_C1.2_Paquete_Completo_v1.zip.
- UMI_C1.3_Paquete_Completo_v1.zip.
- UMI_C1.4_Paquete_Completo_v1.zip.
- UMI_C1.5_Paquete_Completo_v1.zip.
- UMI_C1.6_Paquete_Completo_v1.zip.

El contenido se mantiene como material heredado de trabajo UMI y no constituye una aprobación institucional de UDO.