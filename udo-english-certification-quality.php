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

    // Treat existing learner work and marks as historical evidence. Do not rewrite
    // grading scale or completion semantics on a used activity during redeployment.
    $historicalevidence = $module === 'quiz'
        ? $DB->record_exists('quiz_attempts', ['quiz' => $instanceid])
        : ($module === 'assign'
            && ($DB->record_exists('assign_submission', ['assignment' => $instanceid])
                || $DB->record_exists('assign_grades', ['assignment' => $instanceid])));
    $historicalevidence = $historicalevidence
        || $DB->record_exists('course_modules_completion', ['coursemoduleid' => (int)$cm->id])
        || $DB->record_exists('course_modules_viewed', ['coursemoduleid' => (int)$cm->id])
        || $DB->record_exists('course_completions', ['course' => (int)$course->id])
        || $DB->record_exists_select(
            'grade_grades',
            'itemid = :itemid AND (rawgrade IS NOT NULL OR finalgrade IS NOT NULL)',
            ['itemid' => (int)$gradeitem->id]
        );
    $historicalgrade = (object)[
        'grademax' => $gradeitem->grademax,
        'gradepass' => $gradeitem->gradepass,
    ];
    $historicalcompletion = $DB->get_record('course_modules', ['id' => $cm->id],
        'id,completion,completiongradeitemnumber,completionpassgrade', MUST_EXIST);

    if (!$historicalevidence) {
        $gradeitem->grademax = $maximum;
        $gradeitem->gradepass = $passmark;
        $gradeitem->update('UMI curriculum-source threshold; formal institutional adoption remains pending.');

        $DB->set_field('course_modules', 'completion', COMPLETION_TRACKING_AUTOMATIC, ['id' => $cm->id]);
        $DB->set_field('course_modules', 'completiongradeitemnumber', 0, ['id' => $cm->id]);
        $DB->set_field('course_modules', 'completionpassgrade', 1, ['id' => $cm->id]);
    } else if (abs((float)$historicalgrade->grademax - $maximum) > 0.001
            || abs((float)$historicalgrade->gradepass - $passmark) > 0.001
            || (int)$historicalcompletion->completion !== COMPLETION_TRACKING_AUTOMATIC
            || (int)$historicalcompletion->completiongradeitemnumber !== 0
            || (int)$historicalcompletion->completionpassgrade !== 1) {
        mtrace('udo: HOLD REVIEW — ' . $label . ' has historical learner evidence; grade scale/pass threshold/completion policy preserved pending controlled academic reconciliation.');
    }

    $gradecheck = \grade_item::fetch([
        'itemtype' => 'mod',
        'itemmodule' => $module,
        'iteminstance' => $instanceid,
        'itemnumber' => 0,
    ]);
    $cmcheck = $DB->get_record('course_modules', ['id' => $cm->id],
        'id,completion,completiongradeitemnumber,completionpassgrade', MUST_EXIST);
    if (!$gradecheck) {
        throw new coding_exception('Grade-completion gate failed verification for ' . $label . '.');
    }
    if (!$historicalevidence
        && (abs((float)$gradecheck->grademax - $maximum) > 0.001
            || abs((float)$gradecheck->gradepass - $passmark) > 0.001
            || (int)$cmcheck->completion !== COMPLETION_TRACKING_AUTOMATIC
            || (int)$cmcheck->completiongradeitemnumber !== 0
            || (int)$cmcheck->completionpassgrade !== 1)) {
        throw new coding_exception('Grade-completion gate failed verification for ' . $label . '.');
    }
    if ($historicalevidence
        && ((string)$gradecheck->grademax !== (string)$historicalgrade->grademax
            || (string)$gradecheck->gradepass !== (string)$historicalgrade->gradepass
            || (int)$cmcheck->completion !== (int)$historicalcompletion->completion
            || (int)$cmcheck->completiongradeitemnumber !== (int)$historicalcompletion->completiongradeitemnumber
            || (int)$cmcheck->completionpassgrade !== (int)$historicalcompletion->completionpassgrade)) {
        throw new coding_exception('Historical grade/completion settings were changed during redeployment for ' . $label . '.');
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
    if ($criterion) {
        return;
    }

    $historicalevidence = function_exists('udo_english_a1_open_course_has_historical_evidence')
        ? udo_english_a1_open_course_has_historical_evidence($course)
        : (function_exists('udo_english_a1_cm_has_historical_evidence')
            ? udo_english_a1_cm_has_historical_evidence($cm)
            : ($DB->record_exists('course_modules_completion', ['coursemoduleid' => (int)$cm->id])
                || $DB->record_exists('course_modules_viewed', ['coursemoduleid' => (int)$cm->id])
                || $DB->record_exists('course_completions', ['course' => (int)$course->id])));
    if ($historicalevidence) {
        mtrace('udo: HOLD REVIEW — course-completion criterion not added to historic activity without an existing criterion; cmid=' . $cm->id);
        return;
    }

    $modulename = $DB->get_field('modules', 'name', ['id' => $cm->module], MUST_EXIST);
    $criterion = new \completion_criteria_activity();
    $criterion->course = (int)$course->id;
    $criterion->module = (string)$modulename;
    $criterion->moduleinstance = (int)$cm->id;
    $criterion->insert();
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
    $historicalattempts = $DB->count_records('quiz_attempts', ['quiz' => $quiz->id]);
    $historicalactivity = function_exists('udo_english_a1_cm_has_historical_evidence')
        ? udo_english_a1_cm_has_historical_evidence($cm)
        : ($historicalattempts > 0
            || $DB->record_exists('course_modules_completion', ['coursemoduleid' => (int)$cm->id])
            || $DB->record_exists('course_completions', ['course' => (int)$course->id]));
    if (!$historicalactivity && (int)$quiz->attempts !== 0) {
        // Unlimited practice attempts are the default for a new unit quiz.
        $quiz->attempts = 0;
        $DB->update_record('quiz', $quiz);
    } else if ($historicalactivity && (int)$quiz->attempts !== 0) {
        mtrace('udo: ' . $idnumber . ' attempt limit preserved because historical learner activity exists.');
    }
    if (!$historicalactivity) {
        umi_english_quality_append_intro(
            'quiz', (int)$quiz->id, '<!-- UMI_UNIT_PASS_GATE_V1 -->',
            '<p><strong>Regla de progreso:</strong> se necesita al menos 70/100 en las preguntas cerradas. La tarea escrita correspondiente usa un umbral Moodle configurado en 11,2/16 (70% nominal); con cuatro criterios y niveles enteros 0–4, la primera suma alcanzable que lo supera es 12/16 (75%). La mera entrega no equivale a aprobación. Estos umbrales proceden del currículo fuente y requieren adopción formal antes de una oferta con reconocimiento académico.</p>'
        );
    } else {
        mtrace('udo: HOLD REVIEW — unit quiz intro preserved because learner attempts already exist: ' . $idnumber);
    }
    umi_english_quality_ensure_criterion($course, $cm);
    $criteria[] = (int)$cm->id;
}

