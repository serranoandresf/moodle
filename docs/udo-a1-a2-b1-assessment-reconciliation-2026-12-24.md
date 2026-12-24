# Conciliación de evaluación acumulativa fuente A1–B1

**Fecha:** 24 de diciembre de 2026. **Estado:** auditoría estática/documental; no es una importación Moodle ni una aprobación académica.

## Hallazgo principal

Los cuestionarios de logro que definen los constructores Moodle no reproducen de forma exacta los bancos acumulativos de los paquetes fuente. La fuente especifica 40 preguntas objetivas para A1 y 60 para A2 y B1, además de tareas escritas. Los constructores Moodle definen pruebas paralelas de 15 preguntas y añaden actividades finales de Writing/Speaking. Los paquetes fuente dejan Listening/Speaking pendientes o fuera del alcance evaluable actual; los constructores incluyen pistas sintéticas y/o observación oral. No se encontró consumo/importación automática de los GIFT acumulativos dentro de esos constructores.

## Conteo y huellas de los bancos GIFT

| Nivel | Preguntas | IDs únicos | Opciones | Marcadores correctos | SHA-256 |
|---|---:|---:|---|---|---|
| A1 | 40 | 40 | 4 en cada reactivo | 1 en cada reactivo | `9ba467f39dda7bd2bdcd2e55e80992896a0a09c60816c688fcc16f9f57df34b6` |
| A2 | 60 | 60 | 4 en cada reactivo | 1 en cada reactivo | `208aaeeb9d25687711d24e0f8a48867c51a4f4104f8ab1e69431f333c69a410e` |
| B1 | 60 | 60 | 58 con 4; 2 con 5 | 58 con 1; 2 con 2 | `840b73cb644895e7d65d442d0d12352e90a5233d4fc83779533ec2392b53107b` |

Distribución de la posición de respuesta correcta, si se conserva literalmente el orden del GIFT:
- A1: posición 1 = 7; posición 2 = 18; posición 3 = 15; posición 4 = 0.
- A2: posición 1 = 8; posición 2 = 34; posición 3 = 17; posición 4 = 1.
- B1: en los 58 reactivos estándar, posiciones 1/2/3/4 = 14/15/15/14. Dos reactivos (ítems 22 y 23 del archivo) tienen cinco opciones y dos marcadores correctos; quedan en HOLD para revisar si son multirrespuesta deliberada o error de autoría.

Estas son comprobaciones estructurales auxiliares, no el parser de Moodle ni un análisis psicométrico. No se publican los enunciados, identificadores concretos de los ítems HOLD ni claves. No se reordenarán respuestas automáticamente: cualquier ajuste debe cotejarse con la guía docente, aprobarse y conservar la versión original.

## Conciliación por nivel

### A1
La fuente especifica 40 ítems objetivos y dos tareas escritas de 10 puntos. Listening queda condicionado a un audio original revisado y Speaking a evidencia oral verificable. El constructor `udo-english-a1-final-assessment.php` define 15 ítems (5 Listening, 5 Reading, 5 Language), incorpora audio sintético y crea una tarea Writing y una actividad Speaking observada por docente. La prueba actual es paralela, no la evaluación fuente de 40 ítems ni la combinación de dos tareas escritas.

### A2
La fuente especifica 60 ítems (10 por unidad) y dos tareas escritas de 20 puntos cada una; Listening y Speaking se reservan para una fase posterior. El constructor `udo-english-a2.php` define 15 ítems (5 Listening, 5 Reading, 5 Language), audio sintético y una tarea final Writing más Speaking docente. No corresponde al GIFT de 60 preguntas ni a las dos tareas escritas fuente.

### B1
La fuente especifica 60 ítems (10 por unidad) y dos tareas escritas de 20 puntos cada una; el paquete dice que no contiene evidencia válida de Listening/Speaking. El constructor `udo-english-b1.php` define 15 ítems (5 Listening con dos pistas sintéticas, 5 Reading con texto/gráfico, 5 Language), una tarea Writing y otra Speaking docente. No corresponde al instrumento fuente de 60 preguntas y dos escritos.

## Decisión de conservación y siguiente implementación segura

1. Conservar las actividades Moodle actuales como **pilotos paralelos**. No borrar, renombrar destructivamente ni reemplazar intentos, notas, entregas, rúbricas o finalizaciones.
2. Crear un curso de ensayo/copia y categorías de preguntas versionadas por nivel. Importar allí los GIFT fuente y comprobar cada importación con el parser real de Moodle.
3. Crear actividades fuente nuevas con identificadores versionados: A1 40 preguntas + dos escritos; A2 y B1 60 preguntas + dos escritos.
4. No calificar Listening/Speaking sin audios originales revisados y evidencia oral verificable.
5. Revisar la distribución de claves A1/A2 y los dos reactivos HOLD B1 con revisión independiente; mantener el GIFT original y publicar cualquier corrección como nueva versión.
6. Probar intentos, entregas, calificaciones, cierre de sesión y reapertura desde otro dispositivo antes de cualquier publicación.

No se importó nada, no se modificaron notas, intentos, matrículas ni certificados, y no hubo despliegue.