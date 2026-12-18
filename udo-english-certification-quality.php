<?php
// UMI A1-C2 assessment-quality hardening.
// This configures curriculum-source progression gates in Moodle. It does not
// confer legal programme registration, external CEFR validation or institutional approval.

defined('MOODLE_INTERNAL') || defined('CLI_SCRIPT') || die();

function umi_english_quality_append_intro(string $table, int $instanceid, string $marker, string $html): void {
    global $DB;
    $record = $DB->get_record($table, ['id' => $instanceid], '*', MUST_EXIST);
    $intro = (string)($record->intro ?? '');
    $markerposition = strpos($intro, $marker);
    if ($markerposition === false) {
        $updatedintro = rtrim($intro) . "\n\n" . $marker . $html;
    } else {
        // Replace the marked block on subsequent runs, preserving any later
        // independent UDO marker blocks and the original activity introduction.
        $suffixposition = strpos($intro, "\n\n<!-- UMI_", $markerposition + strlen($marker));
        if ($suffixposition === false) {
            $suffixposition = strlen($intro);
        } else {
            $suffixposition += 2;
        }
        $prefix = substr($intro, 0, $markerposition);
        $suffix = substr($intro, $suffixposition);
        $updatedintro = $prefix . $marker . $html;
        if ($suffix !== '') {
            $updatedintro .= "\n\n" . $suffix;
        }
    }

    if ($updatedintro !== $intro) {
        $record->intro = $updatedintro;
        if (property_exists($record, 'introformat')) {
            $record->introformat = FORMAT_HTML;
        }
        if (property_exists($record, 'timemodified')) {
            $record->timemodified = time();
        }
        $DB->update_record($table, $record);
    }
}

/** Require a teacher-awarded passing grade; submission/viewing alone is not a pass. */
function umi_english_quality_set_grade_completion(
    stdClass $course,
    stdClass $cm,
    string $module,
    int $instanceid,
    float $maximum,
    float $passmark,
    string $label
): void {
    global $CFG, $DB;
    require_once($CFG->libdir . '/gradelib.php');

    $gradeitem = \grade_item::fetch([
        'itemtype' => 'mod',
        'itemmodule' => $module,
        'iteminstance' => $instanceid,
        'itemnumber' => 0,
    ]);
    if (!$gradeitem) {
        throw new coding_exception('Missing grade item for ' . $label . ' (CMID ' . $cm->id . ').');
    }
    $gradeitem->grademax = $maximum;
    $gradeitem->gradepass = $passmark;
    $gradeitem->update('UMI curriculum-source threshold; formal institutional adoption remains pending.');

    $DB->set_field('course_modules', 'completion', COMPLETION_TRACKING_AUTOMATIC, ['id' => $cm->id]);
    $DB->set_field('course_modules', 'completiongradeitemnumber', 0, ['id' => $cm->id]);
    $DB->set_field('course_modules', 'completionpassgrade', 1, ['id' => $cm->id]);

    $gradecheck = \grade_item::fetch([
        'itemtype' => 'mod',
        'itemmodule' => $module,
        'iteminstance' => $instanceid,
        'itemnumber' => 0,
    ]);
    $cmcheck = $DB->get_record('course_modules', ['id' => $cm->id], '*', MUST_EXIST);
    if (!$gradecheck
        || abs((float)$gradecheck->grademax - $maximum) > 0.001
        || abs((float)$gradecheck->gradepass - $passmark) > 0.001
        || (int)$cmcheck->completion !== COMPLETION_TRACKING_AUTOMATIC
        || (int)$cmcheck->completiongradeitemnumber !== 0
        || (int)$cmcheck->completionpassgrade !== 1) {
        throw new coding_exception('Grade-completion gate failed verification for ' . $label . '.');
    }
}

/** Ensure the Moodle course-completion report includes an activity criterion. */
function umi_english_quality_ensure_criterion(stdClass $course, stdClass $cm): void {
    global $CFG, $DB;
    require_once($CFG->dirroot . '/completion/criteria/completion_criteria_activity.php');

    $criterion = \completion_criteria_activity::fetch([
        'course' => $course->id,
        'moduleinstance' => (int)$cm->id,
    ]);
    if (!$criterion) {
        $modulename = $DB->get_field('modules', 'name', ['id' => $cm->module], MUST_EXIST);
        $criterion = new \completion_criteria_activity();
        $criterion->course = (int)$course->id;
        $criterion->module = (string)$modulename;
        $criterion->moduleinstance = (int)$cm->id;
        $criterion->insert();
    }
}

/** Harden formative unit quizzes while retaining unlimited practice attempts. */
function umi_english_quality_unit_quiz(stdClass $course, string $level, int $unit, array &$criteria): void {
    global $CFG, $DB;
    require_once($CFG->libdir . '/gradelib.php');

    $idnumber = 'UDO-ENG-' . $level . '-Q-U' . sprintf('%02d', $unit);
    $cm = $DB->get_record('course_modules', [
        'course' => $course->id, 'idnumber' => $idnumber,
    ], '*', MUST_EXIST);
    $quiz = $DB->get_record('quiz', ['id' => $cm->instance], '*', MUST_EXIST);

    umi_english_quality_set_grade_completion($course, $cm, 'quiz', (int)$quiz->id, 100.0, 70.0, $idnumber);
    if ((int)$quiz->attempts !== 0) {
        $quiz->attempts = 0;
        $DB->update_record('quiz', $quiz);
    }
    umi_english_quality_append_intro(
        'quiz', (int)$quiz->id, '<!-- UMI_UNIT_PASS_GATE_V1 -->',
        '<p><strong>Regla de progreso:</strong> se necesita al menos 70/100 en las preguntas cerradas. La tarea escrita correspondiente se aprueba por separado con calificación docente mínima de 11,2/16 (70%). La mera entrega no equivale a aprobación. Estos umbrales proceden del currículo fuente y requieren adopción formal antes de una oferta con reconocimiento académico.</p>'
    );
    umi_english_quality_ensure_criterion($course, $cm);
    $criteria[] = (int)$cm->id;
}

