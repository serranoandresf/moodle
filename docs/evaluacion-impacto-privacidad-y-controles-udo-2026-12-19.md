# Evaluación preliminar de impacto en privacidad y controles de datos — UDO

**Fecha:** 19 de diciembre de 2026  
**Estado:** evaluación de riesgos preliminar; no es una política aprobada ni un concepto jurídico.  
**Alcance:** plataforma Moodle de UDO, admisión de masones y familiares autorizados, expedientes académicos, grabaciones, proveedores cloud y futuro acceso internacional.

## 1. Dictamen ejecutivo

**No habilitar todavía la admisión de estudiantes reales ni cargar pruebas de afiliación, parentesco, documentos de identidad o grabaciones identificables en la instancia actual.**

La razón no es solo que falte una política publicada. La auditoría técnica identificó que:

1. Moodle, PostgreSQL y el bucket de respaldos están desplegados en la región Railway `iad`; la documentación de Railway indica que sus operaciones principales de procesamiento tienen lugar en Estados Unidos.
2. El DPA público de Railway presenta a Customer como Controller y a Railway como Processor, indica que el tratamiento primario ocurre en EE. UU., contempla subencargados y establece que el anexo estándar declara “Sensitive Data or Special Categories of Data: None”.
3. No se ha verificado que el titular legal de UDO haya completado y suscrito el DPA con Railway; la página de Railway indica que debe completarse y enviarse el formulario, y que se vuelve vinculante una vez que Railway lo firma.
4. El requisito del proyecto de verificar afiliación masónica o parentesco puede implicar datos que revelen convicciones filosóficas o pertenencia a organizaciones sociales, categorías que la Ley 1581 de 2012 trata como sensibles en ciertos contextos.
5. La plataforma internacional puede estar sujeta a normas adicionales según la ubicación del interesado y el tipo de oferta. El RGPD, por ejemplo, puede aplicarse a un responsable no establecido en la UE que ofrezca servicios a personas que se encuentren allí o vigile su comportamiento allí.

Por tanto, debe resolverse la base legal y contractual de la categoría de datos antes de utilizar producción para expedientes de elegibilidad. No se ha hecho ningún cambio a los datos existentes ni se ha cargado información nueva.

## 2. Inventario de categorías y nivel de riesgo

La clasificación siguiente es preventiva. La calificación jurídica concreta corresponde al responsable legal con asesoría especializada.

| Categoría | Datos posibles | Riesgo | Tratamiento recomendado |
|---|---|---|---|
| Cuenta y contacto | Nombre, correo, identificador Moodle, preferencias | Medio | Recoger solo campos imprescindibles; limitar visibilidad del perfil. |
| Identidad | Documento, fecha de nacimiento, foto, validación de identidad | Alto | No subir documentos completos al LMS; comprobar identidad por medio proporcional y separado; guardar solo resultado mínimo cuando la ley lo permita. |
| Afiliación | Confirmación de pertenencia a una organización masónica, logia, grado, número o constancia | Muy alto / posible dato sensible | No crear campos de “logia”, “grado” o “masón”; no cargar carnés ni cartas en Moodle; requerir análisis jurídico y condiciones específicas del encargado antes de procesar cualquier confirmación vinculada a una persona. |
| Relación familiar | Tipo de vínculo, identidad del familiar que patrocina, partidas o soportes | Alto | No recopilar partidas ni IDs familiares por defecto; verificar elegibilidad por canal autorizado; evitar crear una relación visible o navegable entre perfiles. |
| Expediente académico | Matrícula, cursos, intentos, entregas, calificaciones, comentarios | Alto | Acceso por mínimo privilegio; separación de datos académicos y documentos de admisión; conservar historial de cambios. |
| Writing/Speaking | Texto, voz, video, transcripción, rúbrica, identidad del evaluador | Alto | Retener solo durante plazo aprobado; acceso a estudiante y evaluadores asignados; no reutilizar para marketing ni entrenamiento de IA. |
| Biometría | Plantilla de voz, reconocimiento facial, comparación biométrica | Crítico | No implantar reconocimiento biométrico; preferir revisión humana y autenticación proporcional. |
| Registros técnicos | IP, fecha/hora, dispositivo, sesión, eventos y actividad | Medio/alto | Minimizar detalle, restringir acceso, definir finalidad de seguridad y plazo de conservación. |
| Soporte y reclamaciones | Casos, datos de contacto, historial de conversación | Alto | Separar casos de soporte del curso; limitar acceso al personal asignado; cerrar y eliminar según calendario aprobado. |
| Copias de respaldo | Copia de base de datos y `moodledata` | Alto | Tratar como una copia íntegra de todos los datos de producción; incluirlas en el calendario de retención, acceso, restauración y eliminación. |

