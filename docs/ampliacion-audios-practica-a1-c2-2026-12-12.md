# Ampliación de audios de práctica A1–C2

**Fecha:** 12 de diciembre de 2026  
**Tipo de cambio:** complemento de práctica auditiva/oral; no modifica evaluación sumativa ni certificación.

## Alcance

Se añaden 24 pistas sintéticas locales para cubrir identificadores de audio presentes en el currículo maestro que no estaban en los seis generadores originales. Con las 46 pistas que ya generaba el proyecto, el inventario alcanza 70 identificadores del material fuente.

Las pistas se sintetizan durante la construcción de la imagen mediante eSpeak-NG y FFmpeg. No se llama a APIs comerciales ni se activa ningún servicio externo de pago. Las voces son sintéticas y se identifican ante el estudiante como material de práctica; no se presentan como grabaciones humanas, acentos auténticos ni instrumentos oficiales de evaluación.

## Inventario añadido

| Nivel | Unidad | IDs de audio |
|---|---|---|
| A1 | 1 | U01-AU02 |
| B1 | 13 | U13-AU02 |
| B2 | 19, 22 | U19-AU02, U22-AU02 |
| C1 | 25, 30 | U25-AU02, U25-AU03, U30-AU02, U30-AU03, U30-AU04 |
| C2 | 31–36 | U31-AU02, U31-AU03, U32-AU02, U32-AU03, U32-AU04, U33-AU02, U33-AU03, U34-AU02, U34-AU03, U35-AU02, U36-AU02, U36-AU03, U36-AU04, U36-AU05 |
| C2 | Práctica complementaria en Unidad 36 | EX-C2-AU03 |

## Implementación

- El Dockerfile genera las pistas desde el script local y comprueba que cada MP3 se cree antes de retirar eSpeak-NG y FFmpeg de la imagen.
- El constructor adicional localiza las páginas de unidad, guarda los MP3 en el área de archivos de cada página y añade un reproductor HTML5 accesible.
- Cada bloque tiene un marcador estable para evitar duplicaciones en reinicios y despliegues posteriores.
- Las pistas se agregan como práctica complementaria. No alteran cuestionarios, calificaciones, criterios de finalización, ponderaciones ni actividades de certificado.
- La pista EX-C2-AU03 se ubica como práctica de repetición oral en Unidad 36; no se inserta en el examen objetivo puntuable.

## Verificaciones efectuadas

- 24 MP3 generados localmente; tamaño total aproximado: 5,6 MB.
- Los 24 archivos pasaron la comprobación local de duración y tamaño.
- El nuevo archivo PHP de integración pasó `php -l`.
- La estructura del cambio se revisó en una rama independiente.

## Pruebas que siguen pendientes

- Construcción Docker/Railway del cambio.
- Confirmar en Moodle que el constructor adjunta las 24 pistas a las páginas previstas.
- Prueba real de reproducción en una cuenta estudiante independiente, desktop y móvil.
- Revisión humana de inteligibilidad, naturalidad, pausas y adecuación didáctica de cada MP3.

**Estado de publicación:** rama de revisión únicamente. No se ha fusionado ni desplegado a producción.