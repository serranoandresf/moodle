<?php
// Add the A1 level-achievement instrument from the source curriculum.
// This is a formative pilot: objective results are recorded, Writing is
// graded in Moodle, and Speaking is observed live by a teacher. No voice
// recordings are collected and this builder does not issue certificates.

function udo_english_a1_final_skill_questions(): array {
    return [
        ["At what time do Jon and Carla plan to meet?", ["9:30", "10:00", "10:30", "11:30"], 2, "Half past ten means 10:30."],
        ["Where is Café Sol?", ["Opposite the library", "Next to the library", "Between the bank and the park", "Inside the station"], 1, "Jon says that Café Sol is next to the library."],
        ["How much is a coffee?", ["$2", "$3", "$5", "$7.50"], 1, "Jon says that a coffee is three dollars."],
        ["Can Carla bring her sister?", ["Yes, she can.", "No, she can't.", "The speakers do not say.", "Only if she pays."], 0, "Jon answers: Yes, of course."],
        ["Who makes the phone call?", ["Carla", "Jon", "Carla's sister", "A teacher"], 1, "Jon introduces himself: It's Jon."],
        ["Where is Tom from?", ["Leeds", "London", "Oxford", "Manchester"], 0, "The message says: I'm from Leeds."],
        ["Why does Tom write to Ana?", ["To invite her to lunch on Sunday", "To ask for directions", "To say he is ill", "To cancel a class"], 0, "Tom ends by inviting Ana to have lunch on Sunday."],
        ["Which statement is true about Tom?", ["He can swim.", "He cannot swim.", "He does not study.", "He lives in London."], 1, "Tom says: I can't swim, but I can cook."],
        ["What do we know about Tom's sisters?", ["He has two sisters.", "He has one sister.", "He has no sisters.", "The message does not say."], 3, "The message gives no information about Tom's sisters."],
        ["What time does Tom get up?", ["6:00", "7:00", "8:00", "9:00"], 1, "Tom says: I get up at seven."],
        ["Complete: There ___ two banks near here.", ["are", "is", "am", "be"], 0, "Use are with a plural noun: There are two banks."],
        ["Choose the correct request.", ["Can I have a coffee, please?", "Can I has a coffee, please?", "Can I to have a coffee, please?", "Can I having a coffee, please?"], 0, "After can, use the base form have."],
        ["Complete: She ___ at six.", ["gets up", "get up", "getting up", "get ups"], 0, "With she, use gets up in the present simple."],
        ["Choose the correct direction.", ["Turn left at the corner.", "Turn at left the corner.", "Left turn at the corner.", "Turn the corner at left."], 0, "Use the imperative: turn + direction + place."],
        ["Choose the correct sentence.", ["I don't can swim.", "I can't swim.", "I can to swim.", "I not can swim."], 1, "The negative form of can is cannot or can't."],
    ];
}

function udo_english_a1_attach_final_quiz_audio(int $cmid, string $intro): void {
    global $CFG, $DB;

    require_once($CFG->dirroot . '/lib/filelib.php');
    $cm = get_coursemodule_from_id('quiz', $cmid, 0, false, MUST_EXIST);
    $quiz = $DB->get_record('quiz', ['id' => $cm->instance], '*', MUST_EXIST);
    $context = context_module::instance($cmid);
    $filename = 'udo_a1_achievement_phone_call.mp3';
    $source = '/usr/local/share/udo-audio/' . $filename;

    if (!is_readable($source) || filesize($source) < 1000) {
        throw new moodle_exception('A1 achievement listening audio is missing or invalid: ' . $source);
    }

    $fs = get_file_storage();
    $stored = $fs->get_file($context->id, 'mod_quiz', 'intro', 0, '/', $filename);
    if (!$stored) {
        $fs->create_file_from_pathname([
            'contextid' => $context->id,
            'component' => 'mod_quiz',
            'filearea' => 'intro',
            'itemid' => 0,
            'filepath' => '/',
            'filename' => $filename,
        ], $source);
    }

    if ((string)$quiz->intro !== $intro || (int)$quiz->introformat !== FORMAT_HTML) {
        $quiz->intro = $intro;
        $quiz->introformat = FORMAT_HTML;
        $quiz->timemodified = time();
        $DB->update_record('quiz', $quiz);
    }
}

