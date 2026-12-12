# Auditoría técnica y académica de paquetes A2.1–A2.6 — UDO

**Fecha de corte:** 12 de diciembre de 2026  
**Alcance:** seis paquetes fuente A2 localizados en la Biblioteca. Auditoría de integridad de archivos, bancos GIFT, mapas Moodle y límites declarados por cada paquete.  
**Estado:** documentación de preparación para piloto; no es aprobación académica ni prueba de importación en Moodle.

## 1. Resultado ejecutivo

Se localizaron los seis paquetes A2.1 a A2.6. Los seis archivos ZIP superan la prueba CRC y cada manifiesto SHA-256 verifica los seis archivos incluidos: 36 comprobaciones de integridad correctas.

Los bancos contienen **230 preguntas de práctica y 120 de evaluación final (350 en total)**. Las preguntas tienen identificadores únicos y una respuesta correcta marcada en cada bloque GIFT. Se encontró un registro correspondiente por ID en las guías docentes; la comparación automatizada es un control preliminar, no una revisión pedagógica independiente de los 350 reactivos.

Los seis paquetes declaran que son borradores para piloto/revisión docente, no publicaciones institucionales validadas. Ninguno contiene archivos de audio/video ni una función de captura oral evaluable. En consecuencia, la oferta A2 no demuestra Listening ni Speaking y no puede presentarse como certificación integral A2.

## 2. Inventario de paquetes

| Unidad | Archivo principal | GIFT práctica | GIFT final | Actividades del mapa | IDs del mapa | Categoría GIFT incluida |
|---|---|---:|---:|---:|---:|---|
| A2.1 — Last Weekend | UMI_A2.1_Paquete_Moodle_v1.zip | 30 | 20 | 17 | 17 únicos | Sí, práctica y final |
| A2.2 — Plans and Weather | UMI_A2.2_Completo.zip | 40 | 20 | 16 | 16 únicos | Sí, práctica y final |
| A2.3 — Travel | UMI_A2.3_Completo.zip | 40 | 20 | 16 | 16 únicos | Sí, práctica y final |
| A2.4 — Health | UMI_A2.4_Completo.zip | 40 | 20 | 16 | 16 únicos | No; asignar categoría manualmente al importar |
| A2.5 — Work | UMI_A2.5_Completo.zip | 40 | 20 | 16 | 16 únicos | No; asignar categoría manualmente al importar |
| A2.6 — Life Experiences | UMI_A2.6_Completo.zip | 40 | 20 | 15 | 15 únicos | No; asignar categoría manualmente al importar |
| **Total** | **6 unidades** | **230** | **120** | **96** | **96 únicos** | **Variación entre paquetes** |

Cada paquete contiene siete componentes: guía del estudiante, instrucciones LEEME, manifiesto SHA256, banco GIFT de práctica, banco GIFT final, clave/rúbricas docentes y mapa CSV de actividades.

## 3. Controles estructurales

| Control | Resultado | Alcance / limitación |
|---|---|---|
| Integridad ZIP/CRC | 6 de 6 pasan | Los archivos ZIP abren y no muestran error CRC |
| SHA-256 | 36 de 36 pasan | Seis entradas por paquete cotejadas con su manifiesto |
| Conteo GIFT | 350 preguntas | 230 práctica + 120 finales |
| IDs de preguntas | Únicos | Sin duplicados por ID entre los 12 bancos ni entre unidades |
| Marca de respuesta correcta | 350 de 350 con una marca | Comprobación estructural; no demuestra validez pedagógica |
| Claves docentes | 350 registros enlazados por número | Coincidencia textual automatizada; requiere revisión humana |
| IDs de actividad Moodle | 96 de 96 únicos | Los seis mapas tienen filas y campos de ID sin duplicados/vacíos |
| Audio/video dentro de los ZIP | Ninguno | No hay MP3/WAV/video; los guiones/modelos textuales no son medios reproducibles |

## 4. Integridad y duplicidad de A2.5

La Biblioteca contiene dos archivos con nombre diferente: UMI_A2.5_Completo.zip y UMI_A2.5_Paquete_Moodle_v1.zip. Ambos tienen exactamente el mismo SHA-256:

59ce34dc945e0d9bf76d2cc2645188f2e537fb9530a38895ae04f30b06b895be

Son copias idénticas del mismo paquete, no dos versiones. Debe tratarse como un único paquete y evitar importar ambos conjuntos de bancos, lo que duplicaría preguntas.

## 5. Evaluación y rúbricas

Los seis paquetes incluyen un cuestionario final de 20 preguntas objetivas y un umbral inicial de 75% (15/20). Los README y guías dicen expresamente que este umbral es una propuesta inicial sujeta a pilotaje y aprobación académica; no es una política institucional vigente.

Las tareas abiertas se califican aparte con una rúbrica docente. La estructura varía entre unidades:
- A2.1–A2.4: producto final escrito con rúbrica de 100 puntos; la tarea debe calificarse separadamente del cuestionario objetivo.
- A2.5: dos tareas escritas (correo de solicitud y perfil profesional), cada una con rúbrica sugerida de 15 puntos y umbral inicial de 11/15.
- A2.6: una tarea escrita de 100–120 palabras, rúbrica sugerida de 15 puntos y umbral inicial de 11/15.

