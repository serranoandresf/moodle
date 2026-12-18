<?php
namespace local_udo_certreview\privacy;

defined('MOODLE_INTERNAL') || die();

use context;
use core_privacy\local\metadata\collection;
use core_privacy\local\request\approved_contextlist;
use core_privacy\local\request\approved_userlist;
use core_privacy\local\request\contextlist;
use core_privacy\local\request\userlist;
use core_privacy\local\request\writer;

/**
 * Exports and deletes the academic review audit data owned by a user.
 */
class provider implements
    \core_privacy\local\metadata\provider,
    \core_privacy\local\request\core_userlist_provider,
    \core_privacy\local\request\plugin\provider {

    /**
     * Describe the personal data stored by this plugin.
     *
     * @param collection $collection
     * @return collection
     */
    public static function get_metadata(collection $collection): collection {
        $collection->add_database_table(
            'local_udo_certreview',
            [
                'courseid' => 'privacy:metadata:local_udo_certreview:courseid',
                'userid' => 'privacy:metadata:local_udo_certreview:userid',
                'reviewerid' => 'privacy:metadata:local_udo_certreview:reviewerid',
                'decision' => 'privacy:metadata:local_udo_certreview:decision',
                'reviewcomment' => 'privacy:metadata:local_udo_certreview:reviewcomment',
                'evidencejson' => 'privacy:metadata:local_udo_certreview:evidencejson',
                'evidencehash' => 'privacy:metadata:local_udo_certreview:evidencehash',
                'timecreated' => 'privacy:metadata:local_udo_certreview:timecreated',
                'policyversion' => 'privacy:metadata:local_udo_certreview:policyversion',
                'sequence' => 'privacy:metadata:local_udo_certreview:sequence',
                'previousid' => 'privacy:metadata:local_udo_certreview:previousid',
            ],
            'privacy:metadata:local_udo_certreview'
        );
        return $collection;
    }

    /**
     * Find course contexts where the user was the target student or reviewer.
     *
     * @param int $userid
     * @return contextlist
     */
    public static function get_contexts_for_userid(int $userid): contextlist {
        $contextlist = new contextlist();
        $sql = "SELECT DISTINCT ctx.id
                  FROM {context} ctx
                  JOIN {course} c ON c.id = ctx.instanceid
                  JOIN {local_udo_certreview} r ON r.courseid = c.id
                 WHERE ctx.contextlevel = :contextlevel
                   AND (r.userid = :targetid OR r.reviewerid = :reviewerid)";
        $contextlist->add_from_sql($sql, [
            'contextlevel' => CONTEXT_COURSE,
            'targetid' => $userid,
            'reviewerid' => $userid,
        ]);
        return $contextlist;
    }

    /**
     * Add target students and reviewers who have data in this course context.
     *
     * @param userlist $userlist
     */
    public static function get_users_in_context(userlist $userlist): void {
        $context = $userlist->get_context();
        if ($context->contextlevel !== CONTEXT_COURSE) {
            return;
        }

        $userlist->add_from_sql(
            'userid',
            'SELECT userid
               FROM {local_udo_certreview}
              WHERE courseid = :courseid1 AND userid > 0
             UNION
             SELECT reviewerid AS userid
               FROM {local_udo_certreview}
              WHERE courseid = :courseid2 AND reviewerid > 0',
            [
                'courseid1' => $context->instanceid,
                'courseid2' => $context->instanceid,
            ]
        );
    }

    /**
     * Export audit decisions where the approved user is the target or reviewer.
     *
     * @param approved_contextlist $contextlist
     */
    public static function export_user_data(approved_contextlist $contextlist): void {
        global $DB;

        if (!$contextlist->count()) {
            return;
        }

        $userid = (int)$contextlist->get_user()->id;
        foreach ($contextlist->get_contexts() as $context) {
            if ($context->contextlevel !== CONTEXT_COURSE) {
                continue;
            }

            $records = $DB->get_records_select(
                'local_udo_certreview',
                'courseid = :courseid AND (userid = :targetid OR reviewerid = :reviewerid)',
                [
                    'courseid' => $context->instanceid,
                    'targetid' => $userid,
                    'reviewerid' => $userid,
                ],
                'timecreated ASC, id ASC'
            );
            if (!$records) {
                continue;
            }

            $export = [];
            foreach ($records as $record) {
                $export[] = (object)[
                    'targetuserid' => (int)$record->userid,
                    'reviewerid' => (int)$record->reviewerid,
                    'decision' => $record->decision,
                    'policyversion' => (int)$record->policyversion,
                    'sequence' => (int)$record->sequence,
                    'comment' => $record->reviewcomment,
                    'evidence' => json_decode((string)$record->evidencejson) ?: (string)$record->evidencejson,
                    'evidencehash' => $record->evidencehash,
                    'timecreated' => userdate((int)$record->timecreated),
                ];
            }

            writer::with_context($context)->export_data(
                [get_string('privacy:exportpath', 'local_udo_certreview')],
                (object)['decisions' => $export]
            );
        }
    }

    /**
     * Remove all decisions for a course context and clear affected manual markers.
     *
     * @param context $context
     */
    public static function delete_data_for_all_users_in_context(context $context): void {
        global $DB;

        if ($context->contextlevel !== CONTEXT_COURSE) {
            return;
        }

        $course = get_course((int)$context->instanceid, IGNORE_MISSING);
        if ($course) {
            $userids = $DB->get_fieldset_sql(
                'SELECT DISTINCT userid FROM {local_udo_certreview} WHERE courseid = :courseid',
                ['courseid' => $course->id]
            );
            foreach ($userids as $userid) {
                \local_udo_certreview\review_manager::clear_marker_for_student($course, (int)$userid);
                self::revoke_certificate_issues_for_student($course, (int)$userid);
            }
        }

        $DB->delete_records('local_udo_certreview', ['courseid' => $context->instanceid]);
    }

    /**
     * Delete Custom Certificate issue records for a UDO learner, invalidating
     * their public verification codes using the pinned plugin's repository.
     *
     * @param \stdClass $course
     * @param int $userid
     */
    private static function revoke_certificate_issues_for_student(\stdClass $course, int $userid): void {
        global $DB;

        $level = \local_udo_certreview\review_manager::get_level($course);
        $cm = $DB->get_record('course_modules', [
            'course' => (int)$course->id,
            'idnumber' => 'UDO-ENG-' . $level . '-CERT',
        ], '*', IGNORE_MISSING);
        if (!$cm || $DB->get_field('modules', 'name', ['id' => $cm->module], IGNORE_MISSING) !== 'customcert') {
            return;
        }

        $certificate = $DB->get_record('customcert', [
            'id' => (int)$cm->instance,
            'course' => (int)$course->id,
        ], '*', IGNORE_MISSING);
        if (!$certificate) {
            return;
        }

        $issues = $DB->get_records('customcert_issues', [
            'customcertid' => (int)$certificate->id,
            'userid' => $userid,
        ], 'id ASC');
        if (!$issues) {
            return;
        }

        $repository = new \mod_customcert\service\issue_repository();
        $context = \context_module::instance((int)$cm->id);
        foreach ($issues as $issue) {
            $repository->delete_for_certificate((int)$issue->id, (int)$certificate->id);
            if ($DB->record_exists('customcert_issues', ['id' => (int)$issue->id])) {
                throw new \coding_exception('Custom Certificate issue was not removed during approved privacy erasure.');
            }
            $event = \mod_customcert\event\issue_deleted::create([
                'objectid' => (int)$issue->id,
                'context' => $context,
                'relateduserid' => $userid,
            ]);
            $event->trigger();
        }
    }

    /**
     * Delete this user's target-student records and anonymise their reviewer
     * identity in other learners' retained academic decisions.
     *
     * @param \stdClass $course
     * @param int $userid
     */
    private static function erase_user_in_course(\stdClass $course, int $userid): void {
        global $DB;

        $targetrecords = $DB->get_records('local_udo_certreview', [
            'courseid' => $course->id,
            'userid' => $userid,
        ], 'sequence ASC, id ASC');
        if ($targetrecords) {
            \local_udo_certreview\review_manager::clear_marker_for_student($course, $userid);
            self::revoke_certificate_issues_for_student($course, $userid);
            $DB->delete_records('local_udo_certreview', [
                'courseid' => $course->id,
                'userid' => $userid,
            ]);
        }

        // An erased reviewer must not erase another learner's academic decision
        // or clear that learner's certificate marker. Keep the decision, but
        // remove the reviewer's identity and free-text comment from the record.
        $reviewrecords = $DB->get_records('local_udo_certreview', [
            'courseid' => $course->id,
            'reviewerid' => $userid,
        ], 'sequence ASC, id ASC');
        foreach ($reviewrecords as $record) {
            $evidence = json_decode((string)$record->evidencejson, true);
            if (is_array($evidence) && array_key_exists('reviewerid', $evidence)) {
                unset($evidence['reviewerid']);
                $record->evidencejson = json_encode(
                    $evidence,
                    JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
                );
            }
            $record->evidencehash = hash('sha256', (string)$record->evidencejson);
            $record->reviewerid = 0;
            $record->reviewcomment = '[Reviewer identity removed under approved privacy request]';
            $DB->update_record('local_udo_certreview', $record);
        }
    }

    /**
     * Apply privacy erasure to every approved course context for one user.
     *
     * @param approved_contextlist $contextlist
     */
    public static function delete_data_for_user(approved_contextlist $contextlist): void {
        if (!$contextlist->count()) {
            return;
        }

        $userid = (int)$contextlist->get_user()->id;
        foreach ($contextlist->get_contexts() as $context) {
            if ($context->contextlevel !== CONTEXT_COURSE) {
                continue;
            }

            $course = get_course((int)$context->instanceid, IGNORE_MISSING);
            if ($course) {
                self::erase_user_in_course($course, $userid);
            }
        }
    }

    /**
     * Apply privacy erasure to all users in one approved course context.
     *
     * @param approved_userlist $userlist
     */
    public static function delete_data_for_users(approved_userlist $userlist): void {
        $context = $userlist->get_context();
        if ($context->contextlevel !== CONTEXT_COURSE) {
            return;
        }

        $course = get_course((int)$context->instanceid, IGNORE_MISSING);
        if (!$course) {
            return;
        }

        foreach ($userlist->get_userids() as $userid) {
            self::erase_user_in_course($course, (int)$userid);
        }
    }
}
