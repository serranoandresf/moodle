# Auditoría de idioma de partes y accesibilidad de contenido bilingüe

**Corte:** 12 de diciembre de 2026  
**Alcance:** revisión estática del configurador de idioma Moodle y del HTML generado por los seis constructores, bancos de preguntas y evaluaciones finales. No se probó el árbol de accesibilidad del navegador ni un lector de pantalla real.

## 1. Idioma predeterminado del campus

El configurador ejecuta set_config('lang', 'es'), por lo que el idioma predeterminado del sitio es español. Los seis constructores de curso no asignan una preferencia lang propia al curso y no se encontró otra configuración que establezca inglés como idioma por página o por sección.

Por tanto, el contenido de curso hereda el contexto español salvo que el campus o la preferencia del usuario lo modifique.

## 2. Ausencia de marcado de idioma en los fragmentos ingleses

Se buscaron atributos lang="..." en elementos HTML de tipo párrafo, bloque de cita, tabla, celda, encabezado, sección y contenedor, en:
- A1–C2 unit pages;
- helper común de Writing/Speaking;
- bancos de preguntas unitarios;
- examen de logro A1;
- contenido de Listening/Reading adjunto a pruebas;
- tareas finales Writing/Speaking.

No se encontraron atributos lang en esos fragmentos. El contenido mezcla instrucciones/explicaciones en español con:
- diálogos y lecturas completos en inglés;
- vocabulario y ejemplos ingleses en tablas;
- stems, opciones y feedback de preguntas en inglés;
- consignas de Writing/Speaking en inglés;
- transcripciones de los audios sintéticos.

Sin marcadores de idioma, el agente de usuario suele tratar esos fragmentos como parte de la lengua predeterminada de la página.

## 3. Criterio de accesibilidad aplicable

WCAG 2.2, Success Criterion 3.1.2 “Language of Parts” (nivel AA), requiere que el idioma humano de cada pasaje o frase pueda determinarse programáticamente, excepto nombres propios, términos técnicos y expresiones que hayan pasado a formar parte del idioma circundante.

W3C explica que esta información permite a navegadores y tecnologías de asistencia aplicar reglas de pronunciación adecuadas; menciona expresamente el atributo HTML lang para marcar fragmentos. Es relevante en este curso porque hay bloques de texto inglés completos dentro de una interfaz y explicación española.

**Conclusión estática:** hay una brecha de implementación frente a WCAG 2.2 SC 3.1.2 en los materiales fuente examinados. La comprobación definitiva de conformidad debe hacerse en el HTML que Moodle entrega después de filtros, formato de preguntas, sanitización y tema activo.

## 4. Corrección recomendada

1. Marcar el inglés en bloques completos cuando el contenido sea enteramente inglés: <blockquote lang="en">...</blockquote>, <section lang="en">...</section> o <p lang="en">...</p>.
2. En tablas mixtas, marcar las celdas inglesas con lang="en" y dejar las celdas/encabezados españoles con el idioma heredado es; no marcar indiscriminadamente toda la tabla si contiene dos idiomas.
3. En preguntas, opciones y feedback, preservar el idioma de cada campo por separado. Si el stem está en español pero las opciones son inglesas, marcar solo las opciones inglesas; si pregunta/feedback completos son ingleses, marcar el bloque completo.
4. Marcar los diálogos y transcripciones de Listening en inglés, incluidos los textos visibles usados como alternativa accesible al MP3.
5. Comprobar que Moodle mantiene el atributo en questiontext, opciones/respuestas, feedback, page.content, assign.intro y en el HTML servido; confirmar el comportamiento después de los filtros activos.
6. No habilitar el filtro multilingüe solo para añadir etiquetas de pronunciación; el requisito de idioma puede implementarse con atributos HTML lang directos. Usar class="multilang" únicamente si el recurso realmente ofrece versiones alternativas para mostrar/seleccionar.
7. Validar con NVDA/VoiceOver u otro lector de pantalla y navegador compatible, comprobando el cambio a voz/reglas inglesas al llegar al texto marcado y el regreso a español en las instrucciones.
8. Incluir revisión de idiomas en el checklist de nuevos recursos para que los nuevos bancos/páginas no vuelvan a perder el marcado.

## 5. Prueba añadida

E2E-48 verifica idioma heredado, atributos en las partes inglesas, preservación de lang tras filtros y la pronunciación/lectura en un lector de pantalla. Debe recorrer las 36 unidades, los seis bancos y las actividades finales.

## 6. Estado

- Idioma predeterminado de Moodle configurado como español: confirmado en udo-configure.php.
- lang propio por curso: no localizado en los seis constructores.
- Marcado lang="en" en HTML de páginas y evaluaciones examinadas: no localizado.
- Resultado en HTML final tras sanitización/filtros: no probado.
- Comportamiento de lector de pantalla: Not run.
- No se modificó idioma del sitio ni el contenido de producción.

## 7. Fuentes

