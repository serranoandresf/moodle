# Cotejo curricular y de paquetes fuente — 36 unidades A1–C2

**Corte:** 12 de diciembre de 2026  
**Alcance:** comparación entre el índice curricular maestro, los expedientes de trazabilidad de paquetes, las instrucciones de importación Moodle y el despliegue técnico observado en Railway.  
**Propósito:** separar estructura piloto de incorporación completa del currículo fuente. Este anexo no aprueba contenidos ni autoriza oferta académica.

## 1. Dictamen

Los seis cursos piloto A1–C2 existen en la instancia Moodle y sus constructores ejecutaron comprobaciones de integridad en el despliegue del 12 de diciembre. Sin embargo, no existe evidencia de que los 36 expedientes fuente estén completos e importados en Moodle.

El expediente maestro de trazabilidad, cuya línea base documental es del 7 de diciembre de 2026 y cuyo alcance es el espacio de trabajo compartido, identifica 18 de 36 paquetes principales completos y verificados por hash: B2.1–B2.6, C1.1–C1.6 y C2.1–C2.6. Los otros 18 expedientes (A1, A2 y B1) aparecen como no localizados en ese espacio de trabajo. Existen algunos archivos aislados de instrucciones A1.1–A1.3 en la biblioteca, pero no sustituyen los expedientes completos ni revierten la condición documental de recepción pendiente.

La línea base del 7 de diciembre registra 189 comprobaciones SHA-256 aprobadas, cero discrepancias/faltantes dentro de los paquetes examinados, 1.080 preguntas fuente en los 18 paquetes y cero importaciones Moodle confirmadas entonces. La lectura de Railway del 12 de diciembre cambia únicamente el estado del piloto técnico: hay seis cursos creados por los constructores personalizados. No demuestra que los GIFT, guías, actividades, claves y rúbricas originales se hayan importado.

## 2. Matriz de expediente fuente

| Bloque | Estado documental del expediente maestro | Decisión necesaria |
|---|---|---|
| A1.1–A1.6 | No localizado en la línea base del espacio compartido; hay algunos README sueltos, no un expediente completo por unidad | Recuperar los 6 paquetes originales, verificar hashes, contenido, preguntas, claves y rúbricas |
| A2.1–A2.6 | No localizado en la línea base del espacio compartido | Recuperar los 6 paquetes completos y verificarlos |
| B1.1–B1.6 | No localizado en la línea base del espacio compartido | Recuperar los 6 paquetes completos y verificarlos |
| B2.1–B2.6 | Paquetes presentes y hash-verificados; 6 unidades candidatas al mapa U19–U24 | Obtener aprobación firmada del crosswalk; no fijar equivalencia curricular antes del acta |
| C1.1–C1.6 | Seis paquetes independientes presentes; manifiestos verificados | Completar aprobación académica, medios y prueba/importación Moodle |
| C2.1–C2.6 | Seis paquetes independientes presentes; manifiestos verificados | Completar aprobación académica, audio/medios, prueba/importación Moodle y restricciones de roles |

El expediente registra 18 paquetes con componentes documentales completos. “Completo” significa que se identificaron los archivos requeridos y pasaron controles de integridad; no certifica corrección pedagógica, licencia de uso, alineación externa MCER ni publicación en Moodle.

## 3. Discrepancia entre el contenido fuente y el piloto Moodle

El índice maestro describe 36 unidades, todas con Listening, Reading, Writing y Speaking, y duraciones guiadas de 35–40 minutos. El manual completo estima alrededor de 22,4 horas para las 36 unidades, sin contar práctica adicional, repasos ni pruebas de logro.

Las guías de implementación de paquetes indican que:
- el CSV de carga crea una carcasa de curso, pero no las secciones ni las actividades;
- importar GIFT agrega preguntas al banco, pero no crea cuestionarios, tareas, rúbricas, restricciones, notas ni finalización;
- los recursos de estudiante deben separarse de las guías docentes y claves;
- Listening no debe calificarse sin audio reproducible y accesible;
- Speaking no debe calificarse sin respuesta oral grabada u observada, según el procedimiento aprobado.

Los paquetes documentales C1 y C2 especifican bancos de práctica de 40 preguntas y evaluaciones objetivas finales de 20 preguntas por unidad. El README A1.1 disponible especifica 40 preguntas de selección múltiple más 10 de respuesta corta para práctica y un bloque final de 20 preguntas. En cambio, los registros del despliegue actual muestran 12 preguntas en cada cuestionario de unidad y 15 preguntas en la evaluación objetiva final de cada nivel (A1 conserva además un repaso formativo de 20 preguntas). Por tanto, el contenido cuestionario actual no debe declararse equivalente a los bancos originales: necesita un cotejo pregunta por pregunta y, cuando proceda, importación controlada.

