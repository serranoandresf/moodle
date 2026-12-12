# Auditoría de paquetes B1.1–B1.6 y evaluación acumulativa — UDO

**Fecha de corte:** 12 de diciembre de 2026  
**Alcance:** seis unidades B1, paquete maestro B1 y evaluación acumulativa de 60 ítems.  
**Estado:** auditoría documental, estructural y de integridad. No equivale a importación Moodle, aprobación académica ni certificación MCER.

## 1. Resultado ejecutivo

Se localizaron las seis unidades B1.1–B1.6 y un paquete maestro que las reúne junto con la evaluación acumulativa. Cada unidad tiene 40 preguntas de práctica y 20 preguntas objetivas finales. La evaluación acumulativa añade 60 preguntas, 10 por unidad, y dos tareas de escritura calificadas con rúbrica.

Los seis ZIP individuales superan CRC e integridad SHA-256; los 53 archivos enumerados en el manifiesto del paquete maestro también verifican. Todos los archivos de los seis paquetes individuales coinciden byte a byte con la copia correspondiente dentro del paquete maestro.

Los bancos GIFT de unidades y la evaluación acumulativa tienen IDs únicos dentro de cada banco y una respuesta correcta marcada por pregunta. El paquete maestro no contiene audio ni video; los propios documentos indican que no debe presentarse como certificación B1 integral.

## 2. Inventario por unidad

| Unidad | Título | Práctica | Final objetiva | Filas del mapa Moodle | IDs únicos |
|---|---|---:|---:|---:|---:|
| B1.1 | Studying and Learning | 40 | 20 | 18 | 18 |
| B1.2 | Memories and Childhood | 40 | 20 | 12 | 12 |
| B1.3 | Technology and Trends | 40 | 20 | 12 | 12 |
| B1.4 | Problems and Opinions | 40 | 20 | 11 | 11 |
| B1.5 | How Things Are Made | 40 | 20 | 18 | 18 |
| B1.6 | News and Society | 40 | 20 | 10 | 10 |
| **Total por unidad** | **6 unidades** | **240** | **120** | **81** | **81** |

Los mapas son especificaciones de construcción; no son archivos de restauración MBZ. Las cantidades de actividades varían por unidad y se deben conservar los IDs estables cuando se monte el curso.

## 3. Paquete maestro B1

El archivo UMI_B1_Paquete_Maestro.zip incluye carpetas B1.1–B1.6 y una carpeta de evaluación acumulativa. El archivo maestro contiene:
- 6 paquetes completos de unidad;
- evaluación acumulativa objetiva de 60 ítems (10 por unidad);
- dos tareas integradas de escritura con rúbricas;
- guía del estudiante, guía docente y CSV de estructura de evaluación;
- un manifiesto SHA-256 de 53 archivos.

El manifiesto maestro verifica **53 de 53 archivos**. Los archivos que aparecen en las unidades dentro del paquete maestro coinciden con los correspondientes ZIP individuales. Las copias adicionales de B1.1, B1.2 y B1.6 son idénticas a su respectivo paquete principal.

## 4. Duplicados de la Biblioteca

Se localizaron tres pares de ZIP idénticos:

| Pares | Resultado |
|---|---|
| UMI_B1.1.zip / UMI_B1.1_Completo.zip | SHA-256 idéntico: 69adbb9e1c5cb8aed18c6cba6ae283e7a19ce9b8fef844a3cf066ab7c724425c |
| UMI_B1.2.zip / UMI_B1.2_Completo.zip | SHA-256 idéntico: 57da0915a2428cfde107386e32bbd2dda4579c04f47feff7fc2d45208bcb4ca5 |
| UMI_B1.6.zip / UMI_B1.6_Completo.zip | SHA-256 idéntico: 0604ffd55e17373e19682529a5806a59a429104ad727bc335bd3949caf647b28 |

Son copias, no revisiones distintas. Se debe seleccionar una única copia por unidad y no duplicar bancos ni actividades al importar.

## 5. Controles GIFT

| Control | Resultado |
|---|---|
| Bancos de práctica | 6 × 40 = 240 ítems; IDs únicos por banco |
| Evaluación objetiva por unidad | 6 × 20 = 120 ítems; IDs únicos por banco |
| Evaluación acumulativa | 60 ítems; IDs únicos; 10 por unidad |
| Respuesta correcta marcada | 420/420 registros GIFT con una marca válida |
| Opciones | Bancos unitarios con una estructura de opción múltiple; QA B1.2–B1.5 registra cuatro opciones por ítem |
| Distribución de respuesta correcta | QA B1.4: práctica 10 por A/B/C/D, final 5 por A/B/C/D; QA B1.5 igual |

El contador de respuestas distingue el marcador GIFT de la opción correcta de los signos «=» que aparecen dentro del texto de retroalimentación. La comprobación estructural no demuestra por sí misma la calidad pedagógica o semántica de todas las respuestas.

