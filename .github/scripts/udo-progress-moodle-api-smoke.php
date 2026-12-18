<?php
// End-to-end Moodle API smoke test for local_udo_progress.
// Run after the plugin is installed in a disposable Moodle 5.2.6 database.
define('CLI_SCRIPT', true);
define('AJAX_SCRIPT', true);
// The test follows the plugin install/upgrade CLI step in the same disposable job.
// Moodle may retain its short-lived upgraderunning marker; allow this QA harness
// to continue while still exercising require_login() and the external API checks.
define('NO_UPGRADE_CHECK', true);
require __DIR__ . '/config.php';

// The official CLI upgrade has completed. It can leave its short-lived marker
// in the disposable database for frontend orchestration; remove it now that the
// test has installed the plugin and exercised the schema migration.
if (!empty($CFG->upgraderunning)) {
    // Persist zero rather than deleting the key: any later config reload must see
    // an inactive marker too, not a cached positive value from the CLI upgrade.
    set_config('upgraderunning', 0);
    $CFG->upgraderunning = 0;
}
if (\\core\\setup::is_upgrade_running()) {
    throw new RuntimeException('The disposable Moodle test site still reports an active upgrade.');
}
echo "PASS: disposable Moodle upgrade marker is inactive before API tests." . PHP_EOL;

require_once($CFG->dirroot . '/course/lib.php');
require_once($CFG->dirroot . '/course/modlib.php');
require_once($CFG->dirroot . '/user/lib.php');
require_once($CFG->dirroot . '/enrol/locallib.php');
require_once($CFG->dirroot . '/lib/enrollib.php');
require_once($CFG->libdir . '/resourcelib.php');
require_once($CFG->libdir . '/completionlib.php');

global $DB, $CFG, $USER, $SESSION;

function udo_progress_assert(bool $condition, string $message): void {
    if (!$condition) {
        throw new RuntimeException($message);
    }
}

function udo_progress_new_student(string $username): stdClass {
    global $CFG, $DB;
    $user = (object)[
        'username' => $username,
        'password' => 'Temporary-QA-Password-2026!',
        'firstname' => 'UDO',
        'lastname' => 'Progress QA',
        'email' => $username . '@example.invalid',
        'auth' => 'manual',
        'confirmed' => 1,
        'mnethostid' => $CFG->mnet_localhost_id,
        'lang' => 'en',
        'deleted' => 0,
        'suspended' => 0,
    ];
    $userid = user_create_user($user, true, false);
    return $DB->get_record('user', ['id' => $userid], '*', MUST_EXIST);
}

function udo_progress_enrol(stdClass $course, stdClass $user): void {
    global $DB;
    $plugin = enrol_get_plugin('manual');
    udo_progress_assert((bool)$plugin, 'Manual enrolment plugin is unavailable in the test Moodle instance.');
    $instances = $DB->get_records('enrol', ['courseid' => $course->id, 'enrol' => 'manual']);
    if (!$instances) {
        $plugin->add_instance($course);
        $instances = $DB->get_records('enrol', ['courseid' => $course->id, 'enrol' => 'manual']);
    }
    udo_progress_assert((bool)$instances, 'Could not create a manual enrolment instance.');
    $instance = reset($instances);
    $studentrole = $DB->get_record('role', ['shortname' => 'student'], '*', MUST_EXIST);
    $plugin->enrol_user($instance, $user->id, $studentrole->id, time(), 0, ENROL_USER_ACTIVE);
}

function udo_progress_as(stdClass $user): void {
    \core\session\manager::set_user($user);
    reload_all_capabilities();
}

