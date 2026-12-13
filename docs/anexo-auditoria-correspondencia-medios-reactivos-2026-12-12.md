# Auditoría de correspondencia entre guiones de audio, reactivos y pasajes del examen final

**Corte:** 12 de diciembre de 2026  
**Alcance:** cotejo estático de los guiones de síntesis, arrays de preguntas finales y funciones que anexan audios/pasajes a las preguntas. No se reprodujeron archivos desde una cuenta estudiante; no se calificaron intentos.

## 1. Resultado del cotejo Listening

Se revisaron los guiones de las diez piezas de audio final y sus reactivos asociados:

- A1: conversación Jon/Carla; preguntas sobre hora (10:30), ubicación de Café Sol, precio del café, acompañante permitido y quién llama.
- A2: reserva de viaje; Londres, fecha del viernes 14, tren de las 10:20, billete de vuelta y precio £48.
- B1: voluntariado y cambio de la ruta de autobús; nombre Camila, sábado, sándwich, nueva ruta introducida en enero y limpieza nocturna.
- B2: orientación por el centro; cafetería cierra a las 15:00, clases comienzan a las 9, biblioteca al final del pasillo; el segundo audio aborda las dificultades de los huertos comunitarios y el coste de conservar el terreno.
- C1: propuesta de huerto y cumplimiento tributario; el subsidio municipal puede cubrir la mayor parte del coste, fecha límite 9 de marzo, utilidad del piloto, gasto en servicios públicos y combinación de confianza + control.
- C2: tren perdido y panel de revisión; retraso de 40 minutos, sarcasmo en “wonderful timing”, recomendación de estudio adicional/revisión independiente y cuestionario confidencial.

No se identificó contradicción en la lectura estática entre los datos hablados y las claves de los reactivos de Listening que se revisaron. Esto confirma correspondencia de texto fuente y clave declarada, no que el audio MP3 final sea inteligible o que se reproduzca correctamente en el dispositivo del estudiante. E2E-16 debe seguir comprobando reproductor, audio real, transcripción y rol estudiante.

## 2. Resultado del cotejo Reading

Los pasajes y datos adjuntos se corresponden con las respuestas examinadas:
- A2: mensaje de Emma y estancia en Londres, habitación reservada tres noches, salida antes de las 11.
- B1: huerto de Brookfield, voluntariado los domingos, invernadero futuro y tabla de voluntarios.
- B2: retorno de trenes nocturnos, obstáculos del párrafo C y datos de lectura.
- C1: bibliotecas, acceso digital/servicios y tabla de visitas vs. préstamo en línea.
- C2: acceso/conservación de colecciones de museo, consulta pública y tabla de visitantes por estación.

## 3. Hallazgo de presentación: C2 pregunta 5 aparece antes del pasaje que necesita

La pregunta C2 Q05 comienza “According to the reading…” y exige identificar la finalidad de la política del museo. La función udo_english_c2_attach_final_reading() inserta el pasaje en Q06, con la instrucción “Read the passage and answer questions 5–7”. El texto introductorio del examen también dice que la lectura aparece en Q06.

Los cuestionarios se configuran con questionsperpage=0, por lo que todo se muestra en una sola página. Así, el estudiante podría desplazarse hacia abajo hasta el pasaje para contestar Q05, pero el orden visual presenta primero el enunciado dependiente y después el material de lectura. Es una inconsistencia de secuencia y experiencia de uso, no una clave incorrecta.

**Corrección propuesta:** insertar el pasaje antes de Q05 (por ejemplo, en el texto de Q05) y actualizar las instrucciones/IDs de adjunto, o reordenar la primera pregunta de Reading detrás del pasaje. Mantener los reactivos Q05–Q07 y el gráfico usado en Q15 visibles de forma lógica, sin dividir accidentalmente el material entre páginas.

## 4. Prueba añadida

E2E-25 abre el examen C2 con un rol estudiante ficticio y comprueba que el pasaje aparece antes de la primera pregunta que depende de él, que la tabla se presenta correctamente y que se puede desplazarse entre pregunta/pasaje sin perder respuestas. Debe comprobarse también en móvil y lector de pantalla.

## 5. Estado

- Correspondencia estática de guiones y claves de Listening: sin discrepancias encontradas en los elementos revisados.
- Correspondencia estática de Reading y claves examinadas: sin discrepancias encontradas.
- Orden del pasaje C2 vs. Q05: **mejora pendiente**.
- Reproducción real, transcripción, accesibilidad y presentación con rol estudiante: Not run.
- No se modificó código, cuestionarios ni producción.


## 6. Hallazgo de blueprint/sección en C1 y C2: Q15 evalúa datos, pero aparece bajo Language use

- **C1:** el pasaje Reading contiene la tabla de visitas a bibliotecas y préstamo digital y ordena usarla para responder Q15. Q15 pregunta por el mejor resumen de los datos. Sin embargo, el encabezado agregado en Q09 define “Language use” y dice responder Q09–Q15.
- **C2:** el pasaje Reading contiene una tabla de visitantes por estación y dirige a Q15. Q15 pide el mejor resumen del gráfico. Sin embargo, el encabezado agregado en Q08 define “Language use” y dice responder Q08–Q15.

Q15 no evalúa principalmente gramática/vocabulario; evalúa lectura de datos y selección de una visión general. Por tanto, el material y la señalización de sección se contradicen en ambos niveles. La clave de respuesta observada sí coincide con la tendencia de cada tabla.

**Corrección recomendada:** reubicar la sección de interpretación de datos dentro de Reading en el blueprint y en la presentación, o titular Language use solo con los reactivos gramaticales/lexicales (C1 Q09–Q14; C2 Q08–Q14) y rotular Q15 como “Data interpretation / Reading”. Mantener consistencia entre introducción, encabezados, tabla, habilidad objetivo y matriz de especificaciones.

Se añade DEC-57/R-58 y E2E-26. Estado: **abierto; control de validez de contenido de C1/C2**.