/** A unit Writing task completes only after teacher grading at 70% or above. */
function umi_english_quality_writing(stdClass $course, string $level, int $unit, array &$criteria): void {
    global $CFG, $DB;
    require_once($CFG->libdir . '/gradelib.php');
    require_once($CFG->dirroot . '/grade/grading/lib.php');
    require_once($CFG->dirroot . '/grade/grading/form/rubric/lib.php');

    $idnumber = 'UDO-ENG-' . $level . '-U' . sprintf('%02d', $unit) . '-WRITING';
    $cm = $DB->get_record('course_modules', [
        'course' => $course->id, 'idnumber' => $idnumber,
    ], '*', MUST_EXIST);
    $assignment = $DB->get_record('assign', ['id' => $cm->instance], '*', MUST_EXIST);

    $manager = get_grading_manager(context_module::instance((int)$cm->id), 'mod_assign', 'submissions');
    $controller = $manager->get_controller('rubric');
    if (!$controller || $manager->get_active_method() !== 'rubric' || !$controller->get_definition(true)) {
        throw new coding_exception('No active analytic rubric method/definition for ' . $idnumber . '.');
    }

    $assignment->grade = 16;
    $assignment->completionsubmit = 0;
    $assignment->nosubmissions = 0;
    $assignment->timemodified = time();
    $DB->update_record('assign', $assignment);
    umi_english_quality_set_assign_plugin_config((int)$assignment->id, 'assignsubmission', 'onlinetext', 'enabled', '1');
    umi_english_quality_set_assign_plugin_config((int)$assignment->id, 'assignsubmission', 'file', 'enabled', '0');

    umi_english_quality_set_grade_completion($course, $cm, 'assign', (int)$assignment->id, 16.0, 11.2, $idnumber);
    umi_english_quality_append_intro(
        'assign', (int)$assignment->id, '<!-- UMI_WRITING_PASS_GATE_V1 -->',
        '<h3>Condición de aprobación</h3><p>La tarea se considera aprobada únicamente cuando el estudiante envía su producción original en el campo de texto en línea y un docente completa todos los criterios de la rúbrica analítica activa. La calificación guardada debe coincidir con la nota que Moodle calcula desde esa rúbrica y alcanzar al menos <strong>11,2/16 (70%)</strong>. Enviar el texto, calificar manualmente sin la rúbrica o conservar una nota de un intento anterior no completa el requisito. La rúbrica y el umbral requieren ratificación formal de la autoridad académica; no son una validación externa del MCER.</p>'
    );
    umi_english_quality_ensure_criterion($course, $cm);
    $criteria[] = (int)$cm->id;
}

/** Configure the objective level-achievement exam as a controlled assessment. */
function umi_english_quality_capstone_quiz(stdClass $course, string $level, array &$criteria): void {
    global $CFG, $DB;
    require_once($CFG->libdir . '/gradelib.php');

    $idnumber = 'UDO-ENG-' . $level . '-Q-ACHIEVEMENT';
    $cm = $DB->get_record('course_modules', [
        'course' => $course->id, 'idnumber' => $idnumber,
    ], '*', MUST_EXIST);
    $quiz = $DB->get_record('quiz', ['id' => $cm->instance], '*', MUST_EXIST);

    umi_english_quality_set_grade_completion($course, $cm, 'quiz', (int)$quiz->id, 100.0, 75.0, $idnumber);

    // Single controlled attempt; no answer/key disclosure. Identity and supervision
    // must still be handled by the institution; Moodle settings do not provide proctoring.
    $quiz->attempts = 1;
    $quiz->grademethod = QUIZ_GRADEHIGHEST;
    $quiz->preferredbehaviour = 'deferredfeedback';
    $quiz->shuffleanswers = 1;
    $quiz->completionminattempts = 0;
    $quiz->completionattemptsexhausted = 0;
    // Moodle 5.2 stores review settings as bitmasks, not separate
    // attemptduring/attemptimmediately properties. Keep only the attempt
    // itself visible while it is in progress; reveal no result, marks,
    // correctness, answer key or feedback during/after submission.
    $quiz->reviewattempt = \mod_quiz\question\display_options::DURING;
    foreach ([
        'reviewcorrectness',
        'reviewmaxmarks',
        'reviewmarks',
        'reviewspecificfeedback',
        'reviewgeneralfeedback',
        'reviewrightanswer',
        'reviewoverallfeedback',
    ] as $reviewfield) {
        $quiz->{$reviewfield} = 0;
    }
    $quiz->timemodified = time();
    $DB->update_record('quiz', $quiz);

    umi_english_quality_append_intro(
        'quiz', (int)$quiz->id, '<!-- UMI_CAPSTONE_CONTROL_V1 -->',
        '<p><strong>Evaluación de logro:</strong> umbral provisional de 75/100 en el componente objetivo, además de aprobación independiente de Writing y Speaking con evaluación docente. La prueba debe administrarse bajo supervisión, con identidad comprobada y condiciones equivalentes. Moodle no verifica por sí solo la identidad ni la competencia MCER. La política de intentos, recuperación y apelación requiere aprobación institucional.</p><p>Los audios sintéticos de práctica no constituyen por sí solos materiales de examen auditivo estandarizados ni validados externamente.</p>'
    );
    umi_english_quality_ensure_criterion($course, $cm);
    $criteria[] = (int)$cm->id;
}

