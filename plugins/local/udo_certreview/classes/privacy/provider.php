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
              WHERE courseid = :courseid
             UNION
             SELECT reviewerid AS userid
               FROM {local_udo_certreview}
              WHERE courseid = :courseid',
            [
                'courseid' => $context->instanceid,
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
            }
        }

        $DB->delete_records('local_udo_certreview', ['courseid' => $context->instanceid]);
    }

    /**
     * Delete the user's target and reviewer records from each approved course context.
     *
     * Any marker whose only audit evidence is being erased is returned to incomplete.
     * Already issued PDF credentials are not revoked by this operation.
     *
     * @param approved_contextlist $contextlist
     */
    public static function delete_data_for_user(approved_contextlist $contextlist): void {
        global $DB;

        if (!$contextlist->count()) {
            return;
        }

        $userid = (int)$contextlist->get_user()->id;
        foreach ($contextlist->get_contexts() as $context) {
            if ($context->contextlevel !== CONTEXT_COURSE) {
                continue;
            }

            $course = get_course((int)$context->instanceid, IGNORE_MISSING);
            if (!$course) {
                continue;
            }

            $targets = $DB->get_fieldset_sql(
                "SELECT DISTINCT userid
                   FROM {local_udo_certreview}
                  WHERE courseid = :courseid
                    AND (userid = :targetid OR reviewerid = :reviewerid)",
                [
                    'courseid' => $course->id,
                    'targetid' => $userid,
                    'reviewerid' => $userid,
                ]
            );
            foreach ($targets as $targetid) {
                \local_udo_certreview\review_manager::clear_marker_for_student($course, (int)$targetid);
            }

            $DB->delete_records_select(
                'local_udo_certreview',
                'courseid = :courseid AND (userid = :targetid OR reviewerid = :reviewerid)',
                [
                    'courseid' => $course->id,
                    'targetid' => $userid,
                    'reviewerid' => $userid,
                ]
            );
        }
    }

    /**
     * Delete target/reviewer data for the approved user list in a course context.
     *
     * @param approved_userlist $userlist
     */
    public static function delete_data_for_users(approved_userlist $userlist): void {
        global $DB;

        $context = $userlist->get_context();
        if ($context->contextlevel !== CONTEXT_COURSE) {
            return;
        }

        $course = get_course((int)$context->instanceid, IGNORE_MISSING);
        if (!$course) {
            return;
        }

        foreach ($userlist->get_userids() as $userid) {
            $targets = $DB->get_fieldset_sql(
                "SELECT DISTINCT userid
                   FROM {local_udo_certreview}
                  WHERE courseid = :courseid
                    AND (userid = :targetid OR reviewerid = :reviewerid)",
                [
                    'courseid' => $course->id,
                    'targetid' => $userid,
                    'reviewerid' => $userid,
                ]
            );
            foreach ($targets as $targetid) {
                \local_udo_certreview\review_manager::clear_marker_for_student($course, (int)$targetid);
            }

            $DB->delete_records_select(
                'local_udo_certreview',
                'courseid = :courseid AND (userid = :targetid OR reviewerid = :reviewerid)',
                [
                    'courseid' => $course->id,
                    'targetid' => $userid,
                    'reviewerid' => $userid,
                ]
            );
        }
    }
}