function udo_english_a1_set_assignment_plugin(
    int $assignmentid,
    string $plugin,
    bool $enabled
): void {
    global $DB;

    $params = [
        'assignment' => $assignmentid,
        'subtype' => 'assignsubmission',
        'plugin' => $plugin,
        'name' => 'enabled',
    ];
    $record = $DB->get_record('assign_plugin_config', $params, '*', IGNORE_MISSING);
    if ($record) {
        if ((string)$record->value !== ($enabled ? '1' : '0')) {
            $record->value = $enabled ? '1' : '0';
            $DB->update_record('assign_plugin_config', $record);
        }
    } else {
        $record = (object)$params;
        $record->value = $enabled ? '1' : '0';
        $DB->insert_record('assign_plugin_config', $record);
    }
}

function udo_english_a1_ensure_final_skill_assignment(
    stdClass $course,
    int $section,
    string $type,
    string $idnumber,
    string $name,
    string $intro
): array {
    global $CFG, $DB, $USER;

    require_once($CFG->dirroot . '/course/modlib.php');
    require_once($CFG->dirroot . '/mod/assign/lib.php');

    $module = $DB->get_record('modules', ['name' => 'assign'], 'id', MUST_EXIST);
    $cm = $DB->get_record('course_modules', [
        'course' => $course->id,
        'idnumber' => $idnumber,
    ], '*', IGNORE_MISSING);
    $onlinetext = ($type === 'writing');
    $created = false;

    if (!$cm) {
        $moduleinfo = (object)[
            'modulename' => 'assign',
            'module' => (int)$module->id,
            'course' => (int)$course->id,
            'section' => $section,
            'name' => $name,
            'intro' => $intro,
            'introformat' => FORMAT_HTML,
            'alwaysshowdescription' => 1,
            'submissiondrafts' => 0,
            'requiresubmissionstatement' => 0,
            'nosubmissions' => $onlinetext ? 0 : 1,
            'sendnotifications' => 0,
            'sendlatenotifications' => 0,
            'sendstudentnotifications' => 0,
            'allowsubmissionsfromdate' => 0,
            'duedate' => 0,
            'cutoffdate' => 0,
            'gradingduedate' => 0,
            'teamsubmission' => 0,
            'requireallteammemberssubmit' => 0,
            'preventsubmissionnotingroup' => 0,
            'blindmarking' => 0,
            'markingworkflow' => 0,
            'markingallocation' => 0,
            'attemptreopenmethod' => 'manual',
            'maxattempts' => -1,
            'grade' => 16,
            'assignsubmission_onlinetext_enabled' => $onlinetext ? 1 : 0,
            'assignsubmission_onlinetext_wordlimit' => 0,
            'assignsubmission_file_enabled' => 0,
            'assignsubmission_file_maxfiles' => 0,
            'assignsubmission_file_maxsizebytes' => 0,
            'assignsubmission_file_filetypes' => '',
            'assignfeedback_comments_enabled' => 1,
            'assignfeedback_file_enabled' => 0,
            'assignfeedback_editpdf_enabled' => 0,
            'visible' => 1,
            'visibleoncoursepage' => 1,
            'cmidnumber' => $idnumber,
            'groupmode' => 0,
            'groupingid' => 0,
            'showdescription' => 1,
            'completion' => COMPLETION_TRACKING_AUTOMATIC,
            'completionview' => 0,
            'completionusegrade' => 1,
            'completiongradeitemnumber' => 0,
            'completionpassgrade' => 0,
            'completionsubmit' => $onlinetext ? 1 : 0,
            'completionexpected' => 0,
            'completionunlocked' => 1,
        ];

        $previoususer = $USER;
        $USER = get_admin();
        try {
            $createdmodule = add_moduleinfo($moduleinfo, $course);
        } finally {
            $USER = $previoususer;
        }
        $cm = get_coursemodule_from_id('assign', $createdmodule->coursemodule, 0, false, MUST_EXIST);
        $created = true;
    }

    $assignment = $DB->get_record('assign', ['id' => $cm->instance], '*', MUST_EXIST);
    $changes = false;
    if ((string)$assignment->name !== $name) {
        $assignment->name = $name;
        $changes = true;
    }
    if ((string)$assignment->intro !== $intro || (int)$assignment->introformat !== FORMAT_HTML) {
        $assignment->intro = $intro;
        $assignment->introformat = FORMAT_HTML;
        $changes = true;
    }
    if ((int)$assignment->nosubmissions !== ($onlinetext ? 0 : 1)) {
        $assignment->nosubmissions = $onlinetext ? 0 : 1;
        $changes = true;
    }
    if ((float)$assignment->grade !== 16.0) {
        $assignment->grade = 16;
        $changes = true;
    }
    if ($changes) {
        $assignment->timemodified = time();
        $DB->update_record('assign', $assignment);
    }

    udo_english_a1_set_assignment_plugin((int)$assignment->id, 'onlinetext', $onlinetext);
    udo_english_a1_set_assignment_plugin((int)$assignment->id, 'file', false);

    $DB->set_field('course_modules', 'visible', 1, ['id' => $cm->id]);
    $DB->set_field('course_modules', 'visibleoncoursepage', 1, ['id' => $cm->id]);
    $DB->set_field('course_modules', 'completion', COMPLETION_TRACKING_AUTOMATIC, ['id' => $cm->id]);
    $DB->set_field('course_modules', 'completionusegrade', 1, ['id' => $cm->id]);
    $DB->set_field('course_modules', 'completiongradeitemnumber', 0, ['id' => $cm->id]);
    $DB->set_field('course_modules', 'completionpassgrade', 0, ['id' => $cm->id]);

    try {
        udo_english_a1_ensure_rubric((int)$cm->id, $type, 0);
    } catch (Throwable $e) {
        mtrace('udo: A1 final ' . $type . ' rubric configuration failed: ' . $e->getMessage());
        throw $e;
    }

    rebuild_course_cache($course->id, true);
    return ['cmid' => (int)$cm->id, 'assignmentid' => (int)$assignment->id, 'created' => $created];
}