### 2.1 Afiliación masónica

El artículo 5 de la Ley 1581 de 2012 incluye como datos sensibles, entre otros, datos que revelen convicciones filosóficas o pertenencia a organizaciones sociales. En un servicio cuyo criterio de admisión es ser masón, la relación entre identidad y aprobación de elegibilidad puede revelar dicha afiliación aunque no se conserve una copia del carné. Por eso no basta con renombrar el campo o reemplazar el documento por un “sí/no”.

El artículo 6 incluye supuestos excepcionales de tratamiento de datos sensibles. Entre ellos aparece el tratamiento realizado en actividades legítimas y con garantías por una fundación, ONG, asociación u organismo sin ánimo de lucro de finalidad política, filosófica, religiosa o sindical, limitado a miembros o personas con contacto regular por razón de esa finalidad; también limita la comunicación a terceros sin autorización. **No se presume que UDO tenga esa forma jurídica ni que cumpla esa excepción.** Debe revisarse el titular legal, su objeto, su finalidad y el alcance de los familiares antes de invocarla.

La regla para el diseño es: no recopilar más evidencia de afiliación que la estrictamente necesaria y no introducir esos datos en el perfil académico. Incluso una confirmación de elegibilidad vinculada a una persona puede revelar afiliación y debe evaluarse como tal.

### 2.2 Familiares

El vínculo familiar puede revelar información privada de más de una persona. No crear una ficha compartida con padre/madre, cónyuge, hijo o persona que patrocina al estudiante. No ofrecer a un familiar acceso al expediente académico del masón ni viceversa. La autorización del estudiante no habilita automáticamente tratamiento o divulgación de información del familiar.

El diseño preferido es una verificación independiente por un responsable autorizado, devolución de un resultado de admisión por referencia opaca y eliminación de los documentos soporte cuando ya no sean necesarios y exista base jurídica para hacerlo. El estado de elegibilidad seguirá pudiendo ser sensible si se vincula con la persona y el propósito de acceso es identificable; no debe considerarse anonimizado automáticamente.

### 2.3 Menores de edad

La Ley 1581 de 2012, artículo 7, y el Decreto 1074 de 2015, artículo 2.2.2.25.2.9, imponen protección reforzada: interés superior, derechos fundamentales, participación del menor en la decisión según su madurez y autorización del representante legal cuando corresponda.

Hasta que exista un protocolo jurídico y operativo para menores, no crear cohortes ni cuentas de menores, no recopilar documentos de parentesco o tutela, no grabar voz/video y no habilitar admisión de menores. La futura política deberá definir edad por jurisdicción, representación, salvaguarda, participación y límites de comunicación.

## 3. Ubicación de datos y proveedor cloud

### 3.1 Evidencia observada

La inspección de solo lectura de la configuración del entorno Railway de producción registró:

| Recurso | Región Railway | Datos potencialmente almacenados |
|---|---|---|
| Servicio Moodle | `iad` | Archivos cargados, perfiles, registros, cachés y contenido de cursos en el volumen adjunto. |
| Servicio PostgreSQL | `iad` | Cuentas, matrículas, intentos, entregas, notas, finalización y configuración. |
| Bucket Backups | `iad` | Archivos de respaldo con volcado de base de datos y `moodledata`. |

La región `iad` es el identificador de región devuelto por Railway para los recursos. La documentación pública de Railway declara que sus operaciones principales de procesamiento ocurren en Estados Unidos. No se debe presentar el despliegue como almacenamiento colombiano ni prometer residencia local.

### 3.2 DPA de Railway

La página pública del DPA indica, entre otros puntos:

