# Auditoría de variedad de voces y diferenciación de interlocutores en los audios sintéticos

**Corte:** 13 de diciembre de 2026  
**Alcance:** revisión estática de los seis generadores locales y de la propuesta de 24 pistas complementarias. La prueba de compilación de los perfiles se incorpora al proceso de imagen, pero todavía debe ejecutarse en un build real y los MP3 requieren escucha humana antes de liberarse.

## 1. Mecanismo de voces

Los seis generadores principales conservan la base regional ya usada por nivel:

- A1, A2 y B1: `en-us`.
- B2, C1 y C2: `en-gb`.

Cada turno ahora selecciona un perfil local de eSpeak-NG en lugar de usar una sola voz con una gran diferencia de pitch:

| Etiqueta del diálogo | Perfil eSpeak-NG | Pitch de apoyo |
|---|---|---:|
| A | `f2` | 58 |
| B | `m3` | 52 |
| C | `f4` | 55 |

Los perfiles se combinan con el dialecto base de cada nivel. Los archivos de variante de eSpeak-NG modifican características acústicas como pitch y formantes; no son grabaciones ni identidades de personas reales. La selección de un perfil no debe interpretarse como una atribución de género o identidad humana.

Los 24 recursos complementarios de la propuesta de ampliación conservan perfiles regionales locales por pista (`en-gb`, `en-uk-rp` y `en-us`) cuando la actividad lo justifica.

## 2. Control técnico incorporado

Cada generador principal crea, durante el build, una muestra corta de los tres perfiles con la misma frase, velocidad y pitch de prueba. La imagen debe fallar si:

- eSpeak-NG no puede generar alguno de los tres WAV;
- el archivo de prueba no existe o está vacío;
- dos perfiles producen archivos WAV idénticos.

Esto comprueba que el paquete local incluye los perfiles y que sus resultados no son idénticos byte a byte. **No demuestra naturalidad, inteligibilidad, reconocimiento por estudiantes ni validez de una prueba de Listening.** Esos aspectos requieren escucha humana.

## 3. Consecuencia didáctica y límites

La mejora corrige la limitación técnica que hacía que A/B se distinguieran principalmente por altura de tono y que B/C compartieran perfil en diálogos de tres participantes. Ahora cada etiqueta usa un perfil acústico diferente y estable en los seis niveles.

Persisten límites importantes:

- todos los perfiles siguen siendo síntesis local; no representan hablantes reales;
- cada nivel mantiene un dialecto principal; no hay diversidad auténtica de acentos dentro de todos los diálogos;
- la voz sintética no sustituye conversaciones espontáneas, interacción real ni evaluación oral;
- el MP3 no debe anunciarse como material de examen auditivo validado.

## 4. Control de liberación sin gasto obligatorio

1. Mantener eSpeak-NG y FFmpeg locales; no introducir TTS comercial, APIs de pago ni servicios externos.
2. Ejecutar el build de la imagen y conservar sus registros de generación y validación.
3. Escuchar una muestra de cada perfil y de cada nivel; revisar naturalidad, inteligibilidad, pronunciación, pausas y velocidad.
4. Confirmar que A/B/C se reconocen de forma consistente dentro de cada diálogo, incluida la unidad C1 con tres participantes.
5. Cotejar cada MP3 con su transcripción aprobada y registrar versión, duración, idioma/dialecto y checksum.
6. Probar el reproductor por teclado y en escritorio/móvil con un rol de estudiante independiente.
7. Mantener todos los audios como práctica hasta completar la revisión académica y la validación de los instrumentos.

## 5. Estado de la propuesta

- Perfiles diferenciados A/B/C: cambio preparado en la rama de trabajo de audio.
- Verificación de los tres perfiles durante el build: incorporada a los seis generadores; ejecución pendiente.
- Comparación auditiva humana y prueba con estudiantes: pendiente.
- Diversidad de acentos reales, validez de Listening y alineación MCER: pendientes.
- Producción Moodle: sin cambios; ninguna pista nueva se ha desplegado.
- Servicios comerciales o de pago: ninguno contratado ni activado.
