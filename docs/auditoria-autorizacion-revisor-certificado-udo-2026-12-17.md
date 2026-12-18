# Auditoría de autorización de aprobación académica — certificados UDO

**Fecha:** 17 de diciembre de 2026  
**Rama:** `qa/acceptance-closeout-2026-12-17`  
**Alcance:** revisión estática de `udo-english-certificates.php`, `udo-english-certification-quality.php` y `udo-configure.php`. No se modificaron roles, permisos ni datos en Moodle.

## 1. Hallazgo bloqueante

El flujo de certificado exige una actividad separada llamada **Aprobación académica final — Inglés [nivel]**, configurada como una tarea de Moodle (`mod_assign`) sin entrega del estudiante. La actividad se habilita cuando se han completado todos los requisitos; la nota máxima y mínima de aprobación son 100/100. El código oculta el ítem de calificación del estudiante y le asigna ponderación cero.

Sin embargo, en los archivos de construcción y configuración revisados **no encontré una aplicación explícita de permisos que reserve la capacidad de calificar esa actividad a un rol específico de Revisor académico**, ni una comprobación de que quien registra el 100/100 pertenezca a ese rol.

El código y el texto de la actividad indican “coordinación académica”, “revisor autorizado” o “solo debe registrar 100/100” como regla de proceso, pero una instrucción escrita en la descripción no es un control de acceso.

## 2. Evidencia técnica observada

En `umi_english_certificate_ensure_academic_approval()` de `udo-english-certificates.php`:

- La actividad se crea como `assign`, con `nosubmissions = 1` y calificación máxima 100.
- Se configura la disponibilidad después de los prerrequisitos académicos.
- El ítem de calificación se marca oculto, con nota mínima 100 y coeficiente de agregación cero.
- La actividad tiene finalización automática basada en calificación aprobatoria.
- Se crea el criterio de finalización y se fuerza agregación `ALL`.

En `umi_english_apply_quality_gates()` de `udo-english-certification-quality.php` se vuelve a comprobar que la marca de autorización está oculta y excluida de la ponderación de la nota del estudiante.

Esos controles son útiles para el resultado académico y la presentación del libro de calificaciones, pero **no demuestran quién está autorizado a registrar la nota**. Una nota oculta no es una restricción de permisos; tampoco lo son la disponibilidad condicional ni el nombre de la actividad.

En los archivos auditados no encontré configuración específica de `mod/assign:grade`, definición de rol local de revisor ni una comprobación de autorización al momento de registrar el aprobado. Esta conclusión se limita a los archivos revisados; la matriz real de permisos de la instancia requiere comprobación dentro de Moodle con cuentas independientes.

## 3. Riesgo

Si una cuenta docente que tenga capacidad general de calificar en el curso también puede calificar esta actividad, podría registrar la aprobación final sin pertenecer a la coordinación académica autorizada. En tal caso el certificado podría habilitarse a pesar de que el proceso institucional exija una aprobación reservada.

La revisión no afirma que un estudiante pueda otorgarse la nota a sí mismo; ese permiso no se ha demostrado. El riesgo concreto es la falta de evidencia de que la aprobación final está restringida al rol competente.

**Severidad:** bloqueante para emisión real de certificados.

## 4.1 Diseño de permisos a validar en Moodle 5.2

La API de acceso de Moodle resuelve permisos en un árbol de contextos (sistema, curso, actividad) y combina los roles asignados. Los permisos pueden heredarse o sobreescribirse en el contexto de la actividad. La documentación oficial especifica:
- `CAP_PREVENT` retira el permiso de ese rol en el contexto, pero otro rol que tenga `CAP_ALLOW` puede otorgarlo de nuevo.
- `CAP_PROHIBIT` es absoluto y no puede ser superado por otro rol.
- Si en el mismo contexto se combina un rol con `ALLOW` y otro con `PREVENT`, prevalece `ALLOW`.