function udo_english_a1_add_final_completion_criteria(stdClass $course, array $cmids): int {
    global $CFG, $DB;

    require_once($CFG->dirroot . '/completion/criteria/completion_criteria_activity.php');
    require_once($CFG->dirroot . '/completion/completion_aggregation.php');

    $created = 0;
    foreach (array_values(array_unique(array_map('intval', $cmids))) as $cmid) {
        $cm = $DB->get_record('course_modules', [
            'id' => $cmid,
            'course' => $course->id,
        ], 'id, module, completion', IGNORE_MISSING);
        if (!$cm) {
            throw new coding_exception('Missing A1 final assessment activity: ' . $cmid);
        }
        if ((int)$cm->completion !== COMPLETION_TRACKING_AUTOMATIC) {
            throw new coding_exception('A1 final assessment activity does not track automatic completion: ' . $cmid);
        }

        $criterion = completion_criteria_activity::fetch([
            'course' => $course->id,
            'moduleinstance' => $cmid,
        ]);
        if (!$criterion) {
            $modulename = $DB->get_field('modules', 'name', ['id' => $cm->module], MUST_EXIST);
            $criterion = new completion_criteria_activity();
            $criterion->course = $course->id;
            $criterion->module = $modulename;
            $criterion->moduleinstance = $cmid;
            $criterion->insert();
            $created++;
        }
    }

    // Keep the course aggregation at ALL: all seven existing quizzes plus the
    // objective achievement attempt and both teacher-graded capstone tasks count.
    $overall = new completion_aggregation(['course' => $course->id, 'criteriatype' => null]);
    $overall->setMethod(COMPLETION_AGGREGATION_ALL);
    $overall->save();
    $activity = new completion_aggregation([
        'course' => $course->id,
        'criteriatype' => COMPLETION_CRITERIA_TYPE_ACTIVITY,
    ]);
    $activity->setMethod(COMPLETION_AGGREGATION_ALL);
    $activity->save();

    rebuild_course_cache($course->id, true);
    return $created;
}

