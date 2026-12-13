# Auditoría de audio, Listening y Speaking — C2 UDO

**Fecha de corte:** 12 de diciembre de 2026  
**Fuentes:** inventario de 23 pistas, estado de generación v3, guía de producción, inventario de 19 tareas Speaking/Listen & Repeat, rúbrica y marco de libro de calificaciones C2.  
**Estado:** auditoría documental y de estado de producción. No es aceptación de medios, aprobación de rúbrica ni evidencia de evaluación ejecutada.

## 1. Dictamen ejecutivo

El currículo C2 define 23 pistas de audio: 20 para U31–U36 y tres para EX-C2. El registro de generación v3 indica un MP3 final reportado para U31-AU01, cinco solicitudes enviadas sin resultado individual verificable después de un error de cuota, y 17 pistas a las que no se envió solicitud. La prueba de voz breve citada en el informe no forma parte del currículo y no debe usarse en Moodle.

Existe una inconsistencia interna en el CSV v3: la columna `audio_status` sigue diciendo `SSML_READY_AUDIO_NOT_GENERATED` en los 23 registros, mientras `generation_status_v3` marca U31-AU01 como `GENERATED_FINAL_MP3_CONFIRMED`. El informe v3 y el workbook de control también dicen 1 pista generada, 5 no verificadas y 17 no enviadas. Se toma la columna `generation_status_v3` como el estado documental más reciente, pero **U31-AU01 queda como reportada, no verificada en esta auditoría**: no se encontró un MP3 en la Biblioteca ni en el repositorio de archivos de esta conversación, y el enlace externo no pudo comprobarse desde el entorno disponible. No debe insertarse ni calificarse hasta obtener el archivo reproducible y pasar QA humano.

El límite de cuota que detuvo la generación fue informado como `insufficient monthly free speech allowance` (HTTP 402; no reintentable). El informe no contiene fecha de reinicio de cuota. No se han realizado reintentos ni se ha contratado/recargado ningún servicio.

El paquete también define 19 tareas orales y de repetición: 14 `speak` y 5 `repeat`; 12 marcadas `graded` y 7 `practice`. La rúbrica de cuatro criterios con 25% cada uno está marcada `PROPOSED_REQUIRES_APPROVAL`. La lista de QA tiene 15 controles y todos figuran `NOT_STARTED`. Por tanto, **C2 Listening/Speaking no está listo para evaluación sumativa ni para certificación**.

## 2. Estado de las 23 pistas

| Estado de generación v3 | Cantidad | Tratamiento en UDO |
|---|---:|---|
| MP3 final reportado (U31-AU01) | 1 | No verificado por reproducción/archivo disponible; mantener bloqueado |
| Solicitud enviada, resultado individual no verificable por cuota | 5 | No clasificar como generado ni como fallido; mantener bloqueado |
| No enviado | 17 | Guion preparado; audio no producido |
| **Total** | **23** | **0 pistas aceptadas por QA en este expediente** |

### 2.1 Pista U31-AU01

El reporte v3 identifica `Gallery tour: the Hartley Museum`, voz pública Neville - Warm & Easygoing, acento Australian English (`en-AU`), MP3 mono 44.1 kHz / 192 kbps y duración medida 59.744 segundos. También incluye una URL externa y señala que el reproductor/descarga estuvieron disponibles en chat. No se encontró un archivo MP3 en la Biblioteca ni una copia local accesible; el enlace no se pudo validar en esta auditoría. La pista se mantiene en estado **reported / not independently verified**, no `AUDIO_RECORDED` ni `QA_ACCEPTED`.

### 2.2 Cinco solicitudes no verificadas

`U31-AU02`, `U32-AU02`, `U32-AU03`, `U32-AU04` y `U33-AU01` fueron enviadas en un lote concurrente que devolvió un error de cuota mensual gratuita insuficiente. No hubo URL ni resultado individual. No se deben tratar como producidas, fallidas o listas para Moodle.

### 2.3 Diecisiete pistas no enviadas

U31-AU03; U32-AU01; U33-AU02; U33-AU03; U34-AU01; U34-AU02; U34-AU03; U35-AU01; U35-AU02; U36-AU01; U36-AU02; U36-AU03; U36-AU04; U36-AU05; EX-C2-AU01; EX-C2-AU02; EX-C2-AU03.

## 3. Inconsistencias del inventario de audio

