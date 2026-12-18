<?php
use local_udo_certreview\review_manager;

require(__DIR__ . '/../../config.php');

require_login();

$context = context_system::instance();
$PAGE->set_context($context);
$PAGE->set_url(new moodle_url('/local/udo_certreview/index.php'));
$PAGE->set_title(get_string('pluginname', 'local_udo_certreview'));
$PAGE->set_heading(get_string('pluginname', 'local_udo_certreview'));

echo $OUTPUT->header();
echo $OUTPUT->heading(get_string('choosecourse', 'local_udo_certreview'));

$courses = $DB->get_records_select(
    'course',
    "idnumber LIKE :pattern AND id <> :siteid",
    ['pattern' => 'UDO-ENG-%', 'siteid' => SITEID],
    'idnumber ASC',
    'id, idnumber, fullname'
);
$available = 0;
foreach ($courses as $course) {
    $coursecontext = context_course::instance((int)$course->id);
    if (!has_capability('local/udo_certreview:approve', $coursecontext)) {
        continue;
    }
    $available++;
    $url = new moodle_url('/local/udo_certreview/review.php', ['courseid' => $course->id]);
    echo html_writer::div(
        html_writer::link($url, format_string($course->fullname) . ' (' . s($course->idnumber) . ')'),
        'udo-certreview-course'
    );
}
if (!$available) {
    echo $OUTPUT->notification(get_string('noaccess', 'local_udo_certreview'), 'info');
}

echo $OUTPUT->footer();
