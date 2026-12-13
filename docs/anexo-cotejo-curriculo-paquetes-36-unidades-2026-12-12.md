# Cotejo curricular y de paquetes fuente — 36 unidades A1–C2

**Corte:** 12 de diciembre de 2026  
**Alcance:** comparación entre el índice curricular maestro, los expedientes de trazabilidad de paquetes, las instrucciones de importación Moodle y el despliegue técnico observado en Railway.  
**Propósito:** separar estructura piloto de incorporación completa del currículo fuente. Este anexo no aprueba contenidos ni autoriza oferta académica.

## 1. Dictamen

Los seis cursos piloto A1–C2 existen en la instancia Moodle y sus constructores ejecutaron comprobaciones de integridad en el despliegue del 12 de diciembre. Sin embargo, no existe evidencia de que los 36 expedientes fuente estén completos e importados en Moodle.

El manual maestro `CURSO_COMPLETO_IELTS_TOEFL_A1-C2.md` sí contiene los seis niveles y las 36 unidades con objetivos, vocabulario, gramática, modelos, ejercicios y tareas. La línea base del expediente maestro (7 de diciembre de 2026; espacio de trabajo compartido examinado) identifica 18/36 paquetes individuales de liberación completos y verificados por hash: B2.1–B2.6, C1.1–C1.6 y C2.1–C2.6. Los 18 paquetes individuales A1/A2/B1 aparecen como no localizados en ese espacio. Hay algunos README aislados A1.1–A1.3, pero no los ZIP/manifiestos y demás componentes de liberación completos. Por tanto, no falta el currículo textual base; falta recuperar y validar sus paquetes de distribución por unidad y demostrar la trazabilidad de la versión que se utilizó para construir Moodle.

La línea base del 7 de diciembre registra 189 comprobaciones SHA-256 aprobadas, cero discrepancias/faltantes dentro de los paquetes examinados, 1.080 preguntas fuente en los 18 paquetes y cero importaciones Moodle confirmadas entonces. La lectura de Railway del 12 de diciembre cambia únicamente el estado del piloto técnico: hay seis cursos creados por los constructores personalizados. No demuestra que los GIFT, guías, actividades, claves y rúbricas originales se hayan importado.

## 2. Matriz de expediente fuente

| Bloque | Estado documental del expediente maestro | Decisión necesaria |
|---|---|---|
| A1.1–A1.6 | El manual maestro contiene las seis unidades; los paquetes individuales de liberación no están localizados en la línea base; hay algunos README sueltos | Recuperar ZIP/manifiestos y materiales controlados por unidad; reconciliar con el manual maestro y el builder |
| A2.1–A2.6 | El manual maestro contiene las seis unidades y ejercicios; los paquetes individuales de liberación no están localizados en la línea base | Recuperar o regenerar desde fuente aprobada los paquetes completos y verificar hashes |
| B1.1–B1.6 | El manual maestro contiene las seis unidades y ejercicios; los paquetes individuales de liberación no están localizados en la línea base | Recuperar o regenerar desde fuente aprobada los paquetes completos y verificar hashes |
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

Los paquetes individuales ampliados localizados (B2/C1/C2) especifican normalmente 40 preguntas de práctica y 20 finales por unidad. No son idénticos, en volumen ni estructura, al manual maestro integrado. Como referencia, la unidad A2.1 del manual maestro contiene 12 reactivos de práctica; el builder A2 crea también 12, con varios reactivos y formatos cercanos al original, pero no con una correspondencia 1:1 completa (por ejemplo, cambia un ejercicio de ordenar palabras por selección múltiple y reorganiza/reemplaza algunos ítems). El despliegue actual crea 12 preguntas en los cuestionarios de unidad y 15 preguntas en la evaluación objetiva final del nivel (A1 conserva además un repaso formativo de 20 preguntas). No debe concluirse que todo banco esté incompleto solo por el recuento: hay que decidir qué versión es normativa (manual maestro o paquete ampliado), hacer un mapa de ítems por unidad y documentar sustituciones, adaptaciones y omissions antes de importar.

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