1. `UMI_C2_Audio_Inventory_23_Tracks.csv` mantiene `SCRIPT_READY_AUDIO_NOT_RECORDED` en los 23 registros.
2. `UMI_C2_TTS_Generation_Status_23_Tracks_v3.csv` conserva `audio_status=SSML_READY_AUDIO_NOT_GENERATED` para todos, pero la columna v3 reporta un MP3 final confirmado para U31-AU01.
3. El reporte v3 y el dashboard del expediente maestro confirman el estado agregado 1 / 5 / 17. El dashboard del expediente maestro fue actualizado como línea base posterior y también indica que 22 pistas no tienen MP3 final confirmado, lo que es compatible con 1 reportada y 22 aún no confirmadas.
4. La hoja de inventario original no se actualizó al resultado v3. Al integrar estos materiales, la columna de estado debe normalizarse con campos separados `generation_status`, `file_available`, `human_QA`, `Moodle_upload` y `release_status`, sin sobrescribir la evidencia histórica.

El estado más seguro para liberación es `BLOCKED` en las 23 pistas hasta que el archivo final correspondiente sea obtenido, reproducido y aprobado. U31-AU01 tiene una declaración de generación, pero sin archivo/escucha verificable no pasa a aceptación.

## 4. Las 19 tareas orales y de repetición

| Tipo de tarea | Cantidad | Estado fuente | Evidencia que requiere |
|---|---:|---|---|
| `speak` | 14 | Producción oral/entrevista; 12 graded o practice según la tarea | Grabación auténtica o sesión oral observada, rúbrica, evaluador y registro |
| `repeat` | 5 | Repetición vinculada a audio fuente; parte está marcada graded | Audio fuente reproducible + grabación del estudiante; transcripción automática solo como evidencia secundaria |
| **Total** | **19** | **12 graded / 7 practice** | **No hay evidencias de estudiantes en Moodle** |

Las tareas `practice` no se convierten automáticamente en sumativas. Las cinco tareas `repeat` no deben confundirse con conversación espontánea: miden repetición, inteligibilidad, ritmo, acento léxico y exactitud de la frase objetivo. Un texto digitado o una transcripción automática no sustituye la observación de pronunciación.

## 5. Excepciones de alineación Speaking y gradebook

| ID | Hallazgo de la fuente | Riesgo | Decisión pendiente |
|---|---|---|---|
| U31-Q28 | Marcada `graded`, pero la actividad candidata C2.1-09 tiene peso 0% | La calificación podría registrarse sin contribuir al resultado o interpretarse como no ponderada | Decidir si es formativa/no ponderada o si se modifica el mapa y se aprueba su peso |
| U32-Q32 | `graded` Listen & Repeat, mapeada a C2.2-08, que tiene peso 0% | Desalineación entre estado graded y libro de calificaciones | Convertir a práctica o aprobar una actividad/evidencia sumativa distinta |
| U36-Q34 | `graded` Listen & Repeat, mapeada a C2.6-04, que tiene peso 0% | Desalineación entre estado graded y libro de calificaciones | Convertir a práctica o aprobar una actividad/evidencia sumativa distinta |
| U33-Q28 y U33-Q30 | Dos tareas graded distintas comparten C2.3-07 con un único peso 10% | Puede ocultar calificaciones individuales o contar dos veces la evidencia | Aprobar si se califican como una sola tarea compuesta o dividir actividades/pesos |
| EX-C2-Q17, EX-C2-Q24, EX-C2-Q25 | Tareas orales/repetición del cierre sin peso especificado en CSV de unidad | No se puede inferir su contribución al 75% de la prueba de logro | Definir si pertenecen a prueba de logro, simulacro o diagnóstico, con scoring aprobado |

El marco de calificaciones fuente distingue:
- avance por unidad: al menos 70% en preguntas cerradas **y** tareas abiertas aprobadas;
- prueba de logro del nivel: al menos 75%;
- promedio ponderado entre componentes: solo resumen propuesto, no sustituye las puertas oficiales.

Las ponderaciones por actividad suman 100% por unidad en la hoja `Proposed Weights`, pero están marcadas como `PROPUESTO — requiere aprobación`; el promedio ponderado no debe desbloquear unidad por sí solo.

## 6. Rúbrica Speaking

La rúbrica analítica propone cuatro criterios con igual peso de 25% y escala de 0 a 4:
1. Fluency & Coherence.
2. Lexical Resource.
3. Grammatical Range & Accuracy.
4. Pronunciation & Intelligibility.

Los 20 renglones de la rúbrica (cuatro criterios × cinco niveles) están marcados `PROPOSED_REQUIRES_APPROVAL`. No es equivalencia oficial IELTS ni TOEFL. Antes de usarla se requiere aprobación académica, muestras ancla, formación/calibración, doble corrección de muestras, moderación, tratamiento de discrepancias y un registro de evidencia para cada tarea.

## 7. Checklist de aceptación de audio