- El cliente es normalmente el responsable (Controller) y Railway el encargado (Processor), salvo funciones independientes que se describen por separado.
- Railway solo debe procesar datos según el acuerdo y las instrucciones documentadas.
- Railway puede recurrir a subencargados y publica una lista actualizada; prevé avisar con antelación de nuevos subencargados y permite objeciones dentro del plazo del DPA.
- Sus operaciones principales de procesamiento tienen lugar en Estados Unidos.
- El anexo estándar enumera categorías comunes de datos personales y actualmente indica que no hay datos sensibles ni categorías especiales.
- Para formalizar el DPA, el cliente debe completar y enviar el formulario; se vuelve vinculante tras la firma de Railway.
- El acuerdo contempla procesos de asistencia ante incidentes, solicitudes de titulares, devolución/eliminación y medidas técnicas/organizativas, sujetos a sus términos.

**Estado contractual de UDO:** no se ha obtenido evidencia de que el titular legal haya completado el formulario ni de que Railway haya firmado un DPA. Tampoco se ha confirmado que Railway acepte procesar la categoría de datos sensible que podría surgir de la verificación de afiliación. No afirmar que el DPA esté vigente ni que cubra esa categoría.

Antes de utilizar datos reales, el responsable deberá:
1. Identificarse como la entidad legal cliente; no firmar bajo una identidad incompleta o una persona no autorizada.
2. Obtener y revisar la versión del DPA que realmente se va a suscribir, su alcance, subencargados y mecanismo de cambios.
3. Consultar a Railway por escrito si admite la categoría de datos prevista y cómo se describiría correctamente en el anexo; no marcar “None” si se procesan categorías especiales.
4. Revisar la transmisión internacional/transferencia internacional desde Colombia hacia el encargado y hacia subencargados.
5. Documentar la región, finalidades, tipos de datos, personas y obligaciones contractuales.
6. No pagar un plan ni cambiar de región como solución automática. Cualquier gasto requerirá autorización expresa; el DPA público indica que determinadas opciones de almacenamiento local pueden estar vinculadas a servicios pagados.

## 4. Transferencias y transmisiones internacionales

La Ley 1581 de 2012 distingue el envío a otro responsable (transferencia) del tratamiento por cuenta del responsable a través de un encargado (transmisión). El artículo 26 regula las transferencias a países sin nivel adecuado y sus excepciones; el Decreto 1074 de 2015 regula las transmisiones nacionales e internacionales mediante contrato con el encargado. La Circular Única SIC, actualizada por la Circular Externa 002 de 2025, recuerda validar la adecuación o una excepción aplicable y distinguir ambas operaciones.

Para UDO:
- Railway puede actuar como encargado en el servicio de hosting si procesa los datos siguiendo instrucciones del cliente; eso debe corresponder al contrato y a la operación real.
- El hecho de que el proveedor esté en otro país no queda resuelto solo por una casilla de autorización genérica del estudiante.
- El responsable debe evaluar si se trata de transmisión a un encargado, transferencia a otro responsable, acceso por subencargados o varias operaciones distintas.
- Se deben registrar países, destinatarios, finalidades, categorías de datos, base jurídica, contrato aplicable y medidas de seguridad.
- Para transferencias a responsables ubicados en países sin nivel adecuado, la regla y excepciones del artículo 26 requieren revisión jurídica específica.
- Para transmisiones a encargados, formalizar el contrato correspondiente con alcance, actividades y obligaciones del encargado, sin confundirlo con una mera política de privacidad.
- Cuando UDO ofrezca servicios a personas ubicadas en la UE o vigile su comportamiento allí, revisar el artículo 3 del RGPD y los deberes adicionales, incluido representante cuando proceda.

## 5. Estrategia de minimización para admisión

### Fase A: verificación fuera del LMS

- No recibir carnés de logia, certificados de pertenencia, expedientes de miembros, números de logia, grado ni documentos de otra persona por el formulario Moodle.
- Utilizar un canal institucional controlado por una persona autorizada para revisar la elegibilidad.
- Si una organización que tiene la evidencia emite un token, la referencia no debe incluir nombre de logia, grado, parentesco o identificador del miembro. El token no convierte automáticamente la decisión en anónima.
- El revisor registra una decisión de admisión bajo identificador de caso, no el detalle de afiliación en comentarios del usuario.
- No crear perfiles de familiares vinculados entre sí ni mostrar categorías de admisión en listas, foros o certificados.