| Componente | Evidencia de fuente | Evidencia del piloto desplegado | Estado correcto |
|---|---|---|---|
| Estructura A1–C2 | Índice de 36 unidades | Seis cursos y 36 unidades creadas por constructores | Estructura técnica presente; crosswalk y contenido fuente pendientes |
| Bancos por unidad | En paquetes localizados: normalmente 40 ítems de práctica | 12 preguntas por cuestionario de unidad | Diferencia cuantitativa y semántica por reconciliar |
| Evaluación objetiva de unidad | En paquetes localizados: 20 ítems finales | 15 preguntas finales por nivel; no hay prueba de 20 por cada unidad fuente | No equivalente todavía |
| Recursos estudiantiles | Guías completas por paquete localizado | Páginas de unidad construidas por scripts; importación exacta de DOCX no demostrada | Crosswalk de contenidos pendiente |
| Guías docentes / claves | Archivos separados y etiquetados como uso exclusivo de docentes | No hay prueba de importación segura de todo el material docente | Mantener separado; no subir claves al espacio del estudiante |
| Listening | Guiones y requisitos de medios por paquete | Audio sintético de práctica en los seis pilotos | Recurso de práctica; validación de medios y del instrumento pendiente |
| Speaking | Actividad oral con evidencia y rúbrica | Páginas de auto-práctica; evaluación final requiere observación docente en vivo | Operación independiente y evidencia oral pendientes |

## 4. Hallazgos de mapeo y elementos suplementarios

El comité tiene pendiente aprobar el mapeo candidato B2.1→U19, B2.2→U20, B2.3→U21, B2.4→U22, B2.5→U23 y B2.6→U24. La coincidencia por título y secuencia no sustituye firma ni acta.

Los bloques B2.7 Cities and consumption, B2.8 Media and misinformation, B2.9 Ethics and difficult decisions y B2.10 Integrated project no tienen correspondencia numerada dentro de las 36 unidades del índice. Deben clasificarse formalmente como extensión, optativa, enriquecimiento o evaluación transversal antes de publicarse o sumarse al programa.

## 5. Audio y evidencia oral

El expediente de trazabilidad de audio C2 informa 23 pistas: un MP3 final confirmado; cinco solicitudes sin resultado individual devuelto tras un error de cuota, que no deben clasificarse como generadas ni fallidas; y 17 pistas no enviadas. La existencia de audio sintético en Moodle no demuestra que se hayan terminado y aprobado todas las pistas originales, ni acredita diversidad de acentos, accesibilidad, derechos o validez de medición.

No asignar nota de Listening a un guion escrito sin audio escuchable. No asignar nota de Speaking por abrir una página, leer un guion o practicar sin evaluación oral observada.

## 6. Horas y alcance de la ruta

El manual fuente suma aproximadamente 22,4 horas guiadas en las 36 unidades. La propuesta institucional de intensidad A1–C2 (180, 180, 180, 200, 200 y 220 horas) es una propuesta aparte, no horas demostradas. Deben construirse y registrarse tutorías, trabajo autónomo, proyectos, prácticas, evaluación y participación verificable para cumplir el plan que la autoridad competente apruebe. No se deben convertir minutos de lectura de páginas en horas de formación ni anunciar el recorrido de 41 semanas como garantía de alcanzar C2 o un puntaje de IELTS/TOEFL.

## 7. Orden de trabajo seguro

1. Recuperar los 18 expedientes A1/A2/B1 desde sus custodios oficiales; validar ZIP, hashes y permisos.
2. Congelar una copia de los seis cursos piloto y exportar banco de preguntas, actividad, restricciones y libro de calificaciones antes de cualquier cambio.
3. Para B2, aprobar primero el crosswalk curricular; clasificar B2.7–B2.10 por acta.
4. Para C1/C2, comparar cada guía de estudiante, matriz de actividades, GIFT, clave/rúbrica y medio con el curso Moodle correspondiente.
5. Generar una tabla de deduplicación por categoría, ID estable, texto de pregunta, respuestas, feedback y hash; no importar simultáneamente bancos consolidados e individuales duplicados.
6. Mantener claves, respuestas y rúbricas docentes en área restringida, con prueba de acceso negativo desde una cuenta estudiante.
7. Importar primero en un curso/copia de pruebas; verificar 40/20 (o el recuento particular del paquete) y las tareas abiertas, accesibilidad, notas y finalización.
8. Promover a producción solo después de prueba independiente, restauración verificada y aprobación académica.

**Prohibido como atajo:** importar en bloque los GIFT consolidados encima de las preguntas que crearon los constructores, reemplazar cursos con intentos de estudiantes, borrar cursos/actividades, o publicar claves docentes. Eso puede duplicar reactivos, romper finalizaciones o exponer respuestas.

## 8. Conclusión

El estado actual debe expresarse así: seis pilotos técnicos están desplegados; 18 paquetes fuente tienen evidencia documental completa en el expediente revisado y 18 (A1/A2/B1) requieren localizarse; el mapeo B2 sigue pendiente de aprobación; la incorporación de bancos y guías fuente a Moodle no está demostrada; y la validación integral de cuatro destrezas continúa pendiente. La preparación técnica de Moodle no debe confundirse con el cierre académico ni legal del programa.