/** A unit Writing task completes only after the teacher records the configured threshold.
 * Four rubric criteria each use integer levels 0–4: gradepass 11.2/16 therefore first
 * becomes attainable at 12/16 (75%), not exactly 70%. Academic ratification is pending.
 */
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

    $assignmenthistory = function_exists('udo_english_a1_cm_has_historical_evidence')
        ? udo_english_a1_cm_has_historical_evidence($cm)
        : ($DB->record_exists('assign_submission', ['assignment' => $assignment->id])
            || $DB->record_exists('assign_grades', ['assignment' => $assignment->id])
            || $DB->record_exists('course_modules_completion', ['coursemoduleid' => (int)$cm->id])
            || $DB->record_exists('course_completions', ['course' => (int)$course->id])
            || $controller->has_active_instances());
    $historicalgrade = (float)$assignment->grade;
    $historicalsubmitcompletion = (int)$assignment->completionsubmit;
    if (!$assignmenthistory) {
        $assignment->grade = 16;
        $assignment->completionsubmit = 0;
        $assignment->timemodified = time();
        $DB->update_record('assign', $assignment);
    } else if ($historicalgrade !== 16.0 || $historicalsubmitcompletion !== 0) {
        mtrace('udo: HOLD REVIEW — ' . $idnumber . ' has submissions/grades; assignment grade and submission-completion settings preserved pending controlled reconciliation.');
    }
    $assignmentcheck = $DB->get_record('assign', ['id' => $assignment->id], 'id,grade,completionsubmit', MUST_EXIST);
    if (!$assignmenthistory && ((float)$assignmentcheck->grade !== 16.0 || (int)$assignmentcheck->completionsubmit !== 0)) {
        throw new coding_exception('A new written task must use grade-based, not submission-only completion: ' . $idnumber);
    }
    if ($assignmenthistory && ((float)$assignmentcheck->grade !== $historicalgrade
            || (int)$assignmentcheck->completionsubmit !== $historicalsubmitcompletion)) {
        throw new coding_exception('Historical Writing grade/completion settings changed during redeployment: ' . $idnumber);
    }

    umi_english_quality_set_grade_completion($course, $cm, 'assign', (int)$assignment->id, 16.0, 11.2, $idnumber);
    if (!$assignmenthistory) {
        umi_english_quality_append_intro(
            'assign', (int)$assignment->id, '<!-- UMI_WRITING_PASS_GATE_V1 -->',
            '<h3>Condición de aprobación</h3><p>La tarea se considera aprobada únicamente cuando un docente aplica la rúbrica analítica activa y registra al menos <strong>11,2/16 (70% nominal)</strong>; dada la escala discreta actual, la primera suma alcanzable aprobatoria es 12/16 (75%). Enviar el texto no completa el requisito. La rúbrica y el umbral requieren ratificación formal de la autoridad académica; no son una validación externa del MCER.</p>'
        );
    } else {
        mtrace('udo: HOLD REVIEW — existing Writing intro preserved for historical learner evidence: ' . $idnumber);
    }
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

    // Establish controlled exam defaults only before first use. Never rewrite historical
    // attempt/review settings after a learner has an attempt; reconcile them via a controlled migration.
    $existingattempts = $DB->count_records('quiz_attempts', ['quiz' => $quiz->id]);
    $historicalevidence = function_exists('udo_english_a1_cm_has_historical_evidence')
        ? udo_english_a1_cm_has_historical_evidence($cm)
        : ($DB->record_exists('course_modules_completion', ['coursemoduleid' => (int)$cm->id])
            || $DB->record_exists('course_completions', ['course' => (int)$course->id]));
    if ($historicalevidence && $existingattempts === 0) {
        $existingattempts = 1; // Sentinel: retain attempt/review policy after historic completion.
    }
    $attemptlimitbefore = (int)$quiz->attempts;
    if ($existingattempts === 0) {
        $quiz->attempts = 1;
        $quiz->grademethod = QUIZ_GRADEHIGHEST;
        $quiz->preferredbehaviour = 'deferredfeedback';
        $quiz->shuffleanswers = 1;
        $quiz->completionminattempts = 0;
        $quiz->completionattemptsexhausted = 0;
        foreach (['attempt', 'correctness', 'marks', 'specificfeedback', 'generalfeedback',
            'rightanswer', 'overallfeedback'] as $reviewfield) {
            foreach (['during', 'immediately', 'open', 'closed'] as $when) {
                $field = $reviewfield . $when;
                if (property_exists($quiz, $field)) {
                    $quiz->{$field} = 0;
                }
            }
        }
    }
    $quiz->timemodified = time();
    $DB->update_record('quiz', $quiz);
    $quizcheck = $DB->get_record('quiz', ['id' => $quiz->id], 'id,attempts', MUST_EXIST);
    if ($existingattempts > 0 && (int)$quizcheck->attempts !== $attemptlimitbefore) {
        throw new coding_exception('The historical attempt policy was changed on an already-used capstone quiz: ' . $idnumber);
    }
    if ($existingattempts > 0) {
        $configbefore = (object)[
            'grademethod' => $quiz->grademethod,
            'preferredbehaviour' => $quiz->preferredbehaviour,
            'shuffleanswers' => $quiz->shuffleanswers,
            'completionminattempts' => $quiz->completionminattempts,
            'completionattemptsexhausted' => $quiz->completionattemptsexhausted,
        ];
        $configafter = $DB->get_record('quiz', ['id' => $quiz->id],
            'id,grademethod,preferredbehaviour,shuffleanswers,completionminattempts,completionattemptsexhausted', MUST_EXIST);
        foreach ((array)$configbefore as $field => $value) {
            if ((string)$configafter->{$field} !== (string)$value) {
                throw new coding_exception('The historical capstone attempt/review configuration was changed: ' . $idnumber . ' / ' . $field);
            }
        }
    }

    if ($existingattempts === 0) {
        umi_english_quality_append_intro(
            'quiz', (int)$quiz->id, '<!-- UMI_CAPSTONE_CONTROL_V1 -->',
            '<p><strong>Evaluación de logro:</strong> umbral provisional de 75/100 en el componente objetivo, además de aprobación independiente de Writing y Speaking con evaluación docente. La prueba debe administrarse bajo supervisión, con identidad comprobada y condiciones equivalentes. Moodle no verifica por sí solo la identidad ni la competencia MCER. La política de intentos, recuperación y apelación requiere aprobación institucional.</p><p>Los audios sintéticos de práctica no constituyen por sí solos materiales de examen auditivo estandarizados ni validados externamente.</p>'
        );
    } else {
        mtrace('udo: HOLD REVIEW — capstone intro preserved because learner attempts already exist: ' . $idnumber);
    }
    umi_english_quality_ensure_criterion($course, $cm);
    $criteria[] = (int)$cm->id;
}