Por lo tanto, la estrategia candidata para el sign-off es:
1. Crear un rol separado **Revisor académico** con privilegios mínimos de consulta del curso y sin capacidad general para calificar actividades ordinarias.
2. Asignar a esa persona el rol en el curso, después de aprobación institucional, para que pueda ver el expediente y las evidencias.
3. En cada actividad `UDO-ENG-[nivel]-CERT-APPROVAL`, sobreescribir `mod/assign:grade`: aplicar `PREVENT` a los roles ordinarios que tengan autorización heredada para calificar y `ALLOW` al rol Revisor académico en ese contexto de actividad.
4. No utilizar `PROHIBIT` en este diseño, porque también bloquearía a una persona que tuviera el rol de Revisor académico y otro rol docente.
5. Mantener las cuentas de administración del sitio fuera del flujo ordinario; Moodle no convierte a un rol personalizado en límite absoluto para un administrador de sitio. Toda excepción administrativa debe quedar sometida a auditoría y revisión.

Referencias técnicas oficiales: [Roles API Moodle 5.2](https://moodledev.io/docs/5.2/apis/subsystems/roles), [Access API Moodle 5.2](https://moodledev.io/docs/5.2/apis/subsystems/access) y [Override permissions](https://docs.moodle.org/500/en/Override_roles).

**Límite:** este diseño no está implementado. Debe probarse en un Moodle 5.2.6 aislado, en particular la interacción entre `PREVENT` y `ALLOW`, el acceso del revisor a la actividad restringida por finalización y el comportamiento de cuentas administradoras. No aplicar overrides por conjetura en producción.

## 4. Solución requerida antes de liberar certificados

1. Definir formalmente el rol **Revisor académico** y quién puede asignarlo.
2. Restringir la actividad de aprobación final para que solo cuentas con ese rol puedan calificarla. La implementación debe respetar la resolución de permisos de Moodle en el contexto de la actividad; no basta con ocultar la nota o escribir la instrucción en la descripción.
3. Impedir que el rol docente ordinario, responsable de contenido o estudiante registre el aprobado final, salvo que además tenga una autorización explícita y documentada de Revisor académico.
4. Mantener separadas las tareas docentes de Writing/Speaking y la aprobación administrativa final.
5. Registrar quién aprobó, cuándo, calificación, retroalimentación y evidencia/referencia documental de la decisión.
6. Verificar el bloqueo del certificado antes y después de la aprobación, con cuentas ficticias en staging aislado.

La solución debe probarse con al menos estas identidades:
- Estudiante: no puede calificar ni aprobar.
- Docente ordinario: puede calificar tareas académicas asignadas, pero no dar el sign-off final.
- Revisor académico: puede revisar evidencias y registrar el sign-off.
- Administrador del sitio: acceso de emergencia o administración, sujeto a auditoría; no debe usarse para simular la aceptación de un estudiante.

Se debe confirmar también que asignar temporalmente el rol de Revisor al usuario correcto no conceda permisos innecesarios sobre otros cursos o datos.

## 5. Criterios de aceptación

- [ ] La cuenta de prueba de estudiante no puede acceder a la función de calificación ni modificar la aprobación.
- [ ] La cuenta docente ordinaria no puede emitir el sign-off aunque la actividad esté disponible.
- [ ] La cuenta de Revisor académico sí puede aprobar y su identidad queda registrada.
- [ ] Un revisor no autorizado para ese nivel/curso no puede aprobarlo, cuando exista separación por facultad o programa.
- [ ] La aprobación no puede editarse ni sobrescribirse sin dejar historial y autoría.
- [ ] Sin sign-off autorizado, el certificado sigue bloqueado.
- [ ] Con todos los requisitos y sign-off autorizado, el certificado se habilita y se verifica por su código/QR.
- [ ] No se utiliza la cuenta superadministradora como sustituto de una prueba de roles normales.

## 6. Qué no se hizo

- No se cambiaron roles ni permisos en producción.
- No se calificó ni se emitió ningún certificado.
- No se modificó la base de datos ni se efectuó un despliegue.
- No se compraron herramientas ni servicios.

## 7. Decisión

**Mantener bloqueada la emisión real de certificados** hasta que el control de acceso para el rol Revisor académico quede implementado, probado con cuentas independientes y respaldado por un registro de auditoría. La configuración actual prueba una condición de calificación; no prueba por sí sola la identidad ni la autoridad de quien la concede.
