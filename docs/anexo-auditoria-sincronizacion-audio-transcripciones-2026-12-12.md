# Auditoría de sincronización entre transcripciones y MP3 de unidad A1–C2

**Corte:** 12 de diciembre de 2026  
**Alcance:** cotejo estático entre diálogos visibles en las páginas de unidad y los guiones usados por los seis scripts de síntesis. No se reprodujeron los MP3 ni se hizo prueba de usuario.

## 1. Resultado resumido

| Nivel | Comparación | Resultado estático |
|---|---|---|
| A1 | Seis diálogos de unidad vs. seis guiones | Coincidencia textual de los seis, incluidos los nombres y datos. |
| A2 | Seis diálogos de unidad vs. seis guiones | Coincidencia del contenido de los diálogos; diferencias detectadas solo en rótulos de turnos A/B al comparar el HTML y el script. |
| B1 | Seis diálogos vs. seis guiones | Hay divergencias de contenido en U14, U16, U17 y U18. |
| B2 | Seis diálogos vs. seis guiones | Hay frases adicionales u omitidas en U20, U22 y U23. U19/U24 muestran diferencias menores de representación del acento de café/café. |
| C1 | Seis diálogos vs. seis guiones | U27 presenta una divergencia extensa; U25/U28 tienen variaciones de estructura de turnos que deben verificarse, mientras U26/U29/U30 coinciden en el texto normalizado. |
| C2 | Seis diálogos vs. seis guiones | U31 presenta una divergencia sustantiva; U32/U33/U35 contienen pequeñas diferencias de texto/turno que requieren revisión y U34/U36 coinciden en el texto normalizado. |

## 2. Casos sustantivos observados

### B1
- **U14 — Memories and childhood:** el MP3 introduce “Today I'd like to tell you about my childhood in a small fishing village on the coast”, frase no incluida en la transcripción visible.
- **U16 — Problems and opinions:** el MP3 añade “Let's use both ideas. We can start the talk with the bike lanes.”, que no aparece en la transcripción.
- **U17 — How things are made:** el MP3 incluye una introducción (“Today I'll explain how glass is recycled”) y cierra con “saves a lot of energy”, mientras el texto visible no reproduce esas mismas palabras.
- **U18 — News and society:** el MP3 añade una pregunta (“Who will use the centre?”) y respuesta (“Families and young people who live in the neighbourhood”) que no aparecen en el diálogo de la página.

### B2
- **U20 — Career and deductions:** el audio añade “Let's check his email” antes de revelar el mensaje; la transcripción visible pasa directamente a “Look, he says…”.
- **U22 — Health and sleep:** el MP3 añade turnos sobre elegir entre un doctor y una enfermera, la facilidad para localizar a la enfermera y “Would you mind closing the window? It's getting cold.”, que no aparecen en la transcripción visible.
- **U23 — Society and education:** el MP3 incluye “How can I help?”, pide deletrear el apellido y pregunta “How much is the course?”; la transcripción visible no contiene todos estos turnos.

### C1
- **U27 — Media, information and truth:** el MP3 incluye el marco de “media literacy project”, una pregunta “And what did you find?”, la explicación de las limitaciones de la encuesta y una frase adicional que corrige la fecha límite: el día 22, no el 29. La transcripción visible no contiene esa frase ni menciona ninguna de las dos fechas; por tanto, la fecha 22 es audible y coincide con la clave de la pregunta, pero no está disponible en la transcripción accesible. También se omiten otros turnos del proyecto y las limitaciones de la muestra.

### C2
- **U31 — Art, creativity and taste:** la transcripción visible incluye la expectativa de que la exhibición fuera convencional, la buena organización de la primera sala y el juicio “unconventional rather than bizarre”; el guion MP3 omite parte de esas frases y cambia otras (“I agree about the sculpture” en lugar de la frase de la transcripción). Es una diferencia sustantiva, no solo de puntuación.

## 3. Interpretación y riesgo

Los guiones sintéticos son el contenido que el estudiante oye; la transcripción visible debe reproducir exactamente ese audio, o el audio debe regenerarse desde la transcripción aprobada. No basta con que ambos textos traten el mismo tema.

Las diferencias reducen la utilidad de la transcripción como alternativa accesible y pueden causar discrepancias en ejercicios de escucha, repaso, preparación y explicación de respuestas. Los cambios en B1 U18/B2 U23/C1 U27 también agregan información o turnos no visibles en pantalla. El riesgo es académico y de accesibilidad, no una prueba de error en los MP3 porque todavía no fueron escuchados en la plataforma.

## 4. Corrección recomendada

1. Congelar una única versión canónica de cada uno de los 36 diálogos por nivel/unidad, con ID, versión y hash.
2. Elegir qué fuente debe prevalecer (guion aprobado de página o script de audio) y sincronizar la otra, sin reescritura silenciosa.
3. Regenerar los MP3 localmente, sin API paga, o actualizar la transcripción del estudiante de modo que coincida exactamente con el archivo aprobado.
4. Ejecutar diff palabra por palabra, normalizando solo puntuación/espacios, no omitiendo líneas.
5. Confirmar comprensión, pronunciación, acento y velocidad con revisor académico; verificar MP3 real, duración, hash y reproducción de escritorio/móvil.
6. Mantener las transcripciones disponibles para accesibilidad, pero definir el momento en el que aparecen si la escucha está siendo calificada.

## 5. Prueba de aceptación

Se añade E2E-28: cotejar los 36 pares página/script, verificar MP3 final contra texto canónico, comprobar reproductor y transcripción en el rol estudiante y validar accesibilidad. La prueba debe fallar si existe una frase audible ausente en el texto accesible, o texto visible no pronunciado, salvo que la diferencia esté justificada y aprobada.

## 6. Estado

- A1: 6/6 diálogos coinciden en la lectura estática.
- A2: contenido coincidente; diferencias de rótulos de turno.
- B1: cuatro discrepancias de diálogo observadas (U14, U16, U17, U18).
- B2: tres discrepancias (U20, U22, U23), más dos normalizaciones gráficas menores.
- C1: discrepancia extensa U27; otras variaciones menores de forma/turno por revisar.
- C2: discrepancia sustantiva U31 y pequeñas diferencias de turnos en U32/U33/U35.
- Reproducción real, pronunciación, transcripción y E2E no ejecutados.
- No se modificó código, script, MP3 ni Moodle.