/**
 * Ensure an Assignment plugin instance option is explicitly stored.
 *
 * @param int $assignmentid
 * @param string $subtype
 * @param string $plugin
 * @param string $name
 * @param string $value
 */
function umi_english_quality_set_assign_plugin_config(
    int $assignmentid,
    string $subtype,
    string $plugin,
    string $name,
    string $value
): void {
    global $DB;

    $conditions = [
        'assignment' => $assignmentid,
        'subtype' => $subtype,
        'plugin' => $plugin,
        'name' => $name,
    ];
    $record = $DB->get_record('assign_plugin_config', $conditions, '*', IGNORE_MISSING);
    if ($record) {
        if ((string)$record->value !== $value) {
            $record->value = $value;
            $DB->update_record('assign_plugin_config', $record);
        }
        return;
    }

    $record = (object)$conditions;
    $record->value = $value;
    $DB->insert_record('assign_plugin_config', $record);
}

/** Require a teacher-awarded pass in final Writing or live observed Speaking. */
function umi_english_quality_final_skill(stdClass $course, string $level, string $type, array &$criteria): void {
    global $CFG, $DB;
    require_once($CFG->libdir . '/gradelib.php');
    require_once($CFG->dirroot . '/grade/grading/lib.php');
    require_once($CFG->dirroot . '/grade/grading/form/rubric/lib.php');

    $idnumber = 'UDO-ENG-' . $level . '-FINAL-' . strtoupper($type);
    $cm = $DB->get_record('course_modules', [
        'course' => $course->id, 'idnumber' => $idnumber,
    ], '*', MUST_EXIST);
    $assignment = $DB->get_record('assign', ['id' => $cm->instance], '*', MUST_EXIST);

    $manager = get_grading_manager(context_module::instance((int)$cm->id), 'mod_assign', 'submissions');
    $controller = $manager->get_controller('rubric');
    if (!$controller || $manager->get_active_method() !== 'rubric' || !$controller->get_definition(true)) {
        throw new coding_exception('No active analytic rubric method/definition for final ' . $type . ' in ' . $level . '.');
    }

    $assignment->grade = 16;
    $assignment->timemodified = time();
    if ($type === 'writing') {
        $assignment->nosubmissions = 0;
        $assignment->completionsubmit = 0;
        umi_english_quality_set_assign_plugin_config((int)$assignment->id, 'assignsubmission', 'onlinetext', 'enabled', '1');
        umi_english_quality_set_assign_plugin_config((int)$assignment->id, 'assignsubmission', 'file', 'enabled', '0');
    } else {
        $assignment->nosubmissions = 1;
        $assignment->completionsubmit = 0;
        umi_english_quality_set_assign_plugin_config((int)$assignment->id, 'assignsubmission', 'onlinetext', 'enabled', '0');
        umi_english_quality_set_assign_plugin_config((int)$assignment->id, 'assignsubmission', 'file', 'enabled', '0');
        umi_english_quality_set_assign_plugin_config((int)$assignment->id, 'assignfeedback', 'comments', 'enabled', '1');
    }
    $DB->update_record('assign', $assignment);

    umi_english_quality_set_grade_completion($course, $cm, 'assign', (int)$assignment->id, 16.0, 11.2, $idnumber);
    $extra = $type === 'speaking'
        ? '<p><strong>Evidencia oral en vivo:</strong> el docente debe realizar una interacción oral y observar al estudiante hablar y responder. En el campo Comentarios de retroalimentación de Moodle debe escribir, en líneas separadas y con estos rótulos: <strong>Fecha:</strong> AAAA-MM-DD (fecha pasada y válida); <strong>Duración:</strong> número de minutos entre 1 y 180; <strong>Evaluador:</strong> nombre completo, nombre de usuario o ID Moodle exacto de la persona que guarda la calificación; <strong>Observación:</strong> descripción sustantiva de al menos 20 caracteres sobre la interacción y el desempeño observado. La rúbrica completa y la nota guardada deben coincidir con el cálculo de la rúbrica. Una página visitada, un guion leído o una nota sin esta constancia no constituye evidencia oral.</p>'
        : '<p><strong>Evidencia escrita:</strong> el estudiante entrega una producción original mediante el campo de texto en línea. El docente completa todos los criterios de la rúbrica activa; la calificación guardada debe coincidir con la nota que Moodle calcula desde la rúbrica y alcanzar al menos <strong>11,2/16 (70%)</strong>. Una entrega vacía, una calificación manual que no coincida con la rúbrica o una nota de un intento distinto no completa el requisito.</p>';
    umi_english_quality_append_intro(
        'assign', (int)$assignment->id, '<!-- UMI_FINAL_SKILL_GATE_V2 -->',
        '<h3>Condición de aprobación</h3><p>Se exige una calificación docente mínima de <strong>11,2/16 (70%)</strong> en la rúbrica activa. El docente debe registrar la decisión y retroalimentación. Este umbral procede del currículo fuente y requiere ratificación académica institucional.</p>' . $extra
    );
    umi_english_quality_ensure_criterion($course, $cm);
    $criteria[] = (int)$cm->id;
}

/**
 * Correct the known B2.4 ambiguous single-answer item only when no attempts exist.
 * Never edits a question that has been used in any learner/preview attempt.
 */
