<?php
// Configure automatic course progression from A1 to C2.
// The enrolment method is free/open source and uses Moodle's own course-completion records.
// It does not change existing grades, attempts, activity completion or course content.

defined('MOODLE_INTERNAL') || defined('CLI_SCRIPT') || die();

/**
 * Ensure the next English course automatically enrols learners on completion
 * of the preceding course.
 *
 * Important: staff can still manually enrol users as an institutional override.
 * The normal admissions path must therefore enrol learners in A1 only; do not
 * pre-enrol ordinary students into higher levels before the prerequisite is met.
 */
function udo_english_ensure_progression_enrolments(): array {
    global $CFG, $DB;

    require_once($CFG->dirroot . '/enrol/locallib.php');

    if (!enrol_is_enabled('coursecompleted')) {
        throw new coding_exception(
            'The enrol_coursecompleted plugin is not installed and enabled; A1-C2 automatic progression cannot be configured.'
        );
    }

    $plugin = enrol_get_plugin('coursecompleted');
    if (!$plugin) {
        throw new coding_exception('Moodle could not load the course-completion enrolment plugin.');
    }

    $studentroleid = $DB->get_field('role', 'id', ['shortname' => 'student'], MUST_EXIST);
    $steps = [
        ['source' => 'A1', 'target' => 'A2'],
        ['source' => 'A2', 'target' => 'B1'],
        ['source' => 'B1', 'target' => 'B2'],
        ['source' => 'B2', 'target' => 'C1'],
        ['source' => 'C1', 'target' => 'C2'],
    ];

    $summary = ['created' => 0, 'existing' => 0, 'instances' => []];

    foreach ($steps as $step) {
        $sourceidnumber = 'UDO-ENG-' . $step['source'];
        $targetidnumber = 'UDO-ENG-' . $step['target'];

        $source = $DB->get_record('course', ['idnumber' => $sourceidnumber], '*', MUST_EXIST);
        $target = $DB->get_record('course', ['idnumber' => $targetidnumber], '*', MUST_EXIST);

        if ((int)$source->enablecompletion !== 1) {
            throw new coding_exception('Course completion is disabled in prerequisite course ' . $sourceidnumber . '.');
        }
        $criteria = $DB->count_records('course_completion_criteria', ['course' => $source->id]);
        if ($criteria < 1) {
            throw new coding_exception('Prerequisite course ' . $sourceidnumber . ' has no course-completion criteria.');
        }

        $instances = $DB->get_records('enrol', [
            'courseid' => $target->id,
            'enrol' => 'coursecompleted',
            'customint1' => $source->id,
        ], 'id ASC');

        if (count($instances) > 1) {
            throw new coding_exception('More than one course-completion enrolment instance exists for '
                . $sourceidnumber . ' -> ' . $targetidnumber . '. Resolve duplicates manually.');
        }

        $created = false;
        if (!$instances) {
            $instanceid = $plugin->add_instance($target, [
                'status' => ENROL_INSTANCE_ENABLED,
                'roleid' => (int)$studentroleid,
                'customint1' => (int)$source->id,
                // Do not depend on SMTP or send student emails automatically.
                'customint2' => 0,
                // Do not copy groups or unenrol learners from the completed level.
                'customint3' => 0,
                'customint4' => 0,
                'customint5' => 0,
                'enrolperiod' => 0,
                'enrolstartdate' => 0,
                'enrolenddate' => 0,
                'customtext1' => '',
                'groupfilter' => [],
            ]);
            if (!$instanceid) {
                throw new coding_exception('Could not create progression enrolment instance for '
                    . $sourceidnumber . ' -> ' . $targetidnumber . '.');
            }
            $instance = $DB->get_record('enrol', ['id' => $instanceid], '*', MUST_EXIST);
            $created = true;
        } else {
            $instance = reset($instances);
        }

        // Preserve an existing manual pause or a deliberately customised instance.
        // Do not silently reactivate it or change its notification/unenrolment policy.
        // These plugin fields affect who is enrolled, when, and whether previous access is lost.
        // An instance that filters groups, delays access, copies groups or removes the prior
        // enrolment must not be silently accepted as the standard UDO A1-C2 route.
        $groupfilterjson = trim((string)($instance->customtext2 ?? ''));
        $groupfilter = $groupfilterjson === '' ? [] : json_decode($groupfilterjson, true);
        $hasemptygroupfilter = is_array($groupfilter) && $groupfilter === [];

        $valid = (int)$instance->status === ENROL_INSTANCE_ENABLED
            && (int)$instance->roleid === (int)$studentroleid
            && (int)$instance->customint1 === (int)$source->id
            && (int)$instance->customint2 === 0
            && (int)$instance->customint3 === 0
            && (int)$instance->customint4 === 0
            && (int)$instance->customint5 === 0
            && (int)$instance->enrolperiod === 0
            && (int)$instance->enrolstartdate === 0
            && (int)$instance->enrolenddate === 0
            && $hasemptygroupfilter;
        if (!$valid) {
            throw new coding_exception('Progression enrolment for ' . $sourceidnumber . ' -> ' . $targetidnumber
                . ' exists but does not match the approved UDO settings (enabled Student role, no email, no group copy/filter, immediate start, no date window, no auto-unenrol, unlimited duration).');
        }

        if ($created) {
            $summary['created']++;
        } else {
            $summary['existing']++;
        }

        $summary['instances'][] = [
            'source' => $sourceidnumber,
            'target' => $targetidnumber,
            'instanceid' => (int)$instance->id,
            'created' => $created,
        ];
        mtrace('udo: English progression enrolment ensured; ' . $sourceidnumber . ' -> ' . $targetidnumber
            . '; instance=' . $instance->id . '; created=' . ($created ? 'yes' : 'no')
            . '; role=student; welcome email=off; source enrolment retained.');
    }

    return $summary;
}