### Fase B: creación de la cuenta

- Crear la cuenta en Moodle solo después de recibir una aprobación formal por el canal designado.
- Guardar en Moodle únicamente los datos académicos mínimos y el código de cuenta necesario.
- Utilizar el mismo rol técnico Student para todos los estudiantes; no crear roles visibles “masón” y “familiar” que expongan su condición.
- Las diferencias de elegibilidad se mantienen fuera de los cursos, calificaciones, informes docentes y listas públicas.
- No adjuntar documentos probatorios en el perfil ni en una tarea visible para docentes.
- No solicitar fecha de nacimiento, teléfono, dirección o documento completo sin justificar necesidad y base jurídica.

### Fase C: conservación de la evidencia de admisión

- Definir responsable, propósito y plazo por tipo de evidencia.
- Retener la prueba original solo mientras sea necesaria para decidir o resolver reclamaciones y durante el plazo que la ley/obligación aplicable exija.
- Registrar quién verificó, cuándo, con qué referencia y resultado, sin copiar detalles que no sean necesarios.
- Restringir el expediente de admisión a un equipo separado de docencia y evaluación.
- No asumir que un identificador hash, token, resultado binario o código opaco es dato anónimo: si puede volver a vincularse con la persona, sigue siendo dato personal.

## 6. Matriz de retención pendiente

No establecer plazos arbitrarios. Antes de abrir admisiones, el responsable deberá aprobar:

| Categoría | Evento inicial | Evento final / eliminación | Requisito de aprobación |
|---|---|---|---|
| Solicitud no aprobada | Recepción de solicitud | Cierre de revisión y vencimiento del plazo de reclamación legal aplicable | Base legal, plazo y evidencia mínima. |
| Evidencia de afiliación | Recepción por canal restringido | Decisión final y vencimiento de reclamación/documentación obligatoria | Análisis de dato sensible, acceso restringido y borrado verificable. |
| Evidencia familiar | Recepción restringida | Decisión final y vencimiento de reclamación/documentación obligatoria | Finalidad y datos de terceros; no crear vínculo innecesario. |
| Cuenta y matrícula | Activación de cuenta | Retiro/cierre y obligaciones de expediente académico | Plazos académicos, contrato y derechos del titular. |
| Progreso, intentos y notas | Primera actividad | Fin del programa y retención académica aplicable | Integridad académica frente a supresión/bloqueo; política documentada. |
| Entregas Writing/Speaking | Recepción de trabajo | Moderación, apelación y plazo de conservación aprobado | Separar nota (expediente) de grabación original. |
| Grabaciones de voz/video | Grabación/subida | Calificación y apelación; luego borrado según política | Evaluación de necesidad; acceso, backup y consentimiento/base legal. |
| Logs de seguridad | Evento | Fin del plazo de seguridad/incidente | Minimización, investigación de incidente y retención. |
| Soporte | Apertura del caso | Resolución y vencimiento de reclamación | Acceso y eliminación/custodia. |
| Copias de seguridad | Generación diaria | Rotación, borrado y tratamiento de copia ante solicitud | Que la eliminación de datos no contradiga el calendario de respaldo; explicar la demora de borrado en backups. |

### Backups

El sistema usa un ciclo de respaldos diarios identificado por día de la semana y conserva siete archivos en el bucket según la configuración revisada. Las copias contienen base de datos y archivos del directorio Moodle; por tanto, pueden conservar una copia de datos personales que ya se eliminaron del sitio activo hasta que la copia expire o se sobrescriba. La política de eliminación deberá explicar esta ventana, limitar quién puede descargar respaldos y registrar toda restauración.

## 7. Registro Nacional de Bases de Datos (RNBD)

La inscripción en el RNBD no debe presumirse universal para toda organización. La Resolución SIC 56579 de 2025 actualizó el numeral 2.2 de la Circular Única: exige inscripción a sociedades y entidades sin ánimo de lucro con activos totales iguales o superiores a 100.000 UVT y a personas jurídicas de naturaleza pública. La entidad responsable debe verificar su naturaleza y estados financieros para determinar si está obligada.