function umi_english_quality_fix_b2_ambiguous_item(): string {
    global $CFG, $DB;
    require_once($CFG->dirroot . '/question/lib.php');

    $course = $DB->get_record('course', ['idnumber' => 'UDO-ENG-B2'], '*', IGNORE_MISSING);
    if (!$course) {
        return 'B2 course not found; item correction deferred.';
    }
    $cm = $DB->get_record('course_modules', [
        'course' => $course->id, 'idnumber' => 'UDO-ENG-B2-Q-U04',
    ], '*', IGNORE_MISSING);
    if (!$cm) {
        return 'B2 unit 4 quiz not found; item correction deferred.';
    }

    $category = question_get_default_category(context_module::instance((int)$cm->id)->id, true);
    $question = $DB->get_record_sql(
        "SELECT q.*
           FROM {question} q
           JOIN {question_versions} qv ON qv.questionid = q.id
           JOIN {question_bank_entries} qbe ON qbe.id = qv.questionbankentryid
          WHERE qbe.questioncategoryid = :categoryid
            AND qv.version = 1
            AND q.name = :questionname",
        ['categoryid' => $category->id, 'questionname' => 'UDO-ENG-B2-Q-U04_Q11'],
        IGNORE_MISSING
    );
    if (!$question) {
        return 'B2.4 Q11 not found in the expected question category; item correction deferred.';
    }
    if ($question->qtype !== 'multichoice') {
        return 'B2.4 Q11 is not a multiple-choice item; correction deferred.';
    }
    if (str_contains((string)$question->questiontext, 'Which sentence is grammatically correct?')) {
        return 'B2.4 Q11 already corrected.';
    }

    $attempts = $DB->count_records('question_attempts', ['questionid' => $question->id]);
    if ($attempts > 0) {
        return 'HOLD: B2.4 Q11 has ' . $attempts . ' question attempts; no retroactive edit performed.';
    }

    $options = $DB->get_record('qtype_multichoice_options', ['questionid' => $question->id], '*', MUST_EXIST);
    // Moodle 5.x stores answer rows directly in question_answers; the options.answers
    // field may be empty even though linked answer records exist.
    $answers = array_values($DB->get_records(
        'question_answers',
        ['question' => $question->id],
        'id ASC'
    ));
    if (count($answers) < 4) {
        return 'HOLD: B2.4 Q11 has only ' . count($answers) . ' linked answer records; no edit performed.';
    }
    $correctindex = null;
    $secondcorrectindex = null;
    foreach ($answers as $index => $answer) {
        $normalized = html_entity_decode(
            strtolower(trim(preg_replace('/\\s+/', ' ', strip_tags((string)$answer->answer)))),
            ENT_QUOTES | ENT_HTML5,
            'UTF-8'
        );
        if ($normalized === 'i enjoy cooking healthy meals.') {
            $correctindex = $index;
        }
        if ($normalized === 'he refused to take the medicine.') {
            $secondcorrectindex = $index;
        }
    }
    if ($correctindex === null || $secondcorrectindex === null || $correctindex === $secondcorrectindex) {
        $visibleanswers = [];
        foreach ($answers as $answer) {
            $visibleanswers[] = trim(strip_tags((string)$answer->answer));
        }
        return 'HOLD: B2.4 Q11 answer records could not be matched safely; linked options='
            . implode(' || ', $visibleanswers) . '; no edit performed.';
    }

    $question->questiontext = 'Which sentence is grammatically correct?';
    $question->questiontextformat = FORMAT_HTML;
    $question->generalfeedback = 'Enjoy is followed by a gerund; suggest is normally followed by a gerund or a that-clause; refuse takes the to-infinitive; look forward to is followed by a gerund.';
    $question->generalfeedbackformat = FORMAT_HTML;
    $question->timemodified = time();
    $DB->update_record('question', $question);

    foreach ($answers as $index => $answer) {
        if ($index === $secondcorrectindex) {
            $answer->answer = 'He refused take the medicine.';
        }
        $answer->fraction = $index === $correctindex ? 1.0 : 0.0;
        $answer->feedback = 'The correct answer is “I enjoy cooking healthy meals.” Enjoy is followed by a gerund.';
        $answer->feedbackformat = FORMAT_HTML;
        $DB->update_record('question_answers', $answer);
    }
    $options->single = 1;
    $DB->update_record('qtype_multichoice_options', $options);

    $correctcount = $DB->count_records_select(
        'question_answers',
        'question = :questionid AND fraction > 0',
        ['questionid' => $question->id]
    );
    if ($correctcount !== 1) {
        throw new coding_exception('B2.4 Q11 did not end with exactly one correct answer.');
    }
    rebuild_course_cache($course->id, true);
    return 'B2.4 Q11 corrected safely; linked answers=' . count($answers)
        . '; exactly one correct option; no question attempts existed.';
}

/**
 * Independently re-read the final Moodle state after every progression and certificate
 * gate has been applied. Builder checks run earlier and are not a substitute for this.
 *
 * This audit does not certify academic validity, legal recognition, reviewer identity,
 * or live learner acceptance. It only verifies persisted technical configuration.
 */
