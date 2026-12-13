# Procedimiento de acceso y matrícula — piloto de Inglés UDO A1–C2

**Versión:** 1.0 · **Corte:** 12 de diciembre de 2026  
**Uso:** operación interna y pruebas de aceptación. No equivale a una convocatoria, admisión ni matrícula pública.

## 1. Configuración actual de acceso

El configurador `udo-configure.php`, ejecutado por `railway-entrypoint.sh` al iniciar Moodle, deja:
- portada pública según el diseño institucional;
- autorregistro público desactivado (`registerauth = ''`);
- botón de acceso como invitado oculto (`guestloginbutton = 0`);
- seguimiento de finalización activo.

Los cursos piloto se crean visibles y los constructores usan matrícula manual para incorporar la cuenta administradora con rol de estudiante. La cuenta `admin` mantiene privilegios globales y **no sirve para probar una experiencia normal de estudiante**.

La extracción automática anónima de la portada devolvió `login_required`; no se pudo confirmar con un navegador ordinario qué pantalla ve exactamente un visitante. Ese caso permanece E2E-01 Not run.

## 2. Crear cuentas internas de prueba

Crear las cuentas desde la administración Moodle, no desde un formulario público:
1. Ingresar con una cuenta administradora autorizada.
2. Ir a **Administración del sitio → Usuarios → Cuentas → Añadir un usuario**.
3. Crear un usuario de prueba con nombre ficticio y correo institucional/alias de prueba controlado por la institución. No usar correo personal, documento, nombre o dato real de una persona.
4. Asignar autenticación manual y una contraseña temporal. Entregarla por un canal seguro fuera del repositorio.
5. Crear una segunda cuenta independiente para repetir una prueba de progreso y aislamiento.
6. Crear una cuenta docente separada con rol docente únicamente en los cursos que deba evaluar. Nunca asignar rol de administrador del sitio a la cuenta de pruebas docente.

No registrar contraseñas, correos reales, tokens ni identificadores personales en CSV, GitHub, capturas o logs que vayan al expediente.

## 3. Matricular al estudiante en un nivel

En cada curso, utilizar **Participantes → Matricular usuarios** y asignar rol Estudiante. La matrícula manual debe quedar activa y vinculada al curso correcto. Confirmar la identidad ficticia, el rol y la fecha de matrícula.

| Nivel | Curso / shortname | ID Moodle observado | Primer paso |
|---|---|---:|---|
| A1 | UDO-ENG-A1 | 3 | Seis unidades iniciales; recomendado solo para quien parte desde cero |
| A2 | UDO-ENG-A2 | 4 | Seis unidades 7–12; asignar tras comprobar la base A1/A2 |
| B1 | UDO-ENG-B1 | 5 | Seis unidades 13–18; asignar con evidencia de nivel previo |
| B2 | UDO-ENG-B2 | 6 | Seis unidades 19–24; asignar tras revisar nivel previo |
| C1 | UDO-ENG-C1 | 7 | Seis unidades 25–30; requiere base avanzada |
| C2 | UDO-ENG-C2 | 8 | Seis unidades 31–36; requiere dominio avanzado |

El registro de Moodle confirma que los seis cursos existen y están visibles. No se ha validado un examen de ubicación ni una regla automática de matrícula secuencial entre niveles. Hasta que exista ese instrumento y política, la asignación a A2–C2 debe decidirla un responsable académico con evidencia, no una selección abierta sin control.

## 4. Recorrido de aprendizaje del estudiante

Dentro del curso asignado, el estudiante debe:
1. Leer la guía de estudio y revisar los objetivos de la unidad.
2. Completar las seis unidades en orden y sus cuestionarios formativos.
3. Utilizar los audios sintéticos como material de práctica, no como prueba estandarizada de acento.
4. Entregar las tareas Writing y recibir calificación/retroalimentación de un docente.
5. Usar las páginas Speaking para práctica autónoma; no cuentan como evidencia oral calificada.
6. Completar la evaluación objetiva final, la tarea final de Writing y la evaluación oral final observada por un docente.
7. Esperar la revisión y aprobación académica manual del nivel cuando todos los requisitos estén completos.

Las actividades visibles, el porcentaje mostrado o una página abierta no significan automáticamente que el nivel esté aprobado. Los umbrales configurados son provisionales y no deben presentarse como política institucional aprobada.

## 5. Paso al siguiente nivel

No se ha confirmado una regla automática de matrícula que habilite por sí sola el nivel siguiente. El proceso piloto será controlado:
- el docente/revisor valida evidencia del nivel cursado;
- la coordinación autoriza la progresión conforme a una política que deberá aprobarse;
- el administrador matricula manualmente al estudiante en el curso siguiente;
- se conserva registro de la decisión, fecha, nivel previo, evaluador y acta cuando exista.

No matricular automáticamente a todos los estudiantes en A1–C2 ni permitir saltos de nivel sin diagnóstico/validación.

## 6. Protección de datos y constancias

- Usar cuentas de prueba ficticias y de privilegio mínimo.
- No usar la cuenta admin como estudiante final ni como docente independiente.
- La verificación pública de certificados y el texto/emisor del PDF no están aprobados para estudiantes reales; revisar los anexos de privacidad y ruta jurídica antes de cualquier emisión.
- No emitir certificados oficiales ni declarar reconocimiento MCER, IELTS o TOEFL. La actual credencial sería, como máximo, una constancia interna del piloto si la autoridad titular la aprueba.

## 7. Cierre y evidencia de prueba

Por cada caso, documentar:
- curso e ID Moodle;
- usuario ficticio y rol;
- fecha/hora;
- pantalla de acceso inicial;
- actividad o recurso completado;
- calificación y retroalimentación vista por estudiante y docente;
- resultado esperado/observado;
- estado Pass / Fail / Not run;
- responsable y revisor.

Al finalizar pruebas, desactivar cuentas ficticias que ya no se requieran y conservar solo la evidencia técnica mínima, conforme a la política de retención que apruebe el responsable de datos. No borrar intentos o calificaciones de usuarios reales para limpiar un entorno.

**Estado:** procedimiento preparado; no se crearon cuentas, no se matriculó a ninguna persona y no se modificó producción durante esta revisión.
