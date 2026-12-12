<?php
// Moodle A1 writing evidence and speaking self-practice activities.
// Written tasks are graded by a human teacher; their thresholds are explicitly provisional pilot settings.
// No learner voice recordings are collected by this helper.

function udo_english_a1_open_task_data(): array {
    return [
        1 => [
            'idnumber' => 'UDO-ENG-A1-WR-U01',
            'name' => 'Writing task — My personal introduction',
            'intro' => '<h3>Tu primera presentación en inglés</h3>
<p><strong>Entrega:</strong> escribe una presentación de <strong>30–45 palabras</strong> en inglés. Puedes utilizar datos reales o inventados.</p>
<p>Incluye: un saludo, tu nombre, tu edad, tu país o ciudad de origen, tu ocupación o condición de estudiante y una despedida sencilla.</p>
<p>Usa como referencia las estructuras de la unidad: <em>Hello, my name is… / I am… / I am from… / I am a student… / Goodbye.</em> No necesitas utilizar estructuras que todavía no hayas estudiado.</p>
<h4>Cómo entregar</h4><ol><li>Escribe tu texto directamente en el editor de Moodle.</li><li>Cuenta las palabras y revisa las mayúsculas y los puntos.</li><li>Lee tu presentación en voz alta para practicar; esa práctica oral no se califica en esta actividad.</li></ol>
<h4>Rúbrica de escritura — 12 puntos</h4>
<table><thead><tr><th>Criterio</th><th>0 puntos</th><th>1 punto</th><th>2 puntos</th><th>3 puntos</th></tr></thead><tbody>
<tr><th>Cumplimiento</th><td>No entrega o no aborda la tarea.</td><td>Incluye uno o dos datos.</td><td>Incluye la mayoría de los datos solicitados.</td><td>Incluye todos los datos solicitados.</td></tr>
<tr><th>Estructura</th><td>Texto ininteligible.</td><td>Fragmentos aislados; orden difícil de seguir.</td><td>Frases simples comprensibles con algunos problemas.</td><td>Frases simples completas y ordenadas.</td></tr>
<tr><th>Gramática</th><td>No demuestra control de las estructuras objetivo.</td><td>Uso de <em>be</em> muy irregular.</td><td>Usa pronombres y <em>be</em> correctamente en buena parte del texto.</td><td>Usa pronombres y <em>be</em> correctamente casi siempre.</td></tr>
<tr><th>Vocabulario y escritura</th><td>Vocabulario insuficiente para comunicar.</td><td>Errores frecuentes impiden comprender partes.</td><td>Vocabulario básico adecuado; algunos errores.</td><td>Vocabulario apropiado y ortografía generalmente clara.</td></tr>
</tbody></table>
<p><strong>Criterio de referencia del piloto:</strong> 9/12 puntos y ningún criterio con 0. Es una propuesta sujeta a calibración y aprobación académica; no es un umbral de certificación oficial.</p><p><strong>Nota para el docente:</strong> si cualquier criterio obtiene 0, no registres la actividad como aprobada aunque la suma alcance 9/12; solicita una corrección y reabre el intento.</p>
<p><strong>Retroalimentación:</strong> el docente revisará tu entrega, registrará la nota y dejará comentarios. Cuando necesites corregirla, podrá reabrir el intento.</p>',
            'gradepass' => 75,
            'speakingname' => 'Speaking practice — Introduce yourself',
            'speakinghtml' => '<h3>Practica tu presentación (30–45 segundos)</h3><p>Di tu nombre, edad, ciudad o país y ocupación. Incluye un saludo y una despedida.</p><p>Después responde oralmente: <em>What is your name? Where are you from? How old are you? What do you do?</em></p><ol><li>Primera vez: puedes leer tu presentación.</li><li>Segunda vez: mira solamente palabras clave.</li><li>Tercera vez: intenta hablar sin leer.</li></ol><p><strong>Actividad de autoestudio, no calificada.</strong> Por ahora no subas grabaciones de voz al campus; esta práctica no constituye una evaluación oral verificable ni una certificación de Speaking.</p>',
        ],
        2 => [
            'idnumber' => 'UDO-ENG-A1-WR-U02',
            'name' => 'Writing task — My family or my people',
            'intro' => '<h3>Describe a tu familia o a las personas cercanas</h3>
<p><strong>Entrega:</strong> escribe un texto de <strong>50–70 palabras</strong> en inglés. Puedes describir tu familia real, una familia ficticia o las personas que consideras cercanas.</p>
<p>Incluye: al menos tres personas y su relación contigo; dos frases con <em>have/has</em>; dos posesivos entre <em>my, his, her, our, their</em>; una frase con <em>’s</em> para expresar una relación; y dos adjetivos para describir personas.</p>
<h4>Revisión antes de entregar</h4><ul><li>Comprueba que <em>he/she has</em> y <em>I/you/we/they have</em> estén bien utilizados.</li><li>Revisa los posesivos y el apóstrofo de <em>Maria’s brother</em>.</li><li>Evita comentarios ofensivos o juicios sobre el cuerpo; comunica relaciones, personalidad e intereses con respeto.</li></ul>
<h4>Rúbrica de escritura — 12 puntos</h4>
<table><thead><tr><th>Criterio</th><th>3 — Logrado</th><th>2 — En desarrollo</th><th>1 — Inicial</th><th>0 — Sin evidencia</th></tr></thead><tbody>
<tr><th>Contenido y cumplimiento</th><td>Incluye personas, relaciones y detalles solicitados.</td><td>Incluye casi todos; falta un detalle.</td><td>Incluye pocos datos o se desvía.</td><td>No entrega o no responde.</td></tr>
<tr><th>Gramática</th><td><em>Have/has</em>, <em>be</em> y posesivos mayormente correctos.</td><td>Algunos errores, pero se entiende.</td><td>Errores frecuentes dificultan la lectura.</td><td>No se puede interpretar.</td></tr>
<tr><th>Vocabulario</th><td>Usa vocabulario familiar variado y adecuado.</td><td>Vocabulario básico repetido.</td><td>Vocabulario muy limitado o mal usado.</td><td>No hay vocabulario pertinente.</td></tr>
<tr><th>Organización y mecánica</th><td>Ideas ordenadas; mayúsculas y puntuación suficientes.</td><td>Algunos problemas menores.</td><td>Orden confuso y varios problemas.</td><td>Sin organización comprensible.</td></tr>
</tbody></table>
<p><strong>Criterio de referencia del piloto:</strong> 9/12 puntos y ningún criterio con 0. Es provisional y requiere calibración con muestras reales antes de convertirse en política institucional.</p><p><strong>Nota para el docente:</strong> si cualquier criterio obtiene 0, no registres la actividad como aprobada aunque la suma alcance 9/12; solicita una corrección y reabre el intento.</p>
<p><strong>Retroalimentación:</strong> el docente revisará la rúbrica, registrará la nota y dejará comentarios específicos. Podrá reabrir la entrega para corregirla.</p>',
            'gradepass' => 75,
            'speakingname' => 'Speaking practice — Describe a family',
            'speakinghtml' => '<h3>Describe a family (45–60 segundos)</h3><p>Sin leer el texto completo, describe una familia real o ficticia. Mira solamente cinco palabras clave.</p><p>Después responde oralmente: <em>Who is this person? How many brothers or sisters do you have? What is your mother like? Does your cousin have children?</em></p><p>Practica <em>have/has</em>, posesivos y adjetivos. Esta es una actividad de autoestudio, no calificada. No subas grabaciones de voz al campus por ahora: no se ha aprobado un procedimiento institucional de consentimiento y evaluación oral.</p>',
        ],
        3 => [
            'idnumber' => 'UDO-ENG-A1-WR-U03',
            'name' => 'Writing task — My daily routine',
            'intro' => '<h3>Write about a daily routine</h3>
<p><strong>Entrega:</strong> escribe un texto de <strong>60–80 palabras</strong> titulado <em>My daily routine</em>, o describe la rutina de una persona ficticia.</p>
<p>Incluye al menos seis actividades, tres expresiones de tiempo, dos adverbios de frecuencia, una oración negativa y una oración en tercera persona si describes a otra persona.</p>
<h4>Revisión antes de entregar</h4><ul><li>Revisa la <em>-s</em> de tercera persona: <em>he works / she gets up</em>.</li><li>Después de <em>doesn’t</em>, utiliza el verbo base: <em>doesn’t work</em>.</li><li>Usa <em>at</em> con horas, <em>on</em> con días e <em>in</em> con partes del día.</li></ul>
<h4>Rúbrica de escritura — 10 puntos</h4>
<table><thead><tr><th>Criterio</th><th>0 — Aún no demostrado</th><th>1 — En desarrollo</th><th>2 — Logrado</th></tr></thead><tbody>
<tr><th>Cumplimiento de tarea</th><td>Faltan varios datos solicitados.</td><td>Incluye parte de la información.</td><td>Incluye las actividades y expresiones requeridas.</td></tr>
<tr><th>Orden y claridad</th><td>Las ideas son difíciles de seguir.</td><td>La secuencia se entiende parcialmente.</td><td>Las ideas siguen un orden claro y lógico.</td></tr>
<tr><th>Presente simple</th><td>Errores frecuentes impiden comprender.</td><td>Hay errores, pero el mensaje se entiende.</td><td>Usa formas afirmativas y negativas del nivel con buen control.</td></tr>
<tr><th>Vocabulario y tiempo</th><td>Vocabulario muy limitado o expresiones de tiempo incorrectas.</td><td>Usa vocabulario básico con algunos errores.</td><td>Usa vocabulario de rutinas y expresiones temporales adecuadas.</td></tr>
<tr><th>Comprensibilidad</th><td>El lector no puede recuperar el mensaje.</td><td>El mensaje se comprende con esfuerzo.</td><td>El mensaje se comprende con facilidad.</td></tr>
</tbody></table>
<p><strong>Criterio de referencia del piloto:</strong> al menos 7/10 y ningún criterio con 0. Es un umbral inicial sujeto a calibración académica. El evaluador debe revisar la muestra real, no solo el número de palabras.</p><p><strong>Nota para el docente:</strong> si cualquier criterio obtiene 0, no registres aprobado aunque el total alcance 7/10; devuelve la tarea con comentarios y permite la corrección.</p>
<p><strong>Retroalimentación:</strong> el docente registrará la nota y comentarios concretos; podrá reabrir una entrega para recuperación.</p>',
            'gradepass' => 70,
            'speakingname' => 'Speaking practice — Talk about your day',
            'speakinghtml' => '<h3>Talk about your day (45–60 segundos)</h3><p>Habla sobre tu rutina. Incluye una hora, tres actividades, una expresión de frecuencia y algo que no haces habitualmente.</p><p>Usa <em>usually, sometimes, never</em> y expresiones como <em>at seven o’clock, in the morning, on Monday</em>. Puedes grabarte en tu dispositivo para escucharte, pero no subas la grabación al campus. Esta práctica no se califica ni acredita Speaking.</p>',
        ],
        4 => [
            'idnumber' => 'UDO-ENG-A1-WR-U04',
            'name' => 'Writing task — Shopping list and café dialogue',
            'intro' => '<h3>Shopping list and restaurant dialogue</h3>
<p><strong>Entrega dos partes:</strong></p>
<ol><li><strong>Shopping list:</strong> prepara una lista para dos personas con al menos ocho productos, cinco cantidades o recipientes (por ejemplo, <em>a kilo of</em> o <em>a bottle of</em>) y dos alimentos que no necesitas comprar. Escribe la lista en inglés.</li><li><strong>Restaurant dialogue:</strong> escribe un diálogo de 8–12 intervenciones entre un cliente y una persona que atiende. Incluye un saludo, dos alimentos, una bebida, una pregunta del servidor, una respuesta a <em>Anything else?</em>, el precio y un agradecimiento.</li></ol>
<h4>Revisión antes de entregar</h4><ul><li>Distingue nombres contables y no contables.</li><li>Usa <em>some/any</em>, <em>how much/how many</em> y cantidades.</li><li>Utiliza fórmulas educadas: <em>Could I have…? / I’d like… please.</em></li></ul>
<h4>Rúbrica de escritura — 16 puntos</h4>
<table><thead><tr><th>Criterio</th><th>4 — Logrado con solidez</th><th>3 — Logrado</th><th>2 — En desarrollo</th><th>1 — Requiere apoyo</th></tr></thead><tbody>
<tr><th>Contenido</th><td>Incluye todos los elementos solicitados y añade detalles pertinentes.</td><td>Incluye casi todos los elementos solicitados.</td><td>Faltan varios elementos.</td><td>La respuesta es muy incompleta o no responde.</td></tr>
<tr><th>Vocabulario</th><td>Usa variedad de alimentos, bebidas, cantidades y expresiones de compra.</td><td>Usa vocabulario suficiente con pocos errores.</td><td>Vocabulario limitado o varias elecciones incorrectas.</td><td>Vocabulario insuficiente para comunicar la idea.</td></tr>
<tr><th>Gramática</th><td>Usa correctamente <em>some/any</em>, cantidades, <em>like/would like</em> y preguntas de precio.</td><td>Hay errores menores que no dificultan el sentido.</td><td>Los errores aparecen con frecuencia y a veces confunden.</td><td>Los errores impiden comprender buena parte del mensaje.</td></tr>
<tr><th>Claridad y cortesía</th><td>El diálogo/lista tiene orden, se entiende y usa fórmulas educadas.</td><td>La secuencia es comprensible y generalmente cortés.</td><td>La secuencia es irregular o faltan fórmulas de cortesía.</td><td>La comunicación resulta difícil de seguir.</td></tr>
</tbody></table>
<p><strong>Criterio de referencia del piloto:</strong> mínimo 3 en cada criterio (12/16 en total). Es una propuesta inicial que debe validarse con pruebas piloto. El revisor debe dejar comentarios y permitir una nueva entrega.</p><p><strong>Nota para el docente:</strong> exige al menos 3 puntos en cada criterio; si uno queda por debajo de 3, registra una calificación inferior al aprobado y solicita revisión aunque la suma sea 12/16 o superior.</p>
<p><strong>Retroalimentación:</strong> la nota refleja ambas partes. El docente podrá reabrir la actividad si necesitas corregirla.</p>',
            'gradepass' => 75,
            'speakingname' => 'Speaking practice — Order at a café',
            'speakinghtml' => '<h3>Role-play: at the café</h3><p>Lee el diálogo en voz alta alternando los papeles de cliente y servidor. Después tapa el modelo e intenta pedir productos diferentes con tus propias palabras.</p><p>Practica: <em>Can I help you? / I’d like… / Anything else? / How much is it? / Here you are.</em> Puedes practicar con otra persona. Esta actividad es autoestudio, no evaluada. No se recogen grabaciones de voz en este piloto.</p>',
        ],
        5 => [
            'idnumber' => 'UDO-ENG-A1-WR-U05',
            'name' => 'Writing task — Give directions in Greenfield',
            'intro' => '<h3>Give directions in a fictional town</h3>
<p><strong>Entrega:</strong> escribe una guía de <strong>70–100 palabras</strong> para llegar desde un punto de partida hasta un destino ficticio.</p>
<p>Incluye el punto inicial, al menos cuatro instrucciones, dos puntos de referencia, una expresión de ubicación y una frase final que indique dónde está el destino. Añade también una pregunta educada que una persona visitante podría hacer.</p>
<h4>Revisión antes de entregar</h4><ul><li>Utiliza <em>there is/there are</em> para describir lugares.</li><li>Incluye preposiciones de ubicación como <em>next to, between, opposite</em>.</li><li>Ordena las instrucciones: <em>go straight, turn left/right, go past</em>.</li><li>Incluye cortesía: <em>Excuse me… / Could you tell me…?</em></li></ul>
<h4>Rúbrica de escritura — 16 puntos</h4>
<table><thead><tr><th>Criterio</th><th>4 — Logrado con solidez</th><th>3 — Logrado</th><th>2 — En desarrollo</th><th>1 — Requiere apoyo</th></tr></thead><tbody>
<tr><th>Contenido</th><td>Incluye punto inicial, destino, cuatro o más pasos y referencias útiles.</td><td>Incluye casi todos los elementos de la ruta.</td><td>Faltan varios elementos de la ruta.</td><td>La respuesta no permite identificar la ruta.</td></tr>
<tr><th>Vocabulario</th><td>Usa variedad de lugares, posiciones y expresiones de dirección.</td><td>Usa vocabulario suficiente con pocos errores.</td><td>Vocabulario limitado o repetitivo.</td><td>Vocabulario insuficiente para comunicar.</td></tr>
<tr><th>Gramática</th><td>Usa <em>there is/are</em>, preposiciones e imperativos con buen control.</td><td>Hay errores menores que no dificultan el sentido.</td><td>Errores frecuentes dificultan algunas instrucciones.</td><td>Los errores impiden comprender gran parte de la ruta.</td></tr>
<tr><th>Orden y claridad</th><td>Pasos lógicos, secuenciados y corteses; referencias fáciles de seguir.</td><td>Secuencia comprensible y generalmente clara.</td><td>La secuencia es irregular o faltan referencias.</td><td>Las instrucciones son difíciles de seguir.</td></tr>
</tbody></table>
<p><strong>Criterio de referencia del piloto:</strong> mínimo 3 en cada criterio (12/16 en total). Es una propuesta inicial que debe calibrarse en pruebas piloto. El revisor debe dejar comentarios y permitir una nueva entrega.</p><p><strong>Nota para el docente:</strong> exige al menos 3 puntos en cada criterio; si uno queda por debajo de 3, registra una calificación inferior al aprobado y solicita revisión aunque la suma sea 12/16 o superior.</p>
<p><strong>Retroalimentación:</strong> el docente registrará la nota y comentarios concretos; podrá reabrir la entrega para corrección.</p>',
            'gradepass' => 75,
            'speakingname' => 'Speaking practice — Ask for and give directions',
            'speakinghtml' => '<h3>Role-play: ask for and give directions</h3><p>Lee el diálogo en voz alta. Después tapa el modelo e intenta explicar otra ruta, usando expresiones distintas.</p><p>Practica <em>left, right, straight, opposite, between</em> y preguntas educadas como <em>Excuse me, how do I get to…?</em> Esta práctica no es una prueba oral validada ni acredita Speaking. No se recogen grabaciones de voz en el campus.</p>',
        ],
        6 => [
            'idnumber' => 'UDO-ENG-A1-WR-U06',
            'name' => 'Writing task — My profile and an invitation',
            'intro' => '<h3>My free-time profile and invitation</h3>
<p><strong>Entrega dos partes:</strong></p>
<ol><li><strong>My profile:</strong> escribe entre <strong>60–90 palabras</strong> sobre ti. Incluye tu nombre, tres cosas que sabes hacer, una que todavía no sabes hacer, dos pasatiempos, una actividad que no te gusta y una razón. Utiliza <em>can/can’t, like/love/enjoy + -ing</em> y <em>because</em>.</li><li><strong>Invitation:</strong> escribe un mensaje de <strong>50–70 palabras</strong> para invitar a una persona a realizar una actividad. Incluye saludo, actividad, día, hora, lugar, invitación, una expresión amable y despedida. Añade una respuesta aceptando o rechazando con cortesía.</li></ol>
<h4>Revisión antes de entregar</h4><ul><li>Después de <em>can/can’t</em>, utiliza el verbo base: <em>can swim</em>, no “can to swim”.</li><li>Después de <em>like/love/enjoy</em>, aplica el patrón estudiado: <em>like playing</em>, <em>enjoy reading</em>.</li><li>Incluye un motivo con <em>because</em> y datos concretos de día, hora y lugar en la invitación.</li></ul>
<h4>Rúbrica de escritura — 16 puntos</h4>
<table><thead><tr><th>Criterio</th><th>4 — Logrado con solidez</th><th>3 — Logrado</th><th>2 — En desarrollo</th><th>1 — Requiere apoyo</th></tr></thead><tbody>
<tr><th>Contenido</th><td>Describe habilidades y gustos e incluye una invitación completa.</td><td>Incluye casi todos los elementos solicitados.</td><td>Faltan varios datos o ideas.</td><td>La respuesta no comunica el mensaje solicitado.</td></tr>
<tr><th>Vocabulario</th><td>Utiliza variedad de habilidades y pasatiempos de forma natural.</td><td>Vocabulario suficiente con pocos errores.</td><td>Vocabulario repetitivo o algunos usos incorrectos.</td><td>Vocabulario insuficiente para comunicar.</td></tr>
<tr><th>Gramática</th><td>Usa <em>can/can’t</em>, <em>like + -ing</em> y estructuras de invitación con buen control.</td><td>Errores menores que no dificultan el sentido.</td><td>Errores frecuentes dificultan algunas frases.</td><td>Los errores impiden comprender gran parte del texto.</td></tr>
<tr><th>Organización y cortesía</th><td>Mensaje ordenado, completo y adecuado al destinatario.</td><td>Mensaje comprensible y generalmente amable.</td><td>Orden irregular o tono poco claro.</td><td>No se reconoce la estructura del mensaje.</td></tr>
</tbody></table>
<p><strong>Criterio de referencia del piloto:</strong> mínimo 3 en cada criterio (12/16 en total). Es un criterio inicial sujeto a calibración con estudiantes. Se permiten comentarios concretos y una nueva entrega.</p><p><strong>Nota para el docente:</strong> exige al menos 3 puntos en cada criterio; si uno queda por debajo de 3, registra una calificación inferior al aprobado y solicita revisión aunque la suma sea 12/16 o superior.</p>
<p><strong>Retroalimentación:</strong> el docente calificará ambas partes en conjunto, registrará la nota y señalará qué corregir.</p>',
            'gradepass' => 75,
            'speakingname' => 'Speaking practice — My abilities and free time',
            'speakinghtml' => '<h3>Talk about your abilities and free time (45–60 segundos)</h3><p>Lee tu perfil en voz alta y después intenta repetirlo sin mirar. Responde: <em>What can you do? What do you like doing? What would you like to do this weekend?</em></p><p>Practica invitar, aceptar y rechazar con cortesía. Esta actividad es autoestudio, no calificada. No se recogen grabaciones de voz en el campus mientras no exista un procedimiento institucional de consentimiento, custodia y evaluación oral.</p>',
        ],
    ];
}

