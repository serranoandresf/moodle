# Crosswalk de actividades del currículo fuente A1 — UDO

**Fecha de extracción:** 11 de diciembre de 2026  
**Estado:** inventario de trazabilidad; no demuestra que los materiales estén licenciados, aprobados o ya importados.

## 1. Alcance

Se extrajeron los IDs U01-Q01 a U06-Q24 del archivo curricular fuente. El inventario contiene 6 × 24 = 144 actividades, con tipo, destreza, modo formativo/sumativo y referencias de audio, lectura o imagen cuando la fuente las declara.

El CSV no copia preguntas, respuestas ni rúbricas; funciona como mapa de importación y QA. La tabla marca por defecto que no se ha verificado un equivalente exacto en Moodle; no se presume que una pregunta de selección múltiple de tema similar sea el mismo ítem.

## 2. Interpretación

- type y skill se transcriben de los metadatos de cada actividad fuente.
- mode=practice indica práctica en el archivo fuente; mode=graded indica actividad marcada como evaluación en la fuente.
- points=1 es la puntuación declarada en cada bloque fuente, no una decisión de política aprobada por UDO.
- las referencias apuntan a guiones, pasajes o briefs visuales de origen; un guion no equivale a MP3 y un prompt visual no equivale a imagen con derechos verificados.
- Writing/Speaking necesitan entrega/evidencia y calificación apropiadas; no se sustituyen con MCQ.
- un recurso se mantiene bloqueado hasta resolver derechos, revisión y prueba funcional.

## 3. Dictamen

El inventario permite planificar una importación controlada, pero no autoriza a trasladar material UMI a la oferta institucional sin verificar derechos y adopción formal. Las equivalencias actuales de Moodle no están reconciliadas a nivel de ID de origen.

## 4. Archivos de trabajo

- crosswalk-actividades-a1-udo.csv: 144 IDs, modalidad, destreza, tipo, referencias y próxima acción.
- inventario-recursos-a1-udo.csv: guiones de audio, pasajes de lectura y briefs visuales.