<?php
// Add the A1 level-achievement instrument from the source curriculum.
// This is a formative pilot: objective results are recorded, Writing is
// graded in Moodle, and Speaking is observed live by a teacher. No voice
// recordings are collected and this builder does not issue certificates.

function udo_english_a1_final_skill_questions(): array {
    return [
        // Listening Q01-Q05: five questions based on the source phone-call dialogue.
        ["What time do Jon and Carla plan to meet?", ["9:30", "10:00", "10:30", "11:30"], 2, "Half past ten means 10:30."],
        ["Where is Café Sol?", ["next to the library", "next to library"], 0, "Jon says: It is next to the library.", "shortanswer"],
        ["A coffee costs $______.", ["3", "three"], 0, "Jon says that a coffee is three dollars.", "shortanswer"],
        ["Carla can bring her sister.", [], 1, "Jon answers: Yes, of course.", "truefalse"],
        ["Who makes the call?", ["Carla", "Jon", "Carla's sister", "A teacher"], 1, "Jon introduces himself: It's Jon."],

        // Reading Q06-Q10: five questions based on the source message from Tom.
        ["Where is Tom from?", ["Leeds"], 0, "Tom writes: I am from Leeds.", "shortanswer"],
        ["Why does Tom write to Ana?", ["To invite her to lunch on Sunday", "To ask for directions", "To say he is ill", "To cancel a class"], 0, "Tom ends by inviting Ana to have lunch on Sunday."],
        ["Tom can swim.", [], 0, "Tom writes: I can't swim.", "truefalse"],
        ["Tom has two sisters.", ["True", "False", "Not Given"], 2, "The message gives no information about Tom's sisters."],
        ["What time does Tom get up?", ["6:00", "8:00", "9:00", "7:00"], 3, "Tom says: I get up at seven."],

        // Language Q11-Q15: five items covering the six A1 units.
        ["There ___ two banks near here.", ["are", "is", "am", "be"], 0, "Use are with a plural noun: There are two banks."],
        ["Can I ___ a coffee, please?", ["has", "to have", "have", "having"], 2, "After can, use the base form have."],
        ["She ___ (get up) at six.", ["gets up"], 0, "With she, use gets up in the present simple.", "shortanswer"],
        ["Put the words in the correct order: at / left / the corner / turn.", ["Turn left at the corner.", "Turn at left the corner.", "At the corner turn left.", "Left turn at the corner."], 0, "Use the imperative: turn + direction + place."],
        ["I ___ swim.", ["don't can", "no can", "not can", "can't"], 3, "The negative form of can is cannot or can't."]
    ];
}
function udo_english_a1_attach_final_quiz_audio(int $cmid, int $questionid): void {
    global $CFG, $DB;

    require_once($CFG->dirroot . '/lib/filelib.php');
    $context = context_module::instance($cmid);
    $filename = 'udo_a1_achievement_phone_call.mp3';
    $source = '/usr/local/share/udo-audio/' . $filename;

    if (!is_readable($source) || filesize($source) < 1000) {
        throw new moodle_exception('A1 achievement listening audio is missing or invalid: ' . $source);
    }

    $question = $DB->get_record('question', ['id' => $questionid], '*', MUST_EXIST);
    if (udo_english_a1_question_source_change_blocked(
        $cmid, $questionid, '<!-- UDO_A1_ACHIEVEMENT_LISTENING_AUDIO -->', 'A1 Listening audio')) {
        return;
    }
    $fs = get_file_storage();
    $stored = $fs->get_file($context->id, 'question', 'questiontext', $questionid, '/', $filename);
    if (!$stored) {
        $fs->create_file_from_pathname([
            'contextid' => $context->id,
            'component' => 'question',
            'filearea' => 'questiontext',
            'itemid' => $questionid,
            'filepath' => '/',
            'filename' => $filename,
        ], $source);
    }

    $marker = '<!-- UDO_A1_ACHIEVEMENT_LISTENING_AUDIO -->';
    if (!str_contains((string)$question->questiontext, $marker)) {
        $audiohtml = $marker
            . '<section class="udo-a1-achievement-listening">'
            . '<h3>Listening — listen to the phone call</h3>'
            . '<p>En una aplicación supervisada del ejercicio, escucha una sola vez. En este cuestionario de autoestudio puedes reproducir el audio de nuevo; Moodle no impide repetirlo.</p>'
            . '<audio controls preload="none" style="width:100%;max-width:640px">'
            . '<source src="@@PLUGINFILE@@/' . s($filename) . '" type="audio/mpeg">'
            . 'Tu navegador no admite audio HTML5. '
            . '<a href="@@PLUGINFILE@@/' . s($filename) . '">Abrir audio</a>.'
            . '</audio>'
            . '<p><small>Audio sintético en inglés estadounidense para práctica. No representa acentos variados ni una grabación de examen externo.</small></p>'
            . '</section><hr>';
        $question->questiontext = $audiohtml . (string)$question->questiontext;
        $question->questiontextformat = FORMAT_HTML;
        $DB->update_record('question', $question);
    }
}
function udo_english_a1_attach_final_reading_passage(int $cmid, int $questionid): void {
    global $DB;

    $question = $DB->get_record('question', ['id' => $questionid], '*', MUST_EXIST);
    $marker = '<!-- UDO_A1_ACHIEVEMENT_READING_PASSAGE -->';
    if (!str_contains((string)$question->questiontext, $marker)) {
        if (udo_english_a1_question_source_change_blocked($cmid, $questionid, $marker, 'A1 Reading passage')) {
            return;
        }
        $readinghtml = $marker
            . '<section class="udo-a1-achievement-reading">'
            . '<h3>Reading — A message from Tom</h3>'
            . '<blockquote><p>Hi Ana! I\'m Tom. I\'m 20 and I\'m from Leeds. I get up at seven and I study at university. At the weekend I play football and I like music. I can\'t swim, but I can cook. Do you want to have lunch on Sunday?</p></blockquote>'
            . '<p>Read the message and answer questions 6–10.</p>'
            . '</section><hr>';
        $question->questiontext = $readinghtml . (string)$question->questiontext;
        $question->questiontextformat = FORMAT_HTML;
        $DB->update_record('question', $question);
    }
}