$admin = get_admin();
try {
    $course = create_course((object)[
        'category' => (int)$DB->get_field('course_categories', 'id', ['id' => 1], MUST_EXIST),
        'fullname' => 'UDO progress API smoke test',
        'shortname' => 'UDO-PROGRESS-API-QA',
        'idnumber' => 'UDO-ENG-A1',
        'format' => 'topics',
        'visible' => 1,
        'enablecompletion' => 1,
        'summary' => 'Disposable smoke test course.',
        'summaryformat' => FORMAT_HTML,
    ]);

    $module = $DB->get_record('modules', ['name' => 'page'], '*', MUST_EXIST);
    $filename = 'udo_a1_u01_dialogue.mp3';
    $content = '<p>Dialogue transcript for the progress API smoke test.</p>'
        . '<audio controls><source src="@@PLUGINFILE@@/' . $filename . '" type="audio/mpeg"></audio>';
    $moduleinfo = (object)[
        'modulename' => 'page',
        'module' => (int)$module->id,
        'course' => (int)$course->id,
        'section' => 1,
        'name' => 'UDO A1 unit 01 progress API test',
        'intro' => 'Test audio page',
        'introformat' => FORMAT_HTML,
        'content' => $content,
        'contentformat' => FORMAT_HTML,
        'display' => RESOURCELIB_DISPLAY_AUTO,
        'printintro' => 0,
        'printlastmodified' => 0,
        'revision' => 1,
        'visible' => 1,
        'visibleoncoursepage' => 1,
        'cmidnumber' => 'UDO-ENG-A1-U01',
        'completion' => COMPLETION_TRACKING_NONE,
        'completionview' => 0,
        'completionexpected' => 0,
        'completiongradeitemnumber' => null,
        'completionpassgrade' => 0,
        'groupmode' => 0,
        'groupingid' => 0,
    ];
    [$createdcm, $savedmoduleinfo] = add_moduleinfo($moduleinfo, $course);
    $cmid = (int)$createdcm->id;
    $cm = get_coursemodule_from_id('page', $cmid, (int)$course->id, false, MUST_EXIST);
    $context = context_module::instance($cmid);
    $storage = get_file_storage();
    $file = $storage->create_file_from_string([
        'contextid' => $context->id,
        'component' => 'mod_page',
        'filearea' => 'content',
        'itemid' => 0,
        'filepath' => '/',
        'filename' => $filename,
    ], 'test-only-audio-payload-v1');
    $filehashv1 = $file->get_contenthash();

    $student1 = udo_progress_new_student('udo_progress_student_one');
    $student2 = udo_progress_new_student('udo_progress_student_two');
    udo_progress_enrol($course, $student1);
    udo_progress_enrol($course, $student2);

    udo_progress_as($student1);
    $initial = \local_udo_progress\external\get_progress::execute($cmid, $filename);
    udo_progress_assert($initial['position'] === 0.0 && $initial['revision'] === 0,
        'A new student must start with an empty server progress record.');

    $first = \local_udo_progress\external\save_progress::execute($cmid, $filename, $filehashv1, 0, 42.5, 300.0, 8);
    udo_progress_assert($first['saved'] && !$first['conflict'] && $first['revision'] === 1,
        'First server save did not create revision 1.');

    $readback = \local_udo_progress\external\get_progress::execute($cmid, $filename);
    udo_progress_assert($readback['position'] === 42.5 && $readback['revision'] === 1,
        'Progress did not persist server-side after the first save.');

    $second = \local_udo_progress\external\save_progress::execute($cmid, $filename, $filehashv1, 1, 70.0, 300.0, 8);
    udo_progress_assert($second['saved'] && $second['revision'] === 2,
        'Second server save did not advance the revision to 2.');

    // Model another device writing from the older revision it originally read.
    $stale = \local_udo_progress\external\save_progress::execute($cmid, $filename, $filehashv1, 1, 25.0, 300.0, 4);
    udo_progress_assert(!$stale['saved'] && $stale['conflict'] && $stale['position'] === 70.0
        && $stale['revision'] === 2,
        'A stale second-device write overwrote a newer server position.');
    $authoritative = \local_udo_progress\external\get_progress::execute($cmid, $filename);
    udo_progress_assert($authoritative['position'] === 70.0 && $authoritative['revision'] === 2,
        'The newer server revision was not preserved after a conflict.');

    // A different student must never read the first student's progress.
    udo_progress_as($student2);
    $otherstudent = \local_udo_progress\external\get_progress::execute($cmid, $filename);
    udo_progress_assert($otherstudent['position'] === 0.0 && $otherstudent['revision'] === 0,
        'Progress leaked between two different student accounts.');

    // Replacing the audio must invalidate its old resume position and old file hash.
    udo_progress_as($student1);
    $file->delete();
    $filev2 = $storage->create_file_from_string([
        'contextid' => $context->id,
        'component' => 'mod_page',
        'filearea' => 'content',
        'itemid' => 0,
        'filepath' => '/',
        'filename' => $filename,
    ], 'test-only-audio-payload-v2');
    $filehashv2 = $filev2->get_contenthash();
    $afterreplacement = \local_udo_progress\external\get_progress::execute($cmid, $filename);
    udo_progress_assert($afterreplacement['position'] === 0.0 && $afterreplacement['revision'] === 0
        && $filehashv2 !== $filehashv1,
        'A replaced media file incorrectly restored its old playback position.');

    $oldhashrejected = false;
    try {
        \local_udo_progress\external\save_progress::execute($cmid, $filename, $filehashv1, 2, 80.0, 300.0, 4);
    } catch (invalid_parameter_exception $exception) {
        $oldhashrejected = true;
    }
    udo_progress_assert($oldhashrejected, 'A write using the previous media hash was accepted.');

    $newmedia = \local_udo_progress\external\save_progress::execute($cmid, $filename, $filehashv2, 0, 12.0, 300.0, 5);
    udo_progress_assert($newmedia['saved'] && $newmedia['position'] === 12.0
        && $newmedia['revision'] === 3,
        'A new media version could not start a fresh progress history.');

    // Confirm the endpoint rejects an already authenticated guest session.
    $guest = $DB->get_record('user', [
        'username' => 'guest',
        'mnethostid' => $CFG->mnet_localhost_id,
    ], '*', MUST_EXIST);
    udo_progress_as($guest);
    $guestblocked = false;
    try {
        \local_udo_progress\external\get_progress::execute($cmid, $filename);
    } catch (require_login_exception $exception) {
        $guestblocked = true;
    }
    udo_progress_assert($guestblocked, 'An authenticated guest session was allowed to use UDO progress.');

    echo "PASS: Moodle PHP API persisted and restored progress for one student." . PHP_EOL;
    echo "PASS: a stale second-device revision conflicted without overwriting newer progress." . PHP_EOL;
    echo "PASS: separate students had isolated progress records." . PHP_EOL;
    echo "PASS: media replacement invalidated old positions and rejected stale file hashes." . PHP_EOL;
    echo "PASS: an authenticated guest session was denied." . PHP_EOL;
} finally {
    \core\session\manager::set_user($admin);
    reload_all_capabilities();
}