function umi_english_quality_set_submission_config(
    int $assignmentid,
    string $plugin,
    string $name,
    string $value
): void {
    global $DB;

    $params = [
        'assignment' => $assignmentid,
        'subtype' => 'assignsubmission',
        'plugin' => $plugin,
        'name' => $name,
    ];
    $record = $DB->get_record('assign_plugin_config', $params, '*', IGNORE_MISSING);
    if ($record) {
        if ((string)$record->value !== $value) {
            $record->value = $value;
            $DB->update_record('assign_plugin_config', $record);
        }
    } else {
        $record = (object)$params;
        $record->value = $value;
        $DB->insert_record('assign_plugin_config', $record);
    }
}

/** Require a teacher-awarded pass in final Writing or asynchronous audio Speaking. */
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

    $voiceupload = ($type === 'speaking');
    $assignmenthistory = function_exists('udo_english_a1_cm_has_historical_evidence')
        ? udo_english_a1_cm_has_historical_evidence($cm)
        : ($DB->record_exists('assign_submission', ['assignment' => $assignment->id])
            || $DB->record_exists('assign_grades', ['assignment' => $assignment->id])
            || $DB->record_exists('course_modules_completion', ['coursemoduleid' => (int)$cm->id])
            || $DB->record_exists('course_completions', ['course' => (int)$course->id])
            || $controller->has_active_instances());
    $historicalsettings = (object)[
        'grade' => (float)$assignment->grade,
        'completionsubmit' => (int)$assignment->completionsubmit,
        'nosubmissions' => (int)$assignment->nosubmissions,
    ];

    if (!$assignmenthistory) {
        $speakingfilesize = $voiceupload ? udo_english_a1_speaking_file_limit_bytes($course) : 0;
        $assignment->grade = 16;
        $assignment->nosubmissions = 0;
        $assignment->completionsubmit = 0;
        $assignment->timemodified = time();
        $DB->update_record('assign', $assignment);

        umi_english_quality_set_submission_config((int)$assignment->id, 'onlinetext', 'enabled', $type === 'writing' ? '1' : '0');
        umi_english_quality_set_submission_config((int)$assignment->id, 'file', 'enabled', $voiceupload ? '1' : '0');
        if ($voiceupload) {
            umi_english_quality_set_submission_config((int)$assignment->id, 'file', 'maxfilesubmissions', '1');
            umi_english_quality_set_submission_config((int)$assignment->id, 'file', 'maxsubmissionsizebytes', (string)$speakingfilesize);
            umi_english_quality_set_submission_config((int)$assignment->id, 'file', 'filetypeslist', '.mp3,.m4a,.ogg');

            $fileenabled = $DB->get_field('assign_plugin_config', 'value', [
                'assignment' => $assignment->id, 'subtype' => 'assignsubmission',
                'plugin' => 'file', 'name' => 'enabled',
            ], IGNORE_MISSING);
            $maxfiles = $DB->get_field('assign_plugin_config', 'value', [
                'assignment' => $assignment->id, 'subtype' => 'assignsubmission',
                'plugin' => 'file', 'name' => 'maxfilesubmissions',
            ], IGNORE_MISSING);
            $filetypes = $DB->get_field('assign_plugin_config', 'value', [
                'assignment' => $assignment->id, 'subtype' => 'assignsubmission',
                'plugin' => 'file', 'name' => 'filetypeslist',
            ], IGNORE_MISSING);
            $maxsize = $DB->get_field('assign_plugin_config', 'value', [
                'assignment' => $assignment->id, 'subtype' => 'assignsubmission',
                'plugin' => 'file', 'name' => 'maxsubmissionsizebytes',
            ], IGNORE_MISSING);
            if ((int)$assignment->nosubmissions !== 0 || (string)$fileenabled !== '1'
                || (string)$maxfiles !== '1' || (string)$filetypes !== '.mp3,.m4a,.ogg'
                || (string)$maxsize !== (string)$speakingfilesize) {
                throw new coding_exception('Asynchronous Speaking audio submission is not configured correctly for ' . $idnumber . '.');
            }
        }
    } else {
        // A used assignment may still be a live oral assessment. Preserve its instructions,
        // submission mode, grade scale and completion policy; only a versioned replacement
        // may move that cohort to asynchronous audio.
        mtrace('udo: HOLD REVIEW — ' . $idnumber . ' has historical submissions/grades; task modality and all grading settings preserved.');
    }

    $assignmentcheck = $DB->get_record('assign', ['id' => $assignment->id],
        'id,grade,completionsubmit,nosubmissions', MUST_EXIST);
    if (!$assignmenthistory && ((float)$assignmentcheck->grade !== 16.0
            || (int)$assignmentcheck->completionsubmit !== 0
            || (int)$assignmentcheck->nosubmissions !== 0)) {
        throw new coding_exception('New final skill assignment is not configured for grade-based completion: ' . $idnumber);
    }
    if ($assignmenthistory && ((float)$assignmentcheck->grade !== $historicalsettings->grade
            || (int)$assignmentcheck->completionsubmit !== $historicalsettings->completionsubmit
            || (int)$assignmentcheck->nosubmissions !== $historicalsettings->nosubmissions)) {
        throw new coding_exception('Historical final skill grade/submission settings changed during redeployment: ' . $idnumber);
    }

    umi_english_quality_set_grade_completion($course, $cm, 'assign', (int)$assignment->id, 16.0, 11.2, $idnumber);

    if (!$assignmenthistory) {
        $extra = $voiceupload
            ? '<p><strong>Evidencia oral asincrónica:</strong> el estudiante entrega un único archivo de audio MP3, M4A u OGG con un límite máximo de Moodle no superior a 10 MiB. No se aceptan videos, transcripciones ni textos preparados como sustituto del habla. El docente escucha el archivo y aplica la rúbrica activa en Moodle; la entrega por sí sola no completa el requisito. No se requiere clase ni sesión en directo. El estudiante puede usar nombres y datos ficticios y no debe incluir información sensible.</p>'
            : '<p><strong>Evidencia escrita:</strong> el estudiante entrega una producción original; el docente aplica la rúbrica activa, registra la calificación y proporciona retroalimentación. Una entrega sin calificación aprobatoria no completa el requisito.</p>';
        umi_english_quality_append_intro(
            'assign', (int)$assignment->id, '<!-- UMI_FINAL_SKILL_GATE_V1 -->',
            '<h3>Condición de aprobación</h3><p>Se exige una calificación docente mínima de <strong>11,2/16 (70% nominal)</strong> en la rúbrica activa; con niveles enteros, la primera suma aprobatoria alcanzable es 12/16 (75%). El docente debe registrar la decisión y retroalimentación. Este umbral procede del currículo fuente y requiere ratificación académica institucional.</p>' . $extra
        );
    } else {
        umi_english_quality_append_intro(
            'assign', (int)$assignment->id, '<!-- UMI_FINAL_SKILL_HISTORIC_HOLD_V1 -->',
            '<p><strong>Actividad histórica protegida:</strong> Moodle conserva la modalidad, instrucciones, escala y regla de finalización con las que se recogió esta evidencia. No se cambia retrospectivamente a carga de audio. Coordinación académica debe revisar la equivalencia de esta evidencia antes de autorizar la aprobación final.</p>'
        );
    }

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