El checklist fuente contiene 15 controles A01–A15 y todos están `NOT_STARTED`: guion aprobado; pronunciación; número de voces y turnos; pausas/silencios; ausencia de ruido/clipping/reverb; nivel sonoro; WAV maestro 48 kHz / 24-bit; MP3 reproducible; escucha inicio/mitad/final; reproducción móvil/teclado; inserción en actividad Moodle correcta; transcript no visible antes del intento; preguntas/claves cotejadas con audio; ajustes de accesibilidad; consentimiento y retención documentados.

No marcar una pista como aceptada ni insertar en una prueba sumativa hasta que los 15 controles pertinentes tengan evidencia. Los diálogos deben conservar voces A/B/C diferenciadas. Las pistas `Listen and Repeat` necesitan el silencio final definido en el inventario.

## 8. Implementación Moodle recomendada por fuente

- Listening: `Quiz` con MP3 incrustado en la pregunta/actividad; sin transcript antes del intento, excepto ajuste de accesibilidad aprobado y documentado.
- Speaking grabado: `Assignment` con grabación de audio/video del editor si está disponible, o subida de archivo; rúbrica avanzada aprobada, retroalimentación y acceso restringido.
- Speaking observado en vivo: `Assignment` sin envío o registro equivalente aprobado; el docente registra rúbrica, fecha y evidencia de observación.
- Listen & Repeat: audio objetivo + grabación del estudiante; la comparación de transcripción puede ser secundaria, no evaluación total de pronunciación.
- Transcript accesible: página/archivo o retroalimentación post-intento; documentar ajustes que puedan cambiar el constructo.

El propio paquete dice que debe probarse HTTPS, permisos de micrófono, tamaño máximo, reproducción móvil/navegador y filtros multimedia. No requiere instalar plugins de terceros; cualquier plugin externo exigiría revisión TI separada.

## 9. Estado de despliegue y bloqueo

- No hay evidencia de MP3 alojados en el Moodle de producción UDO.
- No hay evidencia de las 19 tareas Speaking/Repeat implementadas en un curso C2 de producción.
- No hay grabaciones de estudiantes ni hojas de observación calificadas en el entorno productivo.
- El estado global de finalización C2 está sin fórmula aprobada según el marco de calificaciones; no debe copiarse la regla de curso A1 al nivel C2 sin decisión institucional.
- Los seis paquetes C2 y sus archivos de audio se encuentran en estado documental; la auditoría de medios no autoriza su publicación.

**Dictamen:** el expediente C2 tiene guiones y tareas estructuradas, pero las pistas no están aceptadas, las tareas orales no tienen evidencias de estudiantes y el mapeo de calificaciones contiene excepciones. Listening y Speaking deben mantenerse bloqueados para resultado sumativo y certificado.

## 10. Acciones controladas

1. Resolver la inconsistencia `audio_status` frente a `generation_status_v3` en el registro; conservar histórico y fuente de cada cambio.
2. Obtener el archivo U31-AU01 y probar reproducción real antes de cambiarlo a `QA_ACCEPTED`; no basta con la URL del registro.
3. Mantener los cinco resultados de cuota como `UNVERIFIED`; no reintentar automáticamente ni adquirir cuota/pago.
4. Mantener las 17 pistas restantes como `NOT_SUBMITTED` hasta contar con disponibilidad gratuita efectiva y autorización para producir; no suponer fecha de reinicio.
5. Resolver POL-05 a POL-11 del marco de calificaciones, especialmente U31-Q28, U32-Q32, U36-Q34, U33-Q28/Q30 y EX-C2 oral.
6. Aprobar la rúbrica, calibrar evaluadores y definir los criterios de pass para tareas abiertas.
7. Ejecutar checklist A01–A15 y aceptación Moodle con roles estudiante/docente en staging.
8. Definir el control de finalización global C2 por separado de las ponderaciones propuestas y de los umbrales oficiales.

## 11. Fuentes cotejadas

- UMI_C2_TTS_Generation_Status_23_Tracks_v3.csv y UMI_C2_TTS_Generation_Status_Report_v3.txt.
- UMI_C2_Audio_Inventory_23_Tracks.csv.
- LEEME_Produccion_Audio_y_Speaking_C2.txt.
- UMI_C2_Speaking_Assessment_19_Tasks.csv y UMI_C2_Guia_Evaluacion_Speaking_19_Tareas_v1.docx.
- UMI_C2_Speaking_Rubric.csv, UMI_C2_Audio_Recording_QA_Checklist.csv y UMI_C2_Moodle_Audio_Speaking_Implementation.csv.
- UMI_C2_Academic_Assessment_Gradebook_Framework_v1.xlsx.
- UMI_C2_Moodle_Preflight_Control_Pack_v1.xlsx y UMI_Expediente_Maestro_Trazabilidad_A1-C2_v1.xlsx.