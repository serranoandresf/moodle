<?php
namespace local_udo_certreview;

defined('MOODLE_INTERNAL') || die();

/**
 * React to Moodle assessment activity that may change a previously approved record.
 *
 * Every path re-reads the live Moodle evidence. A duplicate event is harmless:
 * once the first event records a revoke decision and clears the marker, later
 * events find no current approval to invalidate.
 */
final class observer {
    /**
     * Handle gradebook changes, including grade overrides.
     *
     * @param \core\event\user_graded $event
     */
    public static function user_graded(\core\event\user_graded $event): void {
        global $CFG, $DB;

        if (empty($event->relateduserid) || empty($event->other['itemid'])) {
            return;
        }

        require_once($CFG->libdir . '/gradelib.php');
        $gradeitem = \grade_item::fetch(['id' => (int)$event->other['itemid']]);
        if (!$gradeitem || !in_array((string)$gradeitem->itemmodule, ['assign', 'quiz'], true)) {
            return;
        }

        $moduleid = $DB->get_field('modules', 'id', [
            'name' => (string)$gradeitem->itemmodule,
        ], IGNORE_MISSING);
        if (!$moduleid) {
            return;
        }

        $cm = $DB->get_record('course_modules', [
            'course' => (int)$gradeitem->courseid,
            'module' => (int)$moduleid,
            'instance' => (int)$gradeitem->iteminstance,
        ], '*', IGNORE_MISSING);
        if (!$cm) {
            return;
        }

        self::invalidate_if_approved(
            $cm,
            (int)$event->relateduserid,
            'Moodle gradebook event changed an activity grade or override.'
        );
    }

    /**
     * Handle a learner's submitted or edited Assignment evidence.
     *
     * @param \mod_assign\event\assessable_submitted $event
     */
    public static function assessable_submitted(\mod_assign\event\assessable_submitted $event): void {
        if (empty($event->relateduserid)) {
            return;
        }

        self::invalidate_cmid(
            (int)$event->contextinstanceid,
            (int)$event->relateduserid,
            'A learner submitted or edited Assignment evidence.'
        );
    }

    /**
     * Handle graded Assignment events even where gradebook event details differ.
     *
     * @param \mod_assign\event\submission_graded $event
     */
    public static function submission_graded(\mod_assign\event\submission_graded $event): void {
        if (empty($event->relateduserid)) {
            return;
        }

        self::invalidate_cmid(
            (int)$event->contextinstanceid,
            (int)$event->relateduserid,
            'A teacher graded or regraded an Assignment.'
        );
    }

    /**
     * Handle a submitted Quiz attempt.
     *
     * @param \mod_quiz\event\attempt_submitted $event
     */
    public static function attempt_submitted(\mod_quiz\event\attempt_submitted $event): void {
        if (empty($event->relateduserid)) {
            return;
        }

        self::invalidate_cmid(
            (int)$event->contextinstanceid,
            (int)$event->relateduserid,
            'A learner submitted a new Quiz attempt.'
        );
    }

    /**
     * Resolve a course-module event to its module instance.
     *
     * @param int $cmid
     * @param int $userid
     * @param string $reason
     */
    private static function invalidate_cmid(int $cmid, int $userid, string $reason): void {
        global $DB;

        if ($cmid <= 0) {
            return;
        }

        $cm = $DB->get_record('course_modules', ['id' => $cmid], '*', IGNORE_MISSING);
        if ($cm) {
            self::invalidate_if_approved($cm, $userid, $reason);
        }
    }

    /**
     * Invalidate an approved UDO record if current assessment evidence changed.
     *
     * @param \stdClass $cm
     * @param int $userid
     * @param string $reason
     */
    private static function invalidate_if_approved(\stdClass $cm, int $userid, string $reason): void {
        global $DB;

        if ($userid <= 0 || !in_array((int)$cm->module, self::get_supported_module_ids(), true)) {
            return;
        }

        $course = get_course((int)$cm->course, IGNORE_MISSING);
        if (!$course || !preg_match('/^UDO-ENG-(A1|A2|B1|B2|C1|C2)$/', (string)$course->idnumber)) {
            return;
        }

        $expectedprefix = (string)$course->idnumber . '-';
        if (!str_starts_with((string)$cm->idnumber, $expectedprefix)) {
            return;
        }

        $latest = review_manager::get_latest_decision((int)$course->id, $userid);
        if (!$latest || $latest->decision !== 'approve') {
            return;
        }

        // This is an internal system action, not a human review. The audit entry
        // uses reviewerid=0 and a reason prefixed AUTOMATIC SYSTEM INVALIDATION.
        // Failure is deliberately propagated: an assessment mutation must not
        // silently leave a previously issued credential publicly verifiable.
        review_manager::invalidate_stale_approval($course, $userid, $reason, true);
    }

    /**
     * Return the Moodle module IDs for Assignment and Quiz.
     *
     * @return int[]
     */
    private static function get_supported_module_ids(): array {
        global $DB;

        $ids = [];
        foreach (['assign', 'quiz'] as $name) {
            $id = $DB->get_field('modules', 'id', ['name' => $name], IGNORE_MISSING);
            if ($id) {
                $ids[] = (int)$id;
            }
        }
        return $ids;
    }
}