function udo_english_a1_build_final_skill_assessment(stdClass $course): array {
    global $CFG, $DB;

    require_once($CFG->dirroot . '/course/lib.php');
    require_once($CFG->dirroot . '/course/modlib.php');
    require_once($CFG->dirroot . '/mod/quiz/lib.php');
    require_once($CFG->dirroot . '/mod/quiz/locallib.php');

    $course = get_course($course->id);
    $section = 7;
    course_create_sections_if_missing($course->id, $section);
    $sectionrecord = $DB->get_record('course_sections', [
        'course' => $course->id,
        'section' => $section,
    ], '*', MUST_EXIST);
    $sectionname = 'Prueba de logro A1 — cuatro destrezas';
    if ((string)$sectionrecord->name !== $sectionname) {
        $sectionrecord->name = $sectionname;
        $DB->update_record('course_sections', $sectionrecord);
    }

    $unitcmids = [];
    for ($unit = 1; $unit <= 6; $unit++) {
        $idnumber = 'UDO-ENG-A1-Q-U' . sprintf('%02d', $unit);
        $cm = $DB->get_record('course_modules', [
            'course' => $course->id,
            'idnumber' => $idnumber,
        ], 'id', MUST_EXIST);
        $unitcmids[] = (int)$cm->id;
    }
    $practicefinalcm = $DB->get_record('course_modules', [
        'course' => $course->id,
        'idnumber' => 'UDO-ENG-A1-Q-FINAL',
    ], 'id', MUST_EXIST);
    $practicefinalcmid = (int)$practicefinalcm->id;

    $intro = '<section class="udo-a1-achievement">'
        . '<h2>Prueba de logro A1 — Listening, Reading y Language</h2>'
        . '<p><strong>Tiempo de referencia de esta parte:</strong> 20 minutos (Listening: 8 min; Reading y gramática: 12 min). Responde las 15 preguntas.</p>'
        . '<h3>Part 1 — Listening</h3>'
        . '<p>Escucha la llamada entre Jon y Carla. En una aplicación supervisada del formato de práctica, intenta escuchar una sola vez. En el autoestudio puedes volver a reproducir el audio; Moodle no bloquea las repeticiones.</p>'
        . '<audio controls preload="none" style="width:100%;max-width:640px">'
        . '<source src="@@PLUGINFILE@@/udo_a1_achievement_phone_call.mp3" type="audio/mpeg">'
        . 'Tu navegador no admite audio HTML5. <a href="@@PLUGINFILE@@/udo_a1_achievement_phone_call.mp3">Abrir audio</a>.'
        . '</audio>'
        . '<p><small>Este audio usa voz sintética para práctica formativa. No es una grabación de examen externo ni una muestra validada de distintos acentos.</small></p>'
        . '<h3>Part 2 — Reading</h3>'
        . '<blockquote><p>Hi Ana! I\'m Tom. I\'m 20 and I\'m from Leeds. I get up at seven and I study at university. At the weekend I play football and I like music. I can\'t swim, but I can cook. Do you want to have lunch on Sunday?</p></blockquote>'
        . '<h3>Part 3 — Language use</h3>'
        . '<p>Las preguntas finales evalúan estructuras básicas de las seis unidades. La calificación automática ofrece una referencia de aprendizaje; no decide por sí sola la obtención de un nivel ni de un certificado.</p>'
        . '</section>';

    $questions = udo_english_a1_final_skill_questions();
    $quizinfo = udo_english_a1_build_one_quiz(
        $course,
        $section,
        'UDO-ENG-A1-Q-ACHIEVEMENT',
        'Prueba de logro A1 — Listening, Reading y Language',
        $intro,
        $questions,
        null
    );
    if ((int)$quizinfo['questions'] !== count($questions)) {
        throw new coding_exception('A1 achievement quiz question count mismatch: expected '
            . count($questions) . ', got ' . $quizinfo['questions']);
    }

    udo_english_a1_attach_final_quiz_audio((int)$quizinfo['cmid'], $intro);
    $quiz = $DB->get_record('quiz', ['id' => $quizinfo['quizid']], '*', MUST_EXIST);
    $quiz->questionsperpage = 0;
    $quiz->timelimit = 20 * 60;
    $quiz->attempts = 0;
    $quiz->timemodified = time();
    $DB->update_record('quiz', $quiz);

    // This objective component is completed by making an attempt, not by an
    // unapproved skill-level pass threshold. The score remains visible in Moodle.
    $DB->set_field('course_modules', 'completion', COMPLETION_TRACKING_AUTOMATIC, ['id' => $quizinfo['cmid']]);
    $DB->set_field('course_modules', 'completionusegrade', 0, ['id' => $quizinfo['cmid']]);
    $DB->set_field('course_modules', 'completionpassgrade', 0, ['id' => $quizinfo['cmid']]);
    $DB->set_field('course_modules', 'completionminattempts', 1, ['id' => $quizinfo['cmid']]);
    $DB->set_field('course_modules', 'completionminattemptsenabled', 1, ['id' => $quizinfo['cmid']]);

    // The achievement instrument opens only after all six unit tests and the
    // separate 20-question revision quiz have been completed.
    $coreprerequisites = array_merge($unitcmids, [$practicefinalcmid]);
    udo_english_a1_apply_completion_restriction((int)$quizinfo['cmid'], $coreprerequisites);

    $writingintro = '<h2>Writing — A1 achievement task</h2>'
        . '<p><strong>Tiempo de referencia:</strong> 10 minutos. Escribe un mensaje de 3–5 frases para invitar a una amistad a ir a una cafetería el sábado.</p>'
        . '<p>Incluye: un saludo, la invitación, el día y la hora, una pregunta para saber si la otra persona puede ir y una despedida. Escribe al menos 30 palabras.</p>'
        . '<p><strong>Language support:</strong> Do you want to…? · Can you come? · Let\'s meet at… · See you!</p>'
        . '<p>Entrega tu texto en el editor en línea. El docente lo calificará con la rúbrica de cuatro criterios y dejará comentarios. Puedes usar nombres y detalles ficticios; no incluyas teléfonos, direcciones, documentos de identidad ni datos privados.</p>'
        . '<p><em>La rúbrica es de uso piloto y no constituye por sí sola una decisión oficial sobre el nivel MCER.</em></p>';
    $writing = udo_english_a1_ensure_final_skill_assignment(
        $course,
        $section,
        'writing',
        'UDO-ENG-A1-FINAL-WRITING',
        'Writing — Prueba de logro A1',
        $writingintro
    );
    udo_english_a1_apply_completion_restriction(
        $writing['cmid'],
        array_merge($coreprerequisites, [(int)$quizinfo['cmid']])
    );

    $speakingintro = '<h2>Speaking — A1 live oral assessment</h2>'
        . '<p><strong>Tiempo de referencia:</strong> 5 minutos (aprox. 60 segundos de producción oral más preguntas breves del docente).</p>'
        . '<p>En una sesión en directo con un docente, preséntate e indica tu edad (opcional), país o ciudad (puedes usar datos ficticios), y si estudias o trabajas. Después, describe tu rutina diaria con dos frases en presente simple. El docente podrá hacer dos preguntas sencillas de seguimiento.</p>'
        . '<p><strong>Importante:</strong> esta actividad requiere observación oral por parte de un docente. Acuerda la sesión mediante la mensajería de Moodle o el canal institucional que indique el curso. El docente registrará la rúbrica y la retroalimentación directamente aquí.</p>'
        . '<p>No se solicitan ni se aceptan archivos de voz en esta actividad. No compartas datos personales sensibles. La rúbrica es de uso piloto y no equivale a una certificación oficial.</p>';
    $speaking = udo_english_a1_ensure_final_skill_assignment(
        $course,
        $section,
        'speaking',
        'UDO-ENG-A1-FINAL-SPEAKING',
        'Speaking — Prueba oral A1 (observación docente)',
        $speakingintro
    );
    udo_english_a1_apply_completion_restriction(
        $speaking['cmid'],
        array_merge($coreprerequisites, [(int)$quizinfo['cmid'], (int)$writing['cmid']])
    );

    $criteriaadded = udo_english_a1_add_final_completion_criteria($course, [
        (int)$quizinfo['cmid'],
        (int)$writing['cmid'],
        (int)$speaking['cmid'],
    ]);

    rebuild_course_cache($course->id, true);
    return [
        'quizcmid' => (int)$quizinfo['cmid'],
        'questions' => (int)$quizinfo['questions'],
        'writingcmid' => (int)$writing['cmid'],
        'speakingcmid' => (int)$speaking['cmid'],
        'criteriaadded' => $criteriaadded,
        'writingcreated' => $writing['created'],
        'speakingcreated' => $speaking['created'],
    ];
}