function udo_english_a1_attach_final_language_heading(int $cmid, int $questionid): void {
    global $DB;

    $question = $DB->get_record('question', ['id' => $questionid], '*', MUST_EXIST);
    $marker = '<!-- UDO_A1_ACHIEVEMENT_LANGUAGE_SECTION -->';
    if (!str_contains((string)$question->questiontext, $marker)) {
        if (udo_english_a1_question_source_change_blocked($cmid, $questionid, $marker, 'A1 Language heading')) {
            return;
        }
        $heading = $marker
            . '<section class="udo-a1-achievement-language">'
            . '<h3>Language use — Grammar and everyday expressions</h3>'
            . '<p>Answer questions 11–15.</p>'
            . '</section><hr>';
        $question->questiontext = $heading . (string)$question->questiontext;
        $question->questiontextformat = FORMAT_HTML;
        $DB->update_record('question', $question);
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

function udo_english_a1_set_assignment_plugin_value(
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

function udo_english_a1_speaking_file_limit_bytes(stdClass $course): int {
    global $CFG;

    // Use a valid Moodle select option no larger than 10 MiB. Assignment submission
    // settings use the same get_max_upload_sizes() choices when teachers edit a task.
    $options = get_max_upload_sizes(
        (int)$CFG->maxbytes,
        (int)$course->maxbytes,
        (int)get_config('assignsubmission_file', 'maxbytes')
    );
    $allowed = [];
    foreach (array_keys($options) as $bytes) {
        $bytes = (int)$bytes;
        if ($bytes > 0 && $bytes <= 10 * 1024 * 1024) {
            $allowed[] = $bytes;
        }
    }
    if (!$allowed) {
        throw new coding_exception(
            'Moodle has no valid compressed-audio upload option at or below 10 MiB. '
            . 'Set a compatible site/course upload limit before enabling final Speaking submissions.'
        );
    }
    return max($allowed);
}

function udo_english_a1_ensure_final_skill_assignment(
    stdClass $course,
    int $section,
    string $type,
    string $idnumber,
    string $name,
    string $intro,
    string $level = 'A1'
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
    $voiceupload = ($type === 'speaking');
    $speakingfilesize = 0;
    $submissionsenabled = $onlinetext || $voiceupload;
    $created = false;

    if (!$cm) {
        $speakingfilesize = $voiceupload ? udo_english_a1_speaking_file_limit_bytes($course) : 0;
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
            'nosubmissions' => $submissionsenabled ? 0 : 1,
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
            'assignsubmission_file_enabled' => $voiceupload ? 1 : 0,
            'assignsubmission_file_maxfiles' => $voiceupload ? 1 : 0,
            'assignsubmission_file_maxsizebytes' => $speakingfilesize,
            'assignsubmission_file_filetypes' => $voiceupload ? '.mp3,.m4a,.ogg' : '',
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
            'completionpassgrade' => 1,
            // Completion is grade-based; an online submission alone is not a pass.
            'completionsubmit' => 0,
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
    $historicalevidence = udo_english_a1_cm_has_historical_evidence($cm);
    if ($voiceupload && !$historicalevidence && $speakingfilesize === 0) {
        $speakingfilesize = udo_english_a1_speaking_file_limit_bytes($course);
    }
    $changes = false;
    if (!$historicalevidence) {
        if ((string)$assignment->name !== $name) {
            $assignment->name = $name;
            $changes = true;
        }
        if ((string)$assignment->intro !== $intro || (int)$assignment->introformat !== FORMAT_HTML) {
            $assignment->intro = $intro;
            $assignment->introformat = FORMAT_HTML;
            $changes = true;
        }
        if ((int)$assignment->nosubmissions !== ($submissionsenabled ? 0 : 1)) {
            $assignment->nosubmissions = $submissionsenabled ? 0 : 1;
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
        udo_english_a1_set_assignment_plugin((int)$assignment->id, 'file', $voiceupload);
        if ($voiceupload) {
            udo_english_a1_set_assignment_plugin_value((int)$assignment->id, 'file', 'maxfilesubmissions', '1');
            udo_english_a1_set_assignment_plugin_value((int)$assignment->id, 'file', 'maxsubmissionsizebytes', (string)$speakingfilesize);
            udo_english_a1_set_assignment_plugin_value((int)$assignment->id, 'file', 'filetypeslist', '.mp3,.m4a,.ogg');
        }
    } else if ((string)$assignment->name !== $name || (string)$assignment->intro !== $intro) {
        // Keep the task wording attached to historical submissions/grades. The academic
        // sign-off checklist will hold the certificate until any source-task mismatch
        // has been reviewed and reconciled without rewriting learner evidence.
        mtrace('udo: ' . $idnumber . ' has historical submission/grade evidence; task title and instructions preserved pending controlled academic migration.');
    }

    $historicalcompletion = (object)[
        'completion' => (int)$cm->completion,
        'completiongradeitemnumber' => $cm->completiongradeitemnumber,
        'completionpassgrade' => (int)$cm->completionpassgrade,
        'visible' => (int)$cm->visible,
        'visibleoncoursepage' => (int)$cm->visibleoncoursepage,
    ];
    if (!$historicalevidence) {
        $DB->set_field('course_modules', 'visible', 1, ['id' => $cm->id]);
        $DB->set_field('course_modules', 'visibleoncoursepage', 1, ['id' => $cm->id]);
        $DB->set_field('course_modules', 'completion', COMPLETION_TRACKING_AUTOMATIC, ['id' => $cm->id]);
        $DB->set_field('course_modules', 'completiongradeitemnumber', 0, ['id' => $cm->id]);
        $DB->set_field('course_modules', 'completionpassgrade', 1, ['id' => $cm->id]);
        if ((int)$assignment->completionsubmit !== 0) {
            $assignment->completionsubmit = 0;
            $assignment->timemodified = time();
            $DB->update_record('assign', $assignment);
        }
    } else {
        mtrace('udo: HOLD REVIEW — ' . $idnumber . ' has historical submissions/grades; completion settings preserved pending controlled reconciliation.');
    }
    require_once($CFG->libdir . '/gradelib.php');
    $gradeitem = \grade_item::fetch([
        'itemtype' => 'mod',
        'itemmodule' => 'assign',
        'iteminstance' => (int)$assignment->id,
        'itemnumber' => 0,
    ]);
    if (!$gradeitem) {
        throw new coding_exception('Missing final ' . $type . ' grade item for ' . $idnumber);
    }
    $historicalgradeitem = (object)[
        'grademax' => $gradeitem->grademax,
        'gradepass' => $gradeitem->gradepass,
    ];
    if (!$historicalevidence) {
        $gradeitem->grademax = 16;
        $gradeitem->gradepass = 11.2;
        $gradeitem->update('UMI curriculum-source open-task pass threshold; institutional ratification pending.');
    } else if (abs((float)$historicalgradeitem->grademax - 16.0) > 0.001
            || abs((float)$historicalgradeitem->gradepass - 11.2) > 0.001
            || (int)$assignment->completionsubmit !== 0
            || $historicalcompletion->completion !== COMPLETION_TRACKING_AUTOMATIC
            || (int)$historicalcompletion->completiongradeitemnumber !== 0
            || $historicalcompletion->completionpassgrade !== 1) {
        mtrace('udo: HOLD REVIEW — ' . $idnumber . ' historical grade scale/pass threshold/completion policy differs from current curriculum settings.');
    }
    $assignmentcheck = $DB->get_record('assign', ['id' => $assignment->id], 'id,completionsubmit', MUST_EXIST);
    $cmcheck = $DB->get_record('course_modules', ['id' => $cm->id],
        'id,completion,completiongradeitemnumber,completionpassgrade,visible,visibleoncoursepage', MUST_EXIST);
    $gradecheck = \grade_item::fetch([
        'itemtype' => 'mod', 'itemmodule' => 'assign',
        'iteminstance' => (int)$assignment->id, 'itemnumber' => 0,
    ]);
    if ($historicalevidence
        && ((int)$assignmentcheck->completionsubmit !== (int)$assignment->completionsubmit
            || (int)$cmcheck->completion !== $historicalcompletion->completion
            || (int)$cmcheck->completiongradeitemnumber !== (int)$historicalcompletion->completiongradeitemnumber
            || (int)$cmcheck->completionpassgrade !== $historicalcompletion->completionpassgrade
            || (int)$cmcheck->visible !== $historicalcompletion->visible
            || (int)$cmcheck->visibleoncoursepage !== $historicalcompletion->visibleoncoursepage
            || (string)$gradecheck->grademax !== (string)$historicalgradeitem->grademax
            || (string)$gradecheck->gradepass !== (string)$historicalgradeitem->gradepass)) {
        throw new coding_exception('Historical final skill grading/completion settings changed during redeployment: ' . $idnumber);
    }

    if (!$historicalevidence) {
        try {
            udo_english_a1_ensure_rubric((int)$cm->id, $type, 0, $level);
        } catch (Throwable $e) {
            mtrace('udo: A1 final ' . $type . ' rubric configuration failed: ' . $e->getMessage());
            throw $e;
        }
    } else {
        mtrace('udo: HOLD REVIEW — historical final ' . $type . ' rubric definition/IDs/grades preserved; no rubric migration applied; CMID=' . $cm->id);
    }

    rebuild_course_cache($course->id, true);
    return ['cmid' => (int)$cm->id, 'assignmentid' => (int)$assignment->id, 'created' => $created];
}

/**
 * Detect any learner/course activity history before altering course-completion rules.
 *
 * @param stdClass $cm Course module record with id and module fields.
 * @return bool
 */
function udo_english_a1_cm_has_historical_evidence(stdClass $cm): bool {
    global $CFG, $DB;

    $modulename = $DB->get_field('modules', 'name', ['id' => (int)$cm->module], IGNORE_MISSING);
    $activityevidence = false;
    if ($modulename === 'quiz') {
        $activityevidence = $DB->record_exists('quiz_attempts', ['quiz' => (int)$cm->instance]);
    } else if ($modulename === 'assign') {
        $activityevidence = $DB->record_exists('assign_submission', ['assignment' => (int)$cm->instance])
            || $DB->record_exists('assign_grades', ['assignment' => (int)$cm->instance]);
        if (!$activityevidence) {
            require_once($CFG->dirroot . '/grade/grading/lib.php');
            $manager = get_grading_manager(context_module::instance((int)$cm->id), 'mod_assign', 'submissions');
            $controller = $manager->get_controller('rubric');
            $activityevidence = $controller && $controller->has_active_instances();
        }
    }
    $gradeitem = $DB->get_record('grade_items', [
        'itemtype' => 'mod',
        'itemmodule' => $modulename,
        'iteminstance' => (int)$cm->instance,
        'itemnumber' => 0,
    ], 'id', IGNORE_MISSING);
    if ($gradeitem) {
        $activityevidence = $activityevidence || $DB->record_exists_select(
            'grade_grades',
            'itemid = :itemid AND (rawgrade IS NOT NULL OR finalgrade IS NOT NULL)',
            ['itemid' => (int)$gradeitem->id]
        );
    }
    return $activityevidence
        || $DB->record_exists('course_modules_completion', ['coursemoduleid' => (int)$cm->id])
        || $DB->record_exists('course_modules_viewed', ['coursemoduleid' => (int)$cm->id])
        || $DB->record_exists('course_completions', ['course' => (int)$cm->course]);
}

/**
 * Prevent in-place question edits when an activity/course has learner history.
 * A reviewed question-bank version migration is required for historical quizzes.
 */
function udo_english_a1_question_source_change_blocked(
    int $cmid,
    int $questionid,
    string $marker,
    string $label
): bool {
    global $DB;

    $cm = get_coursemodule_from_id('quiz', $cmid, 0, false, MUST_EXIST);
    if (!udo_english_a1_cm_has_historical_evidence($cm)) {
        return false;
    }

    $questiontext = (string)$DB->get_field('question', 'questiontext', ['id' => $questionid], MUST_EXIST);
    if (!str_contains($questiontext, $marker)) {
        mtrace('udo: HOLD REVIEW — historical question version retained; ' . $label
            . ' cannot be added in place; questionid=' . $questionid . '.');
    }
    return true;
}

function udo_english_a1_add_final_completion_criteria(stdClass $course, array $cmids): int {
    global $CFG, $DB;

    require_once($CFG->dirroot . '/completion/criteria/completion_criteria_activity.php');
    require_once($CFG->dirroot . '/completion/completion_aggregation.php');

    // Include all six lesson pages in the course's activity completion criteria.
    $courseprefix = (string)$course->idnumber . '-';
    for ($unit = 1; $unit <= 6; $unit++) {
        $pageidnumber = $courseprefix . 'U' . sprintf('%02d', $unit);
        $pagecm = $DB->get_record('course_modules', [
            'course' => $course->id,
            'idnumber' => $pageidnumber,
        ], 'id', MUST_EXIST);
        $cmids[] = (int)$pagecm->id;
    }

    $created = 0;
    $coursehistory = function_exists('udo_english_a1_open_course_has_historical_evidence')
        ? udo_english_a1_open_course_has_historical_evidence($course)
        : ($DB->record_exists('course_completions', ['course' => (int)$course->id])
            || $DB->record_exists_select(
                'course_modules_completion',
                'coursemoduleid IN (SELECT id FROM {course_modules} WHERE course = :courseid)',
                ['courseid' => (int)$course->id
            ]));
    foreach (array_values(array_unique(array_map('intval', $cmids))) as $cmid) {
        $cm = $DB->get_record('course_modules', [
            'id' => $cmid,
            'course' => $course->id,
        ], '*', IGNORE_MISSING);
        if (!$cm) {
            throw new coding_exception('Missing final assessment activity: ' . $cmid);
        }

        $criterion = completion_criteria_activity::fetch([
            'course' => $course->id,
            'moduleinstance' => $cmid,
        ]);
        if ($criterion) {
            continue;
        }

        // Adding a criterion to a used course can recalculate a learner's historical
        // completion status. Preserve existing course state and leave this item on hold.
        if ($coursehistory || udo_english_a1_cm_has_historical_evidence($cm)) {
            mtrace('udo: HOLD REVIEW — course completion criterion not added to used activity without an existing criterion; historical completion preserved; cmid=' . $cmid);
            continue;
        }

        if ((int)$cm->completion !== COMPLETION_TRACKING_AUTOMATIC) {
            throw new coding_exception('New final assessment activity does not track automatic completion: ' . $cmid);
        }

        $modulename = $DB->get_field('modules', 'name', ['id' => $cm->module], MUST_EXIST);
        $criterion = new completion_criteria_activity();
        $criterion->course = $course->id;
        $criterion->module = $modulename;
        $criterion->moduleinstance = $cmid;
        $criterion->insert();
        $created++;
    }

    if (!$coursehistory) {
        // Establish ALL only before learners have a recorded course/activity completion.
        $overall = new completion_aggregation(['course' => $course->id, 'criteriatype' => null]);
        $overall->setMethod(COMPLETION_AGGREGATION_ALL);
        $overall->save();
        $activity = new completion_aggregation([
            'course' => $course->id,
            'criteriatype' => COMPLETION_CRITERIA_TYPE_ACTIVITY,
        ]);
        $activity->setMethod(COMPLETION_AGGREGATION_ALL);
        $activity->save();
    } else {
        mtrace('udo: HOLD REVIEW — course completion aggregation preserved because existing learner completion records exist; courseid=' . $course->id);
    }

    rebuild_course_cache($course->id, true);
    return $created;
}
function udo_english_a1_verify_final_skill_assessment(
    stdClass $course,
    array $build,
    array $unitcmids,
    array $unitwritingcmids,
    int $practicefinalcmid
): array {
    global $CFG, $DB;

    require_once($CFG->dirroot . '/grade/grading/lib.php');
    require_once($CFG->dirroot . '/grade/grading/form/rubric/lib.php');
    require_once($CFG->dirroot . '/completion/criteria/completion_criteria_activity.php');

    $checks = [];
    $assert = static function(string $name, bool $passed) use (&$checks): void {
        $checks[$name] = $passed;
        if (!$passed) {
            throw new coding_exception('A1 final assessment integrity check failed: ' . $name);
        }
    };

    $quizcm = $DB->get_record('course_modules', [
        'id' => (int)$build['quizcmid'],
        'course' => $course->id,
    ], '*', MUST_EXIST);
    $quiz = $DB->get_record('quiz', ['id' => $quizcm->instance], '*', MUST_EXIST);
    $assert('A1 provisional objective practice has 15 questions', (int)$DB->count_records('quiz_slots', ['quizid' => $quiz->id]) === 15);
    $assert('A1 objective quiz is explicitly labelled provisional against the 40-item source blueprint',
        str_contains((string)$quiz->name, 'provisional')
        && str_contains((string)$quiz->intro, 'NO ES EL EXAMEN INTEGRADO FUENTE')
        && str_contains((string)$quiz->intro, '40 preguntas'));
    $historicalattempts = $DB->count_records('quiz_attempts', ['quiz' => $quiz->id]);
    $assert('A1 quiz uses the 20-minute source default before first attempt; historical timing is preserved',
        $historicalattempts > 0 || (int)$quiz->timelimit === 1200);
    $assert('A1 quiz uses one page before first attempt; historical pagination is preserved',
        $historicalattempts > 0 || (int)$quiz->questionsperpage === 0);
    $quizgrade = \grade_item::fetch([
        'itemtype' => 'mod',
        'itemmodule' => 'quiz',
        'iteminstance' => (int)$quiz->id,
        'itemnumber' => 0,
    ]);
    $assert('A1 controlled-attempt defaults are set before first use; historical policy is preserved',
        $historicalattempts > 0 || ((int)$quiz->attempts === 1 && (int)$quiz->completionminattempts === 0));
    $assert('final level exam requires a 75/100 passing grade', $quizgrade
        && abs((float)$quizgrade->gradepass - 75.0) < 0.001
        && (int)$quizcm->completiongradeitemnumber === 0
        && (int)$quizcm->completionpassgrade === 1);

    $question = static function(string $name) use ($DB, $build): stdClass {
        return $DB->get_record_sql(
            "SELECT q.*
               FROM {question} q
               JOIN {question_versions} qv ON qv.questionid = q.id
               JOIN {question_bank_entries} qbe ON qbe.id = qv.questionbankentryid
              WHERE qbe.questioncategoryid = :categoryid
                AND qv.version = 1
                AND q.name = :questionname",
            [
                'categoryid' => (int)$build['categoryid'],
                'questionname' => $name,
            ],
            MUST_EXIST
        );
    };

    $q01 = $question('UDO-ENG-A1-Q-ACHIEVEMENT_Q01');
    $q06 = $question('UDO-ENG-A1-Q-ACHIEVEMENT_Q06');
    $q11 = $question('UDO-ENG-A1-Q-ACHIEVEMENT_Q11');
    $fs = get_file_storage();
    $audio = $fs->get_file(
        context_module::instance((int)$build['quizcmid'])->id,
        'question',
        'questiontext',
        (int)$q01->id,
        '/',
        'udo_a1_achievement_phone_call.mp3'
    );
    $assert('Listening audio is attached to question 1', (bool)$audio && !$audio->is_directory());
    $assert('Reading passage is attached to question 6', str_contains((string)$q06->questiontext, 'UDO_A1_ACHIEVEMENT_READING_PASSAGE'));
    $assert('Language section is attached to question 11', str_contains((string)$q11->questiontext, 'UDO_A1_ACHIEVEMENT_LANGUAGE_SECTION'));
    $qtypes = $DB->get_records_sql(
        "SELECT q.qtype, COUNT(1) AS total
           FROM {question} q
           JOIN {question_versions} qv ON qv.questionid = q.id
           JOIN {question_bank_entries} qbe ON qbe.id = qv.questionbankentryid
          WHERE qbe.questioncategoryid = :categoryid
            AND qv.version = 1
          GROUP BY q.qtype",
        ['categoryid' => (int)$build['categoryid']]
    );
    $typed = [];
    foreach ($qtypes as $type) {
        $typed[$type->qtype] = (int)$type->total;
    }
    $assert('final quiz includes short-answer questions', !empty($typed['shortanswer']));
    $assert('final quiz includes true-false questions', !empty($typed['truefalse']));
    $assert('final quiz includes multiple-choice questions', !empty($typed['multichoice']));

    $writingcm = $DB->get_record('course_modules', [
        'id' => (int)$build['writingcmid'],
        'course' => $course->id,
    ], '*', MUST_EXIST);
    $writing = $DB->get_record('assign', ['id' => $writingcm->instance], '*', MUST_EXIST);
    $writingtext = $DB->get_field('assign_plugin_config', 'value', [
        'assignment' => $writing->id,
        'subtype' => 'assignsubmission',
        'plugin' => 'onlinetext',
        'name' => 'enabled',
    ], IGNORE_MISSING);
    $writingfile = $DB->get_field('assign_plugin_config', 'value', [
        'assignment' => $writing->id,
        'subtype' => 'assignsubmission',
        'plugin' => 'file',
        'name' => 'enabled',
    ], IGNORE_MISSING);
    $writinghistory = udo_english_a1_cm_has_historical_evidence($writingcm);
    $assert('final Writing accepts online text for new cohorts; historic task mode is preserved',
        $writinghistory || ((string)$writingtext === '1' && (string)$writingfile === '0'
            && (int)$writing->nosubmissions === 0));
    $writinggrade = \grade_item::fetch([
        'itemtype' => 'mod',
        'itemmodule' => 'assign',
        'iteminstance' => (int)$writing->id,
        'itemnumber' => 0,
    ]);
    $assert('final Writing has grade-based teacher approval for new cohorts; historical policy is preserved',
        $writinggrade && ($writinghistory
            || ((int)$writing->completionsubmit === 0
                && abs((float)$writinggrade->gradepass - 11.2) < 0.001
                && (int)$writingcm->completiongradeitemnumber === 0
                && (int)$writingcm->completionpassgrade === 1)));

    $speakingcm = $DB->get_record('course_modules', [
        'id' => (int)$build['speakingcmid'],
        'course' => $course->id,
    ], '*', MUST_EXIST);
    $speaking = $DB->get_record('assign', ['id' => $speakingcm->instance], '*', MUST_EXIST);
    $speakingtext = $DB->get_field('assign_plugin_config', 'value', [
        'assignment' => $speaking->id,
        'subtype' => 'assignsubmission',
        'plugin' => 'onlinetext',
        'name' => 'enabled',
    ], IGNORE_MISSING);
    $speakingfile = $DB->get_field('assign_plugin_config', 'value', [
        'assignment' => $speaking->id,
        'subtype' => 'assignsubmission',
        'plugin' => 'file',
        'name' => 'enabled',
    ], IGNORE_MISSING);
    $speakinghistory = udo_english_a1_cm_has_historical_evidence($speakingcm);
    $speakingfilecount = $DB->get_field('assign_plugin_config', 'value', [
        'assignment' => $speaking->id, 'subtype' => 'assignsubmission',
        'plugin' => 'file', 'name' => 'maxfilesubmissions',
    ], IGNORE_MISSING);
    $speakingfiletypes = $DB->get_field('assign_plugin_config', 'value', [
        'assignment' => $speaking->id, 'subtype' => 'assignsubmission',
        'plugin' => 'file', 'name' => 'filetypeslist',
    ], IGNORE_MISSING);
    $speakingfilesize = $DB->get_field('assign_plugin_config', 'value', [
        'assignment' => $speaking->id, 'subtype' => 'assignsubmission',
        'plugin' => 'file', 'name' => 'maxsubmissionsizebytes',
    ], IGNORE_MISSING);
    $asyncspeaking = (int)$speaking->nosubmissions === 0
        && (string)$speakingtext === '0'
        && (string)$speakingfile === '1'
        && (string)$speakingfilecount === '1'
        && (string)$speakingfiletypes === '.mp3,.m4a,.ogg'
        && (int)$speakingfilesize > 0
        && (int)$speakingfilesize <= 10 * 1024 * 1024;
    if (!$speakinghistory && $asyncspeaking) {
        $asyncspeaking = (string)$speakingfilesize === (string)udo_english_a1_speaking_file_limit_bytes($course);
    }
    $legacyspeaking = (int)$speaking->nosubmissions === 1
        && (string)$speakingtext === '0'
        && (string)$speakingfile === '0';
    $assert('New Speaking activities accept one audio file; historical tasks retain their prior modality',
        $speakinghistory ? ($asyncspeaking || $legacyspeaking) : $asyncspeaking);
    $speakinggrade = \grade_item::fetch([
        'itemtype' => 'mod',
        'itemmodule' => 'assign',
        'iteminstance' => (int)$speaking->id,
        'itemnumber' => 0,
    ]);
    $assert('New Speaking requires a 11.2/16 teacher pass; historical grading policy is preserved',
        $speakinggrade && ($speakinghistory
            || (abs((float)$speakinggrade->gradepass - 11.2) < 0.001
                && (int)$speakingcm->completiongradeitemnumber === 0
                && (int)$speakingcm->completionpassgrade === 1)));

    foreach ([
        [(int)$writingcm->id, 'writing'],
        [(int)$speakingcm->id, 'speaking'],
    ] as [$cmid, $type]) {
        $manager = get_grading_manager(context_module::instance($cmid), 'mod_assign', 'submissions');
        $controller = $manager->get_controller('rubric');
        $definition = $controller->get_definition(true);
        $assert('final ' . $type . ' has an active rubric', (bool)$definition);
    }

    $hasrequirements = static function(int $cmid, array $required): bool {
        global $DB;
        $cm = $DB->get_record('course_modules', ['id' => $cmid], 'id,availability', MUST_EXIST);
        $availability = json_decode((string)$cm->availability, true);
        $conditions = $availability['c'] ?? [];
        $actual = [];
        foreach ($conditions as $condition) {
            if (($condition['type'] ?? '') === 'completion' && (int)($condition['e'] ?? 0) === 1) {
                $actual[] = (int)$condition['cm'];
            }
        }
        foreach ($required as $cmidrequired) {
            if (!in_array((int)$cmidrequired, $actual, true)) {
                return false;
            }
        }
        return true;
    };

    $core = array_merge($unitcmids, $unitwritingcmids, [$practicefinalcmid]);
    $assert('final quiz waits for all six unit quizzes and Writing tasks',
        $hasrequirements((int)$build['quizcmid'], $core));
    $assert('final Writing waits for the objective capstone',
        $hasrequirements((int)$build['writingcmid'], array_merge($core, [(int)$build['quizcmid']])));
    $assert('final Speaking waits for graded Writing',
        $hasrequirements((int)$build['speakingcmid'], array_merge($core, [(int)$build['quizcmid'], (int)$build['writingcmid']])));

    foreach ([(int)$build['quizcmid'], (int)$build['writingcmid'], (int)$build['speakingcmid']] as $cmid) {
        $criterion = completion_criteria_activity::fetch([
            'course' => $course->id,
            'moduleinstance' => $cmid,
        ]);
        $activitycm = $DB->get_record('course_modules', ['id' => $cmid], '*', MUST_EXIST);
        $historicalactivity = udo_english_a1_cm_has_historical_evidence($activitycm);
        $assert('final activity has a course-completion criterion or is held with historical evidence (' . $cmid . ')',
            (bool)$criterion || $historicalactivity);
    }

    return [
        'passed' => count(array_filter($checks)),
        'total' => count($checks),
        'questiontypes' => $typed,
        'checks' => $checks,
    ];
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
    $unitwritingcmids = [];
    for ($unit = 1; $unit <= 6; $unit++) {
        $unitid = sprintf('%02d', $unit);
        $quizcm = $DB->get_record('course_modules', [
            'course' => $course->id,
            'idnumber' => 'UDO-ENG-A1-Q-U' . $unitid,
        ], 'id', MUST_EXIST);
        $writingcm = $DB->get_record('course_modules', [
            'course' => $course->id,
            'idnumber' => 'UDO-ENG-A1-U' . $unitid . '-WRITING',
        ], 'id', MUST_EXIST);
        $unitcmids[] = (int)$quizcm->id;
        $unitwritingcmids[] = (int)$writingcm->id;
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
        . '<p>La grabación aparece en la parte superior de la primera pregunta. Escucha la llamada entre Jon y Carla y responde las cinco preguntas de Listening. En Moodle puedes reproducirla de nuevo; el sistema no impone un único intento de reproducción.</p>'
        . '<p><small>Audio sintético en inglés estadounidense para práctica formativa; no es una grabación externa ni representa una muestra de acentos variados.</small></p>'
        . '<h3>Part 2 — Reading</h3>'
        . '<p>El mensaje de Tom aparece sobre la primera pregunta de Reading. Lee el texto y responde las preguntas 6–10.</p>'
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
        null,
        0
    );
    if ((int)$quizinfo['questions'] !== count($questions)) {
        throw new coding_exception('A1 achievement quiz question count mismatch: expected '
            . count($questions) . ', got ' . $quizinfo['questions']);
    }

    $listeningquestion = $DB->get_record_sql(
        "SELECT q.*
           FROM {question} q
           JOIN {question_versions} qv ON qv.questionid = q.id
           JOIN {question_bank_entries} qbe ON qbe.id = qv.questionbankentryid
          WHERE qbe.questioncategoryid = :categoryid
            AND qv.version = 1
            AND q.name = :questionname",
        [
            'categoryid' => $quizinfo['categoryid'],
            'questionname' => 'UDO-ENG-A1-Q-ACHIEVEMENT_Q01',
        ],
        MUST_EXIST
    );
    udo_english_a1_attach_final_quiz_audio((int)$quizinfo['cmid'], (int)$listeningquestion->id);
    $readingquestion = $DB->get_record_sql(
        "SELECT q.*
           FROM {question} q
           JOIN {question_versions} qv ON qv.questionid = q.id
           JOIN {question_bank_entries} qbe ON qbe.id = qv.questionbankentryid
          WHERE qbe.questioncategoryid = :categoryid
            AND qv.version = 1
            AND q.name = :questionname",
        [
            'categoryid' => $quizinfo['categoryid'],
            'questionname' => 'UDO-ENG-A1-Q-ACHIEVEMENT_Q06',
        ],
        MUST_EXIST
    );
    udo_english_a1_attach_final_reading_passage((int)$quizinfo['cmid'], (int)$readingquestion->id);
    $languagequestion = $DB->get_record_sql(
        "SELECT q.*
           FROM {question} q
           JOIN {question_versions} qv ON qv.questionid = q.id
           JOIN {question_bank_entries} qbe ON qbe.id = qv.questionbankentryid
          WHERE qbe.questioncategoryid = :categoryid
            AND qv.version = 1
            AND q.name = :questionname",
        [
            'categoryid' => $quizinfo['categoryid'],
            'questionname' => 'UDO-ENG-A1-Q-ACHIEVEMENT_Q11',
        ],
        MUST_EXIST
    );
    udo_english_a1_attach_final_language_heading((int)$quizinfo['cmid'], (int)$languagequestion->id);
    $quiz = $DB->get_record('quiz', ['id' => $quizinfo['quizid']], '*', MUST_EXIST);
    $quizcm = $DB->get_record('course_modules', [
        'id' => (int)$quizinfo['cmid'],
        'course' => (int)$course->id,
    ], '*', MUST_EXIST);
    $historicalevidence = udo_english_a1_cm_has_historical_evidence($quizcm);
    if (!$historicalevidence) {
        $quiz->name = 'Práctica objetiva A1 provisional — pendiente del examen fuente integrado';
        $quiz->intro = '<p><strong>PRÁCTICA OBJETIVA A1 PROVISIONAL — NO ES EL EXAMEN INTEGRADO FUENTE.</strong> Este cuestionario contiene 15 preguntas objetivas. El paquete curricular define una prueba integrada de 40 preguntas y dos tareas de escritura; las actividades fuente de Listening/Speaking también tienen condiciones de evidencia separadas. Por ello este bloque no sustituye ni acredita por sí solo el examen integrado A1. El audio sintético de práctica no equivale a una grabación fuente validada.</p><p>La nota automática es una referencia de práctica. La finalización del curso sigue dependiendo de las tareas calificadas por el docente y de la aprobación académica final.</p>';
        $quiz->introformat = FORMAT_HTML;
        $quiz->questionsperpage = 0;
        $quiz->timelimit = 20 * 60;
        // Controlled defaults apply only before the first learner/course evidence.
        $quiz->attempts = 1;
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
        $quiz->timemodified = time();
        $DB->update_record('quiz', $quiz);
    } else {
        mtrace('udo: HOLD REVIEW — A1 objective quiz name, instructions, time, attempt and review policy preserved because historical evidence exists.');
    }

    require_once($CFG->libdir . '/gradelib.php');
    $quizgrade = \grade_item::fetch([
        'itemtype' => 'mod',
        'itemmodule' => 'quiz',
        'iteminstance' => (int)$quiz->id,
        'itemnumber' => 0,
    ]);
    if (!$quizgrade) {
        throw new coding_exception('Missing A1 level-achievement grade item.');
    }
    if (!$historicalevidence) {
        $quizgrade->grademax = 100;
        $quizgrade->gradepass = 75;
        $quizgrade->update('UMI curriculum-source level achievement threshold; institutional ratification pending.');

        $DB->set_field('course_modules', 'completion', COMPLETION_TRACKING_AUTOMATIC, ['id' => $quizinfo['cmid']]);
        $DB->set_field('course_modules', 'completiongradeitemnumber', 0, ['id' => $quizinfo['cmid']]);
        $DB->set_field('course_modules', 'completionpassgrade', 1, ['id' => $quizinfo['cmid']]);
    } else {
        $currentcm = $DB->get_record('course_modules', ['id' => (int)$quizinfo['cmid']],
            'completion,completiongradeitemnumber,completionpassgrade', MUST_EXIST);
        if (abs((float)$quizgrade->grademax - 100.0) > 0.001
                || abs((float)$quizgrade->gradepass - 75.0) > 0.001
                || (int)$currentcm->completion !== COMPLETION_TRACKING_AUTOMATIC
                || $currentcm->completiongradeitemnumber === null
                || (int)$currentcm->completiongradeitemnumber !== 0
                || (int)$currentcm->completionpassgrade !== 1) {
            mtrace('udo: HOLD REVIEW — A1 objective quiz historical grade scale, pass threshold or completion rule differs from the current curriculum source and was preserved.');
        }
    }

    // The achievement instrument opens only after all six unit quizzes, all six
    // unit Writing submissions, and the separate 20-question revision quiz.
    $coreprerequisites = array_merge($unitcmids, $unitwritingcmids, [$practicefinalcmid]);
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

    $speakingintro = '<h2>Speaking — A1 asynchronous audio assessment</h2>'
        . '<p><strong>Tiempo de referencia:</strong> 90–120 segundos. Graba una sola respuesta de audio en inglés y súbela aquí; no necesitas conectarte a una clase ni coordinar una sesión en directo.</p>'
        . '<p>Presenta a una persona (puedes usar un nombre y datos ficticios), di de qué ciudad o país es y si estudia o trabaja. Después describe una rutina diaria con dos o tres frases en presente simple. Para completar la parte de respuesta, contesta también: What time do you start your day? What do you like about your routine?</p>'
        . '<p><strong>Entrega:</strong> un archivo MP3, M4A u OGG de máximo 10 MB; Moodle puede mostrar un límite menor según la configuración del sitio. Solo audio; no envíes video. Usa la grabadora de tu dispositivo o cualquier herramienta local gratuita. Habla con tu voz natural; puedes consultar tus notas, pero no leas un texto completo.</p>'
        . '<p><strong>Privacidad:</strong> puedes usar información ficticia. No incluyas dirección, teléfono, números de identificación ni datos sensibles. El archivo será revisado por un docente mediante la rúbrica y la calificación se registrará en Moodle. No se asigna aprobación automáticamente por subirlo.</p>'
        . '<p>La rúbrica es un instrumento piloto y no constituye por sí sola una certificación oficial MCER, IELTS o TOEFL.</p>';
    $speaking = udo_english_a1_ensure_final_skill_assignment(
        $course,
        $section,
        'speaking',
        'UDO-ENG-A1-FINAL-SPEAKING',
        'Speaking — Prueba oral A1 (audio asincrónico)',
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
    $verification = udo_english_a1_verify_final_skill_assessment(
        $course,
        [
            'quizcmid' => (int)$quizinfo['cmid'],
            'writingcmid' => (int)$writing['cmid'],
            'speakingcmid' => (int)$speaking['cmid'],
            'categoryid' => (int)$quizinfo['categoryid'],
        ],
        $unitcmids,
        $unitwritingcmids,
        $practicefinalcmid
    );
    mtrace('udo: A1 four-skills integrity checks passed=' . $verification['passed']
        . '/' . $verification['total'] . '; qtypes=' . json_encode($verification['questiontypes']));
    
    rebuild_course_cache($course->id, true);
    return [
        'quizcmid' => (int)$quizinfo['cmid'],
        'questions' => (int)$quizinfo['questions'],
        'writingcmid' => (int)$writing['cmid'],
        'speakingcmid' => (int)$speaking['cmid'],
        'criteriaadded' => $criteriaadded,
        'verification' => $verification,
        'writingcreated' => $writing['created'],
        'speakingcreated' => $speaking['created'],
    ];
}