- W3C, WCAG 2.2 — Understanding Success Criterion 3.1.2 Language of Parts: https://www.w3.org/WAI/WCAG22/Understanding/language-of-parts
- W3C, Web Content Accessibility Guidelines (WCAG) 2.2: https://www.w3.org/TR/2023/REC-WCAG22-20231005/


## 8. Acceso equitativo a la evaluación final de Listening

Los exámenes objetivos A1–C2 insertan un audio pregrabado dentro del enunciado de una pregunta y piden responder preguntas de comprensión. No se muestra transcripción del contenido audible durante el intento. Esto es coherente con la finalidad de medir comprensión auditiva: mostrar la transcripción durante el examen puede revelar justamente la información que debe percibirse por el oído.

W3C reconoce que algunos tests/ejercicios necesitan conservar un formato no textual para que la evaluación sea válida; en ese caso, la alternativa textual no debe revelar el contenido necesario para superar el test. Esta consideración evita recomendar una transcripción literal dentro del intento de Listening.

Sin embargo, el repositorio no contiene una política formal para estudiantes que no puedan acceder al audio por discapacidad auditiva, equipo, entorno o incidencia técnica. Tampoco define un procedimiento de ajuste razonable, una forma equivalente que mida un constructo accesible sin revelar respuestas, una sustitución/ponderación autorizada ni un mecanismo de apelación.

**Decisión necesaria:** la institución debe diseñar con especialistas una ruta de ajustes razonables para el componente Listening, que preserve la validez de la evaluación y no excluya a personas por una barrera técnica o de acceso. No se debe improvisar una transcripción durante el examen; puede corresponder una evaluación equivalente o una adaptación aprobada, con registro y sin penalización injusta.

Se añade DEC-85/R-88 y E2E-49. El estado normativo final depende de la revisión de accesibilidad institucional y de la finalidad exacta que se declara para el examen.



### Efecto del selector de idioma

El configurador establece también langmenu=1. Por tanto, los usuarios pueden escoger el idioma de interfaz; el idioma predeterminado es español, pero una cuenta puede elegir inglés. Sin marcadores lang por fragmento, el problema funciona en ambas direcciones: con página española se pronuncia el inglés como español; con interfaz inglesa se puede pronunciar el español como inglés. La corrección debe marcar explícitamente tanto las instrucciones españolas (lang=es) como los ejemplos, pasajes, opciones y transcripciones ingleses (lang=en), y verificar ambas preferencias.


## 9. Revisión de tablas de datos y mapa espacial — 12 de diciembre de 2026

Se inspeccionaron las tablas HTML de los seis constructores de contenido:
- A1: 13 tablas;
- A2: 12;
- B1: 12;
- B2: 13 tablas de datos y una tabla adicional que representa el mapa espacial del examen final;
- C1: 8;
- C2: 7.

Las tablas de datos incluidas en las páginas de unidad tienen `<thead>` y celdas de encabezado `<th>`. No utilizan `scope` ni `caption`; su ausencia no implica automáticamente incumplimiento cuando la estructura es sencilla y las asociaciones se deducen por posición, aunque W3C ofrece `scope`, `id/headers` y `caption` como técnicas para reforzarlas. Se deben comprobar en el HTML final las tablas con más de un eje o encabezados compuestos.

La excepción identificada es B2: la tabla de la pregunta de mapa Northbridge no es una tabla de datos, sino una representación de relaciones espaciales, construida con celdas `td` vacías. Para este caso, añadir solo `th`/scope no bastaría; se necesita una descripción lineal que conserve posiciones y no revele las correspondencias de Listening. Véase el anexo específico y E2E-50.

No se encontraron etiquetas `img` en los constructores revisados; no se detectaron por esta vía imágenes incrustadas sin atributo alt. Los elementos de audio aparecen mediante `<audio controls>` con alternativa de enlace, pero la operación con teclado/lector de pantalla y la reproducción real siguen pendientes de prueba E2E.



## 10. Jerarquía de encabezados, enlaces y alternativas de imagen — comprobación estática

Se analizaron los encabezados y enlaces de los seis constructores de unidades y de los helpers comunes de tareas/evaluaciones:
- Las páginas usan niveles `h2` para los títulos de unidad/sección y `h3` para los subapartados.
- No se detectaron saltos de jerarquía (por ejemplo, h2 directamente a h4) en los HTML de los constructores revisados.
- No se detectaron etiquetas `img` en los constructores de contenido revisados; por tanto, no se encontraron imágenes incrustadas sin atributo `alt` en ese código.
- Los enlaces examinados tienen texto descriptivo (principalmente el enlace de fallback “Abrir audio”); no se localizaron enlaces vacíos ni etiquetas genéricas como “click here/read more”.

**Límite:** esta comprobación es estática y no sustituye el DOM final que Moodle genera con su tema, plugins, filtros y componentes de navegación. La estructura de encabezados del tema, el nombre accesible de controles, el orden de foco y la navegación por teclado deben comprobarse visualmente y con tecnología de asistencia.