## 6. Evaluación acumulativa B1

La documentación del paquete maestro describe:
- Parte objetiva: 60 preguntas (10 por unidad), 60 puntos; umbral provisional 45/60 (75%).
- Escritura integrada 1: 20 puntos, texto de 160–180 palabras.
- Escritura integrada 2: 20 puntos, texto de 180–220 palabras.
- Criterio provisional adicional: al menos 14/20 en cada tarea escrita.
- Total de referencia: 100 puntos.

Estos umbrales se deben pilotear y calibrar antes de convertirse en política académica. La propia guía docente pide análisis de dificultad/discriminación de ítems y doble corrección de muestras escritas para revisar consistencia.

La evaluación no contiene Listening ni Speaking y el propio paquete señala que no acredita automáticamente el nivel B1 integral del MCER.

## 7. Criterios por unidad y diferencias internas

Las guías de B1.1–B1.6 proponen un umbral objetivo de 75%, pero los criterios de escritura no son idénticos:
- B1.1: la instrucción del paquete propone 75% en prueba objetiva y al menos 3/4 en cada criterio de la rúbrica escrita.
- B1.2–B1.6: varias guías proponen 14/20 para la tarea escrita, además del 75% objetivo.
- B1.4 y B1.5 incluyen QA JSON con distribución equilibrada de claves y criterios provisionales; B1.1 y B1.6 no muestran el mismo archivo QA JSON.

Antes de crear un libro de calificaciones consolidado, el Consejo Académico debe definir si estas diferencias se mantienen por unidad o se armonizan y cómo se recupera una tarea no aprobada.

## 8. Medios y destrezas

No se encontraron archivos de audio o video separados dentro del paquete maestro ni de los ZIP unitarios. Los guiones o tareas orales de práctica no constituyen evidencia de comprensión auditiva o producción/interacción oral evaluada.

Las guías de las unidades y del examen acumulativo declaran que Listening y Speaking no se certifican en esta versión. Antes de usar B1 como programa de cuatro destrezas se requieren audios reproducibles, transcripciones y tareas de escucha; además, tareas orales auténticas, grabación/interacción, rúbricas, evaluadores, moderación y controles de privacidad.

## 9. Variaciones de categorías GIFT

B1.1, B1.2 y B1.3 incluyen directivas $CATEGORY en sus bancos. B1.4, B1.5 y B1.6 no las incluyen; tampoco la evaluación acumulativa de 60 ítems. Durante la importación se debe seleccionar explícitamente la categoría correcta para cada banco y comprobar en Moodle que Practice y Assessment queden separados.

Los CSV de B1.1–B1.6 tienen cabeceras y formatos distintos. Sus IDs son únicos, pero es necesario normalizar los mapas para una implementación conjunta sin perder los identificadores originales.

## 10. Estado respecto a Moodle UDO

No hay evidencia de que B1.1–B1.6 o la evaluación acumulativa hayan sido importadas a Moodle producción. El sitio en producción continúa teniendo el piloto A1. Los paquetes B1 se describen como materiales de montaje para pruebas; el GIFT crea preguntas de banco, no crea automáticamente páginas, libros, tareas, rúbricas, cuestionarios, restricciones ni finalización.

El paquete maestro indica expresamente que no es un MBZ y recomienda primero la importación en un entorno de pruebas. No publicar ni matricular cohortes hasta resolver derechos de uso, aprobación curricular, evaluación de cuatro destrezas y aceptación técnica.

## 11. Acciones siguientes

1. Verificar derechos y adopción de los materiales UMI antes de publicar los contenidos como UDO.
2. Elegir una sola copia de B1.1, B1.2 y B1.6; conservar el paquete maestro como la fuente consolidada preferida.
3. Importar los bancos en staging; asignar manualmente las categorías B1.4–B1.6 y el banco acumulativo; revisar codificación, opciones y retroalimentación.
4. Normalizar los seis mapas de actividades y mantener los IDs originales.
5. Aprobar o armonizar los umbrales de escritura de B1.1–B1.6 y la evaluación acumulativa.
6. Diseñar y probar evidencias de Listening/Speaking antes de afirmar dominio integral B1.
7. Ejecutar pruebas con roles estudiante/docente, revisión de notas, finalización, apelación, accesibilidad y restauración.

## 12. Fuentes cotejadas

- UMI_B1_Paquete_Maestro.zip y SHA256SUMS_UMI_B1.txt.
- UMI_B1.1.zip, UMI_B1.2.zip, UMI_B1.3_Completo.zip, UMI_B1.4_Completo.zip, UMI_B1.5.zip y UMI_B1.6.zip.
- LEEME, QA JSON disponibles, GIFT, CSV y claves/guías docentes dentro de cada paquete.

El material heredado se mantiene como fuente de trabajo, no como aprobación institucional de UDO.