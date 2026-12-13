# Auditoría de distribución temporal de evaluaciones finales A1–C2

**Corte:** 12 de diciembre de 2026  
**Alcance:** cotejo estático entre resumen curricular de cada curso y duración configurada en quiz, Writing y Speaking. No se ejecutaron pruebas cronometradas con estudiantes.

## 1. Matriz de tiempo observada

| Nivel | Quiz objetivo | Writing final | Speaking final | Suma de actividades | Observación |
|---|---:|---:|---:|---:|---|
| A1 | 20 min (Listening 8 + Reading/Grammar 12) | 10 min | 5 min | 35 min | Coincide con la referencia de 35 minutos del instrumento |
| A2 | 20 min | 15 min | 5–7 min | 40–42 min | No se encontró en el resumen revisado una suma total distinta |
| B1 | 25 min | 25 min | 5–7 min | 55–57 min | No se encontró en el resumen revisado una suma total distinta |
| B2 | 28 min (Listening 10 + Reading 10 + Language 8) | 12 min | 5 min | 45 min | El desglose del examen coincide con las actividades |
| C1 | 28 min (Listening 10 + Reading 10 + Language 8) | 12 min | 5 min | 45 min | El desglose del examen coincide con las actividades |
| C2 | 28 min (Listening 10 + Reading 10 + Language 8) | 12 min | 5 min | 45 min | **El resumen del curso contradice el desglose de las actividades** |

Los valores son tiempo de referencia/temporizador del cuestionario y consignas de tarea; la duración real puede variar con la interacción oral, lectura de instrucciones y entrega técnica.

## 2. Hallazgo C2: distribución publicada distinta a las actividades

El resumen de C2 describe EX-C2-1 como 45 minutos:
- Listening: 8 min;
- Reading: 10 min;
- lenguaje y datos: 8 min;
- Writing: 14 min;
- Speaking: 5 min.

El cuestionario de logro configurado tiene límite de 28 minutos y su instrucción distribuye Listening 10, Reading 10 y Language 8. La tarea final Writing está rotulada con 12 minutos; la observación Speaking, con 5. Por tanto, el diseño ejecutable documentado es 10 + 10 + 8 + 12 + 5 = 45 minutos. El total es igual, pero el resumen invierte dos minutos entre Listening y Writing con respecto a las actividades y puede orientar mal la preparación.

**Corrección propuesta:** ratificar con el responsable académico si la especificación correcta es la del examen y actividades (10/10/8/12/5), y después actualizar el resumen del curso y blueprint. No modificar el temporizador ni las consignas hasta que exista decisión formal. Comprobar también que el tiempo permitido por actividad es suficiente y que accesibilidad/ajustes razonables estén definidos.

## 3. Alcance

El cotejo no acredita que el examen pueda completarse en el tiempo previsto ni que la duración sea psicométricamente adecuada para el nivel. Se requiere piloto con participantes representativos, revisión de distribución por sección, tiempos de lectura, tecnología, ajustes y observación Speaking. En A2/B1 la suma incorpora intervalos de Speaking (5–7 min), no un tiempo único.

## 4. Prueba añadida

E2E-27 compara el blueprint, resumen visible, límite de quiz y consignas de Writing/Speaking de los seis niveles. C2 debe comprobar expresamente 8 vs. 10 minutos de Listening y 14 vs. 12 de Writing. El resultado permanece Not run.

## 5. Estado

- A1: 20 + 10 + 5 = 35 min.
- A2: 20 + 15 + 5–7 = 40–42 min.
- B1: 25 + 25 + 5–7 = 55–57 min.
- B2/C1: 28 + 12 + 5 = 45 min.
- C2: 28 + 12 + 5 = 45 min; el desglose del resumen del curso debe corregirse o ratificarse.
- No se modificó código, tiempo, actividad ni producción.


## 6. Tiempo de referencia vs. tiempo límite técnicamente aplicado

La lectura de la función común de creación de tareas confirma:
- Writing final está habilitado como entrega de texto en línea, pero se configura con allowsubmissionsfromdate=0, duedate=0 y cutoffdate=0. El campo de duración aparece como “Tiempo de referencia” en la consigna; no existe temporizador de la tarea.
- Speaking final se configura como tarea offline sin entrega de estudiante (nosubmissions=1). La observación se coordina con docente y no hay cronómetro Moodle ni reserva de sesión dentro del flujo.
- El cuestionario objetivo sí tiene un timelimit técnico por nivel (20–28 minutos).

Por tanto, la suma A1–C2 de cuestionario + Writing + Speaking es una **duración de referencia**, no un examen único cronometrado de principio a fin. El código no impone el total anunciado. Esto puede ser pedagógicamente válido si la institución decide evaluaciones en etapas; debe comunicarse con precisión y establecer cómo se controla la ventana de producción escrita y oral cuando se necesite comparabilidad.

**Decisión pendiente:** elegir entre (a) mantener tiempos orientativos y denominar la prueba “evaluación integrada en etapas” o (b) establecer ventanas supervisadas para Writing/Speaking con procedimiento, registro de hora y ajustes razonables. No hacer el temporizador obligatorio para actividades de baja consecuencia sin revisar accesibilidad y propósito.

Se añade DEC-61/R-62 y E2E-30.
