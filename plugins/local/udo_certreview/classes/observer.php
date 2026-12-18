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
        // Moodle omits relateduserid when the learner submits their own work.
        // In that case the event actor (userid) is also the submission owner.
        $targetuserid = !empty($event->relateduserid)
            ? (int)$event->relateduserid
            : (int)$event->userid;
        if ($targetuserid <= 0) {
            return;
        }

        self::invalidate_cmid(
            (int)$event->contextinstanceid,
            $targetuserid,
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
     * Guard the moment Custom Certificate creates a public issue/code.
     *
     * @param \mod_customcert\event\issue_created $event
     */
    public static function issue_created(\mod_customcert\event\issue_created $event): void {
        global $DB;

        $userid = (int)$event->relateduserid;
        $cmid = (int)$event->contextinstanceid;
        if ($userid <= 0 || $cmid <= 0) {
            return;
        }

        $cm = $DB->get_record('course_modules', ['id' => $cmid], '*', IGNORE_MISSING);
        if (!$cm || $DB->get_field('modules', 'name', ['id' => $cm->module], IGNORE_MISSING) !== 'customcert') {
            return;
        }

        $course = get_course((int)$cm->course, IGNORE_MISSING);
        if (!$course || !preg_match('/^UDO-ENG-(A1|A2|B1|B2|C1|C2)$/', (string)$course->idnumber)
            || (string)$cm->idnumber !== (string)$course->idnumber . '-CERT') {
            return;
        }

        $latest = review_manager::get_latest_decision((int)$course->id, $userid);
        if ($latest && $latest->decision === 'approve') {
            // A certificate is valid only while the approved snapshot and the
            // hidden manual marker still agree with the learner's live records.
            $inspection = review_manager::inspect_student($course, $userid, false);
            $markercomplete = !empty($inspection['markerdata'])
                && (int)$inspection['markerdata']->completionstate === COMPLETION_COMPLETE;
            if (!empty($inspection['eligible'])
                && empty($inspection['approvalstale'])
                && $markercomplete) {
                return;
            }

            $result = review_manager::invalidate_stale_approval(
                $course,
                $userid,
                'Custom Certificate issue was created while the current academic approval or evidence was no longer valid.',
                true
            );
            if (empty($result['saved'])) {
                // Another process may have completed the revocation while this
                // issue-created event was waiting for the per-student lock.
                self::revoke_residual_issues_for_student(
                    $course,
                    $userid,
                    'Custom Certificate issue remained after a concurrent UDO revocation.'
                );
            }
            return;
        }

        // No current approval exists (or the latest decision is already revoke).
        // Remove the just-created public code and every other residual issue.
        self::revoke_residual_issues_for_student(
            $course,
            $userid,
            'Custom Certificate attempted to issue a certificate without a current UDO academic approval.'
        );
    }

    /**
     * Remove residual Custom Certificate issue rows for a learner whose latest
     * UDO decision is not an active approval. The audit preserves code hashes,
     * never the raw public verification codes.
     *
     * @param \stdClass $course
     * @param int $userid
     * @param string $reason
     * @return int Number of issue records removed.
     */
    public static function revoke_residual_issues_for_student(\stdClass $course, int $userid, string $reason): int {
        global $CFG, $DB;

        require_once($CFG->libdir . '/completionlib.php');
        $level = review_manager::get_level($course);
        $certificatecm = $DB->get_record('course_modules', [
            'course' => (int)$course->id,
            'idnumber' => 'UDO-ENG-' . $level . '-CERT',
        ], '*', IGNORE_MISSING);
        if (!$certificatecm
            || $DB->get_field('modules', 'name', ['id' => $certificatecm->module], IGNORE_MISSING) !== 'customcert') {
            return 0;
        }

        $customcert = $DB->get_record('customcert', [
            'id' => (int)$certificatecm->instance,
            'course' => (int)$course->id,
        ], '*', IGNORE_MISSING);
        if (!$customcert) {
            return 0;
        }

        $lockfactory = \core\lock\lock_config::get_lock_factory('local_udo_certreview');
        $lockname = 'course' . (int)$course->id . '_user' . $userid . '_policy' . review_manager::POLICY_VERSION;
        $lock = $lockfactory->get_lock($lockname, 10);
        if (!$lock) {
            throw new \moodle_exception('locktimeout', 'local_udo_certreview');
        }

        try {
            $latest = review_manager::get_latest_decision((int)$course->id, $userid);
            if ($latest && $latest->decision === 'approve') {
                // A concurrently-created legitimate approval supersedes this cleanup.
                $inspection = review_manager::inspect_student($course, $userid, false);
                $markercomplete = !empty($inspection['markerdata'])
                    && (int)$inspection['markerdata']->completionstate === COMPLETION_COMPLETE;
                if (!empty($inspection['eligible'])
                    && empty($inspection['approvalstale'])
                    && $markercomplete) {
                    return 0;
                }
                // Release the lock before calling the normal invalidation path,
                // which takes the same per-student lock itself.
                $lock->release();
                $lock = null;
                $result = review_manager::invalidate_stale_approval(
                    $course,
                    $userid,
                    $reason,
                    true
                );
                return !empty($result['saved']) ? (int)($result['certificateissuesrevoked'] ?? 0) : 0;
            }

            $issues = $DB->get_records('customcert_issues', [
                'customcertid' => (int)$customcert->id,
                'userid' => $userid,
            ], 'id ASC');

            $marker = $DB->get_record('course_modules', [
                'course' => (int)$course->id,
                'idnumber' => 'UDO-ENG-' . $level . '-CERT-APPROVAL',
            ], '*', IGNORE_MISSING);
            $markerneedsreset = false;
            if ($marker && (int)$marker->completion === COMPLETION_TRACKING_MANUAL
                && (int)$course->enablecompletion === 1) {
                $completion = new \completion_info($course);
                $modinfo = get_fast_modinfo($course, $userid);
                $markerinfo = $modinfo->get_cm((int)$marker->id);
                $markerdata = $completion->get_data($markerinfo, false, $userid);
                $markerneedsreset = (int)$markerdata->completionstate !== COMPLETION_INCOMPLETE;
            }

            if (!$issues && !$markerneedsreset) {
                return 0;
            }

            $revokedissues = [];
            foreach ($issues as $issue) {
                $revokedissues[] = [
                    'issueid' => (int)$issue->id,
                    'customcertid' => (int)$issue->customcertid,
                    'codehash' => !empty($issue->code) ? hash('sha256', (string)$issue->code) : null,
                    'timecreated' => (int)$issue->timecreated,
                ];
            }
            $evidencejson = json_encode([
                'courseid' => (int)$course->id,
                'courseidnumber' => (string)$course->idnumber,
                'level' => $level,
                'studentid' => $userid,
                'policyversion' => review_manager::POLICY_VERSION,
                'automatic_certificate_issue_block' => $revokedissues,
                'approval_marker_reset' => $markerneedsreset,
            ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
            if (!$evidencejson) {
                throw new \coding_exception('Could not serialize the unapproved certificate issue evidence.');
            }

            $transaction = $DB->start_delegated_transaction();
            try {
                // If the marker has somehow remained complete after a revoke,
                // clear it even when there are no issue rows left to delete.
                if ($marker && $markerneedsreset) {
                    $completion->update_state($markerinfo, COMPLETION_INCOMPLETE, $userid, false);
                    $confirmed = $completion->get_data($markerinfo, false, $userid);
                    if ((int)$confirmed->completionstate !== COMPLETION_INCOMPLETE) {
                        throw new \coding_exception('Moodle did not clear a certificate marker for an unapproved issue.');
                    }
                }

                $repository = new \mod_customcert\service\issue_repository();
                $certificatecontext = \context_module::instance((int)$certificatecm->id);
                foreach ($issues as $issue) {
                    $repository->delete_for_certificate((int)$issue->id, (int)$customcert->id);
                    if ($DB->record_exists('customcert_issues', ['id' => (int)$issue->id])) {
                        throw new \coding_exception('Custom Certificate issue remained in the public verification store.');
                    }
                    $deleted = \mod_customcert\event\issue_deleted::create([
                        'objectid' => (int)$issue->id,
                        'context' => $certificatecontext,
                        'relateduserid' => $userid,
                    ]);
                    $deleted->trigger();
                }

                $sequence = $latest ? (int)$latest->sequence + 1 : 1;
                $decision = (object)[
                    'courseid' => (int)$course->id,
                    'userid' => $userid,
                    'reviewerid' => 0,
                    'policyversion' => review_manager::POLICY_VERSION,
                    'sequence' => $sequence,
                    'decision' => 'revoke',
                    'reviewcomment' => 'AUTOMATIC SYSTEM INVALIDATION: ' . clean_param($reason, PARAM_TEXT),
                    'evidencejson' => $evidencejson,
                    'evidencehash' => hash('sha256', $evidencejson),
                    'previousid' => $latest ? (int)$latest->id : null,
                    'timecreated' => time(),
                ];
                $DB->insert_record('local_udo_certreview', $decision);
                $transaction->allow_commit();
            } catch (\Throwable $exception) {
                $transaction->rollback($exception);
                throw $exception;
            }

            return count($issues);
        } finally {
            if ($lock) {
                $lock->release();
            }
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

        // Only changes to the exact evidence modules used by the approval
        // policy invalidate a certificate; auxiliary learning activities do not.
        $requiredids = array_map(
            static fn(array $spec): string => (string)$spec['idnumber'],
            review_manager::get_prerequisite_specs(substr((string)$course->idnumber, strlen('UDO-ENG-')))
        );
        if (!in_array((string)$cm->idnumber, $requiredids, true)) {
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
