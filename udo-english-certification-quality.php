<?php
// UMI A1-C2 assessment-quality hardening.
// This configures curriculum-source progression gates in Moodle. It does not
// confer legal programme registration, external CEFR validation or institutional approval.

defined('MOODLE_INTERNAL') || defined('CLI_SCRIPT') || die();

function umi_english_quality_append_intro(string $table, int $instanceid, string $marker, string $html): void {
    global $DB;
    $record = $DB->get_record($table, ['id' => $instanceid], '*', MUST_EXIST);
    $intro = (string)($record->intro ?? '');
    if (!str_contains($intro, $marker)) {
        $record->intro = rtrim($intro) . "\n\n" . $marker . $html;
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
    if (!$controller || !$controller->get_definition(true)) {
        throw new coding_exception('No active analytic rubric for ' . $idnumber . '.');
    }

    $assignment->grade = 16;
    $assignment->completionsubmit = 0;
    $assignment->timemodified = time();
    $DB->update_record('assign', $assignment);

    umi_english_quality_set_grade_completion($course, $cm, 'assign', (int)$assignment->id, 16.0, 11.2, $idnumber);
    umi_english_quality_append_intro(
        'assign', (int)$assignment->id, '<!-- UMI_WRITING_PASS_GATE_V1 -->',
        '<h3>Condición de aprobación</h3><p>La tarea se considera aprobada únicamente cuando un docente aplica la rúbrica analítica activa y registra al menos <strong>11,2/16 (70%)</strong>. Enviar el texto no completa el requisito. La rúbrica y el umbral requieren ratificación formal de la autoridad académica; no son una validación externa del MCER.</p>'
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
    // Moodle 5.2 stores review permissions as bitmasks, one field per
    // information type and one bit per review window. A field such as
    // "attemptduring" does not exist; zero the actual stored bitmasks instead.
    foreach ([
        'reviewattempt',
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
    if (!$controller || !$controller->get_definition(true)) {
        throw new coding_exception('No active analytic rubric for final ' . $type . ' in ' . $level . '.');
    }

    $assignment->grade = 16;
    $assignment->timemodified = time();
    if ($type === 'writing') {
        $assignment->nosubmissions = 0;
        $assignment->completionsubmit = 0;
    } else {
        $assignment->nosubmissions = 1;
        $assignment->completionsubmit = 0;
    }
    $DB->update_record('assign', $assignment);

    umi_english_quality_set_grade_completion($course, $cm, 'assign', (int)$assignment->id, 16.0, 11.2, $idnumber);
    $extra = $type === 'speaking'
        ? '<p><strong>Evidencia oral:</strong> el docente debe realizar una interacción oral en vivo y registrar fecha, duración, identidad del evaluador y notas de la rúbrica en la retroalimentación de Moodle. Una transcripción o una página consultada no es evidencia de Speaking. No se debe aprobar sin observar al estudiante hablando y respondiendo.</p>'
        : '<p><strong>Evidencia escrita:</strong> el estudiante entrega una producción original; el docente aplica la rúbrica activa, registra la calificación y proporciona retroalimentación. Una entrega sin calificación aprobatoria no completa el requisito.</p>';
    umi_english_quality_append_intro(
        'assign', (int)$assignment->id, '<!-- UMI_FINAL_SKILL_GATE_V1 -->',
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
 * Verify the EFFECTIVE assessment configuration after the common institutional
 * gates have been applied. Course builders run their own integrity checks earlier,
 * against formative defaults; this second pass proves what Moodle will actually
 * enforce at the end of the deployment.
 *
 * @param stdClass $course Moodle course.
 * @param string $level A1-C2.
 * @return array Verification totals and failure descriptions.
 */
function umi_english_quality_verify_effective_assessment_state(stdClass $course, string $level): array {
    global $CFG, $DB;

    require_once($CFG->libdir . '/gradelib.php');
    require_once($CFG->dirroot . '/mod/quiz/lib.php');
    require_once($CFG->dirroot . '/grade/grading/lib.php');
    require_once($CFG->dirroot . '/grade/grading/form/rubric/lib.php');
    require_once($CFG->dirroot . '/completion/criteria/completion_criteria_activity.php');

    $checks = [];
    $failures = [];
    $assert = static function(string $label, bool $passed) use (&$checks, &$failures): void {
        $checks[$label] = $passed;
        if (!$passed) {
            $failures[] = $label;
        }
    };
    $getcm = static function(string $idnumber) use ($DB, $course): stdClass {
        return $DB->get_record('course_modules', [
            'course' => $course->id,
            'idnumber' => $idnumber,
        ], '*', MUST_EXIST);
    };
    $gradeitem = static function(string $module, int $instanceid) {
        return \grade_item::fetch([
            'itemtype' => 'mod',
            'itemmodule' => $module,
            'iteminstance' => $instanceid,
            'itemnumber' => 0,
        ]);
    };
    $gradepasses = static function($item, float $maximum, float $passmark): bool {
        return $item
            && abs((float)$item->grademax - $maximum) < 0.001
            && abs((float)$item->gradepass - $passmark) < 0.001;
    };
    $cmgradecompletion = static function(stdClass $cm): bool {
        return (int)$cm->completion === COMPLETION_TRACKING_AUTOMATIC
            && (int)$cm->completiongradeitemnumber === 0
            && (int)$cm->completionpassgrade === 1;
    };
    $hascriterion = static function(stdClass $cm) use ($course): bool {
        return (bool)\completion_criteria_activity::fetch([
            'course' => $course->id,
            'moduleinstance' => (int)$cm->id,
        ]);
    };
    $hasrubric = static function(stdClass $cm): bool {
        $manager = get_grading_manager(
            \context_module::instance((int)$cm->id),
            'mod_assign',
            'submissions'
        );
        $controller = $manager->get_controller('rubric');
        return $controller && (bool)$controller->get_definition(true);
    };

    // Confirm every unit quiz and Writing task after all shared quality gates ran.
    for ($unit = 1; $unit <= 6; $unit++) {
        $unitnumber = sprintf('%02d', $unit);
        $quizcm = $getcm('UDO-ENG-' . $level . '-Q-U' . $unitnumber);
        $quiz = $DB->get_record('quiz', ['id' => $quizcm->instance], '*', MUST_EXIST);
        $quizgrade = $gradeitem('quiz', (int)$quiz->id);
        $assert('unit ' . $unit . ' quiz remains unlimited practice', (int)$quiz->attempts === 0);
        $assert('unit ' . $unit . ' quiz retains 70/100 pass gate',
            $gradepasses($quizgrade, 100.0, 70.0));
        $assert('unit ' . $unit . ' quiz completes only on passing grade',
            $cmgradecompletion($quizcm));
        $assert('unit ' . $unit . ' quiz is included in course completion', $hascriterion($quizcm));

        $writingcm = $getcm('UDO-ENG-' . $level . '-U' . $unitnumber . '-WRITING');
        $writing = $DB->get_record('assign', ['id' => $writingcm->instance], '*', MUST_EXIST);
        $writinggrade = $gradeitem('assign', (int)$writing->id);
        $assert('unit ' . $unit . ' Writing requires teacher grade 11.2/16',
            $gradepasses($writinggrade, 16.0, 11.2));
        $assert('unit ' . $unit . ' Writing submission alone does not complete',
            (int)$writing->completionsubmit === 0 && $cmgradecompletion($writingcm));
        $assert('unit ' . $unit . ' Writing has an active rubric',
            $hasrubric($writingcm));
        $assert('unit ' . $unit . ' Writing is included in course completion',
            $hascriterion($writingcm));
    }

    // A1 also has a separate formative revision quiz before the level capstone.
    if ($level === 'A1') {
        $practicecm = $getcm('UDO-ENG-A1-Q-FINAL');
        $practicequiz = $DB->get_record('quiz', ['id' => $practicecm->instance], '*', MUST_EXIST);
        $practicegrade = $gradeitem('quiz', (int)$practicequiz->id);
        $assert('A1 revision quiz remains unlimited formative practice',
            (int)$practicequiz->attempts === 0);
        $assert('A1 revision quiz retains 75/100 pass gate',
            $gradepasses($practicegrade, 100.0, 75.0));
        $assert('A1 revision quiz completes only on passing grade',
            $cmgradecompletion($practicecm));
        $assert('A1 revision quiz is included in course completion',
            $hascriterion($practicecm));
    }

    // Verify the final objective exam's post-gate state, not earlier pilot defaults.
    $capstonecm = $getcm('UDO-ENG-' . $level . '-Q-ACHIEVEMENT');
    $capstone = $DB->get_record('quiz', ['id' => $capstonecm->instance], '*', MUST_EXIST);
    $capstonegrade = $gradeitem('quiz', (int)$capstone->id);
    $assert('objective capstone is a single controlled attempt', (int)$capstone->attempts === 1);
    // Moodle 5.2 defines QUIZ_GRADEHIGHEST as the string '1', while the DB
    // record exposes an integer. Cast both sides before strict comparison.
    $assert('objective capstone uses highest-grade method',
        (int)$capstone->grademethod === (int)QUIZ_GRADEHIGHEST);
    $assert('objective capstone uses deferred feedback behaviour',
        (string)$capstone->preferredbehaviour === 'deferredfeedback');
    $assert('objective capstone shuffles answers', (int)$capstone->shuffleanswers === 1);
    $assert('objective capstone has 75/100 pass gate',
        $gradepasses($capstonegrade, 100.0, 75.0));
    $assert('objective capstone completes only on passing grade',
        $cmgradecompletion($capstonecm));
    $assert('objective capstone is included in course completion',
        $hascriterion($capstonecm));

    // Moodle 5.2 uses bitmasks, not one database column per review window.
    // Requiring all eight actual quiz columns prevents a future schema/API drift
    // from making an inert property-existence check look like a passed control.
    $reviewfields = [
        'reviewattempt',
        'reviewcorrectness',
        'reviewmaxmarks',
        'reviewmarks',
        'reviewspecificfeedback',
        'reviewgeneralfeedback',
        'reviewrightanswer',
        'reviewoverallfeedback',
    ];
    foreach ($reviewfields as $reviewfield) {
        $assert('objective capstone hides ' . $reviewfield, property_exists($capstone, $reviewfield)
            && (int)$capstone->{$reviewfield} === 0);
    }

    // Both open skills require the final teacher-entered rubric grade, not a view or upload.
    foreach (['writing', 'speaking'] as $skill) {
        $skillcm = $getcm('UDO-ENG-' . $level . '-FINAL-' . strtoupper($skill));
        $assignment = $DB->get_record('assign', ['id' => $skillcm->instance], '*', MUST_EXIST);
        $skillgrade = $gradeitem('assign', (int)$assignment->id);
        $assert('final ' . $skill . ' requires teacher grade 11.2/16',
            $gradepasses($skillgrade, 16.0, 11.2));
        $assert('final ' . $skill . ' uses grade-based completion',
            $cmgradecompletion($skillcm));
        $assert('final ' . $skill . ' has an active analytic rubric',
            $hasrubric($skillcm));
        $assert('final ' . $skill . ' is included in course completion',
            $hascriterion($skillcm));
        if ($skill === 'writing') {
            $assert('final Writing does not auto-complete on submission',
                (int)$assignment->completionsubmit === 0 && (int)$assignment->nosubmissions === 0);
        } else {
            $assert('final Speaking is teacher-observed without file submission',
                (int)$assignment->nosubmissions === 1 && (int)$assignment->completionsubmit === 0);
        }
    }

    // Academic sign-off is a separate hidden grade and cannot inflate student totals.
    $approvalcm = $getcm('UDO-ENG-' . $level . '-CERT-APPROVAL');
    $approval = $DB->get_record('assign', ['id' => $approvalcm->instance], '*', MUST_EXIST);
    $approvalgrade = $gradeitem('assign', (int)$approval->id);
    $assert('manual academic sign-off is a hidden 100/100 administrative flag excluded from grade totals',
        $approvalgrade
            && abs((float)$approvalgrade->grademax - 100.0) < 0.001
            && abs((float)$approvalgrade->gradepass - 100.0) < 0.001
            && (int)$approvalgrade->hidden === 1
            && (float)$approvalgrade->aggregationcoef === 0.0
            && (float)$approvalgrade->aggregationcoef2 === 0.0
            && (int)$approvalgrade->weightoverride === 1);
    $assert('manual academic sign-off does not require a learner submission',
        (int)$approval->nosubmissions === 1
            && (int)$approval->completionsubmit === 0);
    $assert('manual academic sign-off uses grade completion and has a course criterion',
        $cmgradecompletion($approvalcm) && $hascriterion($approvalcm));

    // Reconstruct every learner-facing prerequisite and prove Moodle's stored
    // availability JSON gates both the manual academic approval and the certificate.
    $requiredidnumbers = [];
    for ($unit = 1; $unit <= 6; $unit++) {
        $unitnumber = sprintf('%02d', $unit);
        $requiredidnumbers[] = 'UDO-ENG-' . $level . '-Q-U' . $unitnumber;
        $requiredidnumbers[] = 'UDO-ENG-' . $level . '-U' . $unitnumber . '-WRITING';
    }
    if ($level === 'A1') {
        $requiredidnumbers[] = 'UDO-ENG-A1-Q-FINAL';
    }
    $requiredidnumbers[] = 'UDO-ENG-' . $level . '-Q-ACHIEVEMENT';
    $requiredidnumbers[] = 'UDO-ENG-' . $level . '-FINAL-WRITING';
    $requiredidnumbers[] = 'UDO-ENG-' . $level . '-FINAL-SPEAKING';

    $expectedlearnercmids = [];
    foreach ($requiredidnumbers as $requiredidnumber) {
        $expectedlearnercmids[] = (int)$getcm($requiredidnumber)->id;
    }
    $expectedcertificatecmids = $expectedlearnercmids;
    $expectedcertificatecmids[] = (int)$approvalcm->id;
    sort($expectedlearnercmids, SORT_NUMERIC);
    sort($expectedcertificatecmids, SORT_NUMERIC);

    $readavailabilityids = static function(stdClass $cm): ?array {
        $availability = json_decode((string)$cm->availability, true);
        if (!is_array($availability)
            || ($availability['op'] ?? null) !== '&'
            || !isset($availability['c'], $availability['showc'])
            || !is_array($availability['c'])
            || !is_array($availability['showc'])
            || count($availability['c']) === 0
            || count($availability['c']) !== count($availability['showc'])) {
            return null;
        }
        $ids = [];
        foreach ($availability['c'] as $condition) {
            if (!is_array($condition)
                || ($condition['type'] ?? null) !== 'completion'
                || (int)($condition['e'] ?? 0) !== 1
                || !isset($condition['cm'])
                || (int)$condition['cm'] <= 0) {
                return null;
            }
            $ids[] = (int)$condition['cm'];
        }
        sort($ids, SORT_NUMERIC);
        return $ids;
    };

    $approvalavailabilityids = $readavailabilityids($approvalcm);
    $assert('manual academic sign-off is gated by every required learner activity',
        $approvalavailabilityids !== null && $approvalavailabilityids === $expectedlearnercmids);

    $certificatecm = $getcm('UDO-ENG-' . $level . '-CERT');
    $certificate = $DB->get_record('customcert', ['id' => $certificatecm->instance], '*', MUST_EXIST);
    $certificateavailabilityids = $readavailabilityids($certificatecm);
    $assert('certificate availability requires all learner activities and academic sign-off',
        $certificateavailabilityids !== null
            && $certificateavailabilityids === $expectedcertificatecmids);
    $assert('certificate auto-issues only after availability and public code verification is enabled',
        (int)$certificate->issueautomatically === 1 && (int)$certificate->verifyany === 1);
    $assert('certificate email notifications remain disabled',
        (int)$certificate->emailstudents === 0
            && (int)$certificate->notifystudents === 0
            && (int)$certificate->emailteachers === 0);
    $assert('certificate activity does not alter academic course completion',
        (int)$certificatecm->completion === COMPLETION_TRACKING_NONE);

    // Moodle's overall and activity criteria must both aggregate with ALL semantics.
    $overallaggregation = \completion_aggregation::fetch([
        'course' => $course->id,
        'criteriatype' => null,
    ]);
    $activityaggregation = \completion_aggregation::fetch([
        'course' => $course->id,
        'criteriatype' => COMPLETION_CRITERIA_TYPE_ACTIVITY,
    ]);
    $assert('course completion requires all configured criteria',
        $overallaggregation
            && (int)$overallaggregation->method === COMPLETION_AGGREGATION_ALL);
    $assert('activity completion requires all required activities',
        $activityaggregation
            && (int)$activityaggregation->method === COMPLETION_AGGREGATION_ALL);

    if ($failures) {
        throw new coding_exception(
            'Post-gate assessment audit failed for ' . $level . ': ' . implode('; ', $failures)
        );
    }

    return [
        'passed' => count($checks),
        'total' => count($checks),
        'failures' => [],
    ];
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
        $approval = $DB->get_record('assign', ['id' => $approvalcm->instance], '*', MUST_EXIST);
        $approvalgrade = \grade_item::fetch([
            'itemtype' => 'mod', 'itemmodule' => 'assign',
            'iteminstance' => $approval->id, 'itemnumber' => 0,
        ]);
        if (!$approvalgrade
            || abs((float)$approvalgrade->gradepass - 100.0) > 0.001
            || (float)$approvalgrade->aggregationcoef !== 0.0
            || (int)$approvalgrade->weightoverride !== 1
            || (int)$approvalgrade->hidden === 0) {
            throw new coding_exception('Manual academic sign-off is not protected from student totals in ' . $level . '.');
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

        // Course-builder reports run before this central policy is applied. Re-read
        // Moodle's final stored state so deployment logs prove the effective gates.
        $effectiveaudit = umi_english_quality_verify_effective_assessment_state($course, $level);

        rebuild_course_cache($course->id, true);
        mtrace('umi: post-gate assessment audit passed=' . $effectiveaudit['passed'] . '/' . $effectiveaudit['total']
            . '; objective attempt limit=1; objective pass=75/100; hidden sign-off; '
            . 'teacher-assessed Writing/Speaking=11.2/16; completion aggregation=ALL.');
        mtrace('umi: assessment quality gates enforced; level=' . $level
            . '; grade-based components=' . count($requiredcmids)
            . '; hidden academic sign-off=' . $approvalcm->id
            . '; unit quiz pass=70%; level objective pass=75%; open-task pass=11.2/16 (70%); final attempts=1; course completion=ALL.');
    }

    $b2result = umi_english_quality_fix_b2_ambiguous_item();
    mtrace('umi: B2 item QA: ' . $b2result);
    mtrace('umi: six-level technical gates configured; legal registration, policy ratification, validated MCER exams, staff authorization and live learner/teacher QA remain separate release conditions.');
}
