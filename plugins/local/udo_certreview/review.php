<?php
use local_udo_certreview\review_manager;

require(__DIR__ . '/../../config.php');

$courseid = required_param('courseid', PARAM_INT);
$userid = optional_param('userid', 0, PARAM_INT);
$action = optional_param('action', '', PARAM_ALPHA);
$course = get_course($courseid);

require_login($course);
$coursecontext = context_course::instance($courseid);
require_capability('local/udo_certreview:approve', $coursecontext);

$level = review_manager::get_level($course);
$url = new moodle_url('/local/udo_certreview/review.php', [
    'courseid' => $courseid,
    'userid' => $userid,
]);
$PAGE->set_context($coursecontext);
$PAGE->set_url($url);
$PAGE->set_title(get_string('reviewpage', 'local_udo_certreview'));
$PAGE->set_heading(get_string('reviewpage', 'local_udo_certreview'));

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'approve') {
    require_sesskey();
    $comment = optional_param('reviewcomment', '', PARAM_TEXT);
    $result = review_manager::approve($course, $userid, $comment);
    if (empty($result['saved'])) {
        $message = get_string('ineligible', 'local_udo_certreview');
        if (!empty($result['failures'])) {
            $message .= ' ' . implode(' ', array_map('s', $result['failures']));
        }
        redirect($url, $message, null, \\core\\output\\notification::NOTIFY_ERROR);
    }
    redirect(
        $url,
        get_string('approvalrecorded', 'local_udo_certreview'),
        null,
        \\core\\output\\notification::NOTIFY_SUCCESS
    );
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'invalidate') {
    require_sesskey();
    $reason = optional_param('reviewcomment', '', PARAM_TEXT);
    $result = review_manager::invalidate_stale_approval($course, $userid, $reason);
    if (empty($result['saved'])) {
        $message = get_string('notinvalidatable', 'local_udo_certreview');
        if (!empty($result['failures'])) {
            $message .= ' ' . implode(' ', array_map('s', $result['failures']));
        }
        redirect($url, $message, null, \\core\\output\\notification::NOTIFY_ERROR);
    }
    redirect(
        $url,
        get_string('approvalinvalidated', 'local_udo_certreview'),
        null,
        \\core\\output\\notification::NOTIFY_SUCCESS
    );
}

echo $OUTPUT->header();
echo $OUTPUT->heading(format_string($course->fullname));
echo $OUTPUT->notification(s($course->idnumber) . ' · ' . s($level), 'info');

$candidates = review_manager::get_candidates($course);
if (!$candidates) {
    echo $OUTPUT->notification(get_string('noeligibleusers', 'local_udo_certreview'), 'warning');
    echo $OUTPUT->footer();
    exit;
}

$options = [0 => get_string('choosestudent', 'local_udo_certreview')];
foreach ($candidates as $candidate) {
    $options[(int)$candidate->id] = fullname($candidate);
}

echo html_writer::start_tag('form', [
    'method' => 'get',
    'action' => (new moodle_url('/local/udo_certreview/review.php'))->out(false),
]);
echo html_writer::empty_tag('input', ['type' => 'hidden', 'name' => 'courseid', 'value' => $courseid]);
echo html_writer::label(get_string('student', 'local_udo_certreview'), 'id_udo_student');
echo html_writer::select(
    $options,
    'userid',
    $userid,
    ['' => get_string('choosestudent', 'local_udo_certreview')],
    ['id' => 'id_udo_student', 'class' => 'form-select']
);
echo html_writer::empty_tag('input', ['type' => 'submit', 'value' => get_string('reviewpage', 'local_udo_certreview'), 'class' => 'btn btn-secondary']);
echo html_writer::end_tag('form');

