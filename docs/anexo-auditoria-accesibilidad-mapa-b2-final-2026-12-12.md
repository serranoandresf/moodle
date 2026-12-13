# Auditoría de accesibilidad del mapa espacial en el examen objetivo B2

**Corte:** 12 de diciembre de 2026  
**Alcance:** lectura del HTML que el constructor adjunta a la pregunta B2 Q03 y revisión de la relación entre el mapa y el audio. No se probó un lector de pantalla real ni se modificó el cuestionario activo.

## 1. Recurso localizado

La función `udo_english_b2_attach_final_map()` inserta en la pregunta Q03 del examen B2 una tabla HTML visualmente diseñada como mapa:
- “End of corridor” aparece en la parte superior;
- Room 3 se sitúa al final del corredor;
- Room 4 queda a mitad del corredor, a la izquierda;
- Room 5 queda a mitad del corredor, a la derecha;
- Room 1 queda abajo, a la izquierda;
- Main entrance queda abajo, en el centro;
- Room 2 queda abajo, a la derecha.

La tabla usa únicamente elementos `td`, celdas vacías y estilos de borde/espaciado. No incluye `caption`, `th`, `scope`, descripción textual equivalente, `aria-label` ni relación `aria-describedby`. El recurso está unido a Q03; el audio “Northbridge Language Centre map” se adjunta a Q01.

## 2. Contenido auditivo y propósito de la tarea

El audio proporciona las correspondencias semánticas entre funciones y habitaciones:
- Reception is on your left as you come in.
- The cafeteria is on the right, opposite reception.
- The library is at the end, facing you.
- The computer room is halfway along the corridor, on the left.
- The quiet study room is halfway along the corridor, on the right.

El propósito es que el estudiante escuche las indicaciones y utilice el mapa para identificar la habitación correcta. El mapa debe ofrecer la disposición espacial; el audio debe aportar las funciones. Una alternativa accesible puede representar el diseño sin anticipar qué función ocupa cada número.

## 3. Brecha de acceso

El diagrama depende de la ubicación visual de las celdas para comunicar la relación entre habitaciones, corredor y entrada. La lectura secuencial de la tabla con celdas vacías puede no comunicar de forma comprensible su disposición a una persona que usa lector de pantalla. No se encontró una descripción lineal equivalente del mapa.

El contenido sí contiene texto para el encabezado y una nota “schematic and not to scale”, pero esa nota no describe la disposición de las habitaciones.

**Clasificación:** brecha de alternativa textual/relación espacial y riesgo de conformidad con WCAG 2.2 SC 1.3.1 (Info and Relationships) y 1.1.1 (Non-text Content), sujeta a comprobación del HTML final y tecnologías de asistencia. No se afirma una falla de conformidad certificada sin prueba de salida.

## 4. Solución recomendada sin revelar la clave de Listening

Añadir junto al mapa una descripción textual lineal equivalente de la geometría, sin atribuir a ninguna habitación una función auditiva. Por ejemplo:

> “Northbridge Language Centre, ground-floor plan: the main entrance is at the bottom centre. Room 1 is at the bottom left and Room 2 at the bottom right. The corridor runs forward from the entrance. Halfway along it, Room 4 is on the left and Room 5 is on the right. Room 3 is at the far end of the corridor, facing the entrance.”

Esta descripción facilita el acceso a las relaciones espaciales y conserva el objetivo de la evaluación: la persona debe escuchar el audio para descubrir qué función corresponde a cada habitación. No debe añadirse una lista de “Room 1 = Reception” ni otras correspondencias porque eso revelaría la respuesta.

También se recomienda:
- mantener el mapa visual para usuarios videntes;
- exponerlo como diagrama con nombre/descrición programática;
- conservar una lectura lineal equivalente cercana al mapa;
- garantizar que la secuencia de la descripción sea comprensible por teclado y lector de pantalla;
- probar que la versión textual no revele ninguna clave del audio;
- si se utiliza tabla para transmitir la geometría, no presentarla como tabla de datos si en realidad es un diagrama de disposición.

## 5. Prueba añadida

E2E-50 verifica el mapa con lector de pantalla, teclado y vista visual; comprueba que la descripción textual conserva todas las posiciones, no revela las correspondencias auditivas y permite responder Q03 a partir del audio y del diseño espacial.

## 6. Estado

- Mapa adjunto a B2 final Q03: confirmado en el constructor.
- Tabla espacial con celdas vacías y solo `td`: confirmado en código.
- Texto alternativo que describe la disposición sin revelar las respuestas: no localizado.
- HTML final y árbol de accesibilidad del navegador: no probado.
- Audio y mapa correctamente alineados en el propósito de Listening: confirmado en lectura estática.
- E2E-50: Not run.
- No se modificó el HTML ni el cuestionario de producción.

## 7. Referencias

- W3C, WCAG 2.2, SC 1.3.1 Info and Relationships: https://www.w3.org/WAI/WCAG22/Understanding/info-and-relationships
- W3C, WCAG 2.2, SC 1.1.1 Non-text Content: https://www.w3.org/TR/WCAG22/#non-text-content
- W3C, Technique H51 (tablas de datos): https://www.w3.org/WAI/WCAG22/Techniques/html/H51
