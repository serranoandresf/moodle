<?php
// Independent integration audit for UDO English courses on Moodle 5.2.6.
// Run from the Moodle root: php udo-course-db-audit.php verify|snapshot|compare [file]
define('CLI_SCRIPT', true);
require __DIR__ . '/config.php';
require_once($CFG->libdir . '/gradelib.php');
require_once($CFG->libdir . '/completionlib.php');
require_once($CFG->dirroot . '/mod/quiz/lib.php');
require_once($CFG->dirroot . '/grade/grading/lib.php');
require_once($CFG->dirroot . '/grade/grading/form/rubric/lib.php');
require_once($CFG->dirroot . '/completion/criteria/completion_criteria.php');
require_once($CFG->dirroot . '/completion/criteria/completion_criteria_activity.php');
require_once($CFG->dirroot . '/completion/completion_aggregation.php');

global $DB;

function udo_audit_fail(string $message): never {
    throw new RuntimeException($message);
}

function udo_audit_course(string $level): stdClass {
    global $DB;
    return $DB->get_record('course', ['idnumber' => 'UDO-ENG-' . $level], '*', MUST_EXIST);
}

function udo_audit_cm(stdClass $course, string $idnumber): stdClass {
    global $DB;
    return $DB->get_record('course_modules', [
        'course' => (int)$course->id,
        'idnumber' => $idnumber,
    ], '*', MUST_EXIST);
}

function udo_audit_grade(string $module, int $instance) {
    return grade_item::fetch([
        'itemtype' => 'mod',
        'itemmodule' => $module,
        'iteminstance' => $instance,
        'itemnumber' => 0,
    ]);
}

function udo_audit_availability(stdClass $course, string $cmidnumber, array $expectedids): void {
    $cm = udo_audit_cm($course, $cmidnumber);
    $availability = json_decode((string)$cm->availability, true);
    if (!is_array($availability) || ($availability['op'] ?? null) !== '&'
        || !isset($availability['c']) || !is_array($availability['c'])) {
        udo_audit_fail($cmidnumber . ': missing AND availability restrictions.');
    }

    $actual = [];
    foreach ($availability['c'] as $condition) {
        if (($condition['type'] ?? null) !== 'completion'
            || (int)($condition['e'] ?? 0) !== 1
            || empty($condition['cm'])) {
            udo_audit_fail($cmidnumber . ': invalid completion availability condition.');
        }
        $actual[] = (int)$condition['cm'];
    }
    sort($actual);
    $expected = [];
    foreach ($expectedids as $idnumber) {
        $expected[] = (int)udo_audit_cm($course, $idnumber)->id;
    }
    sort($expected);
    if ($actual !== $expected) {
        udo_audit_fail($cmidnumber . ': availability prerequisites differ from the required activity list.');
    }
}

function udo_audit_expected_learner_requirements(string $level): array {
    $prefix = 'UDO-ENG-' . $level . '-';
    $required = [];
    for ($unit = 1; $unit <= 6; $unit++) {
        $unitnumber = sprintf('%02d', $unit);
        $required[] = $prefix . 'Q-U' . $unitnumber;
        $required[] = $prefix . 'U' . $unitnumber . '-WRITING';
    }
    if ($level === 'A1') {
        $required[] = $prefix . 'Q-FINAL';
    }
    $required[] = $prefix . 'Q-ACHIEVEMENT';
    $required[] = $prefix . 'FINAL-WRITING';
    $required[] = $prefix . 'FINAL-SPEAKING';
    return $required;
}

/** Confirm all 36 Page activities contain both an attached MP3 and dialogue content. */
function udo_audit_audio_attachments(): int {
    global $CFG;
    $storage = get_file_storage();
    $checked = 0;
    $offsets = ['A1' => 0, 'A2' => 6, 'B1' => 12, 'B2' => 18, 'C1' => 24, 'C2' => 30];

    foreach ($offsets as $level => $offset) {
        $course = udo_audit_course($level);
        for ($unit = 1; $unit <= 6; $unit++) {
            $unitnumber = sprintf('%02d', $unit);
            $cm = udo_audit_cm($course, 'UDO-ENG-' . $level . '-U' . $unitnumber);
            $page = $GLOBALS['DB']->get_record('page', ['id' => $cm->instance], '*', MUST_EXIST);
            $filename = 'udo_' . strtolower($level) . '_u' . sprintf('%02d', $offset + $unit) . '_dialogue.mp3';
            $context = context_module::instance((int)$cm->id);
            $file = $storage->get_file($context->id, 'mod_page', 'content', 0, '/', $filename);
            if (!$file || $file->is_directory() || $file->get_filesize() < 1000) {
                udo_audit_fail($level . '/' . $unitnumber . ': missing, empty or undersized attached audio ' . $filename);
            }
            if (stripos((string)$page->content, '<audio') === false
                || !preg_match('/dialogue|listening/i', (string)$page->content)) {
                udo_audit_fail($level . '/' . $unitnumber . ': audio player or dialogue text is missing from the Page.');
            }
            $checked++;
        }
    }
    return $checked;
}

