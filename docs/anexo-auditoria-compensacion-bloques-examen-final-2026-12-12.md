# Auditoría de puntuación agregada y mínimos por bloque en exámenes objetivos finales

**Corte:** 12 de diciembre de 2026  
**Alcance:** revisión de los seis cuestionarios objetivos finales, estructura de preguntas y capa común de calificación Moodle. No se ejecutaron intentos ficticios en staging.

## 1. Configuración confirmada

Cada nivel A1–C2 tiene un único cuestionario de logro objetivo con 15 reactivos. La capa común configura:
- un solo grade item de cuestionario;
- nota máxima 100;
- gradepass 75/100;
- un intento;
- calificación más alta;
- retroalimentación diferida y ocultación de respuestas/clave;
- barajado de opciones, no de preguntas.

No se encontraron grade items independientes para Listening, Reading o Language use, ni mínimos por sección. El cuestionario registra una sola nota global, y la finalización por nota se basa en ese único resultado.

## 2. Consecuencia de la puntuación agregada

Con 15 preguntas de igual peso, el mínimo total que supera 75/100 es 12/15 = 80%. En aquellos exámenes con tres bloques explícitos de cinco preguntas, un estudiante puede obtener:

| Listening | Reading | Language use | Total | Resultado con gradepass 75 |
|---:|---:|---:|---:|---|
| 2/5 | 5/5 | 5/5 | 12/15 = 80% | Aprueba |
| 5/5 | 2/5 | 5/5 | 12/15 = 80% | Aprueba |
| 5/5 | 5/5 | 2/5 | 12/15 = 80% | Aprueba |
| 3/5 | 4/5 | 5/5 | 12/15 = 80% | Aprueba |
| 11/15 | — | — | 73,33% | No aprueba |

Así, el cuestionario permite un resultado de 40% en uno de esos bloques y aun así aprobar el componente objetivo por compensación con los otros bloques. El sistema no informa un puntaje por sección ni bloquea la progresión por una dimensión inferior.

El cálculo no es en sí mismo inválido: la institución puede decidir un modelo compensatorio para un instrumento de logro. Pero debe explicitarlo y justificar por qué un estudiante con desempeño tan bajo en uno de los componentes satisface la competencia que pretende certificar.

## 3. Diferencias de blueprint C1/C2

En C1 y C2 la pregunta Q15 se presenta bajo el encabezado Language use, pero utiliza una tabla/gráfico adjunto al material Reading. Ese problema de clasificación ya está registrado en DEC-57/R-58 y E2E-26. Al no existir subnotas por bloque, el informe no permite extraer una puntuación de Reading frente a Language use sin definir una clasificación correcta y un método de puntuación por categoría.

## 4. Decisión y correcciones posibles

1. Aprobar explícitamente una regla compensatoria global y definir su justificación por habilidad; o
2. definir mínimos por bloque (por ejemplo, un umbral aprobado por la autoridad académica para Listening, Reading y Language use), además del total; o
3. ampliar el número de reactivos/blueprint para obtener una granularidad y precisión adecuadas por habilidad.

No se recomienda fijar un mínimo de 60%, 70% u otro valor por intuición. La institución debe definir el estándar a partir de la finalidad del curso, los descriptores elegidos, un blueprint de contenido y datos de pilotaje/análisis de ítems.

La implementación debe producir subescalas trazables, sin presentar notas de bloque si los reactivos no han sido mapeados y validados para ello. Si se añade un mínimo por bloque, comprobar cómo interactúa con el corte global y con el avance/recuperación.

## 5. Prueba añadida

E2E-41 verifica la puntuación agregada, el comportamiento con perfiles 2/5 + 5/5 + 5/5, los resultados por bloque y la decisión formal de política. El resultado sigue Not run.

## 6. Estado

- 15 preguntas por nivel, un grade item y un solo gradepass 75/100: confirmado en código.
- Primer total aprobatorio bajo igual peso: 12/15 = 80%.
- Notas de bloque independientes y mínimos por habilidad: no configurados en la capa revisada.
- Ejemplo 2/5 + 5/5 + 5/5 = 12/15 y pasa: consecuencia matemática del modelo de igual peso.
- Política compensatoria por habilidad: no aprobada.
- No se alteró ningún cuestionario ni nota de producción.