Si aplica:
- Inscribir las bases obligadas y mantener la información actualizada.
- Registrar cambios sustanciales dentro de los primeros diez días hábiles de cada mes.
- Actualizar anualmente entre el 2 de enero y el 31 de marzo.
- Actualizar la información de reclamos dentro de los primeros quince días hábiles de febrero y agosto, conforme al texto actualizado.

Incluso si UDO no está obligado a inscribir en el RNBD, sigue obligado a cumplir los principios, deberes, derechos, seguridad, finalidad y demás normas aplicables de protección de datos.

## 8. Alcance internacional

El lanzamiento internacional requiere una matriz por país/territorio, no una única política universal. Como mínimo, antes de aceptar residentes de un mercado:
- identificar la ley local de datos, edad/menores, datos sensibles, transferencias y derechos;
- verificar si existe establecimiento, oferta dirigida o monitoreo que active la ley extraterritorial;
- identificar representante, autoridad de control y canales locales cuando proceda;
- revisar contratos con los proveedores y subencargados que reciben datos;
- adaptar aviso y consentimiento, lenguaje, retención, exportación y supresión;
- comprobar si el tratamiento de afiliación puede revelar creencias filosóficas o religiosas y si requiere una categoría especial.

El RGPD, por ejemplo, se aplica a tratamientos de un establecimiento en la UE independientemente de dónde se procese el dato, y también a responsables no establecidos que ofrezcan servicios a personas que se encuentran en la UE o monitoreen su comportamiento allí. La oferta gratuita no excluye automáticamente su aplicación. Además regula categorías especiales, incluidas convicciones filosóficas, y reglas particulares para datos de menores en ofertas de servicios de la sociedad de la información basadas en consentimiento. La edad aplicable puede depender del Estado miembro y de la base jurídica; no se debe aplicar una regla única a todos los países.

## 9. Modelo de acceso para datos de admisión

| Perfil operativo | Acceso permitido | Acceso prohibido |
|---|---|---|
| Oficial de admisiones designado | Solicitud y evidencia asignadas a su caso; decisión de elegibilidad | Notas, entregas y grabaciones salvo necesidad independiente. |
| Segundo revisor de admisión | Revisión de un caso escalado o decisión apelada | Acceso masivo a todos los casos. |
| Administrador Moodle | Crear cuenta y matrícula aprobadas con la mínima información | Abrir o descargar evidencias sensibles, decidir elegibilidad o cambiar resultado de admisión. |
| Docente/revisor académico | Curso, actividad, entrega, rúbrica y calificación de sus grupos | Afiliación, parentesco, documentos de identidad o expedientes de admisión. |
| Responsable de privacidad | Inventario, solicitudes de titulares, auditoría y acceso a expedientes cuando corresponda | Uso de datos para finalidades académicas o de marketing. |
| Superadministrador técnico | Acceso excepcional a configuración y datos cuando sea indispensable para soporte | Consulta rutinaria de expedientes; todo acceso excepcional debe justificarse y registrarse. |
| Railway / subencargados | Solo tratamiento necesario conforme al contrato y sus instrucciones | Uso para fines propios no permitidos por contrato o ley. |

Debe implementarse segregación entre la base de admisión y el LMS o, como mínimo, una tabla/servicio independiente con permisos, bitácora y cifrado. El plan técnico para almacenar pruebas no debe preceder a la aprobación jurídica.

## 10. Controles de seguridad mínimos previos a producción con datos reales

1. Identificar responsable del tratamiento, encargado, canales y representante legal.
2. Aprobar política, aviso y autorizaciones diferenciadas, con evidencia/versionado y explicación de derechos.
3. Completar inventario de datos, finalidad, base jurídica, destinatarios, ubicación, retención y riesgo.
4. Firmar y verificar contratos de transmisión/transferencia y el DPA con Railway y otros encargados.
5. Revisar subencargados y operaciones en Estados Unidos; clasificar correctamente cualquier dato sensible.
6. Retirar campos de perfil, textos de curso o informes que expongan afiliación y parentesco.
7. Aplicar roles/contextos de mínimo privilegio, MFA para administradores, bitácora de acceso y revisión de cuentas.
8. Cifrar transferencias y proteger archivos, claves y copias; validar la restauración aislada antes de confiar en la recuperación.
9. Habilitar procedimientos para acceso, rectificación, actualización, prueba de autorización, revocatoria/supresión y reclamaciones.
10. Definir respuesta a incidentes, responsables, evaluación de riesgo, notificaciones y plazos aplicables.
11. Separar estudiantes adultos y menores; no admitir menores hasta que exista protocolo específico.
12. Para cada país de lanzamiento, completar evaluación de alcance, transferencias y representantes exigibles.

