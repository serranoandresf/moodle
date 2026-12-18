<?php
namespace local_udo_certreview\task;

defined('MOODLE_INTERNAL') || die();

/**
 * Periodically re-check active UDO approvals as a safety net for configuration
 * or data changes that do not emit one of the assessment events.
 */
final class revalidate_approvals extends \core\task\scheduled_task {
    /**
     * Human-readable scheduled-task name.
     *
     * @return string
     */
    public function get_name(): string {
        return get_string('taskrevalidateapprovals', 'local_udo_certreview');
    }

    /**
     * Inspect the latest approval decision for every UDO English learner.
     */
    public function execute(): void {
        global $DB;

        $sql = "SELECT r.id, r.courseid, r.userid, r.policyversion, r.sequence, r.decision
                  FROM {local_udo_certreview} r
                 WHERE r.decision IN ('approve', 'revoke')
                   AND r.policyversion = (
                       SELECT MAX(r2.policyversion)
                         FROM {local_udo_certreview} r2
                        WHERE r2.courseid = r.courseid
                          AND r2.userid = r.userid
                   )
                   AND r.sequence = (
                       SELECT MAX(r3.sequence)
                         FROM {local_udo_certreview} r3
                        WHERE r3.courseid = r.courseid
                          AND r3.userid = r.userid
                          AND r3.policyversion = r.policyversion
                   )
              ORDER BY r.courseid ASC, r.userid ASC";
        $approvals = $DB->get_records_sql($sql);

        $checked = 0;
        $invalidated = 0;
        $residualissuesremoved = 0;
        foreach ($approvals as $approval) {
            $course = get_course((int)$approval->courseid, IGNORE_MISSING);
            if (!$course || !preg_match('/^UDO-ENG-(A1|A2|B1|B2|C1|C2)$/', (string)$course->idnumber)) {
                continue;
            }

            $checked++;
            if ($approval->decision === 'revoke') {
                $residual = \local_udo_certreview\observer::revoke_residual_issues_for_student(
                    $course,
                    (int)$approval->userid,
                    'Scheduled reconciliation found a Custom Certificate issue after a recorded UDO revocation.'
                );
                if ($residual > 0) {
                    $invalidated++;
                    $residualissuesremoved += $residual;
                    mtrace('UDO certreview: removed ' . $residual
                        . ' residual public certificate issue(s) after revoke for course '
                        . (int)$approval->courseid . ', target user ' . (int)$approval->userid . '.');
                }
                continue;
            }

            $inspection = \local_udo_certreview\review_manager::inspect_student(
                $course,
                (int)$approval->userid,
                false
            );
            $markercomplete = !empty($inspection['markerdata'])
                && (int)$inspection['markerdata']->completionstate === COMPLETION_COMPLETE;

            $stale = empty($inspection['eligible'])
                || !empty($inspection['approvalstale'])
                || !$markercomplete;

            if (!$stale) {
                continue;
            }

            $result = \local_udo_certreview\review_manager::invalidate_stale_approval(
                $course,
                (int)$approval->userid,
                'Scheduled reconciliation found changed, missing or no-longer-eligible academic evidence.',
                true
            );
            if (!empty($result['saved'])) {
                $invalidated++;
                mtrace('UDO certreview: automatically invalidated course ' . (int)$approval->courseid
                    . ', target user ' . (int)$approval->userid
                    . ', audit decision ' . (int)$result['decisionid']
                    . ', public issue records revoked=' . (int)$result['certificateissuesrevoked'] . '.');
            }
        }

        mtrace('UDO certreview reconciliation: checked=' . $checked
            . '; invalidated records=' . $invalidated
            . '; residual public issue rows removed=' . $residualissuesremoved . '.');
    }
}