function umi_english_quality_audit_post_gate_final_state(): array {
    global $CFG, $DB;

    require_once($CFG->libdir . '/gradelib.php');
    require_once($CFG->dirroot . '/grade/grading/lib.php');
    require_once($CFG->dirroot . '/grade/grading/form/rubric/lib.php');
    require_once($CFG->dirroot . '/completion/criteria/completion_criteria_activity.php');
    require_once($CFG->dirroot . '/completion/completion_aggregation.php');

    $checks = 0;
    $failures = [];
    $assert = static function(string $label, bool $passed) use (&$checks, &$failures): void {
        $checks++;
        if (!$passed) {
            $failures[] = $label;
        }
    };

    $getcm = static function(stdClass $course, string $idnumber) use ($DB): stdClass {
        return $DB->get_record('course_modules', [
            'course' => $course->id,
            'idnumber' => $idnumber,
        ], '*', MUST_EXIST);
    };
    $getgrade = static function(string $module, int $instanceid) {
        return \grade_item::fetch([
            'itemtype' => 'mod',
            'itemmodule' => $module,
            'iteminstance' => $instanceid,
            'itemnumber' => 0,
        ]);
    };
    $hasrubric = static function(stdClass $cm): bool {
        $manager = get_grading_manager(context_module::instance((int)$cm->id), 'mod_assign', 'submissions');
        $controller = $manager->get_controller('rubric');
        return $controller
            && $manager->get_active_method() === 'rubric'
            && (bool)$controller->get_definition(true);
    };
    $hascriterion = static function(stdClass $course, stdClass $cm): bool {
        return (bool)\completion_criteria_activity::fetch([
            'course' => $course->id,
            'moduleinstance' => (int)$cm->id,
        ]);
    };
    $gradeMatches = static function($grade, float $maximum, float $passmark): bool {
        return $grade
            && abs((float)$grade->grademax - $maximum) < 0.001
            && abs((float)$grade->gradepass - $passmark) < 0.001;
    };
    $cmUsesPassingGrade = static function(stdClass $cm): bool {
        return (int)$cm->completion === COMPLETION_TRACKING_AUTOMATIC
            && (int)$cm->completiongradeitemnumber === 0
            && (int)$cm->completionpassgrade === 1;
    };
    $completionAvailabilityIds = static function(?string $raw): ?array {
        $availability = json_decode((string)$raw, true);
        if (!is_array($availability)
            || ($availability['op'] ?? null) !== '&'
            || !isset($availability['c'])
            || !is_array($availability['c'])
            || !$availability['c']) {
            return null;
        }
        $ids = [];
        foreach ($availability['c'] as $condition) {
            if (!is_array($condition)
                || ($condition['type'] ?? null) !== 'completion'
                || (int)($condition['e'] ?? 0) !== 1
                || empty($condition['cm'])) {
                return null;
            }
            $ids[] = (int)$condition['cm'];
        }
        if (count($ids) !== count(array_unique($ids))) {
            return null;
        }
        sort($ids);
        return $ids;
    };

    foreach (['A1', 'A2', 'B1', 'B2', 'C1', 'C2'] as $level) {
        $course = $DB->get_record('course', ['idnumber' => 'UDO-ENG-' . $level], '*', MUST_EXIST);
        $assert($level . ': course completion tracking enabled', (int)$course->enablecompletion === 1);

        $requiredids = [];
        for ($unit = 1; $unit <= 6; $unit++) {
            $unitid = sprintf('%02d', $unit);
            $quizcm = $getcm($course, 'UDO-ENG-' . $level . '-Q-U' . $unitid);
            $quiz = $DB->get_record('quiz', ['id' => $quizcm->instance], '*', MUST_EXIST);
            $quizgrade = $getgrade('quiz', (int)$quiz->id);
            $assert($level . ' unit ' . $unit . ': 12 questions', (int)$DB->count_records('quiz_slots', ['quizid' => $quiz->id]) === 12);
            $assert($level . ' unit ' . $unit . ': persisted quiz threshold 70/100', $gradeMatches($quizgrade, 100.0, 70.0));
            $assert($level . ' unit ' . $unit . ': unlimited practice attempts', (int)$quiz->attempts === 0);
            $assert($level . ' unit ' . $unit . ': completion requires passing grade', $cmUsesPassingGrade($quizcm));
            $assert($level . ' unit ' . $unit . ': completion criterion exists', $hascriterion($course, $quizcm));
            $requiredids[] = (int)$quizcm->id;

            $writingcm = $getcm($course, 'UDO-ENG-' . $level . '-U' . $unitid . '-WRITING');
            $writing = $DB->get_record('assign', ['id' => $writingcm->instance], '*', MUST_EXIST);
            $writinggrade = $getgrade('assign', (int)$writing->id);
            $assert($level . ' unit ' . $unit . ': Writing scale 0-16/pass 11.2', $gradeMatches($writinggrade, 16.0, 11.2));
            $assert($level . ' unit ' . $unit . ': Writing submission alone does not complete', (int)$writing->completionsubmit === 0);
            $assert($level . ' unit ' . $unit . ': Writing requires passing grade', $cmUsesPassingGrade($writingcm));
            $writingtextconfig = $DB->get_record('assign_plugin_config', [
                'assignment' => (int)$writing->id,
                'plugin' => 'onlinetext',
                'subtype' => 'assignsubmission',
                'name' => 'enabled',
            ], '*', IGNORE_MISSING);
            $writingfileconfig = $DB->get_record('assign_plugin_config', [
                'assignment' => (int)$writing->id,
                'plugin' => 'file',
                'subtype' => 'assignsubmission',
                'name' => 'enabled',
            ], '*', IGNORE_MISSING);
            $assert($level . ' unit ' . $unit . ': online text enabled and file uploads disabled',
                $writingtextconfig && (string)$writingtextconfig->value === '1'
                && $writingfileconfig && (string)$writingfileconfig->value === '0');
            $assert($level . ' unit ' . $unit . ': active analytic rubric', $hasrubric($writingcm));
            $assert($level . ' unit ' . $unit . ': completion criterion exists', $hascriterion($course, $writingcm));
            $requiredids[] = (int)$writingcm->id;
        }

        if ($level === 'A1') {
            $practicecm = $getcm($course, 'UDO-ENG-A1-Q-FINAL');
            $practicequiz = $DB->get_record('quiz', ['id' => $practicecm->instance], '*', MUST_EXIST);
            $practicegrade = $getgrade('quiz', (int)$practicequiz->id);
            $assert('A1 integrative review: persisted threshold 75/100', $gradeMatches($practicegrade, 100.0, 75.0));
            $assert('A1 integrative review: unlimited attempts', (int)$practicequiz->attempts === 0);
            $assert('A1 integrative review: completion requires passing grade', $cmUsesPassingGrade($practicecm));
            $assert('A1 integrative review: completion criterion exists', $hascriterion($course, $practicecm));
            $requiredids[] = (int)$practicecm->id;
        }

        $capstonecm = $getcm($course, 'UDO-ENG-' . $level . '-Q-ACHIEVEMENT');
        $capstone = $DB->get_record('quiz', ['id' => $capstonecm->instance], '*', MUST_EXIST);
        $capstonegrade = $getgrade('quiz', (int)$capstone->id);
        $assert($level . ': achievement exam has 15 questions', (int)$DB->count_records('quiz_slots', ['quizid' => $capstone->id]) === 15);
        $assert($level . ': achievement exam has one attempt', (int)$capstone->attempts === 1);
        $assert($level . ': achievement exam grade threshold 75/100', $gradeMatches($capstonegrade, 100.0, 75.0));
        $reviewoptions = [
            'reviewattempt' => \mod_quiz\question\display_options::DURING,
            'reviewcorrectness' => 0,
            'reviewmaxmarks' => 0,
            'reviewmarks' => 0,
            'reviewspecificfeedback' => 0,
            'reviewgeneralfeedback' => 0,
            'reviewrightanswer' => 0,
            'reviewoverallfeedback' => 0,
        ];
        foreach ($reviewoptions as $field => $expected) {
            $assert($level . ': achievement exam ' . $field . ' stored as ' . $expected,
                property_exists($capstone, $field) && (int)$capstone->{$field} === $expected);
        }
        $assert($level . ': achievement exam uses deferred feedback',
            (string)$capstone->preferredbehaviour === 'deferredfeedback');
        $assert($level . ': achievement exam completion requires passing grade', $cmUsesPassingGrade($capstonecm));
        $assert($level . ': achievement exam completion criterion exists', $hascriterion($course, $capstonecm));
        $requiredids[] = (int)$capstonecm->id;

        foreach (['writing' => 0, 'speaking' => 1] as $skill => $nosubmissions) {
            $skillcm = $getcm($course, 'UDO-ENG-' . $level . '-FINAL-' . strtoupper($skill));
            $skillassignment = $DB->get_record('assign', ['id' => $skillcm->instance], '*', MUST_EXIST);
            $skillgrade = $getgrade('assign', (int)$skillassignment->id);
            $assert($level . ' final ' . $skill . ': scale 0-16/pass 11.2', $gradeMatches($skillgrade, 16.0, 11.2));
            $assert($level . ' final ' . $skill . ': submission mode matches assessment', (int)$skillassignment->nosubmissions === $nosubmissions);
            $assert($level . ' final ' . $skill . ': submission alone does not complete', (int)$skillassignment->completionsubmit === 0);
            $skilltextconfig = $DB->get_record('assign_plugin_config', [
                'assignment' => (int)$skillassignment->id,
                'plugin' => 'onlinetext',
                'subtype' => 'assignsubmission',
                'name' => 'enabled',
            ], '*', IGNORE_MISSING);
            $skillfileconfig = $DB->get_record('assign_plugin_config', [
                'assignment' => (int)$skillassignment->id,
                'plugin' => 'file',
                'subtype' => 'assignsubmission',
                'name' => 'enabled',
            ], '*', IGNORE_MISSING);
            $skillcommentsconfig = $DB->get_record('assign_plugin_config', [
                'assignment' => (int)$skillassignment->id,
                'plugin' => 'comments',
                'subtype' => 'assignfeedback',
                'name' => 'enabled',
            ], '*', IGNORE_MISSING);
            if ($skill === 'writing') {
                $assert($level . ' final Writing: online text only', $skilltextconfig
                    && (string)$skilltextconfig->value === '1'
                    && $skillfileconfig && (string)$skillfileconfig->value === '0');
            } else {
                $assert($level . ' final Speaking: no student submission plugins and teacher comments enabled',
                    $skilltextconfig && (string)$skilltextconfig->value === '0'
                    && $skillfileconfig && (string)$skillfileconfig->value === '0'
                    && $skillcommentsconfig && (string)$skillcommentsconfig->value === '1');
            }
            $assert($level . ' final ' . $skill . ': completion requires passing grade', $cmUsesPassingGrade($skillcm));
            $assert($level . ' final ' . $skill . ': active analytic rubric', $hasrubric($skillcm));
            $assert($level . ' final ' . $skill . ': completion criterion exists', $hascriterion($course, $skillcm));
            $requiredids[] = (int)$skillcm->id;
        }

        $approvalcm = $getcm($course, 'UDO-ENG-' . $level . '-CERT-APPROVAL');
        $approvalmodule = $DB->get_field('modules', 'name', ['id' => $approvalcm->module], IGNORE_MISSING);
        $approvalpage = $approvalmodule === 'page'
            ? $DB->get_record('page', ['id' => $approvalcm->instance], '*', IGNORE_MISSING)
            : false;
        $assert($level . ': academic sign-off uses a Page marker, not a graded Assignment', $approvalmodule === 'page' && (bool)$approvalpage);
        $assert($level . ': academic sign-off marker uses manual completion',
            (int)$approvalcm->completion === COMPLETION_TRACKING_MANUAL
            && (int)$approvalcm->completionview === 0
            && empty($approvalcm->completiongradeitemnumber)
            && (int)$approvalcm->completionpassgrade === 0);
        $assert($level . ': academic sign-off marker is hidden and has no availability gate of its own',
            (int)$approvalcm->visible === 0
            && (int)$approvalcm->visibleoncoursepage === 0
            && empty($approvalcm->availability));
        $markercontextid = context_module::instance((int)$approvalcm->id)->id;
        $markerroles = $DB->get_records('role');
        $toggleprohibits = $DB->count_records('role_capabilities', [
            'contextid' => $markercontextid,
            'capability' => 'moodle/course:togglecompletion',
            'permission' => CAP_PROHIBIT,
        ]);
        $assert($level . ': manual completion toggle prohibited for every current role',
            $toggleprohibits === count($markerroles));
        $assert($level . ': academic approval marker is included in course completion criteria',
            $hascriterion($course, $approvalcm));
        $requiredids[] = (int)$approvalcm->id;

        // Previously used Assignment sign-off activities must remain archived and
        // inaccessible after their migration to the hidden manual Page marker.
        $legacyidnumber = 'UDO-ENG-' . $level . '-CERT-APPROVAL-LEGACY';
        $legacycms = $DB->get_records_select(
            'course_modules',
            'course = :courseid AND idnumber LIKE :legacyidnumber',
            [
                'courseid' => $course->id,
                'legacyidnumber' => $legacyidnumber . '%',
            ]
        );
        foreach ($legacycms as $legacycm) {
            $legacytype = $DB->get_field('modules', 'name', ['id' => $legacycm->module], IGNORE_MISSING);
            if ($legacytype !== 'assign') {
                continue;
            }
            $legacycontextid = context_module::instance((int)$legacycm->id)->id;
            $rolecount = $DB->count_records('role');
            $gradeprohibits = $DB->count_records('role_capabilities', [
                'contextid' => $legacycontextid,
                'capability' => 'mod/assign:grade',
                'permission' => CAP_PROHIBIT,
            ]);
            $assert($level . ': legacy Assignment sign-off hidden and removed from completion',
                (int)$legacycm->visible === 0
                && (int)$legacycm->visibleoncoursepage === 0
                && (int)$legacycm->completion === COMPLETION_TRACKING_NONE
                && empty($legacycm->availability));
            $assert($level . ': legacy Assignment sign-off cannot be graded by any role',
                $gradeprohibits === $rolecount);
        }

        $overall = $DB->get_record_sql(
            'SELECT * FROM {course_completion_aggr_methd} WHERE course = :course AND criteriatype IS NULL',
            ['course' => $course->id],
            IGNORE_MISSING
        );
        $activity = $DB->get_record('course_completion_aggr_methd', [
            'course' => $course->id,
            'criteriatype' => COMPLETION_CRITERIA_TYPE_ACTIVITY,
        ], '*', IGNORE_MISSING);
        $assert($level . ': overall course completion aggregation is ALL',
            $overall && (int)$overall->method === COMPLETION_AGGREGATION_ALL);
        $assert($level . ': activity completion aggregation is ALL',
            $activity && (int)$activity->method === COMPLETION_AGGREGATION_ALL);

        $certificatecm = $getcm($course, 'UDO-ENG-' . $level . '-CERT');
        $certificate = $DB->get_record('customcert', ['id' => $certificatecm->instance], '*', MUST_EXIST);
        $assert($level . ': certificate activity visible after prerequisites', (int)$certificatecm->visible === 1);
        $assert($level . ': automatic certificate issuance enabled', (int)$certificate->issueautomatically === 1);
        $assert($level . ': public code verification enabled', (int)$certificate->verifyany === 1);

        $templatepages = $DB->get_records('customcert_pages', [
            'templateid' => $certificate->templateid,
        ], 'id ASC');
        $certificatepage = $templatepages ? reset($templatepages) : false;
        $assert($level . ': certificate PDF template has a page', (bool)$certificatepage);
        foreach ([
            'UDO issuer',
            'UDO certificate title',
            'UDO learner name',
            'UDO course level',
            'UDO issue date',
            'UDO verification code',
            'UDO public verification QR',
            'UDO certificate scope',
        ] as $elementname) {
            $assert($level . ': certificate template contains ' . $elementname,
                $certificatepage && $DB->record_exists('customcert_elements', [
                    'pageid' => $certificatepage->id,
                    'name' => $elementname,
                ]));
        }

        $actualcmids = $completionAvailabilityIds((string)$certificatecm->availability);
        $expectedcmids = array_values(array_unique($requiredids));
        sort($expectedcmids);
        $assert($level . ': certificate is gated only by every required activity and sign-off',
            $actualcmids !== null && $actualcmids === $expectedcmids);
    }

    mtrace('udo: post-gate final-state audit: ' . ($checks - count($failures)) . '/' . $checks
        . ' checks passed; failures=' . count($failures) . '.');
    if ($failures) {
        foreach ($failures as $failure) {
            mtrace('udo: POST-GATE AUDIT FAIL: ' . $failure);
        }
        throw new coding_exception('Post-gate final-state audit failed: ' . implode('; ', array_slice($failures, 0, 12)));
    }

    return ['passed' => $checks, 'total' => $checks, 'failures' => []];
}