/** Run after all six course builders and the gated certificate activity builder. */
/**
 * Fail closed: block new certificate issuance when any required activity is not
 * configured with the approved technical gate. This routine never re-enables a
 * certificate that was previously held; institutional release remains a manual act.
 *
 * @param stdClass $course
 * @param string $level
 * @return array{held: bool, reasons: array}
 */
function umi_english_quality_apply_certificate_release_hold(stdClass $course, string $level): array {
    global $CFG, $DB;

    require_once($CFG->libdir . '/gradelib.php');
    require_once($CFG->dirroot . '/completion/criteria/completion_criteria_activity.php');
    require_once($CFG->dirroot . '/grade/grading/lib.php');
    require_once($CFG->dirroot . '/grade/grading/form/rubric/lib.php');

    $reasons = [];

    // A1's legacy unit Speaking uploads may carry historic recordings/grades.
    // Preserve those records rather than disabling them in place, but do not
    // release a certificate while an old voice-upload route remains active.
    if ($level === 'A1') {
        for ($unit = 1; $unit <= 6; $unit++) {
            $legacyidnumber = 'UDO-ENG-A1-U' . sprintf('%02d', $unit) . '-SPEAKING';
            $legacycm = $DB->get_record('course_modules', [
                'course' => (int)$course->id,
                'idnumber' => $legacyidnumber,
            ], '*', IGNORE_MISSING);
            if (!$legacycm) {
                continue;
            }
            $legacymodname = $DB->get_field('modules', 'name', ['id' => (int)$legacycm->module], IGNORE_MISSING);
            if ($legacymodname !== 'assign') {
                continue;
            }
            $legacyassignment = $DB->get_record('assign', ['id' => (int)$legacycm->instance],
                'id,nosubmissions', IGNORE_MISSING);
            $legacyfileenabled = $DB->get_field('assign_plugin_config', 'value', [
                'assignment' => (int)$legacycm->instance,
                'subtype' => 'assignsubmission',
                'plugin' => 'file',
                'name' => 'enabled',
            ], IGNORE_MISSING);
            if ($legacyassignment
                    && (int)$legacyassignment->nosubmissions === 0
                    && (string)$legacyfileenabled === '1') {
                $reasons[] = 'Legacy Speaking upload remains active and needs a cohort-preserving migration: ' . $legacyidnumber;
            }
        }
    }

    if (!function_exists('umi_english_certificate_required_activity_ids')) {
        $reasons[] = 'Certificate prerequisite map is not loaded.';
    } else {
        $requiredids = umi_english_certificate_required_activity_ids($level);
        foreach ($requiredids as $idnumber) {
            $cm = $DB->get_record('course_modules', [
                'course' => (int)$course->id,
                'idnumber' => $idnumber,
            ], '*', IGNORE_MISSING);
            if (!$cm) {
                $reasons[] = 'Missing required activity ' . $idnumber;
                continue;
            }

            $criterion = \completion_criteria_activity::fetch([
                'course' => (int)$course->id,
                'moduleinstance' => (int)$cm->id,
            ]);
            if (!$criterion) {
                $reasons[] = 'Missing course-completion criterion for ' . $idnumber;
            }
            if ((int)$cm->completion !== COMPLETION_TRACKING_AUTOMATIC) {
                $reasons[] = 'Activity is not on automatic completion for ' . $idnumber;
            }

            $modulename = $DB->get_field('modules', 'name', ['id' => (int)$cm->module], IGNORE_MISSING);
            if ($modulename === 'page') {
                if ((int)$cm->completionview !== 1) {
                    $reasons[] = 'Lesson page does not require a recorded view: ' . $idnumber;
                }
                continue;
            }

            if ($modulename === 'quiz') {
                $quiz = $DB->get_record('quiz', ['id' => (int)$cm->instance], '*', IGNORE_MISSING);
                $gradeitem = \grade_item::fetch([
                    'itemtype' => 'mod',
                    'itemmodule' => 'quiz',
                    'iteminstance' => (int)$cm->instance,
                    'itemnumber' => 0,
                ]);
                $expectedpass = str_contains($idnumber, '-Q-U') ? 70.0 : 75.0;
                if (!$quiz || !$gradeitem
                    || abs((float)$gradeitem->grademax - 100.0) > 0.001
                    || abs((float)$gradeitem->gradepass - $expectedpass) > 0.001
                    || $cm->completiongradeitemnumber === null
                    || (int)$cm->completiongradeitemnumber !== 0
                    || (int)$cm->completionpassgrade !== 1) {
                    $reasons[] = 'Quiz pass-grade/completion gate is not aligned for ' . $idnumber;
                }
                if ($quiz && str_contains($idnumber, 'Q-ACHIEVEMENT')) {
                    if ((int)$quiz->attempts !== 1
                        || (string)$quiz->preferredbehaviour !== 'deferredfeedback') {
                        $reasons[] = 'Final objective exam attempt/review policy requires reconciliation for ' . $idnumber;
                    }
                }
                continue;
            }

            if ($modulename === 'assign') {
                $assignment = $DB->get_record('assign', ['id' => (int)$cm->instance], '*', IGNORE_MISSING);
                $gradeitem = \grade_item::fetch([
                    'itemtype' => 'mod',
                    'itemmodule' => 'assign',
                    'iteminstance' => (int)$cm->instance,
                    'itemnumber' => 0,
                ]);
                if (!$assignment || !$gradeitem
                    || abs((float)$assignment->grade - 16.0) > 0.001
                    || abs((float)$gradeitem->grademax - 16.0) > 0.001
                    || abs((float)$gradeitem->gradepass - 11.2) > 0.001
                    || (int)$assignment->completionsubmit !== 0
                    || $cm->completiongradeitemnumber === null
                    || (int)$cm->completiongradeitemnumber !== 0
                    || (int)$cm->completionpassgrade !== 1) {
                    $reasons[] = 'Teacher-graded open-task gate is not aligned for ' . $idnumber;
                }

                $manager = get_grading_manager(context_module::instance((int)$cm->id), 'mod_assign', 'submissions');
                $controller = $manager->get_controller('rubric');
                if (!$controller || !$controller->get_definition(true)) {
                    $reasons[] = 'Active analytic rubric is missing for ' . $idnumber;
                }

                if (str_contains($idnumber, 'FINAL-SPEAKING')) {
                    $historical = function_exists('udo_english_a1_cm_has_historical_evidence')
                        ? udo_english_a1_cm_has_historical_evidence($cm)
                        : ($DB->record_exists('assign_submission', ['assignment' => (int)$cm->instance])
                            || $DB->record_exists('assign_grades', ['assignment' => (int)$cm->instance]));
                    if (!$historical) {
                        $fileenabled = $DB->get_field('assign_plugin_config', 'value', [
                            'assignment' => (int)$cm->instance,
                            'subtype' => 'assignsubmission',
                            'plugin' => 'file',
                            'name' => 'enabled',
                        ], IGNORE_MISSING);
                        $maxfiles = $DB->get_field('assign_plugin_config', 'value', [
                            'assignment' => (int)$cm->instance,
                            'subtype' => 'assignsubmission',
                            'plugin' => 'file',
                            'name' => 'maxfilesubmissions',
                        ], IGNORE_MISSING);
                        $filetypes = $DB->get_field('assign_plugin_config', 'value', [
                            'assignment' => (int)$cm->instance,
                            'subtype' => 'assignsubmission',
                            'plugin' => 'file',
                            'name' => 'filetypeslist',
                        ], IGNORE_MISSING);
                        $maxsize = $DB->get_field('assign_plugin_config', 'value', [
                            'assignment' => (int)$cm->instance,
                            'subtype' => 'assignsubmission',
                            'plugin' => 'file',
                            'name' => 'maxsubmissionsizebytes',
                        ], IGNORE_MISSING);
                        if ((int)$assignment->nosubmissions !== 0
                            || (string)$fileenabled !== '1'
                            || (string)$maxfiles !== '1'
                            || (string)$filetypes !== '.mp3,.m4a,.ogg'
                            || (int)$maxsize <= 0
                            || (int)$maxsize > 10 * 1024 * 1024) {
                            $reasons[] = 'New-cohort Speaking audio submission is not configured correctly for ' . $idnumber;
                        }
                    }
                }
                continue;
            }

            $reasons[] = 'Unsupported certificate prerequisite activity type for ' . $idnumber;
        }
    }

    // Validate the internal academic sign-off independently of learner-facing prerequisites.
    $approvalidnumber = 'UDO-ENG-' . $level . '-CERT-APPROVAL';
    $approvalcm = $DB->get_record('course_modules', [
        'course' => (int)$course->id,
        'idnumber' => $approvalidnumber,
    ], '*', IGNORE_MISSING);
    $assignmoduleid = $DB->get_field('modules', 'id', ['name' => 'assign'], IGNORE_MISSING);
    if (!$approvalcm || !$assignmoduleid || (int)$approvalcm->module !== (int)$assignmoduleid) {
        $reasons[] = 'Missing or invalid academic sign-off activity ' . $approvalidnumber;
    } else {
        $approval = $DB->get_record('assign', ['id' => (int)$approvalcm->instance], '*', IGNORE_MISSING);
        $approvalcriterion = \completion_criteria_activity::fetch([
            'course' => (int)$course->id,
            'moduleinstance' => (int)$approvalcm->id,
        ]);
        $approvalgradeitem = $approval
            ? \grade_item::fetch([
                'itemtype' => 'mod',
                'itemmodule' => 'assign',
                'iteminstance' => (int)$approval->id,
                'itemnumber' => 0,
            ])
            : null;
        $approvalchecklistready = $approval
            && str_contains((string)$approval->intro, 'NO APROBAR:')
            && str_contains((string)$approval->intro, 'grabación fuente validada')
            && str_contains((string)$approval->intro, 'interacción oral real')
            && str_contains((string)$approval->intro, 'banco fuente')
            && str_contains((string)$approval->intro, 'ponderación y el umbral global')
            && str_contains((string)$approval->intro, 'configuración histórica del libro de calificaciones')
            && str_contains((string)$approval->intro, 'sigue sin conciliarse')
            && str_contains((string)$approval->intro, '17 puntos');
        if (!$approval
            || !$approvalcriterion
            || (int)$approvalcm->completion !== COMPLETION_TRACKING_AUTOMATIC
            || $approvalcm->completiongradeitemnumber === null
            || (int)$approvalcm->completiongradeitemnumber !== 0
            || (int)$approvalcm->completionpassgrade !== 1
            || (int)$approvalcm->visible !== 0
            || (int)$approvalcm->visibleoncoursepage !== 1
            || !$approvalgradeitem
            || abs((float)$approvalgradeitem->grademax - 100.0) > 0.001
            || abs((float)$approvalgradeitem->gradepass - 100.0) > 0.001
            || (float)$approvalgradeitem->aggregationcoef !== 0.0
            || (float)$approvalgradeitem->aggregationcoef2 !== 0.0
            || (int)$approvalgradeitem->weightoverride !== 1
            || (int)$approvalgradeitem->hidden === 0
            || !$approvalchecklistready) {
            $reasons[] = 'Academic sign-off gate is missing or not protected for ' . $approvalidnumber;
        }
    }

    // Scope this release switch to the exact UDO certificate activity. Do not hold
    // unrelated CustomCert activities that may also exist in the same course.
    $certificateidnumber = 'UDO-ENG-' . $level . '-CERT';
    $certcm = $DB->get_record('course_modules', [
        'course' => (int)$course->id,
        'idnumber' => $certificateidnumber,
    ], 'id,course,module,instance', IGNORE_MISSING);
    $customcertmoduleid = $DB->get_field('modules', 'id', ['name' => 'customcert'], IGNORE_MISSING);
    $certificate = null;
    if ($certcm && $customcertmoduleid && (int)$certcm->module === (int)$customcertmoduleid) {
        $certificate = $DB->get_record('customcert', [
            'id' => (int)$certcm->instance,
            'course' => (int)$course->id,
        ], '*', IGNORE_MISSING);
    }
    if (!$certificate) {
        $reasons[] = 'Missing UDO Custom Certificate activity ' . $certificateidnumber;
    }

    $held = !empty($reasons);
    if ($held) {
        if ($certificate && (int)$certificate->issueautomatically !== 0) {
            $certificate->issueautomatically = 0;
            $DB->update_record('customcert', $certificate);
        }
        mtrace('udo: CERTIFICATE RELEASE HOLD — ' . $level . ': ' . implode(' | ', $reasons));
    } else if ((int)$certificate->issueautomatically === 0) {
        mtrace('udo: CERTIFICATE RELEASE HOLD REMAINS — ' . $level . ': automatic issuance is disabled pending an explicit institutional release.');
    }

    return ['held' => $held, 'reasons' => $reasons];
}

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
            $pageidnumber = 'UDO-ENG-' . $level . '-U' . sprintf('%02d', $unit);
            $lessoncm = $DB->get_record('course_modules', [
                'course' => $course->id,
                'idnumber' => $pageidnumber,
            ], '*', MUST_EXIST);
            $lessonhistory = function_exists('udo_english_a1_open_course_has_historical_evidence')
                ? udo_english_a1_open_course_has_historical_evidence($course)
                : ($DB->record_exists('course_modules_completion', ['coursemoduleid' => (int)$lessoncm->id])
                    || $DB->record_exists('course_modules_viewed', ['coursemoduleid' => (int)$lessoncm->id])
                    || $DB->record_exists('course_completions', ['course' => (int)$course->id]));
            if ((int)$lessoncm->completion !== COMPLETION_TRACKING_AUTOMATIC
                || (int)$lessoncm->completionview !== 1) {
                if ($lessonhistory) {
                    mtrace('udo: HOLD REVIEW — lesson view tracking policy preserved because learner completion history exists: ' . $pageidnumber);
                } else {
                    $DB->set_field('course_modules', 'completion', COMPLETION_TRACKING_AUTOMATIC, ['id' => (int)$lessoncm->id]);
                    $DB->set_field('course_modules', 'completionview', 1, ['id' => (int)$lessoncm->id]);
                    $lessoncm->completion = COMPLETION_TRACKING_AUTOMATIC;
                    $lessoncm->completionview = 1;
                }
            }
            umi_english_quality_ensure_criterion($course, $lessoncm);
            $requiredcmids[] = (int)$lessoncm->id;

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
            $practicehistory = function_exists('udo_english_a1_open_course_has_historical_evidence')
                ? udo_english_a1_open_course_has_historical_evidence($course)
                : ($DB->count_records('quiz_attempts', ['quiz' => $practicequiz->id]) > 0
                    || $DB->record_exists('course_modules_completion', ['coursemoduleid' => (int)$practicecm->id])
                    || $DB->record_exists('course_modules_viewed', ['coursemoduleid' => (int)$practicecm->id])
                    || $DB->record_exists('course_completions', ['course' => (int)$course->id]));
            if (!$practicehistory) {
                $practicequiz->attempts = 0;
                $DB->update_record('quiz', $practicequiz);
                umi_english_quality_append_intro(
                    'quiz', (int)$practicequiz->id, '<!-- UMI_A1_REVISION_GATE_V1 -->',
                    '<p>Este cuestionario integrador es práctica de repaso. Su referencia curricular para completar es 75/100 y permite intentos ilimitados. No sustituye el examen de logro final ni demuestra por sí solo las cuatro destrezas.</p>'
                );
            } else {
                mtrace('udo: HOLD REVIEW — A1 integrated practice attempt policy and intro preserved because historical attempts exist.');
            }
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
        $approvalhistory = $DB->record_exists('assign_submission', ['assignment' => $approval->id])
            || $DB->record_exists('assign_grades', ['assignment' => $approval->id])
            || $DB->record_exists('course_modules_completion', ['coursemoduleid' => (int)$approvalcm->id])
            || $DB->record_exists('course_completions', ['course' => (int)$course->id]);
        $checklistready = str_contains((string)$approval->intro, 'NO APROBAR:')
            && str_contains((string)$approval->intro, 'grabación fuente validada')
            && str_contains((string)$approval->intro, 'interacción oral real')
            && str_contains((string)$approval->intro, 'banco fuente')
            && str_contains((string)$approval->intro, 'ponderación y el umbral global')
            && str_contains((string)$approval->intro, 'configuración histórica del libro de calificaciones')
            && str_contains((string)$approval->intro, 'sigue sin conciliarse')
            && str_contains((string)$approval->intro, '17 puntos');
        if (!$checklistready) {
            if ($approvalhistory) {
                mtrace('udo: HOLD REVIEW — historic academic approval checklist preserved; manual reconciliation required before sign-off in ' . $level . '.');
            } else {
                throw new coding_exception('Institutional certificate sign-off is missing the assessment-evidence checklist in ' . $level . '.');
            }
        }
        $approvalgrade = \grade_item::fetch([
            'itemtype' => 'mod', 'itemmodule' => 'assign',
            'iteminstance' => $approval->id, 'itemnumber' => 0,
        ]);
        $approvalgradevalid = $approvalgrade
            && abs((float)$approvalgrade->gradepass - 100.0) <= 0.001
            && (float)$approvalgrade->aggregationcoef === 0.0
            && (int)$approvalgrade->weightoverride === 1
            && (int)$approvalgrade->hidden !== 0;
        if (!$approvalgradevalid) {
            if ($approvalhistory) {
                mtrace('udo: HOLD REVIEW — historical academic approval grade/aggregation settings preserved; review before certificate issuance in ' . $level . '.');
            } else {
                throw new coding_exception('Manual academic sign-off is not protected from student totals in ' . $level . '.');
            }
        }
        umi_english_quality_ensure_criterion($course, $approvalcm);

        $coursecompletionhistory = function_exists('udo_english_a1_open_course_has_historical_evidence')
            ? udo_english_a1_open_course_has_historical_evidence($course)
            : ($DB->record_exists('course_completions', ['course' => $course->id])
                || $DB->record_exists_select(
                    'course_modules_completion',
                    'coursemoduleid IN (SELECT id FROM {course_modules} WHERE course = :courseid)',
                    ['courseid' => $course->id]
                )
                || $DB->record_exists_select(
                    'course_modules_viewed',
                    'coursemoduleid IN (SELECT id FROM {course_modules} WHERE course = :courseid)',
                    ['courseid' => $course->id]
                ));
        if (!$coursecompletionhistory) {
            $aggregation = new \completion_aggregation(['course' => $course->id, 'criteriatype' => null]);
            $aggregation->setMethod(COMPLETION_AGGREGATION_ALL);
            $aggregation->save();
            $activityaggregation = new \completion_aggregation([
                'course' => $course->id,
                'criteriatype' => COMPLETION_CRITERIA_TYPE_ACTIVITY,
            ]);
            $activityaggregation->setMethod(COMPLETION_AGGREGATION_ALL);
            $activityaggregation->save();
        } else {
            mtrace('udo: HOLD REVIEW — course completion aggregation preserved because learner completion records already exist in ' . $level . '.');
        }

        $releasegate = umi_english_quality_apply_certificate_release_hold($course, $level);
        rebuild_course_cache($course->id, true);
        $completionstatus = $coursecompletionhistory
            ? 'historic course completion aggregation preserved'
            : 'course completion=ALL';
        mtrace('umi: assessment quality gates enforced; level=' . $level
            . '; grade-based components=' . count($requiredcmids)
            . '; hidden academic sign-off=' . $approvalcm->id
            . '; unit quiz pass=70%; level objective pass=75%; open-task configured threshold=11.2/16 (70% nominal; first attainable pass=12/16, 75%); final attempts='
            . ($approvalhistory ? 'historic course activity policy preserved' : 'new-cohort one-attempt default')
            . '; ' . $completionstatus
            . '; certificate release=' . ($releasegate['held'] ? 'BLOCKED' : 'technical gates passed; institutional release still required') . '.');
    }

    $b2result = umi_english_quality_fix_b2_ambiguous_item();
    mtrace('umi: B2 item QA: ' . $b2result);
    mtrace('umi: six-level technical gates configured; legal registration, policy ratification, validated MCER exams, staff authorization and live learner/teacher QA remain separate release conditions.');
}