Estas reglas no deben armonizarse automáticamente. Es necesario decidir si se mantienen las evaluaciones por unidad distintas o se aprueba una política común; documentar pesos, umbrales, recuperación y calibración antes de activar notas de alto impacto.

## 6. Medios, cuatro destrezas y límites

Todos los paquetes identifican lectura, vocabulario, gramática y escritura como sus principales evidencias. Las actividades orales son ensayos guiados, lectura de diálogos o preguntas para practicar; no incluyen captura de voz, examen oral grabado ni rúbrica de Speaking desplegada.

No hay audio real en ninguno de los seis ZIP. Los paquetes indican que no debe activarse una prueba de Listening a partir de un guion escrito. Por ello:
- no marcar Listening como funcional ni evaluado;
- no marcar Speaking como evaluado por el hecho de que exista una página de ensayo oral;
- no usar la aprobación del cuestionario de 20 preguntas como prueba del nivel A2 global;
- no generar certificados a partir de finalización técnica de páginas, cuestionarios o tareas escritas.

## 7. Variaciones de implementación

### 7.1 Categorías GIFT

A2.1, A2.2 y A2.3 incluyen directivas $CATEGORY en ambos bancos. A2.4, A2.5 y A2.6 no las incluyen. En estos tres últimos paquetes, el administrador debe seleccionar explícitamente la categoría de destino durante la importación; no debe confiar en que el GIFT cree automáticamente la categoría.

### 7.2 Formato de mapas Moodle

A2.1 utiliza una tabla de siete columnas en español con columna «Nivel» y «ID estable». A2.2–A2.4 usan seis columnas en español. A2.5–A2.6 usan seis columnas con encabezados en inglés y otro patrón de identificación. Todos los IDs son únicos, pero los mapas deben normalizarse antes de integrarlos en un mapa curricular A2 consolidado.

### 7.3 No son cursos MBZ

Los CSV son especificaciones para construir páginas, libros, cuestionarios, tareas y criterios. No son copias de curso Moodle MBZ importables. GIFT importa preguntas al banco; no crea automáticamente las actividades o el curso. Cada mapa requiere montaje manual y pruebas.

## 8. Revisión temática de A2.4 Health

A2.4 trabaja lenguaje funcional para describir síntomas, indicar dónde y cuándo comenzaron, solicitar citas y pedir aclaraciones a personal sanitario o farmacéutico. El paquete incluye límites explícitos: no diagnosticar ni recomendar tratamientos; no solicitar datos clínicos reales del estudiante; para dudas sobre uso de medicamentos, dirigir a farmacéutico o profesional que los indicó.

Los ejemplos incluyen preguntas sobre medicamentos, alergias, recetas y efectos secundarios como práctica lingüística. La revisión docente debe conservar el límite de comunicación, no convertirse en asesoría sanitaria. No debe pedirse que el estudiante comparta diagnósticos, dosis ni historias clínicas personales.

## 9. Estado respecto a la plataforma UDO

Los paquetes A2.1–A2.6 no están demostrados como importados a Moodle producción. El entorno actual contiene el piloto Inglés A1 con seis cuestionarios de 12 preguntas y una evaluación integradora de 20 preguntas, y no hay evidencia de que estos paquetes A2 hayan sido publicados ni de que sus bancos estén activos.

Las instrucciones de cada paquete piden primero importación en un curso de pruebas, revisión de categorías/respuestas/retroalimentación, construcción de actividades y respaldo/restauración. No se debe importar a producción antes de validar derechos de uso, adopción académica y plan de migración.

## 10. Acciones siguientes

1. Confirmar derechos de uso/adaptación por parte del titular legal de UDO antes de trasladar el material UMI a una oferta institucional.
2. Normalizar los seis mapas CSV y conservar los IDs de actividad existentes.
3. Importar cada GIFT en staging una sola vez, creando/seleccionando categorías separadas de práctica y final.
4. Probar cada pregunta importada, feedback, acentos, símbolos, categorías y calificación con roles de estudiante y docente.
5. Mantener el 75% como propuesta hasta pilotaje y aprobación académica; revisar los umbrales de las tareas escritas de A2.5/A2.6 por separado.
6. Producir y validar recursos de audio con derechos documentados; diseñar evaluación auténtica de Speaking con grabación/interacción, rúbrica, evaluadores y moderación.
7. Ejecutar los casos de aceptación Moodle, restauración y accesibilidad antes de liberar cada unidad.
8. Mantener A2 oculto/bloqueado hasta superar los gates académicos, legales y técnicos.

## 11. Fuentes cotejadas

- UMI_A2.1_Paquete_Moodle_v1.zip.
- UMI_A2.2_Completo.zip.
- UMI_A2.3_Completo.zip.
- UMI_A2.4_Completo.zip.
- UMI_A2.5_Completo.zip y copia idéntica UMI_A2.5_Paquete_Moodle_v1.zip.
- UMI_A2.6_Completo.zip.

El contenido se considera fuente heredada de trabajo y no una aprobación institucional de UDO.