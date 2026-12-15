<?php
namespace local_udo_progress\privacy;

defined('MOODLE_INTERNAL') || die();

use core_privacy\local\metadata\collection;
use core_privacy\local\metadata\provider as metadata_provider;
use core_privacy\local\request\approved_contextlist;
use core_privacy\local\request\approved_userlist;
use core_privacy\local\request\approved_userlist;
use core_privacy\local\request\contextlist;
use core_privacy\local\request\core_userlist_provider;
use core_privacy\local\request\userlist;
use core_privacy\local\request\plugin\provider as plugin_provider;
use core_privacy\local\request\writer;

/**
 * Privacy API implementation for UDO audio resume data.
 */
final class provider implements metadata_provider, plugin_provider, core_userlist_provider {
    /**
     * Describe the user data stored by this plugin.
     *
     * @param collection $items Metadata collection.
     * @return collection
     */
    public static function get_metadata(collection $items): collection {
        $items->add_database_table(
            'local_udo_media_progress',
            [
                'userid' => 'privacy:metadata:local_udo_media_progress:userid',
                'cmid' => 'privacy:metadata:local_udo_media_progress:cmid',
                'filename' => 'privacy:metadata:local_udo_media_progress:filename',
                'filehash' => 'privacy:metadata:local_udo_media_progress:filehash',
                'revision' => 'privacy:metadata:local_udo_media_progress:revision',
                'position' => 'privacy:metadata:local_udo_media_progress:position',
                'furthestposition' => 'privacy:metadata:local_udo_media_progress:furthestposition',
                'duration' => 'privacy:metadata:local_udo_media_progress:duration',
                'reportedplaybackseconds' => 'privacy:metadata:local_udo_media_progress:reportedplaybackseconds',
                'timecreated' => 'privacy:metadata:local_udo_media_progress:timecreated',
                'timemodified' => 'privacy:metadata:local_udo_media_progress:timemodified',
            ],
            'privacy:metadata:local_udo_media_progress'
        );

        return $items;
    }

    /**
     * Find module contexts containing this user's audio progress.
     *
     * @param int $userid User ID.
     * @return contextlist
     */
    public static function get_contexts_for_userid(int $userid): contextlist {
        $contextlist = new contextlist();
        $sql = "SELECT ctx.id
                  FROM {context} ctx
                  JOIN {local_udo_media_progress} p ON p.cmid = ctx.instanceid
                 WHERE ctx.contextlevel = :contextlevel
                   AND p.userid = :userid";
        $contextlist->add_from_sql($sql, [
            'contextlevel' => CONTEXT_MODULE,
            'userid' => $userid,
        ]);

        return $contextlist;
    }

    /**
     * Find all users who have resume data in one activity context.
     *
     * @param userlist $userlist User list supplied by Moodle.
     */
    public static function get_users_in_context(userlist $userlist) {
        $context = $userlist->get_context();
        if ($context->contextlevel !== CONTEXT_MODULE) {
            return;
        }

        $sql = "SELECT p.userid
                  FROM {local_udo_media_progress} p
                  JOIN {course_modules} cm ON cm.id = p.cmid
                  JOIN {modules} m ON m.id = cm.module
                 WHERE p.cmid = :cmid
                   AND m.name = :modname";
        $userlist->add_from_sql('userid', $sql, [
            'cmid' => $context->instanceid,
            'modname' => 'page',
        ]);
    }

    /**
     * Export progress records for the approved user and contexts.
     *
     * @param approved_contextlist $contextlist Approved contexts.
     */
    public static function export_user_data(approved_contextlist $contextlist): void {
        global $DB;

        $userid = $contextlist->get_user()->id;
        foreach ($contextlist->get_contexts() as $context) {
            if ($context->contextlevel !== CONTEXT_MODULE) {
                continue;
            }

            $records = $DB->get_records('local_udo_media_progress', [
                'userid' => $userid,
                'cmid' => $context->instanceid,
            ], 'filename ASC');

            if (!$records) {
                continue;
            }

            $items = [];
            foreach ($records as $record) {
                unset($record->userid);
                $items[] = $record;
            }

            writer::with_context($context)->export_data(
                ['media_progress'],
                (object)['records' => $items]
            );
        }
    }

    /**
     * Delete all users' progress from one module context.
     *
     * @param \context $context Moodle context.
     */
    public static function delete_data_for_all_users_in_context(\context $context): void {
        global $DB;

        if ($context->contextlevel !== CONTEXT_MODULE) {
            return;
        }

        $DB->delete_records('local_udo_media_progress', ['cmid' => $context->instanceid]);
    }

    /**
     * Delete multiple users' progress records within one module context.
     *
     * @param approved_userlist $userlist Approved context and user list.
     */
    public static function delete_data_for_users(approved_userlist $userlist) {
        global $DB;

        $context = $userlist->get_context();
        $userids = $userlist->get_userids();
        if ($context->contextlevel !== CONTEXT_MODULE || !$userids) {
            return;
        }

        [$usersql, $params] = $DB->get_in_or_equal($userids, SQL_PARAMS_NAMED, 'userid');
        $params['cmid'] = $context->instanceid;
        $DB->delete_records_select(
            'local_udo_media_progress',
            "cmid = :cmid AND userid {$usersql}",
            $params
        );
    }

    /**
     * Delete the approved user's progress in the approved contexts.
     *
     * @param approved_contextlist $contextlist Approved contexts.
     */
    public static function delete_data_for_user(approved_contextlist $contextlist): void {
        global $DB;

        $userid = $contextlist->get_userid();
        foreach ($contextlist->get_contexts() as $context) {
            if ($context->contextlevel !== CONTEXT_MODULE) {
                continue;
            }

            $DB->delete_records('local_udo_media_progress', [
                'userid' => $userid,
                'cmid' => $context->instanceid,
            ]);
        }
    }
}