## 11. Decisiones y bloqueos

| ID | Decisión / bloqueo | Autoridad | Estado |
|---|---|---|---|
| PRIV-01 | Identificar responsable legal del tratamiento y su domicilio | Titular/representante legal | Bloqueado |
| PRIV-02 | Determinar si afiliación masónica y la decisión de elegibilidad constituyen datos sensibles en el flujo concreto | Asesoría jurídica y responsable de datos | Bloqueado |
| PRIV-03 | Definir base jurídica y autorización explícita para categorías sensibles, o demostrar excepción aplicable | Titular y asesoría jurídica | Bloqueado |
| PRIV-04 | Verificar la existencia, ejecución y alcance del DPA con Railway | Titular del contrato / Railway | No verificado |
| PRIV-05 | Aclarar con Railway si acepta procesar los datos sensibles previstos y corregir el anexo si procede | Titular / proveedor | Bloqueado |
| PRIV-06 | Determinar y documentar transferencia/transmisión internacional a Estados Unidos y subencargados | Responsable / asesoría jurídica | Bloqueado |
| PRIV-07 | Aprobar plazos de conservación y eliminación de evidencias, grabaciones, logs y backups | Responsable de datos / Secretaría | No aprobado |
| PRIV-08 | Establecer protocolo de menores de edad y sus representantes | Titular / salvaguarda / asesoría jurídica | No aprobado |
| PRIV-09 | Identificar obligación RNBD según naturaleza y activos de la persona jurídica | Representante legal / contabilidad | Pendiente |
| PRIV-10 | Definir países iniciales y aplicar matriz local de privacidad antes de abrirlos | Titular / asesoría jurídica | Pendiente |

## 12. Fuentes oficiales y contractuales consultadas

- Ley 1581 de 2012, especialmente artículos 5, 6, 7, 8–10, 17–18 y 26: https://www.funcionpublica.gov.co/eva/gestornormativo/norma.php?i=49981
- Decreto 1074 de 2015, capítulo 25, protección de datos, y capítulo 26, RNBD: https://www.cancilleria.gov.co/sites/default/files/Normograma/docs/decreto_1074_2015_pr025.htm
- Decreto 90 de 2018, ámbito RNBD: https://www.funcionpublica.gov.co/eva/gestornormativo/norma.php?i=85039
- Resolución SIC 56579 de 2025, modificación de inscripción/actualización del RNBD: https://www.cancilleria.gov.co/normograma/compilacion/docs/resolucion_superindustria_56579_2025.htm
- Circular Externa SIC 002 de 2025, transferencias/transmisiones internacionales: https://www.cancilleria.gov.co/normograma/compilacion/docs/circular_superindustria_0002_2025.htm
- Railway — Data Processing Addendum (DPA): https://railway.com/legal/dpa
- Railway — lista de subencargados: https://trust.railway.com/item/subprocessors
- RGPD, texto oficial EUR-Lex, artículos 3, 9 y 8: https://eur-lex.europa.eu/legal-content/ES/TXT/?uri=CELEX%3A32016R0679

## 13. Límites

Esta evaluación se basa en documentos públicos, código y metadatos de infraestructura consultados el 19/12/2026. No incluye una revisión contractual completa de la cuenta Railway, confirmación de firma del DPA, investigación de cada subencargado, inventario de todas las personas o archivos actualmente almacenados, ni un dictamen jurídico sobre la excepción del artículo 6(c) de la Ley 1581. No sustituye el análisis del responsable legal ni la revisión por abogado colombiano y por especialista en privacidad de cada país de destino.

**Estado de liberación:** NO APTO para recolectar expedientes reales de afiliación/parentesco o biometría. Apto únicamente para continuar diseño, pruebas con datos sintéticos y auditoría técnica sin introducir datos reales sensibles.
