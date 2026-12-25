<?php
namespace local_udo_media_progress\privacy;

use core_privacy\local\metadata\collection;
use core_privacy\local\request\approved_contextlist;
use core_privacy\local\request\approved_userlist;
use core_privacy\local\request\contextlist;
use core_privacy\local\request\userlist;
use core_privacy\local\request\writer;
use context;

defined('MOODLE_INTERNAL') || die();

/**
 * Privacy provider for playback checkpoints.
 */
final class provider implements
        \core_privacy\local\metadata\provider,
        \core_privacy\local\request\plugin\provider,
        \core_privacy\local\request\core_userlist_provider {

    /**
     * Describe the fields stored for each user and media resource.
     *
     * @param collection $collection Existing metadata collection.
     * @return collection
     */
    public static function get_metadata(collection $collection): collection {
        $collection->add_database_table(
            'local_udo_media_progress',
            [
                'userid' => 'privacy:metadata:progress:userid',
                'courseid' => 'privacy:metadata:progress:courseid',
                'cmid' => 'privacy:metadata:progress:cmid',
                'resourcekey' => 'privacy:metadata:progress:resourcekey',
                'contenthash' => 'privacy:metadata:progress:contenthash',
                'positionms' => 'privacy:metadata:progress:positionms',
                'maxpositionms' => 'privacy:metadata:progress:maxpositionms',
                'durationms' => 'privacy:metadata:progress:durationms',
                'revision' => 'privacy:metadata:progress:revision',
                'timecreated' => 'privacy:metadata:progress:timecreated',
                'timemodified' => 'privacy:metadata:progress:timemodified',
            ],
            'privacy:metadata:progress',
        );
        return $collection;
    }

    /**
     * Find module contexts where this user has checkpoints.
     *
     * @param int $userid User id.
     * @return contextlist
     */
    public static function get_contexts_for_userid(int $userid): contextlist {
        $contextlist = new contextlist();
        $contextlist->add_from_sql(
            'contextid',
            'SELECT DISTINCT cm.contextid
               FROM {local_udo_media_progress} p
               JOIN {course_modules} cm ON cm.id = p.cmid
              WHERE p.userid = :userid',
            ['userid' => $userid],
        );
        return $contextlist;
    }

    /**
     * Export checkpoint records for approved module contexts.
     *
     * @param approved_contextlist $contextlist Approved contexts.
     */
    public static function export_user_data(approved_contextlist $contextlist): void {
        global $DB;

        $userid = (int)$contextlist->get_user()->id;
        foreach ($contextlist->get_contexts() as $context) {
            if ($context->contextlevel !== CONTEXT_MODULE) {
                continue;
            }
            $records = $DB->get_records('local_udo_media_progress', [
                'userid' => $userid,
                'cmid' => (int)$context->instanceid,
            ], 'timemodified ASC');

            if (!$records) {
                continue;
            }

            $export = [];
            foreach ($records as $record) {
                $export[] = (object)[
                    'resourcekey' => $record->resourcekey,
                    'contenthash' => $record->contenthash,
                    'positionms' => (int)$record->positionms,
                    'maxpositionms' => (int)$record->maxpositionms,
                    'durationms' => (int)$record->durationms,
                    'timecreated' => (int)$record->timecreated,
                    'timemodified' => (int)$record->timemodified,
                ];
            }

            writer::with_context($context)->export_data(
                [get_string('privacy:exportpath', 'local_udo_media_progress')],
                (object)['checkpoints' => $export],
            );
        }
    }

    /**
     * Delete all checkpoints when a module or course context expires.
     *
     * @param context $context Expiring context.
     */
    public static function delete_data_for_all_users_in_context(context $context): void {
        global $DB;

        if ($context->contextlevel === CONTEXT_MODULE) {
            $DB->delete_records('local_udo_media_progress', ['cmid' => (int)$context->instanceid]);
        } else if ($context->contextlevel === CONTEXT_COURSE) {
            $DB->delete_records('local_udo_media_progress', ['courseid' => (int)$context->instanceid]);
        }
    }

    /**
     * Delete this user's data for approved contexts.
     *
     * @param approved_contextlist $contextlist Approved contexts.
     */
    public static function delete_data_for_user(approved_contextlist $contextlist): void {
        global $DB;

        if ($contextlist->count() === 0) {
            return;
        }
        $userid = (int)$contextlist->get_user()->id;

        foreach ($contextlist->get_contexts() as $context) {
            if ($context->contextlevel === CONTEXT_MODULE) {
                $DB->delete_records('local_udo_media_progress', [
                    'userid' => $userid,
                    'cmid' => (int)$context->instanceid,
                ]);
            } else if ($context->contextlevel === CONTEXT_COURSE) {
                $DB->delete_records('local_udo_media_progress', [
                    'userid' => $userid,
                    'courseid' => (int)$context->instanceid,
                ]);
            }
        }
    }

    /**
     * Find users with checkpoints within the specified context.
     *
     * @param userlist $userlist User list.
     */
    public static function get_users_in_context(userlist $userlist): void {
        $context = $userlist->get_context();
        if ($context->contextlevel === CONTEXT_MODULE) {
            $userlist->add_from_sql(
                'userid',
                'SELECT userid FROM {local_udo_media_progress} WHERE cmid = :cmid',
                ['cmid' => (int)$context->instanceid],
            );
        } else if ($context->contextlevel === CONTEXT_COURSE) {
            $userlist->add_from_sql(
                'userid',
                'SELECT userid FROM {local_udo_media_progress} WHERE courseid = :courseid',
                ['courseid' => (int)$context->instanceid],
            );
        }
    }

    /**
     * Delete selected users' data in a context.
     *
     * @param approved_userlist $userlist Approved users and context.
     */
    public static function delete_data_for_users(approved_userlist $userlist): void {
        global $DB;

        $context = $userlist->get_context();
        $userids = $userlist->get_userids();
        if (!$userids) {
            return;
        }

        [$usersql, $userparams] = $DB->get_in_or_equal($userids, SQL_PARAMS_NAMED);
        $params = $userparams;
        if ($context->contextlevel === CONTEXT_MODULE) {
            $params['cmid'] = (int)$context->instanceid;
            $DB->delete_records_select(
                'local_udo_media_progress',
                'cmid = :cmid AND userid ' . $usersql,
                $params,
            );
        } else if ($context->contextlevel === CONTEXT_COURSE) {
            $params['courseid'] = (int)$context->instanceid;
            $DB->delete_records_select(
                'local_udo_media_progress',
                'courseid = :courseid AND userid ' . $usersql,
                $params,
            );
        }
    }
}