/** Check certificate prerequisites, manual sign-off and no early issue. */
function udo_audit_certificates(): int {
    global $DB;
    foreach (['A1', 'A2', 'B1', 'B2', 'C1', 'C2'] as $level) {
        $course = udo_audit_course($level);
        $learner = udo_audit_expected_learner_requirements($level);
        $approvalid = 'UDO-ENG-' . $level . '-CERT-APPROVAL';
        $allrequirements = $learner;
        $allrequirements[] = $approvalid;

        // The hidden review activity itself is only available after the learner work.
        udo_audit_availability($course, $approvalid, $learner);
        $approvalcm = udo_audit_cm($course, $approvalid);
        $approval = $DB->get_record('assign', ['id' => $approvalcm->instance], '*', MUST_EXIST);
        $approvalgrade = udo_audit_grade('assign', (int)$approval->id);
        if ((int)$approval->nosubmissions !== 1 || (int)$approval->completionsubmit !== 0
            || !$approvalgrade || (int)$approvalgrade->hidden !== 1
            || abs((float)$approvalgrade->gradepass - 100.0) > 0.001
            || abs((float)$approvalgrade->aggregationcoef) > 0.001) {
            udo_audit_fail($level . ': manual academic approval is not securely gated.');
        }

        $certcm = udo_audit_cm($course, 'UDO-ENG-' . $level . '-CERT');
        udo_audit_availability($course, 'UDO-ENG-' . $level . '-CERT', $allrequirements);
        $cert = $DB->get_record('customcert', ['id' => $certcm->instance], '*', MUST_EXIST);
        if ((int)$cert->issueautomatically !== 1
            || (int)$cert->verifyany !== 1
            || (int)$cert->emailstudents !== 0
            || (int)$cert->emailteachers !== 0
            || (string)$cert->deliveryoption !== 'D'
            || (int)$certcm->completion !== COMPLETION_TRACKING_NONE) {
            udo_audit_fail($level . ': certificate delivery or notification controls differ from policy.');
        }
    }

    if (!$DB->get_manager()->table_exists('customcert_issues')
        || $DB->count_records('customcert_issues') !== 0) {
        udo_audit_fail('A certificate was issued in the test environment before learner acceptance.');
    }
    return 6;
}