## 9. Reconciliación de versiones del material fuente

La biblioteca contiene al menos dos capas de fuente que no deben confundirse:

1. **Manual maestro integrado:** un documento amplio con las 36 unidades A1–C2. Contiene el recorrido didáctico completo por unidad, incluyendo objetivos, vocabulario, gramática, material de escucha/lectura, consejos de examen, ejercicios autocorregibles y tareas de producción. Este archivo es evidencia de que el contenido textual base de A1/A2/B1 sí existe.
2. **Paquetes de unidad ampliados:** ZIP y archivos separados para B2, C1 y C2, con guías de estudiante/docente, GIFT, CSV, claves/rúbricas, README y manifiestos SHA-256. En general incluyen bancos de 40 preguntas de práctica y evaluaciones de 20 preguntas. Son expedientes de distribución y QA más detallados, pero no se debe asumir automáticamente que sustituyen al manual maestro sin un acto de control de versión.

La unidad A2.1 del manual maestro contiene 12 ejercicios. El builder A2 conserva un cuestionario de 12 ítems y refleja numerosos objetivos y reactivos del manual, pero se observan cambios de formato y selección de preguntas. La página construida también es una versión web condensada de la unidad: el ejercicio completo vive en el cuestionario Moodle y las entregas abiertas se crean como actividades Moodle separadas. Por tanto, comparar únicamente el cuerpo de la página con el documento fuente exagera la brecha; la comparación debe considerar el conjunto de página + cuestionario + Writing + Speaking + recursos de audio.

**Control requerido:** elegir la fuente normativa de cada unidad y registrar versión/fecha/hash; luego cotejar objetivos, ejemplos, ejercicios, feedback, preguntas, tarea Writing, Speaking observado, audio y recursos. El conteo de preguntas por sí solo no determina equivalencia curricular. No importar los paquetes ampliados encima de cuestionarios existentes sin deduplicación, decisión académica y una copia de seguridad restaurable.


## 10. Discrepancia de intensidad horaria y duración del recorrido

El manual maestro establece aproximadamente **22,4 horas guiadas** para las 36 unidades, sin sumar práctica semanal adicional, repasos ni pruebas de logro. La propuesta de intensidad ETDH es una capa distinta: A1 180 h, A2 180 h, B1 180 h, B2 200 h, C1 200 h y C2 220 h; suma **1.160 horas**. La propuesta no es evidencia de horas programadas ni impartidas.

La ruta sugerida del manual plantea cinco días por semana, entre 30 y 60 minutos diarios, con una unidad por semana durante unas 41 semanas. Ese plan equivale a:
- 41 × 5 × 0,5 h = **102,5 horas** en el extremo de 30 minutos diarios;
- 41 × 5 × 1 h = **205 horas** en el extremo de 60 minutos diarios.

Por tanto, la ruta de 41 semanas no respalda 1.160 horas. Para completar 1.160 horas en 41 semanas habría que demostrar alrededor de **28,3 horas por semana** (aprox. 5,7 horas por día durante cinco días), o proponer una duración mayor y un calendario distinto. No debe inflarse el registro mediante tiempo de pantalla, páginas abiertas o estimaciones de lectura.

**Evidencia que falta:** para cada nivel, plan aprobado de intensidad horaria desglosado en horas de acompañamiento docente, tutorías, sesiones sincrónicas, trabajo autónomo guiado, proyectos, práctica de cuatro destrezas y evaluaciones; mecanismo de asistencia/participación o evidencia de entrega; responsables; calendario; y reglas de acumulación verificables. Las horas deben corresponder a actividades realmente planificadas y realizadas, con soporte en Moodle o expediente académico.

La duración mínima de 160 horas del Decreto 923 de 2024 se debe revisar por cada programa ETDH que se pretenda registrar; una propuesta de 180–220 horas puede superar el mínimo en papel, pero no lo acredita mientras no existan el plan, la aprobación y la evidencia de intensidad real.
