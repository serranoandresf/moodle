<?php
// Enforce separation of duties for UDO's hidden certificate approval assignment.
namespace local_udogradeguard;

defined('MOODLE_INTERNAL') || die();

/**
 * Reject self-approval and approval by users without the explicit academic permission.
 *
 * This observer is limited to the six UDO certificate-approval assignments.
 * Ordinary assignment grading and other gradebook items are not affected.
 */
class observer {
    /**
     * Check a grade saved through the Assignment activity.
     *
     * @param \mod_assign\event\submission_graded $event
     * @return void
     */
    public static function submission_graded(\mod_assign\event\submission_graded $event): void {
        global $DB;

        $record = $DB->get_record('assign_grades', ['id' => (int)$event->objectid], '*', IGNORE_MISSING);
        if (!$record || $record->grade === null) {
            return;
        }

        $gate = self::get_gate((int)$record->assignment);
        if (!$gate) {
            return;
        }

        $learnerid = (int)$event->relateduserid;
        $actorid = (int)$event->userid;
        $recordmatches = (int)$record->userid === $learnerid
            && (int)$record->grader === $actorid;

        self::enforce($gate, $learnerid, $actorid, $recordmatches, null);
    }

    /**
     * Check a grade saved, overridden, or recalculated in the Gradebook.
     *
     * @param \core\event\user_graded $event
     * @return void
     */
    public static function user_graded(\core\event\user_graded $event): void {
        global $DB;

        $grade = $event->get_grade();

        // Clearing a rejected grade emits another user_graded event with a null grade.
        // Ignore that second event to avoid recursion.
        if ($grade->finalgrade === null || (int)$event->relateduserid !== (int)$grade->userid) {
            return;
        }

        $gradeitem = $DB->get_record('grade_items', [
            'id' => (int)$grade->itemid,
            'itemtype' => 'mod',
            'itemmodule' => 'assign',
        ], '*', IGNORE_MISSING);
        if (!$gradeitem) {
            return;
        }

        $gate = self::get_gate((int)$gradeitem->iteminstance);
        if (!$gate) {
            return;
        }

        $learnerid = (int)$grade->userid;
        $actorid = (int)$event->userid;
        $gradeactorverified = true;

        // Moodle emits USER_OTHER for system/CLI regrades. Such events do not
        // identify a human marker, so only preserve the grade when Assignment's
        // own record proves that a distinct reviewer originally awarded it.
        if ($actorid === \core\event\base::USER_OTHER) {
            $assignmentgrade = $DB->get_record('assign_grades', [
                'assignment' => (int)$gradeitem->iteminstance,
                'userid' => $learnerid,
            ], 'userid,grader,grade', IGNORE_MISSING);

            $actorid = $assignmentgrade ? (int)$assignmentgrade->grader : 0;
            $gradeactorverified = $assignmentgrade
                && $assignmentgrade->grade !== null
                && $actorid > 0
                && $actorid !== $learnerid;
        }

        self::enforce($gate, $learnerid, $actorid, $gradeactorverified, (int)$gradeitem->id);
    }

    /**
     * Return the UDO approval activity context, or null for all other assignments.
     *
     * @param int $assignmentid
     * @return array|null
     */
    private static function get_gate(int $assignmentid): ?array {
        global $DB;

        $assignment = $DB->get_record('assign', ['id' => $assignmentid], 'id,course', IGNORE_MISSING);
        if (!$assignment) {
            return null;
        }

        $cm = get_coursemodule_from_instance(
            'assign',
            $assignmentid,
            (int)$assignment->course,
            false,
            IGNORE_MISSING
        );
        if (!$cm || !preg_match('/\AUDO-ENG-(?:A1|A2|B1|B2|C1|C2)-CERT-APPROVAL\z/', (string)$cm->idnumber)) {
            return null;
        }

        return [
            'assignment' => $assignment,
            'cm' => $cm,
            'context' => \context_module::instance((int)$cm->id),
        ];
    }

    /**
     * A reviewer must be a different user and hold the dedicated approval capability.
     *
     * @param array $gate
     * @param int $learnerid
     * @param int $actorid
     * @param bool $gradeactorverified
     * @param int|null $gradeitemid
     * @return void
     */
    private static function enforce(
        array $gate,
        int $learnerid,
        int $actorid,
        bool $gradeactorverified,
        ?int $gradeitemid
    ): void {
        if ($learnerid > 0
            && $actorid > 0
            && $actorid !== $learnerid
            && $gradeactorverified
            && has_capability('local/udogradeguard:approve', $gate['context'], $actorid)) {
            return;
        }

        self::revoke_approval($gate, $learnerid, $actorid, $gradeitemid);
    }

    /**
     * Clear an invalid approval in both the Assignment record and Gradebook.
     *
     * The approval activity is explicitly marked incomplete before the Gradebook
     * update, so an unexpected locked grade cannot silently complete the certificate gate.
     *
     * @param array $gate
     * @param int $learnerid
     * @param int $actorid
     * @param int|null $gradeitemid
     * @return void
     */
    private static function revoke_approval(
        array $gate,
        int $learnerid,
        int $actorid,
        ?int $gradeitemid
    ): void {
        global $CFG, $DB;

        if ($learnerid <= 0) {
            throw new \coding_exception('UDO approval rejected: the learner identity could not be verified.');
        }

        require_once($CFG->libdir . '/gradelib.php');
        require_once($CFG->libdir . '/completionlib.php');

        $course = get_course((int)$gate['cm']->course);
        $completion = new \completion_info($course);
        if ($completion->is_enabled()) {
            $completion->update_state($gate['cm'], COMPLETION_INCOMPLETE, $learnerid);
        }

        $assignmentid = (int)$gate['assignment']->id;

        // Keep grader and timestamps as an audit trace, but remove all marks for this learner.
        $records = $DB->get_records('assign_grades', [
            'assignment' => $assignmentid,
            'userid' => $learnerid,
        ]);
        foreach ($records as $record) {
            if ($record->grade !== null) {
                $record->grade = null;
                $DB->update_record('assign_grades', $record);
            }
        }

        $item = null;
        if ($gradeitemid) {
            $item = \grade_item::fetch(['id' => $gradeitemid]);
        }
        if (!$item) {
            $item = \grade_item::fetch([
                'itemtype' => 'mod',
                'itemmodule' => 'assign',
                'iteminstance' => $assignmentid,
                'itemnumber' => 0,
            ]);
        }
        if (!$item) {
            throw new \coding_exception('UDO approval rejected, but its Gradebook item could not be found.');
        }

        $current = \grade_grade::fetch([
            'itemid' => $item->id,
            'userid' => $learnerid,
        ]);
        if ($current && $current->is_overridden()) {
            $current->grade_item = $item;
            $current->set_overridden(false, false);
        }

        $item->update_raw_grade($learnerid, null, 'local_udogradeguard');
        $check = \grade_grade::fetch([
            'itemid' => $item->id,
            'userid' => $learnerid,
        ]);
        if ($check && $check->finalgrade !== null) {
            throw new \coding_exception(
                'UDO approval rejected, but the Gradebook mark could not be cleared. Check whether the approval grade is locked.'
            );
        }

        if ($completion->is_enabled()) {
            $completion->update_state($gate['cm'], COMPLETION_INCOMPLETE, $learnerid);
        }

        error_log('local_udogradeguard: rejected a self or unauthorised UDO approval; the approval gate remains incomplete.');
    }
}