/** Run after all six course builders and the gated certificate activity builder. */
function umi_english_apply_quality_gates(): void {
    global $CFG, $DB;
    require_once($CFG->dirroot . '/course/lib.php');
    require_once($CFG->dirroot . '/mod/quiz/lib.php');
    require_once($CFG->dirroot . '/completion/criteria/completion_criteria_activity.php');
    require_once($CFG->dirroot . '/completion/completion_aggregation.php');
    require_once($CFG->libdir . '/gradelib.php');
    require_once($CFG->dirroot . '/grade/grading/lib.php');
    require_once($CFG->dirroot . '/grade/grading/form/rubric/lib.php');

    foreach (['A1', 'A2', 'B1', 'B2', 'C1', 'C2'] as $level) {
        $course = $DB->get_record('course', ['idnumber' => 'UDO-ENG-' . $level], '*', MUST_EXIST);
        if ((int)$course->enablecompletion !== 1) {
            throw new coding_exception('Course completion tracking is disabled for ' . $level . '.');
        }

        $requiredcmids = [];
        for ($unit = 1; $unit <= 6; $unit++) {
            umi_english_quality_unit_quiz($course, $level, $unit, $requiredcmids);
            umi_english_quality_writing($course, $level, $unit, $requiredcmids);
        }

        if ($level === 'A1') {
            $practicecm = $DB->get_record('course_modules', [
                'course' => $course->id, 'idnumber' => 'UDO-ENG-A1-Q-FINAL',
            ], '*', MUST_EXIST);
            $practicequiz = $DB->get_record('quiz', ['id' => $practicecm->instance], '*', MUST_EXIST);
            umi_english_quality_set_grade_completion(
                $course, $practicecm, 'quiz', (int)$practicequiz->id, 100.0, 75.0, 'UDO-ENG-A1-Q-FINAL'
            );
            $practicequiz->attempts = 0;
            $DB->update_record('quiz', $practicequiz);
            umi_english_quality_append_intro(
                'quiz', (int)$practicequiz->id, '<!-- UMI_A1_REVISION_GATE_V1 -->',
                '<p>Este cuestionario integrador es práctica de repaso. Su referencia curricular para completar es 75/100 y permite intentos ilimitados. No sustituye el examen de logro final ni demuestra por sí solo las cuatro destrezas.</p>'
            );
            umi_english_quality_ensure_criterion($course, $practicecm);
            $requiredcmids[] = (int)$practicecm->id;
        }

        umi_english_quality_capstone_quiz($course, $level, $requiredcmids);
        umi_english_quality_final_skill($course, $level, 'writing', $requiredcmids);
        umi_english_quality_final_skill($course, $level, 'speaking', $requiredcmids);

        $approvalid = 'UDO-ENG-' . $level . '-CERT-APPROVAL';
        $approvalcm = $DB->get_record('course_modules', [
            'course' => $course->id, 'idnumber' => $approvalid,
        ], '*', MUST_EXIST);
        $approvalmodule = $DB->get_field('modules', 'name', ['id' => $approvalcm->module], IGNORE_MISSING);
        if ($approvalmodule !== 'page'
            || (int)$approvalcm->completion !== COMPLETION_TRACKING_MANUAL
            || (int)$approvalcm->completionview !== 0
            || (int)$approvalcm->visible !== 0
            || (int)$approvalcm->visibleoncoursepage !== 0
            || !empty($approvalcm->availability)
            || !empty($approvalcm->completiongradeitemnumber)
            || (int)$approvalcm->completionpassgrade !== 0) {
            throw new coding_exception('Academic approval marker is not a hidden unrestricted manual-completion Page in ' . $level . '.');
        }
        $approvalcontextid = context_module::instance((int)$approvalcm->id)->id;
        $approvalroles = $DB->get_records('role');
        $approvaltoggleprohibits = $DB->count_records('role_capabilities', [
            'contextid' => $approvalcontextid,
            'capability' => 'moodle/course:togglecompletion',
            'permission' => CAP_PROHIBIT,
        ]);
        if ($approvaltoggleprohibits !== count($approvalroles)) {
            throw new coding_exception('Academic approval marker can still be toggled by a normal role in ' . $level . '.');
        }
        $approvalpage = $DB->get_record('page', ['id' => $approvalcm->instance], '*', MUST_EXIST);
        if (!str_contains((string)$approvalpage->content, 'local_udo_certreview')) {
            throw new coding_exception('Academic approval marker does not explain the dedicated server-side reviewer workflow in ' . $level . '.');
        }
        umi_english_quality_ensure_criterion($course, $approvalcm);

        $aggregation = new \completion_aggregation(['course' => $course->id, 'criteriatype' => null]);
        $aggregation->setMethod(COMPLETION_AGGREGATION_ALL);
        $aggregation->save();
        $activityaggregation = new \completion_aggregation([
            'course' => $course->id, 'criteriatype' => COMPLETION_CRITERIA_TYPE_ACTIVITY,
        ]);
        $activityaggregation->setMethod(COMPLETION_AGGREGATION_ALL);
        $activityaggregation->save();

        rebuild_course_cache($course->id, true);
        mtrace('umi: assessment quality gates enforced; level=' . $level
            . '; grade-based components=' . count($requiredcmids)
            . '; hidden academic sign-off=' . $approvalcm->id
            . '; unit quiz pass=70%; level objective pass=75%; open-task pass=11.2/16 (70%); final attempts=1; course completion=ALL.');
    }

    $b2result = umi_english_quality_fix_b2_ambiguous_item();
    mtrace('umi: B2 item QA: ' . $b2result);

    // Re-read persisted records after every grade, completion, availability and
    // certificate rule has been applied. Do not rely on earlier builder counts.
    $postgateaudit = umi_english_quality_audit_post_gate_final_state();
    mtrace('udo: final-state verification complete; passed=' . $postgateaudit['passed']
        . '/' . $postgateaudit['total'] . '.');
    mtrace('umi: six-level technical gates configured; legal registration, policy ratification, validated MCER exams, staff authorization and live learner/teacher QA remain separate release conditions.');
}
