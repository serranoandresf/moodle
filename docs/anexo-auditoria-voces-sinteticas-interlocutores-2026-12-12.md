# Auditoría de variedad de voces y diferenciación de interlocutores en los audios sintéticos

**Corte:** 12 de diciembre de 2026  
**Alcance:** lectura estática de los seis scripts locales de síntesis. No se escucharon ni analizaron espectralmente todos los MP3 finales, ni se midió comprensión con estudiantes.

## 1. Mecanismo de voces utilizado

Los seis scripts definen un helper común con estas reglas:
- cada turno llega con una etiqueta de hablante (A, B y en algunos guiones C);
- si la etiqueta es A, se asigna un valor de pitch;
- cualquier etiqueta distinta de A recibe un segundo valor de pitch;
- se ejecuta `espeak-ng` con una sola voz base por nivel y con los mismos parámetros generales de velocidad y amplitud;
- FFmpeg concatena los turnos y silencios en un único MP3.

Perfiles base observados:
- A1, A2 y B1: `en-us`;
- B2, C1 y C2: `en-gb`.

La diferenciación entre interlocutores se hace por pitch (voz más aguda para A y más grave para los demás), no mediante identificadores de voz/locutores separados. En los guiones C1 que usan hablante C, C recibe la misma voz base y pitch que B porque todo turno distinto de A cae en la misma rama. En consecuencia, B y C no se distinguen por timbre/pitch en el MP3 generado.

## 2. Consecuencia didáctica

La síntesis puede ser suficiente para practicar ritmo, vocabulario y comprensión básica del contenido, pero no simula de forma robusta una conversación entre personas distintas:
- los interlocutores comparten la misma voz sintética base;
- A/B se diferencian principalmente por altura de tono, no por timbre, identidad vocal o acento;
- B y C se oyen con el mismo perfil en los guiones de tres interlocutores;
- los audios de un mismo nivel usan el mismo perfil regional de voz, por lo que no existe diversidad de acentos dentro del nivel.

Esto no invalida automáticamente el audio sintético ni exige usar APIs comerciales. Sí limita el valor de los diálogos para aprender a reconocer hablantes, adaptarse a voces/timbres distintos y manejar interacción conversacional variada. También impide afirmar que la práctica ofrece diversidad auténtica de interlocutores o acentos.

## 3. Control recomendado sin gasto obligatorio

1. Mantener la ruta local de síntesis con espeak-ng/ffmpeg como alternativa sin servicio de pago.
2. Explorar en staging varios perfiles de voz locales realmente disponibles, documentando el dialecto y las limitaciones de cada uno.
3. Asignar un perfil estable por hablante: A, B y C deben ser distinguibles por más que solo pitch; no usar un acento como sustituto de la identidad o género del hablante.
4. Mantener consistencia de voz por personaje dentro de un diálogo y revisar que la velocidad sea adecuada para el nivel.
5. Incluir algunos diálogos con dos o tres hablantes diferenciables y conversaciones con voces de distintos perfiles regionales cuando el objetivo de aprendizaje lo justifique.
6. Revisar manualmente inteligibilidad, naturalidad, pausas y comprensión, sin presentar voces sintéticas como grabaciones de personas reales.
7. Verificar que las transcripciones coincidan con el audio final aprobado (E2E-28), y que los controles de reproducción/teclado funcionen (E2E-16/E2E-48).

## 4. Prueba añadida

E2E-51 compara los perfiles de voz generados, confirma la separación de A/B/C, verifica consistencia de hablantes y comprueba la comprensión de turnos con usuarios/pilotos ficticios. No requiere usar APIs de pago.

## 5. Estado

- Una voz base en-US para A1–B1 y una voz base en-GB para B2–C2: confirmado por lectura de scripts.
- Diferenciación A/B por pitch: confirmada.
- B/C con mismo pitch/voz en la rama de hablante no-A: confirmado.
- Diferencias reales de timbre, reconocimiento y comprensión por estudiantes: no probadas.
- No se cambió ningún script ni MP3; no se activó ningún servicio.