function udo_english_a1_build_open_tasks(stdClass $course): array {
    global $CFG, $DB, $USER;

    require_once($CFG->dirroot . '/course/modlib.php');
    require_once($CFG->libdir . '/gradelib.php');

    $assignmentmodule = $DB->get_record('modules', ['name' => 'assign'], 'id', MUST_EXIST);
    $pagemodule = $DB->get_record('modules', ['name' => 'page'], 'id', MUST_EXIST);
    $data = udo_english_a1_open_task_data();
    $writingcmids = [];
    $speakingcmids = [];
    $createdassignments = 0;
    $createdpages = 0;
    $errors = 0;

    $previoususer = $USER;
    $USER = get_admin();

    try {
        foreach ($data as $unit => $item) {
            // Required writing assignment. Existing attempts and grades are never replaced.
            $cm = $DB->get_record('course_modules', [
                'course' => $course->id,
                'idnumber' => $item['idnumber'],
            ], '*', IGNORE_MISSING);

            if (!$cm) {
                $moduleinfo = (object)[
                    'modulename' => 'assign',
                    'module' => (int)$assignmentmodule->id,
                    'course' => (int)$course->id,
                    'section' => (int)$unit,
                    'name' => $item['name'],
                    'intro' => $item['intro'],
                    'introformat' => FORMAT_HTML,
                    'alwaysshowdescription' => 1,
                    'submissiondrafts' => 0,
                    'sendnotifications' => 0,
                    'sendlatenotifications' => 0,
                    'duedate' => 0,
                    'allowsubmissionsfromdate' => 0,
                    'cutoffdate' => 0,
                    'gradingduedate' => 0,
                    'teamsubmission' => 0,
                    'requireallteammemberssubmit' => 0,
                    'teamsubmissiongroupingid' => 0,
                    'blindmarking' => 0,
                    'hidegrader' => 0,
                    'markingworkflow' => 0,
                    'markingallocation' => 0,
                    'attemptreopenmethod' => 'manual',
                    'maxattempts' => -1,
                    'preventsubmissionnotingroup' => 0,
                    'grade' => 100,
                    'gradepass' => (int)$item['gradepass'],
                    'assignsubmission_onlinetext_enabled' => 1,
                    'assignsubmission_file_enabled' => 0,
                    'assignsubmission_file_maxfiles' => 0,
                    'assignsubmission_file_maxsizebytes' => 20971520,
                    'assignfeedback_comments_enabled' => 1,
                    'assignfeedback_offline_enabled' => 0,
                    'completion' => COMPLETION_TRACKING_AUTOMATIC,
                    'completionview' => 0,
                    'completionusegrade' => 1,
                    'completiongradeitemnumber' => 0,
                    'completionpassgrade' => 1,
                    'completionexpected' => 0,
                    'cmidnumber' => $item['idnumber'],
                    'visible' => 1,
                    'visibleoncoursepage' => 1,
                    'groupmode' => 0,
                    'groupingid' => 0,
                    'showdescription' => 1,
                ];

                try {
                    $created = add_moduleinfo($moduleinfo, $course);
                    $cm = get_coursemodule_from_id('assign', $created->coursemodule, 0, false, MUST_EXIST);
                    $createdassignments++;
                } catch (Throwable $e) {
                    $errors++;
                    mtrace('udo: unable to create A1 writing task ' . $item['idnumber'] . ': ' . $e->getMessage());
                    continue;
                }
            }

            $writingcmids[$unit] = (int)$cm->id;

            // Make the human grade a required pass condition for automatic completion.
            $assignrecord = $DB->get_record('assign', ['id' => $cm->instance], '*', IGNORE_MISSING);
            if ($assignrecord) {
                $gradeitem = grade_item::fetch([
                    'itemtype' => 'mod',
                    'itemmodule' => 'assign',
                    'iteminstance' => $assignrecord->id,
                    'itemnumber' => 0,
                ]);
                if ($gradeitem) {
                    $gradeitem->gradepass = (int)$item['gradepass'];
                    $gradeitem->update('UDO A1 pilot writing threshold');
                }
                $DB->set_field('course_modules', 'completion', COMPLETION_TRACKING_AUTOMATIC, ['id' => $cm->id]);
                $DB->set_field('course_modules', 'completiongradeitemnumber', 0, ['id' => $cm->id]);
                $DB->set_field('course_modules', 'completionpassgrade', 1, ['id' => $cm->id]);
            }

            // Separate, ungraded speaking self-practice page. No voice file is collected.
            $speakingidnumber = 'UDO-ENG-A1-SP-U' . sprintf('%02d', $unit);
            $speakingcm = $DB->get_record('course_modules', [
                'course' => $course->id,
                'idnumber' => $speakingidnumber,
            ], '*', IGNORE_MISSING);

            if (!$speakingcm) {
                $pageintro = 'Práctica oral autónoma de la unidad ' . $unit . '. No se califica.';
                $pageinfo = (object)[
                    'modulename' => 'page',
                    'module' => (int)$pagemodule->id,
                    'course' => (int)$course->id,
                    'section' => (int)$unit,
                    'name' => $item['speakingname'],
                    'intro' => $pageintro,
                    'introformat' => FORMAT_HTML,
                    'content' => $item['speakinghtml'],
                    'contentformat' => FORMAT_HTML,
                    'display' => RESOURCELIB_DISPLAY_AUTO,
                    'printintro' => 0,
                    'printlastmodified' => 0,
                    'revision' => 1,
                    'legacyfiles' => 0,
                    'visible' => 1,
                    'visibleoncoursepage' => 1,
                    'completion' => COMPLETION_VIEWED,
                    'completionview' => 1,
                    'completionexpected' => 0,
                    'cmidnumber' => $speakingidnumber,
                    'groupmode' => 0,
                    'groupingid' => 0,
                    'showdescription' => 0,
                ];

                try {
                    $createdpage = add_moduleinfo($pageinfo, $course);
                    $speakingcm = get_coursemodule_from_id('page', $createdpage->coursemodule, 0, false, MUST_EXIST);
                    $createdpages++;
                } catch (Throwable $e) {
                    $errors++;
                    mtrace('udo: unable to create A1 speaking practice page ' . $speakingidnumber . ': ' . $e->getMessage());
                }
            }

            if ($speakingcm) {
                $speakingcmids[$unit] = (int)$speakingcm->id;
            }

            mtrace('udo: A1 unit ' . $unit . ' open tasks ensured; writingcmid=' . $writingcmids[$unit]
                . '; gradepass=' . $item['gradepass'] . '/100; speaking page=' . (isset($speakingcmids[$unit]) ? 'yes' : 'no') . '.');
        }
    } finally {
        $USER = $previoususer;
    }

    if ($createdassignments > 0 || $createdpages > 0) {
        rebuild_course_cache($course->id, true);
    }

    return [
        'writing' => $writingcmids,
        'speaking' => $speakingcmids,
        'assignmentscreated' => $createdassignments,
        'speakingpagescreated' => $createdpages,
        'errors' => $errors,
    ];
}
