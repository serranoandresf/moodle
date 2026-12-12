# Auditoría de compensación de rúbricas y diferenciación C1/C2

**Corte:** 12 de diciembre de 2026  
**Alcance:** lectura estática de las seis rúbricas Writing/Speaking, reglas comunes de calificación y consignas de Writing/Speaking final C1 y C2. No se modificaron rúbricas, notas ni tareas de producción.

## 1. Hallazgo: el total de 12/16 puede aprobar con cero en un criterio

Las seis rúbricas usan cuatro criterios, cada uno con descriptores puntuados de 0 a 4, sin pesos diferenciados ni mínimos por criterio. La suma máxima es 16. La capa de calidad configura el gradepass en 11,2/16; como los totales de rúbrica son enteros, el primer total que supera el corte es 12/16.

La suma es compensatoria. Por ejemplo:

| Criterio 1 | Criterio 2 | Criterio 3 | Criterio 4 | Total | Estado con corte efectivo 12/16 |
|---:|---:|---:|---:|---:|---|
| 4 | 4 | 4 | 0 | 12/16 | Aprueba |
| 4 | 4 | 3 | 1 | 12/16 | Aprueba |
| 4 | 3 | 3 | 2 | 12/16 | Aprueba |
| 3 | 3 | 3 | 3 | 12/16 | Aprueba |

En Writing, los criterios abarcan cumplimiento de tarea, organización, vocabulario y gramática. En Speaking, abarcan cumplimiento/interacción, inteligibilidad/pronunciación, fluidez y lenguaje. La configuración no impide que un criterio reciba cero y que los restantes compensen esa ausencia.

**Riesgo de interpretación:** un cero en “intelligibility and pronunciation” o “task fulfilment” puede significar que no existe evidencia evaluable de una dimensión esencial. Aun así, 4+4+4+0 alcanzaría 12 puntos y podría completar la actividad, el curso y el gate de certificación si no hay otro control.

Esto no significa que toda rúbrica deba ser no compensatoria. El comité académico puede decidir un modelo compensatorio. Pero en una evaluación que pretende sustentar una decisión por destreza, no debe asumirse que un total global basta para demostrar que todas las dimensiones mínimas se cumplen.

## 2. Decisión académica necesaria sobre mínimos por criterio

La institución debe decidir, con fundamento en el nivel, si:
- mantiene una puntuación global compensatoria y documenta por qué un resultado de cero en una dimensión esencial no invalida el desempeño;
- establece un piso no compensatorio para criterios esenciales, por ejemplo un mínimo aprobado por criterio, con regla clara para “no assessable/no evidence”; o
- separa las dimensiones críticas en criterios/actividades independientes con su propia condición de aprobación.

No se prescribe aquí un valor numérico universal por criterio. Fijarlo sin validación sería inventar una política académica. Se recomienda determinar mínimos distintos por nivel y destreza, y aplicar reglas explícitas para evidencia ausente, incidencias técnicas, recuperaciones y apelaciones.

## 3. Hallazgo: las consignas finales abiertas C1 y C2 son idénticas

La comparación de los constructores muestra que C1 y C2 comparten literalmente:
- **Writing final:** ensayo de al menos 200 palabras sobre si las bibliotecas públicas siguen siendo necesarias cuando la información está disponible en línea; registro formal, dos expresiones de hedging, una topic sentence nominalizada y una cleft/inversión, con razones, ejemplos y conclusión.
- **Speaking final:** describir un servicio público importante de la ciudad (biblioteca, hospital o transporte), explicar uso/problemas/importancia y responder si los gobiernos deberían gastar más en servicios públicos aunque suban los impuestos.

Las rúbricas C1 y C2 sí son distintas y elevan sus descriptores de crítica, síntesis, sutileza léxica, idiomaticidad, retórica e interacción. Sin embargo, las consignas visibles no exigen explícitamente al candidato C2 una síntesis de perspectivas contrapuestas, una lectura de subtexto/ambigüedad, manejo de objeciones complejas o adaptación espontánea ante preguntas de alta dificultad. La tarea puede seguir siendo un estímulo común de anclaje, pero el diseño debe documentar cómo el procedimiento y las expectativas C2 hacen visible una diferencia de nivel.

**Riesgo:** la rúbrica puede exigir un rendimiento más alto que la consigna no provoca de manera clara. Esto abre espacio a variación entre docentes y reduce la evidencia observable que permite distinguir C1 de C2, especialmente si el mismo tiempo, tema y estructura se utilizan en ambas evaluaciones.

## 4. Controles recomendados

1. Aprobar un blueprint de cada destreza y nivel, con criterios esenciales, descriptor por puntuación y matriz de decisión.
2. Si se opta por puntuación compensatoria, justificarla y demostrar que ningún perfil de desempeño sin competencia mínima esencial obtiene aprobación. Si se usa piso por criterio, declarar los criterios, mínimos, excepciones y procedimientos.
3. Diseñar un set de preguntas orales de seguimiento progresivas y un registro de cómo el evaluador adapta la dificultad sin cambiar arbitrariamente el estándar.
4. Para C2, definir si se conserva el estímulo común a C1 como pregunta de anclaje. En ese caso, agregar tareas o seguimientos C2 que provoquen síntesis, inferencia, evaluación crítica, ironía/ambigüedad y respuesta espontánea, o justificar por evidencia que el estímulo común discrimina el nivel por calidad de respuesta.
5. Diferenciar las consignas o procedimientos C1/C2 de Writing y Speaking con evidencia observable; no limitar la diferencia a cambiar el nombre del nivel en la rúbrica.
6. Calibrar evaluadores con muestras de respuesta y perfiles limítrofes; probar perfiles 4+4+4+0 y 4+4+3+1 en staging.
7. Verificar efectos sobre progreso y certificado en todos los cursos sin tocar notas de estudiantes reales.

## 5. Pruebas añadidas

- **E2E-37:** probar la compensación de las rúbricas y cualquier mínimo por criterio que apruebe la institución; incluir casos con cero/no evidencia en criterios esenciales.
- **E2E-38:** validar diferenciación de tareas y procedimiento C1/C2, incluidos estímulo común, preguntas de seguimiento, evaluación de síntesis/nuance y evidencia observable.

Ambos permanecen **Not run** y exigen política formal y staging.

## 6. Estado

- 4 criterios x 0–4 y corte nominal 11,2/16: confirmado en código.
- Primer total bruto que supera el gradepass: 12/16.
- Perfil 4+4+4+0 alcanza 12 y puede aprobar: consecuencia directa de la suma compensatoria, confirmada estáticamente.
- Mínimos por criterio: no definidos ni aprobados.
- Consignas finales Writing y Speaking C1/C2 idénticas: coincidencia textual confirmada.
- Diferenciación efectiva de nivel C1/C2 por tareas y procedimiento oral: no acreditada; requiere decisión y pilotaje.
- No se modificaron rúbricas, preguntas, consignas, notas ni actividades del campus.