if ($userid) {
    if (!isset($candidates[$userid])) {
        throw new \moodle_exception('invaliduser');
    }

    $student = $candidates[$userid];
    echo $OUTPUT->heading(fullname($student), 3);

    $inspection = review_manager::inspect_student($course, $userid);
    $table = new html_table();
    $table->head = [
        get_string('evidence', 'local_udo_certreview'),
        get_string('status', 'local_udo_certreview'),
        get_string('grade'),
    ];
    $table->data = [];

    foreach ($inspection['evidence'] as $item) {
        $passed = $item['status'] === 'passed';
        $status = $passed
            ? html_writer::span(get_string('passed', 'local_udo_certreview'), 'badge bg-success')
            : html_writer::span(get_string('failed', 'local_udo_certreview'), 'badge bg-danger');
        $grade = ($item['finalgrade'] === null)
            ? '—'
            : format_float((float)$item['finalgrade'], 2) . ' / ' . format_float((float)$item['grademax'], 2);
        $table->data[] = [
            s($item['label']) . html_writer::tag('small', s($item['idnumber']), ['class' => 'd-block text-muted']),
            $status,
            $grade,
        ];
    }
    echo html_writer::table($table);

    $latest = $inspection['latestdecision'];
    $markercomplete = $inspection['markerdata']
        && (int)$inspection['markerdata']->completionstate === COMPLETION_COMPLETE;
    $activeapproval = $latest && $latest->decision === 'approve' && $markercomplete;
    $approvalstale = !empty($inspection['approvalstale']);

    if ($activeapproval && ($approvalstale || empty($inspection['eligible']))) {
        echo $OUTPUT->notification(
            get_string('approvalstale', 'local_udo_certreview'),
            'warning'
        );
        echo html_writer::start_tag('form', [
            'method' => 'post',
            'action' => (new moodle_url('/local/udo_certreview/review.php'))->out(false),
            'class' => 'mb-3',
        ]);
        echo html_writer::empty_tag('input', ['type' => 'hidden', 'name' => 'courseid', 'value' => $courseid]);
        echo html_writer::empty_tag('input', ['type' => 'hidden', 'name' => 'userid', 'value' => $userid]);
        echo html_writer::empty_tag('input', ['type' => 'hidden', 'name' => 'action', 'value' => 'invalidate']);
        echo html_writer::empty_tag('input', ['type' => 'hidden', 'name' => 'sesskey', 'value' => sesskey()]);
        echo html_writer::tag('label', get_string('invalidationreason', 'local_udo_certreview'), ['for' => 'id_invalidation_reason']);
        echo html_writer::tag('textarea', '', [
            'id' => 'id_invalidation_reason',
            'name' => 'reviewcomment',
            'rows' => 3,
            'maxlength' => 2000,
            'class' => 'form-control mb-2',
        ]);
        echo html_writer::empty_tag('input', [
            'type' => 'submit',
            'value' => get_string('invalidate', 'local_udo_certreview'),
            'class' => 'btn btn-warning',
        ]);
        echo html_writer::end_tag('form');
    }

    $latest = $inspection['latestdecision'];
    $markercomplete = $inspection['markerdata']
        && (int)$inspection['markerdata']->completionstate === COMPLETION_COMPLETE;
    $activeapproval = $latest && $latest->decision === 'approve' && $markercomplete;
    $approvalstale = !empty($inspection['approvalstale']);

    if ($activeapproval && ($approvalstale || empty($inspection['eligible']))) {
        echo $OUTPUT->notification(
            get_string('approvalstale', 'local_udo_certreview'),
            'warning'
        );
        echo html_writer::start_tag('form', [
            'method' => 'post',
            'action' => (new moodle_url('/local/udo_certreview/review.php'))->out(false),
            'class' => 'mb-3',
        ]);
        echo html_writer::empty_tag('input', ['type' => 'hidden', 'name' => 'courseid', 'value' => $courseid]);
        echo html_writer::empty_tag('input', ['type' => 'hidden', 'name' => 'userid', 'value' => $userid]);
        echo html_writer::empty_tag('input', ['type' => 'hidden', 'name' => 'action', 'value' => 'invalidate']);
        echo html_writer::empty_tag('input', ['type' => 'hidden', 'name' => 'sesskey', 'value' => sesskey()]);
        echo html_writer::tag('label', get_string('invalidationreason', 'local_udo_certreview'), ['for' => 'id_invalidation_reason']);
        echo html_writer::tag('textarea', '', [
            'id' => 'id_invalidation_reason',
            'name' => 'reviewcomment',
            'rows' => 3,
            'maxlength' => 2000,
            'class' => 'form-control mb-2',
        ]);
        echo html_writer::empty_tag('input', [
            'type' => 'submit',
            'value' => get_string('invalidate', 'local_udo_certreview'),
            'class' => 'btn btn-warning',
        ]);
        echo html_writer::end_tag('form');
    }

    if (!empty($inspection['failures'])) {
        echo $OUTPUT->notification(
            get_string('ineligible', 'local_udo_certreview') . ' ' .
            implode(' ', array_map('s', $inspection['failures'])),
            'warning'
        );
    } else if ($activeapproval && !$approvalstale) {
        echo $OUTPUT->notification(
            get_string('approvalrecorded', 'local_udo_certreview') . ' #' . (int)$latest->id,
            'success'
        );
    } else {
        if ($approvalstale) {
            echo $OUTPUT->notification(
                get_string('revalidationrequired', 'local_udo_certreview'),
                'warning'
            );
        }
        echo html_writer::start_tag('form', [
            'method' => 'post',
            'action' => (new moodle_url('/local/udo_certreview/review.php'))->out(false),
        ]);
        echo html_writer::empty_tag('input', ['type' => 'hidden', 'name' => 'courseid', 'value' => $courseid]);
        echo html_writer::empty_tag('input', ['type' => 'hidden', 'name' => 'userid', 'value' => $userid]);
        echo html_writer::empty_tag('input', ['type' => 'hidden', 'name' => 'action', 'value' => 'approve']);
        echo html_writer::empty_tag('input', ['type' => 'hidden', 'name' => 'sesskey', 'value' => sesskey()]);
        echo html_writer::tag('label', get_string('reviewcomment', 'local_udo_certreview'), ['for' => 'id_reviewcomment']);
        echo html_writer::tag('textarea', '', [
            'id' => 'id_reviewcomment',
            'name' => 'reviewcomment',
            'rows' => 3,
            'maxlength' => 2000,
            'class' => 'form-control mb-2',
        ]);
        echo html_writer::empty_tag('input', [
            'type' => 'submit',
            'value' => get_string($approvalstale ? 'revalidateapprove' : 'approve', 'local_udo_certreview'),
            'class' => 'btn btn-primary',
        ]);
        echo html_writer::end_tag('form');
    }
}

echo $OUTPUT->footer();
