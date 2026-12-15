<?php
namespace local_udo_progress\\privacy;

defined('MOODLE_INTERNAL') || die();

use core_privacy\\local\\metadata\\collection;
use core_privacy\\local\\metadata\\provider as metadata_provider;
use core_privacy\\local\\request\\approved_contextlist;
use core_privacy\\local\\request\\contextlist;
use core_privacy\\local\\request\\plugin\\provider as plugin_provider;
use core_privacy\\local\\request\\writer;

/**
 * Privacy API implementation for UDO audio resume data.
 */
final class provider implements metadata_provider, plugin_provider {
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
     * Export progress records for the approved user and contexts.
     *
     * @param approved_contextlist $contextlist Approved contexts.
     */
    public static function export_user_data(approved_contextlist $contextlist): void {
        global $DB;

        $userid = $contextlist->get_userid();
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
     * @param \\context $context Moodle context.
     */
    public static function delete_data_for_all_users_in_context(\\context $context): void {
        global $DB;

        if ($context->contextlevel !== CONTEXT_MODULE) {
            return;
        }

        $DB->delete_records('local_udo_media_progress', ['cmid' => $context->instanceid]);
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