/** Capture stable resource totals to prove that a second deployment is idempotent. */
function udo_audit_snapshot(): array {
    global $DB;
    $moduleids = $DB->get_records_menu('modules', null, '', 'name,id');
    $result = [];
    foreach (['A1', 'A2', 'B1', 'B2', 'C1', 'C2'] as $level) {
        $course = udo_audit_course($level);
        $cms = $DB->get_records('course_modules', ['course' => $course->id]);
        $idsbytype = ['quiz' => [], 'assign' => [], 'page' => [], 'customcert' => []];
        $modulecontexts = [];
        $rubriccount = 0;
        foreach ($cms as $cm) {
            $modname = array_search((int)$cm->module, array_map('intval', $moduleids), true);
            if ($modname !== false && isset($idsbytype[$modname])) {
                $idsbytype[$modname][] = (int)$cm->instance;
            }
            $context = context_module::instance((int)$cm->id);
            $modulecontexts[] = (int)$context->id;
            if ($modname === 'assign') {
                $manager = get_grading_manager($context, 'mod_assign', 'submissions');
                $controller = $manager->get_controller('rubric');
                if ($controller && $controller->get_definition(true)) {
                    $rubriccount++;
                }
            }
        }

        $countInstances = static function(string $table, array $ids) use ($DB): int {
            if (!$ids) {
                return 0;
            }
            [$insql, $params] = $DB->get_in_or_equal($ids, SQL_PARAMS_NAMED);
            return $DB->count_records_select($table, 'id ' . $insql, $params);
        };

        $coursecontext = context_course::instance((int)$course->id);
        $categories = $DB->get_records('question_categories', ['contextid' => $coursecontext->id], '', 'id');
        $categoryids = array_map('intval', array_keys($categories));
        $questionentries = 0;
        $questionversions = 0;
        if ($categoryids) {
            [$insql, $params] = $DB->get_in_or_equal($categoryids, SQL_PARAMS_NAMED);
            $entries = $DB->get_records_select('question_bank_entries', 'questioncategoryid ' . $insql, $params, '', 'id');
            $questionentries = count($entries);
            $entryids = array_map('intval', array_keys($entries));
            if ($entryids) {
                [$entrysql, $entryparams] = $DB->get_in_or_equal($entryids, SQL_PARAMS_NAMED);
                $questionversions = $DB->count_records_select('question_versions', 'questionbankentryid ' . $entrysql, $entryparams);
            }
        }

        $filecount = 0;
        if ($modulecontexts) {
            [$contextsql, $contextparams] = $DB->get_in_or_equal($modulecontexts, SQL_PARAMS_NAMED);
            $filecount = $DB->count_records_select('files', 'contextid ' . $contextsql . " AND filename <> '.'", $contextparams);
        }

        $customcertcount = $countInstances('customcert', $idsbytype['customcert']);
        $templateids = [];
        foreach ($idsbytype['customcert'] as $instanceid) {
            $cert = $DB->get_record('customcert', ['id' => $instanceid], 'templateid');
            if ($cert) {
                $templateids[] = (int)$cert->templateid;
            }
        }
        $templateids = array_values(array_unique($templateids));
        $customcertpages = 0;
        $customcertelements = 0;
        if ($templateids) {
            [$templatesql, $templateparams] = $DB->get_in_or_equal($templateids, SQL_PARAMS_NAMED);
            $pages = $DB->get_records_select('customcert_pages', 'templateid ' . $templatesql, $templateparams, '', 'id');
            $pageids = array_map('intval', array_keys($pages));
            $customcertpages = count($pageids);
            if ($pageids) {
                [$pagesql, $pageparams] = $DB->get_in_or_equal($pageids, SQL_PARAMS_NAMED);
                $customcertelements = $DB->count_records_select('customcert_elements', 'pageid ' . $pagesql, $pageparams);
            }
        }

        $result[$level] = [
            'course_modules' => count($cms),
            'sections' => $DB->count_records('course_sections', ['course' => $course->id]),
            'quizzes' => $countInstances('quiz', $idsbytype['quiz']),
            'assignments' => $countInstances('assign', $idsbytype['assign']),
            'pages' => $countInstances('page', $idsbytype['page']),
            'completion_criteria' => $DB->count_records('course_completion_criteria', ['course' => $course->id]),
            'grade_items' => $DB->count_records('grade_items', ['courseid' => $course->id]),
            'rubrics' => $rubriccount,
            'question_categories' => count($categories),
            'question_bank_entries' => $questionentries,
            'question_versions' => $questionversions,
            'module_files' => $filecount,
            'customcert_activities' => $customcertcount,
            'customcert_pages' => $customcertpages,
            'customcert_elements' => $customcertelements,
        ];
    }
    return $result;
}

$mode = $argv[1] ?? '';
if ($mode === 'verify') {
    $audio = udo_audit_audio_attachments();
    $certificates = udo_audit_certificates();
    echo 'PASS: ' . $audio . ' unit audio attachments have player + dialogue content; '
        . $certificates . ' certificate gates require every prerequisite and manual sign-off; '
        . 'zero premature certificate issues.' . PHP_EOL;
} else if ($mode === 'snapshot') {
    echo json_encode(udo_audit_snapshot(), JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . PHP_EOL;
} else if ($mode === 'compare') {
    $path = $argv[2] ?? '';
    if ($path === '' || !is_file($path)) {
        udo_audit_fail('Resource-count snapshot is missing.');
    }
    $before = json_decode((string)file_get_contents($path), true);
    if (!is_array($before)) {
        udo_audit_fail('Resource-count snapshot is invalid JSON.');
    }
    $after = udo_audit_snapshot();
    if ($before !== $after) {
        echo json_encode(['before' => $before, 'after' => $after], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . PHP_EOL;
        udo_audit_fail('A second deployment changed UDO course resource counts; the build is not idempotent.');
    }
    echo 'PASS: second configuration is idempotent; modules, grades, questions, rubrics, files and certificate templates did not duplicate.' . PHP_EOL;
} else {
    udo_audit_fail('Usage: php udo-course-db-audit.php verify|snapshot|compare [snapshot.json]');
}
